<?php
// Vai trò bếp phụ đã được tích hợp vào nhân viên (donphong.php)
require_once('inc/db_config.php');
staffLogin(['bep_phu']); // giữ check để không lỗi nếu ai truy cập trực tiếp
header('Location: donphong.php');
exit;
