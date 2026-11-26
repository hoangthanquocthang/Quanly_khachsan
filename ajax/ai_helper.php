<?php
/**
 * ajax/ai_helper.php
 * Shared Groq LLM helper & real-time DawnChill Hotel knowledge builder
 * Powers 3-tier support:
 *   Tier 1: Smart Chatbot AI (ajax/chatbot.php)
 *   Tier 2: Auto-Receptionist AI (ajax/chat_handoff.php while waiting for human)
 *   Tier 3: Human Receptionist + AI Draft Suggestion (nhanvien/ajax/data.php)
 */

if (!function_exists('dc_groq_chat')) {
    function dc_groq_chat(array $messages, int $max_tokens = 380, float $temperature = 0.35): array {
        $api_key = getenv('GROQ_API_KEY') ?: '';
        if ($api_key === '') {
            return ['ok' => false, 'reply' => '', 'error' => 'missing_api_key'];
        }

        $models = ['qwen/qwen3.8-27b', 'openai/gpt-oss-20b', 'llama-3.1-8b-instant'];
        $last_http = 0;

        foreach ($models as $model_name) {
            $payload = json_encode([
                'model'       => $model_name,
                'messages'    => $messages,
                'max_tokens'  => $max_tokens,
                'temperature' => $temperature,
            ], JSON_UNESCAPED_UNICODE);

            $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $api_key,
                ],
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            $response  = curl_exec($ch);
            $http_code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $last_http = $http_code;

            if ($response !== false && $http_code === 200) {
                $data = json_decode($response, true);
                $raw  = $data['choices'][0]['message']['content'] ?? '';
                $raw  = preg_replace('/<think>.*?<\/think>/si', '', $raw);
                $reply = trim($raw);
                if ($reply !== '') {
                    return ['ok' => true, 'reply' => $reply, 'model' => $model_name];
                }
            }
        }

        return ['ok' => false, 'reply' => '', 'error' => 'http_' . $last_http];
    }
}

