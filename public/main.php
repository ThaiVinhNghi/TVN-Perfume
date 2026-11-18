<?php include("inc/top.php"); ?>
<?php include("inc/carousel.php"); ?>

<div class="luxury-search-section">
    <div class="container px-4 px-lg-5">
        <form method="get" action="index.php" class="row g-2 justify-content-center">
            <input type="hidden" name="action" value="group">
            <div class="col-lg-7 col-md-8">
                <div class="luxury-search-wrapper">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted rounded-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control luxury-search-input border-start-0 live-search-input" name="tukhoa" placeholder="Tìm theo tên nước hoa, thương hiệu hoặc nốt hương..." autocomplete="off">
                    </div>
                    <div class="luxury-search-dropdown shadow" style="display: none;"></div>
                </div>
            </div>
            <div class="col-lg-2 col-md-3">
                <button type="submit" class="btn btn-luxury-search w-100">Tìm kiếm</button>
            </div>
        </form>
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3 small text-muted">
            <span class="text-uppercase" style="font-size:0.72rem;letter-spacing:0.1em;font-weight:600">Gợi ý tìm kiếm:</span>
            <a href="index.php?action=group&tukhoa=Aventus" class="text-decoration-none text-dark bg-white px-2 py-1 border small">Aventus</a>
            <a href="index.php?action=group&tukhoa=Santal" class="text-decoration-none text-dark bg-white px-2 py-1 border small">Santal 33</a>
            <a href="index.php?action=group&tukhoa=Rouge" class="text-decoration-none text-dark bg-white px-2 py-1 border small">Baccarat Rouge 540</a>
            <a href="index.php?action=group&tukhoa=Vanille" class="text-decoration-none text-dark bg-white px-2 py-1 border small">Tobacco Vanille</a>
            <a href="index.php?action=group&tukhoa=Fleur" class="text-decoration-none text-dark bg-white px-2 py-1 border small">Fleur Narcotique</a>
        </div>
    </div>
</div>

