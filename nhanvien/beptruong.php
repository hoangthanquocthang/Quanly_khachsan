<?php
require_once('inc/db_config.php');
staffLogin(['bep_truong']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Bếp Trưởng - DawnChill</title>
<?php include('inc/style.php'); ?>
</head>
<body>
<?php include('inc/sidebar.php'); ?>
<div id="main"><?php include('inc/topbar.php'); ?><div id="content">

  <!-- DASHBOARD -->
  <div class="panel active" id="panel-dashboard">
    <div class="panel-header"><h3>Bếp — Tổng quan</h3><p id="today-date"></p></div>
    <div class="stats-row" style="grid-template-columns:repeat(4,1fr)">
      <div class="stat-card stat-red"><div class="label">Đơn mới</div><div class="value" id="stat-new">—</div><div class="sub">chờ xác nhận</div></div>
      <div class="stat-card stat-amber"><div class="label">Đang nấu</div><div class="value" id="stat-preparing">—</div><div class="sub">chờ kiểm</div></div>
      <div class="stat-card stat-green"><div class="label">Đã giao</div><div class="value" id="stat-delivered">—</div><div class="sub">hôm nay</div></div>
      <div class="stat-card stat-green"><div class="label">Doanh thu</div><div class="value" id="stat-revenue">—</div><div class="sub">hôm nay</div></div>
    </div>
  </div>

  <!-- ĐƠN MỚI -->
  <div class="panel" id="panel-don-moi">
    <div class="panel-header"><h3>Đơn mới — Chờ xác nhận</h3><p>Xác nhận để bắt đầu nấu ngay</p></div>
    <div id="food-list-new"></div>
  </div>

  <!-- ĐANG NẤU -->
  <div class="panel" id="panel-dang-nau">
    <div class="panel-header"><h3>Đang nấu — Chờ kiểm</h3><p>Nấu xong, bấm Đã kiểm để nhân viên giao</p></div>
    <div id="food-list-preparing"></div>
  </div>

  <!-- TẤT CẢ -->
  <div class="panel" id="panel-tat-ca">
    <div class="panel-header"><h3>Tất cả đơn hôm nay</h3></div>
    <div class="toolbar">
      <input class="search-bar" placeholder="Tìm tên, số phòng..." oninput="loadAllOrders(this.value)">
      <select class="form-control" style="width:160px" onchange="loadAllOrders('',this.value)" id="filter-status">
        <option value="">Tất cả trạng thái</option>
        <option value="pending">Chờ xác nhận</option>
        <option value="preparing">Đang nấu</option>
        <option value="checked">Chờ giao</option>
        <option value="delivered">Đã giao</option>
        <option value="cancelled">Đã huỷ</option>
      </select>
    </div>
    <div class="table-wrap">
      <table><thead><tr><th>#</th><th>Đơn</th><th>Khách</th><th>Phòng</th><th>Món</th><th>Tổng</th><th>Trạng thái</th><th>Thời gian</th></tr></thead>
      <tbody id="tb-all"></tbody></table>
    </div>
  </div>

</div></div>
<div id="toast-area"></div>
<?php include('inc/script.php'); ?>
<script>
window.PANELS_CFG = {
  'dashboard':'Tổng quan',
  'don-moi':'Đơn mới',
  'dang-nau':'Đang nấu',
  'tat-ca':'Tất cả đơn',
};
const NAV_ITEMS = [
  {id:'dashboard', label:'Tổng quan'},
  {id:'don-moi',   label:'Đơn mới',    badge:'new'},
  {id:'dang-nau',  label:'Đang nấu',   badge:'prep'},
  {id:'tat-ca',    label:'Tất cả đơn'},
];
buildNav(NAV_ITEMS, PANELS_CFG);

const STATUS_LABEL = {
  pending:'Chờ xác nhận', preparing:'Đang nấu',
  checked:'Chờ giao', delivered:'Đã giao', cancelled:'Đã huỷ'
};
const STATUS_CLS = {
  pending:'badge-pending', preparing:'badge-preparing',
  checked:'badge-active', delivered:'badge-delivered', cancelled:'badge-cancelled'
};

function foodCard(r, showConfirmBtn, showCheckBtn) {
  const items = r.items.map(it=>`<div class="fc-item">• ${esc(it.name||it.item_name||'')} x${it.qty||it.quantity||1}</div>`).join('');
  return `<div class="food-card">
    <div class="fc-header">
      <div><div class="fc-id">#${r.id}</div><div class="fc-room">Phòng ${esc(r.room_no||'—')} — ${esc(r.uname||'')}</div></div>
      <span class="badge ${STATUS_CLS[r.status]||''}">${STATUS_LABEL[r.status]||r.status}</span>
    </div>
    <div class="fc-items">${items}</div>
    <div style="font-size:13px;color:#B88B4A;font-weight:600">Tổng: ${r.total_amount} VND</div>
    ${r.note?`<div class="fc-note">Ghi chú: ${esc(r.note)}</div>`:''}
    <div class="fc-time">${r.datentime}</div>
    ${showConfirmBtn ? `<button class="confirm-btn confirm-btn-confirm" onclick="confirmOrder(${r.id}, this)">Xác nhận — Bắt đầu nấu</button>` : ''}
    ${showCheckBtn   ? `<button class="confirm-btn confirm-btn-confirm" style="background:#0ea5e9" onclick="checkOrder(${r.id}, this)">Đã kiểm — Cho giao</button>` : ''}
  </div>`;
}

/* Xác nhận đơn → thẳng sang preparing (bỏ qua confirmed) */
async function confirmOrder(id, btn) {
  btn.disabled = true; btn.textContent = 'Đang xử lý...';
  const r = await postText({update_food_status:'', order_id: id, status: 'preparing'});
  if (r.trim() === '1') {
    toast('','Đã xác nhận!','Đơn chuyển sang Đang nấu','success');
    loadNewOrders(); loadPreparingOrders();
    if (activePanel === 'tat-ca') loadAllOrders('');
  } else {
    btn.disabled = false; btn.textContent = 'Xác nhận — Bắt đầu nấu';
    toast('','Lỗi','','info');
  }
}

/* Đã kiểm → checked, nhân viên giao */
async function checkOrder(id, btn) {
  btn.disabled = true; btn.textContent = 'Đang xử lý...';
  const r = await postText({update_food_status:'', order_id: id, status: 'checked'});
  if (r.trim() === '1') {
    toast('','Đã kiểm!','Nhân viên sẽ giao ngay','success');
    loadPreparingOrders();
    if (activePanel === 'tat-ca') loadAllOrders('');
  } else {
    btn.disabled = false; btn.textContent = 'Đã kiểm — Cho giao';
    toast('','Lỗi','','info');
  }
}

async function loadNewOrders() {
  const d = await post({get_food_orders:'', status:'pending', search:''});
  const container = document.getElementById('food-list-new');
  setBadge('new', d?.data?.length||0);
  setStat('stat-new', d?.data?.length||0);
  container.innerHTML = d?.data?.length
    ? d.data.map(r => foodCard(r, true, false)).join('')
    : '<div style="text-align:center;padding:60px;color:#475569"><div style="margin-top:12px">Không có đơn mới</div></div>';
}

async function loadPreparingOrders() {
  const d = await post({get_food_orders:'', status:'preparing', search:''});
  const container = document.getElementById('food-list-preparing');
  setBadge('prep', d?.data?.length||0);
  setStat('stat-preparing', d?.data?.length||0);
  container.innerHTML = d?.data?.length
    ? d.data.map(r => foodCard(r, false, true)).join('')
    : '<div style="text-align:center;padding:60px;color:#475569"><div style="margin-top:12px">Chưa có đơn đang nấu</div></div>';
}

async function loadAllOrders(s, st) {
  document.getElementById('tb-all').innerHTML = loadingRow(8);
  const status = st ?? document.getElementById('filter-status').value;
  const d = await post({get_food_orders:'', status, search: s||''});
  if (!d?.data?.length) { document.getElementById('tb-all').innerHTML = emptyRow(8,'','Chưa có đơn nào'); return; }
  document.getElementById('tb-all').innerHTML = d.data.map((r,i) => {
    const items = r.items.map(it=>`<small>${esc(it.name||it.item_name||'')} x${it.qty||1}</small>`).join('<br>');
    return `<tr>
      <td>${i+1}</td>
      <td><span class="badge badge-id">#${r.id}</span></td>
      <td>${esc(r.uname||'—')}</td>
      <td><span class="badge badge-active">P.${esc(r.room_no||'—')}</span></td>
      <td>${items}</td>
      <td>${r.total_amount}</td>
      <td><span class="badge ${STATUS_CLS[r.status]||''}">${STATUS_LABEL[r.status]||r.status}</span></td>
      <td><small>${r.datentime}</small></td>
    </tr>`;
  }).join('');
}

async function pollCounts() {
  const d = await post({get_counts:''});
  if (!d) return;
  checkAndNotify(d);
  if (activePanel === 'don-moi')  loadNewOrders();
  if (activePanel === 'dang-nau') loadPreparingOrders();
  if (activePanel === 'tat-ca')   loadAllOrders('');
  setStat('stat-new',       d.food_pending);
  setStat('stat-preparing', d.food_preparing);
  setStat('stat-revenue',   Number(d.food_revenue_today||0).toLocaleString('vi-VN') + ' VND');
  setBadge('new',  d.food_pending);
  setBadge('prep', d.food_preparing);
}

function onPanelSwitch(name) {
  if (name === 'don-moi')  loadNewOrders();
  if (name === 'dang-nau') loadPreparingOrders();
  if (name === 'tat-ca')   loadAllOrders('');
}

pollCounts();
loadNewOrders();
setInterval(pollCounts, 15000);
setInterval(() => {
  if (activePanel === 'don-moi')  loadNewOrders();
  if (activePanel === 'dang-nau') loadPreparingOrders();
}, 20000);
</script>
</body>
</html>
