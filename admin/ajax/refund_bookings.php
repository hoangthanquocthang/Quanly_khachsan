<?php 

  require('../inc/db_config.php');
  ob_start();
  require('../inc/essentials.php');
  ob_end_clean();
  adminLogin();

  if(isset($_POST['get_bookings']))
  {
    $frm_data = filteration($_POST);

    $status  = $frm_data['status'] ?? 'pending';
    $search  = "%$frm_data[search]%";

    $where_status = ($status === 'all')
      ? "bo.booking_status='cancelled'"
      : "bo.booking_status='cancelled' AND bo.refund_status='$status'";

    $query = "SELECT bo.*, bd.*, uc.email FROM `booking_order` bo
      INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
      LEFT JOIN `user_cred` uc ON bo.user_id = uc.id
      WHERE (bo.order_id LIKE ? OR bd.phonenum LIKE ? OR bd.user_name LIKE ?)
      AND $where_status ORDER BY bo.booking_id DESC";

    $res = select($query, [$search,$search,$search], 'sss');
    
    $i=1;
    $table_data = "";

    if(!$res || mysqli_num_rows($res)==0){
      echo "<tr><td colspan='9' style='text-align:center;color:#888;padding:20px;'>Không có dữ liệu</td></tr>";
      exit;
    }

    while($data = mysqli_fetch_assoc($res))
    {
      $date     = date("d-m-Y", strtotime($data['datentime']));
      $checkin  = date("d-m-Y", strtotime($data['check_in']));
      $checkout = date("d-m-Y", strtotime($data['check_out']));

      // Tinh gio chenh lech giua thoi diem huy va gio check-in (15:00)
      $cancel_time  = new DateTime($data['datentime']);
      $checkin_time = new DateTime($data['check_in'] . ' 15:00:00');
      $hours_diff   = ($checkin_time->getTimestamp() - $cancel_time->getTimestamp()) / 3600;

      $deposit_base = floatval($data['deposit'] ?? 0);
      if($deposit_base <= 0) $deposit_base = floatval($data['trans_amt'] ?? 0);

      // Neu da duoc admin duyet -> lay refund_amount chinh xac tu DB
      if(isset($data['refund_amount']) && $data['refund_amount'] !== null) {
        $refund_amount = floatval($data['refund_amount']);
      } elseif($hours_diff >= 72) {
        $refund_amount = $deposit_base;        // Hoan 100%
      } elseif($hours_diff >= 24) {
        $refund_amount = round($deposit_base * 0.5); // Hoan 50%
      } else {
        $refund_amount = 0;                    // Khong hoan
      }

      $refund_amount_text = number_format($refund_amount, 0, ',', '.');
      $deposit_text       = number_format($deposit_base,  0, ',', '.');

      // Policy label (dung single quote de tranh loi parse trong double-quote string)
      if($hours_diff >= 72) {
        $policy_label = '<span style=\'color:#15803d;font-size:11px;\'>&#10003; H&#7911;y &gt;72h &rarr; Ho&#224;n 100% c&#7885;c</span>';
      } elseif($hours_diff >= 24) {
        $policy_label = '<span style=\'color:#d97706;font-size:11px;\'>~ H&#7911;y 24&#8211;72h &rarr; Ho&#224;n 50% c&#7885;c</span>';
      } else {
        $policy_label = '<span style=\'color:#dc2626;font-size:11px;\'>&#10007; H&#7911;y &lt;24h &rarr; Kh&#244;ng ho&#224;n</span>';
      }

      $rs       = $data['refund_status'] ?? 'pending';
      $note_val = htmlspecialchars($data['refund_note'] ?? '');

      $status_map = [
        'pending'  => ['bg'=>'#fef3c7','color'=>'#92400e','text'=>'Chờ duyệt'],
        'approved' => ['bg'=>'#dcfce7','color'=>'#15803d','text'=>'Đã duyệt'],
        'rejected' => ['bg'=>'#fee2e2','color'=>'#dc2626','text'=>'Đã từ chối'],
      ];
      $s = $status_map[$rs] ?? $status_map['pending'];
      $badge = "<span style='display:inline-block;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:700;background:{$s['bg']};color:{$s['color']};'>{$s['text']}</span>";

      if($rs === 'pending'){
        $action = "
          <div style='display:flex;gap:6px;justify-content:center;'>
            <button onclick='refund_booking({$data['booking_id']})' class='btn-custom'>&#10003; Duyệt</button>
            <button onclick='openRejectModal({$data['booking_id']})' class='btn-reject-custom'>&#10007; Từ chối</button>
          </div>";
      } elseif($rs === 'approved'){
        $action = "
          <button onclick='download({$data['booking_id']})' class='btn-custom'>
            Xuất hóa đơn
          </button>";
      } elseif($rs === 'rejected'){
        $action = "
          <span style='display:inline-block;background:#fff3cd;color:#856404;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;'>"
          . ($note_val ?: 'Không có lý do') .
          "</span>";
      } else {
        $action = "—";
      }

      $email_val   = htmlspecialchars($data['email'] ?? '—');
      $bank_name   = htmlspecialchars($data['refund_bank_name']    ?? '');
      $bank_acc    = htmlspecialchars($data['refund_bank_account']  ?? '');
      $qr_img      = $data['refund_qr_image'] ?? '';
      $qr_cell = '';
      if($bank_name || $bank_acc){
        $qr_cell .= "<div style='font-size:12px;line-height:1.7;text-align:left;'>";
        $qr_cell .= "<b>NH:</b> $bank_name<br><b>STK:</b> $bank_acc";
        if($qr_img){
          $qr_url = htmlspecialchars(SITE_URL . "images/refund_qr/$qr_img");
          $qr_cell .= "<br><a href='$qr_url' target='_blank' style='color:#007bff;font-size:11px;'>Xem QR</a>";
        }
        $qr_cell .= "</div>";
      } else {
        $qr_cell = "<span style='color:#aaa;font-size:12px;'>Chưa điền</span>";
      }

      $table_data .= "
        <tr>
          <td>$i</td>
          <td>
            <span class='badge-custom'>Order ID: $data[order_id]</span><br>
            <b>Tên:</b> $data[user_name]<br>
            <b>SĐT:</b> $data[phonenum]<br>
            <b>Email:</b> <span style='color:#0d6efd;'>$email_val</span>
          </td>
          <td>$data[room_name]</td>
          <td>$data[room_no]</td>
          <td>$checkin &rarr; $checkout</td>
          <td>$date</td>
          <td>
            <b>$refund_amount_text VND</b>
            <div style='font-size:11px;color:#888;margin-top:2px;'>Cọc gốc: $deposit_text VND</div>
            <div style='margin-top:3px;'>$policy_label</div>
          </td>
          <td>$qr_cell</td>
          <td>$badge</td>
          <td>$action</td>
        </tr>
      ";

      $i++;
    }

    echo "
    <style>
      .badge-custom {
        display: inline-block;
        padding: 5px 10px;
        background-color: #0d6efd;
        color: #fff;
        border-radius: 5px;
        font-size: 12px;
        font-weight: bold;
      }
      .btn-custom {
        padding: 6px 12px;
        background-color: #198754;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
      }
      .btn-custom:hover { background-color: #157347; }
      .btn-reject-custom {
        padding: 6px 12px; background: #dc3545; color: #fff;
        border: none; border-radius: 4px; font-size: 13px;
        font-weight: bold; cursor: pointer; transition: 0.3s;
      }
      .btn-reject-custom:hover { background: #bb2d3b; }
    </style>
    ".$table_data;
  }

  if(isset($_POST['refund_booking']))
  {
    $frm_data   = filteration($_POST);
    $booking_id = intval($frm_data['booking_id']);

    // Lay thong tin booking de tinh so tien hoan theo chinh sach
    $bq = select(
      "SELECT bo.check_in, bo.datentime, bo.trans_amt, bo.deposit FROM booking_order bo WHERE bo.booking_id=? AND bo.booking_status='cancelled' LIMIT 1",
      [$booking_id], 'i'
    );
    $bd = mysqli_fetch_assoc($bq);

    $refund_amount = 0;
    if($bd) {
      $cancel_time  = new DateTime($bd['datentime']);
      $checkin_time = new DateTime($bd['check_in'] . ' 15:00:00');
      $hours_diff   = ($checkin_time->getTimestamp() - $cancel_time->getTimestamp()) / 3600;

      $deposit = floatval($bd['deposit']);
      if($deposit <= 0) $deposit = floatval($bd['trans_amt']);

      if($hours_diff >= 72) {
        $refund_amount = intval($deposit);           // Hoan 100%
      } elseif($hours_diff >= 24) {
        $refund_amount = intval($deposit * 0.5);     // Hoan 50%
      } else {
        $refund_amount = 0;                          // Khong hoan
      }
    }

    update(
      "UPDATE `booking_order` SET `refund`=1, `refund_status`='approved', `payment_status`='refunded', `refund_amount`=? WHERE `booking_id`=? AND `booking_status`='cancelled'",
      [$refund_amount, $booking_id], 'ii'
    );
    echo json_encode(['status'=>1, 'refund_amount'=>$refund_amount]);
  }

  if(isset($_POST['reject_refund']))
  {
    $booking_id = intval($_POST['booking_id'] ?? 0);
    $note = trim($_POST['note'] ?? '');
    $res = update(
      "UPDATE `booking_order` SET `refund_status`='rejected', `refund_note`=? WHERE `booking_id`=? AND `booking_status`='cancelled'",
      [$note, $booking_id], 'si'
    );
    echo $res ? json_encode(['status'=>1]) : json_encode(['status'=>0]);
  }

  if(isset($_POST['count_pending']))
  {
    $con = $GLOBALS['con'];
    $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM `booking_order` WHERE `booking_status`='cancelled' AND (`refund_status`='pending' OR `refund_status` IS NULL)");
    $row = mysqli_fetch_assoc($res);
    echo (int)($row['total'] ?? 0);
    exit;
  }

?>