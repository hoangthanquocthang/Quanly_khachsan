<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once('inc/db_config.php');
if (isset($_SESSION['staff_id'])) {
    header('Location: trangchu.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng nhập Nhân Viên - DawnChill</title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --gold: #B88B4A;
  --gold-dark: #9A723A;
  --gold-light: #d4a464;
  --gold-pale: #f7efe0;
  --ink: #231a10;
  --ink-soft: #4e3f2f;
  --ink-muted: #7f6d5a;
  --cream: #faf7f1;
  --white: #ffffff;
  --border: #e6dac6;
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
  opacity: 0.25;
  pointer-events: none;
}

.corner { position: fixed; width: 90px; height: 90px; pointer-events: none; opacity: 0.3; }
.corner--tl { top: 28px; left: 28px; border-top: 1.5px solid var(--gold); border-left: 1.5px solid var(--gold); }
.corner--br { bottom: 28px; right: 28px; border-bottom: 1.5px solid var(--gold); border-right: 1.5px solid var(--gold); }

.ambient {
  position: fixed; top: -180px; left: 50%; transform: translateX(-50%);
  width: 700px; height: 700px;
  background: radial-gradient(circle, rgba(184,139,74,0.10) 0%, transparent 68%);
  pointer-events: none;
}

/* ── Card ── */
.wrapper {
  position: relative; z-index: 1;
  display: flex;
  width: 100%;
  max-width: 860px;
  min-height: 540px;
  border-radius: 14px;
  overflow: hidden;
  box-shadow:
    0 4px 14px rgba(138,100,44,0.08),
    0 24px 52px rgba(138,100,44,0.14),
    0 0 0 1px var(--border);
  animation: fadeUp 0.5s cubic-bezier(0.22,1,0.36,1) both;
}

@keyframes fadeUp {
  from { opacity:0; transform:translateY(20px) scale(0.99); }
  to   { opacity:1; transform:translateY(0) scale(1); }
}

/* ── LEFT PANEL ── */
.panel-left {
  width: 330px; flex-shrink: 0;
  background: linear-gradient(155deg, #8A642C 0%, #B88B4A 56%, #d4aa6a 100%);
  position: relative;
  display: flex; flex-direction: column;
  justify-content: flex-end;
  padding: 40px 36px;
  overflow: hidden;
}

.panel-left::before {
  content: '';
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse at 20% 15%, rgba(255,255,255,0.22) 0%, transparent 55%),
    radial-gradient(ellipse at 85% 90%, rgba(75,50,18,0.25) 0%, transparent 52%);
  pointer-events: none;
}

.logo-corner {
  position: absolute;
  top: 28px; left: 30px;
  z-index: 3;
  display: flex; align-items: center; gap: 10px;
}

.logo-corner img {
  width: 44px; height: auto;
  background: rgba(255,255,255,0.92);
  padding: 5px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(58,40,14,0.2);
}

.logo-corner-text { display: flex; flex-direction: column; gap: 2px; }
.logo-corner-name {
  font-size: 16px; font-weight: 800;
  color: #ffffff; line-height: 1.1;
}
.logo-corner-name em { color: #fff4d6; font-style: normal; }
.logo-corner-badge {
  font-size: 9px; letter-spacing: 2px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.88); font-weight: 600;
}

.monogram {
  position: absolute; top: 50%; left: 50%;
  transform: translate(-50%, -52%);
  font-size: 138px; font-weight: 800;
  color: rgba(255,255,255,0.12);
  line-height: 1; user-select: none;
  letter-spacing: -6px;
}

.tagline { position: relative; z-index: 1; }
.hotel-name {
  font-size: 32px; font-weight: 800;
  color: var(--white); line-height: 1.15;
  margin-bottom: 14px; letter-spacing: -0.3px;
}
.hotel-name em { color: #fff4d6; font-style: normal; }

.divider-orn {
  display: flex; align-items: center; gap: 8px;
  margin-bottom: 12px;
}
.divider-orn .dl { flex: 1; height: 1px; background: linear-gradient(90deg, rgba(255,255,255,0.7), transparent); }
.divider-orn .dl.r { background: linear-gradient(90deg, transparent, rgba(255,255,255,0.7)); }
.divider-orn .diamond {
  width: 6px; height: 6px;
  background: #fff4d6;
  transform: rotate(45deg); flex-shrink: 0;
}

.sub-text {
  font-size: 11px; letter-spacing: 2.5px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.92); font-weight: 600;
}

.year-badge {
  position: absolute; bottom: 40px; right: 34px;
  font-size: 11px; color: rgba(255,255,255,0.8);
  letter-spacing: 1.5px; font-weight: 600; z-index: 1;
}

/* ── RIGHT PANEL ── */
.panel-right {
  flex: 1; background: var(--white);
  padding: 40px 44px 36px;
  display: flex; flex-direction: column;
  justify-content: center;
  position: relative;
}

.panel-right::before {
  content: '';
  position: absolute; top: 0; left: 48px; right: 48px;
  height: 2px;
  background: linear-gradient(90deg, transparent, rgba(184,139,74,0.45), transparent);
  pointer-events: none;
}

.panel-right::after {
  content: '';
  position: absolute; bottom: -14px; right: -14px;
  width: 150px; height: 170px;
  background: url("../images/dawnchill-logo.png") center/contain no-repeat;
  opacity: 0.04; pointer-events: none; z-index: 0;
}

.panel-right > * { position: relative; z-index: 1; }

.form-header { margin-bottom: 22px; }
.header-eyebrow {
  display: inline-flex; align-items: center; gap: 8px;
  font-size: 11px; letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--gold-dark); font-weight: 700; margin-bottom: 8px;
}
.header-eyebrow::before,
.header-eyebrow::after {
  content: ''; display: inline-block;
  width: 16px; height: 1.5px;
  background: var(--gold); opacity: 0.6;
}
.form-header h2 {
  font-size: 28px; font-weight: 800;
  color: var(--ink); line-height: 1.2; letter-spacing: -0.4px;
}
.form-header .welcome {
  margin-top: 6px; font-size: 13px;
  color: var(--ink-muted); font-weight: 400; line-height: 1.5;
}

