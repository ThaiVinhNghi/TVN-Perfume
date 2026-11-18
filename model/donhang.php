<?php
class DONHANG {

    public function taodonhang($nguoidung_id, $diachi_id, $giohang, $ghichu = null, $phuongthuc_tt = "cod", $tiengiam = 0, $makm = null, $toado = null, $giohang_set = []) {
        if (empty($giohang) && empty($giohang_set)) {
            throw new Exception("Giỏ hàng rỗng.");
        }
        $dbcon = DATABASE::connect();
        $dbcon->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        require_once(__DIR__ . "/vochiet.php");
        require_once(__DIR__ . "/discoveryset.php");
        $vc = new VOCHIET();
        $dsModel = new DISCOVERYSET();
        $dsModel->taobangneuchuaco($dbcon);

        try {
            $dbcon->beginTransaction();

            $dong = [];
            $setsToInsert = [];
            $mltheochai = [];
            $votheodungtich = [];
            $hoptheoid = [];
            $tongtien = 0;

            $cmd = $dbcon->prepare(
                "SELECT m.id, m.chaigoc_id, m.dungtich, m.giaban, c.tenchai, t.tenthuonghieu
                 FROM mauchiet m
                 JOIN chaigoc c ON c.id = m.chaigoc_id
                 JOIN thuonghieu t ON t.id = c.thuonghieu_id
                 WHERE m.id = :id AND m.trangthai = 1 AND c.trangthai = 1"
            );
            foreach ($giohang as $mauchiet_id => $soluong) {
                $soluong = (int)$soluong;
                if ($soluong <= 0) {
                    continue;
                }
                $cmd->bindValue(":id", (int)$mauchiet_id);
                $cmd->execute();
                $m = $cmd->fetch(PDO::FETCH_ASSOC);
                if (!$m) {
                    throw new Exception("Có sản phẩm không còn bán.");
                }
                $ml = (float)$m["dungtich"] * $soluong;
                $thanhtien = (float)$m["giaban"] * $soluong;
                $dong[] = [
                    "mauchiet_id" => $m["id"],
                    "chaigoc_id"  => $m["chaigoc_id"],
                    "tenchai"     => $m["tenchai"],
                    "dungtich"    => $m["dungtich"],
                    "dongia"      => $m["giaban"],
                    "soluong"     => $soluong,
                    "thanhtien"   => $thanhtien,
                    "mltru"       => $ml,
                ];
                $mltheochai[(int)$m["chaigoc_id"]] = ($mltheochai[(int)$m["chaigoc_id"]] ?? 0.0) + $ml;
                $dtKey = (string)(float)$m["dungtich"];
                $votheodungtich[$dtKey] = ($votheodungtich[$dtKey] ?? 0) + $soluong;
                $tongtien += $thanhtien;
            }

            if (!empty($giohang_set)) {
                $cmdHop = $dbcon->prepare("SELECT * FROM hopqua WHERE id = :id AND trangthai = 1 FOR UPDATE");
                foreach ($giohang_set as $setItem) {
                    $slSet = max(1, (int)($setItem["soluong"] ?? 1));
                    $soOng = (int)($setItem["soong"] ?? 0);
                    $dungTichOng = (float)($setItem["dungtich"] ?? 0);
                    $hopId = (int)($setItem["hopqua_id"] ?? 0);
                    $mids = $setItem["mauchiet_ids"] ?? [];

                    if (!in_array($soOng, [3, 5], true) || count($mids) !== $soOng) {
                        throw new Exception("Thông tin Discovery Set không hợp lệ.");
                    }

                    $cmdHop->bindValue(":id", $hopId, PDO::PARAM_INT);
                    $cmdHop->execute();
                    $hopRow = $cmdHop->fetch(PDO::FETCH_ASSOC);
                    if (!$hopRow) {
                        throw new Exception("Loại hộp quà Discovery Set không tồn tại.");
                    }

                    $giaLeSet = 0;
                    $ctSetItems = [];
                    foreach ($mids as $mid) {
                        $cmd->bindValue(":id", (int)$mid, PDO::PARAM_INT);
                        $cmd->execute();
                        $m = $cmd->fetch(PDO::FETCH_ASSOC);
                        if (!$m || (float)$m["dungtich"] != $dungTichOng) {
                            throw new Exception("Một mùi hương trong Discovery Set hiện không khả dụng.");
                        }
                        $mlCan = $dungTichOng * $slSet;
                        $mltheochai[(int)$m["chaigoc_id"]] = ($mltheochai[(int)$m["chaigoc_id"]] ?? 0.0) + $mlCan;
                        $giaLeSet += (float)$m["giaban"];
                        $ctSetItems[] = [
                            "chaigoc_id"    => (int)$m["chaigoc_id"],
                            "mauchiet_id"   => (int)$m["id"],
                            "tenchai"       => $m["tenchai"],
                            "tenthuonghieu" => $m["tenthuonghieu"],
                            "dungtich"      => $dungTichOng,
                            "giale"         => (float)$m["giaban"],
                            "mltru"         => $mlCan,
                        ];
                    }

                    $ptGiam = (int)$hopRow["phantramgiam"];
                    $giaCombo = round(($giaLeSet * (100 - $ptGiam) / 100) / 1000) * 1000;
                    $thanhTienSet = $giaCombo * $slSet;
                    $tongtien += $thanhTienSet;

                    $dtKey = (string)$dungTichOng;
                    $votheodungtich[$dtKey] = ($votheodungtich[$dtKey] ?? 0) + ($soOng * $slSet);
                    $hoptheoid[$hopId] = ($hoptheoid[$hopId] ?? 0) + $slSet;

                    $setsToInsert[] = [
                        "hopqua_id"    => $hopId,
                        "soong"        => $soOng,
                        "dungtich_ong" => $dungTichOng,
                        "tenkhach"     => mb_substr(trim((string)($setItem["tenkhach"] ?? "")), 0, 80, "UTF-8"),
                        "loinhan"      => mb_substr(trim((string)($setItem["loinhan"] ?? "")), 0, 255, "UTF-8"),
                        "soluong"      => $slSet,
                        "giagoc_le"    => $giaLeSet,
                        "giaban_combo" => $giaCombo,
                        "thanhtien"    => $thanhTienSet,
                        "items"        => $ctSetItems,
                    ];
                }
            }

            if (empty($dong) && empty($setsToInsert)) {
                throw new Exception("Giỏ hàng rỗng.");
            }

            $phivanchuyen = ($tongtien >= 500000 || $tongtien <= 0) ? 0 : 30000;
            $tongcong = max(0, $tongtien + $phivanchuyen - (float)$tiengiam);
            $ghichudon = $ghichu . ($phivanchuyen > 0 ? " | Phí ship: 30.000đ" : " | Miễn phí ship");
            if (!empty($setsToInsert)) {
                $ghichudon .= " | Gồm " . count($setsToInsert) . " Discovery Set cá nhân hóa";
            }
            if (!empty($makm) && (float)$tiengiam > 0) {
                $ghichudon .= " | Voucher ($makm): -" . number_format((float)$tiengiam, 0, ',', '.') . "đ";
            }

            try {
                $cmd = $dbcon->prepare(
                    "INSERT INTO donhang (nguoidung_id, diachi_id, tongtien, phivanchuyen, trangthai, ghichu, hinhthucthanhtoan, toado)
                     VALUES (:nd, :dc, :tt, :ship, 1, :gc, :pt, :td)"
                );
                $cmd->bindValue(":nd", $nguoidung_id);
                $cmd->bindValue(":dc", $diachi_id);
                $cmd->bindValue(":tt", $tongcong);
                $cmd->bindValue(":ship", $phivanchuyen);
                $cmd->bindValue(":gc", $ghichudon);
                $cmd->bindValue(":pt", strtoupper($phuongthuc_tt));
                $cmd->bindValue(":td", $toado);
                $cmd->execute();
            } catch (PDOException $ex) {
                $cmd = $dbcon->prepare(
                    "INSERT INTO donhang (nguoidung_id, diachi_id, tongtien, trangthai, ghichu, toado)
                     VALUES (:nd, :dc, :tt, 1, :gc, :td)"
                );
                $cmd->bindValue(":nd", $nguoidung_id);
                $cmd->bindValue(":dc", $diachi_id);
                $cmd->bindValue(":tt", $tongcong);
                $cmd->bindValue(":gc", $ghichudon);
                $cmd->bindValue(":td", $toado);
                $cmd->execute();
            }
            $donhang_id = $dbcon->lastInsertId();

            ksort($votheodungtich);
            foreach ($votheodungtich as $dtStr => $slVo) {
                $dtFloat = (float)$dtStr;
                if (in_array((int)$dtFloat, [2, 5, 10, 20], true)) {
                    $vc->trusoluongchat($dbcon, $dtFloat, $slVo);
                }
            }

            ksort($hoptheoid);
            foreach ($hoptheoid as $hqId => $slHop) {
                $dsModel->truKhoHopQua($dbcon, $hqId, $slHop);
            }

            ksort($mltheochai);
            $trutk = $dbcon->prepare(
                "UPDATE chaigoc
                 SET dungtichconlai = dungtichconlai - :ml, luotmua = luotmua + 1
                 WHERE id = :id AND dungtichconlai >= :ml2"
            );
            $laycon = $dbcon->prepare("SELECT dungtichconlai FROM chaigoc WHERE id = :id");
            $ghilog = $dbcon->prepare(
                "INSERT INTO nhatkykho (chaigoc_id, donhang_id, loai, thaydoi, conlaisau, ghichu)
                 VALUES (:chai, :dh, 2, :thaydoi, :conlai, :gc)"
            );
            foreach ($mltheochai as $chaigoc_id => $ml) {
                $trutk->bindValue(":ml", $ml);
                $trutk->bindValue(":ml2", $ml);
                $trutk->bindValue(":id", $chaigoc_id);
                $trutk->execute();
                if ($trutk->rowCount() === 0) {
                    throw new Exception("Một chai gốc không còn đủ dung dịch (ml) để chiết.");
                }
                $laycon->bindValue(":id", $chaigoc_id);
                $laycon->execute();
                $conlai = $laycon->fetchColumn();

                $ghilog->bindValue(":chai", $chaigoc_id);
                $ghilog->bindValue(":dh", $donhang_id);
                $ghilog->bindValue(":thaydoi", -$ml);
                $ghilog->bindValue(":conlai", $conlai);
                $ghilog->bindValue(":gc", "Bán đơn #" . $donhang_id . (!empty($setsToInsert) ? " (gồm Discovery Set)" : ""));
                $ghilog->execute();
            }

            if (!empty($dong)) {
                $cmd = $dbcon->prepare(
                    "INSERT INTO donhangct (donhang_id, mauchiet_id, dungtich, dongia, soluong, thanhtien, mltru)
                     VALUES (:dh, :mc, :dt, :dg, :sl, :tt, :ml)"
                );
                foreach ($dong as $d) {
                    $cmd->bindValue(":dh", $donhang_id);
                    $cmd->bindValue(":mc", $d["mauchiet_id"]);
                    $cmd->bindValue(":dt", $d["dungtich"]);
                    $cmd->bindValue(":dg", $d["dongia"]);
                    $cmd->bindValue(":sl", $d["soluong"]);
                    $cmd->bindValue(":tt", $d["thanhtien"]);
                    $cmd->bindValue(":ml", $d["mltru"]);
                    $cmd->execute();
                }
            }

            if (!empty($setsToInsert)) {
                $cmdSet = $dbcon->prepare(
                    "INSERT INTO donhang_discoveryset (donhang_id, hopqua_id, soong, dungtich_ong, tenkhach, loinhan, soluong, giagoc_le, giaban_combo, thanhtien)
                     VALUES (:dh, :hq, :so, :dt, :tk, :ln, :sl, :gl, :gc, :tt)"
                );
                $cmdSetCT = $dbcon->prepare(
                    "INSERT INTO donhang_discoveryset_ct (discoveryset_id, chaigoc_id, mauchiet_id, tenchai, tenthuonghieu, dungtich, giale, mltru)
                     VALUES (:sid, :cg, :mc, :tc, :th, :dt, :gl, :ml)"
                );
                foreach ($setsToInsert as $s) {
                    $cmdSet->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                    $cmdSet->bindValue(":hq", $s["hopqua_id"], PDO::PARAM_INT);
                    $cmdSet->bindValue(":so", $s["soong"], PDO::PARAM_INT);
                    $cmdSet->bindValue(":dt", $s["dungtich_ong"]);
                    $cmdSet->bindValue(":tk", $s["tenkhach"]);
                    $cmdSet->bindValue(":ln", $s["loinhan"]);
                    $cmdSet->bindValue(":sl", $s["soluong"], PDO::PARAM_INT);
                    $cmdSet->bindValue(":gl", $s["giagoc_le"]);
                    $cmdSet->bindValue(":gc", $s["giaban_combo"]);
                    $cmdSet->bindValue(":tt", $s["thanhtien"]);
                    $cmdSet->execute();
                    $setId = $dbcon->lastInsertId();

                    foreach ($s["items"] as $item) {
                        $cmdSetCT->bindValue(":sid", $setId, PDO::PARAM_INT);
                        $cmdSetCT->bindValue(":cg", $item["chaigoc_id"], PDO::PARAM_INT);
                        $cmdSetCT->bindValue(":mc", $item["mauchiet_id"], PDO::PARAM_INT);
                        $cmdSetCT->bindValue(":tc", $item["tenchai"]);
                        $cmdSetCT->bindValue(":th", $item["tenthuonghieu"]);
                        $cmdSetCT->bindValue(":dt", $item["dungtich"]);
                        $cmdSetCT->bindValue(":gl", $item["giale"]);
                        $cmdSetCT->bindValue(":ml", $item["mltru"]);
                        $cmdSetCT->execute();
                    }
                }
            }

            $dbcon->commit();
            $this->taoLichSuVanChuyen($donhang_id, 1);
            return $donhang_id;
        } catch (Exception $e) {
            if ($dbcon->inTransaction()) {
                $dbcon->rollBack();
            }
            throw $e;
        }
    }

