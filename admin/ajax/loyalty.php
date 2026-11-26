<?php
ob_start();
require('../inc/db_config.php');
require('../inc/essentials.php');
ob_end_clean();
adminLogin();

// Helper hạng
function getLoyaltyTier($total_earned) {
    if ($total_earned >= 15000) return ['name' => 'Platinum', 'icon' => '', 'color' => '#5b6ee1'];
    if ($total_earned >= 5000)  return ['name' => 'Gold',     'icon' => '', 'color' => '#B88B4A'];
    if ($total_earned >= 1000)  return ['name' => 'Silver',   'icon' => '', 'color' => '#7a8fa6'];
    return                             ['name' => 'Member',   'icon' => '', 'color' => '#6c757d'];
}

// Danh sách users + điểm
if (isset($_POST['get_loyalty_users'])) {
    $search = isset($_POST['search']) ? '%' . trim($_POST['search']) . '%' : '%';
    $res = select(
        "SELECT `id`,`name`,`email`,`phonenum`,`profile`,`loyalty_points`,`total_points_earned`
         FROM `user_cred` WHERE `name` LIKE ? OR `email` LIKE ? ORDER BY `total_points_earned` DESC",
        [$search, $search], 'ss'
    );

    $path = USERS_IMG_PATH;
    $html = '';
    $i = 1;
    while ($row = mysqli_fetch_assoc($res)) {
        $tier = getLoyaltyTier($row['total_points_earned']);
        $badge = "<span style='background:{$tier['color']};color:#fff;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;'>{$tier['name']}</span>";
        $pts   = number_format($row['loyalty_points']);
        $total = number_format($row['total_points_earned']);
        $html .= "
        <tr>
          <td>$i</td>
          <td><img src='{$path}{$row['profile']}' style='width:40px;height:40px;border-radius:50%;object-fit:cover;'> {$row['name']}</td>
          <td>{$row['email']}</td>
          <td>{$row['phonenum']}</td>
          <td>$badge</td>
          <td><strong>$pts</strong></td>
          <td>$total</td>
          <td>
            <button onclick=\"open_adjust({$row['id']},'{$row['name']}',{$row['loyalty_points']})\"
              style='background:#B88B4A;color:#fff;border:none;padding:5px 12px;border-radius:4px;cursor:pointer;font-size:12px;'>
              Điều chỉnh
            </button>
          </td>
        </tr>";
        $i++;
    }
    echo $html ?: '<tr><td colspan="8" style="text-align:center;color:#aaa;padding:20px;">Không có dữ liệu</td></tr>';
    exit;
}

// Admin điều chỉnh điểm thủ công
if (isset($_POST['adjust_points'])) {
    $frm = filteration($_POST);
    $uid    = intval($frm['user_id']);
    $delta  = intval($frm['delta']);   // có thể âm
    $note   = $frm['note'] ?? 'Admin điều chỉnh';

    // Lấy điểm hiện tại
    $res = select("SELECT `loyalty_points`,`total_points_earned` FROM `user_cred` WHERE `id`=? LIMIT 1", [$uid], 'i');
    $row = mysqli_fetch_assoc($res);
    if (!$row) { echo 'not_found'; exit; }

    $new_pts   = max(0, (int)$row['loyalty_points'] + $delta);
    $new_total = $delta > 0 ? (int)$row['total_points_earned'] + $delta : (int)$row['total_points_earned'];

    update("UPDATE `user_cred` SET `loyalty_points`=?, `total_points_earned`=? WHERE `id`=?", [$new_pts, $new_total, $uid], 'iii');
    insert("INSERT INTO `loyalty_transactions` (`user_id`,`type`,`points`,`note`) VALUES (?,?,?,?)",
           [$uid, 'adjust', $delta, $note], 'isds');
    echo 1;
    exit;
}

// Lịch sử giao dịch của 1 user
if (isset($_POST['get_user_history'])) {
    $uid = intval($_POST['user_id']);
    $res = select(
        "SELECT lt.*, bo.order_id FROM `loyalty_transactions` lt
         LEFT JOIN `booking_order` bo ON lt.booking_id = bo.booking_id
         WHERE lt.user_id=? ORDER BY lt.created_at DESC LIMIT 30",
        [$uid], 'i'
    );
    $html = '';
    while ($row = mysqli_fetch_assoc($res)) {
        $sign  = $row['points'] >= 0 ? '+' : '';
        $color = $row['points'] >= 0 ? '#198754' : '#dc3545';
        $type_label = ['earn' => 'Tích điểm', 'redeem' => 'Dùng điểm', 'adjust' => 'Điều chỉnh'][$row['type']] ?? $row['type'];
        $booking_ref = $row['order_id'] ? "<small style='color:#888'>#{$row['order_id']}</small>" : '';
        $date = date('d/m/Y H:i', strtotime($row['created_at']));
        $html .= "<tr>
          <td>{$date}</td>
          <td>{$type_label} {$booking_ref}</td>
          <td style='color:{$color};font-weight:700;'>{$sign}{$row['points']}</td>
          <td>{$row['note']}</td>
        </tr>";
    }
    echo $html ?: '<tr><td colspan="4" style="text-align:center;color:#aaa;padding:12px;">Chưa có giao dịch</td></tr>';
    exit;
}

// Thống kê tổng quan
if (isset($_POST['get_loyalty_stats'])) {
    $total_users  = mysqli_fetch_assoc(mysqli_query($GLOBALS['con'], "SELECT COUNT(*) AS c FROM user_cred"))['c'];
    $total_pts    = mysqli_fetch_assoc(mysqli_query($GLOBALS['con'], "SELECT SUM(loyalty_points) AS s FROM user_cred"))['s'] ?? 0;
    $platinum     = mysqli_fetch_assoc(mysqli_query($GLOBALS['con'], "SELECT COUNT(*) AS c FROM user_cred WHERE total_points_earned >= 15000"))['c'];
    $gold         = mysqli_fetch_assoc(mysqli_query($GLOBALS['con'], "SELECT COUNT(*) AS c FROM user_cred WHERE total_points_earned >= 5000 AND total_points_earned < 15000"))['c'];
    $silver       = mysqli_fetch_assoc(mysqli_query($GLOBALS['con'], "SELECT COUNT(*) AS c FROM user_cred WHERE total_points_earned >= 1000 AND total_points_earned < 5000"))['c'];
    $member       = $total_users - $platinum - $gold - $silver;
    echo json_encode([
        'total_users' => $total_users,
        'total_pts'   => (int)$total_pts,
        'platinum'    => $platinum,
        'gold'        => $gold,
        'silver'      => $silver,
        'member'      => $member,
    ]);
    exit;
}
?>
