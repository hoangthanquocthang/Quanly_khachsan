<?php
/**
 * ajax/chat_handoff.php
 * API phía khách cho hệ thống hỗ trợ 3 tầng:
 *   Tầng 1: Chatbot AI (ajax/chatbot.php) -> tự chuyển khi vượt khả năng
 *   Tầng 2: Trợ lý Lễ tân tự động (trả lời trong phạm vi khi phiên đang 'waiting')
 *   Tầng 3: Nhân viên Lễ tân thật tiếp quản ('active' hoặc khi khách/AI gắn 'Hệ thống (Ưu tiên)')
 */
header('Content-Type: application/json; charset=utf-8');
if (!isset($con)) require_once(__DIR__ . '/../admin/inc/db_config.php');
require_once(__DIR__ . '/ai_helper.php');
if (session_status() === PHP_SESSION_NONE) session_start();

$logged_in = isset($_SESSION['login']) && $_SESSION['login'] == true;
$user_id   = $logged_in ? (int)$_SESSION['uId'] : 0;

$raw    = file_get_contents('php://input');
$input  = json_decode($raw, true) ?: [];
$action = $input['action'] ?? ($_POST['action'] ?? '');

const SYS_URGENT_SENDER = 'Hệ thống (Ưu tiên)';
const AUTO_REC_SENDER   = 'Lễ tân tự động';

function dc_insert_chat_msg($con, int $session_id, string $sender, string $sender_name, string $message): array {
    $stmt = mysqli_prepare($con,
        "INSERT INTO chat_messages (session_id, sender, sender_name, message, created_at) VALUES (?, ?, ?, ?, NOW())"
    );
    mysqli_stmt_bind_param($stmt, 'isss', $session_id, $sender, $sender_name, $message);
    mysqli_stmt_execute($stmt);
    $id = (int)mysqli_insert_id($con);
    mysqli_stmt_close($stmt);
    mysqli_query($con, "UPDATE chat_sessions SET updated_at = NOW() WHERE id = $session_id");
    return [
        'id'          => $id,
        'sender'      => $sender,
        'sender_name' => $sender_name,
        'message'     => $message,
        'created_at'  => date('Y-m-d H:i:s'),
    ];
}

function dc_session_needs_human($con, int $session_id): bool {
    $sn = mysqli_real_escape_string($con, SYS_URGENT_SENDER);
    $q = mysqli_query($con, "SELECT 1 FROM chat_messages WHERE session_id = $session_id AND sender_name = '$sn' LIMIT 1");
    return ($q && mysqli_num_rows($q) > 0);
}

function dc_count_auto_replies($con, int $session_id): int {
    $sn = mysqli_real_escape_string($con, AUTO_REC_SENDER);
    $q = mysqli_query($con, "SELECT COUNT(*) c FROM chat_messages WHERE session_id = $session_id AND sender_name = '$sn'");
    return ($q && $r = mysqli_fetch_assoc($q)) ? (int)$r['c'] : 0;
}

