<?php
require_once('../inc/db_config.php');
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['staff_id'])) { echo json_encode(['error'=>'unauth']); exit; }

$role = $_SESSION['staff_role'];
header('Content-Type: application/json');

// ══════════════════════════════════════════════════════════════════════
// DÙNG CHUNG CHO MỌI ROLE
// ══════════════════════════════════════════════════════════════════════

// ── Thống kê tổng quan (dashboard counts) ─────────────────────────────
if (isset($_POST['get_counts'])) {
    $new_bookings = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order WHERE booking_status='booked' AND (arrival=0 OR arrival IS NULL) AND DATE(check_in) <= CURDATE()"))['c'];
    $checkin_today = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order WHERE booking_status='booked' AND arrival=1 AND DATE(check_in)=CURDATE()"))['c'];
    $active = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order WHERE booking_status='booked' AND arrival=1"))['c'];
    $food_pending = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM food_orders WHERE status='pending'"))['c'];
    $food_confirmed = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM food_orders WHERE status='confirmed'"))['c'];
    $food_preparing = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM food_orders WHERE status='preparing'"))['c'];
    $food_checked = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM food_orders WHERE status='checked'"))['c'];
    $food_delivering = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM food_orders WHERE status='delivering'"))['c'];
    $food_revenue_today = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COALESCE(SUM(total_amount),0) c FROM food_orders WHERE status='delivered' AND DATE(datentime)=CURDATE()"))['c'];
    $cleaning_pending = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM cleaning_tasks WHERE status='pending'"))['c'];
    $cleaning_inprogress = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM cleaning_tasks WHERE status='in_progress'"))['c'];
    $cleaning_done = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM cleaning_tasks WHERE status='done' AND DATE(done_at)=CURDATE()"))['c'];
    $change_requests = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_change_requests WHERE status='pending' AND request_type='date_change'"))['c'];
    $early_checkouts = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_change_requests WHERE status='pending' AND request_type='early_checkout'"))['c'];
    $deposit_pending = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order WHERE payment_status='pending_verification'"))['c'];
    $chat_waiting = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM chat_sessions WHERE status IN ('waiting','active')"))['c'];
    $refund_pending = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order WHERE booking_status='cancelled' AND refund_status='pending' AND payment_status != 'no_refund'"))['c'];
    echo json_encode(compact('new_bookings','checkin_today','active','food_pending','food_confirmed','food_preparing','food_checked','food_delivering','food_revenue_today','cleaning_pending','cleaning_inprogress','cleaning_done','change_requests','early_checkouts','deposit_pending','chat_waiting','refund_pending'));
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// LỄ TÂN & MANAGER: đặt phòng
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_new_bookings']) && in_array($role, ['le_tan','manager'])) {
    $s = '%'.mysqli_real_escape_string($con, $_POST['search'] ?? '').'%';
    $q = mysqli_query($con,
        "SELECT bo.booking_id, bo.order_id, bo.user_id, bo.room_id, bo.check_in, bo.check_out,
                bo.booking_status, bo.datentime, bo.deposit, bo.payment_status,
                uc.name user_name, uc.phonenum, uc.address,
                r.name room_name, r.price,
                bd.total_pay
         FROM booking_order bo
         JOIN user_cred uc ON uc.id=bo.user_id
         JOIN rooms r ON r.id=bo.room_id
         LEFT JOIN booking_details bd ON bd.booking_id=bo.booking_id
         WHERE bo.booking_status='booked' AND (bo.arrival=0 OR bo.arrival IS NULL)
         AND DATE(bo.check_in) <= CURDATE()
         AND (uc.name LIKE '$s' OR uc.phonenum LIKE '$s' OR CAST(bo.booking_id AS CHAR) LIKE '$s')
         ORDER BY bo.booking_id DESC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $r['check_in']  = date('d-m-Y', strtotime($r['check_in']));
        $r['check_out'] = date('d-m-Y', strtotime($r['check_out']));
        $r['price']     = number_format($r['price'],0,',','.');
        $r['deposit']   = number_format($r['deposit'],0,',','.');
        $r['total_pay'] = number_format($r['total_pay'],0,',','.');

        $rows[] = $r;
    }
    echo json_encode(['data'=>$rows,'count'=>count($rows)]);
    exit;
}

// Đặt trước tương lai (check_in > hôm nay, chưa arrival)
if (isset($_POST['get_future_bookings']) && in_array($role, ['le_tan','manager'])) {
    $s = '%'.mysqli_real_escape_string($con, $_POST['search'] ?? '').'%';
    $q = mysqli_query($con,
        "SELECT bo.booking_id, bo.order_id, bo.check_in, bo.check_out, bo.payment_status,
                uc.name user_name, uc.phonenum,
                r.name room_name
         FROM booking_order bo
         JOIN user_cred uc ON uc.id=bo.user_id
         JOIN rooms r ON r.id=bo.room_id
         WHERE bo.booking_status='booked' AND (bo.arrival=0 OR bo.arrival IS NULL)
         AND DATE(bo.check_in) > CURDATE()
         AND (uc.name LIKE '$s' OR uc.phonenum LIKE '$s' OR CAST(bo.booking_id AS CHAR) LIKE '$s')
         ORDER BY bo.check_in ASC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $r['check_in']  = date('d-m-Y', strtotime($r['check_in']));
        $r['check_out'] = date('d-m-Y', strtotime($r['check_out']));

        $rows[] = $r;
    }
    echo json_encode(['data'=>$rows,'count'=>count($rows)]);
    exit;
}

if (isset($_POST['get_active_bookings']) && in_array($role, ['le_tan','manager'])) {
    $s = '%'.mysqli_real_escape_string($con, $_POST['search'] ?? '').'%';
    $q = mysqli_query($con,
        "SELECT bo.booking_id, bo.order_id, bo.check_in, bo.check_out,
                uc.name user_name, uc.phonenum,
                r.name room_name, r.price,
                bd.room_no
         FROM booking_order bo
         JOIN user_cred uc ON uc.id=bo.user_id
         JOIN rooms r ON r.id=bo.room_id
         LEFT JOIN booking_details bd ON bd.booking_id=bo.booking_id
         WHERE bo.booking_status='booked' AND bo.arrival=1
         AND (uc.name LIKE '$s' OR uc.phonenum LIKE '$s' OR bd.room_no LIKE '$s')
         ORDER BY bo.booking_id DESC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $r['check_in']  = date('d-m-Y', strtotime($r['check_in']));
        $r['check_out'] = date('d-m-Y', strtotime($r['check_out']));
        $r['price']     = number_format($r['price'],0,',','.');

        $rows[] = $r;
    }
    echo json_encode(['data'=>$rows,'count'=>count($rows)]);
    exit;
}

