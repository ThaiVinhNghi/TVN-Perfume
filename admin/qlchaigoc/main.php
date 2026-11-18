<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Chai Gốc</strong></h1>
            <span class="text-muted small">Quản lý kho nước hoa full-size chính hãng & thiết lập các định dạng mẫu chiết</span>
        </div>
        <div>
            <a href="index.php?action=them" class="btn btn-primary px-3 py-2">
                <i class="align-middle me-1" data-feather="plus"></i> Thêm chai mới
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

    <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="package"></i> Danh Mục Chai Gốc</h5>
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark);">
                <?php echo count($chaigoc); ?> sản phẩm
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">STT</th>
                            <th style="width: 75px;">Ảnh</th>
                            <th>Tên chai & Thương hiệu</th>
                            <th>Nhóm hương</th>
                            <th style="width: 220px;">Dung tích còn lại</th>
                            <th style="width: 110px;">Trạng thái</th>
                            <th class="text-end" style="width: 220px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($chaigoc) == 0): ?>
                        <tr><td colspan="7" class="text-center text-muted py-5">Chưa có chai nước hoa nào trong kho.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($chaigoc as $i => $c): ?>
                        <?php
                        $tongMl = (float)$c["dungtichchai"];
                        $conMl = (float)$c["dungtichconlai"];
                        $pt = $tongMl > 0 ? round(($conMl / $tongMl) * 100) : 0;
                        $minMl = (float)($c["dungtichnhonhat"] ?? 0);
                        $isHet = $c["dungtichnhonhat"] !== null && $conMl < $minMl;
                        ?>
                        <tr>
                            <td class="text-muted small"><?php echo $i + 1; ?></td>
                            <td>
                                <?php if ($c["hinhanh"]): ?>
                                    <img src="../../<?php echo h($c["hinhanh"]); ?>"
                                         class="rounded border bg-white p-1"
                                         style="width: 55px; height: 55px; object-fit: contain;" alt="">
                                <?php else: ?>
                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted" style="width: 55px; height: 55px;">
                                        <i class="align-middle" data-feather="image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 0.95rem;">
                                    <a href="index.php?action=chitiet&id=<?php echo $c["id"]; ?>" class="text-dark text-decoration-none hover-gold">
                                        <?php echo h($c["tenchai"]); ?>
                                    </a>
                                </div>
                                <div class="small">
                                    <span class="text-uppercase tracking-wider fw-semibold" style="color: var(--luxury-gold-dark);">
                                        <?php echo h($c["tenthuonghieu"]); ?>
                                    </span>
                                    <?php if ($c["nongdo"]): ?>
                                        <span class="text-muted"> · <?php echo h($c["nongdo"]); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?php echo h($c["tennhomhuong"]); ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-semibold <?php echo $isHet ? 'text-danger' : 'text-dark'; ?>">
                                        <?php echo ml($conMl); ?> / <?php echo ml($tongMl); ?> ml
                                    </span>
                                    <span class="text-muted"><?php echo $pt; ?>%</span>
                                </div>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar <?php echo $isHet ? 'bg-danger' : ($pt < 25 ? 'bg-warning' : 'bg-dark'); ?>"
                                         style="width: <?php echo min(100, $pt); ?>%; <?php if(!$isHet && $pt >= 25) echo 'background: var(--luxury-black);'; ?>"></div>
                                </div>
                                <?php if ($c["dungtichnhonhat"] === null): ?>
                                    <span class="badge bg-light text-secondary border mt-1" style="font-size: 0.65rem;">Chưa cấu hình mẫu</span>
                                <?php elseif ($isHet): ?>
                                    <span class="badge bg-danger text-white mt-1" style="font-size: 0.65rem;">Hết hàng chiết</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($c["trangthai"] == 1): ?>
                                    <span class="badge" style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;">
                                        Đang bán
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">
                                        Đang ẩn
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Cân chỉnh kho ml"
                                        onclick="moModalCanKho(<?php echo $c['id']; ?>, '<?php echo h(addslashes($c['tenchai'])); ?>', <?php echo (float)$conMl; ?>, <?php echo (float)$tongMl; ?>)">
                                    <i class="align-middle" data-feather="sliders"></i>
                                </button>
                                <a href="index.php?action=chitiet&id=<?php echo $c["id"]; ?>" class="btn btn-sm btn-outline-dark" title="Xem chi tiết & Mẫu chiết">
                                    <i class="align-middle" data-feather="eye"></i>
                                </a>
                                <a href="index.php?action=sua&id=<?php echo $c["id"]; ?>" class="btn btn-sm btn-outline-dark" title="Sửa thông tin">
                                    <i class="align-middle" data-feather="edit-2"></i>
                                </a>

                                <form method="post" action="index.php" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                                    <input type="hidden" name="action" value="doitrangthai">
                                    <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                                    <input type="hidden" name="trangthai" value="<?php echo $c["trangthai"] == 1 ? 0 : 1; ?>">
                                    <button class="btn btn-sm btn-outline-secondary" title="<?php echo $c["trangthai"] == 1 ? "Bấm để ẩn" : "Bấm để hiện"; ?>">
                                        <i class="align-middle" data-feather="<?php echo $c["trangthai"] == 1 ? 'eye-off' : 'eye'; ?>"></i>
                                    </button>
                                </form>

                                <form method="post" action="index.php" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa chai này? Dữ liệu không thể hoàn tác.');">
                                    <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                                    <input type="hidden" name="action" value="xoa">
                                    <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                                    <button class="btn btn-sm btn-outline-danger" title="Xóa">
                                        <i class="align-middle" data-feather="trash-2"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCanKho" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="index.php" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
            <input type="hidden" name="action" value="dieuchinh">
            <input type="hidden" name="return_main" value="1">
            <input type="hidden" name="id" id="can_id" value="">
            <div class="modal-header bg-light py-3">
                <h5 class="modal-title fw-bold" style="color: var(--luxury-black);">
                    <i class="align-middle text-warning me-1" data-feather="sliders"></i> Cân Chỉnh Kho ML Thực Tế
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted text-uppercase tracking-wider fw-bold">Chai nước hoa</label>
                    <div class="fw-bold fs-6 text-dark" id="can_tenchai">...</div>
                    <div class="small text-muted mt-1">
                        Hiện tại trong hệ thống: <strong class="text-primary" id="can_conlai">0</strong> ml / <span id="can_tongml">0</span> ml
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Số ml thực tế sau khi cân <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" class="form-control" name="txtmlmoi" id="can_mlmoi" step="0.1" min="0" required placeholder="Nhập số ml thực tế">
                        <span class="input-group-text">ml</span>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold text-dark">Lý do điều chỉnh kiểm toán <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="txtghichu" id="can_ghichu" required 
                           list="dsLydoCanKho" placeholder="Chọn hoặc nhập lý do chi tiết...">
                    <datalist id="dsLydoCanKho">
                        <option value="Hao hụt do chiết rót định kỳ"></option>
                        <option value="Bay hơi tự nhiên theo thời gian"></option>
                        <option value="Chai bị nứt vỡ / hư hại vỏ chai"></option>
                        <option value="Kiểm kê kho định kỳ cuối tháng"></option>
                        <option value="Khách dùng thử tại showroom"></option>
                        <option value="Điều chỉnh sai lệch số liệu nhập ban đầu"></option>
                    </datalist>
                    <div class="form-text small text-muted">Lý do này sẽ được ghi vết bắt buộc vào Nhật ký kiểm toán hệ thống.</div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                <button type="submit" class="btn btn-sm btn-dark px-3" style="background: var(--luxury-black);">Lưu & Ghi Nhật Ký</button>
            </div>
        </form>
    </div>
</div>

<script>
function moModalCanKho(id, ten, conlai, tong) {
    document.getElementById('can_id').value = id;
    document.getElementById('can_tenchai').textContent = ten;
    document.getElementById('can_conlai').textContent = conlai;
    document.getElementById('can_tongml').textContent = tong;
    document.getElementById('can_mlmoi').value = conlai;
    document.getElementById('can_mlmoi').max = tong;
    document.getElementById('can_ghichu').value = '';
    new bootstrap.Modal(document.getElementById('modalCanKho')).show();
}
</script>

<?php include("../inc/bottom.php"); ?>
