<?php
  require('inc/essentials.php');
  require('inc/db_config.php');
  adminLogin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DawnChill Admin - Tổng quan</title>
    <?php require('inc/links.php'); ?>

    <!-- Dashboard styles moved to admin/css/common.css -->
    <style>
      #main-content a { text-decoration: none; }
      #global_period { width: auto !important; min-width: 170px; }
    </style>

</head>

<body>

    <?php 
  require('inc/header.php'); 
  
  $is_shutdown = mysqli_fetch_assoc(mysqli_query($con,"SELECT `shutdown` FROM `settings`"));

  $current_bookings = mysqli_fetch_assoc(mysqli_query($con,"SELECT 
    COUNT(CASE WHEN booking_status='booked' AND arrival=0 THEN 1 END) AS `new_bookings`,
    COUNT(CASE WHEN booking_status='cancelled' AND refund=0 THEN 1 END) AS `refund_bookings`
    FROM `booking_order`"));

  $unread_queries = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(sr_no) AS `count`
    FROM `user_queries` WHERE `seen`=0")) ?: ['count' => 0];

  $unread_reviews = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(sr_no) AS `count`
    FROM `rating_review` WHERE `seen`=0"));
  
  $current_users = mysqli_fetch_assoc(mysqli_query($con,"SELECT 
    COUNT(id) AS `total`,
    COUNT(CASE WHEN `status`=1 THEN 1 END) AS `active`,
    COUNT(CASE WHEN `status`=0 THEN 1 END) AS `inactive`,
    COUNT(CASE WHEN `is_verified`=0 THEN 1 END) AS `unverified`
    FROM `user_cred`"));  
?>

    <div id="main-content" style="padding-left: 30px;">
        <div class=" row">
            <div class="col-10">

                <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:1.5rem;">
                    <h3 style="margin:0;">TỔNG QUAN</h3>
                    <select id="global_period" onchange="refresh_all(this.value)" style="width:auto; min-width:170px;">
                        <option value="1">Hôm nay</option>
                        <option value="2">Hôm qua</option>
                        <option value="3">7 ngày</option>
                        <option value="4">1 tháng</option>
                        <option value="5">All time</option>
                    </select>
                    <?php if($is_shutdown['shutdown']){ echo "<div class='badge'>Shutdown Mode is Active!</div>"; } ?>
                </div>

                <div class="row mb-4">
                    <div class="col-3">
                        <a href="new_bookings.php">
                            <div class="card dash-card dash-success">
                                <h6>Lượt đặt phòng mới</h6>
                                <h1><?php echo $current_bookings['new_bookings'] ?></h1>
                            </div>
                        </a>
                    </div>

                    <div class="col-3">
                        <a href="refund_bookings.php">
                            <div class="card dash-card dash-warning">
                                <h6>Lượt hoàn tiền</h6>
                                <h1><?php echo $current_bookings['refund_bookings'] ?></h1>
                            </div>
                        </a>
                    </div>

                    <div class="col-3">
                        <a href="user_queries.php">
                            <div class="card dash-card dash-info">
                                <h6>Số tin nhắn</h6>
                                <h1><?php echo $unread_queries['count'] ?></h1>
                            </div>
                        </a>
                    </div>

                    <div class="col-3">
                        <a href="rate_review.php">
                            <div class="card dash-card dash-info">
                                <h6>Lượt đánh giá</h6>
                                <h1><?php echo $unread_reviews['count'] ?></h1>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <h5>Thống kê đặt phòng</h5>
                </div>

                <div class="row mb-3">
                    <div class="col-3">
                        <div class="card dash-card dash-primary">
                            <h6>Tổng đặt phòng</h6>
                            <h1 id="total_bookings">0</h1>
                            <h4 id="total_amt">0 VND</h4>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="card dash-card dash-success">
                            <h6>Đang hoạt động</h6>
                            <h1 id="active_bookings">0</h1>
                            <h4 id="active_amt">0 VND</h4>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="card dash-card dash-danger">
                            <h6>Đã hủy</h6>
                            <h1 id="cancelled_bookings">0</h1>
                            <h4 id="cancelled_amt">0 VND</h4>
                        </div>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <h5>Thống kê người dùng</h5>
                </div>

                <div class="row mb-3">
                    <div class="col-3">
                        <div class="card dash-card dash-success">
                            <h6>Đăng ký mới</h6>
                            <h1 id="total_new_reg">0</h1>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="card dash-card dash-primary">
                            <h6>Tin nhắn</h6>
                            <h1 id="total_queries">0</h1>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="card dash-card dash-primary">
                            <h6>Đánh giá</h6>
                            <h1 id="total_reviews">0</h1>
                        </div>
                    </div>
                </div>

                <h5>Người dùng</h5>

                <div class="row mb-3">
                    <div class="col-3">
                        <div class="card dash-card dash-info">
                            <h6>Tổng</h6>
                            <h1><?php echo $current_users['total'] ?></h1>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="card dash-card dash-success">
                            <h6>Hoạt động</h6>
                            <h1><?php echo $current_users['active'] ?></h1>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="card dash-card dash-warning">
                            <h6>Không hoạt động</h6>
                            <h1><?php echo $current_users['inactive'] ?></h1>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="card dash-card dash-danger">
                            <h6>Chưa xác minh</h6>
                            <h1><?php echo $current_users['unverified'] ?></h1>
                        </div>
                    </div>
                </div>
                <h5 class="mt-4">Doanh Thu</h5>
                <div class="row mb-3">
                    <div class="col-2">
                        <div class="card dash-card dash-success">
                            <h6>Hôm nay</h6>
                            <h4 id="rev_today">...</h4>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="card dash-card dash-info">
                            <h6>Hôm qua</h6>
                            <h4 id="rev_yesterday">...</h4>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="card dash-card dash-primary">
                            <h6>7 ngày</h6>
                            <h4 id="rev_week">...</h4>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="card dash-card dash-warning">
                            <h6>30 ngày</h6>
                            <h4 id="rev_month">...</h4>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="card dash-card dash-danger">
                            <h6>All time</h6>
                            <h4 id="rev_alltime">...</h4>
                        </div>
                    </div>
                </div>

                <h6 class="mt-2" style="color:#888;">Trong đó, doanh thu ẩm thực</h6>
                <div class="row mb-3">
                    <div class="col-2">
                        <div class="card dash-card dash-success">
                            <h6>Hôm nay</h6>
                            <h4 id="rev_food_today">...</h4>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="card dash-card dash-info">
                            <h6>Hôm qua</h6>
                            <h4 id="rev_food_yesterday">...</h4>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="card dash-card dash-primary">
                            <h6>7 ngày</h6>
                            <h4 id="rev_food_week">...</h4>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="card dash-card dash-warning">
                            <h6>30 ngày</h6>
                            <h4 id="rev_food_month">...</h4>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="card dash-card dash-danger">
                            <h6>All time</h6>
                            <h4 id="rev_food_alltime">...</h4>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php require('inc/scripts.php'); ?>
    <script src="scripts/dashboard.js"></script>

</body>

</html>