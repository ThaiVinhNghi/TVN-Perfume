<?php
class DANHGIA {
    private function taobangneuchuaco($dbcon) {
        if ($dbcon->inTransaction()) {
            return;
        }
        $sql = "CREATE TABLE IF NOT EXISTS danhgia (
            id INT AUTO_INCREMENT PRIMARY KEY,
            chaigoc_id INT NOT NULL,
            nguoidung_id INT NULL,
            hoten VARCHAR(100) NOT NULL,
            sosao TINYINT NOT NULL DEFAULT 5,
            do_bamtoa VARCHAR(50) NULL,
            noidung TEXT NOT NULL,
            ngay DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            trangthai TINYINT NOT NULL DEFAULT 1,
            INDEX (chaigoc_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        $dbcon->exec($sql);
    }

    public function themdanhgia($chaigoc_id, $nguoidung_id, $hoten, $sosao, $do_bamtoa, $noidung) {
        $check = $this->kiemTraTuNguCam($noidung);
        if (!$check["hop_le"]) {
            return false;
        }
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);

        if ($nguoidung_id) {
            $cmdCheck = $dbcon->prepare("SELECT COUNT(*) FROM danhgia WHERE chaigoc_id = :cg AND nguoidung_id = :nd AND trangthai = 1");
            $cmdCheck->bindValue(":cg", (int)$chaigoc_id, PDO::PARAM_INT);
            $cmdCheck->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
            $cmdCheck->execute();
            if ($cmdCheck->fetchColumn() > 0) {
                return false;
            }
        }
        $sosao = max(1, min(5, (int)$sosao));
        $cmd = $dbcon->prepare(
            "INSERT INTO danhgia (chaigoc_id, nguoidung_id, hoten, sosao, do_bamtoa, noidung, ngay, trangthai)
             VALUES (:chai, :nd, :ten, :sao, :bam, :ndung, NOW(), 1)"
        );
        $cmd->bindValue(":chai", (int)$chaigoc_id);
        $cmd->bindValue(":nd", $nguoidung_id ? (int)$nguoidung_id : null, $nguoidung_id ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $cmd->bindValue(":ten", trim($hoten));
        $cmd->bindValue(":sao", $sosao, PDO::PARAM_INT);
        $cmd->bindValue(":bam", trim($do_bamtoa));
        $cmd->bindValue(":ndung", trim($noidung));
        return $cmd->execute();
    }

    public function laydanhgiatheochai($chaigoc_id) {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);
        $cmd = $dbcon->prepare(
            "SELECT * FROM danhgia WHERE chaigoc_id = :id AND trangthai = 1 ORDER BY id DESC"
        );
        $cmd->bindValue(":id", (int)$chaigoc_id);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function laythongkedanhgia($chaigoc_id) {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);
        $cmd = $dbcon->prepare(
            "SELECT COUNT(*) AS tongsodanhgia, COALESCE(AVG(sosao), 5.0) AS diemtrungbinh
             FROM danhgia WHERE chaigoc_id = :id AND trangthai = 1"
        );
        $cmd->bindValue(":id", (int)$chaigoc_id);
        $cmd->execute();
        $row = $cmd->fetch(PDO::FETCH_ASSOC);
        return [
            "tongsodanhgia" => (int)($row["tongsodanhgia"] ?? 0),
            "diemtrungbinh" => round((float)($row["diemtrungbinh"] ?? 5.0), 1)
        ];
    }

    public function kiemtraQuyenDanhGia($chaigoc_id, $nguoidung_id) {
        if (!$nguoidung_id || (int)$nguoidung_id <= 0) {
            return [
                "duoc_danhgia" => false,
                "da_danhgia" => false,
                "lydo" => "chuadangnhap",
                "thongbao" => "Vui lòng đăng nhập tài khoản đã mua hàng để gửi đánh giá sản phẩm."
            ];
        }

        $chaigoc_id = (int)$chaigoc_id;
        $nguoidung_id = (int)$nguoidung_id;
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);

        $cmdDG = $dbcon->prepare("SELECT COUNT(*) FROM danhgia WHERE chaigoc_id = :cg AND nguoidung_id = :nd AND trangthai = 1");
        $cmdDG->bindValue(":cg", $chaigoc_id, PDO::PARAM_INT);
        $cmdDG->bindValue(":nd", $nguoidung_id, PDO::PARAM_INT);
        $cmdDG->execute();
        $daDanhGia = ($cmdDG->fetchColumn() > 0);

