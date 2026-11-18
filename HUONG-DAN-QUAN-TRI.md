# Hướng dẫn Khởi tạo & Đăng nhập Quản trị viên (Admin)

Tài liệu này hướng dẫn cách truy cập, khởi tạo và quản lý tài khoản Quản trị viên cho đồ án **Shop Bán Nước Hoa & Mẫu Chiết**.

---

## 1. Tài khoản mặc định sau khi Import CSDL

Khi bạn import tệp tin [data/nuochoa.sql](file:///e:/Đồ%20án%20shop%20bán%20nước%20hoa/data/nuochoa.sql) vào MySQL, hệ thống đã nạp sẵn 2 tài khoản mẫu:

| Vai trò | Email đăng nhập | Mật khẩu mặc định | Quyền hạn |
|---|---|---|---|
| **Quản trị viên (Admin)** | `admin@nuochoa.com` | `Admin@123` | Toàn quyền quản trị hệ thống, quản lý người dùng, phân quyền, sản phẩm, kho, đơn hàng |
| **Nhân viên (Staff)** | `nhanvien@nuochoa.com` | `Admin@123` | Quản lý sản phẩm, thương hiệu, nhóm hương, tồn kho ml, xử lý đơn hàng (không được quản lý người dùng) |

> [!NOTE]
> **Cơ chế tự động nâng cấp bảo mật:**
> Mật khẩu mẫu ban đầu được lưu dưới dạng hash tương thích. Ngay trong lần đăng nhập đầu tiên, hệ thống sẽ tự động băm lại bằng thuật toán hiện đại `password_hash()` (Bcrypt) và lưu đè vào CSDL để đảm bảo an toàn tuyệt đối.

---

## 2. Cách đăng nhập khu vực Quản trị

1. Mở trình duyệt và truy cập đường dẫn:  
   `http://localhost/Đồ án shop bán nước hoa/admin/ktnguoidung/index.php`  
   *(hoặc bấm vào menu Quản trị từ trang chủ)*
2. Nhập Email: `admin@nuochoa.com`
3. Nhập Mật khẩu: `Admin@123`
4. Bấm **Đăng nhập**.

---

## 3. Cách khởi tạo tài khoản Admin mới hoặc Đặt lại mật khẩu

Nếu bạn đã import CSDL phiên bản cũ chưa có tài khoản admin, hoặc bị quên mật khẩu, có 3 cách an toàn để xử lý:

### Cách 1: Tạo tài khoản từ trang Quản trị (Dành cho Quản trị viên)
Sau khi đăng nhập bằng tài khoản quản trị mặc định (`admin@nuochoa.com`), truy cập menu **Quản lý người dùng** ([admin/qlnguoidung/](file:///e:/Đồ%20án%20shop%20bán%20nước%20hoa/admin/qlnguoidung/)) để thêm tài khoản quản trị hoặc nhân viên mới. Mật khẩu sẽ được mã hóa an toàn bằng `password_hash()`.

### Cách 2: Chạy câu lệnh SQL trực tiếp trong phpMyAdmin (Nếu quên mật khẩu)
Nếu bạn chưa có tài khoản admin hoặc quên mật khẩu, mở phpMyAdmin và chạy lệnh SQL sau:
Nếu muốn chèn trực tiếp bằng SQL:
```sql
USE nuochoa;

-- Thêm tài khoản Admin với mật khẩu Admin@123 (sẽ tự động rehash sang Bcrypt khi đăng nhập)
INSERT INTO nguoidung (email, sodienthoai, matkhau, hoten, loai, trangthai)
VALUES ('admin@nuochoa.com', '0901234567', '0192023a7bbd73250516f069df18b500', 'Quản Trị Viên', 1, 1)
ON DUPLICATE KEY UPDATE 
    matkhau = '0192023a7bbd73250516f069df18b500',
    loai = 1,
    trangthai = 1;
```

---

## 4. Bảng phân quyền trong hệ thống

- **`loai = 1` (Quản trị viên tối cao)**:
  - Truy cập toàn bộ các trang trong thư mục [admin/](file:///e:/Đồ%20án%20shop%20bán%20nước%20hoa/admin/).
  - Trang độc quyền: [admin/qlnguoidung/](file:///e:/Đồ%20án%20shop%20bán%20nước%20hoa/admin/qlnguoidung/) (Thêm, khóa, đổi vai trò thành viên).
- **`loai = 2` (Nhân viên)**:
  - Quản lý danh mục thương hiệu, nhóm hương.
  - Quản lý chai gốc, mẫu chiết, nhập kho ml, kiểm kê kho.
  - Quản lý và xử lý đơn hàng của khách.
  - Bị chặn truy cập trang quản lý người dùng.
- **`loai = 3` (Khách hàng)**:
  - Chỉ xem thông tin cá nhân và lịch sử đơn hàng ở phía giao diện khách hàng.
  - Bị chặn tuyệt đối khi truy cập bất kỳ trang nào trong thư mục `admin/`.
