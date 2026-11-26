<?php
/**
 * ajax/chat_handoff.php
 * API phía khách: yêu cầu gặp nhân viên, gửi/nhận tin nhắn live chat
 */
header('Content-Type: application/json; charset=utf-8');
if (!isset($con)) require_once(__DIR__ . '/../admin/inc/db_config.php');
if (session_status() === PHP_SESSION_NONE) session_start();

$logged_in = isset($_SESSION['login']) && $_SESSION['login'] == true;
$user_id   = $logged_in ? (int)$_SESSION['uId'] : 0;

$raw   = file_get_contents('php://input');
$input = json_decode($raw, true) ?: [];
$action = $input['action'] ?? ($_POST['action'] ?? '');

// ── Tạo / lấy session live chat của user ───────────────────────────────────
function getOrCreateSession($con, $user_id, $bot_history = []) {
    // Tìm session đang mở (waiting hoặc active)
    $q = mysqli_query($con,
        "SELECT * FROM chat_sessions
         WHERE user_id = $user_id AND status IN ('waiting','active')
         ORDER BY created_at DESC LIMIT 1");
    if ($r = mysqli_fetch_assoc($q)) return $r;

    // Tạo mới
    $hist_json = mysqli_real_escape_string($con, json_encode($bot_history, JSON_UNESCAPED_UNICODE));
    mysqli_query($con,
        "INSERT INTO chat_sessions (user_id, status, bot_history, created_at, updated_at)
         VALUES ($user_id, 'waiting', '$hist_json', NOW(), NOW())");
    $id = mysqli_insert_id($con);
    return mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM chat_sessions WHERE id = $id"));
}

// ── ACTION: Khách yêu cầu gặp nhân viên ────────────────────────────────────
if ($action === 'request_human') {
    if (!$logged_in) {
        echo json_encode(['ok' => false, 'msg' => 'Bạn cần đăng nhập.']);
        exit;
    }
    $bot_history = $input['bot_history'] ?? [];
    $session = getOrCreateSession($con, $user_id, $bot_history);
    echo json_encode(['ok' => true, 'session_id' => $session['id'], 'status' => $session['status']]);
    exit;
}

// ── ACTION: Khách poll trạng thái + tin nhắn mới ───────────────────────────
if ($action === 'poll') {
    if (!$logged_in) { echo json_encode(['ok' => false]); exit; }
    $session_id = (int)($input['session_id'] ?? 0);
    $last_msg_id = (int)($input['last_msg_id'] ?? 0);

    // Lấy session thuộc về user này
    $sq = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT * FROM chat_sessions WHERE id = $session_id AND user_id = $user_id LIMIT 1"));
    if (!$sq) { echo json_encode(['ok' => false, 'msg' => 'session_not_found']); exit; }

    // Lấy tin nhắn mới hơn last_msg_id
    $mq = mysqli_query($con,
        "SELECT id, sender, sender_name, message, created_at
         FROM chat_messages
         WHERE session_id = $session_id AND id > $last_msg_id
         ORDER BY id ASC");
    $msgs = [];
    while ($m = mysqli_fetch_assoc($mq)) $msgs[] = $m;

    echo json_encode([
        'ok'      => true,
        'status'  => $sq['status'],   // waiting | active | closed
        'messages'=> $msgs,
    ]);
    exit;
}

// ── ACTION: Khách gửi tin nhắn (khi đang active) ───────────────────────────
if ($action === 'send') {
    if (!$logged_in) { echo json_encode(['ok' => false]); exit; }
    $session_id = (int)($input['session_id'] ?? 0);
    $message    = trim($input['message'] ?? '');
    if (!$message) { echo json_encode(['ok' => false]); exit; }

    $sq = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT * FROM chat_sessions WHERE id = $session_id AND user_id = $user_id LIMIT 1"));
    if (!$sq || $sq['status'] === 'closed') {
        echo json_encode(['ok' => false, 'msg' => 'session_closed']);
        exit;
    }

    // Lấy tên khách
    $uname = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT name FROM user_cred WHERE id = $user_id LIMIT 1"))['name'] ?? 'Khách';
    $msg_esc = mysqli_real_escape_string($con, $message);
    $name_esc = mysqli_real_escape_string($con, $uname);

    mysqli_query($con,
        "INSERT INTO chat_messages (session_id, sender, sender_name, message, created_at)
         VALUES ($session_id, 'guest', '$name_esc', '$msg_esc', NOW())");
    mysqli_query($con, "UPDATE chat_sessions SET updated_at = NOW() WHERE id = $session_id");

    echo json_encode(['ok' => true]);
    exit;
}

// ── ACTION: Kiểm tra xem user hiện tại có đang ở human-mode không ──────────
if ($action === 'check_mode') {
    if (!$logged_in) { echo json_encode(['mode' => 'bot', 'session_id' => null]); exit; }

    $sq = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT id, status FROM chat_sessions
         WHERE user_id = $user_id AND status IN ('waiting','active')
         ORDER BY created_at DESC LIMIT 1"));

    if ($sq) {
        echo json_encode(['mode' => 'human', 'session_id' => $sq['id'], 'status' => $sq['status']]);
    } else {
        echo json_encode(['mode' => 'bot', 'session_id' => null]);
    }
    exit;
}

echo json_encode(['ok' => false, 'msg' => 'invalid_action']);
