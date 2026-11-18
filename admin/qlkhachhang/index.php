<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["nguoidung"]) || !in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2], true)) {
    header("location:../ktnguoidung/index.php");
    exit();
}

require("../../model/database.php");
require("../../model/khachhang.php");

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}
function tien($x) {
    return number_format((float)$x, 0, ",", ".") . "đ";
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$kh = new KHACHHANG();
$action = $_POST["action"] ?? $_GET["action"] ?? "macdinh";
$thongbao = $_SESSION["thongbao_kh"] ?? "";
$loi = $_SESSION["loi_kh"] ?? "";
unset($_SESSION["thongbao_kh"], $_SESSION["loi_kh"]);

switch ($action) {

    case "xlthem":
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"] ?? "")) {
            $_SESSION["loi_kh"] = "Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn.";
            header("location:index.php");
            exit();
        }
        $hoten = trim($_POST["txthoten"] ?? "");
        $email = trim($_POST["txtemail"] ?? "");
        $sdt = trim($_POST["txtsdt"] ?? "");
        $diachi = trim($_POST["txtdiachi"] ?? "");
        $matkhau = trim($_POST["txtmatkhau"] ?? "");

        if ($hoten === "" || $email === "" || $sdt === "") {
            $loi = "Vui lòng nhập đầy đủ các thông tin bắt buộc (*).";
            $khach = ["hoten" => $hoten, "email" => $email, "sodienthoai" => $sdt, "diachimacdinh" => $diachi];
            include("form.php");
            break;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loi = "Địa chỉ email không đúng định dạng.";
            $khach = ["hoten" => $hoten, "email" => $email, "sodienthoai" => $sdt, "diachimacdinh" => $diachi];
            include("form.php");
            break;
        }

        if ($kh->kiemtratrungemail($email)) {
            $loi = "Email này đã được sử dụng bởi một tài khoản khác.";
            $khach = ["hoten" => $hoten, "email" => $email, "sodienthoai" => $sdt, "diachimacdinh" => $diachi];
            include("form.php");
            break;
        }

        try {
            $newId = $kh->themkhachhangadmin($hoten, $email, $sdt, $diachi, $matkhau);
            $_SESSION["thongbao_kh"] = "Đã thêm khách hàng mới thành công.";
            header("location:index.php?action=chitiet&id=" . $newId);
            exit();
        } catch (Exception $e) {
            $loi = "Không thể thêm khách hàng: " . $e->getMessage();
            $khach = ["hoten" => $hoten, "email" => $email, "sodienthoai" => $sdt, "diachimacdinh" => $diachi];
            include("form.php");
            break;
        }

    case "xlsua":
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"] ?? "")) {
            $_SESSION["loi_kh"] = "Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn.";
            header("location:index.php");
            exit();
        }
        $id = (int)($_POST["id"] ?? 0);
        $hoten = trim($_POST["txthoten"] ?? "");
        $email = trim($_POST["txtemail"] ?? "");
        $sdt = trim($_POST["txtsdt"] ?? "");
        $diachi = trim($_POST["txtdiachi"] ?? "");
        $trangthai = (int)($_POST["opttrangthai"] ?? 1);
        $matkhau = trim($_POST["txtmatkhau"] ?? "");

        if ($id <= 0 || $hoten === "" || $email === "" || $sdt === "") {
            $loi = "Vui lòng nhập đầy đủ các thông tin bắt buộc (*).";
            $khach = $kh->laythongtinkhachhangadmin($id) ?: [];
            $khach["hoten"] = $hoten;
            $khach["email"] = $email;
            $khach["sodienthoai"] = $sdt;
            $khach["diachimacdinh"] = $diachi;
            $khach["trangthai"] = $trangthai;
            include("form.php");
            break;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loi = "Địa chỉ email không đúng định dạng.";
            $khach = $kh->laythongtinkhachhangadmin($id) ?: [];
            include("form.php");
            break;
        }

        if ($kh->kiemtratrungemail($email, $id)) {
            $loi = "Email này đã được sử dụng bởi một tài khoản khác.";
            $khach = $kh->laythongtinkhachhangadmin($id) ?: [];
            include("form.php");
            break;
        }

        try {
            $kh->suakhachhangadmin($id, $hoten, $email, $sdt, $diachi, $trangthai, $matkhau);
            $_SESSION["thongbao_kh"] = "Đã cập nhật hồ sơ khách hàng thành công.";
            header("location:index.php?action=chitiet&id=" . $id);
            exit();
        } catch (Exception $e) {
            $loi = "Không thể cập nhật hồ sơ: " . $e->getMessage();
            $khach = $kh->laythongtinkhachhangadmin($id) ?: [];
            include("form.php");
            break;
        }

    case "doitrangthai":
        $id = (int)($_GET["id"] ?? 0);
        $tt = (int)($_GET["tt"] ?? 1);
        if ($id > 0) {
            $kh->doitrangthaikhachhang($id, $tt);
            $_SESSION["thongbao_kh"] = ($tt === 1) ? "Đã mở khóa tài khoản khách hàng." : "Đã khóa tài khoản khách hàng.";
        }
        $ref = $_SERVER["HTTP_REFERER"] ?? "index.php";
        header("location:" . $ref);
        exit();

    case "them":
        $khach = null;
        include("form.php");
        break;

    case "sua":
        $id = (int)($_GET["id"] ?? 0);
        $khach = $kh->laythongtinkhachhangadmin($id);
        if (!$khach) {
            $_SESSION["loi_kh"] = "Không tìm thấy khách hàng.";
            header("location:index.php");
            exit();
        }
        include("form.php");
        break;

    case "chitiet":
        $id = (int)($_GET["id"] ?? 0);
        $khach = $kh->laythongtinkhachhangadmin($id);
        if (!$khach) {
            $_SESSION["loi_kh"] = "Không tìm thấy khách hàng yêu cầu.";
            header("location:index.php");
            exit();
        }
        $dsdiachi = $kh->laydanhsachdiachi($id);
        $dsdonhang = $kh->laylichsudonhang($id);
        $nhantt = [0 => "Đã hủy", 1 => "Mới đặt", 2 => "Đã xác nhận", 3 => "Đang giao", 4 => "Hoàn tất"];
        $mautt = [
            1 => 'background: #fffbeb; color: #b45309; border: 1px solid #fde68a;',
            2 => 'background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;',
            3 => 'background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;',
            4 => 'background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;',
            0 => 'background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb;'
        ];
        include("detail.php");
        break;

    default:
        $tukhoa = trim($_GET["tukhoa"] ?? "");
        $trang = max(1, (int)($_GET["trang"] ?? 1));
        $moitrang = 15;
        $tongso = $kh->demkhachhangadmin($tukhoa);
        $sotrang = max(1, (int)ceil($tongso / $moitrang));
        $trang = min($sotrang, $trang);
        $dskhachhang = $kh->laydanhsachkhachhangadmin($tukhoa, $trang, $moitrang);
        $thongke = $kh->thongkepanel();
        include("main.php");
        break;
}

