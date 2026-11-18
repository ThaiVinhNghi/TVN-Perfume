<?php
if (!defined("GIOHANG_TOIDA")) {
    define("GIOHANG_TOIDA", 20);
}

function giohang_batdau() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["giohang"]) || !is_array($_SESSION["giohang"])) {
        $_SESSION["giohang"] = [];
    }
    if (!isset($_SESSION["giohang_set"]) || !is_array($_SESSION["giohang_set"])) {
        $_SESSION["giohang_set"] = [];
    }
}

function giohang_ml($x) {
    return rtrim(rtrim(number_format((float)$x, 1, ".", ""), "0"), ".");
}

function giohang_laymau($mauchiet_id) {
    $dbcon = DATABASE::connect();
    try {
        $cmd = $dbcon->prepare(
            "SELECT m.id, m.chaigoc_id, m.dungtich, m.giaban, m.trangthai,
                    c.dungtichconlai, c.trangthai AS chai_trangthai
             FROM mauchiet m JOIN chaigoc c ON c.id = m.chaigoc_id
             WHERE m.id = :id"
        );
        $cmd->bindValue(":id", $mauchiet_id);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error_message = $e->getMessage();
        echo "<p>Lỗi truy vấn: $error_message</p>";
        exit();
    }
}

function giohang_tongml_dangco($boqua_mid = 0, $boqua_setkey = "") {
    giohang_batdau();
    $mltheochai = [];
    foreach ($_SESSION["giohang"] as $mid => $sl) {
        $mid = (int)$mid;
        if ($mid === (int)$boqua_mid) {
            continue;
        }
        $x = giohang_laymau($mid);
        if ($x) {
            $cid = (int)$x["chaigoc_id"];
            $mltheochai[$cid] = ($mltheochai[$cid] ?? 0.0) + (float)$x["dungtich"] * (int)$sl;
        }
    }
    foreach ($_SESSION["giohang_set"] as $skey => $s) {
        if ($skey === $boqua_setkey) {
            continue;
        }
        $slSet = max(1, (int)($s["soluong"] ?? 1));
        foreach (($s["mauchiet_ids"] ?? []) as $mid) {
            $x = giohang_laymau((int)$mid);
            if ($x) {
                $cid = (int)$x["chaigoc_id"];
                $mltheochai[$cid] = ($mltheochai[$cid] ?? 0.0) + (float)$x["dungtich"] * $slSet;
            }
        }
    }
    return $mltheochai;
}

function themhangvaogio($mauchiet_id, $soluong) {
    giohang_batdau();
    $mauchiet_id = (int)$mauchiet_id;
    $soluong = (int)$soluong;
    if ($mauchiet_id <= 0 || $soluong <= 0) {
        return "Vui lòng chọn mẫu chiết và số lượng.";
    }
    $m = giohang_laymau($mauchiet_id);
    if (!$m || $m["trangthai"] != 1 || $m["chai_trangthai"] != 1) {
        return "Mẫu này hiện không bán.";
    }
    $dung = (float)$m["dungtich"];
    $dacotronggio = isset($_SESSION["giohang"][$mauchiet_id]) ? (int)$_SESSION["giohang"][$mauchiet_id] : 0;
    $moi = $dacotronggio + $soluong;
    if ($moi > GIOHANG_TOIDA) {
        return "Mỗi dung tích chỉ mua tối đa " . GIOHANG_TOIDA . " mẫu một lần.";
    }

    $mlkhacMap = giohang_tongml_dangco($mauchiet_id);
    $mlkhac = $mlkhacMap[(int)$m["chaigoc_id"]] ?? 0.0;
    $conlai = (float)$m["dungtichconlai"];
    if ($mlkhac + $dung * $moi > $conlai + 0.0001) {
        $them = (int)floor(($conlai - $mlkhac - $dung * $dacotronggio) / $dung + 0.0001);
        if ($them > 0) {
            return "Chỉ có thể thêm tối đa " . $them . " mẫu " . giohang_ml($dung) . " ml nữa.";
        }
        return "Mẫu này đã hết hoặc bạn đã thêm hết số còn lại vào giỏ.";
    }
    $_SESSION["giohang"][$mauchiet_id] = $moi;
    return "";
}

