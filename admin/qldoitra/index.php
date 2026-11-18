<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["nguoidung"]) || !in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2], true)) {
    header("location:../ktnguoidung/index.php");
    exit();
}

require_once("../../model/database.php");
require_once("../../model/doitra.php");
require_once("../../model/donhang.php");
require_once("../../model/nhatky.php");

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
    }
}
if (!function_exists('ml')) {
    function ml($x) {
        return rtrim(rtrim(number_format((float)$x, 1, ".", ""), "0"), ".");
    }
}
if (!function_exists('tien')) {
    function tien($x) {
        return number_format((float)$x, 0, ",", ".") . "đ";
    }
}

$dt = new DOITRA();
$action = $_POST["action"] ?? $_GET["action"] ?? "macdinh";
$thongbao = $_SESSION["thongbao_dt"] ?? "";
$loi = $_SESSION["loi_dt"] ?? "";
unset($_SESSION["thongbao_dt"], $_SESSION["loi_dt"]);

switch ($action) {

    case "duyet":
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:index.php");
            exit();
        }
        $id = (int)($_POST["id"] ?? 0);
        $adminId = $_SESSION["nguoidung"]["id"] ?? null;
        $adminHoten = $_SESSION["nguoidung"]["hoten"] ?? "Quản trị viên";
        $dataKiemTra = $dt->layChiTietDayDu($id);
        if ($dataKiemTra && !empty($dataKiemTra["yeucau"])) {
            $yck = $dataKiemTra["yeucau"];
            if ($yck["loaiyeucau"] === "Đổi hàng" && !empty($yck["mauchietmoi_id"])) {
                $mlCanDoi = (float)($yck["dungtich_moi"] ?? 0) * (int)$yck["soluongmoi"];
                $mlHienTai = (float)($yck["dungtichconlai_moi"] ?? 0);
                if ($mlHienTai < $mlCanDoi) {
                    $_SESSION["loi_dt"] = "Chai gốc mới chỉ còn " . ml($mlHienTai) . " ml, không đủ để đổi quy cách này (cần " . ml($mlCanDoi) . " ml)!";
                    header("location:index.php?action=chitiet&id=" . $id);
                    exit();
                }
            }
        }
        try {
            $dt->duyetDoiTra($id, $adminId, $adminHoten);
            $_SESSION["thongbao_dt"] = "Đã duyệt yêu cầu #" . $id . " thành công! Kho ml và chênh lệch tiền đã được cập nhật.";
        } catch (Exception $e) {
            $_SESSION["loi_dt"] = $e->getMessage();
        }
        header("location:index.php?action=chitiet&id=" . $id);
        exit();

    case "tuchoi":
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:index.php");
            exit();
        }
        $id = (int)($_POST["id"] ?? 0);
        $lydo = trim($_POST["lydo"] ?? "Không đủ điều kiện đổi trả theo chính sách cửa hàng");
        $adminId = $_SESSION["nguoidung"]["id"] ?? null;
        $adminHoten = $_SESSION["nguoidung"]["hoten"] ?? "Quản trị viên";
        try {
            $dt->tuchoiDoiTra($id, $lydo, $adminId, $adminHoten);
            $_SESSION["thongbao_dt"] = "Đã từ chối yêu cầu đổi trả #" . $id . ".";
        } catch (Exception $e) {
            $_SESSION["loi_dt"] = "Không thể từ chối yêu cầu: " . $e->getMessage();
        }
        header("location:index.php?action=chitiet&id=" . $id);
        exit();

    case "chitiet":
        $id = (int)($_GET["id"] ?? 0);
        $data = $dt->layChiTietDayDu($id);
        if (!$data || empty($data["yeucau"])) {
            $_SESSION["loi_dt"] = "Không tìm thấy yêu cầu đổi trả #" . $id;
            header("location:index.php");
            exit();
        }
        $yeucau = $data["yeucau"];
        $dsCu = $data["dsCu"];
        include("detail.php");
        break;

    case "macdinh":
    default:
        $tt = trim($_GET["tt"] ?? "");
        $loai = trim($_GET["loai"] ?? "");
        $tukhoa = trim($_GET["tukhoa"] ?? "");

        $thongke = $dt->thongKeTongQuan();
        $dsYeuCau = $dt->layDanhSach($tt, $loai, $tukhoa);
        include("main.php");
        break;
}
?>