/* Role chips */
.role-section { margin-bottom: 20px; }
.role-section-label {
  font-size: 11px; letter-spacing: 1px;
  text-transform: uppercase;
  color: var(--ink-muted); font-weight: 700; margin-bottom: 8px;
}
.role-grid { display: flex; flex-wrap: wrap; gap: 8px; }
.role-chip {
  padding: 7px 14px; border-radius: 8px;
  font-size: 12.5px; font-weight: 600;
  cursor: pointer; user-select: none;
  border: 1.5px solid var(--border);
  color: var(--ink-soft); background: var(--cream);
  transition: all 0.17s ease;
}
.role-chip:hover {
  border-color: var(--gold); color: var(--gold-dark);
  background: var(--gold-pale); transform: translateY(-1px);
}
.role-chip.active {
  border-color: var(--gold); background: var(--gold);
  color: var(--white);
  box-shadow: 0 4px 12px rgba(184,139,74,0.28);
}

/* Inputs */
.form-group { margin-bottom: 15px; position: relative; }
.form-group label {
  display: block; font-size: 11.5px;
  letter-spacing: 0.6px; text-transform: uppercase;
  color: var(--ink-soft); font-weight: 700;
  margin-bottom: 6px; transition: color 0.17s;
}
.form-group:focus-within label { color: var(--gold-dark); }
.input-wrap { position: relative; }

