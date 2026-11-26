<div id="sidebar"><div class="sb-logo"><h2>DawnChill</h2><p>Cổng Nhân Viên</p></div><div class="sb-user"><div class="sb-avatar"></div><div class="sb-user-info"><small><?php
        $role_labels = [
          'manager'   =>'Quản Lý',
          'le_tan'    =>'Lễ Tân',
          'nhan_vien' =>'Nhân Viên',
          'bep_truong'=>'Bếp Trưởng',
        ];
        echo $role_labels[$_SESSION['staff_role']] ?? $_SESSION['staff_role'];
      ?></small><span><?php echo htmlspecialchars($_SESSION['staff_name']); ?></span></div></div><nav id="sidebar-nav"></nav><div class="sb-bottom"><a href="danxuat.php"><button class="btn-logout">Đăng xuất</button></a></div>
</div>
