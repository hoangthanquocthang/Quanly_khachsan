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
    <title>DawnChill Admin - Yêu cầu hoàn tiền</title>
    <?php require('inc/links.php'); ?>

    <style>
    body {
        background-color: #f8f9fa;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    #main-content {
        padding: 24px;
    }

    .row {
        display: flex;
    }

    .col-lg-10 {
        width: 83.3333%;
        margin-left: 0;
        padding: 24px;
        overflow: hidden;
    }

    h3 {
        margin-bottom: 16px;
    }

    .card {
        background: #fff;
        border-radius: 8px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 20px;
    }

    .text-end {
        text-align: right;
        margin-bottom: 16px;
    }

    .form-control {
        padding: 8px 10px;
        width: 25%;
        margin-left: auto;
        display: block;
        border: 1px solid #ccc;
        border-radius: 4px;
        outline: none;
    }

    .form-control:focus {
        border-color: #B88B4A;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1200px;
    }

    th,
    td {
        padding: 10px;
        border: 1px solid #dee2e6;
        text-align: center;
    }

    thead tr {
        background-color: #343a40;
        color: #fff;
    }

    tbody tr:hover {
        background-color: #f1f1f1;
    }
    </style>
</head>

<body>

    <?php require('inc/header.php'); ?>

    <div id="main-content">
        <div class="row">
            <div class="col-lg-10">
                <h3>Hoàn tiền</h3>

                <div class="card">
                    <div class="card-body">

                        <div style="display:flex;gap:8px;margin-bottom:20px;border-bottom:2px solid #dee2e6;">
                            <button class="tab-btn active" onclick="switchTab('pending',this)"
                                style="padding:8px 20px;border:none;background:none;cursor:pointer;font-size:14px;font-weight:600;color:#B88B4A;border-bottom:3px solid #B88B4A;margin-bottom:-2px;">
                                Chờ duyệt <span id="pending-count"
                                    style="background:#dc3545;color:#fff;border-radius:10px;padding:1px 7px;font-size:11px;margin-left:5px;">0</span>
                            </button>
                            <button class="tab-btn" onclick="switchTab('approved',this)"
                                style="padding:8px 20px;border:none;background:none;cursor:pointer;font-size:14px;font-weight:600;color:#6c757d;border-bottom:3px solid transparent;margin-bottom:-2px;">Đã
                                duyệt</button>
                            <button class="tab-btn" onclick="switchTab('rejected',this)"
                                style="padding:8px 20px;border:none;background:none;cursor:pointer;font-size:14px;font-weight:600;color:#6c757d;border-bottom:3px solid transparent;margin-bottom:-2px;">Đã
                                từ chối</button>
                            <button class="tab-btn" onclick="switchTab('all',this)"
                                style="padding:8px 20px;border:none;background:none;cursor:pointer;font-size:14px;font-weight:600;color:#6c757d;border-bottom:3px solid transparent;margin-bottom:-2px;">Tất
                                cả</button>
                        </div>

                        <div class="text-end">
                            <input type="text" oninput="get_bookings(this.value)" class="form-control"
                                placeholder="Tìm mã đơn, tên, SĐT...">
                        </div>

                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Người dùng</th>
                                        <th>Loại phòng</th>
                                        <th>Số phòng</th>
                                        <th>Ngày nhận → Trả</th>
                                        <th>Ngày đặt</th>
                                        <th>Số tiền hoàn</th>
                                        <th>TT Ngân hàng</th>
                                        <th>Trạng thái</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody id="table-data"></tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div id="rejectModal"
        style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
        <div
            style="background:#fff;border-radius:10px;width:420px;max-width:95%;box-shadow:0 10px 40px rgba(0,0,0,.2);overflow:hidden;">
            <div
                style="background:#343a40;color:#fff;padding:16px 20px;display:flex;justify-content:space-between;align-items:center;">
                <h5 style="margin:0;">Từ chối hoàn tiền</h5>
                <button onclick="closeRejectModal()"
                    style="background:none;border:none;color:#fff;font-size:22px;cursor:pointer;">×</button>
            </div>
            <div style="padding:20px;">
                <label style="font-weight:600;font-size:13px;">Lý do từ chối (tuỳ chọn)</label>
                <textarea id="reject_note" rows="3" placeholder="Nhập lý do..."
                    style="width:100%;padding:9px;border:1px solid #ccc;border-radius:6px;font-size:13px;margin-top:6px;box-sizing:border-box;resize:none;"></textarea>
                <input type="hidden" id="reject_booking_id">
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid #eee;">
                <button onclick="closeRejectModal()"
                    style="padding:8px 16px;background:#6c757d;color:#fff;border:none;border-radius:6px;cursor:pointer;">Huỷ</button>
                <button onclick="confirmReject()"
                    style="padding:8px 16px;background:#dc3545;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:700;">Xác
                    nhận từ chối</button>
            </div>
        </div>
    </div>

    <?php require('inc/scripts.php'); ?>
    <script src="scripts/refund_bookings.js"></script>

</body>

</html>