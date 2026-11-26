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
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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
  font-family: 'DM Sans', sans-serif;
  background: var(--cream);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

/* Subtle grid background */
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

/* Corner ornaments */
.corner { position: fixed; width: 90px; height: 90px; pointer-events: none; opacity: 0.3; }
.corner--tl { top: 36px; left: 36px; border-top: 1.5px solid var(--gold); border-left: 1.5px solid var(--gold); }
.corner--br { bottom: 36px; right: 36px; border-bottom: 1.5px solid var(--gold); border-right: 1.5px solid var(--gold); }

/* Ambient light blob */
.ambient {
  position: fixed; top: -180px; left: 50%; transform: translateX(-50%);
  width: 700px; height: 700px;
  background: radial-gradient(circle, rgba(184,139,74,0.07) 0%, transparent 68%);
  pointer-events: none;
}

/* ── Card ── */
.wrapper {
  position: relative; z-index: 1;
  display: flex;
  width: 860px;
  min-height: 540px;
  border-radius: 8px;
  overflow: hidden;
  box-shadow:
    0 1px 2px rgba(26,22,18,0.04),
    0 6px 14px rgba(26,22,18,0.07),
    0 28px 56px rgba(26,22,18,0.11),
    0 0 0 1px var(--border);
  animation: fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) both;
}

@keyframes fadeUp {
  from { opacity:0; transform:translateY(26px) scale(0.985); }
  to   { opacity:1; transform:translateY(0) scale(1); }
}

/* ═══════════════════════════
   LEFT PANEL
═══════════════════════════ */
.panel-left {
  width: 340px; flex-shrink: 0;
  background: linear-gradient(160deg, #4b3518 0%, #7a5828 58%, #a07638 100%);
  position: relative;
  display: flex; flex-direction: column;
  justify-content: flex-end;
  padding: 44px 40px;
  overflow: hidden;
}

/* Radial gold glow */
.panel-left::before {
  content: '';
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse at 20% 12%, rgba(184,139,74,0.20) 0%, transparent 52%),
    radial-gradient(ellipse at 80% 88%, rgba(184,139,74,0.11) 0%, transparent 48%);
  pointer-events: none;
}

/* Slow rotating shimmer */
.panel-left::after {
  content: '';
  position: absolute; top:-50%; left:-50%;
  width:200%; height:200%;
  background: conic-gradient(from 0deg at 50% 50%,
    transparent 0deg, rgba(184,139,74,0.025) 55deg, transparent 110deg);
  animation: slowspin 24s linear infinite;
  pointer-events: none;
}
@keyframes slowspin { to { transform: rotate(360deg); } }

/* ── Logo in top-left ── */
.logo-corner {
  position: absolute;
  top: 28px; left: 32px;
  z-index: 3;
  display: flex; align-items: center; gap: 10px;
}

.logo-corner img {
  width: 46px; height: auto;
  opacity: 0.88;
  filter: drop-shadow(0 2px 10px rgba(184,139,74,0.4));
  transition: opacity 0.25s, filter 0.25s;
}

.logo-corner:hover img {
  opacity: 1;
  filter: drop-shadow(0 3px 14px rgba(184,139,74,0.65));
}

.logo-corner-text {
  display: flex; flex-direction: column;
  gap: 1px;
}

.logo-corner-name {
  font-family: 'Cormorant Garamond', serif;
  font-size: 15px; font-weight: 600;
  color: rgba(255,255,255,0.88);
  line-height: 1;
  letter-spacing: 0.3px;
}

.logo-corner-name em { color: var(--gold-light); font-style: italic; }

.logo-corner-badge {
  font-size: 8.5px;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.72);
  font-weight: 400;
}

/* ── Big ghost monogram ── */
.monogram {
  position: absolute; top: 50%; left: 50%;
  transform: translate(-50%, -54%);
  font-family: 'Cormorant Garamond', serif;
  font-size: 152px; font-weight: 700;
  color: rgba(184,139,74,0.065);
  line-height: 1; user-select: none;
  letter-spacing: -6px;
  animation: breathe 7s ease-in-out infinite;
}
@keyframes breathe {
  0%,100% { opacity:.65; } 50% { opacity:1; }
}

