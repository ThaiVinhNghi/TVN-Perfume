<?php
include("../inc/top.php");
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Nhân Viên &amp; Phân Quyền</strong></h1>
            <span class="text-muted small">Phân chia quyền hạn nội bộ giữa Quản trị viên (Admin - Toàn quyền) và Nhân viên (Staff - Quyền hạn chế)</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="../qlkhachhang/index.php" class="btn btn-outline-secondary px-3 py-2 rounded-2">
                <i class="align-middle me-1" data-feather="users"></i> Xem Quản lý khách hàng
            </a>
            <a href="index.php?action=them" class="btn text-white px-3 py-2 rounded-2" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
                <i class="align-middle me-1" data-feather="user-plus"></i> Thêm nhân viên mới
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em; font-size: 0.72rem;">TỔNG NHÂN SỰ</span>
                            <h3 class="mb-0 mt-1 fw-bold text-dark"><?= (int)($thongke["tong"] ?? 0) ?></h3>
                        </div>
                        <div class="stat-luxury-dark rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="align-middle text-dark" data-feather="users" style="width: 20px; height: 20px;"></i>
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
                            <span class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em; font-size: 0.72rem;">QUẢN TRỊ VIÊN (FULL)</span>
                            <h3 class="mb-0 mt-1 fw-bold text-danger"><?= (int)($thongke["admin_count"] ?? 0) ?></h3>
                        </div>
                        <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #fee2e2; color: #dc2626;">
                            <i class="align-middle" data-feather="shield" style="width: 20px; height: 20px;"></i>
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
                            <span class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em; font-size: 0.72rem;">NHÂN VIÊN VẬN HÀNH</span>
                            <h3 class="mb-0 mt-1 fw-bold text-primary"><?= (int)($thongke["nhanvien_count"] ?? 0) ?></h3>
                        </div>
                        <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #eff6ff; color: #2563eb;">
                            <i class="align-middle" data-feather="user-check" style="width: 20px; height: 20px;"></i>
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
                            <span class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em; font-size: 0.72rem;">ĐANG HOẠT ĐỘNG</span>
                            <h3 class="mb-0 mt-1 fw-bold text-success"><?= (int)($thongke["hoatdong_count"] ?? 0) ?></h3>
                        </div>
                        <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #ecfdf5; color: #059669;">
                            <i class="align-middle" data-feather="check-circle" style="width: 20px; height: 20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold" style="font-size: 0.95rem;">
                <i class="align-middle me-1 text-muted" data-feather="list"></i> Danh Sách Tài Khoản Nhân Sự
            </h5>
            <span class="badge bg-light text-dark border">Chỉ hiển thị Quản trị viên &amp; Nhân viên</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #faf8f5;">
                    <tr class="text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <th class="ps-3 py-3">Nhân sự</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò</th>
                        <th>Quyền can thiệp hệ thống</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3">Phân quyền &amp; Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($nhanvien)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Chưa có tài khoản nhân sự nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($nhanvien as $u): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; background: <?= ((int)$u["loai"] === 1 ? '#fee2e2; color:#dc2626;' : '#eff6ff; color:#2563eb;') ?>">
                                            <?= mb_strtoupper(mb_substr($u["hoten"] ?: $u["email"], 0, 1, "UTF-8"), "UTF-8") ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 0.88rem;"><?= h($u["hoten"] ?: "Chưa đặt tên") ?></div>
                                            <div class="text-muted small" style="font-size: 0.76rem;"><?= h($u["email"]) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="small"><i class="align-middle me-1 text-muted" data-feather="phone" style="width: 13px; height: 13px;"></i><?= h($u["sodienthoai"] ?: "—") ?></span>
                                </td>
                                <td>
                                    <?php if ((int)$u["loai"] === 1): ?>
                                        <span class="badge bg-danger px-2 py-1"><i class="align-middle me-1" data-feather="shield" style="width: 12px; height: 12px;"></i> Quản trị viên</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary px-2 py-1"><i class="align-middle me-1" data-feather="user-check" style="width: 12px; height: 12px;"></i> Nhân viên</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int)$u["loai"] === 1): ?>
                                        <div class="small fw-semibold text-danger">
                                            <i class="align-middle me-1" data-feather="check-circle" style="width: 13px; height: 13px;"></i> Full toàn quyền (Quản trị, Báo cáo, Khuyến mãi, Cấu hình, Kho, Khách hàng, Đơn)
                                        </div>
                                    <?php else: ?>
                                        <div class="small text-muted" style="line-height: 1.4;">
                                            <span class="text-primary fw-semibold"><i class="align-middle me-1" data-feather="check" style="width: 13px; height: 13px;"></i> Quyền hạn chế:</span> Đơn hàng, Khách hàng, Đổi trả, Đánh giá, Kho sản phẩm.<br>
                                            <span class="text-danger" style="font-size: 0.72rem;"><i class="align-middle me-1" data-feather="lock" style="width: 11px; height: 11px;"></i> Không vào: Doanh thu, Khuyến mãi, Phân quyền nhân sự, Cấu hình web</span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int)$u["trangthai"] === 1): ?>
                                        <span class="badge bg-success"><i class="align-middle me-1" data-feather="check" style="width: 12px; height: 12px;"></i> Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="align-middle me-1" data-feather="slash" style="width: 12px; height: 12px;"></i> Đã khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <?php if ((int)$u["id"] === (int)($_SESSION["nguoidung"]["id"] ?? 0)): ?>
                                        <span class="badge bg-light text-muted border px-2 py-1"><i class="align-middle me-1" data-feather="user" style="width: 12px; height: 12px;"></i> Tài khoản của bạn</span>
                                    <?php else: ?>
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-sm btn-outline-dark dropdown-toggle px-2 py-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-color: var(--luxury-gold-dark); font-size: 0.78rem;">
                                                    <i data-feather="sliders" style="width: 13px; height: 13px;" class="me-1"></i> Đổi quyền
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-1" style="font-size: 0.82rem;">
                                                    <?php if ((int)$u["loai"] !== 1): ?>
                                                        <li>
                                                            <form method="post" action="index.php" class="m-0">
                                                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION["csrf_token"] ?? "") ?>">
                                                                <input type="hidden" name="action" value="doiloai">
                                                                <input type="hidden" name="email" value="<?= h($u["email"] ?? "") ?>">
                                                                <input type="hidden" name="loai" value="1">
                                                                <button type="submit" class="dropdown-item py-2 text-danger" onclick="return confirm('Xác nhận nâng cấp tài khoản này lên Quản trị viên (Toàn quyền hệ thống)?');">
                                                                    <i data-feather="shield" style="width: 14px; height: 14px;" class="me-2 text-danger"></i> Nâng lên Quản trị viên (Full)
                                                                </button>
                                                            </form>
                                                        </li>
                                                    <?php endif; ?>
                                                    <?php if ((int)$u["loai"] !== 2): ?>
                                                        <li>
                                                            <form method="post" action="index.php" class="m-0">
                                                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION["csrf_token"] ?? "") ?>">
                                                                <input type="hidden" name="action" value="doiloai">
                                                                <input type="hidden" name="email" value="<?= h($u["email"] ?? "") ?>">
                                                                <input type="hidden" name="loai" value="2">
                                                                <button type="submit" class="dropdown-item py-2 text-primary" onclick="return confirm('Xác nhận chuyển tài khoản này sang Nhân viên (Quyền hạn chế)?');">
                                                                    <i data-feather="user-check" style="width: 14px; height: 14px;" class="me-2 text-primary"></i> Đặt làm Nhân viên (Hạn chế)
                                                                </button>
                                                            </form>
                                                        </li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>

                                            <form method="post" action="index.php" class="d-inline m-0">
                                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION["csrf_token"] ?? "") ?>">
                                                <input type="hidden" name="action" value="khoa">
                                                <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">
                                                <?php if ((int)$u["trangthai"] === 1): ?>
                                                    <input type="hidden" name="trangthai" value="0">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 0.78rem;" onclick="return confirm('Bạn có chắc muốn khóa tài khoản nhân viên này?');" title="Khóa tài khoản">
                                                        <i data-feather="lock" style="width: 13px; height: 13px;"></i> Khóa
                                                    </button>
                                                <?php else: ?>
                                                    <input type="hidden" name="trangthai" value="1">
                                                    <button type="submit" class="btn btn-sm btn-outline-success px-2 py-1" style="font-size: 0.78rem;" onclick="return confirm('Kích hoạt mở lại tài khoản này?');" title="Mở khóa tài khoản">
                                                        <i data-feather="unlock" style="width: 13px; height: 13px;"></i> Mở khóa
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
