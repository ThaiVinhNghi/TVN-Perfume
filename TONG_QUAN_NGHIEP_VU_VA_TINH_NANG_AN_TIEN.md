# 🌸 BÁO CÁO TOÀN DIỆN & KHUNG TRIỂN KHAI TÍNH NĂNG "ĂN TIỀN" (PHP & MYSQL)
## HỆ THỐNG SHOP NƯỚC HOA CAO CẤP & CHIẾT CHÍNH HÃNG (NICHE PERFUMERY & DECANT LAB)

---

## 📌 PHẦN I: TỔNG QUAN KIẾN TRÚC HỆ THỐNG & CÔNG NGHỆ ÁP DỤNG

- **Mô hình kiến trúc:** MVC (Model - View - Controller) thuần chuẩn PHP, hướng đối tượng (OOP).
- **Ngôn ngữ & Nền tảng:** **PHP 8.x** chạy trên nền tảng **XAMPP (Apache + MariaDB / MySQL)**.
- **Tầng dữ liệu (Database Layer):** Sử dụng **PHP Data Objects (PDO)** với cơ chế Prepared Statements chống tấn công SQL Injection tuyệt đối, hỗ trợ Transactions đảm bảo toàn vẹn nghiệp vụ kho và tài chính.
- **Giao diện (Frontend):** HTML5, CSS3, JavaScript (Fetch API, DOM Events), Bootstrap 5, FontAwesome / Bootstrap Icons.
- **Đặc thù nghiệp vụ cốt lõi của đồ án Shop Nước Hoa:**
  - Tồn kho được quản lý chính xác theo đơn vị **Mili-lít (ml)** tại bảng `chaigoc`.
  - Các mẫu chiết (2ml, 5ml, 10ml, Full chai) tại bảng `mauchiet` là các quy cách đóng gói.
  - Khi phát sinh đơn hàng, đổi trả hoặc hủy đơn, hệ thống sẽ tự động trừ hoặc hoàn lại số **ml thực tế** vào kho chai gốc.
- **Dịch vụ & Thư viện bên thứ ba tích hợp:**
  1. **PHPMailer / Gmail SMTP:** Tự động gửi email biên lai hóa đơn đặt hàng và email thông báo/cảnh báo đòi nợ trả góp theo cấp độ rủi ro.
  2. **Vietnam Administrative Divisions API (`provinces.open-api.vn`):** Tải dữ liệu 3 cấp Tỉnh/Thành phố $\rightarrow$ Quận/Huyện $\rightarrow$ Phường/Xã theo thời gian thực (Real-time Fetch).
  3. **VNPay Sandbox SDK:** Tích hợp cổng thanh toán trực tuyến bảo mật.
  4. **Password Hashing:** `password_hash()` và `password_verify()` chuẩn thuật toán Bcrypt.

---

## 💎 PHẦN II: BẢNG TỔNG HỢP CÁC TÍNH NĂNG "ĂN TIỀN" CỐT LÕI (MAPPING VÀO ĐỒ ÁN PHP)

| STT | Tên chức năng "Ăn tiền" | Giá trị cốt lõi / Điểm nhấn bảo vệ trước Hội đồng | File Model & Controller dự kiến |
| :--- | :--- | :--- | :--- |
| **1** | **Bán Trả góp Nước hoa Niche & Đòi nợ thông minh** | Dành cho chai Fullbox Niche đắt tiền (Roja, Creed, Clive Christian...). Khách trả trước 30%, chia kỳ 6/9/12 tháng + lãi 1%. Quét nợ quá hạn (>30 ngày), nợ xấu (>90 ngày hoặc $\ge 3$ lần nhắc). Chặn Blacklist vĩnh viễn ở khâu Checkout. | `model/tragop.php`, `admin/qltragop/index.php`, `public/checkout.php` |
| **2** | **Xử lý Đổi / Trả hàng khép kín (RMA & Hoàn ML Kho)** | Cân đối kho 2 chiều theo số **ml nước hoa** (`chaigoc.dungtichconlai`). Bù trừ chênh lệch giá (hoàn tiền thừa nếu đổi sang mẫu/chai rẻ hơn). Tự động hủy tem bảo hành cũ và cấp bảo hành mới. | `model/doitra.php`, `admin/qldoitra/index.php`, `public/order_history.php` |
| **3** | **Quản lý Bảo hành Điện tử & Cam kết Mùi hương (E-Warranty)** | Tự sinh mã bảo hành điện tử chính hãng (12 - 24 tháng) khi hoàn tất đơn. Tự động quét trạng thái theo ngày thực (Còn hạn, Sắp hết hạn, Hết hạn). Cho phép tra cứu online và in phiếu bảo hành A4 / Bill. | `model/baohanh.php`, `admin/qlbaohanh/index.php`, `public/order_tracking.php` |
| **4** | **Hệ thống Gửi Email Giao dịch Tự động (PHPMailer)** | Gửi email biên lai HTML sang trọng ngay khi đặt hàng thành công. Gửi email cảnh báo đòi nợ có mức độ cảnh báo đỏ tăng dần theo số lần nhắc. | `model/email.php`, `admin/qltragop/index.php`, `public/checkout.php` |
| **5** | **Smart Checkout: Open API Địa giới & Trí nhớ 3 địa chỉ cũ** | Tích hợp Open API 3 cấp Tỉnh $\rightarrow$ Huyện $\rightarrow$ Xã không cần reload trang. Truy vấn lịch sử lấy 3 địa chỉ cũ gần nhất giúp khách hàng bấm 1-click tự động điền đơn. | `model/diachi.php`, `public/checkout.php` |
| **6** | **Flash Sale Tự động & Fallback chống trống Web** | Tự động nhận diện mẫu nước hoa có giá sale. Nếu admin chưa kịp cấu hình giảm giá, hệ thống tự động fallback lấy top các mẫu chiết có giá tốt nhất còn hàng để không làm thủng giao diện. | `model/chaigoc.php`, `public/index.php` |
| **7** | **Audit Trail (Nhật ký Hệ thống) & Phân quyền Quản trị** | Ghi vết mọi hành vi trọng yếu: ai duyệt đơn, ai điều chỉnh ml kho, ai thu nợ, ai duyệt đổi trả. Cung cấp chức năng dọn dẹp log quá 30 ngày (chỉ dành riêng cho Root Admin). | `model/nhatky.php`, `admin/qlnhatky/index.php` |
| **8** | **Phím tắt Quản trị ngầm (`Ctrl + Shift + B`)** | Ẩn toàn bộ nút Admin ở trang chủ người dùng để tránh dò quét. Nhấn tổ hợp phím trên bàn phím để kích hoạt chuyển hướng nhanh vào cổng quản trị. | `public/inc/bottom.php` |
| **9** | **Công thức Doanh thu thuần (True Net Revenue)** | Loại bỏ hoàn toàn các đơn hàng bị hủy, hoàn trả và khấu trừ số tiền chênh lệch đã hoàn cho khách khi đổi sang chai rẻ hơn (`sotienhoanlai`). | `model/thongke.php`, `admin/thongke/index.php` |

---

## 🛠️ PHẦN III: THIẾT KẾ DATABASE & TRIỂN KHAI CODE PHP THEO PHONG CÁCH DỰ ÁN

---

### 🗄️ BƯỚC 0: SCRIPT TẠO CÁC BẢNG BỔ SUNG TRONG MYSQL (`nuochoa.sql`)

Chạy các câu lệnh SQL sau trong phpMyAdmin hoặc file cơ sở dữ liệu `nuochoa` để bổ sung các cấu trúc cần thiết:

