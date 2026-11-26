<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════
   RESET & BASE
══════════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg:          #f5f6fa;
  --surface:     #ffffff;
  --surface-2:   #f8f9fc;
  --border:      #e8eaf0;
  --border-soft: #f0f1f7;

  --text-1: #1a1d2e;
  --text-2: #4b5068;
  --text-3: #8b91a8;

  --gold:       #B88B4A;
  --gold-light: #f5efe4;
  --gold-dark:  #9a7340;

  --blue:        #3b6ef5;
  --blue-light:  #eef2ff;
  --green:       #16a34a;
  --green-light: #f0fdf4;
  --red:         #dc2626;
  --red-light:   #fef2f2;
  --amber:       #d97706;
  --amber-light: #fffbeb;
  --purple:      #7c3aed;
  --purple-light:#f5f3ff;
  --cyan:        #0891b2;
  --cyan-light:  #ecfeff;

  --radius-sm: 8px;
  --radius:    12px;
  --radius-lg: 16px;
  --radius-xl: 20px;

  --shadow-sm: 0 1px 3px rgba(26,29,46,.06), 0 1px 2px rgba(26,29,46,.04);
  --shadow:    0 4px 12px rgba(26,29,46,.08), 0 1px 3px rgba(26,29,46,.05);
  --shadow-lg: 0 12px 32px rgba(26,29,46,.12), 0 4px 8px rgba(26,29,46,.06);

  --sidebar-w: 248px;
  --topbar-h:  62px;
}

body {
  font-family: 'Be Vietnam Pro', sans-serif;
  background: var(--bg);
  color: var(--text-1);
  min-height: 100vh;
  display: flex;
  overflow: hidden;
  font-size: 13.5px;
  line-height: 1.5;
  -webkit-font-smoothing: antialiased;
}

/* ══════════════════════════════════════════════
   SCROLLBAR
══════════════════════════════════════════════ */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }
::-webkit-scrollbar-thumb:hover { background: var(--text-3); }

/* ══════════════════════════════════════════════
   SIDEBAR
══════════════════════════════════════════════ */
#sidebar {
  width: var(--sidebar-w);
  min-width: var(--sidebar-w);
  background: var(--surface);
  border-right: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  height: 100vh;
  position: sticky;
  top: 0;
  box-shadow: var(--shadow-sm);
  z-index: 100;
}

.sb-logo {
  padding: 22px 20px 18px;
  border-bottom: 1px solid var(--border-soft);
}
.sb-logo h2 {
  color: var(--gold);
  font-size: 17px;
  font-weight: 800;
  letter-spacing: -.3px;
}
.sb-logo p {
  color: var(--text-3);
  font-size: 11px;
  margin-top: 2px;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: .6px;
}

.sb-user {
  padding: 14px 20px;
  border-bottom: 1px solid var(--border-soft);
  display: flex;
  align-items: center;
  gap: 11px;
}
.sb-avatar {
  width: 38px;
  height: 38px;
  background: linear-gradient(135deg, var(--gold), #d4a464);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  flex-shrink: 0;
  box-shadow: 0 2px 8px rgba(184,139,74,.3);
}
.sb-user-info small {
  color: var(--text-3);
  font-size: 10.5px;
  display: block;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: .5px;
}
.sb-user-info span {
  font-size: 13px;
  font-weight: 700;
  color: var(--text-1);
}

nav { flex: 1; padding: 12px 10px; overflow-y: auto; }

.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  cursor: pointer;
  color: var(--text-2);
  font-size: 13px;
  font-weight: 500;
  transition: all .18s ease;
  position: relative;
  border: none;
  background: none;
  width: 100%;
  text-align: left;
  border-radius: var(--radius-sm);
  margin-bottom: 2px;
}
.nav-item:hover {
  color: var(--text-1);
  background: var(--surface-2);
}
.nav-item.active {
  color: var(--gold-dark);
  background: var(--gold-light);
  font-weight: 700;
}
.nav-item.active::before {
  content: '';
  position: absolute;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 3px;
  height: 20px;
  background: var(--gold);
  border-radius: 0 3px 3px 0;
}
.nav-badge {
  margin-left: auto;
  background: var(--red);
  color: #fff;
  font-size: 10px;
  font-weight: 700;
  padding: 2px 7px;
  border-radius: 20px;
  min-width: 20px;
  text-align: center;
  display: none;
}

