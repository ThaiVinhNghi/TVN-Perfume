<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/nhatky.php");

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
    }
}

$nk = new NHATKY();
$action = $_POST["action"] ?? $_GET["action"] ?? "macdinh";
$thongbao = $_SESSION["thongbao_nk"] ?? "";
$loi = $_SESSION["loi_nk"] ?? "";
unset($_SESSION["thongbao_nk"], $_SESSION["loi_nk"]);

$adminId = $_SESSION["nguoidung"]["id"] ?? null;
$adminHoten = $_SESSION["nguoidung"]["hoten"] ?? "Quản trị viên";
$isRoot = ((int)($_SESSION["nguoidung"]["loai"] ?? 0) === 1);

switch ($action) {

    case "dondep":
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:index.php");
            exit();
        }
        if (!$isRoot) {
            $_SESSION["loi_nk"] = "Chỉ Quản trị viên cấp cao (Root Admin) mới có quyền dọn dẹp nhật ký hệ thống.";
            header("location:index.php");
            exit();
        }
        $soNgay = max(7, (int)($_POST["songay"] ?? 30));
        try {
            $soDong = $nk->donDepLogCu($soNgay);
            NHATKY::ghi($adminId, $adminHoten, "Dọn dẹp nhật ký", "Đã dọn dẹp $soDong dòng nhật ký cũ hơn $soNgay ngày", "he-thong");
            $_SESSION["thongbao_nk"] = "Đã dọn dẹp thành công $soDong bản ghi nhật ký cũ hơn $soNgay ngày.";
        } catch (Exception $e) {
            $_SESSION["loi_nk"] = "Không thể dọn dẹp nhật ký: " . $e->getMessage();
        }
        header("location:index.php");
        exit();

    case "macdinh":
    default:
        $loai = trim($_GET["loai"] ?? "");
        $tukhoa = trim($_GET["tukhoa"] ?? "");
        $trang = max(1, (int)($_GET["trang"] ?? 1));
        $moitrang = 25;

        $thongke = $nk->thongKeTongQuan();
        $tongdong = $nk->demDanhSachAdmin($loai, $tukhoa);
        $sotrang = max(1, (int)ceil($tongdong / $moitrang));
        if ($trang > $sotrang) {
            $trang = $sotrang;
        }

        $dsNhatKy = $nk->layDanhSachAdmin($loai, $tukhoa, $trang, $moitrang);
        include("main.php");
        break;
}
?>

