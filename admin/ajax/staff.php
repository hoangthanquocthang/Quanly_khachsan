<?php
ob_start();
require('../inc/essentials.php');
require('../inc/db_config.php');
ob_end_clean();
adminLogin();
header('Content-Type: application/json');

// Lấy danh sách
if (isset($_POST['get_staff'])) {
    $q = mysqli_query($con, "SELECT id,username,password,full_name,role,status,created_at FROM staff ORDER BY id ASC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) $rows[] = $r;
    echo json_encode(['data' => $rows]);
    exit;
}

// Thêm nhân viên
if (isset($_POST['add_staff'])) {
    $username  = mysqli_real_escape_string($con, trim($_POST['username']));
    $password  = mysqli_real_escape_string($con, trim($_POST['password']));
    $full_name = mysqli_real_escape_string($con, trim($_POST['full_name']));
    $role      = mysqli_real_escape_string($con, $_POST['role']);
    $ok = mysqli_query($con,
        "INSERT INTO staff(username,password,full_name,role) VALUES('$username','$password','$full_name','$role')");
    echo $ok ? '1' : '0';
    exit;
}

// Đổi mật khẩu
if (isset($_POST['change_pass'])) {
    $id   = (int)$_POST['staff_id'];
    $pass = mysqli_real_escape_string($con, trim($_POST['password']));
    $ok   = mysqli_query($con, "UPDATE staff SET password='$pass' WHERE id=$id");
    echo $ok ? '1' : '0';
    exit;
}

// Khoá / mở
if (isset($_POST['toggle_staff'])) {
    $id = (int)$_POST['staff_id'];
    mysqli_query($con, "UPDATE staff SET status=1-status WHERE id=$id");
    echo '1';
    exit;
}

// Xoá
if (isset($_POST['delete_staff'])) {
    $id = (int)$_POST['staff_id'];
    mysqli_query($con, "DELETE FROM staff WHERE id=$id");
    echo '1';
    exit;
}

echo json_encode(['error' => 'invalid']);
?>