.sb-bottom { padding: 12px 10px; border-top: 1px solid var(--border-soft); }
.btn-logout {
  width: 100%;
  padding: 10px;
  background: transparent;
  border: 1px solid #fecaca;
  color: var(--red);
  border-radius: var(--radius-sm);
  font-size: 13px;
  cursor: pointer;
  font-weight: 600;
  transition: .18s;
  font-family: inherit;
}
.btn-logout:hover { background: var(--red-light); border-color: var(--red); }

/* ══════════════════════════════════════════════
   MAIN + TOPBAR
══════════════════════════════════════════════ */
#main {
  flex: 1;
  display: flex;
  flex-direction: column;
  height: 100vh;
  overflow: hidden;
}

#topbar {
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  padding: 0 28px;
  height: var(--topbar-h);
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-shrink: 0;
  box-shadow: var(--shadow-sm);
}
.topbar-title {
  font-size: 16px;
  font-weight: 700;
  color: var(--text-1);
}
.topbar-right { display: flex; align-items: center; gap: 20px; }
.topbar-time {
  color: var(--text-3);
  font-size: 12.5px;
  font-weight: 500;
  background: var(--surface-2);
  padding: 5px 12px;
  border-radius: 99px;
  border: 1px solid var(--border);
}
.topbar-name {
  color: var(--text-2);
  font-size: 13px;
  font-weight: 600;
}

/* ══════════════════════════════════════════════
   CONTENT
══════════════════════════════════════════════ */
#content { flex: 1; overflow-y: auto; padding: 28px; }

.panel { display: none; }
.panel.active { display: block; animation: fadeUp .25s ease; }
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(8px); }
  to   { opacity: 1; transform: translateY(0); }
}

.panel-header { margin-bottom: 24px; }
.panel-header h3 {
  font-size: 21px;
  font-weight: 800;
  color: var(--text-1);
  letter-spacing: -.4px;
}
.panel-header p {
  color: var(--text-3);
  font-size: 13px;
  margin-top: 4px;
  font-weight: 400;
}

/* ══════════════════════════════════════════════
   STAT CARDS
══════════════════════════════════════════════ */
.stats-row {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 28px;
}
.stat-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 20px 22px;
  box-shadow: var(--shadow-sm);
  position: relative;
  overflow: hidden;
  transition: box-shadow .2s, transform .2s;
}
.stat-card:hover {
  box-shadow: var(--shadow);
  transform: translateY(-2px);
}
.stat-card::after {
  content: '';
  position: absolute;
  top: 0; right: 0;
  width: 80px; height: 80px;
  border-radius: 0 var(--radius-lg) 0 80px;
  opacity: .07;
}
.stat-card .label {
  font-size: 11px;
  color: var(--text-3);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .6px;
  margin-bottom: 10px;
}
.stat-card .value {
  font-size: 34px;
  font-weight: 800;
  line-height: 1;
  letter-spacing: -1px;
}
.stat-card .sub {
  font-size: 11.5px;
  color: var(--text-3);
  margin-top: 6px;
  font-weight: 500;
}

.stat-green  { border-top: 3px solid var(--green);  }
.stat-green .value  { color: var(--green); }
.stat-green::after  { background: var(--green); }

.stat-amber  { border-top: 3px solid var(--amber);  }
.stat-amber .value  { color: var(--amber); }
.stat-amber::after  { background: var(--amber); }

