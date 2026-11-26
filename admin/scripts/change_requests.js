let currentTab = 'pending';

function switchTab(status, btn) {
    currentTab = status;
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    loadRequests();
}

function loadRequests() {
    const search = document.getElementById('search-input').value;
    const tbody  = document.getElementById('table-data');
    tbody.innerHTML = '<tr><td colspan="10" style="text-align:center;padding:20px;">Đang tải...</td></tr>';

    let xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax/change_requests.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        tbody.innerHTML = this.responseText;
    };
    xhr.send('get_requests=1&status=' + encodeURIComponent(currentTab) + '&search=' + encodeURIComponent(search));
}

function loadPendingCount() {
    let xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax/change_requests.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        let n = parseInt(this.responseText.trim()) || 0;
        let badge = document.getElementById('pending-count');
        if(badge) badge.textContent = n;
    };
    xhr.send('count_pending=1');
}

function approveRequest(id) {
    if(!confirm('Duyệt yêu cầu này và cập nhật lịch đặt phòng?')) return;

    let xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax/change_requests.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        try {
            let res = JSON.parse(this.responseText);
            if(res.status == 1){
                alert(res.msg || 'Đã duyệt thành công!');
                loadRequests();
                loadPendingCount();
            } else {
                alert(res.msg || 'Không thể duyệt yêu cầu này!');
            }
        } catch(e) {
            alert('Lỗi hệ thống!');
        }
    };
    xhr.send('approve_request=1&request_id=' + encodeURIComponent(id));
}

// ── Modal từ chối ──
let pendingRejectId = 0;

function openRejectModal(id) {
    pendingRejectId = id;
    document.getElementById('reject_note').value = '';
    document.getElementById('rejectModal').classList.add('show');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.remove('show');
}

function confirmReject() {
    if(!pendingRejectId) return;
    let note = document.getElementById('reject_note').value.trim();

    let xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax/change_requests.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        try {
            let res = JSON.parse(this.responseText);
            if(res.status == 1){
                closeRejectModal();
                alert('Đã từ chối yêu cầu.');
                loadRequests();
                loadPendingCount();
            } else {
                alert('Không thể từ chối, vui lòng thử lại!');
            }
        } catch(e) {
            alert('Lỗi hệ thống!');
        }
    };
    xhr.send('reject_request=1&request_id=' + encodeURIComponent(pendingRejectId)
           + '&note=' + encodeURIComponent(note));
}

window.onload = function() {
    loadRequests();
    loadPendingCount();
};
// ── Auto-refresh mỗi 15 giây ──────────────────────────────
(function() {
  var INTERVAL = 15000;
  var countdown = INTERVAL / 1000;

  function createIndicator() {
    var el = document.createElement('div');
    el.id = 'auto-refresh-indicator';
    el.style.cssText = 'position:fixed;bottom:16px;left:16px;background:rgba(30,64,175,.9);color:#fff;font-size:12px;padding:6px 12px;border-radius:20px;z-index:9999;display:flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(0,0,0,.2);';
    el.innerHTML = '<span style="width:7px;height:7px;border-radius:50%;background:#4ade80;display:inline-block;animation:live-pulse 1.4s infinite;flex-shrink:0;"></span><span id="ari-text">Tự động cập nhật sau <b id="ari-cd">15</b>s</span>';
    var style = document.createElement('style');
    style.textContent = '@keyframes live-pulse{0%,100%{opacity:1}50%{opacity:.3}}';
    document.head.appendChild(style);
    document.body.appendChild(el);
  }

  function tick() {
    countdown--;
    var cdEl = document.getElementById('ari-cd');
    if (cdEl) cdEl.textContent = countdown;
    if (countdown <= 0) {
      countdown = INTERVAL / 1000;
      var modals = document.querySelectorAll('.modal.show');
      if (modals.length === 0) {
        var textEl = document.getElementById('ari-text');
        if (textEl) textEl.innerHTML = 'Đang cập nhật...';
        loadRequests();
        loadPendingCount();
        setTimeout(function() {
          if (textEl) textEl.innerHTML = 'Tự động cập nhật sau <b id="ari-cd">' + countdown + '</b>s';
        }, 800);
      }
    }
  }

  window.addEventListener('load', function() {
    createIndicator();
    setInterval(tick, 1000);
  });
})();