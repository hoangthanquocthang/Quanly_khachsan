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
    <title>DawnChill Admin - Lượt đặt phòng mới</title>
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

    .btn-assign {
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

    .btn-assign:hover {
        background: #157347;
    }

    .btn-cancel {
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

    .btn-cancel:hover {
        background: #bb2d3b;
    }

    .btn-extend {
        padding: 6px 12px;
        background: #B88B4A;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
        margin-right: 4px;
        transition: background .2s;
    }

    .btn-extend:hover {
        background: #9A723A;
    }

    .btn-checkout {
        padding: 6px 12px;
        background: #6c757d;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
        transition: background .2s;
    }

    .btn-checkout:hover {
        background: #5c636a;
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

    .modal-group select,
    .modal-group input[type="date"],
    .modal-group input[type="text"] {
        width: 100%;
        padding: 9px 11px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }

    .modal-group select:focus,
    .modal-group input:focus {
        border-color: #B88B4A;
    }

    .modal-note {
        background: #fff8e1;
        border-left: 3px solid #f59e0b;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        color: #78350f;
        margin-top: 4px;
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

    .btn-danger {
        padding: 8px 16px;
        background: #dc3545;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
    }

    .btn-danger:hover {
        background: #bb2d3b;
    }
    </style>
</head>

<body>

    <?php require('inc/header.php'); ?>

    <div id="main-content">
        <div class="row">
            <div class="col-lg-10">
                <h3>LƯỢT ĐẶT PHÒNG MỚI</h3>

                <div class="card">
                    <div class="card-body">

                        <div class="text-end">
                            <input type="text" oninput="get_bookings(this.value)" class="form-control"
                                placeholder="Type to search...">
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
                                        <th>Giá phòng</th>
                                        <th>Ngày đặt</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody id="table-data"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <h3 style="margin-top:30px;">DANH SÁCH PHÒNG ĐANG ĐƯỢC SỬ DỤNG</h3>
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Người dùng</th>
                                        <th>Loại phòng</th>
                                        <th>Số phòng</th>
                                        <th>Ngày sử dụng</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody id="active-rooms-data"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal chỉnh ngày -->
    <div class="modal-overlay" id="extend-room">
        <div class="modal-box">
            <div class="modal-head">
                <h5>Chỉnh ngày</h5>
                <button class="modal-close" onclick="closeExtendModal()">×</button>
            </div>
            <form id="extend_room_form">
                <div class="modal-body">
                    <p style="font-size:12px;color:#6c757d;margin-top:0;">
                        Nếu ngày trả phòng mới muộn hơn ngày cũ, hệ thống sẽ tự tạo khoản
                        <b>phụ thu gia hạn (chưa thanh toán)</b> tương ứng số đêm thêm.
                    </p>
                    <div class="modal-group">
                        <label>Ngày nhận phòng mới</label>
                        <input type="date" name="new_checkin" required>
                    </div>
                    <div class="modal-group">
                        <label>Ngày trả phòng mới</label>
                        <input type="date" name="new_checkout" required>
                    </div>
                    <input type="hidden" name="booking_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeExtendModal()">Hủy</button>
                    <button type="submit" class="btn-primary">Lưu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal trả phòng -->
    <div class="modal-overlay" id="checkout-room">
        <div class="modal-box">
            <div class="modal-head">
                <h5>Xác nhận trả phòng</h5>
                <button class="modal-close" onclick="closeCheckoutModal()">×</button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc muốn xác nhận trả phòng này?</p>
                <input type="hidden" id="checkout_booking_id">
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeCheckoutModal()">Hủy</button>
                <button class="btn-danger" onclick="confirm_checkout()">Trả phòng</button>
            </div>
        </div>
    </div>
    <?php require('inc/scripts.php'); ?>
    <script src="scripts/new_bookings.js?v=<?php echo time(); ?>"></script>

    <script>
    function openModal() {
        document.getElementById('assign-room').classList.add('show');
    }

    function closeModal() {
        document.getElementById('assign-room').classList.remove('show');
    }

    function closeExtendModal() {
        document.getElementById('extend-room').classList.remove('show');
    }

    function closeCheckoutModal() {
        document.getElementById('checkout-room').classList.remove('show');
    }

    function open_extend(booking_id, cur_checkin, cur_checkout) {
        document.getElementById('extend_room_form').elements['booking_id'].value = booking_id;
        document.getElementById('extend_room_form').elements['new_checkin'].value = cur_checkin || '';
        document.getElementById('extend_room_form').elements['new_checkout'].value = cur_checkout || '';
        document.getElementById('extend-room').classList.add('show');
    }

    function open_checkout(booking_id) {
        document.getElementById('checkout_booking_id').value = booking_id;
        document.getElementById('checkout-room').classList.add('show');
    }
    </script>

</body>

</html>