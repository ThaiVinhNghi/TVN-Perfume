<?php
class NGUOIDUNG
{
    private $id;
    private $email;
    private $matkhau;
    private $sodienthoai;
    private $hoten;
    private $loai;
    private $trangthai;
    private $hinhanh;

    public function getid() { return $this->id; }
    public function setid($value) { $this->id = $value; }
    public function getemail() { return $this->email; }
    public function setemail($value) { $this->email = $value; }
    public function getmatkhau() { return $this->matkhau; }
    public function setmatkhau($value) { $this->matkhau = $value; }
    public function getsodienthoai() { return $this->sodienthoai; }
    public function setsodienthoai($value) { $this->sodienthoai = $value; }
    public function gethoten() { return $this->hoten; }
    public function sethoten($value) { $this->hoten = $value; }
    public function getloai() { return $this->loai; }
    public function setloai($value) { $this->loai = $value; }
    public function gettrangthai() { return $this->trangthai; }
    public function settrangthai($value) { $this->trangthai = $value; }
    public function gethinhanh() { return $this->hinhanh; }
    public function sethinhanh($value) { $this->hinhanh = $value; }

    public function kiemtranguoidunghople($email, $matkhau)
    {
        $db = DATABASE::connect();
        try {
            $sql = "SELECT id, matkhau, trangthai FROM nguoidung WHERE email=:email AND trangthai=1";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":email", $email);
            $cmd->execute();
            $user = $cmd->fetch(PDO::FETCH_ASSOC);
            $cmd->closeCursor();

            if (!$user) {
                return false;
            }

            $hash = (string)$user["matkhau"];
            $hopLe = false;

            // 1. Kiểm tra mật khẩu chuẩn password_hash() (bcrypt/argon2)
            if (password_verify($matkhau, $hash)) {
                $hopLe = true;
                if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
                    $moi = password_hash($matkhau, PASSWORD_DEFAULT);
                    $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                    $up->execute([':mk' => $moi, ':id' => $user['id']]);
                }
            }
            // 2. Tương thích ngược: kiểm tra hash MD5 cũ (32 ký tự hex)
            elseif (strlen($hash) === 32 && hash_equals(strtolower($hash), md5($matkhau))) {
                $hopLe = true;
                // Tự động nâng cấp sang password_hash chuẩn
                $moi = password_hash($matkhau, PASSWORD_DEFAULT);
                $up = $db->prepare("UPDATE nguoidung SET matkhau = :mk WHERE id = :id");
                $up->execute([':mk' => $moi, ':id' => $user['id']]);
            }

            return $hopLe;
        } catch (PDOException $e) {
            error_log("Lỗi đăng nhập: " . $e->getMessage());
            return false;
        }
    }

    public function laythongtinnguoidung($email)
    {
        $db = DATABASE::connect();
        try {
            $sql = "SELECT * FROM nguoidung WHERE email=:email";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(":email", $email);
            $cmd->execute();
            $ketqua = $cmd->fetch();
            $cmd->closeCursor();
            return $ketqua;
        } catch (PDOException $e) {
            error_log("Lỗi truy vấn: " . $e->getMessage());
            return false;
        }
    }

    public function laydanhsachnguoidung()
    {
        $db = DATABASE::connect();
        try {
            $sql = "SELECT * FROM nguoidung ORDER BY id ASC";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            $ketqua = $cmd->fetchAll();
            return $ketqua;
        } catch (PDOException $e) {
            error_log("Lỗi truy vấn: " . $e->getMessage());
            return [];
        }
    }

    public function laydanhsachnhanvien()
    {
        $db = DATABASE::connect();
        try {
            $sql = "SELECT * FROM nguoidung WHERE loai IN (1, 2) ORDER BY loai ASC, id ASC";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function thongkenhanvien()
    {
        $db = DATABASE::connect();
        try {
            $sql = "SELECT 
                        COUNT(*) as tong,
                        SUM(CASE WHEN loai = 1 THEN 1 ELSE 0 END) as admin_count,
                        SUM(CASE WHEN loai = 2 THEN 1 ELSE 0 END) as nhanvien_count,
                        SUM(CASE WHEN trangthai = 1 THEN 1 ELSE 0 END) as hoatdong_count
                    FROM nguoidung 
                    WHERE loai IN (1, 2)";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ["tong" => 0, "admin_count" => 0, "nhanvien_count" => 0, "hoatdong_count" => 0];
        }
    }

    public function themnguoidung($email, $matkhau, $sodt, $hoten, $loai)
    {
        $db = DATABASE::connect();
        try {
            $sql = "INSERT INTO nguoidung(email,matkhau,sodienthoai,hoten,loai) VALUES(:email,:matkhau,:sodt,:hoten,:loai)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $email);
            $cmd->bindValue(':matkhau', password_hash($matkhau, PASSWORD_DEFAULT));
            $cmd->bindValue(':sodt', $sodt);
            $cmd->bindValue(':hoten', $hoten);
            $cmd->bindValue(':loai', (int)$loai);
            $cmd->execute();
            $id = $db->lastInsertId();
            return $id;
        } catch (PDOException $e) {
            error_log("Lỗi thêm người dùng: " . $e->getMessage());
            return false;
        }
    }
    public function kiemtratrung($email, $sodt)
    {
        $db = DATABASE::connect();
        try {
            $sql = "SELECT COUNT(*) FROM nguoidung WHERE email = :email OR sodienthoai = :sodt";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $email);
            $cmd->bindValue(':sodt', $sodt);
            $cmd->execute();
            return $cmd->fetchColumn() > 0; 
        } catch (PDOException $e) {
            error_log("Lỗi kiểm tra trùng: " . $e->getMessage());
            return false;
        }
    }

    public function capnhatnguoidung($id, $email, $sodt, $hoten, $hinhanh)
    {
        $db = DATABASE::connect();
        try {
            $sql = "UPDATE nguoidung set hoten=:hoten, email=:email, sodienthoai=:sodt, hinhanh=:hinhanh where id=:id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $cmd->bindValue(':email', $email);
            $cmd->bindValue(':sodt', $sodt);
            $cmd->bindValue(':hoten', $hoten);
            $cmd->bindValue(':hinhanh', $hinhanh);
            $ketqua = $cmd->execute();
            return $ketqua;
        } catch (PDOException $e) {
            error_log("Lỗi cập nhật người dùng: " . $e->getMessage());
            return false;
        }
    }

    public function doimatkhau($email, $matkhau)
    {
        $db = DATABASE::connect();
        try {
            $sql = "UPDATE nguoidung set matkhau=:matkhau where email=:email";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $email);
            $cmd->bindValue(':matkhau', password_hash($matkhau, PASSWORD_DEFAULT));
            $ketqua = $cmd->execute();
            return $ketqua;
        } catch (PDOException $e) {
            error_log("Lỗi đổi mật khẩu: " . $e->getMessage());
            return false;
        }
    }

    public function doiloainguoidung($email, $loai)
    {
        $db = DATABASE::connect();
        try {
            $sql = "UPDATE nguoidung set loai=:loai where email=:email";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':email', $email);
            $cmd->bindValue(':loai', $loai);
            $ketqua = $cmd->execute();
            return $ketqua;
        } catch (PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
    public function doitrangthai($id, $trangthai)
    {
        $db = DATABASE::connect();
        try {
            $sql = "UPDATE nguoidung set trangthai=:trangthai where id=:id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':id', $id);
            $cmd->bindValue(':trangthai', $trangthai);
            $ketqua = $cmd->execute();
            return $ketqua;
        } catch (PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
}
