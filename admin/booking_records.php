<?php
  require('inc/essentials.php');
  require('inc/db_config.php');
  adminLogin();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DawnChill Admin - Thống kê đặt phòng</title>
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
        color: #1869b9;
    }

    .card {
        background: #fff;
        border-radius: 8px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
    }

    .card-body {
        padding: 20px;
    }

    /* Tabs */
    .tab-bar {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 0;
    }

    .tab-btn {
        padding: 8px 20px;
        border: none;
        background: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: #6c757d;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        transition: color .2s, border-color .2s;
    }

    .tab-btn.active {
        color: #B88B4A;
        border-bottom-color: #B88B4A;
    }

    .tab-btn .badge-count {
        display: inline-block;
        background: #dc3545;
        color: #fff;
        border-radius: 10px;
        padding: 1px 7px;
        font-size: 11px;
        margin-left: 5px;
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
        min-width: 1100px;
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

    .badge-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-status.booked {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-status.cancelled {
        background: #fee2e2;
        color: #dc2626;
    }

    .badge-status.checked_in {
        background: #dbeafe;
        color: #9A723A;
    }

    .badge-status.checked_out {
        background: #f3f4f6;
        color: #374151;
    }

    .btn-download {
        padding: 6px 14px;
        background: #fff;
        color: #343a40;
        border: 1px solid #ccc;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: background .2s;
    }

    .btn-download:hover {
        background: #f1f1f1;
    }

    .pagination {
        display: flex;
        list-style: none;
        padding-left: 0;
        margin-top: 16px;
        gap: 5px;
    }

    .pagination li {
        display: inline-block;
    }

    .pagination li a {
        display: block;
        padding: 6px 12px;
        border: 1px solid #ccc;
        text-decoration: none;
        color: #B88B4A;
        border-radius: 4px;
    }

    .pagination li a:hover {
        background-color: #B88B4A;
        color: #fff;
    }
    </style>
</head>

<body>
    <?php require('inc/header.php'); ?>

    <div id="main-content">
        <div class="row">
            <div class="col-lg-10">
                <h3> THỐNG KÊ ĐẶT PHÒNG</h3>

                <div class="card">
                    <div class="card-body">

                        <div class="tab-bar">
                            <button class="tab-btn active" onclick="switchTab('all', this)">Tất cả</button>
                            <button class="tab-btn" onclick="switchTab('booked', this)">
                                Đã đặt <span class="badge-count" id="booked-count">0</span>
                            </button>
                            <button class="tab-btn" onclick="switchTab('checked_in', this)">Đang ở</button>
                            <button class="tab-btn" onclick="switchTab('checked_out', this)">Đã trả phòng</button>
                            <button class="tab-btn" onclick="switchTab('cancelled', this)">Đã huỷ</button>
                        </div>

                        <div class="text-end">
                            <input type="text" id="search_input" oninput="get_bookings(this.value)" class="form-control"
                                placeholder="Tìm mã đơn, tên, SĐT...">
                        </div>

                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Thông tin khách</th>
                                        <th>Loại phòng</th>
                                        <th>Số phòng</th>
                                        <th>Giá cọc</th>
                                        <th>Tổng tiền</th>
                                        <th>Ngày đặt phòng</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="table-data">
                                    <tr>
                                        <td colspan="6">Đang tải...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <nav>
                            <ul class="pagination" id="table-pagination"></ul>
                        </nav>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php require('inc/scripts.php'); ?>
    <script src="scripts/booking_records.js"></script>
    <script>
    // Tab switching support
    let currentTab = 'all';

    function switchTab(tab, el) {
        currentTab = tab;
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        el.classList.add('active');
        get_bookings(document.getElementById('search_input').value);
    }
    </script>

</body>

</html>