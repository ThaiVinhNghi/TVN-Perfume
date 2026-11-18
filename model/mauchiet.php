<?php
// model/mauchiet.php
// Lớp MAUCHIET: các mẫu chiết (2ml, 5ml, 10ml...) của một chai gốc.
// Mẫu chiết không có tồn kho riêng. "Còn bao nhiêu mẫu" luôn tính từ ml còn lại của chai gốc
// (cột soluongco trong view v_mauchiet_ton).

class MAUCHIET {
    public $id;
    public $chaigoc_id;
    public $dungtich;
    public $giaban;
    public $trangthai = 1;

    // ----- getter, setter -----
    public function getid() { return $this->id; }
    public function setid($v) { $this->id = $v; }
    public function getchaigoc_id() { return $this->chaigoc_id; }
    public function setchaigoc_id($v) { $this->chaigoc_id = $v; }
    public function getdungtich() { return $this->dungtich; }
    public function setdungtich($v) { $this->dungtich = $v; }
    public function getgiaban() { return $this->giaban; }
    public function setgiaban($v) { $this->giaban = $v; }
    public function gettrangthai() { return $this->trangthai; }
    public function settrangthai($v) { $this->trangthai = $v; }

    private function baoloi($e) {
        $error_message = $e->getMessage();
        echo "<p>Lỗi truy vấn: $error_message</p>";
        exit();
    }

    // ===== ĐỌC DỮ LIỆU =====

