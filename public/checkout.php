<?php include("inc/top.php"); ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<?php
$giohangset = $giohangset ?? [];
$tientam = tinhtiengiohang($giohang, $giohangset);
$phiship = ($tientam >= 500000 || $tientam == 0) ? 0 : 30000;
$tongcong = $tientam + $phiship;

$nguoidung_id = $_SESSION["nguoidung"]["id"] ?? 0;
$dsDiaChiCu = [];
if ($nguoidung_id > 0) {
    $db = DATABASE::connect();
    $sql = "SELECT DISTINCT diachi FROM (
                SELECT diachi FROM diachi WHERE nguoidung_id = :nd
                UNION 
                SELECT dc.diachi FROM donhang dh JOIN diachi dc ON dh.diachi_id = dc.id WHERE dh.nguoidung_id = :nd
            ) AS temp_dc WHERE diachi IS NOT NULL AND TRIM(diachi) != '' LIMIT 3";
    $cmd = $db->prepare($sql);
    $cmd->bindValue(":nd", (int)$nguoidung_id, PDO::PARAM_INT);
    $cmd->execute();
    $dsDiaChiCu = $cmd->fetchAll(PDO::FETCH_COLUMN);
}
?>

<div class="container py-4">
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1" style="font-family: var(--font-serif); color: var(--luxury-black);">Thanh toán đơn hàng</h1>
        <span class="text-muted small">Vui lòng kiểm tra thông tin giao nhận và lựa chọn phương thức thanh toán</span>
    </div>

    <?php if ($loi != ""): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?php echo h($loi); ?>
            <a href="index.php?action=giohang" class="alert-link ms-2">Quay lại giỏ hàng</a>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <div class="col-lg-7">
            <?php
            $khoa = $dadangnhap ? "readonly" : "";
            $khoasdt = ($dadangnhap && trim($thongtin["sdt"]) !== "" && empty($old["txtsodienthoai"])) ? "readonly" : "";
            ?>
            <form method="post" action="index.php" id="fthanhtoan">
                <input type="hidden" name="action" value="xulythanhtoan">
                <input type="hidden" name="txtvoucher" id="hidden_txtvoucher" value="">

                <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="card-title mb-0 fw-bold" style="color: var(--luxury-black); font-size: 0.95rem;">
                            <i class="bi bi-geo-alt me-1 text-muted"></i> 1. THÔNG TIN GIAO NHẬN
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($dsDiaChiCu)): ?>
                        <div class="mb-3 p-3 rounded" style="background: #faf8f5; border: 1px dashed var(--luxury-gold, #c5a880);">
                            <label class="form-label fw-bold small text-muted mb-2 d-flex align-items-center gap-1">
                                <i class="bi bi-lightning-charge-fill text-warning"></i> Địa chỉ đã dùng gần đây (Bấm để điền nhanh):
                            </label>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($dsDiaChiCu as $dc): ?>
                                    <button type="button" class="btn btn-sm" onclick="chonDiaChiCu(this)" 
                                            style="border: 1px solid var(--luxury-gold, #c5a880); background: #ffffff; color: var(--luxury-black); font-size: 0.8rem;">
                                        📍 <?= htmlspecialchars($dc, ENT_QUOTES, 'UTF-8') ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Họ và tên người nhận <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="txthoten" maxlength="100" required
                                   value="<?php echo h($thongtin["hoten"]); ?>" <?php echo $khoa; ?>
                                   placeholder="Ví dụ: Nguyễn Văn A">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Email nhận thông báo <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="txtemail" maxlength="100" required
                                       value="<?php echo h($thongtin["email"]); ?>" <?php echo $khoa; ?>
                                       placeholder="email@example.com">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="txtsodienthoai" maxlength="10" required
                                       pattern="0[0-9]{9}" title="10 chữ số, bắt đầu bằng 0"
                                       value="<?php echo h($thongtin["sdt"]); ?>" <?php echo $khoasdt; ?>
                                       placeholder="090xxxxxxx">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-semibold mb-0">Địa chỉ nhận hàng <span class="text-danger">*</span></label>
                            <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none" id="btn-toggle-manual-dc" style="color: var(--luxury-gold-dark); font-size: 0.8rem;">
                                <i class="bi bi-pencil-square"></i> Nhập trực tiếp
                            </button>
                        </div>

                        <div id="dia-chi-fallback-notice" class="alert alert-warning py-2 px-3 small mb-2 d-none" style="font-size: 0.8rem; background: #fffbeb; border-color: #fde68a; color: #92400e;">
                            <i class="bi bi-info-circle me-1"></i> Không thể kết nối danh mục Tỉnh/Thành trực tuyến. Bạn có thể nhập trực tiếp địa chỉ bên dưới.
                        </div>

                        <div id="box-dropdown-diachi" class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Tỉnh / Thành phố <span class="text-danger">*</span></label>
                                <select id="ddl-tinh" class="form-select form-select-sm">
                                    <option value="">-- Chọn Tỉnh / Thành --</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Quận / Huyện <span class="text-danger">*</span></label>
                                <select id="ddl-huyen" class="form-select form-select-sm">
                                    <option value="">-- Chọn Quận / Huyện --</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Phường / Xã <span class="text-danger">*</span></label>
                                <select id="ddl-xa" class="form-select form-select-sm">
                                    <option value="">-- Chọn Phường / Xã --</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" id="lbl-diachi-chitiet">Số nhà, tên đường cụ thể <span class="text-danger">*</span></label>
                            <input type="text" id="txt-diachi-chitiet" class="form-control" placeholder="Ví dụ: 123 Lê Lợi, Tòa nhà Bitexco..." required
                                   value="<?php echo h($thongtin["diachi"]); ?>">
                            <input type="hidden" id="txt-diachi-full" name="txtdiachi" value="<?php echo h($thongtin["diachi"]); ?>">
                        </div>

                        <div class="mb-3 p-3 rounded" style="background: #faf8f5; border: 1px dashed var(--luxury-gold, #c5a880);">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label small fw-bold mb-0" style="color: var(--luxury-black); letter-spacing: 0.03em;">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Định vị vị trí giao hàng thực tế (GPS)
                                </label>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="btn-lay-gps-hientai" style="font-size: 0.75rem; border-color: var(--luxury-gold); color: var(--luxury-gold-dark);">
                                    <i class="bi bi-crosshair me-1"></i> Lấy GPS hiện tại
                                </button>
                            </div>
                            <div class="input-group input-group-sm mb-2">
                                <span class="input-group-text bg-white" style="font-size: 0.8rem; color: #6b7280;"><i class="bi bi-pin-map"></i></span>
                                <input type="text" id="txt-toado-display" class="form-control bg-white" readonly placeholder="Tọa độ GPS sẽ tự động cập nhật khi bạn chọn địa chỉ..." style="font-size: 0.8rem;" value="">
                                <input type="hidden" id="txt-toado" name="txttoado" value="">
                            </div>
                            <div id="checkoutMiniMap" style="height: 190px; width: 100%; border-radius: 6px; border: 1px solid var(--luxury-border, #e6dfd5); z-index: 1;"></div>
                            <div class="form-text mt-1" style="font-size: 0.72rem; color: #78716c;">
                                <i class="bi bi-info-circle me-1"></i> Bạn có thể bấm trực tiếp lên bản đồ hoặc kéo ghim đỏ để chọn vị trí giao hàng chính xác.
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Ghi chú cho đơn hàng</label>
                            <input type="text" class="form-control" name="txtghichu" maxlength="100"
                                   placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao..."
                                   value="<?php echo h($thongtin["ghichu"]); ?>">
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="card-title mb-0 fw-bold" style="color: var(--luxury-black); font-size: 0.95rem;">
                            <i class="bi bi-credit-card me-1 text-muted"></i> 2. PHƯƠNG THỨC THANH TOÁN
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <label class="p-3 rounded border d-flex align-items-center justify-content-between" 
                                   id="box_cod" 
                                   style="cursor: pointer; transition: all 0.25s ease; border-color: var(--luxury-gold, #c5a880) !important; background: #faf8f5;">
                                <div class="d-flex align-items-center gap-3">
                                    <input class="form-check-input mt-0" type="radio" name="optphuongthuc" id="pt_cod" value="cod" checked 
                                           onchange="doiPhuongThuc();" style="cursor: pointer;">
                                    <div>
                                        <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                            <i class="bi bi-cash-stack fs-5" style="color: var(--luxury-gold-dark);"></i>
                                            <span>Thanh toán tiền mặt khi nhận hàng (COD)</span>
                                        </div>
                                        <div class="text-muted small mt-1">Quý khách thanh toán bằng tiền mặt trực tiếp cho bưu tá khi nhận và kiểm tra gói hàng.</div>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark border px-2 py-1 ms-2">Tiền mặt</span>
                            </label>

                            <label class="p-3 rounded border d-flex align-items-center justify-content-between" 
                                   id="box_vnpay" 
                                   style="cursor: pointer; transition: all 0.25s ease; border-color: var(--luxury-border, #e6dfd5); background: #ffffff;">
                                <div class="d-flex align-items-center gap-3">
                                    <input class="form-check-input mt-0" type="radio" name="optphuongthuc" id="pt_vnpay" value="vnpay" 
                                           onchange="doiPhuongThuc();" style="cursor: pointer;">
                                    <div>
                                        <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                            <img src="https://sandbox.vnpay.vn/paymentv2/Images/brands/logo.svg" alt="VNPAY" style="height: 18px; object-fit: contain;" onerror="this.style.display='none';">
                                            <span>Cổng thanh toán điện tử VNPAY (Sandbox)</span>
                                        </div>
                                        <div class="text-muted small mt-1">Hỗ trợ quét mã VNPAY-QR, Thẻ ATM nội địa Napas hoặc Thẻ quốc tế Visa/Mastercard.</div>
                                    </div>
                                </div>
                                <span class="badge px-2 py-1 ms-2" style="background: rgba(197, 168, 128, 0.2); color: var(--luxury-gold-dark); border: 1px solid rgba(197, 168, 128, 0.4);">
                                    VNPAY Test
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between pt-2">
                    <a href="index.php?action=giohang" class="btn btn-outline-dark px-3 py-2 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-arrow-left"></i> Quay lại giỏ hàng
                    </a>
                    <button type="submit" class="btn btn-luxury-search px-4 py-2 fw-semibold" id="btndat">
                        Xác nhận đặt hàng (COD)
                    </button>
                </div>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0 position-sticky" style="top: 20px; border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold" style="color: var(--luxury-black); font-size: 0.95rem;">
                        <i class="bi bi-bag-check me-1 text-muted"></i> TÓM TẮT ĐƠN HÀNG (<?php echo count($giohang) + count($giohangset); ?> SẢN PHẨM)
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="p-3" style="max-height: 300px; overflow-y: auto;">
                        <?php foreach ($giohang as $g): ?>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?php echo h($g["tenchai"]); ?></div>
                                    <div class="text-muted small">
                                        <?php echo (!empty($g["dungtichchai"]) && (float)$g["dungtich"] == (float)$g["dungtichchai"]) ? "Chai gốc full" : "Mẫu chiết"; ?> 
                                        <?php echo ml($g["dungtich"]); ?>ml × <?php echo (int)$g["soluong"]; ?>
                                    </div>
                                </div>
                                <span class="fw-semibold text-dark"><?php echo tien($g["thanhtien"]); ?></span>
                            </div>
                        <?php endforeach; ?>
                        <?php foreach ($giohangset as $s): ?>
                            <div class="py-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <span class="badge bg-dark mb-1" style="font-size: 0.62rem; color: var(--luxury-gold-light);">DISCOVERY SET -<?php echo (int)$s["phantramgiam"]; ?>%</span>
                                        <div class="fw-bold text-dark" style="font-size: 0.88rem;">
                                            <?php echo h($s["tenhop"]); ?> (<?php echo ml($s["dungtich"]); ?>ml) × <?php echo (int)$s["soluong"]; ?>
                                        </div>
                                        <?php if ($s["tenkhach"] !== ""): ?>
                                            <div class="small" style="font-size: 0.72rem; color: var(--luxury-gold-dark);">Khắc: <?php echo h($s["tenkhach"]); ?></div>
                                        <?php endif; ?>
                                        <div class="text-muted" style="font-size: 0.7rem;">
                                            <?php
                                            $names = array_map(function($x) { return $x["tenchai"]; }, $s["items"]);
                                            echo h(implode(" · ", $names));
                                            ?>
                                        </div>
                                    </div>
                                    <span class="fw-semibold text-dark flex-shrink-0"><?php echo tien($s["thanhtien"]); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="p-3 bg-white border-top border-bottom">
                        <label class="form-label small fw-bold text-uppercase mb-1" style="letter-spacing: 0.05em; font-size: 0.72rem; color: var(--luxury-black);">
                            <i class="bi bi-tag-fill text-warning me-1"></i> Ưu đãi &amp; Mã giảm giá
                        </label>
                        <div class="input-group">
                            <input type="text" id="txtvoucher_input" class="form-control" placeholder="Nhập mã voucher (VD: TVNWELCOME)" style="text-transform: uppercase; font-family: var(--font-sans); font-weight: bold; font-size: 0.85rem; border-color: var(--luxury-border);">
                            <button type="button" class="btn btn-luxury-search px-3 fw-bold" id="btn_apply_voucher" style="font-size: 0.82rem;">
                                Áp dụng
                            </button>
                        </div>
                        <div id="voucher_msg" class="small mt-2" style="display: none;"></div>
                    </div>
                    <div class="p-3 bg-light">
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Tổng tiền hàng:</span>
                            <span class="fw-semibold text-dark"><?php echo tien($tientam); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Phí vận chuyển:</span>
                            <span>
                                <?php if ($phiship == 0): ?>
                                    <span class="badge bg-success">Miễn phí ship</span>
                                <?php else: ?>
                                    <span class="fw-semibold text-dark"><?php echo tien($phiship); ?></span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div id="row_voucher" class="d-flex justify-content-between mb-2 small text-success" style="display: none !important;">
                            <span><i class="bi bi-check-circle-fill me-1"></i>Voucher giảm giá (<strong id="applied_voucher_code"></strong>):</span>
                            <span class="fw-bold" id="applied_voucher_amount">-0đ</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="fw-bold text-dark" style="font-family: var(--font-serif); font-size: 1.05rem;">Tổng thanh toán:</span>
                            <span class="fw-bold fs-4" id="box_tongthanhtoan" style="color: var(--luxury-gold-dark); font-family: var(--font-serif);">
                                <?php echo tien($tongcong); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-footer small text-muted bg-white p-3 border-top">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success fs-5"></i>
                        <span>Cam kết 100% nước hoa chính hãng. Quý khách được đồng kiểm trước khi thanh toán.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const API_BASE = 'https://provinces.open-api.vn/api';
