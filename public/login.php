<?php include("inc/top.php"); ?>

<div class="container my-5" style="max-width: 480px;">
    <div class="card shadow-sm border" style="border-color: var(--luxury-border); border-top: 4px solid var(--luxury-gold-dark);">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="text-uppercase tracking-wider small fw-semibold" style="color: var(--luxury-gold-dark); letter-spacing: 0.1em;">Thành Viên</span>
                <h3 class="luxury-heading mt-1 mb-2">Đăng Nhập Tài Khoản</h3>
                <p class="text-muted small">Khám phá các kiệt tác hương thơm nghệ thuật tại TVN Perfume</p>
            </div>

            <?php if (!empty($thongbao)): ?>
                <div class="alert alert-success py-2 px-3 small border-0 rounded-0"><?php echo h($thongbao); ?></div>
            <?php endif; ?>
            <?php if (!empty($loi)): ?>
                <div class="alert alert-danger py-2 px-3 small border-0 rounded-0"><?php echo h($loi); ?></div>
            <?php endif; ?>

            <form method="post" action="index.php">
                <input type="hidden" name="action" value="xulydangnhap">

                <div class="mb-3">
                    <label class="form-label small text-uppercase tracking-wider fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control rounded-0" name="txtemail" required value="<?php echo h($email ?? ""); ?>" placeholder="name@example.com">
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small text-uppercase tracking-wider fw-semibold mb-0">Mật khẩu <span class="text-danger">*</span></label>
                        <a href="index.php?action=doimatkhau" class="small text-decoration-none fw-semibold" style="color: var(--luxury-gold-dark);">Quên / Đổi mật khẩu?</a>
                    </div>
                    <input type="password" class="form-control rounded-0" name="txtmatkhau" required placeholder="Nhập mật khẩu">
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 mb-3 text-uppercase fw-semibold rounded-0" style="background: var(--luxury-black); letter-spacing: 0.1em; font-size: 0.85rem;">Đăng nhập</button>

                <div class="text-center small text-muted">
                    Chưa có tài khoản? <a href="index.php?action=dangky" class="fw-semibold text-decoration-none" style="color: var(--luxury-gold-dark);">Đăng ký ngay</a>
                </div>
                <div class="text-center small text-muted mt-2">
                    <a href="index.php?action=doimatkhau" class="text-decoration-none" style="color: #6c757d;"><i class="bi bi-key me-1"></i>Đổi mật khẩu tài khoản</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>

