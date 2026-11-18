<?php include("../inc/top.php"); ?>

<?php
$isEdit = !empty($khach["id"]);
$formTitle = $isEdit ? "Chỉnh Sửa Khách Hàng #" . (int)$khach["id"] : "Thêm Khách Hàng Mới";
$formAction = $isEdit ? "xlsua" : "xlthem";
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <a href="<?php echo $isEdit ? 'index.php?action=chitiet&id=' . (int)$khach["id"] : 'index.php'; ?>" 
               class="btn btn-sm btn-outline-dark d-inline-flex align-items-center gap-1" style="border-radius: 20px; border-color: var(--luxury-border);">
                <i class="align-middle" data-feather="arrow-left" style="width: 15px; height: 15px;"></i>
                <span>Quay lại</span>
            </a>
            <div>
                <h1 class="h3 mb-0"><strong><?php echo h($formTitle); ?></strong></h1>
                <span class="text-muted small"><?php echo $isEdit ? "Cập nhật hồ sơ và thông tin liên lạc của khách hàng" : "Tạo tài khoản khách hàng mới vào hệ thống"; ?></span>
            </div>
        </div>
    </div>

    <?php if ($loi != ""): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <?php echo h($loi); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                        <i class="align-middle me-1" data-feather="<?php echo $isEdit ? 'user-check' : 'user-plus'; ?>"></i> Thông Tin Khách Hàng
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="index.php" onsubmit="return validateCustomerForm();">
                        <input type="hidden" name="action" value="<?php echo $formAction; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                        <?php if ($isEdit): ?>
                            <input type="hidden" name="id" value="<?php echo (int)$khach["id"]; ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Họ và tên khách hàng <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="txthoten" name="txthoten" 
                                   placeholder="Ví dụ: Nguyễn Văn A" 
                                   value="<?php echo h($khach["hoten"] ?? ""); ?>" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Email liên hệ <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="txtemail" name="txtemail" 
                                       placeholder="khachhang@example.com" 
                                       value="<?php echo h($khach["email"] ?? ""); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="txtsdt" name="txtsdt" 
                                       placeholder="090xxxxxxx" 
                                       value="<?php echo h($khach["sodienthoai"] ?? ""); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Địa chỉ giao hàng</label>
                            <input type="text" class="form-control" id="txtdiachi" name="txtdiachi" 
                                   placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành..." 
                                   value="<?php echo h($khach["diachimacdinh"] ?? ""); ?>">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">
                                    <?php echo $isEdit ? 'Đổi mật khẩu mới (nếu cần)' : 'Mật khẩu khởi tạo'; ?>
                                </label>
                                <input type="password" class="form-control" id="txtmatkhau" name="txtmatkhau" 
                                       placeholder="<?php echo $isEdit ? 'Để trống nếu giữ nguyên mật khẩu cũ' : 'Để trống sẽ tự sinh ngẫu nhiên'; ?>">
                            </div>
                            <?php if ($isEdit): ?>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Trạng thái tài khoản</label>
                                    <select class="form-select" name="opttrangthai">
                                        <option value="1" <?php echo ($khach["trangthai"] ?? 1) == 1 ? "selected" : ""; ?>>Hoạt động (Bình thường)</option>
                                        <option value="0" <?php echo ($khach["trangthai"] ?? 1) == 0 ? "selected" : ""; ?>>Khóa tài khoản</option>
                                    </select>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top mt-4">
                            <a href="<?php echo $isEdit ? 'index.php?action=chitiet&id=' . (int)$khach["id"] : 'index.php'; ?>" 
                               class="btn btn-outline-secondary px-4">Hủy</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <?php echo $isEdit ? 'Lưu thay đổi' : 'Tạo khách hàng'; ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function validateCustomerForm() {
    let sdt = document.getElementById("txtsdt").value.trim();
    let phonePattern = /^[0-9]{9,11}$/;
    if (!phonePattern.test(sdt)) {
        alert("Số điện thoại không hợp lệ (Vui lòng nhập 9 đến 11 chữ số)!");
        return false;
    }
    return true;
}
</script>

<?php include("../inc/bottom.php"); ?>

