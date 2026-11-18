<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong><?= ((int)($km['id'] ?? 0) > 0) ? 'Chỉnh Sửa Mã Khuyến Mãi' : 'Tạo Mã Khuyến Mãi Mới' ?></strong></h1>
            <span class="text-muted small">Cấu hình thông số chiết khấu, hạn mức và thời gian áp dụng voucher TVN Perfume</span>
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

    <div class="card border-0 shadow-sm" style="max-width: 900px; margin: 0 auto;">
        <div class="card-body p-4">
            <form method="POST" action="index.php">
                <input type="hidden" name="action" value="<?= ((int)($km['id'] ?? 0) > 0) ? 'xulysua' : 'xulythem' ?>">
                <input type="hidden" name="id" value="<?= (int)($km['id'] ?? 0) ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mã Voucher <span class="text-danger">*</span></label>
                        <input type="text" name="makm" class="form-control" style="text-transform: uppercase; font-family: var(--font-sans); font-weight: bold; letter-spacing: 0.05em;" placeholder="VD: NICHE100K, TVNLUXURY..." value="<?= h($km['makm'] ?? '') ?>" required>
                        <div class="form-text">Mã viết liền không dấu, khách hàng sẽ nhập mã này khi thanh toán.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tên chương trình ưu đãi <span class="text-danger">*</span></label>
                        <input type="text" name="tenkm" class="form-control" placeholder="VD: Ưu đãi đặc quyền nước hoa Niche" value="<?= h($km['tenkm'] ?? '') ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Mô tả chi tiết điều kiện</label>
                        <textarea name="mota" class="form-control" rows="2" placeholder="Ghi chú điều kiện áp dụng, đối tượng khách hàng..."><?= h($km['mota'] ?? '') ?></textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hình thức giảm giá</label>
                        <select name="loai" id="loai_km" class="form-select">
                            <option value="phantram" <?= (($km['loai'] ?? '') === 'phantram') ? 'selected' : '' ?>>Theo phần trăm (%)</option>
                            <option value="sotien" <?= (($km['loai'] ?? '') === 'sotien') ? 'selected' : '' ?>>Số tiền cố định (VNĐ)</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Mức giảm <span class="text-danger">*</span></label>
                        <input type="number" step="any" name="giatri" class="form-control" placeholder="VD: 10 hoặc 50000" value="<?= h($km['giatri'] ?? 0) ?>" required>
                    </div>

                    <div class="col-md-4" id="box_giamtoida">
                        <label class="form-label fw-semibold">Giảm tối đa (VNĐ)</label>
                        <input type="number" step="any" name="giamtoida" class="form-control" placeholder="0 = Không giới hạn" value="<?= h($km['giamtoida'] ?? 0) ?>">
                        <div class="form-text">Chỉ áp dụng khi giảm theo phần trăm.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Đơn hàng tối thiểu (VNĐ)</label>
                        <input type="number" step="any" name="dontoithieu" class="form-control" placeholder="VD: 500000" value="<?= h($km['dontoithieu'] ?? 0) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tổng số lượng phát hành</label>
                        <input type="number" name="soluong" class="form-control" placeholder="VD: 100" value="<?= (int)($km['soluong'] ?? 100) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Thời gian bắt đầu</label>
                        <input type="datetime-local" name="ngaybatdau" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($km['ngaybatdau'] ?? 'now')) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Thời gian kết thúc</label>
                        <input type="datetime-local" name="ngayketthuc" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($km['ngayketthuc'] ?? '+30 days')) ?>" required>
                    </div>

                    <div class="col-12 mt-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="trangthai" id="trangthai" value="1" <?= ((int)($km['trangthai'] ?? 1) === 1) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold" for="trangthai">Kích hoạt chương trình ngay lập tức</label>
                        </div>
                    </div>

                    <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-outline-secondary px-4">Hủy</a>
                        <button type="submit" class="btn text-white px-4" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
                            <i class="align-middle me-1" data-feather="save"></i> Lưu thông tin mã
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const loaiSelect = document.getElementById("loai_km");
    const boxGiamToiDa = document.getElementById("box_giamtoida");
    function toggleGiamToiDa() {
        if (loaiSelect.value === "phantram") {
            boxGiamToiDa.style.opacity = "1";
            boxGiamToiDa.querySelector("input").disabled = false;
        } else {
            boxGiamToiDa.style.opacity = "0.5";
            boxGiamToiDa.querySelector("input").disabled = true;
        }
    }
    loaiSelect.addEventListener("change", toggleGiamToiDa);
    toggleGiamToiDa();
});
</script>

<?php include("../inc/bottom.php"); ?>

