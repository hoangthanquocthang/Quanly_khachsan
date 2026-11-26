<?php
ob_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');
ob_end_clean();
session_start();

// Helper: tính hạng từ total_points_earned
function getLoyaltyTier($total_earned) {
    if ($total_earned >= 15000) return ['name' => 'Platinum', 'icon' => '', 'color' => '#5b6ee1', 'next' => null, 'next_pts' => null];
    if ($total_earned >= 5000)  return ['name' => 'Gold',     'icon' => '', 'color' => '#B88B4A', 'next' => 'Platinum', 'next_pts' => 15000 - $total_earned];
    if ($total_earned >= 1000)  return ['name' => 'Silver',   'icon' => '', 'color' => '#7a8fa6', 'next' => 'Gold',     'next_pts' => 5000  - $total_earned];
    return                             ['name' => 'Member',   'icon' => '', 'color' => '#6c757d', 'next' => 'Silver',   'next_pts' => 1000  - $total_earned];
}

// Lấy thông tin điểm + hạng của người dùng đang đăng nhập
if (isset($_POST['get_loyalty_info'])) {
    if (!isset($_SESSION['login']) || !$_SESSION['login']) { echo json_encode(['error' => 'not_logged']); exit; }
    $uid = intval($_SESSION['uId']);
    $res = select("SELECT `loyalty_points`, `total_points_earned` FROM `user_cred` WHERE `id`=? LIMIT 1", [$uid], 'i');
    $row = mysqli_fetch_assoc($res);
    if (!$row) { echo json_encode(['error' => 'not_found']); exit; }

    $tier = getLoyaltyTier($row['total_points_earned']);

    // Lịch sử giao dịch gần nhất
    $hist_res = select(
        "SELECT `type`,`points`,`note`,`created_at` FROM `loyalty_transactions` WHERE `user_id`=? ORDER BY `created_at` DESC LIMIT 10",
        [$uid], 'i'
    );
    $history = [];
    while ($h = mysqli_fetch_assoc($hist_res)) $history[] = $h;

    echo json_encode([
        'points'        => (float)$row['loyalty_points'],
        'total_earned'  => (float)$row['total_points_earned'],
        'tier'          => $tier,
        'history'       => $history,
    ]);
    exit;
}

// Kiểm tra điểm có thể dùng khi đặt phòng
if (isset($_POST['check_redeem'])) {
    if (!isset($_SESSION['login']) || !$_SESSION['login']) { echo json_encode(['error' => 'not_logged']); exit; }
    $uid = intval($_SESSION['uId']);
    $use_pts = intval($_POST['use_points'] ?? 0);

    $res = select("SELECT `loyalty_points` FROM `user_cred` WHERE `id`=? LIMIT 1", [$uid], 'i');
    $row = mysqli_fetch_assoc($res);
    $available = (float)($row['loyalty_points'] ?? 0);

    if ($use_pts > $available) { echo json_encode(['error' => 'not_enough', 'available' => $available]); exit; }
    // 1 điểm = 1.000 VNĐ
    $discount = $use_pts * 1000;
    echo json_encode(['ok' => true, 'discount' => $discount, 'use_points' => $use_pts]);
    exit;
}
?>