        if ($daDanhGia) {
            return [
                "duoc_danhgia" => false,
                "da_danhgia" => true,
                "lydo" => "da_danhgia",
                "thongbao" => "Bạn đã đánh giá sản phẩm này rồi. Mỗi khách hàng chỉ được gửi đánh giá 1 lần duy nhất cho mỗi sản phẩm."
            ];
        }

        $cmdDoiMoi = $dbcon->prepare(
            "SELECT COUNT(*) FROM doitra dt
             JOIN mauchiet mc ON dt.mauchietmoi_id = mc.id
             WHERE dt.nguoidung_id = :nd 
               AND dt.trangthai = 'Đã duyệt' 
               AND dt.loaiyeucau = 'Đổi hàng' 
               AND mc.chaigoc_id = :cg"
        );
        $cmdDoiMoi->bindValue(":nd", $nguoidung_id, PDO::PARAM_INT);
        $cmdDoiMoi->bindValue(":cg", $chaigoc_id, PDO::PARAM_INT);
        $cmdDoiMoi->execute();
        $duocDoiMoi = ($cmdDoiMoi->fetchColumn() > 0);

        if ($duocDoiMoi) {
            return [
                "duoc_danhgia" => true,
                "da_danhgia" => $daDanhGia,
                "lydo" => "doihang_thanhcong",
                "thongbao" => "Sản phẩm nhận được qua chính sách đổi hàng đủ điều kiện đánh giá."
            ];
        }

        $cmdDH = $dbcon->prepare(
            "SELECT dh.id, dh.trangthai, dh.hinhthucthanhtoan
             FROM donhang dh
             JOIN donhangct ct ON dh.id = ct.donhang_id
             JOIN mauchiet mc ON ct.mauchiet_id = mc.id
             WHERE dh.nguoidung_id = :nd AND mc.chaigoc_id = :cg"
        );
        $cmdDH->bindValue(":nd", $nguoidung_id, PDO::PARAM_INT);
        $cmdDH->bindValue(":cg", $chaigoc_id, PDO::PARAM_INT);
        $cmdDH->execute();
        $dsDonHang = $cmdDH->fetchAll(PDO::FETCH_ASSOC);

        if (empty($dsDonHang)) {
            return [
                "duoc_danhgia" => false,
                "da_danhgia" => $daDanhGia,
                "lydo" => "chuamua",
                "thongbao" => "Chỉ khách hàng đã mua và nhận hàng thành công mới có thể gửi đánh giá cho sản phẩm này."
            ];
        }

        $coDonHopLe = false;
        $coDonBiDoiTra = false;
        $coDonDangGiao = false;

        $cmdCheckDT = $dbcon->prepare(
            "SELECT COUNT(*) FROM doitra 
             WHERE donhang_id = :dh 
               AND trangthai = 'Đã duyệt' 
               AND loaiyeucau IN ('Đổi hàng', 'Trả hàng')"
        );

        foreach ($dsDonHang as $dh) {
            $dh_id = (int)$dh["id"];
            $trangthai = (int)$dh["trangthai"];

            $cmdCheckDT->bindValue(":dh", $dh_id, PDO::PARAM_INT);
            $cmdCheckDT->execute();
            $daBiDoiTra = ($cmdCheckDT->fetchColumn() > 0);

            if ($daBiDoiTra) {
                $coDonBiDoiTra = true;
                continue;
            }

            if ($trangthai == 4) {
                $coDonHopLe = true;
                break;
            }

            if ($trangthai != 0 && $trangthai != 4) {
                $coDonDangGiao = true;
            }
        }

        if ($coDonHopLe) {
            return [
                "duoc_danhgia" => true,
                "da_danhgia" => $daDanhGia,
                "lydo" => "hople",
                "thongbao" => "Bạn đủ điều kiện đánh giá sản phẩm này."
            ];
        }

        if ($coDonBiDoiTra) {
            return [
                "duoc_danhgia" => false,
                "da_danhgia" => $daDanhGia,
                "lydo" => "boidoi",
                "thongbao" => "Sản phẩm này đã được thực hiện đổi/trả nên tính năng đánh giá đã bị khóa."
            ];
        }

