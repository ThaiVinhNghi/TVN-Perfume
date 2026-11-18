<?php
require_once "database.php";

class CAUHINH {

    private function taobangneuchuaco($db) {
        if ($db->inTransaction()) {
            return;
        }
        $db->exec("CREATE TABLE IF NOT EXISTS `cauhinh` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `tukhoa` varchar(100) NOT NULL UNIQUE,
            `giatri` text DEFAULT NULL,
            `mota` varchar(255) DEFAULT NULL,
            `nhom` varchar(50) NOT NULL DEFAULT 'chung',
            PRIMARY KEY (`id`),
            KEY `nhom` (`nhom`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        $count = (int)$db->query("SELECT COUNT(*) FROM `cauhinh`")->fetchColumn();
        if ($count === 0) {
            $default = [
                ['ten_shop', 'TVN Perfume', 'Tên thương hiệu shop', 'chung'],
                ['slogan', 'Thế giới nước hoa Niche cao cấp & Mẫu chiết chuẩn Authentic', 'Khẩu hiệu thương hiệu', 'chung'],
                ['hotline', '1900 TVN (09:00 - 21:30)', 'Số hotline chăm sóc khách hàng', 'lienhe'],
                ['email', 'contact@tvnperfume.vn', 'Email hỗ trợ giao dịch', 'lienhe'],
                ['diachi_hanoi', 'Flagship Showroom: 68 Tràng Tiền, Q. Hoàn Kiếm, Hà Nội', 'Địa chỉ Showroom Hà Nội', 'lienhe'],
                ['diachi_hcm', 'Flagship Showroom: 120 Đồng Khởi, Quận 1, TP. Hồ Chí Minh', 'Địa chỉ Showroom TP.HCM', 'lienhe'],
                ['gio_lamviec', '09:00 - 21:30 (Thứ 2 - Chủ Nhật)', 'Thời gian mở cửa đón khách', 'lienhe'],
                ['freeship_toithieu', '500000', 'Giá trị đơn hàng tối thiểu để miễn phí vận chuyển (VNĐ)', 'vanchuyen'],
                ['phiship_macdinh', '30000', 'Phí vận chuyển đồng giá toàn quốc (VNĐ)', 'vanchuyen'],
                ['vnp_tmncode', '0WEYCOKD', 'VNPay Terminal ID / Mã Website', 'thanhtoan'],
                ['vnp_hashsecret', 'YGTCOMIMSLOEMMFTDURCSLWIXJJZVQVI', 'VNPay Secret Key / Chuỗi bí mật', 'thanhtoan'],
                ['vnp_url', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html', 'VNPay Sandbox Payment URL', 'thanhtoan'],
                ['nganhang_ten', 'MB Bank - Ngân hàng Quân Đội', 'Tên ngân hàng nhận thanh toán', 'thanhtoan'],
                ['nganhang_stk', '999988886666', 'Số tài khoản ngân hàng', 'thanhtoan'],
                ['nganhang_chutk', 'THAI VINH NGHI', 'Tên chủ tài khoản thụ hưởng', 'thanhtoan'],
                ['facebook_url', 'https://facebook.com/tvnperfume', 'Fanpage Facebook chính thức', 'mangxahoi'],
                ['instagram_url', 'https://instagram.com/tvnperfume', 'Kênh Instagram trưng bày sản phẩm', 'mangxahoi'],
                ['tiktok_url', 'https://tiktok.com/@tvnperfume', 'Kênh TikTok review nước hoa', 'mangxahoi'],
                ['chinhsach_doitra', 'Đổi trả khép kín trong 7 ngày, bù trừ hoàn tiền chênh lệch theo ml thực tế.', 'Tóm tắt chính sách RMA', 'chinhsach']
            ];

            $cmd = $db->prepare("INSERT INTO `cauhinh` (`tukhoa`, `giatri`, `mota`, `nhom`) VALUES (?, ?, ?, ?)");
            foreach ($default as $row) {
                $cmd->execute($row);
            }
        }
    }

    public function layTatCaCauHinh() {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->query("SELECT * FROM `cauhinh` ORDER BY `id` ASC");
        $rows = $cmd->fetchAll(PDO::FETCH_ASSOC);
        $res = [];
        foreach ($rows as $r) {
            $res[$r['tukhoa']] = $r['giatri'];
        }
        return $res;
    }

    public function layDanhSachTheoNhom() {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->query("SELECT * FROM `cauhinh` ORDER BY `id` ASC");
        $rows = $cmd->fetchAll(PDO::FETCH_ASSOC);
        $nhom = [];
        foreach ($rows as $r) {
            $nhom[$r['nhom']][] = $r;
        }
        return $nhom;
    }

    public function layGiaTri($tukhoa, $macdinh = '') {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("SELECT `giatri` FROM `cauhinh` WHERE `tukhoa` = :k LIMIT 1");
        $cmd->bindValue(':k', $tukhoa);
        $cmd->execute();
        $val = $cmd->fetchColumn();
        return ($val !== false) ? $val : $macdinh;
    }

    public function capNhatCauHinh($duLieu) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("INSERT INTO `cauhinh` (`tukhoa`, `giatri`) VALUES (:k, :v)
                             ON DUPLICATE KEY UPDATE `giatri` = :v2");
        foreach ($duLieu as $k => $v) {
            $cmd->bindValue(':k', $k);
            $cmd->bindValue(':v', $v);
            $cmd->bindValue(':v2', $v);
            $cmd->execute();
        }
        return true;
    }
}