// Check-in
if (isset($_POST['assign_room']) && in_array($role, ['le_tan','manager'])) {
    $bid = (int)$_POST['booking_id'];
    // Kiểm tra đã thanh toán cọc chưa
    $chk = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT payment_status, check_in, trans_amt FROM booking_order WHERE booking_id=$bid LIMIT 1"));
    if (!in_array($chk['payment_status'] ?? '', ['deposited', 'paid'])) {
        echo '2'; // chưa cọc
        exit;
    }
    // Kiểm tra ngày check-in phải là hôm nay
    $checkin_date = date('Y-m-d', strtotime($chk['check_in']));
    $today = date('Y-m-d');
    if ($checkin_date > $today) {
        echo '3'; // chưa đến ngày check-in
        exit;
    }
    $ok = mysqli_query($con, "UPDATE booking_order SET arrival=1 WHERE booking_id=$bid");
    // Ghi log tính công lễ tân
    if ($ok && mysqli_affected_rows($con)) {
        $sid = (int)$_SESSION['staff_id'];
        mysqli_query($con, "INSERT INTO staff_task_log(staff_id,task_type,ref_id,detail,done_at)
            VALUES($sid,'checkin',$bid,'Nhận phòng booking #$bid',NOW())");
    }
    echo $ok ? '1' : '0';
    exit;
}

// Checkout → tạo cleaning task
if (isset($_POST['checkout']) && in_array($role, ['le_tan','manager'])) {
    $bid = (int)$_POST['booking_id'];
    // Kiểm tra booking có tồn tại và chưa checkout — tránh tạo task trùng
    $check = mysqli_fetch_assoc(mysqli_query($con, "SELECT booking_status FROM booking_order WHERE booking_id=$bid LIMIT 1"));
    if (!$check || $check['booking_status'] === 'checked_out') {
        echo '1'; exit; // Đã xử lý rồi, bỏ qua
    }
    $row = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT bd.room_no, r.name room_name FROM booking_order bo
         LEFT JOIN booking_details bd ON bd.booking_id=bo.booking_id
         JOIN rooms r ON r.id=bo.room_id
         WHERE bo.booking_id=$bid LIMIT 1"));
    mysqli_query($con, "UPDATE booking_order SET booking_status='checked_out', arrival=0 WHERE booking_id=$bid");
    mysqli_query($con, "UPDATE booking_change_requests SET status='approved' WHERE booking_id=$bid AND request_type='early_checkout' AND status='pending'");
    // Đánh dấu các đơn đồ ăn thanh toán khi trả phòng là đã thanh toán
    mysqli_query($con, "UPDATE food_orders SET payment_status='paid' WHERE booking_id=$bid AND payment_method='checkout' AND payment_status='unpaid'");
    // Ghi log tính công lễ tân
    $sid = (int)$_SESSION['staff_id'];
    mysqli_query($con, "INSERT INTO staff_task_log(staff_id,task_type,ref_id,detail,done_at)
        VALUES($sid,'checkout',$bid,'Trả phòng booking #$bid',NOW())");
    // ── Cộng điểm loyalty 2% trên tổng tiền thanh toán ──────────────────
    $pay_row = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT bd.total_pay, bo.user_id, bo.order_id
         FROM booking_details bd
         JOIN booking_order bo ON bo.booking_id=bd.booking_id
         WHERE bd.booking_id=$bid LIMIT 1"));
    if ($pay_row && $pay_row['user_id'] && floatval($pay_row['total_pay']) > 0) {
        $uid_earn  = (int)$pay_row['user_id'];
        $total_pay = floatval($pay_row['total_pay']);
        $earn_pts  = round($total_pay * 0.02 / 1000, 2);
        $note = mysqli_real_escape_string($con, "Hoàn thành lưu trú #{$pay_row['order_id']} (thưởng 2% trên " . number_format($total_pay,0,',','.') . "đ)");
        mysqli_query($con, "UPDATE user_cred SET loyalty_points=loyalty_points+$earn_pts, total_points_earned=total_points_earned+$earn_pts WHERE id=$uid_earn");
        mysqli_query($con, "INSERT INTO loyalty_transactions(user_id,type,points,note,created_at) VALUES($uid_earn,'earn',$earn_pts,'$note',NOW())");
    }
    if ($row && $row['room_no']) {
        $rno   = mysqli_real_escape_string($con, $row['room_no']);
        $rname = mysqli_real_escape_string($con, $row['room_name']);
        // Chỉ INSERT nếu chưa có task pending/in_progress cho phòng này
        $exist = mysqli_fetch_assoc(mysqli_query($con, "SELECT id FROM cleaning_tasks WHERE booking_id=$bid AND status != 'done' LIMIT 1"));
        if (!$exist) {
            mysqli_query($con, "INSERT INTO cleaning_tasks(booking_id,room_no,room_name,status) VALUES($bid,'$rno','$rname','pending')");
            mysqli_query($con, "UPDATE room_numbers SET status=2 WHERE room_no='$rno'"); // Khóa phòng khi có task pending
        }
    }
    echo '1';
    exit;
}

// Huỷ đặt phòng
if (isset($_POST['cancel_booking']) && in_array($role, ['le_tan','manager'])) {
    $bid = (int)$_POST['booking_id'];
    $ok = mysqli_query($con, "UPDATE booking_order SET booking_status='cancelled' WHERE booking_id=$bid AND booking_status='pending'");
    echo $ok && mysqli_affected_rows($con) ? '1' : '0';
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// DỌN PHÒNG
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_cleaning_tasks'])) {
    $status_filter = $_POST['status'] ?? '';

    // Bước 1: Auto-close tất cả task pending/in_progress từ ngày HÔM TRƯỚC
    // (stale tasks - nhân viên quên nhấn xong)
    $stale_q = mysqli_query($con,
        "SELECT id, room_no FROM cleaning_tasks
         WHERE status IN('pending','in_progress') AND DATE(created_at) < CURDATE()");
    while ($stale = mysqli_fetch_assoc($stale_q)) {
        mysqli_query($con,
            "UPDATE cleaning_tasks SET status='done', done_at=NOW() WHERE id={$stale['id']}");
        $srno = mysqli_real_escape_string($con, trim($stale['room_no']));
        $still_active = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT COUNT(*) c FROM cleaning_tasks
             WHERE TRIM(room_no)='$srno' AND status IN('pending','in_progress') AND id != {$stale['id']}"))['c'];
        if ((int)$still_active == 0) {
            mysqli_query($con, "UPDATE room_numbers SET status=1 WHERE TRIM(room_no)='$srno'");
        }
    }

    // Bước 2: Lấy danh sách task
    // - pending/in_progress: chỉ lấy task MỚI NHẤT (created_at lớn nhất) mỗi phòng
    //   (dùng created_at vì id có thể không AUTO_INCREMENT)
    // - done: chỉ lấy hôm nay
    if ($status_filter === 'done') {
        $q = mysqli_query($con,
            "SELECT * FROM cleaning_tasks
             WHERE status='done' AND DATE(done_at)=CURDATE()
             ORDER BY done_at DESC");
    } else {
        // Lấy task pending/in_progress mới nhất mỗi phòng (theo created_at)
        $q = mysqli_query($con,
            "SELECT ct.* FROM cleaning_tasks ct
             INNER JOIN (
                 SELECT TRIM(room_no) AS rno, MAX(created_at) AS max_time
                 FROM cleaning_tasks
                 WHERE status IN('pending','in_progress')
                 GROUP BY TRIM(room_no)
             ) latest ON TRIM(ct.room_no) = latest.rno AND ct.created_at = latest.max_time
             WHERE ct.status IN('pending','in_progress')
             ORDER BY ct.created_at DESC");
        // Thêm done hôm nay vào kết quả
        $q2 = mysqli_query($con,
            "SELECT ct.*, s.full_name AS assigned_name FROM cleaning_tasks ct
             LEFT JOIN staff s ON s.id=ct.assigned_to
             WHERE ct.status='done' AND DATE(ct.done_at)=CURDATE()
             ORDER BY ct.done_at DESC");
        $rows = [];
        while ($r = mysqli_fetch_assoc($q))  $rows[] = $r;
        while ($r = mysqli_fetch_assoc($q2)) $rows[] = $r;
        echo json_encode(['data'=>$rows]);
        exit;
    }
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) $rows[] = $r;
    echo json_encode(['data'=>$rows]);
    exit;
}

if (isset($_POST['update_cleaning']) && in_array($role, ['nhan_vien','le_tan','manager'])) {
    $id     = (int)$_POST['task_id'];
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $done   = $status === 'done' ? ", done_at=NOW()" : '';
    $sid    = (int)$_SESSION['staff_id'];

    // Lấy room_no và assigned_to của task này
    $task_row = mysqli_fetch_assoc(mysqli_query($con, "SELECT room_no, assigned_to FROM cleaning_tasks WHERE id=$id LIMIT 1"));

    // Gán nhân viên khi nhận task (in_progress)
    if ($status === 'in_progress') {
        mysqli_query($con, "UPDATE cleaning_tasks SET assigned_to=$sid WHERE id=$id AND (assigned_to IS NULL OR assigned_to=0)");
    }

    // Cập nhật trạng thái task
    mysqli_query($con, "UPDATE cleaning_tasks SET status='$status'$done WHERE id=$id");

    // Ghi log tính công khi hoàn thành
    if ($status === 'done') {
        $rno_label = mysqli_real_escape_string($con, $task_row['room_no'] ?? '');
        $assignee  = $task_row['assigned_to'] ? (int)$task_row['assigned_to'] : $sid;
        mysqli_query($con, "INSERT INTO staff_task_log(staff_id,task_type,ref_id,detail,done_at)
            VALUES($assignee,'cleaning',$id,'Dọn phòng $rno_label',NOW())");
    }

    // Liên kết với room_numbers:
    // in_progress → status=2 (đang dọn, khách không đặt được)
    // done        → status=1 (sẵn sàng, khách đặt được lại)
    if ($task_row && !empty($task_row['room_no'])) {
        $rno = mysqli_real_escape_string($con, trim($task_row['room_no']));
        if ($status === 'in_progress') {
            mysqli_query($con, "UPDATE room_numbers SET status=2 WHERE TRIM(room_no)='$rno'");
        } elseif ($status === 'done') {
            // Chỉ mở phòng lại nếu không còn task pending/in_progress nào khác cho cùng phòng
            $still_active = mysqli_fetch_assoc(mysqli_query($con,
                "SELECT COUNT(*) c FROM cleaning_tasks
                 WHERE TRIM(room_no)='$rno' AND status IN('pending','in_progress') AND id != $id"))['c'];
            if ((int)$still_active == 0) {
                mysqli_query($con, "UPDATE room_numbers SET status=1 WHERE TRIM(room_no)='$rno'");
            }
        }
    }

    echo '1';
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// BẾP TRƯỞNG: xem đơn mới, xác nhận
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_food_orders'])) {
    $status_filter = $_POST['status'] ?? '';
    $s = '%'.mysqli_real_escape_string($con, $_POST['search'] ?? '').'%';
    if ($role === 'bep_truong') {
        // Bếp trưởng thấy tất cả trừ đã huỷ
        $where = $status_filter
            ? "fo.status='".mysqli_real_escape_string($con,$status_filter)."'"
            : "fo.status NOT IN('cancelled')";
    } elseif ($role === 'bep_phu') {
        // Bếp phụ thấy đơn confirmed, đang làm, đã kiểm
        $where = $status_filter
            ? "fo.status='".mysqli_real_escape_string($con,$status_filter)."'"
            : "fo.status IN('confirmed','preparing','checked')";
    } else {
        // Lễ tân / manager thấy tất cả
        $where = $status_filter
            ? "fo.status='".mysqli_real_escape_string($con,$status_filter)."'"
            : "1=1";
    }
    $q = mysqli_query($con,
        "SELECT fo.*, uc.name uname, uc.phonenum, s.full_name assigned_name
         FROM food_orders fo
         LEFT JOIN user_cred uc ON uc.id=fo.user_id
         LEFT JOIN staff s ON s.id=fo.assigned_to
         WHERE ($where) AND (uc.name LIKE '$s' OR fo.room_no LIKE '$s' OR CAST(fo.id AS CHAR) LIKE '$s')
         ORDER BY fo.datentime DESC LIMIT 100");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $r['items'] = json_decode($r['items_json'] ?? '[]', true) ?: [];
        $r['total_amount'] = number_format($r['total_amount'],0,',','.');
        $rows[] = $r;
    }
    echo json_encode(['data'=>$rows]);
    exit;
}

if (isset($_POST['update_food_status'])) {
    $id     = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $sid    = (int)$_SESSION['staff_id'];
    if ($role === 'bep_phu'    && !in_array($status, ['preparing','delivered']))  { echo '0'; exit; }
    if ($role === 'bep_truong' && !in_array($status, ['preparing','checked']))    { echo '0'; exit; }
    if ($role === 'nhan_vien'  && !in_array($status, ['delivering','delivered'])) { echo '0'; exit; }
    // Gán assigned_to khi bếp phụ bắt đầu làm
    if ($status === 'preparing') {
        mysqli_query($con, "UPDATE food_orders SET assigned_to=$sid WHERE id=$id AND (assigned_to IS NULL OR assigned_to=0)");
    }
    // Gán deliver_by khi nhân viên nhận món từ bếp
    if ($status === 'delivering') {
        mysqli_query($con, "UPDATE food_orders SET deliver_by=$sid WHERE id=$id");
    }
    $ok = mysqli_query($con, "UPDATE food_orders SET status='$status' WHERE id=$id");
    // Ghi log tính công
    if ($ok && in_array($status, ['delivering','delivered','confirmed'])) {
        $label = ($status === 'delivering') ? 'Nhận món từ bếp'
               : ($status === 'delivered'  ? 'Giao đồ ăn cho khách'
                                           : 'Xác nhận đơn ẩm thực');
        mysqli_query($con, "INSERT INTO staff_task_log(staff_id,task_type,ref_id,detail,done_at) VALUES($sid,'food',$id,'$label #$id',NOW())");
    }
    echo $ok ? '1' : '0';
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// MANAGER: quản lý nhân viên
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_staff']) && $role === 'manager') {
    $q = mysqli_query($con, "SELECT id,username,full_name,role,status,created_at FROM staff ORDER BY id ASC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) $rows[] = $r;
    echo json_encode(['data'=>$rows]);
    exit;
}

if (isset($_POST['add_staff']) && $role === 'manager') {
    $username  = mysqli_real_escape_string($con, trim($_POST['username']));
    $password  = mysqli_real_escape_string($con, trim($_POST['password']));
    $full_name = mysqli_real_escape_string($con, trim($_POST['full_name']));
    $srole     = mysqli_real_escape_string($con, $_POST['role']);
    $ok = mysqli_query($con,
        "INSERT INTO staff(username,password,full_name,role) VALUES('$username','$password','$full_name','$srole')");
    echo $ok ? '1' : '0';
    exit;
}

if (isset($_POST['toggle_staff']) && $role === 'manager') {
    $id = (int)$_POST['staff_id'];
    mysqli_query($con, "UPDATE staff SET status = 1-status WHERE id=$id");
    echo '1';
    exit;
}

if (isset($_POST['delete_staff']) && $role === 'manager') {
    $id = (int)$_POST['staff_id'];
    if ($id == $_SESSION['staff_id']) { echo '0'; exit; } // không tự xoá mình
    mysqli_query($con, "DELETE FROM staff WHERE id=$id");
    echo '1';
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// MANAGER: thống kê
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_stats']) && $role === 'manager') {
    $revenue_month = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COALESCE(SUM(bd.total_pay),0) total FROM booking_details bd
         JOIN booking_order bo ON bo.booking_id=bd.booking_id
         WHERE MONTH(bo.datentime)=MONTH(NOW()) AND YEAR(bo.datentime)=YEAR(NOW())
         AND bo.booking_status IN('checked_in','checked_out')"))['total'];
    $bookings_month = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order WHERE MONTH(datentime)=MONTH(NOW()) AND YEAR(datentime)=YEAR(NOW())"))['c'];
    $total_users = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM user_cred WHERE status=1"))['c'];
    $rooms_total = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) c FROM rooms WHERE removed=0"))['c'];
    echo json_encode(compact('revenue_month','bookings_month','total_users','rooms_total'));
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// MANAGER: Dữ liệu biểu đồ tròn dashboard
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_chart_stats']) && $role === 'manager') {
    // Đặt phòng
    $booking_active    = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM booking_order WHERE booking_status='booked' AND arrival=1"))['c'];
    $booking_new       = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM booking_order WHERE booking_status='booked' AND (arrival=0 OR arrival IS NULL)"))['c'];
    $booking_cancelled = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM booking_order WHERE booking_status='cancelled' AND MONTH(datentime)=MONTH(NOW()) AND YEAR(datentime)=YEAR(NOW())"))['c'];
    // Ẩm thực
    $food_pending   = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM food_orders WHERE status='pending'"))['c'];
    $food_preparing = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM food_orders WHERE status='preparing'"))['c'];
    $food_checked   = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM food_orders WHERE status IN('checked','delivering')"))['c'];
    $food_delivered = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM food_orders WHERE status='delivered' AND DATE(datentime)=CURDATE()"))['c'];
    $food_cancelled = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM food_orders WHERE status='cancelled' AND DATE(datentime)=CURDATE()"))['c'];
    // Dọn phòng
    $clean_pending = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM cleaning_tasks WHERE status='pending'"))['c'];
    $clean_inprog  = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM cleaning_tasks WHERE status='in_progress'"))['c'];
    $clean_done    = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) c FROM cleaning_tasks WHERE status='done' AND DATE(done_at)=CURDATE()"))['c'];
    echo json_encode(compact(
        'booking_active','booking_new','booking_cancelled',
        'food_pending','food_preparing','food_checked','food_delivered','food_cancelled',
        'clean_pending','clean_inprog','clean_done'
    ));
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// MANAGER: So sánh doanh thu phòng vs ẩm thực tháng này
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_revenue_compare']) && $role === 'manager') {
    $room_rev = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COALESCE(SUM(bd.total_pay),0) total
         FROM booking_details bd
         JOIN booking_order bo ON bo.booking_id=bd.booking_id
         WHERE bo.booking_status='checked_out'
           AND MONTH(bo.check_out)=MONTH(NOW()) AND YEAR(bo.check_out)=YEAR(NOW())"))['total'];
    $food_rev = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COALESCE(SUM(total_amount),0) total
         FROM food_orders
         WHERE status='delivered'
           AND MONTH(datentime)=MONTH(NOW()) AND YEAR(datentime)=YEAR(NOW())"))['total'];
    // Nếu tháng này chưa có dữ liệu → lấy toàn bộ để biểu đồ có dữ liệu
    $period = 'Tháng này';
    if ((int)$room_rev === 0 && (int)$food_rev === 0) {
        $room_rev = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT COALESCE(SUM(bd.total_pay),0) total
             FROM booking_details bd
             JOIN booking_order bo ON bo.booking_id=bd.booking_id
             WHERE bo.booking_status='checked_out'"))['total'];
        $food_rev = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT COALESCE(SUM(total_amount),0) total FROM food_orders WHERE status='delivered'"))['total'];
        $period = 'Tổng';
    }
    echo json_encode(['room_rev' => (int)$room_rev, 'food_rev' => (int)$food_rev, 'period' => $period]);
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// LỄ TÂN & MANAGER: yêu cầu check-out sớm
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_early_checkouts']) && in_array($role, ['le_tan','manager'])) {
    $q = mysqli_query($con,
        "SELECT bcr.id, bcr.booking_id, bcr.new_checkout, bcr.new_total, bcr.datentime, bcr.status,
                uc.name user_name, uc.phonenum,
                r.name room_name,
                bd.room_no,
                bo.check_out original_checkout
         FROM booking_change_requests bcr
         JOIN booking_order bo ON bo.booking_id = bcr.booking_id
         JOIN user_cred uc ON uc.id = bcr.user_id
         JOIN rooms r ON r.id = bo.room_id
         LEFT JOIN booking_details bd ON bd.booking_id = bcr.booking_id
         WHERE bcr.request_type = 'early_checkout'
         ORDER BY bcr.datentime DESC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $r['new_checkout']      = date('d-m-Y', strtotime($r['new_checkout']));
        $r['original_checkout'] = date('d-m-Y', strtotime($r['original_checkout']));
        $r['new_total']         = number_format($r['new_total'], 0, ',', '.');
        $rows[] = $r;
    }
    echo json_encode(['data' => $rows, 'count' => count($rows)]);
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// LỄ TÂN & MANAGER: xác nhận ảnh chuyển khoản cọc
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_deposit_proofs']) && in_array($role, ['le_tan','manager'])) {
    $q = mysqli_query($con,
        "SELECT bo.booking_id, bo.order_id, bo.deposit, bo.deposit_proof, bo.deposit_proof_status, bo.datentime,
                uc.name user_name, uc.phonenum,
                r.name room_name,
                bo.check_in, bo.check_out
         FROM booking_order bo
         JOIN user_cred uc ON uc.id = bo.user_id
         JOIN rooms r ON r.id = bo.room_id
         WHERE bo.payment_status = 'pending_verification'
         ORDER BY bo.datentime DESC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $r['check_in']  = date('d-m-Y', strtotime($r['check_in']));
        $r['check_out'] = date('d-m-Y', strtotime($r['check_out']));
        $r['deposit']   = number_format($r['deposit'], 0, ',', '.');
        // Đánh dấu để frontend hiển thị rõ: khách không đính ảnh, có thể do
        // chuyển khoản nội dung sai cú pháp khiến Casso không tự xác nhận được
        $r['has_proof'] = !empty($r['deposit_proof']) ? 1 : 0;
        $rows[] = $r;
    }
    echo json_encode(['data' => $rows, 'count' => count($rows)]);
    exit;
}

if (isset($_POST['approve_deposit']) && in_array($role, ['le_tan','manager'])) {
    $bid = (int)$_POST['booking_id'];
    mysqli_query($con,
        "UPDATE booking_order SET payment_status='deposited', deposit_proof_status='approved'
         WHERE booking_id=$bid AND payment_status='pending_verification'");
    echo mysqli_affected_rows($con) ? '1' : '0';
    exit;
}

if (isset($_POST['reject_deposit']) && in_array($role, ['le_tan','manager'])) {
    $bid = (int)$_POST['booking_id'];
    mysqli_query($con,
        "UPDATE booking_order SET payment_status='unpaid', deposit_proof_status='rejected',
         deposit_proof=NULL
         WHERE booking_id=$bid AND payment_status='pending_verification'");
    echo mysqli_affected_rows($con) ? '1' : '0';
    exit;
}


// ══════════════════════════════════════════════════════════════════════
// LIVE CHAT HANDOFF — Lễ tân / Manager
// ══════════════════════════════════════════════════════════════════════

// Lấy danh sách session đang chờ hoặc active (badge + panel list)
if (isset($_POST['chat_get_sessions']) && in_array($role, ['le_tan','manager'])) {
    $q = mysqli_query($con,
        "SELECT cs.id, cs.user_id, cs.status, cs.staff_id, cs.created_at, cs.updated_at,
                uc.name AS guest_name, uc.phonenum,
                (SELECT COUNT(*) FROM chat_messages cm WHERE cm.session_id = cs.id) AS msg_count,
                EXISTS(SELECT 1 FROM chat_messages cm2 WHERE cm2.session_id = cs.id AND cm2.sender_name = 'Hệ thống (Ưu tiên)') AS need_human
         FROM chat_sessions cs
         JOIN user_cred uc ON uc.id = cs.user_id
         WHERE cs.status IN ('waiting','active')
         ORDER BY need_human DESC, cs.status ASC, cs.updated_at DESC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $r['need_human'] = (int)$r['need_human'];
        $rows[] = $r;
    }
    echo json_encode(['data' => $rows, 'count' => count($rows)]);
    exit;
}

// Lấy tin nhắn của 1 session (kèm bot_history)
if (isset($_POST['chat_get_messages']) && in_array($role, ['le_tan','manager'])) {
    $sid  = (int)$_POST['session_id'];
    $last = (int)($_POST['last_msg_id'] ?? 0);

    $sq = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT cs.*, uc.name AS guest_name,
                EXISTS(SELECT 1 FROM chat_messages cm2 WHERE cm2.session_id = cs.id AND cm2.sender_name = 'Hệ thống (Ưu tiên)') AS need_human
         FROM chat_sessions cs
         JOIN user_cred uc ON uc.id = cs.user_id
         WHERE cs.id = $sid LIMIT 1"));
    if (!$sq) { echo json_encode(['error' => 'not_found']); exit; }

    $mq = mysqli_query($con,
        "SELECT id, sender, sender_name, message, created_at
         FROM chat_messages WHERE session_id = $sid AND id > $last ORDER BY id ASC");
    $msgs = [];
    while ($m = mysqli_fetch_assoc($mq)) $msgs[] = $m;

    $bot_history = json_decode($sq['bot_history'] ?? '[]', true) ?: [];

    echo json_encode([
        'ok'          => true,
        'status'      => $sq['status'],
        'need_human'  => (int)$sq['need_human'],
        'guest_name'  => $sq['guest_name'],
        'bot_history' => $bot_history,
        'messages'    => $msgs,
    ]);
    exit;
}

// Nhân viên nhận (take) session: waiting → active (tắt hoàn toàn Lễ tân tự động)
if (isset($_POST['chat_take']) && in_array($role, ['le_tan','manager'])) {
    $sid        = (int)$_POST['session_id'];
    $staff_id   = (int)$_SESSION['staff_id'];
    $staff_name = mysqli_real_escape_string($con, $_SESSION['staff_name']);
    mysqli_query($con,
        "UPDATE chat_sessions SET status='active', staff_id=$staff_id, updated_at=NOW()
         WHERE id=$sid AND status='waiting'");
    if (mysqli_affected_rows($con) > 0) {
        mysqli_query($con,
            "INSERT INTO chat_messages (session_id, sender, sender_name, message, created_at)
             VALUES ($sid, 'staff', 'Hệ thống', 'Nhân viên lễ tân **$staff_name** đã tiếp quản cuộc trò chuyện trực tiếp cùng bạn.', NOW())");
    }
    echo json_encode(['ok' => true]);
    exit;
}

// Nhân viên gửi tin nhắn (đảm bảo chuyển sang active nếu đang waiting)
if (isset($_POST['chat_send']) && in_array($role, ['le_tan','manager'])) {
    $sid        = (int)$_POST['session_id'];
    $message    = trim($_POST['message'] ?? '');
    if (!$message) { echo json_encode(['ok' => false]); exit; }

    $staff_id   = (int)$_SESSION['staff_id'];
    $staff_name = mysqli_real_escape_string($con, $_SESSION['staff_name']);
    $msg_esc    = mysqli_real_escape_string($con, $message);
    mysqli_query($con,
        "INSERT INTO chat_messages (session_id, sender, sender_name, message, created_at)
         VALUES ($sid, 'staff', '$staff_name', '$msg_esc', NOW())");
    mysqli_query($con, "UPDATE chat_sessions SET status='active', staff_id=$staff_id, updated_at=NOW() WHERE id=$sid AND status!='closed'");
    echo json_encode(['ok' => true]);
    exit;
}

// Gợi ý câu trả lời AI cho nhân viên lễ tân thật
if (isset($_POST['chat_suggest_reply']) && in_array($role, ['le_tan','manager'])) {
    require_once(__DIR__ . '/../../ajax/ai_helper.php');
    $sid = (int)$_POST['session_id'];
    $sq  = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT cs.*, uc.name AS guest_name FROM chat_sessions cs
         JOIN user_cred uc ON uc.id = cs.user_id
         WHERE cs.id = $sid LIMIT 1"));
    if (!$sq) { echo json_encode(['ok' => false, 'msg' => 'Không tìm thấy phiên']); exit; }

    $ctx = dc_build_hotel_context($con, (int)$sq['user_id']);
    $mq  = mysqli_query($con, "SELECT sender, sender_name, message FROM chat_messages WHERE session_id = $sid ORDER BY id DESC LIMIT 8");
    $lines = [];
    if ($mq) {
        while ($m = mysqli_fetch_assoc($mq)) {
            $lines[] = ($m['sender'] === 'guest' ? 'Khách (' . $m['sender_name'] . ')' : $m['sender_name']) . ': ' . $m['message'];
        }
    }
    $lines = array_reverse($lines);
    $sys = "Bạn là trợ lý soạn tin nhắn cho nhân viên Lễ tân thật của {$ctx['hotel_name']}.\n"
        . $ctx['knowledge'] . "\n\n"
        . "Hãy viết ĐÚNG 1 câu trả lời tiếng Việt ngắn gọn, lịch sự, chuyên nghiệp để nhân viên Lễ tân gửi trực tiếp cho khách hàng (chỉ xuất nội dung tin nhắn, không thêm ngoặc kép hay giải thích).";
    $prompt = "Hội thoại gần đây:\n" . implode("\n", $lines) . "\n\nSoạn câu trả lời tiếp theo cho Lễ tân:";
    $ai = dc_groq_chat([
        ['role' => 'system', 'content' => $sys],
        ['role' => 'user',   'content' => $prompt],
    ], 240, 0.35);
    if ($ai['ok']) {
        $suggestion = trim(str_ireplace(['[NEED_HUMAN]', '[ESCALATE]'], '', $ai['reply']));
        echo json_encode(['ok' => true, 'suggestion' => $suggestion], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['ok' => false, 'msg' => 'AI đang bận, bạn vui lòng tự soạn câu trả lời nhé.']);
    }
    exit;
}

// Nhân viên đóng chat: active → closed
if (isset($_POST['chat_close']) && in_array($role, ['le_tan','manager'])) {
    $sid = (int)$_POST['session_id'];
    mysqli_query($con,
        "UPDATE chat_sessions SET status='closed', updated_at=NOW() WHERE id=$sid");
    mysqli_query($con,
        "INSERT INTO chat_messages (session_id, sender, sender_name, message, created_at)
         VALUES ($sid, 'staff', 'Hệ thống',
         'Nhân viên đã kết thúc hỗ trợ. Cảm ơn bạn! Trợ lý ảo sẽ tiếp tục hỗ trợ bạn.', NOW())");
    echo json_encode(['ok' => true]);
    exit;
}

// ── HOÀN TIỀN (lễ tân) ─────────────────────────────────────────
if (isset($_POST['get_refund_list']) && in_array($role, ['le_tan','manager'])) {
    $status = $_POST['status'] ?? 'pending';
    $search = '%' . mysqli_real_escape_string($con, $_POST['search'] ?? '') . '%';

    // Chỉ hiển thị đơn hủy có cọc (loại bỏ đơn không cọc: payment_status='no_refund')
    $deposit_filter = "AND bo.payment_status != 'no_refund'";

    $where_status = ($status === 'all')
        ? "bo.booking_status='cancelled' $deposit_filter"
        : "bo.booking_status='cancelled' AND bo.refund_status='" . mysqli_real_escape_string($con, $status) . "' $deposit_filter";

    $res = mysqli_query($con,
        "SELECT bo.booking_id, bo.order_id, bo.payment_status, bo.refund_status, bo.refund_note,
                bo.refund_amount, bo.deposit, bo.trans_amt, bo.check_in, bo.check_out, bo.datentime,
                bo.cancelled_at,
                bo.refund_bank_name, bo.refund_bank_account, bo.refund_qr_image,
                bd.user_name, bd.phonenum, bd.room_name, bd.room_no,
                uc.email
         FROM booking_order bo
         INNER JOIN booking_details bd ON bo.booking_id = bd.booking_id
         LEFT JOIN user_cred uc ON bo.user_id = uc.id
         WHERE (bo.order_id LIKE '$search' OR bd.phonenum LIKE '$search' OR bd.user_name LIKE '$search')
         AND $where_status
         ORDER BY bo.booking_id DESC");

    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        // Tính refund_amount theo chính sách nếu chưa có trong DB
        if ($r['refund_amount'] === null || $r['refund_amount'] === '') {
            $deposit        = floatval($r['deposit'] ?: $r['trans_amt']);
            $cancel_time    = new DateTime($r['cancelled_at'] ?: $r['datentime']);
            $booked_time    = new DateTime($r['datentime']);
            $checkin_time   = new DateTime($r['check_in'] . ' 15:00:00');
            $hours_to_checkin   = ($checkin_time->getTimestamp() - $cancel_time->getTimestamp()) / 3600;
            $hours_since_booked = ($cancel_time->getTimestamp() - $booked_time->getTimestamp()) / 3600;
            if ($hours_to_checkin < 0)                                        $r['refund_amount'] = 0;
            elseif ($hours_to_checkin >= 48)                                  $r['refund_amount'] = intval($deposit);
            elseif ($hours_since_booked >= 48 && $hours_since_booked <= 72)   $r['refund_amount'] = intval($deposit * 0.75);
            else                                                               $r['refund_amount'] = intval($deposit * 0.5);
            // Lưu vào DB để lần sau không tính lại
            $amt = intval($r['refund_amount']);
            mysqli_query($con, "UPDATE booking_order SET refund_amount=$amt WHERE booking_id={$r['booking_id']}");
        }

        // Đơn hoàn 0đ → tự động approved, không cần lễ tân xác nhận
        if (intval($r['refund_amount']) === 0 && $r['refund_status'] === 'pending') {
            mysqli_query($con,
                "UPDATE booking_order SET refund=1, refund_status='approved', payment_status='no_refund', refund_amount=0, refund_note='Không có tiền cọc để hoàn'
                 WHERE booking_id={$r['booking_id']} AND booking_status='cancelled'");
            $r['refund_status'] = 'approved';
            $r['refund_note']   = 'Không có tiền cọc để hoàn';
        }

        $rows[] = $r;
    }

    // Badge count cho pending (chỉ tính đơn có cọc)
    $cnt = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COUNT(*) AS c FROM booking_order WHERE booking_status='cancelled' AND refund_status='pending' AND payment_status != 'no_refund'"));

    echo json_encode(['data' => $rows, 'pending_count' => (int)($cnt['c'] ?? 0)]);
    exit;
}

if (isset($_POST['approve_refund']) && in_array($role, ['le_tan','manager'])) {
    $bid = (int)($_POST['booking_id'] ?? 0);
    // Tính refund_amount theo chính sách
    $bq  = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT check_in, datentime, cancelled_at, deposit, trans_amt FROM booking_order WHERE booking_id=$bid AND booking_status='cancelled' LIMIT 1"));
    $refund_amount = 0;
    if ($bq) {
        $deposit        = floatval($bq['deposit'] ?: $bq['trans_amt']);
        $cancel_time    = new DateTime($bq['cancelled_at'] ?: $bq['datentime']);
        $booked_time    = new DateTime($bq['datentime']);
        $checkin_time   = new DateTime($bq['check_in'] . ' 15:00:00');
        $hours_to_checkin   = ($checkin_time->getTimestamp() - $cancel_time->getTimestamp()) / 3600;
        $hours_since_booked = ($cancel_time->getTimestamp() - $booked_time->getTimestamp()) / 3600;
        // Quá giờ check-in (15:00 ngày check-in) → không hoàn
        if ($hours_to_checkin < 0)                                        $refund_amount = 0;
        elseif ($hours_to_checkin >= 48)                                  $refund_amount = intval($deposit);
        elseif ($hours_since_booked >= 48 && $hours_since_booked <= 72)   $refund_amount = intval($deposit * 0.75);
        else                                                               $refund_amount = intval($deposit * 0.5);
    }
    // 0đ → đánh dấu no_refund thay vì refunded
    $pay_status = ($refund_amount === 0) ? 'no_refund' : 'refunded';
    $refund_note_val = ($refund_amount === 0) ? 'Không có tiền cọc để hoàn' : '';
    $note_sql = $refund_note_val ? ", refund_note='$refund_note_val'" : '';
    mysqli_query($con,
        "UPDATE booking_order SET refund=1, refund_status='approved', payment_status='$pay_status', refund_amount=$refund_amount $note_sql
         WHERE booking_id=$bid AND booking_status='cancelled'");
    echo json_encode(['status' => 1, 'refund_amount' => $refund_amount]);
    exit;
}

if (isset($_POST['reject_refund']) && in_array($role, ['le_tan','manager'])) {
    $bid  = (int)($_POST['booking_id'] ?? 0);
    $note = mysqli_real_escape_string($con, trim($_POST['note'] ?? ''));
    mysqli_query($con,
        "UPDATE booking_order SET refund_status='rejected', refund_note='$note'
         WHERE booking_id=$bid AND booking_status='cancelled'");
    echo json_encode(['status' => 1]);
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// HÓA ĐƠN TỔNG HỢP
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_invoice']) && in_array($role, ['le_tan','manager'])) {
    $search = '%' . mysqli_real_escape_string($con, $_POST['search'] ?? '') . '%';
    $status_filter = $_POST['status'] ?? 'all'; // all | checked_out | booked

    $where_status = "bo.booking_status IN('booked','checked_out')";
    if ($status_filter === 'checked_out') $where_status = "bo.booking_status='checked_out'";
    if ($status_filter === 'booked')      $where_status = "bo.booking_status='booked'";

    $res = mysqli_query($con,
        "SELECT bo.booking_id, bo.order_id, bo.check_in, bo.check_out, bo.booking_status,
                bo.deposit, bo.trans_amt, bo.payment_status AS pay_status,
                bo.datentime, bo.arrival,
                bd.user_name, bd.phonenum, bd.room_name, bd.room_no, bd.price AS room_price, bd.total_pay AS room_total,
                uc.email
         FROM booking_order bo
         INNER JOIN booking_details bd ON bo.booking_id = bd.booking_id
         LEFT JOIN user_cred uc ON bo.user_id = uc.id
         WHERE ($where_status)
           AND (bo.order_id LIKE '$search' OR bd.user_name LIKE '$search' OR bd.phonenum LIKE '$search')
         ORDER BY bo.booking_id DESC
         LIMIT 60");

    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $bid = (int)$r['booking_id'];

        // Đồ ăn — chỉ tính đơn đã giao, không phải cancelled
        $food_res = mysqli_query($con,
            "SELECT SUM(total_amount) AS food_total,
                    SUM(CASE WHEN payment_status='paid' THEN total_amount ELSE 0 END) AS food_paid,
                    SUM(CASE WHEN payment_status='unpaid' AND payment_method='checkout' THEN total_amount ELSE 0 END) AS food_pending_checkout,
                    COUNT(*) AS food_count
             FROM food_orders
             WHERE booking_id=$bid AND status NOT IN('cancelled')");
        $food = mysqli_fetch_assoc($food_res);
        $r['food_total']            = (int)($food['food_total'] ?? 0);
        $r['food_paid']             = (int)($food['food_paid'] ?? 0);
        $r['food_pending_checkout'] = (int)($food['food_pending_checkout'] ?? 0);
        $r['food_count']            = (int)($food['food_count'] ?? 0);

        // Bồi thường vật dụng
        $charge_res = mysqli_query($con,
            "SELECT SUM(total_charge) AS charge_total,
                    SUM(CASE WHEN payment_status='paid' THEN total_charge ELSE 0 END) AS charge_paid
             FROM booking_item_charges
             WHERE booking_id=$bid");
        $charge = mysqli_fetch_assoc($charge_res);
        $r['charge_total'] = (int)($charge['charge_total'] ?? 0);
        $r['charge_paid']  = (int)($charge['charge_paid'] ?? 0);

        // Tính tiền phòng thực tế:
        // - Đã trả phòng: dùng total_pay gốc (đã tính đúng số đêm)
        // - Đang ở: tính số đêm đã ở thực tế (từ check_in đến hôm nay), không tính đêm tương lai
        if ($r['booking_status'] === 'checked_out') {
            $room_total_calc = (int)$r['room_total'];
        } else {
            $ci = strtotime($r['check_in']);
            $co = strtotime($r['check_out']);
            $today = strtotime(date('Y-m-d'));
            $nights_stayed = max(0, (int)(($today - $ci) / 86400));
            $nights_total  = max(1, (int)(($co - $ci) / 86400));
            if ($nights_stayed >= $nights_total) {
                // Đã đủ ngày hoặc quá hạn → dùng total_pay gốc
                $room_total_calc = (int)$r['room_total'];
            } else {
                // Đang ở chưa đến ngày trả → chỉ tính đêm đã ở
                $room_total_calc = $nights_stayed * (int)$r['room_price'];
            }
        }
        $r['room_total_calc'] = $room_total_calc;

        // Tổng hóa đơn
        $r['grand_total'] = $room_total_calc + $r['food_total'] + $r['charge_total'];
        // room_paid: đã trả phòng → mặc định đã thu đủ tiền phòng (thu tiền mặt khi check-in)
        // Đang ở mà có cọc/paid → tính theo payment_status
        $pay_st_inv = $r['pay_status'] ?? '';
        if ($r['booking_status'] === 'checked_out') {
            $room_paid_inv = $room_total_calc;
        } else {
            $room_paid_inv = in_array($pay_st_inv, ['deposited','paid']) ? (int)$r['room_total'] : 0;
        }
        $r['grand_paid']  = $room_paid_inv + $r['food_paid'] + $r['charge_paid'];
        $r['grand_due']   = max(0, $r['grand_total'] - $r['grand_paid']);

        $rows[] = $r;
    }

    echo json_encode(['data' => $rows]);
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// MANAGER: chấm công nhân viên theo ngày
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_worklog']) && $role === 'manager') {
    $date = mysqli_real_escape_string($con, $_POST['date'] ?? date('Y-m-d'));
    $q = mysqli_query($con,
        "SELECT stl.*, s.full_name, s.role, s.username
         FROM staff_task_log stl JOIN staff s ON s.id=stl.staff_id
         WHERE DATE(stl.done_at)='$date' ORDER BY stl.done_at DESC");
    $rows = []; while ($r = mysqli_fetch_assoc($q)) $rows[] = $r;
    $summary = [];
    foreach ($rows as $r) {
        $s = $r['staff_id'];
        if (!isset($summary[$s])) $summary[$s] = ['staff_id'=>$s,'full_name'=>$r['full_name'],'role'=>$r['role'],'username'=>$r['username'],'total'=>0,'cleaning'=>0,'food'=>0,'checkin'=>0,'checkout'=>0];
        $summary[$s]['total']++; $summary[$s][$r['task_type']]++;
    }
    echo json_encode(['data'=>$rows,'summary'=>array_values($summary)]);
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// MANAGER: gán task dọn phòng cho nhân viên cụ thể
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['assign_cleaning']) && in_array($role, ['manager','le_tan'])) {
    $task_id  = (int)$_POST['task_id'];
    $staff_id = (int)$_POST['staff_id'];
    echo mysqli_query($con, "UPDATE cleaning_tasks SET assigned_to=$staff_id WHERE id=$task_id") ? '1' : '0';
    exit;
}

// ── Lấy danh sách NV dọn phòng để gán task
if (isset($_POST['get_cleaning_staff']) && in_array($role, ['manager','le_tan'])) {
    $q = mysqli_query($con, "SELECT id, full_name FROM staff WHERE role='nhan_vien' AND status=1 ORDER BY full_name");
    $rows = []; while ($r = mysqli_fetch_assoc($q)) $rows[] = $r;
    echo json_encode(['data'=>$rows]);
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// MANAGER: báo cáo ngày
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_daily_report']) && $role === 'manager') {
    $date = mysqli_real_escape_string($con, $_POST['date'] ?? date('Y-m-d'));
    $checkins = [];
    $q = mysqli_query($con,
        "SELECT bo.booking_id, bo.order_id, bo.check_in, bo.check_out,
                uc.name user_name, uc.phonenum, r.name room_name, bd.room_no,
                COALESCE(bd.total_pay,0) total_pay, bo.payment_status, s.full_name staff_name
         FROM booking_order bo
         JOIN user_cred uc ON uc.id=bo.user_id JOIN rooms r ON r.id=bo.room_id
         LEFT JOIN booking_details bd ON bd.booking_id=bo.booking_id
         LEFT JOIN staff_task_log stl ON stl.ref_id=bo.booking_id AND stl.task_type='checkin' AND DATE(stl.done_at)='$date'
         LEFT JOIN staff s ON s.id=stl.staff_id
         WHERE DATE(bo.check_in)='$date' AND bo.arrival=1 ORDER BY bo.booking_id DESC");
    while ($r = mysqli_fetch_assoc($q)) { $r['total_pay']=number_format($r['total_pay'],0,',','.'); $r['check_in']=date('d-m-Y',strtotime($r['check_in'])); $r['check_out']=date('d-m-Y',strtotime($r['check_out'])); $checkins[]=$r; }

    $checkouts = [];
    $q = mysqli_query($con,
        "SELECT bo.booking_id, bo.order_id, bo.check_in, bo.check_out,
                uc.name user_name, uc.phonenum, r.name room_name, bd.room_no,
                COALESCE(bd.total_pay,0) total_pay, bo.payment_status, s.full_name staff_name
         FROM booking_order bo
         JOIN user_cred uc ON uc.id=bo.user_id JOIN rooms r ON r.id=bo.room_id
         LEFT JOIN booking_details bd ON bd.booking_id=bo.booking_id
         LEFT JOIN staff_task_log stl ON stl.ref_id=bo.booking_id AND stl.task_type='checkout' AND DATE(stl.done_at)='$date'
         LEFT JOIN staff s ON s.id=stl.staff_id
         WHERE bo.booking_status='checked_out' AND DATE(stl.done_at)='$date' ORDER BY bo.booking_id DESC");
    while ($r = mysqli_fetch_assoc($q)) { $r['total_pay']=number_format($r['total_pay'],0,',','.'); $r['check_in']=date('d-m-Y',strtotime($r['check_in'])); $r['check_out']=date('d-m-Y',strtotime($r['check_out'])); $checkouts[]=$r; }

    $food_orders = []; $food_total = 0;
    $q = mysqli_query($con,
        "SELECT fo.id, fo.room_no, fo.total_amount, fo.status, fo.datentime, fo.items_json,
                uc.name user_name, s.full_name staff_name
         FROM food_orders fo LEFT JOIN user_cred uc ON uc.id=fo.user_id LEFT JOIN staff s ON s.id=fo.assigned_to
         WHERE DATE(fo.datentime)='$date' ORDER BY fo.datentime DESC");
    while ($r = mysqli_fetch_assoc($q)) { $food_total+=floatval($r['total_amount']); $r['total_amount']=number_format($r['total_amount'],0,',','.'); $r['items']=json_decode($r['items_json']??'[]',true)?:[]; unset($r['items_json']); $food_orders[]=$r; }

    $cleaning = [];
    $q = mysqli_query($con,
        "SELECT ct.id,ct.room_no,ct.room_name,ct.status,ct.created_at,ct.done_at,s.full_name staff_name
         FROM cleaning_tasks ct LEFT JOIN staff s ON s.id=ct.assigned_to
         WHERE DATE(ct.created_at)='$date' ORDER BY ct.created_at DESC");
    while ($r = mysqli_fetch_assoc($q)) $cleaning[]=$r;

    $rev_checkout = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT COALESCE(SUM(bd.total_pay),0) total FROM staff_task_log stl
         JOIN booking_details bd ON bd.booking_id=stl.ref_id
         WHERE stl.task_type='checkout' AND DATE(stl.done_at)='$date'"))['total'];

    echo json_encode(['date'=>$date,'checkins'=>$checkins,'checkouts'=>$checkouts,'food_orders'=>$food_orders,'cleaning'=>$cleaning,
        'summary'=>['checkin_count'=>count($checkins),'checkout_count'=>count($checkouts),'food_count'=>count($food_orders),
            'food_total'=>number_format($food_total,0,',','.'),'clean_count'=>count($cleaning),
            'clean_done'=>count(array_filter($cleaning,fn($c)=>$c['status']==='done')),
            'rev_checkout'=>number_format($rev_checkout,0,',','.')]]);
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// LỄ TÂN & MANAGER: danh sách yêu cầu đổi ngày (date_change)
// ══════════════════════════════════════════════════════════════════════
if (isset($_POST['get_date_changes']) && in_array($role, ['le_tan','manager'])) {
    $status_filter = $_POST['status'] ?? 'pending';
    $allowed = ['pending','approved','rejected','all'];
    if (!in_array($status_filter, $allowed)) $status_filter = 'pending';
    $where_status = $status_filter === 'all' ? "" : "AND bcr.status = '$status_filter'";

    $q = mysqli_query($con,
        "SELECT bcr.id AS req_id, bcr.booking_id, bcr.new_checkin, bcr.new_checkout, bcr.new_total, bcr.datentime, bcr.status,
                uc.name user_name, uc.phonenum,
                r.name room_name, r.price room_price,
                bd.room_no,
                bo.check_in original_checkin, bo.check_out original_checkout,
                bo.arrival
         FROM booking_change_requests bcr
         JOIN booking_order bo ON bo.booking_id = bcr.booking_id
         JOIN user_cred uc ON uc.id = bcr.user_id
         JOIN rooms r ON r.id = bo.room_id
         LEFT JOIN booking_details bd ON bd.booking_id = bcr.booking_id
         WHERE bcr.request_type = 'date_change' $where_status
         ORDER BY bcr.datentime DESC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $orig_co   = new DateTime($r['original_checkout']);
        $new_co    = new DateTime($r['new_checkout']);
        $orig_ci   = new DateTime($r['original_checkin']);
        $new_ci    = new DateTime($r['new_checkin']);
        $extra_days = $orig_co->diff($new_co)->days * ($new_co > $orig_co ? 1 : -1);
        $extra_amt  = (int)$r['room_price'] * $extra_days;
        $r['original_checkin']  = date('d-m-Y', strtotime($r['original_checkin']));
        $r['original_checkout'] = date('d-m-Y', strtotime($r['original_checkout']));
        $r['new_checkin']  = date('d-m-Y', strtotime($r['new_checkin']));
        $r['new_checkout'] = date('d-m-Y', strtotime($r['new_checkout']));
        $r['new_total']    = number_format($r['new_total'], 0, ',', '.');
        $r['extra_days']   = $extra_days;
        $r['extra_amt']    = number_format(abs($extra_amt), 0, ',', '.');
        $r['extra_sign']   = $extra_amt >= 0 ? '+' : '-';
        $rows[] = $r;
    }
    echo json_encode(['data' => $rows, 'count' => count($rows)]);
    exit;
}

// Lễ tân/manager duyệt hoặc từ chối đổi ngày
if (isset($_POST['approve_date_change']) && in_array($role, ['le_tan','manager'])) {
    $req_id = intval($_POST['req_id'] ?? 0);
    $action = trim($_POST['action'] ?? '');
    if (!$req_id || !in_array($action, ['approve','reject'])) {
        echo json_encode(['status'=>0,'msg'=>'Thông tin không hợp lệ.']); exit;
    }
    // Lấy thông tin yêu cầu
    $req = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT * FROM booking_change_requests WHERE id=$req_id AND request_type='date_change' AND status='pending'"));
    if (!$req) { echo json_encode(['status'=>0,'msg'=>'Yêu cầu không tồn tại hoặc đã xử lý.']); exit; }

    if ($action === 'approve') {
        // Lấy thông tin booking gốc để kiểm tra phòng trống
        $bk_data = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT room_id FROM booking_order WHERE booking_id={$req['booking_id']}"));
        $avail = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT COUNT(*) total FROM booking_order
             WHERE booking_status='booked' AND room_id={$bk_data['room_id']}
               AND booking_id!={$req['booking_id']}
               AND check_out > '{$req['new_checkin']}' AND check_in < '{$req['new_checkout']}'"));
        $qty_data = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT quantity FROM rooms WHERE id={$bk_data['room_id']}"));
        if (($qty_data['quantity'] - (int)$avail['total']) <= 0) {
            echo json_encode(['status'=>0,'msg'=>'Phòng đã bị đặt trong khoảng thời gian mới. Không thể duyệt.']); exit;
        }
        // Cập nhật booking_order (trans_amt là tổng tiền) và booking_details
        mysqli_query($con,
            "UPDATE booking_order SET check_in='{$req['new_checkin']}', check_out='{$req['new_checkout']}', trans_amt={$req['new_total']}
             WHERE booking_id={$req['booking_id']}");
        mysqli_query($con,
            "UPDATE booking_details SET total_pay={$req['new_total']} WHERE booking_id={$req['booking_id']}");
        mysqli_query($con,
            "UPDATE booking_change_requests SET status='approved' WHERE id=$req_id");
        echo json_encode(['status'=>1,'msg'=>'Đã duyệt yêu cầu đổi ngày.']);
    } else {
        mysqli_query($con,
            "UPDATE booking_change_requests SET status='rejected' WHERE id=$req_id");
        echo json_encode(['status'=>1,'msg'=>'Đã từ chối yêu cầu đổi ngày.']);
    }
    exit;
}

// LỄ TÂN: lấy danh sách vật dụng
if (isset($_POST['get_items_lt']) && in_array($role, ['le_tan','manager'])) {
    $q = mysqli_query($con, "SELECT id, name, default_charge AS price FROM hotel_items WHERE status=1 ORDER BY name");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) $rows[] = $r;
    echo json_encode(['data' => $rows]);
    exit;
}

// LỄ TÂN: thêm khoản bồi thường
if (isset($_POST['add_charge_lt']) && in_array($role, ['le_tan','manager'])) {
    $booking_id  = (int)($_POST['booking_id'] ?? 0);
    $item_id     = (int)($_POST['item_id'] ?? 0);
    $quantity    = max(1, (int)($_POST['quantity'] ?? 1));
    $unit_charge = max(0, (int)($_POST['unit_charge'] ?? 0));
    $damage_type = in_array(($_POST['damage_type'] ?? ''), ['lost','damaged']) ? $_POST['damage_type'] : 'damaged';
    $note        = mysqli_real_escape_string($con, $_POST['note'] ?? '');

    $bq = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT booking_id FROM booking_order WHERE booking_id=$booking_id AND booking_status='checked_out' LIMIT 1"));
    $iq = $item_id > 0
        ? mysqli_fetch_assoc(mysqli_query($con, "SELECT name FROM hotel_items WHERE id=$item_id AND status=1 LIMIT 1"))
        : null;

    if (!$bq) { echo json_encode(['status'=>0,'msg'=>'Đơn không hợp lệ hoặc chưa trả phòng']); exit; }

    $item_name = $iq ? mysqli_real_escape_string($con, $iq['name']) : mysqli_real_escape_string($con, $_POST['custom_name'] ?? 'Khác');
    $total = $quantity * $unit_charge;

    $ok = mysqli_query($con,
        "INSERT INTO booking_item_charges (booking_id, item_id, item_name, damage_type, quantity, unit_charge, total_charge, note)
         VALUES ($booking_id, " . ($item_id ?: 'NULL') . ", '$item_name', '$damage_type', $quantity, $unit_charge, $total, '$note')");
    echo json_encode(['status' => $ok ? 1 : 0, 'msg' => $ok ? 'Đã thêm bồi thường' : 'Lỗi thêm bồi thường']);
    exit;
}

// LỄ TÂN: lấy danh sách bồi thường của 1 booking
if (isset($_POST['get_charge_list']) && in_array($role, ['le_tan','manager'])) {
    $bid = (int)($_POST['booking_id'] ?? 0);
    $res = mysqli_query($con,
        "SELECT id, item_name, damage_type, quantity, unit_charge, total_charge,
                note, payment_status
         FROM booking_item_charges
         WHERE booking_id=$bid
         ORDER BY id ASC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
    echo json_encode(['data' => $rows]);
    exit;
}

// LỄ TÂN: xác nhận đã thu tiền bồi thường (bằng tay)
if (isset($_POST['confirm_charge_lt']) && in_array($role, ['le_tan','manager'])) {
    $charge_id = (int)($_POST['charge_id'] ?? 0);
    $bid       = (int)($_POST['booking_id'] ?? 0);
    if (!$charge_id || !$bid) { echo json_encode(['status'=>0,'msg'=>'Thiếu tham số']); exit; }
    $ok = mysqli_query($con,
        "UPDATE booking_item_charges SET payment_status='paid', paid_at=NOW()
         WHERE id=$charge_id AND booking_id=$bid AND payment_status != 'waived'");
    echo json_encode([
        'status' => ($ok && mysqli_affected_rows($con) > 0) ? 1 : 0,
        'affected' => mysqli_affected_rows($con),
        'charge_id' => $charge_id,
        'bid' => $bid
    ]);
    exit;
}

echo json_encode(['error'=>'invalid_action']);
?>