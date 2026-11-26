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
    <title>DawnChill Admin - Yêu cầu thay đổi đặt phòng</title>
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

    .badge-type {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
        color: #fff;
    }

    .badge-type.date_change {
        background: #7c3aed;
    }

    .badge-type.early_checkout {
        background: #B88B4A;
    }

    .badge-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-status.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-status.approved {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-status.rejected {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-approve {
        padding: 6px 12px;
        background: #198754;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
        margin-right: 4px;
        transition: background .2s;
    }

    .btn-approve:hover {
        background: #157347;
    }

    .btn-reject {
        padding: 6px 12px;
        background: #dc3545;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
        transition: background .2s;
    }

    .btn-reject:hover {
        background: #bb2d3b;
    }

    /* Modal */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-box {
        background: #fff;
        border-radius: 10px;
        width: 420px;
        max-width: 95%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .2);
        overflow: hidden;
    }

    .modal-head {
        background: #343a40;
        color: #fff;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-head h5 {
        margin: 0;
        font-size: 17px;
    }

    .modal-close {
        background: none;
        border: none;
        color: #fff;
        font-size: 22px;
        cursor: pointer;
        line-height: 1;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-group {
        margin-bottom: 14px;
    }

    .modal-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 13px;
    }

    .modal-group textarea,
    .modal-group input {
        width: 100%;
        padding: 9px 11px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }

    .modal-group textarea:focus,
    .modal-group input:focus {
        border-color: #B88B4A;
    }

    .modal-group textarea {
        resize: none;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 14px 20px;
        border-top: 1px solid #eee;
    }

    .btn-secondary {
        padding: 8px 16px;
        background: #6c757d;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-primary {
        padding: 8px 16px;
        background: #B88B4A;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
    }

    .btn-primary:hover {
        background: #9A723A;
    }
    </style>
</head>

<body>
    <?php require('inc/header.php'); ?>

    <div id="main-content">
        <div class="row">
            <div class="col-lg-10">
                <h3>YÊU CẦU THAY ĐỔI ĐẶT PHÒNG</h3>

                <div class="card">
                    <div class="card-body">

                        <div class="tab-bar">
                            <button class="tab-btn active" onclick="switchTab('pending', this)">
                                Chờ duyệt <span class="badge-count" id="pending-count">0</span>
                            </button>
                            <button class="tab-btn" onclick="switchTab('approved', this)">Đã duyệt</button>
                            <button class="tab-btn" onclick="switchTab('rejected', this)">Đã từ chối</button>
                            <button class="tab-btn" onclick="switchTab('all', this)">Tất cả</button>
                        </div>

                        <div class="text-end">
                            <input type="text" id="search-input" oninput="loadRequests()" class="form-control"
                                placeholder="Tìm mã đơn, tên, SĐT...">
                        </div>

                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Loại yêu cầu</th>
                                        <th>Thông tin khách</th>
                                        <th>Loại phòng</th>
                                        <th>Số phòng</th>
                                        <th>Ngày gốc</th>
                                        <th>Ngày yêu cầu</th>
                                        <th>Tổng tiền mới</th>
                                        <th>Ngày gửi</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="table-data">
                                    <tr>
                                        <td colspan="10">Đang tải...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal từ chối -->
    <div class="modal-overlay" id="rejectModal">
        <div class="modal-box">
            <div class="modal-head">
                <h5>Từ chối yêu cầu</h5>
                <button class="modal-close" onclick="closeRejectModal()">×</button>
            </div>
            <div class="modal-body">
                <div class="modal-group">
                    <label>Lý do từ chối (tuỳ chọn)</label>
                    <textarea id="reject_note" rows="3" placeholder="Nhập lý do để thông báo cho khách..."></textarea>
                </div>
                <input type="hidden" id="reject_request_id">
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeRejectModal()">Huỷ</button>
                <button class="btn-primary" style="background:#dc3545;" onclick="confirmReject()">Xác nhận từ
                    chối</button>
            </div>
        </div>
    </div>

    <?php require('inc/scripts.php'); ?>
    <script src="scripts/change_requests.js"></script>
</body>

</html>