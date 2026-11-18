<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/thongke.php");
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
if (!function_exists('ml')) {
    function ml($x) {
        return rtrim(rtrim(number_format((float)$x, 1, ".", ""), "0"), ".");
    }
}

$tk = new THONGKE();

$tongquan = $tk->tongquan();
$doanhthuthuan = $tk->layDoanhThuThuan();
$bieudothang = $tk->doanhthutheothang();
$tyledondathang = $tk->tyledondathang();
$topbanchay = $tk->topbanchay(6);
$topnhomhuong = $tk->topnhomhuong(5);
$canhbaotonkho = $tk->canhbaotonkho(25.0);
$phuongthuctt = $tk->thongKePhuongThucThanhToan();
$topkhachhang = $tk->topKhachHangChiTieu(5);

include("main.php");
?>