function dc_auto_receptionist_respond($con, int $session_id, int $user_id, string $guest_msg, array $bot_history = []): array {
    $ctx = dc_build_hotel_context($con, $user_id);
    $auto_count = dc_count_auto_replies($con, $session_id);

    // 1. Nếu khách yêu cầu gặp nhân viên thật / sự cố nghiêm trọng / đã qua 4 lượt tự động -> chuyển gấp NV thật
    if (dc_should_escalate_to_real_human($guest_msg, '') || $auto_count >= 4) {
        $urgent_text = "Yêu cầu này cần **Lễ tân trực quầy** kiểm tra & xử lý trực tiếp. Mình đã gắn mức **ƯU TIÊN** chuyển thẳng tới nhân viên thật — Lễ tân sẽ vào trò chuyện với bạn trong giây lát!\n(Trường hợp khẩn cấp, bạn có thể gọi Hotline 24/7: **{$ctx['phone']}**)";
        $msg = dc_insert_chat_msg($con, $session_id, 'staff', SYS_URGENT_SENDER, $urgent_text);
        return ['escalated' => true, 'msg' => $msg];
    }

    // 2. Lấy lịch sử tin nhắn gần nhất trong phiên + lịch sử bot
    $conv = [];
    foreach (array_slice($bot_history, -4) as $h) {
        if (!isset($h['role'], $h['content'])) continue;
        $conv[] = [
            'role'    => ($h['role'] === 'user') ? 'user' : 'assistant',
            'content' => mb_substr((string)$h['content'], 0, 280, 'UTF-8'),
        ];
    }
    $mq = mysqli_query($con,
        "SELECT sender, sender_name, message FROM chat_messages
         WHERE session_id = $session_id ORDER BY id DESC LIMIT 8"
    );
    $live_rows = [];
    if ($mq) {
        while ($m = mysqli_fetch_assoc($mq)) $live_rows[] = $m;
    }
    $live_rows = array_reverse($live_rows);
    foreach ($live_rows as $lr) {
        if ($lr['sender_name'] === 'Hệ thống' || $lr['sender_name'] === SYS_URGENT_SENDER) continue;
        $conv[] = [
            'role'    => ($lr['sender'] === 'guest') ? 'user' : 'assistant',
            'content' => mb_substr((string)$lr['message'], 0, 320, 'UTF-8'),
        ];
    }
    if (empty($conv) || end($conv)['role'] !== 'user') {
        $conv[] = ['role' => 'user', 'content' => $guest_msg];
    }

    $sys_prompt = "Bạn là **Lễ tân tự động** của {$ctx['hotel_name']} (Tầng 2 — hỗ trợ trực tiếp trong lúc nhân viên lễ tân thật chưa vào phiên chat).\n\n"
        . $ctx['knowledge'] . "\n\n"
        . "NHIỆM VỤ & GIỚI HẠN CỦA LỄ TÂN TỰ ĐỘNG:\n"
        . "1. Trả lời lịch sự, chu đáo như lễ tân khách sạn 5 sao, dùng đúng dữ liệu thật về đơn đặt phòng, tiền cọc, số phòng, điểm thưởng và chính sách của khách ở trên (KHÔNG dùng emoji).\n"
        . "2. Bạn CÓ THỂ tự giải quyết trong khả năng: tra cứu trạng thái đơn/cọc/hoàn tiền của khách, hướng dẫn cách tải ảnh chuyển khoản cọc hoặc gửi yêu cầu đổi ngày/trả phòng sớm/hủy phòng ở mục 'Lịch sử đặt phòng', hướng dẫn check-in/out, ghi nhận nhu cầu thông thường.\n"
        . "3. BẮT BUỘC CHUYỂN NHÂN VIÊN THẬT (`[NEED_HUMAN]`): Bạn KHÔNG có quyền bấm duyệt cọc, hoàn tiền thủ công, thay đổi giá, bồi thường hay xử lý sự cố vật lý trong phòng. Nếu khách yêu cầu thao tác duyệt gấp, khiếu nại dịch vụ, tranh chấp chuyển khoản, báo hỏng thiết bị/mất đồ, bực bội, hoặc câu hỏi bạn không chắc chắn -> hãy viết 1 câu xin lỗi/trấn an ngắn gọn và thêm ĐÚNG tag `[NEED_HUMAN]` ở cuối cùng để hệ thống gọi nhân viên lễ tân thật vào ngay.";

    $messages = array_merge([['role' => 'system', 'content' => $sys_prompt]], array_slice($conv, -8));
    $ai = dc_groq_chat($messages, 360, 0.3);

    if (!$ai['ok']) {
        $urgent_text = "Hiện trợ lý lễ tân tự động đang bận. Mình đã chuyển yêu cầu **ƯU TIÊN** sang nhân viên lễ tân thật — bạn vui lòng đợi trong giây lát nhé! (Hotline: **{$ctx['phone']}**)";
        $msg = dc_insert_chat_msg($con, $session_id, 'staff', SYS_URGENT_SENDER, $urgent_text);
        return ['escalated' => true, 'msg' => $msg];
    }

    $raw_reply  = $ai['reply'];
    $need_human = dc_should_escalate_to_real_human($guest_msg, $raw_reply);
    $clean      = trim(str_ireplace(['[NEED_HUMAN]', '[ESCALATE]'], '', $raw_reply));

    if ($need_human) {
        $final = ($clean !== '' ? $clean . "\n\n" : '')
            . "Mình đã gắn mức **ƯU TIÊN** chuyển thẳng cuộc trò chuyện cho **Lễ tân thật tại quầy** — nhân viên sẽ vào hỗ trợ bạn ngay trong giây lát!";
        $msg = dc_insert_chat_msg($con, $session_id, 'staff', SYS_URGENT_SENDER, $final);
        return ['escalated' => true, 'msg' => $msg];
    }

    $msg = dc_insert_chat_msg($con, $session_id, 'staff', AUTO_REC_SENDER, $clean);
    return ['escalated' => false, 'msg' => $msg];
}

