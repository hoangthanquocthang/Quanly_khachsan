<?php
ob_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');
ob_end_clean();

if(session_status() === PHP_SESSION_NONE) session_start();

$con = $GLOBALS['con'];
if (empty($is_cloud_db)) {
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `food_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT, `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL, `price` int(11) NOT NULL DEFAULT 0,
  `category` varchar(80) DEFAULT NULL, `image` varchar(200) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `datentime` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

mysqli_query($con, "CREATE TABLE IF NOT EXISTS `food_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT, `user_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL, `room_no` varchar(50) DEFAULT NULL,
  `items_json` text NOT NULL, `total_amount` int(11) NOT NULL DEFAULT 0,
  `note` text DEFAULT NULL, `status` varchar(30) NOT NULL DEFAULT 'pending',
  `datentime` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`), KEY `user_id` (`user_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Thêm cột order_count và like_count vào food_items nếu chưa có
mysqli_query($con, "ALTER TABLE `food_items` ADD COLUMN IF NOT EXISTS `order_count` int(11) NOT NULL DEFAULT 0");
mysqli_query($con, "ALTER TABLE `food_items` ADD COLUMN IF NOT EXISTS `like_count` int(11) NOT NULL DEFAULT 0");

// Thêm cột order_code, payment_method, payment_status vào food_orders nếu chưa có
mysqli_query($con, "ALTER TABLE `food_orders`
  ADD COLUMN IF NOT EXISTS `order_code` varchar(60) DEFAULT NULL COMMENT 'Mã đơn đồ ăn FOODORD_...',
  ADD COLUMN IF NOT EXISTS `payment_method` varchar(20) NOT NULL DEFAULT 'pending' COMMENT 'qr|cod|checkout',
  ADD COLUMN IF NOT EXISTS `payment_status` varchar(20) NOT NULL DEFAULT 'unpaid' COMMENT 'unpaid|paid'");

// Bảng lưu lượt thích
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `food_likes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `datentime` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_food` (`user_id`, `food_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

// Lấy danh sách booking đang check-in của user (arrival=1, booked)
if(isset($_GET['fetch_bookings'])) {
    if(!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        echo json_encode([]); exit;
    }
    $res = select(
        "SELECT bo.booking_id, bo.check_in, bo.check_out, bd.room_name, bd.room_no
         FROM booking_order bo
         LEFT JOIN booking_details bd ON bo.booking_id = bd.booking_id
         WHERE bo.user_id=? AND bo.booking_status='booked' AND bo.arrival=1
         AND bd.room_no IS NOT NULL AND bd.room_no != ''
         ORDER BY bo.check_in DESC",
        [$_SESSION['uId']], 'i'
    );
    $bookings = [];
    while($row = mysqli_fetch_assoc($res)) $bookings[] = $row;
    header('Content-Type: application/json');
    echo json_encode($bookings);
    exit;
}

// Lấy danh sách món ăn (public)
if(isset($_GET['fetch_menu'])) {
    $user_id = (isset($_SESSION['login']) && $_SESSION['login'] == true) ? (int)$_SESSION['uId'] : 0;
    $res = select("SELECT * FROM `food_items` WHERE `status`=? ORDER BY `category`, `id`", [1], 'i');
    $items = [];
    while($row = mysqli_fetch_assoc($res)) {
        $row['order_count'] = (int)($row['order_count'] ?? 0);
        $row['like_count']  = (int)($row['like_count'] ?? 0);
        $row['user_liked']  = false;
        $row['can_like']    = false;
        if($user_id > 0) {
            $liked = mysqli_fetch_assoc(select(
                "SELECT id FROM `food_likes` WHERE `user_id`=? AND `food_id`=? LIMIT 1",
                [$user_id, (int)$row['id']], 'ii'
            ));
            $row['user_liked'] = $liked ? true : false;
            $canLikeRow = mysqli_fetch_assoc(select(
                "SELECT id FROM `food_orders` WHERE `user_id`=? AND `status`='delivered' AND `items_json` LIKE ? LIMIT 1",
                [$user_id, '%"id":' . (int)$row['id'] . ',%'], 'is'
            ));
            $row['can_like'] = $canLikeRow ? true : false;
        }
        $items[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($items);
    exit;
}

// Lấy lịch sử đặt món của user đang đăng nhập
if(isset($_GET['fetch_my_orders'])) {
    header('Content-Type: application/json');
    if(!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        echo json_encode([]); exit;
    }
    $res = select(
        "SELECT fo.`id`,fo.`order_code`,fo.`room_no`,fo.`items_json`,fo.`total_amount`,fo.`note`,fo.`status`,fo.`payment_method`,fo.`payment_status`,fo.`datentime`,fo.`booking_id`,COALESCE(bo.`booking_status`,'') AS booking_status
         FROM `food_orders` fo LEFT JOIN `booking_order` bo ON fo.`booking_id`=bo.`booking_id`
         WHERE fo.`user_id`=? ORDER BY fo.`id` DESC LIMIT 50",
        [$_SESSION['uId']], 'i'
    );
    $orders = [];
    while($row = mysqli_fetch_assoc($res)) {
        $row['items'] = json_decode($row['items_json'], true) ?: [];
        $orders[] = $row;
    }
    echo json_encode($orders);
    exit;
}

// Toggle like món ăn
if(isset($_POST['toggle_like'])) {
    header('Content-Type: application/json');
    if(!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        echo json_encode(['status'=>0,'msg'=>'not_login']); exit;
    }
    $food_id = (int)($_POST['food_id'] ?? 0);
    $user_id = (int)$_SESSION['uId'];
    if($food_id <= 0) { echo json_encode(['status'=>0,'msg'=>'invalid']); exit; }
    $canLike = mysqli_fetch_assoc(select(
        "SELECT id FROM `food_orders` WHERE `user_id`=? AND `status`='delivered' AND `items_json` LIKE ? LIMIT 1",
        [$user_id, '%"id":' . $food_id . ',%'], 'is'
    ));
    if(!$canLike) { echo json_encode(['status'=>0,'msg'=>'no_delivered_order']); exit; }
    $already = mysqli_fetch_assoc(select(
        "SELECT id FROM `food_likes` WHERE `user_id`=? AND `food_id`=? LIMIT 1",
        [$user_id, $food_id], 'ii'
    ));
    if($already) {
        delete("DELETE FROM `food_likes` WHERE `user_id`=? AND `food_id`=?", [$user_id,$food_id], 'ii');
        update("UPDATE `food_items` SET `like_count`=GREATEST(0,`like_count`-1) WHERE `id`=?", [$food_id], 'i');
        $newCount = (int)(mysqli_fetch_assoc(select("SELECT like_count FROM food_items WHERE id=?",[$food_id],'i'))['like_count'] ?? 0);
        echo json_encode(['status'=>1,'liked'=>false,'like_count'=>$newCount]); exit;
    } else {
        insert("INSERT INTO `food_likes`(`user_id`,`food_id`) VALUES(?,?)", [$user_id,$food_id], 'ii');
        update("UPDATE `food_items` SET `like_count`=`like_count`+1 WHERE `id`=?", [$food_id], 'i');
        $newCount = (int)(mysqli_fetch_assoc(select("SELECT like_count FROM food_items WHERE id=?",[$food_id],'i'))['like_count'] ?? 0);
        echo json_encode(['status'=>1,'liked'=>true,'like_count'=>$newCount]); exit;
    }
}

// Đặt món (cần login)
if(isset($_POST['place_order'])) {
    header('Content-Type: application/json');
    if(!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        echo json_encode(['status'=>0, 'msg'=>'not_login']); exit;
    }

    $cart           = json_decode($_POST['cart'] ?? '[]', true);
    $room_no        = htmlspecialchars(trim($_POST['room_no'] ?? ''));
    $note           = htmlspecialchars(trim($_POST['note'] ?? ''));
    $payment_method = in_array($_POST['payment_method'] ?? '', ['qr','cod','checkout']) ? $_POST['payment_method'] : 'cod';

    if(!is_array($cart) || count($cart) == 0) {
        echo json_encode(['status'=>0, 'msg'=>'empty_cart']); exit;
    }

    // Validate từng item và tính tổng
    $items_clean = [];
    $total = 0;
    foreach($cart as $c) {
        $item_id = (int)($c['id'] ?? 0);
        $qty     = max(1, (int)($c['qty'] ?? 1));
        $r = mysqli_fetch_assoc(select("SELECT `id`,`name`,`price` FROM `food_items` WHERE `id`=? AND `status`=? LIMIT 1", [$item_id,1], 'ii'));
        if(!$r) continue;
        $subtotal = $r['price'] * $qty;
        $total += $subtotal;
        $items_clean[] = ['id'=>$r['id'],'name'=>$r['name'],'price'=>$r['price'],'qty'=>$qty,'subtotal'=>$subtotal];
    }

    if(count($items_clean) == 0) {
        echo json_encode(['status'=>0, 'msg'=>'invalid_items']); exit;
    }

    // Lấy booking_id đang hoạt động nếu có room_no
    $booking_id = null;
    if($room_no !== '') {
        $active = mysqli_fetch_assoc(select(
            "SELECT bo.`booking_id` FROM `booking_order` bo
             LEFT JOIN `booking_details` bd ON bo.booking_id=bd.booking_id
             WHERE bo.`user_id`=? AND bo.`booking_status`='booked' AND bo.`arrival`=1
             AND bd.`room_no`=? LIMIT 1",
            [$_SESSION['uId'], $room_no], 'is'
        ));
        if($active) $booking_id = $active['booking_id'];
    }
    if(!$booking_id) {
        $active2 = mysqli_fetch_assoc(select(
            "SELECT `booking_id` FROM `booking_order` WHERE `user_id`=? AND `booking_status`='booked' AND `arrival`=1 ORDER BY `booking_id` DESC LIMIT 1",
            [$_SESSION['uId']], 'i'
        ));
        if($active2) $booking_id = $active2['booking_id'];
    }

    // Sinh mã đơn: FOODORD DDMMYYYY PHONG xxx (dùng khoảng trắng thay _ để ngân hàng không bị lọc ký tự đặc biệt)
    $date_part = date('dmY');
    $room_part = $room_no !== '' ? $room_no : 'X';
    $rand_part = str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
    $order_code = 'FOODORD ' . $date_part . ' ' . $room_part . ' ' . $rand_part;

    $payment_status = ($payment_method === 'qr') ? 'unpaid' : (($payment_method === 'checkout') ? 'unpaid' : 'unpaid');

    $q = "INSERT INTO `food_orders`(`user_id`,`booking_id`,`room_no`,`items_json`,`total_amount`,`note`,`order_code`,`payment_method`,`payment_status`) VALUES(?,?,?,?,?,?,?,?,?)";
    $res = insert($q, [$_SESSION['uId'], $booking_id, $room_no, json_encode($items_clean), $total, $note, $order_code, $payment_method, $payment_status], 'iisssssss');

    if($res) {
        // Cập nhật order_count cho từng món
        foreach($items_clean as $item) {
            update("UPDATE `food_items` SET `order_count`=`order_count`+? WHERE `id`=?", [$item['qty'], $item['id']], 'ii');
        }
        echo json_encode(['status'=>1, 'order_code'=>$order_code, 'total'=>$total, 'payment_method'=>$payment_method]);
    } else {
        echo json_encode(['status'=>0]);
    }
    exit;
}
?>