const ddlTinh = document.getElementById('ddl-tinh');
const ddlHuyen = document.getElementById('ddl-huyen');
const ddlXa = document.getElementById('ddl-xa');
const txtChiTiet = document.getElementById('txt-diachi-chitiet');
const txtFull = document.getElementById('txt-diachi-full');
const btnToggleManual = document.getElementById('btn-toggle-manual-dc');
const boxDropdownDiaChi = document.getElementById('box-dropdown-diachi');
const fallbackNotice = document.getElementById('dia-chi-fallback-notice');
const lblChiTiet = document.getElementById('lbl-diachi-chitiet');

function switchManualMode(isManual) {
    if (!boxDropdownDiaChi) return;
    if (isManual) {
        boxDropdownDiaChi.classList.add('d-none');
        if (btnToggleManual) btnToggleManual.innerHTML = '<i class="bi bi-list-ul"></i> Chọn theo danh mục';
        if (lblChiTiet) lblChiTiet.innerHTML = 'Địa chỉ nhận hàng chi tiết <span class="text-danger">*</span>';
        if (txtChiTiet) txtChiTiet.placeholder = 'Ví dụ: 123 Lê Lợi, P. Bến Nghé, Quận 1, TP. Hồ Chí Minh';
    } else {
        boxDropdownDiaChi.classList.remove('d-none');
        if (btnToggleManual) btnToggleManual.innerHTML = '<i class="bi bi-pencil-square"></i> Nhập trực tiếp';
        if (lblChiTiet) lblChiTiet.innerHTML = 'Số nhà, tên đường cụ thể <span class="text-danger">*</span>';
        if (txtChiTiet) txtChiTiet.placeholder = 'Ví dụ: 123 Lê Lợi, Tòa nhà Bitexco...';
    }
    capNhatDiaChiFull();
}

