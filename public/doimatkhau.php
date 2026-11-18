<?php include("inc/top.php"); ?>

<?php
$email_default = $dadangnhap ? ($_SESSION["nguoidung"]["email"] ?? "") : ($old["txtemail"] ?? "");
?>

<div class="container my-5" style="max-width: 520px;">
    <div class="card shadow-sm border" style="border-color: var(--luxury-border); border-top: 4px solid var(--luxury-gold-dark);">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="text-uppercase tracking-wider small fw-semibold" style="color: var(--luxury-gold-dark); letter-spacing: 0.1em;">Bảo Mật Tài Khoản</span>
                <h3 class="luxury-heading mt-1 mb-2">Đổi Mật Khẩu</h3>
                <p class="text-muted small">Cập nhật mật khẩu mới an toàn cho tài khoản TVN Perfume</p>
            </div>

            <?php if (!empty($thongbao)): ?>
                <div class="alert alert-success py-2 px-3 small border-0 rounded-0 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><?php echo h($thongbao); ?></div>
                </div>
            <?php endif; ?>
            <?php if (!empty($loi)): ?>
                <div class="alert alert-danger py-2 px-3 small border-0 rounded-0 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?php echo h($loi); ?></div>
                </div>
            <?php endif; ?>

            <form method="post" action="index.php">
                <input type="hidden" name="action" value="xulydoimatkhau">

                <div class="mb-3">
                    <label class="form-label small text-uppercase tracking-wider fw-semibold">Email tài khoản <span class="text-danger">*</span></label>
                    <input type="email" class="form-control rounded-0 <?php echo $dadangnhap ? 'bg-light' : ''; ?>" name="txtemail" required value="<?php echo h($email_default); ?>" placeholder="name@example.com" <?php echo $dadangnhap ? 'readonly' : ''; ?>>
                    <?php if (!$dadangnhap): ?>
                        <small class="text-muted fst-italic" style="font-size: 0.75rem;">Nhập email bạn đã dùng để đăng ký tài khoản.</small>
                    <?php endif; ?>
                </div>

                <?php if ($dadangnhap): ?>
                    <div class="mb-3">
                        <label class="form-label small text-uppercase tracking-wider fw-semibold">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                        <input type="password" class="form-control rounded-0" name="txtmatkhaucu" required placeholder="Nhập mật khẩu hiện tại">
                    </div>
                <?php else: ?>
                    <div class="mb-3">
                        <label class="form-label small text-uppercase tracking-wider fw-semibold">Số điện thoại xác minh <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-0" name="txtsodt" required value="<?php echo h($old["txtsodt"] ?? ""); ?>" placeholder="VD: 0931082855">
                        <small class="text-muted fst-italic" style="font-size: 0.75rem;">Số điện thoại đã lưu trong hồ sơ để xác thực quyền chủ tài khoản.</small>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label small text-uppercase tracking-wider fw-semibold">Mật khẩu mới <span class="text-danger">*</span></label>
                    <input type="password" class="form-control rounded-0" name="txtmatkhaumoi" required placeholder="Tối thiểu 6 ký tự">
                </div>

                <div class="mb-4">
                    <label class="form-label small text-uppercase tracking-wider fw-semibold">Nhập lại mật khẩu mới <span class="text-danger">*</span></label>
                    <input type="password" class="form-control rounded-0" name="txtmatkhau2" required placeholder="Xác nhận mật khẩu mới">
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 mb-3 text-uppercase fw-semibold rounded-0" style="background: var(--luxury-black); letter-spacing: 0.1em; font-size: 0.85rem;">
                    Xác nhận đổi mật khẩu
                </button>

                <div class="d-flex justify-content-between align-items-center small text-muted pt-2 border-top">
                    <?php if ($dadangnhap): ?>
                        <a href="index.php?action=profile" class="text-decoration-none" style="color: var(--luxury-gold-dark);">
                            <i class="bi bi-arrow-left me-1"></i> Quay lại hồ sơ
                        </a>
                        <a href="index.php?action=lichsudon" class="text-decoration-none text-muted">
                            Đơn hàng của tôi
                        </a>
                    <?php else: ?>
                        <a href="index.php?action=dangnhap" class="text-decoration-none" style="color: var(--luxury-gold-dark);">
                            <i class="bi bi-arrow-left me-1"></i> Quay lại đăng nhập
                        </a>
                        <a href="index.php?action=dangky" class="text-decoration-none text-muted">
                            Đăng ký tài khoản
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>

