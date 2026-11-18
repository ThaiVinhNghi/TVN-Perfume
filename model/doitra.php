<?php
require_once "database.php";
require_once "nhatky.php";

class DOITRA {
    public function guiYeuCau($donhang_id, $nguoidung_id, $loaiyeucau, $lydo, $mauchietmoi_id = null, $soluongmoi = 1) {
        $db = DATABASE::connect();
        $sql = "INSERT INTO doitra (donhang_id, nguoidung_id, loaiyeucau, mauchietmoi_id, soluongmoi, lydo, trangthai)
                VALUES (:dh, :nd, :loai, :mcmoi, :slmoi, :lydo, 'Chờ xử lý')";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->bindValue(":loai", $loaiyeucau);
        $cmd->bindValue(":mcmoi", $mauchietmoi_id ? (int)$mauchietmoi_id : null, PDO::PARAM_INT);
        $cmd->bindValue(":slmoi", (int)$soluongmoi, PDO::PARAM_INT);
        $cmd->bindValue(":lydo", $lydo);
        $res = $cmd->execute();
        if ($res) {
            NHATKY::ghi($nguoidung_id, "", "Gửi yêu cầu đổi trả", "Đơn hàng #$donhang_id - Loại: $loaiyeucau", "doi-tra");
        }
        return $res;
    }

