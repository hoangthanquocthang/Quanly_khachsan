<?php
require_once('inc/db_config.php');
staffLogin(['le_tan','manager']);

$id = (int)($_GET['id'] ?? 0);
if (!$id) die('Không tìm thấy đơn');

$res = mysqli_query($con,
    "SELECT bo.booking_id, bo.order_id, bo.check_in, bo.check_out, bo.booking_status,
            bo.deposit, bo.trans_amt, bo.arrival, bo.payment_status,
            bd.user_name, bd.phonenum, bd.room_name, bd.room_no, bd.price AS room_price, bd.total_pay AS room_total,
            uc.email
     FROM booking_order bo
     INNER JOIN booking_details bd ON bo.booking_id = bd.booking_id
     LEFT JOIN user_cred uc ON bo.user_id = uc.id
     WHERE bo.booking_id=$id LIMIT 1");

if (!mysqli_num_rows($res)) die('Không tìm thấy đơn');
$r = mysqli_fetch_assoc($res);

// Tính tiền phòng thực tế
if ($r['booking_status'] === 'checked_out') {
    $room_total = (int)$r['room_total'];
} else {
    $ci = strtotime($r['check_in']);
    $co = strtotime($r['check_out']);
    $today = strtotime(date('Y-m-d'));
    $nights_stayed = max(0, (int)(($today - $ci) / 86400));
    $nights_total  = max(1, (int)(($co - $ci) / 86400));
    if ($nights_stayed >= $nights_total) {
        $room_total = (int)$r['room_total'];
    } else {
        $room_total = $nights_stayed * (int)$r['room_price'];
    }
}

// Đồ ăn
$food_res = mysqli_query($con,
    "SELECT id, items_json, total_amount, payment_status, payment_method, status, order_code
     FROM food_orders
     WHERE booking_id=$id AND status NOT IN('cancelled')
     ORDER BY id");
$food_rows = [];
$food_total = 0;
while ($f = mysqli_fetch_assoc($food_res)) {
    $food_rows[] = $f;
    $food_total += (int)$f['total_amount'];
}

// Bồi thường
$charge_res = mysqli_query($con,
    "SELECT * FROM booking_item_charges WHERE booking_id=$id ORDER BY id");
$charge_rows = [];
$charge_total = 0;
while ($c = mysqli_fetch_assoc($charge_res)) {
    $charge_rows[] = $c;
    $charge_total += (int)$c['total_charge'];
}

$grand_total  = $room_total + $food_total + $charge_total;
// Tiền phòng đã thu: đã trả phòng → mặc định đã thu đủ (thu tiền mặt khi check-in)
$pay_st    = $r['payment_status'] ?? '';
if ($r['booking_status'] === 'checked_out') {
    $room_paid = $room_total;
} else {
    $room_paid = in_array($pay_st, ['deposited','paid']) ? (int)$r['room_total'] : 0;
}
$food_paid    = 0;
foreach ($food_rows as $f) { if ($f['payment_status'] === 'paid') $food_paid += (int)$f['total_amount']; }
$charge_paid  = 0;
foreach ($charge_rows as $c) { if (($c['payment_status'] ?? '') === 'paid') $charge_paid += (int)$c['total_charge']; }
$grand_paid   = $room_paid + $food_paid + $charge_paid;
$grand_due    = max(0, $grand_total - $grand_paid);

$ci_fmt = date('d/m/Y', strtotime($r['check_in']));
$co_fmt = date('d/m/Y', strtotime($r['check_out']));
$nights = max(1, (int)((strtotime($r['check_out']) - strtotime($r['check_in'])) / 86400));
$status_text = $r['booking_status'] === 'checked_out' ? 'Đã trả phòng' : 'Đang lưu trú';

function vnd2($n) { return number_format((int)$n, 0, ',', '.') . ' ₫'; }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Hóa đơn <?= htmlspecialchars($r['order_id']) ?></title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Be Vietnam Pro', 'Segoe UI', sans-serif; background: #f8fafc; color: #1e293b; font-size: 13px; }
.page { max-width: 700px; margin: 30px auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,.1); padding: 36px 40px; }
.hotel-name { font-size: 22px; font-weight: 800; color: #B88B4A; letter-spacing: 1px; }
.hotel-sub  { font-size: 12px; color: #64748b; margin-top: 2px; }
.divider    { border: none; border-top: 2px solid #B88B4A; margin: 16px 0; }
.divider-thin { border: none; border-top: 1px solid #e2e8f0; margin: 12px 0; }
h2 { font-size: 15px; color: #B88B4A; font-weight: 700; margin: 18px 0 8px; }
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; }
.info-item label { font-size: 11px; color: #94a3b8; display: block; }
.info-item p { font-weight: 600; color: #1e293b; }
table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 6px; }
th { background: #f1f5f9; padding: 7px 8px; text-align: left; font-weight: 700; color: #475569; }
td { padding: 7px 8px; border-bottom: 1px solid #f1f5f9; }
.text-right { text-align: right; }
.total-row { display: flex; justify-content: space-between; padding: 5px 0; }
.total-row.grand { font-size: 15px; font-weight: 800; color: #1e293b; border-top: 2px solid #B88B4A; padding-top: 10px; margin-top: 4px; }
.badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.badge-staying { background: #dcfce7; color: #166534; }
.badge-out     { background: #fef3c7; color: #92400e; }
.footer { margin-top: 28px; text-align: center; font-size: 11px; color: #94a3b8; }
@media print {
  body { background: #fff; }
  .page { box-shadow: none; margin: 0; border-radius: 0; padding: 24px; }
  .no-print { display: none; }
}
</style>
</head>
<body>
<div class="page">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;">
    <div>
      <div class="hotel-name">DAWNCHILL HOTEL</div>
      <div class="hotel-sub">Hóa đơn dịch vụ lưu trú</div>
    </div>
    <div style="text-align:right;">
      <div style="font-size:11px;color:#94a3b8;">Ngày in: <?= date('d/m/Y H:i') ?></div>
      <div style="font-size:13px;font-weight:700;color:#1e293b;margin-top:4px;"><?= htmlspecialchars($r['order_id']) ?></div>
      <span class="badge <?= $r['booking_status']==='checked_out' ? 'badge-out' : 'badge-staying' ?>"><?= $status_text ?></span>
    </div>
  </div>

  <hr class="divider">

  <h2>Thông tin khách hàng</h2>
  <div class="info-grid">
    <div class="info-item"><label>Họ tên</label><p><?= htmlspecialchars($r['user_name']) ?></p></div>
    <div class="info-item"><label>Số điện thoại</label><p><?= htmlspecialchars($r['phonenum']) ?></p></div>
    <?php if ($r['email']): ?>
    <div class="info-item"><label>Email</label><p><?= htmlspecialchars($r['email']) ?></p></div>
    <?php endif; ?>
  </div>

  <h2>Thông tin phòng</h2>
  <div class="info-grid">
    <div class="info-item"><label>Loại phòng</label><p><?= htmlspecialchars($r['room_name']) ?></p></div>
    <div class="info-item"><label>Số phòng</label><p><?= htmlspecialchars($r['room_no'] ?: '—') ?></p></div>
    <div class="info-item"><label>Nhận phòng</label><p><?= $ci_fmt ?></p></div>
    <div class="info-item"><label>Trả phòng</label><p><?= $co_fmt ?></p></div>
    <div class="info-item"><label>Số đêm đặt</label><p><?= $nights ?> đêm</p></div>
    <div class="info-item"><label>Giá/đêm</label><p><?= vnd2($r['room_price']) ?></p></div>
  </div>

  <hr class="divider-thin">

  <h2>Chi tiết hóa đơn</h2>

  <!-- Tiền phòng -->
  <table>
    <thead><tr><th>Mục</th><th class="text-right">Thành tiền</th></tr></thead>
    <tbody>
      <tr><td>Tiền phòng<?= $r['booking_status']==='booked' ? ' (đã ở)' : '' ?></td><td class="text-right"><b><?= vnd2($room_total) ?></b></td></tr>
    </tbody>
  </table>

  <?php if ($food_rows): ?>
  <h2 style="margin-top:14px;">Đồ ăn & dịch vụ</h2>
  <table>
    <thead><tr><th>Mã đơn</th><th>Món</th><th class="text-right">Thành tiền</th><th>Trạng thái</th></tr></thead>
    <tbody>
      <?php foreach ($food_rows as $f):
        $items = json_decode($f['items_json'], true) ?: [];
        $item_names = implode(', ', array_map(fn($it) => ($it['name'] ?? '') . ' x' . ($it['quantity'] ?? 1), $items));
      ?>
      <tr>
        <td style="font-size:11px;color:#64748b;"><?= htmlspecialchars($f['order_code'] ?: '#'.$f['id']) ?></td>
        <td><?= htmlspecialchars($item_names ?: '—') ?></td>
        <td class="text-right"><?= vnd2($f['total_amount']) ?></td>
        <td><?= $f['payment_status']==='paid' ? '<span style="color:#16a34a">Đã thu</span>' : '<span style="color:#dc2626">Chưa thu</span>' ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>

  <?php if ($charge_rows): ?>
  <h2 style="margin-top:14px;">Bồi thường vật dụng</h2>
  <table>
    <thead><tr><th>Vật dụng</th><th>Loại</th><th>SL</th><th class="text-right">Đơn giá</th><th class="text-right">Thành tiền</th><th>Ghi chú</th></tr></thead>
    <tbody>
      <?php foreach ($charge_rows as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['item_name']) ?></td>
        <td><?= $c['damage_type']==='lost' ? 'Mất' : ($c['damage_type']==='extend' ? 'Phụ thu gia hạn' : 'Hư hại') ?></td>
        <td><?= (int)$c['quantity'] ?></td>
        <td class="text-right"><?= vnd2($c['unit_charge']) ?></td>
        <td class="text-right"><b><?= vnd2($c['total_charge']) ?></b></td>
        <td style="color:#64748b;font-size:11px;"><?= htmlspecialchars($c['note'] ?: '—') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>

  <hr class="divider-thin" style="margin-top:16px;">

  <div style="width:260px;margin-left:auto;margin-top:8px;">
    <div class="total-row"><span style="color:#64748b;">Tiền phòng</span><span><?= vnd2($room_total) ?></span></div>
    <?php if ($food_total): ?><div class="total-row"><span style="color:#64748b;">Đồ ăn</span><span><?= vnd2($food_total) ?></span></div><?php endif; ?>
    <?php if ($charge_total): ?><div class="total-row"><span style="color:#64748b;">Bồi thường</span><span style="color:#fb923c;"><?= vnd2($charge_total) ?></span></div><?php endif; ?>
    <div class="total-row" style="font-size:13px;font-weight:700;"><span>Tổng hóa đơn</span><span><?= vnd2($grand_total) ?></span></div>
    <?php if ($room_paid > 0): ?>
    <div class="total-row"><span style="color:#64748b;">Đã thu (tiền phòng)</span><span style="color:#16a34a;">- <?= vnd2($room_paid) ?></span></div>
    <?php endif; ?>
    <?php if ($food_paid > 0): ?>
    <div class="total-row"><span style="color:#64748b;">Đã thu (đồ ăn)</span><span style="color:#16a34a;">- <?= vnd2($food_paid) ?></span></div>
    <?php endif; ?>
    <?php if ($charge_paid > 0): ?>
    <div class="total-row"><span style="color:#64748b;">Đã thu (bồi thường)</span><span style="color:#16a34a;">- <?= vnd2($charge_paid) ?></span></div>
    <?php endif; ?>
    <div class="total-row grand">
      <span><?= $grand_due > 0 ? 'Còn lại cần thu' : 'Đã thanh toán' ?></span>
      <span style="color:<?= $grand_due > 0 ? '#dc2626' : '#16a34a' ?>;"><?= $grand_due > 0 ? vnd2($grand_due) : 'Đã đủ' ?></span>
    </div>
  </div>

  <div class="footer">
    <hr class="divider-thin">
    Cảm ơn quý khách đã sử dụng dịch vụ của DawnChill Hotel!<br>
    Hóa đơn được in bởi nhân viên lễ tân.
  </div>

  <div class="no-print" style="margin-top:24px;text-align:center;display:flex;gap:12px;justify-content:center;">
    <button onclick="window.print()" style="padding:10px 28px;background:#B88B4A;color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-weight:700;">In hóa đơn</button>
    <button onclick="window.close()" style="padding:10px 20px;background:#334155;color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;">Đóng</button>
  </div>
</div>
</body>
</html>