<?php if (!empty($thuonghieu)): ?>
<div class="luxury-brands-strip">
    <div class="container px-4 px-lg-5">
        <div class="luxury-brands-title">Maison de Parfum · Thương hiệu danh tiếng</div>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <?php foreach ($thuonghieu as $hang): ?>
                <a href="index.php?action=group&loai=thuonghieu&id=<?php echo (int)$hang["id"]; ?>" class="luxury-brand-chip">
                    <?php echo htmlspecialchars($hang["tenthuonghieu"], ENT_QUOTES, "UTF-8"); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<section id="the-decant-lab" class="py-5" style="background-color: #ffffff;">
    <div class="container px-4 px-lg-5">
        <div class="luxury-section-title-wrap">
            <span class="luxury-section-sub">The Decant Philosophy</span>
            <h2 class="luxury-section-title">Nghệ Thuật Trải Nghiệm Mẫu Chiết</h2>
            <div class="luxury-section-divider"></div>
            <p class="luxury-section-desc">Mẫu chiết (decant) giúp bạn tự do thử nghiệm đa dạng những kiệt tác mùi hương xa xỉ từ các nhà hương hàng đầu thế giới với chi phí hợp lý và độ tươi mới trọn vẹn.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="luxury-decant-box">
                    <div class="luxury-decant-icon"><i class="bi bi-droplet-half"></i></div>
                    <div class="luxury-decant-vol">2ml Discovery</div>
                    <span class="luxury-decant-badge">~30 - 35 Lần xịt</span>
                    <p class="luxury-decant-text">Lựa chọn lý tưởng để thử mùi trên da, kiểm tra độ bám tỏa và mang theo bên người trong túi xách hoặc túi áo nhỏ gọn.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="luxury-decant-box">
                    <div class="luxury-decant-icon"><i class="bi bi-droplet"></i></div>
                    <div class="luxury-decant-vol">5ml Exploration</div>
                    <span class="luxury-decant-badge">~75 - 80 Lần xịt</span>
                    <p class="luxury-decant-text">Đủ dùng liên tục trong 1 đến 2 tuần. Cảm nhận rõ nét từng tầng hương biến chuyển theo thời tiết và các dịp khác nhau.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="luxury-decant-box">
                    <div class="luxury-decant-icon"><i class="bi bi-gem"></i></div>
                    <div class="luxury-decant-vol">10ml Signature</div>
                    <span class="luxury-decant-badge">~150 - 160 Lần xịt</span>
                    <p class="luxury-decant-text">Dung tích hoàn hảo cho một chuyến du lịch dài ngày hoặc dùng hàng ngày suốt 1 tháng trước khi quyết định mua chai nguyên seal.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="luxury-decant-box">
                    <div class="luxury-decant-icon"><i class="bi bi-shield-check"></i></div>
                    <div class="luxury-decant-vol">Chuẩn Phòng Lab</div>
                    <span class="luxury-decant-badge">100% Vô trùng & Kín khí</span>
                    <p class="luxury-decant-text">Chiết trực tiếp bằng xi-lanh chuyên dụng từ chai gốc chính hãng. Vỏ chai thủy tinh dày dặn, vòi xịt phun sương mịn tơi mượt mà.</p>
                </div>
            </div>
        </div>

        <div class="mt-4 p-4 p-lg-5 rounded-1 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #121212 0%, #241e18 100%); border: 1px solid rgba(197, 168, 128, 0.45);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="text-uppercase d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.22em; color: var(--luxury-gold-light); font-weight: 600;">
                        Bespoke Gift Atelier · Tiết kiệm đến 18%
                    </span>
                    <h3 class="text-white mb-2" style="font-family: var(--font-serif); font-size: clamp(1.6rem, 2.8vw, 2.25rem); font-weight: 500;">
                        Tự Phối Hộp <em>Discovery Set</em> Cá Nhân Hóa
                    </h3>
                    <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.85); max-width: 600px; line-height: 1.65;">
                        Tự tay lựa chọn 3 hoặc 5 mùi hương Niche yêu thích (2ml / 5ml) vào hộp quà nhung đen cao cấp, miễn phí khắc tên mạ vàng trên nắp hộp &amp; thiệp lời nhắn xem trước trực tiếp.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="index.php?action=discoveryset" class="btn-luxury-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-gift"></i> Tự phối hộp ngay
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($dsFlashSale)): ?>
<section id="flash-sale" class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, #faf8f5 100%); border-top: 1px solid var(--luxury-border, #e6dfd5); border-bottom: 1px solid var(--luxury-border, #e6dfd5);">
    <div class="container px-4 px-lg-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom" style="border-color: rgba(197, 168, 128, 0.3) !important;">
            <div>
                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 small fw-bold text-uppercase mb-2" 
                      style="background: #1a1a1a; color: var(--luxury-gold, #c5a880); font-size: 0.72rem; letter-spacing: 0.15em;">
                    <i class="bi bi-lightning-charge-fill text-warning"></i>
                    <?= $isFlashSaleReal ? 'Flash Sale Giới Hạn' : 'Deal Dùng Thử Mẫu Chiết Giá Tốt' ?>
                </span>
                <h2 class="h3 fw-medium mb-0" style="font-family: var(--font-serif); color: var(--luxury-black);">
                    <?= $isFlashSaleReal ? 'Ưu Đãi Trải Nghiệm Độc Quyền' : 'Mẫu Chiết Giá Tốt Nhất Hôm Nay' ?>
                </h2>
            </div>
            <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                <span class="text-muted small">Kết thúc sau:</span>
                <div class="d-flex align-items-center gap-1 font-monospace fw-bold" style="color: var(--luxury-black);">
                    <span class="px-2 py-1 rounded bg-dark text-white" style="font-size: 0.85rem;">08</span>:
                    <span class="px-2 py-1 rounded bg-dark text-white" style="font-size: 0.85rem;">45</span>:
                    <span class="px-2 py-1 rounded bg-dark text-white" style="font-size: 0.85rem;">12</span>
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
            <?php foreach ($dsFlashSale as $fs): ?>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm luxury-card position-relative" style="background: #ffffff; border-radius: 4px; overflow: hidden; border: 1px solid var(--luxury-border, #e6dfd5) !important;">
                        <span class="position-absolute top-0 start-0 badge m-2" style="background: var(--luxury-gold-dark, #a37a4c); color: #fff; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.05em; z-index: 2;">
                            <?= ml($fs['dungtich']) ?>ml Decant
                        </span>
                        <div class="luxury-card-img-wrap" style="aspect-ratio: 1/1; overflow: hidden; background: #fafafa; display: flex; align-items: center; justify-content: center;">
                            <?php if (!empty($fs['hinhanh'])): ?>
                                <img src="../<?= htmlspecialchars($fs['hinhanh'], ENT_QUOTES, 'UTF-8') ?>" 
                                     alt="<?= htmlspecialchars($fs['tenchai'], ENT_QUOTES, 'UTF-8') ?>"
                                     class="img-fluid w-100 h-100" style="object-fit: contain; padding: 15px; transition: transform 0.4s ease;"
                                     onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                            <?php else: ?>
                                <i class="bi bi-droplet fs-1 text-muted"></i>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-3 text-center d-flex flex-column justify-content-between">
                            <div>
                                <div class="text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.12em; font-weight: 600;">
                                    <?= htmlspecialchars($fs['tenthuonghieu'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <h6 class="card-title fw-bold mt-1 mb-2" style="font-family: var(--font-serif); font-size: 0.95rem; line-height: 1.3; color: var(--luxury-black);">
                                    <?= htmlspecialchars($fs['tenchai'], ENT_QUOTES, 'UTF-8') ?>
                                </h6>
                                <div class="small text-muted mb-2">
                                    Kho còn: <span class="fw-semibold text-dark"><?= ml($fs['dungtichconlai']) ?>ml</span>
                                </div>
                            </div>
                            <div>
                                <div class="fw-bold fs-5 mb-2" style="color: var(--luxury-gold-dark, #a37a4c); font-family: var(--font-serif);">
                                    <?= number_format((float)$fs['giaban'], 0, ',', '.') ?>đ
                                </div>
                                <a href="index.php?action=detail&id=<?= (int)$fs['chaigoc_id'] ?>" 
                                   class="btn btn-sm w-100 fw-semibold" 
                                   style="background: #1a1a1a; color: #ffffff; border-radius: 0; font-size: 0.8rem; letter-spacing: 0.05em;">
                                    Chiết ngay <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>


        <div class="mt-4 p-4 p-lg-5 rounded-1 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #121212 0%, #241e18 100%); border: 1px solid rgba(197, 168, 128, 0.45);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="text-uppercase d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.22em; color: var(--luxury-gold-light); font-weight: 600;">
                        Bespoke Gift Atelier · Tiết kiệm đến 18%
                    </span>
                    <h3 class="text-white mb-2" style="font-family: var(--font-serif); font-size: clamp(1.6rem, 2.8vw, 2.25rem); font-weight: 500;">
                        Tự Phối Hộp <em>Discovery Set</em> Cá Nhân Hóa
                    </h3>
                    <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.85); max-width: 600px; line-height: 1.65;">
                        Tự tay lựa chọn 3 hoặc 5 mùi hương Niche yêu thích (2ml / 5ml) vào hộp quà nhung đen cao cấp, miễn phí khắc tên mạ vàng trên nắp hộp &amp; thiệp lời nhắn xem trước trực tiếp.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="index.php?action=discoveryset" class="btn-luxury-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-gift"></i> Tự phối hộp ngay
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section id="bo-suu-tap" class="py-5" style="background-color: #faf8f5;">
    <div class="container px-4 px-lg-5">
        
        <?php if (!empty($loi)): ?>
            <div class="alert alert-danger rounded-0 mb-4"><?php echo h($loi); ?></div>
        <?php endif; ?>

        <div class="luxury-section-title-wrap">
            <span class="luxury-section-sub">Curated Selection</span>
            <h2 class="luxury-section-title">Bộ Sưu Tập Nước Hoa Nổi Bật</h2>
            <div class="luxury-section-divider"></div>
            <p class="luxury-section-desc">Những chai nước hoa niche và designer tuyển chọn kỹ lưỡng, sẵn sàng cho bạn khám phá từng nốt hương tinh tế.</p>
        </div>

        <ul class="nav luxury-nav-tabs">
            <li class="nav-item">
                <button class="nav-link active" data-luxury-tab="tab-moinhat">Mới về</button>
            </li>
            <?php if (!empty($banchay)): ?>
            <li class="nav-item">
                <button class="nav-link" data-luxury-tab="tab-banchay">Bán chạy nhất</button>
            </li>
            <?php endif; ?>
            <?php if (!empty($noibat)): ?>
            <li class="nav-item">
                <button class="nav-link" data-luxury-tab="tab-noibat">Được yêu thích</button>
            </li>
            <?php endif; ?>
        </ul>

        <div id="tab-moinhat" data-luxury-pane>
            <?php if (empty($moinhat)): ?>
                <p class="text-muted text-center py-5">Chưa có sản phẩm nào trong bộ sưu tập.</p>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                    <?php foreach ($moinhat as $c): include("inc/card.php"); endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($banchay)): ?>
        <div id="tab-banchay" class="d-none" data-luxury-pane>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                <?php foreach ($banchay as $c): include("inc/card.php"); endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($noibat)): ?>
        <div id="tab-noibat" class="d-none" data-luxury-pane>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                <?php foreach ($noibat as $c): include("inc/card.php"); endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="text-center mt-5">
            <a href="index.php?action=group" class="btn-luxury-primary">Xem tất cả bộ sưu tập <i class="bi bi-arrow-right ms-2"></i></a>
        </div>


        <div class="mt-4 p-4 p-lg-5 rounded-1 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #121212 0%, #241e18 100%); border: 1px solid rgba(197, 168, 128, 0.45);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="text-uppercase d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.22em; color: var(--luxury-gold-light); font-weight: 600;">
                        Bespoke Gift Atelier · Tiết kiệm đến 18%
                    </span>
                    <h3 class="text-white mb-2" style="font-family: var(--font-serif); font-size: clamp(1.6rem, 2.8vw, 2.25rem); font-weight: 500;">
                        Tự Phối Hộp <em>Discovery Set</em> Cá Nhân Hóa
                    </h3>
                    <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.85); max-width: 600px; line-height: 1.65;">
                        Tự tay lựa chọn 3 hoặc 5 mùi hương Niche yêu thích (2ml / 5ml) vào hộp quà nhung đen cao cấp, miễn phí khắc tên mạ vàng trên nắp hộp &amp; thiệp lời nhắn xem trước trực tiếp.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="index.php?action=discoveryset" class="btn-luxury-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-gift"></i> Tự phối hộp ngay
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($nhomhuong)): ?>
<section id="nhom-huong" class="py-5" style="background-color: #ffffff;">
    <div class="container px-4 px-lg-5">
        <div class="luxury-section-title-wrap">
            <span class="luxury-section-sub">Olfactive Universe</span>
            <h2 class="luxury-section-title">Khám Phá Theo Nhóm Hương</h2>
            <div class="luxury-section-divider"></div>
            <p class="luxury-section-desc">Mỗi gia đình hương mang một câu chuyện và cảm xúc riêng biệt. Lựa chọn cung bậc mùi hương tôn vinh bản sắc của bạn.</p>
        </div>

        <div class="row g-4">
            <?php
            $bgImages = [
                0 => "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80",
                1 => "https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80",
                2 => "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80",
                3 => "https://images.unsplash.com/photo-1528722828814-77b9b83aafb2?auto=format&fit=crop&w=600&q=80",
            ];
            $descriptors = [
                "Hương Gỗ" => "Trầm ấm · Lịch lãm · Bản lĩnh",
                "Citrus" => "Tươi mát · Sảng khoái · Năng động",
                "Hương Hoa" => "Thanh lịch · Quyến rũ · Tinh khôi",
                "Phương Đông" => "Nồng nàn · Bí ẩn · Cuốn hút",
                "Hương Biển" => "Tự do · Phóng khoáng · Trong trẻo"
            ];
            $idx = 0;
            foreach (array_slice($nhomhuong, 0, 4) as $nhom):
                $bg = $bgImages[$idx % 4];
                $name = $nhom["tennhomhuong"];
                $desc = $descriptors[$name] ?? "Hương thơm nghệ thuật đặc trưng";
                $idx++;
            ?>
                <div class="col-md-6 col-lg-3">
                    <a href="index.php?action=group&loai=nhomhuong&id=<?php echo (int)$nhom["id"]; ?>" class="luxury-family-card">
                        <div class="luxury-family-bg" style="background-image: url('<?php echo $bg; ?>');"></div>
                        <div class="luxury-family-content">
                            <span class="luxury-family-desc"><?php echo h($desc); ?></span>
                            <div class="luxury-family-name"><?php echo h($name); ?></div>
                            <span class="small text-white text-uppercase" style="letter-spacing:0.1em;font-size:0.7rem">
                                Khám phá <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>


        <div class="mt-4 p-4 p-lg-5 rounded-1 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #121212 0%, #241e18 100%); border: 1px solid rgba(197, 168, 128, 0.45);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="text-uppercase d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.22em; color: var(--luxury-gold-light); font-weight: 600;">
                        Bespoke Gift Atelier · Tiết kiệm đến 18%
                    </span>
                    <h3 class="text-white mb-2" style="font-family: var(--font-serif); font-size: clamp(1.6rem, 2.8vw, 2.25rem); font-weight: 500;">
                        Tự Phối Hộp <em>Discovery Set</em> Cá Nhân Hóa
                    </h3>
                    <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.85); max-width: 600px; line-height: 1.65;">
                        Tự tay lựa chọn 3 hoặc 5 mùi hương Niche yêu thích (2ml / 5ml) vào hộp quà nhung đen cao cấp, miễn phí khắc tên mạ vàng trên nắp hộp &amp; thiệp lời nhắn xem trước trực tiếp.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="index.php?action=discoveryset" class="btn-luxury-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-gift"></i> Tự phối hộp ngay
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="luxury-pillars">
    <div class="container px-4 px-lg-5">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="luxury-pillar-item">
                    <div class="luxury-pillar-icon"><i class="bi bi-award"></i></div>
                    <div class="luxury-pillar-title">100% Chính Hãng</div>
                    <p class="luxury-pillar-text">Cam kết xuất xứ rõ ràng từ các nhà phân phối chính ngạch tại Milan, Paris và Grasse. Đền bù gấp 10 lần nếu phát hiện hàng giả.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="luxury-pillar-item">
                    <div class="luxury-pillar-icon"><i class="bi bi-box-seam"></i></div>
                    <div class="luxury-pillar-title">Đóng Gói Chống Sốc 3 Lớp</div>
                    <p class="luxury-pillar-text">Hộp quà cao cấp cùng bọc khí dày dặn. Bảo hiểm rò rỉ và vỡ bể 100% trong quá trình vận chuyển toàn quốc.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="luxury-pillar-item">
                    <div class="luxury-pillar-icon"><i class="bi bi-truck"></i></div>
                    <div class="luxury-pillar-title">Giao Hàng Miễn Phí</div>
                    <p class="luxury-pillar-text">Miễn phí giao hàng toàn quốc cho tất cả các đơn hàng từ 500.000đ. Nhận hàng hỏa tốc trong 2-4 giờ tại nội thành.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="luxury-pillar-item">
                    <div class="luxury-pillar-icon"><i class="bi bi-chat-heart"></i></div>
                    <div class="luxury-pillar-title">Tư Vấn Mùi Hương 1-on-1</div>
                    <p class="luxury-pillar-text">Đội ngũ chuyên viên am hiểu từng nốt hương sẵn sàng hỗ trợ bạn tìm kiếm dấu ấn mùi hương phù hợp nhất với tính cách.</p>
                </div>
            </div>
        </div>


        <div class="mt-4 p-4 p-lg-5 rounded-1 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #121212 0%, #241e18 100%); border: 1px solid rgba(197, 168, 128, 0.45);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="text-uppercase d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.22em; color: var(--luxury-gold-light); font-weight: 600;">
                        Bespoke Gift Atelier · Tiết kiệm đến 18%
                    </span>
                    <h3 class="text-white mb-2" style="font-family: var(--font-serif); font-size: clamp(1.6rem, 2.8vw, 2.25rem); font-weight: 500;">
                        Tự Phối Hộp <em>Discovery Set</em> Cá Nhân Hóa
                    </h3>
                    <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.85); max-width: 600px; line-height: 1.65;">
                        Tự tay lựa chọn 3 hoặc 5 mùi hương Niche yêu thích (2ml / 5ml) vào hộp quà nhung đen cao cấp, miễn phí khắc tên mạ vàng trên nắp hộp &amp; thiệp lời nhắn xem trước trực tiếp.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="index.php?action=discoveryset" class="btn-luxury-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-gift"></i> Tự phối hộp ngay
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="luxury-newsletter">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <span class="luxury-section-sub">Olfactive Club</span>
                <h3 class="luxury-heading mb-3" style="font-size:2rem">Gia Nhập Câu Lạc Bộ Mùi Hương TVN Perfume</h3>
                <p class="text-muted small mb-4" style="line-height:1.6">
                    Đăng ký để nhận sớm thông tin về các đợt chiết chai hiếm, nốt hương độc bản và mã ưu đãi độc quyền 10% cho đơn hàng đầu tiên của bạn.
                </p>
                <form id="luxury-newsletter-form" class="row g-2 justify-content-center">
                    <div class="col-sm-8">
                        <input type="email" class="form-control luxury-search-input" placeholder="Nhập địa chỉ email của bạn..." required>
                    </div>
                    <div class="col-sm-4">
                        <button type="submit" class="btn btn-luxury-search w-100">Đăng ký nhận tin</button>
                    </div>
                </form>
                <div id="luxury-newsletter-feedback" class="alert alert-success mt-3 py-2 px-3 small rounded-0 d-none"></div>
            </div>
        </div>


        <div class="mt-4 p-4 p-lg-5 rounded-1 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #121212 0%, #241e18 100%); border: 1px solid rgba(197, 168, 128, 0.45);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="text-uppercase d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.22em; color: var(--luxury-gold-light); font-weight: 600;">
                        Bespoke Gift Atelier · Tiết kiệm đến 18%
                    </span>
                    <h3 class="text-white mb-2" style="font-family: var(--font-serif); font-size: clamp(1.6rem, 2.8vw, 2.25rem); font-weight: 500;">
                        Tự Phối Hộp <em>Discovery Set</em> Cá Nhân Hóa
                    </h3>
                    <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.85); max-width: 600px; line-height: 1.65;">
                        Tự tay lựa chọn 3 hoặc 5 mùi hương Niche yêu thích (2ml / 5ml) vào hộp quà nhung đen cao cấp, miễn phí khắc tên mạ vàng trên nắp hộp &amp; thiệp lời nhắn xem trước trực tiếp.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="index.php?action=discoveryset" class="btn-luxury-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-gift"></i> Tự phối hộp ngay
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("inc/bottom.php"); ?>
