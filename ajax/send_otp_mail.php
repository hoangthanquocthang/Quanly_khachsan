<?php
// Cấu hình Gmail SMTP — đọc từ file .env ở thư mục gốc dự án
$env_path = __DIR__ . '/../.env';
if (file_exists($env_path)) {
    $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false) continue;
        list($name, $value) = array_map('trim', explode('=', $line, 2));
        if (!array_key_exists($name, $_ENV)) {
            putenv("{$name}={$value}");
            $_ENV[$name] = $value;
        }
    }
}

define('SMTP_HOST', getenv('MAIL_HOST') ?: 'smtp.gmail.com');
define('SMTP_EMAIL', getenv('MAIL_USER') ?: '');
define('SMTP_PASSWORD', getenv('MAIL_PASS') ?: '');

function sendOTPEmail($to_email, $otp, $type = 'register') {
    if (SMTP_EMAIL === '' || SMTP_PASSWORD === '') {
        error_log('[OTP] Chưa cấu hình MAIL_USER / MAIL_PASS trong .env');
        return false;
    }

    if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
        require_once __DIR__ . '/../vendor/autoload.php';
    } elseif (file_exists(__DIR__ . '/../PHPMailer/src/PHPMailer.php')) {
        require_once __DIR__ . '/../PHPMailer/src/Exception.php';
        require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
        require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
    } else {
        error_log('[OTP] PHPMailer không tìm thấy');
        return false;
    }

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_EMAIL;
        $mail->Password   = str_replace(' ', '', SMTP_PASSWORD); // xóa khoảng trắng nếu có
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 15;

        $mail->setFrom(SMTP_EMAIL, 'DawnChill Hotel');
        $mail->addAddress($to_email);
        $mail->isHTML(true);

        if ($type === 'register') {
            $mail->Subject = 'Mã xác thực đăng ký — DawnChill Hotel';
            $mail->Body = "
            <div style='font-family:Georgia,\"Times New Roman\",serif;max-width:520px;margin:auto;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.10);'>

                <!-- HEADER -->
                <div style='background:linear-gradient(135deg,#5c401a 0%,#8a642c 60%,#b88b4a 100%);padding:36px 40px;text-align:center;'>
                    <div style='font-size:13px;letter-spacing:4px;color:rgba(255,255,255,0.75);text-transform:uppercase;margin-bottom:10px;font-family:\"Segoe UI\",sans-serif;'>DAWN CHILL</div>
                    <div style='font-size:34px;font-weight:900;color:#ffffff;letter-spacing:-1px;line-height:1;'>Dawn<span style='color:#fdf0d8;font-style:italic;'>Chill</span></div>
                    <div style='font-size:11px;letter-spacing:3px;color:rgba(255,255,255,0.65);text-transform:uppercase;margin-top:6px;font-family:\"Segoe UI\",sans-serif;'>H O T E L</div>
                    <div style='width:48px;height:1px;background:linear-gradient(90deg,transparent,#fdf0d8,transparent);margin:18px auto 0;'></div>
                </div>

                <!-- BODY -->
                <div style='padding:40px 44px;background:#faf8f5;'>
                    <div style='font-size:11px;letter-spacing:3px;color:#B88B4A;text-transform:uppercase;font-family:\"Segoe UI\",sans-serif;margin-bottom:10px;'>XÁC THỰC TÀI KHOẢN</div>
                    <h2 style='margin:0 0 16px;font-size:24px;color:#1c1814;font-weight:700;'>Chào mừng đến DawnChill!</h2>
                    <p style='color:#6b5f56;font-size:14px;line-height:1.7;margin:0 0 24px;font-family:\"Segoe UI\",sans-serif;'>
                        Cảm ơn bạn đã đăng ký tài khoản tại <strong style='color:#1c1814;'>DawnChill Hotel</strong>.<br>
                        Vui lòng sử dụng mã bên dưới để hoàn tất xác thực.
                    </p>

                    <!-- OTP BOX -->
                    <div style='background:#ffffff;border:1.5px solid #e8d5b0;border-radius:12px;padding:28px 20px;text-align:center;margin:0 0 24px;'>
                        <div style='font-size:11px;letter-spacing:2px;color:#B88B4A;text-transform:uppercase;font-family:\"Segoe UI\",sans-serif;margin-bottom:14px;'>MÃ XÁC THỰC</div>
                        <div style='font-size:42px;font-weight:900;letter-spacing:14px;color:#3b2a14;font-family:\"Courier New\",monospace;'>{$otp}</div>
                        <div style='width:40px;height:2px;background:#B88B4A;margin:14px auto 0;border-radius:2px;'></div>
                    </div>

                    <p style='color:#9e9189;font-size:12.5px;line-height:1.6;margin:0;font-family:\"Segoe UI\",sans-serif;'>
                        Mã có hiệu lực trong <strong style='color:#1c1814;'>10 phút</strong>.<br>
                        Không chia sẻ mã này với bất kỳ ai.
                    </p>
                </div>

                <!-- FOOTER -->
                <div style='background:#3b2a14;padding:20px 40px;text-align:center;'>
                    <p style='color:rgba(255,255,255,0.65);font-size:11px;margin:0;font-family:\"Segoe UI\",sans-serif;letter-spacing:0.5px;'>
                        © 2026 DawnChill Hotel &nbsp;·&nbsp; 170 An Dương Vương, Gia Lai<br>
                        Đây là email tự động, vui lòng không trả lời.
                    </p>
                </div>
            </div>";
        } else {
            // type === 'forgot'
            $mail->Subject = 'Khôi phục mật khẩu — DawnChill Hotel';
            $mail->Body = "
            <div style='font-family:Georgia,\"Times New Roman\",serif;max-width:520px;margin:auto;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.10);'>

                <!-- HEADER -->
                <div style='background:linear-gradient(135deg,#5c401a 0%,#8a642c 60%,#b88b4a 100%);padding:36px 40px;text-align:center;'>
                    <div style='font-size:13px;letter-spacing:4px;color:rgba(255,255,255,0.75);text-transform:uppercase;margin-bottom:10px;font-family:\"Segoe UI\",sans-serif;'>DAWN CHILL</div>
                    <div style='font-size:34px;font-weight:900;color:#ffffff;letter-spacing:-1px;line-height:1;'>Dawn<span style='color:#fdf0d8;font-style:italic;'>Chill</span></div>
                    <div style='font-size:11px;letter-spacing:3px;color:rgba(255,255,255,0.65);text-transform:uppercase;margin-top:6px;font-family:\"Segoe UI\",sans-serif;'>H O T E L</div>
                    <div style='width:48px;height:1px;background:linear-gradient(90deg,transparent,#fdf0d8,transparent);margin:18px auto 0;'></div>
                </div>

                <!-- BODY -->
                <div style='padding:40px 44px;background:#faf8f5;'>
                    <div style='font-size:11px;letter-spacing:3px;color:#B88B4A;text-transform:uppercase;font-family:\"Segoe UI\",sans-serif;margin-bottom:10px;'>BẢO MẬT TÀI KHOẢN</div>
                    <h2 style='margin:0 0 16px;font-size:24px;color:#1c1814;font-weight:700;'>Khôi phục mật khẩu</h2>
                    <p style='color:#6b5f56;font-size:14px;line-height:1.7;margin:0 0 24px;font-family:\"Segoe UI\",sans-serif;'>
                        Chúng tôi nhận được yêu cầu lấy lại mật khẩu cho tài khoản này.<br>
                        Vui lòng sử dụng mã bên dưới để tiến hành đặt lại mật khẩu.
                    </p>

                    <!-- OTP BOX -->
                    <div style='background:#ffffff;border:1.5px solid #e8d5b0;border-radius:12px;padding:28px 20px;text-align:center;margin:0 0 24px;'>
                        <div style='font-size:11px;letter-spacing:2px;color:#B88B4A;text-transform:uppercase;font-family:\"Segoe UI\",sans-serif;margin-bottom:14px;'>MÃ XÁC THỰC</div>
                        <div style='font-size:42px;font-weight:900;letter-spacing:14px;color:#3b2a14;font-family:\"Courier New\",monospace;'>{$otp}</div>
                        <div style='width:40px;height:2px;background:#B88B4A;margin:14px auto 0;border-radius:2px;'></div>
                    </div>

                    <p style='color:#9e9189;font-size:12.5px;line-height:1.6;margin:0;font-family:\"Segoe UI\",sans-serif;'>
                        Mã có hiệu lực trong <strong style='color:#1c1814;'>10 phút</strong>.<br>
                        Nếu bạn không yêu cầu, hãy bỏ qua email này.
                    </p>
                </div>

                <!-- FOOTER -->
                <div style='background:#3b2a14;padding:20px 40px;text-align:center;'>
                    <p style='color:rgba(255,255,255,0.65);font-size:11px;margin:0;font-family:\"Segoe UI\",sans-serif;letter-spacing:0.5px;'>
                        © 2026 DawnChill Hotel &nbsp;·&nbsp; 170 An Dương Vương, Gia Lai<br>
                        Đây là email tự động, vui lòng không trả lời.
                    </p>
                </div>
            </div>";
        }

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('[OTP Mail Error] ' . $mail->ErrorInfo);
        return false;
    }
}
?>