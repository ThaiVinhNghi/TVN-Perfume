<?php
require_once "database.php";

class BANNER {

    private function taobangneuchuaco($db) {
        if ($db->inTransaction()) {
            return;
        }
        $db->exec("CREATE TABLE IF NOT EXISTS `banner` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `tieude` varchar(255) NOT NULL,
            `phude` varchar(255) DEFAULT NULL,
            `hinhanh` varchar(255) NOT NULL,
            `lienket` varchar(255) DEFAULT NULL,
            `vitri` varchar(50) NOT NULL DEFAULT 'slider_chinh',
            `thutuhienthi` int(11) NOT NULL DEFAULT 0,
            `trangthai` tinyint(1) NOT NULL DEFAULT 1,
            `ngaytao` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `vitri` (`vitri`),
            KEY `trangthai` (`trangthai`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        $count = (int)$db->query("SELECT COUNT(*) FROM `banner`")->fetchColumn();
        if ($count === 0) {
            $db->exec("INSERT INTO `banner` (`tieude`, `phude`, `hinhanh`, `lienket`, `vitri`, `thutuhienthi`, `trangthai`) VALUES
            ('Nghệ Thuật Hương Niche', 'Tuyệt tác mùi hương từ Paris & Milan', 'carousel/h1.jpg', 'index.php?action=group', 'slider_chinh', 1, 1),
            ('Bộ Sưu Tập Mẫu Chiết Độc Bản', 'Chiết rót vô trùng chuẩn Lab 2ml - 5ml - 10ml', 'carousel/h2.jpg', 'index.php?action=group', 'slider_chinh', 2, 1),
            ('Định Hình Phong Cách Cá Nhân', 'Tuyển chọn kiệt tác nước hoa Niche chính hãng từ các nhà hương danh tiếng', 'carousel/h3.jpg', 'index.php?action=group', 'slider_chinh', 3, 1);");
        }
    }

    public function layDanhSachBanner($vitri = '', $trangthai = '') {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $sql = "SELECT * FROM `banner` WHERE 1=1";
        $params = [];
        if ($vitri !== '') {
            $sql .= " AND `vitri` = :vt";
            $params[':vt'] = $vitri;
        }
        if ($trangthai !== '') {
            $sql .= " AND `trangthai` = :tt";
            $params[':tt'] = (int)$trangthai;
        }
        $sql .= " ORDER BY `thutuhienthi` ASC, `id` DESC";
        $cmd = $db->prepare($sql);
        $cmd->execute($params);
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function layBannerTheoId($id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("SELECT * FROM `banner` WHERE `id` = :id");
        $cmd->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function themBanner($tieude, $phude, $hinhanh, $lienket, $vitri, $thutuhienthi, $trangthai = 1) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $sql = "INSERT INTO `banner` (`tieude`, `phude`, `hinhanh`, `lienket`, `vitri`, `thutuhienthi`, `trangthai`)
                VALUES (:tieude, :phude, :hinhanh, :lienket, :vitri, :thutuhienthi, :trangthai)";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(':tieude', trim($tieude));
        $cmd->bindValue(':phude', trim($phude));
        $cmd->bindValue(':hinhanh', trim($hinhanh));
        $cmd->bindValue(':lienket', trim($lienket));
        $cmd->bindValue(':vitri', $vitri);
        $cmd->bindValue(':thutuhienthi', (int)$thutuhienthi, PDO::PARAM_INT);
        $cmd->bindValue(':trangthai', (int)$trangthai, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function capNhatBanner($id, $tieude, $phude, $hinhanh, $lienket, $vitri, $thutuhienthi, $trangthai) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $sql = "UPDATE `banner` 
                SET `tieude` = :tieude, `phude` = :phude, `hinhanh` = :hinhanh, 
                    `lienket` = :lienket, `vitri` = :vitri, `thutuhienthi` = :thutuhienthi, `trangthai` = :trangthai
                WHERE `id` = :id";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $cmd->bindValue(':tieude', trim($tieude));
        $cmd->bindValue(':phude', trim($phude));
        $cmd->bindValue(':hinhanh', trim($hinhanh));
        $cmd->bindValue(':lienket', trim($lienket));
        $cmd->bindValue(':vitri', $vitri);
        $cmd->bindValue(':thutuhienthi', (int)$thutuhienthi, PDO::PARAM_INT);
        $cmd->bindValue(':trangthai', (int)$trangthai, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function doiTrangThai($id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("UPDATE `banner` SET `trangthai` = 1 - `trangthai` WHERE `id` = :id");
        $cmd->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function xoaBanner($id) {
        $db = DATABASE::connect();
        $this->taobangneuchuaco($db);
        $cmd = $db->prepare("DELETE FROM `banner` WHERE `id` = :id");
        $cmd->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $cmd->execute();
    }
}

