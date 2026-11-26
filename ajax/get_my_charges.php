<?php
ob_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');
ob_end_clean();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    echo '<p style="color:#dc3545;text-align:center;">Bạn chưa đăng nhập!</p>';
    exit;
}

// Xác nhận đã thanh toán bồi thường (user bấm "Tôi đã chuyển khoản")
if (isset($_POST['confirm_charge_payment'])) {
    $charge_id  = (int)($_POST['charge_id'] ?? 0);
    $booking_id = (int)($_POST['booking_id'] ?? 0);

    // Kiểm tra charge thuộc booking của user này
    $check = select(
        "SELECT bic.id FROM `booking_item_charges` bic
         INNER JOIN `booking_order` bo ON bic.booking_id = bo.booking_id
         WHERE bic.id=? AND bic.booking_id=? AND bo.user_id=? AND bic.payment_status=?",
        [$charge_id, $booking_id, $_SESSION['uId'], 'unpaid'], 'iiis'
    );

    if (mysqli_num_rows($check) == 0) {
        echo json_encode(['status' => 0]);
        exit;
    }

    update(
        "UPDATE `booking_item_charges` SET `payment_status`='pending_confirm' WHERE `id`=?",
        [$charge_id], 'i'
    );

    // Verify lại bằng SELECT để chắc chắn đã cập nhật
    $verify = select(
        "SELECT `id` FROM `booking_item_charges` WHERE `id`=? AND `payment_status`='pending_confirm' LIMIT 1",
        [$charge_id], 'i'
    );
    echo json_encode(['status' => mysqli_num_rows($verify) > 0 ? 1 : 0]);
    exit;
}

// Lấy danh sách bồi thường
if (!isset($_POST['booking_id'])) {
    echo '<p style="color:#dc3545;text-align:center;">Yêu cầu không hợp lệ!</p>';
    exit;
}

$booking_id = (int)$_POST['booking_id'];

$check = select(
    "SELECT `booking_id` FROM `booking_order` WHERE `booking_id`=? AND `user_id`=? LIMIT 1",
    [$booking_id, $_SESSION['uId']], 'ii'
);

if (mysqli_num_rows($check) == 0) {
    echo '<p style="color:#dc3545;text-align:center;">Không tìm thấy đơn đặt phòng!</p>';
    exit;
}

$res = select(
    "SELECT * FROM `booking_item_charges` WHERE `booking_id`=? ORDER BY `id` ASC",
    [$booking_id], 'i'
);

if (mysqli_num_rows($res) == 0) {
    echo '<p style="text-align:center;color:#888;">Không có khoản bồi thường nào.</p>';
    exit;
}

$total_unpaid  = 0;
$rows_charge   = '';  // nhóm cần trả (unpaid, pending_confirm, paid)
$rows_waived   = '';  // nhóm được miễn

while ($row = mysqli_fetch_assoc($res)) {
    $type_text = match($row['damage_type']) {
        'lost'   => 'Mất đồ',
        'extend' => 'Phụ thu gia hạn',
        default  => 'Hư hại',
    };
    $unit      = number_format((int)$row['unit_charge'], 0, ',', '.') . ' VND';
    $total     = number_format((int)$row['total_charge'], 0, ',', '.') . ' VND';
    $note      = htmlspecialchars($row['note'] ?? '', ENT_QUOTES);
    $charge_id = (int)$row['id'];
    $amount    = (int)$row['total_charge'];

    switch ($row['payment_status']) {
        case 'paid':
            $status_html = "<span style='background:#198754;color:#fff;padding:3px 10px;border-radius:4px;font-size:12px;font-weight:600;'>Đã thu</span>";
            $pay_btn = '';
            break;
        case 'pending_confirm':
            $status_html = "<span style='background:#B88B4A;color:#fff;padding:3px 10px;border-radius:4px;font-size:12px;font-weight:600;'>Chờ xác nhận</span>";
            $pay_btn = '';
            break;
        case 'waived':
            $status_html = "<span style='background:#198754;color:#fff;padding:3px 10px;border-radius:4px;font-size:12px;font-weight:600;'>Được miễn</span>";
            $pay_btn = '';
            break;
        default: // unpaid
            $status_html = "<span style='background:#dc3545;color:#fff;padding:3px 10px;border-radius:4px;font-size:12px;font-weight:600;'>Chưa thu</span>";
            $pay_btn = "<button onclick='openChargeQR($charge_id,$booking_id,$amount)' style='background:#fd7e14;color:#fff;border:none;padding:6px 12px;border-radius:5px;font-size:13px;cursor:pointer;margin-top:6px;font-weight:600;'>Thanh toán</button>";
            $total_unpaid += $amount;
    }

    $item_html = "
    <div id='charge-item-$charge_id' style='border:1px solid #eee;border-radius:8px;padding:12px 14px;margin-bottom:8px;background:#fff;'>
        <div style='display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px;'>
            <b style='font-size:14px;'>" . htmlspecialchars($row['item_name'], ENT_QUOTES) . "</b>
            $status_html
        </div>
        <div style='font-size:13px;color:#555;display:grid;grid-template-columns:1fr 1fr;gap:3px 12px;'>
            <span><b>Loại:</b> $type_text</span>
            <span><b>Số lượng:</b> {$row['quantity']}</span>
            <span><b>Đơn giá:</b> $unit</span>
            <span><b>Thành tiền:</b> <b style='color:#dc3545;'>$total</b></span>
        </div>
        " . ($note ? "<div style='margin-top:5px;font-size:12px;color:#888;'><b>Ghi chú:</b> $note</div>" : "") . "
        $pay_btn
    </div>";

    if ($row['payment_status'] === 'waived') {
        $rows_waived .= $item_html;
    } else {
        $rows_charge .= $item_html;
    }
}

// Hộp bồi thường (cam) — luôn hiện nếu có
if ($rows_charge) {
    $total_unpaid_text = number_format($total_unpaid, 0, ',', '.');
    echo "
    <div style='border:2px solid #fd7e14;border-radius:10px;padding:14px;margin-bottom:14px;'>
        <div style='display:flex;align-items:center;gap:8px;margin-bottom:10px;'>
            <span style='background:#fd7e14;color:#fff;padding:4px 12px;border-radius:5px;font-size:13px;font-weight:700;'>Khoản bồi thường</span>
        </div>
        $rows_charge";

    if ($total_unpaid > 0) {
        echo "<div style='border-top:1px solid #fd7e14;margin-top:8px;padding-top:8px;text-align:right;'>
            <b style='font-size:14px;color:#dc3545;'>Tổng cần nộp: $total_unpaid_text VND</b>
        </div>";
    }
    echo "</div>";
}

// Hộp miễn thu (xanh lá) — chỉ hiện nếu có waived
if ($rows_waived) {
    echo "
    <div style='border:2px solid #198754;border-radius:10px;padding:14px;'>
        <div style='display:flex;align-items:center;gap:8px;margin-bottom:10px;'>
            <span style='background:#198754;color:#fff;padding:4px 12px;border-radius:5px;font-size:13px;font-weight:700;'>Miễn bồi thường</span>
        </div>
        $rows_waived
    </div>";
}
