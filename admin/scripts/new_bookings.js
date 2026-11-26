function confirm_deposit(booking_id) {
  if(!confirm("Xác nhận đã nhận được tiền cọc từ khách?")) return;

  let data = new FormData();
  data.append('confirm_deposit', '1');
  data.append('booking_id', booking_id);

  fetch('ajax/new_bookings.php', { method: 'POST', body: data })
    .then(r => r.text())
    .then(res => {
      if(res == 1) {
        alert('success', 'Đã xác nhận cọc thành công!');
        get_bookings();
      } else {
        alert('error', 'Thao tác thất bại!');
      }
    });
}

function get_bookings(search='') {
  let xhr = new XMLHttpRequest();
  xhr.open("POST","ajax/new_bookings.php",true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xhr.onload = function(){
    document.getElementById('table-data').innerHTML = this.responseText;
  }
  // ✅ Sửa: thêm =1
  xhr.send('get_bookings=1&search='+search);
}

function cancel_booking(id) {
  if(confirm("Bạn có chắc muốn huỷ đặt phòng này?")) {
    let data = new FormData();
    data.append('booking_id', id);
    data.append('cancel_booking', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST","ajax/new_bookings.php",true);
    xhr.onload = function() {
      if(this.responseText == 1){
        alert('success','Đã huỷ đặt phòng!');
        get_bookings();
      } else {
        alert('error','Thao tác thất bại!');
      }
    }
    xhr.send(data);
  }
}

function confirm_room(booking_id) {
    if(!confirm("Xác nhận đặt phòng này?")) return;

    let data = new FormData();
    data.append('assign_room', '1');
    data.append('booking_id', booking_id);

    fetch('ajax/new_bookings.php', { method: 'POST', body: data })
        .then(r => r.text())
        .then(res => {
            if(res == 1) {
                get_bookings();
                get_active_rooms();
            } else {
                alert('Thao tác thất bại!');
            }
        });
}

function closeAssignModal() {
    document.getElementById('assign-room').classList.remove('show');
}

function do_confirm_room() {
    let booking_id = document.getElementById('assign_booking_id').value;
    let room_no    = document.getElementById('room_no_select').value;

    if(room_no == '') {
        alert('Vui lòng chọn số phòng!');
        return;
    }

    let data = new FormData();
    data.append('assign_room', '1');
    data.append('booking_id', booking_id);
    data.append('room_no', room_no);

    fetch('ajax/new_bookings.php', { method: 'POST', body: data })
        .then(r => r.text())
        .then(res => {
            if(res == 1) {
                closeAssignModal();
                get_bookings();
                get_active_rooms();
            } else {
                alert('Thao tác thất bại!');
            }
        });
}

function get_active_rooms() {
  let xhr = new XMLHttpRequest();
  xhr.open('POST', 'ajax/new_bookings.php', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xhr.onload = function() {
    document.getElementById('active-rooms-data').innerHTML = this.responseText;
  };
  xhr.send('get_active_rooms=1');
}

let extend_room_form = document.getElementById('extend_room_form');
extend_room_form.addEventListener('submit', function(e) {
  e.preventDefault();
  let data = new FormData();
  data.append('extend_room', '');
  data.append('booking_id', extend_room_form.elements['booking_id'].value);
  data.append('new_checkin', extend_room_form.elements['new_checkin'].value);
  data.append('new_checkout', extend_room_form.elements['new_checkout'].value);

  let xhr = new XMLHttpRequest();
  xhr.open('POST', 'ajax/new_bookings.php', true);
  xhr.onload = function() {
    if(this.responseText == '1') {
      alert('success', 'Đã điều chỉnh ngày! Nếu có phát sinh thêm đêm, khoản phụ thu (chưa thanh toán) đã được tạo.');
      closeExtendModal();
      get_active_rooms();
    } else {
      alert('error', 'Thao tác thất bại!');
    }
  };
  xhr.send(data);
});

function confirm_checkout() {
  let booking_id = document.getElementById('checkout_booking_id').value;
  let data = new FormData();
  data.append('checkout_room', '');
  data.append('booking_id', booking_id);

  let xhr = new XMLHttpRequest();
  xhr.open('POST', 'ajax/new_bookings.php', true);
  xhr.onload = function() {
    if(this.responseText == '1') {
      alert('success', 'Đã trả phòng!');
      closeCheckoutModal();
      get_active_rooms();
    } else {
      alert('error', 'Thao tác thất bại!');
    }
  };
  xhr.send(data);
}

window.onload = function(){
  get_bookings();
  get_active_rooms();
}
// ── Auto-refresh mỗi 15 giây ──────────────────────────────
(function() {
  var INTERVAL = 15000;
  var indicator = null;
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
    indicator = el;
  }

  function tick() {
    countdown--;
    var cdEl = document.getElementById('ari-cd');
    if (cdEl) cdEl.textContent = countdown;
    if (countdown <= 0) {
      countdown = INTERVAL / 1000;
      // Chỉ reload nếu không có modal đang mở
      var modals = document.querySelectorAll('.modal.show');
      if (modals.length === 0) {
        var textEl = document.getElementById('ari-text');
        if (textEl) textEl.innerHTML = 'Đang cập nhật...';
        get_bookings(document.getElementById('search_input') ? document.getElementById('search_input').value : '');
        get_active_rooms();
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