<?php include("inc/top.php"); ?>

<?php
$msg = $_SESSION["sothich_msg"] ?? "";
$err = $_SESSION["sothich_err"] ?? "";
unset($_SESSION["sothich_msg"], $_SESSION["sothich_err"]);

$u = $_SESSION["nguoidung"] ?? [];
$hoten = $u["hoten"] ?? "";

$mucDichVal = $currentST["muc_dich"] ?? "Mua xài hàng ngày";
$nhomHuongVal = $currentST["nhom_huong"] ?? "Woody";
$phongCachVal = $currentST["phong_cach"] ?? "Sang trọng";
$doToaVal = $currentST["do_toa_huong"] ?? "Tỏa vừa phải";
$nganSachVal = $currentST["ngan_sach"] ?? "Dưới 500.000đ";
$gioiTinhVal = $currentST["gioi_tinh_huong"] ?? "Unisex";

$dsMucDich = [
    "Mua xài hàng ngày" => "Mua xài hàng ngày (Signature Scent)",
    "Đi làm công sở" => "Đi làm công sở, gặp gỡ đối tác",
    "Tiệc tùng & Hẹn hò" => "Tiệc tùng đêm & Hẹn hò lãng mạn",
    "Làm quà tặng người thương / đối tác" => "Làm quà tặng người thương / đối tác",
    "Sưu tầm nghệ thuật Niche" => "Sưu tầm nghệ thuật Niche độc bản"
];

$dsNhomHuong = [
    "Woody" => ["Woody", "Gỗ trầm, tuyết tùng, đàn hương ấm áp"],
    "Floral" => ["Floral", "Hương hoa tươi, thanh khiết & nhẹ nhàng"],
    "Citrus" => ["Citrus", "Cam chanh tươi mát, sảng khoái năng động"],
    "Amber" => ["Amber", "Hổ phách, khói ngọt ấm sang trọng"],
    "Aromatic" => ["Aromatic", "Thảo mộc, oải hương, phong trần lịch lãm"],
    "Marine" => ["Marine", "Biển khơi mát lành, tự do khoáng đạt"],
    "Gourmand" => ["Gourmand", "Ngọt ngào vani, hạnh nhân, caramel"]
];

$dsPhongCach = [
    "Sang trọng" => "Sang trọng, Đẳng cấp & Quyền lực",
    "Quyến rũ" => "Quyến rũ, Sexy & Thu hút",
    "Thanh lịch" => "Tinh tế, Thanh lịch & Tối giản",
    "Năng động & Trẻ trung" => "Năng động, Tươi trẻ & Thể thao",
    "Bí ẩn & Khác biệt" => "Độc đáo, Bí ẩn & Khác biệt"
];

$dsDoToa = [
    "Tỏa xa & Lưu hương lâu" => "Tỏa xa nổi bật (> 2m) & Lưu hương bền lâu (> 8h)",
    "Tỏa vừa phải" => "Tỏa vừa phải (1 cánh tay) & Lưu hương 6-8h",
    "Dịu nhẹ sát da" => "Dịu nhẹ sát da (Skin scent), thoang thoảng gần gũi"
];

$dsNganSach = [
    "Dưới 500.000đ" => "Dưới 500.000đ (Chiết trải nghiệm 5ml - 10ml)",
    "500.000đ - 1.500.000đ" => "500.000đ - 1.500.000đ (Chiết cao cấp 20ml)",
    "1.500.000đ - 3.500.000đ" => "1.500.000đ - 3.500.000đ (Fullbox Niche / Designer)",
    "Trên 3.500.000đ" => "Trên 3.500.000đ (Fullbox Niche xa xỉ độc bản)"
];

$dsGioiTinh = [
    "Unisex" => "Unisex (Phi giới tính, hiện đại & thời thượng)",
    "Nữ tính" => "Feminine (Dịu dàng, ngọt ngào & nữ tính)",
    "Nam tính" => "Masculine (Lịch lãm, mạnh mẽ & phong độ)"
];
?>

