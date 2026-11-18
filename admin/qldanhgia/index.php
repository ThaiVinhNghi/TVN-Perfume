<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["nguoidung"]) || !in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2], true)) {
    header("location:../ktnguoidung/index.php");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/danhgia.php");
require_once("../../model/nhatky.php");

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
    }
}
if (!function_exists('tien')) {
    function tien($x) {
        return number_format((float)$x, 0, ",", ".") . "đ";
    }
}

$dg = new DANHGIA();
$action = $_POST["action"] ?? $_GET["action"] ?? "macdinh";
$thongbao = $_SESSION["thongbao_dg"] ?? "";
$loi = $_SESSION["loi_dg"] ?? "";
unset($_SESSION["thongbao_dg"], $_SESSION["loi_dg"]);

$adminId = $_SESSION["nguoidung"]["id"] ?? null;
$adminHoten = $_SESSION["nguoidung"]["hoten"] ?? "Quản trị viên";

switch ($action) {

    case "doitrangthai":
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:index.php");
            exit();
        }
        $id = (int)($_POST["id"] ?? 0);
        $ttMoi = (int)($_POST["trangthaimoi"] ?? 1);
        try {
            $dg->doiTrangThai($id, $ttMoi);
            $trangThaiStr = ($ttMoi === 1) ? "Hiển thị công khai" : "Ẩn khỏi website";
            NHATKY::ghi($adminId, $adminHoten, "Đổi trạng thái đánh giá", "Đánh giá #$id chuyển sang: $trangThaiStr", "he-thong");
            $_SESSION["thongbao_dg"] = "Đã cập nhật trạng thái đánh giá #$id thành $trangThaiStr.";
        } catch (Exception $e) {
            $_SESSION["loi_dg"] = "Không thể cập nhật trạng thái: " . $e->getMessage();
        }
        header("location:index.php");
        exit();

    case "xoa":
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:index.php");
            exit();
        }
        $id = (int)($_POST["id"] ?? 0);
        try {
            $dg->xoaDanhGia($id);
            NHATKY::ghi($adminId, $adminHoten, "Xóa đánh giá", "Xóa vĩnh viễn đánh giá #$id", "he-thong");
            $_SESSION["thongbao_dg"] = "Đã xóa vĩnh viễn đánh giá #$id.";
        } catch (Exception $e) {
            $_SESSION["loi_dg"] = "Không thể xóa đánh giá: " . $e->getMessage();
        }
        header("location:index.php");
        exit();

    case "macdinh":
    default:
        $tt = isset($_GET["tt"]) && $_GET["tt"] !== "" ? (int)$_GET["tt"] : -1;
        $sao = isset($_GET["sao"]) && $_GET["sao"] !== "" ? (int)$_GET["sao"] : -1;
        $tukhoa = trim($_GET["tukhoa"] ?? "");
        $trang = max(1, (int)($_GET["trang"] ?? 1));
        $moitrang = 12;

        $thongke = $dg->thongKeTongQuanAdmin();
        $tongdong = $dg->demDanhSachAdmin($tt, $sao, $tukhoa);
        $sotrang = max(1, (int)ceil($tongdong / $moitrang));
        if ($trang > $sotrang) {
            $trang = $sotrang;
        }

        $dsDanhGia = $dg->layDanhSachAdmin($tt, $sao, $tukhoa, $trang, $moitrang);
        include("main.php");
        break;
}
?>

