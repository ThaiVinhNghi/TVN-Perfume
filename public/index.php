<?php

if (session_status() === PHP_SESSION_NONE) {
    session_name("TVN_CLIENT_SESS");
    session_start();
}

require("../model/database.php");
require("../model/thuonghieu.php");
require("../model/nhomhuong.php");
require("../model/chaigoc.php");
require("../model/mauchiet.php");
require("../model/giohang.php");
require("../model/khachhang.php");
require("../model/donhang.php");
require("../model/nguoidung.php");
require("../model/danhgia.php");
require("../model/vnpay.php");
require("../model/discoveryset.php");

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}
function ml($x) {
    return rtrim(rtrim(number_format((float)$x, 1, ".", ""), "0"), ".");
}
function tien($x) {
    return number_format((float)$x, 0, ",", ".") . "đ";
}
function conban($c) {
    return $c["dungtichnhonhat"] !== null && (float)$c["dungtichconlai"] >= (float)$c["dungtichnhonhat"];
}
function chuyenhuong($url) {
    header("location:" . $url);
    exit();
}

$nhangioitinh = [0 => "Nữ", 1 => "Nam", 2 => "Unisex"];

$th = new THUONGHIEU();
$nh = new NHOMHUONG();
$cg = new CHAIGOC();
$mc = new MAUCHIET();

$thuonghieu = $th->laythuonghieu();
$nhomhuong = $nh->laynhomhuong();

$action = $_POST["action"] ?? $_GET["action"] ?? "xem";

if (isset($_SESSION["nguoidung"]) && in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2], true)) {
    unset($_SESSION["nguoidung"]);
}
$id = (int)($_POST["id"] ?? $_GET["id"] ?? 0);
$thongbao = "";
$loi = "";
$old = [];
$dadangnhap = isset($_SESSION["nguoidung"]["id"]);

$thaotacghi = ["chovaogio", "capnhatgio", "xoamotmau", "xoagiohang", "xulythanhtoan", "xulydangnhap", "xulydangnhapgoogle", "xulydangky", "themdanhgia"];
if (in_array($action, $thaotacghi) && $_SERVER["REQUEST_METHOD"] !== "POST") {
    $action = "xem";
}

