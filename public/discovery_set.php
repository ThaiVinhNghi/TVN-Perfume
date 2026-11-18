<?php include("inc/top.php"); ?>

<style>
.ds-hero-banner {
    background: linear-gradient(135deg, #121212 0%, #1f1b18 55%, #2b231b 100%);
    color: #ffffff;
    border-bottom: 2px solid var(--luxury-gold-dark);
}
.ds-step-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--luxury-black);
    color: var(--luxury-gold-light);
    font-size: 0.78rem;
    font-weight: 600;
    flex-shrink: 0;
}
.ds-choice-card {
    border: 1.5px solid var(--luxury-border);
    background: #ffffff;
    border-radius: 6px;
    padding: 1rem 1.15rem;
    cursor: pointer;
    transition: all 0.22s ease;
    position: relative;
}
.ds-choice-card:hover {
    border-color: var(--luxury-gold);
    background: #fdfbf8;
}
.ds-choice-card.active {
    border-color: var(--luxury-gold-dark);
    background: #faf6ef;
    box-shadow: 0 4px 16px rgba(159, 126, 56, 0.14);
}
.ds-slot-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
    gap: 10px;
}
.ds-slot {
    border: 1.5px dashed #d6cfc4;
    border-radius: 6px;
    padding: 10px 8px;
    text-align: center;
    background: #faf8f5;
    min-height: 118px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
    transition: all 0.2s ease;
}
.ds-slot.filled {
    border-style: solid;
    border-color: var(--luxury-gold-dark);
    background: #ffffff;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
}
.ds-slot-remove {
    position: absolute;
    top: 4px;
    right: 4px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: none;
    background: rgba(18, 18, 18, 0.75);
    color: #fff;
    font-size: 11px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.ds-slot-remove:hover {
    background: #dc2626;
}
.ds-perfume-card {
    border: 1px solid var(--luxury-border);
    border-radius: 6px;
    background: #ffffff;
    transition: all 0.22s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.ds-perfume-card:hover {
    border-color: var(--luxury-gold);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    transform: translateY(-2px);
}
.ds-perfume-card.disabled-stock {
    opacity: 0.45;
    pointer-events: none;
}
.ds-preview-sticky {
    position: sticky;
    top: 86px;
}
.ds-giftbox {
    background: radial-gradient(circle at 30% 20%, #26221f 0%, #11100f 75%);
    border-radius: 10px;
    padding: 22px 18px 20px;
    border: 1.5px solid rgba(197, 168, 128, 0.55);
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.24), inset 0 0 0 5px rgba(197, 168, 128, 0.08);
    color: #ffffff;
    position: relative;
    overflow: hidden;
}
.ds-giftbox::before {
    content: "";
    position: absolute;
    inset: 8px;
    border: 1px solid rgba(223, 202, 167, 0.28);
    border-radius: 6px;
    pointer-events: none;
}
.ds-box-crest {
    font-size: 0.65rem;
    letter-spacing: 0.26em;
    text-transform: uppercase;
    color: var(--luxury-gold-light);
    opacity: 0.9;
}
.ds-engraved-name {
    font-family: var(--font-serif);
    font-style: italic;
    font-weight: 500;
    font-size: 1.55rem;
    color: #ecd7b2;
    text-shadow: 0 1px 10px rgba(223, 202, 167, 0.35);
    min-height: 36px;
    line-height: 1.25;
    word-break: break-word;
}
.ds-velvet-tray {
    background: linear-gradient(180deg, #0b0a09 0%, #171513 100%);
    border: 1px solid rgba(197, 168, 128, 0.25);
    border-radius: 8px;
    padding: 18px 10px 14px;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    gap: 10px;
    min-height: 175px;
    box-shadow: inset 0 6px 18px rgba(0, 0, 0, 0.75);
}
.ds-vial {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 62px;
    transition: transform 0.25s ease;
}
.ds-vial:hover {
    transform: translateY(-4px);
}
.ds-vial-cap {
    width: 22px;
    height: 18px;
    border-radius: 3px 3px 1px 1px;
    background: linear-gradient(90deg, #1b1b1b, #404040, #121212);
    border: 1px solid rgba(255, 255, 255, 0.15);
}
.ds-vial.vol-5 .ds-vial-cap {
    background: linear-gradient(90deg, #9f7e38, #e6cf9f, #9f7e38);
    width: 26px;
    height: 20px;
}
.ds-vial-neck {
    width: 14px;
    height: 6px;
    background: linear-gradient(90deg, #9ca3af, #f3f4f6, #6b7280);
}
.ds-vial-body {
    width: 34px;
    height: 86px;
    border-radius: 4px 4px 7px 7px;
    background: linear-gradient(115deg, rgba(255, 255, 255, 0.22) 0%, rgba(212, 175, 110, 0.28) 50%, rgba(255, 255, 255, 0.12) 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3px;
    overflow: hidden;
}
.ds-vial.vol-5 .ds-vial-body {
    width: 44px;
    height: 98px;
}
.ds-vial.empty .ds-vial-body {
    background: rgba(255, 255, 255, 0.04);
    border: 1px dashed rgba(197, 168, 128, 0.35);
}
.ds-vial-label {
    background: #faf6ee;
    color: #161412;
    width: 100%;
    min-height: 54px;
    border-radius: 2px;
    padding: 4px 2px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    border-top: 2px solid var(--luxury-gold-dark);
    border-bottom: 1px solid var(--luxury-gold);
}
.ds-vial-label-brand {
    font-size: 6px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #8b6c30;
    font-weight: 700;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ds-vial-label-name {
    font-family: var(--font-serif);
    font-size: 8.5px;
    font-weight: 600;
    line-height: 1.1;
    color: #121212;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin: 2px 0;
}
.ds-vial-label-vol {
    font-size: 6.5px;
    color: #6e6a65;
    font-weight: 600;
}
.ds-vial-caption {
    font-size: 0.65rem;
    color: #d6cfc4;
    margin-top: 6px;
    max-width: 62px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    text-align: center;
}
.ds-giftcard {
    background: linear-gradient(135deg, #fbf8f1 0%, #f3ece0 100%);
    border: 1px solid #dfd3be;
    border-radius: 6px;
    padding: 12px 14px;
    position: relative;
    color: #2b2622;
}
.ds-wax-seal {
    position: absolute;
    top: -10px;
    right: 14px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: radial-gradient(circle at 35% 35%, #d6b676, #8f6b29);
    color: #fff;
    font-size: 9px;
    font-family: var(--font-serif);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
}
</style>

<div class="ds-hero-banner py-4 mb-4">
    <div class="container px-4 px-lg-5">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="text-uppercase d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.22em; color: var(--luxury-gold-light); font-weight: 600;">
                    TVN Bespoke Atelier · Personalized Bundle
                </span>
                <h1 class="mb-2 text-white" style="font-family: var(--font-serif); font-size: clamp(1.9rem, 3.2vw, 2.7rem); font-weight: 500;">
                    Tự Phối Hộp Quà <em>Discovery Set</em> Cá Nhân Hóa
                </h1>
                <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.85); max-width: 640px; line-height: 1.6;">
                    Tự tay tuyển chọn 3 hoặc 5 tuyệt tác nước hoa Niche vào hộp quà nhung đen cao cấp, miễn phí khắc tên mạ vàng và nhận ngay ưu đãi combo lên đến 18% so với mua lẻ.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-inline-flex flex-wrap gap-2">
                    <span class="badge px-3 py-2 fw-medium" style="background: rgba(197, 168, 128, 0.16); color: var(--luxury-gold-light); border: 1px solid rgba(197, 168, 128, 0.4);">
                        <i class="bi bi-gift me-1"></i> Hộp 3 mùi: Giảm 12%
                    </span>
                    <span class="badge px-3 py-2 fw-medium" style="background: rgba(197, 168, 128, 0.16); color: var(--luxury-gold-light); border: 1px solid rgba(197, 168, 128, 0.4);">
                        <i class="bi bi-stars me-1"></i> Hộp 5 mùi: Giảm 18%
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container px-4 px-lg-5 pb-5">
    <?php if (!empty($loi)): ?>
        <div class="alert border-0 rounded-1 py-3 mb-4 d-flex align-items-center" style="background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div><?php echo h($loi); ?></div>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?action=themset" id="formDiscoverySet">
        <input type="hidden" name="soong" id="inp_soong" value="3">
        <input type="hidden" name="dungtich" id="inp_dungtich" value="5">
        <div id="hidden_slots_container"></div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm mb-4" style="border: 1px solid var(--luxury-border) !important;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="ds-step-badge">1</span>
                            <div>
                                <h2 class="h5 mb-0" style="font-family: var(--font-serif); font-weight: 600;">Chọn kích cỡ hộp &amp; dung tích ống chiết</h2>
                                <span class="text-muted small">Càng nhiều mùi hương, mức chiết khấu combo càng cao</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase text-muted" style="letter-spacing: 0.08em; font-size: 0.72rem;">Kích cỡ hộp quà</label>
                            <div class="row g-3">
                                <?php foreach ($dshopqua as $hq): ?>
                                    <?php $is3 = ((int)$hq["soong"] === 3); ?>
                                    <div class="col-sm-6">
                                        <div class="ds-choice-card <?php echo $is3 ? 'active' : ''; ?> box-size-opt"
                                             data-soong="<?php echo (int)$hq["soong"]; ?>"
                                             data-giam="<?php echo (int)$hq["phantramgiam"]; ?>"
                                             data-ton="<?php echo (int)$hq["soluongton"]; ?>"
                                             onclick="chonKichCo(<?php echo (int)$hq["soong"]; ?>)">
                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                                <strong class="text-dark" style="font-size: 0.95rem;">Hộp <?php echo (int)$hq["soong"]; ?> mùi hương</strong>
                                                <span class="badge" style="background: #121212; color: var(--luxury-gold-light); font-size: 0.7rem;">
                                                    Giảm <?php echo (int)$hq["phantramgiam"]; ?>%
                                                </span>
                                            </div>
                                            <div class="small text-muted mb-2" style="font-size: 0.78rem;"><?php echo h($hq["mota"]); ?></div>
                                            <div class="small fw-semibold" style="font-size: 0.74rem; color: <?php echo (int)$hq["soluongton"] > 0 ? '#059669' : '#dc2626'; ?>;">
                                                <i class="bi bi-box-seam me-1"></i> Kho còn: <?php echo (int)$hq["soluongton"]; ?> hộp
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div>
                            <label class="form-label small fw-semibold text-uppercase text-muted" style="letter-spacing: 0.08em; font-size: 0.72rem;">Dung tích mỗi ống chiết</label>
                            <div class="row g-3">
                                <?php
                                $ton2 = (int)($tonvo["2"]["soluongton"] ?? 0);
                                $ton5 = (int)($tonvo["5"]["soluongton"] ?? 0);
                                ?>
                                <div class="col-sm-6">
                                    <div class="ds-choice-card vol-opt" data-vol="2" data-ton="<?php echo $ton2; ?>" onclick="chonDungTich(2)">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="text-dark" style="font-size: 0.95rem;">Ống thủy tinh 2ml</strong>
                                            <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">~30 lần xịt</span>
                                        </div>
                                        <div class="small text-muted" style="font-size: 0.78rem;">Nắp đen tối giản · Lý tưởng để thử nhiều tầng hương</div>
                                        <div class="small fw-semibold mt-1" style="font-size: 0.74rem; color: #6e6a65;">
                                            <i class="bi bi-droplet me-1"></i> Vỏ 2ml còn: <?php echo $ton2; ?> ống
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="ds-choice-card active vol-opt" data-vol="5" data-ton="<?php echo $ton5; ?>" onclick="chonDungTich(5)">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="text-dark" style="font-size: 0.95rem;">Lọ vuông 5ml</strong>
                                            <span class="badge" style="background: rgba(197, 168, 128, 0.25); color: var(--luxury-gold-dark); font-size: 0.7rem;">Phổ biến · ~75 lần xịt</span>
                                        </div>
                                        <div class="small text-muted" style="font-size: 0.78rem;">Nắp mạ vàng sang trọng · Đủ dùng 2-3 tuần mỗi mùi</div>
                                        <div class="small fw-semibold mt-1" style="font-size: 0.74rem; color: #6e6a65;">
                                            <i class="bi bi-droplet-fill me-1"></i> Vỏ 5ml còn: <?php echo $ton5; ?> ống
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4" style="border: 1px solid var(--luxury-border) !important;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ds-step-badge">2</span>
                                <div>
                                    <h2 class="h5 mb-0" style="font-family: var(--font-serif); font-weight: 600;">Phối mùi hương vào các ô trống</h2>
                                    <span class="text-muted small">Chỉ hiển thị những chai gốc còn đủ dung tích ml trong kho</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-1" onclick="xoaTatCaSlot()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Chọn lại
                            </button>
                        </div>

                        <div class="p-3 rounded mb-3" style="background: #faf8f5; border: 1px solid var(--luxury-border);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold text-uppercase" style="letter-spacing: 0.06em; font-size: 0.72rem; color: var(--luxury-gold-dark);">
                                    Khay mẫu chiết của bạn (<span id="lbl_tiendo">0/3</span>)
                                </span>
                                <span class="small text-muted" style="font-size: 0.74rem;">Bấm dấu × trên ô để đổi mùi khác</span>
                            </div>
                            <div id="slotContainer" class="ds-slot-grid"></div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-5">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                    <input type="text" id="dsSearch" class="form-control border-start-0" placeholder="Tìm tên nước hoa, nốt hương..." oninput="renderPerfumeCatalog()">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select id="dsFilterBrand" class="form-select form-select-sm" onchange="renderPerfumeCatalog()">
                                    <option value="">Tất cả thương hiệu</option>
                                    <?php foreach ($thuonghieu as $th): ?>
                                        <option value="<?php echo (int)$th["id"]; ?>"><?php echo h($th["tenthuonghieu"]); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select id="dsFilterGroup" class="form-select form-select-sm" onchange="renderPerfumeCatalog()">
                                    <option value="">Nhóm hương</option>
                                    <?php foreach ($nhomhuong as $nh): ?>
                                        <option value="<?php echo (int)$nh["id"]; ?>"><?php echo h($nh["tennhomhuong"]); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div id="catalogGrid" class="row g-3" style="max-height: 520px; overflow-y: auto; padding-right: 4px;"></div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm" style="border: 1px solid var(--luxury-border) !important;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="ds-step-badge">3</span>
                            <div>
                                <h2 class="h5 mb-0" style="font-family: var(--font-serif); font-weight: 600;">Cá nhân hóa tên khắc &amp; lời nhắn quà tặng</h2>
                                <span class="text-muted small">Miễn phí in tên mạ vàng lên nắp hộp, nhãn từng ống chiết và thiệp đi kèm</span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tên khắc lên hộp &amp; nhãn chai (tối đa 35 ký tự)</label>
                                <input type="text" name="tenkhach" id="inp_tenkhach" class="form-control" maxlength="35"
                                       placeholder="VD: For Minh Anh, Thái Trọng Nguyên..."
                                       oninput="capNhatPreview()">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Gợi ý nhanh</label>
                                <div class="d-flex flex-wrap gap-1 pt-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 0.72rem;" onclick="datTenNhanh('My Signature Scent')">My Signature Scent</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 0.72rem;" onclick="datTenNhanh('Dedicated to You')">Dedicated to You</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 0.72rem;" onclick="datTenNhanh('Private Collection')">Private Collection</button>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Lời nhắn trên thiệp quà (tối đa 160 ký tự)</label>
                                <textarea name="loinhan" id="inp_loinhan" class="form-control" rows="2" maxlength="160"
                                          placeholder="VD: Chúc bạn luôn tự tin và tỏa sáng với mùi hương mang dấu ấn riêng..."
                                          oninput="capNhatPreview()"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="ds-preview-sticky">
                    <div class="card border-0 shadow-sm mb-3" style="border: 1.5px solid rgba(197, 168, 128, 0.45) !important; background: #faf8f5;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="small fw-semibold text-uppercase" style="letter-spacing: 0.1em; font-size: 0.72rem; color: var(--luxury-gold-dark);">
                                    <i class="bi bi-eye me-1"></i> Xem trước hộp quà trực tiếp
                                </span>
                                <span class="badge bg-dark" id="preview_badge_spec" style="font-size: 0.7rem; color: var(--luxury-gold-light);">
                                    3 ống × 5ml
                                </span>
                            </div>

                            <div class="ds-giftbox mb-3">
                                <div class="text-center mb-3">
                                    <div class="ds-box-crest">TVN PERFUME · BESPOKE DISCOVERY SET</div>
                                    <div id="preview_engraved_name" class="ds-engraved-name mt-1">Private Collection</div>
                                    <div style="width: 48px; height: 1px; background: linear-gradient(90deg, transparent, #c5a880, transparent); margin: 6px auto 0;"></div>
                                </div>

                                <div id="preview_vials_tray" class="ds-velvet-tray"></div>

                                <div class="text-center mt-2" style="font-size: 0.65rem; letter-spacing: 0.14em; color: rgba(223, 202, 167, 0.7); text-transform: uppercase;">
                                    Hand-Decanted in Sterile Lab · 100% Authentic
                                </div>
                            </div>

                            <div class="ds-giftcard mb-3">
                                <div class="ds-wax-seal">TVN</div>
                                <div class="small text-uppercase fw-semibold mb-1" style="font-size: 0.65rem; letter-spacing: 0.12em; color: #8f6b29;">
                                    Thiệp lời nhắn đi kèm
                                </div>
                                <div id="preview_message" class="fst-italic small" style="font-family: var(--font-serif); font-size: 1rem; color: #2d2620; line-height: 1.45;">
                                    “Hương thơm là chữ ký vô hình lưu giữ những khoảnh khắc đáng nhớ nhất của bạn.”
                                </div>
                            </div>

                            <div class="bg-white rounded p-3 border mb-3" style="border-color: var(--luxury-border) !important;">
                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                    <span class="text-muted">Tổng giá nếu mua lẻ (<span id="sum_soong">3</span> ống):</span>
                                    <span id="sum_giale" class="text-muted text-decoration-line-through fw-medium" style="font-variant-numeric: tabular-nums;">0đ</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                    <span class="text-success fw-medium">
                                        <i class="bi bi-tag-fill me-1"></i>Ưu đãi Combo (<span id="sum_ptgiam">12</span>%):
                                    </span>
                                    <span id="sum_tietkiem" class="text-success fw-semibold" style="font-variant-numeric: tabular-nums;">-0đ</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center small mb-2 pb-2 border-bottom">
                                    <span class="text-muted">Hộp nhung cao cấp &amp; Khắc tên:</span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Miễn phí</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <span class="fw-bold text-dark">Giá trọn bộ Discovery Set:</span>
                                    <span id="sum_giacombo" class="fs-4 fw-bold" style="color: var(--luxury-gold-dark); font-variant-numeric: tabular-nums;">0đ</span>
                                </div>
                            </div>

                            <div id="ds_stock_warning" class="alert alert-danger py-2 px-3 small mb-3 d-none"></div>

                            <button type="submit" id="btnAddSet" class="btn btn-luxury-search w-100 py-3 fw-semibold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.85rem;" disabled>
                                <i class="bi bi-bag-plus me-1"></i> <span id="btnAddSetText">Chọn đủ 3 mùi hương để thêm vào giỏ</span>
                            </button>

                            <div class="text-center mt-2 small text-muted" style="font-size: 0.74rem;">
                                <i class="bi bi-shield-check text-success me-1"></i>
                                Tự động kiểm tra và trừ kho đồng bộ Chai gốc + Vỏ chiết + Hộp quà khi thanh toán
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const DS_CATALOG = <?php echo json_encode($dssanpham, JSON_UNESCAPED_UNICODE); ?>;
const DS_BOXES = <?php
    $bm = [];
    foreach ($dshopqua as $h) {
        $bm[(int)$h["soong"]] = [
            "id" => (int)$h["id"],
            "soong" => (int)$h["soong"],
            "giam" => (int)$h["phantramgiam"],
            "ton" => (int)$h["soluongton"]
        ];
    }
    echo json_encode($bm, JSON_UNESCAPED_UNICODE);
?>;
const DS_VOCHIET = <?php
    $vm = [
        "2" => (int)($tonvo["2"]["soluongton"] ?? 0),
        "5" => (int)($tonvo["5"]["soluongton"] ?? 0)
    ];
    echo json_encode($vm);
?>;

let stateSoOng = 3;
let stateVol = 5;
let selectedSlots = [];

function formatVND(n) {
    return Math.round(n).toLocaleString("vi-VN") + "đ";
}

function getGiaByVol(item, vol) {
    return vol === 2 ? parseFloat(item.gia_2ml || 0) : parseFloat(item.gia_5ml || 0);
}

function getMauIdByVol(item, vol) {
    return vol === 2 ? parseInt(item.mau_2ml_id || 0) : parseInt(item.mau_5ml_id || 0);
}

function getMlDaChonTheoChai(chaigocId) {
    let total = 0;
    selectedSlots.forEach(s => {
        if (parseInt(s.chaigoc_id) === parseInt(chaigocId)) {
            total += stateVol;
        }
    });
    return total;
}

function chonKichCo(soong) {
    stateSoOng = soong;
    document.getElementById("inp_soong").value = soong;
    document.querySelectorAll(".box-size-opt").forEach(el => {
        el.classList.toggle("active", parseInt(el.dataset.soong) === soong);
    });
    if (selectedSlots.length > stateSoOng) {
        selectedSlots = selectedSlots.slice(0, stateSoOng);
    }
    capNhatToanBo();
}

function chonDungTich(vol) {
    if (stateVol === vol) return;
    stateVol = vol;
    document.getElementById("inp_dungtich").value = vol;
    document.querySelectorAll(".vol-opt").forEach(el => {
        el.classList.toggle("active", parseInt(el.dataset.vol) === vol);
    });
    let validSlots = [];
    let mlUsed = {};
    selectedSlots.forEach(s => {
        let mid = getMauIdByVol(s, stateVol);
        let conlai = parseFloat(s.dungtichconlai || 0);
        let cid = parseInt(s.chaigoc_id);
        let used = mlUsed[cid] || 0;
        if (mid > 0 && (used + stateVol <= conlai + 0.0001)) {
            mlUsed[cid] = used + stateVol;
            validSlots.push(s);
        }
    });
    selectedSlots = validSlots;
    capNhatToanBo();
}

function themVaoSlot(chaigocId) {
    if (selectedSlots.length >= stateSoOng) {
        return;
    }
    const item = DS_CATALOG.find(x => parseInt(x.chaigoc_id) === parseInt(chaigocId));
    if (!item) return;
    const mid = getMauIdByVol(item, stateVol);
    if (!mid) return;
    const daDung = getMlDaChonTheoChai(chaigocId);
    const conLai = parseFloat(item.dungtichconlai || 0);
    if (daDung + stateVol > conLai + 0.0001) {
        return;
    }
    selectedSlots.push(item);
    capNhatToanBo();
}

function xoaSlot(idx) {
    selectedSlots.splice(idx, 1);
    capNhatToanBo();
}

function xoaTatCaSlot() {
    selectedSlots = [];
    capNhatToanBo();
}

function datTenNhanh(txt) {
    document.getElementById("inp_tenkhach").value = txt;
    capNhatPreview();
}

function renderSlots() {
    const wrap = document.getElementById("slotContainer");
    let html = "";
    for (let i = 0; i < stateSoOng; i++) {
        const item = selectedSlots[i];
        if (item) {
            const imgSrc = item.hinhanh ? ("../" + item.hinhanh) : "";
            html += `
                <div class="ds-slot filled">
                    <button type="button" class="ds-slot-remove" title="Xóa mùi này" onclick="xoaSlot(${i})">×</button>
                    ${imgSrc ? `<img src="${imgSrc}" alt="" style="width:42px;height:42px;object-fit:cover;border-radius:4px;margin-bottom:5px;border:1px solid #e8e4de;">` : `<i class="bi bi-droplet-fill fs-4 mb-1" style="color:var(--luxury-gold-dark);"></i>`}
                    <div class="text-uppercase fw-semibold text-truncate w-100" style="font-size:0.62rem;color:var(--luxury-gold-dark);">${item.tenthuonghieu}</div>
                    <div class="fw-semibold text-dark text-truncate w-100" style="font-size:0.75rem;">${item.tenchai}</div>
                    <div class="text-muted" style="font-size:0.68rem;">${stateVol}ml · ${formatVND(getGiaByVol(item, stateVol))}</div>
                </div>`;
        } else {
            html += `
                <div class="ds-slot">
                    <i class="bi bi-plus-circle mb-1" style="font-size:1.35rem;color:#c5a880;"></i>
                    <div class="small fw-semibold text-muted" style="font-size:0.74rem;">Ống #${i + 1}</div>
                    <div class="text-muted" style="font-size:0.66rem;">Chưa chọn mùi</div>
                </div>`;
        }
    }
    wrap.innerHTML = html;
    document.getElementById("lbl_tiendo").textContent = selectedSlots.length + "/" + stateSoOng;
}

function renderPerfumeCatalog() {
    const q = (document.getElementById("dsSearch").value || "").trim().toLowerCase();
    const brandId = document.getElementById("dsFilterBrand").value;
    const groupId = document.getElementById("dsFilterGroup").value;
    const isFull = selectedSlots.length >= stateSoOng;

    const filtered = DS_CATALOG.filter(item => {
        const mid = getMauIdByVol(item, stateVol);
        if (!mid) return false;
        const conLai = parseFloat(item.dungtichconlai || 0);
        if (conLai < stateVol) return false;
        if (brandId && String(item.thuonghieu_id) !== String(brandId)) return false;
        if (groupId && String(item.nhomhuong_id) !== String(groupId)) return false;
        if (q) {
            const hay = (item.tenchai + " " + item.tenthuonghieu + " " + item.tennhomhuong + " " + (item.huongdau || "") + " " + (item.huonggiua || "") + " " + (item.huongcuoi || "")).toLowerCase();
            if (!hay.includes(q)) return false;
        }
        return true;
    });

    const grid = document.getElementById("catalogGrid");
    if (filtered.length === 0) {
        grid.innerHTML = `<div class="col-12 text-center py-4 text-muted small">Không tìm thấy mùi hương phù hợp còn đủ ${stateVol}ml trong kho.</div>`;
        return;
    }

    let html = "";
    filtered.forEach(item => {
        const daDung = getMlDaChonTheoChai(item.chaigoc_id);
        const conLaiThuc = Math.max(0, parseFloat(item.dungtichconlai || 0) - daDung);
        const duMl = conLaiThuc >= stateVol;
        const gia = getGiaByVol(item, stateVol);
        const countPicked = selectedSlots.filter(s => parseInt(s.chaigoc_id) === parseInt(item.chaigoc_id)).length;
        const imgSrc = item.hinhanh ? ("../" + item.hinhanh) : "";

        html += `
            <div class="col-sm-6 col-md-4">
                <div class="ds-perfume-card p-2 ${!duMl ? 'disabled-stock' : ''}">
                    <div class="position-relative mb-2">
                        ${imgSrc ? `<img src="${imgSrc}" alt="" class="w-100 rounded" style="height:120px;object-fit:cover;">` : `<div class="w-100 rounded bg-light d-flex align-items-center justify-content-center" style="height:120px;"><i class="bi bi-droplet text-muted"></i></div>`}
                        <span class="badge position-absolute top-0 end-0 m-1" style="background:rgba(18,18,18,0.82);color:#dfcaa7;font-size:0.64rem;">
                            Còn ${Math.round(conLaiThuc * 10) / 10}ml
                        </span>
                        ${countPicked > 0 ? `<span class="badge position-absolute top-0 start-0 m-1 bg-success" style="font-size:0.64rem;">Đã chọn ×${countPicked}</span>` : ""}
                    </div>
                    <div class="flex-grow-1 px-1">
                        <div class="text-uppercase fw-semibold text-truncate" style="font-size:0.65rem;letter-spacing:0.06em;color:var(--luxury-gold-dark);">${item.tenthuonghieu}</div>
                        <div class="fw-semibold text-dark text-truncate" style="font-size:0.84rem;" title="${item.tenchai}">${item.tenchai}</div>
                        <div class="text-muted text-truncate mb-2" style="font-size:0.7rem;">${item.tennhomhuong}</div>
                    </div>
                    <div class="px-1 pt-1 border-top d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark" style="font-size:0.8rem;font-variant-numeric:tabular-nums;">${formatVND(gia)}</span>
                        <button type="button" class="btn btn-sm ${isFull || !duMl ? 'btn-outline-secondary' : 'btn-dark'} px-2 py-1"
                                style="font-size:0.7rem;"
                                ${isFull || !duMl ? 'disabled' : ''}
                                onclick="themVaoSlot(${item.chaigoc_id})">
                            ${!duMl ? 'Hết ml' : (isFull ? 'Đầy hộp' : '+ Chọn')}
                        </button>
                    </div>
                </div>
            </div>`;
    });
    grid.innerHTML = html;
}

function capNhatPreview() {
    const tenKhach = (document.getElementById("inp_tenkhach").value || "").trim();
    const loiNhan = (document.getElementById("inp_loinhan").value || "").trim();

    document.getElementById("preview_badge_spec").textContent = stateSoOng + " ống × " + stateVol + "ml";
    document.getElementById("preview_engraved_name").textContent = tenKhach !== "" ? tenKhach : "Private Collection";
    document.getElementById("preview_message").textContent = loiNhan !== ""
        ? ("“" + loiNhan + "”")
        : "“Hương thơm là chữ ký vô hình lưu giữ những khoảnh khắc đáng nhớ nhất của bạn.”";

    const tray = document.getElementById("preview_vials_tray");
    let html = "";
    for (let i = 0; i < stateSoOng; i++) {
        const item = selectedSlots[i];
        if (item) {
            html += `
                <div class="ds-vial vol-${stateVol}">
                    <div class="ds-vial-cap"></div>
                    <div class="ds-vial-neck"></div>
                    <div class="ds-vial-body">
                        <div class="ds-vial-label">
                            <div class="ds-vial-label-brand">${item.tenthuonghieu}</div>
                            <div class="ds-vial-label-name">${item.tenchai}</div>
                            <div class="ds-vial-label-vol">${stateVol}ML · EDP</div>
                        </div>
                    </div>
                    <div class="ds-vial-caption" title="${item.tenchai}">${item.tenchai}</div>
                </div>`;
        } else {
            html += `
                <div class="ds-vial vol-${stateVol} empty">
                    <div class="ds-vial-cap" style="opacity:0.35;"></div>
                    <div class="ds-vial-neck" style="opacity:0.35;"></div>
                    <div class="ds-vial-body">
                        <span style="font-size:0.7rem;color:rgba(223,202,167,0.6);">#${i + 1}</span>
                    </div>
                    <div class="ds-vial-caption" style="opacity:0.5;">Trống</div>
                </div>`;
        }
    }
    tray.innerHTML = html;
}

function capNhatGiaVaForm() {
    const boxInfo = DS_BOXES[stateSoOng] || { giam: 12, ton: 0 };
    const ptGiam = boxInfo.giam;
    let giaLe = 0;
    const hiddenWrap = document.getElementById("hidden_slots_container");
    hiddenWrap.innerHTML = "";

    selectedSlots.forEach(item => {
        const mid = getMauIdByVol(item, stateVol);
        giaLe += getGiaByVol(item, stateVol);
        const inp = document.createElement("input");
        inp.type = "hidden";
        inp.name = "mauchiet_ids[]";
        inp.value = mid;
        hiddenWrap.appendChild(inp);
    });

    const giaCombo = giaLe > 0 ? Math.round((giaLe * (100 - ptGiam) / 100) / 1000) * 1000 : 0;
    const tietKiem = Math.max(0, giaLe - giaCombo);

    document.getElementById("sum_soong").textContent = stateSoOng;
    document.getElementById("sum_ptgiam").textContent = ptGiam;
    document.getElementById("sum_giale").textContent = formatVND(giaLe);
    document.getElementById("sum_tietkiem").textContent = "-" + formatVND(tietKiem);
    document.getElementById("sum_giacombo").textContent = formatVND(giaCombo);

    const warnBox = document.getElementById("ds_stock_warning");
    const btn = document.getElementById("btnAddSet");
    const btnTxt = document.getElementById("btnAddSetText");
    const tonVo = DS_VOCHIET[String(stateVol)] || 0;

    let errMsg = "";
    if (boxInfo.ton < 1) {
        errMsg = "Hộp quà Discovery Set " + stateSoOng + " ống hiện đã hết kho.";
    } else if (tonVo < stateSoOng) {
        errMsg = "Kho vỏ chai chiết " + stateVol + "ml hiện chỉ còn " + tonVo + " ống, không đủ cho set " + stateSoOng + " ống.";
    }

    if (errMsg !== "") {
        warnBox.textContent = errMsg;
        warnBox.classList.remove("d-none");
        btn.disabled = true;
        btnTxt.textContent = "Tạm hết vật tư đóng gói";
    } else {
        warnBox.classList.add("d-none");
        if (selectedSlots.length === stateSoOng) {
            btn.disabled = false;
            btnTxt.textContent = "Thêm Discovery Set vào giỏ (" + formatVND(giaCombo) + ")";
        } else {
            btn.disabled = true;
            btnTxt.textContent = "Chọn thêm " + (stateSoOng - selectedSlots.length) + " mùi nữa (" + selectedSlots.length + "/" + stateSoOng + ")";
        }
    }
}

function capNhatToanBo() {
    renderSlots();
    renderPerfumeCatalog();
    capNhatPreview();
    capNhatGiaVaForm();
}

document.addEventListener("DOMContentLoaded", function() {
    capNhatToanBo();
});
</script>

<?php include("inc/bottom.php"); ?>