// ── Tạo / lấy session live chat của user ───────────────────────────────────
function getOrCreateSession($con, int $user_id, array $bot_history = []): array {
    $q = mysqli_query($con,
        "SELECT * FROM chat_sessions
         WHERE user_id = $user_id AND status IN ('waiting','active')
         ORDER BY created_at DESC LIMIT 1"
    );
    if ($r = mysqli_fetch_assoc($q)) {
        return ['session' => $r, 'is_new' => false];
    }

    $hist_json = json_encode($bot_history, JSON_UNESCAPED_UNICODE);
    $stmt = mysqli_prepare($con,
        "INSERT INTO chat_sessions (user_id, status, bot_history, created_at, updated_at) VALUES (?, 'waiting', ?, NOW(), NOW())"
    );
    mysqli_stmt_bind_param($stmt, 'is', $user_id, $hist_json);
    mysqli_stmt_execute($stmt);
    $id = (int)mysqli_insert_id($con);
    mysqli_stmt_close($stmt);

    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM chat_sessions WHERE id = $id"));
    return ['session' => $row, 'is_new' => true];
}

// ── ACTION: Khách yêu cầu (hoặc bot tự chuyển) sang bộ phận Lễ tân ─────────
if ($action === 'request_human') {
    if (!$logged_in) {
        echo json_encode(['ok' => false, 'msg' => 'Bạn cần đăng nhập để kết nối với bộ phận Lễ tân.']);
        exit;
    }
    $bot_history     = is_array($input['bot_history'] ?? null) ? $input['bot_history'] : [];
    $initial_message = trim((string)($input['initial_message'] ?? ''));

    $created = getOrCreateSession($con, $user_id, $bot_history);
    $session = $created['session'];
    $sid     = (int)$session['id'];
    $init_msgs = [];

    if ($created['is_new']) {
        if ($initial_message !== '') {
            // Tự động phân tích ngay câu khách vừa hỏi ở Tầng 1 bằng Trợ lý Lễ tân (Tầng 2)
            $res2 = dc_auto_receptionist_respond($con, $sid, $user_id, $initial_message, $bot_history);
            $init_msgs[] = $res2['msg'];
        } else {
            // Khách tự bấm nút "Gặp nhân viên" -> Trợ lý Lễ tân tự động chào đón ngay
            $welcome = "Xin chào! Tôi là **Lễ tân tự động DawnChill**. Trong lúc chờ nhân viên quầy kết nối, bạn cứ nhắn vấn đề cần hỗ trợ (kiểm tra đơn đặt phòng, cọc, đổi ngày, tiện ích...) — tôi sẽ hỗ trợ ngay trong khả năng, hoặc bạn có thể bấm **Gọi NV thật** bất cứ lúc nào!";
            $init_msgs[] = dc_insert_chat_msg($con, $sid, 'staff', AUTO_REC_SENDER, $welcome);
        }
    }

    echo json_encode([
        'ok'         => true,
        'session_id' => $sid,
        'status'     => $session['status'],
        'need_human' => dc_session_needs_human($con, $sid),
        'messages'   => $init_msgs,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── ACTION: Khách bấm "Gọi NV thật" để nhảy thẳng sang Tầng 3 ──────────────
if ($action === 'escalate_human') {
    if (!$logged_in) { echo json_encode(['ok' => false]); exit; }
    $sid = (int)($input['session_id'] ?? 0);
    $sq  = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM chat_sessions WHERE id = $sid AND user_id = $user_id LIMIT 1"));
    if (!$sq || $sq['status'] === 'closed') {
        echo json_encode(['ok' => false, 'msg' => 'session_closed']); exit;
    }
    if ($sq['status'] === 'active') {
        echo json_encode(['ok' => true, 'need_human' => false, 'status' => 'active']); exit;
    }
    $msg = null;
    if (!dc_session_needs_human($con, $sid)) {
        $ctx = dc_build_hotel_context($con, $user_id);
        $msg = dc_insert_chat_msg($con, $sid, 'staff', SYS_URGENT_SENDER,
            "Đã chuyển yêu cầu **ƯU TIÊN** tới nhân viên lễ tân thật tại quầy. Trợ lý tự động tạm dừng để nhân viên trực tiếp hỗ trợ bạn ngay khi vào phiên! (Hotline 24/7: **{$ctx['phone']}**)"
        );
    }
    echo json_encode(['ok' => true, 'need_human' => true, 'msg' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── ACTION: Khách poll trạng thái + tin nhắn mới ───────────────────────────
if ($action === 'poll') {
    if (!$logged_in) { echo json_encode(['ok' => false]); exit; }
    $session_id  = (int)($input['session_id'] ?? 0);
    $last_msg_id = (int)($input['last_msg_id'] ?? 0);

    $sq = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT * FROM chat_sessions WHERE id = $session_id AND user_id = $user_id LIMIT 1"));
    if (!$sq) { echo json_encode(['ok' => false, 'msg' => 'session_not_found']); exit; }

    $mq = mysqli_query($con,
        "SELECT id, sender, sender_name, message, created_at
         FROM chat_messages
         WHERE session_id = $session_id AND id > $last_msg_id
         ORDER BY id ASC");
    $msgs = [];
    while ($m = mysqli_fetch_assoc($mq)) $msgs[] = $m;

    echo json_encode([
        'ok'         => true,
        'status'     => $sq['status'], // waiting | active | closed
        'need_human' => ($sq['status'] === 'waiting') ? dc_session_needs_human($con, $session_id) : false,
        'messages'   => $msgs,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── ACTION: Khách gửi tin nhắn trong phiên Lễ tân (Tầng 2 hoặc Tầng 3) ─────
if ($action === 'send') {
    if (!$logged_in) { echo json_encode(['ok' => false]); exit; }
    $session_id = (int)($input['session_id'] ?? 0);
    $message    = trim((string)($input['message'] ?? ''));
    if ($message === '') { echo json_encode(['ok' => false]); exit; }

    $sq = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT * FROM chat_sessions WHERE id = $session_id AND user_id = $user_id LIMIT 1"));
    if (!$sq || $sq['status'] === 'closed') {
        echo json_encode(['ok' => false, 'msg' => 'session_closed']);
        exit;
    }

    $uname = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT name FROM user_cred WHERE id = $user_id LIMIT 1"))['name'] ?? 'Khách';

    $guest_msg_row = dc_insert_chat_msg($con, $session_id, 'guest', $uname, $message);

    // Tầng 2: Chỉ tự trả lời khi chưa có nhân viên thật nhận (status=waiting & staff_id null) và chưa gắn ưu tiên NV thật
    $reply_msg  = null;
    $need_human = dc_session_needs_human($con, $session_id);
    if ($sq['status'] === 'waiting' && empty($sq['staff_id']) && !$need_human) {
        $bot_hist = json_decode($sq['bot_history'] ?? '[]', true) ?: [];
        $res2 = dc_auto_receptionist_respond($con, $session_id, $user_id, $message, $bot_hist);
        $reply_msg  = $res2['msg'];
        $need_human = $res2['escalated'];
    }

    echo json_encode([
        'ok'         => true,
        'guest_id'   => $guest_msg_row['id'],
        'reply_msg'  => $reply_msg,
        'need_human' => $need_human,
        'status'     => $sq['status'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── ACTION: Kiểm tra xem user hiện tại có đang ở phiên Lễ tân không ────────
if ($action === 'check_mode') {
    if (!$logged_in) { echo json_encode(['mode' => 'bot', 'session_id' => null]); exit; }

    $sq = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT id, status FROM chat_sessions
         WHERE user_id = $user_id AND status IN ('waiting','active')
         ORDER BY created_at DESC LIMIT 1"));

    if ($sq) {
        $sid = (int)$sq['id'];
        echo json_encode([
            'mode'       => 'human',
            'session_id' => $sid,
            'status'     => $sq['status'],
            'need_human' => ($sq['status'] === 'waiting') ? dc_session_needs_human($con, $sid) : false,
        ]);
    } else {
        echo json_encode(['mode' => 'bot', 'session_id' => null]);
    }
    exit;
}

echo json_encode(['ok' => false, 'msg' => 'invalid_action']);