switch ($action) {

    case "kiemtravoucher":
        header("Content-Type: application/json; charset=UTF-8");
        require_once("../model/khuyenmai.php");
        $kmModel = new KHUYENMAI();
        $makm = trim($_GET["makm"] ?? $_POST["makm"] ?? "");
        $giohang = laygiohang($daxoa);
        $giohangset = laygiohangset();
        $tientam = tinhtiengiohang($giohang, $giohangset);
        $res = $kmModel->kiemTraVoucher($makm, $tientam);
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        exit();

    case "livesearch":
        header("Content-Type: application/json; charset=UTF-8");
        $q = trim($_GET["q"] ?? "");
        if ($q === "") {
            echo json_encode([]);
            exit();
        }
        $cg = new CHAIGOC();
        $ds = $cg->timkiemnhanh($q, 6);
        $res = [];
        foreach ($ds as $r) {
            $res[] = [
                "id"            => (int)$r["id"],
                "tenchai"       => $r["tenchai"],
                "tenthuonghieu" => $r["tenthuonghieu"],
                "dungtichchai"  => (float)$r["dungtichchai"],
                "giavon_format" => number_format((float)$r["giavon"], 0, ",", ".") . "đ",
                "hinhanh"       => !empty($r["hinhanh"]) ? "../" . $r["hinhanh"] : ""
            ];
        }
        echo json_encode($res);
        exit();

    case "luusothich":
        header("Content-Type: application/json; charset=UTF-8");
        if (!$dadangnhap) {
            echo json_encode(["success" => false, "message" => "Vui lòng đăng nhập."]);
            exit();
        }
        $nguoidung_id = (int)$_SESSION["nguoidung"]["id"];
        $muc_dich = trim($_POST["muc_dich"] ?? "Mua xài hàng ngày");
        $nhom_huong = trim($_POST["nhom_huong"] ?? "Woody");
        $phong_cach = trim($_POST["phong_cach"] ?? "Sang trọng");
        $do_toa_huong = trim($_POST["do_toa_huong"] ?? "Tỏa vừa phải");
        $ngan_sach = trim($_POST["ngan_sach"] ?? "Trung bình");
        $gioi_tinh_huong = trim($_POST["gioi_tinh_huong"] ?? "Unisex");

        require_once("../model/sothich.php");
        $st = new SOTHICH();
        $ok = $st->luuSoThich($nguoidung_id, $muc_dich, $nhom_huong, $phong_cach, $do_toa_huong, $ngan_sach, $gioi_tinh_huong);
        unset($_SESSION["show_survey_modal"]);

        $goiY = $st->goiYSanPham($nhom_huong, $gioi_tinh_huong, 4);
        echo json_encode([
            "success" => (bool)$ok,
            "message" => "Đã lưu sở thích mùi hương của quý khách thành công!",
            "goi_y"   => $goiY
        ], JSON_UNESCAPED_UNICODE);
        exit();

    case "hoansothich":
        header("Content-Type: application/json; charset=UTF-8");
        unset($_SESSION["show_survey_modal"]);
        echo json_encode(["success" => true]);
        exit();

    case "dangxuat":
        unset($_SESSION["nguoidung"]);
        unset($_SESSION["show_survey_modal"]);
        chuyenhuong("index.php");
        break;

    case "capnhatprofile":
        if (!$dadangnhap) {
            chuyenhuong("index.php?action=dangnhap");
        }
        $hoten = trim($_POST["txthoten"] ?? "");
        $sdt = preg_replace('/\s+/', '', trim($_POST["txtsodienthoai"] ?? ""));
        $diachi = trim($_POST["txtdiachi"] ?? "");
        $email = $_SESSION["nguoidung"]["email"];
        $id = (int)$_SESSION["nguoidung"]["id"];

        if ($hoten === "") {
            $_SESSION["profile_err"] = "Họ và tên không được để trống.";
        } elseif (!preg_match('/^0\d{9}$/', $sdt)) {
            $_SESSION["profile_err"] = "Số điện thoại phải gồm 10 chữ số, bắt đầu bằng số 0.";
        } else {
            $nd = new NGUOIDUNG();
            $hinhanh = $_SESSION["nguoidung"]["hinhanh"] ?? "";
            $nd->capnhatnguoidung($id, $email, $sdt, $hoten, $hinhanh);
            if ($diachi !== "") {
                $kh = new KHACHHANG();
                $kh->luudiachi($id, $diachi);
            }
            $user = $nd->laythongtinnguoidung($email);
            if ($user) {
                $_SESSION["nguoidung"] = $user;
            }
            $_SESSION["profile_msg"] = "Cập nhật thông tin hồ sơ thành công!";
        }
        chuyenhuong("index.php?action=profile");
        break;

    case "doimatkhauprofile":
        if (!$dadangnhap) {
            chuyenhuong("index.php?action=dangnhap");
        }
        $mkCu = $_POST["txtmatkhaucu"] ?? "";
        $mkMoi = $_POST["txtmatkhaumoi"] ?? "";
        $mkXacNhan = $_POST["txtmatkhauxacnhan"] ?? "";
        $email = $_SESSION["nguoidung"]["email"];

        $nd = new NGUOIDUNG();
        if (!$nd->kiemtranguoidunghople($email, $mkCu)) {
            $_SESSION["profile_err"] = "Mật khẩu hiện tại không chính xác.";
        } elseif (strlen($mkMoi) < 6) {
            $_SESSION["profile_err"] = "Mật khẩu mới phải có ít nhất 6 ký tự.";
        } elseif ($mkMoi !== $mkXacNhan) {
            $_SESSION["profile_err"] = "Mật khẩu xác nhận không khớp.";
        } else {
            $nd->doimatkhau($email, $mkMoi);
            $_SESSION["profile_msg"] = "Đổi mật khẩu thành công!";
        }
        chuyenhuong("index.php?action=profile");
        break;

    case "xulydangnhap":
        $email = trim($_POST["txtemail"] ?? "");
        $matkhau = $_POST["txtmatkhau"] ?? "";
        if ($email === "" || $matkhau === "") {
            $loi = "Vui lòng nhập đầy đủ email và mật khẩu.";
            $action = "dangnhap";
            break;
        }
        $nd = new NGUOIDUNG();
        if ($nd->kiemtranguoidunghople($email, $matkhau)) {
            $user = $nd->laythongtinnguoidung($email);
            if (in_array((int)($user["loai"] ?? 0), [1, 2], true)) {
                $loi = "Tài khoản quản trị không được phép đăng nhập vào website bán hàng.";
                $action = "dangnhap";
                break;
            }
            $_SESSION["nguoidung"] = $user;
            if ((int)($user["loai"] ?? 3) === 3) {
                require_once("../model/sothich.php");
                $st = new SOTHICH();
                if (!$st->daKhaoSat((int)$user["id"])) {
                    $_SESSION["show_survey_modal"] = true;
                }
            }
            chuyenhuong("index.php");
        } else {
            $loi = "Email hoặc mật khẩu không chính xác.";
            $action = "dangnhap";
        }
        break;

    case "xulydangnhapgoogle":
        $email = strtolower(trim($_POST["google_email"] ?? ""));
        $hoten = trim($_POST["google_name"] ?? "");
        if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loi = "Địa chỉ Gmail không hợp lệ.";
            $action = "dangnhap";
            break;
        }
        $nd = new NGUOIDUNG();
        $user = $nd->laythongtinnguoidung($email);
        if ($user) {
            if ((int)($user["trangthai"] ?? 1) !== 1) {
                $loi = "Tài khoản này đã bị tạm khóa. Vui lòng liên hệ quản trị viên.";
                $action = "dangnhap";
                break;
            }
            if (in_array((int)($user["loai"] ?? 0), [1, 2], true)) {
                $loi = "Tài khoản quản trị/nhân viên không được phép đăng nhập vào website bán hàng.";
                $action = "dangnhap";
                break;
            }
        } else {
            if ($hoten === "") {
                $parts = explode("@", $email);
                $hoten = ucfirst($parts[0]);
            }
            $matkhau_ngaunhien = bin2hex(random_bytes(8));
            $id_moi = $nd->themnguoidung($email, $matkhau_ngaunhien, "", $hoten, 3);
            if (!$id_moi) {
                $loi = "Không thể đăng nhập bằng Gmail vào lúc này. Vui lòng thử lại sau.";
                $action = "dangnhap";
                break;
            }
            $user = $nd->laythongtinnguoidung($email);
        }
        $_SESSION["nguoidung"] = $user;
        if ((int)($user["loai"] ?? 3) === 3) {
            require_once("../model/sothich.php");
            $st = new SOTHICH();
            if (!$st->daKhaoSat((int)$user["id"])) {
                $_SESSION["show_survey_modal"] = true;
            }
        }
        chuyenhuong("index.php");
        break;
        $hoten = trim($_POST["txthoten"] ?? "");
        $email = trim($_POST["txtemail"] ?? "");
        $sodt = preg_replace('/\s+/', '', trim($_POST["txtsodt"] ?? ""));
        $diachi = trim($_POST["txtdiachi"] ?? "");
        $matkhau = $_POST["txtmatkhau"] ?? "";
        $matkhau2 = $_POST["txtmatkhau2"] ?? "";

        if ($hoten === "" || mb_strlen($hoten) > 100) {
            $loi = "Vui lòng nhập họ và tên (tối đa 100 ký tự).";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loi = "Email không hợp lệ.";
        } elseif (!preg_match('/^0\d{9}$/', $sodt)) {
            $loi = "Số điện thoại phải gồm 10 chữ số, bắt đầu bằng số 0.";
        } elseif (strlen($matkhau) < 6) {
            $loi = "Mật khẩu phải có ít nhất 6 ký tự.";
        } elseif ($matkhau !== $matkhau2) {
            $loi = "Mật khẩu xác nhận không khớp.";
        } else {
            $nd = new NGUOIDUNG();
            if ($nd->kiemtratrung($email, $sodt)) {
                $loi = "Email hoặc số điện thoại này đã được sử dụng.";
            } else {
                $id_moi = $nd->themnguoidung($email, $matkhau, $sodt, $hoten, 3);
                if ($id_moi) {
                    if ($diachi !== "") {
                        $kh = new KHACHHANG();
                        $kh->luudiachi($id_moi, $diachi);
                    }
                    $user = $nd->laythongtinnguoidung($email);
                    $_SESSION["nguoidung"] = $user;
                    $_SESSION["show_survey_modal"] = true;
                    chuyenhuong("index.php");
                } else {
                    $loi = "Không thể đăng ký tài khoản vào lúc này. Vui lòng thử lại sau.";
                }
            }
        }
        $action = "dangky";
        break;

    case "xulydoimatkhau":
        $email = strtolower(trim($_POST["txtemail"] ?? ""));
        $sodt = preg_replace('/\s+/', '', trim($_POST["txtsodt"] ?? ""));
        $mkCu = $_POST["txtmatkhaucu"] ?? "";
        $mkMoi = $_POST["txtmatkhaumoi"] ?? "";
        $mkMoi2 = $_POST["txtmatkhau2"] ?? "";
        $old["txtemail"] = $email;
        $old["txtsodt"] = $sodt;

        if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loi = "Vui lòng nhập email hợp lệ.";
            $action = "doimatkhau";
            break;
        }

        $nd = new NGUOIDUNG();
        $user = $nd->laythongtinnguoidung($email);
        if (!$user) {
            $loi = "Không tìm thấy tài khoản với email này.";
            $action = "doimatkhau";
            break;
        }

        if ($dadangnhap) {
            if (!$nd->kiemtranguoidunghople($email, $mkCu)) {
                $loi = "Mật khẩu hiện tại không chính xác.";
                $action = "doimatkhau";
                break;
            }
        } else {
            $user_sdt = preg_replace('/\s+/', '', $user["sodienthoai"] ?? "");
            if ($sodt === "" || $user_sdt !== $sodt) {
                $loi = "Số điện thoại xác minh không khớp với số đã đăng ký.";
                $action = "doimatkhau";
                break;
            }
        }

        if (strlen($mkMoi) < 6) {
            $loi = "Mật khẩu mới phải có ít nhất 6 ký tự.";
            $action = "doimatkhau";
            break;
        }
        if ($mkMoi !== $mkMoi2) {
            $loi = "Mật khẩu xác nhận không khớp.";
            $action = "doimatkhau";
            break;
        }

        $res = $nd->doimatkhau($email, $mkMoi);
        if ($res) {
            $thongbao = "Đổi mật khẩu thành công! Quý khách có thể đăng nhập bằng mật khẩu mới.";
            if ($dadangnhap) {
                $_SESSION["profile_msg"] = "Đổi mật khẩu thành công!";
                chuyenhuong("index.php?action=profile");
            } else {
                $action = "dangnhap";
            }
        } else {
            $loi = "Không thể đổi mật khẩu vào lúc này. Vui lòng thử lại sau.";
            $action = "doimatkhau";
        }
        break;

        case "themdanhgia":
        $chaigoc_id = (int)($_POST["id"] ?? 0);
        $hoten = trim($_POST["txthoten"] ?? "");
        $sosao = max(1, min(5, (int)($_POST["sosao"] ?? 5)));
        $do_bamtoa = trim($_POST["do_bamtoa"] ?? "");
        $noidung = trim($_POST["txtnoidung"] ?? "");
        $nguoidung_id = $dadangnhap ? (int)$_SESSION["nguoidung"]["id"] : 0;
        if ($dadangnhap && empty($hoten)) {
            $hoten = $_SESSION["nguoidung"]["hoten"] ?? "";
        }
        if ($chaigoc_id > 0 && !empty($hoten) && !empty($noidung) && $nguoidung_id > 0) {
            $dg = new DANHGIA();
            $quyen = $dg->kiemtraQuyenDanhGia($chaigoc_id, $nguoidung_id);
            if ($quyen["duoc_danhgia"]) {
                $checkTu = $dg->kiemTraTuNguCam($noidung);
                if (!$checkTu["hop_le"]) {
                    chuyenhuong("index.php?action=detail&id=" . $chaigoc_id . "&loi_danhgia=" . urlencode($checkTu["thong_bao"]) . "#danhgia");
                }
                $dg->themdanhgia($chaigoc_id, $nguoidung_id, $hoten, $sosao, $do_bamtoa, $noidung);
                chuyenhuong("index.php?action=detail&id=" . $chaigoc_id . "&danhgiathanhcong=1#danhgia");
            } else {
                chuyenhuong("index.php?action=detail&id=" . $chaigoc_id . "&loi_danhgia=" . urlencode($quyen["thongbao"]) . "#danhgia");
            }
        }
        chuyenhuong("index.php?action=detail&id=" . $chaigoc_id . "#danhgia");
        break;

    case "chovaogio":
        $loi = themhangvaogio($_POST["mauchiet"] ?? 0, $_POST["soluong"] ?? 0);
        if (!empty($_POST["ajax"])) {
            header("Content-Type: application/json; charset=UTF-8");
            if ($loi == "") {
                echo json_encode(["status" => "success", "soluonggio" => demsoluongtronggio()]);
            } else {
                echo json_encode(["status" => "error", "message" => $loi]);
            }
            exit();
        }
        if ($loi == "") {
            chuyenhuong("index.php?action=detail&id=" . (int)$id . "&themthanhcong=1");
        }
        $action = "detail";
        break;

    case "themset":
        $soong = (int)($_POST["soong"] ?? 0);
        $dungtich = (float)($_POST["dungtich"] ?? 0);
        $mids = $_POST["mauchiet_ids"] ?? [];
        $tenkhach = trim($_POST["tenkhach"] ?? "");
        $loinhan = trim($_POST["loinhan"] ?? "");
        $loi = themsetvaogio($soong, $dungtich, $mids, $tenkhach, $loinhan);
        if ($loi === "") {
            $_SESSION["giohang_flash"] = "Đã thêm hộp Discovery Set " . $soong . " mùi (" . ml($dungtich) . "ml) vào giỏ hàng!";
            chuyenhuong("index.php?action=giohang");
        }
        $action = "discoveryset";
        break;

    case "capnhatgio":
        $mh = $_POST["mh"] ?? [];
        if (is_array($mh)) {
            foreach ($mh as $mid => $sl) {
                capnhatsoluong($mid, $sl);
            }
        }
        $setqty = $_POST["setqty"] ?? [];
        if (is_array($setqty)) {
            foreach ($setqty as $skey => $sl) {
                capnhatsoluongset($skey, $sl);
            }
        }
        $thongbao = "Đã cập nhật giỏ hàng.";
        $action = "giohang";
        break;

    case "xoamotmau":
        xoamotmathang($_POST["idmau"] ?? 0);
        $thongbao = "Đã xóa sản phẩm khỏi giỏ.";
        $action = "giohang";
        break;

    case "xoaset":
        xoasettronggio($_POST["setkey"] ?? "");
        $thongbao = "Đã xóa Discovery Set khỏi giỏ hàng.";
        $action = "giohang";
        break;

    case "xoagiohang":
        xoagiohang();
        $thongbao = "Đã xóa hết giỏ hàng.";
        $action = "giohang";
        break;

    case "xulythanhtoan":
        $old = $_POST;
        $giohang = laygiohang($daxoa);
        $giohangset = laygiohangset();
        if (count($giohang) == 0 && count($giohangset) == 0) {
            $loi = "Giỏ hàng rỗng.";
            $action = "giohang";
            break;
        }
        if (giohang_cothieu($giohang, $giohangset)) {
            $loi = "Có sản phẩm hoặc vật tư Discovery Set không còn đủ kho, vui lòng kiểm tra lại giỏ.";
            $action = "giohang";
            break;
        }

        if ($dadangnhap) {
            $hoten = trim($_SESSION["nguoidung"]["hoten"] ?? "");
            $email = trim($_SESSION["nguoidung"]["email"] ?? "");
            $sdt = trim($_SESSION["nguoidung"]["sodienthoai"] ?? "");
            if ($sdt === "") {
                $sdt = trim($_POST["txtsodienthoai"] ?? "");
            }
        } else {
            $hoten = trim($_POST["txthoten"] ?? "");
            $email = trim($_POST["txtemail"] ?? "");
            $sdt = trim($_POST["txtsodienthoai"] ?? "");
        }
        $sdt = preg_replace('/\s+/', '', $sdt);
        $diachi = trim($_POST["txtdiachi"] ?? "");
        $ghichu = trim($_POST["txtghichu"] ?? "");

        if ($hoten === "" || mb_strlen($hoten) > 100) {
            $loi = "Vui lòng nhập họ tên (tối đa 100 ký tự).";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $loi = "Email không hợp lệ.";
        } elseif (!preg_match('/^0\d{9}$/', $sdt)) {
            $loi = "Số điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.";
        } elseif (mb_strlen($diachi) < 5 || mb_strlen($diachi) > 255) {
            $loi = "Vui lòng nhập địa chỉ nhận hàng (từ 5 đến 255 ký tự).";
        } elseif (mb_strlen($ghichu) > 100) {
            $loi = "Ghi chú tối đa 100 ký tự.";
        }

        if ($loi == "") {
            try {
                $kh = new KHACHHANG();
                $nguoidung_id = $dadangnhap
                    ? (int)$_SESSION["nguoidung"]["id"]
                    : $kh->timhoacthem($hoten, $email, $sdt);
                $toado = trim($_POST["txttoado"] ?? "");
                $diachi_id = $kh->luudiachi($nguoidung_id, $diachi, $toado);

                $ghichudon = "Người nhận: $hoten - $sdt" . ($ghichu !== "" ? " | $ghichu" : "");

                $phuongthuc = trim($_POST["optphuongthuc"] ?? "cod");
                if (!in_array($phuongthuc, ["cod", "vnpay"])) {
                    $phuongthuc = "cod";
                }

                $makm = strtoupper(trim($_POST["txtvoucher"] ?? ""));
                $tiengiam_dh = 0;
                if ($makm !== "") {
                    require_once("../model/khuyenmai.php");
                    $kmModel = new KHUYENMAI();
                    $tientam_check = tinhtiengiohang($giohang, $giohangset);
                    $checkVoucher = $kmModel->kiemTraVoucher($makm, $tientam_check);
                    if ($checkVoucher["hop_le"]) {
                        $tiengiam_dh = (float)$checkVoucher["tiengiam"];
                        $kmModel->tangLuotSuDung($makm);
                    }
                }

                $dhang = new DONHANG();
                $donhang_id = $dhang->taodonhang($nguoidung_id, $diachi_id, $_SESSION["giohang"], $ghichudon, strtoupper($phuongthuc), $tiengiam_dh, $makm, $toado, $_SESSION["giohang_set"]);

                $tientam_dh = tinhtiengiohang($giohang, $giohangset);
                $phiship_dh = ($tientam_dh >= 500000 || $tientam_dh == 0) ? 0 : 30000;
                $tongcong_dh = max(0, $tientam_dh + $phiship_dh - $tiengiam_dh);

                try {
                    require_once("../model/email.php");
                    $mailItems = $giohang;
                    foreach ($giohangset as $sMail) {
                        $mailItems[] = [
                            "tenchai"   => $sMail["tenhop"] . ($sMail["tenkhach"] !== "" ? " (" . $sMail["tenkhach"] . ")" : ""),
                            "dungtich"  => $sMail["soong"] . "x" . ml($sMail["dungtich"]),
                            "soluong"   => $sMail["soluong"],
                            "thanhtien" => $sMail["thanhtien"],
                        ];
                    }
                    GUIEMAIL::guiBienLai($email, $hoten, $donhang_id, $tongcong_dh, $diachi, strtoupper($phuongthuc), $mailItems);
                } catch (Throwable $eMail) {}

                require_once("../model/nhatky.php");
                NHATKY::ghi($nguoidung_id, $hoten, "Đặt đơn hàng", "Đặt đơn hàng #$donhang_id - Phương thức: " . strtoupper($phuongthuc), "don-hang");

                xoagiohang();
                $_SESSION["donhang_vuadat"] = $donhang_id;

                if ($phuongthuc === "vnpay") {
                    require_once("../model/vnpay.php");
                    $vnpay = new VNPAY();
                    $url = $vnpay->taoUrlthanhtoan($donhang_id, $tongcong_dh, "Thanh toan don hang #" . $donhang_id);
                    chuyenhuong($url);
                }

                chuyenhuong("index.php?action=hoantat");
            } catch (PDOException $e) {
                $loi = "Hệ thống đang bận, vui lòng thử lại sau.";
            } catch (Exception $e) {
                $loi = $e->getMessage();
            }
        }
        $action = "thanhtoan";
        break;
}


