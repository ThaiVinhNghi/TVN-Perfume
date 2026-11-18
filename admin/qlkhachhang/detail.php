<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <a href="index.php" class="btn btn-sm btn-outline-dark d-inline-flex align-items-center gap-1" style="border-radius: 20px; border-color: var(--luxury-border);">
                <i class="align-middle" data-feather="arrow-left" style="width: 15px; height: 15px;"></i>
                <span>Danh sách</span>
            </a>
            <div>
                <h1 class="h3 mb-0"><strong><?php echo h($khach["hoten"]); ?></strong></h1>
                <span class="text-muted small"><?php echo h($khach["email"]); ?></span>
            </div>
            <?php if ($khach["trangthai"] == 1): ?>
                <span class="badge px-3 py-2" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 20px; font-weight: 600;">
                    Hoạt động
                </span>
            <?php else: ?>
                <span class="badge px-3 py-2" style="background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 20px; font-weight: 600;">
                    Đã khóa
                </span>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?action=sua&id=<?php echo (int)$khach["id"]; ?>" class="btn btn-primary d-inline-flex align-items-center gap-1 px-3 py-2">
                <i class="align-middle" data-feather="edit-2" style="width: 15px; height: 15px;"></i>
                <span>Chỉnh sửa hồ sơ</span>
            </a>
            <?php if ($khach["trangthai"] == 1): ?>
                <a href="index.php?action=doitrangthai&id=<?php echo (int)$khach["id"]; ?>&tt=0" 
                   class="btn btn-outline-danger d-inline-flex align-items-center gap-1 px-3 py-2"
                   onclick="return confirm('Bạn có chắc muốn khóa tài khoản này?');">
                    <i class="align-middle" data-feather="lock" style="width: 15px; height: 15px;"></i>
                    <span>Khóa tài khoản</span>
                </a>
            <?php else: ?>
                <a href="index.php?action=doitrangthai&id=<?php echo (int)$khach["id"]; ?>&tt=1" 
                   class="btn btn-outline-success d-inline-flex align-items-center gap-1 px-3 py-2"
                   onclick="return confirm('Mở khóa tài khoản cho khách hàng này?');">
                    <i class="align-middle" data-feather="unlock" style="width: 15px; height: 15px;"></i>
                    <span>Mở khóa tài khoản</span>
                </a>
            <?php endif; ?>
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
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-0">
                <div class="card-body p-3">
                    <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">TỔNG ĐƠN HÀNG</div>
                    <h3 class="mb-0 mt-1 fw-bold text-dark"><?php echo (int)$khach["sodonhang"]; ?> đơn</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-0">
                <div class="card-body p-3">
                    <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">TỔNG CHI TIÊU HOÀN TẤT</div>
                    <h3 class="mb-0 mt-1 fw-bold" style="color: var(--luxury-gold-dark); font-family: var(--font-serif);">
                        <?php echo tien($khach["tongchitieu"]); ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-0">
                <div class="card-body p-3">
                    <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">ĐƠN ĐẶT GẦN NHẤT</div>
                    <h4 class="mb-0 mt-1 fw-semibold text-dark">
                        <?php echo !empty($khach["ngaydathangcuoi"]) ? date("d/m/Y H:i", strtotime($khach["ngaydathangcuoi"])) : "Chưa có"; ?>
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                        <i class="align-middle me-1" data-feather="user"></i> Thông Tin Cá Nhân
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width: 130px;" class="text-muted fw-normal">Mã khách hàng:</th>
                            <td class="fw-semibold text-dark">#<?php echo (int)$khach["id"]; ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Họ và tên:</th>
                            <td class="fw-semibold text-dark"><?php echo h($khach["hoten"]); ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Email:</th>
                            <td><a href="mailto:<?php echo h($khach["email"]); ?>" class="text-dark text-decoration-none"><?php echo h($khach["email"]); ?></a></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Số điện thoại:</th>
                            <td class="fw-semibold text-dark"><?php echo h($khach["sodienthoai"] ?: "Chưa cập nhật"); ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Trạng thái:</th>
                            <td>
                                <?php if ($khach["trangthai"] == 1): ?>
                                    <span class="badge px-2 py-1" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 12px;">
                                        Hoạt động
                                    </span>
                                <?php else: ?>
                                    <span class="badge px-2 py-1" style="background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 12px;">
                                        Đang bị khóa
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                        <i class="align-middle me-1" data-feather="map-pin"></i> Sổ Địa Chỉ Giao Hàng
                    </h5>
                    <span class="badge rounded-pill bg-light text-dark border">
                        <?php echo count($dsdiachi); ?> địa chỉ
                    </span>
                </div>
                <div class="card-body p-3">
                    <?php if (count($dsdiachi) == 0): ?>
                        <div class="text-muted text-center py-3 small">Chưa lưu địa chỉ giao hàng nào.</div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($dsdiachi as $dc): ?>
                                <div class="p-3 rounded border" style="background: #faf8f5; border-color: var(--luxury-border) !important;">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="text-dark small">
                                            <i class="align-middle me-1 text-muted" data-feather="home" style="width: 14px; height: 14px;"></i>
                                            <?php echo h($dc["diachi"]); ?>
                                        </div>
                                        <?php if (!empty($dc["macdinh"])): ?>
                                            <span class="badge px-2 py-1 ms-2" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); border-radius: 10px; font-size: 0.72rem;">
                                                Mặc định
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                        <i class="align-middle me-1" data-feather="shopping-bag"></i> Lịch Sử Đơn Hàng
                    </h5>
                    <span class="text-muted small">
                        <?php echo count($dsdonhang); ?> đơn đã đặt
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 100px;">Mã đơn</th>
                                    <th>Ngày đặt</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th class="text-end" style="width: 120px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (count($dsdonhang) == 0): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="align-middle mb-2 d-block mx-auto" data-feather="inbox" style="width: 28px; height: 28px; stroke-width: 1.5;"></i>
                                        <div>Khách hàng chưa phát sinh đơn hàng nào.</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($dsdonhang as $d): ?>
                                <?php
                                $badgeStyle = $mautt[$d["trangthai"]] ?? 'background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb;';
                                ?>
                                <tr>
                                    <td>
                                        <strong class="text-dark" style="font-family: var(--font-serif);">
                                            #<?php echo (int)$d["id"]; ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-medium"><?php echo date("d/m/Y", strtotime($d["ngay"])); ?></div>
                                        <div class="text-muted small" style="font-size: 0.72rem;"><?php echo date("H:i", strtotime($d["ngay"])); ?></div>
                                    </td>
                                    <td>
                                        <span class="fw-bold" style="color: var(--luxury-gold-dark);">
                                            <?php echo tien($d["tongtien"]); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge px-2 py-1" style="<?php echo $badgeStyle; ?> font-size: 0.75rem; border-radius: 12px; font-weight: 500;">
                                            <?php echo h($nhantt[$d["trangthai"]] ?? "?"); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="../qldonhang/index.php?action=chitiet&id=<?php echo (int)$d["id"]; ?>" 
                                           class="btn btn-sm btn-outline-dark px-2 py-1 d-inline-flex align-items-center gap-1"
                                           style="font-size: 0.75rem; border-color: var(--luxury-border);">
                                            <i class="align-middle" data-feather="eye" style="width: 13px; height: 13px;"></i>
                                            <span>Xem đơn</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>

