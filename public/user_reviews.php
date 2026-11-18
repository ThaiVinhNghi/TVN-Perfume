<?php include("inc/top.php"); ?>

<?php
$msg = $_SESSION["dg_msg"] ?? "";
$err = $_SESSION["dg_err"] ?? "";
unset($_SESSION["dg_msg"], $_SESSION["dg_err"]);

$u = $_SESSION["nguoidung"] ?? [];
$hoten = $u["hoten"] ?? "Khách hàng";

$chuaDanhGia = $dsDanhGiaInfo["chua_danhgia"] ?? [];
$daDanhGia = $dsDanhGiaInfo["da_danhgia"] ?? [];
$tongChua = count($chuaDanhGia);
$tongDa = count($daDanhGia);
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
            <a href="index.php?action=sothich" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-stars me-1"></i> Gu hương &amp; Sở thích
            </a>
            <a href="index.php?action=danhgiasanpham" class="btn btn-luxury-search rounded-pill px-3 py-2 fw-semibold">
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

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1" style="font-family: var(--font-serif); color: var(--luxury-black);">
                <i class="bi bi-chat-heart me-2" style="color: var(--luxury-gold-dark);"></i> Đánh giá sản phẩm đã mua
            </h1>
            <p class="text-muted small mb-0">Chia sẻ cảm nhận mùi hương thực tế để cộng đồng yêu hương tham khảo và nhận đặc quyền TVN VIP.</p>
        </div>
        <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
            <span class="badge px-3 py-2" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-gold-dark); border: 1px solid var(--luxury-border);">
                <i class="bi bi-shield-check me-1"></i> Bộ lọc kiểm duyệt văn minh tự động
            </span>
        </div>
    </div>

    <?php if ($msg !== ""): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div><?php echo h($msg); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($err !== ""): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-exclamation-octagon-fill fs-5"></i>
            <div><?php echo h($err); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <ul class="nav nav-pills mb-4 gap-2" id="reviewTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-4 py-2 fw-semibold" id="tab-chua-btn" data-bs-toggle="pill" data-bs-target="#tab-chua" type="button" role="tab" style="color: var(--luxury-black);">
                <i class="bi bi-hourglass-split me-1"></i> Chưa đánh giá 
                <span class="badge bg-warning text-dark rounded-pill ms-1"><?php echo $tongChua; ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="tab-da-btn" data-bs-toggle="pill" data-bs-target="#tab-da" type="button" role="tab" style="color: var(--luxury-black);">
                <i class="bi bi-check2-all me-1"></i> Đã đánh giá 
                <span class="badge bg-secondary rounded-pill ms-1"><?php echo $tongDa; ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="reviewTabsContent">
        <div class="tab-pane fade show active" id="tab-chua" role="tabpanel">
            <?php if (empty($chuaDanhGia)): ?>
                <div class="card border-0 shadow-sm rounded-3 text-center p-5" style="background: #faf8f5; border: 1px solid var(--luxury-border) !important;">
                    <div class="mb-3">
                        <i class="bi bi-patch-check-fill fs-1" style="color: var(--luxury-gold-dark);"></i>
                    </div>
                    <h5 class="fw-bold text-dark" style="font-family: var(--font-serif);">Tuyệt vời! Bạn đã đánh giá toàn bộ sản phẩm</h5>
                    <p class="text-muted small mx-auto mb-4" style="max-width: 500px;">
                        Cảm ơn bạn đã đồng hành cùng TVN Perfume. Những đóng góp trải nghiệm của bạn giúp cộng đồng yêu hương tìm được mùi hương chân ái.
                    </p>
                    <div>
                        <a href="index.php?action=group" class="btn btn-luxury-search rounded-pill px-4 py-2 fw-semibold">
                            <i class="bi bi-compass me-1"></i> Khám phá thêm nước hoa mới
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($chuaDanhGia as $item): ?>
                        <?php
                        $hinhAnh = !empty($item["hinhanh"]) ? "../" . ltrim($item["hinhanh"], "/") : "../images/products/perfume-default.jpg";
                        ?>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden" style="background: #ffffff; border: 1px solid var(--luxury-border) !important;">
                                <div class="card-body p-4">
                                    <div class="row g-4">
                                        <div class="col-lg-4 col-md-5 border-end-md pb-3 pb-md-0">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?php echo h($hinhAnh); ?>" alt="<?php echo h($item["tenchai"]); ?>" class="rounded border p-1" style="width: 85px; height: 85px; object-fit: cover; background: #faf8f5;">
                                                <div>
                                                    <span class="d-block text-uppercase fw-bold small" style="color: var(--luxury-gold-dark); letter-spacing: 0.5px; font-size: 0.75rem;">
                                                        <?php echo h($item["tenthuonghieu"]); ?>
                                                    </span>
                                                    <h5 class="fw-bold mb-1 text-dark" style="font-family: var(--font-serif); font-size: 1.15rem;">
                                                        <?php echo h($item["tenchai"]); ?>
                                                    </h5>
                                                    <div class="badge bg-light text-muted border mb-2"><?php echo h($item["nongdo"] ?: "Eau de Parfum"); ?></div>
                                                    <div class="text-muted small">
                                                        <i class="bi bi-bag-check me-1 text-success"></i> Đã mua <?php echo (int)$item["so_lan_mua"]; ?> lần
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3 p-3 rounded small" style="background: #faf8f5; border: 1px dashed rgba(197,168,128,0.4);">
                                                <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle me-1" style="color: var(--luxury-gold-dark);"></i> Tiêu chuẩn đánh giá:</div>
                                                <ul class="ps-3 mb-0 text-muted" style="font-size: 0.8rem; line-height: 1.6;">
                                                  <li>Nêu rõ độ bám tỏa và các nốt hương nổi bật.</li>
                                                  <li>Ngôn từ văn minh, không công kích hay chửi bới.</li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-lg-8 col-md-7 ps-lg-4">
                                            <form method="post" action="index.php?action=danhgiasanpham" class="review-form" id="form_review_<?php echo (int)$item['id']; ?>">
                                                <input type="hidden" name="action_danhgia" value="1">
                                                <input type="hidden" name="chaigoc_id" value="<?php echo (int)$item['id']; ?>">
                                                <input type="hidden" name="sosao" id="input_star_<?php echo (int)$item['id']; ?>" value="5">

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small text-dark d-block">1. Đánh giá tổng thể chất lượng hương thơm:</label>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="star-rating d-inline-flex gap-1 fs-4" data-target="input_star_<?php echo (int)$item['id']; ?>" data-label="label_star_<?php echo (int)$item['id']; ?>">
                                                            <i class="bi bi-star-fill text-warning star-btn" data-val="1" style="cursor: pointer;"></i>
                                                            <i class="bi bi-star-fill text-warning star-btn" data-val="2" style="cursor: pointer;"></i>
                                                            <i class="bi bi-star-fill text-warning star-btn" data-val="3" style="cursor: pointer;"></i>
                                                            <i class="bi bi-star-fill text-warning star-btn" data-val="4" style="cursor: pointer;"></i>
                                                            <i class="bi bi-star-fill text-warning star-btn" data-val="5" style="cursor: pointer;"></i>
                                                        </div>
                                                        <span id="label_star_<?php echo (int)$item['id']; ?>" class="badge bg-warning-subtle text-dark border px-2 py-1 small fw-semibold">
                                                            5 sao - Xuất sắc kiệt tác
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small text-dark">2. Độ bám tỏa &amp; Lưu hương thực tế:</label>
                                                    <select name="do_bamtoa" class="form-select form-select-sm" style="max-width: 420px; border-color: var(--luxury-border);">
                                                        <option value="Tỏa xa (> 2m) & Lưu hương > 8h">Tỏa xa (> 2m) &amp; Lưu hương > 8h (Cực phẩm tỏa hương)</option>
                                                        <option value="Tỏa vừa (1 cánh tay) & Lưu hương 6-8h" selected>Tỏa vừa (1 cánh tay) &amp; Lưu hương 6-8h (Chuẩn chỉ thanh lịch)</option>
                                                        <option value="Dịu nhẹ sát da (Skin scent 3-5h)">Dịu nhẹ sát da (Skin scent 3-5h, quyến rũ riêng tư)</option>
                                                        <option value="Thoang thoảng nhẹ nhàng (< 3h)">Thoang thoảng nhẹ nhàng (&lt; 3h, mùi hương tươi mát)</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small text-dark d-flex justify-content-between">
                                                        <span>3. Chia sẻ chi tiết trải nghiệm &amp; Cảm nhận mùi hương:</span>
                                                        <span class="text-muted small char-counter">0 ký tự</span>
                                                    </label>
                                                    <textarea name="noidung" class="form-control review-input" rows="3" placeholder="Chia sẻ cảm nhận về các tầng hương, độ nịnh mũi, dịp dùng thích hợp... (Hệ thống có AI lọc từ ngữ kích động, xúc phạm)" required style="border-color: var(--luxury-border); font-size: 0.9rem;"></textarea>
                                                    
                                                    <div class="filter-alert-box alert alert-danger py-2 px-3 small mt-2 d-none" role="alert">
                                                        <i class="bi bi-shield-slash-fill me-1"></i>
                                                        <span class="filter-alert-msg">Phát hiện từ ngữ không phù hợp hoặc công kích. Vui lòng sử dụng ngôn từ văn minh.</span>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-luxury-search px-4 py-2 fw-semibold rounded-pill submit-btn">
                                                        <i class="bi bi-send me-1"></i> Gửi đánh giá ngay
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="tab-pane fade" id="tab-da" role="tabpanel">
            <?php if (empty($daDanhGia)): ?>
                <div class="card border-0 shadow-sm rounded-3 text-center p-5" style="background: #faf8f5; border: 1px solid var(--luxury-border) !important;">
                    <div class="mb-3">
                        <i class="bi bi-chat-square-quote fs-1 text-muted"></i>
                    </div>
                    <h5 class="fw-bold text-dark" style="font-family: var(--font-serif);">Chưa có đánh giá nào</h5>
                    <p class="text-muted small mx-auto mb-4" style="max-width: 500px;">
                        Sau khi trải nghiệm các mùi hương đã mua, hãy để lại cảm nhận ở mục "Chưa đánh giá" để lưu giữ hành trình hương thơm của bạn.
                    </p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($daDanhGia as $item): ?>
                        <?php
                        $hinhAnh = !empty($item["hinhanh"]) ? "../" . ltrim($item["hinhanh"], "/") : "../images/products/perfume-default.jpg";
                        $soSao = max(1, min(5, (int)$item["sosao"]));
                        ?>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden" style="background: #ffffff; border: 1px solid var(--luxury-border) !important;">
                                <div class="card-body p-4">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?php echo h($hinhAnh); ?>" alt="<?php echo h($item["tenchai"]); ?>" class="rounded border p-1" style="width: 70px; height: 70px; object-fit: cover; background: #faf8f5;">
                                            <div>
                                                <span class="d-block text-uppercase fw-bold small" style="color: var(--luxury-gold-dark); letter-spacing: 0.5px; font-size: 0.72rem;">
                                                    <?php echo h($item["tenthuonghieu"]); ?>
                                                </span>
                                                <h5 class="fw-bold mb-1 text-dark" style="font-family: var(--font-serif); font-size: 1.15rem;">
                                                    <?php echo h($item["tenchai"]); ?>
                                                </h5>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle small py-1 px-2">
                                                        <i class="bi bi-patch-check-fill me-1"></i> Đã mua hàng
                                                    </span>
                                                    <span class="text-muted small" style="font-size: 0.8rem;">
                                                        <i class="bi bi-calendar3 me-1"></i> <?php echo date("d/m/Y H:i", strtotime($item["ngay_danhgia"])); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="text-end">
                                            <div class="mb-1">
                                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                                    <?php if ($s <= $soSao): ?>
                                                        <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-star text-muted fs-5"></i>
                                                    <?php endif; ?>
                                                <?php endfor; ?>
                                            </div>
                                            <?php if (!empty($item["do_bamtoa"])): ?>
                                                <span class="badge bg-light text-dark border small">
                                                    <i class="bi bi-clock-history me-1" style="color: var(--luxury-gold-dark);"></i> <?php echo h($item["do_bamtoa"]); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="p-3 rounded mb-3" style="background: #faf8f5; border-left: 3px solid var(--luxury-gold); font-size: 0.95rem; line-height: 1.6; color: #333333;">
                                        <?php echo nl2br(h($item["noidung"])); ?>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 small fw-semibold">
                                            <i class="bi bi-lock-fill me-1"></i> Đã hoàn tất đánh giá (1 lần duy nhất)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const starLabels = {
        1: "1 sao - Rất tệ / Không hài lòng",
        2: "2 sao - Chưa ưng ý",
        3: "3 sao - Tạm ổn / Bình thường",
        4: "4 sao - Rất tốt & Đáng tiền",
        5: "5 sao - Xuất sắc kiệt tác"
    };

    document.querySelectorAll(".star-rating").forEach(function (ratingGroup) {
        const targetInputId = ratingGroup.getAttribute("data-target");
        const targetLabelId = ratingGroup.getAttribute("data-label");
        const targetInput = document.getElementById(targetInputId);
        const targetLabel = document.getElementById(targetLabelId);
        const stars = ratingGroup.querySelectorAll(".star-btn");

        function updateStars(val) {
            stars.forEach(function (s) {
                const sVal = parseInt(s.getAttribute("data-val"));
                if (sVal <= val) {
                    s.classList.remove("bi-star", "text-muted");
                    s.classList.add("bi-star-fill", "text-warning");
                } else {
                    s.classList.remove("bi-star-fill", "text-warning");
                    s.classList.add("bi-star", "text-muted");
                }
            });
            if (targetInput) targetInput.value = val;
            if (targetLabel && starLabels[val]) {
                targetLabel.textContent = starLabels[val];
            }
        }

        stars.forEach(function (star) {
            star.addEventListener("click", function () {
                const val = parseInt(this.getAttribute("data-val"));
                updateStars(val);
            });
            star.addEventListener("mouseenter", function () {
                const val = parseInt(this.getAttribute("data-val"));
                stars.forEach(function (s) {
                    const sVal = parseInt(s.getAttribute("data-val"));
                    if (sVal <= val) {
                        s.classList.remove("bi-star", "text-muted");
                        s.classList.add("bi-star-fill", "text-warning");
                    } else {
                        s.classList.remove("bi-star-fill", "text-warning");
                        s.classList.add("bi-star", "text-muted");
                    }
                });
            });
        });

        ratingGroup.addEventListener("mouseleave", function () {
            const currentVal = targetInput ? parseInt(targetInput.value) : 5;
            updateStars(currentVal);
        });
    });

    const badWords = [
        "như cức", "nhu cuc", "như cứt", "nhu cut", "đống cức", "đống cứt", "ăn cức", "ăn cứt", "mùi cức", "mùi cứt",
        "cức", "cứt", "shit", "như hạch", "như cc", "như cl", "như lồn", "như lon", "như buồi", "như buoi", "như cẹc", "như rác", "như chó",
        "quần què", "quan que", "như qq",
        "lừa đảo", "lua dao", "lừa gạt", "lua gat", "lừa tiền", "lua tien", "lừa bịp", "gian thương", "gian thuong",
        "hàng dỏm", "hang dom", "hàng đểu", "hang deu", "hàng fake", "hang fake", "hàng nhái", "hang nhai", "hàng giả", "hang gia",
        "đồ đểu", "do deu", "đồ dỏm", "do dom", "đồ giả", "do gia", "tẩy chay", "tay chay", "đừng mua", "dung mua", "tránh xa", "tranh xa",
        "súc vật", "suc vat", "súc sinh", "suc sinh", "chó chết", "cho chet", "đồ chó", "do cho", "chó đẻ", "cho de", "thằng chó", "thang cho", "con chó", "chó má", "cẩu nô",
        "mất dạy", "mat day", "vô học", "vo hoc", "khốn nạn", "khon nan", "rác rưởi", "rac ruoi", "rẻ rách", "re rach",
        "óc chó", "oc cho", "óc heo", "oc heo", "ngu như chó", "ngu như bò", "ngu như lợn", "đồ ngu", "do ngu", "ngu ngốc", "ngu vcl", "ngu lồn",
        "mặt lồn", "mat lon", "hãm lồn", "ham lon", "hãm chó", "hãm tài", "chém chết", "chem chet", "giết chết", "giet chet",
        "bố láo", "bo lao", "chết tiệt", "chet tiet", "con mẹ mày", "con me may", "mẹ kiếp", "me kiep", "đĩ", "cave", "phò", "ăn cắp", "cướp giật",
        "bá dơ", "ba dơ", "dơ bẩn", "thối hoắc", "kinh tởm", "tởm lợm", "tởm", "xàm lồn", "xàm cức", "xàm cứt",
        "đồ rác rưởi", "đồ súc sinh", "chim cút", "biến thái", "thất đức", "sập tiệm", "dẹp tiệm"
    ];

    const badPatterns = [
        /(^|[^\p{L}\p{N}])(cức|cứt|đm|dm|dcm|đcm|vcl|vl|vcc|clm|cmm|dmm|đmm|đckm|cặc|cac|cẹc|lồn|lon|buồi|buoi|bùi|dái|dai|đéo|deo|đĩ|phò|đụ|dit|địt|đệt|đách|mịa|concard|shit)($|[^\p{L}\p{N}])/iu,
        /(^|[^\p{L}\p{N}])(c[\.\-\_\*\s]*[ứu][\.\-\_\*\s]*[ct]|đ[\.\-\_\*\s]+m|d[\.\-\_\*\s]+m|v[\.\-\_\*\s]+c[\.\-\_\*\s]+l|v[\.\-\_\*\s]+l|c[\.\-\_\*\s]*[ặa\*][\.\-\_\*\s]*c|c[\.\-\_\*\s]*[eẹ\*][\.\-\_\*\s]*c|l[\.\-\_\*\s]*[ồo\*][\.\-\_\*\s]*n|b[\.\-\_\*\s]*[u\*][\.\-\_\*\s]*[ồo][\.\-\_\*\s]*i|s[\.\-\_\*\s]*h[\.\-\_\*\s]*i[\.\-\_\*\s]*t)($|[^\p{L}\p{N}])/iu,
        /(l[\.\-\_\*\s]*ừ[\.\-\_\*\s]*a[\.\-\_\*\s]*đ[\.\-\_\*\s]*ả[\.\-\_\*\s]*o|s[\.\-\_\*\s]*ú[\.\-\_\*\s]*c[\.\-\_\*\s]*v[\.\-\_\*\s]*ậ[\.\-\_\*\s]*t|c[\.\-\_\*\s]*h[\.\-\_\*\s]*ó[\.\-\_\*\s]*c[\.\-\_\*\s]*h[\.\-\_\*\s]*ế[\.\-\_\*\s]*t|n[\.\-\_\*\s]*h[\.\-\_\*\s]*ư[\.\-\_\*\s]*c[\.\-\_\*\s]*[ứu][\.\-\_\*\s]*[ct])/iu
    ];

    function checkProfanity(text) {
        if (!text) return { valid: true, found: [] };
        const lower = text.toLowerCase();
        let found = [];

        badWords.forEach(function (w) {
            if (lower.includes(w)) {
                found.push(w);
            }
        });

        badPatterns.forEach(function (rgx) {
            let m;
            const globalRgx = new RegExp(rgx.source, "giu");
            while ((m = globalRgx.exec(text)) !== null) {
                const detected = m[2] ? m[2].trim() : m[0].trim();
                if (detected) found.push(detected);
            }
        });

        found = Array.from(new Set(found));
        return {
            valid: found.length === 0,
            found: found
        };
    }

    document.querySelectorAll(".review-form").forEach(function (form) {
        const textarea = form.querySelector(".review-input");
        const alertBox = form.querySelector(".filter-alert-box");
        const alertMsg = form.querySelector(".filter-alert-msg");
        const submitBtn = form.querySelector(".submit-btn");
        const counter = form.querySelector(".char-counter");

        if (!textarea) return;

        function validateInput() {
            const val = textarea.value.trim();
            if (counter) {
                counter.textContent = val.length + " ký tự";
            }

            const res = checkProfanity(val);
            if (!res.valid) {
                textarea.classList.add("is-invalid");
                if (alertBox && alertMsg) {
                    alertBox.classList.remove("d-none");
                    alertMsg.textContent = "Hệ thống phát hiện từ ngữ kích động hoặc công kích: \"" + res.found.join(", ") + "\". Vui lòng loại bỏ để giữ gìn ngôn từ văn minh!";
                }
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add("disabled");
                }
                return false;
            } else {
                textarea.classList.remove("is-invalid");
                if (alertBox) {
                    alertBox.classList.add("d-none");
                }
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove("disabled");
                }
                return true;
            }
        }

        textarea.addEventListener("input", validateInput);
        textarea.addEventListener("change", validateInput);

        form.addEventListener("submit", function (e) {
            if (!validateInput()) {
                e.preventDefault();
                textarea.focus();
            }
        });
    });
});
</script>

<?php include("inc/bottom.php"); ?>

