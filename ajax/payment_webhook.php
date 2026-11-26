<?php
// ============================================================
// Casso Webhook — Tự động xác nhận đặt cọc khi nhận CK MB
// ============================================================

// Kết nối DB & nạp biến môi trường từ .env
require_once __DIR__ . '/../admin/inc/db_config.php';

define('CASSO_SECRET', getenv('CASSO_SECRET') ?: '');

// Đọc dữ liệu từ Casso gửi về
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

// Ghi log để debug (xem tại ajax/webhook_log.txt)
file_put_contents(__DIR__ . '/webhook_log.txt', date('Y-m-d H:i:s') . "\n" . $raw . "\n\n", FILE_APPEND);

// Xác thực key bảo mật
$secret = isset($_SERVER['HTTP_SECURE_TOKEN']) ? $_SERVER['HTTP_SECURE_TOKEN'] : '';
if (CASSO_SECRET === '' || !hash_equals(CASSO_SECRET, $secret)) {
    // Ghi log để biết token thực tế nhận được
    file_put_contents(__DIR__ . '/webhook_log.txt',
        date('Y-m-d H:i:s') . " AUTH FAIL — token nhan duoc: [" . $secret . "]\n\n",
        FILE_APPEND
    );
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Kiểm tra dữ liệu hợp lệ
if (empty($data) || !isset($data['data']) || !is_array($data['data'])) {
    http_response_code(200);
    echo json_encode(['status' => 'no_data']);
    exit;
}

foreach ($data['data'] as $transaction) {
    $amount      = (int)($transaction['amount'] ?? 0);
    $description = strtoupper($transaction['description'] ?? '');
    $tid         = $transaction['tid'] ?? '';

    // Chỉ xử lý tiền vào
    if ($amount <= 0) continue;

    // Tìm mã booking trong nội dung CK — định dạng: DATCOC [booking_id], DATCOC ORD_..., hoặc BOOKING[booking_id]
    $booking_id = null;
    $order_id_str = null;
    if (preg_match('/DATCOC\s*(ORD[_\-]?\w+)/i', $description, $m)) {
        // Dạng mới: DATCOC ORD_xxxx hoặc DATCOCORDxxxx — tra theo order_id
        // Chuẩn hóa: thêm _ nếu thiếu (ORD27052026321 -> ORD_27052026321)
        $raw = strtoupper(trim($m[1]));
        $order_id_str = preg_replace('/^ORD(?!_)/', 'ORD_', $raw);
    } elseif (preg_match('/DATCOC\s*(\d+)/i', $description, $m)) {
        $booking_id = (int)$m[1];
    } elseif (preg_match('/BOOKING\s*(\d+)/i', $description, $m)) {
        $booking_id = (int)$m[1];
    } elseif (preg_match('/DC\s*(\d+)/i', $description, $m)) {
        $booking_id = (int)$m[1];
    }

    // Nếu có order_id dạng ORD_... thì tra ngược ra booking_id
    if ($order_id_str && !$booking_id) {
        $stmt2 = mysqli_prepare($con, "SELECT booking_id FROM booking_order WHERE UPPER(order_id)=? LIMIT 1");
        mysqli_stmt_bind_param($stmt2, 's', $order_id_str);
        mysqli_stmt_execute($stmt2);
        $res2 = mysqli_stmt_get_result($stmt2);
        if ($row2 = mysqli_fetch_assoc($res2)) {
            $booking_id = (int)$row2['booking_id'];
        }
    }

    // Ghi log booking_id tìm được
    file_put_contents(__DIR__ . '/webhook_log.txt',
        date('Y-m-d H:i:s') . " PARSED booking_id=" . ($booking_id ?? 'null') . " amount=$amount desc=$description\n\n",
        FILE_APPEND
    );

    // ── Xử lý đơn đồ ăn FOODORD ────────────────────────────────────────
    // Nhận dạng cả 2 định dạng:
    //   Mới (khoảng trắng): THANHTOAN FOODORD 27052026 104 689
    //   Cũ (gạch dưới):     THANHTOAN FOODORD_27052026_104_354
    $is_food_order = false;
    $fo_code_search = null;

    // Chuẩn hóa: thay _ thành space trong phần FOODORD... để dùng chung 1 regex
    $desc_normalized = preg_replace('/FOODORD_/', 'FOODORD ', $description);
    $desc_normalized = preg_replace('/_(?=\d)/', ' ', $desc_normalized);

    if (preg_match('/FOODORD\s+(\d{8})\s+(\S+)\s+(\d+)/i', $desc_normalized, $fm)) {
        $is_food_order = true;
        $fo_date = $fm[1];
        $fo_room = preg_replace('/_/', '', $fm[2]); // bỏ _ thừa nếu có
        $fo_rand = $fm[3];
        // Tìm kiếm linh hoạt: thử cả 2 định dạng space và underscore
        $fo_code_space = strtoupper('FOODORD ' . $fo_date . ' ' . $fo_room . ' ' . $fo_rand);
        $fo_code_under = strtoupper('FOODORD_' . $fo_date . '_' . $fo_room . '_' . $fo_rand);
    }

    if ($is_food_order) {
        // Tìm đơn khớp (thử space trước, sau đó underscore)
        $fo_row = null;
        foreach ([$fo_code_space, $fo_code_under] as $try_code) {
            $fo_stmt = mysqli_prepare($con, "SELECT id, user_id, total_amount, payment_status, status FROM food_orders WHERE UPPER(order_code)=? LIMIT 1");
            mysqli_stmt_bind_param($fo_stmt, 's', $try_code);
            mysqli_stmt_execute($fo_stmt);
            $fo_row = mysqli_fetch_assoc(mysqli_stmt_get_result($fo_stmt));
            if ($fo_row) { $fo_code_search = $try_code; break; }
        }

        if ($fo_row && $fo_row['payment_status'] !== 'paid' && $amount >= (float)$fo_row['total_amount']) {
            // Chỉ cập nhật payment_status=paid khi nhận đủ tiền, KHÔNG tự đổi status — bếp trưởng xác nhận thủ công
            mysqli_query($con,
                "UPDATE food_orders SET payment_status='paid' WHERE id=" . (int)$fo_row['id']
            );
            file_put_contents(__DIR__ . '/webhook_log.txt',
                date('Y-m-d H:i:s') . " FOOD ORDER PAID: id={$fo_row['id']} code=$fo_code_search amount=$amount\n\n",
                FILE_APPEND
            );
        } else {
            file_put_contents(__DIR__ . '/webhook_log.txt',
                date('Y-m-d H:i:s') . " FOOD ORDER not found or already paid. tried: $fo_code_space / $fo_code_under\n\n",
                FILE_APPEND
            );
        }
        continue;
    }

    // ── Xử lý bồi thường (nội dung CK: BOITHUONG-5 hoặc BOITHUONG 5) ──
    if (preg_match('/BOITHUONG[\s\-_]?(\d+)/i', $description, $bm)) {
        $charge_id  = (int)$bm[1];
        $charge_row = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT id, booking_id, total_charge, payment_status
             FROM booking_item_charges WHERE id=$charge_id LIMIT 1"));
        if ($charge_row && $charge_row['payment_status'] !== 'paid' && $amount >= (float)$charge_row['total_charge']) {
            mysqli_query($con,
                "UPDATE booking_item_charges SET payment_status='paid'
                 WHERE id=$charge_id");
            file_put_contents(__DIR__ . '/webhook_log.txt',
                date('Y-m-d H:i:s') . " CHARGE PAID webhook: charge_id=$charge_id booking_id={$charge_row['booking_id']} amount=$amount\n\n",
                FILE_APPEND);
        }
        continue;
    }

    if (!$booking_id) continue;

    // Lấy thông tin booking
    $stmt = mysqli_prepare($con,
        "SELECT booking_id, user_id, deposit, deposit_proof_status, booking_status, trans_id
         FROM booking_order WHERE booking_id = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 'i', $booking_id);
    mysqli_stmt_execute($stmt);
    $booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$booking) continue;

    // Bỏ qua nếu đã xử lý rồi
    if ($booking['deposit_proof_status'] === 'approved') continue;

    // Kiểm tra số tiền >= tiền cọc yêu cầu (dùng float để tránh lỗi làm tròn decimal)
    $required_deposit = (float)$booking['deposit'];
    if ($amount < $required_deposit) {
        // Số tiền chưa đủ — ghi chú nhưng không xác nhận
        mysqli_query($con,
            "UPDATE booking_order SET
                deposit_proof_status = 'pending',
                trans_id = '" . mysqli_real_escape_string($con, $tid) . "',
                trans_amt = $amount
             WHERE booking_id = $booking_id"
        );
        continue;
    }

    // Xác nhận cọc + xác nhận booking
    mysqli_query($con,
        "UPDATE booking_order SET
            deposit_proof_status = 'approved',
            payment_status       = 'deposited',
            booking_status       = 'booked',
            trans_id             = '" . mysqli_real_escape_string($con, $tid) . "',
            trans_amt            = $amount,
            trans_status         = 'TXN_SUCCESS',
            trans_resp_msg       = 'Tự động xác nhận qua Casso webhook'
         WHERE booking_id = $booking_id"
    );

    // Cập nhật trạng thái phòng → đã đặt (nếu cần)
    mysqli_query($con,
        "UPDATE room_numbers rn
         JOIN booking_details bd ON bd.room_no = rn.room_no
         SET rn.status = 0
         WHERE bd.booking_id = $booking_id"
    );

    // Gửi email thông báo cho khách
    $user = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT uc.email, uc.fname, uc.lname
         FROM user_cred uc
         JOIN booking_order bo ON bo.user_id = uc.id
         WHERE bo.booking_id = $booking_id LIMIT 1"
    ));

    if ($user && !empty($user['email'])) {
        sendDepositConfirmEmail($user, $booking_id, $amount);
    }
}

