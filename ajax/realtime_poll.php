<?php
ob_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');
ob_end_clean();

if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');

$con = $GLOBALS['con'];

if (isset($_POST['client_booking_status'])) {
    if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        echo json_encode(['error' => 'not_logged_in']); exit;
    }
    $user_id    = (int)$_SESSION['uId'];
    $booking_id = (int)($_POST['booking_id'] ?? 0);

    $res = mysqli_query($con,
        "SELECT booking_status, arrival, refund_status, refund_amount, payment_status
         FROM booking_order
         WHERE booking_id=$booking_id AND user_id=$user_id LIMIT 1"
    );
    if (!$res) { echo json_encode(['error' => 'db_error']); exit; }
    $row = mysqli_fetch_assoc($res);
    echo json_encode($row ?: ['error' => 'not_found']);
    exit;
}

if (isset($_POST['client_notifications'])) {
    if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        echo json_encode(['error' => 'not_logged_in']); exit;
    }
    $user_id = (int)$_SESSION['uId'];

    $r1 = mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_item_charges bic
         INNER JOIN booking_order bo ON bic.booking_id = bo.booking_id
         WHERE bo.user_id=$user_id AND bic.payment_status='unpaid'"
    );
    $unpaid_charges = $r1 ? (int)(mysqli_fetch_assoc($r1)['c'] ?? 0) : 0;

    $r2 = mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order
         WHERE user_id=$user_id AND refund_status='approved' AND (refund_seen IS NULL OR refund_seen=0)"
    );
    $approved_refunds = $r2 ? (int)(mysqli_fetch_assoc($r2)['c'] ?? 0) : 0;

    $r3 = mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order
         WHERE user_id=$user_id AND booking_status='booked' AND arrival=1
         AND (checkin_seen IS NULL OR checkin_seen=0)"
    );
    $new_checkins = $r3 ? (int)(mysqli_fetch_assoc($r3)['c'] ?? 0) : 0;

    echo json_encode([
        'unpaid_charges'   => $unpaid_charges,
        'approved_refunds' => $approved_refunds,
        'new_checkins'     => $new_checkins,
        'total'            => $unpaid_charges + $approved_refunds + $new_checkins,
    ]);
    exit;
}

if (isset($_POST['admin_counts'])) {
    if (!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] == true)) {
        echo json_encode(['error' => 'not_admin']); exit;
    }

    $r1 = mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order
         WHERE booking_status='cancelled' AND (refund_status='pending' OR refund_status IS NULL)"
    );
    $pending_refunds = $r1 ? (int)(mysqli_fetch_assoc($r1)['c'] ?? 0) : 0;

    $r2 = mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order
         WHERE booking_status='booked' AND (arrival=0 OR arrival IS NULL)"
    );
    $new_bookings = $r2 ? (int)(mysqli_fetch_assoc($r2)['c'] ?? 0) : 0;

    $r3 = mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order
         WHERE booking_status='pending'"
    );
    $pending_bookings = $r3 ? (int)(mysqli_fetch_assoc($r3)['c'] ?? 0) : 0;

    echo json_encode([
        'pending_refunds'  => $pending_refunds,
        'new_bookings'     => $new_bookings,
        'pending_bookings' => $pending_bookings,
    ]);
    exit;
}

if (isset($_POST['staff_counts'])) {
    if (!(isset($_SESSION['staff_id']) || (isset($_SESSION['nv_login']) && $_SESSION['nv_login'] == true))) {
        echo json_encode(['error' => 'not_staff']); exit;
    }

    $r1 = mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order
         WHERE booking_status='booked' AND (arrival=0 OR arrival IS NULL)"
    );
    $new_bookings = $r1 ? (int)(mysqli_fetch_assoc($r1)['c'] ?? 0) : 0;

    $r2 = mysqli_query($con,
        "SELECT COUNT(*) c FROM booking_order
         WHERE booking_status='booked' AND arrival=1 AND DATE(check_in)=CURDATE()"
    );
    $checkin_today = $r2 ? (int)(mysqli_fetch_assoc($r2)['c'] ?? 0) : 0;

    $r3 = mysqli_query($con,
        "SELECT COUNT(*) c FROM cleaning_tasks
         WHERE status='pending'"
    );
    $cleaning_pending = $r3 ? (int)(mysqli_fetch_assoc($r3)['c'] ?? 0) : 0;

    echo json_encode([
        'new_bookings'     => $new_bookings,
        'checkin_today'    => $checkin_today,
        'cleaning_pending' => $cleaning_pending,
    ]);
    exit;
}

