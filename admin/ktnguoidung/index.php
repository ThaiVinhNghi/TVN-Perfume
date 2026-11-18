<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require("../../model/database.php");
require("../../model/nguoidung.php");

$isLogin = isset($_SESSION["nguoidung"]);

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if (isset($_REQUEST["action"])) {
    $action = $_REQUEST["action"];
} elseif ($isLogin == FALSE) {
    $action = "dangnhap";
} else {
    $action = "macdinh";
}

$nd = new NGUOIDUNG();

switch ($action) {
    case "macdinh":
        if (!$isLogin || !in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2], true)) {
            header("location:index.php?action=dangnhap");
            exit();
        }
        require_once("../../model/thongke.php");
        $tk = new THONGKE();
        $tongquan = $tk->tongquan();
        $doanhthuthang = $tk->doanhthutheothang();
        $tyledon = $tk->tyledondathang();
        $topbanchay = $tk->topbanchay(5);
        $topnhom = $tk->topnhomhuong(5);
        $canhbaokho = $tk->canhbaotonkho(15.0);
        include("main.php");
        break;
    case "dangnhap":
        if ($isLogin && in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2], true)) {
            header("location:index.php?action=macdinh");
            exit();
        }
        include("login.php");
        break;
    case "xldangnhap":
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:index.php?action=dangnhap");
            exit();
        }
        $email = trim($_POST["txtemail"] ?? "");
        $matkhau = $_POST["txtmatkhau"] ?? "";
        if ($nd->kiemtranguoidunghople($email, $matkhau) == TRUE) {
            $user = $nd->laythongtinnguoidung($email);
            if ((int)($user["loai"] ?? 0) === 3) {
                $tb = "Tài khoản khách hàng không có quyền truy cập trang quản trị!";
                include("login.php");
                break;
            }
            if ((int)($user["trangthai"] ?? 0) !== 1) {
                $tb = "Tài khoản đã bị tạm khóa!";
                include("login.php");
                break;
            }
            // Regenerate session id to prevent session fixation
            session_regenerate_id(true);
            $_SESSION["nguoidung"] = $user;
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
            header("location:index.php?action=macdinh");
            exit();
        } else {
            $tb = "Đăng nhập không thành công! Vui lòng kiểm tra email hoặc mật khẩu.";
            include("login.php");
        }
        break;
    case "dangxuat":
        unset($_SESSION["nguoidung"]);
        session_destroy();
        header("location:index.php?action=dangnhap");
        exit();
        break;
    case "hoso":
        if (!$isLogin) {
            header("location:index.php?action=dangnhap");
            exit();
        }
        include("profile.php");
        break;
    case "xlhoso":
        if (!$isLogin) {
            header("location:index.php?action=dangnhap");
            exit();
        }
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"] ?? "")) {
            $msg_error = "Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn.";
            include("profile.php");
            break;
        }

        $mand = (int)$_SESSION["nguoidung"]["id"];
        $email = trim($_POST["txtemail"] ?? "");
        $sodt = trim($_POST["txtdienthoai"] ?? "");
        $hoten = trim($_POST["txthoten"] ?? "");
        $hinhanh = $_SESSION["nguoidung"]["hinhanh"] ?? "";

        if (isset($_FILES["fhinh"]) && $_FILES["fhinh"]["error"] !== UPLOAD_ERR_NO_FILE) {
            $tep = $_FILES["fhinh"];
            if ($tep["error"] === UPLOAD_ERR_OK) {
                $duoi = strtolower(pathinfo($tep["name"] ?? "", PATHINFO_EXTENSION));
                $choPhep = ["jpg", "jpeg", "png", "webp"];
                $mime = mime_content_type($tep["tmp_name"]) ?: "";
                $mimeChoPhep = ["image/jpeg", "image/png", "image/webp"];
                $kichThuoc = (int)($tep["size"] ?? 0);
                $kichThuocAnh = @getimagesize($tep["tmp_name"]);

                if (in_array($duoi, $choPhep, true) && in_array($mime, $mimeChoPhep, true) &&
                    $kichThuoc <= 2 * 1024 * 1024 && $kichThuocAnh !== false) {
                    $thumuc = "../../images/users";
                    if (!is_dir($thumuc)) {
                        @mkdir($thumuc, 0755, true);
                    }
                    $tenmoi = "user_" . bin2hex(random_bytes(8)) . "." . $duoi;
                    if (move_uploaded_file($tep["tmp_name"], $thumuc . "/" . $tenmoi)) {
                        if (!empty($hinhanh) && $hinhanh !== "user.png" && file_exists($thumuc . "/" . $hinhanh)) {
                            @unlink($thumuc . "/" . $hinhanh);
                        }
                        $hinhanh = $tenmoi;
                    }
                }
            }
        }

        $nd->capnhatnguoidung($mand, $email, $sodt, $hoten, $hinhanh);
        $_SESSION["nguoidung"] = $nd->laythongtinnguoidung($email);
        $msg_success = "Cập nhật hồ sơ thành công!";
        include("profile.php");
        break;
    case "matkhau":
        if (!$isLogin) {
            header("location:index.php?action=dangnhap");
            exit();
        }
        include("changepassword.php");
        break;
    case "xldoimatkhau":
        if (!$isLogin) {
            header("location:index.php?action=dangnhap");
            exit();
        }
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"] ?? "")) {
            $msg_error = "Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn.";
            include("changepassword.php");
            break;
        }

        $email = $_SESSION["nguoidung"]["email"];
        $matkhaucu = $_POST["txtmatkhaucu"] ?? "";
        $matkhaumoi = $_POST["txtmatkhaumoi"] ?? "";
        $xacnhanmatkhau = $_POST["txtxacnhanmatkhau"] ?? "";
        
        if ($nd->kiemtranguoidunghople($email, $matkhaucu) == FALSE) {
            $msg_error = "Mật khẩu hiện tại không chính xác!";
            include("changepassword.php");
        } elseif (strlen($matkhaumoi) < 6) {
            $msg_error = "Mật khẩu mới phải có ít nhất 6 ký tự!";
            include("changepassword.php");
        } elseif ($matkhaumoi !== $xacnhanmatkhau) {
            $msg_error = "Mật khẩu mới và mật khẩu xác nhận không trùng khớp!";
            include("changepassword.php");
        } else {
            $nd->doimatkhau($email, $matkhaumoi);
            $msg_success = "Đổi mật khẩu thành công!";
            include("changepassword.php");
        }
        break;
    default:
        break;
}
