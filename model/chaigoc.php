<?php
// model/chaigoc.php
// Lớp CHAIGOC: quản lý chai gốc và tồn kho (ml còn lại).
//
// Quy tắc về tồn kho:
//  - suachaigoc() KHÔNG đổi số ml. Số ml chỉ đổi qua 3 đường:
//      + themchaigoc()  : chai mới, ml còn lại = dung tích chai
//      + nhapthem()     : nhập thêm chai cùng loại (cộng vào cả tổng nhập lẫn ml còn lại)
//      + dieuchinh()    : kiểm kê, đặt lại ml còn lại (hao hụt, đổ vỡ)
//    và việc bán/hoàn đơn nằm ở lớp DONHANG.
//  - Mọi thay đổi đều ghi vào bảng nhatkykho.
//  - dungtichchai là TỔNG ml đã nhập của chai này (nhập thêm thì tăng lên).

class CHAIGOC {
    public $id;
    public $tenchai;
    public $thuonghieu_id;
    public $nhomhuong_id;
    public $nongdo;
    public $gioitinh = 2;       // 0 nữ, 1 nam, 2 unisex
    public $huongdau;
    public $huonggiua;
    public $huongcuoi;
    public $mota;
    public $hinhanh;
    public $dungtichchai;
    public $dungtichconlai;
    public $giavon = 0;
    public $trangthai = 1;

    // ----- getter, setter -----
    public function getid() { return $this->id; }
    public function setid($v) { $this->id = $v; }
    public function gettenchai() { return $this->tenchai; }
    public function settenchai($v) { $this->tenchai = $v; }
    public function getthuonghieu_id() { return $this->thuonghieu_id; }
    public function setthuonghieu_id($v) { $this->thuonghieu_id = $v; }
    public function getnhomhuong_id() { return $this->nhomhuong_id; }
    public function setnhomhuong_id($v) { $this->nhomhuong_id = $v; }
    public function getnongdo() { return $this->nongdo; }
    public function setnongdo($v) { $this->nongdo = $v; }
    public function getgioitinh() { return $this->gioitinh; }
    public function setgioitinh($v) { $this->gioitinh = $v; }
    public function gethuongdau() { return $this->huongdau; }
    public function sethuongdau($v) { $this->huongdau = $v; }
    public function gethuonggiua() { return $this->huonggiua; }
    public function sethuonggiua($v) { $this->huonggiua = $v; }
    public function gethuongcuoi() { return $this->huongcuoi; }
    public function sethuongcuoi($v) { $this->huongcuoi = $v; }
    public function getmota() { return $this->mota; }
    public function setmota($v) { $this->mota = $v; }
    public function gethinhanh() { return $this->hinhanh; }
    public function sethinhanh($v) { $this->hinhanh = $v; }
    public function getdungtichchai() { return $this->dungtichchai; }
    public function setdungtichchai($v) { $this->dungtichchai = $v; }
    public function getdungtichconlai() { return $this->dungtichconlai; }
    public function setdungtichconlai($v) { $this->dungtichconlai = $v; }
    public function getgiavon() { return $this->giavon; }
    public function setgiavon($v) { $this->giavon = $v; }
    public function gettrangthai() { return $this->trangthai; }
    public function settrangthai($v) { $this->trangthai = $v; }

    // Câu SELECT chung: kèm tên thương hiệu, tên nhóm hương, giá thấp nhất và mẫu nhỏ nhất đang bán
    // (giathapnhat dùng cho dòng "Từ xxx đ" ở thẻ sản phẩm;
    //  chai còn bán được khi dungtichconlai >= dungtichnhonhat)
    private $sqlchon =
        "SELECT c.*, t.tenthuonghieu, n.tennhomhuong,
                (SELECT MIN(m.giaban)   FROM mauchiet m WHERE m.chaigoc_id = c.id AND m.trangthai = 1) AS giathapnhat,
                (SELECT MIN(m.dungtich) FROM mauchiet m WHERE m.chaigoc_id = c.id AND m.trangthai = 1) AS dungtichnhonhat
         FROM chaigoc c
         JOIN thuonghieu t ON t.id = c.thuonghieu_id
         LEFT JOIN nhomhuong n ON n.id = c.nhomhuong_id";

