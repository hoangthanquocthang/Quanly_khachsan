<?php
require_once('../inc/db_config.php');
if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_POST['login'])) {
    $username = trim(mysqli_real_escape_string($con, $_POST['username']));
    $password = trim($_POST['password']);

    $row = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT * FROM `staff`WHERE `username`='$username' LIMIT 1"
    ));

    if (!$row)           { echo 'error';    exit; }
    if (!$row['status']) { echo 'inactive'; exit; }
    if ($row['password'] !== $password) { echo 'error'; exit; }

    $_SESSION['staff_id']       = $row['id'];
    $_SESSION['staff_name']     = $row['full_name'];
    $_SESSION['staff_role']     = $row['role'];
    $_SESSION['staff_username'] = $row['username'];
    echo 'success';
}

if (isset($_POST['logout'])) {
    session_destroy();
    echo 'ok';
}
?>
