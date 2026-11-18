<?php include("inc/top.php"); ?>

<?php
$giohangset = $giohangset ?? [];
$tongDongGio = count($giohang) + count($giohangset);
?>
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Trang chủ</a></li>
            <li class="breadcrumb-item active" style="color: var(--luxury-gold-dark);">Giỏ hàng</li>
        </ol>
    </nav>

    <div class="d-flex align-items-baseline justify-content-between mb-4 border-bottom pb-3" style="border-color: var(--luxury-border) !important;">
        <div>
            <span class="text-uppercase small tracking-widest text-muted d-block mb-1" style="letter-spacing: 0.15em; font-size: 0.72rem;">TVN Perfume · Haute Parfumerie</span>
            <h1 class="h2 fw-bold mb-0" style="font-family: var(--font-serif); color: var(--luxury-black);">
                Giỏ hàng của bạn
                <?php if ($tongDongGio > 0): ?>
                    <span class="badge rounded-pill fw-normal align-middle ms-2" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.8rem; font-family: var(--font-sans);">
                        <?php echo $tongDongGio; ?> sản phẩm
                    </span>
                <?php endif; ?>
            </h1>
        </div>
        <?php if ($tongDongGio > 0): ?>
            <div class="d-none d-md-flex align-items-center gap-2">
                <a href="index.php?action=discoveryset" class="btn btn-luxury-outline d-inline-flex align-items-center gap-1 py-2 px-3">
                    <i class="bi bi-gift"></i> Phối Discovery Set
                </a>
                <a href="index.php?action=group" class="btn btn-luxury-outline d-inline-flex align-items-center gap-1 py-2 px-3">
                    <i class="bi bi-plus-lg"></i> Chọn thêm mùi hương
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($thongbao != ""): ?>
        <div class="alert border-0 rounded-0 py-3 mb-4 d-flex align-items-center" style="background: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important;">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div><?php echo h($thongbao); ?></div>
        </div>
    <?php endif; ?>

    <?php if ($loi != ""): ?>
        <div class="alert border-0 rounded-0 py-3 mb-4 d-flex align-items-center" style="background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div><?php echo h($loi); ?></div>
        </div>
    <?php endif; ?>

    <?php if ($tongDongGio == 0): ?>
        <div class="card border-0 py-5 px-3 text-center my-4" style="background: #faf8f5; border: 1px dashed var(--luxury-border) !important;">
            <div class="mb-3">
                <i class="bi bi-bag" style="font-size: 3.5rem; color: var(--luxury-gold);"></i>
            </div>
            <h4 class="fw-bold mb-2" style="font-family: var(--font-serif); color: var(--luxury-black);">Giỏ hàng của bạn đang trống</h4>
            <p class="text-muted small mb-4" style="max-width: 460px; margin: 0 auto;">
                Hãy khám phá những kiệt tác mùi hương Niche hoặc tự thiết kế hộp quà Discovery Set cá nhân hóa độc bản tại TVN Perfume.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="index.php?action=discoveryset" class="btn btn-luxury-outline px-4 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.08em; font-size: 0.82rem;">
                    <i class="bi bi-gift me-1"></i> Tự phối Discovery Set
                </a>
                <a href="index.php?action=group" class="btn btn-luxury-search px-4 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.08em; font-size: 0.82rem;">
                    Khám phá bộ sưu tập ngay
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php
        $cothieu = giohang_cothieu($giohang, $giohangset);
        $tientam = tinhtiengiohang($giohang, $giohangset);
        $phiship = ($tientam >= 500000 || $tientam == 0) ? 0 : 30000;
        $tongcong = $tientam + $phiship;
        $phantramShip = min(100, round(($tientam / 500000) * 100));
        ?>

        <div class="card border-0 p-3 mb-4" style="background: #faf8f5; border: 1px solid rgba(197, 168, 128, 0.3) !important;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <div class="d-flex align-items-center gap-2 small">
                    <i class="bi bi-truck fs-5" style="color: var(--luxury-gold-dark);"></i>
                    <?php if ($tientam >= 500000): ?>
                        <span class="text-success fw-semibold">
                            Đơn hàng của bạn đã đủ điều kiện nhận <strong>Miễn phí vận chuyển toàn quốc</strong>!
                        </span>
                    <?php else: ?>
                        <span>
                            Mua thêm <strong style="color: var(--luxury-gold-dark);"><?php echo tien(500000 - $tientam); ?></strong> để được <strong>Miễn phí vận chuyển</strong> (Đồng giá ship 30.000₫)
                        </span>
                    <?php endif; ?>
                </div>
                <span class="small fw-bold" style="color: var(--luxury-gold-dark);"><?php echo $phantramShip; ?>%</span>
            </div>
            <div class="progress rounded-pill" style="height: 6px; background-color: #e8e4de;">
                <div class="progress-bar rounded-pill" role="progressbar"
                     style="width: <?php echo $phantramShip; ?>%; background: linear-gradient(90deg, var(--luxury-gold), var(--luxury-gold-dark));"
                     aria-valuenow="<?php echo $phantramShip; ?>" aria-valuemin="0" aria-valuemax="100">
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-0" style="border: 1px solid var(--luxury-border) !important;">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead style="background: #faf8f5; border-bottom: 1px solid var(--luxury-border);">
                                <tr class="text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em; color: var(--luxury-muted);">
                                    <th class="ps-3 py-3" style="min-width: 260px;">Mẫu nước hoa</th>
                                    <th class="py-3 text-center" style="width: 140px;">Quy cách</th>
                                    <th class="py-3 text-end" style="width: 110px;">Đơn giá</th>
                                    <th class="py-3 text-center" style="width: 130px;">Số lượng</th>
                                    <th class="py-3 text-end" style="width: 120px;">Thành tiền</th>
                                    <th class="pe-3 py-3 text-center" style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($giohang as $g): ?>
                                <tr style="border-bottom: 1px solid #f2eee8;" class="<?php echo $g["thieu"] ? "table-danger" : ""; ?>">
                                    <td class="ps-3 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <?php if ($g["hinhanh"]): ?>
                                                <a href="index.php?action=detail&id=<?php echo (int)$g["chaigoc_id"]; ?>">
                                                    <img src="../<?php echo h($g["hinhanh"]); ?>"
                                                         class="img-fluid rounded border"
                                                         style="width: 70px; height: 70px; object-fit: cover; border-color: var(--luxury-border) !important;"
                                                         alt="<?php echo h($g["tenchai"]); ?>">
                                                </a>
                                            <?php else: ?>
                                                <div class="border rounded bg-light d-flex align-items-center justify-content-center text-muted"
                                                     style="width: 70px; height: 70px; font-size: 0.7rem;">
                                                    No Pic
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <span class="d-block small text-uppercase fw-semibold" style="letter-spacing: 0.08em; color: var(--luxury-gold-dark); font-size: 0.7rem;">
                                                    <?php echo h($g["tenthuonghieu"]); ?>
                                                </span>
                                                <a href="index.php?action=detail&id=<?php echo (int)$g["chaigoc_id"]; ?>"
                                                   class="text-decoration-none fw-bold text-dark d-block"
                                                   style="font-family: var(--font-serif); font-size: 0.95rem;">
                                                    <?php echo h($g["tenchai"]); ?>
                                                </a>
                                                <?php if ($g["thieu"]): ?>
                                                    <div class="badge bg-danger rounded-0 small mt-1" style="font-size: 0.68rem;">
                                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Kho chỉ còn <?php echo ml($g["conlai"]); ?> ml
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <?php if (!empty($g["dungtichchai"]) && (float)$g["dungtich"] == (float)$g["dungtichchai"]): ?>
                                            <span class="badge bg-dark rounded-0 px-2 py-1" style="font-size: 0.72rem; letter-spacing: 0.03em;">
                                                Nguyên chai <?php echo ml($g["dungtich"]); ?>ml
                                            </span>
                                        <?php else: ?>
                                            <span class="badge rounded-0 px-2 py-1" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); border: 1px solid rgba(197, 168, 128, 0.4); font-size: 0.72rem;">
                                                Mẫu chiết <?php echo ml($g["dungtich"]); ?>ml
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 text-end" style="color: var(--luxury-muted); font-size: 0.88rem;">
                                        <?php echo tien($g["giaban"]); ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="input-group input-group-sm mx-auto" style="width: 105px;">
                                            <button class="btn btn-outline-secondary btn-decrease px-2" type="button" style="border-color: var(--luxury-border); background: #faf8f5;">-</button>
                                            <input form="fcapnhat" type="number"
                                                   class="form-control text-center fw-semibold qty-input px-1"
                                                   name="mh[<?php echo $g["id"]; ?>]"
                                                   value="<?php echo (int)$g["soluong"]; ?>"
                                                   min="1" max="<?php echo GIOHANG_TOIDA; ?>"
                                                   style="border-color: var(--luxury-border);">
                                            <button class="btn btn-outline-secondary btn-increase px-2" type="button" style="border-color: var(--luxury-border); background: #faf8f5;">+</button>
                                        </div>
                                    </td>
                                    <td class="py-3 text-end fw-bold" style="font-family: var(--font-serif); font-size: 1rem; color: var(--luxury-black);">
                                        <?php echo tien($g["thanhtien"]); ?>
                                    </td>
                                    <td class="pe-3 py-3 text-center">
                                        <button form="fxoa<?php echo $g["id"]; ?>"
                                                class="btn btn-link text-muted p-1 text-decoration-none"
                                                title="Xóa mẫu này khỏi giỏ"
                                                style="transition: color 0.2s;"
                                                onmouseover="this.style.color='#ef4444';"
                                                onmouseout="this.style.color='#6e6a65';">
                                            <i class="bi bi-trash3 fs-6"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php foreach ($giohangset as $s): ?>
                                <tr style="border-bottom: 1px solid #f2eee8; background: #fcfaf6;" class="<?php echo $s["thieu"] ? "table-danger" : ""; ?>">
                                    <td class="ps-3 py-3">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="rounded d-flex flex-column align-items-center justify-content-center text-center flex-shrink-0"
                                                 style="width: 70px; height: 70px; background: linear-gradient(135deg, #121212, #26201a); border: 1.5px solid var(--luxury-gold-dark); color: var(--luxury-gold-light);">
                                                <i class="bi bi-gift fs-4"></i>
                                                <span style="font-size: 0.6rem; letter-spacing: 0.08em; text-transform: uppercase;">Set <?php echo (int)$s["soong"]; ?></span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <span class="badge mb-1" style="background: #121212; color: var(--luxury-gold-light); font-size: 0.64rem; letter-spacing: 0.06em;">
                                                    BUNDLE · DISCOVERY SET (-<?php echo (int)$s["phantramgiam"]; ?>%)
                                                </span>
                                                <div class="fw-bold text-dark" style="font-family: var(--font-serif); font-size: 1rem;">
                                                    <?php echo h($s["tenhop"]); ?> (<?php echo ml($s["dungtich"]); ?>ml/ống)
                                                </div>
                                                <?php if ($s["tenkhach"] !== ""): ?>
                                                    <div class="small mt-1" style="font-size: 0.76rem; color: var(--luxury-gold-dark);">
                                                        <i class="bi bi-pen me-1"></i> Khắc hộp: <strong><?php echo h($s["tenkhach"]); ?></strong>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($s["loinhan"] !== ""): ?>
                                                    <div class="small text-muted fst-italic" style="font-size: 0.74rem;">
                                                        <i class="bi bi-envelope-heart me-1"></i> “<?php echo h($s["loinhan"]); ?>”
                                                    </div>
                                                <?php endif; ?>
                                                <div class="d-flex flex-wrap gap-1 mt-2">
                                                    <?php foreach ($s["items"] as $idxIt => $it): ?>
                                                        <span class="badge bg-white text-dark border fw-normal" style="font-size: 0.7rem; border-color: var(--luxury-border) !important;">
                                                            <?php echo ($idxIt + 1) . ". " . h($it["tenchai"]); ?> (<?php echo ml($it["dungtich"]); ?>ml)
                                                        </span>
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php if ($s["thieu"]): ?>
                                                    <div class="badge bg-danger rounded-0 small mt-2" style="font-size: 0.68rem;">
                                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo h($s["lydothieu"]); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge rounded-0 px-2 py-1" style="background: rgba(197, 168, 128, 0.22); color: var(--luxury-gold-dark); border: 1px solid rgba(197, 168, 128, 0.45); font-size: 0.72rem;">
                                            Combo <?php echo (int)$s["soong"]; ?>×<?php echo ml($s["dungtich"]); ?>ml
                                        </span>
                                    </td>
                                    <td class="py-3 text-end" style="font-size: 0.86rem; font-variant-numeric: tabular-nums;">
                                        <div class="text-muted text-decoration-line-through" style="font-size: 0.74rem;"><?php echo tien($s["giagoc_le"]); ?></div>
                                        <div class="fw-semibold text-dark"><?php echo tien($s["giaban_combo"]); ?></div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="input-group input-group-sm mx-auto" style="width: 105px;">
                                            <button class="btn btn-outline-secondary btn-decrease px-2" type="button" style="border-color: var(--luxury-border); background: #faf8f5;">-</button>
                                            <input form="fcapnhat" type="number"
                                                   class="form-control text-center fw-semibold qty-input px-1"
                                                   name="setqty[<?php echo h($s["key"]); ?>]"
                                                   value="<?php echo (int)$s["soluong"]; ?>"
                                                   min="1" max="10"
                                                   style="border-color: var(--luxury-border);">
                                            <button class="btn btn-outline-secondary btn-increase px-2" type="button" style="border-color: var(--luxury-border); background: #faf8f5;">+</button>
                                        </div>
                                    </td>
                                    <td class="py-3 text-end fw-bold" style="font-family: var(--font-sans); font-variant-numeric: tabular-nums; font-size: 0.96rem; color: var(--luxury-black);">
                                        <?php echo tien($s["thanhtien"]); ?>
                                    </td>
                                    <td class="pe-3 py-3 text-center">
                                        <button form="fxoaset_<?php echo h($s["key"]); ?>"
                                                class="btn btn-link text-muted p-1 text-decoration-none"
                                                title="Xóa Discovery Set khỏi giỏ"
                                                style="transition: color 0.2s;"
                                                onmouseover="this.style.color='#ef4444';"
                                                onmouseout="this.style.color='#6e6a65';">
                                            <i class="bi bi-trash3 fs-6"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 bg-white border-top" style="border-color: var(--luxury-border) !important;">
                        <a href="index.php?action=group" class="btn btn-luxury-outline py-2 px-3 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-arrow-left"></i> Tiếp tục chọn mùi hương
                        </a>
                        <div class="d-flex align-items-center gap-2">
                            <button form="fxoahet" class="btn btn-link text-muted small text-decoration-none px-2">
                                <i class="bi bi-trash3 me-1"></i> Xóa tất cả
                            </button>
                            <button form="fcapnhat" class="btn btn-luxury-search py-2 px-3 d-inline-flex align-items-center gap-2">
                                <i class="bi bi-arrow-clockwise"></i> Cập nhật giỏ hàng
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-0 p-4" style="background: #faf8f5; border: 1.5px solid rgba(197, 168, 128, 0.35) !important; position: sticky; top: 90px;">
                    <h5 class="fw-bold mb-3 pb-2 border-bottom d-flex align-items-center gap-2"
                        style="font-family: var(--font-serif); color: var(--luxury-black); border-color: rgba(197, 168, 128, 0.25) !important;">
                        <i class="bi bi-receipt" style="color: var(--luxury-gold-dark);"></i> Tóm tắt đơn hàng
                    </h5>

                    <div class="d-flex justify-content-between align-items-center mb-2 small">
                        <span class="text-muted">Tiền hàng tạm tính:</span>
                        <span class="fw-semibold text-dark"><?php echo tien($tientam); ?></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 small">
                        <span class="text-muted">Phí giao hàng:</span>
                        <?php if ($phiship == 0): ?>
                            <span class="badge rounded-0" style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;">
                                Miễn phí ship
                            </span>
                        <?php else: ?>
                            <span class="fw-semibold text-dark"><?php echo tien($phiship); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="pt-3 border-top mb-3" style="border-color: rgba(197, 168, 128, 0.25) !important;">
                        <div class="d-flex justify-content-between align-items-baseline mb-1">
                            <span class="fw-bold" style="color: var(--luxury-black);">Tổng thanh toán:</span>
                            <span class="fs-4 fw-bold" style="font-family: var(--font-serif); color: var(--luxury-gold-dark);">
                                <?php echo tien($tongcong); ?>
                            </span>
                        </div>
                        <div class="small text-muted text-end" style="font-size: 0.72rem;">(Đã bao gồm thuế GTGT & đóng gói tiêu chuẩn)</div>
                    </div>

                    <?php if ($cothieu): ?>
                        <button class="btn btn-secondary w-100 py-3 rounded-0 text-uppercase fw-bold mt-2" disabled style="font-size: 0.8rem; letter-spacing: 0.05em;">
                            Có sản phẩm không đủ hàng
                        </button>
                    <?php else: ?>
                        <a href="index.php?action=thanhtoan"
                           class="btn btn-luxury-search w-100 py-3 rounded-0 text-uppercase fw-bold d-flex align-items-center justify-content-center gap-2 mt-2"
                           style="letter-spacing: 0.08em; font-size: 0.82rem;">
                            Tiến hành thanh toán <i class="bi bi-arrow-right"></i>
                        </a>
                    <?php endif; ?>

                    <div class="mt-4 pt-3 border-top" style="border-color: rgba(197, 168, 128, 0.25) !important;">
                        <div class="d-flex align-items-start gap-2 mb-2 small text-muted">
                            <i class="bi bi-shield-check text-success fs-6 mt-1"></i>
                            <span><strong>100% Chính hãng:</strong> Chiết trực tiếp từ chai gốc, nguồn gốc rõ ràng.</span>
                        </div>
                        <div class="d-flex align-items-start gap-2 mb-2 small text-muted">
                            <i class="bi bi-droplet-half fs-6 mt-1" style="color: var(--luxury-gold-dark);"></i>
                            <span><strong>Chuẩn chiết vô trùng:</strong> Dụng cụ y tế giữ nguyên vẹn tầng hương.</span>
                        </div>
                        <div class="d-flex align-items-start gap-2 small text-muted">
                            <i class="bi bi-arrow-repeat fs-6 mt-1" style="color: var(--luxury-gold-dark);"></i>
                            <span><strong>Hỗ trợ đổi trả:</strong> Tiếp nhận đổi trả minh bạch, tiện lợi trong 7 ngày.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form id="fcapnhat" method="post" action="index.php">
            <input type="hidden" name="action" value="capnhatgio">
        </form>

        <?php foreach ($giohang as $g): ?>
            <form id="fxoa<?php echo $g["id"]; ?>" method="post" action="index.php">
                <input type="hidden" name="action" value="xoamotmau">
                <input type="hidden" name="idmau" value="<?php echo $g["id"]; ?>">
            </form>
        <?php endforeach; ?>

        <?php foreach ($giohangset as $s): ?>
            <form id="fxoaset_<?php echo h($s["key"]); ?>" method="post" action="index.php">
                <input type="hidden" name="action" value="xoaset">
                <input type="hidden" name="setkey" value="<?php echo h($s["key"]); ?>">
            </form>
        <?php endforeach; ?>

        <form id="fxoahet" method="post" action="index.php" onsubmit="return confirm('Xác nhận xóa toàn bộ sản phẩm khỏi giỏ hàng?');">
            <input type="hidden" name="action" value="xoagiohang">
        </form>

        <script>
        (function () {
            document.querySelectorAll(".btn-decrease").forEach(function (btn) {
                btn.addEventListener("click", function () {
                    var input = this.parentElement.querySelector(".qty-input");
                    if (input) {
                        var val = parseInt(input.value, 10) || 1;
                        if (val > 1) {
                            input.value = val - 1;
                        }
                    }
                });
            });

            document.querySelectorAll(".btn-increase").forEach(function (btn) {
                btn.addEventListener("click", function () {
                    var input = this.parentElement.querySelector(".qty-input");
                    if (input) {
                        var val = parseInt(input.value, 10) || 1;
                        var max = parseInt(input.max, 10) || 100;
                        if (val < max) {
                            input.value = val + 1;
                        }
                    }
                });
            });
        })();
        </script>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>
