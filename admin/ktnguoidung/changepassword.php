<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["nguoidung"])) {
    header("Location: index.php?action=dangnhap");
    exit();
}

include("../inc/top.php");
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Đổi Mật Khẩu</strong></h1>
            <span class="text-muted small">Bảo vệ an toàn cho tài khoản quản trị của bạn</span>
        </div>
        <div>
            <a href="index.php?action=hoso" class="btn btn-outline-dark btn-sm">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại hồ sơ
            </a>
        </div>
    </div>

    <?php if (isset($msg_error)): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <strong>Lỗi:</strong> <?php echo htmlspecialchars($msg_error, ENT_QUOTES, "UTF-8"); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($msg_success)): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            <strong>Thành công:</strong> <?php echo htmlspecialchars($msg_success, ENT_QUOTES, "UTF-8"); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">Cập Nhật Mật Khẩu Quản Trị</h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="index.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                        <input type="hidden" name="action" value="xldoimatkhau">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Mật khẩu hiện tại</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="align-middle" data-feather="lock"></i></span>
                                <input class="form-control border-start-0" type="password" name="txtmatkhaucu" placeholder="Nhập mật khẩu hiện tại" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Mật khẩu mới</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="align-middle" data-feather="key"></i></span>
                                <input class="form-control border-start-0" type="password" name="txtmatkhaumoi" placeholder="Nhập mật khẩu mới (tối thiểu 6 ký tự)" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-uppercase tracking-wider">Xác nhận mật khẩu mới</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="align-middle" data-feather="check-square"></i></span>
                                <input class="form-control border-start-0" type="password" name="txtxacnhanmatkhau" placeholder="Nhập lại mật khẩu mới" required>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                            <a class="btn btn-outline-secondary px-4 py-2" href="index.php?action=hoso">Hủy bỏ</a>
                            <button class="btn btn-primary px-4 py-2" type="submit">
                                <i class="align-middle me-1" data-feather="shield"></i> Đổi mật khẩu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
