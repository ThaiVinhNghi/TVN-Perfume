<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/banner.php");
require_once("../../model/nhatky.php");

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
    }
}

$bnModel = new BANNER();
$action = $_REQUEST['action'] ?? 'xem';
$thongbao = $_GET['msg'] ?? '';
$loi = '';

if ($action === 'doitrangthai') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $bnModel->doiTrangThai($id);
        NHATKY::ghiLog('he-thong', 'Đổi trạng thái hiển thị banner ID: ' . $id);
    }
    header("location:index.php?msg=doitrangthai_thanhcong");
    exit();
}

if ($action === 'xoa') {
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($id > 0) {
        $bnModel->xoaBanner($id);
        NHATKY::ghiLog('he-thong', 'Xóa banner quảng cáo ID: ' . $id);
    }
    header("location:index.php?msg=xoa_thanhcong");
    exit();
}

if ($action === 'xulythem' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $tieude = trim($_POST['tieude'] ?? '');
    $phude = trim($_POST['phude'] ?? '');
    $lienket = trim($_POST['lienket'] ?? '');
    $vitri = $_POST['vitri'] ?? 'slider_chinh';
    $thutuhienthi = (int)($_POST['thutuhienthi'] ?? 0);
    $trangthai = isset($_POST['trangthai']) ? 1 : 0;
    $hinhanh = '';

    if (isset($_FILES['file_hinhanh']) && $_FILES['file_hinhanh']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['file_hinhanh'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext, $allowed, true)) {
            $tenFile = 'banner_' . time() . '_' . uniqid() . '.' . $ext;
            $thuMuc = '../../images/carousel/';
            if (!is_dir($thuMuc)) {
                mkdir($thuMuc, 0777, true);
            }
            if (move_uploaded_file($file['tmp_name'], $thuMuc . $tenFile)) {
                $hinhanh = 'carousel/' . $tenFile;
            }
        }
    }

    if ($hinhanh === '') {
        $hinhanh = trim($_POST['hinhanh_url'] ?? '');
    }

    if ($tieude === '' || $hinhanh === '') {
        $loi = 'Vui lòng nhập tiêu đề banner và tải lên hoặc điền đường dẫn hình ảnh.';
        $banner = $_POST;
        include("form.php");
        exit();
    }

    $bnModel->themBanner($tieude, $phude, $hinhanh, $lienket, $vitri, $thutuhienthi, $trangthai);
    NHATKY::ghiLog('he-thong', 'Thêm mới banner: ' . $tieude . ' (Vị trí: ' . $vitri . ')');
    header("location:index.php?msg=them_thanhcong");
    exit();
}

if ($action === 'xulysua' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $tieude = trim($_POST['tieude'] ?? '');
    $phude = trim($_POST['phude'] ?? '');
    $lienket = trim($_POST['lienket'] ?? '');
    $vitri = $_POST['vitri'] ?? 'slider_chinh';
    $thutuhienthi = (int)($_POST['thutuhienthi'] ?? 0);
    $trangthai = isset($_POST['trangthai']) ? 1 : 0;
    $hinhanh = trim($_POST['hinhanh_cu'] ?? '');

    if (isset($_FILES['file_hinhanh']) && $_FILES['file_hinhanh']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['file_hinhanh'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext, $allowed, true)) {
            $tenFile = 'banner_' . time() . '_' . uniqid() . '.' . $ext;
            $thuMuc = '../../images/carousel/';
            if (!is_dir($thuMuc)) {
                mkdir($thuMuc, 0777, true);
            }
            if (move_uploaded_file($file['tmp_name'], $thuMuc . $tenFile)) {
                $hinhanh = 'carousel/' . $tenFile;
            }
        }
    }

    if (!empty($_POST['hinhanh_url'])) {
        $hinhanh = trim($_POST['hinhanh_url']);
    }

    if ($id <= 0 || $tieude === '' || $hinhanh === '') {
        $loi = 'Vui lòng kiểm tra lại tiêu đề và hình ảnh của banner.';
        $banner = $_POST;
        include("form.php");
        exit();
    }

    $bnModel->capNhatBanner($id, $tieude, $phude, $hinhanh, $lienket, $vitri, $thutuhienthi, $trangthai);
    NHATKY::ghiLog('he-thong', 'Cập nhật banner ID: ' . $id . ' (' . $tieude . ')');
    header("location:index.php?msg=sua_thanhcong");
    exit();
}

if ($action === 'them') {
    $banner = [
        'id' => 0,
        'tieude' => '',
        'phude' => '',
        'hinhanh' => '',
        'lienket' => 'index.php?action=group',
        'vitri' => 'slider_chinh',
        'thutuhienthi' => 0,
        'trangthai' => 1
    ];
    include("form.php");
    exit();
}

if ($action === 'sua') {
    $id = (int)($_GET['id'] ?? 0);
    $banner = $bnModel->layBannerTheoId($id);
    if (!$banner) {
        header("location:index.php?msg=khong_tim_thay");
        exit();
    }
    include("form.php");
    exit();
}

$vitri = $_GET['vitri'] ?? '';
$trangthai = $_GET['trangthai'] ?? '';
$danhsach = $bnModel->layDanhSachBanner($vitri, $trangthai);

$tongbanner = count($danhsach);
$danghienthi = 0;
foreach ($danhsach as $b) {
    if ((int)$b['trangthai'] === 1) {
        $danghienthi++;
    }
}

include("main.php");

