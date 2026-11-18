<?php include("inc/top.php"); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4" style="border-top: 4px solid <?php echo $thanhcong ? 'var(--luxury-gold-dark, #a37a4c)' : '#dc3545'; ?> !important;">
                <div class="card-body p-4 p-md-5 text-center">
                    <?php if ($thanhcong): ?>
                        <div class="mb-3">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" 
                                 style="width: 80px; height: 80px; background: rgba(197, 168, 128, 0.15); border: 2px solid var(--luxury-gold-dark);">
                                <i class="bi bi-check-lg" style="font-size: 2.8rem; color: var(--luxury-gold-dark);"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-2" style="font-family: var(--font-serif); color: var(--luxury-black);">Thanh Toán VNPAY Thành Công!</h2>
                        <p class="text-muted mb-4">
                            Giao dịch của quý khách cho đơn hàng <strong>#<?php echo (int)($donhang["id"] ?? $donhang_id); ?></strong> đã được xác nhận thanh toán an toàn.
                        </p>
                    <?php else: ?>
                        <div class="mb-3">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle" 
                                 style="width: 80px; height: 80px; border: 2px solid #dc3545;">
                                <i class="bi bi-x-lg text-danger" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-2 text-danger" style="font-family: var(--font-serif);">Giao Dịch VNPAY Chưa Hoàn Tất</h2>
                        <p class="text-muted mb-4">
                            Thanh toán qua cổng VNPAY chưa thành công hoặc đã bị hủy. Đơn hàng <strong>#<?php echo (int)($donhang["id"] ?? $donhang_id); ?></strong> của quý khách đã được ghi nhận vào hệ thống.
                        </p>
                    <?php endif; ?>

                    <div class="text-start p-4 rounded mb-4" style="background: #faf8f5; border: 1px solid var(--luxury-border);">
                        <h5 class="fw-bold mb-3 border-bottom pb-2" style="color: var(--luxury-black); font-size: 0.95rem;">
                            <i class="bi bi-receipt me-1" style="color: var(--luxury-gold-dark);"></i> THÔNG TIN GIAO DỊCH VNPAY
                        </h5>
                        <div class="row g-2 small">
                            <div class="col-sm-6 d-flex justify-content-between">
                                <span class="text-muted">Mã đơn hàng:</span>
                                <strong class="text-dark">#<?php echo (int)($donhang["id"] ?? $donhang_id); ?></strong>
                            </div>
                            <div class="col-sm-6 d-flex justify-content-between">
                                <span class="text-muted">Mã GD VNPAY:</span>
                                <strong class="text-dark"><?php echo h($vnp_TransactionNo ?: "—"); ?></strong>
                            </div>
                            <div class="col-sm-6 d-flex justify-content-between">
                                <span class="text-muted">Số tiền thanh toán:</span>
                                <strong style="color: var(--luxury-gold-dark);"><?php echo tien($vnp_Amount > 0 ? $vnp_Amount : ($donhang["tongtien"] ?? 0)); ?></strong>
                            </div>
                            <div class="col-sm-6 d-flex justify-content-between">
                                <span class="text-muted">Ngân hàng:</span>
                                <strong class="text-dark"><?php echo h($_GET["vnp_BankCode"] ?? "VNPAY"); ?></strong>
                            </div>
                            <div class="col-sm-6 d-flex justify-content-between">
                                <span class="text-muted">Thời gian:</span>
                                <strong class="text-dark">
                                    <?php 
                                    if (isset($_GET["vnp_PayDate"]) && strlen($_GET["vnp_PayDate"]) >= 14) {
                                        $pd = $_GET["vnp_PayDate"];
                                        echo h(substr($pd, 6, 2) . '/' . substr($pd, 4, 2) . '/' . substr($pd, 0, 4) . ' ' . substr($pd, 8, 2) . ':' . substr($pd, 10, 2));
                                    } else {
                                        echo date("d/m/Y H:i");
                                    }
                                    ?>
                                </strong>
                            </div>
                            <div class="col-sm-6 d-flex justify-content-between">
                                <span class="text-muted">Trạng thái thanh toán:</span>
                                <?php if ($thanhcong): ?>
                                    <span class="badge" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">Đã thanh toán (Thu khi nhận: 0đ)</span>
                                <?php else: ?>
                                    <span class="badge" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;">Chưa thanh toán</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($chitiet)): ?>
                        <div class="text-start mb-4">
                            <h5 class="fw-bold mb-3" style="color: var(--luxury-black); font-size: 0.95rem;">
                                <i class="bi bi-box me-1" style="color: var(--luxury-gold-dark);"></i> SẢN PHẨM ĐÃ ĐẶT
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Sản phẩm</th>
                                            <th class="text-center" style="width: 100px;">Dung tích</th>
                                            <th class="text-end" style="width: 120px;">Đơn giá</th>
                                            <th class="text-center" style="width: 60px;">SL</th>
                                            <th class="text-end" style="width: 130px;">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($chitiet as $ct): ?>
                                            <tr>
                                                <td>
                                                    <small class="text-muted"><?php echo h($ct["tenthuonghieu"]); ?></small><br>
                                                    <span class="fw-semibold text-dark"><?php echo h($ct["tenchai"]); ?></span>
                                                </td>
                                                <td class="text-center"><?php echo ml($ct["dungtich"]); ?> ml</td>
                                                <td class="text-end text-muted"><?php echo tien($ct["dongia"]); ?></td>
                                                <td class="text-center"><?php echo (int)$ct["soluong"]; ?></td>
                                                <td class="text-end fw-bold" style="color: var(--luxury-gold-dark);"><?php echo tien($ct["thanhtien"]); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-center gap-2 flex-wrap pt-2">
                        <a href="index.php" class="btn btn-outline-dark px-4 py-2">
                            <i class="bi bi-arrow-left me-1"></i> Tiếp tục mua sắm
                        </a>
                        <?php if (!empty($dadangnhap)): ?>
                            <a href="index.php?action=lichsudon" class="btn btn-luxury-search px-4 py-2">
                                <i class="bi bi-clock-history me-1"></i> Xem lịch sử đơn hàng
                            </a>
                        <?php else: ?>
                            <a href="index.php?action=tracuudon" class="btn btn-luxury-search px-4 py-2">
                                <i class="bi bi-geo-alt me-1"></i> Tra cứu đơn hàng
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>

