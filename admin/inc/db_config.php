<?php

// Load environment variables from project root .env if available
$env_path = __DIR__ . '/../../.env';
if (file_exists($env_path)) {
  $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    if (strpos(trim($line), '#') === 0) continue;
    list($name, $value) = array_map('trim', explode('=', $line, 2));
    if (!array_key_exists($name, $_ENV)) {
      putenv("{$name}={$value}");
      $_ENV[$name] = $value;
    }
  }
}

$mysql_url = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
if ($mysql_url !== '' && strpos($mysql_url, 'mysql://') === 0) {
  $parsed = parse_url($mysql_url);
  $hname = $parsed['host'] ?? 'localhost';
  $port  = (int)($parsed['port'] ?? 3306);
  $uname = isset($parsed['user']) ? urldecode($parsed['user']) : 'root';
  $pass  = isset($parsed['pass']) ? urldecode($parsed['pass']) : '';
  $db    = isset($parsed['path']) ? ltrim($parsed['path'], '/') : 'quanlykhachsan';
} else {
  $hname = getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: 'localhost';
  $port  = (int)(getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: 3306);
  $uname = getenv('DB_USER') ?: getenv('MYSQLUSER') ?: 'root';
  $pass  = getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '');
  $db    = getenv('DB_NAME') ?: getenv('MYSQLDATABASE') ?: 'quanlykhachsan';
}

date_default_timezone_set('Asia/Ho_Chi_Minh');

mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect($hname, $uname, $pass, $db, $port);

