<?php
// admin/qldonhang/index.php
// Bộ điều khiển quản lý đơn hàng: xem danh sách, xem chi tiết, chuyển trạng thái, hủy đơn (hoàn ml vào kho).
//   PHẦN 1: thao tác ghi (chỉ nhận POST)
//   PHẦN 2: lấy dữ liệu và include view

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Phải đăng nhập và là quản trị (1) hoặc nhân viên (2), khách hàng (3) không được vào
if (!isset($_SESSION["nguoidung"]) || !in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2])) {
    header("location:../ktnguoidung/index.php");
    exit();
}

require("../../model/database.php");
require("../../model/donhang.php");

// ---------- hàm phụ dùng trong các view ----------
function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}
function ml($x) {
    return rtrim(rtrim(number_format((float)$x, 1, ".", ""), "0"), ".");
}
function tien($x) {
    return number_format((float)$x, 0, ",", ".") . "đ";
}

// Tên và màu của từng trạng thái
$nhantt = [0 => "Đã hủy", 1 => "Mới đặt", 2 => "Đã xác nhận", 3 => "Đang giao", 4 => "Hoàn tất"];
$mautt = [0 => "secondary", 1 => "warning", 2 => "info", 3 => "primary", 4 => "success"];
// Nút chuyển sang bước kế tiếp: [trạng thái hiện tại => [trạng thái mới, chữ trên nút]]
$buoctiep = [1 => [2, "Xác nhận đơn"], 2 => [3, "Giao hàng"], 3 => [4, "Hoàn tất"]];

$dh = new DONHANG();

$action = $_POST["action"] ?? $_GET["action"] ?? "xem";
$id = (int)($_POST["id"] ?? $_GET["id"] ?? 0);
$thongbao = "";
$loi = "";

$thaotacghi = ["doitrangthai", "huy"];
if (in_array($action, $thaotacghi) && $_SERVER["REQUEST_METHOD"] !== "POST") {
    $action = "xem";
}

// =====================================================================
// PHẦN 1: THAO TÁC GHI
// =====================================================================
switch ($action) {

    case "doitrangthai":
        try {
            $dh->doitrangthai($id, $_POST["trangthaimoi"] ?? 0);
            $thongbao = "Đã chuyển đơn sang trạng thái mới.";
        } catch (PDOException $e) {
            $loi = "Hệ thống đang bận, vui lòng thử lại.";
        } catch (Exception $e) {
            $loi = $e->getMessage();
        }
        $action = "chitiet";
        break;

    case "huy":
        try {
            $dh->huydonhang($id);
            $thongbao = "Đã hủy đơn và hoàn lại số ml vào kho.";
        } catch (PDOException $e) {
            $loi = "Hệ thống đang bận, vui lòng thử lại.";
        } catch (Exception $e) {
            $loi = $e->getMessage();
        }
        $action = "chitiet";
        break;
}

// =====================================================================
// PHẦN 2: HIỂN THỊ
// =====================================================================
switch ($action) {

    case "chitiet":
        $donhang = $dh->laydonhangadmin($id);
        if ($donhang) {
            $chitiet = $dh->laychitietdonhang($id);
            require_once("../../model/discoveryset.php");
            $dsModel = new DISCOVERYSET();
            $dsset_don = $dsModel->layChiTietSetTheoDonHang($id);
            include("detail.php");
            break;
        }
        $loi = "Không tìm thấy đơn hàng.";
        // không có đơn: rơi xuống hiển thị danh sách

    default:
        $tt = (isset($_GET["tt"]) && $_GET["tt"] !== "") ? (int)$_GET["tt"] : -1;
        if ($tt < 0 || $tt > 4) {
            $tt = -1;
        }
        $moitrang = 15;
        $tongso = $dh->demdonhang($tt);
        $sotrang = max(1, (int)ceil($tongso / $moitrang));
        $trang = min($sotrang, max(1, (int)($_GET["trang"] ?? 1)));
        $dsdon = $dh->laydanhsachdonhang($tt, $trang, $moitrang);
        $demtheott = $dh->demtheotrangthai();
        include("main.php");
        break;
}
?>