.form-group input {
  width: 100%; padding: 12px 14px; padding-right: 44px;
  background: var(--cream); border: 1.5px solid var(--border);
  border-radius: 8px; color: var(--ink); font-size: 14px;
  font-family: inherit; outline: none;
  transition: border-color 0.17s, box-shadow 0.17s, background 0.17s;
}
.form-group input::placeholder { color: #b5a695; font-weight: 400; }
.form-group input:focus {
  border-color: var(--gold); background: var(--white);
  box-shadow: 0 0 0 3px rgba(184,139,74,0.16);
}

.toggle-pass {
  position: absolute; right: 12px; top: 50%;
  transform: translateY(-50%); background: none; border: none;
  cursor: pointer; padding: 4px; color: var(--ink-muted);
  display: flex; align-items: center; transition: color 0.15s; line-height: 1;
}
.toggle-pass:hover { color: var(--gold-dark); }
.toggle-pass svg {
  width: 17px; height: 17px; fill: none;
  stroke: currentColor; stroke-width: 1.6;
  stroke-linecap: round; stroke-linejoin: round;
}

.error-msg {
  display: none; align-items: center; gap: 8px;
  background: #fef2f2; border: 1px solid #fecaca;
  color: #b91c1c; border-radius: 8px;
  padding: 10px 14px; font-size: 13px; font-weight: 500;
  margin-bottom: 14px; animation: slideDown 0.2s ease;
}
.error-msg.show { display: flex; }

@keyframes slideDown {
  from { opacity:0; transform:translateY(-5px); }
  to   { opacity:1; transform:translateY(0); }
}
@keyframes shake {
  0%,100% { transform:translateX(0); }
  20% { transform:translateX(-6px); }
  40% { transform:translateX(6px); }
  60% { transform:translateX(-4px); }
  80% { transform:translateX(4px); }
}
.shake { animation: shake 0.4s cubic-bezier(0.36,0.07,0.19,0.97); }

/* Button */
.btn-login {
  width: 100%; padding: 13px; margin-top: 6px;
  background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
  border: none; border-radius: 8px;
  color: var(--white); font-size: 13px;
  font-family: inherit; font-weight: 700;
  letter-spacing: 1.4px; text-transform: uppercase;
  cursor: pointer; transition: all 0.2s ease;
  position: relative; overflow: hidden;
  box-shadow: 0 4px 14px rgba(184,139,74,0.32);
}
.btn-login:hover {
  background: linear-gradient(135deg, #c49654 0%, #8a642c 100%);
  box-shadow: 0 6px 20px rgba(184,139,74,0.42);
  transform: translateY(-1px);
}
.btn-login:active { transform: translateY(0); }
.btn-login.loading { pointer-events: none; opacity: 0.82; }

.btn-login span {
  position: relative; z-index: 1;
  display: flex; align-items: center; justify-content: center; gap: 8px;
}

.ripple {
  position: absolute; border-radius: 50%;
  background: rgba(255,255,255,0.28);
  transform: scale(0); animation: rippleAnim 0.5s linear; pointer-events: none;
}
@keyframes rippleAnim { to { transform: scale(4); opacity: 0; } }

.spinner {
  display: none; width: 14px; height: 14px;
  border: 2px solid rgba(255,255,255,0.35);
  border-top-color: #fff; border-radius: 50%;
  animation: spin 0.7s linear infinite; position: relative; z-index: 1;
}
@keyframes spin { to { transform: rotate(360deg); } }
.btn-login.loading .spinner { display: block; }
.btn-login.loading .btn-text { opacity: 0.8; }

.hint {
  margin-top: 16px; padding: 11px 14px;
  background: var(--cream);
  border-left: 3px solid var(--gold);
  border-radius: 0 8px 8px 0;
  display: flex; gap: 10px; align-items: flex-start;
}
.hint svg { flex-shrink:0; width:15px; height:15px; color:var(--gold-dark); margin-top:2px; }
.hint p { font-size: 12px; color: var(--ink-muted); line-height: 1.75; }
.hint b { color: var(--ink); font-weight: 700; }

.back-home {
  margin-top: 14px;
  text-align: center;
}
.back-home a {
  font-size: 12.5px;
  color: var(--gold-dark);
  text-decoration: none;
  font-weight: 600;
}
.back-home a:hover { text-decoration: underline; }

@media (max-width: 820px) {
  .wrapper { flex-direction: column; min-height: auto; max-width: 460px; }
  .panel-left { width: 100%; padding: 28px 24px 24px; min-height: 165px; }
  .monogram, .year-badge { display: none; }
  .logo-corner { position: static; margin-bottom: 14px; }
  .hotel-name { font-size: 24px; margin-bottom: 8px; }
  .panel-right { padding: 28px 24px; }
}
</style>
</head>
<body>
<div class="ambient"></div>
<div class="corner corner--tl"></div>
<div class="corner corner--br"></div>

<div class="wrapper">

  <!-- ═══ LEFT PANEL ═══ -->
  <div class="panel-left">
    <div class="logo-corner">
      <img src="../images/dawnchill-logo.png" alt="DawnChill Hotel">
      <div class="logo-corner-text">
        <div class="logo-corner-name">Dawn<em>Chill</em></div>
        <div class="logo-corner-badge">Hotel</div>
      </div>
    </div>

    <div class="monogram">DC</div>

    <div class="tagline">
      <div class="hotel-name">Dawn<em>Chill</em><br>Hotel</div>
      <div class="divider-orn">
        <div class="dl"></div>
        <div class="diamond"></div>
        <div class="dl r"></div>
      </div>
      <div class="sub-text">Cổng nhân viên</div>
    </div>

    <div class="year-badge">Est. 2024</div>
  </div>

  <!-- ═══ RIGHT PANEL ═══ -->
  <div class="panel-right">
    <div class="form-header">
      <div class="header-eyebrow">Nhân viên</div>
      <h2>Đăng nhập</h2>
      <p class="welcome">Chọn nhanh vị trí hoặc nhập tài khoản nhân viên để tiếp tục</p>
    </div>

    <div class="role-section">
      <div class="role-section-label">Chọn nhanh vị trí</div>
      <div class="role-grid">
        <button type="button" class="role-chip" data-user="quanly">Quản lý</button>
        <button type="button" class="role-chip" data-user="letan01">Lễ tân</button>
        <button type="button" class="role-chip" data-user="nhanvien01">Nhân viên</button>
        <button type="button" class="role-chip" data-user="beptruong">Bếp trưởng</button>
      </div>
    </div>

    <div class="error-msg" id="err-msg">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <span id="err-text">Tên đăng nhập hoặc mật khẩu không đúng</span>
    </div>

    <form id="staff-login-form" onsubmit="doLogin(event)" novalidate>
      <div class="form-group">
        <label for="inp-user">Tên đăng nhập</label>
        <div class="input-wrap">
          <input type="text" id="inp-user" placeholder="Nhập tên đăng nhập..." autocomplete="username" oninput="syncRoleChip()">
        </div>
      </div>

      <div class="form-group">
        <label for="inp-pass">Mật khẩu</label>
        <div class="input-wrap">
          <input type="password" id="inp-pass" placeholder="Nhập mật khẩu..." autocomplete="current-password">
          <button class="toggle-pass" type="button" onclick="togglePass()" aria-label="Hiện/ẩn mật khẩu">
            <svg id="eye-icon" viewBox="0 0 24 24">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login" id="btn-login">
        <span>
          <div class="spinner" id="spinner"></div>
          <span class="btn-text">Đăng nhập</span>
        </span>
      </button>
    </form>

    <div class="hint">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
      </svg>
      <p><b>Tài khoản mặc định:</b> quanly / letan01 / nhanvien01 / beptruong<br>
         Mật khẩu: <b>123456</b></p>
    </div>

    <div class="back-home">
      <a href="../index.php">← Quay lại trang chủ khách sạn</a>
    </div>
  </div>

</div>

<script>
const chips = document.querySelectorAll('.role-chip');
chips.forEach(chip => {
  chip.addEventListener('click', () => {
    chips.forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    document.getElementById('inp-user').value = chip.dataset.user || '';
    document.getElementById('err-msg').classList.remove('show');
    document.getElementById('inp-pass').focus();
  });
});

function syncRoleChip() {
  const val = document.getElementById('inp-user').value.trim().toLowerCase();
  chips.forEach(c => {
    const key = (c.dataset.user || '').replace(/\d+$/, '');
    c.classList.toggle('active', val.length > 0 && val.startsWith(key));
  });
}

let passVisible = false;
function togglePass() {
  passVisible = !passVisible;
  const inp = document.getElementById('inp-pass');
  const icon = document.getElementById('eye-icon');
  inp.type = passVisible ? 'text' : 'password';
  icon.innerHTML = passVisible
    ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
    : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
}

function addRipple(btn, e) {
  if (!e || typeof e.clientX !== 'number' || (e.clientX === 0 && e.clientY === 0)) return;
  const r = btn.getBoundingClientRect();
  const size = Math.max(r.width, r.height);
  const x = e.clientX - r.left - size/2;
  const y = e.clientY - r.top  - size/2;
  const rip = document.createElement('span');
  rip.className = 'ripple';
  rip.style.cssText = `width:${size}px;height:${size}px;left:${x}px;top:${y}px`;
  btn.appendChild(rip);
  setTimeout(() => rip.remove(), 600);
}

async function doLogin(e) {
  if (e) e.preventDefault();
  const username = document.getElementById('inp-user').value.trim();
  const password = document.getElementById('inp-pass').value.trim();
  if (!username || !password) {
    showErr('Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu');
    return;
  }
  const btn = document.getElementById('btn-login');
  addRipple(btn, e);
  btn.classList.add('loading');
  document.getElementById('spinner').style.display = 'block';
  const fd = new FormData();
  fd.append('login','1');
  fd.append('username',username);
  fd.append('password',password);
  try {
    const res = await fetch('ajax/auth.php',{method:'POST',body:fd}).then(r=>r.text());
    if (res.trim()==='success') {
      window.location.href='trangchu.php';
      return;
    } else if (res.trim()==='inactive') {
      showErr('Tài khoản đã bị vô hiệu hóa');
    } else {
      showErr('Tên đăng nhập hoặc mật khẩu không đúng');
    }
  } catch {
    showErr('Không thể kết nối máy chủ');
  }
  btn.classList.remove('loading');
  document.getElementById('spinner').style.display = 'none';
}

function shakeForm() {
  const w = document.querySelector('.wrapper');
  w.classList.remove('shake'); void w.offsetWidth; w.classList.add('shake');
  setTimeout(() => w.classList.remove('shake'), 500);
}

let errTimer = null;
function showErr(msg) {
  const el = document.getElementById('err-msg');
  document.getElementById('err-text').textContent = msg;
  el.classList.add('show');
  shakeForm();
  if (errTimer) clearTimeout(errTimer);
  errTimer = setTimeout(() => el.classList.remove('show'), 4500);
}
</script>
</body>
</html>