/* ── Bottom tagline ── */
.tagline { position: relative; z-index: 1; }

.hotel-name {
  font-family: 'Cormorant Garamond', serif;
  font-size: 34px; font-weight: 600;
  color: var(--white); line-height: 1.05;
  margin-bottom: 16px; letter-spacing: 0.2px;
}
.hotel-name em { color: var(--gold-light); font-style: italic; }

.divider-orn {
  display: flex; align-items: center; gap: 8px;
  margin-bottom: 14px;
}
.divider-orn .dl {
  flex: 1; height: 1px;
  background: linear-gradient(90deg, rgba(184,139,74,0.5), transparent);
}
.divider-orn .dl.r {
  background: linear-gradient(90deg, transparent, rgba(184,139,74,0.5));
}
.divider-orn .diamond {
  width: 5px; height: 5px;
  background: var(--gold); opacity: 0.65;
  transform: rotate(45deg); flex-shrink: 0;
}

.sub-text {
  font-size: 10px; letter-spacing: 3.5px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.75); font-weight: 400;
}

.year-badge {
  position: absolute; bottom: 44px; right: 40px;
  font-size: 10px; color: rgba(255,255,255,0.55);
  letter-spacing: 2px; z-index: 1;
}

/* ═══════════════════════════
   RIGHT PANEL
═══════════════════════════ */
.panel-right {
  flex: 1; background: var(--white);
  padding: 48px 48px 44px;
  display: flex; flex-direction: column;
  justify-content: center;
  position: relative;
}

/* Gold accent top line */
.panel-right::before {
  content: '';
  position: absolute; top: 0; left: 52px; right: 52px;
  height: 2px;
  background: linear-gradient(90deg, transparent, rgba(184,139,74,0.35), transparent);
  pointer-events: none;
}

/* Watermark logo bottom-right */
.panel-right::after {
  content: '';
  position: absolute; bottom: -16px; right: -16px;
  width: 170px; height: 192px;
  background: url("../images/dawnchill-logo.png") center/contain no-repeat;
  opacity: 0.025; pointer-events: none; z-index: 0;
}

.panel-right > * { position: relative; z-index: 1; }

/* Form header */
.form-header { margin-bottom: 28px; }

.header-eyebrow {
  display: inline-flex; align-items: center; gap: 9px;
  font-size: 10px; letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--gold); font-weight: 600; margin-bottom: 10px;
}
.header-eyebrow::before,
.header-eyebrow::after {
  content: ''; display: inline-block;
  width: 18px; height: 1px;
  background: var(--gold); opacity: 0.45;
}

.form-header h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 38px; font-weight: 600;
  color: var(--ink); line-height: 1; letter-spacing: -0.5px;
}

.form-header .welcome {
  margin-top: 7px; font-size: 12px;
  color: var(--ink-muted); font-weight: 300;
  letter-spacing: 0.15px; line-height: 1.55;
}

/* Role chips */
.role-section { margin-bottom: 24px; }

.role-section-label {
  font-size: 10px; letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--ink-muted); font-weight: 500; margin-bottom: 10px;
}

.role-grid {
  display: flex; flex-wrap: wrap; gap: 7px;
}

.role-chip {
  padding: 7px 15px; border-radius: 3px;
  font-size: 12px; font-weight: 500;
  cursor: pointer; user-select: none;
  border: 1px solid var(--border);
  color: var(--ink-soft); background: var(--cream);
  transition: all 0.17s ease; letter-spacing: 0.3px;
}

.role-chip:hover {
  border-color: var(--gold); color: var(--gold);
  background: var(--gold-pale); transform: translateY(-1px);
  box-shadow: 0 3px 8px rgba(184,139,74,0.12);
}

.role-chip.active {
  border-color: var(--gold); background: var(--gold);
  color: var(--white);
  box-shadow: 0 4px 12px rgba(184,139,74,0.28);
  transform: translateY(-1px);
}

