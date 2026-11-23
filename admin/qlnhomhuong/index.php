<?php
// admin/qlnhomhuong/index.php
// Quản lý nhóm hương (Citrus, Woody, Floral...). Dùng chung một trang: danh sách, ô thêm ở trên,
// sửa trực tiếp trên dòng (giống qldanhmuc của bài mẫu).
//   PHẦN 1: thao tác ghi (chỉ nhận POST)
//   PHẦN 2: lấy dữ liệu và include view

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Phải đăng nhập và là quản trị (1) hoặc nhân viên (2)
if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

require("../../model/database.php");
require("../../model/nhomhuong.php");

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}

$nh = new NHOMHUONG();

$action = $_POST["action"] ?? $_GET["action"] ?? "xem";
$id = (int)($_POST["id"] ?? $_GET["id"] ?? 0);
$thongbao = "";
$loi = "";
$idsua = 0;              // dòng đang sửa (0 là không có dòng nào)
$tensua = null;          // chữ đang gõ trong dòng sửa khi gửi lỗi
$tenthem = "";           // chữ đang gõ trong ô thêm khi gửi lỗi

$thaotacghi = ["xulythem", "xulysua", "xoa"];
if (in_array($action, $thaotacghi) && $_SERVER["REQUEST_METHOD"] !== "POST") {
    $action = "xem";
}

// Kiểm tra tên: trả về "" nếu hợp lệ, ngược lại là thông báo lỗi
function kiemtraten($ten) {
    if ($ten === "") {
        return "Vui lòng nhập tên nhóm hương.";
    }
    if (mb_strlen($ten) > 50) {
        return "Tên nhóm hương tối đa 50 ký tự.";
    }
    return "";
}

// =====================================================================
// PHẦN 1: THAO TÁC
// =====================================================================
switch ($action) {

    case "sua":                          // chỉ hiển thị dòng sửa, không ghi dữ liệu
        $idsua = $id;
        break;

    case "xulythem":
        $ten = trim($_POST["txttennhomhuong"] ?? "");
        $loi = kiemtraten($ten);
        if ($loi == "") {
            $n = new NHOMHUONG();
            $n->settennhomhuong($ten);
            if ($nh->themnhomhuong($n) === false) {
                $loi = "Nhóm hương \"" . $ten . "\" đã tồn tại.";
            } else {
                $thongbao = "Đã thêm nhóm hương \"" . $ten . "\".";
            }
        }
        if ($loi != "") {
            $tenthem = $ten;             // giữ lại chữ đã gõ
        }
        break;

    case "xulysua":
        if (!$nh->laynhomhuongtheoid($id)) {
            $loi = "Không tìm thấy nhóm hương.";
            break;
        }
        $ten = trim($_POST["txttennhomhuong"] ?? "");
        $loi = kiemtraten($ten);
        if ($loi == "") {
            $n = new NHOMHUONG();
            $n->setid($id);
            $n->settennhomhuong($ten);
            if ($nh->suanhomhuong($n) === false) {
                $loi = "Nhóm hương \"" . $ten . "\" đã tồn tại.";
            } else {
                $thongbao = "Đã cập nhật nhóm hương.";
            }
        }
        if ($loi != "") {
            $idsua = $id;                // ở lại chế độ sửa, giữ chữ đã gõ
            $tensua = $ten;
        }
        break;

    case "xoa":
        $n = $nh->laynhomhuongtheoid($id);
        if (!$n) {
            $loi = "Không tìm thấy nhóm hương.";
        } elseif ($nh->xoanhomhuong($id)) {
            $thongbao = "Đã xóa nhóm hương \"" . $n["tennhomhuong"] . "\".";
        } else {
            $loi = "Nhóm hương \"" . $n["tennhomhuong"] . "\" đang có chai gốc nên không xóa được. "
                 . "Hãy chuyển các chai sang nhóm khác trước.";
        }
        break;
}

// =====================================================================
// PHẦN 2: HIỂN THỊ
// =====================================================================
$nhomhuong = $nh->laynhomhuongkemsochai();
include("main.php");
?>
