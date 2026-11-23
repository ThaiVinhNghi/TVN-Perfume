<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["nguoidung"]) || (int)($_SESSION["nguoidung"]["loai"] ?? 0) !== 1) {
    header("location:../ktnguoidung/index.php?thongbao=khongcoquyen");
    exit();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require("../../model/database.php");
require("../../model/thuonghieu.php");
require("../../model/nhomhuong.php");
require("../../model/chaigoc.php");
require("../../model/mauchiet.php");


function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}

function ml($x) {
    return rtrim(rtrim(number_format((float)$x, 1, ".", ""), "0"), ".");
}

function so($ten) {
    return isset($_POST[$ten]) ? str_replace(",", ".", trim($_POST[$ten])) : "";
}

function luuanh($tep) {
    if ($tep === null || $tep["error"] == UPLOAD_ERR_NO_FILE) {
        return "";
    }
    if ($tep["error"] != UPLOAD_ERR_OK || $tep["size"] > 2 * 1024 * 1024) {
        return false;
    }
    $duoi = strtolower(pathinfo($tep["name"], PATHINFO_EXTENSION));
    $choPhep = ["jpg", "jpeg", "png", "gif", "webp"];
    if (!in_array($duoi, $choPhep, true)) {
        return false;
    }
    $mime = mime_content_type($tep["tmp_name"]) ?: "";
    $mimeChoPhep = ["image/jpeg", "image/png", "image/gif", "image/webp"];
    if (!in_array($mime, $mimeChoPhep, true) || @getimagesize($tep["tmp_name"]) === false) {
        return false;
    }
    $thumuc = "../../images/products";
    if (!is_dir($thumuc)) {
        @mkdir($thumuc, 0755, true);
    }
    $duongdan = "images/products/" . uniqid("chai_") . "." . $duoi;
    if (!move_uploaded_file($tep["tmp_name"], "../../" . $duongdan)) {
        return false;
    }
    return $duongdan;
}

function xoaanh($duongdan) {
    if ($duongdan && strpos($duongdan, "images/products/") === 0 && strpos($duongdan, "..") === false) {
        $tep = "../../" . $duongdan;
        if (is_file($tep)) {
            @unlink($tep);
        }
    }
}

$dsnongdo = ["Eau de Cologne", "Eau de Toilette", "Eau de Parfum", "Extrait de Parfum", "Perfumed Water"];
$nhangioitinh = [0 => "Nữ", 1 => "Nam", 2 => "Unisex"];
$nhanloaikho = [1 => "Nhập kho", 2 => "Bán", 3 => "Hoàn do hủy đơn", 4 => "Điều chỉnh"];

$th = new THUONGHIEU();
$nh = new NHOMHUONG();
$cg = new CHAIGOC();
$mc = new MAUCHIET();

$action = $_REQUEST["action"] ?? "xem";
$id = (int)($_REQUEST["id"] ?? 0);
$thongbao = "";
$loi = "";
$old = [];
$idmausua = 0;

$thaotacghi = ["xulythem", "xulysua", "doitrangthai", "xoa", "nhapthem", "dieuchinh",
               "themmau", "xulysuamau", "xoamau", "doitrangthaimau", "tudongtinhgia"];
if (in_array($action, $thaotacghi, true)) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"] ?? "")) {
        $loi = "Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn.";
        $action = "xem";
    }
}


