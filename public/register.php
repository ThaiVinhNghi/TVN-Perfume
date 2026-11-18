<?php include("inc/top.php"); ?>

<div class="container my-5" style="max-width: 520px;">
    <div class="card shadow-sm border" style="border-color: var(--luxury-border); border-top: 4px solid var(--luxury-gold-dark);">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="text-uppercase tracking-wider small fw-semibold" style="color: var(--luxury-gold-dark); letter-spacing: 0.1em;">Đặc Quyền Thành Viên</span>
                <h3 class="luxury-heading mt-1 mb-2">Đăng Ký Thành Viên</h3>
                <p class="text-muted small">Trở thành thành viên câu lạc bộ mùi hương TVN Perfume</p>
            </div>

            <?php if (!empty($loi)): ?>
                <div class="alert alert-danger py-2 px-3 small border-0 rounded-0"><?php echo h($loi); ?></div>
            <?php endif; ?>

            <form method="post" action="index.php">
                <input type="hidden" name="action" value="xulydangky">

                <div class="mb-3">
                    <label class="form-label small text-uppercase tracking-wider fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" class="form-control rounded-0" name="txthoten" required value="<?php echo h($hoten ?? ""); ?>" placeholder="Nguyễn Văn A">
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-7">
                        <label class="form-label small text-uppercase tracking-wider fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control rounded-0" name="txtemail" required value="<?php echo h($email ?? ""); ?>" placeholder="name@example.com">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small text-uppercase tracking-wider fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control rounded-0" name="txtsodt" required pattern="0[0-9]{9}" value="<?php echo h($sodt ?? ""); ?>" placeholder="0901234567">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-uppercase tracking-wider fw-semibold">Địa chỉ giao hàng</label>
                    <input type="text" class="form-control rounded-0" name="txtdiachi" value="<?php echo h($diachi ?? ""); ?>" placeholder="Số nhà, tên đường, phường/xã, quận/huyện...">
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small text-uppercase tracking-wider fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control rounded-0" name="txtmatkhau" required placeholder="Tối thiểu 6 ký tự">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-uppercase tracking-wider fw-semibold">Nhập lại mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control rounded-0" name="txtmatkhau2" required placeholder="Nhập lại mật khẩu">
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 mb-3 text-uppercase fw-semibold rounded-0" style="background: var(--luxury-black); letter-spacing: 0.1em; font-size: 0.85rem;">Tạo tài khoản</button>

                <div class="text-center small text-muted">
                    Đã có tài khoản? <a href="index.php?action=dangnhap" class="fw-semibold text-decoration-none" style="color: var(--luxury-gold-dark);">Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>

