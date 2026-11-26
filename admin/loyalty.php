<?php
  require('inc/essentials.php');
  require('inc/db_config.php');
  adminLogin();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DawnChill Admin - Hạng thành viên & Điểm</title>
  <?php require('inc/links.php'); ?>
  <style>
    body { background:#f8f9fa; font-family:Arial,sans-serif; margin:0; }
    #main-content { padding:24px; }
    h3 { margin-bottom:16px; }

    .stats-row { display:flex; gap:16px; flex-wrap:wrap; margin-bottom:24px; }
    .stat-card {
      flex:1 1 160px; background:#fff; border-radius:10px;
      padding:20px 18px; box-shadow:0 2px 8px rgba(0,0,0,.08);
      display:flex; flex-direction:column; gap:6px;
    }
    .stat-card .stat-icon { font-size:28px; }
    .stat-card .stat-val  { font-size:24px; font-weight:700; color:#1a1208; }
    .stat-card .stat-lbl  { font-size:13px; color:#888; }

    .card { background:#fff; border-radius:8px; margin-bottom:16px; box-shadow:0 2px 8px rgba(0,0,0,.1); overflow:hidden; }
    .card-body { padding:20px; }

    .toolbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; flex-wrap:wrap; gap:10px; }
    .toolbar h5 { margin:0; font-size:16px; }
    .form-control { padding:8px 10px; border:1px solid #ccc; border-radius:4px; outline:none; font-size:14px; }
    .form-control:focus { border-color:#B88B4A; }

    .table-responsive { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; min-width:800px; }
    th,td { padding:10px 12px; border:1px solid #dee2e6; text-align:center; vertical-align:middle; }
    thead tr { background:#343a40; color:#fff; }
    tbody tr:hover { background:#f9f5ef; }

    /* Modal */
    .modal-overlay {
      display:none; position:fixed; inset:0;
      background:rgba(0,0,0,.5); z-index:999;
      align-items:center; justify-content:center;
    }
    .modal-overlay.show { display:flex; }
    .modal-box {
      background:#fff; border-radius:12px; padding:28px;
      width:100%; max-width:480px; box-shadow:0 8px 30px rgba(0,0,0,.15);
      position:relative;
    }
    .modal-box h5 { margin:0 0 18px; font-size:17px; color:#1a1208; border-bottom:2px solid #B88B4A; padding-bottom:8px; }
    .modal-close { position:absolute; top:14px; right:18px; background:none; border:none; font-size:20px; cursor:pointer; color:#888; }
    .modal-close:hover { color:#dc3545; }
    .form-group { margin-bottom:14px; display:flex; flex-direction:column; gap:5px; }
    .form-group label { font-size:13px; font-weight:600; color:#555; }
    .form-group input, .form-group textarea, .form-group select {
      padding:9px 12px; border:1px solid #ddd; border-radius:6px;
      font-size:14px; font-family:inherit; outline:none;
    }
    .form-group input:focus, .form-group textarea:focus { border-color:#B88B4A; }
    .btn-gold {
      padding:10px 24px; background:linear-gradient(135deg,#B88B4A,#9a7035);
      color:#fff; border:none; border-radius:6px; cursor:pointer;
      font-size:14px; font-weight:600; font-family:inherit; transition:.2s;
    }
    .btn-gold:hover { opacity:.88; }

    /* History modal */
    .modal-box.wide { max-width:680px; }
    .hist-table { width:100%; border-collapse:collapse; font-size:13px; }
    .hist-table th { background:#f0f0f0; padding:8px; border:1px solid #eee; }
    .hist-table td { padding:8px; border:1px solid #eee; text-align:center; }

    /* Tier legend */
    .tier-legend { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; }
    .tier-badge {
      display:flex; align-items:center; gap:6px;
      background:#fff; border:1px solid #eee; border-radius:20px;
      padding:6px 14px; font-size:13px; font-weight:600;
      box-shadow:0 1px 4px rgba(0,0,0,.06);
    }
    .tier-dot { width:10px; height:10px; border-radius:50%; }
  </style>
</head>
<body>
  <?php require('inc/header.php'); ?>

  <div id="main-content">
    <h3>Hạng thành viên &amp; Điểm tích lũy</h3>

    <!-- Tier Legend -->
    <div class="tier-legend">
      <div class="tier-badge"><div class="tier-dot" style="background:#6c757d"></div> Member &nbsp;<small style="color:#aaa">0 – 999 điểm</small></div>
      <div class="tier-badge"><div class="tier-dot" style="background:#7a8fa6"></div> Silver &nbsp;<small style="color:#aaa">1.000 – 4.999 điểm</small></div>
      <div class="tier-badge"><div class="tier-dot" style="background:#B88B4A"></div> Gold &nbsp;<small style="color:#aaa">5.000 – 14.999 điểm</small></div>
      <div class="tier-badge"><div class="tier-dot" style="background:#5b6ee1"></div> Platinum &nbsp;<small style="color:#aaa">15.000+ điểm</small></div>
      <div class="tier-badge" style="border-color:#B88B4A;color:#B88B4A;">50.000₫ chi tiêu = 1 điểm &nbsp;|&nbsp; 1 điểm = 1.000₫ giảm giá</div>
    </div>

    <!-- Stat Cards -->
    <div class="stats-row" id="stats-row">
      <div class="stat-card"><div class="stat-val" id="s-users">—</div><div class="stat-lbl">Tổng thành viên</div></div>
      <div class="stat-card"><div class="stat-val" id="s-pts">—</div><div class="stat-lbl">Tổng điểm đang lưu hành</div></div>
      <div class="stat-card"><div class="stat-val" id="s-plat">—</div><div class="stat-lbl">Platinum</div></div>
      <div class="stat-card"><div class="stat-val" id="s-gold">—</div><div class="stat-lbl">Gold</div></div>
      <div class="stat-card"><div class="stat-val" id="s-silver">—</div><div class="stat-lbl">Silver</div></div>
      <div class="stat-card"><div class="stat-val" id="s-member">—</div><div class="stat-lbl">Member</div></div>
    </div>

    <!-- Users Table -->
    <div class="card">
      <div class="card-body">
        <div class="toolbar">
          <h5>Danh sách thành viên</h5>
          <input type="text" class="form-control" placeholder="Tìm theo tên hoặc email..." oninput="load_users(this.value)" style="max-width:300px;">
        </div>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Thành viên</th>
                <th>Email</th>
                <th>Điện thoại</th>
                <th>Hạng</th>
                <th>Điểm hiện có</th>
                <th>Tổng điểm tích</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody id="loyalty-users"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Điều chỉnh điểm -->
  <div class="modal-overlay" id="adjust-modal">
    <div class="modal-box">
      <button class="modal-close" onclick="close_modal('adjust-modal')">×</button>
      <h5>Điều chỉnh điểm thành viên</h5>
      <p style="margin:0 0 14px;font-size:13px;color:#555;">Thành viên: <strong id="adjust-name"></strong> &nbsp;|&nbsp; Điểm hiện có: <strong id="adjust-current"></strong></p>
      <input type="hidden" id="adjust-uid">
      <div class="form-group">
        <label>Thay đổi điểm (âm để trừ, dương để cộng)</label>
        <input type="number" id="adjust-delta" placeholder="Ví dụ: 500 hoặc -200">
      </div>
      <div class="form-group">
        <label>Ghi chú</label>
        <input type="text" id="adjust-note" placeholder="Lý do điều chỉnh..." value="Admin điều chỉnh">
      </div>
      <div style="display:flex;gap:10px;margin-top:6px;">
        <button class="btn-gold" onclick="do_adjust()">Xác nhận</button>
        <button onclick="close_modal('adjust-modal')" style="padding:10px 20px;border:1px solid #ddd;border-radius:6px;background:#fff;cursor:pointer;font-size:14px;">Huỷ</button>
      </div>
    </div>
  </div>

  <!-- Modal Lịch sử -->
  <div class="modal-overlay" id="history-modal">
    <div class="modal-box wide">
      <button class="modal-close" onclick="close_modal('history-modal')">×</button>
      <h5>Lịch sử điểm: <span id="hist-name"></span></h5>
      <div style="max-height:380px;overflow-y:auto;">
        <table class="hist-table">
          <thead><tr><th>Thời gian</th><th>Loại</th><th>Điểm</th><th>Ghi chú</th></tr></thead>
          <tbody id="hist-body"></tbody>
        </table>
      </div>
    </div>
  </div>

  <?php require('inc/scripts.php'); ?>
  <script>
    function load_users(search = '') {
      let xhr = new XMLHttpRequest();
      xhr.open('POST', 'ajax/loyalty.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function () {
        document.getElementById('loyalty-users').innerHTML = this.responseText;
      };
      xhr.send('get_loyalty_users&search=' + encodeURIComponent(search));
    }

    function load_stats() {
      let xhr = new XMLHttpRequest();
      xhr.open('POST', 'ajax/loyalty.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function () {
        try {
          let d = JSON.parse(this.responseText);
          document.getElementById('s-users').textContent  = d.total_users.toLocaleString();
          document.getElementById('s-pts').textContent    = d.total_pts.toLocaleString();
          document.getElementById('s-plat').textContent   = d.platinum;
          document.getElementById('s-gold').textContent   = d.gold;
          document.getElementById('s-silver').textContent = d.silver;
          document.getElementById('s-member').textContent = d.member;
        } catch(e) {}
      };
      xhr.send('get_loyalty_stats');
    }

    function open_adjust(uid, name, current) {
      document.getElementById('adjust-uid').value = uid;
      document.getElementById('adjust-name').textContent = name;
      document.getElementById('adjust-current').textContent = current.toLocaleString() + ' điểm';
      document.getElementById('adjust-delta').value = '';
      document.getElementById('adjust-modal').classList.add('show');
    }

    function do_adjust() {
      let uid   = document.getElementById('adjust-uid').value;
      let delta = parseInt(document.getElementById('adjust-delta').value);
      let note  = document.getElementById('adjust-note').value;
      if (isNaN(delta) || delta === 0) { alert('error', 'Vui lòng nhập số điểm!'); return; }
      let data = new FormData();
      data.append('adjust_points', '');
      data.append('user_id', uid);
      data.append('delta', delta);
      data.append('note', note);
      let xhr = new XMLHttpRequest();
      xhr.open('POST', 'ajax/loyalty.php', true);
      xhr.onload = function () {
        if (this.responseText == 1) {
          alert('success', 'Điều chỉnh điểm thành công!');
          close_modal('adjust-modal');
          load_users();
          load_stats();
        } else {
          alert('error', 'Có lỗi xảy ra!');
        }
      };
      xhr.send(data);
    }

    function open_history(uid, name) {
      document.getElementById('hist-name').textContent = name;
      document.getElementById('hist-body').innerHTML = '<tr><td colspan="4" style="color:#aaa;padding:12px;">Đang tải...</td></tr>';
      document.getElementById('history-modal').classList.add('show');
      let data = new FormData();
      data.append('get_user_history', '');
      data.append('user_id', uid);
      let xhr = new XMLHttpRequest();
      xhr.open('POST', 'ajax/loyalty.php', true);
      xhr.onload = function () {
        document.getElementById('hist-body').innerHTML = this.responseText;
      };
      xhr.send(data);
    }

    function close_modal(id) {
      document.getElementById(id).classList.remove('show');
    }

    window.onload = function () {
      load_users();
      load_stats();
    };
  </script>
</body>
</html>
