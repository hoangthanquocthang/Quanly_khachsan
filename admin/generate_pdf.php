<?php
ob_start();
require('inc/db_config.php');
require('inc/essentials.php');

adminLogin();
ob_end_clean();

// ===== FIX: Định nghĩa đường dẫn font động, không phụ thuộc ổ đĩa C hay D =====
define('FPDF_FONTPATH', __DIR__ . '/fpdf186/font/unifont/');

require('fpdf186/tfpdf.php');

if(isset($_GET['gen_pdf']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $res = mysqli_query($con, "SELECT bo.*, bd.* FROM `booking_order` bo
        INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
        WHERE bo.booking_id = $id LIMIT 1");

    if(mysqli_num_rows($res) == 0) {
        die('Không tìm thấy đơn đặt phòng!');
    }

    $data     = mysqli_fetch_assoc($res);
    $checkin  = date("d-m-Y", strtotime($data['check_in']));
    $checkout = date("d-m-Y", strtotime($data['check_out']));
    $date     = date("d-m-Y", strtotime($data['datentime']));
    $price    = number_format((float)$data['price'], 0, ',', '.');
    $amount   = number_format((float)$data['deposit'], 0, ',', '.');
    $nights   = max(1, (int)((strtotime($data['check_out']) - strtotime($data['check_in'])) / 86400));
    $total_val = !empty($data['total_pay']) ? (float)$data['total_pay'] : ((float)$data['price'] * $nights);
    $total    = number_format($total_val, 0, ',', '.');
    $room_no  = $data['room_no'] ? $data['room_no'] : 'Chưa xác nhận';

    $pdf = new tFPDF();

    // Chỉ AddFont 1 lần duy nhất
    $pdf->AddFont('DejaVu', '',  'DejaVuSans.ttf', true);
    $pdf->AddFont('DejaVu', 'B', 'DejaVuSans-Bold.ttf', true);

    $pdf->AddPage();
    $pdf->SetMargins(20, 20, 20);

    // ===== TIÊU ĐỀ (DawnChill Gold Theme) =====
    $pdf->SetFont('DejaVu', 'B', 20);
    $pdf->SetTextColor(154, 114, 58);
    $pdf->Cell(0, 12, 'DAWNCHILL HOTEL', 0, 1, 'C');

    $pdf->SetFont('DejaVu', '', 10);
    $pdf->SetTextColor(115, 96, 72);
    $pdf->Cell(0, 6, 'Phiếu xác nhận đặt phòng', 0, 1, 'C');
    $pdf->Ln(4);

    $pdf->SetDrawColor(184, 139, 74);
    $pdf->SetLineWidth(0.6);
    $pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
    $pdf->Ln(6);

    // ===== MÃ ĐƠN =====
    $pdf->SetFont('DejaVu', 'B', 12);
    $pdf->SetTextColor(35, 26, 16);
    $pdf->Cell(0, 8, 'Mã đơn: ' . $data['order_id'], 0, 1);
    $pdf->SetFont('DejaVu', '', 10);
    $pdf->SetTextColor(92, 75, 55);
    $pdf->Cell(0, 6, 'Ngày đặt: ' . $date, 0, 1);
    $pdf->Ln(4);

    // ===== THÔNG TIN KHÁCH HÀNG =====
    $pdf->SetFont('DejaVu', 'B', 11);
    $pdf->SetFillColor(250, 243, 228);
    $pdf->SetTextColor(154, 114, 58);
    $pdf->Cell(0, 9, '  THÔNG TIN KHÁCH HÀNG', 0, 1, 'L', true);
    $pdf->Ln(2);

    $pdf->SetFont('DejaVu', '', 10);
    $pdf->SetTextColor(35, 26, 16);

    $pdf->Cell(50, 7, 'Họ tên:', 0, 0);
    $pdf->Cell(0, 7, $data['user_name'], 0, 1);

    $pdf->Cell(50, 7, 'Số điện thoại:', 0, 0);
    $pdf->Cell(0, 7, $data['phonenum'], 0, 1);

    $pdf->Cell(50, 7, 'Địa chỉ:', 0, 0);
    $pdf->Cell(0, 7, $data['address'], 0, 1);
    $pdf->Ln(4);

    // ===== THÔNG TIN PHÒNG =====
    $pdf->SetFont('DejaVu', 'B', 11);
    $pdf->SetFillColor(250, 243, 228);
    $pdf->SetTextColor(154, 114, 58);
    $pdf->Cell(0, 9, '  THÔNG TIN PHÒNG', 0, 1, 'L', true);
    $pdf->Ln(2);

    $pdf->SetFont('DejaVu', '', 10);
    $pdf->SetTextColor(35, 26, 16);

    $pdf->Cell(50, 7, 'Loại phòng:', 0, 0);
    $pdf->Cell(0, 7, $data['room_name'], 0, 1);

    $pdf->Cell(50, 7, 'Số phòng:', 0, 0);
    $pdf->Cell(0, 7, $room_no, 0, 1);

    $pdf->Cell(50, 7, 'Giá phòng:', 0, 0);
    $pdf->Cell(0, 7, $price . ' VND/đêm', 0, 1);
    $pdf->Ln(4);

    // ===== THÔNG TIN ĐẶT PHÒNG =====
    $pdf->SetFont('DejaVu', 'B', 11);
    $pdf->SetFillColor(250, 243, 228);
    $pdf->SetTextColor(154, 114, 58);
    $pdf->Cell(0, 9, '  THÔNG TIN ĐẶT PHÒNG', 0, 1, 'L', true);
    $pdf->Ln(2);

    $pdf->SetFont('DejaVu', '', 10);
    $pdf->SetTextColor(35, 26, 16);

    $pdf->Cell(50, 7, 'Nhận phòng:', 0, 0);
    $pdf->Cell(0, 7, $checkin, 0, 1);

    $pdf->Cell(50, 7, 'Trả phòng:', 0, 0);
    $pdf->Cell(0, 7, $checkout, 0, 1);

    $pdf->Cell(50, 7, 'Số đêm:', 0, 0);
    $pdf->Cell(0, 7, $nights . ' đêm', 0, 1);
    $pdf->Ln(4);

    // ===== THANH TOÁN =====
    $pdf->SetFont('DejaVu', 'B', 11);
    $pdf->SetFillColor(250, 243, 228);
    $pdf->SetTextColor(154, 114, 58);
    $pdf->Cell(0, 9, '  THANH TOÁN', 0, 1, 'L', true);
    $pdf->Ln(2);

    $pdf->SetFont('DejaVu', '', 10);
    $pdf->SetTextColor(35, 26, 16);

    $pdf->Cell(50, 7, 'Tiền cọc đã thanh toán:', 0, 0);
    $pdf->SetFont('DejaVu', 'B', 10);
    $pdf->Cell(0, 7, $amount . ' VND', 0, 1);

    $pdf->SetFont('DejaVu', '', 10);
    $pdf->Cell(50, 7, 'Tổng tiền:', 0, 0);
    $pdf->SetFont('DejaVu', 'B', 10);
    $pdf->SetTextColor(154, 114, 58);
    $pdf->Cell(0, 7, $total . ' VND', 0, 1);

    // ===== FOOTER =====
    $pdf->Ln(8);
    $pdf->SetDrawColor(226, 207, 169);
    $pdf->SetLineWidth(0.4);
    $pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
    $pdf->Ln(5);

    $pdf->SetFont('DejaVu', '', 9);
    $pdf->SetTextColor(138, 117, 92);
    $pdf->Cell(0, 6, 'Cảm ơn quý khách đã sử dụng dịch vụ của DawnChill Hotel!', 0, 1, 'C');

    $pdf->Output('D', 'DatPhong_' . $data['order_id'] . '.pdf');
}
?>