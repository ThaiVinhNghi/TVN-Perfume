<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Nhóm Hương</strong></h1>
            <span class="text-muted small">Phân loại các họ hương độc bản (Citrus, Woody, Floral, Oriental, Gourmand...)</span>
        </div>
        <div>
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.8rem; padding: 0.4rem 0.85rem; border-radius: 20px;">
                Tổng cộng: <?php echo count($nhomhuong); ?> nhóm hương
            </span>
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

    <!-- Thêm nhóm hương mới -->
    <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-body p-4">
            <form method="post" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="action" value="xulythem">
                <div class="col-md-9 col-lg-10">
                    <label class="form-label small fw-semibold text-uppercase tracking-wider">Thêm nhóm hương mới</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="align-middle" data-feather="layers"></i></span>
                        <input type="text" class="form-control border-start-0" name="txttennhomhuong" maxlength="50" required
                               placeholder="Ví dụ: Woody Aromatic, Floral Aldehyde, Amber Spicy..." value="<?php echo h($tenthem); ?>">
                    </div>
                </div>
                <div class="col-md-3 col-lg-2">
                    <button class="btn btn-primary w-100 py-2">
                        <i class="align-middle me-1" data-feather="plus"></i> Thêm mới
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Form ẩn để dòng đang sửa gắn vào -->
    <?php if ($idsua > 0): ?>
        <form id="fsua" method="post" action="index.php">
            <input type="hidden" name="action" value="xulysua">
            <input type="hidden" name="id" value="<?php echo $idsua; ?>">
        </form>
    <?php endif; ?>

    <!-- Bảng danh sách -->
    <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-black) !important;">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="list"></i> Danh Sách Nhóm Hương</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">STT</th>
                            <th>Tên nhóm hương</th>
                            <th style="width: 140px;" class="text-center">Số chai gốc</th>
                            <th style="width: 160px;" class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($nhomhuong) == 0): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Chưa có nhóm hương nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($nhomhuong as $i => $d): ?>
                        <?php if ($d["id"] == $idsua): ?>
                            <tr class="table-warning">
                                <td><span class="badge bg-warning text-dark"><?php echo $i + 1; ?></span></td>
                                <td>
                                    <input form="fsua" type="text" class="form-control form-control-sm" name="txttennhomhuong" maxlength="50" required
                                           value="<?php echo h($tensua ?? $d["tennhomhuong"]); ?>">
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary"><?php echo (int)$d["sochai"]; ?></span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button form="fsua" class="btn btn-sm btn-primary">
                                        <i class="align-middle me-1" data-feather="check"></i> Lưu
                                    </button>
                                    <a href="index.php" class="btn btn-sm btn-outline-secondary">Hủy</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td class="text-muted small"><?php echo $i + 1; ?></td>
                                <td>
                                    <span class="fw-semibold text-dark"><?php echo h($d["tennhomhuong"]); ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ((int)$d["sochai"] > 0): ?>
                                        <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark);">
                                            <?php echo (int)$d["sochai"]; ?> chai
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">0 chai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="index.php?action=sua&id=<?php echo $d["id"]; ?>" class="btn btn-sm btn-outline-dark" title="Sửa tên">
                                        <i class="align-middle" data-feather="edit-2"></i>
                                    </a>
                                    <?php if ((int)$d["sochai"] > 0): ?>
                                        <button class="btn btn-sm btn-light border text-muted" disabled
                                                title="Nhóm hương đang có chai gốc, không thể xóa">
                                            <i class="align-middle" data-feather="lock"></i>
                                        </button>
                                    <?php else: ?>
                                        <form method="post" action="index.php" class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa nhóm hương này?');">
                                            <input type="hidden" name="action" value="xoa">
                                            <input type="hidden" name="id" value="<?php echo $d["id"]; ?>">
                                            <button class="btn btn-sm btn-outline-danger" title="Xóa">
                                                <i class="align-middle" data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-light py-2 px-3 small text-muted">
            <i class="align-middle me-1" data-feather="info"></i>
            <em>Quy tắc bảo toàn dữ liệu: Nhóm hương đang được gán cho các chai gốc sẽ bị khóa nút xóa để tránh thất lạc danh mục sản phẩm.</em>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
