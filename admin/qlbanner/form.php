<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong><?= ((int)($banner['id'] ?? 0) > 0) ? 'Chỉnh Sửa Banner' : 'Thêm Mới Banner' ?></strong></h1>
            <span class="text-muted small">Cấu hình hình ảnh, tiêu đề và liên kết điều hướng trên website TVN Perfume</span>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <?php if ($loi !== ""): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <?= h($loi) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="max-width: 800px; margin: 0 auto;">
        <div class="card-body p-4">
            <form method="POST" action="index.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?= ((int)($banner['id'] ?? 0) > 0) ? 'xulysua' : 'xulythem' ?>">
                <input type="hidden" name="id" value="<?= (int)($banner['id'] ?? 0) ?>">
                <input type="hidden" name="hinhanh_cu" value="<?= h($banner['hinhanh'] ?? '') ?>">

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Tiêu đề Banner <span class="text-danger">*</span></label>
                        <input type="text" name="tieude" class="form-control" placeholder="VD: Nghệ Thuật Nước Hoa Niche Cao Cấp" value="<?= h($banner['tieude'] ?? '') ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Phụ đề / Thông điệp ngắn</label>
                        <input type="text" name="phude" class="form-control" placeholder="VD: Chiết rót vô trùng chuẩn phòng thí nghiệm 2ml - 5ml - 10ml" value="<?= h($banner['phude'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vị trí hiển thị</label>
                        <select name="vitri" class="form-select">
                            <option value="slider_chinh" <?= (($banner['vitri'] ?? '') === 'slider_chinh') ? 'selected' : '' ?>>Slider chính trang chủ</option>
                            <option value="banner_quangcao" <?= (($banner['vitri'] ?? '') === 'banner_quangcao') ? 'selected' : '' ?>>Banner sự kiện / Giữa trang</option>
                            <option value="banner_bosuutap" <?= (($banner['vitri'] ?? '') === 'banner_bosuutap') ? 'selected' : '' ?>>Poster bộ sưu tập Niche</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Thứ tự ưu tiên hiển thị</label>
                        <input type="number" name="thutuhienthi" class="form-control" value="<?= (int)($banner['thutuhienthi'] ?? 0) ?>">
                        <div class="form-text">Số nhỏ hơn sẽ hiển thị trước.</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Đường dẫn khi nhấp vào banner</label>
                        <input type="text" name="lienket" class="form-control" placeholder="VD: index.php?action=group hoặc liên kết chi tiết sản phẩm" value="<?= h($banner['lienket'] ?? '') ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Tải lên tệp hình ảnh</label>
                        <input type="file" name="file_hinhanh" id="file_hinhanh" class="form-control" accept="image/*">
                        <div class="form-text">Định dạng hỗ trợ: JPG, PNG, WEBP. Tỉ lệ khuyến nghị cho slider: 1920x800 hoặc 16:9.</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Hoặc đường dẫn ảnh sẵn có</label>
                        <input type="text" name="hinhanh_url" class="form-control" placeholder="VD: carousel/h1.jpg hoặc link ảnh trực tiếp" value="<?= h($banner['hinhanh'] ?? '') ?>">
                    </div>

                    <?php if (!empty($banner['hinhanh'])): 
                        $imgCur = strpos($banner['hinhanh'], 'http') === 0 ? $banner['hinhanh'] : '../../images/' . $banner['hinhanh'];
                    ?>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted">Hình ảnh hiện tại:</label>
                            <div class="rounded border p-2 bg-light text-center" style="max-height: 220px; overflow: hidden;">
                                <img src="<?= h($imgCur) ?>" alt="Banner Preview" style="max-height: 200px; max-width: 100%; object-fit: contain;">
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="col-12 mt-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="trangthai" id="trangthai" value="1" <?= ((int)($banner['trangthai'] ?? 1) === 1) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold" for="trangthai">Kích hoạt hiển thị banner</label>
                        </div>
                    </div>

                    <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-outline-secondary px-4">Hủy</a>
                        <button type="submit" class="btn text-white px-4" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
                            <i class="align-middle me-1" data-feather="save"></i> Lưu thông tin banner
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>