/* Inputs */
.form-group { margin-bottom: 16px; position: relative; }

.form-group label {
  display: block; font-size: 10px;
  letter-spacing: 1.8px; text-transform: uppercase;
  color: var(--ink-muted); font-weight: 500;
  margin-bottom: 7px; transition: color 0.17s;
}
.form-group:focus-within label { color: var(--gold); }

.input-wrap { position: relative; }

.form-group input {
  width: 100%; padding: 12px 16px; padding-right: 44px;
  background: var(--cream); border: 1px solid var(--border);
  border-radius: 3px; color: var(--ink); font-size: 14px;
  font-family: 'DM Sans', sans-serif; outline: none;
  transition: border-color 0.17s, box-shadow 0.17s, background 0.17s;
}
.form-group input::placeholder { color: #c8c0b8; font-weight: 300; }
.form-group input:focus {
  border-color: var(--gold); background: var(--white);
  box-shadow: 0 0 0 3px rgba(184,139,74,0.1);
}

/* Password toggle */
.toggle-pass {
  position: absolute; right: 12px; top: 50%;
  transform: translateY(-50%); background: none; border: none;
  cursor: pointer; padding: 4px; color: var(--ink-muted);
  display: flex; align-items: center; transition: color 0.15s; line-height: 1;
}
.toggle-pass:hover { color: var(--gold); }
.toggle-pass svg {
  width: 16px; height: 16px; fill: none;
  stroke: currentColor; stroke-width: 1.5;
  stroke-linecap: round; stroke-linejoin: round;
}

/* Error */
.error-msg {
  display: none; align-items: center; gap: 8px;
  background: #fef2f2; border: 1px solid #fecaca;
  color: #b91c1c; border-radius: 3px;
  padding: 9px 14px; font-size: 12.5px; margin-bottom: 14px;
  animation: slideDown 0.2s ease;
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
  width: 100%; padding: 13px; margin-top: 8px;
  background: var(--ink); border: none; border-radius: 3px;
  color: var(--white); font-size: 11.5px;
  font-family: 'DM Sans', sans-serif; font-weight: 600;
  letter-spacing: 2.8px; text-transform: uppercase;
  cursor: pointer; transition: all 0.22s ease;
  position: relative; overflow: hidden;
}

.btn-login::before {
  content: ''; position: absolute; inset: 0;
  background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
  opacity: 0; transition: opacity 0.22s;
}
.btn-login:hover::before { opacity: 1; }
.btn-login:hover {
  box-shadow: 0 6px 22px rgba(184,139,74,0.3);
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
  background: rgba(255,255,255,0.22);
  transform: scale(0); animation: rippleAnim 0.5s linear; pointer-events: none;
}
@keyframes rippleAnim { to { transform: scale(4); opacity: 0; } }

.spinner {
  display: none; width: 14px; height: 14px;
  border: 2px solid rgba(255,255,255,0.3);
  border-top-color: #fff; border-radius: 50%;
  animation: spin 0.7s linear infinite; position: relative; z-index: 1;
}
@keyframes spin { to { transform: rotate(360deg); } }
.btn-login.loading .spinner { display: block; }
.btn-login.loading .btn-text { opacity: 0.72; }

/* Hint */
.hint {
  margin-top: 16px; padding: 11px 14px;
  background: var(--cream);
  border-left: 2px solid var(--gold);
  border-radius: 0 3px 3px 0;
  display: flex; gap: 10px; align-items: flex-start;
}
.hint svg { flex-shrink:0; width:14px; height:14px; color:var(--gold); margin-top:1px; }
.hint p { font-size: 11px; color: var(--ink-muted); line-height: 1.95; }
.hint b { color: var(--ink-soft); font-weight: 600; }
</style>
</head>
<body>
<div class="ambient"></div>
<div class="corner corner--tl"></div>
<div class="corner corner--br"></div>

<div class="wrapper">

  <!-- ═══ LEFT PANEL ═══ -->
  <div class="panel-left">

    <!-- Logo: góc trái phía trên -->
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
      <div class="sub-text">Staff Portal</div>
    </div>

    <div class="year-badge">Est. 2024</div>
  </div>

  <!-- ═══ RIGHT PANEL ═══ -->
  <div class="panel-right">
    <div class="form-header">
      <div class="header-eyebrow">Nhân viên</div>
      <h2>Đăng nhập</h2>
      <p class="welcome">Chào mừng trở lại — vui lòng chọn vị trí và đăng nhập</p>
    </div>

    <div class="role-section">
      <div class="role-section-label">Vị trí</div>
      <div class="role-grid">
        <div class="role-chip">Quản lý</div>
        <div class="role-chip">Lễ tân</div>
        <div class="role-chip">Nhân viên</div>
        <div class="role-chip">Bếp trưởng</div>
      </div>
    </div>

    <div class="error-msg" id="err-msg">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <span id="err-text">Tên đăng nhập hoặc mật khẩu không đúng</span>
    </div>

    <div class="form-group">
      <label>Tên đăng nhập</label>
      <div class="input-wrap">
        <input type="text" id="inp-user" placeholder="Nhập tên đăng nhập..." autocomplete="username">
      </div>
    </div>

    <div class="form-group">
      <label>Mật khẩu</label>
      <div class="input-wrap">
        <input type="password" id="inp-pass" placeholder="Nhập mật khẩu..."
          autocomplete="current-password" onkeydown="if(event.key==='Enter')doLogin(event)">
        <button class="toggle-pass" type="button" onclick="togglePass()" aria-label="Hiện/ẩn mật khẩu">
          <svg id="eye-icon" viewBox="0 0 24 24">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </button>
      </div>
    </div>

    <button class="btn-login" id="btn-login" onclick="doLogin(event)">
      <span>
        <div class="spinner" id="spinner"></div>
        <span class="btn-text">Đăng nhập</span>
      </span>
    </button>

    <div class="hint">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
      </svg>
      <p><b>Tài khoản mặc định:</b><br>
         quanly / letan01 / nhanvien01 / beptruong<br>
         Mật khẩu: <b>123456</b></p>
    </div>
  </div>

</div>

<script>
document.querySelectorAll('.role-chip').forEach(chip => {
  chip.addEventListener('click', () => {
    document.querySelectorAll('.role-chip').forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    const map = {
      'Quản lý':'quanly','Lễ tân':'letan01',
      'Nhân viên':'nhanvien01','Bếp trưởng':'beptruong'
    };
    document.getElementById('inp-user').value = map[chip.textContent.trim()] || '';
    document.getElementById('inp-pass').focus();
  });
});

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
  const username = document.getElementById('inp-user').value.trim();
  const password = document.getElementById('inp-pass').value.trim();
  if (!username || !password) { shakeForm(); return; }
  const btn = document.getElementById('btn-login');
  if (e) addRipple(btn, e);
  btn.classList.add('loading');
  document.getElementById('spinner').style.display = 'block';
  const fd = new FormData();
  fd.append('login',''); fd.append('username',username); fd.append('password',password);
  try {
    const res = await fetch('ajax/auth.php',{method:'POST',body:fd}).then(r=>r.text());
    if (res.trim()==='success') window.location.href='trangchu.php';
    else if (res.trim()==='inactive') showErr('Tài khoản đã bị vô hiệu hoá');
    else showErr('Tên đăng nhập hoặc mật khẩu không đúng');
  } catch { showErr('Không thể kết nối máy chủ'); }
  btn.classList.remove('loading');
  document.getElementById('spinner').style.display = 'none';
}

function shakeForm() {
  const w = document.querySelector('.wrapper');
  w.classList.remove('shake'); void w.offsetWidth; w.classList.add('shake');
  setTimeout(() => w.classList.remove('shake'), 500);
}

function showErr(msg) {
  const el = document.getElementById('err-msg');
  document.getElementById('err-text').textContent = msg;
  el.classList.add('show'); shakeForm();
  setTimeout(() => el.classList.remove('show'), 4200);
}
</script>
</body>
</html>
