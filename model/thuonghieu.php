<?php
// model/thuonghieu.php
// Lớp THUONGHIEU: danh sách thương hiệu nước hoa (dùng cho menu, bộ lọc và ô chọn trong form).

class THUONGHIEU {
    public $id;
    public $tenthuonghieu;
    public $quocgia;
    public $mota;
    public $hinhanh;

    // ----- getter, setter -----
    public function getid() { return $this->id; }
    public function setid($v) { $this->id = $v; }
    public function gettenthuonghieu() { return $this->tenthuonghieu; }
    public function settenthuonghieu($v) { $this->tenthuonghieu = $v; }
    public function getquocgia() { return $this->quocgia; }
    public function setquocgia($v) { $this->quocgia = $v; }
    public function getmota() { return $this->mota; }
    public function setmota($v) { $this->mota = $v; }
    public function gethinhanh() { return $this->hinhanh; }
    public function sethinhanh($v) { $this->hinhanh = $v; }

    private function baoloi($e) {
        $error_message = $e->getMessage();
        echo "<p>Lỗi truy vấn: $error_message</p>";
        exit();
    }

    // Tất cả thương hiệu, xếp theo tên
    public function laythuonghieu() {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("SELECT * FROM thuonghieu ORDER BY tenthuonghieu");
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function laythuonghieutheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("SELECT * FROM thuonghieu WHERE id = :id");
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return $cmd->fetch();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Trả về id mới, hoặc false nếu tên thương hiệu đã tồn tại
    public function themthuonghieu($t) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare(
                "INSERT INTO thuonghieu (tenthuonghieu, quocgia, mota, hinhanh)
                 VALUES (:ten, :quocgia, :mota, :hinhanh)"
            );
            $cmd->bindValue(":ten", $t->tenthuonghieu);
            $cmd->bindValue(":quocgia", $t->quocgia);
            $cmd->bindValue(":mota", $t->mota);
            $cmd->bindValue(":hinhanh", $t->hinhanh);
            $cmd->execute();
            return $dbcon->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {   // trùng tên
                return false;
            }
            $this->baoloi($e);
        }
    }

    // Trả về true, hoặc false nếu tên mới bị trùng với thương hiệu khác
    public function suathuonghieu($t) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare(
                "UPDATE thuonghieu
                 SET tenthuonghieu = :ten, quocgia = :quocgia, mota = :mota, hinhanh = :hinhanh
                 WHERE id = :id"
            );
            $cmd->bindValue(":ten", $t->tenthuonghieu);
            $cmd->bindValue(":quocgia", $t->quocgia);
            $cmd->bindValue(":mota", $t->mota);
            $cmd->bindValue(":hinhanh", $t->hinhanh);
            $cmd->bindValue(":id", $t->id);
            $cmd->execute();
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                return false;
            }
            $this->baoloi($e);
        }
    }

    // Trả về true nếu xóa được, false nếu thương hiệu còn chai gốc
    public function xoathuonghieu($id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("DELETE FROM thuonghieu WHERE id = :id");
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {   // còn chai thuộc thương hiệu này
                return false;
            }
            $this->baoloi($e);
        }
    }
}
?>