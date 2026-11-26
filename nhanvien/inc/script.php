<script>
// ── Clock ────────────────────────────────────────────────────────────
function updateClock(){
  document.getElementById('clock').textContent=new Date().toLocaleTimeString('vi-VN',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
}
setInterval(updateClock,1000); updateClock();
document.addEventListener('DOMContentLoaded',()=>{const el=document.getElementById('today-date');
  if(el) el.textContent=new Date().toLocaleDateString('vi-VN',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
});

// ── AJAX helpers ─────────────────────────────────────────────────────
function post(payload){
  const fd=new FormData();
  for(const k in payload) fd.append(k,payload[k]);
  return fetch('ajax/data.php',{method:'POST',body:fd}).then(r=>r.json()).catch(()=>null);
}
function postText(payload){
  const fd=new FormData();
  for(const k in payload) fd.append(k,payload[k]);
  return fetch('ajax/data.php',{method:'POST',body:fd}).then(r=>r.text()).catch(()=>'0');
}

// ── Toast ────────────────────────────────────────────────────────────
function toast(icon,title,msg,type='info',dur=4000){
  const area=document.getElementById('toast-area');
  if (icon === 'error') { icon = ''; if (type === 'info') type = 'danger'; }
  const dotColors = { success:'#16a34a', warning:'#d97706', danger:'#dc2626', info:'#B88B4A' };
  const iconHtml = icon
    ? `<span class="t-icon">${icon}</span>`
    : `<span style="width:9px;height:9px;border-radius:50%;background:${dotColors[type]||'#B88B4A'};flex-shrink:0;margin-top:6px;"></span>`;
  const d=document.createElement('div');
  d.className=`toast toast-${type}`;
  d.innerHTML=`${iconHtml}<div><div class="t-title">${title}</div>${msg?`<div class="t-msg">${msg}</div>`:''}</div>`;area.appendChild(d);
  setTimeout(()=>{d.style.opacity='0';d.style.transform='translateX(40px)';d.style.transition='.3s';setTimeout(()=>d.remove(),300);},dur);
}

// ── Modal ────────────────────────────────────────────────────────────
function showModal(id){document.getElementById(id).classList.add('show');}
function closeModal(id){document.getElementById(id).classList.remove('show');}

// ── Table helpers ────────────────────────────────────────────────────
function loadingRow(cols){return`<tr><td colspan="${cols}" class="empty-msg">Đang tải...</td></tr>`;}
function emptyRow(cols,ico,msg){return`<tr><td colspan="${cols}" class="empty-msg">${ico?`<span class="ico">${ico}</span>`:''}${msg}</td></tr>`;}// ── Info grid for modals ─────────────────────────────────────────────
function infoGrid(obj){
  return Object.entries(obj).map(([k,v])=>`<div class="info-item"><label>${k}</label><p>${esc(String(v))}</p></div>`).join('');
}

// ── Badge & stat helpers ─────────────────────────────────────────────
function setBadge(id,count){
  const el=document.getElementById('badge-'+id);
  if(!el) return;
  if(count>0){el.textContent=count;el.style.display='inline-block';}
  else el.style.display='none';
}
function setStatIfEmpty(id,val){
  const el=document.getElementById(id);
  if(el && el.textContent==='—') el.textContent=val;
}
function setStat(id,val){
  const el=document.getElementById(id);
  if(el) el.textContent=val;
}

// ── Sound notification ───────────────────────────────────────────────
function playNotif(type) {
  try {
    const ctx = new (window.AudioContext || window.webkitAudioContext)();
    const o = ctx.createOscillator();
    const g = ctx.createGain();
    o.connect(g); g.connect(ctx.destination);
    if (type === 'booking') {
      o.frequency.setValueAtTime(880, ctx.currentTime);
      o.frequency.setValueAtTime(1100, ctx.currentTime + 0.15);
      o.frequency.setValueAtTime(880, ctx.currentTime + 0.3);
      g.gain.setValueAtTime(0.3, ctx.currentTime);
      g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.6);
      o.start(); o.stop(ctx.currentTime + 0.6);
    } else if (type === 'food') {
      o.frequency.setValueAtTime(660, ctx.currentTime);
      o.frequency.setValueAtTime(880, ctx.currentTime + 0.1);
      g.gain.setValueAtTime(0.2, ctx.currentTime);
      g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
      o.start(); o.stop(ctx.currentTime + 0.4);
    } else if (type === 'clean') {
      o.frequency.setValueAtTime(550, ctx.currentTime);
      o.frequency.setValueAtTime(700, ctx.currentTime + 0.1);
      g.gain.setValueAtTime(0.2, ctx.currentTime);
      g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
      o.start(); o.stop(ctx.currentTime + 0.4);
    } else {
      o.frequency.setValueAtTime(440, ctx.currentTime);
      g.gain.setValueAtTime(0.15, ctx.currentTime);
      g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.3);
      o.start(); o.stop(ctx.currentTime + 0.3);
    }
  } catch(e) {}
}

