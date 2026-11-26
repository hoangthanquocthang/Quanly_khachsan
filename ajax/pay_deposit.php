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

  if(isset($_POST['pay_deposit']))
  {
    $id = intval($_POST['id']);

    $res = select(
      "SELECT bo.*, bd.total_pay FROM `booking_order` bo
       INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
       WHERE bo.booking_id=? AND bo.user_id=?",
      [$id, $_SESSION['uId']],
      'ii'
    );

    if(!$res || mysqli_num_rows($res)==0){
      echo 0; exit;
    }

    $data = mysqli_fetch_assoc($res);
    $current_payment_status = $data['payment_status'] ?? 'unpaid';

    // Nếu đã xác nhận cọc rồi thì không cần gửi lại
    if($current_payment_status == 'deposited'){
      echo 1; exit;
    }

    $amount = floatval($data['total_pay'] ?? 0);
    if($amount <= 0){ echo 0; exit; }

    $deposit = round($amount * 0.2, 2);

    // Xử lý upload ảnh chuyển khoản (tuỳ chọn — không bắt buộc vì có Casso auto xác nhận)
    $proof_filename = null;
    if(isset($_FILES['deposit_proof']) && $_FILES['deposit_proof']['error'] == 0){
      $valid_mime = ['image/jpeg','image/png','image/webp'];
      $mime = $_FILES['deposit_proof']['type'];
      if(!in_array($mime, $valid_mime)){ echo 0; exit; }
      if($_FILES['deposit_proof']['size'] > 5 * 1024 * 1024){ echo 0; exit; } // max 5MB

      $ext = pathinfo($_FILES['deposit_proof']['name'], PATHINFO_EXTENSION);
      $proof_filename = 'DEP_' . $id . '_' . time() . '.' . $ext;
      $proof_dir = __DIR__ . '/../images/deposit_proofs/';
      if(!is_dir($proof_dir)) mkdir($proof_dir, 0755, true);
      if(!move_uploaded_file($_FILES['deposit_proof']['tmp_name'], $proof_dir . $proof_filename)){
        echo 0; exit;
      }
    }
    // Không có ảnh vẫn tiếp tục — Casso webhook sẽ tự xác nhận

    // Tự thêm cột nếu chưa có (chỉ chạy cục bộ XAMPP)
    if (empty($is_cloud_db)) {
      mysqli_query($con, "ALTER TABLE `booking_order`
        ADD COLUMN IF NOT EXISTS `deposit_proof` varchar(200) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS `deposit_proof_status` varchar(20) NOT NULL DEFAULT 'pending'
        COMMENT 'pending=chờ duyệt,approved=đã duyệt,rejected=từ chối'");
    }

    // Cập nhật: lưu ảnh + đặt trạng thái pending_verification (chờ lễ tân xác nhận)
    $query = "UPDATE `booking_order`
      SET `deposit`=?, `payment_status`='pending_verification',
          `deposit_proof`=?, `deposit_proof_status`='pending'
      WHERE `booking_id`=? AND `user_id`=?";

    $result = update($query, [$deposit, $proof_filename, $id, $_SESSION['uId']], 'dsii');

    echo ($result > 0) ? 1 : 0;
    exit;
  }

  echo 0;
?>