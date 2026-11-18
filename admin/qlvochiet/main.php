<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Vỏ Chai Chiết &amp; Hộp Quà Discovery Set</strong></h1>
            <span class="text-muted small">Kiểm soát phụ liệu vỏ chiết vô trùng (2ml, 5ml, 10ml, 20ml) &amp; hộp quà Discovery Set đồng bộ kho tự động theo Transaction SQL</span>
        </div>
        <div>
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.8rem; padding: 0.4rem 0.85rem; border-radius: 20px;">
                <i class="align-middle me-1" data-feather="box"></i> Phụ liệu chiết Lab
            </span>
        </div>
    </div>

    <?php if (!empty($thongbao)): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            <?php echo h($thongbao); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (!empty($loi)): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <?php echo h($loi); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mb-4" style="background: #faf8f5; border-left: 4px solid var(--luxury-gold-dark) !important;">
        <div class="card-body py-3 px-4">
            <div class="d-flex align-items-start gap-3">
                <div class="p-2 rounded" style="background: rgba(197, 168, 128, 0.2); color: var(--luxury-gold-dark);">
                    <i class="align-middle" data-feather="shield"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1" style="color: var(--luxury-black);">Cơ Chế Khấu Trừ &amp; Đồng Bộ Tồn Kho 3 Bảng (Chai Gốc + Vỏ Chiết + Hộp Quà)</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.6;">
                        Khi khách hàng đặt mẫu chiết lẻ hoặc gói Discovery Set (3 mùi / 5 mùi), hệ thống tự động trừ đồng thời dung tích ml của từng chai gốc, số lượng vỏ chiết vô trùng và hộp quà Discovery Set trong cùng một Transaction SQL. Khi hủy đơn, toàn bộ vật tư được hoàn kho nguyên vẹn.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <?php foreach ($danhsach as $v): ?>
            <?php $isLow = (int)$v["soluongton"] < 20; ?>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm border-0 h-100" style="border-top: 3px solid <?php echo $isLow ? '#dc3545' : 'var(--luxury-gold-dark)'; ?> !important;">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge" style="background: var(--luxury-black); color: var(--luxury-gold-light); font-size: 0.85rem; padding: 0.35rem 0.75rem;">
                                    <?php echo rtrim(rtrim(number_format($v["dungtich"], 1), "0"), "."); ?> ml
                                </span>
                                <span class="text-muted small">Giá vốn: <strong class="text-dark"><?php echo tien($v["giavon"]); ?></strong></span>
                            </div>

                            <h4 class="card-title fw-bold text-dark mb-1" style="font-family: var(--font-serif); font-size: 1.25rem;">
                                <?php echo h($v["tenvo"]); ?>
                            </h4>

                            <div class="my-3 py-2 border-top border-bottom">
                                <div class="text-muted small text-uppercase tracking-wider">Tồn kho hiện tại</div>
                                <div class="d-flex align-items-baseline gap-2 mt-1">
                                    <span class="display-6 fw-bold <?php echo $isLow ? "text-danger" : ""; ?>" style="<?php if(!$isLow) echo 'color: var(--luxury-gold-dark);'; ?>">
                                        <?php echo (int)$v["soluongton"]; ?>
                                    </span>
                                    <span class="text-muted">lọ sẵn sàng</span>
                                </div>
                            </div>

                            <?php if ($isLow): ?>
                                <div class="alert alert-danger py-2 px-3 small border-0 mb-3" style="background:#fee2e2;color:#991b1b">
                                    <i class="align-middle me-1" data-feather="alert-triangle"></i>
                                    <strong>Cảnh báo:</strong> Tồn kho dưới 20 lọ! Cần nhập thêm.
                                </div>
                            <?php else: ?>
                                <div class="text-success small mb-3">
                                    <i class="align-middle me-1" data-feather="check"></i> Mức tồn kho đang ở ngưỡng an toàn.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <form method="post" action="index.php" class="d-flex gap-2">
                                <input type="hidden" name="action" value="nhap">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                                <input type="hidden" name="dungtich" value="<?php echo $v["dungtich"]; ?>">
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control" name="soluong" min="1" value="50" required placeholder="Số lượng">
                                    <button class="btn btn-primary text-nowrap" type="submit">
                                        <i class="align-middle me-1" data-feather="plus"></i> Nhập kho
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 mt-4 pt-2 border-top">
        <div>
            <h2 class="h4 mb-1"><strong>Kho Hộp Quà Discovery Set</strong></h2>
            <span class="text-muted small">Hộp quà nhung đen cá nhân hóa (3 ống / 5 ống) tự động khấu trừ khi khách đặt combo Discovery Set</span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <?php foreach (($dshopqua ?? []) as $hq): ?>
            <?php $isLowBox = (int)$hq["soluongton"] < 10; ?>
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100" style="border-top: 3px solid <?php echo $isLowBox ? '#dc3545' : '#121212'; ?> !important;">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-dark" style="color: var(--luxury-gold-light); font-size: 0.78rem;">
                                    <?php echo h($hq["mahop"]); ?> · <?php echo (int)$hq["soong"]; ?> ống
                                </span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    Ưu đãi combo -<?php echo (int)$hq["phantramgiam"]; ?>%
                                </span>
                            </div>
                            <h4 class="card-title fw-bold text-dark mb-1" style="font-size: 1.15rem;">
                                <?php echo h($hq["tenhop"]); ?>
                            </h4>
                            <p class="small text-muted mb-3"><?php echo h($hq["mota"]); ?></p>
                            <div class="my-2 py-2 border-top border-bottom">
                                <div class="text-muted small text-uppercase">Tồn kho hộp quà</div>
                                <div class="d-flex align-items-baseline gap-2 mt-1">
                                    <span class="display-6 fw-bold <?php echo $isLowBox ? 'text-danger' : ''; ?>" style="<?php if(!$isLowBox) echo 'color: var(--luxury-gold-dark);'; ?> font-variant-numeric: tabular-nums;">
                                        <?php echo (int)$hq["soluongton"]; ?>
                                    </span>
                                    <span class="text-muted">hộp sẵn sàng</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 pt-2">
                            <form method="post" action="index.php" class="d-flex gap-2">
                                <input type="hidden" name="action" value="nhaphop">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                                <input type="hidden" name="hopqua_id" value="<?php echo (int)$hq["id"]; ?>">
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control" name="soluong" min="1" value="20" required placeholder="Số lượng hộp">
                                    <button class="btn btn-primary text-nowrap" type="submit">
                                        <i class="align-middle me-1" data-feather="plus"></i> Nhập hộp quà
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
