<?php include("inc/top.php"); ?>

<?php
$msg = $_SESSION["profile_msg"] ?? "";
$err = $_SESSION["profile_err"] ?? "";
unset($_SESSION["profile_msg"], $_SESSION["profile_err"]);

$u = $_SESSION["nguoidung"] ?? [];
$hoten = $u["hoten"] ?? "";
$email = $u["email"] ?? "";
$sdt = $u["sodienthoai"] ?? "";
$initial = mb_strtoupper(mb_substr(trim($hoten ?: "U"), 0, 1));
?>

<div class="container py-4 mb-5">
    <div class="d-flex flex-wrap gap-2 mb-4 border-bottom pb-3 align-items-center justify-content-between">
        <div class="d-flex gap-2">
            <a href="index.php?action=profile" class="btn btn-luxury-search rounded-pill px-3 py-2 fw-semibold">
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
            <a href="index.php?action=doihang" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-arrow-repeat me-1"></i> Đổi hàng
            </a>
            <a href="index.php?action=trahang" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-arrow-return-left me-1"></i> Trả hàng
            </a>
        </div>
        <span class="text-muted small">Xin chào, <strong><?php echo h($hoten); ?></strong></span>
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

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 text-center p-4" style="background: #faf8f5; border: 1px solid var(--luxury-border) !important;">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" 
                     style="width: 88px; height: 88px; background: linear-gradient(135deg, var(--luxury-gold-dark, #a37a4c), var(--luxury-gold, #c5a880)); color: #ffffff; font-size: 2.2rem; font-family: var(--font-serif); font-weight: 700; box-shadow: 0 4px 15px rgba(197, 168, 128, 0.35);">
                    <?php echo h($initial); ?>
                </div>

                <h2 class="h5 fw-bold mb-1 text-dark" style="font-family: var(--font-serif);"><?php echo h($hoten); ?></h2>
                <div class="text-muted small mb-2"><i class="bi bi-envelope me-1"></i><?php echo h($email); ?></div>
                <div class="text-muted small mb-3"><i class="bi bi-telephone me-1"></i><?php echo h($sdt ?: "Chưa cập nhật số điện thoại"); ?></div>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    <span class="badge bg-warning text-dark border px-3 py-2 fw-semibold">
                        <i class="bi bi-gem me-1"></i> Thành viên TVN Club
                    </span>
                    <span class="badge bg-success px-3 py-2 fw-semibold">
                        <i class="bi bi-shield-check me-1"></i> Đã xác thực
                    </span>
                </div>

                <hr class="my-2 border-secondary-subtle">

                <div class="row g-2 text-start pt-3">
                    <div class="col-6">
                        <div class="p-2 bg-white rounded border text-center">
                            <span class="text-muted d-block small">Đơn hàng</span>
                            <strong class="fs-5 text-dark"><?php echo (int)($sodon ?? 0); ?></strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-white rounded border text-center">
                            <span class="text-muted d-block small">Tổng chi tiêu</span>
                            <strong class="fs-6" style="color: var(--luxury-gold-dark);"><?php echo number_format((float)($tongchitieu ?? 0), 0, ',', '.'); ?>đ</strong>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-2">
                    <a href="index.php?action=lichsudon" class="btn btn-outline-dark w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2 small fw-semibold">
                        <i class="bi bi-clock-history"></i> Xem lịch sử đơn hàng
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 mb-4" style="border: 1px solid var(--luxury-border) !important;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark d-flex align-items-center gap-2" style="font-family: var(--font-serif); font-size: 1.05rem;">
                        <i class="bi bi-person-lines-fill" style="color: var(--luxury-gold-dark);"></i>
                        Thông tin tài khoản & Địa chỉ giao hàng
                    </h2>
                </div>
                <div class="card-body p-4">
                    <form action="index.php?action=capnhatprofile" method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Họ và tên *</label>
                                <input type="text" name="txthoten" class="form-control" value="<?php echo h($hoten); ?>" required style="border-color: var(--luxury-border);">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email tài khoản</label>
                                <input type="email" class="form-control bg-light" value="<?php echo h($email); ?>" readonly disabled style="border-color: var(--luxury-border);">
                                <small class="text-muted fst-italic" style="font-size: 0.72rem;">Email dùng để đăng nhập và nhận biên lai đơn hàng.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Số điện thoại nhận hàng *</label>
                                <input type="text" name="txtsodienthoai" class="form-control" value="<?php echo h($sdt); ?>" required placeholder="VD: 0931082855" style="border-color: var(--luxury-border);">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Vai trò tài khoản</label>
                                <input type="text" class="form-control bg-light" value="<?php echo in_array((int)($u["loai"] ?? 3), [1, 2], true) ? "Quản trị viên / Nhân viên" : "Khách hàng thân thiết"; ?>" readonly disabled style="border-color: var(--luxury-border);">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Địa chỉ giao hàng mặc định</label>
                                <textarea name="txtdiachi" rows="2" class="form-control" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố" style="border-color: var(--luxury-border);"><?php echo h($diachiMacDinh ?? ""); ?></textarea>
                                <small class="text-muted fst-italic" style="font-size: 0.72rem;">Địa chỉ này sẽ được tự động điền khi quý khách đặt đơn hàng mới.</small>
                            </div>
                        </div>

                        <div class="text-end mt-4 pt-2">
                            <button type="submit" class="btn btn-luxury-search px-4 py-2 fw-semibold">
                                <i class="bi bi-save me-1"></i> Lưu thay đổi hồ sơ
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3" style="border: 1px solid var(--luxury-border) !important;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark d-flex align-items-center gap-2" style="font-family: var(--font-serif); font-size: 1.05rem;">
                        <i class="bi bi-shield-lock" style="color: var(--luxury-gold-dark);"></i>
                        Đổi mật khẩu bảo mật
                    </h2>
                </div>
                <div class="card-body p-4">
                    <form action="index.php?action=doimatkhauprofile" method="post">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Mật khẩu hiện tại *</label>
                                <input type="password" name="txtmatkhaucu" class="form-control" required placeholder="••••••••" style="border-color: var(--luxury-border);">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Mật khẩu mới *</label>
                                <input type="password" name="txtmatkhaumoi" class="form-control" required placeholder="Tối thiểu 6 ký tự" style="border-color: var(--luxury-border);">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Xác nhận mật khẩu mới *</label>
                                <input type="password" name="txtmatkhauxacnhan" class="form-control" required placeholder="Nhập lại mật khẩu mới" style="border-color: var(--luxury-border);">
                            </div>
                        </div>

                        <div class="text-end mt-4 pt-2">
                            <button type="submit" class="btn btn-outline-dark px-4 py-2 fw-semibold">
                                <i class="bi bi-key me-1"></i> Cập nhật mật khẩu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>