function themsetvaogio($soong, $dungtich, $mauchiet_ids, $tenkhach = "", $loinhan = "") {
    giohang_batdau();
    $soong = (int)$soong;
    $dungtich = (float)$dungtich;
    if (!in_array($soong, [3, 5], true)) {
        return "Kích cỡ hộp Discovery Set không hợp lệ (chỉ hỗ trợ 3 hoặc 5 mùi).";
    }
    if (!in_array((int)$dungtich, [2, 5], true)) {
        return "Dung tích ống chiết không hợp lệ (chỉ hỗ trợ 2ml hoặc 5ml).";
    }
    if (!is_array($mauchiet_ids) || count($mauchiet_ids) !== $soong) {
        return "Vui lòng chọn đủ " . $soong . " mùi hương vào hộp Discovery Set.";
    }

    require_once(__DIR__ . "/discoveryset.php");
    $dsModel = new DISCOVERYSET();
    $hopqua = $dsModel->layHopQuaTheoSoOng($soong);
    if (!$hopqua || (int)$hopqua["soluongton"] < 1) {
        return "Hộp quà Discovery Set " . $soong . " ống hiện đã tạm hết kho.";
    }

    $tonVo = $dsModel->layTonKhoVoChietSet();
    $voHienTai = (int)($tonVo[(string)(int)$dungtich]["soluongton"] ?? 0);
    if ($voHienTai < $soong) {
        return "Kho vỏ chai chiết " . giohang_ml($dungtich) . "ml không đủ " . $soong . " ống để đóng gói set.";
    }

    $mlDangCo = giohang_tongml_dangco();
    $mlCanThem = [];
    $cleanIds = [];
    foreach ($mauchiet_ids as $mid) {
        $mid = (int)$mid;
        $m = giohang_laymau($mid);
        if (!$m || (int)$m["trangthai"] !== 1 || (int)$m["chai_trangthai"] !== 1 || (float)$m["dungtich"] != $dungtich) {
            return "Một mùi hương đã chọn hiện không khả dụng ở dung tích " . giohang_ml($dungtich) . "ml.";
        }
        $cid = (int)$m["chaigoc_id"];
        $mlCanThem[$cid] = ($mlCanThem[$cid] ?? 0.0) + $dungtich;
        $conlai = (float)$m["dungtichconlai"];
        if (($mlDangCo[$cid] ?? 0.0) + $mlCanThem[$cid] > $conlai + 0.0001) {
            return "Một chai gốc bạn chọn không đủ số ml còn lại trong kho để phối vào hộp.";
        }
        $cleanIds[] = $mid;
    }

    $tenkhach = mb_substr(trim((string)$tenkhach), 0, 60, "UTF-8");
    $loinhan = mb_substr(trim((string)$loinhan), 0, 200, "UTF-8");

    $key = "ds_" . substr(md5($soong . "_" . $dungtich . "_" . implode("-", $cleanIds) . "_" . $tenkhach . "_" . $loinhan), 0, 10);
    if (isset($_SESSION["giohang_set"][$key])) {
        $moi = (int)$_SESSION["giohang_set"][$key]["soluong"] + 1;
        if ($moi > 10) {
            return "Mỗi Discovery Set cá nhân hóa tối đa 10 hộp một đơn.";
        }
        $_SESSION["giohang_set"][$key]["soluong"] = $moi;
    } else {
        $_SESSION["giohang_set"][$key] = [
            "key"          => $key,
            "hopqua_id"    => (int)$hopqua["id"],
            "soong"        => $soong,
            "dungtich"     => $dungtich,
            "tenkhach"     => $tenkhach,
            "loinhan"      => $loinhan,
            "mauchiet_ids" => $cleanIds,
            "soluong"      => 1,
        ];
    }
    return "";
}

function capnhatsoluong($mauchiet_id, $soluong) {
    giohang_batdau();
    $mauchiet_id = (int)$mauchiet_id;
    if (!isset($_SESSION["giohang"][$mauchiet_id])) {
        return;
    }
    $soluong = (int)$soluong;
    if ($soluong <= 0) {
        unset($_SESSION["giohang"][$mauchiet_id]);
    } else {
        $_SESSION["giohang"][$mauchiet_id] = min($soluong, GIOHANG_TOIDA);
    }
}

function capnhatsoluongset($setkey, $soluong) {
    giohang_batdau();
    if (!isset($_SESSION["giohang_set"][$setkey])) {
        return;
    }
    $soluong = (int)$soluong;
    if ($soluong <= 0) {
        unset($_SESSION["giohang_set"][$setkey]);
    } else {
        $_SESSION["giohang_set"][$setkey]["soluong"] = min($soluong, 10);
    }
}

function xoamotmathang($mauchiet_id) {
    giohang_batdau();
    unset($_SESSION["giohang"][(int)$mauchiet_id]);
}

function xoasettronggio($setkey) {
    giohang_batdau();
    unset($_SESSION["giohang_set"][$setkey]);
}

