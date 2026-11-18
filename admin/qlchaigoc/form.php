<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong><?php echo $chai ? "Chỉnh Sửa Chai Gốc" : "Thêm Chai Gốc Mới"; ?></strong></h1>
            <span class="text-muted small">Cập nhật thông số chai nước hoa & cấu hình dung tích</span>
        </div>
        <div>
            <a class="btn btn-outline-dark btn-sm" href="index.php">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <?php if ($thongbao): ?>
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="align-middle me-2" data-feather="alert-triangle"></i>
            <?php echo htmlspecialchars($thongbao, ENT_QUOTES, "UTF-8"); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="edit"></i> Thông Tin Chai Nước Hoa</h5>
        </div>
        <div class="card-body p-4">
            <form method="post" enctype="multipart/form-data" action="index.php">
                <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                <input type="hidden" name="action" value="<?php echo $chai ? "xulysua" : "xulythem"; ?>">
                <input type="hidden" name="txtid" value="<?php echo (int) ($chai["id"] ?? 0); ?>">
                <input type="hidden" name="txthinhcu" value="<?php echo htmlspecialchars($chai["hinhanh"] ?? "", ENT_QUOTES, "UTF-8"); ?>">

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Tên chai <span class="text-danger">*</span></label>
                        <input class="form-control" name="txttenchai" required value="<?php echo htmlspecialchars($chai["tenchai"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Trạng thái</label>
                        <select class="form-select" name="opttrangthai">
                            <option value="1" <?php echo (int) ($chai["trangthai"] ?? 1) === 1 ? "selected" : ""; ?>>Đang bán</option>
                            <option value="0" <?php echo isset($chai["trangthai"]) && (int) $chai["trangthai"] === 0 ? "selected" : ""; ?>>Ẩn</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Thương hiệu <span class="text-danger">*</span></label>
                        <select class="form-select" name="optthuonghieu" required>
                            <?php foreach ($thuonghieu as $hang): ?>
                                <option value="<?php echo (int) $hang["id"]; ?>" <?php echo (int) ($chai["thuonghieu_id"] ?? 0) === (int) $hang["id"] ? "selected" : ""; ?>>
                                    <?php echo htmlspecialchars($hang["tenthuonghieu"], ENT_QUOTES, "UTF-8"); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Nhóm hương</label>
                        <select class="form-select" name="optnhomhuong">
                            <option value="">Chưa phân loại</option>
                            <?php foreach ($nhomhuong as $nhom): ?>
                                <option value="<?php echo (int) $nhom["id"]; ?>" <?php echo (int) ($chai["nhomhuong_id"] ?? 0) === (int) $nhom["id"] ? "selected" : ""; ?>>
                                    <?php echo htmlspecialchars($nhom["tennhomhuong"], ENT_QUOTES, "UTF-8"); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Nồng độ</label>
                        <input class="form-control" name="txtnongdo" placeholder="EDP, Extrait..." value="<?php echo htmlspecialchars($chai["nongdo"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Đối tượng</label>
                        <select class="form-select" name="optgioitinh">
                            <?php foreach ([0 => "Nữ", 1 => "Nam", 2 => "Unisex"] as $value => $label): ?>
                                <option value="<?php echo $value; ?>" <?php echo (int) ($chai["gioitinh"] ?? 2) === $value ? "selected" : ""; ?>><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (!$chai): ?>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Dung tích chai (ml) <span class="text-danger">*</span></label>
                            <input class="form-control" type="number" step="0.1" min="0.1" name="txtdungtichchai" required placeholder="Ví dụ: 100">
                        </div>
                    <?php else: ?>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Dung tích đã nhập / Còn lại</label>
                            <input class="form-control bg-light" readonly value="<?php echo htmlspecialchars($chai["dungtichchai"], ENT_QUOTES, "UTF-8"); ?> / <?php echo htmlspecialchars($chai["dungtichconlai"], ENT_QUOTES, "UTF-8"); ?> ml">
                        </div>
                    <?php endif; ?>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Giá vốn chai (đ)</label>
                        <input class="form-control" type="number" min="0" name="txtgiavon" value="<?php echo htmlspecialchars($chai["giavon"] ?? "0", ENT_QUOTES, "UTF-8"); ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Hương đầu</label>
                        <input class="form-control" name="txthuongdau" value="<?php echo htmlspecialchars($chai["huongdau"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Hương giữa</label>
                        <input class="form-control" name="txthuonggiua" value="<?php echo htmlspecialchars($chai["huonggiua"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Hương cuối</label>
                        <input class="form-control" name="txthuongcuoi" value="<?php echo htmlspecialchars($chai["huongcuoi"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Mô tả nốt hương</label>
                        <textarea class="form-control" rows="3" name="txtmota"><?php echo htmlspecialchars($chai["mota"] ?? "", ENT_QUOTES, "UTF-8"); ?></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold text-uppercase tracking-wider">Ảnh chai nước hoa</label>
                        <input class="form-control" type="file" name="filehinhanh" accept=".jpg,.jpeg,.png,.gif,.webp">
                        <?php if (!empty($chai["hinhanh"])): ?>
                            <img class="mt-2 rounded border p-1" style="max-height: 80px;" src="../../<?php echo htmlspecialchars($chai["hinhanh"], ENT_QUOTES, "UTF-8"); ?>" alt="">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                    <a class="btn btn-outline-secondary px-4 py-2" href="index.php">Quay lại</a>
                    <button class="btn btn-primary px-4 py-2" type="submit">
                        <i class="align-middle me-1" data-feather="check"></i> Lưu thông tin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
