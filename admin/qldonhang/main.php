<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Đơn Hàng</strong></h1>
            <span class="text-muted small">Theo dõi đơn hàng, cập nhật trạng thái giao vận và in phiếu xuất kho</span>
        </div>
        <div>
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.8rem; padding: 0.45rem 0.9rem; border-radius: 20px;">
                Tổng cộng: <?php echo array_sum($demtheott); ?> đơn hàng
            </span>
        </div>
    </div>

    <?php if ($thongbao != ""): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            <?php echo h($thongbao); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($loi != ""): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <?php echo h($loi); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a class="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2" 
           style="<?php echo $tt == -1 ? 'background: var(--luxury-black); color: var(--luxury-gold-light); border: 1px solid var(--luxury-gold); font-weight: 600;' : 'background: #ffffff; color: var(--luxury-text); border: 1px solid var(--luxury-border); font-weight: 500;'; ?> border-radius: 20px; text-decoration: none;"
           href="index.php">
            <span>Tất cả</span>
            <span class="badge rounded-pill" style="<?php echo $tt == -1 ? 'background: var(--luxury-gold); color: var(--luxury-black);' : 'background: #f1ece4; color: var(--luxury-black);'; ?>">
                <?php echo array_sum($demtheott); ?>
            </span>
        </a>
        <?php foreach ([1, 2, 3, 4, 0] as $k): ?>
            <a class="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2" 
               style="<?php echo $tt === $k ? 'background: var(--luxury-black); color: var(--luxury-gold-light); border: 1px solid var(--luxury-gold); font-weight: 600;' : 'background: #ffffff; color: var(--luxury-text); border: 1px solid var(--luxury-border); font-weight: 500;'; ?> border-radius: 20px; text-decoration: none;"
               href="index.php?tt=<?php echo $k; ?>">
                <span><?php echo h($nhantt[$k]); ?></span>
                <span class="badge rounded-pill" style="<?php echo $tt === $k ? 'background: var(--luxury-gold); color: var(--luxury-black);' : 'background: #f1ece4; color: var(--luxury-black);'; ?>">
                    <?php echo $demtheott[$k] ?? 0; ?>
                </span>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                <i class="align-middle me-1" data-feather="truck"></i> Danh Sách Đơn Hàng
            </h5>
            <span class="text-muted small">
                Hiển thị <?php echo count($dsdon); ?> đơn
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 110px;">Mã đơn</th>
                            <th style="width: 160px;">Ngày đặt</th>
                            <th>Khách hàng</th>
                            <th style="width: 160px;">Tổng tiền</th>
                            <th style="width: 150px;">Trạng thái</th>
                            <th class="text-end" style="width: 130px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($dsdon) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="align-middle mb-2 d-block mx-auto" data-feather="inbox" style="width: 32px; height: 32px; stroke-width: 1.5;"></i>
                                <div>Chưa có đơn hàng nào trong mục này.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($dsdon as $d): ?>
                        <?php
                        $badgeStyles = [
                            1 => 'background: #fffbeb; color: #b45309; border: 1px solid #fde68a;',
                            2 => 'background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;',
                            3 => 'background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;',
                            4 => 'background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;',
                            0 => 'background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb;'
                        ];
                        $badgeStyle = $badgeStyles[$d["trangthai"]] ?? 'background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb;';
                        ?>
                        <tr>
                            <td>
                                <strong class="text-dark" style="font-family: var(--font-serif); font-size: 0.95rem;">
                                    #<?php echo (int)$d["id"]; ?>
                                </strong>
                            </td>
                            <td>
                                <div class="text-dark small fw-medium"><?php echo date("d/m/Y", strtotime($d["ngay"])); ?></div>
                                <div class="text-muted small" style="font-size: 0.75rem;"><?php echo date("H:i", strtotime($d["ngay"])); ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo h($d["hoten"]); ?></div>
                                <div class="text-muted small"><?php echo h($d["email"]); ?></div>
                            </td>
                            <td>
                                <div>
                                    <span class="fw-bold" style="color: var(--luxury-gold-dark); font-size: 0.95rem;">
                                        <?php echo tien($d["tongtien"]); ?>
                                    </span>
                                </div>
                                <div class="mt-1">
                                    <?php if (($d["phuongthuc_tt"] ?? "cod") === "vnpay"): ?>
                                        <?php if (!empty($d["datt"])): ?>
                                            <span class="badge px-2 py-0" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 0.7rem;">
                                                VNPAY (Đã TT)
                                            </span>
                                        <?php else: ?>
                                            <span class="badge px-2 py-0" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.7rem;">
                                                VNPAY (Chờ TT)
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge px-2 py-0 bg-light text-dark border" style="font-size: 0.7rem;">
                                            COD (Tiền mặt)
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge px-2 py-1" style="<?php echo $badgeStyle; ?> font-size: 0.78rem; font-weight: 500; border-radius: 12px;">
                                    <?php echo h($nhantt[$d["trangthai"]] ?? "?"); ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="index.php?action=chitiet&id=<?php echo (int)$d["id"]; ?>" 
                                   class="btn btn-sm btn-outline-dark px-3 py-1 d-inline-flex align-items-center gap-1"
                                   style="font-size: 0.78rem; border-color: var(--luxury-border);">
                                    <i class="align-middle" data-feather="eye" style="width: 14px; height: 14px;"></i>
                                    <span>Chi tiết</span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($sotrang > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $sotrang; $i++): ?>
                    <li class="page-item <?php echo $i == $trang ? "active" : ""; ?>">
                        <a class="page-link" 
                           style="<?php echo $i == $trang ? 'background: var(--luxury-black); border-color: var(--luxury-black); color: var(--luxury-gold-light);' : 'color: var(--luxury-black); border-color: var(--luxury-border);'; ?>" 
                           href="index.php?<?php echo $tt >= 0 ? "tt=" . $tt . "&" : ""; ?>trang=<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php include("../inc/bottom.php"); ?>