function xoagiohang() {
    giohang_batdau();
    $_SESSION["giohang"] = [];
    $_SESSION["giohang_set"] = [];
}

function demhangtronggio() {
    giohang_batdau();
    return count($_SESSION["giohang"]) + count($_SESSION["giohang_set"]);
}

function demsoluongtronggio() {
    giohang_batdau();
    $slLe = array_sum(array_map("intval", $_SESSION["giohang"]));
    $slSet = 0;
    foreach ($_SESSION["giohang_set"] as $s) {
        $slSet += max(1, (int)($s["soluong"] ?? 1));
    }
    return $slLe + $slSet;
}

function laygiohang(&$daxoa = null) {
    giohang_batdau();
    $daxoa = [];
    $gio = $_SESSION["giohang"];
    if (count($gio) == 0) {
        return [];
    }
    $ids = array_map("intval", array_keys($gio));
    $cho = implode(",", array_fill(0, count($ids), "?"));
    $dbcon = DATABASE::connect();
    try {
        $cmd = $dbcon->prepare(
            "SELECT m.id, m.chaigoc_id, m.dungtich, m.giaban, m.trangthai,
                    c.tenchai, c.hinhanh, c.dungtichchai, c.dungtichconlai, c.trangthai AS chai_trangthai,
                    t.tenthuonghieu
             FROM mauchiet m
             JOIN chaigoc c ON c.id = m.chaigoc_id
             JOIN thuonghieu t ON t.id = c.thuonghieu_id
             WHERE m.id IN ($cho)"
        );
        $cmd->execute($ids);
        $dulieu = [];
        foreach ($cmd->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $dulieu[(int)$r["id"]] = $r;
        }
    } catch (PDOException $e) {
        $error_message = $e->getMessage();
        echo "<p>Lỗi truy vấn: $error_message</p>";
        exit();
    }

    $mltheochai = giohang_tongml_dangco();
    $ds = [];
    foreach ($gio as $id => $sl) {
        $id = (int)$id;
        $r = $dulieu[$id] ?? null;
        if (!$r || $r["trangthai"] != 1 || $r["chai_trangthai"] != 1) {
            unset($_SESSION["giohang"][$id]);
            $daxoa[] = $r ? ($r["tenchai"] . " " . giohang_ml($r["dungtich"]) . " ml") : "Một sản phẩm";
            continue;
        }
        $sl = (int)$sl;
        $dung = (float)$r["dungtich"];
        $conlai = (float)$r["dungtichconlai"];
        $ml = $dung * $sl;
        $ds[] = [
            "id"            => $id,
            "chaigoc_id"    => $r["chaigoc_id"],
            "tenchai"       => $r["tenchai"],
            "tenthuonghieu" => $r["tenthuonghieu"],
            "hinhanh"       => $r["hinhanh"],
            "dungtich"      => $dung,
            "dungtichchai"  => (float)($r["dungtichchai"] ?? 0),
            "giaban"        => (float)$r["giaban"],
            "soluong"       => $sl,
            "thanhtien"     => (float)$r["giaban"] * $sl,
            "ml"            => $ml,
            "conlai"        => $conlai,
            "soluongco"     => (int)floor($conlai / $dung + 0.0001),
            "thieu"         => ($mltheochai[(int)$r["chaigoc_id"]] ?? $ml) > $conlai + 0.0001,
        ];
    }
    return $ds;
}

