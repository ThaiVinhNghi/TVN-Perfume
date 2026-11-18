<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require("../../model/database.php");
require("../../model/nguoidung.php");

if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
    }
}

$action = $_REQUEST["action"] ?? "macdinh";
$nd = new NGUOIDUNG();

switch ($action) {
    case "macdinh":
        $nhanvien = $nd->laydanhsachnhanvien();
        $thongke = $nd->thongkenhanvien();
        include("main.php");
        break;

    case "them":
        include("addform.php");
        break;

    case "xlthem":
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"] ?? "")) {
            $msg_error = "Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn.";
            include("addform.php");
            break;
        }

        $email = trim($_POST["txtemail"] ?? "");
        $matkhau = $_POST["txtmatkhau"] ?? "";
        $sodt = trim($_POST["txtsodt"] ?? "");
        $hoten = trim($_POST["txthoten"] ?? "");
        $loai = (int)($_POST["optloai"] ?? 2);
        if (!in_array($loai, [1, 2], true)) {
            $loai = 2;
        }

        if ($email === "" || $matkhau === "" || $hoten === "") {
            $msg_error = "Vui lòng điền đầy đủ các trường bắt buộc.";
            include("addform.php");
        } elseif (strlen($matkhau) < 6) {
            $msg_error = "Mật khẩu khởi tạo phải có ít nhất 6 ký tự.";
            include("addform.php");
        } elseif ($nd->kiemtratrung($email, $sodt)) {
            $msg_error = "Email hoặc Số điện thoại này đã được sử dụng!";
            include("addform.php");
        } else {
            $nd->themnguoidung($email, $matkhau, $sodt, $hoten, $loai);
            header("Location: index.php");
            exit();
        }
        break;

    case "khoa":
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"] ?? "")) {
            header("Location: index.php");
            exit();
        }
        $id = (int)($_POST["id"] ?? 0);
        $trangthai = (int)($_POST["trangthai"] ?? 0);
        $currentUserId = (int)($_SESSION["nguoidung"]["id"] ?? 0);
        if ($id > 0 && $id !== $currentUserId) {
            $nd->doitrangthai($id, $trangthai === 1 ? 1 : 0);
        }
        header("Location: index.php");
        exit();
        break;

    case "doiloai":
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"] ?? "")) {
            header("Location: index.php");
            exit();
        }
        $email = trim($_POST["email"] ?? "");
        $loai = (int)($_POST["loai"] ?? 2);
        $currentUserId = (int)($_SESSION["nguoidung"]["id"] ?? 0);
        $uInfo = $nd->laythongtinnguoidung($email);
        if ($uInfo && (int)$uInfo["id"] !== $currentUserId && in_array($loai, [1, 2], true)) {
            $nd->doiloainguoidung($email, $loai);
        }
        header("Location: index.php");
        exit();
        break;

    default:
        $nhanvien = $nd->laydanhsachnhanvien();
        $thongke = $nd->thongkenhanvien();
        include("main.php");
        break;
}
