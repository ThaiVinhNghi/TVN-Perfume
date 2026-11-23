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

                <div class="d-flex align-items-center my-3">
                    <hr class="flex-grow-1 my-0" style="border-color: #e5e5e5;">
                    <span class="px-3 text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em; font-weight: 500;">Hoặc</span>
                    <hr class="flex-grow-1 my-0" style="border-color: #e5e5e5;">
                </div>

                <button type="button" class="btn btn-outline-secondary w-100 py-2 mb-3 d-flex align-items-center justify-content-center gap-2 rounded-0 shadow-sm" style="border-color: #dadce0; background: #ffffff; color: #3c4043; font-size: 0.85rem; font-weight: 500;" data-bs-toggle="modal" data-bs-target="#modalGoogleLogin">
                    <svg width="18" height="18" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    <span>Đăng nhập bằng Gmail</span>
                </button>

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

<div class="modal fade" id="modalGoogleLogin" tabindex="-1" aria-labelledby="modalGoogleLoginLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0 pb-0 pt-4 px-4 justify-content-center position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center">
                    <svg width="28" height="28" viewBox="0 0 48 48" class="mb-2">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    <h5 class="modal-title fw-normal" id="modalGoogleLoginLabel" style="font-family: 'Be Vietnam Pro', sans-serif; font-size: 1.15rem; color: #202124;">Chọn tài khoản Google</h5>
                    <p class="text-muted small mb-0">để tiếp tục đến <strong style="color: #202124;">TVN Perfume</strong></p>
                </div>
            </div>
            <div class="modal-body p-4">
                <div class="list-group list-group-flush mb-3">
                    <form method="post" action="index.php" class="w-100 mb-0">
                        <input type="hidden" name="action" value="xulydangnhapgoogle">
                        <input type="hidden" name="google_email" value="nguyen@gmail.com">
                        <input type="hidden" name="google_name" value="Thái Trọng Nguyên">
                        <button type="submit" class="list-group-item list-group-item-action border-top border-bottom py-3 px-2 d-flex align-items-center gap-3">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-semibold shadow-sm" style="width: 40px; height: 40px; background: #1a73e8; font-size: 1.05rem; flex-shrink: 0;">
                                N
                            </div>
                            <div class="text-start flex-grow-1 overflow-hidden">
                                <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">Thái Trọng Nguyên</div>
                                <div class="text-muted small text-truncate">nguyen@gmail.com</div>
                            </div>
                            <i class="bi bi-chevron-right text-muted small"></i>
                        </button>
                    </form>

                    <form method="post" action="index.php" class="w-100 mb-0">
                        <input type="hidden" name="action" value="xulydangnhapgoogle">
                        <input type="hidden" name="google_email" value="nghithai2005@gmail.com">
                        <input type="hidden" name="google_name" value="Thái Vĩnh Bo">
                        <button type="submit" class="list-group-item list-group-item-action border-bottom py-3 px-2 d-flex align-items-center gap-3">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-semibold shadow-sm" style="width: 40px; height: 40px; background: #e37400; font-size: 1.05rem; flex-shrink: 0;">
                                B
                            </div>
                            <div class="text-start flex-grow-1 overflow-hidden">
                                <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">Thái Vĩnh Bo</div>
                                <div class="text-muted small text-truncate">nghithai2005@gmail.com</div>
                            </div>
                            <i class="bi bi-chevron-right text-muted small"></i>
                        </button>
                    </form>
                </div>

                <div class="border rounded-2 p-3 bg-light">
                    <a class="d-flex align-items-center justify-content-between text-decoration-none text-dark fw-medium" data-bs-toggle="collapse" href="#collapseOtherGoogle" role="button" aria-expanded="false" aria-controls="collapseOtherGoogle" style="font-size: 0.88rem;">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-person-plus text-primary fs-5"></i>
                            Sử dụng một tài khoản Gmail khác
                        </span>
                        <i class="bi bi-chevron-down text-muted small"></i>
                    </a>
                    <div class="collapse mt-3" id="collapseOtherGoogle">
                        <form method="post" action="index.php">
                            <input type="hidden" name="action" value="xulydangnhapgoogle">
                            <div class="mb-2">
                                <label class="form-label small text-muted mb-1">Địa chỉ Gmail</label>
                                <input type="email" class="form-control form-control-sm rounded-1" name="google_email" required placeholder="vidu@gmail.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted mb-1">Họ và tên của bạn</label>
                                <input type="text" class="form-control form-control-sm rounded-1" name="google_name" placeholder="Nguyễn Văn A">
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100 rounded-1 py-2 fw-semibold" style="background: #1a73e8; border-color: #1a73e8;">
                                Tiếp tục với Gmail này
                            </button>
                        </form>
                    </div>
                </div>

                <p class="text-muted small text-center mt-4 mb-0" style="font-size: 0.75rem; line-height: 1.4;">
                    Để tiếp tục, Google sẽ chia sẻ tên, địa chỉ email và ảnh hồ sơ của bạn với TVN Perfume theo Chính sách quyền riêng tư.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>