    // Các mẫu của một chai, nhỏ đến lớn. Mỗi dòng có thêm soluongco (số mẫu còn bán được).
    // $chiban = true: chỉ mẫu đang bán (trang khách). false: tất cả (trang quản trị).
    public function laymauchiettheochai($chaigoc_id, $chiban = true) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM v_mauchiet_ton WHERE chaigoc_id = :id";
            if ($chiban) {
                $sql .= " AND trangthai = 1";
            }
            $sql .= " ORDER BY dungtich";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $chaigoc_id);
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function laymauchiettheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("SELECT * FROM v_mauchiet_ton WHERE id = :id");
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return $cmd->fetch();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Kiểm tra nhanh khi thêm vào giỏ: mẫu này còn đủ $soluong mẫu không?
    // Chỉ để báo người dùng. Lúc đặt đơn, DONHANG::taodonhang() vẫn kiểm tra lại bằng UPDATE có điều kiện.
    public function kiemtraconhang($id, $soluong) {
        $m = $this->laymauchiettheoid($id);
        if (!$m || $m["trangthai"] != 1) {
            return false;
        }
        return (int)$m["soluongco"] >= (int)$soluong;
    }

    // ===== THÊM, SỬA, XÓA =====

    /**
     * Phương án 2: Giá mẫu chiết = (Giá gốc chai / Dung tích chai) * ml chiết + Giá vỏ chai tương ứng.
     * Làm tròn đến hàng nghìn đồng.
     */
    public static function tinhgiachiet($giaGocChai, $dungTichChai, $dungTichChiet, $giaVoChiet = 0) {
        if ((float)$dungTichChai <= 0) return 0;
        $gia1ml = (float)$giaGocChai / (float)$dungTichChai;
        $tongGia = ($gia1ml * (float)$dungTichChiet) + (float)$giaVoChiet;
        return (float)round($tongGia, -3);
    }

    /**
     * Tự động đồng bộ và tính giá các quy cách (2ml, 5ml, 10ml, 20ml & Nguyên chai) cho một chai gốc.
     */
    public function dongbomauchiet($chaigoc_id) {
        $chaigoc_id = (int)$chaigoc_id;
        if ($chaigoc_id <= 0) return false;
        
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("SELECT id, dungtichchai, giavon, trangthai FROM chaigoc WHERE id = :id");
            $cmd->bindValue(":id", $chaigoc_id);
            $cmd->execute();
            $chai = $cmd->fetch(PDO::FETCH_ASSOC);
            if (!$chai) return false;

            $dtChai = (float)$chai["dungtichchai"];
            $giaGoc = (float)$chai["giavon"];
            if ($dtChai <= 0) return false;

            require_once(__DIR__ . "/vochiet.php");
            $vc = new VOCHIET();
            $giaVo = $vc->laygiavonvochiet();
            if (!isset($giaVo["2"])) $giaVo["2"] = 3000;
            if (!isset($giaVo["5"])) $giaVo["5"] = 5000;
            if (!isset($giaVo["10"])) $giaVo["10"] = 7000;
            if (!isset($giaVo["20"])) $giaVo["20"] = 10000;

            $quyCach = [2.0, 5.0, 10.0, 20.0];
            if (!in_array($dtChai, $quyCach)) {
                $quyCach[] = $dtChai;
            }

            $checkCmd = $dbcon->prepare("SELECT id FROM mauchiet WHERE chaigoc_id = :chai AND dungtich = :dt");
            $updCmd   = $dbcon->prepare("UPDATE mauchiet SET giaban = :gia, trangthai = 1 WHERE id = :id");
            $insCmd   = $dbcon->prepare("INSERT INTO mauchiet (chaigoc_id, dungtich, giaban, trangthai) VALUES (:chai, :dt, :gia, 1)");

            foreach ($quyCach as $dt) {
                if ($dt > $dtChai) continue;

                if ($dt == $dtChai) {
                    $giaBan = $giaGoc;
                } else {
                    $vo = $giaVo[(string)(float)$dt] ?? 0;
                    $giaBan = self::tinhgiachiet($giaGoc, $dtChai, $dt, $vo);
                }

                $checkCmd->bindValue(":chai", $chaigoc_id);
                $checkCmd->bindValue(":dt", $dt);
                $checkCmd->execute();
                $existingId = $checkCmd->fetchColumn();

                if ($existingId) {
                    $updCmd->bindValue(":gia", $giaBan);
                    $updCmd->bindValue(":id", $existingId);
                    $updCmd->execute();
                } else {
                    $insCmd->bindValue(":chai", $chaigoc_id);
                    $insCmd->bindValue(":dt", $dt);
                    $insCmd->bindValue(":gia", $giaBan);
                    $insCmd->execute();
                }
            }
            return true;
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    /**
     * Tự động đồng bộ toàn bộ chai gốc trong hệ thống
     */
    public function dongbotatca() {
        $dbcon = DATABASE::connect();
        try {
            $stmt = $dbcon->query("SELECT id FROM chaigoc");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->dongbomauchiet($row["id"]);
            }
            return true;
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Trả về id mẫu mới, hoặc false nếu chai này đã có mẫu cùng dung tích.
    // Ném Exception nếu dung tích không hợp lệ.
    public function themmauchiet($m) {
        $this->kiemtradungtich($m->chaigoc_id, $m->dungtich, $m->giaban);
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare(
                "INSERT INTO mauchiet (chaigoc_id, dungtich, giaban, trangthai)
                 VALUES (:chai, :dungtich, :giaban, :trangthai)"
            );
            $cmd->bindValue(":chai", $m->chaigoc_id);
            $cmd->bindValue(":dungtich", $m->dungtich);
            $cmd->bindValue(":giaban", $m->giaban);
            $cmd->bindValue(":trangthai", $m->trangthai);
            $cmd->execute();
            return $dbcon->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {   // trùng (chaigoc_id, dungtich)
                return false;
            }
            $this->baoloi($e);
        }
    }

    // Sửa dung tích, giá, trạng thái. Trả về true, hoặc false nếu bị trùng dung tích.
    public function suamauchiet($m) {
        $this->kiemtradungtich($m->chaigoc_id, $m->dungtich, $m->giaban);
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare(
                "UPDATE mauchiet SET dungtich = :dungtich, giaban = :giaban, trangthai = :trangthai
                 WHERE id = :id"
            );
            $cmd->bindValue(":dungtich", $m->dungtich);
            $cmd->bindValue(":giaban", $m->giaban);
            $cmd->bindValue(":trangthai", $m->trangthai);
            $cmd->bindValue(":id", $m->id);
            $cmd->execute();
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                return false;
            }
            $this->baoloi($e);
        }
    }

    public function doitrangthai($id, $trangthai) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("UPDATE mauchiet SET trangthai = :tt WHERE id = :id");
            $cmd->bindValue(":tt", $trangthai);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Trả về true nếu xóa được, false nếu mẫu đã nằm trong đơn hàng (khi đó nên ẩn bằng doitrangthai).
    public function xoamauchiet($id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("DELETE FROM mauchiet WHERE id = :id");
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                return false;
            }
            $this->baoloi($e);
        }
    }

    // ===== HÀM PHỤ =====
    // Dung tích và giá phải dương, dung tích mẫu không được lớn hơn tổng ml của chai.
    private function kiemtradungtich($chaigoc_id, $dungtich, $giaban) {
        if ((float)$dungtich <= 0) {
            throw new Exception("Dung tích mẫu phải lớn hơn 0.");
        }
        if ((float)$giaban < 0) {
            throw new Exception("Giá bán không hợp lệ.");
        }
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("SELECT dungtichchai FROM chaigoc WHERE id = :id");
            $cmd->bindValue(":id", $chaigoc_id);
            $cmd->execute();
            $tong = $cmd->fetchColumn();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
        if ($tong === false) {
            throw new Exception("Không tìm thấy chai gốc.");
        }
        if ((float)$dungtich > (float)$tong) {
            throw new Exception("Dung tích mẫu lớn hơn dung tích chai ($tong ml).");
        }
    }
}
?>