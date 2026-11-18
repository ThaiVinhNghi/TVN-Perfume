<?php include("../inc/top.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1"><strong>Báo Cáo Doanh Thu Thuần &amp; Thống Kê Hiệu Suất</strong></h1>
            <span class="text-muted small">Khấu trừ đơn hoàn trả, phân tích xu hướng bán hàng, nhóm hương và cảnh báo tồn kho chiết thực tế</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.82rem; padding: 0.5rem 1rem; border-radius: 20px;">
                Cập nhật: <?= date("H:i d/m/Y") ?>
            </span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid var(--luxury-gold-dark) !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Doanh thu thuần</div>
                            <div class="h4 fw-bold mb-0 mt-1" style="font-family: var(--font-serif); color: var(--luxury-gold-dark);">
                                <?= tien($doanhthuthuan["doanh_thu_thuan"]) ?>
                            </div>
                            <span class="text-muted small" style="font-size:0.72rem;">(Đã trừ tiền hoàn đổi trả)</span>
                        </div>
                        <div class="rounded-circle p-2" style="background: rgba(197,168,128,0.15); color: var(--luxury-gold-dark);">
                            <i data-feather="dollar-sign" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Doanh thu gộp hoàn tất</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-success" style="font-family: var(--font-serif);">
                                <?= tien($doanhthuthuan["doanh_thu_tong"]) ?>
                            </div>
                            <span class="text-muted small" style="font-size:0.72rem;">(Tổng tiền đơn hoàn tất)</span>
                        </div>
                        <div class="rounded-circle p-2" style="background: #ecfdf5; color: #059669;">
                            <i data-feather="trending-up" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #ef4444 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Khấu trừ hoàn đổi/trả</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-danger" style="font-family: var(--font-serif);">
                                <?= tien($doanhthuthuan["tien_hoan_doi_tra"]) ?>
                            </div>
                            <span class="text-muted small" style="font-size:0.72rem;">(Hoàn thừa &amp; hủy đơn)</span>
                        </div>
                        <div class="rounded-circle p-2" style="background: #fef2f2; color: #dc2626;">
                            <i data-feather="repeat" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #3b82f6 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Tổng số đơn hàng</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-primary" style="font-family: var(--font-serif);">
                                <?= (int)$tongquan["donhang"] ?>
                            </div>
                            <span class="text-muted small" style="font-size:0.72rem;"><?= (int)$tongquan["khach"] ?> khách hàng đăng ký</span>
                        </div>
                        <div class="rounded-circle p-2" style="background: #eff6ff; color: #2563eb;">
                            <i data-feather="shopping-cart" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="bar-chart-2"></i> Xu hướng doanh thu 6 tháng gần nhất</h5>
                    <span class="badge" style="background:rgba(197,168,128,0.2);color:var(--luxury-gold-dark);">Đơn vị: VNĐ</span>
                </div>
                <div class="card-body p-3">
                    <div style="height: 310px;">
                        <canvas id="chartDoanhThuThang"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="pie-chart"></i> Cơ cấu trạng thái đơn hàng</h5>
                </div>
                <div class="card-body p-3 d-flex align-items-center justify-content-center">
                    <div style="width: 100%; max-height: 290px;">
                        <canvas id="chartTrangThaiDon"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="award" style="color:var(--luxury-gold-dark);"></i> Top nước hoa bán chạy nhất</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small" style="font-size:0.72rem;">
                            <tr>
                                <th class="ps-3">Nước hoa</th>
                                <th class="text-center">Đã bán</th>
                                <th class="text-center">Tồn kho ML</th>
                                <th class="pe-3 text-end">Giá chiết từ</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($topbanchay)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">Chưa có dữ liệu bán lẻ.</td></tr>
                        <?php else: ?>
                            <?php foreach ($topbanchay as $sp): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if (!empty($sp["hinhanh"])): ?>
                                                <img src="../../<?= h($sp["hinhanh"]) ?>" class="rounded border" style="width:38px;height:38px;object-fit:cover;" alt="">
                                            <?php endif; ?>
                                            <div>
                                                <span class="d-block text-uppercase text-muted" style="font-size:0.65rem; color:var(--luxury-gold-dark)!important; font-weight:600;"><?= h($sp["tenthuonghieu"]) ?></span>
                                                <strong style="font-size:0.83rem;"><?= h($sp["tenchai"]) ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill fw-bold" style="font-size:0.75rem;">
                                            <?= (int)$sp["luotmua"] ?> lượt
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border" style="font-size:0.75rem;">
                                            <?= ml($sp["dungtichconlai"]) ?> ml
                                        </span>
                                    </td>
                                    <td class="pe-3 text-end fw-bold text-dark" style="font-size:0.85rem;">
                                        <?= tien($sp["giaban"]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="alert-triangle" style="color:#d97706;"></i> Cảnh báo tồn kho ML sắp hết</h5>
                    <span class="badge bg-danger-subtle text-danger" style="font-size:0.7rem;">Dưới 25ml</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small" style="font-size:0.72rem;">
                            <tr>
                                <th class="ps-3">Chai gốc</th>
                                <th style="width:140px;">Mức dung dịch còn</th>
                                <th class="pe-3 text-end" style="width:100px;">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($canhbaotonkho)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">Dung tích tồn kho tất cả các chai đều an toàn (&gt; 25ml).</td></tr>
                        <?php else: ?>
                            <?php foreach ($canhbaotonkho as $ck): ?>
                                <?php
                                $dtChai = (float)($ck["dungtichchai"] > 0 ? $ck["dungtichchai"] : 100);
                                $conLai = (float)$ck["dungtichconlai"];
                                $pct = min(100, max(0, round(($conLai / $dtChai) * 100)));
                                $isDanger = ($conLai <= 10.0);
                                ?>
                                <tr>
                                    <td class="ps-3">
                                        <span class="d-block text-uppercase text-muted" style="font-size:0.65rem; color:var(--luxury-gold-dark)!important; font-weight:600;"><?= h($ck["tenthuonghieu"]) ?></span>
                                        <strong style="font-size:0.83rem;"><?= h($ck["tenchai"]) ?></strong>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-between small mb-1" style="font-size:0.72rem;">
                                            <span><strong><?= ml($conLai) ?></strong> / <?= ml($dtChai) ?>ml</span>
                                            <span class="fw-bold <?= $isDanger ? 'text-danger' : 'text-warning' ?>"><?= $pct ?>%</span>
                                        </div>
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar <?= $isDanger ? 'bg-danger' : 'bg-warning' ?>" role="progressbar" style="width: <?= $pct ?>%;"></div>
                                        </div>
                                    </td>
                                    <td class="pe-3 text-end">
                                        <?php if ($isDanger): ?>
                                            <span class="badge bg-danger rounded-pill" style="font-size:0.68rem;">Khẩn cấp</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark rounded-pill" style="font-size:0.68rem;">Sắp hết</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="credit-card"></i> Tỷ trọng phương thức thanh toán</h5>
                </div>
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <div style="height: 190px;">
                                <canvas id="chartPhuongThucTT"></canvas>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <ul class="list-group list-group-flush small">
                                <?php foreach ($phuongthuctt as $pt): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                        <span><strong><?= h(strtoupper($pt["phuongthuc"])) ?></strong> (<?= (int)$pt["sodon"] ?> đơn)</span>
                                        <span class="fw-bold text-dark"><?= tien($pt["tongtien"]) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="star" style="color:var(--luxury-gold-dark);"></i> Khách hàng VIP chi tiêu cao nhất</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small" style="font-size:0.72rem;">
                            <tr>
                                <th class="ps-3">Khách hàng</th>
                                <th class="text-center">Số đơn</th>
                                <th class="pe-3 text-end">Tổng tích lũy</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($topkhachhang)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">Chưa có dữ liệu chi tiêu.</td></tr>
                        <?php else: ?>
                            <?php foreach ($topkhachhang as $kh): ?>
                                <tr>
                                    <td class="ps-3">
                                        <strong class="d-block" style="font-size:0.83rem;"><?= h($kh["hoten"]) ?></strong>
                                        <span class="text-muted small" style="font-size:0.72rem;"><?= h($kh["sodienthoai"] ?: $kh["email"]) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border"><?= (int)$kh["sodon"] ?> đơn</span>
                                    </td>
                                    <td class="pe-3 text-end fw-bold" style="font-family: var(--font-serif); color: var(--luxury-gold-dark); font-size:0.88rem;">
                                        <?= tien($kh["tongchitieu"]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var ctxDT = document.getElementById("chartDoanhThuThang");
    if (ctxDT) {
        new Chart(ctxDT, {
            type: "bar",
            data: {
                labels: <?= json_encode($bieudothang["labels"]) ?>,
                datasets: [{
                    label: "Doanh thu (VNĐ)",
                    backgroundColor: "rgba(197, 168, 128, 0.8)",
                    borderColor: "#a37a4c",
                    borderWidth: 1.5,
                    borderRadius: 4,
                    maxBarThickness: 55,
                    data: <?= json_encode($bieudothang["data"]) ?>
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(v) {
                                if (v >= 1000000) return (v / 1000000) + " tr";
                                return v;
                            }
                        }
                    }
                }
            }
        });
    }

    var ctxTT = document.getElementById("chartTrangThaiDon");
    if (ctxTT) {
        new Chart(ctxTT, {
            type: "doughnut",
            data: {
                labels: ["Mới đặt", "Đã xác nhận", "Đang giao", "Hoàn tất", "Đã hủy"],
                datasets: [{
                    data: [
                        <?= (int)$tyledondathang["moi"] ?>,
                        <?= (int)$tyledondathang["xacnhan"] ?>,
                        <?= (int)$tyledondathang["danggiao"] ?>,
                        <?= (int)$tyledondathang["hoantat"] ?>,
                        <?= (int)$tyledondathang["huy"] ?>
                    ],
                    backgroundColor: ["#f59e0b", "#3b82f6", "#06b6d4", "#10b981", "#ef4444"],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: "bottom"
                    }
                }
            }
        });
    }

    var ctxPT = document.getElementById("chartPhuongThucTT");
    if (ctxPT) {
        var ptLabels = [];
        var ptData = [];
        <?php foreach ($phuongthuctt as $p): ?>
            ptLabels.push(<?= json_encode(strtoupper($p["phuongthuc"])) ?>);
            ptData.push(<?= (int)$p["sodon"] ?>);
        <?php endforeach; ?>
        if (ptLabels.length === 0) {
            ptLabels = ["COD", "VNPAY"];
            ptData = [1, 0];
        }
        new Chart(ctxPT, {
            type: "pie",
            data: {
                labels: ptLabels,
                datasets: [{
                    data: ptData,
                    backgroundColor: ["#121212", "#005baa", "#c5a880", "#6b7280"]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
})();
</script>

<?php include("../inc/bottom.php"); ?>

