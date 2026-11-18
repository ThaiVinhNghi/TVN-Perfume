# Tiến độ đồ án shop nước hoa

Cập nhật: 03/11/2026

## Tóm tắt

Đồ án hiện đã hoàn thiện nền tảng CSDL cho chai gốc/mẫu chiết, trang giới thiệu và lọc sản phẩm, quản lý chai và tồn kho theo ml, cùng luồng mua hàng đầy đủ từ phía khách hàng (chọn mẫu chiết -> giỏ hàng -> thanh toán -> trừ kho theo transaction -> trang xác nhận đơn) và các trang quản trị (thương hiệu, nhóm hương, chai gốc, mẫu chiết, đơn hàng, người dùng). Các tính năng nâng cao gồm Dashboard thống kê Chart.js, cảnh báo tồn kho ml, in phiếu xuất kho chuẩn A4/A5 và quản lý tự động vỏ chai chiết phụ liệu đã được hoàn tất.

**Ước lượng theo phạm vi MVP: khoảng 99%.** Toàn bộ nghiệp vụ bán hàng, khách hàng, kho ml, phụ liệu vỏ chai, đơn hàng, thống kê báo cáo và in ấn phiếu xuất kho đã hoàn tất. Dự án cần chạy kiểm thử end-to-end trên môi trường PHP/MySQL thực tế và hoàn thiện tài liệu hướng dẫn tổng quan README.md.

## Trạng thái theo khu vực

| Khu vực | Trạng thái | Hiện có | Còn thiếu / lưu ý |
|---|---|---|---|
| CSDL | Hoàn chỉnh | [data/nuochoa.sql](./data/nuochoa.sql) tạo CSDL `nuochoa`, thương hiệu, nhóm hương, chai gốc, mẫu chiết, người dùng, địa chỉ, đơn hàng (kèm phí ship), chi tiết đơn, nhật ký kho, đánh giá, vỏ chiết và view tính số mẫu còn bán được. Đã có dữ liệu mẫu nước hoa, đánh giá mẫu và tài khoản mẫu (Admin & Nhân viên). | SQL có lệnh `DROP TABLE` khi import lại. Sao lưu trước khi chạy lại trên CSDL có dữ liệu. |
| Kết nối và model | Hoàn chỉnh | [model/database.php](./model/database.php) kết nối `nuochoa`; [model/chaigoc.php](./model/chaigoc.php) xử lý danh mục chai, kho, lọc theo khoảng giá và sắp xếp; [model/mauchiet.php](./model/mauchiet.php) quản lý mẫu; [model/donhang.php](./model/donhang.php) tạo đơn transaction kèm phí ship, trừ/hoàn vỏ chiết; [model/giohang.php](./model/giohang.php) quản lý giỏ hàng; [model/nguoidung.php](./model/nguoidung.php) xác thực; [model/danhgia.php](./model/danhgia.php) đánh giá; [model/vochiet.php](./model/vochiet.php) quản lý vỏ lọ; [model/thongke.php](./model/thongke.php) thống kê doanh thu & kho. | Cần kiểm thử các truy vấn và giao dịch trên MySQL thực tế. |
| Trang khách | Hoàn chỉnh | [public/index.php](./public/index.php), [public/main.php](./public/main.php), [public/group.php](./public/group.php), [public/detail.php](./public/detail.php), [public/cart.php](./public/cart.php), [public/checkout.php](./public/checkout.php), [public/success.php](./public/success.php), [public/order_tracking.php](./public/order_tracking.php), [public/login.php](./public/login.php), [public/register.php](./public/register.php), [public/order_history.php](./public/order_history.php): mua hàng, phí ship & freeship >= 500k, đánh giá sao, tra cứu đơn vãng lai, đăng ký/đăng nhập. | Chưa tích hợp cổng thanh toán trực tuyến. |
| Quản lý chai và kho | Hoàn chỉnh | [admin/qlchaigoc/](./admin/qlchaigoc): thêm/sửa/ẩn/xóa chai; quản lý mẫu chiết; nhập thêm ml, kiểm kê và xem nhật ký; [admin/qlvochiet/](./admin/qlvochiet/): quản lý và nhập thêm vỏ chai chiết phụ liệu (2ml, 5ml, 10ml). | Cần kiểm thử giao diện và các trường hợp cạnh tranh tồn kho/hủy đơn trên MySQL. |
| Quản lý thương hiệu | Đã đồng bộ | [admin/qldanhmuc/](./admin/qldanhmuc/) dùng các API model trong [model/thuonghieu.php](./model/thuonghieu.php) cho danh sách, xem, thêm, sửa, xóa; xóa bằng POST và có CSRF token. | Xác nhận upload ảnh thương hiệu và xóa ràng buộc dữ liệu thực tế. |
| Quản lý nhóm hương | Đã đồng bộ | [admin/qlnhomhuong/](./admin/qlnhomhuong/) dùng các API model trong [model/nhomhuong.php](./model/nhomhuong.php) cho danh sách, xem, thêm, sửa, xóa; xóa bằng POST và có CSRF token. | Xác nhận CRUD trên MySQL thực tế. |
| Quản lý đơn hàng | Hoàn chỉnh | [admin/qldonhang/](./admin/qldonhang/) xem danh sách/chi tiết, đổi trạng thái, hủy đơn hoàn ml + vỏ chiết; có tính năng [in_hoadon.php](./admin/qldonhang/in_hoadon.php) in phiếu giao hàng A4/A5. | Đã chốt quy tắc chuyển trạng thái một chiều và ràng buộc hủy đơn. |
| Tài khoản và phân quyền | Hoàn thiện | Đã có đăng nhập/đăng ký cho khách hàng; đăng nhập, hồ sơ/đổi mật khẩu, quản lý người dùng cho quản trị; mật khẩu dùng `password_hash()` tương thích MD5 cũ; đã phân quyền mọi controller admin; form dùng POST và CSRF token; tài liệu [HUONG-DAN-QUAN-TRI.md](./HUONG-DAN-QUAN-TRI.md). | Đã hoàn tất các cổng người dùng. |
| Ảnh và giao diện | Hoàn thiện | Đã có đầy đủ ảnh sản phẩm (`images/products/`), thương hiệu (`images/brands/`), banner carousel (`images/carousel/`). Toàn bộ 39/39 đường dẫn ảnh trong CSDL khớp với file thật trên đĩa. | Kiểm tra hiển thị thực tế trên trình duyệt. |
| Báo cáo/chức năng mở rộng admin | Hoàn thiện | Dashboard trực quan tại [admin/ktnguoidung/main.php](./admin/ktnguoidung/main.php) với biểu đồ Chart.js doanh thu, tỷ lệ đơn hàng, top bán chạy và cảnh báo tồn kho ml. | Có thể nâng cấp thêm lọc theo khoảng thời gian tùy chọn nếu cần. |
| Kiểm thử và chạy thử | Chưa nghiệm thu | Mã nguồn đã phủ kín các luồng CRUD và giỏ hàng/thanh toán/thống kê. | Cần chạy thử end-to-end trên máy chủ PHP/MySQL thực tế để kiểm tra tính ổn định. |

