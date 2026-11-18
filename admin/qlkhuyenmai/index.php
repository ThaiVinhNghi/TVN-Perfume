<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/khuyenmai.php");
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

$kmModel = new KHUYENMAI();
$action = $_REQUEST['action'] ?? 'xem';
$thongbao = $_GET['msg'] ?? '';
$loi = '';

if ($action === 'doitrangthai') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $kmModel->doiTrangThai($id);
        NHATKY::ghiLog('he-thong', 'Đổi trạng thái mã khuyến mãi ID: ' . $id);
    }
    header("location:index.php?msg=doitrangthai_thanhcong");
    exit();
}

if ($action === 'xoa') {
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($id > 0) {
        $kmModel->xoaKhuyenMai($id);
        NHATKY::ghiLog('he-thong', 'Xóa mã khuyến mãi ID: ' . $id);
    }
    header("location:index.php?msg=xoa_thanhcong");
    exit();
}

if ($action === 'xulythem' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $makm = strtoupper(trim($_POST['makm'] ?? ''));
    $tenkm = trim($_POST['tenkm'] ?? '');
    $mota = trim($_POST['mota'] ?? '');
    $loai = $_POST['loai'] ?? 'phantram';
    $giatri = (float)($_POST['giatri'] ?? 0);
    $giamtoida = (float)($_POST['giamtoida'] ?? 0);
    $dontoithieu = (float)($_POST['dontoithieu'] ?? 0);
    $soluong = (int)($_POST['soluong'] ?? 100);
    $ngaybatdau = $_POST['ngaybatdau'] ?? date('Y-m-d H:i:s');
    $ngayketthuc = $_POST['ngayketthuc'] ?? date('Y-m-d H:i:s', strtotime('+30 days'));
    $trangthai = isset($_POST['trangthai']) ? 1 : 0;

    if ($makm === '' || $tenkm === '' || $giatri <= 0) {
        $loi = 'Vui lòng điền đầy đủ mã KM, tên chương trình và giá trị ưu đãi hợp lệ.';
        $km = $_POST;
        include("form.php");
        exit();
    }

    $tontai = $kmModel->layKhuyenMaiTheoMa($makm);
    if ($tontai) {
        $loi = 'Mã khuyến mãi "' . h($makm) . '" đã tồn tại trên hệ thống.';
        $km = $_POST;
        include("form.php");
        exit();
    }

    $kmModel->themKhuyenMai($makm, $tenkm, $mota, $loai, $giatri, $giamtoida, $dontoithieu, $soluong, $ngaybatdau, $ngayketthuc, $trangthai);
    NHATKY::ghiLog('he-thong', 'Tạo mới mã khuyến mãi: ' . $makm . ' (' . $tenkm . ')');
    header("location:index.php?msg=them_thanhcong");
    exit();
}

if ($action === 'xulysua' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $makm = strtoupper(trim($_POST['makm'] ?? ''));
    $tenkm = trim($_POST['tenkm'] ?? '');
    $mota = trim($_POST['mota'] ?? '');
    $loai = $_POST['loai'] ?? 'phantram';
    $giatri = (float)($_POST['giatri'] ?? 0);
    $giamtoida = (float)($_POST['giamtoida'] ?? 0);
    $dontoithieu = (float)($_POST['dontoithieu'] ?? 0);
    $soluong = (int)($_POST['soluong'] ?? 100);
    $ngaybatdau = $_POST['ngaybatdau'] ?? date('Y-m-d H:i:s');
    $ngayketthuc = $_POST['ngayketthuc'] ?? date('Y-m-d H:i:s', strtotime('+30 days'));
    $trangthai = isset($_POST['trangthai']) ? 1 : 0;

    if ($id <= 0 || $makm === '' || $tenkm === '' || $giatri <= 0) {
        $loi = 'Vui lòng kiểm tra lại thông tin mã khuyến mãi.';
        $km = $_POST;
        include("form.php");
        exit();
    }

    $tontai = $kmModel->layKhuyenMaiTheoMa($makm);
    if ($tontai && (int)$tontai['id'] !== $id) {
        $loi = 'Mã khuyến mãi "' . h($makm) . '" đã được sử dụng bởi chương trình khác.';
        $km = $_POST;
        include("form.php");
        exit();
    }

    $kmModel->capNhatKhuyenMai($id, $makm, $tenkm, $mota, $loai, $giatri, $giamtoida, $dontoithieu, $soluong, $ngaybatdau, $ngayketthuc, $trangthai);
    NHATKY::ghiLog('he-thong', 'Cập nhật mã khuyến mãi ID: ' . $id . ' (' . $makm . ')');
    header("location:index.php?msg=sua_thanhcong");
    exit();
}

if ($action === 'them') {
    $km = [
        'id' => 0,
        'makm' => '',
        'tenkm' => '',
        'mota' => '',
        'loai' => 'phantram',
        'giatri' => 10,
        'giamtoida' => 100000,
        'dontoithieu' => 500000,
        'soluong' => 100,
        'dasudung' => 0,
        'ngaybatdau' => date('Y-m-d H:i'),
        'ngayketthuc' => date('Y-m-d H:i', strtotime('+30 days')),
        'trangthai' => 1
    ];
    include("form.php");
    exit();
}

if ($action === 'sua') {
    $id = (int)($_GET['id'] ?? 0);
    $km = $kmModel->layKhuyenMaiTheoId($id);
    if (!$km) {
        header("location:index.php?msg=khong_tim_thay");
        exit();
    }
    include("form.php");
    exit();
}

$tukhoa = trim($_GET['tukhoa'] ?? '');
$trangthai = $_GET['trangthai'] ?? '';
$danhsach = $kmModel->layDanhSachKhuyenMai($tukhoa, $trangthai);

$tongchuongtrinh = count($danhsach);
$dangchay = 0;
$dasudungtong = 0;
foreach ($danhsach as $item) {
    if ((int)$item['trangthai'] === 1 && date('Y-m-d H:i:s') <= $item['ngayketthuc'] && date('Y-m-d H:i:s') >= $item['ngaybatdau']) {
        $dangchay++;
    }
    $dasudungtong += (int)$item['dasudung'];
}

include("main.php");

