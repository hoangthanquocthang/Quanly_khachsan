<?php
require_once('inc/db_config.php');
staffLogin(['le_tan']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Lễ Tân - DawnChill</title>
<?php include('inc/style.php'); ?>
</head>
<body>
<?php include('inc/sidebar.php'); ?>
<div id="main"><?php include('inc/topbar.php'); ?><div id="content"><!-- DASHBOARD --><div class="panel active" id="panel-dashboard"><div class="panel-header"><h3>Tổng quan ca làm việc</h3><p id="today-date"></p></div><div class="stats-row"><div class="stat-card stat-red"><div class="label">Chờ nhận phòng</div><div class="value" id="stat-new">—</div><div class="sub">đặt phòng mới</div></div><div class="stat-card stat-green"><div class="label">Đang lưu trú</div><div class="value" id="stat-active">—</div><div class="sub">phòng có khách</div></div><div class="stat-card stat-amber"><div class="label">Cần dọn</div><div class="value" id="stat-clean">—</div><div class="sub">phòng chờ dọn</div></div><div class="stat-card stat-blue"><div class="label">Đổi ngày</div><div class="value" id="stat-change">—</div><div class="sub">yêu cầu chờ duyệt</div></div></div></div><!-- ĐẶT PHÒNG MỚI --><div class="panel" id="panel-dat-phong"><div class="panel-header"><h3>Đặt phòng mới — Chờ nhận phòng</h3></div><div class="toolbar"><input class="search-bar" placeholder=" Tìm tên, SĐT, mã đơn..." oninput="loadNewBookings(this.value)"></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Mã đơn</th><th>Khách hàng</th><th>Loại phòng</th><th>Nhận phòng</th><th>Trả phòng</th><th>Thao tác</th></tr></thead><tbody id="tb-new"></tbody></table></div></div><!-- ĐẶT TRƯỚC TƯƠNG LAI --><div class="panel" id="panel-tuong-lai"><div class="panel-header"><h3>Đặt trước — Chưa đến ngày nhận phòng</h3></div><div class="toolbar"><input class="search-bar" placeholder=" Tìm tên, SĐT, mã đơn..." oninput="loadFutureBookings(this.value)"></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Mã đơn</th><th>Khách hàng</th><th>Loại phòng</th><th>Nhận phòng</th><th>Trả phòng</th><th>Trạng thái cọc</th></tr></thead><tbody id="tb-future"></tbody></table></div></div><!-- KHÁCH ĐANG Ở --><div class="panel" id="panel-khach-o"><div class="panel-header"><h3>Khách đang lưu trú</h3></div><div class="toolbar"><input class="search-bar" placeholder=" Tìm tên, SĐT, số phòng..." oninput="loadActiveBookings(this.value)"></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Mã đơn</th><th>Khách hàng</th><th>Loại phòng</th><th>Số phòng</th><th>Nhận phòng</th><th>Trả phòng</th><th>Thao tác</th></tr></thead><tbody id="tb-active"></tbody></table></div></div><!-- CHECK-OUT SỚM --><div class="panel" id="panel-early-checkout"><div class="panel-header"><h3>Yêu cầu trả phòng sớm</h3><p>Khách muốn trả phòng trước ngày dự kiến</p></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Mã đơn</th><th>Khách hàng</th><th>Loại phòng</th><th>Số phòng</th><th>Trả phòng gốc</th><th>Muốn trả sớm</th><th>Tổng tiền mới</th><th>Trạng thái</th><th>Thời gian yêu cầu</th></tr></thead><tbody id="tb-early"></tbody></table></div></div><!-- XÁC NHẬN CỌC --><div class="panel" id="panel-xac-nhan-coc"><div class="panel-header"><h3>Xác nhận chuyển khoản cọc</h3><p>Kiểm tra ảnh chuyển khoản của khách và xác nhận</p></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Mã đơn</th><th>Khách hàng</th><th>Loại phòng</th><th>Nhận phòng</th><th>Tiền cọc</th><th>Ảnh CK</th><th>Thao tác</th></tr></thead><tbody id="tb-deposit"></tbody></table></div></div><!-- PHÒNG CẦN DỌN --><div class="panel" id="panel-don-phong"><div class="panel-header"><h3>Trạng thái dọn phòng</h3><p>Theo dõi tiến độ dọn phòng sau trả phòng</p></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Số phòng</th><th>Loại phòng</th><th>Nhân viên nhận</th><th>Thời gian tạo</th><th>Trạng thái</th><th>Gán NV</th></tr></thead><tbody id="tb-clean"></tbody></table></div></div><!-- ĐỔI NGÀY --><div class="panel" id="panel-doi-ngay"><div class="panel-header"><h3>Yêu cầu đổi ngày</h3><p>Xem và duyệt yêu cầu thay đổi ngày nhận/trả phòng của khách</p></div><div style="display:flex;gap:8px;margin-bottom:16px;border-bottom:1px solid var(--border);padding-bottom:2px;"><button class="refund-tab-btn" onclick="switchDateTab('pending',this)" style="padding:7px 18px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text-1);border-bottom:3px solid #B88B4A;">Chờ duyệt <span id="dc-pending-badge" style="background:#dc2626;color:#fff;border-radius:10px;padding:1px 7px;font-size:11px;margin-left:4px;">0</span></button><button class="refund-tab-btn" onclick="switchDateTab('approved',this)" style="padding:7px 18px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:#94a3b8;border-bottom:3px solid transparent;">Đã duyệt</button><button class="refund-tab-btn" onclick="switchDateTab('rejected',this)" style="padding:7px 18px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text-3);border-bottom:3px solid transparent;">Từ chối</button><button class="refund-tab-btn" onclick="switchDateTab('all',this)" style="padding:7px 18px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text-3);border-bottom:3px solid transparent;">Tất cả</button></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Khách hàng</th><th>Loại phòng</th><th>Số phòng</th><th>Ngày gốc</th><th>Ngày mới</th><th>Tiền phát sinh</th><th>Trạng thái</th><th>Thời gian</th><th>Hành động</th></tr></thead><tbody id="tb-date-change"></tbody></table></div></div><!-- HOÀN TIỀN --><div class="panel" id="panel-hoan-tien"><div class="panel-header"><h3>Hoàn tiền cọc</h3><p>Xem thông tin ngân hàng của khách và xác nhận hoàn tiền</p></div><div style="display:flex;gap:8px;margin-bottom:16px;border-bottom:1px solid rgba(255,255,255,.1);padding-bottom:2px;border-bottom:1px solid var(--border);"><button class="refund-tab-btn" onclick="switchRefundTab('pending',this)" style="padding:7px 18px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text-1);border-bottom:3px solid #B88B4A;">Chờ duyệt <span id="refund-pending-badge" style="background:#dc2626;color:#fff;border-radius:10px;padding:1px 7px;font-size:11px;margin-left:4px;">0</span></button><button class="refund-tab-btn" onclick="switchRefundTab('approved',this)" style="padding:7px 18px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:#94a3b8;border-bottom:3px solid transparent;">Đã duyệt</button><button class="refund-tab-btn" onclick="switchRefundTab('rejected',this)" style="padding:7px 18px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text-3);border-bottom:3px solid transparent;">Từ chối</button><button class="refund-tab-btn" onclick="switchRefundTab('all',this)" style="padding:7px 18px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text-3);border-bottom:3px solid transparent;">Tất cả</button></div><div style="margin-bottom:12px;"><input type="text" placeholder="Tìm tên, SĐT, mã đơn..." oninput="loadRefundList(this.value)" style="width:260px;padding:8px 12px;background:var(--surface-2);border:1px solid var(--border);border-radius:8px;color:var(--text-1);font-size:13px;outline:none;"></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Khách hàng</th><th>Loại phòng</th><th>Số phòng</th><th>Thời gian đặt</th><th>Số tiền hoàn</th><th>TT Ngân hàng</th><th>Trạng thái</th><th>Hành động</th></tr></thead><tbody id="tb-refund"></tbody></table></div></div><!-- HOA DON PANEL --><!-- INVOICE --><div class="panel" id="panel-hoa-don"><div class="panel-header"><h3>Hóa đơn khách hàng</h3><p>Tổng hợp tiền phòng, đồ ăn và bồi thường theo đơn đặt phòng</p></div><div style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;"><button class="refund-tab-btn inv-tab-btn active-inv" onclick="switchInvoiceTab('all',this)" style="padding:6px 16px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:var(--text-1);border-bottom:3px solid #B88B4A;">Tất cả</button><button class="refund-tab-btn inv-tab-btn" onclick="switchInvoiceTab('booked',this)" style="padding:6px 16px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:#94a3b8;border-bottom:3px solid transparent;">Đang ở</button><button class="refund-tab-btn inv-tab-btn" onclick="switchInvoiceTab('checked_out',this)" style="padding:6px 16px;border:none;background:none;cursor:pointer;font-size:13px;font-weight:600;color:#94a3b8;border-bottom:3px solid transparent;">Đã trả phòng</button></div><div style="margin-bottom:12px;"><input type="text" id="inv-search" placeholder="Tìm mã đơn, tên, SĐT..." oninput="loadInvoice(this.value)" style="width:280px;padding:8px 12px;background:var(--surface-2);border:1px solid var(--border);border-radius:8px;color:var(--text-1);font-size:13px;outline:none;"></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Đơn / Phòng</th><th>Tổng hóa đơn</th><th>Đã thu</th><th>Còn lại</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody id="tb-invoice"></tbody></table></div></div>
<!-- LIVE CHAT PANEL --><div class="panel" id="panel-live-chat"><div class="panel-header"><h3>Live Chat — Hỗ trợ khách</h3><p>Nhận và xử lý yêu cầu chat trực tiếp từ khách</p></div><div style="display:flex;gap:16px;height:520px"><div style="width:260px;flex-shrink:0;background:var(--surface);border:1px solid var(--border);border-radius:12px;overflow:hidden;display:flex;flex-direction:column"><div style="padding:12px 14px;border-bottom:1px solid var(--border);font-size:12px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.5px">Danh sách yêu cầu</div><div id="chat-session-list" style="flex:1;overflow-y:auto;padding:8px 6px"></div></div><div style="flex:1;background:var(--surface);border:1px solid var(--border);border-radius:12px;display:flex;flex-direction:column;overflow:hidden" id="chat-panel-main"><div style="flex:1;display:flex;align-items:center;justify-content:center;color:var(--text-3);font-size:13px" id="chat-empty-state">← Chọn một yêu cầu để bắt đầu</div><div style="display:none;flex-direction:column;height:100%" id="chat-active-area"><div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;background:var(--surface-2)"><div style="width:36px;height:36px;border-radius:50%;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:var(--blue)">KH</div><div><div style="font-weight:700;color:var(--text-1);font-size:14px" id="chat-guest-name">—</div><div style="font-size:11px;color:var(--text-3)" id="chat-session-status">—</div></div><button onclick="staffCloseChat()" style="margin-left:auto;background:#ef4444;border:none;color:#fff;border-radius:8px;padding:5px 14px;font-size:12px;cursor:pointer;font-weight:700">Đóng chat</button></div><div id="chat-messages-area" style="flex:1;overflow-y:auto;padding:14px 12px;display:flex;flex-direction:column;gap:10px;background:var(--surface-2)"></div><div style="padding:10px 12px;border-top:1px solid var(--border);display:flex;gap:8px;background:var(--surface)"><textarea id="chat-staff-input" placeholder="Nhắn tin với khách..." rows="1" style="flex:1;background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:8px 12px;color:var(--text-1);font-size:13px;resize:none;outline:none;font-family:inherit" onkeydown="staffChatKey(event)" oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,80)+'px'"></textarea><button id="btn-ai-suggest" onclick="staffSuggestReply()" title="Gợi ý câu trả lời bằng AI" style="background:#f5efe4;border:1px solid #e2cfa9;border-radius:10px;padding:0 12px;cursor:pointer;color:#9A723A;font-size:12px;font-weight:700;white-space:nowrap">Gợi ý AI</button><button onclick="staffSendMsg()" style="background:#B88B4A;border:none;border-radius:10px;padding:0 16px;cursor:pointer;color:#fff;font-size:13px;font-weight:600">Gửi</button></div></div></div></div></div></div></div><!-- MODAL CHECK-IN -->
<div class="modal-bg" id="modal-checkin"><div class="modal"><h4>Xác nhận Nhận Phòng</h4><div class="info-grid" id="modal-info-ci"></div><div class="modal-footer"><button class="btn btn-danger" onclick="closeModal('modal-checkin')">Huỷ</button><button class="btn btn-success" onclick="submitCheckin()">Nhận phòng</button></div></div>
</div><!-- MODAL CHECK-OUT -->
<div class="modal-bg" id="modal-checkout"><div class="modal"><h4>Xác nhận Trả Phòng</h4><div class="info-grid" id="modal-info-co"></div><p style="color:#f59e0b;font-size:13px;margin:12px 0">Sau trả phòng, hệ thống sẽ tự tạo task dọn phòng cho nhân viên dọn.</p><div class="modal-footer"><button class="btn btn-danger" onclick="closeModal('modal-checkout')">Huỷ</button><button class="btn btn-primary" onclick="submitCheckout()">Trả phòng</button></div></div>
</div><div id="toast-area"></div>
<?php include('inc/script.php'); ?>
<script>
window.PANELS_CFG = {
  'dashboard':'Tổng quan','dat-phong':'Đặt phòng mới','tuong-lai':'Đặt trước','khach-o':'Khách đang ở','early-checkout':'Trả phòng sớm','doi-ngay':'Đổi ngày','xac-nhan-coc':'Xác nhận cọc','don-phong':'Dọn phòng','live-chat':'Live Chat','hoan-tien':'Hoàn tiền','hoa-don':'Hóa đơn'
};
const NAV_ITEMS = [
  {id:'dashboard', label:'Tổng quan'},
  {id:'dat-phong', label:'Chờ nhận phòng', badge:'nb'},
  {id:'tuong-lai', label:'Đặt trước', badge:'future'},
  {id:'khach-o', label:'Khách đang ở',  badge:'active'},
  {id:'early-checkout', label:'Trả phòng sớm',  badge:'early'},
  {id:'doi-ngay', label:'Đổi ngày', badge:'change'},
  {id:'xac-nhan-coc', label:'Xác nhận cọc', badge:'dep'},
  {id:'don-phong', label:'Dọn phòng',      badge:'clean'},
  {id:'live-chat',  label:'Live Chat',      badge:'chat'},
  {id:'hoan-tien',  label:'Hoàn tiền',       badge:'refund'},
  {id:'hoa-don',    label:'Hóa đơn'},
];
buildNav(NAV_ITEMS, PANELS_CFG);

let currentCheckinId = null, currentCheckoutId = null;

async function loadNewBookings(s) {
  document.getElementById('tb-new').innerHTML = loadingRow(7);
  const d = await post({get_new_bookings:'', search:s||''});
  if (!d?.data?.length) { document.getElementById('tb-new').innerHTML = emptyRow(7,'','Không có đặt phòng đang chờ'); return; }
  document.getElementById('stat-new').textContent = d.count;
  document.getElementById('tb-new').innerHTML = d.data.map((r,i)=>{
    const deposited = r.payment_status === 'deposited' || r.payment_status === 'paid';
    const pending_verif = r.payment_status === 'pending_verification';
    const depositBadge = deposited
      ? `<br><span style="background:#16a34a;color:#fff;border-radius:4px;padding:2px 6px;font-size:11px;">Đã cọc</span>`
      : pending_verif
        ? `<br><span style="background:#d97706;color:#fff;border-radius:4px;padding:2px 6px;font-size:11px;">Chờ xác nhận</span>`
        : `<br><span style="background:#dc2626;color:#fff;border-radius:4px;padding:2px 6px;font-size:11px;">Chưa cọc</span>`;
    const canCheckin = deposited;
    return `<tr><td>${i+1}</td><td><span class="badge badge-id">#${r.booking_id}</span><br><small style="color:#9A723A">${esc(r.order_id)}</small></td><td><b>${esc(r.user_name)}</b><br><small> ${esc(r.phonenum)}</small></td><td>${esc(r.room_name)}<br><small>${r.price} VND/đêm</small><br><small style="color:#b45309">Cọc: ${r.deposit} VND</small>${depositBadge}<br><small style="color:#15803d">Tổng: ${r.total_pay} VND</small></td><td style="color:#15803d"><b>${r.check_in}</b></td><td style="color:#dc2626"><b>${r.check_out}</b></td><td>${canCheckin ? `<button class="btn btn-success btn-sm" onclick="openCheckin(${r.booking_id},'${esc(r.user_name)}','${esc(r.phonenum)}','${esc(r.room_name)}','${r.check_in}','${r.check_out}','${r.deposit}','${r.payment_status||''}','${r.datentime||''}')">Nhận phòng</button>` : ''}<button class="btn btn-danger btn-sm" onclick="doCancel(${r.booking_id})">Huỷ</button></td></tr>`;
  }).join('');
}

async function loadActiveBookings(s) {
  document.getElementById('tb-active').innerHTML = loadingRow(8);
  const d = await post({get_active_bookings:'', search:s||''});
  if (!d?.data?.length) { document.getElementById('tb-active').innerHTML = emptyRow(8,'','Chưa có khách lưu trú'); return; }
  document.getElementById('stat-active').textContent = d.count;
  document.getElementById('tb-active').innerHTML = d.data.map((r,i)=>`<tr><td>${i+1}</td><td><span class="badge badge-id">#${r.booking_id}</span><br><small style="color:#9A723A">${esc(r.order_id)}</small></td><td><b>${esc(r.user_name)}</b><br><small> ${esc(r.phonenum)}</small></td><td>${esc(r.room_name)}</td><td><span class="badge badge-active"> ${esc(r.room_no||'—')}</span></td><td>${r.check_in}</td><td>${r.check_out}</td><td><button class="btn btn-primary btn-sm" onclick="openCheckout(${r.booking_id},'${esc(r.user_name)}','${esc(r.room_no||'')}','${r.check_out}')">Trả phòng</button></td></tr>`).join('');
}

async function loadCleaningStatus() {
  const d = await post({get_cleaning_tasks:'', status:''});
  const STATUS={pending:'Chờ dọn',in_progress:'Đang dọn',done:'Xong'};
  const CLS={pending:'badge-pending',in_progress:'badge-confirmed',done:'badge-delivered'};
  const ds = await post({get_cleaning_staff:''});
  const staffOpts = (ds?.data||[]).map(s=>`<option value="${s.id}">${esc(s.full_name)}</option>`).join('');
  document.getElementById('tb-clean').innerHTML = d?.data?.length
    ? d.data.map((r,i)=>`<tr>
        <td>${i+1}</td>
        <td><b>${esc(r.room_no)}</b></td>
        <td>${esc(r.room_name||'—')}</td>
        <td>${r.assigned_name?`<b>${esc(r.assigned_name)}</b>`:'<span style="color:#94a3b8">Chưa gán</span>'}</td>
        <td><small>${r.created_at}</small></td>
        <td><span class="badge ${CLS[r.status]||''}">${STATUS[r.status]||r.status}</span></td>
        <td>${r.status!=='done'?`<select class="form-control" style="width:130px;padding:2px 6px;font-size:12px" onchange="assignCleaning(${r.id},this.value)"><option value="">-- Gán --</option>${staffOpts}</select>`:'—'}</td>
      </tr>`).join('')
    : '<tr><td colspan="7" style="text-align:center;padding:20px;color:#94a3b8;">Không có phòng nào cần dọn</td></tr>';
  const pending = (d?.data||[]).filter(r=>r.status!=='done').length;
  setBadge('clean', pending);
  setStat('stat-clean', pending);
}

async function assignCleaning(taskId, staffId) {
  if (!staffId) return;
  const r = await postText({assign_cleaning:'', task_id:taskId, staff_id:staffId});
  r.trim()==='1' ? (toast('','Đã gán nhân viên','','success'), loadCleaningStatus()) : toast('','Lỗi','','info');
}

let currentCheckinPayStatus = '';
function openCheckin(bid, name, phone, room, ci, co, dep, payStatus, bookedAt) {
  currentCheckinId = bid;
  currentCheckinPayStatus = payStatus || '';
  const depositLabel = (payStatus === 'deposited' || payStatus === 'paid')
    ? dep + ' VND <span style="color:#22c55e;font-size:12px;">Đã thanh toán</span>'
    : (payStatus === 'pending_verification')
      ? dep + ' VND <span style="color:#f59e0b;font-size:12px;">Chờ xác nhận</span>'
    : dep + ' VND <span style="color:#ef4444;font-size:12px;">Chưa thanh toán</span>';
  const bookedAtLabel = bookedAt ? bookedAt.substring(0,16).replace('T',' ') : '—';
  document.getElementById('modal-info-ci').innerHTML =
    infoGrid({'Khách hàng':name,'SĐT':phone,'Loại phòng':room,'Nhận phòng':ci,'Trả phòng':co,'Thời gian đặt':bookedAtLabel}) +
    `<div class="info-item"><label>Đặt cọc</label><p>${depositLabel}</p></div>`;
  showModal('modal-checkin');
}
async function submitCheckin() {
  if (currentCheckinPayStatus !== 'deposited' && currentCheckinPayStatus !== 'paid' && currentCheckinPayStatus !== 'pending_verification') {
    toast('','Chưa thanh toán cọc!','Khách hàng chưa thanh toán tiền cọc. Vui lòng yêu cầu khách thanh toán cọc trước khi nhận phòng.','danger');
    return;
  }
  const r = await postText({assign_room:'', booking_id:currentCheckinId});
  closeModal('modal-checkin');
  if (r.trim()==='1') { toast('','Nhận phòng thành công!','','success'); loadNewBookings(''); loadActiveBookings(''); pollCounts(); }
  else if (r.trim()==='2') { toast('','Chưa thanh toán cọc!','Không thể nhận phòng vì khách chưa thanh toán tiền cọc.','danger'); }
  else if (r.trim()==='3') { toast('','Chưa đến ngày nhận phòng!','Chỉ được check-in vào đúng ngày đặt phòng trở đi.','warning'); }
  else toast('','Lỗi','Không thể nhận phòng','danger');
}

function openCheckout(bid, name, room_no, co) {
  currentCheckoutId = bid;
  document.getElementById('modal-info-co').innerHTML = infoGrid({
    'Khách hàng':name,'Số phòng':room_no,'Trả phòng dự kiến':co
  });
  showModal('modal-checkout');
}
async function submitCheckout() {
  const r = await postText({checkout:'', booking_id:currentCheckoutId});
  closeModal('modal-checkout');
  if (r.trim()==='1') { toast('','Trả phòng thành công!','Đã tạo task dọn phòng','success'); loadActiveBookings(''); loadCleaningStatus(); pollCounts(); }
  else toast('','Lỗi','Không thể trả phòng','info');
}

async function doCancel(bid) {
  if (!confirm('Huỷ đặt phòng này?')) return;
  const r = await postText({cancel_booking:'', booking_id:bid});
  r.trim()==='1' ? (toast('','Đã huỷ','','info'), loadNewBookings(''), pollCounts()) : toast('','Lỗi','','info');
}

// Polling + init
async function pollCounts() {
  const d = await post({get_counts:''});
  if (!d) return;
  checkAndNotify(d);
  if (activePanel === 'dat-phong')       loadNewBookings('');
  if (activePanel === 'khach-o')         loadActiveBookings('');
  if (activePanel === 'early-checkout')  loadEarlyCheckouts();
  if (activePanel === 'xac-nhan-coc')    loadDepositProofs();
  if (activePanel === 'don-phong')       loadCleaningStatus();
  if (activePanel === 'live-chat')        pollChatSessions();
  if (activePanel === 'hoan-tien')        loadRefundList('');
  if (activePanel === 'hoa-don')          loadInvoice('');
  setBadge('nb', d.new_bookings);
  setBadge('active', d.active);
  setBadge('clean', d.cleaning_pending);
  setBadge('early', d.early_checkouts);
  setBadge('change', d.change_requests);
  setBadge('dep', d.deposit_pending);
  setBadge('chat', d.chat_waiting ?? 0);
  setBadge('refund', d.refund_pending ?? 0);
  setStatIfEmpty('stat-new', d.new_bookings);
  setStatIfEmpty('stat-active', d.active);
  setStatIfEmpty('stat-clean', d.cleaning_pending);
  document.getElementById('stat-change').textContent = d.change_requests;
}

async function loadFutureBookings(s) {
  document.getElementById('tb-future').innerHTML = loadingRow(7);
  const d = await post({get_future_bookings:'', search:s||''});
  if (!d?.data?.length) { document.getElementById('tb-future').innerHTML = emptyRow(7,'','Không có đặt phòng tương lai'); return; }
  setBadge('future', d.count);
  document.getElementById('tb-future').innerHTML = d.data.map((r,i)=>{
    const deposited = r.payment_status === 'deposited' || r.payment_status === 'paid';
    const pending_verif2 = r.payment_status === 'pending_verification';
    const depositBadge = deposited
      ? `<span style="background:#16a34a;color:#fff;border-radius:4px;padding:2px 8px;font-size:11px;">Đã cọc</span>`
      : pending_verif2
        ? `<span style="background:#d97706;color:#fff;border-radius:4px;padding:2px 8px;font-size:11px;">Chờ xác nhận</span>`
        : `<span style="background:#dc2626;color:#fff;border-radius:4px;padding:2px 8px;font-size:11px;">Chưa cọc</span>`;
    return `<tr><td>${i+1}</td><td><span class="badge badge-id">#${r.booking_id}</span><br><small style="color:#9A723A">${esc(r.order_id)}</small></td><td><b>${esc(r.user_name)}</b><br><small>${esc(r.phonenum)}</small></td><td>${esc(r.room_name)}</td><td style="color:#15803d"><b>${r.check_in}</b></td><td style="color:#dc2626"><b>${r.check_out}</b></td><td>${depositBadge}</td></tr>`;
  }).join('');
}

function onPanelSwitch(name) {
  if (name==='dat-phong')       loadNewBookings('');
  if (name==='tuong-lai')       loadFutureBookings('');
  if (name==='khach-o')         loadActiveBookings('');
  if (name==='early-checkout')  loadEarlyCheckouts();
  if (name==='doi-ngay')        loadDateChanges();
  if (name==='xac-nhan-coc')    loadDepositProofs();
  if (name==='don-phong')       loadCleaningStatus();
  if (name==='live-chat')        pollChatSessions();
  if (name==='hoan-tien')        loadRefundList('');
  if (name==='hoa-don')          loadInvoice('');
}

async function loadEarlyCheckouts() {
  document.getElementById('tb-early').innerHTML = loadingRow(10);
  const d = await post({get_early_checkouts:''});
  if (!d?.data?.length) {
    document.getElementById('tb-early').innerHTML = emptyRow(10,'','Không có yêu cầu trả phòng sớm nào');
    return;
  }
  const STATUS_MAP = {
    pending:  '<span style="background:#fef9c3;color:#a16207;padding:2px 10px;border-radius:12px;font-size:11px;font-weight:700">Chờ duyệt</span>',approved: '<span style="background:#dcfce7;color:#15803d;padding:2px 10px;border-radius:12px;font-size:11px;font-weight:700">Đã duyệt</span>',rejected: '<span style="background:#fee2e2;color:#b91c1c;padding:2px 10px;border-radius:12px;font-size:11px;font-weight:700">Từ chối</span>',};
  document.getElementById('tb-early').innerHTML = d.data.map((r,i)=>`<tr><td>${i+1}</td><td><span class="badge badge-id">#${r.booking_id}</span></td><td><b>${esc(r.user_name)}</b><br><small> ${esc(r.phonenum)}</small></td><td>${esc(r.room_name)}</td><td>${esc(r.room_no||'—')}</td><td style="color:#dc2626"><b>${r.original_checkout}</b></td><td style="color:#b45309"><b>${r.new_checkout}</b></td><td style="color:#15803d"><b>${r.new_total} VND</b></td><td>${STATUS_MAP[r.status] || r.status}</td><td><small>${r.datentime}</small></td></tr>`).join('');
}

async function loadDepositProofs() {
  document.getElementById('tb-deposit').innerHTML = loadingRow(8);
  const d = await post({get_deposit_proofs:''});
  if (!d?.data?.length) {
    document.getElementById('tb-deposit').innerHTML = emptyRow(8,'','Không có ảnh chuyển khoản nào chờ xác nhận');
    return;
  }
  document.getElementById('tb-deposit').innerHTML = d.data.map((r,i)=>`
    <tr>
      <td>${i+1}</td>
      <td><span class="badge badge-id">#${r.booking_id}</span><br><small style="color:#9A723A">${esc(r.order_id)}</small></td>
      <td><b>${esc(r.user_name)}</b><br><small>${esc(r.phonenum)}</small></td>
      <td>${esc(r.room_name)}</td>
      <td>${r.check_in}<br><small style="color:#dc2626">→ ${r.check_out}</small></td>
      <td><b style="color:#15803d">${r.deposit} VND</b></td>
      <td>${r.has_proof
              ? `<button class="btn btn-sm" style="background:#B88B4A;color:#fff;border-radius:6px;padding:4px 10px;border:none;cursor:pointer" onclick="viewDepositProof('${esc(r.deposit_proof)}','${esc(r.user_name)}','${r.deposit}')">Xem ảnh</button>`
              : `<span style="color:#f59e0b;font-size:12px">Không có ảnh<br>(kiểm tra lịch sử ngân hàng)</span>`}</td>
      <td>
        <button class="btn btn-success btn-sm" onclick="approveDeposit(${r.booking_id})">Duyệt</button>
        <button class="btn btn-danger btn-sm" style="margin-top:4px" onclick="rejectDeposit(${r.booking_id})">Từ chối</button>
      </td>
    </tr>`).join('');
}

function viewDepositProof(filename, userName, amount) {
  const imgUrl = window.location.origin + window.location.pathname.replace(/nhanvien.*/, '') + 'images/deposit_proofs/' + filename;
  document.getElementById('proof-img').src = imgUrl;
  document.getElementById('proof-user').textContent = userName;
  document.getElementById('proof-amount').textContent = amount + ' VND';
  document.getElementById('modal-proof').style.display = 'flex';
}

function closeProofModal() {
  document.getElementById('modal-proof').style.display = 'none';
  document.getElementById('proof-img').src = '';
}

async function approveDeposit(bid) {
  if (!confirm('Xác nhận duyệt cọc cho đơn #' + bid + '?')) return;
  const r = await postText({approve_deposit:'', booking_id:bid});
  if (r.trim()==='1') { toast('','Đã duyệt cọc!','Khách hàng có thể nhận phòng','success'); loadDepositProofs(); pollCounts(); }
  else toast('','Lỗi','Không thể duyệt','danger');
}

async function rejectDeposit(bid) {
  if (!confirm('Từ chối ảnh này? Khách sẽ phải gửi lại.')) return;
  const r = await postText({reject_deposit:'', booking_id:bid});
  if (r.trim()==='1') { toast('','Đã từ chối','Khách sẽ cần gửi lại ảnh','info'); loadDepositProofs(); }
  else toast('','Lỗi','Không thể từ chối','danger');
}

pollCounts();
loadNewBookings('');
setInterval(pollCounts, 15000);
setInterval(()=>{ if(activePanel==='dat-phong') loadNewBookings(''); }, 20000);
setInterval(()=>{ if(activePanel==='xac-nhan-coc') loadDepositProofs(); }, 20000);

// ══════════════════════════════════════════════════════
// LIVE CHAT — Nhân viên lễ tân
// ══════════════════════════════════════════════════════
var chatCurrentSession = null;
var chatLastMsgId      = 0;
var chatPollTimer      = null;

async function pollChatSessions() {
  const d = await post({chat_get_sessions:''});
  if (!d?.data) return;
  const count = d.count || 0;
  setBadge('chat', count);

  const list = document.getElementById('chat-session-list');
  if (!list) return;
  if (!d.data.length) {
    list.innerHTML = '<div style="color:var(--text-3);font-size:12px;padding:16px;text-align:center">Không có yêu cầu nào</div>';
    return;
  }
  list.innerHTML = d.data.map(s => {
    const isWaiting  = s.status === 'waiting';
    const isUrgent   = isWaiting && Number(s.need_human) === 1;
    const isSelected = chatCurrentSession && chatCurrentSession == s.id;
    const dotColor   = isUrgent ? '#dc2626' : (isWaiting ? '#d97706' : '#16a34a');
    const dot        = `<span style="width:9px;height:9px;border-radius:50%;background:${dotColor};flex-shrink:0;display:inline-block"></span>`;
    const statusTag  = isUrgent
      ? '<span style="background:#fee2e2;color:#b91c1c;padding:1px 6px;border-radius:4px;font-size:10px;font-weight:700;">Cần NV thật!</span>'
      : (isWaiting
          ? '<span style="background:#fef3c7;color:#92400e;padding:1px 6px;border-radius:4px;font-size:10px;font-weight:700;">Lễ tân tự động</span>'
          : '<span style="background:#dcfce7;color:#15803d;padding:1px 6px;border-radius:4px;font-size:10px;font-weight:700;">Đang chat</span>');
    return `<div onclick="staffOpenSession(${s.id})" style="padding:10px;border-radius:8px;cursor:pointer;margin-bottom:5px;background:${isSelected?'#fdf6e9':(isUrgent?'#fff5f5':'transparent')};border:1px solid ${isSelected?'#e2cfa9':(isUrgent?'#fecaca':'transparent')};display:flex;align-items:center;gap:8px">
      ${dot}
      <div style="flex:1;min-width:0">
        <div style="font-weight:700;color:#1a1d2e;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${esc(s.guest_name)}</div>
        <div style="display:flex;align-items:center;gap:6px;margin-top:3px;font-size:11px;color:#64748b">${statusTag} <span>· ${s.msg_count} tin</span></div>
      </div>
    </div>`;
  }).join('');
}

async function staffOpenSession(sid) {
  chatCurrentSession = sid;
  chatLastMsgId = 0;
  document.getElementById('chat-empty-state').style.display = 'none';
  const area = document.getElementById('chat-active-area');
  area.style.display = 'flex';
  document.getElementById('chat-messages-area').innerHTML = '';

  const d = await post({chat_get_messages:'', session_id:sid, last_msg_id:0});
  if (!d?.ok) return;

  document.getElementById('chat-guest-name').textContent = d.guest_name || '—';

  // Lịch sử bot
  if (d.bot_history && d.bot_history.length) {
    const msgArea = document.getElementById('chat-messages-area');
    const div1 = document.createElement('div');
    div1.style.cssText = 'text-align:center;color:var(--text-3);font-size:11px;padding:6px 0;border-bottom:1px dashed var(--border);margin-bottom:8px';
    div1.textContent = '── Lịch sử bot trước đó ──';
    msgArea.appendChild(div1);
    d.bot_history.forEach(m => {
      if (m.role === 'user') _chatMsg('guest', 'Khách', m.content, true);
      else _chatMsg('bot', 'Bot', m.content, true);
    });
    const div2 = document.createElement('div');
    div2.style.cssText = 'text-align:center;color:var(--text-3);font-size:11px;padding:6px 0;border-top:1px dashed var(--border);margin:4px 0 8px';
    div2.textContent = '── Bắt đầu cuộc hội thoại ──';
    msgArea.appendChild(div2);
  }

  // Tin nhắn live
  if (d.messages && d.messages.length) {
    d.messages.forEach(m => {
      _chatMsg(m.sender, m.sender_name, m.message);
      if (m.id > chatLastMsgId) chatLastMsgId = m.id;
    });
  }

  // Tự động take nếu waiting
  if (d.status === 'waiting') {
    await post({chat_take:'', session_id:sid});
    document.getElementById('chat-session-status').textContent = 'Đang chat';
  } else {
    document.getElementById('chat-session-status').textContent = d.status === 'active' ? 'Đang chat' : 'Đã đóng';
  }

  _chatScrollBottom();
  if (chatPollTimer) clearInterval(chatPollTimer);
  chatPollTimer = setInterval(staffPollMessages, 2500);
  pollChatSessions();
}

async function staffPollMessages() {
  if (!chatCurrentSession) return;
  const d = await post({chat_get_messages:'', session_id:chatCurrentSession, last_msg_id:chatLastMsgId});
  if (!d?.ok) return;
  if (d.messages && d.messages.length) {
    d.messages.forEach(m => {
      if (m.id > chatLastMsgId) {
        chatLastMsgId = m.id;
        if (m.sender === 'guest') _chatMsg('guest', m.sender_name, m.message);
      }
    });
  }
  if (d.status === 'closed') { clearInterval(chatPollTimer); chatPollTimer = null; document.getElementById('chat-session-status').textContent = 'Đã đóng'; }
}

async function staffSendMsg() {
  const inp = document.getElementById('chat-staff-input');
  const msg = inp.value.trim(); if (!msg || !chatCurrentSession) return;
  inp.value = ''; inp.style.height = 'auto';
  _chatMsg('staff', '<?php echo htmlspecialchars($_SESSION["staff_name"] ?? "Nhân viên"); ?>', msg);
  await post({chat_send:'', session_id:chatCurrentSession, message:msg});
}
async function staffSuggestReply() {
  if (!chatCurrentSession) return;
  const btn = document.getElementById('btn-ai-suggest');
  const inp = document.getElementById('chat-staff-input');
  btn.disabled = true; btn.textContent = 'Đang soạn...';
  const d = await post({chat_suggest_reply:'', session_id:chatCurrentSession});
  if (d?.ok && d.suggestion) {
    inp.value = d.suggestion;
    inp.style.height = 'auto';
    inp.style.height = Math.min(inp.scrollHeight, 80) + 'px';
    inp.focus();
  } else {
    toast('', 'Không thể tạo gợi ý', d?.msg || 'Thử lại sau', 'warning');
  }
  btn.disabled = false; btn.textContent = 'Gợi ý AI';
}
function staffChatKey(e) { if (e.key==='Enter'&&!e.shiftKey){ e.preventDefault(); staffSendMsg(); } }

async function staffCloseChat() {
  if (!chatCurrentSession) return;
  if (!confirm('Đóng chat với khách này? Bot sẽ tiếp tục hỗ trợ khách.')) return;
  await post({chat_close:'', session_id:chatCurrentSession});
  chatCurrentSession = null; chatLastMsgId = 0;
  if (chatPollTimer) { clearInterval(chatPollTimer); chatPollTimer = null; }
  document.getElementById('chat-empty-state').style.display = 'flex';
  document.getElementById('chat-active-area').style.display = 'none';
  toast('','Đã đóng chat','Bot sẽ tiếp tục hỗ trợ khách','success');
  pollChatSessions();
}

function _chatMsg(sender, name, text, muted) {
  const area = document.getElementById('chat-messages-area');
  const isGuest = sender === 'guest';
  const isBot   = sender === 'bot';
  const isAuto  = sender === 'staff' && name === 'Lễ tân tự động';
  const isUrg   = sender === 'staff' && (name === 'Hệ thống (Ưu tiên)' || name === 'Hệ thống');
  const isStaff = sender === 'staff' && !isAuto && !isUrg;
  const d = document.createElement('div');
  d.style.cssText = `display:flex;gap:8px;align-items:flex-end;${(isStaff||isAuto)?'flex-direction:row-reverse':''}`;
  const avatar   = isGuest ? 'KH' : (isBot ? 'AI' : (isAuto ? 'LT' : (isUrg ? '!' : 'NV')));
  const bubbleBg = isStaff ? '#B88B4A' : (isAuto ? '#fdf6e9' : (isUrg ? '#fef2f2' : (isBot ? '#e2e8f0' : '#f1f5f9')));
  const bubbleBd = isAuto ? 'border:1px solid #e2cfa9;' : (isUrg ? 'border:1px solid #fecaca;' : '');
  const bubbleClr = isStaff ? '#fff' : (isUrg ? '#991b1b' : '#1a1d2e');
  const avatarBg  = isStaff ? '#9a7340' : (isAuto ? '#d4aa6a' : (isUrg ? '#dc2626' : (isBot ? '#cbd5e1' : '#e2cfa9')));
  const avatarClr = (isStaff || isAuto || isUrg) ? '#fff' : '#1a1d2e';
  const radius   = (isStaff || isAuto) ? '14px 14px 4px 14px' : '14px 14px 14px 4px';
  d.innerHTML = `<div style="width:28px;height:28px;border-radius:50%;background:${avatarBg};color:${avatarClr};display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0">${avatar}</div>
    <div style="max-width:75%">
      <div style="font-size:10px;color:#8b91a8;margin-bottom:3px;${(isStaff||isAuto)?'text-align:right':''}">${esc(name)}</div>
      <div style="background:${bubbleBg};${bubbleBd}color:${bubbleClr};padding:8px 12px;border-radius:${radius};font-size:13px;line-height:1.5;opacity:${muted?0.6:1}">${esc(text)}</div>
    </div>`;
  area.appendChild(d);
  _chatScrollBottom();
}
function _chatScrollBottom() { const a = document.getElementById('chat-messages-area'); if(a) a.scrollTop = a.scrollHeight; }

setInterval(pollChatSessions, 5000);
pollChatSessions();

// ── HOÀN TIỀN (lễ tân) ─────────────────────────────────────────
// ══════ ĐỔI NGÀY ══════
let dateChangeTab = 'pending';

function switchDateTab(tab, el) {
  dateChangeTab = tab;
  document.querySelectorAll('#panel-doi-ngay .refund-tab-btn').forEach(b => {
    b.style.color = '#94a3b8'; b.style.borderBottom = '3px solid transparent';
  });
  el.style.color = 'var(--text-1)'; el.style.borderBottom = '3px solid #B88B4A';
  loadDateChanges();
}

const DC_STATUS = {
  pending:  '<span style="background:#fef9c3;color:#a16207;padding:2px 10px;border-radius:12px;font-size:11px;font-weight:700">Chờ duyệt</span>',
  approved: '<span style="background:#dcfce7;color:#15803d;padding:2px 10px;border-radius:12px;font-size:11px;font-weight:700">Đã duyệt</span>',
  rejected: '<span style="background:#fee2e2;color:#b91c1c;padding:2px 10px;border-radius:12px;font-size:11px;font-weight:700">Từ chối</span>',
};

async function loadDateChanges() {
  document.getElementById('tb-date-change').innerHTML = loadingRow(10);
  const d = await post({get_date_changes:'', status: dateChangeTab});
  if (!d?.data?.length) {
    document.getElementById('tb-date-change').innerHTML = emptyRow(10,'','Không có yêu cầu đổi ngày');
    document.getElementById('dc-pending-badge').textContent = '0';
    return;
  }
  const pendingCount = d.data.filter(r => r.status === 'pending').length;
  if (dateChangeTab === 'pending') document.getElementById('dc-pending-badge').textContent = pendingCount;

  document.getElementById('tb-date-change').innerHTML = d.data.map((r,i) => {
    const extraHtml = r.extra_days > 0
      ? `<span style="color:#d97706;font-weight:700">${r.extra_sign}${r.extra_days} đêm (+${r.extra_amt} VND)</span>`
      : r.extra_days < 0
        ? `<span style="color:#16a34a;font-weight:700">${r.extra_sign}${Math.abs(r.extra_days)} đêm (-${r.extra_amt} VND)</span>`
        : `<span style="color:#94a3b8">—</span>`;
    const actionHtml = r.status === 'pending'
      ? `<div style="display:flex;flex-direction:column;gap:4px;">
           <button onclick="actDateChange(${r.req_id},'approve')" style="padding:4px 10px;background:#16a34a;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:12px;font-weight:700">Duyệt</button>
           <button onclick="actDateChange(${r.req_id},'reject')" style="padding:4px 10px;background:#dc2626;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:12px;font-weight:700">Từ chối</button>
         </div>`
      : '—';
    return `<tr>
      <td style="color:#94a3b8">${i+1}</td>
      <td>
        <b style="color:#1a1d2e">${esc(r.user_name)}</b><br>
        <small style="color:#4b5068">${esc(r.phonenum)}</small>
      </td>
      <td style="color:#1a1d2e">${esc(r.room_name)}</td>
      <td style="color:#1a1d2e;font-weight:600">${esc(r.room_no||'—')}</td>
      <td style="font-size:12px;color:#4b5068">${r.original_checkin}<br>→ ${r.original_checkout}</td>
      <td style="font-size:12px;color:#B88B4A;font-weight:600">${r.arrival=='1'?r.original_checkin:r.new_checkin}<br>→ <b>${r.new_checkout}</b></td>
      <td>${extraHtml}</td>
      <td>${DC_STATUS[r.status]||r.status}</td>
      <td style="font-size:11px;color:#94a3b8">${r.datentime}</td>
      <td>${actionHtml}</td>
    </tr>`;
  }).join('');
}

async function actDateChange(reqId, action) {
  if (!confirm(action==='approve' ? 'Xác nhận duyệt yêu cầu đổi ngày?' : 'Xác nhận từ chối yêu cầu này?')) return;
  const d = await post({approve_date_change:'', req_id: reqId, action});
  toast('', d?.status==1 ? 'Thành công' : 'Lỗi', d?.msg || 'Lỗi hệ thống', d?.status==1 ? 'success' : 'info');
  if (d?.status==1) loadDateChanges();
}

let refundTab = 'pending';

function switchRefundTab(tab, el) {
  refundTab = tab;
  document.querySelectorAll('.refund-tab-btn').forEach(b => {
    b.style.color = '#94a3b8'; b.style.borderBottom = '3px solid transparent';
  });
  el.style.color = 'var(--text-1)'; el.style.borderBottom = '3px solid #B88B4A';
  loadRefundList('');
}

async function loadRefundList(s) {
  document.getElementById('tb-refund').innerHTML = '<tr><td colspan="9" style="color:#64748b;padding:20px;text-align:center">Đang tải...</td></tr>';
  const d = await post({get_refund_list:'', search:s||'', status:refundTab});
  if (!d?.data?.length) {
    document.getElementById('tb-refund').innerHTML = '<tr><td colspan="9" style="color:#64748b;padding:20px;text-align:center">Không có dữ liệu</td></tr>'; // 9 cột (đã thêm Thời gian đặt)
    return;
  }
  document.getElementById('tb-refund').innerHTML = d.data.map((r,i) => {
    const bankInfo = (r.refund_bank_name || r.refund_bank_account)
      ? `<div style="font-size:11px;line-height:1.7;text-align:left;">
           <b>NH:</b> ${esc(r.refund_bank_name||'—')}<br>
           <b>STK:</b> ${esc(r.refund_bank_account||'—')}
           ${r.refund_qr_image ? `<br><a href="../images/refund_qr/${esc(r.refund_qr_image)}" target="_blank" style="color:#9A723A;font-size:11px;">Xem QR</a>` : ''}
         </div>`
      : `<span style="color:#64748b;font-size:11px;">Chưa điền</span>`;
    const statusMap = {
      pending:  {bg:'#fef3c7',c:'#92400e',t:'Chờ duyệt'},
      approved: {bg:'#dcfce7',c:'#15803d',t:'Đã duyệt'},
      rejected: {bg:'#fee2e2',c:'#b91c1c',t:'Từ chối'},
    };
    const sm = statusMap[r.refund_status] || statusMap.pending;
    const badge = `<span style="padding:4px 10px;border-radius:4px;font-size:11px;font-weight:700;background:${sm.bg};color:${sm.c};">${sm.t}</span>`;
    let action = '';
    if (r.refund_status === 'pending') {
      action = `<div style="display:flex;flex-direction:column;gap:5px;align-items:center;">
        <button onclick="approveRefund(${r.booking_id})" style="width:100%;padding:5px 10px;background:#16a34a;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:12px;font-weight:700;">Duyệt</button>
        <button onclick="rejectRefundLT(${r.booking_id})" style="width:100%;padding:5px 10px;background:#dc2626;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:12px;font-weight:700;">Từ chối</button>
      </div>`;
    } else if (r.refund_status === 'approved') {
      action = parseInt(r.refund_amount) > 0
        ? `<span style="color:#15803d;font-size:12px;">Đã hoàn tiền</span>`
        : `<span style="color:#94a3b8;font-size:12px;">— Không có cọc</span>`;
    } else {
      action = `<span style="color:#dc2626;font-size:12px;">${esc(r.refund_note||'Từ chối')}</span>`;
    }
    return `<tr>
      <td style="color:#94a3b8">${i+1}</td>
      <td style="text-align:left">
        <span style="background:#B88B4A;color:#fff;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:700;">${esc(r.order_id)}</span><br>
        <b style="color:#1a1d2e;font-size:13px;">${esc(r.user_name)}</b><br>
        <small style="color:#4b5068">${esc(r.phonenum)}</small><br>
        <small style="color:#9A723A">${esc(r.email||'')}</small>
      </td>
      <td style="color:#1a1d2e">${esc(r.room_name)}</td>
      <td style="color:#1a1d2e;font-weight:600">${esc(r.room_no||'—')}</td>
      <td style="color:#94a3b8;font-size:12px;white-space:nowrap">${esc(r.datentime||'—')}</td>
      <td style="color:#15803d;font-size:13px;font-weight:700">
        ${parseInt(r.refund_amount) > 0
          ? parseInt(r.refund_amount).toLocaleString('vi-VN') + ' ₫'
          : '<span style="color:#dc2626;font-size:12px;">Không hoàn</span>'}
      </td>
      <td>${bankInfo}</td>
      <td>${badge}</td>
      <td>${action}</td>
    </tr>`;
  }).join('');
}

async function approveRefund(bid) {
  if (!confirm('Xác nhận đã hoàn tiền cho đơn này?')) return;
  const d = await post({approve_refund:'', booking_id:bid});
  if (d?.status==1) { toast('','Đã duyệt hoàn tiền','','success'); loadRefundList(''); }
  else toast('','Thao tác thất bại','','danger');
}

function rejectRefundLT(bid) {
  document.getElementById('lt_reject_bid').value = bid;
  document.getElementById('lt_reject_note').value = '';
  document.getElementById('ltRejectModal').style.display = 'flex';
}
function closeLtRejectModal() { document.getElementById('ltRejectModal').style.display = 'none'; }
async function confirmLtReject() {
  const bid  = document.getElementById('lt_reject_bid').value;
  const note = document.getElementById('lt_reject_note').value;
  const d = await post({reject_refund:'', booking_id:bid, note});
  if (d?.status==1) { closeLtRejectModal(); toast('','Đã từ chối','','warning'); loadRefundList(''); }
  else toast('','Thao tác thất bại','','danger');
}

// ===== HÓA ĐƠN =====
let _invTab = 'all';

function switchInvoiceTab(tab, el) {
  _invTab = tab;
  document.querySelectorAll('.inv-tab-btn').forEach(b => {
    b.style.color = '#94a3b8';
    b.style.borderBottom = '3px solid transparent';
  });
  el.style.color = 'var(--text-1)';
  el.style.borderBottom = '3px solid #B88B4A';
  loadInvoice(document.getElementById('inv-search')?.value || '');
}

function vnd(n) {
  return Number(n||0).toLocaleString('vi-VN') + ' ₫';
}

async function loadInvoice(s) {
  const tb = document.getElementById('tb-invoice');
  if (!tb) return;
  tb.innerHTML = '<tr><td colspan="11" style="text-align:center;padding:20px;color:#94a3b8;">Đang tải...</td></tr>';
  const d = await post({get_invoice:'', search: s||'', status: _invTab});
  if (!d?.data?.length) {
    tb.innerHTML = '<tr><td colspan="11" style="text-align:center;padding:20px;color:#94a3b8;">Không có hóa đơn nào.</td></tr>';
    return;
  }
    tb.innerHTML = d.data.map((r, i) => {
    const statusMap = { booked: '<span style="background:#166534;color:#bbf7d0;padding:2px 10px;border-radius:10px;font-size:12px;font-weight:700;">Đang ở</span>', checked_out: '<span style="background:#92400e;color:#fef3c7;padding:2px 10px;border-radius:10px;font-size:12px;font-weight:700;">Đã trả phòng</span>' };
    const dueColor = parseInt(r.grand_due) > 0 ? '#dc2626' : '#15803d';
    const dueText  = parseInt(r.grand_due) > 0 ? vnd(r.grand_due) : 'Đã đủ';
    const roomTotal = r.room_total_calc !== undefined ? r.room_total_calc : r.room_total;
    const actionBtns = r.booking_status === 'checked_out'
      ? `<div style="display:flex;flex-direction:column;gap:4px;">
           <button onclick="openChargeLt(${r.booking_id})" style="padding:4px 8px;background:#d97706;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:11px;font-weight:700;white-space:nowrap;">+ Bồi thường</button>
           <button onclick="openChargeConfirm(${r.booking_id})" style="padding:4px 8px;background:#0f766e;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:11px;font-weight:700;white-space:nowrap;">Xác nhận BT</button>
           <button onclick="printInvoiceLt(${r.booking_id})" style="padding:4px 8px;background:#B88B4A;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:11px;font-weight:700;white-space:nowrap;">In HĐ</button>
         </div>`
      : `<button onclick="printInvoiceLt(${r.booking_id})" style="padding:4px 8px;background:#B88B4A;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:11px;font-weight:700;white-space:nowrap;">In HĐ</button>`;
    const ci = (r.check_in||'').substring(0,10).split('-').reverse().join('-');
    const co = (r.check_out||'').substring(0,10).split('-').reverse().join('-');
    const detailData = encodeURIComponent(JSON.stringify({
      order_id: r.order_id, user_name: r.user_name, phonenum: r.phonenum,
      room_name: r.room_name, room_no: r.room_no, ci, co,
      room_total: roomTotal, food_total: r.food_total, charge_total: r.charge_total,
      grand_total: r.grand_total, grand_paid: r.grand_paid, grand_due: r.grand_due
    }));
    return `<tr>
      <td>${i+1}</td>
      <td>
        <span style="font-size:11px;background:#B88B4A22;color:#B88B4A;padding:1px 7px;border-radius:4px;font-weight:700;">${esc(r.order_id)}</span><br>
        <b style="font-size:13px;">${esc(r.user_name)}</b>
        <button onclick="showInvDetail(this)" data-d="${detailData}" style="margin-left:6px;padding:1px 7px;background:#f5efe4;color:#8a642c;border:1px solid #e4d4b7;border-radius:4px;font-size:11px;cursor:pointer;font-weight:600;">Chi tiết</button>
      </td>
      <td><b>${vnd(r.grand_total)}</b></td>
      <td style="color:#15803d;font-weight:600;">${vnd(r.grand_paid)}</td>
      <td style="color:${dueColor};font-weight:700;">${dueText}</td>
      <td>${statusMap[r.booking_status]||r.booking_status}</td>
      <td>${actionBtns}</td>
    </tr>`;
  }).join('');
}

function showInvDetail(btn) {
  const d = JSON.parse(decodeURIComponent(btn.dataset.d));
  document.getElementById('inv-detail-body').innerHTML = `
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px 20px;margin-bottom:14px;">
      <div><label style="font-size:11px;color:#94a3b8;">Mã đơn</label><div style="font-weight:700;color:#B88B4A;">${esc(d.order_id)}</div></div>
      <div><label style="font-size:11px;color:#94a3b8;">Khách hàng</label><div style="font-weight:700;">${esc(d.user_name)}</div></div>
      <div><label style="font-size:11px;color:#94a3b8;">SĐT</label><div>${esc(d.phonenum)}</div></div>
      <div><label style="font-size:11px;color:#94a3b8;">Loại phòng</label><div>${esc(d.room_name)}</div></div>
      <div><label style="font-size:11px;color:#94a3b8;">Số phòng</label><div>P.${esc(d.room_no||'—')}</div></div>
      <div><label style="font-size:11px;color:#94a3b8;">Nhận / Trả</label><div>${esc(d.ci)} → ${esc(d.co)}</div></div>
    </div>
    <hr style="border:none;border-top:1px solid #e8eaf0;margin:10px 0;">
    <div style="display:flex;flex-direction:column;gap:6px;font-size:13px;color:#1a1d2e;">
      <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Tiền phòng</span><span>${vnd(d.room_total)}</span></div>
      <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Đồ ăn</span><span>${parseInt(d.food_total)>0 ? vnd(d.food_total) : '<span style="color:#94a3b8">—</span>'}</span></div>
      <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Bồi thường</span><span>${parseInt(d.charge_total)>0 ? '<span style="color:#d97706;font-weight:600">'+vnd(d.charge_total)+'</span>' : '<span style="color:#94a3b8">—</span>'}</span></div>
      <hr style="border:none;border-top:1px solid #e8eaf0;margin:4px 0;">
      <div style="display:flex;justify-content:space-between;font-weight:700;font-size:14px;"><span>Tổng hóa đơn</span><span>${vnd(d.grand_total)}</span></div>
      <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Đã thu</span><span style="color:#16a34a;font-weight:600;">${vnd(d.grand_paid)}</span></div>
      <div style="display:flex;justify-content:space-between;font-weight:700;"><span>${parseInt(d.grand_due)>0?'Còn lại':'Đã thanh toán'}</span><span style="color:${parseInt(d.grand_due)>0?'#dc2626':'#16a34a'};">${parseInt(d.grand_due)>0?vnd(d.grand_due):'Đã đủ'}</span></div>
    </div>`;
  document.getElementById('modal-inv-detail').style.display = 'flex';
}

// ===== BỒI THƯỜNG (lễ tân) =====
// ── Xác nhận bồi thường (lễ tân) ──────────────────────────────────────
function esc(s) { const d=document.createElement('div'); d.textContent=s||''; return d.innerHTML; }
let _confirmChargeBid = 0;
async function openChargeConfirm(bid) {
  _confirmChargeBid = bid;
  const body = document.getElementById('charge-confirm-body');
  body.innerHTML = '<div style="text-align:center;padding:20px;color:#94a3b8;">Đang tải...</div>';
  document.getElementById('modal-charge-confirm').style.display = 'flex';
  const d = await post({ get_charge_list: '', booking_id: bid });
  if (!d?.data?.length) {
    body.innerHTML = '<div style="text-align:center;padding:20px;color:#94a3b8;">Không có khoản bồi thường nào.</div>';
    return;
  }
  const statusLabel = {
    paid:            '<span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:700;">Đã thu</span>',
    pending_confirm: '<span style="background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:700;">Chờ xác nhận</span>',
    unpaid:          '<span style="background:#fee2e2;color:#b91c1c;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:700;">Chưa thu</span>',
    waived:          '<span style="background:#f0fdf4;color:#16a34a;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:700;">Miễn thu</span>'
  };
  body.innerHTML = d.data.map(c => {
    const st = statusLabel[c.payment_status] || c.payment_status;
    const confirmBtn = (c.payment_status === 'unpaid' || c.payment_status === 'pending_confirm')
      ? `<button onclick="doConfirmCharge(${c.id}, ${_confirmChargeBid})" style="margin-top:8px;padding:5px 14px;background:#B88B4A;color:#fff;border:none;border-radius:5px;font-size:12px;font-weight:700;cursor:pointer;">Xác nhận đã thu</button>`
      : '';
    return `<div id="cc-item-${c.id}" style="border:1px solid #e8eaf0;border-radius:8px;padding:12px;margin-bottom:8px;background:#f8f9fc;color:#1a1d2e;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
        <b style="font-size:13px;">${esc(c.item_name)}</b>${st}
      </div>
      <div style="font-size:12px;color:#4b5068;display:grid;grid-template-columns:1fr 1fr;gap:3px 12px;">
        <span>Loại: ${c.damage_type==='lost'?'Mất':'Hư hại'}</span>
        <span>SL: ${c.quantity}</span>
        <span>Đơn giá: ${vnd(c.unit_charge)}</span>
        <span style="color:#d97706;font-weight:700;">Tổng: ${vnd(c.total_charge)}</span>
      </div>
      ${c.note ? `<div style="font-size:11px;color:#64748b;margin-top:4px;">Ghi chú: ${esc(c.note)}</div>` : ''}
      ${confirmBtn}
    </div>`;
  }).join('');
}

async function doConfirmCharge(chargeId, bookingId) {
  if (!confirm('Xác nhận đã thu tiền khoản bồi thường này?')) return;
  const d = await post({ confirm_charge_lt: '', charge_id: chargeId, booking_id: bookingId });
  if (d?.status == 1) {
    const el = document.getElementById(`cc-item-${chargeId}`);
    if (el) {
      el.querySelector('button')?.remove();
      const stSpan = el.querySelector('span[style*="border-radius"]');
      if (stSpan) stSpan.outerHTML = '<span style="background:#166534;color:#bbf7d0;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:700;">Đã thu</span>';
    }
    loadInvoice(document.getElementById('inv-search')?.value || '');
  } else {
    alert('Lỗi xác nhận, thử lại!');
  }
}

let _chargeItems = [];

async function openChargeLt(bid) {
  document.getElementById('charge-lt-bid').value = bid;
  document.getElementById('charge-lt-qty').value = 1;
  document.getElementById('charge-lt-price').value = 0;
  document.getElementById('charge-lt-note').value = '';
  document.getElementById('charge-lt-custom-wrap').style.display = 'none';
  document.getElementById('modal-charge-lt').style.display = 'flex';
  if (!_chargeItems.length) {
    const d = await post({get_items_lt:''});
    _chargeItems = d?.data || [];
    const sel = document.getElementById('charge-lt-item');
    sel.innerHTML = '<option value="">-- Chọn vật dụng --</option><option value="0">Khác (nhập tên)</option>';
    _chargeItems.forEach(it => {
      const o = document.createElement('option');
      o.value = it.id; o.textContent = it.name; o.dataset.price = it.price;
      sel.appendChild(o);
    });
  }
}

function onChargeItemChange(sel) {
  const opt = sel.options[sel.selectedIndex];
  document.getElementById('charge-lt-custom-wrap').style.display = sel.value === '0' ? 'block' : 'none';
  if (opt?.dataset?.price) document.getElementById('charge-lt-price').value = opt.dataset.price;
}

async function submitChargeLt() {
  const bid   = document.getElementById('charge-lt-bid').value;
  const item  = document.getElementById('charge-lt-item').value;
  const cname = document.getElementById('charge-lt-custom-name').value.trim();
  const qty   = document.getElementById('charge-lt-qty').value;
  const price = document.getElementById('charge-lt-price').value;
  const dtype = document.getElementById('charge-lt-type').value;
  const note  = document.getElementById('charge-lt-note').value;
  if (!item && item !== '0') { toast('','Chọn vật dụng','','info'); return; }
  if (item === '0' && !cname) { toast('','Nhập tên vật dụng','','info'); return; }
  const d = await post({add_charge_lt:'', booking_id:bid, item_id:item||0, custom_name:cname, quantity:qty, unit_charge:price, damage_type:dtype, note});
  document.getElementById('modal-charge-lt').style.display = 'none';
  toast('', d?.status==1 ? d.msg : (d?.msg||'Lỗi'), '', d?.status==1 ? 'success' : 'info');
  if (d?.status==1) loadInvoice(document.getElementById('inv-search')?.value || '');
}

function printInvoiceLt(bid) {
  window.open('print_invoice_lt.php?id=' + bid, '_blank');
}


</script>

<!-- MODAL XEM ẢNH CHUYỂN KHOẢN -->
<div id="modal-proof" style="display:none;position:fixed;inset:0;background:rgba(26,29,46,0.45);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#ffffff;border:1px solid #e8eaf0;border-radius:16px;padding:24px;max-width:520px;width:92%;position:relative;box-shadow:0 12px 36px rgba(26,29,46,0.18);">
    <button onclick="closeProofModal()" style="position:absolute;top:12px;right:16px;background:none;border:none;color:#64748b;font-size:22px;cursor:pointer;">×</button>
    <h4 style="color:#1a1d2e;margin:0 0 6px">Ảnh chuyển khoản</h4>
    <p style="color:#4b5068;font-size:13px;margin:0 0 12px">Khách: <b id="proof-user" style="color:#1a1d2e"></b> — Số tiền: <b id="proof-amount" style="color:#16a34a"></b></p>
    <img id="proof-img" src="" alt="Ảnh CK" style="width:100%;border-radius:10px;max-height:420px;object-fit:contain;background:#f8f9fc;border:1px solid #e8eaf0;">
  </div>
</div>

<!-- MODAL TỪ CHỐI HOÀN TIỀN (lễ tân) -->
<div id="ltRejectModal" style="display:none;position:fixed;inset:0;background:rgba(26,29,46,0.45);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#ffffff;border:1px solid #e8eaf0;border-radius:12px;width:400px;max-width:95%;box-shadow:0 12px 36px rgba(26,29,46,0.18);">
    <div style="background:#dc2626;color:#fff;padding:14px 18px;display:flex;justify-content:space-between;align-items:center;border-radius:12px 12px 0 0;">
      <span style="font-weight:700;">Từ chối hoàn tiền</span>
      <button onclick="closeLtRejectModal()" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;">×</button>
    </div>
    <div style="padding:18px;">
      <label style="font-size:12px;font-weight:700;color:#4b5068;display:block;margin-bottom:6px;">Lý do từ chối (tuỳ chọn)</label>
      <textarea id="lt_reject_note" rows="3" placeholder="Nhập lý do..."
        style="width:100%;padding:9px;background:#f8f9fc;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#1a1d2e;box-sizing:border-box;resize:none;outline:none;"></textarea>
      <input type="hidden" id="lt_reject_bid">
    </div>
    <div style="display:flex;justify-content:flex-end;gap:8px;padding:12px 18px;border-top:1px solid #f0f1f7;">
      <button onclick="closeLtRejectModal()" style="padding:8px 16px;background:#f1f5f9;color:#4b5068;border:1px solid #e8eaf0;border-radius:6px;cursor:pointer;font-weight:600;">Huỷ</button>
      <button onclick="confirmLtReject()" style="padding:8px 16px;background:#dc2626;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:700;">Xác nhận từ chối</button>
    </div>
  </div>
</div>


<!-- MODAL CHI TIẾT HÓA ĐƠN -->
<div id="modal-inv-detail" style="display:none;position:fixed;inset:0;background:rgba(26,29,46,0.45);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#ffffff;border:1px solid #e8eaf0;border-radius:12px;width:420px;max-width:96%;box-shadow:0 12px 36px rgba(26,29,46,0.18);">
    <div style="background:#B88B4A;color:#fff;padding:14px 18px;display:flex;justify-content:space-between;align-items:center;border-radius:12px 12px 0 0;">
      <span style="font-weight:700;">Chi tiết hóa đơn</span>
      <button onclick="document.getElementById('modal-inv-detail').style.display='none'" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;">×</button>
    </div>
    <div id="inv-detail-body" style="padding:18px;color:#1a1d2e;"></div>
    <div style="display:flex;justify-content:flex-end;padding:12px 18px;border-top:1px solid #f0f1f7;">
      <button onclick="document.getElementById('modal-inv-detail').style.display='none'" style="padding:8px 20px;background:#f1f5f9;color:#4b5068;border:1px solid #e8eaf0;border-radius:6px;cursor:pointer;font-weight:600;">Đóng</button>
    </div>
  </div>
</div>

<!-- MODAL XÁC NHẬN BỒI THƯỜNG (lễ tân) -->
<div id="modal-charge-confirm" style="display:none;position:fixed;inset:0;background:rgba(26,29,46,0.45);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#ffffff;border:1px solid #e8eaf0;border-radius:12px;width:460px;max-width:96%;max-height:88vh;overflow-y:auto;box-shadow:0 12px 36px rgba(26,29,46,0.18);">
    <div style="background:#B88B4A;color:#fff;padding:14px 18px;display:flex;justify-content:space-between;align-items:center;border-radius:12px 12px 0 0;position:sticky;top:0;z-index:1;">
      <span style="font-weight:700;">Xác nhận bồi thường</span>
      <button onclick="document.getElementById('modal-charge-confirm').style.display='none'" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;">×</button>
    </div>
    <div id="charge-confirm-body" style="padding:16px;"></div>
    <div style="display:flex;justify-content:flex-end;padding:12px 18px;border-top:1px solid #f0f1f7;position:sticky;bottom:0;background:#ffffff;">
      <button onclick="document.getElementById('modal-charge-confirm').style.display='none'" style="padding:8px 20px;background:#f1f5f9;color:#4b5068;border:1px solid #e8eaf0;border-radius:6px;cursor:pointer;font-weight:600;">Đóng</button>
    </div>
  </div>
</div>

<!-- MODAL THÊM BỒI THƯỜNG (lễ tân) -->
<div id="modal-charge-lt" style="display:none;position:fixed;inset:0;background:rgba(26,29,46,0.45);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#ffffff;border:1px solid #e8eaf0;border-radius:12px;width:440px;max-width:96%;box-shadow:0 12px 36px rgba(26,29,46,0.18);">
    <div style="background:#B88B4A;color:#fff;padding:14px 18px;display:flex;justify-content:space-between;align-items:center;border-radius:12px 12px 0 0;">
      <span style="font-weight:700;">Thêm khoản bồi thường</span>
      <button onclick="document.getElementById('modal-charge-lt').style.display='none'" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;">×</button>
    </div>
    <div style="padding:18px;display:flex;flex-direction:column;gap:12px;">
      <input type="hidden" id="charge-lt-bid">
      <div>
        <label style="font-size:12px;color:#4b5068;font-weight:600;display:block;margin-bottom:4px;">Vật dụng</label>
        <select id="charge-lt-item" style="width:100%;padding:8px;background:#f8f9fc;border:1px solid #e8eaf0;border-radius:6px;color:#1a1d2e;font-size:13px;" onchange="onChargeItemChange(this)">
          <option value="">-- Chọn vật dụng --</option>
          <option value="0">Khác (nhập tên)</option>
        </select>
      </div>
      <div id="charge-lt-custom-wrap" style="display:none;">
        <label style="font-size:12px;color:#4b5068;font-weight:600;display:block;margin-bottom:4px;">Tên vật dụng</label>
        <input id="charge-lt-custom-name" type="text" placeholder="Nhập tên..." style="width:100%;padding:8px;background:#f8f9fc;border:1px solid #e8eaf0;border-radius:6px;color:#1a1d2e;font-size:13px;box-sizing:border-box;">
      </div>
      <div style="display:flex;gap:10px;">
        <div style="flex:1;">
          <label style="font-size:12px;color:#4b5068;font-weight:600;display:block;margin-bottom:4px;">Loại</label>
          <select id="charge-lt-type" style="width:100%;padding:8px;background:#f8f9fc;border:1px solid #e8eaf0;border-radius:6px;color:#1a1d2e;font-size:13px;">
            <option value="damaged">Hư hại</option>
            <option value="lost">Mất</option>
          </select>
        </div>
        <div style="flex:1;">
          <label style="font-size:12px;color:#4b5068;font-weight:600;display:block;margin-bottom:4px;">Số lượng</label>
          <input id="charge-lt-qty" type="number" min="1" value="1" style="width:100%;padding:8px;background:#f8f9fc;border:1px solid #e8eaf0;border-radius:6px;color:#1a1d2e;font-size:13px;box-sizing:border-box;">
        </div>
        <div style="flex:1;">
          <label style="font-size:12px;color:#4b5068;font-weight:600;display:block;margin-bottom:4px;">Đơn giá (VND)</label>
          <input id="charge-lt-price" type="number" min="0" value="0" style="width:100%;padding:8px;background:#f8f9fc;border:1px solid #e8eaf0;border-radius:6px;color:#1a1d2e;font-size:13px;box-sizing:border-box;">
        </div>
      </div>
      <div>
        <label style="font-size:12px;color:#4b5068;font-weight:600;display:block;margin-bottom:4px;">Ghi chú (tuỳ chọn)</label>
        <textarea id="charge-lt-note" rows="2" style="width:100%;padding:8px;background:#f8f9fc;border:1px solid #e8eaf0;border-radius:6px;color:#1a1d2e;font-size:13px;resize:none;box-sizing:border-box;outline:none;"></textarea>
      </div>
    </div>
    <div style="display:flex;justify-content:flex-end;gap:8px;padding:12px 18px;border-top:1px solid #f0f1f7;">
      <button onclick="document.getElementById('modal-charge-lt').style.display='none'" style="padding:8px 16px;background:#f1f5f9;color:#4b5068;border:1px solid #e8eaf0;border-radius:6px;cursor:pointer;font-weight:600;">Huỷ</button>
      <button onclick="submitChargeLt()" style="padding:8px 16px;background:#B88B4A;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:700;">Lưu bồi thường</button>
    </div>
  </div>
</div>

</body></html>