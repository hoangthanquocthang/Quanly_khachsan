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
    <title>DawnChill Admin - Quản lý Nhân viên</title>
    <?php require('inc/links.php'); ?>
</head>

<body>
    <?php include('inc/header.php'); ?>

    <div id="main-content">
        <div class="container-fluid">

            <div class="page-header">
                <h4>Quản lý tài khoản nhân viên</h4>
                <button class="btn btn-primary" onclick="showModal('modal-add')">+ Thêm nhân viên</button>
            </div>

            <div class="card">
                <table class="table" id="staff-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Họ và tên</th>
                            <th>Tài khoản</th>
                            <th>Mật khẩu</th>
                            <th>Chức vụ</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="tb-staff">
                        <tr>
                            <td colspan="8" class="text-center">Đang tải...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- MODAL THÊM -->
    <div class="modal fade" id="modal-add" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm nhân viên mới</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" class="form-control" id="add-name" placeholder="Nguyễn Văn A">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tên đăng nhập</label>
                            <input type="text" class="form-control" id="add-user" placeholder="nguyenvana">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mật khẩu</label>
                            <input type="text" class="form-control" id="add-pass" placeholder="Mật khẩu">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Chức vụ</label>
                            <select class="form-select" id="add-role">
                                <option value="le_tan">Lễ Tân</option>
                                <option value="nhan_vien">Nhân Viên</option>
                                <option value="bep_truong">Bếp Trưởng</option>
                                <option value="manager">Quản Lý</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="hideModal('modal-add')">Huỷ</button>
                    <button class="btn btn-success" onclick="addStaff()">Thêm</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL SỬA MẬT KHẨU -->
    <div class="modal fade" id="modal-edit" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Đổi mật khẩu</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-id">
                    <div class="mb-3">
                        <label class="form-label">Nhân viên</label>
                        <input type="text" class="form-control" id="edit-name" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu mới</label>
                        <input type="text" class="form-control" id="edit-pass" placeholder="Nhập mật khẩu mới">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="hideModal('modal-edit')">Huỷ</button>
                    <button class="btn btn-primary" onclick="changePass()">Lưu</button>
                </div>
            </div>
        </div>
    </div>

    <style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .page-header h4 {
        margin: 0;
        font-weight: 700;
    }

    .role-tag {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
    }

    .role-manager {
        background: #ede9fe;
        color: #7c3aed;
    }

    .role-le_tan {
        background: #dbeafe;
        color: #9A723A;
    }

    .role-nhan_vien {
        background: #dcfce7;
        color: #15803d;
    }

    .role-bep_truong {
        background: #ffedd5;
        color: #c2410c;
    }

    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal.show {
        display: flex;
    }

    .modal-dialog {
        background: #fff;
        border-radius: 12px;
        width: 520px;
        max-width: 95vw;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .modal-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-footer {
        padding: 12px 20px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    </style>

    <script>
    const ROLE_LABEL = {
        manager: 'Quản Lý',
        le_tan: 'Lễ Tân',
        nhan_vien: 'Nhân Viên',
        bep_truong: 'Bếp Trưởng'
    };

    function post(payload) {
        const fd = new FormData();
        for (const k in payload) fd.append(k, payload[k]);
        return fetch('ajax/staff.php', {
            method: 'POST',
            body: fd
        }).then(r => r.json()).catch(() => null);
    }

    function postText(payload) {
        const fd = new FormData();
        for (const k in payload) fd.append(k, payload[k]);
        return fetch('ajax/staff.php', {
            method: 'POST',
            body: fd
        }).then(r => r.text()).catch(() => '0');
    }

    function showModal(id) {
        document.getElementById(id).classList.add('show');
    }

    function hideModal(id) {
        document.getElementById(id).classList.remove('show');
    }

    async function loadStaff() {
        const d = await post({
            get_staff: ''
        });
        const tb = document.getElementById('tb-staff');
        if (!d?.data?.length) {
            tb.innerHTML = '<tr><td colspan="8" class="text-center">Chưa có nhân viên</td></tr>';
            return;
        }
        tb.innerHTML = d.data.map((r, i) => `
        <tr>
            <td>${i+1}</td>
            <td><b>${esc(r.full_name)}</b></td>
            <td><code>${esc(r.username)}</code></td>
            <td><code>••••••</code></td>
            <td><span class="role-tag role-${r.role}">${ROLE_LABEL[r.role]||r.role}</span></td>
            <td><span class="badge ${r.status=='1'?'bg-success':'bg-danger'}">${r.status=='1'?'Hoạt động':'Đã khoá'}</span></td>
            <td><small>${r.created_at}</small></td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="openEdit(${r.id},'${esc(r.full_name)}')">Đổi MK</button>
                <button class="btn btn-sm btn-outline-warning" onclick="toggleStaff(${r.id})">${r.status=='1'?'Khoá':'Mở'}</button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteStaff(${r.id},'${esc(r.full_name)}')">Xoá</button>
            </td>
        </tr>`).join('');
    }

    async function addStaff() {
        const name = document.getElementById('add-name').value.trim();
        const user = document.getElementById('add-user').value.trim();
        const pass = document.getElementById('add-pass').value.trim();
        const role = document.getElementById('add-role').value;
        if (!name || !user || !pass) {
            alert('Vui lòng điền đầy đủ thông tin');
            return;
        }
        const r = await postText({
            add_staff: '',
            full_name: name,
            username: user,
            password: pass,
            role
        });
        if (r.trim() === '1') {
            hideModal('modal-add');
            loadStaff();
        } else alert('Lỗi — Tên đăng nhập đã tồn tại');
    }

    function openEdit(id, name) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-pass').value = '';
        showModal('modal-edit');
    }
    async function changePass() {
        const id = document.getElementById('edit-id').value;
        const pass = document.getElementById('edit-pass').value.trim();
        if (!pass) {
            alert('Nhập mật khẩu mới');
            return;
        }
        const r = await postText({
            change_pass: '',
            staff_id: id,
            password: pass
        });
        if (r.trim() === '1') {
            hideModal('modal-edit');
            alert('Đã đổi mật khẩu');
        } else alert('Lỗi');
    }

    async function toggleStaff(id) {
        await postText({
            toggle_staff: '',
            staff_id: id
        });
        loadStaff();
    }
    async function deleteStaff(id, name) {
        if (!confirm(`Xoá nhân viên "${name}"?`)) return;
        const r = await postText({
            delete_staff: '',
            staff_id: id
        });
        r.trim() === '1' ? loadStaff() : alert('Lỗi');
    }

    function esc(s) {
        if (!s) return '';
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    loadStaff();
    </script>
</body>

</html>