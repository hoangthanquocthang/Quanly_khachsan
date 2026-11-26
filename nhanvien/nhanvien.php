<?php
require_once('inc/db_config.php');
staffLogin(['nhan_vien']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Nhân Viên - DawnChill</title>
<?php include('inc/style.php'); ?>
</head>
<body>
<?php include('inc/sidebar.php'); ?>
<div id="main"><?php include('inc/topbar.php'); ?><div id="content">

  <!-- DASHBOARD -->
  <div class="panel active" id="panel-dashboard">
    <div class="panel-header"><h3>Ca làm việc của bạn</h3><p id="today-date"></p></div>
    <div class="stats-row" style="grid-template-columns:repeat(3,1fr);margin-bottom:18px">
      <div class="stat-card stat-amber"><div class="label">Chờ dọn</div><div class="value" id="stat-pending">—</div></div>
      <div class="stat-card stat-blue"><div class="label">Đang dọn</div><div class="value" id="stat-inprog">—</div></div>
      <div class="stat-card stat-green"><div class="label">Xong hôm nay</div><div class="value" id="stat-done">—</div></div>
    </div>
    <div class="stats-row" style="grid-template-columns:repeat(2,1fr)">
      <div class="stat-card stat-purple" style="--c:#7c3aed"><div class="label">Chờ giao món</div><div class="value" id="stat-checked">—</div><div class="sub">bếp trưởng đã kiểm</div></div>
      <div class="stat-card stat-blue"><div class="label">Đang giao</div><div class="value" id="stat-delivering">—</div><div class="sub">đã nhận từ bếp</div></div>
      <div class="stat-card stat-green"><div class="label">Đã giao hôm nay</div><div class="value" id="stat-delivered">—</div></div>
    </div>
  </div>

  <!-- DỌN PHÒNG -->
  <div class="panel" id="panel-can-don">
    <div class="panel-header"><h3>Phòng cần dọn</h3><p>Nhận task và cập nhật tiến độ</p></div>
    <div id="task-list-pending"></div>
  </div>

  <div class="panel" id="panel-da-xong">
    <div class="panel-header"><h3>Đã hoàn thành hôm nay</h3></div>
    <div class="table-wrap">
      <table><thead><tr><th>#</th><th>Số phòng</th><th>Loại phòng</th><th>Bắt đầu dọn</th><th>Hoàn thành</th></tr></thead>
      <tbody id="tb-done"></tbody></table>
    </div>
  </div>

  <!-- GIAO MÓN -->
  <div class="panel" id="panel-cho-giao">
    <div class="panel-header"><h3>Chờ giao món</h3><p>Bếp trưởng đã kiểm — mang ra cho khách</p></div>
    <div id="food-list-checked"></div>
  </div>

  <!-- ĐANG GIAO -->
  <div class="panel" id="panel-dang-giao">
    <div class="panel-header"><h3>Đang giao món</h3><p>Đã nhận từ bếp — đang mang đến phòng khách</p></div>
    <div id="food-list-delivering"></div>
  </div>

  <div class="panel" id="panel-da-giao">
    <div class="panel-header"><h3>Đã giao món hôm nay</h3></div>
    <div id="food-list-done"></div>
  </div>

</div></div>
<div id="toast-area"></div>
<?php include('inc/script.php'); ?>
<script>
window.PANELS_CFG = {
  'dashboard':'Tổng quan',
  'can-don':'Phòng cần dọn',
  'da-xong':'Phòng đã hoàn thành',
  'cho-giao':'Chờ giao món',
  'dang-giao':'Đang giao món',
  'da-giao':'Đã giao món',
};
const NAV_ITEMS = [
  {id:'dashboard',  label:'Tổng quan'},
  {id:'can-don',    label:'Phòng cần dọn', badge:'pending'},
  {id:'da-xong',    label:'Phòng đã xong'},
  {id:'cho-giao',   label:'Chờ giao món',  badge:'checked'},
  {id:'dang-giao',  label:'Đang giao món', badge:'delivering'},
  {id:'da-giao',    label:'Đã giao món'},
];
buildNav(NAV_ITEMS, PANELS_CFG);

/* ========== DỌN PHÒNG ========== */
async function loadTasks() {
  const d = await post({get_cleaning_tasks:'', status:''});
  const all     = d?.data || [];
  const pending = all.filter(r => r.status === 'pending');
  const inprog  = all.filter(r => r.status === 'in_progress');
  const active  = [...pending, ...inprog];
  const done    = all.filter(r => r.status === 'done');

  setStat('stat-pending', pending.length);
  setStat('stat-inprog',  inprog.length);
  setStat('stat-done',    done.length);
  setBadge('pending', active.length);

  const container = document.getElementById('task-list-pending');
  if (!active.length) {
    container.innerHTML = '<div style="text-align:center;padding:60px;color:#475569"><div style="margin-top:12px;font-size:15px">Tất cả phòng đã sạch!</div></div>';
  } else {
    container.innerHTML = active.map(r => {
      const isInProg = r.status === 'in_progress';
      if (!isInProg) {
        return `<div class="task-card">
          <div class="tc-room">Phòng <b>${esc(r.room_no)}</b> <small style="color:#64748b;font-size:13px">${esc(r.room_name||'')}</small></div>
          <div class="tc-time">Yêu cầu lúc: ${r.created_at}</div>
          <div class="tc-actions">
            <button class="btn btn-info btn-sm" onclick="startCleaning(${r.id}, this)">Bắt đầu dọn</button>
            <span class="badge badge-pending" style="margin-left:auto">Chờ dọn</span>
          </div>
        </div>`;
      } else {
        return `<div class="task-card" style="border-left:4px solid #B88B4A;">
          <div class="tc-room">Phòng <b>${esc(r.room_no)}</b> <small style="color:#64748b;font-size:13px">${esc(r.room_name||'')}</small></div>
          <div class="tc-time">Yêu cầu lúc: ${r.created_at}</div>
          <div class="tc-actions">
            <button class="btn btn-success btn-sm" onclick="finishCleaning(${r.id}, this)">Đã dọn xong</button>
            <span class="badge badge-confirmed" style="margin-left:auto">Đang dọn</span>
          </div>
        </div>`;
      }
    }).join('');
  }

  document.getElementById('tb-done').innerHTML = done.length
    ? done.map((r,i) => `<tr>
        <td>${i+1}</td>
        <td><b>${esc(r.room_no)}</b></td>
        <td>${esc(r.room_name||'—')}</td>
        <td><small>${r.created_at}</small></td>
        <td><small style="color:#4ade80">${r.done_at||'—'}</small></td>
      </tr>`).join('')
    : `<tr><td colspan="5" class="empty-msg">Chưa hoàn thành phòng nào hôm nay</td></tr>`;
}

async function startCleaning(id, btn) {
  btn.disabled = true; btn.textContent = 'Đang xử lý...';
  const r = await postText({update_cleaning:'', task_id: id, status: 'in_progress'});
  if (r.trim() === '1') { toast('','Bắt đầu dọn!','Nhấn "Đã dọn xong" khi hoàn thành','info'); loadTasks(); }
  else { btn.disabled = false; btn.textContent = 'Bắt đầu dọn'; }
}

async function finishCleaning(id, btn) {
  btn.disabled = true; btn.textContent = 'Đang cập nhật...';
  const r = await postText({update_cleaning:'', task_id: id, status: 'done'});
  if (r.trim() === '1') { toast('','Dọn xong!','Phòng đã mở lại — khách có thể đặt ngay','success'); loadTasks(); }
  else { btn.disabled = false; btn.textContent = 'Đã dọn xong'; }
}

/* ========== GIAO MÓN ========== */
function makeFoodCard(r, mode) {
  // mode: 'checked' = chờ nhận, 'delivering' = đang giao
  const items = r.items.map(it=>`<div class="fc-item">• ${esc(it.name||it.item_name||'')} x${it.qty||it.quantity||1}</div>`).join('');
  let collectHtml = '';
  if (r.payment_method === 'cod' && r.payment_status !== 'paid') {
    collectHtml = `<div style="margin-top:8px;padding:6px 10px;background:#fef3c7;border-radius:6px;font-size:13px;font-weight:600;color:#92400e;">Thu khi giao: ${r.total_amount} VND (Tiền mặt)</div>`;
  } else {
    collectHtml = `<div style="margin-top:8px;padding:6px 10px;background:#d1fae5;border-radius:6px;font-size:13px;font-weight:600;color:#065f46;">Thu: 0đ (Đã thanh toán)</div>`;
  }
  const actionBtn = (mode === 'checked')
    ? `<button class="confirm-btn" style="background:#7c3aed" onclick="markReceived(${r.id}, this)">Nhận món từ bếp</button>`
    : `<button class="confirm-btn confirm-btn-deliver" onclick="markDelivered(${r.id}, this)">Đã giao cho khách</button>`;
  const statusBadge = (mode === 'checked')
    ? `<span class="badge badge-active">Chờ giao</span>`
    : `<span class="badge badge-confirmed" style="background:#7c3aed">Đang giao</span>`;
  return `<div class="food-card">
    <div class="fc-header">
      <div><div class="fc-id">#${r.id}</div><div class="fc-room">Phòng ${esc(r.room_no||'—')} — ${esc(r.uname||'')}</div></div>
      ${statusBadge}
    </div>
    <div class="fc-items">${items}</div>
    <div style="font-size:13px;color:#B88B4A;font-weight:600">Tổng: ${r.total_amount} VND</div>
    ${collectHtml}
    ${r.note?`<div class="fc-note">Ghi chú: ${esc(r.note)}</div>`:''}
    <div class="fc-time">${r.datentime}</div>
    ${actionBtn}
  </div>`;
}

async function loadCheckedOrders() {
  const d = await post({get_food_orders:'', status:'checked', search:''});
  const container = document.getElementById('food-list-checked');
  const count = d?.data?.length || 0;
  setBadge('checked', count);
  setStat('stat-checked', count);
  container.innerHTML = count
    ? d.data.map(r => makeFoodCard(r, 'checked')).join('')
    : '<div style="text-align:center;padding:60px;color:#475569"><div style="margin-top:12px">Chưa có đơn nào chờ giao</div></div>';
}

async function loadDeliveringOrders() {
  const d = await post({get_food_orders:'', status:'delivering', search:''});
  const container = document.getElementById('food-list-delivering');
  const count = d?.data?.length || 0;
  setBadge('delivering', count);
  setStat('stat-delivering', count);
  container.innerHTML = count
    ? d.data.map(r => makeFoodCard(r, 'delivering')).join('')
    : '<div style="text-align:center;padding:60px;color:#475569"><div style="margin-top:12px">Chưa có đơn nào đang giao</div></div>';
}

async function markReceived(id, btn) {
  btn.disabled = true; btn.textContent = 'Đang xử lý...';
  const r = await postText({update_food_status:'', order_id: id, status: 'delivering'});
  if (r.trim() === '1') {
    toast('','Đã nhận món!','Mang đến phòng khách ngay nhé','info');
    loadCheckedOrders(); loadDeliveringOrders();
  } else { btn.disabled = false; btn.textContent = 'Nhận món từ bếp'; toast('','Lỗi','','info'); }
}

async function loadDoneOrders() {
  const d = await post({get_food_orders:'', status:'delivered', search:''});
  const container = document.getElementById('food-list-done');
  setStat('stat-delivered', d?.data?.length || 0);
  container.innerHTML = d?.data?.length
    ? d.data.map(r=>`<div class="food-card" style="opacity:.7">
        <div class="fc-header">
          <div><div class="fc-id">#${r.id}</div><div class="fc-room">Phòng ${esc(r.room_no||'—')}</div></div>
          <span class="badge badge-delivered">Đã giao</span>
        </div>
        <div style="font-size:13px;color:#B88B4A">Tổng: ${r.total_amount} VND</div>
        <div class="fc-time">${r.datentime}</div>
      </div>`).join('')
    : '<div style="text-align:center;padding:40px;color:#475569">Chưa giao đơn nào hôm nay</div>';
}

async function markDelivered(id, btn) {
  btn.disabled = true; btn.textContent = 'Đang cập nhật...';
  const r = await postText({update_food_status:'', order_id: id, status: 'delivered'});
  if (r.trim() === '1') { toast('','Đã giao!','','success'); loadDeliveringOrders(); loadDoneOrders(); }
  else { btn.disabled = false; btn.textContent = 'Đã giao cho khách'; toast('','Lỗi','','info'); }
}

/* ========== POLL ========== */
async function pollCounts() {
  const d = await post({get_counts:''});
  if (!d) return;
  checkAndNotify(d);
  if (activePanel === 'can-don' || activePanel === 'da-xong') loadTasks();
  if (activePanel === 'cho-giao')  loadCheckedOrders();
  if (activePanel === 'dang-giao') loadDeliveringOrders();
  if (activePanel === 'da-giao')   loadDoneOrders();
  setStat('stat-pending', d.cleaning_pending);
  setStat('stat-inprog',  d.cleaning_inprogress);
  setBadge('pending', (d.cleaning_pending||0) + (d.cleaning_inprogress||0));
  setBadge('checked', d.food_checked);
  setStat('stat-checked', d.food_checked);
  setBadge('delivering', d.food_delivering ?? 0);
  setStat('stat-delivering', d.food_delivering ?? 0);
}

function onPanelSwitch(name) {
  if (name === 'can-don' || name === 'da-xong') loadTasks();
  if (name === 'cho-giao')  loadCheckedOrders();
  if (name === 'dang-giao') loadDeliveringOrders();
  if (name === 'da-giao')   loadDoneOrders();
}

pollCounts();
loadTasks();
loadCheckedOrders();
loadDeliveringOrders();
setInterval(pollCounts, 15000);
setInterval(() => {
  if (activePanel === 'can-don') loadTasks();
  if (activePanel === 'cho-giao')  loadCheckedOrders();
  if (activePanel === 'dang-giao') loadDeliveringOrders();
}, 20000);
</script>
</body>
</html>