.stat-blue   { border-top: 3px solid var(--blue);   }
.stat-blue .value   { color: var(--blue); }
.stat-blue::after   { background: var(--blue); }

.stat-red    { border-top: 3px solid var(--red);    }
.stat-red .value    { color: var(--red); }
.stat-red::after    { background: var(--red); }

.stat-purple { border-top: 3px solid var(--purple); }
.stat-purple .value { color: var(--purple); }
.stat-purple::after { background: var(--purple); }

/* ══════════════════════════════════════════════
   TOOLBAR + SEARCH
══════════════════════════════════════════════ */
.toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  gap: 10px;
}
.search-bar {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 9px 14px;
  color: var(--text-1);
  font-size: 13px;
  width: 280px;
  outline: none;
  transition: .18s;
  font-family: inherit;
}
.search-bar:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,139,74,.12); }
.search-bar::placeholder { color: var(--text-3); }

/* ══════════════════════════════════════════════
   TABLE
══════════════════════════════════════════════ */
.table-wrap {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  overflow-x: auto;
  box-shadow: var(--shadow-sm);
}
table { width: 100%; border-collapse: collapse; font-size: 13px; }
thead th {
  padding: 13px 18px;
  background: var(--surface-2);
  color: var(--text-3);
  font-weight: 700;
  font-size: 10.5px;
  text-transform: uppercase;
  letter-spacing: .6px;
  text-align: left;
  border-bottom: 1px solid var(--border);
}
tbody td {
  padding: 13px 18px;
  border-bottom: 1px solid var(--border-soft);
  vertical-align: middle;
  color: var(--text-1);
}
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: var(--surface-2); transition: background .12s; }
.empty-msg {
  text-align: center;
  padding: 48px;
  color: var(--text-3);
  font-size: 13px;
}
.empty-msg .ico { font-size: 36px; display: block; margin-bottom: 10px; }