if (btnToggleManual) {
    btnToggleManual.addEventListener('click', function() {
        const isCurrentlyHidden = boxDropdownDiaChi && boxDropdownDiaChi.classList.contains('d-none');
        switchManualMode(!isCurrentlyHidden);
    });
}

async function loadTinh() {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), 3500);
    try {
        const res = await fetch(`${API_BASE}/?depth=1`, { signal: controller.signal });
        clearTimeout(timer);
        if (!res.ok) throw new Error('API failed');
        const data = await res.json();
        data.sort((a, b) => a.name.localeCompare(b.name, 'vi'));
        data.forEach(t => {
            let opt = document.createElement('option');
            opt.value = t.code;
            opt.dataset.name = t.name;
            opt.textContent = t.name;
            ddlTinh.appendChild(opt);
        });
    } catch (e) {
        if (fallbackNotice) fallbackNotice.classList.remove('d-none');
        switchManualMode(true);
    }
}
loadTinh();

if (ddlTinh) {
    ddlTinh.addEventListener('change', async function() {
        const code = this.value;
        ddlHuyen.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';
        ddlXa.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
        capNhatDiaChiFull();
        if (!code) return;
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 3500);
        try {
            const res = await fetch(`${API_BASE}/p/${code}?depth=2`, { signal: controller.signal });
            clearTimeout(timer);
            if (!res.ok) throw new Error('API failed');
            const data = await res.json();
            (data.districts || []).forEach(d => {
                let opt = document.createElement('option');
                opt.value = d.code;
                opt.dataset.name = d.name;
                opt.textContent = d.name;
                ddlHuyen.appendChild(opt);
            });
        } catch (e) {
            if (fallbackNotice) fallbackNotice.classList.remove('d-none');
        }
    });
}

