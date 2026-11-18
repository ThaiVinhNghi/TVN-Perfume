<?php
require_once "database.php";

class NHATKY {
    public static function ghi($nguoidung_id, $hoten, $hanhdong, $chitiet = "", $loailog = "he-thong") {
        try {
            $db = DATABASE::connect();
            $sql = "INSERT INTO nhatkyhethong (nguoidung_id, hoten, hanhdong, chitiet, loailog, thoigian)
                    VALUES (:nd, :hoten, :hd, :ct, :loai, NOW())";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":nd", $nguoidung_id ? (int)$nguoidung_id : null, PDO::PARAM_INT);
            $cmd->bindValue(":hoten", $hoten ?: "Hệ thống");
            $cmd->bindValue(":hd", $hanhdong);
            $cmd->bindValue(":ct", $chitiet);
            $cmd->bindValue(":loai", $loailog);
            $cmd->execute();
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }

    public function layDanhSach($limit = 100) {
        $db = DATABASE::connect();
        $cmd = $db->prepare("SELECT * FROM nhatkyhethong ORDER BY thoigian DESC LIMIT :lim");
        $cmd->bindValue(":lim", (int)$limit, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function layDanhSachAdmin($loailog = "", $tukhoa = "", $page = 1, $limit = 20) {
        $db = DATABASE::connect();
        $sql = "SELECT nk.*, nd.email, nd.loai AS loai_nguoidung
                FROM nhatkyhethong nk
                LEFT JOIN nguoidung nd ON nk.nguoidung_id = nd.id
                WHERE 1=1";

        if (!empty($loailog)) {
            $sql .= " AND nk.loailog = :loai";
        }
        if (!empty($tukhoa)) {
            $sql .= " AND (nk.hoten LIKE :tk OR nk.hanhdong LIKE :tk OR nk.chitiet LIKE :tk)";
        }

        $sql .= " ORDER BY nk.thoigian DESC, nk.id DESC LIMIT :lim OFFSET :offset";

        $cmd = $db->prepare($sql);
        if (!empty($loailog)) {
            $cmd->bindValue(":loai", $loailog);
        }
        if (!empty($tukhoa)) {
            $cmd->bindValue(":tk", "%" . trim($tukhoa) . "%");
        }
        $cmd->bindValue(":lim", (int)$limit, PDO::PARAM_INT);
        $cmd->bindValue(":offset", (int)(($page - 1) * $limit), PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function demDanhSachAdmin($loailog = "", $tukhoa = "") {
        $db = DATABASE::connect();
        $sql = "SELECT COUNT(*) FROM nhatkyhethong WHERE 1=1";

        if (!empty($loailog)) {
            $sql .= " AND loailog = :loai";
        }
        if (!empty($tukhoa)) {
            $sql .= " AND (hoten LIKE :tk OR hanhdong LIKE :tk OR chitiet LIKE :tk)";
        }

        $cmd = $db->prepare($sql);
        if (!empty($loailog)) {
            $cmd->bindValue(":loai", $loailog);
        }
        if (!empty($tukhoa)) {
            $cmd->bindValue(":tk", "%" . trim($tukhoa) . "%");
        }
        $cmd->execute();
        return (int)$cmd->fetchColumn();
    }

    public function thongKeTongQuan() {
        $db = DATABASE::connect();
        $cmd = $db->prepare(
            "SELECT 
                COUNT(*) AS tong,
                SUM(CASE WHEN DATE(thoigian) = CURDATE() THEN 1 ELSE 0 END) AS homnay,
                SUM(CASE WHEN loailog IN ('don-hang', 'kho-ml', 'tra-gop', 'doi-tra') THEN 1 ELSE 0 END) AS nhaycam,
                SUM(CASE WHEN thoigian < DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 ELSE 0 END) AS quahan
             FROM nhatkyhethong"
        );
        $cmd->execute();
        $r = $cmd->fetch(PDO::FETCH_ASSOC);
        return [
            "tong" => (int)($r["tong"] ?? 0),
            "homnay" => (int)($r["homnay"] ?? 0),
            "nhaycam" => (int)($r["nhaycam"] ?? 0),
            "quahan" => (int)($r["quahan"] ?? 0)
        ];
    }

    public function donDepLogCu($soNgay = 30) {
        $db = DATABASE::connect();
        $cmd = $db->prepare("DELETE FROM nhatkyhethong WHERE thoigian < DATE_SUB(NOW(), INTERVAL :ngay DAY)");
        $cmd->bindValue(":ngay", (int)$soNgay, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->rowCount();
    }
}
?>
