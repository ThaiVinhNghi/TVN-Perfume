<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require("../../model/database.php");
require("../../model/donhang.php");

if (!isset($_SESSION["nguoidung"]) || !in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2], true)) {
    header("location:../ktnguoidung/index.php");
    exit();
}

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}
function ml($x) {
    return rtrim(rtrim(number_format((float)$x, 1, ".", ""), "0"), ".");
}
function tien($x) {
    return number_format((float)$x, 0, ",", ".") . "đ";
}

$id = (int)($_GET["id"] ?? 0);
$dh = new DONHANG();
$donhang = $dh->laydonhangadmin($id);
if (!$donhang) {
    exit("Không tìm thấy đơn hàng #$id.");
}
$chitiet = $dh->laychitietdonhang($id);
require_once("../../model/discoveryset.php");
$dsModel = new DISCOVERYSET();
$dsset_don = $dsModel->layChiTietSetTheoDonHang($id);
$tienhang = 0;
foreach ($chitiet as $ct) {
    $tienhang += (float)$ct["thanhtien"];
}
foreach ($dsset_don as $s) {
    $tienhang += (float)$s["thanhtien"];
}
$phiship = max(0, (float)$donhang["tongtien"] - $tienhang);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phiếu Giao Hàng #<?php echo (int)$donhang["id"]; ?> - TVN Perfume</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&subset=vietnamese&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --font-sans: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        body { 
            background: #faf8f5; 
            font-family: var(--font-sans);
            color: #121212;
        }
        .invoice-box { 
            max-width: 820px; 
            margin: 25px auto; 
            padding: 35px 40px; 
            border: 1px solid #e6dfd5; 
            background: #fff; 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04); 
            border-top: 4px solid #a37a4c !important;
        }
        .brand-logo {
            font-family: var(--font-sans);
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            color: #121212;
            text-transform: uppercase;
        }
        .brand-logo span {
            color: #a37a4c;
            font-style: italic;
            font-weight: 400;
            margin-left: 0.25rem;
        }
        .invoice-title {
            font-family: var(--font-sans);
            letter-spacing: 0.06em;
            color: #121212;
            font-weight: 600;
        }
        @media print {
            body { background: #fff; }
            .invoice-box { border: none; box-shadow: none; margin: 0; padding: 0; max-width: 100%; border-top: none !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="container my-3 no-print text-center">
    <button onclick="window.print()" class="btn btn-dark px-4 py-2 me-2" style="background:#121212; border-color:#121212;">
        <i class="bi bi-printer me-1"></i> In phiếu xuất / Hóa đơn
    </button>
    <button onclick="window.close()" class="btn btn-outline-secondary px-3 py-2">
        <i class="bi bi-x-circle me-1"></i> Đóng
    </button>
</div>

<div class="invoice-box">
    <div class="row align-items-center border-bottom pb-3 mb-4">
        <div class="col-7">
            <div class="brand-logo mb-1">TVN<span>Perfume</span></div>
            <div class="text-muted small text-uppercase tracking-wider fw-semibold" style="letter-spacing: 0.08em; color: #a37a4c !important;">Haute Parfumerie & Decants Laboratory</div>
            <div class="small mt-1 text-muted">Địa chỉ: 180 Cao Lỗ, Phường 4, Quận 8, TP. Hồ Chí Minh</div>
            <div class="small text-muted">Hotline: 0901.234.567 · Website: www.tvnperfume.vn</div>
        </div>
        <div class="col-5 text-end">
            <h4 class="invoice-title mb-1">PHIẾU XUẤT KHO</h4>
            <div class="fw-bold" style="color: #a37a4c;">Mã đơn: #<?php echo (int)$donhang["id"]; ?></div>
            <div class="text-muted small">Ngày đặt: <?php echo date("d/m/Y H:i", strtotime($donhang["ngay"])); ?></div>
            <div class="text-muted small">Ngày in: <?php echo date("d/m/Y H:i"); ?></div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="p-3" style="background: #faf8f5; border: 1px solid #e6dfd5; border-radius: 4px;">
                <div class="row g-2">
                    <div class="col-sm-6">
                        <span class="text-muted small">Người nhận:</span> <strong class="text-dark"><?php echo h($donhang["hoten"]); ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small">Số điện thoại:</span> <strong class="text-dark"><?php echo h($donhang["sodienthoai"]); ?></strong>
                    </div>
                    <div class="col-12">
                        <span class="text-muted small">Địa chỉ nhận hàng:</span> <span class="text-dark"><?php echo h($donhang["diachi"] ?: "Nhận tại cửa hàng"); ?></span>
                    </div>
                    <?php if (!empty($donhang["ghichu"])): ?>
                        <div class="col-12">
                            <span class="text-muted small">Ghi chú:</span> <span class="fst-italic text-muted"><?php echo h($donhang["ghichu"]); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <table class="table table-bordered align-middle mb-3">
        <thead class="table-light">
            <tr style="border-bottom: 2px solid #e6dfd5;">
                <th style="width: 40px;" class="text-center">STT</th>
                <th>Tên nước hoa & Mẫu chiết</th>
                <th class="text-center" style="width: 100px;">Dung tích</th>
                <th class="text-end" style="width: 130px;">Đơn giá</th>
                <th class="text-center" style="width: 60px;">SL</th>
                <th class="text-end" style="width: 140px;">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chitiet as $idx => $ct): ?>
                <tr>
                    <td class="text-center text-muted small"><?php echo $idx + 1; ?></td>
                    <td>
                        <div class="small text-uppercase fw-semibold" style="color: #a37a4c;"><?php echo h($ct["tenthuonghieu"]); ?></div>
                        <strong class="text-dark"><?php echo h($ct["tenchai"]); ?></strong>
                    </td>
                    <td class="text-center"><?php echo ml($ct["dungtich"]); ?> ml</td>
                    <td class="text-end text-muted"><?php echo tien($ct["dongia"]); ?></td>
                    <td class="text-center fw-bold"><?php echo (int)$ct["soluong"]; ?></td>
                    <td class="text-end fw-bold" style="color: #a37a4c;"><?php echo tien($ct["thanhtien"]); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php
            $sttOff = count($chitiet);
            foreach ($dsset_don as $sIdx => $s):
            ?>
                <tr style="background: #faf8f5;">
                    <td class="text-center text-muted small"><?php echo $sttOff + $sIdx + 1; ?></td>
                    <td>
                        <div class="small text-uppercase fw-semibold" style="color: #a37a4c;">DISCOVERY SET (-<?php echo (int)$s["phantramgiam"]; ?>%)</div>
                        <strong class="text-dark"><?php echo h($s["tenhop"]); ?></strong>
                        <?php if (!empty($s["tenkhach"])): ?>
                            <div class="small">Khắc hộp: <strong><?php echo h($s["tenkhach"]); ?></strong></div>
                        <?php endif; ?>
                        <?php if (!empty($s["loinhan"])): ?>
                            <div class="small fst-italic text-muted">Thiệp: “<?php echo h($s["loinhan"]); ?>”</div>
                        <?php endif; ?>
                        <div class="small text-muted">
                            <?php
                            $dsTen = array_map(function($it) { return $it["tenchai"] . " (" . ml($it["dungtich"]) . "ml)"; }, $s["items"] ?? []);
                            echo h(implode(" · ", $dsTen));
                            ?>
                        </div>
                    </td>
                    <td class="text-center"><?php echo (int)$s["soong"]; ?>×<?php echo ml($s["dungtich_ong"]); ?> ml</td>
                    <td class="text-end text-muted"><?php echo tien($s["giaban_combo"]); ?></td>
                    <td class="text-center fw-bold"><?php echo (int)$s["soluong"]; ?></td>
                    <td class="text-end fw-bold" style="color: #a37a4c;"><?php echo tien($s["thanhtien"]); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-end text-muted fw-normal">Tiền hàng:</th>
                <th class="text-end fw-semibold"><?php echo tien($tienhang); ?></th>
            </tr>
            <tr>
                <th colspan="5" class="text-end text-muted fw-normal">Phí vận chuyển:</th>
                <th class="text-end fw-semibold"><?php echo $phiship > 0 ? tien($phiship) : "Miễn phí"; ?></th>
            </tr>
            <tr style="background: #faf8f5;">
                <th colspan="5" class="text-end fs-5 fw-bold" style="font-family: var(--font-sans);">
                    <?php echo (($donhang["phuongthuc_tt"] ?? "cod") === "vnpay" && !empty($donhang["datt"])) ? "ĐÃ THANH TOÁN (VNPAY):" : "TỔNG THU (COD):"; ?>
                </th>
                <th class="text-end fs-5 fw-bold" style="color: #a37a4c; font-family: var(--font-sans); font-variant-numeric: tabular-nums;"><?php echo tien($donhang["tongtien"]); ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="row mt-4 pt-3 text-center">
        <div class="col-4">
            <div class="fw-bold small text-uppercase tracking-wider">Khách hàng nhận</div>
            <div class="text-muted small fst-italic">(Ký & ghi rõ họ tên)</div>
            <div style="height: 65px;"></div>
        </div>
        <div class="col-4">
            <div class="fw-bold small text-uppercase tracking-wider">Nhân viên giao nhận</div>
            <div class="text-muted small fst-italic">(Ký & ghi rõ họ tên)</div>
            <div style="height: 65px;"></div>
        </div>
        <div class="col-4">
            <div class="fw-bold small text-uppercase tracking-wider">Người lập phiếu</div>
            <div class="text-muted small fst-italic">(Ký & ghi rõ họ tên)</div>
            <div style="height: 65px;"></div>
        </div>
    </div>

    <div class="border-top pt-3 text-center small text-muted" style="border-color: #e6dfd5 !important;">
        Cảm ơn Quý khách đã tin tưởng trải nghiệm bộ sưu tập hương tại TVN Perfume!
    </div>
</div>

<script>
window.addEventListener("DOMContentLoaded", function () {
    if (window.location.search.indexOf("autoprint=1") !== -1) {
        window.print();
    }
});
</script>

</body>
</html>