switch ($action) {

    case "xulythem":
        $old = $_POST;
        $ten = trim($_POST["txttenchai"] ?? "");
        $dungtich = so("txtdungtichchai");
        $giavon = so("txtgiavon");
        if ($ten === "" || (int)($_POST["optthuonghieu"] ?? 0) <= 0) {
            $loi = "Vui lòng nhập tên chai và chọn thương hiệu.";
        } elseif (!is_numeric($dungtich) || $dungtich <= 0) {
            $loi = "Dung tích chai phải là số lớn hơn 0.";
        } elseif ($giavon !== "" && (!is_numeric($giavon) || $giavon < 0)) {
            $loi = "Giá vốn không hợp lệ.";
        } else {
            $anh = luuanh($_FILES["filehinhanh"] ?? null);
            if ($anh === false) {
                $loi = "Ảnh không hợp lệ (chỉ nhận jpg, png, gif, webp, tối đa 2MB).";
            } else {
                $nhomhuong_id = (int)($_POST["optnhomhuong"] ?? 0);
                $nongdo = $_POST["optnongdo"] ?? "";
                $gioitinh = (int)($_POST["optgioitinh"] ?? 2);

                $c = new CHAIGOC();
                $c->settenchai($ten);
                $c->setthuonghieu_id((int)$_POST["optthuonghieu"]);
                $c->setnhomhuong_id($nhomhuong_id > 0 ? $nhomhuong_id : null);
                $c->setnongdo(in_array($nongdo, $dsnongdo) ? $nongdo : null);
                $c->setgioitinh(isset($nhangioitinh[$gioitinh]) ? $gioitinh : 2);
                $c->sethuongdau(trim($_POST["txthuongdau"] ?? ""));
                $c->sethuonggiua(trim($_POST["txthuonggiua"] ?? ""));
                $c->sethuongcuoi(trim($_POST["txthuongcuoi"] ?? ""));
                $c->setmota(trim($_POST["txtmota"] ?? ""));
                $c->sethinhanh($anh !== "" ? $anh : null);
                $c->setdungtichchai($dungtich);
                $c->setgiavon($giavon !== "" ? $giavon : 0);
                $c->settrangthai(($_POST["opttrangthai"] ?? 1) == 1 ? 1 : 0);
                try {
                    $id = (int)$cg->themchaigoc($c);
                    $mc->dongbomauchiet($id);
                    $thongbao = "Đã thêm chai gốc và tự động đồng bộ giá chiết 2ml, 5ml, 10ml, 20ml theo giá gốc.";
                    $action = "chitiet";
                } catch (Exception $e) {
                    $loi = $e->getMessage();
                    xoaanh($anh);
                }
            }
        }
        if ($loi != "") {
            $action = "them";
        }
        break;

    case "xulysua":
        $cu = $cg->laychaigoctheoid($id);
        if (!$cu) {
            $loi = "Không tìm thấy chai gốc.";
            $action = "xem";
            break;
        }
        $ten = trim($_POST["txttenchai"] ?? "");
        $giavon = so("txtgiavon");
        if ($ten === "" || (int)($_POST["optthuonghieu"] ?? 0) <= 0) {
            $loi = "Vui lòng nhập tên chai và chọn thương hiệu.";
        } elseif ($giavon !== "" && (!is_numeric($giavon) || $giavon < 0)) {
            $loi = "Giá vốn không hợp lệ.";
        } else {
            $anh = luuanh($_FILES["filehinhanh"] ?? null);
            if ($anh === false) {
                $loi = "Ảnh không hợp lệ (chỉ nhận jpg, png, gif, webp, tối đa 2MB).";
            } else {
                $nhomhuong_id = (int)($_POST["optnhomhuong"] ?? 0);
                $nongdo = $_POST["optnongdo"] ?? "";
                $gioitinh = (int)($_POST["optgioitinh"] ?? 2);

                $c = new CHAIGOC();
                $c->setid($id);
                $c->settenchai($ten);
                $c->setthuonghieu_id((int)$_POST["optthuonghieu"]);
                $c->setnhomhuong_id($nhomhuong_id > 0 ? $nhomhuong_id : null);
                $c->setnongdo(in_array($nongdo, $dsnongdo) ? $nongdo : null);
                $c->setgioitinh(isset($nhangioitinh[$gioitinh]) ? $gioitinh : 2);
                $c->sethuongdau(trim($_POST["txthuongdau"] ?? ""));
                $c->sethuonggiua(trim($_POST["txthuonggiua"] ?? ""));
                $c->sethuongcuoi(trim($_POST["txthuongcuoi"] ?? ""));
                $c->setmota(trim($_POST["txtmota"] ?? ""));
                $c->sethinhanh($anh !== "" ? $anh : $cu["hinhanh"]);
                $c->setgiavon($giavon !== "" ? $giavon : 0);
                $c->settrangthai(($_POST["opttrangthai"] ?? 1) == 1 ? 1 : 0);
                $cg->suachaigoc($c);
                if ($anh !== "") {
                    xoaanh($cu["hinhanh"]);
                }
                $mc->dongbomauchiet($id);
                $thongbao = "Đã cập nhật thông tin chai và đồng bộ lại bảng giá chiết theo giá gốc.";
                $action = "chitiet";
            }
        }
        if ($loi != "") {
            $action = "sua";
        }
        break;

    case "doitrangthai":
        $tt = ($_POST["trangthai"] ?? 1) == 1 ? 1 : 0;
        $cg->doitrangthai($id, $tt);
        $thongbao = $tt == 1 ? "Đã hiện chai trên trang bán hàng." : "Đã ẩn chai khỏi trang bán hàng.";
        $action = "xem";
        break;

    case "xoa":
        $c = $cg->laychaigoctheoid($id);
        if (!$c) {
            $loi = "Không tìm thấy chai gốc.";
        } elseif ($cg->xoachaigoc($id)) {
            xoaanh($c["hinhanh"]);
            $thongbao = "Đã xóa chai.";
        } else {
            $loi = "Chai này đã có trong đơn hàng nên không xóa được. Hãy ẩn chai thay vì xóa.";
        }
        $action = "xem";
        break;

    case "nhapthem":
        $soml = so("txtml");
        if (!is_numeric($soml) || $soml <= 0) {
            $loi = "Số ml nhập phải là số lớn hơn 0.";
        } else {
            try {
                $ghichu = trim($_POST["txtghichu"] ?? "");
                $cg->nhapthem($id, $soml, $ghichu !== "" ? $ghichu : "Nhập thêm chai");
                $thongbao = "Đã nhập thêm " . ml($soml) . " ml.";
            } catch (Exception $e) {
                $loi = $e->getMessage();
            }
        }
        $action = "chitiet";
        break;

    case "dieuchinh":
        $mlmoi = so("txtmlmoi");
        $ghichu = trim($_POST["txtghichu"] ?? "");
        if (!is_numeric($mlmoi) || $mlmoi < 0) {
            $loi = "Số ml phải là số từ 0 trở lên.";
        } elseif ($ghichu === "") {
            $loi = "Vui lòng nhập lý do điều chỉnh kho ml (hao hụt, nứt vỡ, bay hơi, kiểm kê...).";
        } else {
            try {
                $cTruoc = $cg->laychaigoctheoid($id);
                $mlCu = $cTruoc ? (float)$cTruoc["dungtichconlai"] : 0;
                $cg->dieuchinh($id, $mlmoi, $ghichu);

                require_once("../../model/nhatky.php");
                $adminId = $_SESSION["nguoidung"]["id"] ?? null;
                $adminHoten = $_SESSION["nguoidung"]["hoten"] ?? "Quản trị viên";
                $tenChai = $cTruoc ? $cTruoc["tenchai"] : "Chai #$id";
                $diff = (float)$mlmoi - $mlCu;
                $diffStr = ($diff >= 0 ? "+" : "") . ml($diff) . "ml";
                $logMsg = "Cân kho chai '$tenChai' (#$id): từ " . ml($mlCu) . "ml thành " . ml($mlmoi) . "ml ($diffStr) - Lý do: $ghichu";
                NHATKY::ghi($adminId, $adminHoten, "Cân chỉnh kho ml", $logMsg, "kho");

                $thongbao = "Đã cập nhật số ml còn lại (" . ml($mlmoi) . " ml) và ghi vết lý do vào nhật ký kiểm toán.";
            } catch (Exception $e) {
                $loi = $e->getMessage();
            }
        }
        $action = isset($_POST["return_main"]) ? "xem" : "chitiet";
        break;

    case "themmau":
        $dungtich = so("txtdungtich");
        $giaban = so("txtgiaban");
        if (!is_numeric($dungtich) || !is_numeric($giaban)) {
            $loi = "Dung tích và giá bán phải là số.";
        } else {
            $m = new MAUCHIET();
            $m->setchaigoc_id($id);
            $m->setdungtich($dungtich);
            $m->setgiaban($giaban);
            try {
                if ($mc->themmauchiet($m) === false) {
                    $loi = "Chai này đã có mẫu " . ml($dungtich) . " ml.";
                } else {
                    $thongbao = "Đã thêm mẫu " . ml($dungtich) . " ml.";
                }
            } catch (Exception $e) {
                $loi = $e->getMessage();
            }
        }
        $action = "chitiet";
        break;

    case "suamau":
        $idmausua = (int)($_GET["idmau"] ?? 0);
        $action = "chitiet";
        break;

    case "xulysuamau":
        $dungtich = so("txtdungtich");
        $giaban = so("txtgiaban");
        if (!is_numeric($dungtich) || !is_numeric($giaban)) {
            $loi = "Dung tích và giá bán phải là số.";
            $idmausua = (int)($_POST["idmau"] ?? 0);
        } else {
            $m = new MAUCHIET();
            $m->setid((int)($_POST["idmau"] ?? 0));
            $m->setchaigoc_id($id);
            $m->setdungtich($dungtich);
            $m->setgiaban($giaban);
            $m->settrangthai(($_POST["opttrangthai"] ?? 1) == 1 ? 1 : 0);
            try {
                if ($mc->suamauchiet($m) === false) {
                    $loi = "Chai này đã có mẫu " . ml($dungtich) . " ml.";
                    $idmausua = $m->id;
                } else {
                    $thongbao = "Đã cập nhật mẫu chiết.";
                }
            } catch (Exception $e) {
                $loi = $e->getMessage();
                $idmausua = $m->id;
            }
        }
        $action = "chitiet";
        break;

    case "xoamau":
        if ($mc->xoamauchiet((int)($_POST["idmau"] ?? 0))) {
            $thongbao = "Đã xóa mẫu chiết.";
        } else {
            $loi = "Mẫu này đã có trong đơn hàng nên không xóa được. Hãy ẩn mẫu thay vì xóa.";
        }
        $action = "chitiet";
        break;

    case "doitrangthaimau":
        $tt = ($_POST["trangthai"] ?? 1) == 1 ? 1 : 0;
        $mc->doitrangthai((int)($_POST["idmau"] ?? 0), $tt);
        $thongbao = $tt == 1 ? "Đã hiện mẫu." : "Đã ẩn mẫu.";
        $action = "chitiet";
        break;

    case "tudongtinhgia":
        $mc->dongbomauchiet($id);
        $thongbao = "Đã tự động tính toán và đồng bộ lại giá các mẫu chiết 2ml, 5ml, 10ml, 20ml theo giá gốc!";
        $action = "chitiet";
        break;
}

switch ($action) {

    case "them":
        $thuonghieu = $th->laythuonghieu();
        $nhomhuong = $nh->laynhomhuong();
        include("addform.php");
        break;

    case "sua":
    case "chitiet":
        $c = $cg->laychaigoctheoid($id);
        if ($c) {
            if ($action == "sua") {
                $thuonghieu = $th->laythuonghieu();
                $nhomhuong = $nh->laynhomhuong();
                include("updateform.php");
            } else {
                $mauchiet = $mc->laymauchiettheochai($id, false);
                $nhatky = $cg->laynhatkykho($id, 20);
                include("detail.php");
            }
            break;
        }
        $loi = "Không tìm thấy chai gốc.";

    default:
        $chaigoc = $cg->laychaigoc(false);
        include("main.php");
        break;
}
?>