http_response_code(200);
echo json_encode(['status' => 'ok']);
exit;

// ============================================================
function sendDepositConfirmEmail($user, $booking_id, $amount) {
    require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
    require_once __DIR__ . '/../PHPMailer/src/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        // Cấu hình SMTP — dùng cấu hình đã có trong dự án
        $env_path = __DIR__ . '/../.env';
        if (file_exists($env_path)) {
            $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) continue;
                list($name, $value) = array_map('trim', explode('=', $line, 2));
                putenv("{$name}={$value}");
            }
        }

        $mail->isSMTP();
        $mail->Host       = getenv('MAIL_HOST') ?: 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = getenv('MAIL_USER') ?: '';
        $mail->Password   = getenv('MAIL_PASS') ?: '';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($mail->Username, 'DawnChill Hotel');
        $mail->addAddress($user['email'], $user['fname'] . ' ' . $user['lname']);

        $mail->isHTML(true);
        $mail->Subject = "Xác nhận đặt cọc thành công - Booking #$booking_id";
        $mail->Body    = "
            <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto'>
                <h2 style='color:#b8860b'>DawnChill Hotel</h2>
                <p>Xin chào <b>{$user['fname']} {$user['lname']}</b>,</p>
                <p>Chúng tôi đã nhận được khoản đặt cọc của bạn:</p>
                <table style='border-collapse:collapse;width:100%'>
                    <tr><td style='padding:8px;border:1px solid #ddd'>Mã booking</td><td style='padding:8px;border:1px solid #ddd'><b>#$booking_id</b></td></tr>
                    <tr><td style='padding:8px;border:1px solid #ddd'>Số tiền nhận</td><td style='padding:8px;border:1px solid #ddd'><b>" . number_format($amount) . " VND</b></td></tr>
                    <tr><td style='padding:8px;border:1px solid #ddd'>Trạng thái</td><td style='padding:8px;border:1px solid #ddd;color:green'><b>Đã xác nhận</b></td></tr>
                </table>
                <p style='margin-top:20px'>Đặt phòng của bạn đã được xác nhận. Chúc bạn có kỳ nghỉ tuyệt vời!</p>
                <p style='color:#999;font-size:12px'>DawnChill Hotel — Email tự động, vui lòng không reply.</p>
            </div>
        ";
        $mail->send();
    } catch (Exception $e) {
        // Ghi log lỗi mail
        file_put_contents(__DIR__ . '/webhook_log.txt',
            date('Y-m-d H:i:s') . " MAIL ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    }
}
