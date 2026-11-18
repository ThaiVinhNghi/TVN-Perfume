<?php
require_once "database.php";

class DISCOVERYSET {
    public function taobangneuchuaco($db) {
        if ($db->inTransaction()) {
            return;
        }
        $db->exec("CREATE TABLE IF NOT EXISTS `hopqua` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `mahop` varchar(50) NOT NULL UNIQUE,
            `tenhop` varchar(150) NOT NULL,
            `soong` int(11) NOT NULL,
            `phantramgiam` int(11) NOT NULL DEFAULT 10,
            `soluongton` int(11) NOT NULL DEFAULT 50,
            `mota` varchar(255) DEFAULT NULL,
            `trangthai` tinyint(1) NOT NULL DEFAULT 1,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        $count = (int)$db->query("SELECT COUNT(*) FROM `hopqua`")->fetchColumn();
        if ($count === 0) {
            $db->exec("INSERT INTO `hopqua` (`mahop`, `tenhop`, `soong`, `phantramgiam`, `soluongton`, `mota`, `trangthai`) VALUES
            ('BOX-3', 'Hộp quà Discovery Set 3 ống', 3, 12, 50, 'Hộp cứng phủ nhung đen mạ vàng kim, khắc tên riêng miễn phí (Ưu đãi 12% so với mua lẻ)', 1),
            ('BOX-5', 'Hộp quà Discovery Set 5 ống', 5, 18, 40, 'Hộp sưu tầm Luxury 5 mùi hương, kèm thiệp lời nhắn & khắc tên mạ vàng (Ưu đãi 18% so với mua lẻ)', 1);");
        }

        $db->exec("CREATE TABLE IF NOT EXISTS `donhang_discoveryset` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `donhang_id` int(11) NOT NULL,
            `hopqua_id` int(11) NOT NULL,
            `soong` int(11) NOT NULL,
            `dungtich_ong` decimal(5,1) NOT NULL,
            `tenkhach` varchar(80) DEFAULT NULL,
            `loinhan` varchar(255) DEFAULT NULL,
            `soluong` int(11) NOT NULL DEFAULT 1,
            `giagoc_le` decimal(12,0) NOT NULL DEFAULT 0,
            `giaban_combo` decimal(12,0) NOT NULL DEFAULT 0,
            `thanhtien` decimal(12,0) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`),
            KEY `idx_ds_donhang` (`donhang_id`),
            KEY `idx_ds_hopqua` (`hopqua_id`),
            CONSTRAINT `fk_ds_donhang` FOREIGN KEY (`donhang_id`) REFERENCES `donhang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT `fk_ds_hopqua` FOREIGN KEY (`hopqua_id`) REFERENCES `hopqua` (`id`) ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        $db->exec("CREATE TABLE IF NOT EXISTS `donhang_discoveryset_ct` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `discoveryset_id` int(11) NOT NULL,
            `chaigoc_id` int(11) NOT NULL,
            `mauchiet_id` int(11) NOT NULL,
            `tenchai` varchar(200) NOT NULL,
            `tenthuonghieu` varchar(120) DEFAULT NULL,
            `dungtich` decimal(5,1) NOT NULL,
            `giale` decimal(12,0) NOT NULL DEFAULT 0,
            `mltru` decimal(7,1) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`),
            KEY `idx_dsct_set` (`discoveryset_id`),
            CONSTRAINT `fk_dsct_set` FOREIGN KEY (`discoveryset_id`) REFERENCES `donhang_discoveryset` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function layDanhSachHopQua() {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->query("SELECT * FROM `hopqua` WHERE `trangthai` = 1 ORDER BY `soong` ASC");
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function layHopQuaTheoSoOng($soong) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("SELECT * FROM `hopqua` WHERE `soong` = :so AND `trangthai` = 1 LIMIT 1");
        $cmd->bindValue(":so", (int)$soong, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function layHopQuaTheoId($id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("SELECT * FROM `hopqua` WHERE `id` = :id LIMIT 1");
        $cmd->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function nhapThemHopQua($id, $soluong) {
        $soluong = (int)$soluong;
        if ($soluong <= 0) {
            return false;
        }
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("UPDATE `hopqua` SET `soluongton` = `soluongton` + :sl WHERE `id` = :id");
        $cmd->bindValue(":sl", $soluong, PDO::PARAM_INT);
        $cmd->bindValue(":id", (int)$id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function truKhoHopQua($db, $hopqua_id, $soluong) {
        $cmd = $db->prepare("UPDATE `hopqua` SET `soluongton` = `soluongton` - :sl WHERE `id` = :id AND `soluongton` >= :sl2");
        $cmd->bindValue(":sl", (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(":sl2", (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(":id", (int)$hopqua_id, PDO::PARAM_INT);
        $cmd->execute();
        if ($cmd->rowCount() === 0) {
            throw new Exception("Kho hộp quà Discovery Set không đủ số lượng.");
        }
        return true;
    }

    public function hoanKhoHopQua($db, $hopqua_id, $soluong) {
        $cmd = $db->prepare("UPDATE `hopqua` SET `soluongton` = `soluongton` + :sl WHERE `id` = :id");
        $cmd->bindValue(":sl", (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(":id", (int)$hopqua_id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function laySanPhamKhaDung() {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $sql = "SELECT c.id AS chaigoc_id, c.tenchai, c.hinhanh, c.nongdo, c.dungtichconlai,
                       c.huongdau, c.huonggiua, c.huongcuoi, c.thuonghieu_id, c.nhomhuong_id,
                       t.tenthuonghieu, n.tennhomhuong,
                       m2.id AS mau_2ml_id, m2.giaban AS gia_2ml,
                       m5.id AS mau_5ml_id, m5.giaban AS gia_5ml
                FROM chaigoc c
                JOIN thuonghieu t ON t.id = c.thuonghieu_id
                JOIN nhomhuong n ON n.id = c.nhomhuong_id
                LEFT JOIN mauchiet m2 ON m2.chaigoc_id = c.id AND m2.dungtich = 2.0 AND m2.trangthai = 1
                LEFT JOIN mauchiet m5 ON m5.chaigoc_id = c.id AND m5.dungtich = 5.0 AND m5.trangthai = 1
                WHERE c.trangthai = 1 AND c.dungtichconlai >= 2.0
                  AND (m2.id IS NOT NULL OR m5.id IS NOT NULL)
                ORDER BY c.luotmua DESC, t.tenthuonghieu ASC, c.tenchai ASC";
        $cmd = $db->query($sql);
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function layTonKhoVoChietSet() {
        $db = DATABASE::connect();
        $cmd = $db->query("SELECT dungtich, tenvo, soluongton FROM vochiet WHERE dungtich IN (2.0, 5.0)");
        $res = [];
        foreach ($cmd->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $res[(string)(int)$r["dungtich"]] = $r;
        }
        return $res;
    }

    public function layChiTietSetTheoDonHang($donhang_id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare(
            "SELECT ds.*, h.tenhop, h.mahop, h.phantramgiam
             FROM donhang_discoveryset ds
             JOIN hopqua h ON h.id = ds.hopqua_id
             WHERE ds.donhang_id = :dh
             ORDER BY ds.id ASC"
        );
        $cmd->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmd->execute();
        $sets = $cmd->fetchAll(PDO::FETCH_ASSOC);

        if (empty($sets)) {
            return [];
        }

        $cmdCT = $db->prepare("SELECT * FROM donhang_discoveryset_ct WHERE discoveryset_id = :sid ORDER BY id ASC");
        foreach ($sets as $i => $s) {
            $cmdCT->bindValue(":sid", (int)$s["id"], PDO::PARAM_INT);
            $cmdCT->execute();
            $sets[$i]["items"] = $cmdCT->fetchAll(PDO::FETCH_ASSOC);
        }
        return $sets;
    }
}
?>