    public function huydonhang($donhang_id) {
        $dbcon = DATABASE::connect();
        $dbcon->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        require_once(__DIR__ . "/vochiet.php");
        require_once(__DIR__ . "/discoveryset.php");
        $vc = new VOCHIET();
        $dsModel = new DISCOVERYSET();
        $dsModel->taobangneuchuaco($dbcon);

        try {
            $dbcon->beginTransaction();

            $cmd = $dbcon->prepare("SELECT trangthai FROM donhang WHERE id = :id FOR UPDATE");
            $cmd->bindValue(":id", $donhang_id);
            $cmd->execute();
            $trangthai = $cmd->fetchColumn();
            if ($trangthai === false) {
                throw new Exception("Không tìm thấy đơn hàng.");
            }
            if ((int)$trangthai === 0 || (int)$trangthai === 4) {
                throw new Exception("Đơn này không thể hủy.");
            }

            $mlHoan = [];
            $cmd = $dbcon->prepare(
                "SELECT m.chaigoc_id, SUM(ct.mltru) AS ml
                 FROM donhangct ct JOIN mauchiet m ON m.id = ct.mauchiet_id
                 WHERE ct.donhang_id = :id
                 GROUP BY m.chaigoc_id"
            );
            $cmd->bindValue(":id", $donhang_id);
            $cmd->execute();
            foreach ($cmd->fetchAll(PDO::FETCH_ASSOC) as $d) {
                $mlHoan[(int)$d["chaigoc_id"]] = ($mlHoan[(int)$d["chaigoc_id"]] ?? 0.0) + (float)$d["ml"];
            }

            $cmdSetML = $dbcon->prepare(
                "SELECT sct.chaigoc_id, SUM(sct.mltru) AS ml
                 FROM donhang_discoveryset ds
                 JOIN donhang_discoveryset_ct sct ON sct.discoveryset_id = ds.id
                 WHERE ds.donhang_id = :id
                 GROUP BY sct.chaigoc_id"
            );
            $cmdSetML->bindValue(":id", $donhang_id);
            $cmdSetML->execute();
            foreach ($cmdSetML->fetchAll(PDO::FETCH_ASSOC) as $d) {
                $mlHoan[(int)$d["chaigoc_id"]] = ($mlHoan[(int)$d["chaigoc_id"]] ?? 0.0) + (float)$d["ml"];
            }

            ksort($mlHoan);
            $hoan = $dbcon->prepare(
                "UPDATE chaigoc
                 SET dungtichconlai = LEAST(dungtichchai, dungtichconlai + :ml)
                 WHERE id = :id"
            );
            $laycon = $dbcon->prepare("SELECT dungtichconlai FROM chaigoc WHERE id = :id");
            $ghilog = $dbcon->prepare(
                "INSERT INTO nhatkykho (chaigoc_id, donhang_id, loai, thaydoi, conlaisau, ghichu)
                 VALUES (:chai, :dh, 3, :thaydoi, :conlai, :gc)"
            );
            foreach ($mlHoan as $chaigoc_id => $ml) {
                $hoan->bindValue(":ml", $ml);
                $hoan->bindValue(":id", $chaigoc_id);
                $hoan->execute();

                $laycon->bindValue(":id", $chaigoc_id);
                $laycon->execute();
                $conlai = $laycon->fetchColumn();

                $ghilog->bindValue(":chai", $chaigoc_id);
                $ghilog->bindValue(":dh", $donhang_id);
                $ghilog->bindValue(":thaydoi", $ml);
                $ghilog->bindValue(":conlai", $conlai);
                $ghilog->bindValue(":gc", "Hoàn kho do hủy đơn #" . $donhang_id);
                $ghilog->execute();
            }

            $cmdV = $dbcon->prepare("SELECT dungtich, soluong FROM donhangct WHERE donhang_id = :id");
            $cmdV->bindValue(":id", $donhang_id);
            $cmdV->execute();
            foreach ($cmdV->fetchAll(PDO::FETCH_ASSOC) as $d) {
                $vc->hoansoluong($dbcon, $d["dungtich"], $d["soluong"]);
            }

            $cmdSetRestore = $dbcon->prepare("SELECT hopqua_id, soong, dungtich_ong, soluong FROM donhang_discoveryset WHERE donhang_id = :id");
            $cmdSetRestore->bindValue(":id", $donhang_id);
            $cmdSetRestore->execute();
            foreach ($cmdSetRestore->fetchAll(PDO::FETCH_ASSOC) as $sr) {
                $dsModel->hoanKhoHopQua($dbcon, (int)$sr["hopqua_id"], (int)$sr["soluong"]);
                $vc->hoansoluong($dbcon, (float)$sr["dungtich_ong"], (int)$sr["soong"] * (int)$sr["soluong"]);
            }

            $cmd = $dbcon->prepare("UPDATE donhang SET trangthai = 0 WHERE id = :id");
            $cmd->bindValue(":id", $donhang_id);
            $cmd->execute();

            $this->taoLichSuVanChuyen($donhang_id, 0);

            $dbcon->commit();
        } catch (Exception $e) {
            if ($dbcon->inTransaction()) {
                $dbcon->rollBack();
            }
            throw $e;
        }
    }

