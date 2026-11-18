<?php include("inc/top.php"); ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
.shopee-timeline {
    position: relative;
    padding-left: 28px;
}
.shopee-timeline::before {
    content: '';
    position: absolute;
    left: 11px;
    top: 14px;
    bottom: 20px;
    width: 2px;
    background: #e5e7eb;
}
.shopee-timeline-item {
    position: relative;
    margin-bottom: 24px;
}
.shopee-timeline-item:last-child {
    margin-bottom: 0;
}
.shopee-dot {
    position: absolute;
    left: -28px;
    top: 4px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    color: #94a3b8;
    z-index: 2;
}
.shopee-timeline-item.active .shopee-dot {
    background: #26aa99;
    border-color: #26aa99;
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(38, 170, 153, 0.2);
}
.shopee-timeline-item.completed .shopee-dot {
    background: #e6f7f4;
    border-color: #26aa99;
    color: #26aa99;
}
.pulse-truck {
    display: inline-block;
    filter: drop-shadow(0 3px 6px rgba(38, 170, 153, 0.4));
    transition: transform 0.1s linear;
}
.map-status-pill {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(4px);
    border: 1px solid var(--luxury-border);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}
</style>

<?php
$nhantt = [0 => "Đã hủy", 1 => "Mới đặt", 2 => "Đã xác nhận", 3 => "Đang giao", 4 => "Hoàn tất"];
$mautt = [0 => "secondary", 1 => "warning text-dark", 2 => "info text-white", 3 => "primary", 4 => "success"];
?>