        if ($coDonDangGiao) {
            return [
                "duoc_danhgia" => false,
                "da_danhgia" => $daDanhGia,
                "lydo" => "chuagiao",
                "thongbao" => "Đơn hàng của bạn chưa hoàn tất giao hàng. Bạn có thể đánh giá sau khi đã nhận được hàng."
            ];
        }

        return [
            "duoc_danhgia" => false,
            "da_danhgia" => $daDanhGia,
            "lydo" => "chuamua",
            "thongbao" => "Chỉ khách hàng đã mua và nhận hàng thành công mới có thể gửi đánh giá cho sản phẩm này."
        ];
    }

    public function layDanhSachAdmin($trangthai = -1, $sosao = -1, $tukhoa = "", $page = 1, $limit = 15) {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);

        $sql = "SELECT dg.*, c.tenchai, c.hinhanh, th.tenthuonghieu, nd.email, nd.sodienthoai
                FROM danhgia dg
                JOIN chaigoc c ON dg.chaigoc_id = c.id
                JOIN thuonghieu th ON c.thuonghieu_id = th.id
                LEFT JOIN nguoidung nd ON dg.nguoidung_id = nd.id
                WHERE 1=1";

        if ($trangthai !== -1 && $trangthai !== "") {
            $sql .= " AND dg.trangthai = :tt";
        }
        if ($sosao !== -1 && $sosao !== "") {
            $sql .= " AND dg.sosao = :sao";
        }
        if (!empty($tukhoa)) {
            $sql .= " AND (c.tenchai LIKE :tk OR dg.hoten LIKE :tk OR dg.noidung LIKE :tk OR th.tenthuonghieu LIKE :tk)";
        }

        $sql .= " ORDER BY dg.id DESC LIMIT :lim OFFSET :offset";

        $cmd = $dbcon->prepare($sql);
        if ($trangthai !== -1 && $trangthai !== "") {
            $cmd->bindValue(":tt", (int)$trangthai, PDO::PARAM_INT);
        }
        if ($sosao !== -1 && $sosao !== "") {
            $cmd->bindValue(":sao", (int)$sosao, PDO::PARAM_INT);
        }
        if (!empty($tukhoa)) {
            $cmd->bindValue(":tk", "%" . trim($tukhoa) . "%");
        }
        $cmd->bindValue(":lim", (int)$limit, PDO::PARAM_INT);
        $cmd->bindValue(":offset", (int)(($page - 1) * $limit), PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function demDanhSachAdmin($trangthai = -1, $sosao = -1, $tukhoa = "") {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);

        $sql = "SELECT COUNT(*)
                FROM danhgia dg
                JOIN chaigoc c ON dg.chaigoc_id = c.id
                JOIN thuonghieu th ON c.thuonghieu_id = th.id
                LEFT JOIN nguoidung nd ON dg.nguoidung_id = nd.id
                WHERE 1=1";

        if ($trangthai !== -1 && $trangthai !== "") {
            $sql .= " AND dg.trangthai = :tt";
        }
        if ($sosao !== -1 && $sosao !== "") {
            $sql .= " AND dg.sosao = :sao";
        }
        if (!empty($tukhoa)) {
            $sql .= " AND (c.tenchai LIKE :tk OR dg.hoten LIKE :tk OR dg.noidung LIKE :tk OR th.tenthuonghieu LIKE :tk)";
        }

        $cmd = $dbcon->prepare($sql);
        if ($trangthai !== -1 && $trangthai !== "") {
            $cmd->bindValue(":tt", (int)$trangthai, PDO::PARAM_INT);
        }
        if ($sosao !== -1 && $sosao !== "") {
            $cmd->bindValue(":sao", (int)$sosao, PDO::PARAM_INT);
        }
        if (!empty($tukhoa)) {
            $cmd->bindValue(":tk", "%" . trim($tukhoa) . "%");
        }
        $cmd->execute();
        return (int)$cmd->fetchColumn();
    }

    public function thongKeTongQuanAdmin() {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);

        $cmd = $dbcon->prepare(
            "SELECT 
                COUNT(*) AS tong,
                COALESCE(AVG(sosao), 5.0) AS diem_tb,
                SUM(CASE WHEN trangthai = 1 THEN 1 ELSE 0 END) AS hienthi,
                SUM(CASE WHEN trangthai = 0 THEN 1 ELSE 0 END) AS daan,
                SUM(CASE WHEN sosao = 5 THEN 1 ELSE 0 END) AS sao5,
                SUM(CASE WHEN sosao = 4 THEN 1 ELSE 0 END) AS sao4,
                SUM(CASE WHEN sosao = 3 THEN 1 ELSE 0 END) AS sao3,
                SUM(CASE WHEN sosao = 2 THEN 1 ELSE 0 END) AS sao2,
                SUM(CASE WHEN sosao = 1 THEN 1 ELSE 0 END) AS sao1
             FROM danhgia"
        );
        $cmd->execute();
        $row = $cmd->fetch(PDO::FETCH_ASSOC);
        return [
            "tong" => (int)($row["tong"] ?? 0),
            "diem_tb" => round((float)($row["diem_tb"] ?? 5.0), 1),
            "hienthi" => (int)($row["hienthi"] ?? 0),
            "daan" => (int)($row["daan"] ?? 0),
            "sao5" => (int)($row["sao5"] ?? 0),
            "sao4" => (int)($row["sao4"] ?? 0),
            "sao3" => (int)($row["sao3"] ?? 0),
            "sao2" => (int)($row["sao2"] ?? 0),
            "sao1" => (int)($row["sao1"] ?? 0)
        ];
    }

    public function doiTrangThai($id, $trangthai_moi) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare("UPDATE danhgia SET trangthai = :tt WHERE id = :id");
        $cmd->bindValue(":tt", (int)$trangthai_moi, PDO::PARAM_INT);
        $cmd->bindValue(":id", (int)$id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function xoaDanhGia($id) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare("DELETE FROM danhgia WHERE id = :id");
        $cmd->bindValue(":id", (int)$id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function layChiTiet($id) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare(
            "SELECT dg.*, c.tenchai, c.hinhanh, th.tenthuonghieu, nd.email, nd.sodienthoai
             FROM danhgia dg
             JOIN chaigoc c ON dg.chaigoc_id = c.id
             JOIN thuonghieu th ON c.thuonghieu_id = th.id
             LEFT JOIN nguoidung nd ON dg.nguoidung_id = nd.id
             WHERE dg.id = :id"
        );
        $cmd->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function kiemTraTuNguCam($vanban) {
        $tuCam = [
            "như cức", "nhu cuc", "như cứt", "nhu cut", "đống cức", "đống cứt", "ăn cức", "ăn cứt", "mùi cức", "mùi cứt",
            "cức", "cứt", "shit", "như hạch", "như cc", "như cl", "như lồn", "như lon", "như buồi", "như buoi", "như cẹc", "như rác", "như chó",
            "quần què", "quan que", "như qq",
            "lừa đảo", "lua dao", "lừa gạt", "lua gat", "lừa tiền", "lua tien", "lừa bịp", "gian thương", "gian thuong",
            "hàng dỏm", "hang dom", "hàng đểu", "hang deu", "hàng fake", "hang fake", "hàng nhái", "hang nhai", "hàng giả", "hang gia",
            "đồ đểu", "do deu", "đồ dỏm", "do dom", "đồ giả", "do gia", "tẩy chay", "tay chay", "đừng mua", "dung mua", "tránh xa", "tranh xa",
            "súc vật", "suc vat", "súc sinh", "suc sinh", "chó chết", "cho chet", "đồ chó", "do cho", "chó đẻ", "cho de", "thằng chó", "thang cho", "con chó", "chó má", "cẩu nô",
            "mất dạy", "mat day", "vô học", "vo hoc", "khốn nạn", "khon nan", "rác rưởi", "rac ruoi", "rẻ rách", "re rach",
            "óc chó", "oc cho", "óc heo", "oc heo", "ngu như chó", "ngu như bò", "ngu như lợn", "đồ ngu", "do ngu", "ngu ngốc", "ngu vcl", "ngu lồn",
            "mặt lồn", "mat lon", "hãm lồn", "ham lon", "hãm chó", "hãm tài", "chém chết", "chem chet", "giết chết", "giet chet",
            "bố láo", "bo lao", "chết tiệt", "chet tiet", "con mẹ mày", "con me may", "mẹ kiếp", "me kiep", "đĩ", "cave", "phò", "ăn cắp", "cướp giật",
            "bá dơ", "ba dơ", "dơ bẩn", "thối hoắc", "kinh tởm", "tởm lợm", "tởm", "xàm lồn", "xàm cức", "xàm cứt",
            "đồ rác rưởi", "đồ súc sinh", "chim cút", "biến thái", "thất đức", "sập tiệm", "dẹp tiệm"
        ];
        $patterns = [
            '/(^|[^\p{L}\p{N}])(cức|cứt|đm|dm|dcm|đcm|vcl|vl|vcc|clm|cmm|dmm|đmm|đckm|cặc|cac|cẹc|lồn|lon|buồi|buoi|bùi|dái|dai|đéo|deo|đĩ|phò|đụ|dit|địt|đệt|đách|mịa|concard|shit)($|[^\p{L}\p{N}])/iu',
            '/(^|[^\p{L}\p{N}])(c[\.\-\_\*\s]*[ứu][\.\-\_\*\s]*[ct]|đ[\.\-\_\*\s]+m|d[\.\-\_\*\s]+m|v[\.\-\_\*\s]+c[\.\-\_\*\s]+l|v[\.\-\_\*\s]+l|c[\.\-\_\*\s]*[ặa\*][\.\-\_\*\s]*c|c[\.\-\_\*\s]*[eẹ\*][\.\-\_\*\s]*c|l[\.\-\_\*\s]*[ồo\*][\.\-\_\*\s]*n|b[\.\-\_\*\s]*[u\*][\.\-\_\*\s]*[ồo][\.\-\_\*\s]*i|s[\.\-\_\*\s]*h[\.\-\_\*\s]*i[\.\-\_\*\s]*t)($|[^\p{L}\p{N}])/iu',
            '/(l[\.\-\_\*\s]*ừ[\.\-\_\*\s]*a[\.\-\_\*\s]*đ[\.\-\_\*\s]*ả[\.\-\_\*\s]*o|s[\.\-\_\*\s]*ú[\.\-\_\*\s]*c[\.\-\_\*\s]*v[\.\-\_\*\s]*ậ[\.\-\_\*\s]*t|c[\.\-\_\*\s]*h[\.\-\_\*\s]*ó[\.\-\_\*\s]*c[\.\-\_\*\s]*h[\.\-\_\*\s]*ế[\.\-\_\*\s]*t|n[\.\-\_\*\s]*h[\.\-\_\*\s]*ư[\.\-\_\*\s]*c[\.\-\_\*\s]*[ứu][\.\-\_\*\s]*[ct])/iu'
        ];
        $found = [];
        $lower = mb_strtolower($vanban, "UTF-8");
        foreach ($tuCam as $w) {
            if (mb_strpos($lower, $w) !== false) {
                $found[] = $w;
            }
        }
        foreach ($patterns as $p) {
            if (preg_match_all($p, $vanban, $matches)) {
                foreach ($matches[2] ?? $matches[0] as $m) {
                    $found[] = trim($m);
                }
            }
        }
        $found = array_values(array_unique(array_filter($found)));
        if (!empty($found)) {
            return [
                "hop_le" => false,
                "tu_cam" => $found,
                "thong_bao" => "Nội dung đánh giá có chứa từ ngữ công kích hoặc không phù hợp: \"" . implode(", ", $found) . "\". Vui lòng điều chỉnh để đảm bảo ngôn từ lịch sự, văn minh."
            ];
        }
        return [
            "hop_le" => true,
            "tu_cam" => [],
            "thong_bao" => ""
        ];
    }

    public function laySanPhamDaMuaVaDanhGia($nguoidung_id) {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);
        $sql = "SELECT DISTINCT 
                    cg.id, 
                    cg.tenchai, 
                    cg.hinhanh, 
                    cg.nongdo,
                    th.tenthuonghieu,
                    dg.id AS danhgia_id,
                    dg.sosao,
                    dg.do_bamtoa,
                    dg.noidung,
                    dg.ngay AS ngay_danhgia,
                    MAX(dh.ngay) AS ngay_mua_gannhat,
                    COUNT(DISTINCT dh.id) AS so_lan_mua
                FROM donhang dh
                JOIN donhangct ct ON dh.id = ct.donhang_id
                JOIN mauchiet mc ON ct.mauchiet_id = mc.id
                JOIN chaigoc cg ON mc.chaigoc_id = cg.id
                JOIN thuonghieu th ON cg.thuonghieu_id = th.id
                LEFT JOIN danhgia dg ON dg.chaigoc_id = cg.id AND dg.nguoidung_id = :nd AND dg.trangthai = 1
                WHERE dh.nguoidung_id = :nd
                  AND dh.trangthai = 4
                GROUP BY cg.id, cg.tenchai, cg.hinhanh, cg.nongdo, th.tenthuonghieu, dg.id, dg.sosao, dg.do_bamtoa, dg.noidung, dg.ngay
                ORDER BY dg.id ASC, MAX(dh.ngay) DESC";
        $cmd = $dbcon->prepare($sql);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        $all = $cmd->fetchAll(PDO::FETCH_ASSOC);

        $chuaDanhGia = [];
        $daDanhGia = [];
        foreach ($all as $item) {
            if (!empty($item["danhgia_id"])) {
                $daDanhGia[] = $item;
            } else {
                $chuaDanhGia[] = $item;
            }
        }
        return [
            "tat_ca" => $all,
            "chua_danhgia" => $chuaDanhGia,
            "da_danhgia" => $daDanhGia
        ];
    }

    public function luuHoacCapNhatDanhGia($chaigoc_id, $nguoidung_id, $hoten, $sosao, $do_bamtoa, $noidung) {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);

        $chaigoc_id = (int)$chaigoc_id;
        $nguoidung_id = (int)$nguoidung_id;
        $sosao = max(1, min(5, (int)$sosao));
        $hoten = trim($hoten);
        $do_bamtoa = trim($do_bamtoa);
        $noidung = trim($noidung);

        if (empty($noidung) || mb_strlen($noidung, "UTF-8") < 3) {
            return [
                "thanh_cong" => false,
                "thong_bao" => "Vui lòng nhập nội dung đánh giá chi tiết (tối thiểu 3 ký tự)."
            ];
        }

        $checkFilter = $this->kiemTraTuNguCam($noidung);
        if (!$checkFilter["hop_le"]) {
            return [
                "thanh_cong" => false,
                "thong_bao" => $checkFilter["thong_bao"]
            ];
        }

        $cmdCheck = $dbcon->prepare("SELECT id FROM danhgia WHERE chaigoc_id = :cg AND nguoidung_id = :nd");
        $cmdCheck->bindValue(":cg", $chaigoc_id, PDO::PARAM_INT);
        $cmdCheck->bindValue(":nd", $nguoidung_id, PDO::PARAM_INT);
        $cmdCheck->execute();
        $existingId = $cmdCheck->fetchColumn();

        if ($existingId) {
            return [
                "thanh_cong" => false,
                "thong_bao" => "Bạn đã đánh giá sản phẩm này rồi. Mỗi khách hàng chỉ được gửi đánh giá 1 lần duy nhất cho mỗi sản phẩm."
            ];
        } else {
            $cmdIns = $dbcon->prepare(
                "INSERT INTO danhgia (chaigoc_id, nguoidung_id, hoten, sosao, do_bamtoa, noidung, ngay, trangthai)
                 VALUES (:cg, :nd, :ten, :sao, :bam, :ndung, NOW(), 1)"
            );
            $cmdIns->bindValue(":cg", $chaigoc_id, PDO::PARAM_INT);
            $cmdIns->bindValue(":nd", $nguoidung_id, PDO::PARAM_INT);
            $cmdIns->bindValue(":ten", $hoten);
            $cmdIns->bindValue(":sao", $sosao, PDO::PARAM_INT);
            $cmdIns->bindValue(":bam", $do_bamtoa);
            $cmdIns->bindValue(":ndung", $noidung);
            $ok = $cmdIns->execute();
            return [
                "thanh_cong" => $ok,
                "thong_bao" => $ok ? "Gửi đánh giá sản phẩm thành công! Cảm ơn bạn đã chia sẻ cảm nhận." : "Có lỗi xảy ra khi gửi đánh giá."
            ];
        }
    }
}
?>
