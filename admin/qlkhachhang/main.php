<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Khách Hàng</strong></h1>
            <span class="text-muted small">Hồ sơ khách hàng, sổ địa chỉ và tổng hợp lịch sử đặt hàng</span>
        </div>
        <div>
            <a href="index.php?action=them" class="btn btn-primary px-3 py-2 d-inline-flex align-items-center gap-1">
                <i class="align-middle" data-feather="user-plus" style="width: 16px; height: 16px;"></i>
                <span>Thêm khách hàng</span>
            </a>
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

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">TỔNG KHÁCH HÀNG</span>
                            <h3 class="mb-0 mt-1 fw-bold text-dark"><?php echo (int)($thongke["tongkhach"] ?? 0); ?></h3>
                        </div>
                        <div class="stat-luxury-dark rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="align-middle" data-feather="users" style="width: 22px; height: 22px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">HOẠT ĐỘNG</span>
                            <h3 class="mb-0 mt-1 fw-bold text-success"><?php echo (int)($thongke["khachdanghoatdong"] ?? 0); ?></h3>
                        </div>
                        <div class="stat-luxury-gold rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="align-middle" data-feather="user-check" style="width: 22px; height: 22px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">ĐÃ PHÁT SINH ĐƠN</span>
                            <h3 class="mb-0 mt-1 fw-bold text-dark"><?php echo (int)($thongke["khachdamua"] ?? 0); ?></h3>
                        </div>
                        <div class="stat-luxury-dark rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="align-middle" data-feather="shopping-bag" style="width: 22px; height: 22px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">CHI TIÊU TÍCH LŨY</span>
                            <h4 class="mb-0 mt-1 fw-bold" style="color: var(--luxury-gold-dark); font-family: var(--font-serif);"><?php echo tien($thongke["tongdoanhthu"] ?? 0); ?></h4>
                        </div>
                        <div class="stat-luxury-gold rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="align-middle" data-feather="dollar-sign" style="width: 22px; height: 22px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form method="get" action="index.php" class="row g-2 align-items-center">
                <div class="col-md-9 col-sm-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-color: var(--luxury-border);">
                            <i class="align-middle text-muted" data-feather="search" style="width: 16px; height: 16px;"></i>
                        </span>
                        <input type="text" name="tukhoa" class="form-control border-start-0" 
                               style="border-color: var(--luxury-border);" 
                               placeholder="Tìm theo họ tên, email hoặc số điện thoại..." 
                               value="<?php echo h($tukhoa); ?>">
                    </div>
                </div>
                <div class="col-md-3 col-sm-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Tìm kiếm</button>
                    <?php if ($tukhoa !== ""): ?>
                        <a href="index.php" class="btn btn-outline-secondary" title="Xóa bộ lọc">Xóa</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                <i class="align-middle me-1" data-feather="users"></i> Danh Sách Khách Hàng
            </h5>
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.8rem; padding: 0.4rem 0.85rem; border-radius: 20px;">
                Tìm thấy <?php echo (int)$tongso; ?> khách hàng
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">STT</th>
                            <th>Khách hàng</th>
                            <th style="width: 130px;">Số điện thoại</th>
                            <th>Địa chỉ mặc định</th>
                            <th class="text-center" style="width: 100px;">Đơn hàng</th>
                            <th class="text-end" style="width: 150px;">Tổng chi tiêu</th>
                            <th class="text-center" style="width: 130px;">Trạng thái</th>
                            <th class="text-end" style="width: 140px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($dskhachhang) == 0): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="align-middle mb-2 d-block mx-auto" data-feather="inbox" style="width: 32px; height: 32px; stroke-width: 1.5;"></i>
                                <div>Chưa có khách hàng nào phù hợp với điều kiện tìm kiếm.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($dskhachhang as $idx => $k): ?>
                        <?php
                        $ten = trim($k["hoten"]);
                        $initial = mb_strtoupper(mb_substr($ten !== "" ? $ten : "K", 0, 1, "UTF-8"), "UTF-8");
                        ?>
                        <tr>
                            <td class="text-muted small"><?php echo ($trang - 1) * $moitrang + $idx + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                                         style="width: 38px; height: 38px; background: rgba(197, 168, 128, 0.15); color: var(--luxury-gold-dark); border: 1px solid rgba(197, 168, 128, 0.3); font-size: 0.95rem; flex-shrink: 0;">
                                        <?php echo h($initial); ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">
                                            <a href="index.php?action=chitiet&id=<?php echo (int)$k["id"]; ?>" class="text-dark text-decoration-none">
                                                <?php echo h($k["hoten"]); ?>
                                            </a>
                                        </div>
                                        <div class="text-muted small"><?php echo h($k["email"]); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium text-dark small"><?php echo h($k["sodienthoai"] ?: "Chưa cập nhật"); ?></span>
                            </td>
                            <td>
                                <span class="text-muted small text-truncate d-inline-block" style="max-width: 250px;">
                                    <?php echo h($k["diachimacdinh"] ?: "Chưa có địa chỉ"); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-light text-dark border px-2 py-1">
                                    <?php echo (int)$k["sodonhang"]; ?>
                                </span>
                            </td>
                            <td class="text-end fw-bold" style="color: var(--luxury-gold-dark);">
                                <?php echo tien($k["tongchitieu"]); ?>
                            </td>
                            <td class="text-center">
                                <?php if ($k["trangthai"] == 1): ?>
                                    <span class="badge px-2 py-1" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 12px; font-weight: 500;">
                                        Hoạt động
                                    </span>
                                <?php else: ?>
                                    <span class="badge px-2 py-1" style="background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 12px; font-weight: 500;">
                                        Đã khóa
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="index.php?action=chitiet&id=<?php echo (int)$k["id"]; ?>" 
                                       class="btn btn-sm btn-outline-dark p-1" title="Xem hồ sơ & lịch sử mua">
                                        <i class="align-middle" data-feather="eye" style="width: 14px; height: 14px;"></i>
                                    </a>
                                    <a href="index.php?action=sua&id=<?php echo (int)$k["id"]; ?>" 
                                       class="btn btn-sm btn-outline-dark p-1" title="Chỉnh sửa">
                                        <i class="align-middle" data-feather="edit-2" style="width: 14px; height: 14px;"></i>
                                    </a>
                                    <?php if ($k["trangthai"] == 1): ?>
                                        <a href="index.php?action=doitrangthai&id=<?php echo (int)$k["id"]; ?>&tt=0" 
                                           class="btn btn-sm btn-outline-danger p-1" title="Khóa tài khoản"
                                           onclick="return confirm('Bạn có chắc muốn khóa tài khoản khách hàng này?');">
                                            <i class="align-middle" data-feather="lock" style="width: 14px; height: 14px;"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="index.php?action=doitrangthai&id=<?php echo (int)$k["id"]; ?>&tt=1" 
                                           class="btn btn-sm btn-outline-success p-1" title="Mở khóa tài khoản"
                                           onclick="return confirm('Mở khóa tài khoản cho khách hàng này?');">
                                            <i class="align-middle" data-feather="unlock" style="width: 14px; height: 14px;"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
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
                           href="index.php?<?php echo $tukhoa !== "" ? "tukhoa=" . urlencode($tukhoa) . "&" : ""; ?>trang=<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php include("../inc/bottom.php"); ?>