<div class="container py-4 mb-5">
    <div class="d-flex flex-wrap gap-2 mb-4 border-bottom pb-3 align-items-center justify-content-between">
        <div class="d-flex gap-2">
            <a href="index.php?action=profile" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-person-badge me-1"></i> Hồ sơ của tôi
            </a>
            <a href="index.php?action=lichsudon" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-clock-history me-1"></i> Đơn hàng của tôi
            </a>
            <a href="index.php?action=sothich" class="btn btn-luxury-search rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-stars me-1"></i> Gu hương &amp; Sở thích
            </a>
            <a href="index.php?action=danhgiasanpham" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-chat-heart me-1"></i> Đánh giá sản phẩm
            </a>
            <a href="index.php?action=doihang" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-arrow-repeat me-1"></i> Đổi hàng
            </a>
            <a href="index.php?action=trahang" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-arrow-return-left me-1"></i> Trả hàng
            </a>
        </div>
        <span class="text-muted small">Xin chào, <strong><?php echo h($hoten); ?></strong></span>
    </div>

    <?php if ($msg !== ""): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert" style="background:#ecfdf5;color:#065f46;border-color:#a7f3d0;">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div><?php echo h($msg); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($err !== ""): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div><?php echo h($err); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-3 mb-4" style="border: 1px solid var(--luxury-border, #e6dfd5) !important;">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1 class="h5 fw-bold mb-0 text-dark d-flex align-items-center gap-2" style="font-family: var(--font-serif);">
                    <i class="bi bi-stars" style="color: var(--luxury-gold-dark, #a37a4c);"></i>
                    Bản Sắc Mùi Hương &amp; Gu Sở Thích Cá Nhân
                </h1>
                <span class="text-muted small">Thông tin này được TVN Perfume dùng để cá nhân hóa gợi ý các nốt hương hoàn hảo cho bạn</span>
            </div>
            <div>
                <?php if (!empty($currentST)): ?>
                    <span class="badge px-3 py-2" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 0.78rem;">
                        <i class="bi bi-check2-circle me-1"></i> Đã lưu sở thích (Cập nhật: <?php echo date("d/m/Y H:i", strtotime($currentST["ngaycapnhat"] ?? $currentST["ngaytao"])); ?>)
                    </span>
                <?php else: ?>
                    <span class="badge px-3 py-2 bg-warning text-dark border" style="font-size: 0.78rem;">
                        <i class="bi bi-exclamation-circle me-1"></i> Chưa thiết lập sở thích
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-body p-4">
            <form action="index.php?action=sothich" method="post">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase" style="letter-spacing: 0.05em; color: var(--luxury-black);">
                            <span class="text-warning me-1">01.</span> Mục đích mua sắm chính
                        </label>
                        <select name="muc_dich" class="form-select form-select-sm py-2">
                            <?php foreach ($dsMucDich as $val => $label): ?>
                                <option value="<?php echo h($val); ?>" <?php echo ($mucDichVal === $val || strpos($mucDichVal, $val) !== false) ? "selected" : ""; ?>>
                                    <?php echo h($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase" style="letter-spacing: 0.05em; color: var(--luxury-black);">
                            <span class="text-warning me-1">02.</span> Nhóm hương yêu thích nhất
                        </label>
                        <select name="nhom_huong" class="form-select form-select-sm py-2">
                            <?php foreach ($dsNhomHuong as $val => $info): ?>
                                <option value="<?php echo h($val); ?>" <?php echo ($nhomHuongVal === $val || strpos($nhomHuongVal, $val) !== false) ? "selected" : ""; ?>>
                                    <?php echo h($info[0]); ?> &bull; <?php echo h($info[1]); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase" style="letter-spacing: 0.05em; color: var(--luxury-black);">
                            <span class="text-warning me-1">03.</span> Phong cách cá nhân
                        </label>
                        <select name="phong_cach" class="form-select form-select-sm py-2">
                            <?php foreach ($dsPhongCach as $val => $label): ?>
                                <option value="<?php echo h($val); ?>" <?php echo ($phongCachVal === $val || strpos($phongCachVal, $val) !== false) ? "selected" : ""; ?>>
                                    <?php echo h($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase" style="letter-spacing: 0.05em; color: var(--luxury-black);">
                            <span class="text-warning me-1">04.</span> Độ lưu &amp; Tỏa hương mong muốn
                        </label>
                        <select name="do_toa_huong" class="form-select form-select-sm py-2">
                            <?php foreach ($dsDoToa as $val => $label): ?>
                                <option value="<?php echo h($val); ?>" <?php echo ($doToaVal === $val || strpos($doToaVal, $val) !== false) ? "selected" : ""; ?>>
                                    <?php echo h($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase" style="letter-spacing: 0.05em; color: var(--luxury-black);">
                            <span class="text-warning me-1">05.</span> Mức ngân sách dự kiến
                        </label>
                        <select name="ngan_sach" class="form-select form-select-sm py-2">
                            <?php foreach ($dsNganSach as $val => $label): ?>
                                <option value="<?php echo h($val); ?>" <?php echo ($nganSachVal === $val || strpos($nganSachVal, $val) !== false) ? "selected" : ""; ?>>
                                    <?php echo h($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase" style="letter-spacing: 0.05em; color: var(--luxury-black);">
                            <span class="text-warning me-1">06.</span> Định hướng tone giới tính
                        </label>
                        <select name="gioi_tinh_huong" class="form-select form-select-sm py-2">
                            <?php foreach ($dsGioiTinh as $val => $label): ?>
                                <option value="<?php echo h($val); ?>" <?php echo ($gioiTinhVal === $val || strpos($gioiTinhVal, $val) !== false) ? "selected" : ""; ?>>
                                    <?php echo h($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 text-end pt-3 border-top">
                        <button type="submit" class="btn text-white px-4 py-2 fw-semibold" style="background: var(--luxury-black, #121212); border: 1px solid var(--luxury-gold-dark, #a37a4c);">
                            <i class="bi bi-save2 me-1"></i> Lưu &amp; Cập nhật gu hương
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($dsGoiY)): ?>
        <div class="card border-0 shadow-sm rounded-3" style="border: 1px solid var(--luxury-border, #e6dfd5) !important;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0 text-dark d-flex align-items-center gap-2" style="font-family: var(--font-serif);">
                    <i class="bi bi-magic" style="color: var(--luxury-gold-dark, #a37a4c);"></i>
                    Gợi Ý Nước Hoa Phù Hợp Với Gu Hương Của Bạn
                </h2>
                <a href="index.php?action=group" class="small text-decoration-none fw-semibold" style="color: var(--luxury-gold-dark, #a37a4c);">
                    Xem tất cả bộ sưu tập <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <?php foreach ($dsGoiY as $sp): ?>
                        <div class="col-6 col-md-3">
                            <div class="card h-100 border text-center p-3 rounded" style="background: #faf8f5;">
                                <a href="index.php?action=detail&id=<?php echo (int)$sp["id"]; ?>" class="d-block mb-2 text-decoration-none">
                                    <?php if (!empty($sp["hinhanh"])): ?>
                                        <img src="../<?php echo h($sp["hinhanh"]); ?>" alt="<?php echo h($sp["tenchai"]); ?>" style="height: 120px; object-fit: contain; width: 100%;">
                                    <?php else: ?>
                                        <div style="height: 120px; display: flex; align-items: center; justify-content: center; color: #999;">
                                            <i class="bi bi-droplet fs-1"></i>
                                        </div>
                                    <?php endif; ?>
                                </a>
                                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 0.05em;">
                                    <?php echo h($sp["tenthuonghieu"]); ?>
                                </div>
                                <h3 class="fw-bold mb-1 text-truncate" style="font-size: 0.88rem;">
                                    <a href="index.php?action=detail&id=<?php echo (int)$sp["id"]; ?>" class="text-dark text-decoration-none">
                                        <?php echo h($sp["tenchai"]); ?>
                                    </a>
                                </h3>
                                <div class="badge bg-light text-muted border mb-2 align-self-center" style="font-size: 0.72rem;">
                                    <?php echo h($sp["tennhomhuong"]); ?>
                                </div>
                                <div class="fw-bold mt-auto" style="color: var(--luxury-gold-dark, #a37a4c); font-size: 0.88rem;">
                                    Từ <?php echo number_format((float)($sp["giamin"] ?: $sp["giavon"]), 0, ",", "."); ?>đ
                                </div>
                                <a href="index.php?action=detail&id=<?php echo (int)$sp["id"]; ?>" class="btn btn-sm btn-outline-dark mt-2 py-1" style="font-size: 0.78rem;">
                                    Xem chi tiết
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>

