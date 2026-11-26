<div id="sidebar">
  <div class="sb-logo">
    <h2>DawnChill</h2>
    <p>Cổng Nhân Viên</p>
  </div>
  <div class="sb-user">
    <?php
      $staff_display_name = trim($_SESSION['staff_name'] ?? 'NV');
      $name_parts = preg_split('/\s+/u', $staff_display_name);
      $last_word  = end($name_parts) ?: $staff_display_name;
      $avatar_char = mb_strtoupper(mb_substr($last_word, 0, 1, 'UTF-8'), 'UTF-8');
      $role_labels = [
        'manager'    => 'Quản Lý',
        'le_tan'     => 'Lễ Tân',
        'nhan_vien'  => 'Nhân Viên',
        'bep_truong' => 'Bếp Trưởng',
      ];
    ?>
    <div class="sb-avatar" style="color:#fff;font-weight:800;font-size:15px;"><?php echo htmlspecialchars($avatar_char); ?></div>
    <div class="sb-user-info">
      <small><?php echo $role_labels[$_SESSION['staff_role']] ?? htmlspecialchars($_SESSION['staff_role']); ?></small>
      <span><?php echo htmlspecialchars($staff_display_name); ?></span>
    </div>
  </div>
  <nav id="sidebar-nav"></nav>
  <div class="sb-bottom">
    <a href="dangxuat.php" class="btn-logout" style="display:block;text-align:center;text-decoration:none;">Đăng xuất</a>
  </div>
</div>