if (ddlHuyen) {
    ddlHuyen.addEventListener('change', async function() {
        const code = this.value;
        ddlXa.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
        capNhatDiaChiFull();
        if (!code) return;
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 3500);
        try {
            const res = await fetch(`${API_BASE}/d/${code}?depth=2`, { signal: controller.signal });
            clearTimeout(timer);
            if (!res.ok) throw new Error('API failed');
            const data = await res.json();
            (data.wards || []).forEach(w => {
                let opt = document.createElement('option');
                opt.value = w.code;
                opt.dataset.name = w.name;
                opt.textContent = w.name;
                ddlXa.appendChild(opt);
            });
        } catch (e) {
            if (fallbackNotice) fallbackNotice.classList.remove('d-none');
        }
    });
}

if (ddlXa) ddlXa.addEventListener('change', capNhatDiaChiFull);
if (txtChiTiet) txtChiTiet.addEventListener('input', capNhatDiaChiFull);

function capNhatDiaChiFull() {
    const isManual = boxDropdownDiaChi && boxDropdownDiaChi.classList.contains('d-none');
    const ct = txtChiTiet ? txtChiTiet.value.trim() : '';
    if (isManual || !ddlTinh || !ddlTinh.value) {
        if (txtFull) txtFull.value = ct;
        lookupAddressCoords(ct);
        return;
    }
    const t = ddlTinh.options[ddlTinh.selectedIndex]?.dataset.name || '';
    const h = ddlHuyen && ddlHuyen.options[ddlHuyen.selectedIndex]?.dataset.name || '';
    const x = ddlXa && ddlXa.options[ddlXa.selectedIndex]?.dataset.name || '';
    let parts = [ct, x, h, t].filter(p => p !== '');
    const fullStr = parts.join(', ');
    if (txtFull) txtFull.value = fullStr;
    lookupAddressCoords(fullStr);
}

