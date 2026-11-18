<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/cauhinh.php");
require_once("../../model/nhatky.php");

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
    }
}

$chModel = new CAUHINH();
$action = $_POST['action'] ?? $_GET['action'] ?? 'xem';
$thongbao = $_GET['msg'] ?? '';
$loi = '';

if ($action === 'luu' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $cauhinhPost = $_POST['cauhinh'] ?? [];
    if (!empty($cauhinhPost) && is_array($cauhinhPost)) {
        $chModel->capNhatCauHinh($cauhinhPost);
        NHATKY::ghiLog('he-thong', 'Cập nhật cấu hình toàn diện hệ thống website');
        header("location:index.php?msg=luu_thanhcong");
        exit();
    }
}

$cauhinh = $chModel->layTatCaCauHinh();
include("main.php");

