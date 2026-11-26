<?php
require('inc/db_config.php');
ob_start();
require('inc/essentials.php');
adminLogin();
ob_end_clean();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DawnChill Admin - Quản lý Ẩm thực</title>
    <?php require('inc/links.php'); ?>
    <style>
        .food-wrap {
            padding: 30px 25px;
        }

        .section-card {
            background: #fff;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
            margin-bottom: 28px;
        }

        .section-card h5 {
            font-weight: 700;
            margin: 0 0 18px;
            font-size: 17px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #2d6a4f;
        }

        .full {
            grid-column: span 2;
        }

        #food-img-preview {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eee;
            display: none;
            margin-top: 5px;
        }

        .btn-save {
            background: #2d6a4f;
            color: #fff;
            border: none;
            padding: 9px 22px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-reset {
            background: #6c757d;
            color: #fff;
            border: none;
            padding: 9px 16px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
            margin-left: 8px;
        }

        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .search-bar input {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            flex: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        th {
            background: #f8f9fa;
            font-weight: 700;
            color: #333;
        }
    </style>
</head>

<body>
    <?php require('inc/header.php'); ?>
    <div id="main-content">
        <?php require('inc/scripts.php'); ?>
        <div class="food-wrap">
            <h4 style="font-weight:700;margin:0 0 22px;">Quản lý Ẩm thực</h4>

            <!-- Form thêm/sửa món -->
            <div class="section-card">
                <h5>Thêm / Sửa món ăn</h5>
                <form id="food-form" enctype="multipart/form-data">
                    <input type="hidden" name="item_id" value="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tên món *</label>
                            <input name="name" type="text" placeholder="VD: Phở bò" required>
                        </div>
                        <div class="form-group">
                            <label>Giá (VND) *</label>
                            <input name="price" type="number" min="0" placeholder="65000" required>
                        </div>
                        <div class="form-group">
                            <label>Danh mục</label>
                            <input name="category" type="text" placeholder="VD: Món chính, Đồ uống...">
                        </div>
                        <div class="form-group">
                            <label>Ảnh món ăn</label>
                            <input name="image" id="food-img-input" type="file" accept=".jpg,.jpeg,.png,.webp">
                            <img id="food-img-preview" src="" alt="preview">
                        </div>
                        <div class="form-group full">
                            <label>Mô tả</label>
                            <textarea name="description" rows="2" placeholder="Mô tả ngắn về món ăn..."></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn-save">Lưu món ăn</button>
                    <button type="button" class="btn-reset" onclick="foodForm.reset();foodForm.elements['item_id'].value='';document.getElementById('food-img-preview').style.display='none';">Làm mới</button>
                </form>
            </div>

            <!-- Danh sách món ăn -->
            <div class="section-card">
                <h5>Danh sách món ăn</h5>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ảnh</th>
                            <th>Tên / Danh mục</th>
                            <th>Mô tả</th>
                            <th>Giá</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="food-data">
                        <tr>
                            <td colspan="7" style="text-align:center;color:#aaa;">Đang tải...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Đơn đặt món -->
            <div class="section-card">
                <h5>Đơn đặt món</h5>
                <div class="search-bar">
                    <input type="text" id="order-search" placeholder="Tìm theo tên, SĐT, phòng..." oninput="get_food_orders(this.value)">
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Khách</th>
                            <th>Phòng</th>
                            <th>Món đã đặt</th>
                            <th>Tổng / Ghi chú</th>
                            <th>Trạng thái</th>
                            <th>Cập nhật</th>
                        </tr>
                    </thead>
                    <tbody id="orders-data">
                        <tr>
                            <td colspan="7" style="text-align:center;color:#aaa;">Đang tải...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="scripts/food.js"></script>
</body>

</html>