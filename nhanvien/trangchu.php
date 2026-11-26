<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once('inc/db_config.php');
staffLogin();
$role = $_SESSION['staff_role'];
$map = [
    'manager'   => 'quanly.php',
    'le_tan'    => 'letan.php',
    'nhan_vien' => 'nhanvien.php',
    'bep_truong'=> 'beptruong.php',
];
header('Location: ' . ($map[$role] ?? 'dangnhap.php'));
exit;
?>