function chonDiaChiCu(btn) {
    const dc = btn.innerText.replace('📍', '').trim();
    if (txtChiTiet) txtChiTiet.value = dc;
    if (txtFull) txtFull.value = dc;
    if (ddlTinh) ddlTinh.value = '';
    if (ddlHuyen) ddlHuyen.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';
    if (ddlXa) ddlXa.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
    switchManualMode(true);
    lookupAddressCoords(dc);
}

const PROV_COORDS = {
    "cà mau": [9.1768, 105.1524],
    "ngọc hiển": [8.7300, 105.0300],
    "tam giang": [8.7300, 105.0300],
    "năm căn": [8.7450, 105.0180],
    "đầm dơi": [9.0000, 105.2000],
    "thới bình": [9.3800, 105.0800],
    "u minh": [9.3500, 104.9300],
    "cái nước": [9.0100, 105.0300],
    "phú tân": [8.9300, 104.9500],
    "bạc liêu": [9.2941, 105.7278],
    "giá rai": [9.2300, 105.4200],
    "sóc trăng": [9.6033, 105.9800],
    "kiên giang": [10.0125, 105.0809],
    "rạch giá": [10.0125, 105.0809],
    "hà tiên": [10.3833, 104.4833],
    "phú quốc": [10.2899, 103.9840],
    "an giang": [10.3833, 105.4333],
    "long xuyên": [10.3385, 105.4635],
    "châu đốc": [10.7000, 105.1167],
    "mỹ thới": [10.3385, 105.4635],
    "cần thơ": [10.0452, 105.7469],
    "ninh kiều": [10.0333, 105.7833],
    "hậu giang": [9.7844, 105.4701],
    "vị thanh": [9.7844, 105.4701],
    "đồng tháp": [10.4578, 105.6331],
    "cao lãnh": [10.4578, 105.6331],
    "sa đéc": [10.2947, 105.7594],
    "vĩnh long": [10.2537, 105.9722],
    "bến tre": [10.2415, 106.3759],
    "tiền giang": [10.3600, 106.3600],
    "mỹ tho": [10.3600, 106.3600],
    "trà vinh": [9.9347, 106.3455],
    "hồ chí minh": [10.8231, 106.6297],
    "sài gòn": [10.8231, 106.6297],
    "quận 1": [10.7769, 106.7009],
    "bình dương": [11.1601, 106.6576],
    "thủ dầu một": [10.9805, 106.6519],
    "đồng nai": [10.9574, 106.8427],
    "biên hòa": [10.9574, 106.8427],
    "bà rịa": [10.4966, 107.1685],
    "vũng tàu": [10.3460, 107.0843],
    "tây ninh": [11.3103, 106.0983],
    "bình phước": [11.5333, 106.8833],
    "đồng xoài": [11.5333, 106.8833],
    "long an": [10.5360, 106.4134],
    "tân an": [10.5360, 106.4134],
    "lâm đồng": [11.9404, 108.4583],
    "đà lạt": [11.9404, 108.4583],
    "bảo lộc": [11.5478, 107.8083],
    "đắk lắk": [12.6667, 108.0500],
    "buôn ma thuột": [12.6667, 108.0500],
    "đắk nông": [12.0000, 107.6833],
    "gia lai": [13.9833, 108.0000],
    "pleiku": [13.9833, 108.0000],
    "kon tum": [14.3500, 108.0000],
    "khánh hòa": [12.2388, 109.1967],
    "nha trang": [12.2388, 109.1967],
    "cam ranh": [11.9214, 109.1591],
    "ninh thuận": [11.5667, 108.9833],
    "phan rang": [11.5667, 108.9833],
    "bình thuận": [10.9333, 108.1000],
    "phan thiết": [10.9333, 108.1000],
    "phú yên": [13.0882, 109.3074],
    "tuy hòa": [13.0882, 109.3074],
    "bình định": [13.7830, 109.2197],
    "quy nhơn": [13.7830, 109.2197],
    "quảng ngãi": [15.1205, 108.7923],
    "quảng nam": [15.5647, 108.4800],
    "tam kỳ": [15.5647, 108.4800],
    "hội an": [15.8801, 108.3380],
    "đà nẵng": [16.0544, 108.2022],
    "hải châu": [16.0544, 108.2022],
    "thừa thiên huế": [16.4637, 107.5909],
    "huế": [16.4637, 107.5909],
    "quảng trị": [16.7500, 107.1833],
    "đông hà": [16.8167, 107.1000],
    "quảng bình": [17.4687, 106.6225],
    "đồng hới": [17.4687, 106.6225],
    "hà tĩnh": [18.3429, 105.9057],
    "nghệ an": [18.6796, 105.6813],
    "vinh": [18.6796, 105.6813],
    "thanh hóa": [19.8067, 105.7852],
    "ninh bình": [20.2506, 105.9745],
    "nam định": [20.4344, 106.1685],
    "thái bình": [20.4463, 106.3366],
    "hà nam": [20.5453, 105.9122],
    "phủ lý": [20.5453, 105.9122],
    "hưng yên": [20.6560, 106.0513],
    "hải dương": [20.9373, 106.3146],
    "hải phòng": [20.8449, 106.6881],
    "hà nội": [21.0285, 105.8542],
    "hoàn kiếm": [21.0285, 105.8542],
    "ba đình": [21.0341, 105.8239],
    "bắc ninh": [21.1861, 106.0763],
    "bắc giang": [21.2731, 106.1946],
    "vĩnh phúc": [21.3089, 105.6049],
    "vĩnh yên": [21.3089, 105.6049],
    "phú thọ": [21.3228, 105.2280],
    "việt trì": [21.3228, 105.2280],
    "quảng ninh": [20.9505, 107.0734],
    "hạ long": [20.9505, 107.0734],
    "lạng sơn": [21.8537, 106.7615],
    "cao bằng": [22.6657, 106.2573],
    "bắc kạn": [22.1471, 105.8348],
    "thái nguyên": [21.5928, 105.8442],
    "tuyên quang": [21.8236, 105.2140],
    "hà giang": [22.8233, 104.9839],
    "lào cai": [22.4856, 103.9707],
    "sa pa": [22.3364, 103.8438],
    "yên bái": [21.7168, 104.9113],
    "sơn la": [21.3283, 103.9148],
    "hòa bình": [20.8172, 105.3376],
    "điện biên": [21.3860, 103.0233],
    "lai châu": [22.3964, 103.4682]
};

