<?php include("../inc/top.php"); ?>

<?php
function ml_fmt($x) {
    return rtrim(rtrim(number_format((float)$x, 1, ".", ""), "0"), ".");
}
function tien_fmt($x) {
    return number_format((float)$x, 0, ",", ".") . "đ";
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0" style="font-family: var(--font-serif); font-weight: 600;"><strong>Bảng điều khiển &amp; Thống kê</strong></h1>
        <span class="small fw-semibold" style="color: #374151 !important;">Cập nhật: <?php echo date("d/m/Y H:i"); ?></span>
    </div>

    <?php if (isset($_GET["thongbao"]) && $_GET["thongbao"] === "khongcoquyen"): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center" role="alert" style="background:#fee2e2;color:#991b1b;border-left: 4px solid #ef4444 !important;">
            <i class="align-middle me-2" data-feather="slash" style="width: 22px; height: 22px;"></i>
            <div>
                <strong>Từ chối truy cập:</strong> Tài khoản của bạn là <b>Nhân viên (Quyền hạn chế)</b> nên không thể can thiệp vào khu vực này. Chỉ <b>Quản trị viên (Admin - Full)</b> mới có quyền truy cập.
            </div>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if ((int)($_SESSION["nguoidung"]["loai"] ?? 0) === 1): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title text-muted">Doanh thu hoàn tất</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-dark stat-luxury-gold p-2 rounded">
                                <i class="align-middle" data-feather="dollar-sign"></i>
                            </div>
                        </div>
                    </div>
                    <h2 class="mt-1 mb-2 fw-bold admin-kpi-num" style="color: var(--luxury-gold-dark); font-family: var(--font-sans) !important; font-weight: 600 !important; font-variant-numeric: tabular-nums !important;"><?php echo tien_fmt($tongquan["doanhthu"]); ?></h2>
                    <div class="mb-0 text-muted small">
                        <span class="text-success"><i class="align-middle" data-feather="arrow-up-right"></i> Đơn thành công</span>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title text-muted">Đơn mới cần xử lý</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-dark stat-luxury-gold p-2 rounded">
                                <i class="align-middle" data-feather="bell"></i>
                            </div>
                        </div>
                    </div>
                    <h2 class="mt-1 mb-2 fw-bold text-danger admin-kpi-num" style="font-family: var(--font-sans) !important; font-weight: 600 !important; font-variant-numeric: tabular-nums !important;"><?php echo (int)($tongquan["donmoi"] ?? 0); ?></h2>
                    <div class="mb-0 text-muted small">
                        <span>Chờ xác nhận &amp; đóng gói</span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title text-muted">Tổng đơn hàng</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-dark stat-luxury-dark p-2 rounded">
                                <i class="align-middle" data-feather="shopping-cart"></i>
                            </div>
                        </div>
                    </div>
                    <h2 class="mt-1 mb-2 fw-bold text-dark admin-kpi-num" style="font-family: var(--font-sans) !important; font-weight: 600 !important; font-variant-numeric: tabular-nums !important;"><?php echo (int)$tongquan["donhang"]; ?></h2>
                    <div class="mb-0 text-muted small">
                        <span>Đã tiếp nhận toàn hệ thống</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title text-muted">Nước hoa đang bán</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-dark stat-luxury-gold p-2 rounded">
                                <i class="align-middle" data-feather="package"></i>
                            </div>
                        </div>
                    </div>
                    <h2 class="mt-1 mb-2 fw-bold admin-kpi-num" style="color: var(--luxury-gold-dark); font-family: var(--font-sans) !important; font-weight: 600 !important; font-variant-numeric: tabular-nums !important;"><?php echo (int)$tongquan["chaigoc"]; ?></h2>
                    <div class="mb-0 text-muted small">
                        <span>Chai gốc có mở bán mẫu chiết</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title text-muted">Khách hàng</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-dark stat-luxury-dark p-2 rounded">
                                <i class="align-middle" data-feather="users"></i>
                            </div>
                        </div>
                    </div>
                    <h2 class="mt-1 mb-2 fw-bold text-dark admin-kpi-num" style="font-family: var(--font-sans) !important; font-weight: 600 !important; font-variant-numeric: tabular-nums !important;"><?php echo (int)$tongquan["khach"]; ?></h2>
                    <div class="mb-0 text-muted small">
                        <span>Thành viên đã đăng ký</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <?php if ((int)($_SESSION["nguoidung"]["loai"] ?? 0) === 1): ?>
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="trending-up"></i> Biểu đồ doanh thu gần đây (VNĐ)</h5>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="chartDoanhThu"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="pie-chart"></i> Trạng thái đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div style="height: 320px;" class="d-flex align-items-center justify-content-center">
                        <canvas id="chartTrangThaiDon"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="pie-chart"></i> Trạng thái đơn hàng toàn hệ thống</h5>
                </div>
                <div class="card-body">
                    <div style="height: 320px;" class="d-flex align-items-center justify-content-center">
                        <canvas id="chartTrangThaiDon"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="compass"></i> Lối tắt nghiệp vụ nhân viên</h5>
                </div>
                <div class="card-body p-3">
                    <div class="list-group list-group-flush">
                        <a href="../qldonhang/index.php" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 rounded mb-2 border">
                            <div class="d-flex align-items-center gap-3">
                                <div class="p-2 rounded bg-primary text-white"><i data-feather="truck"></i></div>
                                <div>
                                    <div class="fw-bold">Xử lý &amp; Duyệt đơn hàng</div>
                                    <small class="text-muted">Kiểm tra đơn mới, xác nhận và cập nhật mã vận đơn</small>
                                </div>
                            </div>
                            <i data-feather="chevron-right" class="text-muted"></i>
                        </a>
                        <a href="../qlkhachhang/index.php" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 rounded mb-2 border">
                            <div class="d-flex align-items-center gap-3">
                                <div class="p-2 rounded bg-success text-white"><i data-feather="users"></i></div>
                                <div>
                                    <div class="fw-bold">Tra cứu khách hàng</div>
                                    <small class="text-muted">Xem sổ địa chỉ, số điện thoại và lịch sử mua sắm</small>
                                </div>
                            </div>
                            <i data-feather="chevron-right" class="text-muted"></i>
                        </a>
                        <a href="../qldoitra/index.php" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 rounded border">
                            <div class="d-flex align-items-center gap-3">
                                <div class="p-2 rounded bg-warning text-dark"><i data-feather="repeat"></i></div>
                                <div>
                                    <div class="fw-bold">Tiếp nhận Đổi / Trả hàng</div>
                                    <small class="text-muted">Kiểm tra yêu cầu RMA và hình ảnh lý do từ khách</small>
                                </div>
                            </div>
                            <i data-feather="chevron-right" class="text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="align-middle me-2" data-feather="award"></i> Top 5 nước hoa bán chạy</h5>
                    <?php if ((int)($_SESSION["nguoidung"]["loai"] ?? 0) === 1): ?>
                    <a href="../qlchaigoc/index.php" class="small text-info text-decoration-none">Xem tất cả</a>
                    <?php endif; ?>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Chai nước hoa</th>
                                <th class="text-center">Đã bán</th>
                                <th class="text-end">Còn lại</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($topbanchay)): ?>
                                <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu</td></tr>
                            <?php else: ?>
                                <?php foreach ($topbanchay as $c): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if (!empty($c["hinhanh"])): ?>
                                                    <img src="../../<?php echo htmlspecialchars($c["hinhanh"]); ?>" style="width: 40px; height: 40px; object-fit: cover;" class="rounded border">
                                                <?php endif; ?>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($c["tenchai"]); ?></strong><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($c["tenthuonghieu"]); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center fw-bold text-success">
                                            <?php echo (int)$c["luotmua"]; ?> lượt
                                        </td>
                                        <td class="text-end text-muted">
                                            <?php echo ml_fmt($c["dungtichconlai"]); ?> ml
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
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-danger"><i class="align-middle me-2" data-feather="alert-octagon"></i> Cảnh báo chai gốc sắp hết ml</h5>
                    <span class="badge bg-danger"><?php echo count($canhbaokho); ?> chai cần chú ý</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Chai nước hoa</th>
                                <th class="text-center">Tồn kho ml</th>
                                <th class="text-center">Mẫu tối thiểu</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($canhbaokho)): ?>
                                <tr><td colspan="4" class="text-center text-success py-3">Tất cả chai gốc đều đang ở mức dung tích an toàn!</td></tr>
                            <?php else: ?>
                                <?php foreach ($canhbaokho as $k): ?>
                                    <tr class="<?php echo (float)$k["dungtichconlai"] <= 5 ? "table-danger" : ""; ?>">
                                        <td>
                                            <strong><?php echo htmlspecialchars($k["tenchai"]); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($k["tenthuonghieu"]); ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge <?php echo (float)$k["dungtichconlai"] <= 5 ? "bg-danger" : "bg-warning text-dark"; ?>">
                                                <?php echo ml_fmt($k["dungtichconlai"]); ?> / <?php echo ml_fmt($k["dungtichchai"]); ?> ml
                                            </span>
                                        </td>
                                        <td class="text-center text-muted small">
                                            <?php echo ml_fmt($k["dungtichnhonhat"]); ?> ml
                                        </td>
                                        <td class="text-end">
                                            <?php if ((int)($_SESSION["nguoidung"]["loai"] ?? 0) === 1): ?>
                                            <a href="../qlchaigoc/index.php?action=nhap&id=<?php echo (int)$k["id"]; ?>" class="btn btn-outline-info btn-sm">
                                                <i class="align-middle" data-feather="plus"></i> Nhập ml
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted small">Chỉ xem</span>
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
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var ctxDoanhThu = document.getElementById("chartDoanhThu");
    if (ctxDoanhThu) {
        new Chart(ctxDoanhThu, {
            type: "bar",
            data: {
                labels: <?php echo json_encode($doanhthuthang["labels"]); ?>,
                datasets: [{
                    label: "Doanh thu (VNĐ)",
                    backgroundColor: "#c5a880",
                    borderColor: "#9f7e38",
                    borderRadius: 6,
                    maxBarThickness: 55,
                    data: <?php echo json_encode($doanhthuthang["data"]); ?>
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (val) {
                                return (val / 1000000) + " tr";
                            }
                        }
                    }
                }
            }
        });
    }

    var ctxTrangThai = document.getElementById("chartTrangThaiDon");
    if (ctxTrangThai) {
        new Chart(ctxTrangThai, {
            type: "doughnut",
            data: {
                labels: ["Mới đặt", "Đã xác nhận", "Đang giao", "Hoàn tất", "Đã hủy"],
                datasets: [{
                    data: [
                        <?php echo (int)($tyledon["moi"] ?? 0); ?>,
                        <?php echo (int)($tyledon["xacnhan"] ?? 0); ?>,
                        <?php echo (int)($tyledon["danggiao"] ?? 0); ?>,
                        <?php echo (int)($tyledon["hoantat"] ?? 0); ?>,
                        <?php echo (int)($tyledon["huy"] ?? 0); ?>
                    ],
                    backgroundColor: ["#ffc107", "#0dcaf0", "#0d6efd", "#198754", "#6c757d"],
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
});
</script>

<?php include("../inc/bottom.php"); ?>