if ($action == "giohang" || $action == "thanhtoan") {
    $giohang = laygiohang($daxoa);
    $giohangset = laygiohangset();
    if (!empty($_SESSION["giohang_flash"])) {
        $thongbao = $_SESSION["giohang_flash"];
        unset($_SESSION["giohang_flash"]);
    }
    if ($action == "thanhtoan" && count($giohang) == 0 && count($giohangset) == 0) {
        $loi = "Giỏ hàng rỗng.";
        $action = "giohang";
    } elseif ($action == "thanhtoan" && giohang_cothieu($giohang, $giohangset)) {
        $loi = "Có sản phẩm hoặc vật tư Discovery Set không còn đủ kho, vui lòng kiểm tra lại giỏ.";
        $action = "giohang";
    }
    if ($action == "giohang" && count($daxoa) > 0) {
        $loi = ($loi != "" ? $loi . " " : "") . "Đã bỏ khỏi giỏ vì không còn bán: " . implode(", ", $daxoa) . ".";
    }
    if ($action == "thanhtoan") {
        $kh = new KHACHHANG();
        $thongtin = [
            "hoten"  => $dadangnhap ? ($_SESSION["nguoidung"]["hoten"] ?? "") : ($old["txthoten"] ?? ""),
            "email"  => $dadangnhap ? ($_SESSION["nguoidung"]["email"] ?? "") : ($old["txtemail"] ?? ""),
            "sdt"    => $dadangnhap ? ($_SESSION["nguoidung"]["sodienthoai"] ?? "") : ($old["txtsodienthoai"] ?? ""),
            "diachi" => $old["txtdiachi"] ?? ($dadangnhap ? $kh->laydiachimacdinh($_SESSION["nguoidung"]["id"]) : ""),
            "ghichu" => $old["txtghichu"] ?? "",
        ];
        if ($dadangnhap && trim($thongtin["sdt"]) === "") {
            $thongtin["sdt"] = $old["txtsodienthoai"] ?? "";
        }
    }
}

