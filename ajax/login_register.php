<?php 
ob_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');
ob_end_clean();

date_default_timezone_set('Asia/Ho_Chi_Minh');
require_once('send_otp_mail.php');

// =============================================
// GỬI OTP ĐĂNG KÝ (bước 1: kiểm tra + gửi OTP)
// =============================================
if(isset($_POST['send_register_otp'])) {
    $data = filteration($_POST);
    $email = $data['email'];
    $phone = $data['phonenum'];
    $pincode = $data['pincode'];

    // Validate SĐT: 10 số, bắt đầu 0
    if(!preg_match('/^0[0-9]{9}$/', $phone)) {
        echo 'invalid_phone'; exit;
    }

    // Validate CCCD: đúng 12 số
    if(!preg_match('/^[0-9]{12}$/', $pincode)) {
        echo 'invalid_pincode'; exit;
    }

    // Kiểm tra email/SĐT đã tồn tại chưa
    $u_exist = select("SELECT * FROM `user_cred` WHERE `email` = ? OR `phonenum` = ? LIMIT 1", [$email, $phone], "ss");
    if(mysqli_num_rows($u_exist) != 0) {
        $row = mysqli_fetch_assoc($u_exist);
        echo ($row['email'] == $email) ? 'email_already' : 'phone_already';
        exit;
    }

    // Tạo OTP 6 số
    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    // Xoá OTP cũ của email này
    mysqli_query($con, "DELETE FROM `otp_codes` WHERE `email` = '".mysqli_real_escape_string($con,$email)."' AND `type` = 'register'");

    // Lưu OTP mới
    insert("INSERT INTO `otp_codes` (`email`, `otp`, `type`, `expires_at`) VALUES (?, ?, 'register', ?)", [$email, $otp, $expires_at], "sss");

    // Gửi email
    if(sendOTPEmail($email, $otp, 'register')) {
        echo 'otp_sent';
    } else {
        echo 'mail_failed';
    }
    exit;
}

// =============================================
// ĐĂNG KÝ (bước 2: xác thực OTP + lưu user)
// =============================================
if(isset($_POST['register'])) {
    $data = filteration($_POST);
    $otp_input = trim($data['otp_code']);

    // Kiểm tra OTP
    $now = date('Y-m-d H:i:s');
    $otp_row = select(
        "SELECT * FROM `otp_codes` WHERE `email` = ? AND `type` = 'register' AND `used` = 0 AND `expires_at` > ? ORDER BY `id` DESC LIMIT 1",
        [$data['email'], $now], "ss"
    );

    if(mysqli_num_rows($otp_row) == 0) {
        echo 'otp_expired'; exit;
    }

    $otp_data = mysqli_fetch_assoc($otp_row);
    if($otp_data['otp'] !== $otp_input) {
        echo 'otp_wrong'; exit;
    }

    // Đánh dấu OTP đã dùng
    update("UPDATE `otp_codes` SET `used` = 1 WHERE `id` = ?", [$otp_data['id']], "i");

    // Match password
    if($data['pass'] != $data['cpass']) {
        echo 'pass_mismatch'; exit;
    }

    // Upload ảnh đại diện
    $img = 'chill-guy.png';
    if(isset($_FILES['profile']) && $_FILES['profile']['error'] == UPLOAD_ERR_OK) {
        $img = uploadUserImage($_FILES['profile']);
        if($img == 'inv_img') { echo 'inv_img'; exit; }
        if($img == 'upd_failed') { echo 'upd_failed'; exit; }
    }

    // Upload ảnh CCCD
    $cccd_img = null;
    if(isset($_FILES['cccd_image']) && $_FILES['cccd_image']['error'] == UPLOAD_ERR_OK) {
        $cccd_img = uploadCCCDImage($_FILES['cccd_image']);
        if($cccd_img == 'inv_img') { echo 'inv_cccd'; exit; }
        if($cccd_img == 'upd_failed') { echo 'upd_failed'; exit; }
    } else {
        echo 'cccd_required'; exit;
    }

    // Insert user
    $query = "INSERT INTO `user_cred` (`name`, `email`, `phonenum`, `address`, `pincode`, `cccd_image`, `dob`, `profile`, `password`, `is_verified`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
    $values = [$data['name'], $data['email'], $data['phonenum'], $data['address'], $data['pincode'], $cccd_img, $data['dob'], $img, $data['pass']];
    if(insert($query, $values, 'ssssissss')) {
        echo 'registration_success';
    } else {
        echo 'ins_failed';
    }
    exit;
}