    private function baoloi($e) {
        $error_message = $e->getMessage();
        echo "<p>Lỗi truy vấn: $error_message</p>";
        exit();
    }

    // ===== ĐỌC DỮ LIỆU =====

    // $chiban = true: chỉ chai đang bán (trang khách). false: tất cả (trang quản trị)
    public function laychaigoc($chiban = true) {
        $dbcon = DATABASE::connect();
        try {
            $sql = $this->sqlchon;
            if ($chiban) {
                $sql .= " WHERE c.trangthai = 1";
            }
            $sql .= " ORDER BY c.id DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function laychaigoctheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare($this->sqlchon . " WHERE c.id = :id");
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return $cmd->fetch();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function laychaigoctheothuonghieu($thuonghieu_id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare($this->sqlchon . " WHERE c.trangthai = 1 AND c.thuonghieu_id = :id ORDER BY c.tenchai");
            $cmd->bindValue(":id", $thuonghieu_id);
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function laychaigoctheonhomhuong($nhomhuong_id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare($this->sqlchon . " WHERE c.trangthai = 1 AND c.nhomhuong_id = :id ORDER BY c.tenchai");
            $cmd->bindValue(":id", $nhomhuong_id);
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Tab "Nổi bật": xem nhiều nhất
    public function laychaigocnoibat($n = 4) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare($this->sqlchon . " WHERE c.trangthai = 1 ORDER BY c.luotxem DESC LIMIT :n");
            $cmd->bindValue(":n", (int)$n, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Tab "Bán chạy": mua nhiều nhất
    public function laychaigocbanchay($n = 4) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare($this->sqlchon . " WHERE c.trangthai = 1 ORDER BY c.luotmua DESC LIMIT :n");
            $cmd->bindValue(":n", (int)$n, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function timkiemnhanh($tukhoa, $limit = 6) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT c.id, c.tenchai, c.hinhanh, c.dungtichchai, c.giavon, t.tenthuonghieu, n.tennhomhuong
                    FROM chaigoc c
                    JOIN thuonghieu t ON t.id = c.thuonghieu_id
                    LEFT JOIN nhomhuong n ON n.id = c.nhomhuong_id
                    WHERE c.trangthai = 1 
                      AND (c.tenchai LIKE :tk1 OR t.tenthuonghieu LIKE :tk2)
                    ORDER BY CASE 
                        WHEN c.tenchai LIKE :tk_start THEN 1
                        WHEN t.tenthuonghieu LIKE :tk_start THEN 2
                        ELSE 3
                    END, c.luotxem DESC
                    LIMIT :lim";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tk1", "%" . $tukhoa . "%");
            $cmd->bindValue(":tk2", "%" . $tukhoa . "%");
            $cmd->bindValue(":tk_start", $tukhoa . "%");
            $cmd->bindValue(":lim", (int)$limit, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function timchaigoc($tukhoa = "", $thuonghieu_id = 0, $nhomhuong_id = 0, $gioitinh = -1, $khoanggia = "", $sapxep = "") {
        $dbcon = DATABASE::connect();
        try {
            $sql = $this->sqlchon . " WHERE c.trangthai = 1";
            $tham = [];
            if ($tukhoa !== "") {
                $sql .= " AND (c.tenchai LIKE :tk1 OR t.tenthuonghieu LIKE :tk2)";
                $tham[":tk1"] = "%" . $tukhoa . "%";
                $tham[":tk2"] = "%" . $tukhoa . "%";
            }
            if ($thuonghieu_id > 0) {
                $sql .= " AND c.thuonghieu_id = :th";
                $tham[":th"] = $thuonghieu_id;
            }
            if ($nhomhuong_id > 0) {
                $sql .= " AND c.nhomhuong_id = :nh";
                $tham[":nh"] = $nhomhuong_id;
            }
            if ($gioitinh >= 0) {
                $sql .= " AND (c.gioitinh = :gt OR c.gioitinh = 2)";
                $tham[":gt"] = $gioitinh;
            }
            if ($khoanggia === "duoi300") {
                $sql .= " AND (SELECT MIN(m.giaban) FROM mauchiet m WHERE m.chaigoc_id = c.id AND m.trangthai = 1) < 300000";
            } elseif ($khoanggia === "300-700") {
                $sql .= " AND (SELECT MIN(m.giaban) FROM mauchiet m WHERE m.chaigoc_id = c.id AND m.trangthai = 1) BETWEEN 300000 AND 700000";
            } elseif ($khoanggia === "700-1000") {
                $sql .= " AND (SELECT MIN(m.giaban) FROM mauchiet m WHERE m.chaigoc_id = c.id AND m.trangthai = 1) BETWEEN 700000 AND 1000000";
            } elseif ($khoanggia === "tren1000") {
                $sql .= " AND (SELECT MIN(m.giaban) FROM mauchiet m WHERE m.chaigoc_id = c.id AND m.trangthai = 1) > 1000000";
            }
            switch ($sapxep) {
                case "giatang":
                    $sql .= " ORDER BY (SELECT MIN(m.giaban) FROM mauchiet m WHERE m.chaigoc_id = c.id AND m.trangthai = 1) ASC, c.tenchai ASC";
                    break;
                case "giagiam":
                    $sql .= " ORDER BY (SELECT MIN(m.giaban) FROM mauchiet m WHERE m.chaigoc_id = c.id AND m.trangthai = 1) DESC, c.tenchai ASC";
                    break;
                case "banchay":
                    $sql .= " ORDER BY c.luotmua DESC, c.id DESC";
                    break;
                case "moinhat":
                    $sql .= " ORDER BY c.id DESC";
                    break;
                default:
                    $sql .= " ORDER BY c.tenchai ASC";
                    break;
            }
            $cmd = $dbcon->prepare($sql);
            $cmd->execute($tham);
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function tangluotxem($id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("UPDATE chaigoc SET luotxem = luotxem + 1 WHERE id = :id");
            $cmd->bindValue(":id", $id);
            $cmd->execute();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Lịch sử xuất nhập ml của một chai (trang quản trị)
    public function laynhatkykho($chaigoc_id, $gioihan = 50) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("SELECT * FROM nhatkykho WHERE chaigoc_id = :id ORDER BY id DESC LIMIT :n");
            $cmd->bindValue(":id", $chaigoc_id);
            $cmd->bindValue(":n", (int)$gioihan, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // ===== THÊM, SỬA, XÓA =====

    // Thêm chai mới. ml còn lại = dung tích chai. Trả về id chai mới.
    public function themchaigoc($c) {
        if ((float)$c->dungtichchai <= 0) {
            throw new Exception("Dung tích chai phải lớn hơn 0.");
        }
        $dbcon = DATABASE::connect();
        try {
            $dbcon->beginTransaction();
            $sql = "INSERT INTO chaigoc (tenchai, thuonghieu_id, nhomhuong_id, nongdo, gioitinh,
                                         huongdau, huonggiua, huongcuoi, mota, hinhanh,
                                         dungtichchai, dungtichconlai, giavon, trangthai)
                    VALUES (:tenchai, :thuonghieu, :nhomhuong, :nongdo, :gioitinh,
                            :huongdau, :huonggiua, :huongcuoi, :mota, :hinhanh,
                            :dungtichchai, :dungtichconlai, :giavon, :trangthai)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tenchai", $c->tenchai);
            $cmd->bindValue(":thuonghieu", $c->thuonghieu_id);
            $cmd->bindValue(":nhomhuong", $c->nhomhuong_id);
            $cmd->bindValue(":nongdo", $c->nongdo);
            $cmd->bindValue(":gioitinh", $c->gioitinh);
            $cmd->bindValue(":huongdau", $c->huongdau);
            $cmd->bindValue(":huonggiua", $c->huonggiua);
            $cmd->bindValue(":huongcuoi", $c->huongcuoi);
            $cmd->bindValue(":mota", $c->mota);
            $cmd->bindValue(":hinhanh", $c->hinhanh);
            $cmd->bindValue(":dungtichchai", $c->dungtichchai);
            $cmd->bindValue(":dungtichconlai", $c->dungtichchai);
            $cmd->bindValue(":giavon", $c->giavon);
            $cmd->bindValue(":trangthai", $c->trangthai);
            $cmd->execute();
            $id = $dbcon->lastInsertId();

            $this->ghinhatky($dbcon, $id, null, 1, $c->dungtichchai, $c->dungtichchai, "Nhập chai mới");
            $dbcon->commit();
            return $id;
        } catch (Exception $e) {
            if ($dbcon->inTransaction()) {
                $dbcon->rollBack();
            }
            throw $e;
        }
    }

    // Sửa thông tin mô tả. Không đụng đến số ml (xem ghi chú đầu file).
    public function suachaigoc($c) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE chaigoc
                    SET tenchai = :tenchai, thuonghieu_id = :thuonghieu, nhomhuong_id = :nhomhuong,
                        nongdo = :nongdo, gioitinh = :gioitinh,
                        huongdau = :huongdau, huonggiua = :huonggiua, huongcuoi = :huongcuoi,
                        mota = :mota, hinhanh = :hinhanh, giavon = :giavon, trangthai = :trangthai
                    WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tenchai", $c->tenchai);
            $cmd->bindValue(":thuonghieu", $c->thuonghieu_id);
            $cmd->bindValue(":nhomhuong", $c->nhomhuong_id);
            $cmd->bindValue(":nongdo", $c->nongdo);
            $cmd->bindValue(":gioitinh", $c->gioitinh);
            $cmd->bindValue(":huongdau", $c->huongdau);
            $cmd->bindValue(":huonggiua", $c->huonggiua);
            $cmd->bindValue(":huongcuoi", $c->huongcuoi);
            $cmd->bindValue(":mota", $c->mota);
            $cmd->bindValue(":hinhanh", $c->hinhanh);
            $cmd->bindValue(":giavon", $c->giavon);
            $cmd->bindValue(":trangthai", $c->trangthai);
            $cmd->bindValue(":id", $c->id);
            $cmd->execute();
            return $cmd->rowCount();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function doitrangthai($id, $trangthai) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("UPDATE chaigoc SET trangthai = :tt WHERE id = :id");
            $cmd->bindValue(":tt", $trangthai);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Xóa chai. Chai nào đã có trong đơn hàng (kể cả đơn đã hủy) thì KHÔNG xóa được vì phải giữ
    // lịch sử bán: hàm trả về false, khi đó dùng doitrangthai($id, 0) để ẩn chai.
    // Chai chưa bán lần nào thì xóa luôn mẫu chiết và nhật ký kho của nó, rồi trả về true.
    public function xoachaigoc($id) {
        $dbcon = DATABASE::connect();
        try {
            $dbcon->beginTransaction();
            $cmd = $dbcon->prepare(
                "SELECT COUNT(*) FROM donhangct ct
                 JOIN mauchiet m ON m.id = ct.mauchiet_id
                 WHERE m.chaigoc_id = :id"
            );
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            if ((int)$cmd->fetchColumn() > 0) {
                $dbcon->rollBack();
                return false;
            }
            $dscau = ["DELETE FROM nhatkykho WHERE chaigoc_id = :id",
                      "DELETE FROM mauchiet WHERE chaigoc_id = :id",
                      "DELETE FROM chaigoc WHERE id = :id"];
            foreach ($dscau as $sql) {
                $cmd = $dbcon->prepare($sql);
                $cmd->bindValue(":id", $id);
                $cmd->execute();
            }
            $dbcon->commit();
            return true;
        } catch (PDOException $e) {
            if ($dbcon->inTransaction()) {
                $dbcon->rollBack();
            }
            if ($e->getCode() == "23000") {   // vừa có đơn mới chen vào giữa chừng
                return false;
            }
            $this->baoloi($e);
        }
    }

    // ===== NHẬP KHO, KIỂM KÊ =====

    // Nhập thêm $ml ml (ví dụ nhập thêm 1 chai 100ml thì $ml = 100).
    public function nhapthem($chaigoc_id, $ml, $ghichu = "Nhập thêm chai") {
        $ml = (float)$ml;
        if ($ml <= 0) {
            throw new Exception("Số ml nhập phải lớn hơn 0.");
        }
        $dbcon = DATABASE::connect();
        try {
            $dbcon->beginTransaction();
            $cmd = $dbcon->prepare(
                "UPDATE chaigoc
                 SET dungtichchai = dungtichchai + :ml1, dungtichconlai = dungtichconlai + :ml2
                 WHERE id = :id"
            );
            $cmd->bindValue(":ml1", $ml);
            $cmd->bindValue(":ml2", $ml);
            $cmd->bindValue(":id", $chaigoc_id);
            $cmd->execute();
            if ($cmd->rowCount() === 0) {
                throw new Exception("Không tìm thấy chai gốc.");
            }
            $conlai = $this->layconlai($dbcon, $chaigoc_id);
            $this->ghinhatky($dbcon, $chaigoc_id, null, 1, $ml, $conlai, $ghichu);
            $dbcon->commit();
        } catch (Exception $e) {
            if ($dbcon->inTransaction()) {
                $dbcon->rollBack();
            }
            throw $e;
        }
    }

    // Kiểm kê: đặt lại số ml còn lại theo thực tế (hao hụt, đổ vỡ, đo lại).
    public function dieuchinh($chaigoc_id, $mlmoi, $ghichu = "Kiểm kê điều chỉnh") {
        $mlmoi = (float)$mlmoi;
        $dbcon = DATABASE::connect();
        try {
            $dbcon->beginTransaction();
            $cmd = $dbcon->prepare("SELECT dungtichchai, dungtichconlai FROM chaigoc WHERE id = :id FOR UPDATE");
            $cmd->bindValue(":id", $chaigoc_id);
            $cmd->execute();
            $c = $cmd->fetch();
            if (!$c) {
                throw new Exception("Không tìm thấy chai gốc.");
            }
            if ($mlmoi < 0 || $mlmoi > (float)$c["dungtichchai"]) {
                throw new Exception("Số ml phải từ 0 đến " . $c["dungtichchai"] . ".");
            }
            $chenhlech = $mlmoi - (float)$c["dungtichconlai"];
            if ($chenhlech != 0) {
                $cmd = $dbcon->prepare("UPDATE chaigoc SET dungtichconlai = :ml WHERE id = :id");
                $cmd->bindValue(":ml", $mlmoi);
                $cmd->bindValue(":id", $chaigoc_id);
                $cmd->execute();
                $this->ghinhatky($dbcon, $chaigoc_id, null, 4, $chenhlech, $mlmoi, $ghichu);
            }
            $dbcon->commit();
        } catch (Exception $e) {
            if ($dbcon->inTransaction()) {
                $dbcon->rollBack();
            }
            throw $e;
        }
    }

    // ===== HÀM PHỤ =====
    private function layconlai($dbcon, $chaigoc_id) {
        $cmd = $dbcon->prepare("SELECT dungtichconlai FROM chaigoc WHERE id = :id");
        $cmd->bindValue(":id", $chaigoc_id);
        $cmd->execute();
        return $cmd->fetchColumn();
    }

    private function ghinhatky($dbcon, $chaigoc_id, $donhang_id, $loai, $thaydoi, $conlaisau, $ghichu) {
        $cmd = $dbcon->prepare(
            "INSERT INTO nhatkykho (chaigoc_id, donhang_id, loai, thaydoi, conlaisau, ghichu)
             VALUES (:chai, :dh, :loai, :thaydoi, :conlai, :gc)"
        );
        $cmd->bindValue(":chai", $chaigoc_id);
        $cmd->bindValue(":dh", $donhang_id);
        $cmd->bindValue(":loai", $loai);
        $cmd->bindValue(":thaydoi", $thaydoi);
        $cmd->bindValue(":conlai", $conlaisau);
        $cmd->bindValue(":gc", $ghichu);
        $cmd->execute();
    }
}
?>