<?php
include("../inc/top.php");

$dungTichChai = (float)$c["dungtichchai"];
$dungTichConLai = (float)$c["dungtichconlai"];
$phantram = $dungTichChai > 0 ? round($dungTichConLai / $dungTichChai * 100) : 0;
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Chi Tiết Chai Gốc & Quản Lý Chiết</strong></h1>
            <span class="text-uppercase tracking-wider small fw-semibold" style="color: var(--luxury-gold-dark);">
                <?php echo h($c["tenthuonghieu"]); ?>
            </span>
            <span class="text-dark fw-bold"> — <?php echo h($c["tenchai"]); ?></span>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?action=sua&id=<?php echo $c["id"]; ?>" class="btn btn-primary px-3 py-2">
                <i class="align-middle me-1" data-feather="edit-2"></i> Sửa thông tin
            </a>
            <a href="index.php" class="btn btn-outline-dark px-3 py-2">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <?php if ($thongbao != ""): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            <?php echo h($thongbao); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($loi != ""): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <?php echo h($loi); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="info"></i> Thông Tin Chi Tiết Nước Hoa</h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-4 align-items-center">
                <div class="col-md-3 text-center">
                    <?php if ($c["hinhanh"]): ?>
                        <img src="../../<?php echo h($c["hinhanh"]); ?>"
                             class="rounded border bg-white p-2 shadow-sm"
                             style="max-width: 100%; max-height: 260px; object-fit: contain;" alt="">
                    <?php else: ?>
                        <div class="border rounded p-5 text-center text-muted bg-light">
                            <i class="align-middle" data-feather="image" style="width: 48px; height: 48px;"></i>
                            <div class="mt-2 small">Chưa có ảnh</div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-9">
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 160px;" class="text-muted small text-uppercase tracking-wider">Nhóm hương</th>
                                    <td><span class="badge bg-light text-dark border"><?php echo h($c["tennhomhuong"]); ?></span></td>
                                    <th style="width: 160px;" class="text-muted small text-uppercase tracking-wider">Nồng độ</th>
                                    <td><span class="fw-semibold"><?php echo h($c["nongdo"]); ?></span></td>
                                </tr>
                                <tr>
                                    <th class="text-muted small text-uppercase tracking-wider">Đối tượng</th>
                                    <td><?php echo h($nhangioitinh[$c["gioitinh"]] ?? ""); ?></td>
                                    <th class="text-muted small text-uppercase tracking-wider">Giá vốn chai</th>
                                    <td><span class="fw-bold" style="color: var(--luxury-gold-dark);"><?php echo number_format((float)$c["giavon"]); ?>đ</span></td>
                                </tr>
                                <tr>
                                    <th class="text-muted small text-uppercase tracking-wider">Tầng hương</th>
                                    <td colspan="3">
                                        <div class="small">
                                            <div><strong>Hương đầu:</strong> <?php echo h($c["huongdau"] ?: "—"); ?></div>
                                            <div><strong>Hương giữa:</strong> <?php echo h($c["huonggiua"] ?: "—"); ?></div>
                                            <div><strong>Hương cuối:</strong> <?php echo h($c["huongcuoi"] ?: "—"); ?></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted small text-uppercase tracking-wider">Tương tác</th>
                                    <td><?php echo (int)$c["luotxem"]; ?> lượt xem · <?php echo (int)$c["luotmua"]; ?> lượt mua</td>
                                    <th class="text-muted small text-uppercase tracking-wider">Trạng thái bán</th>
                                    <td>
                                        <?php echo $c["trangthai"] == 1
                                            ? '<span class="badge" style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0">Đang bán</span>'
                                            : '<span class="badge bg-light text-muted border">Đang ẩn</span>'; ?>
                                    </td>
                                </tr>
                                <?php if (!empty($c["mota"])): ?>
                                <tr>
                                    <th class="text-muted small text-uppercase tracking-wider align-top">Mô tả</th>
                                    <td colspan="3" class="small text-muted" style="line-height: 1.6;"><?php echo nl2br(h($c["mota"])); ?></td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-black) !important;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="droplet"></i> Tồn Kho Dung Tích (ml)</h5>
            <span class="fw-bold" style="color: var(--luxury-gold-dark);">
                <?php echo ml($dungTichConLai); ?> ml / <?php echo ml($dungTichChai); ?> ml
            </span>
        </div>
        <div class="card-body p-4">
            <div class="mb-4">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Mức dung dịch nước hoa còn lại</span>
                    <span class="fw-bold"><?php echo $phantram; ?>%</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar" style="width: <?php echo min(100, $phantram); ?>%; background: var(--luxury-gold-dark);"></div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 border-end">
                    <h6 class="fw-bold mb-2 text-dark"><i class="align-middle me-1" data-feather="plus-circle"></i> Nhập Thêm Nước Hoa</h6>
                    <p class="small text-muted mb-3">Cộng thêm số ml khi mở thêm chai mới vào hệ thống chiết.</p>
                    <form method="post" action="index.php" class="row g-2">
                        <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                        <input type="hidden" name="action" value="nhapthem">
                        <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                        <div class="col-4">
                            <input type="number" class="form-control" name="txtml" step="0.1" min="0.1" placeholder="Dung tích ml" required>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control" name="txtghichu" placeholder="Ghi chú (nhà cung cấp...)">
                        </div>
                        <div class="col-3">
                            <button class="btn btn-primary w-100">Nhập ml</button>
                        </div>
                    </form>
                </div>

                <div class="col-md-6">
                    <h6 class="fw-bold mb-2 text-dark"><i class="align-middle me-1" data-feather="sliders"></i> Kiểm Kê Thực Tế</h6>
                    <p class="small text-muted mb-3">Đặt lại số ml thực tế sau khi kiểm tra dung tích (do hao hụt bay hơi...).</p>
                    <form method="post" action="index.php" class="row g-2" onsubmit="return confirm('Đặt lại số ml còn lại theo số bạn nhập? Thao tác sẽ được ghi vào nhật ký kiểm toán.');">
                        <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                        <input type="hidden" name="action" value="dieuchinh">
                        <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                        <div class="col-4">
                            <input type="number" class="form-control" name="txtmlmoi" step="0.1" min="0" max="<?php echo (float)$c["dungtichchai"]; ?>" placeholder="Số ml thực" required>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control" name="txtghichu" list="dsLydoCanKhoDetail" placeholder="Lý do cân lại (bắt buộc)" required>
                            <datalist id="dsLydoCanKhoDetail">
                                <option value="Hao hụt do chiết rót định kỳ"></option>
                                <option value="Bay hơi tự nhiên theo thời gian"></option>
                                <option value="Chai bị nứt vỡ / hư hại vỏ chai"></option>
                                <option value="Kiểm kê kho định kỳ cuối tháng"></option>
                                <option value="Khách dùng thử tại showroom"></option>
                            </datalist>
                        </div>
                        <div class="col-3">
                            <button class="btn btn-outline-dark w-100">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if ($idmausua > 0): ?>
        <form id="fsuamau" method="post" action="index.php">
            <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
            <input type="hidden" name="action" value="xulysuamau">
            <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
            <input type="hidden" name="idmau" value="<?php echo $idmausua; ?>">
        </form>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-1" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="disc"></i> Cấu Hình Quy Cách Bán Ra</h5>
                <span class="text-muted small">Tự động tính theo Giá gốc chai & Vỏ chai chiết (2ml, 5ml, 10ml, 20ml & Full-size)</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <form method="post" action="index.php" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                    <input type="hidden" name="action" value="tudongtinhgia">
                    <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                    <button class="btn btn-sm btn-outline-dark" title="Tính lại giá chiết theo Phương án 2">
                        <i class="align-middle me-1" data-feather="refresh-cw"></i> Đồng bộ giá tự động
                    </button>
                </form>
                <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark);">
                    <?php echo count($mauchiet); ?> quy cách
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 140px;">Dung tích chiết</th>
                            <th style="width: 180px;">Giá bán niêm yết</th>
                            <th style="width: 180px;">Khả năng đáp ứng</th>
                            <th style="width: 140px;">Trạng thái</th>
                            <th class="text-end" style="width: 160px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($mauchiet) == 0): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Chưa có mẫu chiết nào cho chai này. Hãy thêm ở form phía dưới.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($mauchiet as $m): ?>
                        <?php if ($m["id"] == $idmausua): ?>
                            <tr class="table-warning">
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input form="fsuamau" type="number" class="form-control" name="txtdungtich" step="0.1" min="0.1" required value="<?php echo ml($m["dungtich"]); ?>">
                                        <span class="input-group-text">ml</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input form="fsuamau" type="number" class="form-control" name="txtgiaban" step="1000" min="0" required value="<?php echo (int)$m["giaban"]; ?>">
                                        <span class="input-group-text">đ</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo (int)$m["soluongco"]; ?> mẫu</span></td>
                                <td>
                                    <select form="fsuamau" class="form-select form-select-sm" name="opttrangthai">
                                        <option value="1" <?php echo $m["trangthai"] == 1 ? "selected" : ""; ?>>Đang bán</option>
                                        <option value="0" <?php echo $m["trangthai"] == 0 ? "selected" : ""; ?>>Ẩn</option>
                                    </select>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button form="fsuamau" class="btn btn-sm btn-primary">
                                        <i class="align-middle me-1" data-feather="check"></i> Lưu
                                    </button>
                                    <a href="index.php?action=chitiet&id=<?php echo $c["id"]; ?>" class="btn btn-sm btn-outline-secondary">Hủy</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td>
                                    <?php if ((float)$m["dungtich"] == (float)$c["dungtichchai"]): ?>
                                        <span class="badge bg-dark" style="color: #fff; font-size: 0.82rem; padding: 0.35rem 0.65rem;">
                                            Nguyên chai <?php echo ml($m["dungtich"]); ?> ml
                                        </span>
                                    <?php else: ?>
                                        <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); border: 1px solid rgba(197, 168, 128, 0.35); font-size: 0.82rem; padding: 0.35rem 0.65rem;">
                                            Chiết <?php echo ml($m["dungtich"]); ?> ml
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fw-bold" style="color: var(--luxury-gold-dark); font-size: 0.95rem;">
                                        <?php echo number_format((float)$m["giaban"]); ?>đ
                                    </span>
                                </td>
                                <td>
                                    <?php if ((int)$m["soluongco"] == 0): ?>
                                        <span class="badge bg-danger">Hết dung dịch</span>
                                    <?php else: ?>
                                        <span class="text-dark fw-semibold"><?php echo (int)$m["soluongco"]; ?></span>
                                        <span class="text-muted small">lọ có thể chiết</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo $m["trangthai"] == 1
                                        ? '<span class="badge" style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0">Đang bán</span>'
                                        : '<span class="badge bg-light text-muted border">Đang ẩn</span>'; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="index.php?action=suamau&id=<?php echo $c["id"]; ?>&idmau=<?php echo $m["id"]; ?>" class="btn btn-sm btn-outline-dark" title="Sửa">
                                        <i class="align-middle" data-feather="edit-2"></i>
                                    </a>

                                    <form method="post" action="index.php" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                                        <input type="hidden" name="action" value="doitrangthaimau">
                                        <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                                        <input type="hidden" name="idmau" value="<?php echo $m["id"]; ?>">
                                        <input type="hidden" name="trangthai" value="<?php echo $m["trangthai"] == 1 ? 0 : 1; ?>">
                                        <button class="btn btn-sm btn-outline-secondary" title="<?php echo $m["trangthai"] == 1 ? "Bấm để ẩn" : "Bấm để hiện"; ?>">
                                            <i class="align-middle" data-feather="<?php echo $m["trangthai"] == 1 ? 'eye-off' : 'eye'; ?>"></i>
                                        </button>
                                    </form>

                                    <form method="post" action="index.php" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa mẫu chiết này?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                                        <input type="hidden" name="action" value="xoamau">
                                        <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                                        <input type="hidden" name="idmau" value="<?php echo $m["id"]; ?>">
                                        <button class="btn btn-sm btn-outline-danger" title="Xóa">
                                            <i class="align-middle" data-feather="trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-top p-3">
            <form method="post" action="index.php" class="row g-2 align-items-end">
                <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                <input type="hidden" name="action" value="themmau">
                <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-uppercase tracking-wider mb-1">Dung tích (ml)</label>
                    <input type="number" class="form-control" name="txtdungtich" step="0.1" min="0.1" max="<?php echo h($c["dungtichchai"]); ?>" placeholder="2, 5, 10..." required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-uppercase tracking-wider mb-1">Giá bán lẻ (đ)</label>
                    <input type="number" class="form-control" name="txtgiaban" step="1000" min="0" placeholder="150000, 250000..." required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100 py-2">
                        <i class="align-middle me-1" data-feather="plus"></i> Thêm mẫu chiết
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="clock"></i> Nhật Ký Biến Động Kho (20 lần gần nhất)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Thời gian</th>
                            <th>Nghiệp vụ</th>
                            <th class="text-center">Biến động (ml)</th>
                            <th class="text-center">Tồn sau (ml)</th>
                            <th>Liên kết</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($nhatky) == 0): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Chưa có lịch sử biến động kho nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($nhatky as $k): ?>
                        <tr>
                            <td class="text-muted small"><?php echo date("d/m/Y H:i", strtotime($k["ngay"])); ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo h($nhanloaikho[$k["loai"]] ?? ""); ?></span></td>
                            <td class="text-center fw-bold <?php echo (float)$k["thaydoi"] < 0 ? "text-danger" : "text-success"; ?>">
                                <?php echo ((float)$k["thaydoi"] > 0 ? "+" : "") . ml($k["thaydoi"]); ?> ml
                            </td>
                            <td class="text-center fw-semibold text-dark"><?php echo ml($k["conlaisau"]); ?> ml</td>
                            <td><?php echo $k["donhang_id"] ? "<span class='badge bg-light text-dark border'>Đơn #" . (int)$k["donhang_id"] . "</span>" : "—"; ?></td>
                            <td class="small text-muted"><?php echo h($k["ghichu"] ?: "—"); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
