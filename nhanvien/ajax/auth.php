<?php
require_once('../inc/db_config.php');
if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        echo 'error';
        exit;
    }

    $res = select("SELECT * FROM `staff` WHERE `username`=? LIMIT 1", [$username], 's');
    $row = ($res && mysqli_num_rows($res) === 1) ? mysqli_fetch_assoc($res) : null;

    if (!$row)           { echo 'error';    exit; }
    if (!$row['status']) { echo 'inactive'; exit; }
    if ($row['password'] !== $password) { echo 'error'; exit; }

    $_SESSION['staff_id']       = $row['id'];
    $_SESSION['staff_name']     = trim($row['full_name']);
    $_SESSION['staff_role']     = $row['role'];
    $_SESSION['staff_username'] = $row['username'];
    $_SESSION['nv_login']       = true;
    echo 'success';
}

if (isset($_POST['logout'])) {
    session_destroy();
    echo 'ok';
}
?>
