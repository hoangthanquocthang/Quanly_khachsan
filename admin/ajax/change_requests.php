<?php

  require('../inc/db_config.php');
  ob_start();
  require('../inc/essentials.php');
  ob_end_clean();
  adminLogin();

  // ── LẤY DANH SÁCH YÊU CẦU ──
  if(isset($_POST['get_requests']))
  {
    $status = $_POST['status'] ?? 'pending';
    $search = '%' . trim($_POST['search'] ?? '') . '%';

    $where_status = ($status === 'all')
      ? "1=1"
      : "cr.status = '$status'";

    $query = "SELECT cr.*, bo.check_in AS orig_checkin, bo.check_out AS orig_checkout,
                     bo.room_id, bo.order_id,
                     bd.room_name, bd.room_no, bd.user_name, bd.phonenum
              FROM `booking_change_requests` cr
              INNER JOIN `booking_order`   bo ON cr.booking_id = bo.booking_id
              INNER JOIN `booking_details` bd ON cr.booking_id = bd.booking_id
              WHERE $where_status
                AND (bo.order_id LIKE ? OR bd.user_name LIKE ? OR bd.phonenum LIKE ?)
              ORDER BY cr.datentime DESC";

    $res = select($query, [$search, $search, $search], 'sss');

    if(!$res || mysqli_num_rows($res) == 0){
      echo '<tr><td colspan="10" style="text-align:center;color:#888;padding:20px;">Không có dữ liệu</td></tr>';
      exit;
    }

    $i = 1;
    while($r = mysqli_fetch_assoc($res))
    {
      $type_vn    = ($r['request_type'] === 'date_change') ? 'Đổi ngày' : 'Check-out sớm';
      $type_class = $r['request_type'];

      $status_vn = match($r['status']){
        'pending'  => 'Chờ duyệt',
        'approved' => 'Đã duyệt',
        'rejected' => 'Đã từ chối',
        default    => $r['status'],
      };

      $orig_ci  = date('d-m-Y', strtotime($r['orig_checkin']));
      $orig_co  = date('d-m-Y', strtotime($r['orig_checkout']));
      $new_ci   = date('d-m-Y', strtotime($r['new_checkin']));
      $new_co   = date('d-m-Y', strtotime($r['new_checkout']));
      $sent_at  = date('d-m-Y H:i', strtotime($r['datentime']));
      $new_total_fmt = number_format((int)$r['new_total'], 0, ',', '.') . ' VND';
      $note_val = htmlspecialchars($r['admin_note'] ?? '');

      $action_btns = '';
      if($r['status'] === 'pending'){
        $action_btns = "
          <div style='display:flex;gap:6px;justify-content:center;'>
            <button class='btn-approve' onclick='approveRequest({$r['id']})'>Duyệt</button>
            <button class='btn-reject'  onclick='openRejectModal({$r['id']})'>Từ chối</button>
          </div>
        ";
      } else {
        $action_btns = "<span style='color:#888;font-size:12px;'>$note_val</span>";
      }

      echo "
        <tr>
          <td>$i</td>
          <td><span class='badge-type $type_class'>$type_vn</span></td>
          <td>
            <b>$r[user_name]</b><br>
            <small>$r[phonenum]</small><br>
            <small style='color:#B88B4A;'>$r[order_id]</small>
          </td>
          <td>$r[room_name]</td>
          <td>$r[room_no]</td>
          <td><small>Nhận: $orig_ci</small><br><small>Trả: $orig_co</small></td>
          <td><small>Nhận: $new_ci</small><br><small>Trả: $new_co</small></td>
          <td><b>$new_total_fmt</b></td>
          <td><small>$sent_at</small></td>
          <td><span class='badge-status {$r['status']}'>$status_vn</span></td>
          <td>$action_btns</td>
        </tr>
      ";
      $i++;
    }
    exit;
  }

  // ── ĐẾM SỐ PENDING ──
  if(isset($_POST['count_pending']))
  {
    $con = $GLOBALS['con'];
    $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM `booking_change_requests` WHERE `status`='pending'");
    $row = $res ? mysqli_fetch_assoc($res) : null;
    echo (int)($row['total'] ?? 0);
    exit;
  }

  // ── DUYỆT YÊU CẦU ──
  if(isset($_POST['approve_request']))
  {
    $req_id = intval($_POST['request_id'] ?? 0);
    if(!$req_id){ echo 0; exit; }

    // Lấy thông tin yêu cầu
    $req = select(
      "SELECT * FROM `booking_change_requests` WHERE `id`=? AND `status`='pending'",
      [$req_id], 'i'
    );
    if(!$req || mysqli_num_rows($req)==0){ echo 0; exit; }
    $r = mysqli_fetch_assoc($req);

    // Lấy thông tin booking gốc
    $bk = select("SELECT * FROM `booking_order` WHERE `booking_id`=?", [$r['booking_id']], 'i');
    $bk_data = mysqli_fetch_assoc($bk);

    // Kiểm tra phòng còn trống với ngày mới (trừ booking hiện tại)
    $avail = select(
      "SELECT COUNT(*) AS total FROM `booking_order`
       WHERE `booking_status`='booked' AND `room_id`=?
         AND `booking_id`!=?
         AND `check_out` > ? AND `check_in` < ?",
      [$bk_data['room_id'], $r['booking_id'], $r['new_checkin'], $r['new_checkout']],
      'iiss'
    );
    $avail_data = mysqli_fetch_assoc($avail);
    $qty_res  = select("SELECT `quantity` FROM `rooms` WHERE `id`=?", [$bk_data['room_id']], 'i');
    $qty_data = mysqli_fetch_assoc($qty_res);

    if(($qty_data['quantity'] - (int)$avail_data['total']) <= 0){
      echo json_encode(['status'=>0,'msg'=>'Phòng đã bị đặt trong khoảng thời gian mới. Không thể duyệt.']);
      exit;
    }

    // Cập nhật booking_order: ngày mới + tổng tiền mới
    $upd = update(
      "UPDATE `booking_order` SET `check_in`=?, `check_out`=?, `trans_amt`=? WHERE `booking_id`=?",
      [$r['new_checkin'], $r['new_checkout'], $r['new_total'], $r['booking_id']],
      'ssii'
    );

    // Cập nhật tổng tiền trong booking_details
    update(
      "UPDATE `booking_details` SET `total_pay`=? WHERE `booking_id`=?",
      [$r['new_total'], $r['booking_id']],
      'ii'
    );

    // Đánh dấu yêu cầu đã duyệt
    update(
      "UPDATE `booking_change_requests` SET `status`='approved' WHERE `id`=?",
      [$req_id], 'i'
    );

    // Nếu là early_checkout → cập nhật arrival về 0 (chưa check-out)
    if($r['request_type'] === 'early_checkout'){
      // Giữ nguyên arrival, chỉ đổi check_out
    }

    echo json_encode(['status'=>1,'msg'=>'Đã duyệt và cập nhật lịch đặt phòng.']);
    exit;
  }

  // ── TỪ CHỐI YÊU CẦU ──
  if(isset($_POST['reject_request']))
  {
    $req_id = intval($_POST['request_id'] ?? 0);
    $note   = trim($_POST['note'] ?? '');
    if(!$req_id){ echo 0; exit; }

    $r = update(
      "UPDATE `booking_change_requests` SET `status`='rejected', `admin_note`=? WHERE `id`=? AND `status`='pending'",
      [$note, $req_id], 'si'
    );
    echo $r ? json_encode(['status'=>1]) : json_encode(['status'=>0]);
    exit;
  }

  echo json_encode(['status'=>0,'msg'=>'Yêu cầu không hợp lệ.']);
?>