$soluonggio = demsoluongtronggio();

switch ($action) {

    case "group":
        $tukhoa = trim($_GET["tukhoa"] ?? "");
        $th_id = (int)($_GET["thuonghieu"] ?? 0);
        if ($th_id <= 0 && ($_GET["loai"] ?? "") === "thuonghieu") {
            $th_id = (int)($_GET["id"] ?? 0);
        }
        $nh_id = (int)($_GET["nhomhuong"] ?? 0);
        if ($nh_id <= 0 && ($_GET["loai"] ?? "") === "nhomhuong") {
            $nh_id = (int)($_GET["id"] ?? 0);
        }
        $gt = (isset($_GET["gioitinh"]) && $_GET["gioitinh"] !== "") ? (int)$_GET["gioitinh"] : -1;
        if ($gt < 0 || $gt > 2) {
            $gt = -1;
        }
        $khoanggia = trim($_GET["khoanggia"] ?? "");
        $sapxep = trim($_GET["sapxep"] ?? "");

        $danhsach = $cg->timchaigoc($tukhoa, $th_id, $nh_id, $gt, $khoanggia, $sapxep);
        $tongsodong = count($danhsach);
        $kichthuoctrang = 12;
        $tongsotrang = max(1, (int)ceil($tongsodong / $kichthuoctrang));
        $tranghientai = max(1, min($tongsotrang, (int)($_GET["trang"] ?? 1)));
        $vitribatdau = ($tranghientai - 1) * $kichthuoctrang;
        $chaigoc = array_slice($danhsach, $vitribatdau, $kichthuoctrang);

        $phan = [];
        if ($th_id > 0 && ($t = $th->laythuonghieutheoid($th_id))) {
            $phan[] = $t["tenthuonghieu"];
        }
        if ($nh_id > 0 && ($n = $nh->laynhomhuongtheoid($nh_id))) {
            $phan[] = "Nhóm hương " . $n["tennhomhuong"];
        }
        if ($tukhoa !== "") {
            $phan[] = "Từ khóa: " . $tukhoa;
        }
        $tieude = count($phan) > 0 ? implode(" · ", $phan) : "Tất cả nước hoa";
        include("group.php");
        break;

    case "detail":
        $chai = $cg->laychaigoctheoid($id);
        if ($chai && $chai["trangthai"] == 1) {
            if ($_SERVER["REQUEST_METHOD"] === "GET") {
                $cg->tangluotxem($id);
            }
            $mauchiet = $mc->laymauchiettheochai($id, true);
            $cungthuonghieu = array_slice(array_filter(
                $cg->laychaigoctheothuonghieu($chai["thuonghieu_id"]),
                function ($x) use ($id) { return $x["id"] != $id; }
            ), 0, 4);
            $dg = new DANHGIA();
            $danhsachdanhgia = $dg->laydanhgiatheochai($id);
            $thongkedanhgia = $dg->laythongkedanhgia($id);
            $quyenDanhGia = $dg->kiemtraQuyenDanhGia($id, $dadangnhap ? (int)$_SESSION["nguoidung"]["id"] : 0);
            include("detail.php");
            break;
        }
        $loi = "Không tìm thấy sản phẩm này.";

    case "xem":
    default:
        $moinhat = array_slice($cg->laychaigoc(true), 0, 8);
        $noibat = array_filter($cg->laychaigocnoibat(4), function ($x) { return $x["luotxem"] > 0; });
        $banchay = array_filter($cg->laychaigocbanchay(4), function ($x) { return $x["luotmua"] > 0; });

        $db = DATABASE::connect();
        $sqlSale = "SELECT m.id AS mauchiet_id, m.dungtich, m.giaban, c.id AS chaigoc_id, c.tenchai, c.hinhanh, c.dungtichconlai, th.tenthuonghieu
                    FROM mauchiet m
                    JOIN chaigoc c ON m.chaigoc_id = c.id
                    JOIN thuonghieu th ON c.thuonghieu_id = th.id
                    WHERE c.trangthai = 1 AND c.dungtichconlai >= m.dungtich AND m.giaban < c.giavon
                    ORDER BY m.giaban ASC LIMIT 4";
        $cmdSale = $db->prepare($sqlSale);
        $cmdSale->execute();
        $dsFlashSale = $cmdSale->fetchAll(PDO::FETCH_ASSOC);

        $isFlashSaleReal = !empty($dsFlashSale);

        if (!$isFlashSaleReal) {
            $sqlFallback = "SELECT m.id AS mauchiet_id, m.dungtich, m.giaban, c.id AS chaigoc_id, c.tenchai, c.hinhanh, c.dungtichconlai, th.tenthuonghieu
                            FROM mauchiet m
                            JOIN chaigoc c ON m.chaigoc_id = c.id
                            JOIN thuonghieu th ON c.thuonghieu_id = th.id
                            WHERE c.trangthai = 1 AND c.dungtichconlai >= m.dungtich
                            ORDER BY m.giaban ASC LIMIT 4";
            $cmdFallback = $db->prepare($sqlFallback);
            $cmdFallback->execute();
            $dsFlashSale = $cmdFallback->fetchAll(PDO::FETCH_ASSOC);
        }

        include("main.php");
        break;

    case "giohang":
        include("cart.php");
        break;

    case "discoveryset":
        $dsModel = new DISCOVERYSET();
        $dshopqua = $dsModel->layDanhSachHopQua();
        $dssanpham = $dsModel->laySanPhamKhaDung();
        $tonvo = $dsModel->layTonKhoVoChietSet();
        include("discovery_set.php");
        break;

    case "thanhtoan":
        include("checkout.php");
        break;

        case "dangnhap":
        if ($dadangnhap) { chuyenhuong("index.php"); }
        include("login.php");
        break;

    case "dangky":
        if ($dadangnhap) { chuyenhuong("index.php"); }
        include("register.php");
        break;

    case "doimatkhau":
        include("doimatkhau.php");
        break;

    case "profile":
        if (!$dadangnhap) {
            chuyenhuong("index.php?action=dangnhap");
        }
        $nd = new NGUOIDUNG();
        $user = $nd->laythongtinnguoidung($_SESSION["nguoidung"]["email"]);
        if ($user) {
            $_SESSION["nguoidung"] = $user;
        }
        $kh = new KHACHHANG();
        $diachiMacDinh = $kh->laydiachimacdinh($_SESSION["nguoidung"]["id"]);
        $dhang = new DONHANG();
        $dsdon = $dhang->laydonhangtheonguoidung($_SESSION["nguoidung"]["id"]);
        $sodon = count($dsdon);
        $tongchitieu = 0;
        foreach ($dsdon as $d) {
            if ((int)$d["trangthai"] !== 0) {
                $tongchitieu += (float)$d["tongtien"];
            }
        }
        include("profile.php");
        break;

    case "lichsudon":
        if (!$dadangnhap) {
            chuyenhuong("index.php?action=dangnhap");
        }
        $dhang = new DONHANG();
        $dsModel = new DISCOVERYSET();
        $dsdon = $dhang->laydonhangtheonguoidung($_SESSION["nguoidung"]["id"]);
        $dschitiet = [];
        $dsset_don = [];
        foreach ($dsdon as $d) {
            $dschitiet[$d["id"]] = $dhang->laychitietdonhang($d["id"]);
            $dsset_don[$d["id"]] = $dsModel->layChiTietSetTheoDonHang($d["id"]);
        }
        include("order_history.php");
        break;

    case "sothich":
        if (!$dadangnhap) {
            chuyenhuong("index.php?action=dangnhap");
        }
        require_once("../model/sothich.php");
        $stModel = new SOTHICH();
        $nguoidung_id = (int)$_SESSION["nguoidung"]["id"];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $muc_dich = trim($_POST["muc_dich"] ?? "Mua xài hàng ngày");
            $nhom_huong = trim($_POST["nhom_huong"] ?? "Woody");
            $phong_cach = trim($_POST["phong_cach"] ?? "Sang trọng");
            $do_toa_huong = trim($_POST["do_toa_huong"] ?? "Tỏa vừa phải");
            $ngan_sach = trim($_POST["ngan_sach"] ?? "Trung bình");
            $gioi_tinh_huong = trim($_POST["gioi_tinh_huong"] ?? "Unisex");

            $ok = $stModel->luuSoThich($nguoidung_id, $muc_dich, $nhom_huong, $phong_cach, $do_toa_huong, $ngan_sach, $gioi_tinh_huong);
            if ($ok) {
                $_SESSION["sothich_msg"] = "Đã cập nhật gu hương & sở thích cá nhân của bạn thành công!";
            } else {
                $_SESSION["sothich_err"] = "Không thể lưu sở thích vào lúc này. Vui lòng thử lại.";
            }
            chuyenhuong("index.php?action=sothich");
        }

        $currentST = $stModel->laySoThich($nguoidung_id);
        $nhom_tim = !empty($currentST["nhom_huong"]) ? $currentST["nhom_huong"] : "Woody";
        $gt_tim = !empty($currentST["gioi_tinh_huong"]) ? $currentST["gioi_tinh_huong"] : "Unisex";
        $dsGoiY = $stModel->goiYSanPham($nhom_tim, $gt_tim, 4);
        include("user_preference.php");
        break;

    case "danhgiasanpham":
        if (!$dadangnhap) {
            chuyenhuong("index.php?action=dangnhap");
        }
        require_once("../model/danhgia.php");
        $dgModel = new DANHGIA();
        $nguoidung_id = (int)$_SESSION["nguoidung"]["id"];
        $hoten_dg = $_SESSION["nguoidung"]["hoten"] ?? "Khách hàng";

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action_danhgia"])) {
            $chaigoc_id = (int)($_POST["chaigoc_id"] ?? 0);
            $sosao = (int)($_POST["sosao"] ?? 5);
            $do_bamtoa = trim($_POST["do_bamtoa"] ?? "Tỏa vừa (6-8h)");
            $noidung = trim($_POST["noidung"] ?? "");

            if ($chaigoc_id > 0) {
                $kq = $dgModel->luuHoacCapNhatDanhGia($chaigoc_id, $nguoidung_id, $hoten_dg, $sosao, $do_bamtoa, $noidung);
                if ($kq["thanh_cong"]) {
                    $_SESSION["dg_msg"] = $kq["thong_bao"];
                } else {
                    $_SESSION["dg_err"] = $kq["thong_bao"];
                }
            }
            chuyenhuong("index.php?action=danhgiasanpham");
        }

        $dsDanhGiaInfo = $dgModel->laySanPhamDaMuaVaDanhGia($nguoidung_id);
        include("user_reviews.php");
        break;

    case "doihang":
        if (!$dadangnhap) {
            chuyenhuong("index.php?action=dangnhap");
        }
        require_once("../model/doitra.php");
        $dtModel = new DOITRA();
        $nguoidung_id = (int)$_SESSION["nguoidung"]["id"];

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action_gui_doihang"])) {
            $donhang_id = (int)($_POST["donhang_id"] ?? 0);
            $mauchietmoi_id = (int)($_POST["mauchietmoi_id"] ?? 0);
            $soluongmoi = max(1, (int)($_POST["soluongmoi"] ?? 1));
            $lydo = trim($_POST["lydo"] ?? "");

            $checkQuyen = $dtModel->kiemTraDonHangDuocDoiTra($donhang_id, $nguoidung_id);
            if (!$checkQuyen["duoc_doi"]) {
                $_SESSION["doihang_err"] = $checkQuyen["thongbao"];
            } elseif ($mauchietmoi_id <= 0) {
                $_SESSION["doihang_err"] = "Vui lòng chọn sản phẩm / mẫu chiết bạn muốn đổi sang.";
            } elseif (empty($lydo) || mb_strlen($lydo, "UTF-8") < 3) {
                $_SESSION["doihang_err"] = "Vui lòng cung cấp lý do đổi hàng cụ thể để shop hỗ trợ bạn tốt nhất.";
            } else {
                $ok = $dtModel->guiYeuCau($donhang_id, $nguoidung_id, "Đổi hàng", $lydo, $mauchietmoi_id, $soluongmoi);
                if ($ok) {
                    $_SESSION["doihang_msg"] = "Gửi yêu cầu đổi hàng thành công! Đội ngũ TVN Perfume sẽ liên hệ hỗ trợ bạn trong thời gian sớm nhất.";
                } else {
                    $_SESSION["doihang_err"] = "Không thể gửi yêu cầu vào lúc này. Vui lòng thử lại.";
                }
            }
            chuyenhuong("index.php?action=doihang");
        }

        $dsDonHangDoi = $dtModel->layDanhSachDonHangKhaDungDoiTra($nguoidung_id);
        $dsYeuCauDaGui = $dtModel->layTheoNguoiDung($nguoidung_id);
        $dsMauChietMoi = $dtModel->layDanhSachMauChietDoiHang();
        include("user_exchange.php");
        break;

    case "trahang":
        if (!$dadangnhap) {
            chuyenhuong("index.php?action=dangnhap");
        }
        require_once("../model/doitra.php");
        $dtModel = new DOITRA();
        $nguoidung_id = (int)$_SESSION["nguoidung"]["id"];

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action_gui_trahang"])) {
            $donhang_id = (int)($_POST["donhang_id"] ?? 0);
            $lydoChinh = trim($_POST["lydo_chinh"] ?? "");
            $lydoChiTiet = trim($_POST["lydo_chitiet"] ?? "");
            $nganHang = trim($_POST["nganhang"] ?? "");
            $soTK = trim($_POST["sotaikhoan"] ?? "");
            $chuTK = trim($_POST["chutaikhoan"] ?? "");

            $checkQuyen = $dtModel->kiemTraDonHangDuocDoiTra($donhang_id, $nguoidung_id);
            if (!$checkQuyen["duoc_doi"]) {
                $_SESSION["trahang_err"] = $checkQuyen["thongbao"];
            } elseif (empty($lydoChinh) && empty($lydoChiTiet)) {
                $_SESSION["trahang_err"] = "Vui lòng cung cấp lý do trả hàng để shop hỗ trợ bạn tốt nhất.";
            } elseif (empty($soTK) || empty($nganHang) || empty($chuTK)) {
                $_SESSION["trahang_err"] = "Vui lòng nhập đầy đủ thông tin tài khoản ngân hàng để nhận tiền hoàn.";
            } else {
                $lyDoTongHop = "Lý do: " . ($lydoChinh ? "[$lydoChinh] " : "") . $lydoChiTiet;
                $lyDoTongHop .= " | TT Hoàn tiền: $nganHang - STK: $soTK - Chủ TK: " . mb_strtoupper($chuTK, "UTF-8");
                $ok = $dtModel->guiYeuCau($donhang_id, $nguoidung_id, "Trả hàng", $lyDoTongHop, null, 0);
                if ($ok) {
                    $_SESSION["trahang_msg"] = "Gửi yêu cầu trả hàng & hoàn tiền thành công! Đội ngũ TVN Perfume sẽ liên hệ xác nhận và tiến hành hoàn tiền cho bạn.";
                } else {
                    $_SESSION["trahang_err"] = "Không thể gửi yêu cầu vào lúc này. Vui lòng thử lại.";
                }
            }
            chuyenhuong("index.php?action=trahang");
        }

        $dsDonHangTra = $dtModel->layDanhSachDonHangKhaDungDoiTra($nguoidung_id);
        $dsYeuCauDaGui = $dtModel->layTheoNguoiDung($nguoidung_id);
        include("user_return.php");
        break;

    case "tracuudon":
        $madon = (int)($_GET["txtmadon"] ?? 0);
        $sdt = trim($_GET["txtsdt"] ?? "");
        $donhang = null;
        $chitiet = [];
        $dsset_don = [];
        $lichsuvanchuyen = [];
        $deliveryProgress = 10;
        if ($madon > 0 && $sdt !== "") {
            $dhang = new DONHANG();
            $dsModel = new DISCOVERYSET();
            $donhang = $dhang->tracuudonhang($madon, $sdt);
            if ($donhang) {
                $chitiet = $dhang->laychitietdonhang($madon);
                $dsset_don = $dsModel->layChiTietSetTheoDonHang($madon);
                $lichsuvanchuyen = $dhang->layLichSuVanChuyen($madon);
                $tt = (int)$donhang["trangthai"];
                if ($tt === 4) {
                    $deliveryProgress = 100;
                } elseif ($tt === 3) {
                    $deliveryProgress = 85;
                } elseif ($tt === 2) {
                    $deliveryProgress = 50;
                } elseif ($tt === 1) {
                    $deliveryProgress = 10;
                } else {
                    $deliveryProgress = 0;
                }
            } else {
                $loi = "Không tìm thấy đơn hàng #" . $madon . " với số điện thoại " . $sdt . ".";
            }
        }
        include("order_tracking.php");
        break;

        case "vnpay_return":
        $vnpay = new VNPAY();
        $hopLe = $vnpay->kiemTrachuky($_GET);
        $donhang_id = (int)($_GET["vnp_TxnRef"] ?? 0);
        $vnp_ResponseCode = $_GET["vnp_ResponseCode"] ?? "";
        $vnp_TransactionStatus = $_GET["vnp_TransactionStatus"] ?? "";
        $vnp_TransactionNo = $_GET["vnp_TransactionNo"] ?? "";
        $vnp_Amount = isset($_GET["vnp_Amount"]) ? ((float)$_GET["vnp_Amount"] / 100) : 0;

        $thanhcong = ($hopLe && $vnp_ResponseCode === "00" && $vnp_TransactionStatus === "00");

        $dhang = new DONHANG();
        $dsModel = new DISCOVERYSET();
        $donhang = $dhang->laydonhang($donhang_id);
        $chitiet = [];
        $dsset_don = [];
        if ($donhang) {
            if ($thanhcong) {
                $dhang->capnhatthanhtoanvnpay($donhang_id, 1, $vnp_TransactionNo);
                $donhang["datt"] = 1;
                $donhang["vnp_transaction_no"] = $vnp_TransactionNo;
            }
            $chitiet = $dhang->laychitietdonhang($donhang_id);
            $dsset_don = $dsModel->layChiTietSetTheoDonHang($donhang_id);
        }
        include("vnpay_return.php");
        break;

    case "hoantat":
        $dhid = (int)($_SESSION["donhang_vuadat"] ?? 0);
        if ($dhid > 0) {
            $dhang = new DONHANG();
            $dsModel = new DISCOVERYSET();
            $donhang = $dhang->laydonhang($dhid);
            if ($donhang) {
                $chitiet = $dhang->laychitietdonhang($dhid);
                $dsset_don = $dsModel->layChiTietSetTheoDonHang($dhid);
                include("success.php");
                break;
            }
        }
        chuyenhuong("index.php");
        break;
}
?>