<div class="container py-4 mb-5" style="max-width: 1040px;">
    <div class="text-center mb-4">
        <span class="text-uppercase small tracking-widest text-muted d-block mb-1" style="letter-spacing: 0.15em; font-size: 0.72rem;">TVN Perfume · Live Order Tracking</span>
        <h1 class="h2 fw-bold mb-1" style="font-family: var(--font-serif); color: var(--luxury-black);">
            Tra cứu hành trình đơn hàng
        </h1>
        <p class="text-muted small mb-0">Theo dõi lộ trình giao nhận thời gian thực từ kho hương TVN Perfume đến tay bạn.</p>
    </div>

    <div class="card shadow-sm p-4 mb-4 border" style="background: #faf8f5; border-color: var(--luxury-border) !important;">
        <form method="get" action="index.php" class="row g-3 align-items-end">
            <input type="hidden" name="action" value="tracuudon">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">Mã đơn hàng <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-color: var(--luxury-border);"><i class="bi bi-hash text-muted"></i></span>
                    <input type="number" class="form-control border-start-0" name="txtmadon" placeholder="Ví dụ: 12" value="<?php echo h($madon ?? ""); ?>" required min="1" style="border-color: var(--luxury-border);">
                </div>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">Số điện thoại đặt hàng <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-color: var(--luxury-border);"><i class="bi bi-telephone text-muted"></i></span>
                    <input type="tel" class="form-control border-start-0" name="txtsdt" placeholder="Ví dụ: 0901234567" value="<?php echo h($sdt ?? ""); ?>" required pattern="0[0-9]{9}" style="border-color: var(--luxury-border);">
                </div>
            </div>
            <div class="col-md-2">
                <button class="btn btn-luxury-search w-100 py-2 d-flex align-items-center justify-content-center gap-1" style="height: 38px;">
                    <i class="bi bi-search"></i> Tra cứu
                </button>
            </div>
        </form>
    </div>

    <?php if (!empty($loi)): ?>
        <div class="alert alert-danger border-0 rounded-0 py-3 mb-4 d-flex align-items-center" style="background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div><?php echo h($loi); ?></div>
        </div>
    <?php endif; ?>

    <?php if (!empty($donhang)): ?>
        <?php
        $mavan_don = "TVN" . str_pad($donhang["id"], 6, "0", STR_PAD_LEFT) . "VN";
        $ttCode = (int)$donhang["trangthai"];
        ?>
        <div class="card shadow-sm border mb-4" style="border-color: var(--luxury-border) !important;">
            <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <span class="badge rounded-0 px-2 py-1 mb-1" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-gold-dark); border: 1px solid rgba(197, 168, 128, 0.35); font-size: 0.75rem;">
                        VẬN ĐƠN: <?php echo h($mavan_don); ?>
                    </span>
                    <h5 class="mb-0 fw-bold" style="font-family: var(--font-serif); color: var(--luxury-black);">
                        Đơn hàng #<?php echo (int)$donhang["id"]; ?>
                    </h5>
                    <small class="text-muted">Đặt lúc: <?php echo date("d/m/Y H:i", strtotime($donhang["ngay"])); ?></small>
                </div>
                <div class="text-end">
                    <span class="badge bg-<?php echo $mautt[$ttCode] ?? "secondary"; ?> px-3 py-2 rounded-pill fs-6">
                        <?php echo h($nhantt[$ttCode] ?? "Không xác định"); ?>
                    </span>
                    <div class="small text-muted mt-1">Tiến độ vận chuyển: <strong><?php echo (int)$deliveryProgress; ?>%</strong></div>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="row g-3 mb-4 pb-3 border-bottom" style="border-color: #f2eee8 !important;">
                    <div class="col-md-3">
                        <div class="small text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Người nhận</div>
                        <strong><?php echo h($donhang["hoten"]); ?></strong>
                        <div class="text-muted small"><i class="bi bi-telephone me-1"></i><?php echo h($donhang["sodienthoai"]); ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Địa chỉ giao hàng</div>
                        <div class="small" style="line-height: 1.5; color: var(--luxury-black);"><i class="bi bi-geo-alt me-1 text-danger"></i><?php echo h($donhang["diachi"] ?: "Chưa cập nhật địa chỉ"); ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="small text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Vận chuyển</div>
                        <div class="small text-muted">ĐVVC: <strong>TVN Express</strong></div>
                        <div class="small text-success"><i class="bi bi-shield-check me-1"></i>Bảo hiểm mùi hương</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Hình thức thanh toán</div>
                        <?php if (strtoupper($donhang["hinhthucthanhtoan"] ?? "") === "VNPAY"): ?>
                            <?php if (!empty($donhang["datt"]) && (int)$donhang["datt"] === 1): ?>
                                <div class="small fw-semibold text-success"><i class="bi bi-shield-check me-1"></i> VNPAY (Đã thanh toán)</div>
                                <div class="small text-success fw-bold mt-1">Thu khi nhận: 0đ</div>
                            <?php else: ?>
                                <div class="small fw-semibold text-danger"><i class="bi bi-exclamation-circle-fill me-1"></i> VNPAY (Chưa thanh toán)</div>
                                <div class="small text-danger fw-bold mt-1">Thu khi nhận: <?php echo tien($donhang["tongtien"]); ?></div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="small fw-semibold text-dark"><i class="bi bi-cash me-1"></i> Tiền mặt khi nhận (COD)</div>
                            <div class="small text-muted mt-1">Thu khi nhận: <?php echo tien($donhang["tongtien"]); ?></div>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($donhang["ghichu"])): ?>
                        <div class="col-12">
                            <div class="small text-muted fst-italic"><i class="bi bi-info-circle me-1"></i><?php echo h($donhang["ghichu"]); ?></div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2" style="font-family: var(--font-serif); color: var(--luxury-black);">
                            <i class="bi bi-map" style="color: var(--luxury-gold-dark);"></i> Lộ trình giao hàng thực tế (Live Map)
                        </h6>
                        <span class="badge" style="background: #26aa99; color: #fff; font-size: 0.72rem; padding: 0.35rem 0.65rem;">
                            <i class="bi bi-record-circle me-1"></i> GPS Realtime
                        </span>
                    </div>

                    <div class="position-relative">
                        <div id="mapDelivery" style="height: 420px; width: 100%; border-radius: 4px; border: 1.5px solid var(--luxury-border);"></div>
                        
                        <div class="position-absolute bottom-0 start-0 m-3 p-2 px-3 rounded map-status-pill z-3 small d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center gap-1">
                                <span style="display:inline-block;width:16px;height:4px;background:#26aa99;border-radius:2px;"></span>
                                <span class="text-muted" style="font-size:0.75rem;">Đã di chuyển</span>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <span style="display:inline-block;width:16px;height:0;border-top:2px dashed #95a5a6;"></span>
                                <span class="text-muted" style="font-size:0.75rem;">Đoạn đường còn lại</span>
                            </div>
                            <div id="routeStatus" class="fw-semibold text-dark ps-2 border-start" style="font-size:0.75rem;">
                                Đang tải lộ trình...
                            </div>
                            <span id="geoFallbackBadge" class="badge rounded-pill bg-light text-muted border d-none" style="font-size: 0.68rem; font-weight: normal;">
                                <i class="bi bi-geo-alt"></i> Tọa độ trạm ước tính
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-2">
                    <div class="col-lg-6">
                        <h6 class="fw-bold mb-3 pb-2 border-bottom d-flex align-items-center gap-2" style="font-family: var(--font-serif); color: var(--luxury-black); border-color: #f2eee8 !important;">
                            <i class="bi bi-clock-history" style="color: var(--luxury-gold-dark);"></i> Lịch sử các trạm trung chuyển (Hub)
                        </h6>

                        <?php if (!empty($lichsuvanchuyen)): ?>
                            <div class="shopee-timeline pe-2">
                                <?php
                                $totalSteps = count($lichsuvanchuyen);
                                foreach ($lichsuvanchuyen as $idx => $msc):
                                    $isLatest = ($idx === $totalSteps - 1);
                                    $isCancelled = ((int)$msc["trangthai_ma"] === 0);
                                ?>
                                    <div class="shopee-timeline-item <?php echo $isLatest ? 'active' : 'completed'; ?>">
                                        <div class="shopee-dot">
                                            <?php if ($isCancelled): ?>
                                                <i class="bi bi-x-lg text-danger"></i>
                                            <?php elseif ($isLatest): ?>
                                                <i class="bi bi-record-circle-fill"></i>
                                            <?php else: ?>
                                                <i class="bi bi-check-lg"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-baseline">
                                            <strong class="d-block" style="color: <?php echo $isLatest ? '#26aa99' : 'var(--luxury-black)'; ?>; font-size: 0.9rem;">
                                                <?php echo h($msc["tieude"]); ?>
                                                <?php if ($isLatest): ?>
                                                    <span class="badge rounded-pill bg-success-subtle text-success ms-1 small" style="font-size:0.65rem;">Mới nhất</span>
                                                <?php endif; ?>
                                            </strong>
                                            <span class="text-muted small" style="font-size: 0.72rem;"><?php echo date("H:i d/m/Y", strtotime($msc["thoigian"])); ?></span>
                                        </div>
                                        <div class="small fw-semibold mt-1" style="color: var(--luxury-gold-dark); font-size: 0.78rem;">
                                            <i class="bi bi-geo-alt-fill me-1"></i><?php echo h($msc["diadiem"]); ?>
                                        </div>
                                        <p class="text-muted small mb-0 mt-1" style="line-height: 1.45; font-size: 0.8rem;">
                                            <?php echo h($msc["mota"]); ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-muted small fst-italic">Chưa có lịch sử các trạm trung chuyển cho đơn hàng này.</div>
                        <?php endif; ?>
                    </div>

                    <div class="col-lg-6">
                        <h6 class="fw-bold mb-3 pb-2 border-bottom d-flex align-items-center gap-2" style="font-family: var(--font-serif); color: var(--luxury-black); border-color: #f2eee8 !important;">
                            <i class="bi bi-box-seam" style="color: var(--luxury-gold-dark);"></i> Chi tiết sản phẩm trong đơn
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr class="text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.05em; background: #faf8f5;">
                                        <th class="py-2 ps-2">Sản phẩm</th>
                                        <th class="py-2 text-center">Quy cách</th>
                                        <th class="py-2 text-center">SL</th>
                                        <th class="py-2 text-end pe-2">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($chitiet as $ct): ?>
                                        <tr style="border-bottom: 1px solid #f2eee8;">
                                            <td class="py-2 ps-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <?php if (!empty($ct["hinhanh"])): ?>
                                                        <img src="../<?php echo h($ct["hinhanh"]); ?>" class="rounded border" style="width: 40px; height: 40px; object-fit: cover;" alt="">
                                                    <?php endif; ?>
                                                    <div>
                                                        <span class="d-block text-uppercase text-muted" style="font-size: 0.65rem; color: var(--luxury-gold-dark) !important;"><?php echo h($ct["tenthuonghieu"]); ?></span>
                                                        <strong style="font-size: 0.82rem;"><?php echo h($ct["tenchai"]); ?></strong>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-2 text-center">
                                                <span class="badge rounded-0" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-gold-dark); font-size: 0.68rem;">
                                                    <?php echo ml($ct["dungtich"]); ?> ml
                                                </span>
                                            </td>
                                            <td class="py-2 text-center small"><?php echo (int)$ct["soluong"]; ?></td>
                                            <td class="py-2 text-end pe-2 fw-bold" style="font-family: var(--font-serif); font-size: 0.9rem; color: var(--luxury-black);">
                                                <?php echo tien($ct["thanhtien"]); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php foreach (($dsset_don ?? []) as $s): ?>
                                        <tr style="border-bottom: 1px solid #f2eee8; background: #faf8f5;">
                                            <td class="py-2 ps-2">
                                                <span class="badge bg-dark mb-1" style="font-size: 0.62rem; color: var(--luxury-gold-light);">DISCOVERY SET -<?php echo (int)$s["phantramgiam"]; ?>%</span>
                                                <div class="fw-bold text-dark" style="font-size: 0.84rem;"><?php echo h($s["tenhop"]); ?></div>
                                                <?php if (!empty($s["tenkhach"])): ?>
                                                    <div class="small" style="font-size: 0.72rem; color: var(--luxury-gold-dark);">Khắc: <strong><?php echo h($s["tenkhach"]); ?></strong></div>
                                                <?php endif; ?>
                                                <div class="small text-muted" style="font-size: 0.72rem;">
                                                    <?php
                                                    $dsTen = array_map(function($it) { return $it["tenchai"] . " (" . ml($it["dungtich"]) . "ml)"; }, $s["items"] ?? []);
                                                    echo h(implode(" · ", $dsTen));
                                                    ?>
                                                </div>
                                            </td>
                                            <td class="py-2 text-center">
                                                <span class="badge rounded-0 bg-dark text-white" style="font-size: 0.68rem;">
                                                    <?php echo (int)$s["soong"]; ?>×<?php echo ml($s["dungtich_ong"]); ?> ml
                                                </span>
                                            </td>
                                            <td class="py-2 text-center small"><?php echo (int)$s["soluong"]; ?></td>
                                            <td class="py-2 text-end pe-2 fw-bold" style="font-size: 0.9rem; color: var(--luxury-black);">
                                                <?php echo tien($s["thanhtien"]); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end py-2 text-muted small">Giá gốc đơn hàng:</th>
                                        <th class="text-end py-2 pe-2 fw-bold" style="font-family: var(--font-serif); font-size: 1.05rem; color: var(--luxury-black);">
                                            <?php echo tien($donhang["tongtien"]); ?>
                                        </th>
                                    </tr>
                                    <?php if (strtoupper($donhang["hinhthucthanhtoan"] ?? "") === "VNPAY"): ?>
                                        <?php if (!empty($donhang["datt"]) && (int)$donhang["datt"] === 1): ?>
                                            <tr style="background: #f0fdf4;">
                                                <th colspan="3" class="text-end py-2 text-success small">Đã thanh toán thẻ VNPAY:</th>
                                                <th class="text-end py-2 pe-2 fw-bold text-success">
                                                    -<?php echo tien($donhang["tongtien"]); ?>
                                                </th>
                                            </tr>
                                            <tr style="background: #f0fdf4;">
                                                <th colspan="3" class="text-end py-2 text-success small">Số tiền thu khi nhận hàng:</th>
                                                <th class="text-end py-2 pe-2 fw-bold text-success" style="font-size: 1.15rem;">
                                                    0đ
                                                </th>
                                            </tr>
                                        <?php else: ?>
                                            <tr style="background: #fff5f5;">
                                                <th colspan="3" class="text-end py-2 text-danger small">Trạng thái thanh toán:</th>
                                                <th class="text-end py-2 pe-2 fw-bold text-danger">
                                                    Chưa thanh toán qua VNPAY
                                                </th>
                                            </tr>
                                            <tr style="background: #fff5f5;">
                                                <th colspan="3" class="text-end py-2 text-danger small">Cần thanh toán khi nhận hàng (COD):</th>
                                                <th class="text-end py-2 pe-2 fw-bold text-danger" style="font-family: var(--font-serif); font-size: 1.1rem;">
                                                    <?php echo tien($donhang["tongtien"]); ?>
                                                </th>
                                            </tr>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <tr>
                                            <th colspan="3" class="text-end py-2 text-muted small">Cần thanh toán khi nhận hàng (COD):</th>
                                            <th class="text-end py-2 pe-2 fw-bold" style="font-family: var(--font-serif); font-size: 1.1rem; color: var(--luxury-gold-dark);">
                                                <?php echo tien($donhang["tongtien"]); ?>
                                            </th>
                                        </tr>
                                    <?php endif; ?>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        (function () {
            var rawAddress = <?php echo json_encode($donhang["diachi"] ?: "TP. Hồ Chí Minh"); ?>;
            var progressPercent = <?php echo (int)$deliveryProgress; ?>;
            var startCoord = [10.3385, 105.4635];
            var mapEl = document.getElementById("mapDelivery");
            var statusEl = document.getElementById("routeStatus");

            if (!mapEl) return;

            var googleLayer = L.tileLayer("https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}", {
                maxZoom: 20
            });
            var osmLayer = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                maxZoom: 19,
                subdomains: ["a", "b", "c"]
            });

            var map = L.map("mapDelivery", {
                zoomControl: true,
                attributionControl: false,
                layers: [googleLayer]
            }).setView(startCoord, 13);

            var baseMaps = {
                "Google Maps": googleLayer,
                "OpenStreetMap VN": osmLayer
            };
            L.control.layers(baseMaps, null, { position: "topright" }).addTo(map);

            var warehouseIcon = L.divIcon({
                className: "custom-pin-wh",
                html: '<div style="background:#121212;color:#dfcaa7;padding:5px 9px;border-radius:18px;border:2px solid #c5a880;font-size:11px;font-weight:700;white-space:nowrap;box-shadow:0 3px 8px rgba(0,0,0,0.3);"><i class="bi bi-building me-1"></i> Trụ sở TVN Perfume</div>',
                iconSize: [145, 28],
                iconAnchor: [72, 14]
            });
            L.marker(startCoord, { icon: warehouseIcon }).addTo(map).bindPopup("<b>Trụ sở chính TVN Perfume</b><br>Phường Mỹ Thới, TP. Long Xuyên, Tỉnh An Giang");

            function fallbackCoords(addr) {
                var s = (addr || "").toLowerCase();
                if (s.indexOf("tam giang") !== -1 || s.indexOf("ngọc hiển") !== -1) return [8.7300, 105.0300];
                if (s.indexOf("cà mau") !== -1 || s.indexOf("năm căn") !== -1 || s.indexOf("đầm dơi") !== -1 || s.indexOf("thới bình") !== -1 || s.indexOf("cái nước") !== -1 || s.indexOf("u minh") !== -1 || s.indexOf("phú tân") !== -1) return [9.1768, 105.1524];
                if (s.indexOf("bạc liêu") !== -1 || s.indexOf("giá rai") !== -1) return [9.2941, 105.7278];
                if (s.indexOf("sóc trăng") !== -1 || s.indexOf("ngã năm") !== -1 || s.indexOf("vĩnh châu") !== -1) return [9.6033, 105.9800];
                if (s.indexOf("hậu giang") !== -1 || s.indexOf("vị thanh") !== -1 || s.indexOf("ngã bảy") !== -1) return [9.7844, 105.4700];
                if (s.indexOf("bến tre") !== -1 || s.indexOf("ba tri") !== -1 || s.indexOf("mỏ cày") !== -1) return [10.2433, 106.3756];
                if (s.indexOf("tiền giang") !== -1 || s.indexOf("mỹ tho") !== -1 || s.indexOf("gò công") !== -1) return [10.3600, 106.3600];
                if (s.indexOf("trà vinh") !== -1 || s.indexOf("duyên hải") !== -1) return [9.9347, 106.3455];
                if (s.indexOf("vĩnh long") !== -1 || s.indexOf("bình minh") !== -1) return [10.2537, 105.9722];
                if (s.indexOf("đồng tháp") !== -1 || s.indexOf("cao lãnh") !== -1 || s.indexOf("sa đéc") !== -1) return [10.4600, 105.6325];
                if (s.indexOf("kiên giang") !== -1 || s.indexOf("rạch giá") !== -1 || s.indexOf("hà tiên") !== -1) return [10.0125, 105.0809];
                if (s.indexOf("phú quốc") !== -1) return [10.2289, 103.9572];
                if (s.indexOf("cần thơ") !== -1 || s.indexOf("ninh kiều") !== -1) return [10.0452, 105.7469];
                if (s.indexOf("mỹ thới") !== -1 || s.indexOf("trần quang khải") !== -1) return [10.3520, 105.4510];
                if (s.indexOf("mỹ bình") !== -1) return [10.3750, 105.4400];
                if (s.indexOf("mỹ long") !== -1) return [10.3790, 105.4350];
                if (s.indexOf("mỹ xuyên") !== -1) return [10.3680, 105.4390];
                if (s.indexOf("mỹ phước") !== -1) return [10.3620, 105.4320];
                if (s.indexOf("mỹ quý") !== -1) return [10.3550, 105.4580];
                if (s.indexOf("mỹ hòa") !== -1) return [10.3710, 105.4180];
                if (s.indexOf("long xuyên") !== -1 || s.indexOf("an giang") !== -1) return [10.3833, 105.4333];
                if (s.indexOf("châu đốc") !== -1) return [10.7020, 105.1180];
                if (s.indexOf("thoại sơn") !== -1) return [10.2780, 105.2530];
                if (s.indexOf("chợ mới") !== -1) return [10.4630, 105.5150];
                if (s.indexOf("long an") !== -1 || s.indexOf("tân an") !== -1) return [10.5360, 106.4130];
                if (s.indexOf("tây ninh") !== -1) return [11.3100, 106.1000];
                if (s.indexOf("bình phước") !== -1 || s.indexOf("đồng xoài") !== -1) return [11.5333, 106.8833];
                if (s.indexOf("bình dương") !== -1 || s.indexOf("thủ dầu một") !== -1 || s.indexOf("thuận an") !== -1 || s.indexOf("dĩ an") !== -1) return [10.9804, 106.6519];
                if (s.indexOf("đồng nai") !== -1 || s.indexOf("biên hòa") !== -1 || s.indexOf("long thành") !== -1) return [10.9574, 106.8427];
                if (s.indexOf("vũng tàu") !== -1 || s.indexOf("bà rịa") !== -1) return [10.3460, 107.0843];
                if (s.indexOf("hồ chí minh") !== -1 || s.indexOf("sài gòn") !== -1 || s.indexOf("tphcm") !== -1 || s.indexOf("quận 1") !== -1 || s.indexOf("quận 7") !== -1 || s.indexOf("bình thạnh") !== -1 || s.indexOf("gò vấp") !== -1 || s.indexOf("thủ đức") !== -1) return [10.7769, 106.7009];
                if (s.indexOf("bình thuận") !== -1 || s.indexOf("phan thiết") !== -1) return [10.9333, 108.1000];
                if (s.indexOf("ninh thuận") !== -1 || s.indexOf("phan rang") !== -1) return [11.5667, 108.9833];
                if (s.indexOf("khánh hòa") !== -1 || s.indexOf("nha trang") !== -1 || s.indexOf("cam ranh") !== -1) return [12.2388, 109.1967];
                if (s.indexOf("phú yên") !== -1 || s.indexOf("tuy hòa") !== -1) return [13.0833, 109.3000];
                if (s.indexOf("bình định") !== -1 || s.indexOf("quy nhơn") !== -1) return [13.7829, 109.2197];
                if (s.indexOf("quảng ngãi") !== -1) return [15.1200, 108.8000];
                if (s.indexOf("quảng nam") !== -1 || s.indexOf("tam kỳ") !== -1 || s.indexOf("hội an") !== -1) return [15.5667, 108.4833];
                if (s.indexOf("đà nẵng") !== -1) return [16.0544, 108.2022];
                if (s.indexOf("huế") !== -1 || s.indexOf("thừa thiên") !== -1) return [16.4637, 107.5909];
                if (s.indexOf("quảng trị") !== -1 || s.indexOf("đông hà") !== -1) return [16.8167, 107.1000];
                if (s.indexOf("quảng bình") !== -1 || s.indexOf("đồng hới") !== -1) return [17.4833, 106.6000];
                if (s.indexOf("hà tĩnh") !== -1) return [18.3333, 105.9000];
                if (s.indexOf("nghệ an") !== -1 || s.indexOf("vinh") !== -1) return [18.6667, 105.6667];
                if (s.indexOf("thanh hóa") !== -1) return [19.8000, 105.7833];
                if (s.indexOf("ninh bình") !== -1) return [20.2500, 105.9750];
                if (s.indexOf("nam định") !== -1) return [20.4333, 106.1833];
                if (s.indexOf("thái bình") !== -1) return [20.4500, 106.3333];
                if (s.indexOf("hà nam") !== -1 || s.indexOf("phủ lý") !== -1) return [20.5456, 105.9122];
                if (s.indexOf("hải dương") !== -1) return [20.9333, 106.3167];
                if (s.indexOf("hải phòng") !== -1) return [20.8449, 106.6881];
                if (s.indexOf("hưng yên") !== -1) return [20.6500, 106.0500];
                if (s.indexOf("bắc ninh") !== -1) return [21.1833, 106.0500];
                if (s.indexOf("bắc giang") !== -1) return [21.2731, 106.1947];
                if (s.indexOf("vĩnh phúc") !== -1 || s.indexOf("vĩnh yên") !== -1) return [21.3089, 105.6047];
                if (s.indexOf("phú thọ") !== -1 || s.indexOf("việt trì") !== -1) return [21.3228, 105.4020];
                if (s.indexOf("thái nguyên") !== -1) return [21.5928, 105.8442];
                if (s.indexOf("lạng sơn") !== -1) return [21.8500, 106.7500];
                if (s.indexOf("quảng ninh") !== -1 || s.indexOf("hạ long") !== -1) return [20.9500, 107.0833];
                if (s.indexOf("hà nội") !== -1 || s.indexOf("ba đình") !== -1 || s.indexOf("hoàn kiếm") !== -1 || s.indexOf("phúc xá") !== -1) return [21.0285, 105.8542];
                if (s.indexOf("lâm đồng") !== -1 || s.indexOf("đà lạt") !== -1 || s.indexOf("bảo lộc") !== -1) return [11.9404, 108.4583];
                if (s.indexOf("đắk nông") !== -1) return [12.0000, 107.6833];
                if (s.indexOf("đắk lắk") !== -1 || s.indexOf("buôn ma thuột") !== -1) return [12.6667, 108.0500];
                if (s.indexOf("gia lai") !== -1 || s.indexOf("pleiku") !== -1) return [13.9833, 108.0000];
                if (s.indexOf("kon tum") !== -1) return [14.3500, 108.0000];
                if (s.indexOf("sơn la") !== -1) return [21.3283, 103.9142];
                if (s.indexOf("hòa bình") !== -1) return [20.8167, 105.3333];
                if (s.indexOf("điện biên") !== -1) return [21.3833, 103.0167];
                if (s.indexOf("lai châu") !== -1) return [22.4000, 103.4667];
                if (s.indexOf("lào cai") !== -1 || s.indexOf("sa pa") !== -1) return [22.4833, 103.9667];
                if (s.indexOf("yên bái") !== -1) return [21.7167, 104.9000];
                if (s.indexOf("tuyên quang") !== -1) return [21.8167, 105.2167];
                if (s.indexOf("hà giang") !== -1) return [22.8233, 104.9839];
                if (s.indexOf("cao bằng") !== -1) return [22.6667, 106.2500];
                if (s.indexOf("bắc kạn") !== -1) return [22.1467, 105.8347];
                return [10.7769, 106.7009];
            }

            function veLoTrinh(destCoord) {
                var destIcon = L.divIcon({
                    className: "custom-pin-home",
                    html: '<div style="background:#dc2626;color:#ffffff;padding:5px 9px;border-radius:18px;border:2px solid #ffffff;font-size:11px;font-weight:700;white-space:nowrap;box-shadow:0 3px 8px rgba(0,0,0,0.3);"><i class="bi bi-house-door-fill me-1"></i> Khách hàng</div>',
                    iconSize: [95, 28],
                    iconAnchor: [47, 14]
                });
                L.marker(destCoord, { icon: destIcon }).addTo(map).bindPopup("<b>Địa chỉ nhận hàng</b><br>" + rawAddress);

                var osrmUrl = "https://router.project-osrm.org/route/v1/driving/" +
                    startCoord[1] + "," + startCoord[0] + ";" +
                    destCoord[1] + "," + destCoord[0] +
                    "?overview=full&geometries=geojson";

                function renderRouteWithPoints(points) {
                    var total = points.length;
                    var ratio = Math.max(0, Math.min(100, progressPercent)) / 100;
                    var cutIdx = Math.floor(total * ratio);
                    if (cutIdx >= total) cutIdx = total - 1;

                    var traveledPoints = points.slice(0, cutIdx + 1);
                    var remainingPoints = points.slice(cutIdx);

                    if (traveledPoints.length >= 2) {
                        L.polyline(traveledPoints, {
                            color: "#26aa99",
                            weight: 5,
                            opacity: 0.95,
                            lineCap: "round"
                        }).addTo(map);
                    }

                    if (remainingPoints.length >= 2) {
                        L.polyline(remainingPoints, {
                            color: "#95a5a6",
                            weight: 4,
                            dashArray: "6, 8",
                            opacity: 0.75,
                            lineCap: "round"
                        }).addTo(map);
                    }

                    map.fitBounds(L.latLngBounds(points), { padding: [45, 45] });

                    var truckIcon = L.divIcon({
                        className: "custom-truck-marker",
                        html: '<div class="pulse-truck" style="background:#ffffff;border:2px solid #26aa99;border-radius:50%;width:34px;height:34px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(38,170,153,0.45);font-size:17px;"><span style="transform:scaleX(-1);display:inline-block;">🚚</span></div>',
                        iconSize: [34, 34],
                        iconAnchor: [17, 17]
                    });

                    var truckMarker = L.marker(points[0], { icon: truckIcon, zIndexOffset: 1000 }).addTo(map);

                    if (cutIdx === 0 || traveledPoints.length < 2) {
                        truckMarker.setLatLng(points[0]);
                        if (statusEl) statusEl.innerHTML = '<span class="text-warning">●</span> Đang chuẩn bị xuất kho (' + progressPercent + '%)';
                        return;
                    }

                    var animPoints = traveledPoints;
                    var startTime = null;
                    var duration = 2200;

                    function animateTruck(timestamp) {
                        if (!startTime) startTime = timestamp;
                        var elapsed = timestamp - startTime;
                        var p = Math.min(1, elapsed / duration);
                        var targetIdx = Math.floor(p * (animPoints.length - 1));
                        truckMarker.setLatLng(animPoints[targetIdx]);
                        if (p < 1) {
                            requestAnimationFrame(animateTruck);
                        } else {
                            truckMarker.setLatLng(animPoints[animPoints.length - 1]);
                            if (statusEl) {
                                if (progressPercent >= 100) {
                                    statusEl.innerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill"></i></span> Đã giao thành công (100%)';
                                } else {
                                    statusEl.innerHTML = '<span class="text-success">●</span> Đang di chuyển trên đường (' + progressPercent + '%)';
                                }
                            }
                        }
                    }
                    requestAnimationFrame(animateTruck);
                }

                fetch(osrmUrl)
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (data && data.routes && data.routes.length > 0 && data.routes[0].geometry) {
                            var coords = data.routes[0].geometry.coordinates.map(function (c) {
                                return [c[1], c[0]];
                            });
                            renderRouteWithPoints(coords);
                        } else {
                            fallbackDirect();
                        }
                    })
                    .catch(function () {
                        fallbackDirect();
                    });

                function fallbackDirect() {
                    var directPoints = [];
                    var steps = 25;
                    for (var i = 0; i <= steps; i++) {
                        var frac = i / steps;
                        var lat = startCoord[0] + (destCoord[0] - startCoord[0]) * frac;
                        var lng = startCoord[1] + (destCoord[1] - startCoord[1]) * frac;
                        directPoints.push([lat, lng]);
                    }
                    renderRouteWithPoints(directPoints);
                }
            }

            var toadoGoc = <?php echo json_encode(!empty($donhang["toado"]) ? $donhang["toado"] : ""); ?>;
            if (toadoGoc && toadoGoc.indexOf(",") !== -1) {
                var pGoc = toadoGoc.split(",");
                var latGoc = parseFloat(pGoc[0]);
                var lngGoc = parseFloat(pGoc[1]);
                if (!isNaN(latGoc) && !isNaN(lngGoc) && latGoc > 0 && lngGoc > 0) {
                    veLoTrinh([latGoc, lngGoc]);
                    return;
                }
            }

            var cleanAddress = (rawAddress || "").replace(/(\d+[\/\-]\d+[\w]*)/g, "").trim();
            var nominatimUrl = "https://nominatim.openstreetmap.org/search?format=json&countrycodes=vn&limit=1&q=" + encodeURIComponent(cleanAddress);

            var abortGeo = new AbortController();
            var timerGeo = setTimeout(function () {
                abortGeo.abort();
            }, 3000);

            function dungToaDoUocTinh() {
                var coords = fallbackCoords(rawAddress);
                veLoTrinh(coords);
                var badge = document.getElementById("geoFallbackBadge");
                if (badge) {
                    badge.classList.remove("d-none");
                }
            }

            fetch(nominatimUrl, { signal: abortGeo.signal })
                .then(function (res) {
                    clearTimeout(timerGeo);
                    if (!res.ok) throw new Error("OSM error");
                    return res.json();
                })
                .then(function (data) {
                    if (data && data.length > 0 && data[0].lat && data[0].lon) {
                        var dest = [parseFloat(data[0].lat), parseFloat(data[0].lon)];
                        veLoTrinh(dest);
                    } else {
                        dungToaDoUocTinh();
                    }
                })
                .catch(function () {
                    dungToaDoUocTinh();
                });
        })();
        </script>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>
