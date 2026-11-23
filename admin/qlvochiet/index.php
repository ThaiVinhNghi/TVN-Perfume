<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require("../../model/database.php");
require("../../model/vochiet.php");
require("../../model/discoveryset.php");

if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}
function tien($x) {
    return number_format((float)$x, 0, ",", ".") . "đ";
}

$vc = new VOCHIET();
$dsModel = new DISCOVERYSET();
$thongbao = "";
$loi = "";

$action = $_POST["action"] ?? $_GET["action"] ?? "xem";

if ($action === "nhap" && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Yêu cầu không hợp lệ.");
    }
    $dungtich = (float)($_POST["dungtich"] ?? 0);
    $soluong = (int)($_POST["soluong"] ?? 0);
    if ($soluong > 0 && $dungtich > 0) {
        if ($vc->nhapthem($dungtich, $soluong)) {
            $thongbao = "Đã nhập thêm $soluong vỏ chiết loại " . rtrim(rtrim(number_format($dungtich, 1), "0"), ".") . " ml vào kho.";
        } else {
            $loi = "Không thể cập nhật số lượng.";
        }
    } else {
        $loi = "Số lượng nhập phải lớn hơn 0.";
    }
} elseif ($action === "nhaphop" && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Yêu cầu không hợp lệ.");
    }
    $hop_id = (int)($_POST["hopqua_id"] ?? 0);
    $soluong = (int)($_POST["soluong"] ?? 0);
    if ($soluong > 0 && $hop_id > 0) {
        if ($dsModel->nhapThemHopQua($hop_id, $soluong)) {
            $thongbao = "Đã nhập thêm $soluong hộp quà Discovery Set vào kho.";
        } else {
            $loi = "Không thể cập nhật số lượng hộp quà.";
        }
    } else {
        $loi = "Số lượng nhập phải lớn hơn 0.";
    }
}

$danhsach = $vc->laydanhsach();
$dshopqua = $dsModel->layDanhSachHopQua();
include("main.php");
?>

