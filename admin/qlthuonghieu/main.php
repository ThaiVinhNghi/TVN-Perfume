<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Thương Hiệu</strong></h1>
            <span class="text-muted small">Danh sách các nhà chế tác nước hoa niche & haute parfumerie</span>
        </div>
        <div>
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.8rem; padding: 0.4rem 0.85rem; border-radius: 20px;">
                Tổng cộng: <?php echo count($thuonghieu); ?> thương hiệu
            </span>
        </div>
    </div>

    <?php if ($thongbao): ?>
        <div class="alert alert-<?php echo htmlspecialchars($loaiThongBao, ENT_QUOTES, "UTF-8"); ?> alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="align-middle me-2" data-feather="<?php echo $loaiThongBao === 'success' ? 'check-circle' : 'alert-circle'; ?>"></i>
            <?php echo htmlspecialchars($thongbao, ENT_QUOTES, "UTF-8"); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Danh sách thương hiệu -->
        <div class="col-xl-7 col-lg-6">
            <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="grid"></i> Danh Sách Thương Hiệu</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">Logo</th>
                                    <th>Thương hiệu</th>
                                    <th>Quốc gia</th>
                                    <th class="text-end" style="width: 140px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($thuonghieu as $hang): ?>
                                <tr class="<?php echo ($edit && (int)$edit["id"] === (int)$hang["id"]) ? "table-warning" : ""; ?>">
                                    <td>
                                        <?php if (!empty($hang["hinhanh"])): ?>
                                            <img src="../../<?php echo htmlspecialchars($hang["hinhanh"], ENT_QUOTES, "UTF-8"); ?>"
                                                 class="rounded border bg-white p-1"
                                                 style="width: 48px; height: 48px; object-fit: contain;"
                                                 alt="<?php echo htmlspecialchars($hang["tenthuonghieu"], ENT_QUOTES, "UTF-8"); ?>">
                                        <?php else: ?>
                                            <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted" style="width: 48px; height: 48px; font-size: 0.75rem;">
                                                <i class="align-middle" data-feather="image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($hang["tenthuonghieu"], ENT_QUOTES, "UTF-8"); ?></div>
                                        <?php if (!empty($hang["mota"])): ?>
                                            <div class="text-muted small text-truncate" style="max-width: 240px;">
                                                <?php echo htmlspecialchars($hang["mota"], ENT_QUOTES, "UTF-8"); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($hang["quocgia"])): ?>
                                            <span class="badge bg-light text-dark border">
                                                <?php echo htmlspecialchars($hang["quocgia"], ENT_QUOTES, "UTF-8"); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a class="btn btn-sm btn-outline-dark" href="index.php?action=sua&id=<?php echo (int)$hang["id"]; ?>" title="Sửa">
                                                <i class="align-middle" data-feather="edit-2"></i>
                                            </a>
                                            <form method="post" action="index.php" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu này?')">
                                                <input type="hidden" name="action" value="xoa">
                                                <input type="hidden" name="id" value="<?php echo (int)$hang["id"]; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">
                                                <button class="btn btn-sm btn-outline-danger" type="submit" title="Xóa">
                                                    <i class="align-middle" data-feather="trash-2"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$thuonghieu): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Chưa có thương hiệu nào trong hệ thống.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Thêm / Sửa -->
        <div class="col-xl-5 col-lg-6">
            <div class="card shadow-sm border-0 sticky-top" style="top: 20px; border-top: 3px solid var(--luxury-black) !important;">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                        <i class="align-middle me-1" data-feather="<?php echo $edit ? 'edit' : 'plus-circle'; ?>"></i>
                        <?php echo $edit ? "Chỉnh Sửa Thương Hiệu" : "Thêm Thương Hiệu Mới"; ?>
                    </h5>
                    <?php if ($edit): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="index.php">
                            <i class="align-middle" data-feather="x"></i> Hủy sửa
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-4">
                    <form method="post" enctype="multipart/form-data" action="index.php">
                        <input type="hidden" name="action" value="luu">
                        <input type="hidden" name="id" value="<?php echo (int)($edit["id"] ?? 0); ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Tên thương hiệu <span class="text-danger">*</span></label>
                            <input class="form-control" name="txtten" required
                                   placeholder="Ví dụ: Maison Francis Kurkdjian, Le Labo..."
                                   value="<?php echo htmlspecialchars($edit["tenthuonghieu"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Quốc gia xuất xứ</label>
                            <input class="form-control" name="txtquocgia"
                                   placeholder="Ví dụ: Pháp, Ý, Anh..."
                                   value="<?php echo htmlspecialchars($edit["quocgia"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Mô tả / Lịch sử nhà hương</label>
                            <textarea class="form-control" name="txtmota" rows="3"
                                      placeholder="Giới thiệu phong cách nghệ thuật, triết lý mùi hương..."><?php echo htmlspecialchars($edit["mota"] ?? "", ENT_QUOTES, "UTF-8"); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Ảnh / Logo thương hiệu</label>
                            <?php if ($edit && !empty($edit["hinhanh"])): ?>
                                <div class="mb-2 d-flex align-items-center gap-2">
                                    <img src="../../<?php echo htmlspecialchars($edit["hinhanh"], ENT_QUOTES, "UTF-8"); ?>" class="rounded border p-1" style="height: 40px; object-fit: contain;">
                                    <span class="small text-muted">Ảnh hiện tại</span>
                                </div>
                            <?php endif; ?>
                            <input class="form-control" type="file" name="filehinhanh" accept=".jpg,.jpeg,.png,.gif,.webp">
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary px-4 py-2 flex-grow-1" type="submit">
                                <i class="align-middle me-1" data-feather="check"></i> <?php echo $edit ? "Lưu thay đổi" : "Thêm thương hiệu"; ?>
                            </button>
                            <?php if ($edit): ?>
                                <a class="btn btn-outline-secondary px-3 py-2" href="index.php">Hủy</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
