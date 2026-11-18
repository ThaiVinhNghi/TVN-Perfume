<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["nguoidung"])) {
    header("Location: index.php?action=dangnhap");
    exit();
}

include("../inc/top.php");

$user = $_SESSION["nguoidung"];
$hinhanh = $user["hinhanh"] ?? "";
if (empty($hinhanh) || !file_exists("../../images/users/" . $hinhanh)) {
    $imgSrc = "../../images/users/user.png";
} else {
    $imgSrc = "../../images/users/" . htmlspecialchars($hinhanh, ENT_QUOTES, "UTF-8");
}

$loaiText = "Quản trị viên";
if ((int)($user["loai"] ?? 0) === 2) {
    $loaiText = "Nhân viên";
} elseif ((int)($user["loai"] ?? 0) === 3) {
    $loaiText = "Khách hàng";
}
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Hồ Sơ Quản Trị</strong></h1>
            <span class="text-muted small">Cập nhật thông tin tài khoản và thông tin liên hệ cá nhân</span>
        </div>
        <div>
            <a href="index.php?action=macdinh" class="btn btn-outline-dark btn-sm">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Bảng điều khiển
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

    <div class="row">
        <!-- Cột tóm tắt hồ sơ (Profile Summary) -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-body text-center p-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img class="rounded-circle shadow-sm"
                             src="<?php echo $imgSrc; ?>"
                             alt="<?php echo htmlspecialchars($user["hoten"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                             style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #c5a880;">
                        <span class="position-absolute bottom-0 end-0 p-2 bg-success border border-white rounded-circle" title="Đang trực tuyến"></span>
                    </div>

                    <h4 class="mb-1" style="font-family: var(--font-serif); font-size: 1.45rem; font-weight: 700; letter-spacing: 0.03em;">
                        <?php echo htmlspecialchars($user["hoten"] ?? "Chưa đặt tên", ENT_QUOTES, "UTF-8"); ?>
                    </h4>

                    <div class="mb-3">
                        <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; padding: 0.35rem 0.8rem; border-radius: 20px;">
                            <?php echo $loaiText; ?>
                        </span>
                    </div>

                    <hr class="my-3" style="border-color: var(--luxury-border);">

                    <div class="text-start small">
                        <div class="d-flex align-items-center mb-2 text-muted">
                            <i class="align-middle me-2 text-dark" data-feather="mail"></i>
                            <span class="text-truncate"><?php echo htmlspecialchars($user["email"] ?? "", ENT_QUOTES, "UTF-8"); ?></span>
                        </div>
                        <div class="d-flex align-items-center mb-2 text-muted">
                            <i class="align-middle me-2 text-dark" data-feather="phone"></i>
                            <span><?php echo htmlspecialchars($user["sodienthoai"] ?? "Chưa có SĐT", ENT_QUOTES, "UTF-8"); ?></span>
                        </div>
                        <div class="d-flex align-items-center text-muted">
                            <i class="align-middle me-2 text-dark" data-feather="shield"></i>
                            <span>Trạng thái: <strong class="text-success">Đang hoạt động</strong></span>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="index.php?action=matkhau" class="btn btn-outline-dark btn-sm py-2">
                            <i class="align-middle me-1" data-feather="key"></i> Đổi mật khẩu
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột form chỉnh sửa (Edit Form) -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-black) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">Cập Nhật Thông Tin Tài Khoản</h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" enctype="multipart/form-data" action="index.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                        <input type="hidden" name="action" value="xlhoso">

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-semibold text-uppercase tracking-wider">Họ và tên</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="align-middle" data-feather="user"></i></span>
                                    <input class="form-control border-start-0" type="text" name="txthoten"
                                           placeholder="Nhập họ và tên đầy đủ"
                                           value="<?php echo htmlspecialchars($user["hoten"] ?? "", ENT_QUOTES, "UTF-8"); ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-uppercase tracking-wider">Địa chỉ Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="align-middle" data-feather="mail"></i></span>
                                    <input class="form-control border-start-0" type="email" name="txtemail"
                                           placeholder="admin@tvnperfume.vn"
                                           value="<?php echo htmlspecialchars($user["email"] ?? "", ENT_QUOTES, "UTF-8"); ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-uppercase tracking-wider">Số điện thoại</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="align-middle" data-feather="phone"></i></span>
                                    <input class="form-control border-start-0" type="text" name="txtdienthoai"
                                           placeholder="0901234567"
                                           value="<?php echo htmlspecialchars($user["sodienthoai"] ?? "", ENT_QUOTES, "UTF-8"); ?>" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-semibold text-uppercase tracking-wider">
                                    Đổi hình đại diện
                                    <span class="text-muted fw-normal">(JPG, PNG, WEBP, tối đa 2MB)</span>
                                </label>
                                <input class="form-control" type="file" name="fhinh" accept=".jpg,.jpeg,.png,.webp">
                                <div class="form-text small text-muted">
                                    Hình ảnh sẽ hiển thị trên góc phải trang quản trị và trong hồ sơ cá nhân.
                                </div>
                            </div>

                            <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                                <a class="btn btn-outline-secondary px-4 py-2" href="index.php?action=macdinh">
                                    Hủy bỏ
                                </a>
                                <button class="btn btn-primary px-4 py-2" type="submit">
                                    <i class="align-middle me-1" data-feather="save"></i> Lưu thay đổi
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