if (!function_exists('dc_build_hotel_context')) {
    function dc_build_hotel_context($con, int $user_id = 0): array {
        // 1. Settings & Contact
        $sq = mysqli_query($con, "SELECT site_title, site_about, deposit_rate FROM settings WHERE sr_no=1 LIMIT 1");
        $sr = ($sq && $row = mysqli_fetch_assoc($sq)) ? $row : [];
        $hotel_name   = $sr['site_title'] ?? 'DawnChill Hotel';
        $deposit_rate = (isset($sr['deposit_rate']) && (float)$sr['deposit_rate'] > 0) ? (float)$sr['deposit_rate'] : 20;

        $cq = mysqli_query($con, "SELECT address, pn1, email FROM contact_details WHERE sr_no=1 LIMIT 1");
        $cr = ($cq && $row = mysqli_fetch_assoc($cq)) ? $row : [];
        $address = $cr['address'] ?? '170 An Dương Vương, Quy Nhơn';
        $phone   = !empty($cr['pn1']) ? ('+' . ltrim((string)$cr['pn1'], '+')) : '+84569646163';
        $email   = $cr['email'] ?? 'dawnchillhotel@gmail.com';

        // 2. Room types + live availability today
        $today = date('Y-m-d');
        $rooms_lines = [];
        $rq = mysqli_query($con, "
            SELECT r.id, r.name, r.price, r.area, r.adult, r.children,
                   (SELECT COUNT(*) FROM room_numbers rn WHERE rn.room_id = r.id AND rn.status = 1) AS active_rooms,
                   (SELECT COUNT(DISTINCT bd.room_no)
                    FROM booking_order bo
                    JOIN booking_details bd ON bd.booking_id = bo.booking_id
                    WHERE bo.room_id = r.id AND bo.booking_status = 'booked'
                      AND (bo.arrival = 1 OR (bo.check_in <= '$today' AND bo.check_out > '$today'))
                      AND bd.room_no != '') AS busy_rooms
            FROM rooms r
            WHERE r.status = 1 AND r.removed = 0
            ORDER BY r.price ASC
        ");
        if ($rq) {
            while ($r = mysqli_fetch_assoc($rq)) {
                $avail = max(0, (int)$r['active_rooms'] - (int)$r['busy_rooms']);
                $price = number_format((int)$r['price'], 0, ',', '.');
                $rooms_lines[] = "- {$r['name']}: {$price}đ/đêm | {$r['area']}m² | tối đa {$r['adult']} NL, {$r['children']} TE | trống hôm nay: {$avail}/{$r['active_rooms']} phòng";
            }
        }

        // 3. Facilities
        $facs = [];
        $fq = mysqli_query($con, "SELECT name FROM facilities ORDER BY id ASC LIMIT 15");
        if ($fq) while ($f = mysqli_fetch_assoc($fq)) $facs[] = $f['name'];

        // 4. Food menu with prices
        $foods = [];
        $mq = mysqli_query($con, "SELECT name, price, category FROM food_items WHERE status = 1 ORDER BY category, price ASC LIMIT 30");
        if ($mq) {
            while ($f = mysqli_fetch_assoc($mq)) {
                $foods[] = $f['name'] . ' (' . number_format((int)$f['price'], 0, ',', '.') . 'đ)';
            }
        }

        // 5. Logged-in guest context (bookings, loyalty, food orders)
        $guest_context = "Khách hàng: Chưa đăng nhập.";
        if ($user_id > 0) {
            $uq = mysqli_query($con, "SELECT name, phonenum, email, loyalty_points, total_points_earned FROM user_cred WHERE id = $user_id LIMIT 1");
            if ($uq && $u = mysqli_fetch_assoc($uq)) {
                $pts = (int)($u['loyalty_points'] ?? 0);
                $tot = (int)($u['total_points_earned'] ?? 0);
                $tier = $tot >= 500 ? 'Platinum' : ($tot >= 200 ? 'Gold' : ($tot >= 50 ? 'Silver' : 'Member'));
                $guest_context = "Khách đang chat: {$u['name']} (SĐT: {$u['phonenum']}) | Hạng thành viên: {$tier} | Điểm hiện có: {$pts} điểm (= " . number_format($pts * 1000, 0, ',', '.') . "đ giảm giá).\n";

                $bq = mysqli_query($con, "
                    SELECT bo.booking_id, bo.order_id, bo.check_in, bo.check_out, bo.booking_status,
                           bo.arrival, bo.payment_status, bo.deposit, bo.refund_status, bo.refund_amount,
                           bd.room_name, bd.room_no, bd.total_pay
                    FROM booking_order bo
                    LEFT JOIN booking_details bd ON bd.booking_id = bo.booking_id
                    WHERE bo.user_id = $user_id
                    ORDER BY bo.booking_id DESC LIMIT 3
                ");
                $blines = [];
                if ($bq) {
                    while ($b = mysqli_fetch_assoc($bq)) {
                        $st_map = [
                            'booked'      => ($b['arrival'] == 1 ? 'Đang lưu trú (đã check-in)' : 'Đã đặt (chờ check-in)'),
                            'checked_out' => 'Đã trả phòng',
                            'cancelled'   => 'Đã hủy (hoàn tiền: ' . ($b['refund_status'] ?: 'chưa xử lý') . ')',
                        ];
                        $pay_map = [
                            'unpaid'               => 'Chưa cọc',
                            'pending_verification' => 'Chờ lễ tân duyệt ảnh cọc',
                            'deposited'            => 'Đã xác nhận cọc',
                            'paid'                 => 'Đã thanh toán đủ',
                            'refunded'             => 'Đã hoàn tiền',
                            'no_refund'            => 'Không có cọc',
                        ];
                        $st  = $st_map[$b['booking_status']] ?? $b['booking_status'];
                        $pay = $pay_map[$b['payment_status']] ?? $b['payment_status'];
                        $rno = !empty($b['room_no']) ? "P.{$b['room_no']}" : 'Chưa gán số phòng';
                        $blines[] = "  * Đơn {$b['order_id']} (#{$b['booking_id']}): {$b['room_name']} ({$rno}), {$b['check_in']} -> {$b['check_out']}, Trạng thái: {$st}, Thanh toán: {$pay}, Cọc: " . number_format((float)$b['deposit'], 0, ',', '.') . "đ, Tổng: " . number_format((float)$b['total_pay'], 0, ',', '.') . "đ";
                    }
                }
                $guest_context .= $blines ? "Đơn đặt phòng gần nhất của khách:\n" . implode("\n", $blines) : "Khách chưa có đơn đặt phòng nào.";

                $foq = mysqli_query($con, "SELECT order_code, status, total_amount, payment_status FROM food_orders WHERE user_id = $user_id ORDER BY id DESC LIMIT 2");
                $flines = [];
                if ($foq) {
                    while ($fo = mysqli_fetch_assoc($foq)) {
                        $flines[] = "  * Đơn món " . ($fo['order_code'] ?: 'N/A') . ": {$fo['status']}, tổng " . number_format((int)$fo['total_amount'], 0, ',', '.') . "đ ({$fo['payment_status']})";
                    }
                }
                if ($flines) {
                    $guest_context .= "\nĐơn ẩm thực gần nhất:\n" . implode("\n", $flines);
                }
            }
        }

        $policies = "CHÍNH SÁCH & QUY ĐỊNH CHÍNH THỨC CỦA {$hotel_name}:\n"
            . "- Giờ nhận phòng (Check-in): 15:00 | Giờ trả phòng (Check-out): 12:00. Nhận phòng sớm / trả muộn phụ thuộc phòng trống.\n"
            . "- Đặt cọc: {$deposit_rate}% tổng tiền phòng (chuyển khoản VietQR hoặc tải ảnh chuyển khoản tại mục 'Lịch sử đặt phòng' -> Lễ tân duyệt).\n"
            . "- Chính sách hủy phòng & hoàn cọc: Hủy trước giờ check-in từ 48 giờ trở lên -> hoàn 100% tiền cọc; hủy trước 15:00 ngày check-in dưới 48 giờ -> hoàn 50%–75% tiền cọc tùy thời điểm đặt; hủy sau 15:00 ngày check-in hoặc đã nhận phòng -> không hoàn cọc.\n"
            . "- Chính sách trẻ em: Dưới 10 tuổi miễn phí; từ 10–16 tuổi phụ thu 7% giá phòng/đêm/trẻ; trên 16 tuổi tính như người lớn.\n"
            . "- Đổi ngày & Trả phòng sớm: Khách gửi yêu cầu trực tiếp trong mục 'Lịch sử đặt phòng' để Lễ tân duyệt.\n"
            . "- Tích điểm & Hạng thành viên: 50.000đ chi tiêu = 1 điểm (cộng sau khi trả phòng), 1 điểm = 1.000đ giảm trực tiếp khi đặt phòng. Hạng: Member (0+), Silver (50+), Gold (200+), Platinum (500+).\n"
            . "- Địa chỉ: {$address} | Hotline 24/7: {$phone} | Email: {$email}.";

        $knowledge = $policies . "\n\n"
            . "DANH SÁCH PHÒNG & PHÒNG TRỐNG HÔM NAY ({$today}):\n" . implode("\n", $rooms_lines) . "\n\n"
            . "TIỆN NGHI KHÁCH SẠN: " . implode(', ', $facs) . "\n\n"
            . "THỰC ĐƠN NHÀ HÀNG: " . implode(', ', $foods) . "\n\n"
            . $guest_context;

        return [
            'hotel_name'    => $hotel_name,
            'phone'         => $phone,
            'address'       => $address,
            'email'         => $email,
            'deposit_rate'  => $deposit_rate,
            'knowledge'     => $knowledge,
            'guest_context' => $guest_context,
        ];
    }
}

if (!function_exists('dc_matches_keywords')) {
    function dc_matches_keywords(string $text, array $keywords): bool {
        $low = mb_strtolower($text, 'UTF-8');
        foreach ($keywords as $kw) {
            if (mb_strpos($low, $kw, 0, 'UTF-8') !== false) return true;
        }
        return false;
    }
}

if (!function_exists('dc_should_escalate_from_bot')) {
    function dc_should_escalate_from_bot(string $user_msg, string $ai_reply): bool {
        if (stripos($ai_reply, '[ESCALATE]') !== false) return true;
        $triggers = [
            'gặp nhân viên', 'gặp lễ tân', 'nói chuyện với nhân viên', 'nói chuyện với lễ tân',
            'nhân viên thật', 'người thật', 'chuyển lễ tân', 'chuyển nhân viên',
            'khiếu nại', 'phàn nàn', 'tệ quá', 'quá tệ', 'bực mình', 'không hài lòng',
            'bị lỗi thanh toán', 'chuyển khoản rồi mà chưa', 'chuyển nhầm', 'mất đồ', 'bị mất',
            'hỏng điều hòa', 'mất điện', 'mất nước', 'rò rỉ', 'sự cố phòng', 'khẩn cấp',
            'gặp quản lý', 'duyệt cọc gấp', 'duyệt giúp', 'hoàn tiền gấp', 'xử lý ngay',
        ];
        return dc_matches_keywords($user_msg, $triggers);
    }
}

if (!function_exists('dc_should_escalate_to_real_human')) {
    function dc_should_escalate_to_real_human(string $user_msg, string $ai_reply): bool {
        if (stripos($ai_reply, '[NEED_HUMAN]') !== false) return true;
        $triggers = [
            'nhân viên thật', 'người thật', 'không muốn nói với bot', 'đừng trả lời tự động',
            'gọi nhân viên', 'gặp quản lý', 'khiếu nại', 'khẩn cấp', 'mất đồ', 'sự cố',
            'duyệt cọc ngay', 'duyệt giúp', 'chuyển khoản nhầm', 'hoàn tiền ngay', 'bực mình',
        ];
        return dc_matches_keywords($user_msg, $triggers);
    }
}