// ── Prev counts để phát âm khi có mới ───────────────────────────────
const _prev = { new_bookings:0, food_pending:0, food_confirmed:0, cleaning_pending:0 };
const STAFF_ROLE = '<?php echo $_SESSION["staff_role"]; ?>';function checkAndNotify(d) {
  if (!d) return;

  // Đặt phòng mới → chỉ lễ tân và quản lý
  if ((STAFF_ROLE==='le_tan'||STAFF_ROLE==='manager') && d.new_bookings > _prev.new_bookings) {
    playNotif('booking');
    toast('','Đặt phòng mới!',`Có ${d.new_bookings} lượt chờ nhận phòng`,'success');
  }

  // Đơn ẩm thực mới → chỉ bếp trưởng và quản lý
  if ((STAFF_ROLE==='bep_truong'||STAFF_ROLE==='manager') && d.food_pending > _prev.food_pending) {
    playNotif('food');
    toast('','Đơn ẩm thực mới!',`Có ${d.food_pending} đơn chờ xác nhận`,'warning');
  }

  // Bếp trưởng đã kiểm → nhân viên giao
  if (STAFF_ROLE==='nhan_vien' && d.food_checked > _prev.food_checked) {
    playNotif('food');
    toast('','Có món cần giao!',`Có ${d.food_checked} đơn chờ giao`,'info');
  }

  // Phòng cần dọn → chỉ nhân viên dọn phòng, lễ tân và quản lý
  if ((STAFF_ROLE==='nhan_vien'||STAFF_ROLE==='le_tan'||STAFF_ROLE==='manager') && d.cleaning_pending > _prev.cleaning_pending) {
    playNotif('clean');
    toast('','Phòng cần dọn!',`Có ${d.cleaning_pending} phòng chờ dọn`,'warning');
  }

  _prev.new_bookings     = d.new_bookings     ?? _prev.new_bookings;
  _prev.food_pending     = d.food_pending     ?? _prev.food_pending;
  _prev.food_confirmed   = d.food_confirmed   ?? _prev.food_confirmed;
  _prev.cleaning_pending = d.cleaning_pending ?? _prev.cleaning_pending;
}

function esc(s){
  if(!s) return '';
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Panel system ─────────────────────────────────────────────────────
let activePanel='dashboard';
function buildNav(navItems, panels){
  const nav=document.getElementById('sidebar-nav');
  nav.innerHTML=navItems.map(n=>`<button class="nav-item${n.id==='dashboard'?' active':''}" onclick="switchPanel('${n.id}')" id="nav-${n.id}">${n.label}
      ${n.badge?`<span class="nav-badge" id="badge-${n.badge}"></span>`:''}
    </button>`).join('');
}
function switchPanel(name){
  activePanel=name;
  document.querySelectorAll('.panel').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  const panel=document.getElementById('panel-'+name);
  const navBtn=document.getElementById('nav-'+name);
  if(panel) panel.classList.add('active');
  if(navBtn) navBtn.classList.add('active');
  const titleMap=window.PANELS_CFG||{};
  document.getElementById('topbar-title').textContent=titleMap[name]||name;
  if(typeof onPanelSwitch==='function') onPanelSwitch(name);
}
</script>