```sql
-- 1. Bổ sung các cột mới vào bảng donhang
ALTER TABLE donhang 
ADD COLUMN hinhthucthanhtoan VARCHAR(50) NOT NULL DEFAULT 'COD' COMMENT 'COD, VNPAY, Trả góp',
ADD COLUMN sothangtragop INT NULL DEFAULT 0,
ADD COLUMN sotienhoanlai DECIMAL(12,0) NOT NULL DEFAULT 0 COMMENT 'Tiền shop hoàn lại cho khách khi đổi hàng rẻ hơn';

-- 2. Bảng Hợp đồng Trả góp nước hoa
CREATE TABLE IF NOT EXISTS tragop (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donhang_id INT NOT NULL,
    nguoidung_id INT NOT NULL,
    sotientratruoc DECIMAL(12,0) NOT NULL,
    sothang INT NOT NULL COMMENT '6, 9, 12 tháng',
    laisuat DECIMAL(4,2) NOT NULL DEFAULT 1.00 COMMENT '1% / tháng',
    tientramoithang DECIMAL(12,0) NOT NULL,
    trangthai ENUM('Đang trả', 'Quá hạn', 'Nợ xấu', 'Đã tất toán', 'Đã thu hồi nợ') NOT NULL DEFAULT 'Đang trả',
    sothangdatra INT NOT NULL DEFAULT 0,
    ngaythanhtoangannhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    solannhacnho INT NOT NULL DEFAULT 0,
    ngaytao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tragop_donhang FOREIGN KEY (donhang_id) REFERENCES donhang(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_tragop_nguoidung FOREIGN KEY (nguoidung_id) REFERENCES nguoidung(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng Lịch sử thu tiền từng kỳ của Trả góp
CREATE TABLE IF NOT EXISTS tragop_lichsu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tragop_id INT NOT NULL,
    ngaythu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    sotienthu DECIMAL(12,0) NOT NULL,
    kythanhtoan INT NOT NULL,
    ghichu VARCHAR(255) NULL,
    CONSTRAINT fk_lichsu_tragop FOREIGN KEY (tragop_id) REFERENCES tragop(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng Quản lý Đổi / Trả hàng (RMA)
CREATE TABLE IF NOT EXISTS doitra (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donhang_id INT NOT NULL,
    nguoidung_id INT NOT NULL,
    loaiyeucau ENUM('Trả hàng', 'Đổi hàng') NOT NULL,
    mauchietmoi_id INT NULL COMMENT 'Mẫu chiết muốn đổi sang',
    soluongmoi INT NULL DEFAULT 1,
    lydo TEXT NOT NULL,
    trangthai ENUM('Chờ xử lý', 'Đã duyệt', 'Từ chối') NOT NULL DEFAULT 'Chờ xử lý',
    sotienlech DECIMAL(12,0) NOT NULL DEFAULT 0 COMMENT 'Số tiền âm/dương chênh lệch',
    ngayyeucau DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngayxuly DATETIME NULL,
    CONSTRAINT fk_doitra_donhang FOREIGN KEY (donhang_id) REFERENCES donhang(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_doitra_nguoidung FOREIGN KEY (nguoidung_id) REFERENCES nguoidung(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng Quản lý Bảo hành Điện tử & Cam kết Mùi hương
CREATE TABLE IF NOT EXISTS baohanh (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mabaohanh VARCHAR(50) NOT NULL UNIQUE,
    donhang_id INT NOT NULL,
    nguoidung_id INT NOT NULL,
    chaigoc_id INT NOT NULL,
    mauchiet_id INT NULL,
    tenchai VARCHAR(255) NOT NULL,
    dungtich DECIMAL(5,1) NOT NULL,
    soluong INT NOT NULL DEFAULT 1,
    ngaybatdau DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngayketthuc DATETIME NOT NULL,
    thoihanbaohanh INT NOT NULL DEFAULT 12 COMMENT 'Số tháng bảo hành (12-24 tháng)',
    trangthai ENUM('Còn bảo hành', 'Sắp hết bảo hành', 'Hết bảo hành', 'Đã hủy') NOT NULL DEFAULT 'Còn bảo hành',
    ghichu TEXT NULL,
    CONSTRAINT fk_baohanh_donhang FOREIGN KEY (donhang_id) REFERENCES donhang(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_baohanh_nguoidung FOREIGN KEY (nguoidung_id) REFERENCES nguoidung(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng Nhật ký Hệ thống (Audit Log)
CREATE TABLE IF NOT EXISTS nhatkyhethong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoidung_id INT NULL,
    hoten VARCHAR(100) NOT NULL DEFAULT 'Hệ thống',
    hanhdong VARCHAR(150) NOT NULL,
    chitiet TEXT NULL,
    loailog ENUM('dang-nhap', 'don-hang', 'tra-gop', 'kho-ml', 'doi-tra', 'he-thong') NOT NULL DEFAULT 'he-thong',
    thoigian DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (nguoidung_id),
    INDEX (thoigian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### 🚀 HƯỚNG DẪN 1: HỆ THỐNG TRẢ GÓP NƯỚC HOA NICHE & ĐÒI NỢ THÔNG MINH

#### 1. Mục tiêu & Ý tưởng nghiệp vụ
- Chai nước hoa Niche chính hãng (Clive Christian, Creed, Roja Parfums, Xerjoff...) có giá bán từ 5.000.000đ đến 20.000.000đ/chai. Nhiều khách hàng trẻ muốn sở hữu nhưng không thể chi trả ngay 100%.
- Cho phép khách mua trả góp: **Trả trước 30%**, số tiền còn lại chia làm **6, 9 hoặc 12 tháng** với lãi suất ưu đãi **1%/tháng**.
- Khi Admin xác nhận đơn hàng trả góp $\rightarrow$ Tự động sinh hợp đồng trong bảng `tragop`.
- Cơ chế kiểm tra nợ quá hạn:
  - Nếu quá **30 ngày** kể từ lần đóng gần nhất: Chuyển sang **Quá hạn**.
  - Nếu quá **90 ngày** hoặc bị Admin bấm **Nhắc nhở từ 3 lần trở lên**: Chuyển ngay sang **Nợ xấu**.
- Khách hàng có hợp đồng ở trạng thái **Nợ xấu** hoặc **Đã thu hồi nợ** sẽ bị ghi vào **Blacklist**, vĩnh viễn không được chọn mua trả góp ở các đơn hàng sau.

#### 2. Xây dựng Class Model: `model/tragop.php`
Theo phong cách của dự án: sử dụng `DATABASE::connect()`, PDO Prepared Statements và quản lý Transaction.

```php
<?php
// model/tragop.php
require_once "database.php";

class TRAGOP {
    
    /**
     * Kiểm tra khách hàng có nằm trong Blacklist (Nợ xấu / Đã thu hồi nợ) hay không
     */
    public function kiemtraBlacklist($nguoidung_id) {
        $db = DATABASE::connect();
        $sql = "SELECT COUNT(*) FROM tragop 
                WHERE nguoidung_id = :nd AND trangthai IN ('Nợ xấu', 'Đã thu hồi nợ')";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        return ($cmd->fetchColumn() > 0);
    }

    /**
     * Tạo hồ sơ hợp đồng trả góp khi Admin duyệt đơn
     */
    public function taoHoSoTraGop($donhang_id, $nguoidung_id, $tongtien, $sothang = 6) {
        $db = DATABASE::connect();
        
        // Kiểm tra xem đã tạo hồ sơ cho đơn này chưa
        $cmdCheck = $db->prepare("SELECT id FROM tragop WHERE donhang_id = :dh");
        $cmdCheck->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmdCheck->execute();
        if ($cmdCheck->fetch()) {
            return false; // Đã tồn tại
        }

        $sothang = in_array((int)$sothang, [6, 9, 12]) ? (int)$sothang : 6;
        $laisuat = 1.0; // 1% mỗi tháng
        $tratruoc = round($tongtien * 0.3); // Trả trước 30%
        $conlai = $tongtien - $tratruoc;
        
        // Công thức tính số tiền trả mỗi tháng = (Gốc còn lại / số tháng) + (Gốc còn lại * Lãi suất%)
        $tienMoiThang = round(($conlai / $sothang) + ($conlai * ($laisuat / 100)));

        $sql = "INSERT INTO tragop (donhang_id, nguoidung_id, sotientratruoc, sothang, laisuat, tientramoithang, trangthai, sothangdatra, ngaythanhtoangannhat)
                VALUES (:dh, :nd, :tratruoc, :sothang, :laisuat, :tienmoithang, 'Đang trả', 0, NOW())";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->bindValue(":tratruoc", $tratruoc);
        $cmd->bindValue(":sothang", $sothang, PDO::PARAM_INT);
        $cmd->bindValue(":laisuat", $laisuat);
        $cmd->bindValue(":tienmoithang", $tienMoiThang);
        return $cmd->execute();
    }