    public function laydonhang($id) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare(
            "SELECT id, nguoidung_id, ngay, tongtien, trangthai, ghichu, hinhthucthanhtoan, datt, vnp_transaction_no FROM donhang WHERE id = :id"
        );
        $cmd->bindValue(":id", $id);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function laychitietdonhang($donhang_id) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare(
            "SELECT ct.dungtich, ct.dongia, ct.soluong, ct.thanhtien, ct.mltru, c.id AS chaigoc_id, c.tenchai, c.hinhanh, t.tenthuonghieu
             FROM donhangct ct
             JOIN mauchiet m ON m.id = ct.mauchiet_id
             JOIN chaigoc c ON c.id = m.chaigoc_id
             JOIN thuonghieu t ON t.id = c.thuonghieu_id
             WHERE ct.donhang_id = :id
             ORDER BY ct.id"
        );
        $cmd->bindValue(":id", $donhang_id);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function laydanhsachdonhang($trangthai = -1, $trang = 1, $moitrang = 15) {
        $dbcon = DATABASE::connect();
        $sql = "SELECT d.id, d.ngay, d.tongtien, d.trangthai, n.hoten, n.email
                FROM donhang d JOIN nguoidung n ON n.id = d.nguoidung_id";
        if ($trangthai >= 0) {
            $sql .= " WHERE d.trangthai = :tt";
        }
        $sql .= " ORDER BY d.id DESC LIMIT :gh OFFSET :bd";
        $cmd = $dbcon->prepare($sql);
        if ($trangthai >= 0) {
            $cmd->bindValue(":tt", (int)$trangthai, PDO::PARAM_INT);
        }
        $cmd->bindValue(":gh", (int)$moitrang, PDO::PARAM_INT);
        $cmd->bindValue(":bd", (int)(($trang - 1) * $moitrang), PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function demdonhang($trangthai = -1) {
        $dbcon = DATABASE::connect();
        $sql = "SELECT COUNT(*) FROM donhang";
        if ($trangthai >= 0) {
            $sql .= " WHERE trangthai = :tt";
        }
        $cmd = $dbcon->prepare($sql);
        if ($trangthai >= 0) {
            $cmd->bindValue(":tt", (int)$trangthai, PDO::PARAM_INT);
        }
        $cmd->execute();
        return (int)$cmd->fetchColumn();
    }

    public function demtheotrangthai() {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare("SELECT trangthai, COUNT(*) AS soluong FROM donhang GROUP BY trangthai");
        $cmd->execute();
        $kq = [];
        foreach ($cmd->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $kq[(int)$r["trangthai"]] = (int)$r["soluong"];
        }
        return $kq;
    }

    public function laydonhangadmin($id) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare(
            "SELECT d.id, d.ngay, d.tongtien, d.phivanchuyen, d.sotienhoanlai, d.trangthai, d.ghichu,
                    d.hinhthucthanhtoan, d.datt, d.vnp_transaction_no,
                    n.hoten, n.email, n.sodienthoai, dc.diachi
             FROM donhang d
             JOIN nguoidung n ON n.id = d.nguoidung_id
             LEFT JOIN diachi dc ON dc.id = d.diachi_id
             WHERE d.id = :id"
        );
        $cmd->bindValue(":id", $id);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function tracuudonhang($donhang_id, $sodienthoai) {
        $sdt = preg_replace('/\s+/', '', (string)$sodienthoai);
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare(
            "SELECT d.id, d.ngay, d.tongtien, d.phivanchuyen, d.trangthai, d.ghichu,
                    d.hinhthucthanhtoan, d.datt, d.vnp_transaction_no, d.toado,
                    n.hoten, n.email, n.sodienthoai, dc.diachi
             FROM donhang d
             JOIN nguoidung n ON n.id = d.nguoidung_id
             LEFT JOIN diachi dc ON dc.id = d.diachi_id
             WHERE d.id = :id AND (n.sodienthoai = :sdt OR d.ghichu LIKE :sdt2)"
        );
        $cmd->bindValue(":id", (int)$donhang_id);
        $cmd->bindValue(":sdt", $sdt);
        $cmd->bindValue(":sdt2", "%" . $sdt . "%");
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function laydonhangtheonguoidung($nguoidung_id) {
        $dbcon = DATABASE::connect();
        $cmd = $dbcon->prepare(
            "SELECT d.id, d.ngay, d.tongtien, d.phivanchuyen, d.trangthai, d.ghichu,
                    d.hinhthucthanhtoan, d.datt, d.vnp_transaction_no, d.toado, dc.diachi
             FROM donhang d
             LEFT JOIN diachi dc ON dc.id = d.diachi_id
             WHERE d.nguoidung_id = :nd
             ORDER BY d.id DESC"
        );
        $cmd->bindValue(":nd", (int)$nguoidung_id);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function doitrangthai($id, $moi) {
        $moi = (int)$moi;
        if ($moi < 2 || $moi > 4) {
            throw new Exception("Trạng thái không hợp lệ.");
        }
        $dbcon = DATABASE::connect();
        $sql = ($moi === 4)
            ? "UPDATE donhang SET trangthai = :moi, datt = 1 WHERE id = :id AND trangthai = :cu"
            : "UPDATE donhang SET trangthai = :moi WHERE id = :id AND trangthai = :cu";
        $cmd = $dbcon->prepare($sql);
        $cmd->bindValue(":moi", $moi, PDO::PARAM_INT);
        $cmd->bindValue(":id", $id);
        $cmd->bindValue(":cu", $moi - 1, PDO::PARAM_INT);
        $cmd->execute();
        if ($cmd->rowCount() === 0) {
            throw new Exception("Không đổi được trạng thái: đơn không tồn tại, đã bị hủy hoặc vừa được cập nhật. Hãy tải lại trang.");
        }
        $this->taoLichSuVanChuyen($id, $moi);
    }

    public function capnhatthanhtoanvnpay($donhang_id, $datt = 1, $vnp_tran_no = null) {
        $dbcon = DATABASE::connect();
        $sql = "UPDATE donhang 
                SET datt = :datt, 
                    vnp_transaction_no = :vnp, 
                    trangthai = CASE WHEN :datt = 1 AND trangthai = 1 THEN 2 ELSE trangthai END 
                WHERE id = :id";
        $cmd = $dbcon->prepare($sql);
        $cmd->bindValue(":datt", (int)$datt, PDO::PARAM_INT);
        $cmd->bindValue(":vnp", $vnp_tran_no);
        $cmd->bindValue(":id", (int)$donhang_id, PDO::PARAM_INT);
        $res = $cmd->execute();
        if ($res && (int)$datt === 1) {
            $this->taoLichSuVanChuyen($donhang_id, 2);
        }
        return $res;
    }

    public function taoLichSuVanChuyen($donhang_id, $trangthai_ma, $thoigian = null) {
        $dbcon = DATABASE::connect();
        if (!$dbcon->inTransaction()) {
            $sqlCreate = "CREATE TABLE IF NOT EXISTS `lich_su_van_chuyen` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `donhang_id` int(11) NOT NULL,
                `mavan_don` varchar(50) DEFAULT NULL,
                `trangthai_ma` tinyint(4) NOT NULL,
                `tieude` varchar(255) NOT NULL,
                `mota` text NOT NULL,
                `diadiem` varchar(255) NOT NULL,
                `thoigian` datetime NOT NULL DEFAULT current_timestamp(),
                `hoanthanh` tinyint(1) NOT NULL DEFAULT 1,
                `tiendo_phantram` int(11) NOT NULL DEFAULT 10,
                PRIMARY KEY (`id`),
                KEY `donhang_id` (`donhang_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
            $dbcon->exec($sqlCreate);
        }

        $mavan_don = "TVN" . str_pad($donhang_id, 6, "0", STR_PAD_LEFT) . "VN";
        $thongtin = [
            1 => [
                "tieude" => "Đơn hàng đã được tiếp nhận",
                "mota" => "TVN Perfume đã ghi nhận đơn hàng và đang đóng gói chiết nước hoa vô trùng tại kho.",
                "diadiem" => "Trụ sở chính TVN Perfume - Phường Mỹ Thới, TP. Long Xuyên, Tỉnh An Giang",
                "tiendo" => 10
            ],
            2 => [
                "tieude" => "Đã bàn giao ĐVVC & Rời kho trung chuyển",
                "mota" => "Kiện hàng đã xuất kho TVN Perfume và đang được vận chuyển qua Hub Logistics liên tỉnh.",
                "diadiem" => "Trung tâm Khai thác & Chia chọn Hàng hóa Miền Nam",
                "tiendo" => 50
            ],
            3 => [
                "tieude" => "Shipper đang giao hàng đến bạn",
                "mota" => "Nhân viên bưu tá đang trên tuyến đường giao nước hoa đến địa chỉ của bạn.",
                "diadiem" => "Bưu cục phát hàng địa phương",
                "tiendo" => 85
            ],
            4 => [
                "tieude" => "Giao hàng thành công",
                "mota" => "Khách hàng đã nhận kiện hàng nước hoa nguyên vẹn và hoàn tất ký nhận.",
                "diadiem" => "Địa chỉ người nhận",
                "tiendo" => 100
            ],
            0 => [
                "tieude" => "Đơn hàng đã hủy",
                "mota" => "Đơn hàng đã được hủy trên hệ thống và hoàn kho nước hoa.",
                "diadiem" => "Hệ thống quản lý TVN Perfume",
                "tiendo" => 0
            ]
        ];

        if (!isset($thongtin[$trangthai_ma])) {
            return false;
        }

        $info = $thongtin[$trangthai_ma];
        $timeStr = $thoigian ? date("Y-m-d H:i:s", strtotime($thoigian)) : date("Y-m-d H:i:s");

        $cmdCheck = $dbcon->prepare("SELECT id FROM lich_su_van_chuyen WHERE donhang_id = :dh AND trangthai_ma = :tt LIMIT 1");
        $cmdCheck->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmdCheck->bindValue(":tt", (int)$trangthai_ma, PDO::PARAM_INT);
        $cmdCheck->execute();
        $existId = $cmdCheck->fetchColumn();

        if ($existId) {
            $cmdUp = $dbcon->prepare("UPDATE lich_su_van_chuyen SET thoigian = :tg, hoanthanh = 1 WHERE id = :id");
            $cmdUp->bindValue(":tg", $timeStr);
            $cmdUp->bindValue(":id", (int)$existId, PDO::PARAM_INT);
            return $cmdUp->execute();
        }

        $cmdIns = $dbcon->prepare(
            "INSERT INTO lich_su_van_chuyen (donhang_id, mavan_don, trangthai_ma, tieude, mota, diadiem, thoigian, hoanthanh, tiendo_phantram)
             VALUES (:dh, :mvd, :tt, :td, :mt, :dd, :tg, 1, :pt)"
        );
        $cmdIns->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmdIns->bindValue(":mvd", $mavan_don);
        $cmdIns->bindValue(":tt", (int)$trangthai_ma, PDO::PARAM_INT);
        $cmdIns->bindValue(":td", $info["tieude"]);
        $cmdIns->bindValue(":mt", $info["mota"]);
        $cmdIns->bindValue(":dd", $info["diadiem"]);
        $cmdIns->bindValue(":tg", $timeStr);
        $cmdIns->bindValue(":pt", (int)$info["tiendo"], PDO::PARAM_INT);
        return $cmdIns->execute();
    }

    public function layLichSuVanChuyen($donhang_id) {
        $dbcon = DATABASE::connect();
        $this->taoLichSuVanChuyen($donhang_id, -1);

        $cmd = $dbcon->prepare("SELECT * FROM lich_su_van_chuyen WHERE donhang_id = :dh ORDER BY trangthai_ma ASC, thoigian ASC");
        $cmd->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmd->execute();
        $ds = $cmd->fetchAll(PDO::FETCH_ASSOC);

        if (empty($ds)) {
            $cmdDH = $dbcon->prepare("SELECT trangthai, ngay FROM donhang WHERE id = :id");
            $cmdDH->bindValue(":id", (int)$donhang_id, PDO::PARAM_INT);
            $cmdDH->execute();
            $dh = $cmdDH->fetch(PDO::FETCH_ASSOC);
            if ($dh) {
                $ttHienTai = (int)$dh["trangthai"];
                $baseTime = strtotime($dh["ngay"]);
                if ($ttHienTai === 0) {
                    $this->taoLichSuVanChuyen($donhang_id, 1, date("Y-m-d H:i:s", $baseTime));
                    $this->taoLichSuVanChuyen($donhang_id, 0, date("Y-m-d H:i:s", $baseTime + 3600));
                } else {
                    $steps = [
                        1 => 0,
                        2 => 7200,
                        3 => 18000,
                        4 => 28800
                    ];
                    foreach ($steps as $st => $offset) {
                        if ($st <= $ttHienTai) {
                            $this->taoLichSuVanChuyen($donhang_id, $st, date("Y-m-d H:i:s", $baseTime + $offset));
                        }
                    }
                }
                $cmd->execute();
                $ds = $cmd->fetchAll(PDO::FETCH_ASSOC);
            }
        }
        return $ds;
    }
}
?>
