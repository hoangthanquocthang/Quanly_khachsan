<?php

  require('../admin/inc/db_config.php');
  ob_start();
  require('../admin/inc/essentials.php');
  ob_end_clean();

  session_start();

  header('Content-Type: application/json');

  if(!(isset($_SESSION['login']) && $_SESSION['login']==true)){
    echo json_encode(['status'=>0,'msg'=>'Vui lòng đăng nhập lại.']);
    exit;
  }

  $uid = (int)$_SESSION['uId'];

  // ──────────────────────────────────────────
  //  YÊU CẦU ĐỔI NGÀY ĐẶT PHÒNG
  // ──────────────────────────────────────────
  if(isset($_POST['request_date_change']))
  {
    $booking_id  = intval($_POST['booking_id'] ?? 0);
    $new_checkin  = trim($_POST['new_checkin']  ?? '');
    $new_checkout = trim($_POST['new_checkout'] ?? '');

    // Validate
    if(!$booking_id || !$new_checkin || !$new_checkout){
      echo json_encode(['status'=>0,'msg'=>'Vui lòng điền đầy đủ thông tin.']);
      exit;
    }

    $today      = new DateTime(date('Y-m-d'));
    $ci         = new DateTime($new_checkin);
    $co         = new DateTime($new_checkout);

    if($ci >= $co){
      echo json_encode(['status'=>0,'msg'=>'Ngày trả phòng phải sau ngày nhận phòng.']);
      exit;
    }
    if($ci < $today){
      echo json_encode(['status'=>0,'msg'=>'Ngày nhận phòng không được ở quá khứ.']);
      exit;
    }

    // Kiểm tra booking thuộc user và đang active
    $bk = select(
      "SELECT * FROM `booking_order` WHERE `booking_id`=? AND `user_id`=? AND `booking_status`='booked'",
      [$booking_id, $uid], 'ii'
    );
    if(!$bk || mysqli_num_rows($bk)==0){
      echo json_encode(['status'=>0,'msg'=>'Không tìm thấy đơn đặt phòng.']);
      exit;
    }
    $bk_data = mysqli_fetch_assoc($bk);

    // Kiểm tra phòng còn trống trong khoảng ngày mới (trừ booking hiện tại)
    $avail = select(
      "SELECT COUNT(*) AS total FROM `booking_order`
       WHERE `booking_status`='booked'
         AND `room_id`=?
         AND `booking_id`!=?
         AND `check_out` > ?
         AND `check_in`  < ?",
      [$bk_data['room_id'], $booking_id, $new_checkin, $new_checkout],
      'iiss'
    );
    $avail_data = mysqli_fetch_assoc($avail);

    $qty_res  = select("SELECT `quantity` FROM `rooms` WHERE `id`=?", [$bk_data['room_id']], 'i');
    $qty_data = mysqli_fetch_assoc($qty_res);

    if(($qty_data['quantity'] - (int)$avail_data['total']) <= 0){
      echo json_encode(['status'=>0,'msg'=>'Phòng đã được đặt trong khoảng thời gian này. Vui lòng chọn ngày khác.']);
      exit;
    }

    // Kiểm tra đã có yêu cầu đang chờ chưa
    $pending = select(
      "SELECT `id` FROM `booking_change_requests`
       WHERE `booking_id`=? AND `request_type`='date_change' AND `status`='pending'",
      [$booking_id], 'i'
    );
    if($pending && mysqli_num_rows($pending) > 0){
      echo json_encode(['status'=>0,'msg'=>'Bạn đã có yêu cầu đổi ngày đang chờ xử lý.']);
      exit;
    }

    // Tính tổng tiền mới
    $price_res  = select("SELECT `price` FROM `rooms` WHERE `id`=?", [$bk_data['room_id']], 'i');
    $price_data = mysqli_fetch_assoc($price_res);
    $room_price = (int)$price_data['price'];
    $count_days = $ci->diff($co)->days;
    $new_total  = $room_price * $count_days;

    // Nếu đang ở (arrival=1): chỉ tính tiền phát sinh thêm so với checkout gốc
    $extra_charge = 0;
    $extra_note   = '';
    if((int)$bk_data['arrival'] === 1){
      // Bắt buộc check_in không đổi
      $orig_ci = new DateTime($bk_data['check_in']);
      if($ci->format('Y-m-d') !== $orig_ci->format('Y-m-d')){
        echo json_encode(['status'=>0,'msg'=>'Đang lưu trú: không thể thay đổi ngày nhận phòng.']);
        exit;
      }
      $orig_co    = new DateTime($bk_data['check_out']);
      $extra_days = $orig_co->diff($co)->days; // số đêm thêm (có thể âm nếu rút ngắn)
      $extra_charge = $room_price * $extra_days;
      if($extra_days > 0){
        $extra_note = 'Gia hạn thêm ' . $extra_days . ' đêm. Phát sinh thêm ' . number_format($extra_charge,0,'.','.') . ' VND sẽ được cộng vào hóa đơn khi trả phòng.';
      } elseif($extra_days < 0){
        $extra_note = 'Rút ngắn ' . abs($extra_days) . ' đêm. Số tiền chênh lệch sẽ được điều chỉnh khi trả phòng.';
      } else {
        echo json_encode(['status'=>0,'msg'=>'Ngày trả phòng mới trùng với ngày hiện tại.']);
        exit;
      }
    }

    // Lưu yêu cầu
    $ins = "INSERT INTO `booking_change_requests`
            (`booking_id`,`user_id`,`request_type`,`new_checkin`,`new_checkout`,`new_total`,`status`,`datentime`)
            VALUES (?,?,?,?,?,?,?,NOW())";
    $r = update($ins, [$booking_id, $uid, 'date_change', $new_checkin, $new_checkout, $new_total, 'pending'], 'iisssis');

    if($r){
      $msg = $extra_note ?: 'Yêu cầu đổi ngày đã được gửi. Admin sẽ xác nhận sớm nhất có thể.';
      echo json_encode(['status'=>1,'msg'=>$msg,'extra_charge'=>$extra_charge]);
    } else {
      echo json_encode(['status'=>0,'msg'=>'Lỗi hệ thống, vui lòng thử lại.']);
    }
    exit;
  }

  // ──────────────────────────────────────────
  //  YÊU CẦU CHECK-OUT SỚM
  // ──────────────────────────────────────────
  if(isset($_POST['request_early_checkout']))
  {
    $booking_id    = intval($_POST['booking_id'] ?? 0);
    $early_date    = trim($_POST['early_date']   ?? '');

    if(!$booking_id || !$early_date){
      echo json_encode(['status'=>0,'msg'=>'Vui lòng chọn ngày trả phòng sớm.']);
      exit;
    }

    $bk = select(
      "SELECT * FROM `booking_order` WHERE `booking_id`=? AND `user_id`=? AND `booking_status`='booked'",
      [$booking_id, $uid], 'ii'
    );
    if(!$bk || mysqli_num_rows($bk)==0){
      echo json_encode(['status'=>0,'msg'=>'Không tìm thấy đơn đặt phòng.']);
      exit;
    }
    $bk_data = mysqli_fetch_assoc($bk);

    $original_checkout = new DateTime($bk_data['check_out']);
    $original_checkin  = new DateTime($bk_data['check_in']);
    $early_dt          = new DateTime($early_date);
    $today             = new DateTime(date('Y-m-d'));

    if($early_dt >= $original_checkout){
      echo json_encode(['status'=>0,'msg'=>'Ngày trả sớm phải trước ngày trả phòng ban đầu ('.$original_checkout->format('d-m-Y').').']);
      exit;
    }
    if($early_dt <= $original_checkin){
      echo json_encode(['status'=>0,'msg'=>'Ngày trả sớm phải sau ngày nhận phòng.']);
      exit;
    }
    if($early_dt < $today){
      echo json_encode(['status'=>0,'msg'=>'Ngày trả sớm không được ở quá khứ.']);
      exit;
    }

    // Kiểm tra đã có yêu cầu đang chờ chưa
    $pending = select(
      "SELECT `id` FROM `booking_change_requests`
       WHERE `booking_id`=? AND `request_type`='early_checkout' AND `status`='pending'",
      [$booking_id], 'i'
    );
    if($pending && mysqli_num_rows($pending) > 0){
      echo json_encode(['status'=>0,'msg'=>'Bạn đã có yêu cầu check-out sớm đang chờ xử lý.']);
      exit;
    }

    // Tính lại tổng tiền theo ngày thực tế
    $price_res  = select("SELECT `price` FROM `rooms` WHERE `id`=?", [$bk_data['room_id']], 'i');
    $price_data = mysqli_fetch_assoc($price_res);
    $actual_days = $original_checkin->diff($early_dt)->days;
    $new_total   = (int)$price_data['price'] * max(1, $actual_days);

    $ins = "INSERT INTO `booking_change_requests`
            (`booking_id`,`user_id`,`request_type`,`new_checkin`,`new_checkout`,`new_total`,`status`,`datentime`)
            VALUES (?,?,?,?,?,?,?,NOW())";
    $r = update($ins, [$booking_id, $uid, 'early_checkout', $bk_data['check_in'], $early_date, $new_total, 'pending'], 'iisssis');

    if($r){
      echo json_encode(['status'=>1,'msg'=>'Yêu cầu check-out sớm đã được gửi. Admin sẽ xác nhận và điều chỉnh thanh toán.']);
    } else {
      echo json_encode(['status'=>0,'msg'=>'Lỗi hệ thống, vui lòng thử lại.']);
    }
    exit;
  }

  echo json_encode(['status'=>0,'msg'=>'Yêu cầu không hợp lệ.']);
?>