    /**
     * Quét và tự động cập nhật trạng thái nợ của toàn bộ hợp đồng theo thời gian thực
     */
    public function quetTrangThaiNo() {
        $db = DATABASE::connect();
        $sql = "SELECT id, trangthai, ngaythanhtoangannhat, solannhacnho, 
                       DATEDIFF(NOW(), ngaythanhtoangannhat) AS songayquahan
                FROM tragop 
                WHERE trangthai NOT IN ('Đã tất toán', 'Đã thu hồi nợ')";
        $cmd = $db->prepare($sql);
        $cmd->execute();
        $ds = $cmd->fetchAll(PDO::FETCH_ASSOC);

        $sqlUpdate = "UPDATE tragop SET trangthai = :tt WHERE id = :id";
        $cmdUp = $db->prepare($sqlUpdate);

        foreach ($ds as $item) {
            $songay = (int)$item['songayquahan'];
            $solan = (int)$item['solannhacnho'];
            $trangthaimoi = 'Đang trả';

            if ($songay > 90 || $solan >= 3) {
                $trangthaimoi = 'Nợ xấu';
            } elseif ($songay > 30) {
                $trangthaimoi = 'Quá hạn';
            }

            if ($trangthaimoi !== $item['trangthai']) {
                $cmdUp->bindValue(":tt", $trangthaimoi);
                $cmdUp->bindValue(":id", $item['id'], PDO::PARAM_INT);
                $cmdUp->execute();
            }
        }
    }