## Việc cần làm tiếp theo

### Ưu tiên 1: làm cho các trang hiện có chạy thống nhất

- [x] Đồng bộ controller và model của quản lý thương hiệu: danh sách, tìm theo ID, thêm, sửa, xóa dùng chung API `THUONGHIEU`.
- [x] Đồng bộ controller và model của quản lý nhóm hương: danh sách, tìm theo ID, thêm, sửa, xóa dùng chung API `NHOMHUONG`.
- [x] Tạo hướng dẫn khởi tạo tài khoản quản trị đầu tiên hoặc thêm quy trình seed an toàn; tránh để đồ án không có cách đăng nhập sau khi import CSDL (đã có [HUONG-DAN-QUAN-TRI.md](./HUONG-DAN-QUAN-TRI.md)).
- [ ] Chạy thử các trang quản trị sau khi import `nuochoa.sql`, kiểm tra lỗi SQL/PHP và đường dẫn ảnh.

### Ưu tiên 2: hoàn thành luồng mua hàng

- [x] Tạo `model/giohang.php`, lưu giỏ theo ID mẫu chiết, cộng/xóa/cập nhật số lượng và tính tổng tiền (kèm kiểm tra tồn kho ml dùng chung giữa các mẫu chiết cùng chai).
- [x] Thêm nút/biểu tượng giỏ hàng và huy hiệu số lượng lên thanh điều hướng [public/inc/top.php](./public/inc/top.php) (biến `$soluonggio` đã có sẵn trong controller `index.php`, trang `public/cart.php` đã hoàn thiện).
- [x] Tạo trang thanh toán [public/checkout.php](./public/checkout.php), kiểm tra dữ liệu khách hàng/địa chỉ và xử lý khách chưa đăng nhập qua `KHACHHANG::timhoacthem()`.
- [x] Gọi `DONHANG::taodonhang()` từ checkout; khi thành công thì xóa giỏ và hiển thị mã đơn.
- [x] Kiểm tra tồn kho lần cuối trong transaction; hiển thị thông báo phù hợp nếu mẫu vừa hết hàng.
- [x] Thêm trang xác nhận đơn cho khách ([public/success.php](./public/success.php)) hiển thị mã đơn, ngày đặt, chi tiết mặt hàng và tổng tiền.

