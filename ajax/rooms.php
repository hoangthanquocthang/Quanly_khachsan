<?php 
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

session_start();

if(isset($_GET['fetch_rooms']))
{
    $chk_avail = json_decode($_GET['chk_avail'], true);

    // Kiểm tra date
    if($chk_avail['checkin'] != '' && $chk_avail['checkout'] != '')
    {
        $today_date = new DateTime(date("Y-m-d"));
        $checkin_date = new DateTime($chk_avail['checkin']);
        $checkout_date = new DateTime($chk_avail['checkout']);
        $yesterday = new DateTime(date("Y-m-d"));
        $yesterday->modify('-1 day');
        if($checkin_date == $checkout_date || $checkout_date < $checkin_date || $checkin_date <= $yesterday){
            echo "<h3 class='error-text'>Ngày không hợp lệ!</h3>";
            exit;
        }
    }

    $guests = json_decode($_GET['guests'], true);
    $adults   = ($guests['adults']   != '') ? intval($guests['adults'])   : 0;
    $children = ($guests['children'] != '') ? intval($guests['children']) : 0;
    $floor_val = isset($_GET['floor']) ? $_GET['floor'] : 'all';

    $settings_r = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `settings` WHERE `sr_no`=1"));

    // --- Xác định điều kiện tầng ---
    $floor_condition = "";
    if($floor_val != 'all') {
        $floor_int = intval($floor_val);
        $floor_min = $floor_int * 100 + 1;
        $floor_max = $floor_int * 100 + 99;
        $floor_condition = "AND CAST(rn.room_no AS UNSIGNED) BETWEEN $floor_min AND $floor_max";
    }

    // --- Query từng số phòng vật lý, JOIN với loại phòng ---
    $sql = "SELECT rn.id AS rn_id, rn.room_no, rn.status AS rn_status,
                   r.id AS room_id, r.name, r.area, r.price,
                   r.adult, r.children, r.description, r.status AS room_status
            FROM room_numbers rn
            JOIN rooms r ON rn.room_id = r.id
            WHERE r.removed = 0
              AND r.adult >= $adults
              AND r.children >= $children
              AND r.status != 2
              $floor_condition
            ORDER BY CAST(rn.room_no AS UNSIGNED) ASC";

    $room_res = mysqli_query($con, $sql);
    if(!$room_res){
        echo "Query error: " . mysqli_error($con);
        exit;
    }

    $count_rooms = 0;
    $output = "";
    $output_booked = "";
    $login = (isset($_SESSION['login']) && $_SESSION['login'] == true) ? 1 : 0;

    while($row = mysqli_fetch_assoc($room_res))
    {
        // Kiểm tra số phòng này có bị đặt trong khoảng ngày không
        $is_booked = false;
        $booked_checkin  = '';
        $booked_checkout = '';
        if($chk_avail['checkin'] != '' && $chk_avail['checkout'] != '')
        {
            $bq = "SELECT bo.check_in, bo.check_out FROM booking_order bo
                   JOIN booking_details bd ON bo.booking_id = bd.booking_id
                   WHERE bo.booking_status = 'booked'
                     AND bo.room_id = {$row['room_id']}
                     AND bd.room_no = '{$row['room_no']}'
                     AND bo.check_out > '{$chk_avail['checkin']}'
                     AND bo.check_in  < '{$chk_avail['checkout']}'
                   LIMIT 1";
            $bres = mysqli_fetch_assoc(mysqli_query($con, $bq));
            if($bres) {
                $is_booked = true;
                $booked_checkin  = date('d/m/Y', strtotime($bres['check_in']));
                $booked_checkout = date('d/m/Y', strtotime($bres['check_out']));
            }
        } else {
            // Không lọc ngày → kiểm tra phòng có đang có khách ở hiện tại không
            $bq = "SELECT bo.check_in, bo.check_out FROM booking_order bo
                   JOIN booking_details bd ON bo.booking_id = bd.booking_id
                   WHERE bo.booking_status = 'booked'
                     AND bo.arrival = 1
                     AND bo.room_id = {$row['room_id']}
                     AND bd.room_no = '{$row['room_no']}'
                     AND bo.check_out > CURDATE()
                   ORDER BY bo.check_in ASC
                   LIMIT 1";
            $bres = mysqli_fetch_assoc(mysqli_query($con, $bq));
            if($bres) {
                $is_booked = true;
                $booked_checkin  = date('d/m/Y', strtotime($bres['check_in']));
                $booked_checkout = date('d/m/Y', strtotime($bres['check_out']));
            }
        }
        $room_name   = $row['name'];
        $room_no     = $row['room_no'];
        $room_area   = $row['area'];
        $room_adult  = $row['adult'];
        $room_child  = $row['children'];
        $room_id_val = $row['room_id'];

        // Lấy tất cả booking hiện tại/tương lai của phòng này (kể cả chưa nhận)
        $upcoming_q = "SELECT bo.check_in, bo.check_out, bo.arrival, bd.user_name
                       FROM booking_order bo
                       JOIN booking_details bd ON bo.booking_id = bd.booking_id
                       WHERE bo.booking_status = 'booked'
                         AND bo.room_id = {$row['room_id']}
                         AND bd.room_no = '{$row['room_no']}'
                         AND bo.check_out > CURDATE()
                       ORDER BY bo.check_in ASC
                       LIMIT 3";
        $upcoming_res = mysqli_query($con, $upcoming_q);
        $upcoming_list = [];
        while($ur = mysqli_fetch_assoc($upcoming_res)) {
            $upcoming_list[] = $ur;
        }

        // Trạng thái hiển thị
        if($row['rn_status'] == 0){
            // Bỏ qua phòng bảo dưỡng
            continue;
        } elseif($row['rn_status'] == 2){
            $status_class = 'fs-cleaning';
            $status_label = 'Đang dọn phòng';
        } elseif($is_booked) {
            // Đang lọc theo ngày → phòng bị trùng ngày
            $status_class = 'fs-booked';
            $status_label = "Đã đặt: {$booked_checkin} → {$booked_checkout}";
        } elseif(!empty($upcoming_list)) {
            // Không lọc ngày → hiện trạng thái thực tế
            $first = $upcoming_list[0];
            $ci = date('d/m/Y', strtotime($first['check_in']));
            $co = date('d/m/Y', strtotime($first['check_out']));
            if($first['arrival'] == 1) {
                $status_class = 'fs-occupied';
                $status_label = "Đang có khách: {$ci} → {$co}";
            } else {
                $status_class = 'fs-reserved';
                $status_label = "Đã đặt trước: {$ci} → {$co}";
            }
        } else {
            $status_class = 'fs-avail';
            $status_label = 'Còn trống';
        }

        // Tạo HTML lịch đặt phòng sắp tới
        $schedule_html = '';
        if(empty($chk_avail['checkin']) && !empty($upcoming_list)){
            $schedule_html = "<div class='room-schedule'>";
            foreach($upcoming_list as $idx => $ur2) {
                $ci2 = date('d/m', strtotime($ur2['check_in']));
                $co2 = date('d/m', strtotime($ur2['check_out']));
                $icon2 = $ur2['arrival']==1 ? '' : '';
                $label2 = $ur2['arrival']==1 ? 'Đang ở' : 'Đã đặt';
                $schedule_html .= "<div class='sch-row'><span class='sch-icon'>{$icon2}</span><span class='sch-label'>{$label2}</span><span class='sch-date'>{$ci2} → {$co2}</span></div>";
            }
            $schedule_html .= "</div>";
        }

        // Ảnh thumbnail
        $room_img = ROOMS_IMG_PATH . "thumbnail.jpg";
        $thumb_q = mysqli_query($con, "SELECT * FROM room_images WHERE room_id='{$row['room_id']}' AND thumb='1'");
        if(mysqli_num_rows($thumb_q) > 0){
            $thumb_res = mysqli_fetch_assoc($thumb_q);
            $room_img = roomImagePath($thumb_res['image']);
        }

        // Tiện ích
        $fac_q = mysqli_query($con, "SELECT f.name FROM facilities f 
                    INNER JOIN room_facilities rfac ON f.id = rfac.facilities_id 
                    WHERE rfac.room_id = '{$row['room_id']}'");
        $facilities_data = "";
        while($fac_row = mysqli_fetch_assoc($fac_q)){
            $facilities_data .= "<span class='badge'>{$fac_row['name']}</span>";
        }

        // Không gian
        $fea_q = mysqli_query($con, "SELECT f.name FROM features f 
                    INNER JOIN room_features rfea ON f.id = rfea.features_id 
                    WHERE rfea.room_id = '{$row['room_id']}'");
        $features_data = "";
        while($fea_row = mysqli_fetch_assoc($fea_q)){
            $features_data .= "<span class='badge'>{$fea_row['name']}</span>";
        }

        // Nút đặt
        if($settings_r['shutdown']){
            $book_btn = "<button class='btn-action-primary' disabled style='background:#94a3b8;'>Bảo trì</button>";
        } elseif($row['rn_status'] == 2){
            $book_btn = "<button class='btn-action-primary' disabled style='background:#94a3b8;cursor:not-allowed;'>Đang dọn</button>";
        } elseif($is_booked && $chk_avail['checkin'] != '') {
            $book_btn = "<button class='btn-action-primary' disabled style='background:#ef4444;cursor:not-allowed;'>Hết phòng</button>";
        } else {
            $book_btn = "<button onclick='checkLoginToBook({$login}, {$room_id_val}, \"{$room_no}\")' 
                                class='btn-action-primary'>Đặt ngay</button>";
        }

        $price = number_format($row['price'], 0, ',', '.');

        $room_card = "
        <div class='room-card'>
            <div class='room-img'><img src='{$room_img}'></div>
            <div class='room-info'>
                <h3 class='room-title' style='color:#B88B4A;'>{$room_name} - P.{$room_no}</h3>
                <span class='room-status {$status_class}'>{$status_label}</span>
                {$schedule_html}
                <div class='block' style='margin-top:12px;'>
                    <h6 style='font-size:13px;color:#555;margin-bottom:5px;'>Diện tích</h6>
                    <span class='badge'>{$room_area} m&#178;</span>
                </div>
                <div class='block'>
                    <h6 style='font-size:13px;color:#555;margin-bottom:5px;'>Không gian</h6>
                    <div class='tags'>{$features_data}</div>
                </div>
                <div class='block'>
                    <h6 style='font-size:13px;color:#555;margin-bottom:5px;'>Tiện ích</h6>
                    <div class='tags'>{$facilities_data}</div>
                </div>
                <div class='block'>
                    <h6 style='font-size:13px;color:#555;margin-bottom:5px;'>Khách</h6>
                    <span class='badge'>{$room_adult} Người lớn</span>
                    <span class='badge'>{$room_child} Trẻ em</span>
                    <div style='margin-top:8px;background:#fffbeb;border:1px solid #fde68a;border-radius:6px;
                        padding:8px 10px;font-size:11px;color:#78350f;line-height:1.8;'>
                        <div style='font-weight:700;margin-bottom:2px;'>
                            <i class='bi bi-info-circle-fill' style='color:#d97706;'></i> Chính sách trẻ em
                        </div>
                        <div>• Dưới 10 tuổi: <strong>miễn phí</strong></div>
                        <div>• Từ 10–16 tuổi: <strong>+7% giá phòng/đêm/trẻ</strong></div>
                        <div>• Trên 16 tuổi: tính như <strong>người lớn</strong></div>
                    </div>
                </div>
            </div>
            <div class='room-side'>
                <div class='price'>{$price} VND / đêm</div>
                <div class='action-buttons'>
                    {$book_btn}
                    <a href='room_details.php?id={$room_id_val}&room_no={$room_no}' class='btn-action-outline'>Chi tiết</a>
                </div>
            </div>
        </div>";
        if($is_booked && $chk_avail['checkin'] != '') {
            $output_booked .= $room_card;
        } else {
            $output .= $room_card;
        }
        $count_rooms++;
    }

    echo ($count_rooms > 0) ? $output . $output_booked : "<h3 style='text-align:center;'>Không tìm thấy phòng phù hợp!</h3>";
}
?>