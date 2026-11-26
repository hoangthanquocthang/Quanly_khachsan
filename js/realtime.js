/**
 * realtime.js - Real-time polling cho DawnChill
 * Tự nhận biết: admin / khách hàng
 * Nhân viên dùng hệ thống pollCounts() riêng (nhanvien/inc/script.php)
 */
(function () {

  // ─── Toast ──────────────────────────────────────────────────────────
  function showToast(msg, type) {
    type = type || 'info';
    var colors = { success:'#198754', danger:'#dc3545', info:'#0d6efd', warning:'#fd7e14' };
    var bg = colors[type] || colors.info;

    var old = document.getElementById('rt-toast');
    if (old) old.remove();

    if (!document.getElementById('rt-style')) {
      var s = document.createElement('style');
      s.id = 'rt-style';
      s.textContent = '@keyframes rtIn{from{transform:translateX(110%);opacity:0}to{transform:translateX(0);opacity:1}}';
      document.head.appendChild(s);
    }

    var t = document.createElement('div');
    t.id = 'rt-toast';
    t.style.cssText = 'position:fixed;top:80px;right:25px;z-index:99999;background:' + bg +
      ';color:#fff;padding:14px 20px;border-radius:8px;font-size:14px;font-weight:600;' +
      'box-shadow:0 4px 16px rgba(0,0,0,0.25);display:flex;align-items:center;gap:12px;' +
      'min-width:260px;max-width:360px;animation:rtIn 0.3s ease-out;';
    t.innerHTML = '<span style="flex:1">' + msg + '</span>' +
      '<button onclick="this.parentElement.remove()" style="background:none;border:none;' +
      'color:#fff;font-size:20px;cursor:pointer;line-height:1;padding:0;">&times;</button>';

    document.body.appendChild(t);
    setTimeout(function () { if (t.parentElement) t.remove(); }, 4000);
  }

  // Expose để các trang khác dùng (vd: refund_bookings.js)
  window.showRealtimeToast = showToast;

  // ─── HTTP POST helper ────────────────────────────────────────────────
  var path = window.location.pathname;
  var isAdmin = path.indexOf('/admin/') >= 0;

  var apiUrl = isAdmin ? '../ajax/realtime_poll.php' : 'ajax/realtime_poll.php';

  function post(data, cb) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', apiUrl, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
      try { cb(JSON.parse(this.responseText)); } catch (e) {}
    };
    xhr.send(data);
  }

  // ─── ADMIN polling ───────────────────────────────────────────────────
  var _adminPrev = {};

  function pollAdmin() {
    post('admin_counts=1', function (d) {
      if (!d || d.error) return;

      // Cập nhật badge pending refund (trang refund_bookings)
      var el = document.getElementById('pending-count');
      if (el) el.innerText = d.pending_refunds;

      // Thông báo khi có yêu cầu hoàn tiền mới
      if (_adminPrev.pending_refunds !== undefined && d.pending_refunds > _adminPrev.pending_refunds) {
        showToast('Có yêu cầu hoàn tiền mới cần duyệt!', 'warning');
        if (typeof get_bookings === 'function') { get_bookings(); }
        if (typeof count_pending === 'function') { count_pending(); }
      }

      // Thông báo khi có đơn đặt phòng mới
      if (_adminPrev.new_bookings !== undefined && d.new_bookings > _adminPrev.new_bookings) {
        showToast('Có ' + d.new_bookings + ' đơn đặt phòng mới!', 'info');
      }

      _adminPrev = d;
    });
  }

  // ─── KHÁCH HÀNG polling ──────────────────────────────────────────────
  var _clientPrev = {};

  function pollClient() {
    post('client_notifications=1', function (d) {
      if (!d || d.error) return;

      // Thông báo check-in mới
      if (_clientPrev.new_checkins !== undefined && d.new_checkins > _clientPrev.new_checkins) {
        showToast('Phòng của bạn đã được check-in! Vui lòng ra quầy lễ tân.', 'success');
        if (path.indexOf('bookings.php') >= 0) {
          setTimeout(function () { window.location.reload(); }, 2500);
        }
      }

      // Thông báo hoàn tiền được duyệt
      if (_clientPrev.approved_refunds !== undefined && d.approved_refunds > _clientPrev.approved_refunds) {
        showToast('Yêu cầu hoàn tiền của bạn đã được duyệt!', 'success');
        if (path.indexOf('bookings.php') >= 0) {
          setTimeout(function () { window.location.reload(); }, 2500);
        }
      }

      // Thông báo bồi thường mới
      if (_clientPrev.unpaid_charges !== undefined && d.unpaid_charges > _clientPrev.unpaid_charges) {
        showToast('Có khoản bồi thường mới cần thanh toán!', 'danger');
        if (path.indexOf('bookings.php') >= 0) {
          setTimeout(function () { window.location.reload(); }, 2500);
        }
      }

      _clientPrev = d;
    });
  }

  // ─── Khởi động ───────────────────────────────────────────────────────
  function start() {
    if (isAdmin) {
      pollAdmin();
      setInterval(pollAdmin, 10000);
    } else {
      pollClient();
      setInterval(pollClient, 8000);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }

})();
