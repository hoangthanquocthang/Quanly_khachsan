<?php
  require('inc/essentials.php');
  require('inc/db_config.php');

  session_start();
  if((isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true)){
    redirect('dashboard.php');
  }
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DawnChill Admin - Đăng nhập</title>
    <?php require('inc/links.php'); ?>

    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    :root {
        --gold: #B88B4A;
        --gold-light: #d4a464;
        --gold-pale: #f5ead6;
        --ink: #1c1814;
        --ink-soft: #4a3f35;
        --ink-muted: #8a7e74;
        --cream: #faf8f5;
        --white: #ffffff;
        --border: #e8e0d5;
    }

    body {
        font-family: 'Be Vietnam Pro', 'Segoe UI', sans-serif;
        background: var(--cream);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
        position: relative;
        overflow-y: auto;
    }

    body::before {
        content: '';
        position: fixed;
        inset: 0;
        background-image:
            linear-gradient(90deg, var(--border) 1px, transparent 1px),
            linear-gradient(0deg, var(--border) 1px, transparent 1px);
        background-size: 60px 60px;
        opacity: 0.3;
        pointer-events: none;
    }

    .corner {
        position: fixed;
        width: 90px;
        height: 90px;
        pointer-events: none;
        opacity: 0.3;
    }

    .corner--tl {
        top: 36px;
        left: 36px;
        border-top: 1.5px solid var(--gold);
        border-left: 1.5px solid var(--gold);
    }

    .corner--br {
        bottom: 36px;
        right: 36px;
        border-bottom: 1.5px solid var(--gold);
        border-right: 1.5px solid var(--gold);
    }

    .ambient {
        position: fixed;
        top: -180px;
        left: 50%;
        transform: translateX(-50%);
        width: 700px;
        height: 700px;
        background: radial-gradient(circle, rgba(184, 139, 74, 0.07) 0%, transparent 68%);
        pointer-events: none;
    }

    /* ── Wrapper ── */
    .wrapper {
        position: relative;
        z-index: 1;
        display: flex;
        width: 820px;
        min-height: 500px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow:
            0 1px 2px rgba(26, 22, 18, 0.04),
            0 6px 14px rgba(26, 22, 18, 0.07),
            0 28px 56px rgba(26, 22, 18, 0.11),
            0 0 0 1px var(--border);
        animation: fadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(26px) scale(0.985);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* ── LEFT PANEL ── */
    .panel-left {
        width: 320px;
        flex-shrink: 0;
        background: linear-gradient(155deg, #8A642C 0%, #B88B4A 56%, #d4aa6a 100%);
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 44px 40px;
        overflow: hidden;
    }

    .panel-left::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse at 20% 12%, rgba(184, 139, 74, 0.20) 0%, transparent 52%),
            radial-gradient(ellipse at 80% 88%, rgba(184, 139, 74, 0.11) 0%, transparent 48%);
        pointer-events: none;
    }

    .panel-left::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(from 0deg at 50% 50%,
                transparent 0deg, rgba(184, 139, 74, 0.025) 55deg, transparent 110deg);
        animation: slowspin 24s linear infinite;
        pointer-events: none;
    }

    @keyframes slowspin {
        to {
            transform: rotate(360deg);
        }
    }

    .logo-corner {
        position: absolute;
        top: 28px;
        left: 32px;
        z-index: 3;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logo-corner-text {
        display: flex;
        flex-direction: column;
        gap: 1px;
    }

    .logo-corner-name {
        font-family: 'Be Vietnam Pro', sans-serif;
        font-size: 15px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.88);
        line-height: 1;
        letter-spacing: 0.3px;
    }

    .logo-corner-name em {
        color: var(--gold-light);
        font-style: italic;
    }

    .logo-corner-badge {
        font-size: 8.5px;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.72);
        font-weight: 400;
    }

    .monogram {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -54%);
        font-family: 'Be Vietnam Pro', sans-serif;
        font-size: 140px;
        font-weight: 700;
        color: rgba(184, 139, 74, 0.065);
        line-height: 1;
        user-select: none;
        letter-spacing: -6px;
        animation: breathe 7s ease-in-out infinite;
    }

    @keyframes breathe {

        0%,
        100% {
            opacity: .65;
        }

        50% {
            opacity: 1;
        }
    }

    .tagline {
        position: relative;
        z-index: 1;
    }

    .hotel-name {
        font-family: 'Be Vietnam Pro', sans-serif;
        font-size: 32px;
        font-weight: 600;
        color: var(--white);
        line-height: 1.05;
        margin-bottom: 16px;
        letter-spacing: 0.2px;
    }

    .hotel-name em {
        color: var(--gold-light);
        font-style: italic;
    }

    .divider-orn {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }

    .divider-orn .dl {
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, rgba(184, 139, 74, 0.5), transparent);
    }

    .divider-orn .dl.r {
        background: linear-gradient(90deg, transparent, rgba(184, 139, 74, 0.5));
    }

    .divider-orn .diamond {
        width: 5px;
        height: 5px;
        background: var(--gold);
        opacity: 0.65;
        transform: rotate(45deg);
        flex-shrink: 0;
    }

    .sub-text {
        font-size: 10px;
        letter-spacing: 3.5px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.28);
        font-weight: 300;
    }

    /* Admin badge on left panel */
    .admin-badge {
        position: absolute;
        top: 28px;
        right: 32px;
        z-index: 3;
        background: rgba(184, 139, 74, 0.15);
        border: 1px solid rgba(184, 139, 74, 0.3);
        border-radius: 3px;
        padding: 4px 10px;
        font-size: 9px;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--gold-light);
        font-weight: 500;
    }

    .year-badge {
        position: absolute;
        bottom: 44px;
        right: 40px;
        font-size: 10px;
        color: rgba(255, 255, 255, 0.15);
        letter-spacing: 2px;
        z-index: 1;
    }

    /* ── RIGHT PANEL ── */
    .panel-right {
        flex: 1;
        background: var(--white);
        padding: 48px 48px 44px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }

    .panel-right::before {
        content: '';
        position: absolute;
        top: 0;
        left: 52px;
        right: 52px;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(184, 139, 74, 0.35), transparent);
        pointer-events: none;
    }

    .panel-right>* {
        position: relative;
        z-index: 1;
    }

    .form-header {
        margin-bottom: 28px;
    }

    .header-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 10px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .header-eyebrow::before,
    .header-eyebrow::after {
        content: '';
        display: inline-block;
        width: 18px;
        height: 1px;
        background: var(--gold);
        opacity: 0.45;
    }

    .form-header h2 {
        font-family: 'Be Vietnam Pro', sans-serif;
        font-size: 38px;
        font-weight: 600;
        color: var(--ink);
        line-height: 1;
        letter-spacing: -0.5px;
    }

    .form-header .welcome {
        margin-top: 7px;
        font-size: 12px;
        color: var(--ink-muted);
        font-weight: 300;
        letter-spacing: 0.15px;
        line-height: 1.55;
    }

    /* ── Inputs ── */
    .form-group {
        margin-bottom: 16px;
        position: relative;
    }

    .form-group label {
        display: block;
        font-size: 10px;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        color: var(--ink-muted);
        font-weight: 500;
        margin-bottom: 7px;
        transition: color 0.17s;
    }

    .form-group:focus-within label {
        color: var(--gold);
    }

    /* Override the original .form-control fully */
    .login-form .form-control,
    .form-control {
        width: 100%;
        padding: 12px 16px !important;
        margin-bottom: 0 !important;
        background: var(--cream) !important;
        border: 1px solid var(--border) !important;
        border-radius: 3px !important;
        color: var(--ink) !important;
        font-size: 14px !important;
        font-family: 'DM Sans', sans-serif !important;
        outline: none !important;
        text-align: left !important;
        transition: border-color 0.17s, box-shadow 0.17s, background 0.17s !important;
    }

    .login-form .form-control::placeholder,
    .form-control::placeholder {
        color: #c8c0b8 !important;
        font-weight: 300 !important;
    }

    .login-form .form-control:focus,
    .form-control:focus {
        border-color: var(--gold) !important;
        background: var(--white) !important;
        box-shadow: 0 0 0 3px rgba(184, 139, 74, 0.1) !important;
    }

    /* ── Button ── */
    .btn-login {
        width: 100%;
        padding: 13px;
        margin-top: 8px;
        background: linear-gradient(135deg, var(--gold) 0%, #9A723A 100%) !important;
        border: none !important;
        border-radius: 8px !important;
        color: var(--white) !important;
        font-size: 13px !important;
        font-family: 'Be Vietnam Pro', sans-serif !important;
        font-weight: 700 !important;
        letter-spacing: 1.4px !important;
        text-transform: uppercase !important;
        cursor: pointer !important;
        transition: all 0.22s ease !important;
        position: relative !important;
        overflow: hidden !important;
        box-shadow: 0 4px 14px rgba(184, 139, 74, 0.32) !important;
    }

    .btn-login::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
        opacity: 0;
        transition: opacity 0.22s;
    }

    .btn-login:hover::before {
        opacity: 1;
    }

    .btn-login:hover {
        box-shadow: 0 6px 22px rgba(184, 139, 74, 0.3) !important;
        transform: translateY(-1px) !important;
    }

    .btn-login:active {
        transform: translateY(0) !important;
    }

    .btn-login span {
        position: relative;
        z-index: 1;
    }

    /* Override any old .btn styles that might conflict */
    .login-form .btn {
        display: block;
        width: 100%;
    }

    /* ── Security note ── */
    .security-note {
        margin-top: 20px;
        padding: 11px 14px;
        background: var(--cream);
        border-left: 2px solid var(--gold);
        border-radius: 0 3px 3px 0;
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .security-note svg {
        flex-shrink: 0;
        width: 14px;
        height: 14px;
        color: var(--gold);
        margin-top: 1px;
    }

    .security-note p {
        font-size: 11px;
        color: var(--ink-muted);
        line-height: 1.7;
    }

    .security-note b {
        color: var(--ink-soft);
        font-weight: 600;
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        20% {
            transform: translateX(-6px);
        }

        40% {
            transform: translateX(6px);
        }

        60% {
            transform: translateX(-4px);
        }

        80% {
            transform: translateX(4px);
        }
    }

    .shake {
        animation: shake 0.4s cubic-bezier(0.36, 0.07, 0.19, 0.97);
    }
    </style>
</head>

<body>

    <div class="ambient"></div>
    <div class="corner corner--tl"></div>
    <div class="corner corner--br"></div>

    <div class="wrapper login-form">

        <!-- LEFT PANEL -->
        <div class="panel-left">
            <div class="logo-corner">
                <div class="logo-corner-text">
                    <div class="logo-corner-name">Dawn<em>Chill</em></div>
                    <div class="logo-corner-badge">Hotel</div>
                </div>
            </div>

            <div class="admin-badge">Admin</div>
            <div class="monogram">DC</div>

            <div class="tagline">
                <div class="hotel-name">Dawn<em>Chill</em><br>Hotel</div>
                <div class="divider-orn">
                    <div class="dl"></div>
                    <div class="diamond"></div>
                    <div class="dl r"></div>
                </div>
                <div class="sub-text">Admin Portal</div>
            </div>

            <div class="year-badge">Est. 2024</div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="panel-right">
            <form method="POST">
                <div class="form-header">
                    <div class="header-eyebrow">Quản trị viên</div>
                    <h2>Đăng nhập</h2>
                    <p class="welcome">Khu vực dành riêng — vui lòng xác thực để tiếp tục</p>
                </div>

                <div class="form-group">
                    <label>Tên quản trị viên</label>
                    <input name="admin_name" required type="text" class="form-control"
                        placeholder="Nhập tên quản trị viên...">
                </div>

                <div class="form-group">
                    <label>Mật khẩu</label>
                    <input name="admin_pass" required type="password" class="form-control"
                        placeholder="Nhập mật khẩu...">
                </div>

                <button name="login" type="submit" class="btn btn-login">
                    <span>Đăng nhập</span>
                </button>

                <div class="security-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <p><b>Khu vực bảo mật.</b><br>Chỉ dành cho quản trị viên được cấp quyền truy cập hệ thống.</p>
                </div>
            </form>
        </div>

    </div>

    <?php 
if(isset($_POST['login']))
{
  $frm_data = filteration($_POST);

  $query = "SELECT * FROM `admin_cred` WHERE `admin_name`=? AND `admin_pass`=?";
  $values = [$frm_data['admin_name'],$frm_data['admin_pass']];

  $res = select($query,$values,"ss");
  if($res->num_rows==1){
    $row = mysqli_fetch_assoc($res);
    $_SESSION['adminLogin'] = true;
    $_SESSION['adminId'] = $row['sr_no'];
    redirect('dashboard.php');
  }
  else{
    alert('error','Đăng nhập thất bại!');
  }
}
?>

    <?php require('inc/scripts.php') ?>

    <script>
    // Shake on failed login if alert fired
    document.addEventListener('DOMContentLoaded', function() {
        const wrapper = document.querySelector('.wrapper');
        // Listen for SweetAlert or any error — add shake class briefly
        const observer = new MutationObserver(function() {
            wrapper.classList.add('shake');
            setTimeout(() => wrapper.classList.remove('shake'), 500);
        });
        const errorEl = document.querySelector('.swal2-container, .alert-danger');
        if (errorEl) observer.observe(errorEl, {
            attributes: true,
            childList: true
        });
    });
    </script>

</body>

</html>