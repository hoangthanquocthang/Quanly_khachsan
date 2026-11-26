<?php 

  ob_start();
  require('../admin/inc/db_config.php');
  require('../admin/inc/essentials.php');
  ob_end_clean();
  

  if(isset($_POST['check_availability']))
  {
    header('Content-Type: application/json');

    $frm_data = filteration($_POST);
    $status = "";
    $result = "";

    $settings_q = select("SELECT `shutdown` FROM `settings` WHERE `sr_no`=? LIMIT 1",[1],'i');
    $settings_r = mysqli_fetch_assoc($settings_q);

    if($settings_r && $settings_r['shutdown']){
      echo json_encode(['status'=>'shutdown']);
      exit;
    }

    // check in and out validations

    
    $today_date = new DateTime(date("Y-m-d"));
    $checkin_date = new DateTime($frm_data['check_in']);
    $checkout_date = new DateTime($frm_data['check_out']);

    if($checkin_date == $checkout_date){
      $status = 'check_in_out_equal';
      $result = json_encode(["status"=>$status]);
    }
    else if($checkout_date < $checkin_date){
      $status = 'check_out_earlier';
      $result = json_encode(["status"=>$status]);
    }
    else if($checkin_date < $today_date){
      $status = 'check_in_earlier';
      $result = json_encode(["status"=>$status]);
    }

    // check booking availability if status is blank else return the error

    if($status!=''){
      echo $result;
    }
    else{
      session_start();

      if(!isset($_SESSION['room']) || !isset($_SESSION['uId'])){
        echo json_encode(['status'=>'session_expired']);
        exit;
      }

      // run query to check room is available or not 

      $preselected_no = isset($_POST['room_no']) ? trim($_POST['room_no']) : '';
      if(!empty($preselected_no)) {
        $rno_escaped = mysqli_real_escape_string($con, $preselected_no);

        // Kiểm tra phòng có đang dọn không (status=2)
        $clean_q = mysqli_fetch_assoc(mysqli_query($con,
          "SELECT `status` FROM `room_numbers`
           WHERE `room_id`={$_SESSION['room']['id']} AND `room_no`='$rno_escaped' LIMIT 1"
        ));
        if($clean_q && intval($clean_q['status']) == 2) {
          echo json_encode(['status'=>'cleaning']);
          exit;
        }

        $rno_q = "SELECT COUNT(*) AS cnt FROM booking_order bo
                  JOIN booking_details bd ON bo.booking_id = bd.booking_id
                  WHERE bo.booking_status = 'booked'
                    AND bo.room_id = {$_SESSION['room']['id']}
                    AND bd.room_no = '$rno_escaped'
                    AND bo.check_out > '{$frm_data['check_in']}'
                    AND bo.check_in  < '{$frm_data['check_out']}'";
        $rno_res = mysqli_fetch_assoc(mysqli_query($con, $rno_q));
        if($rno_res['cnt'] > 0) {
          echo json_encode(['status'=>'unavailable']);
          exit;
        }
      } else {
        $tb_query = "SELECT COUNT(*) AS `total_bookings` FROM `booking_order`
          WHERE booking_status=? AND room_id=?
          AND check_out > ? AND check_in < ?";

        $values = ['booked',$_SESSION['room']['id'],$frm_data['check_in'],$frm_data['check_out']];
        $tb_fetch = mysqli_fetch_assoc(select($tb_query,$values,'siss'));
        
        $rq_result = select("SELECT `quantity` FROM `rooms` WHERE `id`=?",[$_SESSION['room']['id']],'i');
        $rq_fetch = mysqli_fetch_assoc($rq_result);

        // Trừ thêm số phòng đang dọn của loại phòng này
        $cleaning_q = mysqli_fetch_assoc(mysqli_query($con,
          "SELECT COUNT(*) AS cnt FROM `room_numbers`
           WHERE `room_id`={$_SESSION['room']['id']} AND `status`=2"
        ));
        $cleaning_count = intval($cleaning_q['cnt'] ?? 0);

        if(($rq_fetch['quantity'] - $tb_fetch['total_bookings'] - $cleaning_count) <= 0){
          $status = 'unavailable';
          $result = json_encode(['status'=>$status]);
          echo $result;
          exit;
        }
      }

      $count_days = date_diff($checkin_date,$checkout_date)->days;
      $payment = $_SESSION['room']['price'] * $count_days;

      $_SESSION['room']['payment'] = $payment;
      $_SESSION['room']['available'] = true;

      // Lấy điểm loyalty của người dùng
      $loy_pts = 0;
      if(isset($_SESSION['uId'])) {
        $loy_res = select("SELECT `loyalty_points` FROM `user_cred` WHERE `id`=? LIMIT 1", [$_SESSION['uId']], 'i');
        $loy_row = mysqli_fetch_assoc($loy_res);
        $loy_pts = (int)($loy_row['loyalty_points'] ?? 0);
      }
      
      $result = json_encode(["status"=>'available', "days"=>$count_days, "payment"=> $payment, "loyalty_points"=> $loy_pts]);
      echo $result;
    }

  }
  if(isset($_POST['get_available_rooms'])) {
    header('Content-Type: application/json');
    $frm_data = filteration($_POST);
    $room_id   = intval($frm_data['room_id']);
    $check_in  = $frm_data['check_in'];
    $check_out = $frm_data['check_out'];

    // Lấy tất cả số phòng của loại phòng này
    $all = mysqli_query($con, "SELECT * FROM `room_numbers` WHERE `room_id`=$room_id AND `status`=1 ORDER BY `room_no` ASC");

    // Lấy số phòng đã bị đặt VÀ đã nhận phòng trong khoảng ngày đó
    $booked_q = "SELECT bd.room_no FROM `booking_order` bo
        INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
        WHERE bo.room_id=? AND bo.booking_status='booked'
        AND bo.arrival=1
        AND bo.check_out >= ? AND bo.check_in < ?
        AND bd.room_no != ''";
    $booked_res = select($booked_q, [$room_id, $check_in, $check_out], 'iss');
    $booked_rooms = [];
    while($r = mysqli_fetch_assoc($booked_res)) {
        $booked_rooms[] = $r['room_no'];
    }

    $available = [];
    while($r = mysqli_fetch_assoc($all)) {
        if(!in_array($r['room_no'], $booked_rooms)) {
            $available[] = ['id' => $r['id'], 'room_no' => $r['room_no']];
        }
    }

    echo json_encode(['status' => 'ok', 'rooms' => $available]);
    exit;
  }
?>