    /**
     * Lấy danh sách hợp đồng trả góp kèm thông tin khách hàng và đơn hàng
     */
    public function layDanhSachTraGop() {
        $this->quetTrangThaiNo(); // Tự động quét cập nhật trước khi lấy dữ liệu
        $db = DATABASE::connect();
        $sql = "SELECT tg.*, nd.hoten, nd.email, nd.sodienthoai, dh.tongtien AS tongtiendon
                FROM tragop tg
                JOIN nguoidung nd ON tg.nguoidung_id = nd.id
                JOIN donhang dh ON tg.donhang_id = dh.id
                ORDER BY tg.id DESC";
        $cmd = $db->prepare($sql);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ghi nhận thu tiền trả góp một kỳ
     */
    public function thuTienKy($tragop_id, $ghichu = "Đóng tiền kỳ định kỳ") {
        $db = DATABASE::connect();
        try {
            $db->beginTransaction();

            $cmd = $db->prepare("SELECT * FROM tragop WHERE id = :id FOR UPDATE");
            $cmd->bindValue(":id", (int)$tragop_id, PDO::PARAM_INT);
            $cmd->execute();
            $tg = $cmd->fetch(PDO::FETCH_ASSOC);

            if (!$tg) throw new Exception("Hồ sơ trả góp không tồn tại.");
            if (in_array($tg['trangthai'], ['Đã tất toán', 'Đã thu hồi nợ'])) {
                throw new Exception("Hợp đồng này đã kết thúc.");
            }

            $kyMoi = $tg['sothangdatra'] + 1;
            $trangThaiMoi = ($kyMoi >= $tg['sothang']) ? 'Đã tất toán' : 'Đang trả';

            // Cập nhật hợp đồng trả góp
            $cmdUp = $db->prepare(
                "UPDATE tragop 
                 SET sothangdatra = :ky, 
                     ngaythanhtoangannhat = NOW(), 
                     solannhacnho = 0, 
                     trangthai = :tt 
                 WHERE id = :id"
            );
            $cmdUp->bindValue(":ky", $kyMoi, PDO::PARAM_INT);
            $cmdUp->bindValue(":tt", $trangThaiMoi);
            $cmdUp->bindValue(":id", (int)$tragop_id, PDO::PARAM_INT);
            $cmdUp->execute();

            // Ghi vào bảng lịch sử thu tiền
            $cmdLS = $db->prepare(
                "INSERT INTO tragop_lichsu (tragop_id, ngaythu, sotienthu, kythanhtoan, ghichu)
                 VALUES (:tg, NOW(), :tien, :ky, :gc)"
            );
            $cmdLS->bindValue(":tg", (int)$tragop_id, PDO::PARAM_INT);
            $cmdLS->bindValue(":tien", $tg['tientramoithang']);
            $cmdLS->bindValue(":ky", $kyMoi, PDO::PARAM_INT);
            $cmdLS->bindValue(":gc", $ghichu);
            $cmdLS->execute();

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Nhắc nhở nợ (Tăng số lần nhắc, nếu >= 3 chuyển Nợ Xấu)
     */
    public function tangNhacNho($tragop_id) {
        $db = DATABASE::connect();
        $cmd = $db->prepare(
            "UPDATE tragop 
             SET solannhacnho = solannhacnho + 1,
                 trangthai = CASE WHEN solannhacnho + 1 >= 3 THEN 'Nợ xấu' ELSE trangthai END
             WHERE id = :id"
        );
        $cmd->bindValue(":id", (int)$tragop_id, PDO::PARAM_INT);
        return $cmd->execute();
    }
}
?>
```

#### 3. Chặn Blacklist tại `public/checkout.php`
Tại bước khách hàng nhấn đặt đơn hàng trả góp:
```php
// public/checkout.php
require_once "../model/tragop.php";
$tgModel = new TRAGOP();

$phuongthuctt = $_POST["phuongthuc_tt"] ?? "COD";
if ($phuongthuctt === "tragop") {
    $nguoidung_id = $_SESSION["nguoidung"]["id"] ?? 0;
    
    // Kiểm tra xem khách có nằm trong Blacklist hay không
    if ($tgModel->kiemtraBlacklist($nguoidung_id)) {
        echo "<script>
            alert('TỪ CHỐI: Tài khoản của quý khách nằm trong Danh Sách Đen (Blacklist) do có tiền sử nợ xấu. Vui lòng thanh toán trực tiếp 100%!');
            window.history.back();
        </script>";
        exit();
    }
}
```

---

### 🔄 HƯỚNG DẪN 2: QUY TRÌNH ĐỔI / TRẢ HÀNG KHÉP KÍN (RMA & HOÀN ML NƯỚC HOA)

#### 1. Mục tiêu & Ý tưởng nghiệp vụ
- Khách hàng mua nước hoa có thể yêu cầu **Đổi hàng** (đổi sang mùi hương khác do không hợp nốt hương) hoặc **Trả hàng** (hoàn tiền do lỗi sản phẩm/vỡ chai khi vận chuyển).
- Khác biệt độc nhất của đồ án Shop Nước Hoa so với web bán tivi thông thường:
  - Tồn kho tính bằng **ml còn lại trong chai gốc**.
  - Khi hoàn trả một mẫu chiết 10ml $\rightarrow$ Phải **cộng trả lại 10ml** vào chai gốc tương ứng.
  - Khi đổi sang mẫu chiết của chai khác 10ml $\rightarrow$ Phải **hoàn 10ml chai cũ** và **trừ 10ml ở chai mới**.
  - **Bù trừ chênh lệch giá:** Nếu đổi sang mẫu rẻ hơn, hệ thống ghi nhận `sotienhoanlai` để thu ngân hoàn lại tiền cho khách. Nếu đắt hơn, khách bù tiền khi nhận hàng.
  - Hủy tem bảo hành mùi hương của chai cũ và phát hành tem bảo hành điện tử mới.

#### 2. Xây dựng Class Model: `model/doitra.php`

```php
<?php
// model/doitra.php
require_once "database.php";
require_once "baohanh.php";

class DOITRA {

    /**
     * Khách hàng gửi yêu cầu đổi/trả hàng từ trang lịch sử đơn hàng
     */
    public function guiYeuCau($donhang_id, $nguoidung_id, $loaiyeucau, $lydo, $mauchietmoi_id = null, $soluongmoi = 1) {
        $db = DATABASE::connect();
        $sql = "INSERT INTO doitra (donhang_id, nguoidung_id, loaiyeucau, mauchietmoi_id, soluongmoi, lydo, trangthai)
                VALUES (:dh, :nd, :loai, :mcmoi, :slmoi, :lydo, 'Chờ xử lý')";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->bindValue(":loai", $loaiyeucau);
        $cmd->bindValue(":mcmoi", $mauchietmoi_id ? (int)$mauchietmoi_id : null, PDO::PARAM_INT);
        $cmd->bindValue(":slmoi", (int)$soluongmoi, PDO::PARAM_INT);
        $cmd->bindValue(":lydo", $lydo);
        return $cmd->execute();
    }

    /**
     * Admin duyệt yêu cầu Đổi / Trả hàng: Tự động cân đối kho ML và tiền thừa
     */
    public function duyetDoiTra($doitra_id) {
        $db = DATABASE::connect();
        try {
            $db->beginTransaction();

            // 1. Lấy thông tin yêu cầu đổi trả
            $cmd = $db->prepare("SELECT * FROM doitra WHERE id = :id FOR UPDATE");
            $cmd->bindValue(":id", (int)$doitra_id, PDO::PARAM_INT);
            $cmd->execute();
            $dt = $cmd->fetch(PDO::FETCH_ASSOC);

            if (!$dt || $dt['trangthai'] !== 'Chờ xử lý') {
                throw new Exception("Yêu cầu không hợp lệ hoặc đã được xử lý trước đó.");
            }

            $donhang_id = (int)$dt['donhang_id'];

            // Lấy chi tiết các mẫu chiết của đơn hàng cũ
            $cmdCT = $db->prepare(
                "SELECT ct.*, m.chaigoc_id, m.dungtich, c.dungtichconlai 
                 FROM donhangct ct
                 JOIN mauchiet m ON ct.mauchiet_id = m.id
                 JOIN chaigoc c ON m.chaigoc_id = c.id
                 WHERE ct.donhang_id = :dh"
            );
            $cmdCT->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
            $cmdCT->execute();
            $dsCu = $cmdCT->fetchAll(PDO::FETCH_ASSOC);

            // ==========================================
            // TRƯỜNG HỢP 1: TRẢ HÀNG (Hoàn tiền & Hoàn ml)
            // ==========================================
            if ($dt['loaiyeucau'] === 'Trả hàng') {
                // Hoàn lại ml vào chai gốc cũ
                $cmdHoanML = $db->prepare(
                    "UPDATE chaigoc SET dungtichconlai = dungtichconlai + :ml WHERE id = :id"
                );
                foreach ($dsCu as $item) {
                    $mlHoan = (float)$item['dungtich'] * (int)$item['soluong'];
                    $cmdHoanML->bindValue(":ml", $mlHoan);
                    $cmdHoanML->bindValue(":id", (int)$item['chaigoc_id'], PDO::PARAM_INT);
                    $cmdHoanML->execute();
                }

                // Cập nhật trạng thái đơn hàng thành 0 (Đã hủy / Hoàn trả)
                $cmdDH = $db->prepare("UPDATE donhang SET trangthai = 0 WHERE id = :dh");
                $cmdDH->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                $cmdDH->execute();

                // Hủy phiếu bảo hành liên quan
                $cmdHuyBH = $db->prepare(
                    "UPDATE baohanh SET trangthai = 'Đã hủy', ghichu = 'Hủy do khách hoàn trả đơn hàng' 
                     WHERE donhang_id = :dh"
                );
                $cmdHuyBH->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                $cmdHuyBH->execute();

            // ==========================================
            // TRƯỜNG HỢP 2: ĐỔI HÀNG (Cân đối ML 2 chiều)
            // ==========================================
            } else if ($dt['loaiyeucau'] === 'Đổi hàng') {
                // 1. Hoàn lại ml cho chai gốc của mẫu cũ
                $cmdHoanML = $db->prepare(
                    "UPDATE chaigoc SET dungtichconlai = dungtichconlai + :ml WHERE id = :id"
                );
                foreach ($dsCu as $item) {
                    $mlHoan = (float)$item['dungtich'] * (int)$item['soluong'];
                    $cmdHoanML->bindValue(":ml", $mlHoan);
                    $cmdHoanML->bindValue(":id", (int)$item['chaigoc_id'], PDO::PARAM_INT);
                    $cmdHoanML->execute();
                }

                // 2. Lấy thông tin mẫu chiết mới khách muốn đổi sang
                $cmdMoi = $db->prepare(
                    "SELECT m.id, m.chaigoc_id, m.dungtich, m.giaban, c.tenchai, c.dungtichconlai
                     FROM mauchiet m
                     JOIN chaigoc c ON m.chaigoc_id = c.id
                     WHERE m.id = :mc"
                );
                $cmdMoi->bindValue(":mc", (int)$dt['mauchietmoi_id'], PDO::PARAM_INT);
                $cmdMoi->execute();
                $spMoi = $cmdMoi->fetch(PDO::FETCH_ASSOC);

                if (!$spMoi) throw new Exception("Sản phẩm mới muốn đổi không tồn tại.");

                $slMoi = (int)$dt['soluongmoi'];
                $mlTruMoi = (float)$spMoi['dungtich'] * $slMoi;

                // Kiểm tra xem chai gốc mới còn đủ ml không
                if ($spMoi['dungtichconlai'] < $mlTruMoi) {
                    throw new Exception("Chai nước hoa mới không đủ ml tồn kho để chiết đổi.");
                }

                // Trừ ml của chai gốc mới
                $cmdTruMoi = $db->prepare(
                    "UPDATE chaigoc SET dungtichconlai = dungtichconlai - :ml WHERE id = :id"
                );
                $cmdTruMoi->bindValue(":ml", $mlTruMoi);
                $cmdTruMoi->bindValue(":id", (int)$spMoi['chaigoc_id'], PDO::PARAM_INT);
                $cmdTruMoi->execute();

                // 3. Tính chênh lệch giá tiền
                $cmdTongCu = $db->prepare("SELECT tongtien FROM donhang WHERE id = :dh");
                $cmdTongCu->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                $cmdTongCu->execute();
                $tongTienCu = (float)$cmdTongCu->fetchColumn();

                $tongTienMoi = (float)$spMoi['giaban'] * $slMoi;
                $chenhLech = $tongTienCu - $tongTienMoi;
                $tienHoanLai = ($chenhLech > 0) ? $chenhLech : 0; // Shop hoàn lại tiền thừa

                // Cập nhật đơn hàng
                $cmdUpDH = $db->prepare(
                    "UPDATE donhang 
                     SET tongtien = :tongmoi, sotienhoanlai = :hoanlai, ghichu = CONCAT(IFNULL(ghichu,''), ' | Đã đổi sang ', :tenmoi)
                     WHERE id = :dh"
                );
                $cmdUpDH->bindValue(":tongmoi", $tongTienMoi);
                $cmdUpDH->bindValue(":hoanlai", $tienHoanLai);
                $cmdUpDH->bindValue(":tenmoi", $spMoi['tenchai'] . " (" . $spMoi['dungtich'] . "ml)");
                $cmdUpDH->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                $cmdUpDH->execute();

                // 4. Hủy bảo hành cũ & Cấp bảo hành điện tử mới
                $bhModel = new BAOHANH();
                $bhModel->huyBaoHanhTheoDon($donhang_id, "Hủy do đổi sang sản phẩm khác");
                $bhModel->capBaoHanh(
                    $donhang_id, 
                    (int)$dt['nguoidung_id'], 
                    (int)$spMoi['chaigoc_id'], 
                    (int)$spMoi['id'], 
                    $spMoi['tenchai'], 
                    (float)$spMoi['dungtich'], 
                    $slMoi, 
                    12 // Bảo hành 12 tháng
                );
            }

            // Đánh dấu yêu cầu đã duyệt
            $cmdFinish = $db->prepare(
                "UPDATE doitra SET trangthai = 'Đã duyệt', ngayxuly = NOW() WHERE id = :id"
            );
            $cmdFinish->bindValue(":id", (int)$doitra_id, PDO::PARAM_INT);
            $cmdFinish->execute();

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }
}
?>
```

---

### 🛡️ HƯỚNG DẪN 3: HỆ THỐNG BẢO HÀNH ĐIỆN TỬ & CAM KẾT MÙI HƯƠNG (E-WARRANTY)

#### 1. Mục tiêu & Ý tưởng nghiệp vụ
- Khách mua nước hoa Niche hoặc mẫu chiết thường lo sợ hàng giả, bay mùi hoặc hỏng vòi xịt.
- Hệ thống phát hành **Phiếu Bảo Hành Điện Tử (E-Warranty)** với mã định danh duy nhất (VD: `BH-20261104-XXXX`).
- Thời hạn bảo hành: **12 tháng** cho mẫu chiết, **24 tháng** cho chai Fullbox nguyên seal.
- Tự động quét trạng thái theo ngày thực tế: *Còn bảo hành*, *Sắp hết hạn* (còn dưới 30 ngày), *Hết bảo hành*.
- Cung cấp giao diện in phiếu bảo hành A4 / Tem bảo hành dán chai.

#### 2. Xây dựng Class Model: `model/baohanh.php`

```php
<?php
// model/baohanh.php
require_once "database.php";

class BAOHANH {

    /**
     * Cấp mới phiếu bảo hành điện tử
     */
    public function capBaoHanh($donhang_id, $nguoidung_id, $chaigoc_id, $mauchiet_id, $tenchai, $dungtich, $soluong, $sothang = 12) {
        $db = DATABASE::connect();
        $maBaoHanh = "BH-" . date("Ymd") . "-" . strtoupper(substr(uniqid(), -5));

        $sql = "INSERT INTO baohanh (mabaohanh, donhang_id, nguoidung_id, chaigoc_id, mauchiet_id, tenchai, dungtich, soluong, ngaybatdau, ngayketthuc, thoihanbaohanh, trangthai)
                VALUES (:ma, :dh, :nd, :cg, :mc, :ten, :dt, :sl, NOW(), DATE_ADD(NOW(), INTERVAL :th MONTH), :th, 'Còn bảo hành')";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":ma", $maBaoHanh);
        $cmd->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->bindValue(":cg", (int)$chaigoc_id, PDO::PARAM_INT);
        $cmd->bindValue(":mc", (int)$mauchiet_id, PDO::PARAM_INT);
        $cmd->bindValue(":ten", $tenchai);
        $cmd->bindValue(":dt", (float)$dungtich);
        $cmd->bindValue(":sl", (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(":th", (int)$sothang, PDO::PARAM_INT);
        return $cmd->execute();
    }

    /**
     * Quét và tự động đồng bộ trạng thái bảo hành
     */
    public function quetTrangThaiBaoHanh() {
        $db = DATABASE::connect();
        // Quét cập nhật Hết bảo hành
        $db->query("UPDATE baohanh 
                    SET trangthai = 'Hết bảo hành' 
                    WHERE ngayketthuc <= NOW() AND trangthai != 'Đã hủy'");

        // Quét cập nhật Sắp hết bảo hành (dưới 30 ngày)
        $db->query("UPDATE baohanh 
                    SET trangthai = 'Sắp hết bảo hành' 
                    WHERE ngayketthuc > NOW() 
                      AND ngayketthuc <= DATE_ADD(NOW(), INTERVAL 30 DAY) 
                      AND trangthai = 'Còn bảo hành'");
    }

    /**
     * Lấy danh sách bảo hành (kèm khách hàng và đơn hàng)
     */
    public function layDanhSachBaoHanh() {
        $this->quetTrangThaiBaoHanh();
        $db = DATABASE::connect();
        $sql = "SELECT bh.*, nd.hoten, nd.sodienthoai, nd.email 
                FROM baohanh bh
                JOIN nguoidung nd ON bh.nguoidung_id = nd.id
                ORDER BY bh.id DESC";
        $cmd = $db->prepare($sql);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hủy bảo hành theo đơn hàng (khi đổi trả)
     */
    public function huyBaoHanhTheoDon($donhang_id, $lydo = "Hủy do đổi trả") {
        $db = DATABASE::connect();
        $cmd = $db->prepare("UPDATE baohanh SET trangthai = 'Đã hủy', ghichu = :gc WHERE donhang_id = :dh");
        $cmd->bindValue(":gc", $lydo);
        $cmd->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        return $cmd->execute();
    }

    /**
     * Tra cứu bảo hành công khai bằng Mã bảo hành hoặc Số điện thoại
     */
    public function traCuu($tukhoa) {
        $db = DATABASE::connect();
        $sql = "SELECT bh.*, nd.hoten, nd.sodienthoai 
                FROM baohanh bh
                JOIN nguoidung nd ON bh.nguoidung_id = nd.id
                WHERE bh.mabaohanh = :tk OR nd.sodienthoai = :tk
                ORDER BY bh.id DESC";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":tk", trim($tukhoa));
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
```

---

### 📧 HƯỚNG DẪN 4: HỆ THỐNG GỬI EMAIL TỰ ĐỘNG (PHPMAILER & TRANSACTIONAL EMAIL)

#### 1. Mục tiêu & Ý tưởng
- Sử dụng **PHPMailer** thông qua giao thức SMTP bảo mật với tài khoản Gmail.
- Gửi 2 mẫu thư tự động:
  1. **Biên lai xác nhận đơn hàng:** Đính kèm danh sách nước hoa chiết, số lượng, nốt hương, địa chỉ giao hàng và tổng tiền.
  2. **Email nhắc nợ trả góp thông minh:** Tự động đính kèm số kỳ còn lại, mức tiền phải đóng và cảnh báo mức độ nguy hiểm (chuyển Nợ xấu) nếu đã nhắc quá 2 lần.

#### 2. Xây dựng Module Email: `model/email.php`

```php
<?php
// model/email.php
// Sử dụng PHPMailer gửi thư qua SMTP Gmail

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Nạp các file PHPMailer (nếu dùng composer hoặc nạp thủ công từ thư mục vendor)
@include_once __DIR__ . "/../vendor/autoload.php";

class GUIEMAIL {
    private static $smtpUser = "vinhnghithai1207@gmail.com";
    private static $smtpPass = "fxfyajbhfkbkduyj"; // App Password 16 ký tự

    private static function khoiTaoMailer() {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = self::$smtpUser;
        $mail->Password   = self::$smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom(self::$smtpUser, 'Niche Perfumery & Decant Lab');
        return $mail;
    }

    /**
     * 1. Gửi Biên lai đặt hàng thành công
     */
    public static function guiBienLai($toEmail, $hoTen, $donHangId, $tongTien, $diaChi, $hinhThuc, $dsSanPham) {
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) return false;

        try {
            $mail = self::khoiTaoMailer();
            $mail->addAddress($toEmail, $hoTen);
            $mail->Subject = "🌸 Xác nhận đơn hàng nước hoa #$donHangId thành công!";

            $htmlSP = "";
            foreach ($dsSanPham as $i => $sp) {
                $stt = $i + 1;
                $htmlSP .= "<tr>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'>{$stt}. {$sp['tenchai']} ({$sp['dungtich']}ml)</td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd; text-align: center;'>{$sp['soluong']}</td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd; text-align: right;'>" . number_format($sp['thanhtien'], 0, ',', '.') . " đ</td>
                </tr>";
            }

            $mail->isHTML(true);
            $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 650px; margin: auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; background: #fff;'>
                <div style='text-align: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px;'>
                    <h2 style='color: #0f172a; margin: 0;'>NICHE PERFUMERY & DECANT LAB</h2>
                    <p style='color: #64748b; font-size: 13px;'>Hương thơm đích thực - Tinh hoa chiết xuất</p>
                </div>
                <p>Kính gửi quý khách <strong>{$hoTen}</strong>,</p>
                <p>Đơn hàng <strong>#{$donHangId}</strong> của bạn đã được tiếp nhận và đang trong quá trình chuẩn bị.</p>
                
                <table style='width: 100%; border-collapse: collapse; margin-top: 15px;'>
                    <thead>
                        <tr style='background: #f8fafc;'>
                            <th style='padding: 8px; text-align: left;'>Sản phẩm</th>
                            <th style='padding: 8px; text-align: center;'>SL</th>
                            <th style='padding: 8px; text-align: right;'>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>{$htmlSP}</tbody>
                </table>

                <div style='background: #f8fafc; padding: 15px; border-radius: 8px; margin-top: 20px;'>
                    <p style='margin: 5px 0;'><strong>Hình thức:</strong> {$hinhThuc}</p>
                    <p style='margin: 5px 0;'><strong>Địa chỉ giao hàng:</strong> {$diaChi}</p>
                    <h3 style='color: #dc2626; margin: 10px 0 0 0;'>Tổng thanh toán: " . number_format($tongTien, 0, ',', '.') . " đ</h3>
                </div>
            </div>";

            return $mail->send();
        } catch (Exception $e) {
            error_log("Lỗi gửi mail biên lai: " . $e->getMessage());
            return false;
        }
    }

    /**
     * 2. Gửi Cảnh báo đòi nợ trả góp
     */
    public static function guiNhacNo($toEmail, $hoTen, $soLanNhac, $tienMoiThang, $soThang, $soThangDaTra, $donHangId) {
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) return false;

        try {
            $mail = self::khoiTaoMailer();
            $mail->addAddress($toEmail, $hoTen);
            $mail->Subject = "⚠️ [Nhắc nhở kỳ $soLanNhac] Thanh toán tiền trả góp đơn hàng #$donHangId";

            $soKyCon = $soThang - $soThangDaTra;
            $tongConLai = $tienMoiThang * $soKyCon;
            $canhBaoDo = ($soLanNhac >= 2) 
                ? "<div style='background: #fef2f2; color: #dc2626; padding: 12px; font-weight: bold; border-radius: 6px; border: 1px solid #fecaca; margin-top: 15px;'>
                       🚨 CẢNH BÁO KHẨN CẤP: Quý khách đã bị nhắc nhở {$soLanNhac}/3 lần! Nếu quá 3 lần, tài khoản sẽ bị chuyển sang NỢ XẤU và vĩnh viễn bị khóa quyền trả góp!
                   </div>"
                : "";

            $mail->isHTML(true);
            $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #fde68a; border-radius: 10px; padding: 20px;'>
                <h2 style='color: #d97706; text-align: center;'>⏰ THÔNG BÁO THANH TOÁN TRẢ GÓP</h2>
                <p>Xin chào <strong>{$hoTen}</strong>,</p>
                <p>Khoản trả góp cho đơn hàng nước hoa <strong>#{$donHangId}</strong> của quý khách hiện đã tới hạn thanh toán định kỳ.</p>
                <div style='background: #fffbeb; padding: 15px; border-radius: 8px;'>
                    <p style='margin: 5px 0;'>Tiến độ: <strong>{$soThangDaTra}/{$soThang} kỳ</strong></p>
                    <p style='margin: 5px 0;'>Số tiền cần thanh toán kỳ này: <strong style='color: #b45309; font-size: 16px;'>" . number_format($tienMoiThang, 0, ',', '.') . " đ</strong></p>
                    <p style='margin: 5px 0;'>Số tiền còn lại toàn bộ hợp đồng: <strong>" . number_format($tongConLai, 0, ',', '.') . " đ</strong> ({$soKyCon} kỳ)</p>
                </div>
                {$canhBaoDo}
            </div>";

            return $mail->send();
        } catch (Exception $e) {
            error_log("Lỗi gửi mail nhắc nợ: " . $e->getMessage());
            return false;
        }
    }
}
?>
```

---

### 🗺️ HƯỚNG DẪN 5: SMART CHECKOUT – OPEN API ĐỊA GIỚI & GỢI Ý 3 ĐỊA CHỈ GẦN NHẤT

#### 1. Mục tiêu & Ý tưởng
- Tích hợp API công khai `https://provinces.open-api.vn/api/` để khách chọn 3 cấp: **Tỉnh/Thành phố $\rightarrow$ Quận/Huyện $\rightarrow$ Phường/Xã**. Không lo khách gõ sai chính tả làm thất lạc bưu phẩm nước hoa đắt tiền.
- **Trí nhớ địa chỉ (Smart Address Cache):** Truy vấn từ bảng `diachi` và lịch sử `donhang` của khách hàng đang đăng nhập để lấy **3 địa chỉ giao hàng gần nhất**. Hiển thị dưới dạng các badge nút bấm, chỉ cần 1 click là tự động điền toàn bộ form nhận hàng.

#### 2. Backend lấy danh sách 3 địa chỉ gần nhất (`public/checkout.php`)
```php
// Đoạn code PHP đặt trong public/checkout.php
$nguoidung_id = $_SESSION["nguoidung"]["id"] ?? 0;
$dsDiaChiCu = [];

if ($nguoidung_id > 0) {
    $db = DATABASE::connect();
    // Lấy từ bảng địa chỉ đã lưu hoặc từ các đơn hàng trước
    $sql = "SELECT DISTINCT diachi FROM (
                SELECT diachi FROM diachi WHERE nguoidung_id = :nd
                UNION 
                SELECT dc.diachi FROM donhang dh JOIN diachi dc ON dh.diachi_id = dc.id WHERE dh.nguoidung_id = :nd
            ) AS temp_dc LIMIT 3";
    $cmd = $db->prepare($sql);
    $cmd->bindValue(":nd", $nguoidung_id, PDO::PARAM_INT);
    $cmd->execute();
    $dsDiaChiCu = $cmd->fetchAll(PDO::FETCH_COLUMN);
}
```

#### 3. Frontend gọi API Tỉnh Thành & Nút 1-Click Auto Fill
Thêm đoạn mã HTML & JavaScript này vào form đặt hàng:
```html
<!-- Khu vực gợi ý địa chỉ cũ -->
<?php if (!empty($dsDiaChiCu)): ?>
<div class="mb-3 p-3 bg-light rounded-3 border">
    <label class="form-label fw-bold small text-muted">🚀 Gợi ý địa chỉ đã dùng gần đây (Bấm để điền nhanh):</label>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($dsDiaChiCu as $dc): ?>
            <button type="button" class="btn btn-sm btn-outline-primary btn-auto-fill" onclick="chonDiaChiCu(this)">
                📍 <?= htmlspecialchars($dc) ?>
            </button>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- 3 Dropdown gọi Realtime API -->
<div class="row g-2 mb-3">
    <div class="col-md-4">
        <label class="form-label small">Tỉnh / Thành phố *</label>
        <select id="ddl-tinh" class="form-select" required>
            <option value="">-- Chọn Tỉnh / Thành --</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Quận / Huyện *</label>
        <select id="ddl-huyen" class="form-select" required>
            <option value="">-- Chọn Quận / Huyện --</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small">Phường / Xã *</label>
        <select id="ddl-xa" class="form-select" required>
            <option value="">-- Chọn Phường / Xã --</option>
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label small">Số nhà, tên đường cụ thể *</label>
    <input type="text" id="txt-diachi-chitiet" name="diachi_chitiet" class="form-control" placeholder="VD: 123 Lê Lợi, Tòa nhà Bitexco..." required>
    <!-- Input ẩn chứa toàn bộ chuỗi địa chỉ đầy đủ để lưu database -->
    <input type="hidden" id="txt-diachi-full" name="diachi">
</div>

<script>
const API_BASE = 'https://provinces.open-api.vn/api';
const ddlTinh = document.getElementById('ddl-tinh');
const ddlHuyen = document.getElementById('ddl-huyen');
const ddlXa = document.getElementById('ddl-xa');
const txtChiTiet = document.getElementById('txt-diachi-chitiet');
const txtFull = document.getElementById('txt-diachi-full');

// 1. Tải Tỉnh/Thành
async function loadTinh() {
    try {
        const res = await fetch(`${API_BASE}/?depth=1`);
        const data = await res.json();
        data.sort((a, b) => a.name.localeCompare(b.name, 'vi'));
        data.forEach(t => {
            ddlTinh.innerHTML += `<option value="${t.code}" data-name="${t.name}">${t.name}</option>`;
        });
    } catch (e) { console.error('Lỗi tải tỉnh thành', e); }
}
loadTinh();

// 2. Chọn Tỉnh -> Tải Huyện
ddlTinh.addEventListener('change', async function() {
    const code = this.value;
    ddlHuyen.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';
    ddlXa.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
    capNhatDiaChiFull();
    if (!code) return;
    const res = await fetch(`${API_BASE}/p/${code}?depth=2`);
    const data = await res.json();
    (data.districts || []).forEach(d => {
        ddlHuyen.innerHTML += `<option value="${d.code}" data-name="${d.name}">${d.name}</option>`;
    });
});

// 3. Chọn Huyện -> Tải Xã
ddlHuyen.addEventListener('change', async function() {
    const code = this.value;
    ddlXa.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
    capNhatDiaChiFull();
    if (!code) return;
    const res = await fetch(`${API_BASE}/d/${code}?depth=2`);
    const data = await res.json();
    (data.wards || []).forEach(w => {
        ddlXa.innerHTML += `<option value="${w.code}" data-name="${w.name}">${w.name}</option>`;
    });
});

ddlXa.addEventListener('change', capNhatDiaChiFull);
txtChiTiet.addEventListener('input', capNhatDiaChiFull);

function capNhatDiaChiFull() {
    const t = ddlTinh.options[ddlTinh.selectedIndex]?.dataset.name || '';
    const h = ddlHuyen.options[ddlHuyen.selectedIndex]?.dataset.name || '';
    const x = ddlXa.options[ddlXa.selectedIndex]?.dataset.name || '';
    const ct = txtChiTiet.value.trim();
    let parts = [ct, x, h, t].filter(p => p !== '');
    txtFull.value = parts.join(', ');
}

// Bấm vào gợi ý địa chỉ cũ
function chonDiaChiCu(btn) {
    const dc = btn.innerText.replace('📍', '').trim();
    txtChiTiet.value = dc;
    txtFull.value = dc;
}
</script>
```

---

### 🔥 HƯỚNG DẪN 6: THUẬT TOÁN FLASH SALE & FALLBACK THÔNG MINH

#### 1. Mục tiêu & Ý tưởng
- Khu vực Flash Sale tại trang chủ làm tăng tỷ lệ chuyển đổi đơn hàng nước hoa chiết.
- **Thuật toán Fallback tự động:** Nếu trong CSDL chưa có sản phẩm nào được gán cờ sale, khu vực Flash Sale sẽ bị rỗng (gây lỗi thẩm mỹ nghiêm trọng). Hệ thống sẽ tự động fallback sang lấy **4 sản phẩm có giá thấp nhất còn tồn kho ml > 0** để hiển thị kèm nhãn *"Deal dùng thử hấp dẫn"*.

#### 2. Code Backend PHP trong `model/chaigoc.php` hoặc `public/index.php`

```php
<?php
// Đoạn code xử lý lấy danh sách Flash Sale trong public/index.php
$db = DATABASE::connect();

// 1. Lấy sản phẩm có giảm giá thật
$sqlSale = "SELECT m.id AS mauchiet_id, m.dungtich, m.giaban, c.id AS chaigoc_id, c.tenchai, c.hinhanh, c.dungtichconlai, th.tenthuonghieu
            FROM mauchiet m
            JOIN chaigoc c ON m.chaigoc_id = c.id
            JOIN thuonghieu th ON c.thuonghieu_id = th.id
            WHERE c.trangthai = 1 AND c.dungtichconlai >= m.dungtich AND m.giaban < c.giavon
            ORDER BY m.giaban ASC LIMIT 4";
$cmdSale = $db->prepare($sqlSale);
$cmdSale->execute();
$dsFlashSale = $cmdSale->fetchAll(PDO::FETCH_ASSOC);

$isFlashSaleReal = !empty($dsFlashSale);

// 2. Fallback nếu không có sản phẩm nào đang sale
if (!$isFlashSaleReal) {
    $sqlFallback = "SELECT m.id AS mauchiet_id, m.dungtich, m.giaban, c.id AS chaigoc_id, c.tenchai, c.hinhanh, c.dungtichconlai, th.tenthuonghieu
                    FROM mauchiet m
                    JOIN chaigoc c ON m.chaigoc_id = c.id
                    JOIN thuonghieu th ON c.thuonghieu_id = th.id
                    WHERE c.trangthai = 1 AND c.dungtichconlai >= m.dungtich
                    ORDER BY m.giaban ASC LIMIT 4";
    $cmdFallback = $db->prepare($sqlFallback);
    $cmdFallback->execute();
    $dsFlashSale = $cmdFallback->fetchAll(PDO::FETCH_ASSOC);
}
?>
```

---

### 📝 HƯỚNG DẪN 7: AUDIT LOG (NHẬT KÝ HỆ THỐNG) & DỌN DẸP LOG

#### 1. Mục tiêu & Ý tưởng
- Shop Nước Hoa có nghiệp vụ chiết kho rất nhạy cảm (nhân viên có thể chỉnh sửa gian lận ml nước hoa hoặc tự ý duyệt đổi trả hoàn tiền).
- Mọi hành vi trọng yếu: **Đăng nhập**, **Duyệt đơn**, **Điều chỉnh ml kho**, **Thu tiền trả góp**, **Duyệt đổi trả** đều được ghi lại vào bảng `nhatkyhethong`.
- Cung cấp nút **Dọn dẹp nhật ký cũ hơn 30 ngày** chỉ dành riêng cho Quản trị viên cấp cao nhất (`loai == 1`).

#### 2. Xây dựng Class Model: `model/nhatky.php`

```php
<?php
// model/nhatky.php
require_once "database.php";

class NHATKY {

    /**
     * Ghi nhật ký hành động
     */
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
            error_log("Lỗi ghi nhật ký: " . $e->getMessage());
        }
    }

    /**
     * Lấy danh sách nhật ký hệ thống
     */
    public function layDanhSach($limit = 100) {
        $db = DATABASE::connect();
        $cmd = $db->prepare("SELECT * FROM nhatkyhethong ORDER BY thoigian DESC LIMIT :lim");
        $cmd->bindValue(":lim", (int)$limit, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Dọn dẹp các log cũ hơn 30 ngày (Chỉ Root Admin)
     */
    public function donDepLogCu($soNgay = 30) {
        $db = DATABASE::connect();
        $cmd = $db->prepare("DELETE FROM nhatkyhethong WHERE thoigian < DATE_SUB(NOW(), INTERVAL :ngay DAY)");
        $cmd->bindValue(":ngay", (int)$soNgay, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->rowCount();
    }
}
?>
```

Ví dụ khi Admin xác nhận đổi trạng thái đơn hàng trong `admin/qldonhang/index.php`:
```php
NHATKY::ghi(
    $_SESSION["nguoidung"]["id"],
    $_SESSION["nguoidung"]["hoten"],
    "Chuyển trạng thái đơn hàng",
    "Chuyển đơn #$id sang trạng thái: " . $nhantt[$trangthaimoi],
    "don-hang"
);
```

---

### ⌨️ HƯỚNG DẪN 8: PHÍM TẮT ĐĂNG NHẬP ADMIN BÍ MẬT (`Ctrl + Shift + B`)

#### 1. Mục tiêu & Ý tưởng
- Toàn bộ giao diện khách hàng không xuất hiện bất kỳ đường dẫn nào đến trang quản trị để tránh việc quét URL tự động.
- Chỉ nhân viên và quản lý mới biết tổ hợp phím **`Ctrl + Shift + B`**. Khi nhấn ở bất kỳ trang nào của `public/`, trình duyệt sẽ tức tốc chuyển sang `admin/ktnguoidung/index.php`.

#### 2. Nhúng vào `public/inc/bottom.php`
Chèn script này vào cuối file `public/inc/bottom.php`:
```html
<script>
// Phím tắt bí mật mở cổng Admin: Ctrl + Shift + B
document.addEventListener('keydown', function(event) {
    if (event.ctrlKey && event.shiftKey && (event.key === 'b' || event.key === 'B')) {
        event.preventDefault();
        window.location.href = '../admin/ktnguoidung/index.php';
    }
});
</script>
```

---

### 💰 HƯỚNG DẪN 9: CÔNG THỨC DOANH THU THUẦN (TRUE NET REVENUE)

#### 1. Mục tiêu & Ý tưởng
- Doanh thu chuẩn trong thực tế không được tính bằng cách cộng thô tất cả các đơn hàng.
- Phải khấu trừ:
  1. Các đơn hàng khách đã trả hàng hoàn tiền 100% (`trangthai == 0`).
  2. Số tiền chênh lệch đã hoàn lại cho khách khi đổi sang chai nước hoa rẻ hơn (`sotienhoanlai`).

$$\text{Doanh thu thực tế} = \sum \text{Đơn hoàn tất (tt=4)} - \sum \text{Tiền thừa đã trả khách khi đổi hàng (sotienhoanlai)}$$

#### 2. Xây dựng truy vấn trong `model/thongke.php`

```php
<?php
// Đoạn code tính doanh thu thực tế trong model/thongke.php
public function layDoanhThuThuan() {
    $db = DATABASE::connect();
    
    // 1. Tổng tiền các đơn thành công (Trạng thái 4: Hoàn tất)
    $cmd1 = $db->prepare("SELECT IFNULL(SUM(tongtien), 0) FROM donhang WHERE trangthai = 4");
    $cmd1->execute();
    $tongDoanhThuHoanTat = (float)$cmd1->fetchColumn();

    // 2. Tổng số tiền đã hoàn lại cho khách khi đổi hàng sang mẫu rẻ hơn
    $cmd2 = $db->prepare("SELECT IFNULL(SUM(sotienhoanlai), 0) FROM donhang");
    $cmd2->execute();
    $tongTienHoanDoiHang = (float)$cmd2->fetchColumn();

    // 3. Doanh thu thuần thực tế
    $doanhThuThuan = $tongDoanhThuHoanTat - $tongTienHoanDoiHang;

    return [
        "doanh_thu_tong"    => $tongDoanhThuHoanTat,
        "tien_hoan_doi_tra" => $tongTienHoanDoiHang,
        "doanh_thu_thuan"   => $doanhThuThuan
    ];
}
?>
```

---

## 🎯 PHẦN IV: CHECKLIST TRÌNH BÀY & BẢO VỆ ĐỒ ÁN VỚI HỘI ĐỒNG

Khi báo cáo đồ án, hãy lần lượt thực hiện theo kịch bản này để gây ấn tượng mạnh với giảng viên:

1. **Mở đầu bất ngờ:** Mở trang chủ cửa hàng, thao tác phím tắt **`Ctrl + Shift + B`** để truy cập thẳng vào trang đăng nhập Admin mà không cần bấm nút nào trên giao diện.
2. **Khoe tính năng Trả góp nước hoa & Đòi nợ tự động:**
   - Đặt 1 đơn hàng chai Niche giá trị cao chọn phương thức **Trả góp** $\rightarrow$ Hệ thống tự động tính tiền trả trước 30% và chia đều số tháng.
   - Vào Admin duyệt đơn $\rightarrow$ Hệ thống tự động sinh hồ sơ hợp đồng trả góp.
   - Nhấn nút **"Gửi nhắc nợ"** $\rightarrow$ Mở Gmail của khách hàng để thầy cô thấy email nhắc nợ chuyên nghiệp được gửi về ngay tức khắc.
   - Bấm nhắc nợ đến lần thứ 3 $\rightarrow$ Hệ thống tự động chuyển khách hàng sang **Nợ Xấu**.
   - Trở lại trang đặt hàng thử chọn trả góp $\rightarrow$ Hệ thống từ chối ngay lập tức do tài khoản đã bị khóa vào **Blacklist**.
3. **Khoe tính năng Đổi / Trả hàng & Cân đối kho ML Nước hoa:**
   - Thực hiện yêu cầu đổi một mẫu chiết sang mẫu chiết của chai khác có giá rẻ hơn.
   - Vào Admin duyệt đổi hàng $\rightarrow$ Chỉ rõ trên màn hình:
     - Số ml của chai gốc cũ được hoàn trả lại.
     - Số ml của chai gốc mới bị trừ đi.
     - Số tiền thừa chênh lệch được shop ghi nhận hoàn tiền cho khách.
     - Phiếu bảo hành chai cũ bị hủy và tem bảo hành chai mới được cấp lại tự động.
4. **Khoe tính năng Bảo hành điện tử (E-Warranty):**
   - Vào mục tra cứu bảo hành, nhập mã bảo hành hoặc số điện thoại để hiển thị phiếu bảo hành điện tử chính hãng.
   - Nhấn nút **In phiếu** để mở trang in chuẩn A4 sang trọng.
5. **Khoe tính năng Nhật ký Hệ thống (Audit Log):**
   - Mở tab Nhật Ký để thấy toàn bộ các thao tác vừa thực hiện từ đầu buổi đều được ghi lại chính xác từng giây.


Tóm tắt các điểm đã chuyển đổi và nâng cấp trực tiếp trong file:
Kiến trúc & Công nghệ (Phần I & II):
Chuyển từ Node.js/Express + MongoDB Atlas sang PHP 8.x + MySQL/MariaDB (XAMPP) với PDO Prepared Statements & Transactions.
Bổ sung bảng cơ sở dữ liệu MySQL hoàn chỉnh: tragop, tragop_lichsu, doitra, baohanh, nhatkyhethong và cập nhật cột cho donhang.
Triển khai chi tiết từng tính năng "Ăn tiền" sang code PHP (Phần III):
Tính năng 1 - Trả góp & Đòi nợ nước hoa Niche (model/tragop.php): Tính trả trước 30%, chia 6/9/12 tháng lãi 1%, quét nợ quá hạn (>30 ngày), nợ xấu (>90 ngày hoặc 
≥
3
≥3 lần nhắc) và chặn Blacklist tại public/checkout.php.
Tính năng 2 - Đổi / Trả hàng khép kín (model/doitra.php): Hoàn và trừ tồn kho trực tiếp theo đơn vị ml nước hoa (chaigoc.dungtichconlai), bù trừ chênh lệch giá (sotienhoanlai), hủy và cấp bảo hành mới.
Tính năng 3 - Quản lý Bảo hành Điện tử Mùi hương (model/baohanh.php): Cấp mã bảo hành duy nhất, tự động quét trạng thái ngày thực (Còn hạn, Sắp hết, Hết hạn), tra cứu theo SĐT/Mã đơn.
Tính năng 4 - Gửi Email giao dịch tự động (model/email.php): Dùng PHPMailer / SMTP Gmail gửi biên lai đặt hàng HTML và cảnh báo nợ xấu cấp độ đỏ.
Tính năng 5 - Smart Checkout (public/checkout.php): Tích hợp Open API 3 cấp Tỉnh 
→
→ Huyện 
→
→ Xã và bộ nhớ đệm lấy 3 địa chỉ gần nhất để 1-click tự điền form.
Tính năng 6 - Flash Sale & Fallback (public/index.php): Thuật toán tự fallback lấy top 4 mẫu chiết giá tốt nhất còn tồn kho ml để chống rỗng giao diện.
Tính năng 7 - Audit Log (model/nhatky.php): Ghi vết thao tác nhạy cảm (duyệt đơn, cân chỉnh kho ml, thu tiền nợ) và dọn dẹp log quá 30 ngày cho Root Admin.
Tính năng 8 - Phím tắt quản trị ngầm (public/inc/bottom.php): Bắt sự kiện phím tắt Ctrl + Shift + B để điều hướng bí mật vào Admin.
Tính năng 9 - Doanh thu thuần (model/thongke.php): Khấu trừ đơn hoàn trả và tiền chênh lệch hoàn thừa khi đổi mẫu rẻ hơn.
Kịch bản Báo cáo & Bảo vệ trước Hội đồng (Phần IV):
Kịch bản demo 5 bước sát thực tế shop nước hoa giúp bạn ghi điểm tuyệt đối với giảng viên.

👉 Bạn có thể mở trực tiếp file TONG_QUAN_NGHIEP_VU_VA_TINH_NANG_AN_TIEN.md để xem toàn bộ khung và code mẫu chi tiết. Khi nào bạn sẵn sàng bước tiếp theo, hãy thông báo để tôi bắt đầu code cụ thể từng file vào dự án!