    public function duyetDoiTra($doitra_id, $nguoidung_xuly_id = null, $hoten_xuly = "") {
        $db = DATABASE::connect();
        try {
            $db->beginTransaction();

            $cmd = $db->prepare("SELECT * FROM doitra WHERE id = :id FOR UPDATE");
            $cmd->bindValue(":id", (int)$doitra_id, PDO::PARAM_INT);
            $cmd->execute();
            $dt = $cmd->fetch(PDO::FETCH_ASSOC);

            if (!$dt || $dt['trangthai'] !== 'Chờ xử lý') {
                throw new Exception("Yêu cầu không hợp lệ hoặc đã được xử lý.");
            }

            $donhang_id = (int)$dt['donhang_id'];

            $cmdCT = $db->prepare(
                "SELECT ct.*, m.chaigoc_id, m.dungtich, c.dungtichconlai 
                 FROM donhangct ct
                 JOIN mauchiet m ON ct.mauchiet_id = m.id
                 JOIN chaigoc c ON m.chaigoc_id = c.id
                 WHERE ct.donhang_id = :dh"
            );
            $cmdCT->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
            $cmdCT->execute();
            $dsCu = $cmdCT->fetchAll(PDO::FETCH_ASSOC);

            if ($dt['loaiyeucau'] === 'Trả hàng') {
                $cmdHoanML = $db->prepare(
                    "UPDATE chaigoc SET dungtichconlai = dungtichconlai + :ml WHERE id = :id"
                );
                foreach ($dsCu as $item) {
                    $mlHoan = (float)$item['dungtich'] * (int)$item['soluong'];
                    $cmdHoanML->bindValue(":ml", $mlHoan);
                    $cmdHoanML->bindValue(":id", (int)$item['chaigoc_id'], PDO::PARAM_INT);
                    $cmdHoanML->execute();
                }

                $cmdDH = $db->prepare("UPDATE donhang SET trangthai = 0 WHERE id = :dh");
                $cmdDH->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                $cmdDH->execute();

                NHATKY::ghi($nguoidung_xuly_id, $hoten_xuly, "Duyệt trả hàng", "Hoàn trả đơn #$donhang_id và khôi phục ml tồn kho", "doi-tra");

            } else if ($dt['loaiyeucau'] === 'Đổi hàng') {
                $cmdHoanML = $db->prepare(
                    "UPDATE chaigoc SET dungtichconlai = dungtichconlai + :ml WHERE id = :id"
                );
                foreach ($dsCu as $item) {
                    $mlHoan = (float)$item['dungtich'] * (int)$item['soluong'];
                    $cmdHoanML->bindValue(":ml", $mlHoan);
                    $cmdHoanML->bindValue(":id", (int)$item['chaigoc_id'], PDO::PARAM_INT);
                    $cmdHoanML->execute();
                }

                $cmdMoi = $db->prepare(
                    "SELECT m.id, m.chaigoc_id, m.dungtich, m.giaban, c.tenchai, c.dungtichconlai
                     FROM mauchiet m
                     JOIN chaigoc c ON m.chaigoc_id = c.id
                     WHERE m.id = :mc"
                );
                $cmdMoi->bindValue(":mc", (int)$dt['mauchietmoi_id'], PDO::PARAM_INT);
                $cmdMoi->execute();
                $spMoi = $cmdMoi->fetch(PDO::FETCH_ASSOC);

                if (!$spMoi) {
                    throw new Exception("Sản phẩm mới không tồn tại.");
                }

                $slMoi = (int)$dt['soluongmoi'];
                $mlTruMoi = (float)$spMoi['dungtich'] * $slMoi;

                if ($spMoi['dungtichconlai'] < $mlTruMoi) {
                    $conMlStr = function_exists('ml') ? ml($spMoi['dungtichconlai']) : rtrim(rtrim(number_format((float)$spMoi['dungtichconlai'], 1, '.', ''), '0'), '.');
                    $canMlStr = function_exists('ml') ? ml($mlTruMoi) : rtrim(rtrim(number_format((float)$mlTruMoi, 1, '.', ''), '0'), '.');
                    throw new Exception("Chai gốc mới chỉ còn " . $conMlStr . " ml, không đủ để đổi quy cách này (cần " . $canMlStr . " ml)!");
                }

                $cmdTruMoi = $db->prepare(
                    "UPDATE chaigoc SET dungtichconlai = dungtichconlai - :ml WHERE id = :id"
                );
                $cmdTruMoi->bindValue(":ml", $mlTruMoi);
                $cmdTruMoi->bindValue(":id", (int)$spMoi['chaigoc_id'], PDO::PARAM_INT);
                $cmdTruMoi->execute();

                $cmdTongCu = $db->prepare("SELECT tongtien FROM donhang WHERE id = :dh");
                $cmdTongCu->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                $cmdTongCu->execute();
                $tongTienCu = (float)$cmdTongCu->fetchColumn();

                $tongTienMoi = (float)$spMoi['giaban'] * $slMoi;
                $chenhLech = $tongTienCu - $tongTienMoi;
                $tienHoanLai = ($chenhLech > 0) ? $chenhLech : 0;

                if ($chenhLech > 0) {
                    $cmdUpDH = $db->prepare(
                        "UPDATE donhang 
                         SET sotienhoanlai = :hoanlai, ghichu = CONCAT(IFNULL(ghichu,''), ' | Đã đổi sang ', :tenmoi, ' (Hoàn thừa: ', :hoanlaistr, 'đ)')
                         WHERE id = :dh"
                    );
                    $cmdUpDH->bindValue(":hoanlai", $tienHoanLai);
                    $cmdUpDH->bindValue(":hoanlaistr", number_format($tienHoanLai, 0, ',', '.'));
                    $cmdUpDH->bindValue(":tenmoi", $spMoi['tenchai'] . " (" . $spMoi['dungtich'] . "ml)");
                    $cmdUpDH->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                    $cmdUpDH->execute();
                } else {
                    $cmdUpDH = $db->prepare(
                        "UPDATE donhang 
                         SET tongtien = :tongmoi, sotienhoanlai = 0, ghichu = CONCAT(IFNULL(ghichu,''), ' | Đã đổi sang ', :tenmoi)
                         WHERE id = :dh"
                    );
                    $cmdUpDH->bindValue(":tongmoi", $tongTienMoi);
                    $cmdUpDH->bindValue(":tenmoi", $spMoi['tenchai'] . " (" . $spMoi['dungtich'] . "ml)");
                    $cmdUpDH->bindValue(":dh", $donhang_id, PDO::PARAM_INT);
                    $cmdUpDH->execute();
                }

                $cmdUpDT = $db->prepare("UPDATE doitra SET sotienlech = :sotienlech WHERE id = :id");
                $cmdUpDT->bindValue(":sotienlech", $chenhLech);
                $cmdUpDT->bindValue(":id", (int)$doitra_id, PDO::PARAM_INT);
                $cmdUpDT->execute();

                NHATKY::ghi($nguoidung_xuly_id, $hoten_xuly, "Duyệt đổi hàng", "Đổi đơn #$donhang_id sang {$spMoi['tenchai']} ({$spMoi['dungtich']}ml x $slMoi) - Tiền hoàn lại: $tienHoanLai đ", "doi-tra");
            }

            $cmdFinish = $db->prepare(
                "UPDATE doitra SET trangthai = 'Đã duyệt', ngayxuly = NOW() WHERE id = :id"
            );
            $cmdFinish->bindValue(":id", (int)$doitra_id, PDO::PARAM_INT);
            $cmdFinish->execute();

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function tuchoiDoiTra($doitra_id, $lydo = "", $nguoidung_xuly_id = null, $hoten_xuly = "") {
        $db = DATABASE::connect();
        $cmd = $db->prepare("UPDATE doitra SET trangthai = 'Từ chối', ngayxuly = NOW(), lydo = CONCAT(lydo, ' | Lý do từ chối: ', :lydo) WHERE id = :id AND trangthai = 'Chờ xử lý'");
        $cmd->bindValue(":lydo", $lydo);
        $cmd->bindValue(":id", (int)$doitra_id, PDO::PARAM_INT);
        $res = $cmd->execute();
        if ($res) {
            NHATKY::ghi($nguoidung_xuly_id, $hoten_xuly, "Từ chối đổi trả", "Từ chối yêu cầu đổi trả #$doitra_id", "doi-tra");
        }
        return $res;
    }

    public function layDanhSach($trangthai = "", $loaiyeucau = "", $tukhoa = "") {
        $db = DATABASE::connect();
        $sql = "SELECT dt.*, nd.hoten, nd.sodienthoai, nd.email, dh.tongtien AS tongtien_donhang,
                       mc.dungtich AS dungtich_moi, cg.tenchai AS tenchai_moi
                FROM doitra dt
                JOIN nguoidung nd ON dt.nguoidung_id = nd.id
                JOIN donhang dh ON dt.donhang_id = dh.id
                LEFT JOIN mauchiet mc ON dt.mauchietmoi_id = mc.id
                LEFT JOIN chaigoc cg ON mc.chaigoc_id = cg.id
                WHERE 1=1";
        $params = [];
        if ($trangthai !== "") {
            $sql .= " AND dt.trangthai = :tt";
            $params[":tt"] = $trangthai;
        }
        if ($loaiyeucau !== "") {
            $sql .= " AND dt.loaiyeucau = :loai";
            $params[":loai"] = $loaiyeucau;
        }
        if ($tukhoa !== "") {
            $sql .= " AND (nd.hoten LIKE :tk OR nd.sodienthoai LIKE :tk OR dt.donhang_id = :tkid OR dt.id = :tkid)";
            $params[":tk"] = "%" . $tukhoa . "%";
            $params[":tkid"] = (int)$tukhoa;
        }
        $sql .= " ORDER BY dt.id DESC";
        $cmd = $db->prepare($sql);
        $cmd->execute($params);
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function layTheoNguoiDung($nguoidung_id) {
        $db = DATABASE::connect();
        $sql = "SELECT dt.*, mc.dungtich AS dungtich_moi, cg.tenchai AS tenchai_moi
                FROM doitra dt
                LEFT JOIN mauchiet mc ON dt.mauchietmoi_id = mc.id
                LEFT JOIN chaigoc cg ON mc.chaigoc_id = cg.id
                WHERE dt.nguoidung_id = :nd
                ORDER BY dt.id DESC";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function layChiTiet($doitra_id) {
        $db = DATABASE::connect();
        $sql = "SELECT dt.*, nd.hoten, nd.sodienthoai, nd.email, dh.tongtien AS tongtien_donhang,
                       mc.dungtich AS dungtich_moi, cg.tenchai AS tenchai_moi
                FROM doitra dt
                JOIN nguoidung nd ON dt.nguoidung_id = nd.id
                JOIN donhang dh ON dt.donhang_id = dh.id
                LEFT JOIN mauchiet mc ON dt.mauchietmoi_id = mc.id
                LEFT JOIN chaigoc cg ON mc.chaigoc_id = cg.id
                WHERE dt.id = :id";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":id", (int)$doitra_id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    public function layChiTietDayDu($doitra_id) {
        $db = DATABASE::connect();
        $sql = "SELECT dt.*, nd.hoten, nd.sodienthoai, nd.email, dh.tongtien AS tongtien_donhang, dh.ngay AS ngay_donhang,
                       mc.dungtich AS dungtich_moi, mc.giaban AS giaban_moi, cg.tenchai AS tenchai_moi,
                       cg.hinhanh AS hinhanh_moi, cg.dungtichconlai AS dungtichconlai_moi
                FROM doitra dt
                JOIN nguoidung nd ON dt.nguoidung_id = nd.id
                JOIN donhang dh ON dt.donhang_id = dh.id
                LEFT JOIN mauchiet mc ON dt.mauchietmoi_id = mc.id
                LEFT JOIN chaigoc cg ON mc.chaigoc_id = cg.id
                WHERE dt.id = :id";
        $cmd = $db->prepare($sql);
        $cmd->bindValue(":id", (int)$doitra_id, PDO::PARAM_INT);
        $cmd->execute();
        $dt = $cmd->fetch(PDO::FETCH_ASSOC);
        if (!$dt) return null;

        $cmdCT = $db->prepare(
            "SELECT ct.*, m.dungtich, m.giaban, c.tenchai, c.hinhanh, c.dungtichconlai, th.tenthuonghieu
             FROM donhangct ct
             JOIN mauchiet m ON ct.mauchiet_id = m.id
             JOIN chaigoc c ON m.chaigoc_id = c.id
             LEFT JOIN thuonghieu th ON c.thuonghieu_id = th.id
             WHERE ct.donhang_id = :dh"
        );
        $cmdCT->bindValue(":dh", (int)$dt['donhang_id'], PDO::PARAM_INT);
        $cmdCT->execute();
        $dsCu = $cmdCT->fetchAll(PDO::FETCH_ASSOC);

        return [
            "yeucau" => $dt,
            "dsCu"   => $dsCu
        ];
    }

    public function thongKeTongQuan() {
        $db = DATABASE::connect();
        $tong = (int)$db->query("SELECT COUNT(*) FROM doitra")->fetchColumn();
        $cho = (int)$db->query("SELECT COUNT(*) FROM doitra WHERE trangthai = 'Chờ xử lý'")->fetchColumn();
        $daduyet = (int)$db->query("SELECT COUNT(*) FROM doitra WHERE trangthai = 'Đã duyệt'")->fetchColumn();
        $tuchoi = (int)$db->query("SELECT COUNT(*) FROM doitra WHERE trangthai = 'Từ chối'")->fetchColumn();
        $tonghoan = (float)$db->query("SELECT IFNULL(SUM(sotienlech), 0) FROM doitra WHERE trangthai = 'Đã duyệt' AND sotienlech > 0")->fetchColumn();
        return [
            "tong" => $tong,
            "cho" => $cho,
            "daduyet" => $daduyet,
            "tuchoi" => $tuchoi,
            "tonghoan" => $tonghoan
        ];
    }

    public function kiemTraDonHangDuocDoiTra($donhang_id, $nguoidung_id) {
        $db = DATABASE::connect();
        $cmd = $db->prepare(
            "SELECT dh.*,
                    (SELECT dt.trangthai FROM doitra dt WHERE dt.donhang_id = dh.id ORDER BY dt.id DESC LIMIT 1) AS doitra_hientai
             FROM donhang dh
             WHERE dh.id = :dh AND dh.nguoidung_id = :nd"
        );
        $cmd->bindValue(":dh", (int)$donhang_id, PDO::PARAM_INT);
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        $dh = $cmd->fetch(PDO::FETCH_ASSOC);

        if (!$dh) {
            return [
                "duoc_doi" => false,
                "thongbao" => "Không tìm thấy đơn hàng hoặc đơn hàng không thuộc tài khoản của bạn."
            ];
        }

        $trangThaiDH = (int)$dh["trangthai"];
        if ($trangThaiDH !== 4) {
            return [
                "duoc_doi" => false,
                "thongbao" => "Đơn hàng chưa hoàn tất giao nhận nên chưa thể thực hiện đổi hàng."
            ];
        }

        if (!empty($dh["doitra_hientai"]) && in_array($dh["doitra_hientai"], ["Chờ xử lý", "Đã duyệt"])) {
            return [
                "duoc_doi" => false,
                "thongbao" => "Đơn hàng này đang có yêu cầu đổi trả (" . $dh["doitra_hientai"] . ")."
            ];
        }

        return [
            "duoc_doi" => true,
            "thongbao" => "Đơn hàng đủ điều kiện đổi trả.",
            "donhang" => $dh
        ];
    }

    public function layDanhSachDonHangKhaDungDoiTra($nguoidung_id) {
        $db = DATABASE::connect();
        $cmd = $db->prepare(
            "SELECT dh.*,
                    (SELECT dt.trangthai FROM doitra dt WHERE dt.donhang_id = dh.id ORDER BY dt.id DESC LIMIT 1) AS doitra_hientai
             FROM donhang dh
             WHERE dh.nguoidung_id = :nd
             ORDER BY dh.id DESC"
        );
        $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
        $cmd->execute();
        $orders = $cmd->fetchAll(PDO::FETCH_ASSOC);

        $cmdCT = $db->prepare(
            "SELECT ct.*, m.dungtich, m.giaban, c.tenchai, c.hinhanh, th.tenthuonghieu
             FROM donhangct ct
             JOIN mauchiet m ON ct.mauchiet_id = m.id
             JOIN chaigoc c ON m.chaigoc_id = c.id
             LEFT JOIN thuonghieu th ON c.thuonghieu_id = th.id
             WHERE ct.donhang_id = :dh"
        );

        $result = [];
        foreach ($orders as $dh) {
            $cmdCT->bindValue(":dh", (int)$dh["id"], PDO::PARAM_INT);
            $cmdCT->execute();
            $dh["sanpham"] = $cmdCT->fetchAll(PDO::FETCH_ASSOC);

            $pttt = strtoupper($dh["hinhthucthanhtoan"] ?? "COD");
            $trangThaiDH = (int)$dh["trangthai"];

            $duocDoi = false;
            $lyDo = "";

            if ($trangThaiDH !== 4) {
                $duocDoi = false;
                $lyDo = "Đơn hàng chưa hoàn tất giao nhận.";
            } elseif (!empty($dh["doitra_hientai"]) && in_array($dh["doitra_hientai"], ["Chờ xử lý", "Đã duyệt"])) {
                $duocDoi = false;
                $lyDo = "Đã gửi yêu cầu đổi hàng (" . $dh["doitra_hientai"] . ").";
            } elseif ($pttt === "VNPAY") {
                $duocDoi = true;
                $lyDo = "Đã thanh toán VNPAY và nhận hàng - Đủ điều kiện đổi.";
            } else {
                $duocDoi = true;
                $lyDo = "Thanh toán tiền mặt COD khi nhận hàng - Đủ điều kiện đổi.";
            }

            $dh["duoc_doi"] = $duocDoi;
            $dh["lydo_dieukien"] = $lyDo;
            $result[] = $dh;
        }

        return $result;
    }

    public function layDanhSachMauChietDoiHang() {
        $db = DATABASE::connect();
        $sql = "SELECT m.id, m.dungtich, m.giaban, c.id AS chaigoc_id, c.tenchai, c.hinhanh, c.dungtichconlai, th.tenthuonghieu
                FROM mauchiet m
                JOIN chaigoc c ON m.chaigoc_id = c.id
                LEFT JOIN thuonghieu th ON c.thuonghieu_id = th.id
                WHERE m.trangthai = 1 AND c.trangthai = 1 AND c.dungtichconlai >= m.dungtich
                ORDER BY th.tenthuonghieu ASC, c.tenchai ASC, m.dungtich ASC";
        $cmd = $db->query($sql);
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