/* ══════════════════════════════════════════════
   BADGES
══════════════════════════════════════════════ */
.badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 3px 10px;
  border-radius: 99px;
  font-size: 11px;
  font-weight: 700;
}
.badge-id        { background: var(--gold-light);   color: var(--gold-dark); }
.badge-pending   { background: var(--amber-light);  color: var(--amber);  }
.badge-confirmed { background: var(--blue-light);   color: var(--blue);   }
.badge-preparing { background: #fff7ed;              color: #ea580c;       }
.badge-delivered { background: var(--green-light);  color: var(--green);  }
.badge-cancelled { background: var(--red-light);    color: var(--red);    }
.badge-active    { background: var(--green-light);  color: var(--green);  }
.badge-manager   { background: var(--purple-light); color: var(--purple); }

/* ══════════════════════════════════════════════
   BUTTONS
══════════════════════════════════════════════ */
.btn {
  padding: 8px 16px;
  border: none;
  border-radius: var(--radius-sm);
  font-size: 12.5px;
  font-weight: 700;
  cursor: pointer;
  transition: .18s;
  font-family: inherit;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}
.btn-primary  { background: var(--gold);  color: #fff; box-shadow: 0 2px 6px rgba(184,139,74,.3); }
.btn-primary:hover  { background: var(--gold-dark); box-shadow: 0 4px 12px rgba(184,139,74,.35); }
.btn-success  { background: var(--green); color: #fff; box-shadow: 0 2px 6px rgba(22,163,74,.25); }
.btn-success:hover  { background: #15803d; }
.btn-danger   { background: var(--red-light); border: 1px solid #fecaca; color: var(--red); }
.btn-danger:hover   { background: var(--red); color: #fff; }
.btn-info     { background: var(--gold-light); border: 1px solid #e2cfa9; color: var(--gold-dark); }
.btn-info:hover     { background: var(--gold); border-color: var(--gold); color: #fff; }
.btn-sm { padding: 5px 10px; font-size: 11.5px; }

/* ══════════════════════════════════════════════
   MODAL
══════════════════════════════════════════════ */
.modal-bg {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(26,29,46,.4);
  backdrop-filter: blur(6px);
  z-index: 1000;
  align-items: center;
  justify-content: center;
}
.modal-bg.show { display: flex; animation: fadeIn .2s ease; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

.modal {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-xl);
  padding: 32px;
  width: 500px;
  max-width: 95vw;
  box-shadow: var(--shadow-lg);
  animation: scaleIn .2s ease;
}
@keyframes scaleIn {
  from { opacity: 0; transform: scale(.95) translateY(-8px); }
  to   { opacity: 1; transform: scale(1)   translateY(0); }
}
.modal h4 {
  font-size: 17px;
  font-weight: 800;
  margin-bottom: 22px;
  color: var(--text-1);
}
.info-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
  margin-bottom: 18px;
  background: var(--surface-2);
  border-radius: var(--radius);
  padding: 16px;
  border: 1px solid var(--border-soft);
}
.info-item label {
  display: block;
  font-size: 10.5px;
  color: var(--text-3);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .5px;
  margin-bottom: 4px;
}
.info-item p { font-size: 14px; font-weight: 600; color: var(--text-1); }
.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 24px;
  padding-top: 20px;
  border-top: 1px solid var(--border-soft);
}

/* ══════════════════════════════════════════════
   FORM CONTROLS
══════════════════════════════════════════════ */
.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
  margin-bottom: 16px;
}
.form-group { margin-bottom: 16px; }
.form-group label {
  display: block;
  font-size: 11px;
  color: var(--text-2);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .5px;
  margin-bottom: 7px;
}
.form-control {
  width: 100%;
  padding: 10px 13px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  color: var(--text-1);
  font-size: 13px;
  outline: none;
  transition: .18s;
  font-family: inherit;
}
.form-control:focus {
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(184,139,74,.12);
}
.status-select {
  padding: 5px 10px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  color: var(--text-1);
  font-size: 11.5px;
  font-weight: 600;
  cursor: pointer;
  outline: none;
  font-family: inherit;
}

/* ══════════════════════════════════════════════
   FOOD CARDS
══════════════════════════════════════════════ */
.food-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 20px;
  margin-bottom: 14px;
  box-shadow: var(--shadow-sm);
  transition: box-shadow .2s, transform .2s;
}
.food-card:hover {
  box-shadow: var(--shadow);
  transform: translateY(-1px);
}
.food-card .fc-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 12px;
}
.food-card .fc-id {
  font-size: 11px;
  color: var(--text-3);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: .4px;
}
.food-card .fc-room {
  font-size: 16px;
  font-weight: 700;
  color: var(--text-1);
  margin-top: 3px;
}
.food-card .fc-items {
  background: var(--surface-2);
  border-radius: var(--radius-sm);
  padding: 10px 13px;
  margin: 10px 0;
  border: 1px solid var(--border-soft);
}
.food-card .fc-item {
  font-size: 13px;
  color: var(--text-2);
  padding: 3px 0;
}
.food-card .fc-note {
  font-size: 12px;
  color: var(--amber);
  font-style: italic;
  margin-top: 8px;
  background: var(--amber-light);
  padding: 6px 10px;
  border-radius: var(--radius-sm);
  border-left: 2px solid var(--amber);
}
.food-card .fc-time {
  font-size: 11.5px;
  color: var(--text-3);
  margin-top: 8px;
  font-weight: 500;
}

.confirm-btn {
  width: 100%;
  padding: 13px;
  border: none;
  border-radius: var(--radius);
  font-size: 13.5px;
  font-weight: 700;
  cursor: pointer;
  margin-top: 12px;
  transition: .18s;
  font-family: inherit;
}
.confirm-btn-confirm {
  background: var(--blue-light);
  border: 1.5px solid #bfdbfe;
  color: var(--blue);
}
.confirm-btn-confirm:hover { background: var(--blue); color: #fff; }
.confirm-btn-deliver {
  background: var(--green-light);
  border: 1.5px solid #bbf7d0;
  color: var(--green);
}
.confirm-btn-deliver:hover { background: var(--green); color: #fff; }

/* ══════════════════════════════════════════════
   TASK CARDS (dọn phòng)
══════════════════════════════════════════════ */
.task-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 20px;
  margin-bottom: 14px;
  box-shadow: var(--shadow-sm);
  transition: box-shadow .2s, transform .2s;
}
.task-card:hover {
  box-shadow: var(--shadow);
  transform: translateY(-1px);
}
.task-card .tc-room {
  font-size: 19px;
  font-weight: 800;
  color: var(--text-1);
  margin-bottom: 4px;
}
.task-card .tc-time {
  font-size: 12px;
  color: var(--text-3);
  font-weight: 500;
}
.task-card .tc-actions {
  margin-top: 14px;
  display: flex;
  gap: 10px;
  align-items: center;
}

.big-btn {
  width: 100%;
  padding: 14px;
  border: none;
  border-radius: var(--radius);
  font-size: 14.5px;
  font-weight: 700;
  cursor: pointer;
  transition: .18s;
  margin-bottom: 12px;
  font-family: inherit;
}
.big-btn-start {
  background: var(--blue-light);
  border: 1.5px solid #bfdbfe;
  color: var(--blue);
}
.big-btn-start:hover { background: var(--blue); color: #fff; }
.big-btn-done {
  background: var(--green-light);
  border: 1.5px solid #bbf7d0;
  color: var(--green);
}
.big-btn-done:hover { background: var(--green); color: #fff; }

/* ══════════════════════════════════════════════
   ROLE TAGS
══════════════════════════════════════════════ */
.role-tag {
  display: inline-block;
  padding: 3px 9px;
  border-radius: 99px;
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .4px;
}
.role-manager    { background: var(--purple-light); color: var(--purple); }
.role-le_tan     { background: var(--blue-light);   color: var(--blue);   }
.role-nhan_vien  { background: var(--green-light);  color: var(--green);  }
.role-bep_truong { background: #fff7ed;              color: #ea580c;       }

/* ══════════════════════════════════════════════
   TOAST
══════════════════════════════════════════════ */
#toast-area {
  position: fixed;
  bottom: 28px;
  right: 28px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.toast {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 14px 18px;
  min-width: 280px;
  max-width: 360px;
  box-shadow: var(--shadow-lg);
  display: flex;
  align-items: flex-start;
  gap: 12px;
  animation: slideIn .3s cubic-bezier(.34,1.56,.64,1);
}
.toast.toast-success { border-left: 3px solid var(--green); }
.toast.toast-warning { border-left: 3px solid var(--amber); }
.toast.toast-danger  { border-left: 3px solid var(--red);   }
.toast.toast-info    { border-left: 3px solid var(--gold);  }
.toast .t-icon { font-size: 20px; flex-shrink: 0; margin-top: 1px; }
.toast .t-title { font-size: 13px; font-weight: 700; color: var(--text-1); }
.toast .t-msg { font-size: 12px; color: var(--text-3); margin-top: 2px; }

@keyframes slideIn {
  from { opacity: 0; transform: translateX(40px) scale(.95); }
  to   { opacity: 1; transform: translateX(0)    scale(1); }
}
@keyframes pulse { 0%,100%{ opacity:1; } 50%{ opacity:.4; } }
.pulse { animation: pulse 1.4s infinite; }

/* ══════════════════════════════════════════════
   DIVIDER / SECTION LABEL
══════════════════════════════════════════════ */
.section-label {
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .7px;
  color: var(--text-3);
  padding: 6px 2px 4px;
  margin-top: 8px;
}

/* ══════════════════════════════════════════════
   ERROR TEXT
══════════════════════════════════════════════ */
.error-text {
  text-align: center;
  color: var(--red);
  padding: 40px;
  font-weight: 600;
}
</style>
