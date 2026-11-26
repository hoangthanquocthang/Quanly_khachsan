<?php
// Load cấu hình DB từ admin/inc/db_config.php chung
require_once(__DIR__ . '/../../admin/inc/db_config.php');

if (empty($is_cloud_db)) {
// ── Tự động tạo bảng staff ─────────────────────────────────────────────────
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `staff`(
  `id`int(11) NOT NULL AUTO_INCREMENT,
  `username`varchar(100) NOT NULL,
  `password`varchar(150) NOT NULL,
  `full_name`varchar(150) NOT NULL,
  `role`enum('manager','le_tan','nhan_vien','bep_truong') NOT NULL,
  `status`tinyint(1) NOT NULL DEFAULT 1,
  `created_at`datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username`(`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// Đảm bảo cột status trong room_numbers hỗ trợ giá trị 2 (đang dọn phòng)
mysqli_query($con, "ALTER TABLE `room_numbers` MODIFY COLUMN `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=available,2=cleaning,0=maintenance'");

// ── Tự động tạo bảng cleaning_tasks ───────────────────────────────────────
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `cleaning_tasks`(
  `id`int(11) NOT NULL AUTO_INCREMENT,
  `booking_id`int(11) DEFAULT NULL,
  `room_no`varchar(50) NOT NULL,
  `room_name`varchar(150) DEFAULT NULL,
  `assigned_to`int(11) DEFAULT NULL,
  `status`enum('pending','in_progress','done') NOT NULL DEFAULT 'pending',
  `note`text DEFAULT NULL,
  `created_at`datetime NOT NULL DEFAULT current_timestamp(),
  `done_at`datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// ── Tự động tạo bảng staff_task_log (tính công) ───────────────────────────
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `staff_task_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `staff_id` int(11) NOT NULL COMMENT 'Nhân viên thực hiện',
  `task_type` enum('cleaning','food','checkin','checkout') NOT NULL COMMENT 'Loại task',
  `ref_id` int(11) DEFAULT NULL COMMENT 'ID tham chiếu (cleaning_tasks.id / food_orders.id / booking_id)',
  `detail` varchar(255) DEFAULT NULL COMMENT 'Mô tả ngắn',
  `done_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `staff_date` (`staff_id`, `done_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// Thêm cột assigned_to vào food_orders nếu chưa có (nhân viên bếp nhận đơn)
mysqli_query($con, "ALTER TABLE `food_orders`
  ADD COLUMN IF NOT EXISTS `assigned_to` int(11) DEFAULT NULL COMMENT 'staff.id nhận đơn'");

// ── Tạo tài khoản mặc định nếu chưa có ────────────────────────────────────
$check = mysqli_fetch_assoc(mysqli_query($con, "SELECT id FROM `staff` LIMIT 1"));
if (!$check) {
    $defaults = [
        ['manager',   'quanly',    '123456', 'Nguyễn Minh Tuấn'],
        // Lễ tân (5 tài khoản)
        ['le_tan',    'letan01',   '123456', 'Trần Thị Hương'],
        ['le_tan',    'letan02',   '123456', 'Phạm Văn Khoa'],
        ['le_tan',    'letan03',   '123456', 'Bùi Thị Ngọc'],
        ['le_tan',    'letan04',   '123456', 'Đinh Văn Long'],
        ['le_tan',    'letan05',   '123456', 'Nguyễn Thị Ánh'],
        // Nhân viên (5 tài khoản)
        ['nhan_vien', 'nhanvien01','123456', 'Lê Thị Mai'],
        ['nhan_vien', 'nhanvien02','123456', 'Vũ Văn Đức'],
        ['nhan_vien', 'nhanvien03','123456', 'Trịnh Thị Loan'],
        ['nhan_vien', 'nhanvien04','123456', 'Cao Văn Tùng'],
        ['nhan_vien', 'nhanvien05','123456', 'Phan Thị Thảo'],
        // Bếp trưởng
        ['bep_truong','beptruong', '123456', 'Hoàng Thị Lan'],
    ];
    foreach ($defaults as $d) {
        mysqli_query($con, "INSERT INTO `staff`(`username`,`password`,`full_name`,`role`) VALUES('{$d[1]}','{$d[2]}','{$d[3]}','{$d[0]}')");
    }
}

// ── Đổi username donphong* → nhanvien* cho DB đã có dữ liệu ───────────────
for ($i = 1; $i <= 5; $i++) {
    mysqli_query($con, "UPDATE `staff` SET `username`='nhanvien0{$i}' WHERE `username`='donphong0{$i}'");
}

// ── Xóa tài khoản bep_phu khỏi DB ─────────────────────────────────────────
mysqli_query($con, "DELETE FROM `staff` WHERE `role`='bep_phu'");

// ── Cập nhật enum role bỏ bep_phu (nếu DB cũ còn dùng enum cũ) ────────────
mysqli_query($con, "ALTER TABLE `staff` MODIFY COLUMN `role` enum('manager','le_tan','nhan_vien','bep_truong') NOT NULL");
}

// ── Kiểm tra đăng nhập ─────────────────────────────────────────────────────
function staffLogin($roles = []) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['staff_id'])) {
        header('Location: ' . str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) . 'nhanvien/dangnhap.php');
        exit;
    }
    if (!empty($roles) && !in_array($_SESSION['staff_role'], $roles)) {
        header('Location: ' . str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) . 'nhanvien/dangnhap.php');
        exit;
    }
}

if (!defined('STAFF_SITE_URL')) {
    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme   = $is_https ? 'https' : 'http';
    $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $doc_root = !empty($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
    $app_root = str_replace('\\', '/', realpath(__DIR__ . '/../..'));
    $sub_path = ($doc_root && strpos($app_root, $doc_root) === 0)
        ? trim(substr($app_root, strlen($doc_root)), '/')
        : '';
    define('STAFF_SITE_URL', $scheme . '://' . $host . '/' . ($sub_path !== '' ? $sub_path . '/' : ''));
}
?>