<?php
require_once "database.php";

class SOTHICH {

    private function taobangneuchuaco($db) {
        if ($db->inTransaction()) {
            return;
        }
        $db->exec("CREATE TABLE IF NOT EXISTS `sothich_nguoidung` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `nguoidung_id` INT NOT NULL,
            `muc_dich` VARCHAR(100) NOT NULL,
            `nhom_huong` VARCHAR(100) NOT NULL,
            `phong_cach` VARCHAR(100) NOT NULL,
            `do_toa_huong` VARCHAR(100) NOT NULL,
            `ngan_sach` VARCHAR(100) NOT NULL,
            `gioi_tinh_huong` VARCHAR(50) NOT NULL,
            `ngaytao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `ngaycapnhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            KEY `nguoidung_id` (`nguoidung_id`),
            CONSTRAINT `fk_sothich_nguoidung` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function luuSoThich($nguoidung_id, $muc_dich, $nhom_huong, $phong_cach, $do_toa_huong, $ngan_sach, $gioi_tinh_huong) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $check = $db->prepare("SELECT id FROM sothich_nguoidung WHERE nguoidung_id = :nd");
        $check->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $check->execute();
        $tonTai = $check->fetchColumn();

        if ($tonTai) {
            $cmd = $db->prepare("UPDATE sothich_nguoidung SET muc_dich = :md, nhom_huong = :nh, phong_cach = :pc, do_toa_huong = :dt, ngan_sach = :ns, gioi_tinh_huong = :gt, ngaycapnhat = NOW() WHERE id = :id");
            $cmd->bindValue(":id", (int)$tonTai, PDO::PARAM_INT);
        } else {
            $cmd = $db->prepare("INSERT INTO sothich_nguoidung (nguoidung_id, muc_dich, nhom_huong, phong_cach, do_toa_huong, ngan_sach, gioi_tinh_huong, ngaytao) VALUES (:nd, :md, :nh, :pc, :dt, :ns, :gt, NOW())");
            $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        }
        $cmd->bindValue(":md", $muc_dich);
        $cmd->bindValue(":nh", $nhom_huong);
        $cmd->bindValue(":pc", $phong_cach);
        $cmd->bindValue(":dt", $do_toa_huong);
        $cmd->bindValue(":ns", $ngan_sach);
        $cmd->bindValue(":gt", $gioi_tinh_huong);
        return $cmd->execute();
    }

    public function laySoThich($nguoidung_id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("SELECT * FROM sothich_nguoidung WHERE nguoidung_id = :nd ORDER BY id DESC LIMIT 1");
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function daKhaoSat($nguoidung_id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("SELECT COUNT(*) FROM sothich_nguoidung WHERE nguoidung_id = :nd");
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        return ((int)$cmd->fetchColumn() > 0);
    }

    public function goiYSanPham($nhom_huong, $gioi_tinh = "", $limit = 4) {
        $db = DATABASE::connect();
        $sql = "SELECT c.id, c.tenchai, c.hinhanh, c.giavon, t.tenthuonghieu, n.tennhomhuong,
                       (SELECT MIN(giaban) FROM mauchiet WHERE chaigoc_id = c.id AND dungtich > 0) AS giamin
                FROM chaigoc c
                JOIN thuonghieu t ON t.id = c.thuonghieu_id
                JOIN nhomhuong n ON n.id = c.nhomhuong_id
                WHERE c.trangthai = 1";
        $params = [];
        if (!empty($nhom_huong)) {
            $sql .= " AND (n.tennhomhuong LIKE :nh OR c.huongdau LIKE :nh OR c.huonggiua LIKE :nh OR c.huongcuoi LIKE :nh)";
            $params[":nh"] = "%" . $nhom_huong . "%";
        }
        $sql .= " ORDER BY c.luotmua DESC, c.id DESC LIMIT " . (int)$limit;
        $cmd = $db->prepare($sql);
        foreach ($params as $k => $v) {
            $cmd->bindValue($k, $v);
        }
        $cmd->execute();
        $res = $cmd->fetchAll(PDO::FETCH_ASSOC);
        if (empty($res)) {
            $cmdFallback = $db->prepare("SELECT c.id, c.tenchai, c.hinhanh, c.giavon, t.tenthuonghieu, n.tennhomhuong,
                                               (SELECT MIN(giaban) FROM mauchiet WHERE chaigoc_id = c.id AND dungtich > 0) AS giamin
                                        FROM chaigoc c
                                        JOIN thuonghieu t ON t.id = c.thuonghieu_id
                                        JOIN nhomhuong n ON n.id = c.nhomhuong_id
                                        WHERE c.trangthai = 1 ORDER BY c.luotmua DESC LIMIT " . (int)$limit);
            $cmdFallback->execute();
            $res = $cmdFallback->fetchAll(PDO::FETCH_ASSOC);
        }
        return $res;
    }
}