### Ưu tiên 3: bảo mật và tính đúng đắn

- [x] Thay `md5()` bằng `password_hash()`/`password_verify()` và có cơ chế tự động nâng cấp mật khẩu cũ khi đăng nhập.
- [x] Bổ sung kiểm tra vai trò ở mọi controller admin, không chỉ ẩn/hiện mục menu.
- [x] Dùng POST cho các thao tác thay đổi dữ liệu; bổ sung CSRF token cho biểu mẫu.
- [x] Rà soát upload ảnh, quyền ghi thư mục, kiểm tra nội dung tệp và xử lý lỗi upload.
- [x] Chốt quy tắc chuyển trạng thái đơn; không cho chuyển ngược hoặc hủy đơn đã hoàn tất.
- [x] Rà soát hiển thị dữ liệu người dùng để escape HTML thống nhất (hàm `h()`).

### Ưu tiên 4: hoàn thiện dữ liệu và nghiệm thu

- [x] Bổ sung ảnh banner thật cho carousel vào `images/carousel/`, sửa nội dung `carousel.php` cho đúng chủ đề nước hoa; xác nhận đường dẫn ảnh trong CSDL trỏ tới file thật.
- [x] Dọn các model cũ không còn dùng (`mathang.php`, `danhmuc.php`); đã rà soát và không còn trang nào phụ thuộc.
- [ ] Kiểm thử các ca chính: tìm/lọc, mẫu chiết trùng dung tích, tồn kho không đủ, nhập ml, kiểm kê, đặt đơn, hủy đơn, hoàn kho đúng một lần.
- [ ] Viết tài liệu cài đặt [README.md](./README.md): phiên bản PHP/MySQL, import CSDL lần đầu, cấu hình kết nối, tài khoản mẫu và URL chạy local.

---

## Đánh giá & Đề xuất cải tiến đồ án (Nâng tầm điểm số & Tính thực tế)

Qua rà soát toàn bộ cấu trúc mã nguồn, cơ sở dữ liệu và nghiệp vụ, đồ án có điểm sáng kỹ thuật rất lớn là **mô hình hóa chính xác nghiệp vụ nước hoa chiết** (quản lý tồn kho theo thể tích ml chai gốc, nhiều mẫu chiết cùng chia sẻ một nguồn dung tích chung, transaction trừ/hoàn kho chặt chẽ, ghi log nhật ký kho). 

Để đồ án hoàn thiện tối đa, sẵn sàng đạt điểm xuất sắc khi bảo vệ và có thể ứng dụng vào kinh doanh thực tế, dưới đây là các đánh giá và đề xuất cải tiến theo từng khía cạnh:

### 1. Giao diện & Trải nghiệm người dùng (UI/UX)
- **Nút giỏ hàng trên navbar (Đã hoàn thiện):** Đã tích hợp nút giỏ hàng và huy hiệu số lượng trực tiếp trên thanh điều hướng [public/inc/top.php](./public/inc/top.php), giúp người dùng xem giỏ và chuyển đến trang [public/cart.php](./public/cart.php) từ mọi trang trong website.
- **Carousel trang chủ (Đã hoàn thiện):** Đã cập nhật ảnh banner nước hoa thật (`images/carousel/h1.jpg`, `h2.jpg`, `h3.jpg`) và nội dung đúng chủ đề nước hoa chính hãng và mẫu chiết cao cấp.
- **Phân trang (Pagination) (Đã hoàn thiện):** Trang danh sách sản phẩm [public/group.php](./public/group.php) phân trang 12 sản phẩm/trang, tự động giữ nguyên các tham số tìm kiếm và bộ lọc khi chuyển trang.
- **Bộ lọc & Sắp xếp nâng cao (Đã hoàn thiện):** Đã bổ sung lọc theo khoảng giá (*Dưới 300k, 300k - 700k, 700k - 1tr, Trên 1tr*) và sắp xếp (*Giá tăng dần, Giá giảm dần, Bán chạy nhất, Mới nhất*).
- **Trải nghiệm thêm vào giỏ hàng (Đã hoàn thiện):** Tích hợp AJAX cập nhật tức thì badge giỏ hàng và hiển thị Bootstrap Modal thông báo thành công kèm 2 lựa chọn *"Xem giỏ hàng"* hoặc *"Tiếp tục chọn mua"*, có hỗ trợ fallback form bình thường.