let miniMap = null;
let miniMarker = null;

function initMiniMap() {
    const el = document.getElementById('checkoutMiniMap');
    if (!el || typeof L === 'undefined') return;

    let initLat = 10.3385;
    let initLng = 105.4635;
    let initZoom = 13;

    miniMap = L.map('checkoutMiniMap', {
        zoomControl: true,
        attributionControl: false
    }).setView([initLat, initLng], initZoom);

    L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20
    }).addTo(miniMap);

    const pinIcon = L.divIcon({
        className: 'custom-chk-pin',
        html: '<div style="background:#dc2626;color:#ffffff;padding:4px 8px;border-radius:14px;border:2px solid #ffffff;font-size:11px;font-weight:700;white-space:nowrap;box-shadow:0 3px 8px rgba(0,0,0,0.3);cursor:grab;"><i class="bi bi-geo-alt-fill me-1"></i>Vị trí nhận hàng</div>',
        iconSize: [120, 26],
        iconAnchor: [60, 13]
    });

    miniMarker = L.marker([initLat, initLng], {
        icon: pinIcon,
        draggable: true
    }).addTo(miniMap);

    function updateInputs(lat, lng) {
        const val = lat.toFixed(6) + ',' + lng.toFixed(6);
        const hid = document.getElementById('txt-toado');
        const dis = document.getElementById('txt-toado-display');
        if (hid) hid.value = val;
        if (dis) dis.value = val;
    }

    miniMarker.on('dragend', function() {
        const p = miniMarker.getLatLng();
        updateInputs(p.lat, p.lng);
    });

    miniMap.on('click', function(e) {
        miniMarker.setLatLng(e.latlng);
        updateInputs(e.latlng.lat, e.latlng.lng);
    });

    updateInputs(initLat, initLng);

    const btnGps = document.getElementById('btn-lay-gps-hientai');
    if (btnGps && navigator.geolocation) {
        btnGps.addEventListener('click', function() {
            btnGps.disabled = true;
            btnGps.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang lấy vị trí...';
            navigator.geolocation.getCurrentPosition(function(pos) {
                btnGps.disabled = false;
                btnGps.innerHTML = '<i class="bi bi-crosshair me-1"></i> Lấy GPS hiện tại';
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                miniMarker.setLatLng([lat, lng]);
                miniMap.setView([lat, lng], 16);
                updateInputs(lat, lng);
            }, function() {
                btnGps.disabled = false;
                btnGps.innerHTML = '<i class="bi bi-crosshair me-1"></i> Lấy GPS hiện tại';
                alert('Không thể xác định vị trí qua GPS. Bạn có thể chọn trực tiếp trên bản đồ.');
            }, { timeout: 8000, enableHighAccuracy: true });
        });
    }
}

