<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();
require('../inc/db_config.php');
require('../inc/essentials.php');
if(session_status() === PHP_SESSION_NONE) session_start();
adminLogin();
ob_end_clean();

// Tự tạo bảng nếu chưa có
$con = $GLOBALS['con'];
mysqli_query($con, "CREATE TABLE IF NOT EXISTS `food_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL DEFAULT 0,
  `category` varchar(80) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `datentime` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

mysqli_query($con, "CREATE TABLE IF NOT EXISTS `food_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `room_no` varchar(50) DEFAULT NULL,
  `items_json` text NOT NULL,
  `total_amount` int(11) NOT NULL DEFAULT 0,
  `note` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `datentime` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// ====== FOOD ITEMS ======
if(isset($_POST['add_food'])) {
    $f = filteration($_POST);
    $name = trim($f['name'] ?? '');
    $price = (int)($f['price'] ?? 0);
    $category = trim($f['category'] ?? '');
    $desc = trim($f['description'] ?? '');
    if($name === '' || $price < 0) { echo 0; exit; }

    $img = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $img = uploadImage($_FILES['image'], ROOMS_FOLDER);
        if(in_array($img, ['inv_img','inv_size','upd_failed'])) { echo $img; exit; }
    }

    $q = "INSERT INTO `food_items`(`name`,`description`,`price`,`category`,`image`) VALUES(?,?,?,?,?)";
    $res = insert($q, [$name,$desc,$price,$category,$img], 'ssiss');
    echo $res ? 1 : 0;
    exit;
}

if(isset($_POST['get_food'])) {
    $res = mysqli_query($con, "SELECT * FROM `food_items` ORDER BY `status` DESC, `id` DESC");
    if(mysqli_num_rows($res) == 0) { echo "<tr><td colspan='7'>Chưa có món ăn nào.</td></tr>"; exit; }
    $i = 1;
    while($row = mysqli_fetch_assoc($res)) {
        $price = number_format($row['price'], 0, ',', '.');
        $status = $row['status']
            ? "<button class='btn btn-sm btn-dark' onclick='toggle_food($row[id],0)'>Đang bán</button>"
            : "<button class='btn btn-sm btn-outline-dark' onclick='toggle_food($row[id],1)'>Ẩn</button>";
        $img_html = $row['image']
            ? "<img src='".ROOMS_IMG_PATH.h($row['image'])."' style='width:55px;height:40px;object-fit:cover;border-radius:4px;'>"
            : "<span style='color:#aaa;'>—</span>";
        echo "
        <tr>
            <td>$i</td>
            <td>$img_html</td>
            <td><b>".h($row['name'])."</b><br><small style='color:#888;'>".h($row['category'])."</small></td>
            <td><small>".h(substr($row['description']??'',0,60))."</small></td>
            <td><b>$price VND</b></td>
            <td>$status</td>
            <td>
                <button class='btn btn-sm btn-outline-dark' onclick='edit_food($row[id])'>Sửa</button>
                <button class='btn btn-sm btn-danger' onclick='delete_food($row[id])'>Xóa</button>
            </td>
        </tr>";
        $i++;
    }
    exit;
}

if(isset($_POST['get_food_item'])) {
    $id = (int)$_POST['item_id'];
    $res = select("SELECT * FROM `food_items` WHERE `id`=? LIMIT 1", [$id], 'i');
    echo json_encode(mysqli_fetch_assoc($res));
    exit;
}

if(isset($_POST['update_food'])) {
    $f = filteration($_POST);
    $id = (int)($f['item_id'] ?? 0);
    $name = trim($f['name'] ?? '');
    $price = (int)($f['price'] ?? 0);
    if($id <= 0 || $name === '') { echo 0; exit; }

    $img_set = '';
    $params = [$name, $f['description']??'', $price, $f['category']??'', $id];
    $types = 'ssisi';

    if(isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $img = uploadImage($_FILES['image'], ROOMS_FOLDER);
        if(!in_array($img, ['inv_img','inv_size','upd_failed'])) {
            $img_set = ', `image`=?';
            array_splice($params, 4, 0, [$img]);
            $types = 'ssissi';
        }
    }

    $q = "UPDATE `food_items` SET `name`=?,`description`=?,`price`=?,`category`=?$img_set WHERE `id`=?";
    $res = update($q, $params, $types);
    echo $res !== false ? 1 : 0;
    exit;
}

if(isset($_POST['toggle_food'])) {
    $f = filteration($_POST);
    $res = update("UPDATE `food_items` SET `status`=? WHERE `id`=?", [(int)$f['value'], (int)$f['toggle_food']], 'ii');
    echo $res !== false ? 1 : 0;
    exit;
}

if(isset($_POST['delete_food'])) {
    $id = (int)$_POST['item_id'];
    $res = delete("DELETE FROM `food_items` WHERE `id`=?", [$id], 'i');
    echo $res ? 1 : 0;
    exit;
}

// ====== FOOD ORDERS ======
if(isset($_POST['get_food_orders'])) {
    $search = '%'.filteration($_POST)['search'].'%';
    $q = "SELECT fo.*, uc.name AS uname, uc.phonenum
          FROM `food_orders` fo
          LEFT JOIN `user_cred` uc ON fo.user_id = uc.id
          WHERE (COALESCE(uc.name,'') LIKE ? OR COALESCE(uc.phonenum,'') LIKE ? OR COALESCE(fo.room_no,'') LIKE ? OR fo.status LIKE ?)
          ORDER BY fo.id DESC";
    $res = select($q, [$search,$search,$search,$search], 'ssss');

    if(mysqli_num_rows($res) == 0) { echo "<tr><td colspan='7'>Chưa có đơn nào.</td></tr>"; exit; }
    $i = 1;
    while($row = mysqli_fetch_assoc($res)) {
        $items = json_decode($row['items_json'], true);
        $items_html = '';
        foreach($items as $it) {
            $items_html .= "<span style='display:block;font-size:12px;'>• ".h($it['name'])." x$it[qty] = ".number_format($it['subtotal'],0,',','.')." VND</span>";
        }
        $total = number_format($row['total_amount'],0,',','.');
        $date = date('d-m-Y H:i', strtotime($row['datentime']));
        $status_colors = ['pending'=>'#ffc107','confirmed'=>'#8a642c','preparing'=>'#fd7e14','delivered'=>'#198754','cancelled'=>'#dc3545'];
        $status_labels = ['pending'=>'Chờ xử lý','confirmed'=>'Đã xác nhận','preparing'=>'Đang chuẩn bị','delivered'=>'Đã giao','cancelled'=>'Đã huỷ'];
        $sc = $status_colors[$row['status']] ?? '#888';
        $sl = $status_labels[$row['status']] ?? $row['status'];
        $status_badge = "<span style='background:$sc;color:".($row['status']=='pending'?'#000':'#fff').";padding:3px 8px;border-radius:4px;font-size:12px;font-weight:600;'>$sl</span>";
        $room = h($row['room_no'] ?: '—');
        $note = h($row['note'] ?: '—');
        echo "
        <tr>
            <td>$i</td>
            <td><b>".h($row['uname'])."</b><br><small>".h($row['phonenum'])."</small></td>
            <td>$room</td>
            <td>$items_html</td>
            <td><b>$total VND</b><br><small style='color:#888;'>$note</small></td>
            <td>$status_badge</td>
            <td>
                <select onchange='update_order_status($row[id],this.value)' style='padding:4px 6px;border-radius:4px;border:1px solid #ccc;font-size:12px;'>
                    <option value='pending' ".($row['status']=='pending'?'selected':'').">Chờ</option>
                    <option value='confirmed' ".($row['status']=='confirmed'?'selected':'').">Xác nhận</option>
                    <option value='preparing' ".($row['status']=='preparing'?'selected':'').">Chuẩn bị</option>
                    <option value='delivered' ".($row['status']=='delivered'?'selected':'').">Đã giao</option>
                    <option value='cancelled' ".($row['status']=='cancelled'?'selected':'').">Huỷ</option>
                </select>
            </td>
        </tr>";
        $i++;
    }
    exit;
}

if(isset($_POST['update_order_status'])) {
    $f = filteration($_POST);
    $valid = ['pending','confirmed','preparing','delivered','cancelled'];
    $status = in_array($f['status'], $valid) ? $f['status'] : 'pending';
    $order_id = (int)$f['order_id'];

    // Nếu chuyển sang "delivered" → tăng order_count cho từng món
    if($status === 'delivered') {
        $old = mysqli_fetch_assoc(select("SELECT status, items_json FROM food_orders WHERE id=?", [$order_id], 'i'));
        if($old && $old['status'] !== 'delivered') {
            $items_arr = json_decode($old['items_json'], true);
            if(is_array($items_arr)) {
                foreach($items_arr as $it) {
                    $fid = (int)($it['id'] ?? 0);
                    $qty = (int)($it['qty'] ?? 1);
                    if($fid > 0) {
                        update("UPDATE `food_items` SET `order_count`=`order_count`+? WHERE `id`=?", [$qty, $fid], 'ii');
                    }
                }
            }
        }
    }

    $res = update("UPDATE `food_orders` SET `status`=? WHERE `id`=?", [$status, $order_id], 'si');
    echo $res !== false ? 1 : 0;
    exit;
}
?>
