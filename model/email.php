<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

@include_once __DIR__ . "/../vendor/autoload.php";

class GUIEMAIL {
    private static $smtpUser = "vinhnghithai1207@gmail.com";
    private static $smtpPass = "fxfyajbhfkbkduyj";

    private static function khoiTaoMailer() {
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            return null;
        }
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = self::$smtpUser;
        $mail->Password   = self::$smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom(self::$smtpUser, 'Niche Perfumery & Decant Lab');
        return $mail;
    }

    public static function guiBienLai($toEmail, $hoTen, $donHangId, $tongTien, $diaChi, $hinhThuc, $dsSanPham) {
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) return false;

        try {
            $mail = self::khoiTaoMailer();
            if (!$mail) return false;
            $mail->addAddress($toEmail, $hoTen);
            $mail->Subject = "🌸 Xác nhận đơn hàng nước hoa #$donHangId thành công!";

            $htmlSP = "";
            foreach ($dsSanPham as $i => $sp) {
                $stt = $i + 1;
                $htmlSP .= "<tr>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'>{$stt}. {$sp['tenchai']} ({$sp['dungtich']}ml)</td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd; text-align: center;'>{$sp['soluong']}</td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd; text-align: right;'>" . number_format($sp['thanhtien'], 0, ',', '.') . " đ</td>
                </tr>";
            }

            $mail->isHTML(true);
            $mail->Body = "
            <div style='font-family: \"Be Vietnam Pro\", -apple-system, BlinkMacSystemFont, sans-serif; max-width: 650px; margin: auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; background: #fff;'>
                <div style='text-align: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px;'>
                    <h2 style='color: #0f172a; margin: 0;'>NICHE PERFUMERY & DECANT LAB</h2>
                    <p style='color: #64748b; font-size: 13px;'>Hương thơm đích thực - Tinh hoa chiết xuất</p>
                </div>
                <p>Kính gửi quý khách <strong>{$hoTen}</strong>,</p>
                <p>Đơn hàng <strong>#{$donHangId}</strong> của bạn đã được tiếp nhận và đang trong quá trình chuẩn bị.</p>
                
                <table style='width: 100%; border-collapse: collapse; margin-top: 15px;'>
                    <thead>
                        <tr style='background: #f8fafc;'>
                            <th style='padding: 8px; text-align: left;'>Sản phẩm</th>
                            <th style='padding: 8px; text-align: center;'>SL</th>
                            <th style='padding: 8px; text-align: right;'>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>{$htmlSP}</tbody>
                </table>

                <div style='background: #f8fafc; padding: 15px; border-radius: 8px; margin-top: 20px;'>
                    <p style='margin: 5px 0;'><strong>Hình thức:</strong> {$hinhThuc}</p>
                    <p style='margin: 5px 0;'><strong>Địa chỉ giao hàng:</strong> {$diaChi}</p>
                    <h3 style='color: #dc2626; margin: 10px 0 0 0;'>Tổng thanh toán: " . number_format($tongTien, 0, ',', '.') . " đ</h3>
                </div>
            </div>";

            return $mail->send();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            return false;
        }
    }
}
?>