let geoTimer = null;
function lookupAddressCoords(addr) {
    if (!miniMap || !miniMarker) return;
    const s = (addr || '').toLowerCase();
    let matched = null;
    for (let key in PROV_COORDS) {
        if (s.indexOf(key) !== -1) {
            matched = PROV_COORDS[key];
            break;
        }
    }
    if (matched) {
        miniMarker.setLatLng(matched);
        miniMap.setView(matched, 14);
        const hid = document.getElementById('txt-toado');
        const dis = document.getElementById('txt-toado-display');
        if (hid) hid.value = matched[0].toFixed(6) + ',' + matched[1].toFixed(6);
        if (dis) dis.value = matched[0].toFixed(6) + ',' + matched[1].toFixed(6);
    }

    clearTimeout(geoTimer);
    geoTimer = setTimeout(function() {
        const clean = (addr || '').replace(/(\d+[\/\-]\d+[\w]*)/g, '').trim();
        if (clean.length < 3) return;
        fetch('https://nominatim.openstreetmap.org/search?format=json&countrycodes=vn&limit=1&q=' + encodeURIComponent(clean))
            .then(res => res.json())
            .then(data => {
                if (data && data.length > 0 && data[0].lat && data[0].lon) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    miniMarker.setLatLng([lat, lon]);
                    miniMap.setView([lat, lon], 15);
                    const hid = document.getElementById('txt-toado');
                    const dis = document.getElementById('txt-toado-display');
                    if (hid) hid.value = lat.toFixed(6) + ',' + lon.toFixed(6);
                    if (dis) dis.value = lat.toFixed(6) + ',' + lon.toFixed(6);
                }
            })
            .catch(() => {});
    }, 600);
}

