<?php

  require('../admin/inc/db_config.php');
  ob_start();
  require('../admin/inc/essentials.php');
  ob_end_clean();

  session_start();

  if(!(isset($_SESSION['login']) && $_SESSION['login']==true)){
    echo 0;
    exit;
  }

  if(isset($_POST['cancel_booking']))
  {
    $frm_data = filteration($_POST);
    $booking_id = intval($frm_data['id']);

    $res = select(
      "SELECT * FROM `booking_order`
       WHERE `booking_id`=? AND `user_id`=? AND `booking_status`=?",
      [$booking_id, $_SESSION['uId'], 'booked'],
      'iis'
    );

    if(!$res || mysqli_num_rows($res)==0){
      echo 0;
      exit;
    }

    $data = mysqli_fetch_assoc($res);
    $deposit = floatval($data['deposit'] ?? 0);
    $current_payment_status = $data['payment_status'] ?? 'unpaid';

    $hasDeposit = ($current_payment_status === 'deposited');

    if($hasDeposit){
      // Có cọc → chuyển sang cancelled + refund_pending, chờ user điền form
      $query = "UPDATE `booking_order`
        SET `booking_status`=?, `refund`=0, `payment_status`=?, `cancelled_at`=NOW()
        WHERE `booking_id`=? AND `user_id`=?";
      $values = ['cancelled','refund_pending',$booking_id,$_SESSION['uId']];
      update($query,$values,'ssii');
      echo json_encode(['result'=>'need_refund_form', 'booking_id'=>$booking_id]);
    }
    else{
      // Không cọc → hủy luôn
      $query = "UPDATE `booking_order`
        SET `booking_status`=?, `refund`=1, `payment_status`=?, `cancelled_at`=NOW()
        WHERE `booking_id`=? AND `user_id`=?";
      $values = ['cancelled','no_refund',$booking_id,$_SESSION['uId']];
      update($query,$values,'ssii');
      echo json_encode(['result'=>'cancelled']);
    }
    exit;
  }

  // Lưu thông tin hoàn tiền (STK, tên ngân hàng, QR) do người dùng điền
  if(isset($_POST['submit_refund_info']))
  {
    $booking_id  = intval($_POST['booking_id'] ?? 0);
    $bank_name   = trim(strip_tags($_POST['bank_name']   ?? ''));
    $bank_account= trim(strip_tags($_POST['bank_account'] ?? ''));

    // Kiểm tra booking thuộc user và đang chờ thông tin hoàn tiền
    $res = select(
      "SELECT * FROM `booking_order` WHERE `booking_id`=? AND `user_id`=? AND `booking_status`='cancelled' AND `payment_status`='refund_pending'",
      [$booking_id, $_SESSION['uId']], 'ii'
    );
    if(!$res || mysqli_num_rows($res)==0){
      echo json_encode(['status'=>0, 'msg'=>'Không tìm thấy đơn hàng']);
      exit;
    }

    // Upload ảnh QR nếu có
    $qr_image = null;
    if(isset($_FILES['qr_image']) && $_FILES['qr_image']['error']===0){
      $valid_mime = ['image/jpeg','image/png','image/webp'];
      if(in_array($_FILES['qr_image']['type'], $valid_mime)){
        $ext   = pathinfo($_FILES['qr_image']['name'], PATHINFO_EXTENSION);
        $rname = 'QR_' . $booking_id . '_' . time() . ".$ext";
        $dir   = __DIR__ . '/../images/refund_qr/';
        if(!is_dir($dir)) mkdir($dir, 0755, true);
        if(move_uploaded_file($_FILES['qr_image']['tmp_name'], $dir . $rname)){
          $qr_image = $rname;
        }
      }
    }

    update(
      "UPDATE `booking_order` SET `refund_bank_name`=?, `refund_bank_account`=?, `refund_qr_image`=?, `refund_status`='pending' WHERE `booking_id`=? AND `user_id`=?",
      [$bank_name, $bank_account, $qr_image, $booking_id, $_SESSION['uId']], 'sssii'
    );
    echo json_encode(['status'=>1]);
    exit;
  }

  echo 0;
?>
