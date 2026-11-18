<?php include("inc/top.php"); ?>

<?php
$msg = $_SESSION["doihang_msg"] ?? "";
$err = $_SESSION["doihang_err"] ?? "";
unset($_SESSION["doihang_msg"], $_SESSION["doihang_err"]);

$u = $_SESSION["nguoidung"] ?? [];
$hoten = $u["hoten"] ?? "Khách hàng";

$dsDon = $dsDonHangDoi ?? [];
$dsYeuCau = $dsYeuCauDaGui ?? [];
$dsMauChiet = $dsMauChietMoi ?? [];

$demDonDuocDoi = 0;
foreach ($dsDon as $d) {
    if (!empty($d["duoc_doi"])) $demDonDuocDoi++;
}
$demYeuCau = count($dsYeuCau);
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
            <a href="index.php?action=danhgiasanpham" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-chat-heart me-1"></i> Đánh giá sản phẩm
            </a>
            <a href="index.php?action=doihang" class="btn btn-luxury-search rounded-pill px-3 py-2 fw-semibold">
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
                <i class="bi bi-arrow-repeat me-2" style="color: var(--luxury-gold-dark);"></i> Dịch vụ Đổi hàng Niche Perfume
            </h1>
            <p class="text-muted small mb-0">Hỗ trợ khách hàng đổi sang mùi hương yêu thích khi không phù hợp với tông hương ban đầu.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-2 mt-md-0">
            <span class="badge px-2 py-2" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-gold-dark); border: 1px solid var(--luxury-border);">
                <i class="bi bi-cash me-1"></i> Tiền mặt: Đã nhận hàng
            </span>
            <span class="badge px-2 py-2" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-gold-dark); border: 1px solid var(--luxury-border);">
                <i class="bi bi-credit-card me-1"></i> VNPAY: Đã thanh toán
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
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div><?php echo h($err); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <ul class="nav nav-pills mb-4 gap-2" id="exchangeTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-4 py-2 fw-semibold" id="tab-don-btn" data-bs-toggle="pill" data-bs-target="#tab-don" type="button" role="tab" style="color: var(--luxury-black);">
                <i class="bi bi-box-seam me-1"></i> Danh sách đơn hàng 
                <span class="badge bg-warning text-dark rounded-pill ms-1"><?php echo $demDonDuocDoi; ?> đủ điều kiện</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="tab-lichsu-btn" data-bs-toggle="pill" data-bs-target="#tab-lichsu" type="button" role="tab" style="color: var(--luxury-black);">
                <i class="bi bi-clock-history me-1"></i> Lịch sử yêu cầu đổi 
                <span class="badge bg-secondary rounded-pill ms-1"><?php echo $demYeuCau; ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="exchangeTabsContent">
        <div class="tab-pane fade show active" id="tab-don" role="tabpanel">
            <?php if (empty($dsDon)): ?>
                <div class="card border-0 shadow-sm rounded-3 text-center p-5" style="background: #faf8f5; border: 1px solid var(--luxury-border) !important;">
                    <div class="mb-3">
                        <i class="bi bi-bag-x fs-1 text-muted"></i>
                    </div>
                    <h5 class="fw-bold text-dark" style="font-family: var(--font-serif);">Chưa có đơn hàng nào</h5>
                    <p class="text-muted small mx-auto mb-4" style="max-width: 480px;">
                        Bạn chưa có đơn hàng nào tại shop. Hãy đặt hàng trải nghiệm và sử dụng chính sách đổi hàng nếu cần.
                    </p>
                    <div>
                        <a href="index.php?action=group" class="btn btn-luxury-search rounded-pill px-4 py-2 fw-semibold">
                            <i class="bi bi-compass me-1"></i> Khám phá bộ sưu tập nước hoa
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($dsDon as $dh): ?>
                        <?php
                        $pttt = strtoupper($dh["hinhthucthanhtoan"] ?? "COD");
                        $duocDoi = !empty($dh["duoc_doi"]);
                        ?>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden" style="background: #ffffff; border: 1px solid var(--luxury-border) !important;">
                                <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center border-bottom gap-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="fw-bold text-dark" style="font-family: var(--font-serif); font-size: 1.05rem;">
                                            Đơn hàng #<?php echo (int)$dh["id"]; ?>
                                        </span>
                                        <span class="text-muted small">
                                            <i class="bi bi-calendar3 me-1"></i> <?php echo date("d/m/Y H:i", strtotime($dh["ngay"])); ?>
                                        </span>
                                        <?php if ($pttt === "VNPAY"): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-shield-check me-1"></i> VNPAY
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-dark border">
                                                <i class="bi bi-cash me-1"></i> Tiền mặt COD
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($duocDoi): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 small fw-semibold">
                                                <i class="bi bi-check-circle-fill me-1"></i> Đủ điều kiện đổi hàng
                                            </span>
                                            <button type="button" class="btn btn-luxury-search btn-sm rounded-pill px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalDoi_<?php echo (int)$dh['id']; ?>">
                                                <i class="bi bi-arrow-repeat me-1"></i> Yêu cầu đổi hàng
                                            </button>
                                            <a href="index.php?action=trahang" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-1 fw-semibold">
                                                <i class="bi bi-arrow-return-left me-1"></i> Trả hàng hoàn tiền
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-dark border px-3 py-2 small fw-semibold" title="<?php echo h($dh['lydo_dieukien']); ?>">
                                                <i class="bi bi-lock-fill me-1 text-warning"></i> <?php echo h($dh["lydo_dieukien"]); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="card-body p-4">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-lg-8">
                                            <div class="d-flex flex-wrap gap-3">
                                                <?php foreach ($dh["sanpham"] as $sp): ?>
                                                    <?php
                                                    $hinhAnh = !empty($sp["hinhanh"]) ? "../" . ltrim($sp["hinhanh"], "/") : "../images/products/perfume-default.jpg";
                                                    ?>
                                                    <div class="d-flex align-items-center gap-2 border rounded p-2" style="background: #faf8f5; min-width: 240px;">
                                                        <img src="<?php echo h($hinhAnh); ?>" alt="<?php echo h($sp["tenchai"]); ?>" class="rounded border p-1" style="width: 50px; height: 50px; object-fit: cover; background:#fff;">
                                                        <div>
                                                            <div class="small text-uppercase fw-bold text-muted" style="font-size:0.65rem; color: var(--luxury-gold-dark) !important;"><?php echo h($sp["tenthuonghieu"]); ?></div>
                                                            <div class="fw-semibold text-dark small"><?php echo h($sp["tenchai"]); ?></div>
                                                            <div class="text-muted small" style="font-size:0.75rem;">
                                                                Dung tích: <?php echo rtrim(rtrim($sp["dungtich"], "0"), "."); ?>ml × <?php echo (int)$sp["soluong"]; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0 border-start-lg ps-lg-4">
                                            <div class="text-muted small">Tổng giá trị đơn hàng:</div>
                                            <div class="h5 fw-bold text-dark mb-1" style="font-family: var(--font-serif); color: var(--luxury-gold-dark) !important;">
                                                <?php echo number_format($dh["tongtien"], 0, ",", "."); ?>đ
                                            </div>
                                            <div class="small text-muted">
                                                Trạng thái đơn: <span class="badge bg-<?php echo ($dh["trangthai"] == 4) ? "success" : "secondary"; ?>"><?php echo ($dh["trangthai"] == 4) ? "Hoàn tất" : "Đang xử lý"; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($duocDoi): ?>
                                <div class="modal fade" id="modalDoi_<?php echo (int)$dh['id']; ?>" tabindex="-1" aria-labelledby="modalDoiLabel_<?php echo (int)$dh['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content rounded-3 border-0 shadow">
                                            <form method="post" action="index.php?action=doihang">
                                                <input type="hidden" name="action_gui_doihang" value="1">
                                                <input type="hidden" name="donhang_id" value="<?php echo (int)$dh['id']; ?>">

                                                <div class="modal-header border-bottom py-3 px-4">
                                                    <h5 class="modal-title fw-bold text-dark" id="modalDoiLabel_<?php echo (int)$dh['id']; ?>" style="font-family: var(--font-serif);">
                                                        <i class="bi bi-arrow-repeat me-2" style="color: var(--luxury-gold-dark);"></i> Yêu cầu đổi sản phẩm cho Đơn #<?php echo (int)$dh['id']; ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body p-4">
                                                    <div class="alert alert-info py-2 px-3 small border-0 rounded-2 mb-3" style="background:#f0f9ff; color:#0369a1;">
                                                        <i class="bi bi-info-circle-fill me-1"></i>
                                                        Đơn hàng thanh toán: <strong><?php echo $pttt; ?></strong>. Sau khi gửi yêu cầu, nhân viên TVN Perfume sẽ liên hệ xác nhận điều phối chai chiết mới và hướng dẫn thu hồi chai cũ tiện lợi.
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small text-dark">1. Chọn sản phẩm / Mẫu chiết bạn muốn đổi sang:</label>
                                                        <select name="mauchietmoi_id" class="form-select" required style="border-color: var(--luxury-border);">
                                                            <option value="">-- Chọn sản phẩm mới muốn đổi --</option>
                                                            <?php foreach ($dsMauChiet as $mc): ?>
                                                                <option value="<?php echo (int)$mc['id']; ?>">
                                                                    [<?php echo h($mc['tenthuonghieu']); ?>] <?php echo h($mc['tenchai']); ?> - Chiết <?php echo rtrim(rtrim($mc['dungtich'], '0'), '.'); ?>ml (<?php echo number_format($mc['giaban'], 0, ',', '.'); ?>đ)
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small text-dark">2. Số lượng muốn đổi:</label>
                                                        <input type="number" name="soluongmoi" class="form-control" value="1" min="1" max="10" required style="max-width: 150px; border-color: var(--luxury-border);">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small text-dark">3. Lý do đổi hàng:</label>
                                                        <textarea name="lydo" class="form-control" rows="3" required placeholder="Ví dụ: Không quen tông ngọt của chai cũ, muốn đổi sang tông gỗ trầm nam tính hơn..." style="border-color: var(--luxury-border);"></textarea>
                                                    </div>
                                                </div>

                                                <div class="modal-footer border-top px-4 py-3">
                                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Hủy bỏ</button>
                                                    <button type="submit" class="btn btn-luxury-search rounded-pill px-4 fw-semibold">
                                                        <i class="bi bi-send-fill me-1"></i> Gửi yêu cầu đổi hàng
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="tab-pane fade" id="tab-lichsu" role="tabpanel">
            <?php if (empty($dsYeuCau)): ?>
                <div class="card border-0 shadow-sm rounded-3 text-center p-5" style="background: #faf8f5; border: 1px solid var(--luxury-border) !important;">
                    <div class="mb-3">
                        <i class="bi bi-clock-history fs-1 text-muted"></i>
                    </div>
                    <h5 class="fw-bold text-dark" style="font-family: var(--font-serif);">Chưa có yêu cầu đổi hàng nào</h5>
                    <p class="text-muted small mx-auto mb-0" style="max-width: 480px;">
                        Bạn chưa gửi yêu cầu đổi hàng nào. Khi có nhu cầu đổi mùi hương cho đơn hàng đủ điều kiện, thông tin xử lý sẽ xuất hiện tại đây.
                    </p>
                </div>
            <?php else: ?>
                <div class="table-responsive shadow-sm border rounded" style="border-color: var(--luxury-border) !important;">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Mã YC</th>
                                <th>Đơn hàng</th>
                                <th>Sản phẩm muốn đổi sang</th>
                                <th>SL</th>
                                <th>Lý do</th>
                                <th>Ngày gửi</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dsYeuCau as $yc): ?>
                                <tr>
                                    <td class="ps-3 fw-bold">#<?php echo (int)$yc["id"]; ?></td>
                                    <td>
                                        <a href="index.php?action=lichsudon" class="fw-bold text-dark">Đơn #<?php echo (int)$yc["donhang_id"]; ?></a>
                                    </td>
                                    <td>
                                        <strong><?php echo h($yc["tenchai_moi"] ?: "Chưa chỉ định"); ?></strong>
                                        <?php if (!empty($yc["dungtich_moi"])): ?>
                                            <span class="badge bg-light text-dark border ms-1"><?php echo rtrim(rtrim($yc["dungtich_moi"], "0"), "."); ?>ml</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?php echo (int)($yc["soluongmoi"] ?? 1); ?></td>
                                    <td class="small text-muted" style="max-width: 280px;"><?php echo h($yc["lydo"]); ?></td>
                                    <td class="small"><?php echo date("d/m/Y H:i", strtotime($yc["ngayyeucau"])); ?></td>
                                    <td>
                                        <?php if ($yc["trangthai"] === "Đã duyệt"): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                <i class="bi bi-check-circle-fill me-1"></i> Đã duyệt
                                            </span>
                                        <?php elseif ($yc["trangthai"] === "Từ chối"): ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                <i class="bi bi-x-circle-fill me-1"></i> Từ chối
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1">
                                                <i class="bi bi-hourglass-split me-1"></i> Chờ xử lý
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>