initMiniMap();
if (txtFull && txtFull.value) {
    lookupAddressCoords(txtFull.value);
}

function doiPhuongThuc() {
    let cod = document.getElementById("pt_cod") ? document.getElementById("pt_cod").checked : false;
    let vnpay = document.getElementById("pt_vnpay") ? document.getElementById("pt_vnpay").checked : false;
    let boxCod = document.getElementById("box_cod");
    let boxVnpay = document.getElementById("box_vnpay");
    let btn = document.getElementById("btndat");

    [boxCod, boxVnpay].forEach(b => {
        if (b) {
            b.style.borderColor = "var(--luxury-border, #e6dfd5)";
            b.style.background = "#ffffff";
        }
    });

    if (cod) {
        boxCod.style.borderColor = "var(--luxury-gold, #c5a880)";
        boxCod.style.background = "#faf8f5";
        btn.textContent = "Xác nhận đặt hàng (COD)";
    } else if (vnpay) {
        boxVnpay.style.borderColor = "var(--luxury-gold, #c5a880)";
        boxVnpay.style.background = "#faf8f5";
        btn.textContent = "Thanh toán ngay qua VNPAY";
    }
}

let currentTongCong = <?php echo (float)$tongcong; ?>;
let baseTienTam = <?php echo (float)$tientam; ?>;
let basePhiShip = <?php echo (float)$phiship; ?>;
let currentTienGiam = 0;

function apDungVoucher() {
    let code = document.getElementById("txtvoucher_input").value.trim().toUpperCase();
    let msgBox = document.getElementById("voucher_msg");
    let rowVoucher = document.getElementById("row_voucher");
    let hiddenInput = document.getElementById("hidden_txtvoucher");
    let btnApply = document.getElementById("btn_apply_voucher");

    if (!code) {
        msgBox.className = "small mt-2 text-danger";
        msgBox.textContent = "Vui lòng nhập mã khuyến mãi.";
        msgBox.style.display = "block";
        return;
    }

    btnApply.disabled = true;
    btnApply.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    fetch('index.php?action=kiemtravoucher&makm=' + encodeURIComponent(code))
        .then(res => res.json())
        .then(data => {
            btnApply.disabled = false;
            btnApply.textContent = "Áp dụng";
            if (data.hop_le) {
                currentTienGiam = parseFloat(data.tiengiam) || 0;
                currentTongCong = Math.max(0, baseTienTam + basePhiShip - currentTienGiam);
                hiddenInput.value = code;

                document.getElementById("applied_voucher_code").textContent = code;
                document.getElementById("applied_voucher_amount").textContent = "-" + currentTienGiam.toLocaleString('vi-VN') + "đ";
                rowVoucher.style.setProperty("display", "flex", "important");

                document.getElementById("box_tongthanhtoan").textContent = currentTongCong.toLocaleString('vi-VN') + "đ";

                msgBox.className = "small mt-2 text-success fw-semibold";
                msgBox.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> ' + (data.thong_bao || 'Áp dụng thành công!');
                msgBox.style.display = "block";
            } else {
                currentTienGiam = 0;
                currentTongCong = baseTienTam + basePhiShip;
                hiddenInput.value = "";
                rowVoucher.style.setProperty("display", "none", "important");
                document.getElementById("box_tongthanhtoan").textContent = currentTongCong.toLocaleString('vi-VN') + "đ";

                msgBox.className = "small mt-2 text-danger";
                msgBox.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i> ' + (data.thong_bao || 'Mã không hợp lệ.');
                msgBox.style.display = "block";
            }
        })
        .catch(err => {
            btnApply.disabled = false;
            btnApply.textContent = "Áp dụng";
            msgBox.className = "small mt-2 text-danger";
            msgBox.textContent = "Không thể kiểm tra mã vào lúc này, vui lòng thử lại.";
            msgBox.style.display = "block";
        });
}

if (document.getElementById("btn_apply_voucher")) {
    document.getElementById("btn_apply_voucher").addEventListener("click", apDungVoucher);
}
if (document.getElementById("txtvoucher_input")) {
    document.getElementById("txtvoucher_input").addEventListener("keypress", function(e) {
        if (e.key === "Enter") {
            e.preventDefault();
            apDungVoucher();
        }
    });
}

document.getElementById("fthanhtoan").addEventListener("submit", function () {
    capNhatDiaChiFull();
    let b = document.getElementById("btndat");
    b.disabled = true;
    b.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Đang chuyển hướng...';
});
</script>

<?php include("inc/bottom.php"); ?>