// =============================================
// ĐĂNG NHẬP
// =============================================
if(isset($_POST['login'])) {
    $data = filteration($_POST);

    $query = "SELECT * FROM `user_cred` WHERE `email` = ? OR `phonenum` = ? LIMIT 1";
    $values = [$data['email_mob'], $data['email_mob']];
    $res = select($query, $values, "ss");

    if(mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);

        if($row['status'] != 1) {
            echo 'inactive'; exit;
        }

        if($data['pass'] == $row['password']) {
            session_start();
            $_SESSION['login'] = true;
            $_SESSION['uId'] = $row['id'];
            $_SESSION['uName'] = $row['name'];
            $_SESSION['uPic'] = $row['profile'];
            echo 'login_success';
        } else {
            echo 'invalid_password';
        }
    } else {
        echo 'invalid_email_mob';
    }
    exit;
}

// =============================================
// QUÊN MẬT KHẨU - Gửi OTP
// =============================================
if(isset($_POST['send_forgot_otp'])) {
    $data = filteration($_POST);
    $email = $data['email'];

    // Kiểm tra email có tồn tại không
    $user = select("SELECT * FROM `user_cred` WHERE `email` = ? LIMIT 1", [$email], "s");
    if(mysqli_num_rows($user) == 0) {
        echo 'email_not_found'; exit;
    }

    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    delete("DELETE FROM `otp_codes` WHERE `email` = ? AND `type` = 'forgot'", [$email], "s");
    insert("INSERT INTO `otp_codes` (`email`, `otp`, `type`, `expires_at`) VALUES (?, ?, 'forgot', ?)", [$email, $otp, $expires_at], "sss");

    if(sendOTPEmail($email, $otp, 'forgot')) {
        echo 'otp_sent';
    } else {
        echo 'mail_failed';
    }
    exit;
}

// =============================================
// QUÊN MẬT KHẨU - Xác thực OTP
// =============================================
if(isset($_POST['verify_forgot_otp'])) {
    $data = filteration($_POST);
    $email = $data['email'];
    $otp_input = trim($data['otp_code']);

    $now = date('Y-m-d H:i:s');
    $otp_row = select(
        "SELECT * FROM `otp_codes` WHERE `email` = ? AND `type` = 'forgot' AND `used` = 0 AND `expires_at` > ? ORDER BY `id` DESC LIMIT 1",
        [$email, $now], "ss"
    );

    if(mysqli_num_rows($otp_row) == 0) {
        echo 'otp_expired'; exit;
    }

    $otp_data = mysqli_fetch_assoc($otp_row);
    if($otp_data['otp'] !== $otp_input) {
        echo 'otp_wrong'; exit;
    }

    // Lấy thông tin tài khoản để hiển thị
    $user = select("SELECT `id`, `name`, `email`, `profile` FROM `user_cred` WHERE `email` = ? LIMIT 1", [$email], "s");
    $user_row = mysqli_fetch_assoc($user);

    // Đánh dấu OTP đã dùng và lưu xác nhận trong session
    update("UPDATE `otp_codes` SET `used` = 1 WHERE `id` = ?", [$otp_data['id']], "i");
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['forgot_verified_email'] = $user_row['email'];
    $_SESSION['forgot_verified_at']    = time();

    echo json_encode([
        'status' => 'verified',
        'name'   => $user_row['name'],
        'email'  => $user_row['email'],
        'pic'    => $user_row['profile']
    ]);
    exit;
}

// =============================================
// QUÊN MẬT KHẨU - Đặt mật khẩu mới
// =============================================
if(isset($_POST['reset_password'])) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $data = filteration($_POST);
    $email = $data['email'];

    if (
        empty($_SESSION['forgot_verified_email']) ||
        $_SESSION['forgot_verified_email'] !== $email ||
        (time() - ($_SESSION['forgot_verified_at'] ?? 0)) > 900
    ) {
        echo 'otp_expired'; exit;
    }

    if($data['new_pass'] != $data['confirm_pass']) {
        echo 'pass_mismatch'; exit;
    }

    if(strlen($data['new_pass']) < 5) {
        echo 'pass_too_short'; exit;
    }

    $affected = update("UPDATE `user_cred` SET `password` = ? WHERE `email` = ?", [$data['new_pass'], $email], "ss");
    if($affected > 0) {
        unset($_SESSION['forgot_verified_email'], $_SESSION['forgot_verified_at']);
        echo 'reset_success';
    } else {
        echo 'reset_failed';
    }
    exit;
}
?>