function laygiohangset() {
    giohang_batdau();
    if (empty($_SESSION["giohang_set"])) {
        return [];
    }
    require_once(__DIR__ . "/discoveryset.php");
    $dsModel = new DISCOVERYSET();
    $dbcon = DATABASE::connect();
    $tonVo = $dsModel->layTonKhoVoChietSet();
    $mlToanGio = giohang_tongml_dangco();

    $voCanTheoDt = [];
    $hopCanTheoId = [];
    foreach ($_SESSION["giohang_set"] as $s) {
        $sl = max(1, (int)($s["soluong"] ?? 1));
        $dtKey = (string)(int)$s["dungtich"];
        $voCanTheoDt[$dtKey] = ($voCanTheoDt[$dtKey] ?? 0) + ((int)$s["soong"] * $sl);
        $hqId = (int)$s["hopqua_id"];
        $hopCanTheoId[$hqId] = ($hopCanTheoId[$hqId] ?? 0) + $sl;
    }

    $cmdMau = $dbcon->prepare(
        "SELECT m.id, m.chaigoc_id, m.dungtich, m.giaban, m.trangthai,
                c.tenchai, c.hinhanh, c.dungtichconlai, c.trangthai AS chai_trangthai,
                t.tenthuonghieu
         FROM mauchiet m
         JOIN chaigoc c ON c.id = m.chaigoc_id
         JOIN thuonghieu t ON t.id = c.thuonghieu_id
         WHERE m.id = :id"
    );

    $result = [];
    foreach ($_SESSION["giohang_set"] as $key => $s) {
        $hop = $dsModel->layHopQuaTheoId((int)$s["hopqua_id"]);
        if (!$hop) {
            unset($_SESSION["giohang_set"][$key]);
            continue;
        }
        $sl = max(1, (int)($s["soluong"] ?? 1));
        $items = [];
        $giaLe = 0;
        $thieu = false;
        $lyDoThieu = "";

        if ((int)$hop["soluongton"] < ($hopCanTheoId[(int)$hop["id"]] ?? $sl)) {
            $thieu = true;
            $lyDoThieu = "Kho hộp quà chỉ còn " . (int)$hop["soluongton"] . " hộp.";
        }

        $dtKey = (string)(int)$s["dungtich"];
        $voTon = (int)($tonVo[$dtKey]["soluongton"] ?? 0);
        if (!$thieu && $voTon < ($voCanTheoDt[$dtKey] ?? 0)) {
            $thieu = true;
            $lyDoThieu = "Kho vỏ chiết " . giohang_ml($s["dungtich"]) . "ml chỉ còn " . $voTon . " ống.";
        }

        $hopLe = true;
        foreach (($s["mauchiet_ids"] ?? []) as $mid) {
            $cmdMau->bindValue(":id", (int)$mid, PDO::PARAM_INT);
            $cmdMau->execute();
            $r = $cmdMau->fetch(PDO::FETCH_ASSOC);
            if (!$r || (int)$r["trangthai"] !== 1 || (int)$r["chai_trangthai"] !== 1) {
                $hopLe = false;
                break;
            }
            $giaLe += (float)$r["giaban"];
            $cid = (int)$r["chaigoc_id"];
            if (!$thieu && ($mlToanGio[$cid] ?? 0) > (float)$r["dungtichconlai"] + 0.0001) {
                $thieu = true;
                $lyDoThieu = $r["tenchai"] . " chỉ còn " . giohang_ml($r["dungtichconlai"]) . "ml trong kho.";
            }
            $items[] = [
                "mauchiet_id"   => (int)$r["id"],
                "chaigoc_id"    => $cid,
                "tenchai"       => $r["tenchai"],
                "tenthuonghieu" => $r["tenthuonghieu"],
                "hinhanh"       => $r["hinhanh"],
                "dungtich"      => (float)$r["dungtich"],
                "giaban"        => (float)$r["giaban"],
            ];
        }

        if (!$hopLe || count($items) !== (int)$s["soong"]) {
            unset($_SESSION["giohang_set"][$key]);
            continue;
        }

        $ptGiam = (int)$hop["phantramgiam"];
        $giaCombo = round(($giaLe * (100 - $ptGiam) / 100) / 1000) * 1000;
        $tietKiem = max(0, $giaLe - $giaCombo);

        $result[] = [
            "key"          => $key,
            "hopqua_id"    => (int)$hop["id"],
            "tenhop"       => $hop["tenhop"],
            "mahop"        => $hop["mahop"],
            "soong"        => (int)$s["soong"],
            "dungtich"     => (float)$s["dungtich"],
            "phantramgiam" => $ptGiam,
            "tenkhach"     => $s["tenkhach"] ?? "",
            "loinhan"      => $s["loinhan"] ?? "",
            "soluong"      => $sl,
            "giagoc_le"    => $giaLe,
            "giaban_combo" => $giaCombo,
            "tietkiem"     => $tietKiem,
            "thanhtien"    => $giaCombo * $sl,
            "items"        => $items,
            "thieu"        => $thieu,
            "lydothieu"    => $lyDoThieu,
        ];
    }
    return $result;
}

function tinhtiengiohang($ds, $dsset = []) {
    $tong = 0;
    foreach ($ds as $d) {
        $tong += $d["thanhtien"];
    }
    foreach ($dsset as $s) {
        $tong += $s["thanhtien"];
    }
    return $tong;
}

function giohang_cothieu($ds, $dsset = []) {
    foreach ($ds as $d) {
        if ($d["thieu"]) {
            return true;
        }
    }
    foreach ($dsset as $s) {
        if ($s["thieu"]) {
            return true;
        }
    }
    return false;
}
?>
