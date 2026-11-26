<div class="topbar">
    <span></span>
    <a href="logout.php" class="btn-logout">Đăng xuất</a>
</div>

<div id="dashboard-menu">
    <div class="menu-container">
        <div style="padding:22px 20px 16px;border-bottom:1px solid var(--border-soft);">
            <div style="font-size:28px;font-weight:800;color:var(--gold);letter-spacing:-1px;line-height:1;">DawnChill
            </div>
            <div
                style="font-size:10.5px;color:var(--text-3);font-weight:600;text-transform:uppercase;letter-spacing:.8px;margin-top:5px;">
                Trang Quản Lý</div>
        </div>

        <button class="menu-toggle" onclick="toggleMenu()">☰</button>

        <div class="menu-content" id="adminDropdown">
            <ul class="menu-list">
                <li><a href="dashboard.php">Bảng theo dõi</a></li>

                <li>
                    <button class="collapse-btn" onclick="toggleCollapse('bookingLinks')">
                        <span>Bookings</span>
                        <span>▼</span>
                    </button>

                    <div class="collapse show" id="bookingLinks">
                        <ul class="sub-menu">
                            <li><a href="new_bookings.php">Lượt đặt phòng mới</a></li>
                            <li><a href="change_requests.php">Yêu cầu thay đổi</a></li>
                            <li><a href="refund_bookings.php">Yêu cầu hoàn tiền</a></li>
                            <li><a href="booking_records.php">Thống kê đặt phòng</a></li>
                        </ul>
                    </div>
                </li>

                <li><a href="users.php">Người dùng</a></li>
                <li><a href="loyalty.php">Hạng thành viên</a></li>
                <li><a href="user_queries.php">Tin nhắn</a></li>
                <li><a href="rate_review.php">Đánh giá</a></li>
                <li><a href="rooms.php">Danh sách phòng</a></li>
                <li><a href="features_facilities.php">Không Gian và Tiện Nghi</a></li>
                <li><a href="carousel.php">Trình chiếu</a></li>
                <li><a href="inventory.php">Vật dụng</a></li>
                <li><a href="food.php">Ẩm thực</a></li>

                <li>
                    <button class="collapse-btn" onclick="toggleCollapse('staffLinks')">
                        <span>Nhân Viên</span>
                        <span>▼</span>
                    </button>
                    <div class="collapse show" id="staffLinks">
                        <ul class="sub-menu">
                            <li><a href="../nhanvien/dangnhap.php" target="_blank">Cổng đăng nhập NV</a></li>
                            <li><a href="staff.php">Quản lý tài khoản NV</a></li>
                        </ul>
                    </div>
                </li>

                <li><a href="settings.php">Cài đặt trang</a></li>
            </ul>
        </div>
    </div>
</div>

<script>
function toggleCollapse(id) {
    let el = document.getElementById(id);
    el.classList.toggle("show");
}

function toggleMenu() {
    let el = document.getElementById("adminDropdown");
    el.classList.toggle("show");
}

function adjustLayout() {
    var mc = document.getElementById('main-content');
    if (!mc) return;
    if (window.innerWidth <= 991) {
        mc.style.marginLeft = '0';
        mc.style.width = '100%';
        mc.style.marginTop = '68px';
        return;
    }
    mc.style.marginLeft = '240px';
    mc.style.width = 'calc(100% - 240px)';
    mc.style.marginTop = '60px';
}

// Highlight active link
(function() {
    var path = window.location.pathname.split('/').pop();
    var links = document.querySelectorAll('#dashboard-menu .menu-list a');
    links.forEach(function(a) {
        if (a.getAttribute('href') === path) {
            a.classList.add('active-link');
        }
    });
})();

document.addEventListener('DOMContentLoaded', adjustLayout);
window.addEventListener('resize', adjustLayout);
</script>