<?php 

  ob_start();
  require('../inc/db_config.php');
  require('../inc/essentials.php');
  ob_end_clean();
  adminLogin();

  if(isset($_POST['booking_analytics']))
  {
    $frm_data = filteration($_POST);

    $condition="";

    if($frm_data['period']==1){
      $condition="WHERE DATE(datentime)=CURDATE()";
    }
    else if($frm_data['period']==2){
      $condition="WHERE DATE(datentime)=CURDATE() - INTERVAL 1 DAY";
    }
    else if($frm_data['period']==3){
      $condition="WHERE datentime >= NOW() - INTERVAL 7 DAY";
    }
    else if($frm_data['period']==4){
      $condition="WHERE datentime >= NOW() - INTERVAL 1 MONTH";
    }
    else if($frm_data['period']==5){
      $condition="";
    }
    
    $result = mysqli_fetch_assoc(mysqli_query($con,"SELECT 

      COUNT(CASE WHEN booking_status!='pending'AND booking_status!='payment failed' THEN 1 END) AS `total_bookings`,
      COALESCE(SUM(CASE WHEN booking_status!='pending' AND booking_status!='payment failed' THEN `trans_amt` END),0) AS `total_amt`,

      COUNT(CASE WHEN booking_status='booked' AND arrival=1 THEN 1 END) AS `active_bookings`,
      COALESCE(SUM(CASE WHEN booking_status='booked' AND arrival=1 THEN `trans_amt` END),0) AS `active_amt`,

      COUNT(CASE WHEN booking_status='cancelled' AND refund=1 THEN 1 END) AS `cancelled_bookings`,
      COALESCE(SUM(CASE WHEN booking_status='cancelled' AND refund=1 THEN `trans_amt` END),0) AS `cancelled_amt`

      FROM `booking_order` $condition"));

    $output = json_encode($result);

    echo $output;
  }


  if(isset($_POST['user_analytics']))
  {
    $frm_data = filteration($_POST);

    $condition="";

  if($frm_data['period']==1){
      $condition="WHERE DATE(datentime)=CURDATE()";
    }
    else if($frm_data['period']==2){
      $condition="WHERE DATE(datentime)=CURDATE() - INTERVAL 1 DAY";
    }
    else if($frm_data['period']==3){
      $condition="WHERE datentime >= NOW() - INTERVAL 7 DAY";
    }
    else if($frm_data['period']==4){
      $condition="WHERE datentime >= NOW() - INTERVAL 1 MONTH";
    }
    else if($frm_data['period']==5){
      $condition="";
    }

    $total_reviews = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(sr_no) AS `count`
      FROM `rating_review` $condition"));

    $total_queries = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(sr_no) AS `count`
      FROM `user_queries` $condition"));

    $total_new_reg = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(id) AS `count`
    FROM `user_cred` $condition"));

    $output = ['total_queries' => $total_queries['count'],
      'total_reviews' => $total_reviews['count'],
      'total_new_reg' => $total_new_reg['count']
    ];

    $output = json_encode($output);

    echo $output;

  }

    if(isset($_POST['revenue_analytics']))
    {
      $room = mysqli_fetch_assoc(mysqli_query($con,"SELECT 
        COALESCE(SUM(CASE WHEN booking_status!='pending' AND booking_status!='payment failed' 
            AND DATE(datentime) = CURDATE() THEN trans_amt END),0) AS `today`,
        COALESCE(SUM(CASE WHEN booking_status!='pending' AND booking_status!='payment failed' 
            AND DATE(datentime) = CURDATE() - INTERVAL 1 DAY THEN trans_amt END),0) AS `yesterday`,
        COALESCE(SUM(CASE WHEN booking_status!='pending' AND booking_status!='payment failed' 
            AND datentime >= NOW() - INTERVAL 7 DAY THEN trans_amt END),0) AS `week`,
        COALESCE(SUM(CASE WHEN booking_status!='pending' AND booking_status!='payment failed' 
            AND datentime >= NOW() - INTERVAL 1 MONTH THEN trans_amt END),0) AS `month`,
        COALESCE(SUM(CASE WHEN booking_status!='pending' AND booking_status!='payment failed' 
            THEN trans_amt END),0) AS `alltime`
        FROM `booking_order`"));

      $food = mysqli_fetch_assoc(mysqli_query($con,"SELECT 
        COALESCE(SUM(CASE WHEN status='delivered' 
            AND DATE(datentime) = CURDATE() THEN total_amount END),0) AS `today`,
        COALESCE(SUM(CASE WHEN status='delivered' 
            AND DATE(datentime) = CURDATE() - INTERVAL 1 DAY THEN total_amount END),0) AS `yesterday`,
        COALESCE(SUM(CASE WHEN status='delivered' 
            AND datentime >= NOW() - INTERVAL 7 DAY THEN total_amount END),0) AS `week`,
        COALESCE(SUM(CASE WHEN status='delivered' 
            AND datentime >= NOW() - INTERVAL 1 MONTH THEN total_amount END),0) AS `month`,
        COALESCE(SUM(CASE WHEN status='delivered' 
            THEN total_amount END),0) AS `alltime`
        FROM `food_orders`"));

      $result = [];
      foreach($room as $k => $v){
        $result[$k] = number_format((float)$v + (float)$food[$k], 0, ',', '.');
      }

      $food_fmt = [];
      foreach($food as $k => $v){
        $food_fmt[$k] = number_format((float)$v, 0, ',', '.');
      }
      $result['food'] = $food_fmt;

      echo json_encode($result);
    }
?>