if (isset($_POST["hotel_stats"])) {
    $r1 = mysqli_query($con,
        "SELECT COUNT(DISTINCT rn.id) c
         FROM room_numbers rn
         JOIN booking_details bd ON bd.room_no = rn.room_no
         JOIN booking_order bo ON bo.booking_id = bd.booking_id
         WHERE bo.booking_status='booked' AND bo.arrival=1");
    $rooms_occupied = $r1 ? (int)(mysqli_fetch_assoc($r1)["c"] ?? 0) : 0;

    $r2 = mysqli_query($con,
        "SELECT COALESCE(SUM(r.adult + r.children), 0) c
         FROM booking_order bo
         JOIN rooms r ON r.id = bo.room_id
         WHERE bo.booking_status='booked' AND bo.arrival=1");
    $guests_in_house = $r2 ? (int)(mysqli_fetch_assoc($r2)["c"] ?? 0) : 0;

    $r4 = mysqli_query($con,
        "SELECT COUNT(DISTINCT room_no) c FROM (
            SELECT TRIM(rn.room_no) AS room_no
            FROM room_numbers rn
            JOIN rooms r ON r.id = rn.room_id
            WHERE r.status=1 AND r.removed=0 AND rn.status=2
            UNION
            SELECT TRIM(room_no) AS room_no
            FROM cleaning_tasks
            WHERE status IN('pending','in_progress') AND DATE(created_at) >= CURDATE()
        ) t");
    $rooms_cleaning = $r4 ? (int)(mysqli_fetch_assoc($r4)["c"] ?? 0) : 0;

    $r_res = mysqli_query($con,
        "SELECT COUNT(DISTINCT bd.room_no) c
         FROM booking_details bd
         JOIN booking_order bo ON bo.booking_id = bd.booking_id
         WHERE bo.booking_status='booked' AND (bo.arrival=0 OR bo.arrival IS NULL)
           AND bo.check_in > CURDATE()");
    $rooms_reserved = $r_res ? (int)(mysqli_fetch_assoc($r_res)["c"] ?? 0) : 0;

    $r5 = mysqli_query($con,
        "SELECT COUNT(*) c FROM room_numbers rn
         JOIN rooms r ON r.id = rn.room_id
         WHERE r.status=1 AND r.removed=0");
    $rooms_total = $r5 ? (int)(mysqli_fetch_assoc($r5)["c"] ?? 0) : 0;

    $r3 = mysqli_query($con,
        "SELECT COUNT(*) c
         FROM room_numbers rn
         JOIN rooms r ON r.id = rn.room_id
         WHERE r.status=1 AND r.removed=0 AND rn.status=1
           AND TRIM(rn.room_no) NOT IN (
               SELECT DISTINCT TRIM(bd.room_no)
               FROM booking_details bd
               JOIN booking_order bo ON bo.booking_id = bd.booking_id
               WHERE bo.booking_status='booked'
                 AND (bo.arrival=1 OR bo.check_out > CURDATE())
           )
           AND TRIM(rn.room_no) NOT IN (
               SELECT DISTINCT TRIM(room_no)
               FROM cleaning_tasks
               WHERE status IN('pending','in_progress') AND DATE(created_at) >= CURDATE()
           )");
    $rooms_available = $r3 ? (int)(mysqli_fetch_assoc($r3)["c"] ?? 0) : 0;

    echo json_encode([
        "rooms_occupied"  => $rooms_occupied,
        "rooms_available" => $rooms_available,
        "rooms_cleaning"  => $rooms_cleaning,
        "rooms_reserved"  => $rooms_reserved,
        "rooms_total"     => $rooms_total,
        "guests_in_house" => $guests_in_house,
    ]);
    exit;
}

if (isset($_POST['client_snapshot'])) {
    if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        echo json_encode(['error' => 'not_logged_in']); exit;
    }
    $user_id = (int)$_SESSION['uId'];
    $res = mysqli_query($con,
        "SELECT booking_id, booking_status, arrival, refund_status
         FROM booking_order WHERE user_id=$user_id ORDER BY booking_id DESC"
    );
    if (!$res) { echo json_encode(['error' => 'db_error']); exit; }
    $snap = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $snap[] = [
            'id'     => (int)$r['booking_id'],
            'status' => $r['booking_status'],
            'arrival'=> (int)($r['arrival'] ?? 0),
            'refund' => $r['refund_status'] ?? ''
        ];
    }
    echo json_encode(['snapshot' => $snap]);
    exit;
}

echo json_encode(["error" => "invalid_request"]);
exit;