<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Be Vietnam Pro', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #faf8f4;
}

/* ===== NAV BAR: cuộn bình thường ===== */
#nav-bar {
    background: #fdf6e9;
    box-shadow: 0 2px 10px rgba(184,139,74,0.08);
    border-bottom: 1px solid rgba(184,139,74,0.2);
}

/* ===== STICKY WRAPPER: bọc info bar navy ===== */
#sticky-header {
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* ===== INFO BAR warm gold: sticky ===== */
#top-info-bar {
    background: linear-gradient(90deg, #8A642C 0%, #A67B3B 55%, #8A642C 100%);
    border-bottom: 1px solid rgba(255,248,230,0.35);
    color: #fff;
    width: 100%;
}
.top-info-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    height: 44px;
}
.top-hotel-info {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-shrink: 0;
}
.top-hotel-name {
    font-size: 14px;
    font-weight: 700;
    color: #fff;
}
.top-hotel-address {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
    color: rgba(255,255,255,0.9);
}
.top-hotel-address svg { flex-shrink: 0; }
.top-divider-v {
    width: 1px;
    height: 18px;
    background: rgba(255,255,255,0.25);
}
.top-clock-icon { opacity: 0.75; }
.top-right-group {
    display: flex;
    align-items: center;
    gap: 14px;
}
.top-clock {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    letter-spacing: 0.5px;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

/* Widget lịch trên nền navy — chữ trắng */
.top-bar-date-widget {
    margin-left: 0;
    margin-right: 0;
}
.top-bar-date-widget .nav-double-panel {
    border-color: rgba(255,255,255,0.45) !important;
    background: rgba(255,255,255,0.07) !important;
}
.top-bar-date-widget .ndc-day,
.top-bar-date-widget .ndc-month,
.top-bar-date-widget .ndc-weekday {
    color: #fff !important;
}
.top-bar-date-widget .ndc-divider {
    background: rgba(255,255,255,0.35) !important;
}
.top-bar-date-widget .nav-date-card + .nav-date-card {
    border-left-color: rgba(255,255,255,0.35) !important;
}
.top-bar-guests-btn {
    border-color: rgba(255,255,255,0.45) !important;
    color: #fff !important;
    background: rgba(255,255,255,0.07) !important;
}
.top-bar-guests-btn:hover {
    background: rgba(255,255,255,0.18) !important;
}


.nav-container {
    width: 100%;
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 13px;
}

.nav-brand {
    text-decoration: none;
    font-size: 32px;
    font-weight: 700;
    color: #111;
    z-index: 10;
    letter-spacing: -0.5px;
    flex: none;
}

.nav-menu {
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: space-evenly;
    flex: 1;
    margin: 0 20px;
    padding: 0;
}

.nav-menu li {
    list-style: none;
}

.nav-menu a {
    text-decoration: none;
    color: #555;
    font-size: 18px;
    font-weight: 500;
    transition: 0.3s;
}

.nav-menu a:hover {
    color: #111;
}


/* ===== NAV DATE WIDGET ===== */
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;600&display=swap');

.nav-date-widget {
    display: flex;
    align-items: center;
    margin-left: 28px;
    margin-right: 0;
    flex-shrink: 0;
}
.nav-double-panel {
    display: flex;
    align-items: stretch;
    border: 2px solid #B88B4A;
    border-radius: 7px;
    background: #fff;
    overflow: hidden;
    height: 34px;
    cursor: pointer;
    transition: box-shadow 0.2s;
    user-select: none;
}
.nav-double-panel:hover {
    box-shadow: 0 2px 8px rgba(26,45,77,0.2);
}
.nav-date-card {
    display: flex;
    align-items: center;
    width: 68px;
    position: relative;
}
.nav-date-card + .nav-date-card {
    border-left: 1.5px solid #B88B4A;
}
.ndc-day {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 24px;
    color: #7a5c2e;
    line-height: 1;
    padding: 0 5px 0 7px;
    flex-shrink: 0;
    letter-spacing: -0.5px;
}
.ndc-divider {
    width: 1px;
    background: #1a1208;
    height: 100%;
    align-self: stretch;
    flex-shrink: 0;
}
.ndc-right {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 0 5px;
    gap: 1px;
}
.ndc-month {
    font-family: 'Barlow', sans-serif;
    font-size: 9px;
    font-weight: 600;
    color: #7a5c2e;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    line-height: 1;
}
.ndc-weekday {
    font-family: 'Barlow', sans-serif;
    font-size: 8px;
    font-weight: 400;
    color: #7a5c2e;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    line-height: 1;
}
.nav-guests-btn {
    display: flex;
    align-items: center;
    height: 34px;
    margin-left: 8px;
    padding: 0 14px;
    border: 2px solid #B88B4A;
    border-radius: 7px;
    background: #fff;
    color: #7a5c2e;
    font-family: 'Barlow', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: box-shadow 0.2s, background 0.2s;
    user-select: none;
    text-decoration: none;
}
.nav-guests-btn:hover {
    box-shadow: 0 2px 8px rgba(26,45,77,0.2);
    background: #fdf6e9;
}
.nav-date-arrow { display: none; }
.nav-date-hidden {
    position: absolute;
    opacity: 0;
    pointer-events: none;
    width: 0; height: 0;
}

/* ===== CUSTOM CALENDAR DROPDOWN ===== */
.nav-cal-dropdown {
    display: none;
    position: fixed;
    z-index: 99999;
    background: #fff;
    border: 1.5px solid #B88B4A;
    border-radius: 10px;
    box-shadow: 0 8px 28px rgba(26,45,77,0.18);
    padding: 12px;
    width: 240px;
    font-family: 'Barlow', 'Segoe UI', sans-serif;
    user-select: none;
}
.nav-cal-dropdown.open { display: block; }
.nav-cal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
}
.nav-cal-title {
    font-size: 13px;
    font-weight: 600;
    color: #7a5c2e;
    letter-spacing: 0.5px;
}
.nav-cal-nav {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
    color: #7a5c2e;
    padding: 2px 6px;
    border-radius: 4px;
    line-height: 1;
}
.nav-cal-nav:hover { background: #fdf6e9; }
.nav-cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
}
.nav-cal-dow {
    text-align: center;
    font-size: 10px;
    font-weight: 600;
    color: #a08060;
    padding: 3px 0;
    letter-spacing: 0.5px;
}
.nav-cal-day {
    text-align: center;
    font-size: 12px;
    color: #7a5c2e;
    padding: 5px 2px;
    border-radius: 5px;
    cursor: pointer;
}
.nav-cal-day:hover:not(.disabled):not(.other-month) { background: #fdf6e9; }
.nav-cal-day.today { font-weight: 700; color: #B88B4A; }
.nav-cal-day.selected { background: #B88B4A; color: #fff; border-radius: 5px; }
.nav-cal-day.disabled { color: #ccc; cursor: default; }
.nav-cal-day.other-month { color: #ccc; cursor: default; }

.nav-right {
    display: flex;
    align-items: center;
    gap: 12px;
    z-index: 10;
    flex: none;
}

.btn-custom {
    padding: 10px 22px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    border: 1px solid transparent;
    background: transparent;
}

.btn-outline {
    color: #B88B4A;
    border-color: #B88B4A;
}

.btn-outline:hover {
    background: #B88B4A;
    color: #fff;
}

.btn-primary-custom {
    background: #B88B4A;
    color: #fff;
}

.btn-primary-custom:hover {
    background: #7a5c2e;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(184,139,74,0.35);
}

.btn-text {
    background: none;
    border: none;
    color: #B88B4A;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    padding: 0;
    text-decoration: none;
    transition: 0.2s;
    font-family: inherit;
}

.btn-text:hover {
    color: #7a5c2e;
    text-decoration: underline;
}

.user-dropdown {
    position: relative;
}

.user-dropdown-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    color: #212529;
    padding: 6px 12px;
    transition: 0.3s;
}

.user-dropdown-btn:hover {
    background: #faf8f4;
}

.user-dropdown-btn img {
    width: 26px !important;
    height: 26px !important;
    border-radius: 50%;
    object-fit: cover;
}

.user-dropdown-menu {
    display: none;
    position: fixed;
    top: 120px;
    right: 16px;
    background: #fff;
    min-width: 200px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #eee;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    z-index: 99999;
}

.user-dropdown-menu.show {
    display: block;
}

.user-dropdown-menu a {
    display: block;
    padding: 12px 16px;
    text-decoration: none;
    color: #222;
    font-size: 14px;
    transition: 0.2s;
}

.user-dropdown-menu a:hover {
    background: #f1f1f1;
    color: #B88B4A;
}

/* ═══════════════════════════════════════════
   MODAL — LUXURY SPLIT-PANEL STYLE
═══════════════════════════════════════════ */
.custom-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    inset: 0;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(3px);
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.custom-modal.show { display: flex; }

/* Wrapper split card */
.custom-modal-content {
    display: flex;
    width: 100%;
    max-width: 820px;
    min-height: 480px;
    max-height: 92vh;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(0,0,0,0.35);
    animation: modalFadeIn 0.32s cubic-bezier(.22,.68,0,1.2);
    position: relative;
    background: #fff;
}
.custom-modal-content.modal-lg {
    max-width: 900px;
}

/* LEFT panel — warm gold branding */
.modal-panel-left {
    width: 220px;
    flex-shrink: 0;
    background: linear-gradient(160deg, #5c401a 0%, #8a642c 55%, #b88b4a 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 24px;
    position: relative;
    overflow: hidden;
}
.modal-panel-left::before {
    content: 'DC';
    position: absolute;
    font-size: 130px;
    font-weight: 900;
    color: rgba(255,255,255,0.08);
    letter-spacing: -8px;
    user-select: none;
    pointer-events: none;
}
.modal-panel-left .mp-logo-text {
    font-size: 30px;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.5px;
    line-height: 1.1;
    text-align: center;
    margin-bottom: 6px;
}
.modal-panel-left .mp-logo-text span { color: #fdf0d8; font-style: italic; }
.modal-panel-left .mp-sub {
    font-size: 11px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.78);
    margin-bottom: 32px;
}
.modal-panel-left .mp-divider {
    width: 40px; height: 1px;
    background: linear-gradient(90deg, transparent, #fdf0d8, transparent);
    margin-bottom: 32px;
}
.modal-panel-left .mp-tagline {
    font-size: 12px;
    color: rgba(255,255,255,0.85);
    text-align: center;
    line-height: 1.6;
    letter-spacing: 0.5px;
}
.modal-panel-left .mp-est {
    position: absolute;
    bottom: 20px;
    font-size: 10px;
    letter-spacing: 2px;
    color: rgba(255,255,255,0.55);
    text-transform: uppercase;
}

/* RIGHT panel — form area */
.modal-panel-right {
    flex: 1;
    padding: 36px 40px;
    overflow-y: auto;
    max-height: 92vh;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}

/* Close button */
.close-modal {
    position: absolute;
    top: 16px;
    right: 20px;
    font-size: 22px;
    font-weight: 700;
    color: #8a7e74;
    cursor: pointer;
    transition: color 0.2s;
    line-height: 1;
    z-index: 10;
}
.close-modal:hover { color: #B88B4A; }

/* Header inside right panel */
.modal-header-custom {
    margin-bottom: 28px;
}
.modal-header-custom .mh-eyebrow {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}
.modal-header-custom .mh-eyebrow::before,
.modal-header-custom .mh-eyebrow::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e8e0d5;
}
.modal-header-custom .mh-eyebrow span {
    font-size: 10px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: #B88B4A;
    white-space: nowrap;
    font-weight: 600;
}
.modal-header-custom h3 {
    margin: 0 0 4px;
    font-size: 28px;
    font-weight: 800;
    color: #1c1814;
    font-family: 'Cormorant Garamond', 'Georgia', serif;
    letter-spacing: -0.5px;
}
.modal-header-custom p {
    margin: 0;
    font-size: 13px;
    color: #8a7e74;
}

/* Form elements */
.form-group { margin-bottom: 16px; }

/* ===== IMAGE CAPTCHA ===== */
.ic-wrap {
    background: #fdf6e9;
    border: 1.5px solid #e8d5b0;
    border-radius: 12px;
    padding: 12px 14px 10px;
    margin-bottom: 14px;
}
.ic-instruction {
    font-size: 12.5px;
    font-weight: 700;
    color: #1c1814;
    text-transform: uppercase;
    letter-spacing: .6px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ic-target {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1.5px solid #B88B4A;
    border-radius: 8px;
    padding: 4px 10px 4px 6px;
    font-size: 13px;
    font-weight: 700;
    color: #7a5c1e;
}
.ic-target-emoji { font-size: 22px; line-height: 1; }
.ic-refresh-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 17px;
    color: #B88B4A;
    padding: 2px 5px;
    border-radius: 6px;
    transition: background .15s;
    line-height: 1;
}
.ic-refresh-btn:hover { background: #f5e9d2; }
.ic-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 6px;
}
.ic-cell {
    aspect-ratio: 1;
    background: #fff;
    border: 2px solid #e8d5b0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    cursor: pointer;
    transition: border-color .15s, background .15s, transform .1s;
    user-select: none;
    position: relative;
}
.ic-cell:hover { border-color: #B88B4A; background: #fdf6e9; }
.ic-cell.selected {
    border-color: #B88B4A;
    background: #fdf0d8;
    box-shadow: 0 0 0 2px #B88B4A44;
}
.ic-cell.selected::after {
    content: '\2713';
    position: absolute;
    top: 2px; right: 4px;
    font-size: 11px;
    color: #B88B4A;
    font-weight: 900;
}
.ic-cell.wrong {
    border-color: #c0392b !important;
    background: #fdf0ef !important;
    animation: ic-shake .3s;
}
.ic-cell.correct-flash {
    border-color: #27ae60 !important;
    background: #eafaf1 !important;
}
@keyframes ic-shake {
    0%,100%{transform:translateX(0)}
    25%{transform:translateX(-4px)}
    75%{transform:translateX(4px)}
}
.ic-error {
    color: #c0392b;
    font-size: 12px;
    margin-top: 6px;
    display: none;
    font-weight: 500;
    text-align: center;
}
.ic-hint {
    font-size: 11px;
    color: #b0a090;
    text-align: center;
    margin-top: 6px;
}

.form-label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #4a3f35;
    font-size: 11px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.custom-input {
    width: 100%;
    padding: 11px 14px;
    border: 1px solid #e8e0d5;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: all 0.2s;
    font-family: inherit;
    background: #faf8f5;
    color: #1c1814;
}
.custom-input:focus {
    border-color: #B88B4A;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(184,139,74,0.12);
}
.custom-input::placeholder { color: #c2b9ae; }

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 20px;
}
.full-width { grid-column: span 2; }

/* Buttons */
.btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 28px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
    letter-spacing: 0.5px;
    font-family: inherit;
    text-decoration: none;
}
.btn-primary-custom {
    background: #B88B4A;
    color: #fff;
}
.btn-primary-custom:hover {
    background: #B88B4A;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(184,139,74,0.35);
}
.btn-outline {
    background: transparent;
    color: #B88B4A;
    border: 1.5px solid #B88B4A;
}
.btn-outline:hover {
    background: #B88B4A;
    border-color: #B88B4A;
    color: #fff;
}
.btn-text {
    background: none;
    border: none;
    color: #B88B4A;
    font-size: 13px;
    cursor: pointer;
    font-family: inherit;
    font-weight: 600;
    padding: 0;
    text-decoration: none;
    transition: opacity 0.2s;
}
.btn-text:hover { opacity: 0.7; text-decoration: none; }

.badge-note {
    background: #faf8f5;
    color: #4a3f35;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    display: block;
    margin-bottom: 18px;
    border: 1px solid #e8e0d5;
    line-height: 1.6;
}

@keyframes modalFadeIn {
    from { transform: translateY(18px) scale(0.97); opacity: 0; }
    to   { transform: translateY(0)    scale(1);    opacity: 1; }
}

/* Responsive — stack on mobile */
@media (max-width: 600px) {
    .modal-panel-left { display: none; }
    .modal-panel-right { padding: 28px 22px; }
    .custom-modal-content { max-width: 100%; }
}

.nav-brand {
    display: flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
    z-index: 10;
    flex: none;
}

.brand-logo {
    width: 40px;
    height: 40px;
    object-fit: contain;
    filter: drop-shadow(0 2px 4px rgba(184, 139, 74, 0.25));
}

.brand-text {
    font-size: 35px;
    font-weight: 700;
    color: #B88B4A;
    letter-spacing: -0.5px;
}
</style>

<!-- ===== NAV BAR: cuộn mất khi scroll ===== -->
<nav id="nav-bar">
    <div class="nav-container">
        <a class="nav-brand" href="index.php">
            <img class="brand-logo" src="images/logo/logo.png" alt="DawnChill Logo">
            <span class="brand-text">DawnChill</span>
        </a>

        <ul class="nav-menu">
            <li><a href="index.php">Trang chủ</a></li>
            <li><a href="rooms.php">Danh sách phòng</a></li>
            <li><a href="food.php">Ẩm thực</a></li>
            <li><a href="facilities.php">Tiện ích</a></li>
            <li><a href="contact.php">Liên hệ</a></li>
            <li><a href="policy.php">Nội quy</a></li>
            <li><a href="about.php">Về chúng tôi</a></li>
        </ul>

        <div class="nav-right">
            <?php 
      if(isset($_SESSION['login']) && $_SESSION['login']==true)
      {
        $path = USERS_IMG_PATH;
        echo<<<data
        <div class="user-dropdown">
          <button class="user-dropdown-btn" onclick="toggleUserDropdown()">
            <img src="$path$_SESSION[uPic]" style="width:28px;height:28px;border-radius:50%;">
            $_SESSION[uName]
          </button>
          <div class="user-dropdown-menu" id="userMenu">
            <a href="profile.php">Hồ sơ cá nhân</a>
            <a href="bookings.php">Lịch sử đặt phòng</a>
            <a href="food_orders.php">Lịch sử đặt món</a>
            <a href="logout.php">Đăng xuất</a>
          </div>
        </div>
        data;
      }
      else
      {
        echo<<<data
        <button class="btn-custom btn-outline" onclick="openModal('loginModal')">Đăng nhập</button>
        <button class="btn-custom btn-primary-custom" onclick="openModal('registerModal')">Đăng ký</button>
        data;
      }
      ?>
        </div>
    </div>
</nav>

<!-- ===== INFO BAR navy: STICKY, nằm dưới nav ===== -->
<div id="sticky-header">
<div id="top-info-bar">
    <div class="top-info-container">
        <div class="top-hotel-info">
            <span class="top-hotel-name"><?php echo htmlspecialchars($settings_r['site_title'] ?? 'DawnChill Hotel'); ?></span>
            <div class="top-divider-v"></div>
            <div class="top-hotel-address">
                <svg class="top-clock-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <?php echo htmlspecialchars($contact_r['address'] ?? '50 Bạch Đằng, Hải Châu, Đà Nẵng'); ?>
            </div>
        </div>
        <div class="top-right-group">
            <!-- Lịch + số khách -->
            <div class="nav-date-widget top-bar-date-widget">
                <div class="nav-double-panel">
                    <div class="nav-date-card" id="nav-checkin-card" onclick="navOpenPicker('checkin')" title="Nhận phòng">
                        <div class="ndc-day" id="nav-checkin-day">--</div>
                        <div class="ndc-divider"></div>
                        <div class="ndc-right">
                            <div class="ndc-month" id="nav-checkin-month">---</div>
                            <div class="ndc-weekday" id="nav-checkin-weekday">---</div>
                        </div>
                    </div>
                    <div class="nav-date-card" id="nav-checkout-card" onclick="navOpenPicker('checkout')" title="Trả phòng">
                        <div class="ndc-day" id="nav-checkout-day">--</div>
                        <div class="ndc-divider"></div>
                        <div class="ndc-right">
                            <div class="ndc-month" id="nav-checkout-month">---</div>
                            <div class="ndc-weekday" id="nav-checkout-weekday">---</div>
                        </div>
                    </div>
                </div>
                <a href="#" class="nav-guests-btn top-bar-guests-btn" id="nav-guests-btn" onclick="openGuestsPopup(event)">1 phòng, 1 khách</a>
                <input type="hidden" id="nav-checkin-picker" value="">
                <input type="hidden" id="nav-checkout-picker" value="">
            </div>
            <div class="top-divider-v"></div>
            <!-- Đồng hồ -->
            <div class="top-clock">
                <svg class="top-clock-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span id="live-clock">--:--:--</span>
            </div>
        </div>
    </div>
</div>
</div><!-- /#sticky-header -->

<!-- POPUP GUESTS -->
<div id="guestsPopup" style="display:none;position:fixed;z-index:10000;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.4);" onclick="closeGuestsPopupOutside(event)">
  <div id="guestsPopupBox" style="position:absolute;background:#fff;border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,0.18);padding:24px 28px;min-width:320px;max-width:400px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
      <span style="font-size:16px;font-weight:700;color:#7a5c2e;">Phòng và khách</span>
      <button onclick="closeGuestsPopup()" style="background:none;border:1px solid #ddd;border-radius:50%;width:30px;height:30px;cursor:pointer;font-size:16px;color:#555;line-height:1;">&times;</button>
    </div>
    <div style="border-bottom:1px solid #eee;padding-bottom:16px;margin-bottom:16px;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
        <div>
          <div style="font-weight:600;color:#7a5c2e;font-size:14px;">Người lớn</div>
          <div style="font-size:12px;color:#888;">(16+)</div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
          <button onclick="gpChange('adult',-1)" style="width:32px;height:32px;border-radius:50%;border:1.5px solid #B88B4A;background:#fff;font-size:18px;cursor:pointer;color:#7a5c2e;line-height:1;">-</button>
          <span id="gp-adult" style="font-size:16px;font-weight:600;min-width:20px;text-align:center;">1</span>
          <button onclick="gpChange('adult',1)" style="width:32px;height:32px;border-radius:50%;border:1.5px solid #B88B4A;background:#fff;font-size:18px;cursor:pointer;color:#7a5c2e;line-height:1;">+</button>
        </div>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;">
        <div>
          <div style="font-weight:600;color:#7a5c2e;font-size:14px;">Trẻ em</div>
          <div style="font-size:12px;color:#888;">(Dưới 16)</div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
          <button onclick="gpChange('child',-1)" style="width:32px;height:32px;border-radius:50%;border:1.5px solid #B88B4A;background:#fff;font-size:18px;cursor:pointer;color:#7a5c2e;line-height:1;">-</button>
          <span id="gp-child" style="font-size:16px;font-weight:600;min-width:20px;text-align:center;">0</span>
          <button onclick="gpChange('child',1)" style="width:32px;height:32px;border-radius:50%;border:1.5px solid #B88B4A;background:#fff;font-size:18px;cursor:pointer;color:#7a5c2e;line-height:1;">+</button>
        </div>
      </div>
    </div>
    <div style="display:flex;gap:10px;justify-content:flex-end;">
      <button onclick="closeGuestsPopup()" style="padding:9px 22px;border-radius:8px;border:1.5px solid #B88B4A;background:#fff;color:#7a5c2e;font-weight:600;cursor:pointer;font-size:14px;">Hủy</button>
      <button onclick="gpDone()" style="padding:9px 22px;border-radius:8px;border:none;background:#B88B4A;color:#fff;font-weight:600;cursor:pointer;font-size:14px;">Xong</button>
    </div>
  </div>
</div>

<!-- Custom Calendar Dropdown -->
<div class="nav-cal-dropdown" id="nav-cal-dropdown">
    <div class="nav-cal-header">
        <button class="nav-cal-nav" id="nav-cal-prev">&#8249;</button>
        <span class="nav-cal-title" id="nav-cal-title"></span>
        <button class="nav-cal-nav" id="nav-cal-next">&#8250;</button>
    </div>
    <div class="nav-cal-grid" id="nav-cal-grid"></div>
</div>

<div id="loginModal" class="custom-modal">
    <div class="custom-modal-content">
        <!-- LEFT PANEL -->
        <div class="modal-panel-left">
            <div class="mp-logo-text">Dawn<span>Chill</span></div>
            <div class="mp-sub">Hotel</div>
            <div class="mp-divider"></div>
            <div class="mp-tagline">Chào mừng trở lại<br>vui lòng đăng nhập<br>để tiếp tục</div>
            <div class="mp-est">Est. 2026</div>
        </div>
        <!-- RIGHT PANEL -->
        <div class="modal-panel-right">
            <span class="close-modal" onclick="closeModal('loginModal')">&times;</span>
            <div class="modal-header-custom">
                <div class="mh-eyebrow"><span>KHÁCH HÀNG</span></div>
                <h3>Đăng nhập</h3>
                <p>Chào mừng trở lại — vui lòng xác thực để tiếp tục</p>
            </div>
            <form id="login-form">
                <div class="form-group">
                    <label class="form-label">Email / Số điện thoại</label>
                    <input type="text" name="email_mob" class="custom-input" placeholder="Nhập email hoặc số điện thoại..." required oninput="hideLoginError()">
                </div>
                <div class="form-group">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="pass" class="custom-input" placeholder="Nhập mật khẩu..." required oninput="hideLoginError()">
                    <div id="login-error" style="color:#c0392b;font-size:13px;display:none;margin-top:8px;font-weight:500;"></div>
                </div>
                <div class="ic-wrap" id="login-ic-wrap"></div>
                <div class="ic-error" id="login-captcha-error">Vui lòng chọn đúng tất cả ảnh yêu cầu!</div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px;">
                    <button type="submit" class="btn-custom btn-primary-custom">ĐĂNG NHẬP</button>
                    <button type="button" class="btn-text" onclick="closeModal('loginModal');openModal('forgotModal');">Quên mật khẩu?</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="registerModal" class="custom-modal">
    <div class="custom-modal-content modal-lg">
        <!-- LEFT PANEL -->
        <div class="modal-panel-left">
            <div class="mp-logo-text">Dawn<span>Chill</span></div>
            <div class="mp-sub">Hotel</div>
            <div class="mp-divider"></div>
            <div class="mp-tagline">Tạo tài khoản<br>để trải nghiệm<br>dịch vụ cao cấp</div>
            <div class="mp-est">Est. 2026</div>
        </div>
        <!-- RIGHT PANEL -->
        <div class="modal-panel-right">
            <span class="close-modal" onclick="closeModal('registerModal')">&times;</span>
            <div class="modal-header-custom">
                <div class="mh-eyebrow"><span>KHÁCH HÀNG</span></div>
                <h3>Đăng ký</h3>
                <p>Điền thông tin bên dưới để tạo tài khoản</p>
            </div>

            <!-- BƯỚC 1: Nhập thông tin + gửi OTP -->
            <div id="register-step1">
                <form id="register-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Tên <span style="color:#c0392b">*</span></label>
                            <input name="name" type="text" class="custom-input" placeholder="Nguyễn Văn A" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Gmail <span style="color:#c0392b">*</span></label>
                            <input name="email" type="email" class="custom-input" placeholder="example@gmail.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại <span style="color:#c0392b">*</span></label>
                            <input name="phonenum" type="tel" class="custom-input" placeholder="0xxxxxxxxx" maxlength="10" required>
                            <small style="color:#c2b9ae;font-size:11px;">10 số, bắt đầu bằng 0</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ảnh đại diện</label>
                            <input name="profile" type="file" accept=".jpg,.jpeg,.png,.webp" class="custom-input" style="padding:7px 14px;">
                        </div>
                        <div class="form-group full-width" style="position:relative;">
                            <label class="form-label">Địa chỉ <span style="color:#c0392b">*</span></label>
                            <input name="address" id="address-input" type="text" class="custom-input" placeholder="Nhập địa chỉ..." autocomplete="off" required>
                            <div id="address-suggestions" style="display:none;position:absolute;top:100%;left:0;right:0;background:#fff;border:1px solid #e8e0d5;border-radius:8px;max-height:200px;overflow-y:auto;z-index:9999;box-shadow:0 8px 24px rgba(0,0,0,0.12);"></div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số CCCD <span style="color:#c0392b">*</span></label>
                            <input name="pincode" type="text" class="custom-input" placeholder="12 chữ số" maxlength="12" required>
                            <small style="color:#c2b9ae;font-size:11px;">Căn cước công dân 12 số</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sinh nhật <span style="color:#c0392b">*</span></label>
                            <input name="dob" type="date" class="custom-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ảnh CCCD <span style="color:#c0392b">*</span></label>
                            <input name="cccd_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="custom-input" style="padding:7px 14px;" required>
                            <small style="color:#c2b9ae;font-size:11px;">Ảnh mặt trước hoặc 2 mặt CCCD</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mật khẩu <span style="color:#c0392b">*</span></label>
                            <input name="pass" type="password" class="custom-input" placeholder="Tối thiểu 5 ký tự" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Xác nhận mật khẩu <span style="color:#c0392b">*</span></label>
                            <input name="cpass" type="password" class="custom-input" placeholder="Nhập lại mật khẩu" required>
                        </div>
                    </div>
                    <div style="text-align:center;margin-top:18px;">
                        <div class="ic-wrap" id="register-ic-wrap"></div>
                        <div class="ic-error" id="register-captcha-error" style="text-align:center;">Vui lòng chọn đúng tất cả ảnh yêu cầu!</div>
                        <button type="submit" id="btn-send-otp" class="btn-custom btn-primary-custom" style="width:220px;">
                            GỬI MÃ XÁC THỰC
                        </button>
                    </div>
                    <div id="register-error" style="color:#c0392b;font-size:13px;display:none;margin-top:12px;font-weight:500;text-align:center;"></div>
                </form>
            </div>

            <!-- BƯỚC 2: Nhập OTP -->
            <div id="register-step2" style="display:none;">
                <div style="text-align:center;margin-bottom:28px;">
                    <div style="width:64px;height:64px;background:#faf3e8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;border:1.5px solid #e8d5b0;">
                        <i class="bi bi-envelope-check" style="font-size:28px;color:#B88B4A;"></i>
                    </div>
                    <h4 style="color:#1c1814;margin:0 0 8px;font-family:'Cormorant Garamond',Georgia,serif;font-size:22px;">Xác thực Gmail</h4>
                    <p style="color:#8a7e74;font-size:13px;">Chúng tôi đã gửi mã xác thực 6 số đến<br><b id="otp-email-display" style="color:#B88B4A;"></b></p>
                </div>
                <div class="form-group">
                    <label class="form-label" style="text-align:center;display:block;">Nhập mã xác thực</label>
                    <input type="text" id="register-otp-input" class="custom-input" placeholder="• • • • • •" maxlength="6" style="text-align:center;font-size:26px;letter-spacing:10px;font-weight:700;">
                </div>
                <div style="display:flex;gap:12px;justify-content:center;margin-top:24px;">
                    <button type="button" class="btn-custom btn-outline" onclick="backToRegisterStep1()">← Quay lại</button>
                    <button type="button" id="btn-verify-register-otp" class="btn-custom btn-primary-custom" style="width:150px;">XÁC NHẬN</button>
                </div>
                <p style="text-align:center;font-size:13px;color:#8a7e74;margin-top:16px;">
                    Không nhận được? <a href="#" onclick="resendRegisterOTP(event)" style="color:#B88B4A;font-weight:600;">Gửi lại</a>
                </p>
                <div id="register-otp-error" style="color:#c0392b;font-size:13px;display:none;margin-top:10px;font-weight:500;text-align:center;"></div>
            </div>
        </div>
    </div>
</div>

<div id="forgotModal" class="custom-modal">
    <div class="custom-modal-content">
        <!-- LEFT PANEL -->
        <div class="modal-panel-left">
            <div class="mp-logo-text">Dawn<span>Chill</span></div>
            <div class="mp-sub">Hotel</div>
            <div class="mp-divider"></div>
            <div class="mp-tagline">Khôi phục<br>tài khoản của bạn<br>một cách an toàn</div>
            <div class="mp-est">Est. 2024</div>
        </div>
        <!-- RIGHT PANEL -->
        <div class="modal-panel-right">
            <span class="close-modal" onclick="closeModal('forgotModal')">&times;</span>
            <div class="modal-header-custom">
                <div class="mh-eyebrow"><span>BẢO MẬT</span></div>
                <h3>Quên mật khẩu</h3>
                <p>Nhập Gmail đã đăng ký để lấy lại mật khẩu</p>
            </div>

            <!-- BƯỚC 1: Nhập Gmail -->
            <div id="forgot-step1">
                <div class="form-group">
                    <label class="form-label">Gmail đã đăng ký</label>
                    <input type="email" id="forgot-email-input" class="custom-input" placeholder="example@gmail.com" required>
                </div>
                <div class="ic-wrap" id="forgot-ic-wrap"></div>
                <div class="ic-error" id="forgot-captcha-error">Vui lòng chọn đúng tất cả ảnh yêu cầu!</div>
                <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:16px;">
                    <button type="button" class="btn-custom btn-outline" onclick="closeModal('forgotModal');openModal('loginModal');">Huỷ</button>
                    <button type="button" id="btn-send-forgot-otp" class="btn-custom btn-primary-custom">GỬI MÃ</button>
                </div>
                <div id="forgot-step1-error" style="color:#c0392b;font-size:13px;display:none;margin-top:10px;font-weight:500;"></div>
            </div>

            <!-- BƯỚC 2: Nhập OTP -->
            <div id="forgot-step2" style="display:none;">
                <div style="text-align:center;margin-bottom:28px;">
                    <div style="width:64px;height:64px;background:#faf3e8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;border:1.5px solid #e8d5b0;">
                        <i class="bi bi-envelope-check" style="font-size:28px;color:#B88B4A;"></i>
                    </div>
                    <p style="color:#8a7e74;font-size:13px;">Mã xác thực đã được gửi đến<br><b id="forgot-email-display" style="color:#B88B4A;"></b></p>
                </div>
                <div class="form-group">
                    <label class="form-label" style="text-align:center;display:block;">Nhập mã xác thực</label>
                    <input type="text" id="forgot-otp-input" class="custom-input" placeholder="• • • • • •" maxlength="6" style="text-align:center;font-size:26px;letter-spacing:10px;font-weight:700;">
                </div>
                <div style="display:flex;gap:12px;justify-content:center;margin-top:24px;">
                    <button type="button" class="btn-custom btn-outline" onclick="showForgotStep(1)">← Quay lại</button>
                    <button type="button" id="btn-verify-forgot-otp" class="btn-custom btn-primary-custom" style="width:150px;">XÁC NHẬN</button>
                </div>
                <p style="text-align:center;font-size:13px;color:#8a7e74;margin-top:16px;">
                    Không nhận được? <a href="#" onclick="resendForgotOTP(event)" style="color:#B88B4A;font-weight:600;">Gửi lại</a>
                </p>
                <div id="forgot-step2-error" style="color:#c0392b;font-size:13px;display:none;margin-top:10px;font-weight:500;text-align:center;"></div>
            </div>

            <!-- BƯỚC 3: Đặt mật khẩu mới -->
            <div id="forgot-step3" style="display:none;">
                <div style="background:#faf8f5;border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:14px;margin-bottom:22px;border:1px solid #e8e0d5;">
                    <img id="forgot-user-pic" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="Ảnh đại diện" style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid #B88B4A;">
                    <div>
                        <div id="forgot-user-name" style="font-weight:700;color:#1c1814;font-size:15px;"></div>
                        <div id="forgot-user-email" style="color:#8a7e74;font-size:12px;"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" id="new-pass-input" class="custom-input" placeholder="Tối thiểu 5 ký tự" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Xác nhận mật khẩu mới</label>
                    <input type="password" id="confirm-pass-input" class="custom-input" placeholder="Nhập lại mật khẩu mới" required>
                </div>
                <div style="text-align:center;margin-top:24px;">
                    <button type="button" id="btn-reset-pass" class="btn-custom btn-primary-custom" style="width:220px;">ĐẶT LẠI MẬT KHẨU</button>
                </div>
                <div id="forgot-step3-error" style="color:#c0392b;font-size:13px;display:none;margin-top:10px;font-weight:500;text-align:center;"></div>
            </div>
        </div>
    </div>
</div>

<script>
// ===== IMAGE CAPTCHA ENGINE =====
var _IC = {}; // state per form-id

var IC_CATEGORIES = [
    { label: 'Động vật',  emoji: '🐾', items: ['🐶','🐱','🐭','🐹','🐰','🦊','🐻','🐼','🐨','🐯','🦁','🐮','🐷','🐸','🐵'] },
    { label: 'Trái cây',  emoji: '🍎', items: ['🍎','🍊','🍋','🍇','🍓','🍑','🍒','🥝','🍍','🥭','🍈','🍌','🍐','🫐','🍉'] },
    { label: 'Phương tiện',emoji: '🚗', items: ['🚗','🚕','🚌','🏎','🚓','🚑','🚒','🚚','✈️','🚀','🛸','⛵','🚁','🛻','🏍'] },
    { label: 'Thức ăn',   emoji: '🍕', items: ['🍕','🍔','🌮','🍜','🍣','🍦','🎂','🍩','🍪','🥗','🍱','🌯','🥪','🍛','🥨'] },
    { label: 'Thể thao',  emoji: '⚽', items: ['⚽','🏀','🏈','⚾','🎾','🏐','🏉','🎱','🏓','🏸','🥊','🎯','⛷','🏊','🚴'] },
    { label: 'Mặt trời & thời tiết', emoji: '☀️', items: ['☀️','🌙','⭐','🌈','⛅','❄️','🌊','🌪','⛈','🌸','🌺','🍁','🌻','🌷','🌝'] },
];

function _icShuffle(arr) {
    var a = arr.slice();
    for (var i = a.length - 1; i > 0; i--) {
        var j = Math.floor(Math.random() * (i + 1));
        var t = a[i]; a[i] = a[j]; a[j] = t;
    }
    return a;
}

function _icPick(arr, n) { return _icShuffle(arr).slice(0, n); }

function genCaptcha(id) {
    // Pick a target category and a distractor category
    var cats = _icShuffle(IC_CATEGORIES);
    var target = cats[0];
    var distractor = cats[1];

    // 2–3 correct items from target
    var correctCount = Math.floor(Math.random() * 2) + 2; // 2 or 3
    var correctItems = _icPick(target.items, correctCount);
    // Fill rest with distractors (total 8 cells)
    var distractorCount = 8 - correctCount;
    var distractorItems = _icPick(distractor.items, distractorCount);

    // Merge & shuffle grid
    var grid = _icShuffle(
        correctItems.map(function(e){ return {emoji: e, correct: true}; }).concat(
        distractorItems.map(function(e){ return {emoji: e, correct: false}; }))
    );

    _IC[id] = { grid: grid, selected: new Set() };

    // Render into container
    var wrap = document.getElementById(id + '-ic-wrap');
    if (!wrap) return;
    var correctSet = new Set(correctItems);

    wrap.innerHTML =
        '<div class="ic-instruction">' +
            '<span>Chọn tất cả ảnh có: <span class="ic-target"><span class="ic-target-emoji">' + target.emoji + '</span>' + target.label + '</span></span>' +
            '<button type="button" class="ic-refresh-btn" onclick="genCaptcha(\'' + id + '\')" title="Tạo lại">&#8635;</button>' +
        '</div>' +
        '<div class="ic-grid" id="' + id + '-ic-grid"></div>' +
        '<div class="ic-hint">Nhấn vào ảnh để chọn — chọn đúng tất cả rồi tiếp tục</div>';

    var gridEl = document.getElementById(id + '-ic-grid');
    grid.forEach(function(item, idx) {
        var cell = document.createElement('div');
        cell.className = 'ic-cell';
        cell.textContent = item.emoji;
        cell.dataset.idx = idx;
        cell.onclick = function() { _icToggle(id, idx, cell); };
        gridEl.appendChild(cell);
    });

    // Reset error
    var errEl = document.getElementById(id + '-captcha-error');
    if (errEl) errEl.style.display = 'none';
}

function _icToggle(id, idx, cell) {
    var state = _IC[id];
    if (!state) return;
    if (state.selected.has(idx)) {
        state.selected.delete(idx);
        cell.classList.remove('selected');
    } else {
        state.selected.add(idx);
        cell.classList.add('selected');
    }
}

function checkCaptcha(id) {
    var state = _IC[id];
    var errEl = document.getElementById(id + '-captcha-error');
    if (!state) return false;

    var grid = state.grid;
    var selected = state.selected;

    // All correct items must be selected, no wrong ones
    var allCorrectSelected = grid.every(function(item, idx) {
        return item.correct ? selected.has(idx) : true;
    });
    var noWrongSelected = Array.from(selected).every(function(idx) {
        return grid[idx] && grid[idx].correct;
    });

    if (allCorrectSelected && noWrongSelected && selected.size > 0) {
        if (errEl) errEl.style.display = 'none';
        return true;
    }

    // Flash wrong selections
    var gridEl = document.getElementById(id + '-ic-grid');
    if (gridEl) {
        Array.from(gridEl.children).forEach(function(cell, idx) {
            if (selected.has(idx) && grid[idx] && !grid[idx].correct) {
                cell.classList.add('wrong');
                setTimeout(function(){ cell.classList.remove('wrong','selected'); }, 600);
            }
        });
    }
    state.selected = new Set(Array.from(selected).filter(function(idx){ return grid[idx] && grid[idx].correct; }));

    if (errEl) errEl.style.display = 'block';
    // Regenerate after short delay so user sees feedback
    setTimeout(function(){ genCaptcha(id); }, 900);
    return false;
}

// Khởi tạo captcha khi trang load
document.addEventListener('DOMContentLoaded', function() {
    genCaptcha('login');
    genCaptcha('register');
    genCaptcha('forgot');
});
// Tái tạo captcha mỗi khi mở modal
(function() {
    var _origOpen = window.openModal;
    window.openModal = function(modalId) {
        _origOpen(modalId);
        if (modalId === 'loginModal')    genCaptcha('login');
        if (modalId === 'registerModal') genCaptcha('register');
        if (modalId === 'forgotModal')   genCaptcha('forgot');
    };
})();

// Live clock trong nav
function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');
    const el = document.getElementById('live-clock');
    if (el) el.textContent = h + ':' + m + ':' + s;
}
updateClock();
setInterval(updateClock, 1000);

function toggleUserDropdown() {
    document.getElementById("userMenu").classList.toggle("show");
}

function openModal(modalId) {
    document.getElementById(modalId).classList.add('show');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
}

window.onclick = function(event) {
    if (!event.target.closest('.user-dropdown-btn')) {
        var dropdowns = document.getElementsByClassName("user-dropdown-menu");
        for (var i = 0; i < dropdowns.length; i++) {
            if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
        }
    }
    if (event.target.classList.contains('custom-modal')) {
        event.target.classList.remove('show');
    }
}

function hideLoginError() {
    document.getElementById('login-error').style.display = 'none';
}

// ===== ĐĂNG NHẬP =====
document.getElementById('login-form').addEventListener('submit', function(e) {
    e.preventDefault();
    if (!checkCaptcha('login')) return;
    let data = new FormData();
    data.append('email_mob', this.elements['email_mob'].value);
    data.append('pass', this.elements['pass'].value);
    data.append('login', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/login_register.php", true);
    xhr.onload = function() {
        let errorSpan = document.getElementById('login-error');
        let res = this.responseText.trim();
        const msgs = {
            'invalid_email_mob': 'Tài khoản hoặc số điện thoại không tồn tại!',
            'invalid_password': 'Bạn sai mật khẩu!',
            'inactive': 'Tài khoản của bạn đã bị khóa!',
            'not_verified': 'Tài khoản chưa được xác thực email!'
        };
        if (msgs[res]) {
            errorSpan.innerHTML = msgs[res];
            errorSpan.style.display = 'block';
        } else {
            // Đặt cờ để hiện popup nội quy sau khi đăng nhập
            sessionStorage.setItem('show_policy_after_login', '1');
            window.location.reload();
        }
    };
    xhr.send(data);
});

// ===== NOMINATIM ADDRESS AUTOCOMPLETE =====
let addressTimer = null;
const addressInput = document.getElementById('address-input');
const suggestions = document.getElementById('address-suggestions');

if (addressInput) {
    addressInput.addEventListener('input', function() {
        clearTimeout(addressTimer);
        const q = this.value.trim();
        if (q.length < 4) { suggestions.style.display = 'none'; return; }

        addressTimer = setTimeout(() => {
            fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(q)}&format=json&limit=5&addressdetails=1&accept-language=vi`)
                .then(r => r.json())
                .then(data => {
                    suggestions.innerHTML = '';
                    if (data.length === 0) { suggestions.style.display = 'none'; return; }
                    data.forEach(item => {
                        const div = document.createElement('div');
                        div.style.cssText = 'padding:10px 14px;cursor:pointer;font-size:14px;color:#333;border-bottom:1px solid #f0f0f0;';
                        div.innerHTML = `<i class="bi bi-geo-alt" style="color:#B88B4A;margin-right:6px;"></i>${item.display_name}`;
                        div.onmouseenter = () => div.style.background = '#fdf6e9';
                        div.onmouseleave = () => div.style.background = '#fff';
                        div.onclick = () => {
                            addressInput.value = item.display_name;
                            suggestions.style.display = 'none';
                        };
                        suggestions.appendChild(div);
                    });
                    suggestions.style.display = 'block';
                })
                .catch(() => { suggestions.style.display = 'none'; });
        }, 400);
    });

    document.addEventListener('click', function(e) {
        if (!addressInput.contains(e.target) && !suggestions.contains(e.target)) {
            suggestions.style.display = 'none';
        }
    });
}

// ===== ĐĂNG KÝ - BƯỚC 1: Gửi OTP =====
let registerFormData = null;

document.getElementById('register-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const errorSpan = document.getElementById('register-error');
    errorSpan.style.display = 'none';

    if (!checkCaptcha('register')) return;

    const phone = this.elements['phonenum'].value;
    const pincode = this.elements['pincode'].value;

    if (!/^0[0-9]{9}$/.test(phone)) {
        errorSpan.innerHTML = 'Số điện thoại không hợp lệ (10 số, bắt đầu bằng 0)!';
        errorSpan.style.display = 'block'; return;
    }
    if (!/^[0-9]{12}$/.test(pincode)) {
        errorSpan.innerHTML = 'Số CCCD phải đúng 12 chữ số!';
        errorSpan.style.display = 'block'; return;
    }
    if (this.elements['pass'].value !== this.elements['cpass'].value) {
        errorSpan.innerHTML = 'Mật khẩu xác nhận không khớp!';
        errorSpan.style.display = 'block'; return;
    }
    if (!this.elements['cccd_image'].files[0]) {
        errorSpan.innerHTML = 'Vui lòng tải lên ảnh CCCD!';
        errorSpan.style.display = 'block'; return;
    }

    // Lưu form data để dùng ở bước 2
    registerFormData = new FormData(this);

    const btn = document.getElementById('btn-send-otp');
    btn.disabled = true; btn.textContent = 'Đang gửi...';

    const data = new FormData();
    data.append('send_register_otp', '');
    data.append('email', this.elements['email'].value);
    data.append('phonenum', phone);
    data.append('pincode', pincode);

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/login_register.php", true);
    xhr.onload = function() {
        btn.disabled = false; btn.textContent = 'Gửi mã xác thực';
        const res = this.responseText.trim();
        const msgs = {
            'email_already': 'Gmail này đã được sử dụng!',
            'phone_already': 'Số điện thoại này đã được sử dụng!',
            'invalid_phone': 'Số điện thoại không hợp lệ!',
            'invalid_pincode': 'Số CCCD phải đúng 12 chữ số!',
            'mail_failed': 'Gửi email thất bại, vui lòng thử lại!'
        };
        if (msgs[res]) {
            errorSpan.innerHTML = msgs[res]; errorSpan.style.display = 'block';
        } else if (res === 'otp_sent') {
            document.getElementById('otp-email-display').textContent = registerFormData.get('email');
            document.getElementById('register-step1').style.display = 'none';
            document.getElementById('register-step2').style.display = 'block';
            document.getElementById('register-otp-input').focus();
        } else {
            errorSpan.innerHTML = 'Lỗi không xác định: ' + res; errorSpan.style.display = 'block';
        }
    };
    xhr.send(data);
});

function backToRegisterStep1() {
    document.getElementById('register-step2').style.display = 'none';
    document.getElementById('register-step1').style.display = 'block';
    document.getElementById('register-otp-input').value = '';
}

function resendRegisterOTP(e) {
    e.preventDefault();
    document.getElementById('register-form').dispatchEvent(new Event('submit'));
    backToRegisterStep1();
    setTimeout(() => document.getElementById('register-form').dispatchEvent(new Event('submit')), 100);
}

// ===== ĐĂNG KÝ - BƯỚC 2: Xác nhận OTP =====
document.getElementById('btn-verify-register-otp').addEventListener('click', function() {
    const otpInput = document.getElementById('register-otp-input').value.trim();
    const errorSpan = document.getElementById('register-otp-error');
    errorSpan.style.display = 'none';

    if (!/^[0-9]{6}$/.test(otpInput)) {
        errorSpan.innerHTML = 'Vui lòng nhập đúng 6 chữ số!';
        errorSpan.style.display = 'block'; return;
    }

    this.disabled = true; this.textContent = 'Đang xử lý...';

    registerFormData.append('register', '');
    registerFormData.append('otp_code', otpInput);

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/login_register.php", true);
    xhr.onload = () => {
        this.disabled = false; this.textContent = 'Xác nhận';
        const res = xhr.responseText.trim();
        const msgs = {
            'otp_expired': 'Mã xác thực đã hết hạn, vui lòng gửi lại!',
            'otp_wrong': 'Mã xác thực không đúng!',
            'pass_mismatch': 'Mật khẩu xác nhận không khớp!',
            'inv_img': 'Ảnh đại diện không hợp lệ!',
            'inv_cccd': 'Ảnh CCCD không hợp lệ (jpg, png, webp)!',
            'cccd_required': 'Vui lòng tải lên ảnh CCCD!',
            'upd_failed': 'Upload ảnh thất bại!',
            'ins_failed': 'Đăng ký thất bại, vui lòng thử lại!'
        };
        if (msgs[res]) {
            errorSpan.innerHTML = msgs[res]; errorSpan.style.display = 'block';
        } else if (res === 'registration_success') {
            window.location.reload();
        } else {
            errorSpan.innerHTML = 'Lỗi: ' + res; errorSpan.style.display = 'block';
        }
    };
    xhr.send(registerFormData);
});

// ===== QUÊN MẬT KHẨU =====
function showForgotStep(step) {
    [1,2,3].forEach(i => document.getElementById('forgot-step'+i).style.display = (i===step)?'block':'none');
}

let forgotEmail = '';

document.getElementById('btn-send-forgot-otp').addEventListener('click', function() {
    forgotEmail = document.getElementById('forgot-email-input').value.trim();
    const errorSpan = document.getElementById('forgot-step1-error');
    errorSpan.style.display = 'none';

    if (!forgotEmail) { errorSpan.innerHTML = 'Vui lòng nhập Gmail!'; errorSpan.style.display='block'; return; }
    if (!checkCaptcha('forgot')) return;

    this.disabled = true; this.textContent = 'Đang gửi...';

    const data = new FormData();
    data.append('send_forgot_otp', '');
    data.append('email', forgotEmail);

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/login_register.php", true);
    xhr.onload = () => {
        this.disabled = false; this.textContent = 'Gửi mã';
        const res = xhr.responseText.trim();
        if (res === 'email_not_found') {
            errorSpan.innerHTML = 'Gmail này chưa được đăng ký!'; errorSpan.style.display='block';
        } else if (res === 'mail_failed') {
            errorSpan.innerHTML = 'Gửi email thất bại, vui lòng thử lại!'; errorSpan.style.display='block';
        } else if (res === 'otp_sent') {
            document.getElementById('forgot-email-display').textContent = forgotEmail;
            showForgotStep(2);
            document.getElementById('forgot-otp-input').focus();
        }
    };
    xhr.send(data);
});

function resendForgotOTP(e) {
    e.preventDefault();
    showForgotStep(1);
    setTimeout(() => document.getElementById('btn-send-forgot-otp').click(), 100);
}

document.getElementById('btn-verify-forgot-otp').addEventListener('click', function() {
    const otp = document.getElementById('forgot-otp-input').value.trim();
    const errorSpan = document.getElementById('forgot-step2-error');
    errorSpan.style.display = 'none';

    if (!/^[0-9]{6}$/.test(otp)) {
        errorSpan.innerHTML = 'Vui lòng nhập đúng 6 chữ số!'; errorSpan.style.display='block'; return;
    }

    this.disabled = true; this.textContent = 'Đang xác thực...';

    const data = new FormData();
    data.append('verify_forgot_otp', '');
    data.append('email', forgotEmail);
    data.append('otp_code', otp);

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/login_register.php", true);
    xhr.onload = () => {
        this.disabled = false; this.textContent = 'Xác nhận';
        const res = xhr.responseText.trim();
        if (res === 'otp_expired') {
            errorSpan.innerHTML = 'Mã xác thực đã hết hạn, vui lòng gửi lại!'; errorSpan.style.display='block';
        } else if (res === 'otp_wrong') {
            errorSpan.innerHTML = 'Mã xác thực không đúng!'; errorSpan.style.display='block';
        } else {
            try {
                const user = JSON.parse(res);
                if (user.status === 'verified') {
                    const picPath = 'images/users/' + user.pic;
                    document.getElementById('forgot-user-pic').src = picPath;
                    document.getElementById('forgot-user-name').textContent = user.name;
                    document.getElementById('forgot-user-email').textContent = user.email;
                    showForgotStep(3);
                }
            } catch(e) {
                errorSpan.innerHTML = 'Lỗi không xác định!'; errorSpan.style.display='block';
            }
        }
    };
    xhr.send(data);
});

document.getElementById('btn-reset-pass').addEventListener('click', function() {
    const newPass = document.getElementById('new-pass-input').value;
    const confirmPass = document.getElementById('confirm-pass-input').value;
    const errorSpan = document.getElementById('forgot-step3-error');
    errorSpan.style.display = 'none';

    if (newPass.length < 5) {
        errorSpan.innerHTML = 'Mật khẩu phải có ít nhất 5 ký tự!'; errorSpan.style.display='block'; return;
    }
    if (newPass !== confirmPass) {
        errorSpan.innerHTML = 'Mật khẩu xác nhận không khớp!'; errorSpan.style.display='block'; return;
    }

    this.disabled = true; this.textContent = 'Đang xử lý...';

    const data = new FormData();
    data.append('reset_password', '');
    data.append('email', forgotEmail);
    data.append('new_pass', newPass);
    data.append('confirm_pass', confirmPass);

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/login_register.php", true);
    xhr.onload = () => {
        this.disabled = false; this.textContent = 'Đặt lại mật khẩu';
        const res = xhr.responseText.trim();
        if (res === 'reset_success') {
            closeModal('forgotModal');
            openModal('loginModal');
            // Hiện thông báo thành công
            const notice = document.createElement('div');
            notice.style.cssText='position:fixed;top:90px;right:25px;background:#B88B4A;color:#fff;padding:14px 20px;border-radius:8px;font-size:14px;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.15);';
            notice.textContent = '✓ Đặt lại mật khẩu thành công! Vui lòng đăng nhập.';
            document.body.appendChild(notice);
            setTimeout(() => notice.remove(), 4000);
        } else if (res === 'pass_mismatch') {
            errorSpan.innerHTML = 'Mật khẩu xác nhận không khớp!'; errorSpan.style.display='block';
        } else if (res === 'pass_too_short') {
            errorSpan.innerHTML = 'Mật khẩu quá ngắn!'; errorSpan.style.display='block';
        } else {
            errorSpan.innerHTML = 'Đặt lại thất bại, thử lại!'; errorSpan.style.display='block';
        }
    };
    xhr.send(data);
});
</script>

<script>
// ===== NAV DATE WIDGET - CUSTOM CALENDAR =====
(function() {
    const MONTHS_LONG = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    const MONTHS = ['JAN','FEB','MAR','APR','MAY','JUN','JUL','AUG','SEP','OCT','NOV','DEC'];
    const DAYS   = ['SUN','MON','TUE','WED','THU','FRI','SAT'];
    const DOW    = ['Su','Mo','Tu','We','Th','Fr','Sa'];

    var activeType = null;
    var calYear, calMonth;
    var checkinDate  = null;
    var checkoutDate = null;

    function toYMD(d) {
        return d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
    }
    function fromYMD(s) {
        var p = s.split('-'); return new Date(+p[0], +p[1]-1, +p[2]);
    }
    function sameDay(a, b) {
        return a && b && a.getFullYear()===b.getFullYear() && a.getMonth()===b.getMonth() && a.getDate()===b.getDate();
    }

    function updateCard(type, d) {
        document.getElementById('nav-'+type+'-day').textContent     = String(d.getDate()).padStart(2,'0');
        document.getElementById('nav-'+type+'-month').textContent   = MONTHS[d.getMonth()];
        document.getElementById('nav-'+type+'-weekday').textContent = DAYS[d.getDay()];
        document.getElementById('nav-'+type+'-picker').value        = toYMD(d);
        var hi = document.getElementById(type+'-val');
        if (hi) hi.value = toYMD(d);
        var pi = document.getElementById(type+'-picker');
        if (pi) pi.value = toYMD(d);
        // Đồng bộ widget ngày trên index.php (nếu có)
        if (typeof updateWidget === 'function') updateWidget(type, d);
        // Dispatch event để rooms.php sync sidebar
        // Lưu vào sessionStorage mỗi khi đổi ngày
        if (checkinDate)  sessionStorage.setItem('ks_checkin',  toYMD(checkinDate));
        if (checkoutDate) sessionStorage.setItem('ks_checkout', toYMD(checkoutDate));
        var ev = new CustomEvent('headerDateChanged', { detail: {
            checkin:  checkinDate  ? toYMD(checkinDate)  : '',
            checkout: checkoutDate ? toYMD(checkoutDate) : ''
        }});
        document.dispatchEvent(ev);
    }

    function renderCal() {
        var today = new Date(); today.setHours(0,0,0,0);
        var minDate = (activeType === 'checkout' && checkinDate)
            ? new Date(checkinDate.getTime() + 86400000) : today;

        document.getElementById('nav-cal-title').textContent = MONTHS_LONG[calMonth] + ' ' + calYear;

        var grid = document.getElementById('nav-cal-grid');
        grid.innerHTML = DOW.map(d => '<div class="nav-cal-dow">'+d+'</div>').join('');

        var first = new Date(calYear, calMonth, 1).getDay();
        var daysInMonth = new Date(calYear, calMonth+1, 0).getDate();
        var daysInPrev  = new Date(calYear, calMonth, 0).getDate();

        // prev month filler
        for (var i = 0; i < first; i++) {
            grid.innerHTML += '<div class="nav-cal-day other-month">'+(daysInPrev - first + i + 1)+'</div>';
        }
        // current month
        var selected = activeType === 'checkin' ? checkinDate : checkoutDate;
        for (var d = 1; d <= daysInMonth; d++) {
            var thisDate = new Date(calYear, calMonth, d);
            var cls = 'nav-cal-day';
            if (thisDate < minDate) cls += ' disabled';
            else if (sameDay(thisDate, selected)) cls += ' selected';
            else if (sameDay(thisDate, today)) cls += ' today';
            var ymd = toYMD(thisDate);
            grid.innerHTML += '<div class="'+cls+'" data-date="'+ymd+'">'+d+'</div>';
        }
        // next month filler
        var total = first + daysInMonth;
        var remaining = total % 7 === 0 ? 0 : 7 - (total % 7);
        for (var n = 1; n <= remaining; n++) {
            grid.innerHTML += '<div class="nav-cal-day other-month">'+n+'</div>';
        }

        // click days
        grid.querySelectorAll('.nav-cal-day:not(.disabled):not(.other-month)').forEach(function(el) {
            el.addEventListener('click', function() {
                var d = fromYMD(this.dataset.date);
                if (activeType === 'checkin') {
                    checkinDate = d;
                    updateCard('checkin', d);
                    var nextDay = new Date(d.getTime() + 86400000);
                    if (!checkoutDate || checkoutDate <= d) {
                        checkoutDate = nextDay;
                        updateCard('checkout', nextDay);
                    }
                } else {
                    checkoutDate = d;
                    updateCard('checkout', d);
                }
                closeCal();
            });
        });
    }

    function openCal(type) {
        activeType = type;
        var ref = activeType === 'checkin' ? checkinDate : checkoutDate;
        calYear  = ref ? ref.getFullYear()  : new Date().getFullYear();
        calMonth = ref ? ref.getMonth()     : new Date().getMonth();

        var card = document.getElementById('nav-'+type+'-card');
        var rect = card.getBoundingClientRect();
        var drop = document.getElementById('nav-cal-dropdown');
        drop.classList.add('open');

        // position below the card
        var left = rect.left;
        if (left + 240 > window.innerWidth - 8) left = window.innerWidth - 248;
        drop.style.top  = (rect.bottom + 6) + 'px';
        drop.style.left = left + 'px';

        renderCal();
    }

    function closeCal() {
        document.getElementById('nav-cal-dropdown').classList.remove('open');
        activeType = null;
    }

    // expose for onclick in HTML
    window.navOpenPicker = function(type) { openCal(type); };

    // nav buttons
    document.getElementById('nav-cal-prev').addEventListener('click', function(e) {
        e.stopPropagation();
        calMonth--; if (calMonth < 0) { calMonth = 11; calYear--; }
        renderCal();
    });
    document.getElementById('nav-cal-next').addEventListener('click', function(e) {
        e.stopPropagation();
        calMonth++; if (calMonth > 11) { calMonth = 0; calYear++; }
        renderCal();
    });

    // close on outside click
    document.addEventListener('click', function(e) {
        var drop = document.getElementById('nav-cal-dropdown');
        if (!drop.contains(e.target) && !e.target.closest('.nav-double-panel')) {
            closeCal();
        }
    });

    // reposition on scroll/resize
    function reposition() {
        if (!activeType) return;
        var card = document.getElementById('nav-'+activeType+'-card');
        var rect = card.getBoundingClientRect();
        var drop = document.getElementById('nav-cal-dropdown');
        var left = rect.left;
        if (left + 240 > window.innerWidth - 8) left = window.innerWidth - 248;
        drop.style.top  = (rect.bottom + 6) + 'px';
        drop.style.left = left + 'px';
    }
    window.addEventListener('scroll', reposition, true);
    window.addEventListener('resize', reposition);

    // init
    var today    = new Date(); today.setHours(0,0,0,0);
    var tomorrow = new Date(today.getTime() + 86400000);
    // Ưu tiên: URL params > sessionStorage > mặc định today/tomorrow
    (function() {
        var _p  = new URLSearchParams(window.location.search);
        var _ci = _p.get('checkin')  || sessionStorage.getItem('ks_checkin');
        var _co = _p.get('checkout') || sessionStorage.getItem('ks_checkout');
        if (_ci) { var d = new Date(_ci + 'T00:00:00'); checkinDate  = (!isNaN(d) && d >= today) ? d : today; }
        else { checkinDate = today; }
        if (_co) { var d = new Date(_co + 'T00:00:00'); checkoutDate = (!isNaN(d) && d > checkinDate) ? d : new Date(checkinDate.getTime()+86400000); }
        else { checkoutDate = new Date(checkinDate.getTime()+86400000); }
        // Lưu lại vào sessionStorage
        sessionStorage.setItem('ks_checkin',  toYMD(checkinDate));
        sessionStorage.setItem('ks_checkout', toYMD(checkoutDate));
    })();
    updateCard('checkin',  checkinDate);
    updateCard('checkout', checkoutDate);

    // Cập nhật nút guests từ form index.php (nếu có)
    function updateGuestsBtn() {
        var btn = document.getElementById('nav-guests-btn');
        if (!btn) return;
        var adult = document.querySelector('[name="adult"]') || document.querySelector('[name="adults"]');
        var child = document.querySelector('[name="children"]');
        if (adult) {
            var a = parseInt(adult.value) || 1;
            var c = child ? (parseInt(child.value) || 0) : 0;
            btn.textContent = '1 phòng, ' + (a + c) + ' khách';
        }
    }
    document.addEventListener('change', function(e) {
        if (e.target && (e.target.name==='adult'||e.target.name==='adults'||e.target.name==='children')) {
            updateGuestsBtn();
        }
    });
    setTimeout(updateGuestsBtn, 400);

    // Popup chon so khach
    // Doc params tu URL > sessionStorage > mac dinh
    var _urlParams = new URLSearchParams(window.location.search);
    var _gpAdult = (_urlParams.has('adult'))     ? (parseInt(_urlParams.get('adult'))     || 1) : (parseInt(sessionStorage.getItem('ks_adult'))    || 1);
    var _gpChild = (_urlParams.has('children')) ? (parseInt(_urlParams.get('children')) || 0) : (parseInt(sessionStorage.getItem('ks_children')) || 0);
    window._gpAdult = _gpAdult; window._gpChild = _gpChild;
    sessionStorage.setItem('ks_adult',    _gpAdult);
    sessionStorage.setItem('ks_children', _gpChild);
    // Cap nhat text nut ngay khi load
    (function() {
        var btn = document.getElementById('nav-guests-btn');
        if (btn) btn.textContent = '1 phòng, ' + (_gpAdult + _gpChild) + ' khách';
    })();

    window.openGuestsPopup = function(e) {
        if (e) e.preventDefault();
        var popup = document.getElementById('guestsPopup');
        var box   = document.getElementById('guestsPopupBox');
        var btn   = document.getElementById('nav-guests-btn');
        // Dung fixed nen lay rect truc tiep, khong cong scrollY
        var rect = btn.getBoundingClientRect();
        var top  = rect.bottom + 8;
        var left = Math.max(8, rect.right - 340);
        box.style.top  = top  + 'px';
        box.style.left = left + 'px';
        // Sync từ window override hoặc sessionStorage mỗi lần mở popup
        var _ss_a = parseInt(sessionStorage.getItem('ks_adult'));
        var _ss_c = parseInt(sessionStorage.getItem('ks_children'));
        if (window._gpAdult !== undefined) _gpAdult = window._gpAdult;
        else if (!isNaN(_ss_a)) _gpAdult = _ss_a;
        if (window._gpChild !== undefined) _gpChild = window._gpChild;
        else if (!isNaN(_ss_c)) _gpChild = _ss_c;
        document.getElementById('gp-adult').textContent = _gpAdult;
        document.getElementById('gp-child').textContent = _gpChild;
        popup.style.display = 'block';
    };

    window.closeGuestsPopup = function() {
        document.getElementById('guestsPopup').style.display = 'none';
    };

    window.closeGuestsPopupOutside = function(e) {
        if (e.target === document.getElementById('guestsPopup')) closeGuestsPopup();
    };

    window.gpChange = function(type, delta) {
        if (type === 'adult') {
            _gpAdult = Math.max(1, _gpAdult + delta);
            window._gpAdult = _gpAdult;
            document.getElementById('gp-adult').textContent = _gpAdult;
        } else {
            _gpChild = Math.max(0, _gpChild + delta);
            window._gpChild = _gpChild;
            document.getElementById('gp-child').textContent = _gpChild;
        }
    };

    // Format ngay theo local (tranh lech UTC)
    function fmtDate(d) {
        var y = d.getFullYear();
        var m = String(d.getMonth()+1).padStart(2,'0');
        var dd = String(d.getDate()).padStart(2,'0');
        return y+'-'+m+'-'+dd;
    }

    window.gpDone = function() {
        sessionStorage.setItem('ks_adult',    _gpAdult);
        sessionStorage.setItem('ks_children', _gpChild);
        window._gpAdult = _gpAdult;
        window._gpChild = _gpChild;
        closeGuestsPopup();
        // Cap nhat text nut
        var btn = document.getElementById('nav-guests-btn');
        if (btn) btn.textContent = '1 phòng, ' + (_gpAdult + _gpChild) + ' khách';
        var ci = checkinDate  ? fmtDate(checkinDate)  : '';
        var co = checkoutDate ? fmtDate(checkoutDate) : '';
        var url = 'rooms.php?check_availability&checkin=' + ci + '&checkout=' + co + '&adult=' + _gpAdult + '&children=' + _gpChild;
        window.location.href = url;
    };

    // keep updated past midnight
    setInterval(function() {
        var now = new Date(); now.setHours(0,0,0,0);
        if (checkinDate < now) {
            checkinDate  = now;
            checkoutDate = new Date(now.getTime() + 86400000);
            updateCard('checkin',  checkinDate);
            updateCard('checkout', checkoutDate);
        }
    }, 60000);
})();
</script>