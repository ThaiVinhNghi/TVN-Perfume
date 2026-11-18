<?php include("inc/top.php"); ?>

<?php
$tao_link_trang = function($p) {
    $qs = $_GET;
    $qs["action"] = "group";
    $qs["trang"] = $p;
    return "index.php?" . http_build_query($qs);
};
?>

<div class="container py-4">
    <div class="mb-4 pb-2 border-bottom d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <span class="text-uppercase tracking-wider small fw-semibold" style="color: var(--luxury-gold-dark); font-size: 0.72rem; letter-spacing: 0.15em;">Bộ sưu tập · TVN Perfume</span>
            <h1 class="h2 fw-bold mb-0 mt-1" style="font-family: var(--font-serif); color: var(--luxury-black);"><?php echo h($tieude); ?></h1>
        </div>
        <div class="text-muted small">
            Hiển thị <strong><?php echo (int)$tongsodong; ?></strong> sản phẩm
            <?php if ($tongsotrang > 1): ?>
                · Trang <?php echo (int)$tranghientai; ?>/<?php echo (int)$tongsotrang; ?>
            <?php endif; ?>
        </div>
    </div>

    <form method="get" action="index.php" class="card shadow-sm p-3 p-md-4 mb-4 border" style="background: #faf8f5; border-color: var(--luxury-border) !important; border-radius: 4px;">
        <input type="hidden" name="action" value="group">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small text-muted text-uppercase tracking-wider mb-1" style="font-size: 0.7rem; font-weight: 600;">Từ khóa</label>
                <div class="luxury-search-wrapper">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control border-start-0 live-search-input" name="tukhoa" placeholder="Tìm tên nước hoa, nốt hương..." value="<?php echo h($tukhoa); ?>" autocomplete="off">
                    </div>
                    <div class="luxury-search-dropdown shadow" style="display: none;"></div>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted text-uppercase tracking-wider mb-1" style="font-size: 0.7rem; font-weight: 600;">Thương hiệu</label>
                <select class="form-select" name="thuonghieu">
                    <option value="0">Tất cả thương hiệu</option>
                    <?php foreach ($thuonghieu as $t): ?>
                        <option value="<?php echo $t["id"]; ?>" <?php echo $t["id"] == $th_id ? "selected" : ""; ?>>
                            <?php echo h($t["tenthuonghieu"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted text-uppercase tracking-wider mb-1" style="font-size: 0.7rem; font-weight: 600;">Nhóm hương</label>
                <select class="form-select" name="nhomhuong">
                    <option value="0">Mọi nhóm hương</option>
                    <?php foreach ($nhomhuong as $n): ?>
                        <option value="<?php echo $n["id"]; ?>" <?php echo $n["id"] == $nh_id ? "selected" : ""; ?>>
                            <?php echo h($n["tennhomhuong"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted text-uppercase tracking-wider mb-1" style="font-size: 0.7rem; font-weight: 600;">Giới tính</label>
                <select class="form-select" name="gioitinh">
                    <option value="">Mọi giới tính</option>
                    <?php foreach ($nhangioitinh as $ma => $ten): ?>
                        <option value="<?php echo $ma; ?>" <?php echo (string)$ma === (string)$gt ? "selected" : ""; ?>><?php echo $ten; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small text-muted text-uppercase tracking-wider mb-1" style="font-size: 0.7rem; font-weight: 600;">Khoảng giá</label>
                <select class="form-select" name="khoanggia">
                    <option value="">Mọi mức giá</option>
                    <option value="duoi300" <?php echo $khoanggia === "duoi300" ? "selected" : ""; ?>>Dưới 300.000đ</option>
                    <option value="300-700" <?php echo $khoanggia === "300-700" ? "selected" : ""; ?>>300.000đ - 700.000đ</option>
                    <option value="700-1000" <?php echo $khoanggia === "700-1000" ? "selected" : ""; ?>>700.000đ - 1.000.000đ</option>
                    <option value="tren1000" <?php echo $khoanggia === "tren1000" ? "selected" : ""; ?>>Trên 1.000.000đ</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted text-uppercase tracking-wider mb-1" style="font-size: 0.7rem; font-weight: 600;">Sắp xếp</label>
                <select class="form-select" name="sapxep">
                    <option value="">Mặc định (Tên A-Z)</option>
                    <option value="giatang" <?php echo $sapxep === "giatang" ? "selected" : ""; ?>>Giá tăng dần</option>
                    <option value="giagiam" <?php echo $sapxep === "giagiam" ? "selected" : ""; ?>>Giá giảm dần</option>
                    <option value="banchay" <?php echo $sapxep === "banchay" ? "selected" : ""; ?>>Bán chạy nhất</option>
                    <option value="moinhat" <?php echo $sapxep === "moinhat" ? "selected" : ""; ?>>Mới nhất</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-luxury-search flex-fill py-2 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-funnel"></i> <span>Lọc kết quả</span>
                </button>
                <a href="index.php?action=group" class="btn btn-outline-dark py-2 px-3">Xóa lọc</a>
            </div>
        </div>
    </form>

    <?php if (count($chaigoc) == 0): ?>
        <div class="alert border-0 rounded-0 p-4 text-center my-4" style="background: #fff8e6; color: #8a6d3b;">
            <i class="bi bi-exclamation-triangle fs-3 d-block mb-2"></i>
            Không tìm thấy nước hoa phù hợp. Hãy thử thay đổi bộ lọc hoặc từ khóa tìm kiếm.
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
            <?php foreach ($chaigoc as $c): include("inc/card.php"); endforeach; ?>
        </div>

        <?php if ($tongsotrang > 1): ?>
            <nav aria-label="Phân trang" class="my-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo $tranghientai <= 1 ? "disabled" : ""; ?>">
                        <a class="page-link" href="<?php echo $tao_link_trang($tranghientai - 1); ?>" aria-label="Trang trước">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $tongsotrang; $i++): ?>
                        <li class="page-item <?php echo $i == $tranghientai ? "active" : ""; ?>">
                            <a class="page-link" href="<?php echo $tao_link_trang($i); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $tranghientai >= $tongsotrang ? "disabled" : ""; ?>">
                        <a class="page-link" href="<?php echo $tao_link_trang($tranghientai + 1); ?>" aria-label="Trang sau">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>
