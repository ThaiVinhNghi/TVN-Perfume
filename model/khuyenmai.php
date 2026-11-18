<?php
require_once "database.php";

class KHUYENMAI {

    private function taobangneuchuaco($db) {
        if ($db->inTransaction()) {
            return;
        }
        $db->exec("CREATE TABLE IF NOT EXISTS `khuyenmai` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `makm` varchar(50) NOT NULL UNIQUE,
            `tenkm` varchar(255) NOT NULL,
            `mota` text DEFAULT NULL,
            `loai` varchar(20) NOT NULL DEFAULT 'phantram',
            `giatri` decimal(12,2) NOT NULL DEFAULT 0.00,
            `giamtoida` decimal(12,0) NOT NULL DEFAULT 0,
            `dontoithieu` decimal(12,0) NOT NULL DEFAULT 0,
            `soluong` int(11) NOT NULL DEFAULT 100,
            `dasudung` int(11) NOT NULL DEFAULT 0,
            `ngaybatdau` datetime NOT NULL,
            `ngayketthuc` datetime NOT NULL,
            `trangthai` tinyint(1) NOT NULL DEFAULT 1,
            `ngaytao` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `trangthai` (`trangthai`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        $count = (int)$db->query("SELECT COUNT(*) FROM `khuyenmai`")->fetchColumn();
        if ($count === 0) {
            $db->exec("INSERT INTO `khuyenmai` (`makm`, `tenkm`, `mota`, `loai`, `giatri`, `giamtoida`, `dontoithieu`, `soluong`, `dasudung`, `ngaybatdau`, `ngayketthuc`, `trangthai`) VALUES
            ('TVNWELCOME', 'Ưu đãi thành viên mới TVN', 'Giảm 10% tối đa 100.000đ cho đơn hàng đầu tiên', 'phantram', 10, 100000, 300000, 500, 12, NOW(), DATE_ADD(NOW(), INTERVAL 90 DAY), 1),
            ('NICHE50K', 'Giảm 50K cho đơn từ 500K', 'Áp dụng cho mọi mẫu chiết và chai gốc', 'sotien', 50000, 50000, 500000, 200, 34, NOW(), DATE_ADD(NOW(), INTERVAL 60 DAY), 1),
            ('ROJALUXURY', 'Đặc quyền nước hoa Roja & Creed', 'Giảm 15% tối đa 300.000đ cho đơn hàng cao cấp', 'phantram', 15, 300000, 1500000, 50, 5, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 1);");
        }
    }

    public function layDanhSachKhuyenMai($tukhoa = '', $trangthai = '') {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $sql = "SELECT * FROM `khuyenmai` WHERE 1=1";
        $params = [];
        if ($trangthai !== '') {
            $sql .= " AND `trangthai` = :tt";
            $params[':tt'] = (int)$trangthai;
        }
        if ($tukhoa !== '') {
            $sql .= " AND (`makm` LIKE :tk OR `tenkm` LIKE :tk)";
            $params[':tk'] = '%' . $tukhoa . '%';
        }
        $sql .= " ORDER BY `id` DESC";
        $cmd = $db->prepare($sql);
        $cmd->execute($params);
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function layKhuyenMaiTheoId($id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("SELECT * FROM `khuyenmai` WHERE `id` = :id");
        $cmd->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function layKhuyenMaiTheoMa($makm) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("SELECT * FROM `khuyenmai` WHERE `makm` = :ma");
        $cmd->bindValue(':ma', strtoupper(trim($makm)));
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function themKhuyenMai($makm, $tenkm, $mota, $loai, $giatri, $giamtoida, $dontoithieu, $soluong, $ngaybatdau, $ngayketthuc, $trangthai = 1) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $sql = "INSERT INTO `khuyenmai` (`makm`, `tenkm`, `mota`, `loai`, `giatri`, `giamtoida`, `dontoithieu`, `soluong`, `dasudung`, `ngaybatdau`, `ngayketthuc`, `trangthai`)
                VALUES (:makm, :tenkm, :mota, :loai, :giatri, :giamtoida, :dontoithieu, :soluong, 0, :ngaybatdau, :ngayketthuc, :trangthai)";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(':makm', strtoupper(trim($makm)));
        $cmd->bindValue(':tenkm', trim($tenkm));
        $cmd->bindValue(':mota', trim($mota));
        $cmd->bindValue(':loai', $loai);
        $cmd->bindValue(':giatri', (float)$giatri);
        $cmd->bindValue(':giamtoida', (float)$giamtoida);
        $cmd->bindValue(':dontoithieu', (float)$dontoithieu);
        $cmd->bindValue(':soluong', (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(':ngaybatdau', $ngaybatdau);
        $cmd->bindValue(':ngayketthuc', $ngayketthuc);
        $cmd->bindValue(':trangthai', (int)$trangthai, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function capNhatKhuyenMai($id, $makm, $tenkm, $mota, $loai, $giatri, $giamtoida, $dontoithieu, $soluong, $ngaybatdau, $ngayketthuc, $trangthai) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $sql = "UPDATE `khuyenmai` 
                SET `makm` = :makm, `tenkm` = :tenkm, `mota` = :mota, `loai` = :loai, 
                    `giatri` = :giatri, `giamtoida` = :giamtoida, `dontoithieu` = :dontoithieu, 
                    `soluong` = :soluong, `ngaybatdau` = :ngaybatdau, `ngayketthuc` = :ngayketthuc, `trangthai` = :trangthai
                WHERE `id` = :id";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $cmd->bindValue(':makm', strtoupper(trim($makm)));
        $cmd->bindValue(':tenkm', trim($tenkm));
        $cmd->bindValue(':mota', trim($mota));
        $cmd->bindValue(':loai', $loai);
        $cmd->bindValue(':giatri', (float)$giatri);
        $cmd->bindValue(':giamtoida', (float)$giamtoida);
        $cmd->bindValue(':dontoithieu', (float)$dontoithieu);
        $cmd->bindValue(':soluong', (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(':ngaybatdau', $ngaybatdau);
        $cmd->bindValue(':ngayketthuc', $ngayketthuc);
        $cmd->bindValue(':trangthai', (int)$trangthai, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function doiTrangThai($id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("UPDATE `khuyenmai` SET `trangthai` = 1 - `trangthai` WHERE `id` = :id");
        $cmd->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function xoaKhuyenMai($id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("DELETE FROM `khuyenmai` WHERE `id` = :id");
        $cmd->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function kiemTraVoucher($makm, $tongtien) {
        $km = $this->layKhuyenMaiTheoMa($makm);
        if (!$km) {
            return ['hop_le' => false, 'thong_bao' => 'Mã khuyến mãi không tồn tại'];
        }
        if ((int)$km['trangthai'] !== 1) {
            return ['hop_le' => false, 'thong_bao' => 'Mã khuyến mãi hiện đang tạm ngưng'];
        }
        $now = date('Y-m-d H:i:s');
        if ($now < $km['ngaybatdau']) {
            return ['hop_le' => false, 'thong_bao' => 'Chương trình khuyến mãi chưa bắt đầu'];
        }
        if ($now > $km['ngayketthuc']) {
            return ['hop_le' => false, 'thong_bao' => 'Mã khuyến mãi đã hết hạn sử dụng'];
        }
        if ((int)$km['dasudung'] >= (int)$km['soluong']) {
            return ['hop_le' => false, 'thong_bao' => 'Mã khuyến mãi đã hết lượt sử dụng'];
        }
        if ((float)$tongtien < (float)$km['dontoithieu']) {
            return ['hop_le' => false, 'thong_bao' => 'Đơn hàng tối thiểu ' . number_format($km['dontoithieu'], 0, ',', '.') . 'đ để áp dụng mã này'];
        }

        $tiengiam = 0;
        if ($km['loai'] === 'phantram') {
            $tiengiam = round(((float)$tongtien * (float)$km['giatri']) / 100);
            if ((float)$km['giamtoida'] > 0 && $tiengiam > (float)$km['giamtoida']) {
                $tiengiam = (float)$km['giamtoida'];
            }
        } else {
            $tiengiam = (float)$km['giatri'];
            if ($tiengiam > (float)$tongtien) {
                $tiengiam = (float)$tongtien;
            }
        }

        return [
            'hop_le' => true,
            'thong_bao' => 'Áp dụng mã thành công',
            'tiengiam' => $tiengiam,
            'khuyenmai' => $km
        ];
    }

    public function tangLuotSuDung($makm) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("UPDATE `khuyenmai` SET `dasudung` = `dasudung` + 1 WHERE `makm` = :ma");
        $cmd->bindValue(':ma', strtoupper(trim($makm)));
        return $cmd->execute();
    }
}