if(!$con){
  die("Cannot Connect to Database: " . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8mb4');
mysqli_query($con, "SET SESSION sql_mode=(SELECT REPLACE(REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''),'STRICT_TRANS_TABLES',''))");
mysqli_query($con, "SET time_zone = '+07:00'");

// Chỉ chạy auto-migrate cục bộ (trên Railway DB đã import đầy đủ từ quanlykhachsan.sql)
$is_cloud_db = (getenv('MYSQL_URL') || getenv('MYSQLHOST') || getenv('RAILWAY_ENVIRONMENT_ID'));
if (!$is_cloud_db) {

// Tự động tạo bảng otp_codes nếu chưa có
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `otp_codes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `type` enum('register','forgot') NOT NULL DEFAULT 'register',
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `email_type` (`email`, `type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// Tự động thêm cột cccd_image vào user_cred nếu chưa có
mysqli_query($con, "ALTER TABLE `user_cred` ADD COLUMN IF NOT EXISTS `cccd_image` varchar(200) DEFAULT NULL");

// Đảm bảo cột status trong room_numbers hỗ trợ giá trị 2 (đang dọn phòng)
mysqli_query($con, "ALTER TABLE `room_numbers` MODIFY COLUMN `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=available,2=cleaning,0=maintenance'");

// Thêm cột deposit_proof và deposit_proof_status vào booking_order nếu chưa có
mysqli_query($con, "ALTER TABLE `booking_order`
  ADD COLUMN IF NOT EXISTS `deposit_proof` varchar(200) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `deposit_proof_status` varchar(20) NOT NULL DEFAULT 'pending'
  COMMENT 'pending=chờ duyệt,approved=đã duyệt,rejected=từ chối'");

// ── Loyalty system ──────────────────────────────────────────
// Thêm cột điểm tích lũy vào user_cred nếu chưa có
mysqli_query($con, "ALTER TABLE `user_cred`
  ADD COLUMN IF NOT EXISTS `loyalty_points` decimal(15,2) NOT NULL DEFAULT 0 COMMENT 'Điểm hiện có',
  ADD COLUMN IF NOT EXISTS `total_points_earned` decimal(15,2) NOT NULL DEFAULT 0 COMMENT 'Tổng điểm tích lũy từ trước đến nay'");

// Đảm bảo cột là decimal(15,2) — chạy mỗi lần load để tự migrate
mysqli_query($con, "ALTER TABLE `user_cred`
  CHANGE COLUMN `loyalty_points` `loyalty_points` decimal(15,2) NOT NULL DEFAULT 0,
  CHANGE COLUMN `total_points_earned` `total_points_earned` decimal(15,2) NOT NULL DEFAULT 0");
mysqli_query($con, "ALTER TABLE `loyalty_transactions`
  CHANGE COLUMN `points` `points` decimal(15,2) NOT NULL");

// Thêm cột redeemed_points và points_discount vào booking_order nếu chưa có
mysqli_query($con, "ALTER TABLE `booking_order`
  ADD COLUMN IF NOT EXISTS `redeemed_points` int(11) NOT NULL DEFAULT 0 COMMENT 'Điểm đã dùng để giảm giá',
  ADD COLUMN IF NOT EXISTS `points_discount` int(11) NOT NULL DEFAULT 0 COMMENT 'Số tiền giảm từ điểm (VNĐ)'");

// Tự động tạo bảng loyalty_transactions nếu chưa có
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `loyalty_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `type` enum('earn','redeem','adjust') NOT NULL DEFAULT 'earn',
  `points` decimal(15,2) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

mysqli_query($con, "CREATE TABLE IF NOT EXISTS `booking_change_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `request_type` varchar(30) NOT NULL,
  `new_checkin` date NOT NULL,
  `new_checkout` date NOT NULL,
  `new_total` int(11) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `admin_note` varchar(255) DEFAULT NULL,
  `datentime` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// Fix bảng cũ thiếu PRIMARY KEY và AUTO_INCREMENT
$has_pk = mysqli_fetch_assoc(mysqli_query($con,
    "SELECT COUNT(*) c FROM information_schema.KEY_COLUMN_USAGE
      WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='booking_change_requests' AND CONSTRAINT_NAME='PRIMARY'"))['c'];
if (!$has_pk) {
    mysqli_query($con, "ALTER TABLE `booking_change_requests` ADD PRIMARY KEY (`id`)");
    mysqli_query($con, "ALTER TABLE `booking_change_requests` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT");
}


// Tự động tạo bảng chat_sessions (live chat handoff)
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `chat_sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `status` enum('waiting','active','closed') NOT NULL DEFAULT 'waiting',
  `bot_history` mediumtext DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_status` (`user_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// Tự động tạo bảng chat_messages (tin nhắn live chat)
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `chat_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` int(11) NOT NULL,
  `sender` enum('guest','staff') NOT NULL,
  `sender_name` varchar(150) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// Thêm cột thông tin hoàn tiền vào booking_order nếu chưa có
mysqli_query($con, "ALTER TABLE `booking_order`
  ADD COLUMN IF NOT EXISTS `refund_bank_name`    varchar(100) DEFAULT NULL COMMENT 'Tên ngân hàng',
  ADD COLUMN IF NOT EXISTS `refund_bank_account`  varchar(50)  DEFAULT NULL COMMENT 'Số tài khoản',
  ADD COLUMN IF NOT EXISTS `refund_qr_image`      varchar(200) DEFAULT NULL COMMENT 'Ảnh QR chuyển khoản'
");

// Thêm cột thời gian hủy để tính chính sách hoàn tiền chính xác
mysqli_query($con, "ALTER TABLE `booking_order`
  ADD COLUMN IF NOT EXISTS `cancelled_at` datetime DEFAULT NULL COMMENT 'Thời điểm khách hủy đặt phòng'
");
}

function filteration($data) {
  foreach($data as $key => $value){
    $value = trim($value);
    $value = htmlspecialchars($value);
    $value = stripslashes($value);
    $value = strip_tags($value);
    $data[$key] = $value;
  }
  return $data;
}
  
function selectAll($table) {
  $con = $GLOBALS['con'];
  $res = mysqli_query($con, "SELECT * FROM $table");
  return $res;
}
  
function select($sql, $values, $datatypes) {
  $con = $GLOBALS['con'];
  if($stmt = mysqli_prepare($con, $sql)){
    mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    if(mysqli_stmt_execute($stmt)){
      $res = mysqli_stmt_get_result($stmt);
      mysqli_stmt_close($stmt);
      return $res;
    }
    else{
      mysqli_stmt_close($stmt);
      die("Query cannot be executed - Execute");
    }
  }
  else{
    die("Query cannot be executed - Select");
  }
}

function update($sql, $values, $datatypes) {
  $con = $GLOBALS['con'];
  if($stmt = mysqli_prepare($con, $sql)){
    mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    if(mysqli_stmt_execute($stmt)){
      $res = mysqli_stmt_affected_rows($stmt);
      mysqli_stmt_close($stmt);
      return $res;
    }
    else{
      mysqli_stmt_close($stmt);
      die("Query cannot be executed - Update");
    }
  }
  else{
    die("Query cannot be executed - Update");
  }
}

function insert($sql,$values,$datatypes) {
  $con = $GLOBALS['con'];
  if($stmt = mysqli_prepare($con, $sql)){
    mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    if(mysqli_stmt_execute($stmt)){
      $res = mysqli_stmt_affected_rows($stmt);
      mysqli_stmt_close($stmt);
      return $res;
    }
    else{
      mysqli_stmt_close($stmt);
      die("Query cannot be executed - Insert");
    }
  }
  else{
    die("Query cannot be executed - Insert");
  }
}

function delete($sql, $values, $datatypes) {
  $con = $GLOBALS['con'];
  if($stmt = mysqli_prepare($con, $sql)){
    mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    if(mysqli_stmt_execute($stmt)){
      $res = mysqli_stmt_affected_rows($stmt);
      mysqli_stmt_close($stmt);
      return $res;
    }
    else{
      mysqli_stmt_close($stmt);
      die("Query cannot be executed - Delete");
    }
  }
  else{
    die("Query cannot be executed - Delete");
  }
}
?>