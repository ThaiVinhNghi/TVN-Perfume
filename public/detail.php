<?php include("inc/top.php"); ?>

<div class="container mt-4">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item">
                <a href="index.php?action=group&thuonghieu=<?php echo $chai["thuonghieu_id"]; ?>"><?php echo h($chai["tenthuonghieu"]); ?></a>
            </li>
            <li class="breadcrumb-item active"><?php echo h($chai["tenchai"]); ?></li>
        </ol>
    </nav>

    <?php if ($thongbao != ""): ?>
        <div class="alert alert-success"><?php echo h($thongbao); ?></div>
    <?php endif; ?>
    <?php if ($loi != ""): ?>
        <div class="alert alert-danger"><?php echo h($loi); ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-5">
            <?php if ($chai["hinhanh"]): ?>
                <img src="../<?php echo h($chai["hinhanh"]); ?>" class="img-fluid rounded border w-100" alt="<?php echo h($chai["tenchai"]); ?>">
            <?php else: ?>
                <div class="border rounded bg-light text-muted d-flex align-items-center justify-content-center" style="height:360px">Chưa có ảnh</div>
            <?php endif; ?>
        </div>

        <div class="col-md-7">
            <span class="luxury-brand text-uppercase"><?php echo h($chai["tenthuonghieu"]); ?></span>
            <h1 class="h2 fw-medium mb-1 mt-1" style="font-family: var(--font-serif); color: var(--luxury-black);"><?php echo h($chai["tenchai"]); ?></h1>

            <div class="mb-3 d-flex align-items-center gap-2">
                <div class="text-warning small">
                    <?php
                    $diem = (float)($thongkedanhgia["diemtrungbinh"] ?? 5);
                    for ($s = 1; $s <= 5; $s++):
                    ?>
                        <i class="bi <?php echo $s <= round($diem) ? "bi-star-fill" : "bi-star"; ?>"></i>
                    <?php endfor; ?>
                </div>
                <span class="fw-bold small"><?php echo number_format($diem, 1); ?></span>
                <span class="text-muted small">(<?php echo (int)($thongkedanhgia["tongsodanhgia"] ?? 0); ?> đánh giá)</span>
                <a href="#danhgia" class="small text-muted text-decoration-none">· Đánh giá</a>
            </div>

            <div class="mb-3">
                <?php if ($chai["tennhomhuong"]): ?>
                    <a href="index.php?action=group&nhomhuong=<?php echo $chai["nhomhuong_id"]; ?>" class="badge rounded-pill text-decoration-none border" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-gold-dark); border-color: rgba(197, 168, 128, 0.3) !important;"><?php echo h($chai["tennhomhuong"]); ?></a>
                <?php endif; ?>
                <?php if ($chai["nongdo"]): ?>
                    <span class="badge bg-secondary"><?php echo h($chai["nongdo"]); ?></span>
                <?php endif; ?>
                <span class="badge bg-light text-dark border"><?php echo h($nhangioitinh[$chai["gioitinh"]] ?? ""); ?></span>
            </div>

            <?php if ($chai["huongdau"] || $chai["huonggiua"] || $chai["huongcuoi"]): ?>
                <table class="table table-sm w-auto">
                    <?php if ($chai["huongdau"]): ?><tr><th class="pe-4">Hương đầu</th><td><?php echo h($chai["huongdau"]); ?></td></tr><?php endif; ?>
                    <?php if ($chai["huonggiua"]): ?><tr><th class="pe-4">Hương giữa</th><td><?php echo h($chai["huonggiua"]); ?></td></tr><?php endif; ?>
                    <?php if ($chai["huongcuoi"]): ?><tr><th class="pe-4">Hương cuối</th><td><?php echo h($chai["huongcuoi"]); ?></td></tr><?php endif; ?>
                </table>
            <?php endif; ?>

            <?php if ($chai["mota"]): ?>
                <p><?php echo nl2br(h($chai["mota"])); ?></p>
            <?php endif; ?>

            <hr>

            <?php if (count($mauchiet) == 0): ?>
                <div class="alert alert-secondary">Sản phẩm này hiện đang cập nhật quy cách bán.</div>
            <?php else: ?>
                <?php
                $mauFull = null;
                $mauChietList = [];
                foreach ($mauchiet as $m) {
                    if ((float)$m["dungtich"] == (float)$chai["dungtichchai"]) {
                        $mauFull = $m;
                    } else {
                        $mauChietList[] = $m;
                    }
                }
                $dtChai = (float)$chai["dungtichchai"];
                $donGia1ml = $dtChai > 0 ? ((float)$chai["giavon"] / $dtChai) : 0;
                $giaGocSanPham = $mauFull ? $mauFull["giaban"] : $chai["giavon"];
                ?>
                <form method="post" action="index.php" id="formChovaogio">
                    <input type="hidden" name="action" value="chovaogio">
                    <input type="hidden" name="id" value="<?php echo $chai["id"]; ?>">

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div id="boxGiaGoc" class="p-3 rounded h-100 d-flex flex-column justify-content-between position-relative" 
                                 style="background: #faf8f5; border: 2px solid var(--luxury-gold-dark); cursor: pointer; transition: all 0.25s ease;"
                                 onclick="chonMuaFullbox()" title="Bấm để chọn mua nguyên chai Fullbox">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small text-uppercase tracking-wider text-muted fw-bold" style="font-size: 0.72rem;">1. Mua nguyên chai (Fullbox)</span>
                                        <span class="badge" id="badgeTrangThaiFull" style="background: var(--luxury-gold-dark); color: #121212; font-size: 0.72rem; font-weight: 700;">
                                            Chai gốc <?php echo ml($dtChai); ?> ml
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-2 mt-1">
                                        <span class="fs-2 fw-bold" id="giaGocCoDinh" style="color: var(--luxury-gold-dark); font-family: var(--font-sans); font-variant-numeric: tabular-nums;">
                                            <?php echo tien($giaGocSanPham); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="small text-muted mt-2 pt-2 border-top border-light d-flex justify-content-between align-items-center flex-wrap gap-1" style="font-size: 0.75rem;">
                                    <span><i class="bi bi-box-seam text-dark me-1"></i>Hộp nguyên seal chính hãng</span>
                                    <span class="text-secondary fw-semibold" id="lblFullClick">Bấm để chọn mua cả chai</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div id="boxGiaChiet" class="p-3 rounded h-100 d-flex flex-column justify-content-between" 
                                 style="background: linear-gradient(135deg, #1c1a17 0%, #121212 100%); border: 1.5px solid #44403c; transition: all 0.25s ease;">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small text-uppercase tracking-wider fw-bold" style="font-size: 0.72rem; color: var(--luxury-gold-light);">2. Giá mẫu chiết đã chọn</span>
                                        <span class="badge" id="badgeQuyCachChiet" style="background: #44403c; color: #d6d3d1; font-size: 0.72rem; font-weight: 700;">
                                            Chưa chọn chiết
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-2 mt-1">
                                        <span class="fs-2 fw-bold" id="giaChietHienThi" style="color: #78716c; font-family: var(--font-sans); font-variant-numeric: tabular-nums;">
                                            --
                                        </span>
                                    </div>
                                </div>
                                <div class="small mt-2 pt-2 border-top border-secondary text-truncate" id="congThucGiaChiet" style="font-size: 0.75rem; color: #d6d3d1;">
                                    Bấm chọn dung tích 2ml, 5ml, 10ml, 20ml bên dưới
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($mauFull): ?>
                        <?php $hetFull = (int)$mauFull["soluongco"] <= 0; ?>
                        <div class="mb-3">
                            <label class="form-label small text-uppercase tracking-wider fw-bold text-dark mb-2">
                                <i class="bi bi-box-seam me-1" style="color: var(--luxury-gold-dark);"></i> 1. Mua nguyên chai gốc (Full Box)
                            </label>
                            <div>
                                <input type="radio" class="btn-check" name="mauchiet" id="mau<?php echo $mauFull["id"]; ?>"
                                       value="<?php echo $mauFull["id"]; ?>"
                                       data-max="<?php echo (int)$mauFull["soluongco"]; ?>"
                                       data-price="<?php echo tien($mauFull["giaban"]); ?>"
                                       data-label="Nguyên chai Full-size"
                                       data-desc="Chai gốc nguyên seal chính hãng <?php echo ml($mauFull["dungtich"]); ?>ml"
                                       data-chiet="0"
                                       autocomplete="off" <?php echo $hetFull ? "disabled" : "checked"; ?>>
                                <label class="luxury-option-pill w-100" for="mau<?php echo $mauFull["id"]; ?>">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="text-dark d-block" style="font-size: 0.95rem;">
                                                Nguyên chai <?php echo ml($mauFull["dungtich"]); ?> ml
                                            </strong>
                                            <span class="small text-muted">Cam kết nguyên seal · Hộp full-box chính hãng</span>
                                        </div>
                                        <div class="text-end">
                                            <strong class="d-block fs-6" style="color: var(--luxury-gold-dark);">
                                                <?php echo tien($mauFull["giaban"]); ?>
                                            </strong>
                                            <?php if ($hetFull): ?>
                                                <span class="badge bg-secondary" style="font-size: 0.68rem;">Đã mở chiết</span>
                                            <?php else: ?>
                                                <span class="badge" style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:0.68rem;">Còn hàng nguyên seal</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (count($mauChietList) > 0): ?>
                        <div class="mb-4">
                            <label class="form-label small text-uppercase tracking-wider fw-bold text-dark mb-2">
                                <i class="bi bi-droplet-half me-1" style="color: var(--luxury-gold-dark);"></i> 2. Mẫu chiết tiêu chuẩn TVN Perfume (2ml · 5ml · 10ml · 20ml)
                            </label>
                            <div class="row g-2">
                                <?php $coDefault = false; ?>
                                <?php foreach ($mauChietList as $m): ?>
                                    <?php
                                    $het = (int)$m["soluongco"] <= 0;
                                    $dt = (float)$m["dungtich"];
                                    $voTien = $dt == 2 ? 3000 : ($dt == 5 ? 5000 : ($dt == 10 ? 7000 : 10000));
                                    ?>
                                    <div class="col-6 col-md-3">
                                        <input type="radio" class="btn-check" name="mauchiet" id="mau<?php echo $m["id"]; ?>"
                                               value="<?php echo $m["id"]; ?>"
                                               data-max="<?php echo (int)$m["soluongco"]; ?>"
                                               data-price="<?php echo tien($m["giaban"]); ?>"
                                               data-label="Mẫu chiết <?php echo ml($dt); ?>ml"
                                               data-desc="Giá chiết = (<?php echo tien($donGia1ml); ?> × <?php echo ml($dt); ?>ml) + Vỏ chiết vô trùng (<?php echo tien($voTien); ?>)"
                                               data-chiet="1"
                                               autocomplete="off" <?php echo $het ? "disabled" : ""; ?>
                                               <?php if ((!$mauFull || $hetFull) && !$coDefault && !$het) { echo "checked"; $coDefault = true; } ?>>
                                        <label class="luxury-option-pill text-center h-100 p-2 d-flex flex-column justify-content-between" for="mau<?php echo $m["id"]; ?>">
                                            <div>
                                                <div class="fw-bold" style="font-size: 0.95rem; color: var(--luxury-black);">
                                                    Chiết <?php echo ml($dt); ?> ml
                                                </div>
                                                <div class="fw-bold mt-1" style="color: var(--luxury-gold-dark); font-size: 0.95rem;">
                                                    <?php echo tien($m["giaban"]); ?>
                                                </div>
                                                <div class="text-muted" style="font-size: 0.68rem;">+ Vỏ chai vô trùng</div>
                                            </div>
                                            <div class="mt-2 pt-1 border-top border-light">
                                                <?php if ($het): ?>
                                                    <span class="badge bg-danger" style="font-size: 0.65rem;">Hết dung dịch</span>
                                                <?php elseif ((int)$m["soluongco"] <= 5): ?>
                                                    <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">Chỉ còn <?php echo (int)$m["soluongco"]; ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted" style="font-size: 0.68rem;">Còn <?php echo (int)$m["soluongco"]; ?> mẫu</span>
                                                <?php endif; ?>
                                            </div>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row g-2 align-items-end mt-2">
                        <div class="col-4 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1" for="soluong">Số lượng</label>
                            <input type="number" class="form-control text-center" name="soluong" id="soluong" value="1" min="1" required style="height: 44px; font-weight: 600;">
                        </div>
                        <div class="col-8 col-md-6">
                            <button class="btn btn-luxury-search w-100 py-2 d-flex align-items-center justify-content-center gap-2" id="btnChovaogio" style="height: 44px;">
                                <i class="bi bi-bag-plus fs-5"></i> <span>Thêm vào giỏ hàng</span>
                            </button>
                        </div>
                    </div>
                </form>

                <div class="modal fade" id="modalThemGio" tabindex="-1" aria-labelledby="modalThemGioLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow border-0">
                            <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title" id="modalThemGioLabel"><i class="bi bi-check-circle text-success"></i> Đã thêm vào giỏ hàng</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                            </div>
                            <div class="modal-body text-center py-4">
                                <i class="bi bi-cart-check" style="font-size: 3rem; color: var(--luxury-gold-dark);"></i>
                                <h5 class="mt-3">Thêm sản phẩm vào giỏ thành công!</h5>
                                <p class="text-muted mb-0">Sản phẩm đã được đưa vào giỏ hàng của bạn. Bạn có thể kiểm tra giỏ hoặc tiếp tục chọn thêm mẫu khác.</p>
                            </div>
                            <div class="modal-footer justify-content-center bg-light">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tiếp tục chọn mua</button>
                                <a href="index.php?action=giohang" class="btn btn-dark"><i class="bi bi-cart3 me-1"></i> Xem giỏ hàng</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
                    <div id="toastThemGio" class="toast align-items-center text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="background: linear-gradient(135deg, #1f1d1a 0%, #121212 100%); border-left: 4px solid var(--luxury-gold-dark, #c5a880) !important; border-radius: 8px;">
                        <div class="d-flex p-3">
                            <div class="me-3 fs-3" style="color: var(--luxury-gold-dark, #c5a880);">
                                <i class="bi bi-bag-check-fill"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <strong class="text-white" style="font-family: var(--font-serif); font-size: 1rem;">Đã thêm vào giỏ hàng</strong>
                                    <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="toast" aria-label="Close" style="font-size: 0.75rem;"></button>
                                </div>
                                <div class="text-light small mt-1" id="toastTenSp"><?php echo h($chai["tenchai"]); ?></div>
                                <div class="small mt-1" style="color: var(--luxury-gold-light, #e3c498);" id="toastChiTiet"></div>
                                <div class="mt-2 pt-1 border-top border-secondary">
                                    <a href="index.php?action=giohang" class="btn btn-sm text-dark fw-bold px-3 py-1" style="background: var(--luxury-gold-dark, #c5a880); font-size: 0.75rem; border-radius: 4px;">
                                        <i class="bi bi-cart3 me-1"></i> Xem giỏ hàng
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                (function () {
                    var qty = document.getElementById("soluong");
                    var boxGiaGoc = document.getElementById("boxGiaGoc");
                    var badgeTrangThaiFull = document.getElementById("badgeTrangThaiFull");
                    var lblFullClick = document.getElementById("lblFullClick");
                    var boxGiaChiet = document.getElementById("boxGiaChiet");
                    var giaChietHienThi = document.getElementById("giaChietHienThi");
                    var badgeQuyCachChiet = document.getElementById("badgeQuyCachChiet");
                    var congThucGiaChiet = document.getElementById("congThucGiaChiet");
                    var btnThem = document.getElementById("btnChovaogio");

                    window.chonMuaFullbox = function () {
                        var fullRadio = document.querySelector('input[name="mauchiet"][data-chiet="0"]:not([disabled])');
                        if (fullRadio) {
                            fullRadio.checked = true;
                            capnhat(fullRadio);
                        }
                    };

                    function capnhat(r) {
                        if (!r) return;
                        var max = parseInt(r.getAttribute("data-max"), 10) || 0;
                        qty.max = max;
                        if (parseInt(qty.value, 10) > max) { qty.value = Math.max(1, max); }
                        var isChiet = r.getAttribute("data-chiet") === "1";
                        if (isChiet) {
                            if (boxGiaGoc) {
                                boxGiaGoc.style.border = "1.5px solid rgba(197, 168, 128, 0.35)";
                                boxGiaGoc.style.background = "#faf8f5";
                                boxGiaGoc.style.boxShadow = "none";
                            }
                            if (badgeTrangThaiFull) {
                                badgeTrangThaiFull.textContent = "Chai gốc <?php echo ml($dtChai); ?> ml";
                                badgeTrangThaiFull.style.background = "var(--luxury-black)";
                                badgeTrangThaiFull.style.color = "var(--luxury-gold-light)";
                            }
                            if (lblFullClick) {
                                lblFullClick.textContent = "Bấm để chọn mua cả chai";
                            }
                            if (boxGiaChiet) {
                                boxGiaChiet.style.border = "2px solid var(--luxury-gold-dark)";
                                boxGiaChiet.style.boxShadow = "0 4px 15px rgba(197, 168, 128, 0.25)";
                            }
                            if (badgeQuyCachChiet) {
                                badgeQuyCachChiet.textContent = "✓ Đang chọn " + (r.getAttribute("data-label") || "");
                                badgeQuyCachChiet.style.background = "var(--luxury-gold-dark)";
                                badgeQuyCachChiet.style.color = "#121212";
                            }
                            if (giaChietHienThi && r.getAttribute("data-price")) {
                                giaChietHienThi.textContent = r.getAttribute("data-price");
                                giaChietHienThi.style.color = "var(--luxury-gold-light)";
                            }
                            if (congThucGiaChiet && r.getAttribute("data-desc")) {
                                congThucGiaChiet.textContent = r.getAttribute("data-desc");
                            }
                        } else {
                            if (boxGiaGoc) {
                                boxGiaGoc.style.border = "2px solid var(--luxury-gold-dark)";
                                boxGiaGoc.style.background = "#fffdfa";
                                boxGiaGoc.style.boxShadow = "0 4px 15px rgba(197, 168, 128, 0.25)";
                            }
                            if (badgeTrangThaiFull) {
                                badgeTrangThaiFull.textContent = "✓ Đang chọn mua Fullbox";
                                badgeTrangThaiFull.style.background = "var(--luxury-gold-dark)";
                                badgeTrangThaiFull.style.color = "#121212";
                            }
                            if (lblFullClick) {
                                lblFullClick.textContent = "Đang chọn mua nguyên chai";
                            }
                            if (boxGiaChiet) {
                                boxGiaChiet.style.border = "1.5px solid #44403c";
                                boxGiaChiet.style.boxShadow = "none";
                            }
                            if (badgeQuyCachChiet) {
                                badgeQuyCachChiet.textContent = "Chưa chọn chiết";
                                badgeQuyCachChiet.style.background = "#44403c";
                                badgeQuyCachChiet.style.color = "#d6d3d1";
                            }
                            if (giaChietHienThi) {
                                giaChietHienThi.textContent = "--";
                                giaChietHienThi.style.color = "#78716c";
                            }
                            if (congThucGiaChiet) {
                                congThucGiaChiet.textContent = "Bấm chọn mẫu chiết 2ml, 5ml, 10ml, 20ml bên dưới để xem giá chiết";
                            }
                        }
                        if (btnThem) {
                            if (max <= 0) {
                                btnThem.disabled = true;
                                btnThem.querySelector("span").textContent = "Tạm hết hàng";
                            } else {
                                btnThem.disabled = false;
                                var tenQuyCach = r.getAttribute("data-label") || "sản phẩm";
                                btnThem.querySelector("span").textContent = "Thêm vào giỏ (" + tenQuyCach + ")";
                            }
                        }
                    }

                    var radios = document.querySelectorAll('input[name="mauchiet"]');
                    var activeChecked = null;
                    for (var i = 0; i < radios.length; i++) {
                        radios[i].addEventListener("change", function () { capnhat(this); });
                        if (radios[i].checked && !radios[i].disabled) {
                            activeChecked = radios[i];
                        }
                    }
                    if (!activeChecked) {
                        for (var i = 0; i < radios.length; i++) {
                            if (!radios[i].disabled) {
                                radios[i].checked = true;
                                activeChecked = radios[i];
                                break;
                            }
                        }
                    }
                    if (activeChecked) {
                        capnhat(activeChecked);
                    }

                    var form = document.getElementById("formChovaogio");
                    if (form) {
                        form.addEventListener("submit", function (e) {
                            e.preventDefault();
                            var fd = new FormData(form);
                            fd.append("ajax", "1");
                            fetch("index.php", {
                                method: "POST",
                                body: fd
                            })
                            .then(function (res) { return res.json(); })
                            .then(function (data) {
                                if (data.status === "success") {
                                    var badge = document.getElementById("badge-giohang");
                                    if (badge) { badge.textContent = data.soluonggio; }
                                    var toastEl = document.getElementById("toastThemGio");
                                    if (toastEl) {
                                        var toastChiTiet = document.getElementById("toastChiTiet");
                                        var activeR = document.querySelector('input[name="mauchiet"]:checked');
                                        var label = activeR ? activeR.getAttribute("data-label") : "";
                                        if (toastChiTiet) {
                                            toastChiTiet.textContent = "Quy cách: " + label + " · Số lượng: " + qty.value;
                                        }
                                        var toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 4000 });
                                        toast.show();
                                    } else {
                                        var modalEl = document.getElementById("modalThemGio");
                                        if (modalEl) {
                                            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                                            modal.show();
                                        }
                                    }
                                } else {
                                    alert(data.message || "Có lỗi xảy ra khi thêm vào giỏ.");
                                }
                            })
                            .catch(function () {
                                form.submit();
                            });
                        });
                    }

                    <?php if (isset($_GET["themthanhcong"])): ?>
                    var toastEl = document.getElementById("toastThemGio");
                    if (toastEl) {
                        var toastChiTiet = document.getElementById("toastChiTiet");
                        if (toastChiTiet) { toastChiTiet.textContent = "Sản phẩm đã được cập nhật vào giỏ hàng."; }
                        var toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 4000 });
                        toast.show();
                    } else {
                        var modalEl = document.getElementById("modalThemGio");
                        if (modalEl) {
                            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                            modal.show();
                        }
                    }
                    <?php endif; ?>
                })();
                </script>
            <?php endif; ?>

            <div class="small text-muted mt-3">
                Mẫu chiết (decant) là lượng nhỏ được chiết ra từ chai gốc, phù hợp để dùng thử trước khi mua chai lớn.
            </div>
        </div>
    </div>

    <div class="card shadow-sm border my-5" id="danhgia" style="border-color: var(--luxury-border) !important;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <h5 class="fw-bold mb-0" style="font-family: var(--font-serif); color: var(--luxury-black);"><i class="bi bi-chat-square-quote me-1" style="color: var(--luxury-gold-dark);"></i> Đánh giá & Cảm nhận mùi hương</h5>
            <span class="badge bg-light text-dark border">
                <?php echo (int)($thongkedanhgia["tongsodanhgia"] ?? 0); ?> nhận xét
            </span>
        </div>
        <div class="card-body p-4">
            <?php if (isset($_GET["danhgiathanhcong"])): ?>
                <div class="alert alert-success border-0 rounded-0" style="background:#ecfdf5;color:#065f46"><i class="bi bi-check-circle"></i> Cảm ơn bạn đã gửi đánh giá cho chai nước hoa này!</div>
            <?php endif; ?>

            <?php if (!empty($_GET["loi_danhgia"])): ?>
                <div class="alert alert-danger border-0 rounded-0" style="background:#fef2f2;color:#991b1b;"><i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo h($_GET["loi_danhgia"]); ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-md-7">
                    <?php if (empty($danhsachdanhgia)): ?>
                        <div class="text-muted fst-italic py-3">Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên chia sẻ cảm nhận!</div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($danhsachdanhgia as $dgItem): ?>
                                <div class="border-bottom pb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong><?php echo h($dgItem["hoten"]); ?></strong>
                                        <small class="text-muted"><?php echo date("d/m/Y", strtotime($dgItem["ngay"])); ?></small>
                                    </div>
                                    <div class="mb-2 d-flex align-items-center gap-2">
                                        <div class="text-warning small">
                                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                                <i class="bi <?php echo $s <= (int)$dgItem["sosao"] ? "bi-star-fill" : "bi-star"; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <?php if (!empty($dgItem["do_bamtoa"])): ?>
                                            <span class="badge bg-light text-dark border small">Độ lưu hương: <?php echo h($dgItem["do_bamtoa"]); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="mb-0 text-secondary"><?php echo nl2br(h($dgItem["noidung"])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-5">
                    <?php if (!empty($quyenDanhGia["duoc_danhgia"])): ?>
                        <div class="card border-0 p-3" style="background: #faf8f5;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0" style="color: var(--luxury-black);"><i class="bi bi-pencil-square me-1" style="color: var(--luxury-gold-dark);"></i> Viết đánh giá của bạn</h6>
                                <?php if ($quyenDanhGia["lydo"] === "doihang_thanhcong"): ?>
                                    <span class="badge rounded-pill" style="background: rgba(197, 168, 128, 0.2); color: var(--luxury-gold-dark);"><i class="bi bi-arrow-repeat me-1"></i> Sản phẩm đổi mới</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill" style="background: #ecfdf5; color: #065f46;"><i class="bi bi-patch-check-fill me-1"></i> Đã mua hàng</span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($quyenDanhGia["da_danhgia"])): ?>
                                <div class="alert alert-success border-0 rounded-0 py-2 small mb-3" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-black); border-left: 3px solid var(--luxury-gold-dark) !important;">
                                    <i class="bi bi-check-circle-fill me-1" style="color: var(--luxury-gold-dark);"></i> <strong>Bạn đã từng gửi đánh giá cho chai nước hoa này.</strong> Bạn có thể chia sẻ thêm cảm nhận mới nếu muốn!
                                </div>
                            <?php endif; ?>

                            <form method="post" action="index.php">
                                <input type="hidden" name="action" value="themdanhgia">
                                <input type="hidden" name="id" value="<?php echo (int)$chai["id"]; ?>">

                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Họ tên của bạn <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" name="txthoten" required
                                           value="<?php echo h($_SESSION["nguoidung"]["hoten"] ?? ""); ?>"
                                           <?php echo $dadangnhap ? "readonly" : ""; ?> placeholder="Nhập tên của bạn">
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold mb-1">Đánh giá sao</label>
                                        <select class="form-select form-select-sm" name="sosao">
                                            <option value="5" selected>⭐⭐⭐⭐⭐ (5 sao)</option>
                                            <option value="4">⭐⭐⭐⭐ (4 sao)</option>
                                            <option value="3">⭐⭐⭐ (3 sao)</option>
                                            <option value="2">⭐⭐ (2 sao)</option>
                                            <option value="1">⭐ (1 sao)</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold mb-1">Độ bám tỏa</label>
                                        <select class="form-select form-select-sm" name="do_bamtoa">
                                            <option value="Rất lâu (trên 8h)">Rất lâu (&gt; 8h)</option>
                                            <option value="Lâu (6 - 8h)" selected>Lâu (6 - 8h)</option>
                                            <option value="Vừa phải (3 - 6h)">Vừa phải (3 - 6h)</option>
                                            <option value="Thoang thoảng (1 - 3h)">Thoang thoảng (1 - 3h)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold mb-1">Cảm nhận mùi hương <span class="text-danger">*</span></label>
                                    <textarea class="form-control form-control-sm" name="txtnoidung" rows="3" required placeholder="Chia sẻ cảm nhận về tông hương, độ nịnh mũi hoặc dịp sử dụng phù hợp..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-luxury-search btn-sm w-100 py-2">Gửi đánh giá</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="card border-0 p-4 text-center" style="background: #faf8f5;">
                            <?php if (($quyenDanhGia["lydo"] ?? "") === "da_danhgia"): ?>
                                <div class="mb-3">
                                    <i class="bi bi-patch-check-fill" style="font-size: 2.3rem; color: var(--luxury-gold-dark);"></i>
                                </div>
                                <h6 class="fw-bold mb-2" style="color: var(--luxury-black); font-family: var(--font-serif);">Đã hoàn tất đánh giá</h6>
                                <div class="alert alert-success border-0 rounded-0 small py-2 mb-2 text-start" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-black); border-left: 3px solid var(--luxury-gold-dark) !important;">
                                    <i class="bi bi-check-circle-fill me-1" style="color: var(--luxury-gold-dark);"></i> Bạn đã gửi đánh giá cho chai nước hoa này. Mỗi khách hàng chỉ được đánh giá 1 lần duy nhất cho mỗi sản phẩm.
                                </div>
                                <p class="small text-muted mb-0">Cảm ơn bạn đã đóng góp trải nghiệm hương thơm quý báu!</p>
                            <?php elseif (($quyenDanhGia["lydo"] ?? "") === "chuadangnhap"): ?>
                                <div class="mb-3">
                                    <i class="bi bi-person-lock" style="font-size: 2.3rem; color: var(--luxury-gold-dark);"></i>
                                </div>
                                <h6 class="fw-bold mb-2" style="color: var(--luxury-black); font-family: var(--font-serif);">Đăng nhập để đánh giá</h6>
                                <p class="small text-muted mb-3">Tính năng đánh giá chỉ dành cho khách hàng đã mua và nhận hàng thành công.</p>
                                <a href="index.php?action=dangnhap" class="btn btn-luxury-search btn-sm py-2 px-4">Đăng nhập ngay</a>
                            <?php elseif (($quyenDanhGia["lydo"] ?? "") === "boidoi"): ?>
                                <div class="mb-3">
                                    <i class="bi bi-lock-fill" style="font-size: 2.3rem; color: #b45309;"></i>
                                </div>
                                <h6 class="fw-bold mb-2" style="color: var(--luxury-black); font-family: var(--font-serif);">Đánh giá đã bị khóa</h6>
                                <div class="alert alert-warning border-0 rounded-0 small py-2 mb-2 text-start" style="background:#fffbeb;color:#b45309;">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> Sản phẩm này trong đơn hàng của bạn đã được thực hiện <strong>đổi/trả</strong>, do đó quyền gửi đánh giá cho sản phẩm đã bị khóa theo quy định.
                                </div>
                                <p class="small text-muted mb-0">Quyền đánh giá đã được tự động mở cho sản phẩm mà bạn đã đổi sang.</p>
                            <?php elseif (($quyenDanhGia["lydo"] ?? "") === "chuagiao"): ?>
                                <div class="mb-3">
                                    <i class="bi bi-truck" style="font-size: 2.3rem; color: var(--luxury-gold-dark);"></i>
                                </div>
                                <h6 class="fw-bold mb-2" style="color: var(--luxury-black); font-family: var(--font-serif);">Đơn hàng đang giao</h6>
                                <p class="small text-muted mb-0">Đơn hàng của bạn đang trong quá trình vận chuyển. Bạn có thể gửi đánh giá cảm nhận mùi hương sau khi nhận hàng thành công!</p>
                            <?php else: ?>
                                <div class="mb-3">
                                    <i class="bi bi-shield-check" style="font-size: 2.3rem; color: var(--luxury-gold-dark);"></i>
                                </div>
                                <h6 class="fw-bold mb-2" style="color: var(--luxury-black); font-family: var(--font-serif);">Đánh giá người mua thực tế</h6>
                                <div class="alert alert-light border small text-start py-2 mb-3" style="color: var(--luxury-black); background: #ffffff; border-color: var(--luxury-border) !important;">
                                    <i class="bi bi-info-circle me-1" style="color: var(--luxury-gold-dark);"></i> Nhằm đảm bảo tính trung thực và khách quan cao cấp của TVN Perfume, chỉ khách hàng <strong>đã mua và nhận hàng thành công</strong> mới có thể gửi đánh giá cho mùi hương này.
                                </div>
                                <p class="small text-muted mb-0">Hãy đặt mua mẫu chiết để tự mình trải nghiệm mùi hương tuyệt vời này!</p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (count($cungthuonghieu) > 0): ?>
        <h3 class="fw-bold border-bottom pb-2 mt-5 mb-4" style="font-family: var(--font-serif); color: var(--luxury-black);">Cùng thương hiệu</h3>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
            <?php foreach ($cungthuonghieu as $c): include("inc/card.php"); endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>
