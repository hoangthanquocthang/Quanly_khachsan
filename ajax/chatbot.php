<?php
/**
 * DawnChill Chatbot - Nâng cấp: biết rõ từng phòng trống/bận/đang dọn
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

if (!isset($con)) require_once(__DIR__ . '/../admin/inc/db_config.php');
if (session_status() === PHP_SESSION_NONE) session_start();

$logged_in = isset($_SESSION['login']) && $_SESSION['login'] == true;
$user_id   = $logged_in ? (int)$_SESSION['uId'] : 0;

$raw     = file_get_contents('php://input');
$input   = json_decode($raw, true);
$message = trim($input['message'] ?? '');
$history = $input['history'] ?? [];

// ═══════════════════════════════════════════════════════════════
// HELPER: Lấy trạng thái chi tiết từng số phòng
// ═══════════════════════════════════════════════════════════════
function getRoomStatusDetail($con, $check_date = null) {
    if (!$check_date) $check_date = date('Y-m-d');

    // 1. Lấy tất cả số phòng vật lý
    $all_numbers = [];
    $q = mysqli_query($con, "
        SELECT rn.id, rn.room_id, rn.room_no, rn.status AS rn_status, r.name AS room_type, r.price, r.adult
        FROM room_numbers rn
        JOIN rooms r ON r.id = rn.room_id
        WHERE r.removed = 0 AND r.status = 1 AND rn.status = 1
        ORDER BY r.price ASC, rn.room_no ASC
    ");
    while ($row = mysqli_fetch_assoc($q)) {
        $all_numbers[$row['room_no']] = array_merge($row, ['state' => 'available']);
    }

    // 2. Đánh dấu phòng đang có khách (booked + check_in <= date < check_out)
    $q2 = mysqli_query($con, "
        SELECT bd.room_no, bo.check_in, bo.check_out, bo.arrival,
               bo.booking_id, uc.name AS guest_name
        FROM booking_order bo
        JOIN booking_details bd ON bd.booking_id = bo.booking_id
        JOIN user_cred uc ON uc.id = bo.user_id
        WHERE bo.booking_status = 'booked'
          AND bo.check_in <= '$check_date'
          AND bo.check_out > '$check_date'
          AND bd.room_no != ''
    ");
    while ($row = mysqli_fetch_assoc($q2)) {
        $rno = $row['room_no'];
        if (isset($all_numbers[$rno])) {
            $all_numbers[$rno]['state']       = ($row['arrival'] == 1) ? 'occupied' : 'booked_upcoming';
            $all_numbers[$rno]['booking_id']  = $row['booking_id'];
            $all_numbers[$rno]['check_in']    = $row['check_in'];
            $all_numbers[$rno]['check_out']   = $row['check_out'];
            $all_numbers[$rno]['guest_name']  = $row['guest_name'];
            $all_numbers[$rno]['arrival']     = $row['arrival'];
        }
    }

    // 3. Đánh dấu phòng đang chờ dọn (cleaning_tasks pending/in_progress)
    $q3 = mysqli_query($con, "
        SELECT room_no, status AS clean_status
        FROM cleaning_tasks
        WHERE status IN ('pending', 'in_progress')
        ORDER BY created_at DESC
    ");
    while ($row = mysqli_fetch_assoc($q3)) {
        $rno = $row['room_no'];
        if (isset($all_numbers[$rno]) && $all_numbers[$rno]['state'] === 'available') {
            $all_numbers[$rno]['state']       = 'cleaning';
            $all_numbers[$rno]['clean_status'] = $row['clean_status'];
        }
    }

    // 4. Đánh dấu phòng có booking check-in HÔM NAY chưa arrival
    $q4 = mysqli_query($con, "
        SELECT bd.room_no, bo.booking_id, bo.check_in, bo.check_out, uc.name AS guest_name
        FROM booking_order bo
        JOIN booking_details bd ON bd.booking_id = bo.booking_id
        JOIN user_cred uc ON uc.id = bo.user_id
        WHERE bo.booking_status = 'booked'
          AND bo.arrival = 0
          AND DATE(bo.check_in) = '$check_date'
          AND bd.room_no != ''
    ");
    while ($row = mysqli_fetch_assoc($q4)) {
        $rno = $row['room_no'];
        if (isset($all_numbers[$rno]) && $all_numbers[$rno]['state'] === 'available') {
            $all_numbers[$rno]['state']      = 'checkin_today';
            $all_numbers[$rno]['booking_id'] = $row['booking_id'];
            $all_numbers[$rno]['check_in']   = $row['check_in'];
            $all_numbers[$rno]['check_out']  = $row['check_out'];
            $all_numbers[$rno]['guest_name'] = $row['guest_name'];
        }
    }

    return $all_numbers;
}

// ═══════════════════════════════════════════════════════════════
// HELPER: Format bảng trạng thái phòng cho chatbot
// ═══════════════════════════════════════════════════════════════
function formatRoomAvailability($con, $check_date = null, $show_detail = false) {
    if (!$check_date) $check_date = date('Y-m-d');
    $rooms_detail = getRoomStatusDetail($con, $check_date);

    // Group theo loại phòng
    $by_type = [];
    foreach ($rooms_detail as $rno => $info) {
        $type = $info['room_type'];
        if (!isset($by_type[$type])) {
            $by_type[$type] = ['price' => $info['price'], 'adult' => $info['adult'], 'rooms' => []];
        }
        $by_type[$type]['rooms'][$rno] = $info;
    }

    $output = "**Tình trạng phòng ngày {$check_date}:**\n\n";

    foreach ($by_type as $type_name => $data) {
        $price_fmt = number_format($data['price'], 0, ',', '.');
        $rooms = $data['rooms'];
        $available = array_filter($rooms, fn($r) => $r['state'] === 'available');
        $occupied  = array_filter($rooms, fn($r) => $r['state'] === 'occupied');
        $cleaning  = array_filter($rooms, fn($r) => $r['state'] === 'cleaning');
        $checkin_today = array_filter($rooms, fn($r) => $r['state'] === 'checkin_today');
        $booked_upcoming = array_filter($rooms, fn($r) => $r['state'] === 'booked_upcoming');
        $total = count($rooms);
        $avail_count = count($available);

        $status_label = $avail_count > 0 ? "[Còn phòng]" : "[Hết phòng]";
        $output .= "{$status_label} **{$type_name}** — {$price_fmt}đ/đêm, {$data['adult']} người\n";
        $output .= "   Trống: **{$avail_count}/{$total}** phòng";

        if (count($occupied)) $output .= " | Có khách: " . count($occupied);
        if (count($cleaning)) $output .= " | Đang dọn: " . count($cleaning);
        if (count($checkin_today)) $output .= " | Check-in hôm nay: " . count($checkin_today);

        if ($show_detail && count($rooms) > 0) {
            $output .= "\n";
            foreach ($rooms as $rno => $info) {
                switch ($info['state']) {
                    case 'available':
                        $output .= "   • Phòng {$rno}: Trống\n";
                        break;
                    case 'occupied':
                        $co = $info['check_out'] ?? '';
                        $output .= "   • Phòng {$rno}: Có khách (checkout: {$co})\n";
                        break;
                    case 'cleaning':
                        $cs = ($info['clean_status'] ?? '') === 'in_progress' ? 'đang dọn' : 'chờ dọn';
                        $output .= "   • Phòng {$rno}: {$cs}\n";
                        break;
                    case 'checkin_today':
                        $output .= "   • Phòng {$rno}: Có khách check-in hôm nay\n";
                        break;
                    case 'booked_upcoming':
                        $ci = $info['check_in'] ?? '';
                        $output .= "   • Phòng {$rno}: Đã đặt (check-in: {$ci})\n";
                        break;
                }
            }
        } else {
            // Liệt kê số phòng trống nếu không quá nhiều
            if ($avail_count > 0 && $avail_count <= 8) {
                $nos = array_keys($available);
                $output .= " (Phòng " . implode(', ', $nos) . ")";
            }
            $output .= "\n";
        }
        $output .= "\n";
    }

    return $output;
}

// ═══════════════════════════════════════════════════════════════
// ACTION: Thực hiện đặt phòng sau khi user xác nhận
// ═══════════════════════════════════════════════════════════════
if (isset($input['action']) && $input['action'] === 'book') {
    if (!$logged_in) { echo json_encode(['reply'=>'Bạn cần đăng nhập để đặt phòng.']); exit; }

    $room_id   = intval($input['room_id'] ?? 0);
    $check_in  = $input['check_in'] ?? '';
    $check_out = $input['check_out'] ?? '';

    $uq = select("SELECT name, phonenum, address FROM user_cred WHERE id=? LIMIT 1", [$user_id], 'i');
    $ur = $uq ? mysqli_fetch_assoc($uq) : [];
    $u_name    = $ur['name']    ?? 'N/A';
    $u_phone   = $ur['phonenum']?? 'N/A';
    $u_address = $ur['address'] ?? 'N/A';

    if (!$room_id || !$check_in || !$check_out) { echo json_encode(['reply'=>'Thiếu thông tin.']); exit; }

    try { $ci = new DateTime($check_in); $co = new DateTime($check_out); }
    catch(Exception $e) { echo json_encode(['reply'=>'Ngày không hợp lệ.']); exit; }
    if ($ci >= $co) { echo json_encode(['reply'=>'Ngày check-out phải sau check-in.']); exit; }

    $room_res = select("SELECT * FROM rooms WHERE id=? AND status=1 AND removed=0 LIMIT 1", [$room_id], 'i');
    if (!$room_res || mysqli_num_rows($room_res)==0) { echo json_encode(['reply'=>'Phòng không tồn tại.']); exit; }
    $room = mysqli_fetch_assoc($room_res);

    $tb = mysqli_fetch_assoc(select(
        "SELECT COUNT(*) AS total FROM booking_order WHERE booking_status='booked' AND room_id=? AND check_out>? AND check_in<?",
        [$room_id,$check_in,$check_out],'iss'
    ));
    if (($room['quantity'] - $tb['total']) <= 0) { echo json_encode(['reply'=>'Phòng đã hết chỗ.']); exit; }

    // Lấy số phòng vật lý còn trống trong khoảng ngày đó
    $booked_nos_res = mysqli_query($con,
        "SELECT bd.room_no FROM booking_order bo
         INNER JOIN booking_details bd ON bo.booking_id=bd.booking_id
         WHERE bo.room_id=$room_id AND bo.booking_status='booked'
         AND bo.check_out>'$check_in' AND bo.check_in<'$check_out' AND bd.room_no!=''");
    $booked_nos = [];
    while($r=mysqli_fetch_assoc($booked_nos_res)) $booked_nos[]=$r['room_no'];

    // Loại trừ phòng đang trong cleaning tasks (pending/in_progress) nếu check-in là hôm nay
    $cleaning_nos = [];
    if ($check_in === date('Y-m-d')) {
        $cq = mysqli_query($con,
            "SELECT room_no FROM cleaning_tasks
             WHERE status IN ('pending','in_progress')
             AND room_no IN (SELECT room_no FROM room_numbers WHERE room_id=$room_id AND status=1)");
        while($r=mysqli_fetch_assoc($cq)) $cleaning_nos[]=$r['room_no'];
    }

    $all_nos_res = mysqli_query($con,"SELECT room_no FROM room_numbers WHERE room_id=$room_id AND status=1 ORDER BY room_no ASC");
    $assigned_no = '';
    while($r=mysqli_fetch_assoc($all_nos_res)) {
        if (!in_array($r['room_no'],$booked_nos) && !in_array($r['room_no'],$cleaning_nos)) {
            $assigned_no=$r['room_no']; break;
        }
    }
    // Fallback: nếu tất cả đang dọn thì vẫn gán (sẽ dọn xong trước check-in)
    if (!$assigned_no && !empty($cleaning_nos)) {
        $all_nos_res2 = mysqli_query($con,"SELECT room_no FROM room_numbers WHERE room_id=$room_id AND status=1 ORDER BY room_no ASC");
        while($r=mysqli_fetch_assoc($all_nos_res2)) {
            if (!in_array($r['room_no'],$booked_nos)) { $assigned_no=$r['room_no']; break; }
        }
    }

    $days      = $ci->diff($co)->days;
    $total_pay = $room['price'] * $days;
    $order_id  = 'CB_'.$user_id.'_'.random_int(11111,9999999);

    insert("INSERT INTO booking_order (user_id,room_id,check_in,check_out,booking_status,order_id,trans_amt,trans_status,trans_resp_msg,arrival) VALUES (?,?,?,?,?,?,?,?,?,?)",
        [$user_id,$room_id,$check_in,$check_out,'booked',$order_id,$total_pay,'TXN_SUCCESS','Đặt qua chatbot',0],'iissssissi');
    $booking_id = mysqli_insert_id($con);

    insert("INSERT INTO booking_details (booking_id,room_name,price,total_pay,room_no,user_name,phonenum,address) VALUES (?,?,?,?,?,?,?,?)",
        [$booking_id,$room['name'],$room['price'],$total_pay,$assigned_no,$u_name,$u_phone,$u_address],'isssssss');

    $fmt_total = number_format($total_pay,0,',','.');
    $fmt_price = number_format($room['price'],0,',','.');
    $no_text   = $assigned_no ? "\nSố phòng: **{$assigned_no}**" : '';

    echo json_encode([
        'reply' => "**Đặt phòng thành công!**\n\nPhòng: **{$room['name']}**{$no_text}\nCheck-in: **{$check_in}**\nCheck-out: **{$check_out}**\nSố đêm: **{$days}**\n{$fmt_price}đ/đêm → Tổng: **{$fmt_total}đ**\n\nMã đặt phòng: `#{$booking_id}`. Xem tại [Lịch sử đặt phòng](bookings.php).",
        'booked' => true, 'booking_id' => $booking_id
    ], JSON_UNESCAPED_UNICODE);
    exit;
}


// ═══════════════════════════════════════════════════════════════
// ACTION: Đặt món ăn
// ═══════════════════════════════════════════════════════════════
if (isset($input['action']) && $input['action'] === 'order_food') {
    if (!$logged_in) { echo json_encode(['reply'=>'Bạn cần đăng nhập để đặt món.']); exit; }

    $cart    = $input['cart'] ?? [];
    $room_no = trim($input['room_no'] ?? '');
    $note    = trim($input['note'] ?? '');

    if (empty($cart)) { echo json_encode(['reply'=>'Giỏ hàng trống.']); exit; }

    $items_clean = [];
    $total = 0;
    foreach ($cart as $c) {
        $item_id = (int)($c['id'] ?? 0);
        $qty     = max(1, (int)($c['qty'] ?? 1));
        $r = mysqli_fetch_assoc(select("SELECT id,name,price FROM food_items WHERE id=? AND status=1 LIMIT 1", [$item_id], 'i'));
        if (!$r) continue;
        $subtotal = $r['price'] * $qty;
        $total += $subtotal;
        $items_clean[] = ['id'=>$r['id'],'name'=>$r['name'],'price'=>$r['price'],'qty'=>$qty,'subtotal'=>$subtotal];
    }
    if (empty($items_clean)) { echo json_encode(['reply'=>'Món không hợp lệ.']); exit; }

    $booking_id = null;
    $active = mysqli_fetch_assoc(select(
        "SELECT booking_id FROM booking_order WHERE user_id=? AND booking_status='booked' AND arrival=1 ORDER BY booking_id DESC LIMIT 1",
        [$user_id], 'i'
    ));
    if ($active) $booking_id = $active['booking_id'];

    $res = insert(
        "INSERT INTO food_orders(user_id,booking_id,room_no,items_json,total_amount,note) VALUES(?,?,?,?,?,?)",
        [$user_id, $booking_id, $room_no, json_encode($items_clean, JSON_UNESCAPED_UNICODE), $total, $note],
        'iissss'
    );

    if ($res) {
        $fmt_total = number_format($total, 0, ',', '.');
        $list_text = implode(', ', array_map(fn($i) => $i['name'].' x'.$i['qty'], $items_clean));
        $room_text = $room_no ? "\nGiao đến phòng: **{$room_no}**" : '';
        $note_text = $note    ? "\nGhi chú: {$note}" : '';
        echo json_encode([
            'reply' => "**Đặt món thành công!**\n\n{$list_text}{$room_text}{$note_text}\nTổng: **{$fmt_total}đ**\n\nChúng tôi sẽ mang đến sớm nhất có thể!",
            'food_ordered' => true
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['reply'=>'Có lỗi xảy ra khi đặt món. Vui lòng thử lại!'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

if ($message === '') { echo json_encode(['reply'=>'Bạn chưa nhập nội dung.']); exit; }

// ═══════════════════════════════════════════════════════════════
// Lấy dữ liệu phòng cơ bản
// ═══════════════════════════════════════════════════════════════
$rooms_data = [];
$rq = mysqli_query($con,"SELECT id,name,price,quantity,adult,description,status FROM rooms WHERE removed=0 AND status=1 ORDER BY price");
if ($rq) while($r=mysqli_fetch_assoc($rq)) $rooms_data[]=$r;

// ═══════════════════════════════════════════════════════════════
// PHÁT HIỆN INTENT
// ═══════════════════════════════════════════════════════════════
$msg_lower = mb_strtolower($message,'UTF-8');

$booking_keywords = ['đặt phòng','book phòng','muốn ở','thuê phòng','cho tôi phòng','giúp tôi đặt phòng','tôi muốn đặt phòng'];
$food_keywords_check = ['đặt món','gọi món','đặt đồ ăn','muốn ăn','đói','gọi đồ ăn','đặt ăn','tôi muốn gọi','muốn đặt đồ','muốn đặt món','muốn đặt đồ ăn','order món','gọi đồ','menu ăn','menu đồ','thực đơn','ăn gì','uống gì','có gì ăn','đồ ăn có gì','ăn uống'];

$is_food_intent_early = false;
foreach ($food_keywords_check as $kw) {
    if (str_contains($msg_lower, $kw)) { $is_food_intent_early = true; break; }
}

$is_booking_intent = false;
if (!$is_food_intent_early) {
    foreach ($booking_keywords as $kw) {
        if (str_contains($msg_lower, $kw)) { $is_booking_intent = true; break; }
    }
}

// Kiểm tra intent xem phòng cụ thể (số phòng)
$specific_room_no_match = null;
if (preg_match('/phòng\s+(\d+[A-Za-z]?)/ui', $message, $m)) {
    $specific_room_no_match = $m[1];
}

// ═══════════════════════════════════════════════════════════════
// PHÒNG TRỐNG / TÌNH TRẠNG PHÒNG - Xử lý trực tiếp từ DB
// ═══════════════════════════════════════════════════════════════
$avail_keywords = ["phòng trống","còn phòng","phòng còn","còn trống","phòng nào còn","có phòng không",
                   "phòng hôm nay","trống hôm nay","trống không","tình trạng phòng","trạng thái phòng",
                   "phòng nào trống","phòng rảnh","kiểm tra phòng","xem phòng"];
$is_avail_intent = false;
foreach ($avail_keywords as $kw) {
    if (str_contains($msg_lower, $kw)) { $is_avail_intent = true; break; }
}

// Hỏi về số phòng cụ thể
$is_specific_room_query = false;
if ($specific_room_no_match && (
    str_contains($msg_lower, 'trống') ||
    str_contains($msg_lower, 'còn') ||
    str_contains($msg_lower, 'tình trạng') ||
    str_contains($msg_lower, 'trạng thái') ||
    str_contains($msg_lower, 'có ai') ||
    str_contains($msg_lower, 'bận')
)) {
    $is_specific_room_query = true;
}

// Chi tiết từng phòng (admin/lễ tân xem)
$detail_keywords = ['chi tiết phòng','từng phòng','số phòng nào','liệt kê phòng','xem tất cả phòng','danh sách phòng'];
$is_detail_request = false;
foreach ($detail_keywords as $kw) {
    if (str_contains($msg_lower, $kw)) { $is_detail_request = true; break; }
}

if ($is_specific_room_query && $specific_room_no_match) {
    // Hỏi về số phòng cụ thể
    $today = date('Y-m-d');
    $rooms_detail = getRoomStatusDetail($con, $today);
    $rno = $specific_room_no_match;

    if (isset($rooms_detail[$rno])) {
        $info = $rooms_detail[$rno];
        $price_fmt = number_format($info['price'], 0, ',', '.');
        switch ($info['state']) {
            case 'available':
                $reply = "**Phòng {$rno}** ({$info['room_type']} — {$price_fmt}đ/đêm) hiện đang **trống**, sẵn sàng nhận khách!";
                break;
            case 'occupied':
                $co = $info['check_out'] ?? 'N/A';
                $reply = "**Phòng {$rno}** ({$info['room_type']}) hiện **có khách đang ở**. Dự kiến trả phòng ngày **{$co}**.";
                break;
            case 'cleaning':
                $cs = ($info['clean_status'] ?? '') === 'in_progress' ? 'đang được dọn dẹp' : 'chờ dọn dẹp';
                $reply = "**Phòng {$rno}** ({$info['room_type']}) hiện **{$cs}**, chưa sẵn sàng nhận khách ngay.";
                break;
            case 'checkin_today':
                $reply = "**Phòng {$rno}** ({$info['room_type']}) đã được đặt, khách sẽ **check-in hôm nay** ({$info['check_in']}).";
                break;
            case 'booked_upcoming':
                $ci = $info['check_in'] ?? 'N/A';
                $reply = "**Phòng {$rno}** ({$info['room_type']}) đã có khách đặt trước, check-in ngày **{$ci}**.";
                break;
            default:
                $reply = "Phòng {$rno} không có thông tin trạng thái.";
        }
    } else {
        $reply = "Không tìm thấy phòng số **{$rno}** trong hệ thống. Bạn có thể hỏi tình trạng phòng tổng quát nhé!";
    }
    echo json_encode(['reply' => $reply], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($is_avail_intent || $is_detail_request) {
    // Kiểm tra có hỏi ngày cụ thể không
    $check_date = date('Y-m-d');
    if (preg_match('/(\d{4}-\d{2}-\d{2})/', $message, $m)) $check_date = $m[1];
    elseif (preg_match('/(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})/', $message, $m))
        $check_date = "{$m[3]}-".str_pad($m[2],2,'0',STR_PAD_LEFT)."-".str_pad($m[1],2,'0',STR_PAD_LEFT);
    elseif (str_contains($msg_lower,'ngày mai') || str_contains($msg_lower,'tomorrow'))
        $check_date = date('Y-m-d', strtotime('+1 day'));

    $avail_text = formatRoomAvailability($con, $check_date, $is_detail_request);
    $avail_text .= "Bạn muốn đặt phòng nào?";
    echo json_encode(['reply' => $avail_text], JSON_UNESCAPED_UNICODE);
    exit;
}


// ═══════════════════════════════════════════════════════════════
// STATE MACHINE: Booking flow
// ═══════════════════════════════════════════════════════════════
$in_booking_flow = false;
foreach (array_slice($history,-6) as $h) {
    if (isset($h['content']) && str_contains($h['content'],'Bạn muốn đặt loại phòng nào')) $in_booking_flow=true;
    if (isset($h['content']) && str_contains($h['content'],'Ngày check-in')) $in_booking_flow=true;
    if (isset($h['content']) && str_contains($h['content'],'Ngày check-out')) $in_booking_flow=true;
    if (isset($h['content']) && str_contains($h['content'],'**Xác nhận đặt phòng')) $in_booking_flow=true;
    if (isset($h['content']) && str_contains($h['content'],'Đặt phòng thành công')) $in_booking_flow=false;
    if (isset($h['content']) && str_contains($h['content'],'Đã huỷ')) $in_booking_flow=false;
    if (isset($h['content']) && str_contains($h['content'],'food_step:')) $in_booking_flow=false;
    if (isset($h['content']) && str_contains($h['content'],'**Thực đơn')) $in_booking_flow=false;
}

$info_keywords = ['có gì','là gì','thế nào','như thế','bao nhiêu','mấy giờ','địa chỉ','liên hệ','menu','thực đơn','tiện nghi','dịch vụ','giờ','mở cửa'];
$is_info_question = false;
if (str_contains($message,'?')) $is_info_question = true;
if (!$is_info_question) {
    foreach ($info_keywords as $ik) {
        if (str_contains($msg_lower, $ik)) { $is_info_question = true; break; }
    }
}

if (($is_booking_intent || ($in_booking_flow && !$is_info_question)) && !$is_food_intent_early) {
    if (!$logged_in) {
        echo json_encode(['reply'=>'Bạn cần **đăng nhập** trước để đặt phòng nhé!'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $collected_room_id   = null;
    $collected_room_name = '';
    $collected_checkin   = '';
    $collected_checkout  = '';

    foreach (array_slice($history,-10) as $h) {
        if (!isset($h['content'])) continue;
        $c = $h['content'];
        if (preg_match('/room_id:(\d+)/', $c, $m)) $collected_room_id = (int)$m[1];
        if (preg_match('/room_name:([^\n|]+)/', $c, $m)) $collected_room_name = trim($m[1]);
        if (preg_match('/checkin:(\d{4}-\d{2}-\d{2})/', $c, $m)) $collected_checkin = $m[1];
        if (preg_match('/checkout:(\d{4}-\d{2}-\d{2})/', $c, $m)) $collected_checkout = $m[1];
        if (str_contains($c,'Đã huỷ') || str_contains($c,'huỷ yêu cầu')) {
            $collected_room_id=null; $collected_checkin=''; $collected_checkout='';
        }
    }

    // BƯỚC 1: Chọn loại phòng
    if (!$collected_room_id) {
        $detected_room = null;
        foreach ($rooms_data as $r) {
            if (str_contains($msg_lower, mb_strtolower($r['name'],'UTF-8'))) {
                $detected_room = $r; break;
            }
        }
        if (!$detected_room && preg_match('/\b([1-9])\b/', $message, $m)) {
            $idx = (int)$m[1] - 1;
            if (isset($rooms_data[$idx])) $detected_room = $rooms_data[$idx];
        }

        if ($detected_room) {
            $price_fmt = number_format($detected_room['price'],0,',','.');
            echo json_encode([
                'reply' => "Bạn chọn **{$detected_room['name']}** ({$price_fmt}đ/đêm).\nNgày check-in là ngày nào? (VD: ".date('d-m-Y').")\n\n||room_id:{$detected_room['id']}|room_name:{$detected_room['name']}||"
            ], JSON_UNESCAPED_UNICODE);
        } else {
            // Hiển thị danh sách kèm số phòng còn trống hôm nay
            $today = date('Y-m-d');
            $rooms_detail = getRoomStatusDetail($con, $today);
            $by_room_type_avail = [];
            foreach ($rooms_detail as $rno => $info) {
                $rid = $info['room_id'];
                if (!isset($by_room_type_avail[$rid])) $by_room_type_avail[$rid] = 0;
                if ($info['state'] === 'available') $by_room_type_avail[$rid]++;
            }

            $list = '';
            foreach ($rooms_data as $i => $r) {
                $price_fmt = number_format($r['price'],0,',','.');
                $avail_count = $by_room_type_avail[$r['id']] ?? 0;
                $avail_text_short = $avail_count > 0 ? "Còn **{$avail_count}** phòng" : "Hết phòng";
                $list .= ($i+1).". **{$r['name']}** — {$price_fmt}đ/đêm, {$r['adult']} người lớn | {$avail_text_short}\n";
            }
            echo json_encode([
                'reply' => "Bạn muốn đặt loại phòng nào?\n\n{$list}\nTrả lời số thứ tự hoặc tên phòng nhé!"
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // BƯỚC 2: Nhận check-in
    if (!$collected_checkin) {
        $detected_date = '';
        if (preg_match('/(\d{4}-\d{2}-\d{2})/', $message, $m)) $detected_date = $m[1];
        elseif (preg_match('/(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})/', $message, $m))
            $detected_date = "{$m[3]}-".str_pad($m[2],2,'0',STR_PAD_LEFT)."-".str_pad($m[1],2,'0',STR_PAD_LEFT);
        elseif (str_contains($msg_lower,'hôm nay') || str_contains($msg_lower,'today'))
            $detected_date = date('Y-m-d');
        elseif (str_contains($msg_lower,'ngày mai') || str_contains($msg_lower,'tomorrow'))
            $detected_date = date('Y-m-d', strtotime('+1 day'));

        if ($detected_date) {
            if ($detected_date < date('Y-m-d')) {
                echo json_encode(['reply'=>"Ngày check-in không thể trong quá khứ. Vui lòng chọn ngày từ hôm nay trở đi nhé!"], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $room_res = select("SELECT id,name FROM rooms WHERE id=? LIMIT 1",[$collected_room_id],'i');
            $room_row = mysqli_fetch_assoc($room_res);
            echo json_encode([
                'reply' => "Check-in: **{$detected_date}**.\nNgày check-out là ngày nào?\n\n||room_id:{$collected_room_id}|room_name:{$room_row['name']}|checkin:{$detected_date}||"
            ], JSON_UNESCAPED_UNICODE);
        } else {
            $room_res = select("SELECT name FROM rooms WHERE id=? LIMIT 1",[$collected_room_id],'i');
            $rn = mysqli_fetch_assoc($room_res)['name'] ?? '';
            echo json_encode([
                'reply' => "Ngày check-in cho **{$rn}** là ngày nào?\nVD: ".date('d-m-Y')." hoặc hôm nay/ngày mai\n\n||room_id:{$collected_room_id}|room_name:{$rn}||"
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // BƯỚC 3: Nhận check-out
    if (!$collected_checkout) {
        $detected_date = '';
        if (preg_match('/(\d{4}-\d{2}-\d{2})/', $message, $m)) $detected_date = $m[1];
        elseif (preg_match('/(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})/', $message, $m))
            $detected_date = "{$m[3]}-".str_pad($m[2],2,'0',STR_PAD_LEFT)."-".str_pad($m[1],2,'0',STR_PAD_LEFT);
        elseif (preg_match('/(\d+)\s*(đêm|ngày|night)/', $msg_lower, $m))
            $detected_date = date('Y-m-d', strtotime($collected_checkin.' +'.$m[1].' days'));

        if ($detected_date) {
            if ($detected_date <= $collected_checkin) {
                echo json_encode(['reply'=>"Ngày check-out phải sau check-in ({$collected_checkin}). Vui lòng nhập lại!"], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $tb2 = mysqli_fetch_assoc(select(
                "SELECT COUNT(*) AS total FROM booking_order WHERE booking_status='booked' AND room_id=? AND check_out>? AND check_in<?",
                [$collected_room_id,$collected_checkin,$detected_date],'iss'
            ));
            $room_res2 = select("SELECT name,price,quantity FROM rooms WHERE id=? LIMIT 1",[$collected_room_id],'i');
            $room2 = mysqli_fetch_assoc($room_res2);
            if (($room2['quantity'] - $tb2['total']) <= 0) {
                echo json_encode(['reply'=>"**{$room2['name']}** đã hết phòng từ {$collected_checkin} đến {$detected_date}. Bạn có muốn chọn ngày khác không?"], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $ci2 = new DateTime($collected_checkin);
            $co2 = new DateTime($detected_date);
            $days2 = $ci2->diff($co2)->days;
            $total2 = $room2['price'] * $days2;
            $fmt_price2 = number_format($room2['price'],0,',','.');
            $fmt_total2 = number_format($total2,0,',','.');

            echo json_encode([
                'reply' => "**Xác nhận đặt phòng:**\n\nPhòng: **{$room2['name']}**\nCheck-in: **{$collected_checkin}**\nCheck-out: **{$detected_date}**\nSố đêm: **{$days2}**\n{$fmt_price2}đ/đêm → Tổng: **{$fmt_total2}đ**\n\nBạn có muốn xác nhận đặt phòng này không?\n\n||room_id:{$collected_room_id}|room_name:{$room2['name']}|checkin:{$collected_checkin}|checkout:{$detected_date}||",
                'confirm_booking' => [
                    'room_id'   => $collected_room_id,
                    'room_name' => $room2['name'],
                    'check_in'  => $collected_checkin,
                    'check_out' => $detected_date,
                    'price'     => $room2['price'],
                    'days'      => $days2,
                    'total'     => $total2,
                    'user_name' => '', 'phonenum' => '', 'address' => ''
                ]
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'reply' => "Ngày check-out là ngày nào?\nVD: ".date('d-m-Y',strtotime($collected_checkin.' +1 day'))." hoặc \"2 đêm\"\n\n||room_id:{$collected_room_id}|room_name:{$collected_room_name}|checkin:{$collected_checkin}||"
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }
}


// ═══════════════════════════════════════════════════════════════
// STATE MACHINE: Food flow
// ═══════════════════════════════════════════════════════════════
$is_food_intent = $is_food_intent_early;

$in_food_flow = false;
foreach (array_slice($history,-6) as $h) {
    if (isset($h['content']) && str_contains($h['content'],'**Thực đơn')) $in_food_flow=true;
    if (isset($h['content']) && str_contains($h['content'],'food_step:select')) $in_food_flow=true;
    if (isset($h['content']) && str_contains($h['content'],'food_step:room')) $in_food_flow=true;
    if (isset($h['content']) && str_contains($h['content'],'Đặt món thành công')) $in_food_flow=false;
    if (isset($h['content']) && str_contains($h['content'],'Đã huỷ')) $in_food_flow=false;
}

if ($is_food_intent || $in_food_flow) {
    if (!$logged_in) {
        echo json_encode(['reply'=>'Bạn cần **đăng nhập** trước để đặt món nhé!'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $menu_data = [];
    $mq = mysqli_query($con,"SELECT id,name,price,category FROM food_items WHERE status=1 ORDER BY category,id");
    if ($mq) while($m=mysqli_fetch_assoc($mq)) $menu_data[]=$m;

    $food_step      = '';
    $collected_cart = [];
    $collected_room = null;

    foreach (array_slice($history,-10) as $h) {
        if (!isset($h['content'])) continue;
        $c = $h['content'];
        if (str_contains($c,'food_step:select')) $food_step = 'select';
        if (str_contains($c,'food_step:room'))   $food_step = 'room';
        if (preg_match('/food_cart:(\[.*?\])/', $c, $m2)) {
            $decoded = json_decode(html_entity_decode($m2[1]), true);
            if (is_array($decoded)) $collected_cart = $decoded;
        }
        if (preg_match('/food_room:([^\|]+)/', $c, $m2)) $collected_room = trim($m2[1]);
        if (str_contains($c,'Đặt món thành công') || str_contains($c,'Đã huỷ')) {
            $food_step=''; $collected_cart=[]; $collected_room=null;
        }
    }

    if (!$food_step) {
        $menu_text = '';
        $cat = '';
        foreach ($menu_data as $i => $m) {
            if ($m['category'] !== $cat) {
                $cat = $m['category'];
                $menu_text .= "\n**{$cat}:**\n";
            }
            $pfmt = number_format($m['price'],0,',','.');
            $menu_text .= ($i+1).". {$m['name']} — {$pfmt}đ\n";
        }
        echo json_encode([
            'reply'      => "**Thực đơn:**\n{$menu_text}\nNhập số thứ tự món muốn gọi và số lượng.\nVD: **1x2, 5x1** (món 1 × 2 phần, món 5 × 1 phần)\n\n||food_step:select||",
            'food_menu'  => $menu_data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($food_step === 'select') {
        $parsed_cart = [];
        preg_match_all('/(\d+)\s*[xX×]\s*(\d+)/', $message, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            $idx = (int)$match[1] - 1;
            $qty = max(1,(int)$match[2]);
            if (isset($menu_data[$idx])) {
                $parsed_cart[] = ['id'=>(int)$menu_data[$idx]['id'],'name'=>$menu_data[$idx]['name'],'price'=>(int)$menu_data[$idx]['price'],'qty'=>$qty];
            }
        }
        if (empty($parsed_cart)) {
            preg_match_all('/\b(\d+)\b/', $message, $matches2);
            foreach ($matches2[1] as $num) {
                $idx = (int)$num - 1;
                if (isset($menu_data[$idx])) {
                    $parsed_cart[] = ['id'=>(int)$menu_data[$idx]['id'],'name'=>$menu_data[$idx]['name'],'price'=>(int)$menu_data[$idx]['price'],'qty'=>1];
                }
            }
        }

        if (empty($parsed_cart)) {
            echo json_encode(['reply'=>"Không nhận ra món bạn chọn. Vui lòng nhập số thứ tự món, VD: **1x2, 5x1**\n\n||food_step:select||"], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $cart_text = '';
        $total_preview = 0;
        foreach ($parsed_cart as $ci) {
            $sub = $ci['price'] * $ci['qty'];
            $total_preview += $sub;
            $sfmt = number_format($sub,0,',','.');
            $cart_text .= "• {$ci['name']} x{$ci['qty']} — {$sfmt}đ\n";
        }
        $total_fmt = number_format($total_preview,0,',','.');
        $cart_json = json_encode($parsed_cart, JSON_UNESCAPED_UNICODE);

        $room_hint = '';
        $active_bookings = [];
        $abq = select(
            "SELECT bo.booking_id, bd.room_name, bd.room_no, bo.check_in, bo.check_out
             FROM booking_order bo
             LEFT JOIN booking_details bd ON bo.booking_id=bd.booking_id
             WHERE bo.user_id=? AND bo.booking_status='booked' AND bo.check_out>=CURDATE()
             ORDER BY bo.check_in DESC",
            [$user_id], 'i'
        );
        while ($ab = mysqli_fetch_assoc($abq)) $active_bookings[] = $ab;

        if (!empty($active_bookings)) {
            $room_hint = "\n\n**Phòng bạn đang đặt:**\n";
            foreach ($active_bookings as $ab) {
                $rno = $ab['room_no'] ? " (Phòng {$ab['room_no']})" : '';
                $room_hint .= "• {$ab['room_name']}{$rno} — {$ab['check_in']} → {$ab['check_out']}\n";
            }
            $room_hint .= "\nNhập số phòng hoặc gõ **bỏ qua**:";
        }

        echo json_encode([
            'reply' => "**Giỏ hàng của bạn:**\n{$cart_text}Tổng dự kiến: **{$total_fmt}đ**{$room_hint}\n\n||food_step:room|food_cart:{$cart_json}||"
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($food_step === 'room') {
        $room_no = '';
        if (!str_contains($msg_lower,'bỏ qua') && !str_contains($msg_lower,'bo qua') && !str_contains($msg_lower,'skip')) {
            preg_match('/\d+[A-Za-z]?/', $message, $rm);
            $room_no = $rm[0] ?? trim($message);
        }

        $cart_text = '';
        $total_preview = 0;
        foreach ($collected_cart as $ci) {
            $sub = $ci['price'] * $ci['qty'];
            $total_preview += $sub;
            $sfmt = number_format($sub,0,',','.');
            $cart_text .= "• {$ci['name']} x{$ci['qty']} — {$sfmt}đ\n";
        }
        $total_fmt  = number_format($total_preview,0,',','.');
        $room_text  = $room_no ? "Phòng: **{$room_no}**\n" : '';
        $cart_json  = json_encode($collected_cart, JSON_UNESCAPED_UNICODE);

        echo json_encode([
            'reply' => "**Xác nhận đơn món:**\n\n{$cart_text}{$room_text}Tổng: **{$total_fmt}đ**\n\nXác nhận đặt món?",
            'confirm_food' => [
                'cart'    => $collected_cart,
                'room_no' => $room_no,
                'note'    => '',
                'total'   => $total_preview
            ]
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}


// ═══════════════════════════════════════════════════════════════
// Q&A CHUNG: Groq LLM
// ═══════════════════════════════════════════════════════════════
$food_data = [];
$fq = mysqli_query($con,"SELECT name,price,category FROM food_items WHERE status=1 ORDER BY category LIMIT 30");
if ($fq) while($f=mysqli_fetch_assoc($fq)) $food_data[]=$f;

$fac_data = [];
$faq = mysqli_query($con,"SELECT name FROM facilities LIMIT 10");
if ($faq) while($fa=mysqli_fetch_assoc($faq)) $fac_data[]=$fa['name'];

$sq = mysqli_query($con,"SELECT site_title FROM settings WHERE sr_no=1");
$hotel_name = ($sq && $sr=mysqli_fetch_assoc($sq)) ? $sr['site_title'] : 'DawnChill Hotel';

$cq = mysqli_query($con,"SELECT pn1,address FROM contact_details WHERE sr_no=1");
$cr = ($cq && $cr2=mysqli_fetch_assoc($cq)) ? $cr2 : ['pn1'=>'','address'=>''];

// Tổng hợp tình trạng phòng nhanh cho Groq context
$today_rooms_detail = getRoomStatusDetail($con, date('Y-m-d'));
$room_summary_for_ai = '';
$by_type_summary = [];
foreach ($today_rooms_detail as $rno => $info) {
    $type = $info['room_type'];
    if (!isset($by_type_summary[$type])) $by_type_summary[$type] = ['avail'=>0,'total'=>0];
    $by_type_summary[$type]['total']++;
    if ($info['state'] === 'available') $by_type_summary[$type]['avail']++;
}
foreach ($by_type_summary as $type => $counts) {
    $room_summary_for_ai .= "{$type}: còn {$counts['avail']}/{$counts['total']} phòng hôm nay. ";
}

$rooms_brief = implode(', ', array_map(fn($r)=>$r['name'].' ('.number_format($r['price'],0,',','.').'đ)', $rooms_data));
$food_brief  = implode(', ', array_column($food_data,'name'));
$fac_brief   = implode(', ', $fac_data);

$system_prompt = "Bạn là trợ lý của {$hotel_name}. Trả lời tiếng Việt, ngắn gọn.\n"
    ."Phòng: {$rooms_brief}\nTình trạng hôm nay: {$room_summary_for_ai}\nMenu: {$food_brief}\nTiện nghi: {$fac_brief}\n"
    ."ĐT: {$cr['pn1']} | Địa chỉ: {$cr['address']}\n"
    ."Nếu user hỏi đặt phòng, bảo họ gõ 'tôi muốn đặt phòng'. KHÔNG tự làm flow đặt phòng.";

$messages = [['role'=>'system','content'=>$system_prompt]];
foreach (array_slice($history,-4) as $h) {
    if (!isset($h['role'],$h['content'])) continue;
    $messages[] = ['role'=>$h['role'],'content'=>mb_substr($h['content'],0,200)];
}
$messages[] = ['role'=>'user','content'=>$message];

$api_key = getenv('GROQ_API_KEY') ?: '';
if ($api_key === '') {
    echo json_encode(['reply'=>'Trợ lý AI chưa được cấu hình API key. Bạn có thể hỏi tình trạng phòng, đặt phòng, đặt món hoặc chọn Gặp nhân viên để được hỗ trợ!'], JSON_UNESCAPED_UNICODE);
    exit;
}
$models = ['qwen/qwen3.8-27b', 'openai/gpt-oss-20b', 'llama-3.1-8b-instant'];
$response = false;
$http_code = 0;

foreach ($models as $model_name) {
    $payload = json_encode([
        'model'       => $model_name,
        'messages'    => $messages,
        'max_tokens'  => 300,
        'temperature' => 0.4,
    ], JSON_UNESCAPED_UNICODE);

    $ch = curl_init("https://api.groq.com/openai/v1/chat/completions");
    curl_setopt_array($ch,[
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json','Authorization: Bearer '.$api_key],
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $response  = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response !== false && $http_code === 200) {
        break;
    }
}

if ($response === false || $http_code !== 200) {
    echo json_encode(['reply'=>'Xin lỗi, tôi đang bận. Vui lòng thử lại sau ít phút hoặc liên hệ lễ tân để được hỗ trợ!'], JSON_UNESCAPED_UNICODE);
    exit;
}

$data  = json_decode($response, true);
$raw_reply = $data['choices'][0]['message']['content'] ?? '';
$raw_reply = preg_replace('/<think>.*?<\/think>/si', '', $raw_reply);
$reply = trim($raw_reply) ?: 'Xin lỗi, tôi không thể trả lời lúc này.';
echo json_encode(['reply'=>$reply], JSON_UNESCAPED_UNICODE);