### 2. Nghiệp vụ Khách hàng & Bán hàng
- **Trang tra cứu đơn hàng (Đã hoàn thiện):** Đã tạo trang [public/order_tracking.php](./public/order_tracking.php) qua `index.php?action=tracuudon`, cho phép khách vãng lai nhập **Mã đơn hàng + Số điện thoại** để xem trạng thái đơn (Mới đặt, Đã xác nhận, Đang giao, Hoàn tất, Đã hủy) cùng chi tiết các mẫu đã mua.
- **Tài khoản thành viên cho khách hàng (Đã hoàn thiện):** Đã xây dựng trang [public/login.php](./public/login.php) và [public/register.php](./public/register.php), cho phép khách hàng đăng ký, đăng nhập tài khoản riêng; tự động lưu địa chỉ, điền sẵn thông tin khi mua và theo dõi lịch sử đơn hàng tại [public/order_history.php](./public/order_history.php).
- **Tính phí vận chuyển (Đã hoàn thiện):** Áp dụng phí vận chuyển 30.000đ cho đơn hàng dưới 500.000đ và miễn phí vận chuyển cho đơn hàng từ 500.000đ trở lên, hiển thị chi tiết trong giỏ hàng [public/cart.php](./public/cart.php) và thanh toán [public/checkout.php](./public/checkout.php).
- **Đánh giá & Bình luận (Review & Rating) (Đã hoàn thiện):** Bổ sung bảng `danhgia`, model [model/danhgia.php](./model/danhgia.php) và giao diện đánh giá sao, nhận xét độ bám tỏa hương thơm trực tiếp trên trang chi tiết sản phẩm [public/detail.php](./public/detail.php).
- **Thanh toán chuyển khoản quét mã VietQR:** Bên cạnh phương thức COD (thanh toán khi nhận hàng), việc hiển thị mã VietQR động sinh theo chuẩn Napas (`https://img.vietqr.io/image/<BANK>-<STK>-compact2.png?amount=<TIEN>&addInfo=DH<ID>`) trên trang hoàn tất đơn hàng sẽ làm đồ án trở nên rất chuyên nghiệp và ghi điểm cao trong mắt giảng viên.

### 3. Nghiệp vụ Quản trị & Kho hàng (Admin)
- **Dashboard Thống kê & Báo cáo (Đã hoàn thiện):** Xây dựng màn hình Dashboard trực quan tại [admin/ktnguoidung/main.php](./admin/ktnguoidung/main.php) với 4 thẻ KPI, biểu đồ cột Chart.js doanh thu 6 tháng gần nhất, biểu đồ tròn trạng thái đơn, bảng Top 5 nước hoa bán chạy và Bảng cảnh báo tồn kho chai gốc sắp hết dung tích ml kèm nút nhập kho tức thì.
- **In hóa đơn / Phiếu xuất kho (Đã hoàn thiện):** Đã xây dựng trang [admin/qldonhang/in_hoadon.php](./admin/qldonhang/in_hoadon.php) chuẩn khổ giấy A4/A5 với đầy đủ thông tin shop, người nhận, bảng sản phẩm, chi phí và 3 chữ ký (Khách hàng, Giao hàng, Thủ kho).
- **Quản lý phụ liệu vỏ chai chiết (Nâng cao) (Đã hoàn thiện):** Bổ sung model [model/vochiet.php](./model/vochiet.php), trang quản lý [admin/qlvochiet/](./admin/qlvochiet/) và tự động trừ/hoàn vỏ chiết đồng thời cùng ml nước hoa khi đặt/hủy đơn trong [model/donhang.php](./model/donhang.php).

### 4. Kỹ thuật & Triển khai
- **Tách cấu hình môi trường (config.php):** Tách thông tin kết nối DB (`host`, `dbname`, `username`, `password`) ra khỏi [model/database.php](./model/database.php) vào một file cấu hình riêng, giúp dễ dàng cấu hình khi đem đồ án sang máy khác chấm điểm mà không cần sửa code core.
- **Tài liệu cài đặt tổng quan ([README.md](./README.md)):** Bổ sung file `README.md` bao quát yêu cầu môi trường (PHP >= 7.4, MySQL), các bước import CSDL, danh sách tài khoản demo và hướng dẫn demo các tính năng chính của đồ án.
