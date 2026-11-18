<?php
// model/nhomhuong.php
// Lớp NHOMHUONG: nhóm hương (Citrus, Woody, Floral...) dùng cho menu, bộ lọc và ô chọn trong form.

class NHOMHUONG {
    public $id;
    public $tennhomhuong;

    // ----- getter, setter -----
    public function getid() { return $this->id; }
    public function setid($v) { $this->id = $v; }
    public function gettennhomhuong() { return $this->tennhomhuong; }
    public function settennhomhuong($v) { $this->tennhomhuong = $v; }

    private function baoloi($e) {
        $error_message = $e->getMessage();
        echo "<p>Lỗi truy vấn: $error_message</p>";
        exit();
    }

    public function laynhomhuong() {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("SELECT * FROM nhomhuong ORDER BY tennhomhuong");
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    public function laynhomhuongtheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("SELECT * FROM nhomhuong WHERE id = :id");
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return $cmd->fetch();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }

    // Trả về id mới, hoặc false nếu tên nhóm hương đã tồn tại
    public function themnhomhuong($n) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("INSERT INTO nhomhuong (tennhomhuong) VALUES (:ten)");
            $cmd->bindValue(":ten", $n->tennhomhuong);
            $cmd->execute();
            return $dbcon->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                return false;
            }
            $this->baoloi($e);
        }
    }

    // Trả về true, hoặc false nếu tên mới bị trùng
    public function suanhomhuong($n) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("UPDATE nhomhuong SET tennhomhuong = :ten WHERE id = :id");
            $cmd->bindValue(":ten", $n->tennhomhuong);
            $cmd->bindValue(":id", $n->id);
            $cmd->execute();
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                return false;
            }
            $this->baoloi($e);
        }
    }

    // Trả về true nếu xóa được, false nếu nhóm hương còn chai gốc
    public function xoanhomhuong($id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare("DELETE FROM nhomhuong WHERE id = :id");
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

    // Danh sách kèm số chai gốc thuộc từng nhóm (trang quản trị: nhóm còn chai thì không xóa được)
    public function laynhomhuongkemsochai() {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare(
                "SELECT n.id, n.tennhomhuong,
                        (SELECT COUNT(*) FROM chaigoc c WHERE c.nhomhuong_id = n.id) AS sochai
                 FROM nhomhuong n
                 ORDER BY n.tennhomhuong"
            );
            $cmd->execute();
            return $cmd->fetchAll();
        } catch (PDOException $e) {
            $this->baoloi($e);
        }
    }
}
?>
