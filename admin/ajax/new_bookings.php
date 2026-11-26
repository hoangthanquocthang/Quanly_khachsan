<?php 

  ob_start();
  require('../inc/db_config.php');
  require('../inc/essentials.php');
  ob_end_clean();
  adminLogin();

  if(isset($_POST['confirm_deposit']))
  {
    $booking_id = intval($_POST['booking_id']);

    $res = select(
      "SELECT `deposit`, `payment_status` FROM `booking_order` WHERE `booking_id`=? AND `booking_status`='booked'",
      [$booking_id], 'i'
    );
    $row = $res ? mysqli_fetch_assoc($res) : null;

    if(!$row || $row['payment_status'] !== 'pending_deposit'){
      echo 0; exit;
    }

    $result = update(
      "UPDATE `booking_order` SET `payment_status`='deposited' WHERE `booking_id`=?",
      [$booking_id], 'i'
    );
    echo $result ? 1 : 0;
    exit;
  }


  if(isset($_POST['get_bookings']))
  {
    $frm_data = filteration($_POST);
    $search = $frm_data['search'] ?? '';

    $query = "SELECT bo.*, bd.* FROM `booking_order` bo
      INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
      WHERE (bo.order_id LIKE ? OR bd.phonenum LIKE ? OR bd.user_name LIKE ?) 
      AND bo.booking_status=? 
      AND (bo.arrival=0 OR bo.arrival IS NULL) 
      ORDER BY bo.booking_id ASC";

    $res = select($query,["%$search%","%$search%",
      "%$search%","booked"],'ssss');
    
    $i=1;
    $table_data = "";

    if(mysqli_num_rows($res)==0){
      echo"<b>No Data Found!</b>";
      exit;
    }

    while($data = mysqli_fetch_assoc($res))
    {
      $date = date("d-m-Y",strtotime($data['datentime']));
      $checkin = date("d-m-Y",strtotime($data['check_in']));
      $checkout = date("d-m-Y",strtotime($data['check_out']));
      $price_text = number_format((float)$data['price'], 0, ',', '.');
      $trans_text = number_format((float)$data['trans_amt'], 0, ',', '.');
      $room_label = !empty($data['room_no']) ? " (P.$data[room_no])" : "";
      $deposit_badge = '';
      if(($data['payment_status'] ?? '') === 'pending_deposit'){
        $deposit_badge = "<br><span style='background:#f59e0b;color:#fff;border-radius:4px;padding:2px 7px;font-size:11px;font-weight:700;'>Chờ xác nhận cọc</span>
        <button type='button' onclick='confirm_deposit($data[booking_id])' style='background:#16a34a;color:#fff;border:none;padding:4px 10px;border-radius:5px;cursor:pointer;font-size:12px;margin-left:4px;'>Duyệt cọc</button>";
      }
      $table_data .="
        <tr>
          <td>$i</td>
          <td>
            <b>$data[user_name]</b><br>
            <small>$data[phonenum]</small><br>
            <small style='color:#B88B4A;'>$data[order_id]</small>
            $deposit_badge
          </td>
          <td>$data[room_name]</td>
          <td>" . (!empty($data['room_no']) ? "<b>$data[room_no]</b>" : "<span style='color:#aaa;'>Chưa có</span>") . "</td>
          <td>$checkin → $checkout</td>
          <td>$price_text VND</td>
          <td>$date</td>
          <td>
            <button type='button' onclick='confirm_room($data[booking_id])' style='background:#9A723A;color:#fff;border:none;padding:5px 12px;border-radius:6px;cursor:pointer;margin-bottom:4px;font-size:13px;'>
              Xác nhận
            </button>
            <button type='button' onclick='cancel_booking($data[booking_id])' style='background:#dc2626;color:#fff;border:none;padding:5px 12px;border-radius:6px;cursor:pointer;font-size:13px;'>
              Huỷ
            </button>
          </td>
        </tr>
      ";

      $i++;
    }

    echo "
    
    ".$table_data;
  }

  if(isset($_POST['assign_room'])) {
    $frm_data   = filteration($_POST);
    $booking_id = intval($frm_data['booking_id']);
    // Cập nhật booking_order
    $res = update(
        "UPDATE `booking_order` SET `arrival`=?, `rate_review`=? WHERE `booking_id`=?",
        [1, 0, $booking_id],
        'iii'
    );
    echo ($res >= 1) ? 1 : 0;
  }

  if(isset($_POST['cancel_booking']))
  {
    $frm_data = filteration($_POST);
    
    $query = "UPDATE `booking_order` SET `booking_status`=?, `refund`=? WHERE `booking_id`=?";
    $values = ['cancelled',0,$frm_data['booking_id']];
    $res = update($query,$values,'sii');

    echo $res;
  }
  if(isset($_POST['get_available_room_numbers'])) {
    $booking_id = intval($_POST['booking_id']);

    // Lấy room_id và ngày của booking này
    $bk = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT bo.room_id, bo.check_in, bo.check_out 
         FROM `booking_order` bo WHERE `booking_id`=$booking_id"));
    if(!$bk) { echo "<option>Không tìm thấy</option>"; exit; }

    $room_id   = $bk['room_id'];
    $check_in  = $bk['check_in'];
    $check_out = $bk['check_out'];

    // Lấy phòng đã bị assign trong khoảng ngày đó (trừ booking hiện tại)
    $used = mysqli_query($con,
        "SELECT bd.room_no FROM `booking_order` bo
         INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
         WHERE bo.room_id=$room_id AND bo.booking_status='booked'
         AND bo.arrival=1 AND bo.booking_id != $booking_id
         AND bo.check_out >= '$check_in' AND bo.check_in < '$check_out'
         AND bd.room_no != ''");
    $used_rooms = [];
    while($r = mysqli_fetch_assoc($used)) $used_rooms[] = $r['room_no'];

    // Lấy tất cả số phòng, loại trừ phòng đang bận
    $all = mysqli_query($con,
        "SELECT * FROM `room_numbers` WHERE `room_id`=$room_id AND `status`=1 ORDER BY `room_no` ASC");
    $opts = "<option value=''>-- Chọn số phòng --</option>";
    while($row = mysqli_fetch_assoc($all)) {
        if(!in_array($row['room_no'], $used_rooms)) {
            $opts .= "<option value='$row[room_no]'>$row[room_no]</option>";
        }
    }
    echo $opts;
    exit;
  }
  // Lấy danh sách phòng đang sử dụng
  if(isset($_POST['get_active_rooms'])) {
      // Không dùng select() với params rỗng — dùng mysqli_query
      $res = mysqli_query($con, "SELECT bo.*, bd.* FROM `booking_order` bo
          INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
          WHERE bo.booking_status='booked' AND bo.arrival=1
          ORDER BY bo.check_in ASC");

      $data = "";
      $i = 1;
      if(mysqli_num_rows($res) == 0) {
          echo "<tr><td colspan='6'>Không có phòng nào đang sử dụng.</td></tr>";
          exit;
      }
      while($row = mysqli_fetch_assoc($res)) {
          $checkin  = date("d-m-Y", strtotime($row['check_in']));
          $checkout = date("d-m-Y", strtotime($row['check_out']));
          $data .= "
          <tr>
              <td>$i</td>
              <td><b>$row[user_name]</b><br>$row[phonenum]</td>
              <td>$row[room_name]</td>
              <td><b>$row[room_no]</b></td>
              <td>$checkin → $checkout</td>
              <td>
                  <button onclick=\"open_extend($row[booking_id],'$row[check_in]','$row[check_out]')\" class='btn-extend'>Chỉnh ngày</button>
                  <button onclick='open_checkout($row[booking_id])' class='btn btn-sm' style='background:#dc3545;color:#fff;'>Trả phòng</button>
              </td>
          </tr>";
          $i++;
      }
      echo $data;
      exit;
  }

  // Gia hạn / chỉnh ngày phòng (admin tự chỉnh khi khách trả phòng trễ)
  if(isset($_POST['extend_room'])) {
      $frm_data    = filteration($_POST);
      $booking_id  = intval($frm_data['booking_id']);
      $new_checkin  = $frm_data['new_checkin'];
      $new_checkout = $frm_data['new_checkout'];

      // Lấy ngày cũ + giá phòng/đêm trước khi cập nhật
      $old = mysqli_fetch_assoc(select(
          "SELECT bo.check_in, bo.check_out, bd.price
           FROM `booking_order` bo
           INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
           WHERE bo.booking_id=? LIMIT 1",
          [$booking_id], 'i'
      ));

      $res = update(
          "UPDATE `booking_order` SET `check_in`=?, `check_out`=? WHERE `booking_id`=?",
          [$new_checkin, $new_checkout, $booking_id],
          'ssi'
      );

      // Nếu trả phòng trễ hơn ngày cũ (kéo dài thêm đêm) → tạo phụ thu chưa thanh toán
      if($res && $old){
          $old_co = strtotime($old['check_out']);
          $new_co = strtotime($new_checkout);
          $extra_nights = (int)(($new_co - $old_co) / 86400);

          if($extra_nights > 0){
              $room_price  = (int)$old['price'];
              $extra_total = $room_price * $extra_nights;
              $note = 'Admin chỉnh ngày trả phòng: +' . $extra_nights . ' đêm (do trả phòng trễ)';

              insert(
                  "INSERT INTO `booking_item_charges`
                   (`booking_id`, `item_id`, `item_name`, `damage_type`, `quantity`, `unit_charge`, `total_charge`, `note`, `payment_status`)
                   VALUES (?, NULL, ?, 'extend', ?, ?, ?, ?, 'unpaid')",
                  [$booking_id, 'Phụ thu gia hạn phòng', $extra_nights, $room_price, $extra_total, $note],
                  'isiiis'
              );
          }
      }

      echo $res ? 1 : 0;
      exit;
  }

  // Trả phòng
  if(isset($_POST['checkout_room'])) {
      $booking_id = intval($_POST['booking_id']);
      $res = update("UPDATE `booking_order` SET `booking_status`='checked_out' WHERE `booking_id`=?", [$booking_id], 'i');

      if ($res) {
          // ── Cộng điểm loyalty khi trả phòng thành công ──
          // Lấy total_pay từ booking_details, user_id từ booking_order
          $bk = mysqli_fetch_assoc(select(
              "SELECT bo.user_id, bd.total_pay FROM `booking_order` bo
               JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
               WHERE bo.booking_id=? LIMIT 1",
              [$booking_id], 'i'
          ));
          if ($bk) {
              $uid        = intval($bk['user_id']);
              $total_pay  = intval($bk['total_pay']);
              // 50.000 VNĐ = 1 điểm
              $earn_pts   = max(1, intval($total_pay / 50000));

              // Cập nhật điểm user
              update("UPDATE `user_cred`
                      SET `loyalty_points`      = `loyalty_points`      + ?,
                          `total_points_earned` = `total_points_earned` + ?
                      WHERE `id`=?",
                     [$earn_pts, $earn_pts, $uid], 'iii');

              // Ghi lịch sử
              insert("INSERT INTO `loyalty_transactions` (`user_id`,`booking_id`,`type`,`points`,`note`)
                      VALUES (?,?,?,?,?)",
                     [$uid, $booking_id, 'earn', $earn_pts, 'Tích điểm trả phòng #' . $booking_id], 'iisds');
          }
          echo 1;
      } else {
          echo 0;
      }
      exit;
  }
?>