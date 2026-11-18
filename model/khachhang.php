<?php
// model/khachhang.php
// Tìm hoặc tạo khách hàng (bảng nguoidung, loai = 3) và lưu địa chỉ giao hàng (bảng diachi).
// Dùng ở bước thanh toán khi khách chưa có tài khoản. Các hàm ném PDOException khi lỗi CSDL,
// bộ điều khiển sẽ bắt và báo lỗi thân thiện.

class KHACHHANG {

    // Trả về id người dùng theo email. Chưa có thì tạo mới (khách, mật khẩu ngẫu nhiên nên không
    // đăng nhập được, sau này nếu cần có chức năng đăng ký thì đặt mật khẩu lại).
    public function timhoacthem($hoten, $email, $sodienthoai) {
        $email = strtolower(trim($email));
        $dbcon = DATABASE::connect();

        $cmd = $dbcon->prepare("SELECT id FROM nguoidung WHERE email = :email");
        $cmd->bindValue(":email", $email);
        $cmd->execute();
        $id = $cmd->fetchColumn();
        if ($id !== false) {
            return (int)$id;
        }

        try {
            $cmd = $dbcon->prepare(
                "INSERT INTO nguoidung (email, sodienthoai, matkhau, hoten, loai, trangthai)
                 VALUES (:email, :sdt, :matkhau, :hoten, 3, 1)"
            );
            $cmd->bindValue(":email", $email);
            $cmd->bindValue(":sdt", $sodienthoai);
            $cmd->bindValue(":matkhau", password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT));
            $cmd->bindValue(":hoten", $hoten);
            $cmd->execute();
            return (int)$dbcon->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {   // vừa có người khác tạo cùng email, lấy lại
                $cmd = $dbcon->prepare("SELECT id FROM nguoidung WHERE email = :email");
                $cmd->bindValue(":email", $email);
                $cmd->execute();
                $id = $cmd->fetchColumn();
                if ($id !== false) {
                    return (int)$id;
                }
            }
            throw $e;
        }
    }

    public function luudiachi($nguoidung_id, $diachi, $toado = null) {
        $dbcon = DATABASE::connect();

        $cmd = $dbcon->prepare("SELECT id FROM diachi WHERE nguoidung_id = :nd AND diachi = :dc");
        $cmd->bindValue(":nd", $nguoidung_id);
        $cmd->bindValue(":dc", $diachi);
        $cmd->execute();
        $id = $cmd->fetchColumn();
        if ($id !== false) {
            if (!empty($toado)) {
                $cmdUp = $dbcon->prepare("UPDATE diachi SET toado = :td WHERE id = :id");
                $cmdUp->bindValue(":td", $toado);
                $cmdUp->bindValue(":id", (int)$id);
                $cmdUp->execute();
            }
            return (int)$id;
        }

        $cmd = $dbcon->prepare("SELECT COUNT(*) FROM diachi WHERE nguoidung_id = :nd");
        $cmd->bindValue(":nd", $nguoidung_id);
        $cmd->execute();
        $macdinh = ((int)$cmd->fetchColumn() == 0) ? 1 : 0;

        $cmd = $dbcon->prepare("INSERT INTO diachi (nguoidung_id, diachi, macdinh, toado) VALUES (:nd, :dc, :md, :td)");
        $cmd->bindValue(":nd", $nguoidung_id);
        $cmd->bindValue(":dc", $diachi);
        $cmd->bindValue(":md", $macdinh);
        $cmd->bindValue(":td", $toado);
        $cmd->execute();
        return (int)$dbcon->lastInsertId();
    }

    // Địa chỉ mặc định (hoặc gần nhất) của người dùng, để điền sẵn vào form. Không có thì trả về "".
    public function laydiachimacdinh($nguoidung_id) {
        $dbcon = DATABASE::connect();
        try {
            $cmd = $dbcon->prepare(
                "SELECT diachi FROM diachi WHERE nguoidung_id = :nd ORDER BY macdinh DESC, id DESC LIMIT 1"
            );
            $cmd->bindValue(":nd", $nguoidung_id);
            $cmd->execute();
            $dc = $cmd->fetchColumn();
            return $dc === false ? "" : $dc;
        } catch (PDOException $e) {
            return "";
        }
    }

    public function laydanhsachkhachhangadmin($tukhoa = "", $trang = 1, $moitrang = 15) {
        $dbcon = DATABASE::connect();
        $offset = ($trang - 1) * $moitrang;
        $sql = "SELECT nd.id, nd.email, nd.sodienthoai, nd.hoten, nd.trangthai, nd.hinhanh,
                       COUNT(dh.id) AS sodonhang,
                       COALESCE(SUM(CASE WHEN dh.trangthai = 4 THEN dh.tongtien ELSE 0 END), 0) AS tongchitieu,
                       MAX(dh.ngay) AS ngaydathangcuoi,
                       (SELECT diachi FROM diachi WHERE nguoidung_id = nd.id ORDER BY macdinh DESC, id DESC LIMIT 1) AS diachimacdinh
                FROM nguoidung nd
                LEFT JOIN donhang dh ON dh.nguoidung_id = nd.id
                WHERE nd.loai = 3";
        if ($tukhoa !== "") {
            $sql .= " AND (nd.hoten LIKE :kw OR nd.email LIKE :kw OR nd.sodienthoai LIKE :kw)";
        }
        $sql .= " GROUP BY nd.id ORDER BY nd.id DESC LIMIT :limit OFFSET :offset";
        $cmd = $dbcon->prepare($sql);
        if ($tukhoa !== "") {
            $cmd->bindValue(":kw", "%" . $tukhoa . "%");
        }
        $cmd->bindValue(":limit", (int)$moitrang, PDO::PARAM_INT);
        $cmd->bindValue(":offset", (int)$offset, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function demkhachhangadmin($tukhoa = "") {
        $dbcon = DATABASE::connect();
        $sql = "SELECT COUNT(*) FROM nguoidung WHERE loai = 3";
        if ($tukhoa !== "") {
            $sql .= " AND (hoten LIKE :kw OR email LIKE :kw OR sodienthoai LIKE :kw)";
        }
        $cmd = $dbcon->prepare($sql);
        if ($tukhoa !== "") {
            $cmd->bindValue(":kw", "%" . $tukhoa . "%");
        }
        $cmd->execute();
        return (int)$cmd->fetchColumn();
    }

    public function laythongtinkhachhangadmin($id) {
        $dbcon = DATABASE::connect();
        $sql = "SELECT nd.id, nd.email, nd.sodienthoai, nd.hoten, nd.trangthai, nd.hinhanh,
                       COUNT(dh.id) AS sodonhang,
                       COALESCE(SUM(CASE WHEN dh.trangthai = 4 THEN dh.tongtien ELSE 0 END), 0) AS tongchitieu,
                       MAX(dh.ngay) AS ngaydathangcuoi,
                       (SELECT diachi FROM diachi WHERE nguoidung_id = nd.id ORDER BY macdinh DESC, id DESC LIMIT 1) AS diachimacdinh
                FROM nguoidung nd
                LEFT JOIN donhang dh ON dh.nguoidung_id = nd.id
                WHERE nd.id = :id AND nd.loai = 3
                GROUP BY nd.id";
        $cmd = $dbcon->prepare($sql);
        $cmd->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $cmd->execute();
        $kh = $cmd->fetch(PDO::FETCH_ASSOC);
        return $kh ? $kh : null;
    }

    public function laydanhsachdiachi($nguoidung_id) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare("SELECT * FROM diachi WHERE nguoidung_id = :nd ORDER BY macdinh DESC, id DESC");
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function laylichsudonhang($nguoidung_id) {
        $dbcon = DATABASE::connect();
        $sql = "SELECT id, ngay, tongtien, trangthai, ghichu
                FROM donhang
                WHERE nguoidung_id = :nd
                ORDER BY id DESC";
        $cmd = $dbcon->prepare($sql);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function themkhachhangadmin($hoten, $email, $sodienthoai, $diachi = "", $matkhau = "") {
        $email = strtolower(trim($email));
        $dbcon = DATABASE::connect();
        $mk = $matkhau !== "" ? password_hash($matkhau, PASSWORD_DEFAULT) : password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        $cmd = $dbcon->prepare(
            "INSERT INTO nguoidung (email, sodienthoai, matkhau, hoten, loai, trangthai)
             VALUES (:email, :sdt, :matkhau, :hoten, 3, 1)"
        );
        $cmd->bindValue(":email", $email);
        $cmd->bindValue(":sdt", trim($sodienthoai));
        $cmd->bindValue(":matkhau", $mk);
        $cmd->bindValue(":hoten", trim($hoten));
        $cmd->execute();
        $newId = (int)$dbcon->lastInsertId();
        if ($diachi !== "") {
            $this->luudiachi($newId, trim($diachi));
        }
        return $newId;
    }

    public function suakhachhangadmin($id, $hoten, $email, $sodienthoai, $diachi = "", $trangthai = 1, $matkhau = "") {
        $dbcon = DATABASE::connect();
        $email = strtolower(trim($email));
        if ($matkhau !== "") {
            $cmd = $dbcon->prepare(
                "UPDATE nguoidung 
                 SET hoten = :hoten, email = :email, sodienthoai = :sdt, trangthai = :trangthai, matkhau = :matkhau
                 WHERE id = :id AND loai = 3"
            );
            $cmd->bindValue(":matkhau", password_hash($matkhau, PASSWORD_DEFAULT));
        } else {
            $cmd = $dbcon->prepare(
                "UPDATE nguoidung 
                 SET hoten = :hoten, email = :email, sodienthoai = :sdt, trangthai = :trangthai
                 WHERE id = :id AND loai = 3"
            );
        }
        $cmd->bindValue(":hoten", trim($hoten));
        $cmd->bindValue(":email", $email);
        $cmd->bindValue(":sdt", trim($sodienthoai));
        $cmd->bindValue(":trangthai", (int)$trangthai, PDO::PARAM_INT);
        $cmd->bindValue(":id", (int)$id, PDO::PARAM_INT);
        $cmd->execute();

        if ($diachi !== "") {
            $this->luudiachi((int)$id, trim($diachi));
        }
        return true;
    }

    public function doitrangthaikhachhang($id, $trangthai) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare("UPDATE nguoidung SET trangthai = :tt WHERE id = :id AND loai = 3");
        $cmd->bindValue(":tt", (int)$trangthai, PDO::PARAM_INT);
        $cmd->bindValue(":id", (int)$id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    public function kiemtratrungemail($email, $exclude_id = 0) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare("SELECT COUNT(*) FROM nguoidung WHERE email = :email AND id != :id");
        $cmd->bindValue(":email", strtolower(trim($email)));
        $cmd->bindValue(":id", (int)$exclude_id, PDO::PARAM_INT);
        $cmd->execute();
        return (int)$cmd->fetchColumn() > 0;
    }

    public function thongkepanel() {
        $dbcon = DATABASE::connect();
        $sql = "SELECT 
                    COUNT(DISTINCT nd.id) AS tongkhach,
                    COUNT(DISTINCT CASE WHEN nd.trangthai = 1 THEN nd.id END) AS khachdanghoatdong,
                    COUNT(DISTINCT CASE WHEN dh.id IS NOT NULL THEN nd.id END) AS khachdamua,
                    COALESCE(SUM(CASE WHEN dh.trangthai = 4 THEN dh.tongtien ELSE 0 END), 0) AS tongdoanhthu
                FROM nguoidung nd
                LEFT JOIN donhang dh ON dh.nguoidung_id = nd.id
                WHERE nd.loai = 3";
        $stmt = $dbcon->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
