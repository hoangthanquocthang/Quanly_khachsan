<?php
require_once('inc/db_config.php');
staffLogin(['manager']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Quản Lý - DawnChill</title>
<?php include('inc/style.php'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</head>
<body>
<?php include('inc/sidebar.php'); ?>
<div id="main"><?php include('inc/topbar.php'); ?><div id="content"><!-- DASHBOARD --><div class="panel active" id="panel-dashboard"><div class="panel-header"><h3>Tổng quan hệ thống</h3><p id="today-date"></p></div><div class="stats-row"><div class="stat-card stat-green"><div class="label">Doanh thu tháng</div><div class="value" id="stat-revenue" style="font-size:20px">—</div><div class="sub">VND</div></div><div class="stat-card stat-blue"><div class="label">Đặt phòng tháng</div><div class="value" id="stat-bookings">—</div></div><div class="stat-card stat-amber"><div class="label">Khách hàng</div><div class="value" id="stat-users">—</div></div><div class="stat-card stat-purple"><div class="label">Loại phòng</div><div class="value" id="stat-rooms">—</div></div></div><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;margin-top:24px">
  <div style="background:var(--surface,#ffffff);border:1px solid var(--border,#e8eaf0);box-shadow:var(--shadow-sm);border-radius:14px;padding:20px;text-align:center;min-width:0">
    <div style="font-size:13px;font-weight:700;color:var(--gold,#b88b4a);margin-bottom:14px;letter-spacing:.5px">ĐẶT PHÒNG</div>
    <canvas id="chart-booking" style="max-height:200px"></canvas>
    <div id="legend-booking" style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:12px;font-size:12px"></div>
  </div>
  <div style="background:var(--surface,#ffffff);border:1px solid var(--border,#e8eaf0);box-shadow:var(--shadow-sm);border-radius:14px;padding:20px;text-align:center;min-width:0">
    <div style="font-size:13px;font-weight:700;color:var(--gold,#b88b4a);margin-bottom:14px;letter-spacing:.5px">ẨM THỰC</div>
    <canvas id="chart-food" style="max-height:200px"></canvas>
    <div id="legend-food" style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:12px;font-size:12px"></div>
  </div>
  <div style="background:var(--surface,#ffffff);border:1px solid var(--border,#e8eaf0);box-shadow:var(--shadow-sm);border-radius:14px;padding:20px;text-align:center;min-width:0">
    <div style="font-size:13px;font-weight:700;color:var(--gold,#b88b4a);margin-bottom:14px;letter-spacing:.5px">DOANH THU</div>
    <canvas id="chart-revenue" style="max-height:200px"></canvas>
    <div id="legend-revenue" style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:12px;font-size:12px"></div>
    <div id="cmp-note" style="margin-top:10px;font-size:12px;color:#64748b;text-align:center"></div>
  </div>
</div></div><!-- NHÂN VIÊN --><div class="panel" id="panel-nhan-vien"><div class="panel-header"><h3>Quản lý nhân viên</h3></div><div class="toolbar"><span style="font-size:13px;color:#64748b" id="staff-count"></span><button class="btn btn-primary" onclick="showModal('modal-add-staff')">+ Thêm nhân viên</button></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Tên</th><th>Tài khoản</th><th>Chức vụ</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead><tbody id="tb-staff"></tbody></table></div></div><!-- ĐẶT PHÒNG --><div class="panel" id="panel-dat-phong"><div class="panel-header"><h3>Đặt phòng chờ nhận phòng</h3></div><div class="toolbar"><input class="search-bar" placeholder=" Tìm..." oninput="loadNewBookings(this.value)"></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Mã đơn</th><th>Khách hàng</th><th>Loại phòng</th><th>Nhận phòng</th><th>Trả phòng</th><th>Thao tác</th></tr></thead><tbody id="tb-new"></tbody></table></div></div><!-- DON PHONG STATUS --><div class="panel" id="panel-don-phong"><div class="panel-header"><h3>Trạng thái dọn phòng</h3></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Số phòng</th><th>Loại phòng</th><th>Nhân viên nhận</th><th>Yêu cầu lúc</th><th>Hoàn thành</th><th>Trạng thái</th><th>Gán NV</th></tr></thead><tbody id="tb-clean"></tbody></table></div></div><!-- BẾP --><div class="panel" id="panel-bep"><div class="panel-header"><h3>Đơn ẩm thực</h3></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Đơn</th><th>Khách</th><th>Phòng</th><th>NV nhận</th><th>Tổng</th><th>Trạng thái</th><th>Thời gian</th></tr></thead><tbody id="tb-food"></tbody></table></div></div>
<!-- CHẤM CÔNG --><div class="panel" id="panel-cham-cong"><div class="panel-header"><h3>Chấm công nhân viên</h3><div style="display:flex;gap:10px;align-items:center;margin-top:8px"><input type="date" id="wl-date" class="form-control" style="width:160px" value=""><button class="btn btn-primary btn-sm" onclick="loadWorklog()">Xem</button></div></div><div class="stats-row" id="wl-summary-row"></div><div class="table-wrap" style="margin-top:12px"><table><thead><tr><th>#</th><th>Nhân viên</th><th>Chức vụ</th><th>Loại công việc</th><th>Mô tả</th><th>Thời gian</th></tr></thead><tbody id="tb-worklog"></tbody></table></div></div>
<!-- BÁO CÁO NGÀY --><div class="panel" id="panel-bao-cao"><div class="panel-header"><h3>Báo cáo ngày</h3><div style="display:flex;gap:10px;align-items:center;margin-top:8px"><input type="date" id="rpt-date" class="form-control" style="width:160px" value=""><button class="btn btn-primary btn-sm" onclick="loadDailyReport()">Xem</button></div></div><div class="stats-row" id="rpt-summary"></div><div style="display:flex;flex-direction:column;gap:18px;margin-top:16px"><div><h4 style="margin:0 0 8px;font-size:14px;color:var(--gold,#b88a30)">Check-in hôm nay</h4><div class="table-wrap"><table><thead><tr><th>Mã đơn</th><th>Khách</th><th>Phòng</th><th>Số phòng</th><th>Check-out</th><th>Tổng tiền</th><th>NV lễ tân</th></tr></thead><tbody id="rpt-checkins"></tbody></table></div></div><div><h4 style="margin:0 0 8px;font-size:14px;color:var(--gold,#b88a30)">Check-out hôm nay</h4><div class="table-wrap"><table><thead><tr><th>Mã đơn</th><th>Khách</th><th>Phòng</th><th>Số phòng</th><th>Tổng tiền</th><th>NV lễ tân</th></tr></thead><tbody id="rpt-checkouts"></tbody></table></div></div><div><h4 style="margin:0 0 8px;font-size:14px;color:var(--gold,#b88a30)">Đơn ẩm thực</h4><div class="table-wrap"><table><thead><tr><th>Mã đơn</th><th>Khách</th><th>Phòng</th><th>Tổng tiền</th><th>Trạng thái</th><th>NV bếp</th><th>Thời gian</th></tr></thead><tbody id="rpt-food"></tbody></table></div></div><div><h4 style="margin:0 0 8px;font-size:14px;color:var(--gold,#b88a30)">Dọn phòng</h4><div class="table-wrap"><table><thead><tr><th>Phòng</th><th>Loại phòng</th><th>NV dọn</th><th>Trạng thái</th><th>Tạo lúc</th><th>Xong lúc</th></tr></thead><tbody id="rpt-clean"></tbody></table></div></div></div></div></div>
</div><!-- MODAL THÊM NHÂN VIÊN -->
<div class="modal-bg" id="modal-add-staff"><div class="modal"><h4>Thêm nhân viên mới</h4><div class="form-row"><div class="form-group"><label>Họ và tên</label><input class="form-control" id="add-name" placeholder="Nguyễn Văn A"></div><div class="form-group"><label>Tên đăng nhập</label><input class="form-control" id="add-user" placeholder="nguyenvana"></div></div><div class="form-row"><div class="form-group"><label>Mật khẩu</label><input class="form-control" id="add-pass" placeholder="Mật khẩu"></div><div class="form-group"><label>Chức vụ</label><select class="form-control" id="add-role"><option value="le_tan">Lễ Tân</option><option value="nhan_vien">NV Dọn Phòng</option><option value="bep_truong">Bếp Trưởng</option><option value="manager">Quản Lý</option></select></div></div><div class="modal-footer"><button class="btn btn-danger" onclick="closeModal('modal-add-staff')">Huỷ</button><button class="btn btn-success" onclick="addStaff()">Thêm</button></div></div>
</div><div id="toast-area"></div>
<?php include('inc/script.php'); ?>
<script>
window.PANELS_CFG={'dashboard':'Tổng quan','nhan-vien':'Nhân viên','dat-phong':'Đặt phòng','don-phong':'Dọn phòng','bep':'Ẩm thực','cham-cong':'Chấm công','bao-cao':'Báo cáo ngày'};
const NAV_ITEMS=[
  {id:'dashboard', label:'Tổng quan'},
  {id:'nhan-vien', label:'Nhân viên'},
  {id:'dat-phong', label:'Đặt phòng', badge:'new'},
  {id:'don-phong', label:'Dọn phòng', badge:'clean'},
  {id:'bep', label:'Ẩm thực',   badge:'food'},
  {id:'cham-cong', label:'Chấm công'},
  {id:'bao-cao',   label:'Báo cáo ngày'},
];
buildNav(NAV_ITEMS,PANELS_CFG);

const ROLE_LABEL={manager:'Quản Lý',le_tan:'Lễ Tân',nhan_vien:'Nhân Viên',bep_truong:'Bếp Trưởng'};
const STATUS_LABEL={pending:'Chờ XN',confirmed:'Đã XN',preparing:'Đang nấu',checked:'Chờ giao',delivered:'Đã giao',cancelled:'Đã huỷ'};
const STATUS_CLS={pending:'badge-pending',confirmed:'badge-confirmed',preparing:'badge-preparing',delivered:'badge-delivered',cancelled:'badge-cancelled'};

async function loadStats() {
  const d = await post({get_stats:''});
  if (!d) return;
  setStat('stat-revenue',  Number(d.revenue_month).toLocaleString('vi-VN'));
  setStat('stat-bookings', d.bookings_month);
  setStat('stat-users',    d.total_users);
  setStat('stat-rooms',    d.rooms_total);
}

async function loadStaff() {
  const d = await post({get_staff:''});
  document.getElementById('staff-count').textContent = `Tổng: ${d?.data?.length||0} nhân viên`;
  document.getElementById('tb-staff').innerHTML = d?.data?.length
    ? d.data.map((r,i)=>`<tr><td>${i+1}</td><td><b>${esc(r.full_name)}</b></td><td><span style="color:#64748b">${esc(r.username)}</span></td><td><span class="role-tag role-${r.role}">${ROLE_LABEL[r.role]||r.role}</span></td><td><span class="badge ${r.status=='1'?'badge-active':'badge-cancelled'}">${r.status=='1'?'Hoạt động':'Khoá'}</span></td><td><small>${r.created_at}</small></td><td><div style="display:inline-flex;gap:6px;align-items:center;"><button class="btn btn-info btn-sm" onclick="toggleStaff(${r.id})">${r.status=='1'?'Khoá':'Mở'}</button><button class="btn btn-danger btn-sm" onclick="deleteStaff(${r.id},'${esc(r.full_name)}')">Xóa</button></div></td></tr>`).join('')
    : emptyRow(7,'','Chưa có nhân viên');
}

async function addStaff() {
  const name=document.getElementById('add-name').value.trim();
  const user=document.getElementById('add-user').value.trim();
  const pass=document.getElementById('add-pass').value.trim();
  const role=document.getElementById('add-role').value;
  if (!name||!user||!pass) { toast('','Điền đầy đủ thông tin','','info'); return; }
  const r = await postText({add_staff:'',full_name:name,username:user,password:pass,role});
  if (r.trim()==='1') { toast('','Đã thêm nhân viên','','success'); closeModal('modal-add-staff'); loadStaff(); }
  else toast('','Lỗi — Tên đăng nhập đã tồn tại','','info');
}

async function toggleStaff(id) {
  await postText({toggle_staff:'', staff_id:id});
  toast('','Đã cập nhật','','success');
  loadStaff();
}

async function deleteStaff(id, name) {
  if (!confirm(`Xoá nhân viên "${name}"?`)) return;
  const r = await postText({delete_staff:'', staff_id:id});
  r.trim()==='1' ? (toast('','Đã xoá','','info'), loadStaff()) : toast('','Lỗi','','info');
}

async function loadNewBookings(s) {
  document.getElementById('tb-new').innerHTML = loadingRow(7);
  const d = await post({get_new_bookings:'', search:s||''});
  setBadge('new', d?.count||0);
  setStat('stat-new', d?.count||0);
  document.getElementById('tb-new').innerHTML = d?.data?.length
    ? d.data.map((r,i)=>`<tr><td>${i+1}</td><td><span class="badge badge-id">#${r.order_id}</span></td><td><b>${esc(r.user_name)}</b><br><small>${esc(r.phonenum)}</small></td><td>${esc(r.room_name)}</td><td style="color:#4ade80">${r.check_in}</td><td style="color:#f87171">${r.check_out}</td><td><button class="btn btn-success btn-sm" onclick="doCheckin(${r.booking_id})">Nhận phòng</button></td></tr>`).join('')
    : emptyRow(7,'','Không có đặt phòng đang chờ');
}

async function doCheckin(bid) {
  const r = await postText({assign_room:'', booking_id:bid});
  r.trim()==='1' ? (toast('','Nhận phòng thành công','','success'), loadNewBookings(''), pollCounts()) : toast('','Lỗi','','info');
}

async function loadClean() {
  const d = await post({get_cleaning_tasks:'', status:''});
  const STATUS={pending:'Chờ dọn',in_progress:'Đang dọn',done:'Xong'};
  const CLS={pending:'badge-pending',in_progress:'badge-confirmed',done:'badge-delivered'};
  // Lấy danh sách NV dọn phòng để fill select
  const ds = await post({get_cleaning_staff:''});
  const staffOpts = (ds?.data||[]).map(s=>`<option value="${s.id}">${esc(s.full_name)}</option>`).join('');
  document.getElementById('tb-clean').innerHTML = d?.data?.length
    ? d.data.map((r,i)=>`<tr>
        <td>${i+1}</td>
        <td><b>${esc(r.room_no)}</b></td>
        <td>${esc(r.room_name||'—')}</td>
        <td>${r.assigned_name?`<b>${esc(r.assigned_name)}</b>`:'<span style="color:#94a3b8">Chưa gán</span>'}</td>
        <td><small>${r.created_at}</small></td>
        <td><small style="color:#4ade80">${r.done_at||'—'}</small></td>
        <td><span class="badge ${CLS[r.status]||''}">${STATUS[r.status]||r.status}</span></td>
        <td>${r.status!=='done'?`<select class="form-control" style="width:130px;padding:2px 6px;font-size:12px" onchange="assignCleaning(${r.id},this.value)"><option value="">-- Gán --</option>${staffOpts}</select>`:'—'}</td>
      </tr>`).join('')
    : emptyRow(8,'','Không có phòng nào cần dọn');
  const pending = (d?.data||[]).filter(r=>r.status!=='done').length;
  setBadge('clean', pending);
  setStat('stat-clean', pending);
}

async function assignCleaning(taskId, staffId) {
  if (!staffId) return;
  const r = await postText({assign_cleaning:'', task_id:taskId, staff_id:staffId});
  r.trim()==='1' ? (toast('','Đã gán nhân viên','','success'), loadClean()) : toast('','Lỗi','','info');
}

async function loadFood() {
  const d = await post({get_food_orders:'', status:'', search:''});
  document.getElementById('tb-food').innerHTML = d?.data?.length
    ? d.data.map((r,i)=>`<tr><td>${i+1}</td><td><span class="badge badge-id">#${r.id}</span></td><td>${esc(r.uname||'—')}</td><td><span class="badge badge-active">${esc(r.room_no||'—')}</span></td><td><small>${r.assigned_name?esc(r.assigned_name):'<span style="color:#94a3b8">—</span>'}</small></td><td>${r.total_amount}</td><td><span class="badge ${STATUS_CLS[r.status]||''}">${STATUS_LABEL[r.status]||r.status}</span></td><td><small>${r.datentime}</small></td></tr>`).join('')
    : emptyRow(8,'','Chưa có đơn nào');
  setBadge('food', d?.data?.filter(r=>r.status==='pending').length||0);
  setStat('stat-food', d?.data?.filter(r=>r.status==='pending').length||0);
}

async function pollCounts() {
  const d = await post({get_counts:''});
  if (!d) return;
  checkAndNotify(d);
  if (activePanel === 'dat-phong') loadNewBookings('');
  if (activePanel === 'don-phong') loadClean();
  if (activePanel === 'bep')       loadFood();
  setBadge('new',   d.new_bookings);  setStat('stat-new',    d.new_bookings);
  setBadge('clean', d.cleaning_pending); setStat('stat-clean', d.cleaning_pending);
  setBadge('food',  d.food_pending);  setStat('stat-food',   d.food_pending);
  setStat('stat-active', d.active);
}

function onPanelSwitch(name) {
  if (name==='nhan-vien') loadStaff();
  if (name==='dat-phong') loadNewBookings('');
  if (name==='don-phong') loadClean();
  if (name==='bep')       loadFood();
  if (name==='cham-cong') { document.getElementById('wl-date').value=today(); loadWorklog(); }
  if (name==='bao-cao')   { document.getElementById('rpt-date').value=today(); loadDailyReport(); }
}

// ── Chấm công ────────────────────────────────────────────────────────
const TASK_LABEL={cleaning:'Dọn phòng',food:'Ẩm thực',checkin:'Nhận phòng',checkout:'Trả phòng'};
const TASK_CLS  ={cleaning:'badge-pending',food:'badge-confirmed',checkin:'badge-active',checkout:'badge-delivered'};

async function loadWorklog() {
  const date = document.getElementById('wl-date').value || today();
  const d = await post({get_worklog:'', date});
  if (!d) return;
  document.getElementById('wl-summary-row').innerHTML = (d.summary||[]).length
    ? (d.summary||[]).map(s=>`
      <div class="stat-card stat-blue">
        <div class="label">${esc(s.full_name)}</div>
        <div class="value" style="font-size:22px">${s.total}</div>
        <div class="sub">${ROLE_LABEL[s.role]||s.role} &nbsp;|&nbsp; Dọn: ${s.cleaning} · Bếp: ${s.food} · Vào: ${s.checkin} · Ra: ${s.checkout}</div>
      </div>`).join('')
    : '<p style="color:#94a3b8;padding:12px 0">Chưa có hoạt động nào ngày này</p>';
  document.getElementById('tb-worklog').innerHTML = d.data?.length
    ? d.data.map((r,i)=>`<tr>
        <td>${i+1}</td>
        <td><b>${esc(r.full_name)}</b><br><small style="color:#94a3b8">@${esc(r.username)}</small></td>
        <td><span class="role-tag role-${r.role}">${ROLE_LABEL[r.role]||r.role}</span></td>
        <td><span class="badge ${TASK_CLS[r.task_type]||''}">${TASK_LABEL[r.task_type]||r.task_type}</span></td>
        <td>${esc(r.detail||'—')}</td>
        <td><small>${r.done_at}</small></td>
      </tr>`).join('')
    : emptyRow(6,'','Chưa có hoạt động nào ngày này');
}

// ── Báo cáo ngày ─────────────────────────────────────────────────────
const FOOD_STATUS_RPT={pending:'Chờ XN',confirmed:'Đã XN',preparing:'Đang làm',delivered:'Đã giao',cancelled:'Đã huỷ'};
const CLEAN_STATUS_RPT={pending:'Chờ dọn',in_progress:'Đang dọn',done:'Xong'};
const CLEAN_CLS_RPT={pending:'badge-pending',in_progress:'badge-confirmed',done:'badge-delivered'};

async function loadDailyReport() {
  const date = document.getElementById('rpt-date').value || today();
  const d = await post({get_daily_report:'', date});
  if (!d) return;
  const s = d.summary || {};
  document.getElementById('rpt-summary').innerHTML = `
    <div class="stat-card stat-blue"><div class="label">Check-in</div><div class="value">${s.checkin_count||0}</div></div>
    <div class="stat-card stat-green"><div class="label">Check-out</div><div class="value">${s.checkout_count||0}</div></div>
    <div class="stat-card stat-amber"><div class="label">Doanh thu trả phòng</div><div class="value" style="font-size:16px">${s.rev_checkout||0}</div><div class="sub">VND</div></div>
    <div class="stat-card stat-purple"><div class="label">Đơn ẩm thực (${s.food_count||0})</div><div class="value" style="font-size:16px">${s.food_total||0}</div><div class="sub">VND</div></div>
    <div class="stat-card stat-red"><div class="label">Dọn phòng</div><div class="value">${s.clean_done||0}/${s.clean_count||0}</div><div class="sub">Xong / Tổng</div></div>`;
  document.getElementById('rpt-checkins').innerHTML = d.checkins?.length
    ? d.checkins.map(r=>`<tr><td><span class="badge badge-id">#${r.order_id}</span></td><td>${esc(r.user_name)}<br><small>${esc(r.phonenum)}</small></td><td>${esc(r.room_name)}</td><td>${esc(r.room_no||'—')}</td><td style="color:#f87171">${r.check_out}</td><td><b>${r.total_pay}</b></td><td>${r.staff_name?esc(r.staff_name):'—'}</td></tr>`).join('')
    : emptyRow(7,'','Chưa có check-in');
  document.getElementById('rpt-checkouts').innerHTML = d.checkouts?.length
    ? d.checkouts.map(r=>`<tr><td><span class="badge badge-id">#${r.order_id}</span></td><td>${esc(r.user_name)}<br><small>${esc(r.phonenum)}</small></td><td>${esc(r.room_name)}</td><td>${esc(r.room_no||'—')}</td><td><b>${r.total_pay}</b></td><td>${r.staff_name?esc(r.staff_name):'—'}</td></tr>`).join('')
    : emptyRow(6,'','Chưa có check-out');
  document.getElementById('rpt-food').innerHTML = d.food_orders?.length
    ? d.food_orders.map(r=>`<tr><td><span class="badge badge-id">#${r.id}</span></td><td>${esc(r.user_name||'—')}</td><td>${esc(r.room_no||'—')}</td><td><b>${r.total_amount}</b></td><td><span class="badge ${STATUS_CLS[r.status]||''}">${FOOD_STATUS_RPT[r.status]||r.status}</span></td><td>${r.staff_name?esc(r.staff_name):'—'}</td><td><small>${r.datentime}</small></td></tr>`).join('')
    : emptyRow(7,'','Chưa có đơn ẩm thực');
  document.getElementById('rpt-clean').innerHTML = d.cleaning?.length
    ? d.cleaning.map(r=>`<tr><td><b>${esc(r.room_no)}</b></td><td>${esc(r.room_name||'—')}</td><td>${r.staff_name?esc(r.staff_name):'<span style="color:#94a3b8">Chưa gán</span>'}</td><td><span class="badge ${CLEAN_CLS_RPT[r.status]||''}">${CLEAN_STATUS_RPT[r.status]||r.status}</span></td><td><small>${r.created_at}</small></td><td><small style="color:#4ade80">${r.done_at||'—'}</small></td></tr>`).join('')
    : emptyRow(6,'','Không có task dọn phòng');
}

function today() { return new Date().toISOString().slice(0,10); }

loadStats(); pollCounts(); loadStaff();

setInterval(pollCounts, 15000);

// ── Biểu đồ tròn ─────────────────────────────────────────────────────
const CHART_OPTS = (labels, data, colors) => ({
  type: 'doughnut',
  data: { labels, datasets: [{ data, backgroundColor: colors, borderWidth: 2, borderColor: 'transparent', hoverOffset: 6 }] },
  options: {
    cutout: '65%',
    plugins: { legend: { display: false }, tooltip: { callbacks: {
      label: ctx => ` ${ctx.label}: ${ctx.parsed} (${Math.round(ctx.parsed / ctx.dataset.data.reduce((a,b)=>a+b,0)*100)}%)`
    }}},
    animation: { animateRotate: true, duration: 700 }
  }
});

function makeLegend(elId, labels, colors, data, formatter) {
  document.getElementById(elId).innerHTML = labels.map((l,i) => {
    const valText = formatter ? formatter(data[i]) : data[i];
    return `<span style="display:inline-flex;align-items:center;gap:5px">
      <span style="width:10px;height:10px;border-radius:50%;background:${colors[i]};display:inline-block;flex-shrink:0"></span>
      <span style="color:#4b5068">${l}</span>
      <b style="color:#1a1d2e">${valText}</b>
    </span>`;
  }).join('');
}

let _charts = {};
function drawChart(id, labels, data, colors, legendId, formatter) {
  const total = data.reduce((a,b)=>a+b,0);
  const canvas = document.getElementById(id);
  if (!canvas) return;
  if (_charts[id]) { _charts[id].destroy(); _charts[id] = null; }
  if (total === 0) {
    canvas.style.display = 'none';
    document.getElementById(legendId).innerHTML = '<div style="padding:56px 12px;color:#8b91a8;font-size:13px;font-weight:500;">Chưa có dữ liệu thống kê</div>';
    return;
  }
  canvas.style.display = '';
  _charts[id] = new Chart(canvas, CHART_OPTS(labels, data, colors));
  makeLegend(legendId, labels, colors, data, formatter);
}

async function loadCharts() {
  const [dc, dr] = await Promise.all([
    post({ get_chart_stats: '' }),
    post({ get_revenue_compare: '' })
  ]);

  // Đặt phòng
  if (dc) drawChart('chart-booking',
    ['Đang lưu trú', 'Chờ nhận phòng', 'Đã huỷ'],
    [dc.booking_active||0, dc.booking_new||0, dc.booking_cancelled||0],
    ['#16a34a','#d97706','#dc2626'],
    'legend-booking'
  );

  // Ẩm thực
  if (dc) drawChart('chart-food',
    ['Chờ xác nhận','Đang nấu','Chờ giao','Đã giao','Đã huỷ'],
    [dc.food_pending||0, dc.food_preparing||0, dc.food_checked||0, dc.food_delivered||0, dc.food_cancelled||0],
    ['#d97706','#ea580c','#B88B4A','#16a34a','#dc2626'],
    'legend-food'
  );

  // Doanh thu: Phòng vs Ẩm thực
  if (dr) {
    const room   = parseInt(dr.room_rev) || 0;
    const food   = parseInt(dr.food_rev) || 0;
    const period = dr.period || 'Tháng này';
    const cardTitle = document.querySelector('#chart-revenue')?.closest('div[style*="border-radius:14px"]')?.querySelector('div:first-child');
    if (cardTitle) cardTitle.textContent = 'DOANH THU (' + period.toUpperCase() + ')';

    drawChart('chart-revenue',
      ['Phòng', 'Ẩm thực'],
      [room, food],
      ['#16a34a','#B88B4A'],
      'legend-revenue',
      v => Number(v).toLocaleString('vi-VN') + '₫'
    );
    const note = document.getElementById('cmp-note');
    if (note) {
      const diff  = room - food;
      const total = room + food;
      if (total === 0) { note.textContent = 'Chưa có dữ liệu doanh thu'; }
      else if (diff > 0) note.innerHTML = `Phòng cao hơn <b style="color:#15803d">+${Math.abs(diff).toLocaleString('vi-VN')}₫</b>`;
      else if (diff < 0) note.innerHTML = `Ẩm thực cao hơn <b style="color:#9A723A">+${Math.abs(diff).toLocaleString('vi-VN')}₫</b>`;
      else note.textContent = 'Hai nguồn bằng nhau';
    }
  }
}

loadCharts();
setInterval(loadCharts, 30000);
</script>
</body></html>