<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require("../../model/database.php");
require("../../model/thuonghieu.php");

if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}


if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$model = new THUONGHIEU();
$thongbao = "";
$loaiThongBao = "warning";
$action = $_REQUEST["action"] ?? "xem";
$id = (int)($_REQUEST["id"] ?? 0);
$hinhanhCu = null;

if (in_array($action, ["luu", "xoa"], true) && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Yêu cầu không hợp lệ. Vui lòng tải lại trang.");
    }

    if ($action === "xoa") {
        if ($model->xoathuonghieu((int)($_POST["id"] ?? 0))) {
            $thongbao = "Đã xóa thương hiệu.";
            $loaiThongBao = "success";
        } else {
            $thongbao = "Thương hiệu đang được chai gốc sử dụng nên không thể xóa.";
        }
    } else {
        $id = (int)($_POST["id"] ?? 0);
        $cu = $id > 0 ? $model->laythuonghieutheoid($id) : null;
        if ($id > 0 && !$cu) {
            $thongbao = "Không tìm thấy thương hiệu cần sửa.";
        } else {
            $hinhanh = $cu["hinhanh"] ?? null;
            $hinhanhCu = $hinhanh;
            $tepMoi = null;
            if (isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["error"] !== UPLOAD_ERR_NO_FILE) {
                $tep = $_FILES["filehinhanh"];
                $duoi = strtolower(pathinfo($tep["name"], PATHINFO_EXTENSION));
                $loaiAnh = ["jpg", "jpeg", "png", "gif", "webp"];
                $kichThuoc = $tep["size"] ?? 0;
                $kichThuocAnh = ($tep["tmp_name"] && is_uploaded_file($tep["tmp_name"]))
                    ? @getimagesize($tep["tmp_name"])
                    : false;
                if ($tep["error"] !== UPLOAD_ERR_OK || !in_array($duoi, $loaiAnh, true) ||
                    $kichThuoc > 5242880 || $kichThuocAnh === false) {
                    $thongbao = "Ảnh phải là JPG, PNG, GIF hoặc WEBP hợp lệ và tối đa 5 MB.";
                } else {
                    $tenfile = bin2hex(random_bytes(16)) . "." . $duoi;
                    $tepMoi = "../../images/brands/" . $tenfile;
                    if (!move_uploaded_file($tep["tmp_name"], $tepMoi)) {
                        $thongbao = "Không thể lưu ảnh thương hiệu.";
                        $tepMoi = null;
                    } else {
                        $hinhanh = "images/brands/" . $tenfile;
                    }
                }
            }

            $ten = trim($_POST["txtten"] ?? "");
            if ($thongbao === "" && $ten === "") {
                $thongbao = "Vui lòng nhập tên thương hiệu.";
            }
            if ($thongbao === "") {
                $thuonghieu = new THUONGHIEU();
                $thuonghieu->setid($id);
                $thuonghieu->settenthuonghieu($ten);
                $thuonghieu->setquocgia(trim($_POST["txtquocgia"] ?? ""));
                $thuonghieu->setmota(trim($_POST["txtmota"] ?? ""));
                $thuonghieu->sethinhanh($hinhanh);

                $thanhCong = $id > 0
                    ? $model->suathuonghieu($thuonghieu)
                    : $model->themthuonghieu($thuonghieu);
                if ($thanhCong === false) {
                    $thongbao = "Tên thương hiệu đã tồn tại.";
                } else {
                    $thongbao = $id > 0 ? "Đã cập nhật thương hiệu." : "Đã thêm thương hiệu.";
                    $loaiThongBao = "success";
                    $id = 0;
                }
            }

            if (isset($tepMoi) && $tepMoi && is_file($tepMoi) && $thongbao !== "" &&
                $loaiThongBao !== "success") {
                unlink($tepMoi);
            }
        }
    }
}

$thuonghieu = $model->laythuonghieu();
$edit = null;
if ($action === "sua" && $id > 0) {
    $edit = $model->laythuonghieutheoid($id);
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "luu" && $thongbao !== "" && $loaiThongBao !== "success") {
    $edit = [
        "id" => $id,
        "tenthuonghieu" => trim($_POST["txtten"] ?? ""),
        "quocgia" => trim($_POST["txtquocgia"] ?? ""),
        "mota" => trim($_POST["txtmota"] ?? ""),
        "hinhanh" => $hinhanhCu ?? null
    ];
}
include("main.php");
