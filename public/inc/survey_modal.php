<?php
if (empty($dadangnhap) || (int)($_SESSION["nguoidung"]["loai"] ?? 3) !== 3) {
    return;
}

require_once(__DIR__ . "/../../model/sothich.php");
$stModel = new SOTHICH();
$currentST = $stModel->laySoThich((int)$_SESSION["nguoidung"]["id"]);
if (!empty($currentST)) {
    return;
}
$hasSessionTrigger = !empty($_SESSION["show_survey_modal"]);
$isCompleted = false;
?>

<style>
.tvn-survey-overlay {
    position: fixed;
    inset: 0;
    background: rgba(14, 13, 12, 0.82);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    z-index: 1060;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.tvn-survey-overlay.tvn-show {
    display: flex !important;
    opacity: 1;
}
.tvn-survey-card {
    max-width: 660px;
    width: 100%;
    background: #ffffff;
    border-radius: 6px;
    border: 1px solid rgba(197, 168, 128, 0.55);
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.5);
    overflow: hidden;
    transform: scale(0.96) translateY(12px);
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    max-height: 92vh;
    display: flex;
    flex-direction: column;
}
.tvn-survey-overlay.tvn-show .tvn-survey-card {
    transform: scale(1) translateY(0);
}
.tvn-survey-header {
    background: #141312;
    color: #ffffff;
    padding: 28px 32px 22px;
    position: relative;
    border-bottom: 1px solid rgba(197, 168, 128, 0.35);
    text-align: center;
}
.tvn-survey-header .btn-close {
    position: absolute;
    top: 20px;
    right: 20px;
    opacity: 0.65;
    transition: opacity 0.2s ease;
}
.tvn-survey-header .btn-close:hover {
    opacity: 1;
}
.tvn-survey-brand-sub {
    display: block;
    font-size: 0.68rem;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--luxury-gold, #c5a880);
    margin-bottom: 6px;
    font-weight: 600;
}
.tvn-survey-title {
    font-family: var(--font-serif);
    font-size: 1.45rem;
    font-weight: 600;
    letter-spacing: 0.02em;
    color: #ffffff;
    margin: 0;
}
.tvn-survey-desc {
    font-size: 0.78rem;
    color: #b5ada3;
    margin: 8px auto 0;
    max-width: 500px;
    line-height: 1.5;
}
.tvn-survey-body {
    padding: 26px 32px;
    overflow-y: auto;
    background: #faf8f5;
}
.tvn-survey-footer {
    padding: 16px 32px;
    background: #ffffff;
    border-top: 1px solid rgba(197, 168, 128, 0.2);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.tvn-survey-label {
    display: flex;
    align-items: baseline;
    gap: 6px;
    margin-bottom: 6px;
}
.tvn-label-num {
    font-family: var(--font-serif);
    font-size: 0.88rem;
    font-style: italic;
    color: var(--luxury-gold-dark, #a37a4c);
    font-weight: 600;
}
.tvn-label-text {
    font-size: 0.74rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-weight: 600;
    color: #2b2825;
}
.tvn-survey-select {
    border: 1px solid #ded5cb;
    border-radius: 4px;
    padding: 9px 12px;
    font-size: 0.84rem;
    color: #1a1a1a;
    background-color: #ffffff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.tvn-survey-select:focus {
    border-color: var(--luxury-gold, #c5a880);
    box-shadow: 0 0 0 3px rgba(197, 168, 128, 0.15);
    outline: none;
}
.tvn-survey-btn-secondary {
    border: 1px solid #d4ccc2;
    background: transparent;
    color: #665f56;
    padding: 9px 20px;
    font-size: 0.76rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 600;
    border-radius: 4px;
    transition: all 0.2s ease;
}
.tvn-survey-btn-secondary:hover {
    border-color: #141312;
    color: #141312;
    background: #f5f2ed;
}
.tvn-survey-btn-primary {
    border: 1px solid var(--luxury-gold, #c5a880);
    background: #141312;
    color: var(--luxury-gold, #c5a880);
    padding: 10px 24px;
    font-size: 0.78rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 600;
    border-radius: 4px;
    transition: all 0.25s ease;
}
.tvn-survey-btn-primary:hover {
    background: var(--luxury-gold, #c5a880);
    color: #141312;
    border-color: var(--luxury-gold, #c5a880);
}
.tvn-survey-floating {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 1050;
    cursor: pointer;
    display: none;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.tvn-survey-floating:hover {
    transform: translateY(-2px);
}
.tvn-survey-floating-pill {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 18px;
    border-radius: 30px;
    background: #141312;
    border: 1px solid var(--luxury-gold, #c5a880);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
}
.tvn-survey-indicator {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--luxury-gold, #c5a880);
    box-shadow: 0 0 6px var(--luxury-gold, #c5a880);
}
.tvn-survey-pill-text {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    color: #ffffff;
    font-weight: 600;
}
.tvn-survey-pill-tag {
    font-size: 0.65rem;
    color: var(--luxury-gold, #c5a880);
    letter-spacing: 0.05em;
    border-left: 1px solid rgba(197, 168, 128, 0.4);
    padding-left: 10px;
}
.tvn-survey-rec-card {
    border: 1px solid #e8e1d7;
    border-radius: 4px;
    background: #ffffff;
    transition: all 0.25s ease;
    overflow: hidden;
    height: 100%;
}
.tvn-survey-rec-card:hover {
    border-color: var(--luxury-gold, #c5a880);
    box-shadow: 0 6px 18px rgba(197, 168, 128, 0.15);
}
</style>

<div id="tvn-survey-overlay" class="tvn-survey-overlay">
    <div id="tvn-survey-card" class="tvn-survey-card">
        <div class="tvn-survey-header">
            <button type="button" class="btn-close btn-close-white" id="tvn-survey-close" aria-label="Close"></button>
            <span class="tvn-survey-brand-sub">TVN Perfume &bull; Haute Parfumerie</span>
            <h3 class="tvn-survey-title">Khảo Sát Bản Sắc Mùi Hương</h3>
            <p class="tvn-survey-desc">
                Chia sẻ phong cách và sở thích của bạn để chúng tôi tinh chọn những nốt hương phù hợp nhất.
            </p>
        </div>

        <div class="tvn-survey-body" id="tvn-survey-body-form">
            <form id="tvn-survey-form">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="tvn-survey-label">
                            <span class="tvn-label-num">01</span>
                            <span class="tvn-label-text">Mục đích sử dụng</span>
                        </label>
                        <select name="muc_dich" class="form-select tvn-survey-select">
                            <option value="Mua xài hàng ngày" <?= ($currentST["muc_dich"] ?? "") == "Mua xài hàng ngày" ? "selected" : "" ?>>Mua dùng hàng ngày &bull; Signature Scent</option>
                            <option value="Làm quà tặng người thương / đối tác" <?= ($currentST["muc_dich"] ?? "") == "Làm quà tặng người thương / đối tác" ? "selected" : "" ?>>Quà tặng người thương &amp; đối tác</option>
                            <option value="Đi tiệc & Sự kiện trang trọng" <?= ($currentST["muc_dich"] ?? "") == "Đi tiệc & Sự kiện trang trọng" ? "selected" : "" ?>>Dạ tiệc &amp; Sự kiện trang trọng</option>
                            <option value="Đi làm công sở thanh lịch" <?= ($currentST["muc_dich"] ?? "") == "Đi làm công sở thanh lịch" ? "selected" : "" ?>>Công sở &amp; Môi trường thanh lịch</option>
                            <option value="Sưu tầm kiệt tác Niche" <?= ($currentST["muc_dich"] ?? "") == "Sưu tầm kiệt tác Niche" ? "selected" : "" ?>>Sưu tầm kiệt tác Niche độc bản</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="tvn-survey-label">
                            <span class="tvn-label-num">02</span>
                            <span class="tvn-label-text">Nhóm hương chủ đạo</span>
                        </label>
                        <select name="nhom_huong" class="form-select tvn-survey-select">
                            <option value="Woody" <?= ($currentST["nhom_huong"] ?? "") == "Woody" ? "selected" : "" ?>>Woody &bull; Gỗ tuyết tùng, đàn hương trầm ấm</option>
                            <option value="Floral" <?= ($currentST["nhom_huong"] ?? "") == "Floral" ? "selected" : "" ?>>Floral &bull; Hoa hồng, hoa nhài thanh tao quý phái</option>
                            <option value="Citrus" <?= ($currentST["nhom_huong"] ?? "") == "Citrus" ? "selected" : "" ?>>Citrus &bull; Cam bergamot, bưởi tươi mát thanh sạch</option>
                            <option value="Marine" <?= ($currentST["nhom_huong"] ?? "") == "Marine" ? "selected" : "" ?>>Marine &bull; Hương biển khoáng đạt, tự do</option>
                            <option value="Amber Oriental" <?= ($currentST["nhom_huong"] ?? "") == "Amber Oriental" ? "selected" : "" ?>>Amber Oriental &bull; Hổ phách, vani phương Đông</option>
                            <option value="Leather" <?= ($currentST["nhom_huong"] ?? "") == "Leather" ? "selected" : "" ?>>Leather &bull; Da thuộc, khói thơm cá tính độc bản</option>
                            <option value="Sweet" <?= ($currentST["nhom_huong"] ?? "") == "Sweet" ? "selected" : "" ?>>Gourmand &bull; Caramel, vani ngọt ngào gợi cảm</option>
                            <option value="Aromatic" <?= ($currentST["nhom_huong"] ?? "") == "Aromatic" ? "selected" : "" ?>>Aromatic &bull; Thảo mộc, oải hương cổ điển</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="tvn-survey-label">
                            <span class="tvn-label-num">03</span>
                            <span class="tvn-label-text">Phong cách cá nhân</span>
                        </label>
                        <select name="phong_cach" class="form-select tvn-survey-select">
                            <option value="Sang trọng & Đẳng cấp" <?= ($currentST["phong_cach"] ?? "") == "Sang trọng & Đẳng cấp" ? "selected" : "" ?>>Sang trọng, Đẳng cấp &amp; Quyền lực</option>
                            <option value="Tinh tế & Tối giản" <?= ($currentST["phong_cach"] ?? "") == "Tinh tế & Tối giản" ? "selected" : "" ?>>Tinh tế, Tối giản &amp; Nhã nhặn</option>
                            <option value="Cá tính & Độc bản" <?= ($currentST["phong_cach"] ?? "") == "Cá tính & Độc bản" ? "selected" : "" ?>>Cá tính mạnh mẽ &amp; Độc bản</option>
                            <option value="Năng động & Trẻ trung" <?= ($currentST["phong_cach"] ?? "") == "Năng động & Trẻ trung" ? "selected" : "" ?>>Năng động, Trẻ trung &amp; Nhiệt huyết</option>
                            <option value="Bí ẩn & Quyến rũ" <?= ($currentST["phong_cach"] ?? "") == "Bí ẩn & Quyến rũ" ? "selected" : "" ?>>Bí ẩn, Quyến rũ &amp; Lôi cuốn</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="tvn-survey-label">
                            <span class="tvn-label-num">04</span>
                            <span class="tvn-label-text">Độ lưu &amp; tỏa hương</span>
                        </label>
                        <select name="do_toa_huong" class="form-select tvn-survey-select">
                            <option value="Tỏa xa & Lưu trên 8h" <?= ($currentST["do_toa_huong"] ?? "") == "Tỏa xa & Lưu trên 8h" ? "selected" : "" ?>>Tỏa hương xa &amp; Lưu hương bền lâu (&gt;8h)</option>
                            <option value="Tỏa vừa 1 cánh tay" <?= ($currentST["do_toa_huong"] ?? "") == "Tỏa vừa 1 cánh tay" ? "selected" : "" ?>>Tỏa hương vừa phải (trong vòng 1 cánh tay)</option>
                            <option value="Dịu nhẹ sát da" <?= ($currentST["do_toa_huong"] ?? "") == "Dịu nhẹ sát da" ? "selected" : "" ?>>Thoang thoảng dịu nhẹ gần cơ thể (Skin Scent)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="tvn-survey-label">
                            <span class="tvn-label-num">05</span>
                            <span class="tvn-label-text">Mức ngân sách dự kiến</span>
                        </label>
                        <select name="ngan_sach" class="form-select tvn-survey-select">
                            <option value="Dưới 500.000đ" <?= ($currentST["ngan_sach"] ?? "") == "Dưới 500.000đ" ? "selected" : "" ?>>Dưới 500.000đ &bull; Chiết trải nghiệm 5ml - 10ml</option>
                            <option value="500.000đ - 1.500.000đ" <?= ($currentST["ngan_sach"] ?? "") == "500.000đ - 1.500.000đ" ? "selected" : "" ?>>500.000đ - 1.500.000đ &bull; Chiết cao cấp 20ml</option>
                            <option value="1.500.000đ - 3.500.000đ" <?= ($currentST["ngan_sach"] ?? "") == "1.500.000đ - 3.500.000đ" ? "selected" : "" ?>>1.500.000đ - 3.500.000đ &bull; Fullbox Niche / Designer</option>
                            <option value="Trên 3.500.000đ" <?= ($currentST["ngan_sach"] ?? "") == "Trên 3.500.000đ" ? "selected" : "" ?>>Trên 3.500.000đ &bull; Fullbox Niche xa xỉ độc bản</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="tvn-survey-label">
                            <span class="tvn-label-num">06</span>
                            <span class="tvn-label-text">Định hướng mùi hương</span>
                        </label>
                        <select name="gioi_tinh_huong" class="form-select tvn-survey-select">
                            <option value="Unisex" <?= ($currentST["gioi_tinh_huong"] ?? "") == "Unisex" ? "selected" : "" ?>>Unisex &bull; Phi giới tính, hiện đại &amp; thời thượng</option>
                            <option value="Nữ tính" <?= ($currentST["gioi_tinh_huong"] ?? "") == "Nữ tính" ? "selected" : "" ?>>Feminine &bull; Dịu dàng, ngọt ngào &amp; quyến rũ</option>
                            <option value="Nam tính" <?= ($currentST["gioi_tinh_huong"] ?? "") == "Nam tính" ? "selected" : "" ?>>Masculine &bull; Lịch lãm, mạnh mẽ &amp; phong độ</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <div class="tvn-survey-body" id="tvn-survey-body-result" style="display: none;">
            <div class="text-center py-2 mb-3">
                <span class="d-block mb-1 text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.2em; color: var(--luxury-gold-dark, #a37a4c); font-weight: 600;">
                    Cá Nhân Hóa Trải Nghiệm
                </span>
                <h4 class="tvn-survey-title text-dark mb-1" style="font-size: 1.3rem;">Bản Sắc Mùi Hương Của Bạn</h4>
                <p class="small text-muted mb-0">Dựa trên phong cách đã chọn, TVN Perfume tinh chọn các nốt hương hoàn hảo sau dành riêng cho bạn:</p>
            </div>
            <div class="row g-3" id="tvn-survey-rec-list"></div>
        </div>

        <div class="tvn-survey-footer" id="tvn-survey-footer-form">
            <button type="button" class="tvn-survey-btn-secondary" id="btn-survey-postpone">
                Bữa khác nha
            </button>
            <button type="button" class="tvn-survey-btn-primary" id="btn-survey-submit">
                Lưu sở thích &amp; Gợi ý nước hoa
            </button>
        </div>

        <div class="tvn-survey-footer" id="tvn-survey-footer-result" style="display: none; justify-content: flex-end; gap: 12px;">
            <a href="index.php?action=group" class="tvn-survey-btn-primary text-decoration-none">
                Khám phá tất cả bộ sưu tập
            </a>
            <button type="button" class="tvn-survey-btn-secondary" id="btn-survey-finish-close">
                Đóng
            </button>
        </div>
    </div>
</div>

<div id="tvn-survey-floating" class="tvn-survey-floating" title="Bấm để hoàn tất khảo sát sở thích mùi hương">
    <div class="tvn-survey-floating-pill">
        <span class="tvn-survey-indicator"></span>
        <span class="tvn-survey-pill-text">Bản sắc mùi hương</span>
        <span class="tvn-survey-pill-tag">Điền sau</span>
    </div>
</div>

<script>
(function() {
    const overlay = document.getElementById("tvn-survey-overlay");
    const floatingBtn = document.getElementById("tvn-survey-floating");
    const btnPostpone = document.getElementById("btn-survey-postpone");
    const btnSubmit = document.getElementById("btn-survey-submit");
    const btnClose = document.getElementById("tvn-survey-close");
    const btnFinishClose = document.getElementById("btn-survey-finish-close");
    const bodyForm = document.getElementById("tvn-survey-body-form");
    const bodyResult = document.getElementById("tvn-survey-body-result");
    const footerForm = document.getElementById("tvn-survey-footer-form");
    const footerResult = document.getElementById("tvn-survey-footer-result");
    const recList = document.getElementById("tvn-survey-rec-list");
    const form = document.getElementById("tvn-survey-form");

    const shouldShowAuto = <?= $hasSessionTrigger ? "true" : "false" ?>;
    const isCompleted = <?= $isCompleted ? "true" : "false" ?>;
    const storageKey = "tvn_survey_state_" + <?= (int)$_SESSION["nguoidung"]["id"] ?>;
    const savedState = localStorage.getItem(storageKey);

    function showModal() {
        if (!overlay) return;
        if (floatingBtn) floatingBtn.style.display = "none";
        overlay.classList.add("tvn-show");
    }

    function hideModalToFloating() {
        if (!overlay) return;
        overlay.classList.remove("tvn-show");
        setTimeout(function() {
            if (floatingBtn) floatingBtn.style.display = "block";
        }, 200);
        localStorage.setItem(storageKey, "minimized");
        fetch("index.php?action=hoansothich");
    }

    function hideAll() {
        if (overlay) overlay.classList.remove("tvn-show");
        if (floatingBtn) floatingBtn.style.display = "none";
        localStorage.setItem(storageKey, "done");
    }

    if (shouldShowAuto) {
        showModal();
    } else if (savedState === "minimized") {
        if (floatingBtn) floatingBtn.style.display = "block";
    } else if (!isCompleted && savedState !== "done") {
        showModal();
    }

    if (btnPostpone) {
        btnPostpone.addEventListener("click", hideModalToFloating);
    }
    if (btnClose) {
        btnClose.addEventListener("click", hideModalToFloating);
    }
    if (floatingBtn) {
        floatingBtn.addEventListener("click", showModal);
    }
    if (btnFinishClose) {
        btnFinishClose.addEventListener("click", hideAll);
    }

    if (btnSubmit && form) {
        btnSubmit.addEventListener("click", function() {
            btnSubmit.disabled = true;
            btnSubmit.textContent = "Đang lưu & tinh chọn...";

            const formData = new FormData(form);

            fetch("index.php?action=luusothich", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btnSubmit.disabled = false;
                btnSubmit.textContent = "Lưu sở thích & Gợi ý nước hoa";

                if (data.success) {
                    if (recList && Array.isArray(data.goi_y)) {
                        let html = "";
                        data.goi_y.forEach(function(item) {
                            const img = item.hinhanh ? ("../" + item.hinhanh) : "assets/images/products/perfume_default.jpg";
                            const price = item.giamin ? parseInt(item.giamin).toLocaleString("vi-VN") + "đ" : "Liên hệ";
                            html += `
                            <div class="col-sm-6">
                                <div class="tvn-survey-rec-card p-3 d-flex gap-3 align-items-center">
                                    <img src="${img}" alt="${item.tenchai}" style="width: 64px; height: 64px; object-fit: contain; border-radius: 4px; background: #faf8f5;" onerror="this.src='../assets/images/products/perfume_default.jpg'">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="text-muted text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">${item.tenthuonghieu || ''}</div>
                                        <h6 class="fw-bold mb-1 text-truncate text-dark" style="font-size: 0.86rem; font-family: var(--font-serif);">${item.tenchai}</h6>
                                        <div class="fw-semibold" style="color: var(--luxury-gold-dark, #a37a4c); font-size: 0.8rem;">Từ ${price}</div>
                                        <a href="index.php?action=detail&id=${item.id}" class="text-decoration-none" style="color: #141312; font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; font-weight: 600;">
                                            Chi tiết &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>`;
                        });
                        recList.innerHTML = html;
                    }
                    if (bodyForm) bodyForm.style.display = "none";
                    if (footerForm) footerForm.style.display = "none";
                    if (bodyResult) bodyResult.style.display = "block";
                    if (footerResult) footerResult.style.display = "flex";
                    if (floatingBtn) floatingBtn.style.display = "none";
                    localStorage.setItem(storageKey, "done");
                } else {
                    alert(data.message || "Không thể lưu lúc này. Vui lòng thử lại sau.");
                }
            })
            .catch(err => {
                btnSubmit.disabled = false;
                btnSubmit.textContent = "Lưu sở thích & Gợi ý nước hoa";
                alert("Đã xảy ra sự cố kết nối, vui lòng thử lại sau.");
            });
        });
    }
})();
</script>
