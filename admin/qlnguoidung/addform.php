<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Thêm Nhân Viên Mới</strong></h1>
            <span class="text-muted small">Khởi tạo tài khoản nhân sự quản trị (Admin) hoặc nhân viên vận hành (Staff) TVN Perfume</span>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại danh sách nhân viên
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="max-width: 680px; margin: 0 auto;">
        <div class="card-body p-4">
            <?php if (isset($msg_error)): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
                    <i class="align-middle me-2" data-feather="alert-circle"></i>
                    <?= htmlspecialchars($msg_error, ENT_QUOTES, "UTF-8") ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="post" action="index.php" onsubmit="return validateForm();">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? "", ENT_QUOTES, "UTF-8") ?>">
                <input type="hidden" name="action" value="xlthem">

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Họ và tên nhân viên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="txthoten" name="txthoten" placeholder="Ví dụ: Nguyễn Văn A" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email tài khoản <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="txtemail" name="txtemail" placeholder="VD: nhanvien@nuochoa.com" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="txtsodt" name="txtsodt" placeholder="VD: 0901234567" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Mật khẩu khởi tạo <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="txtmatkhau" name="txtmatkhau" placeholder="Tối thiểu 6 ký tự" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Phân quyền chức vụ <span class="text-danger">*</span></label>
                        <select class="form-select" name="optloai" id="optloai" onchange="hienThiGiaiThichQuyen();">
                            <option value="2" selected>Nhân viên (Staff - Quyền hạn chế)</option>
                            <option value="1">Quản trị viên (Admin - Full toàn quyền)</option>
                        </select>
                        <div id="box-quyen-nhanvien" class="mt-2 p-3 rounded" style="background: #eff6ff; border: 1px solid #bfdbfe; font-size: 0.8rem; color: #1e40af;">
                            <div class="fw-bold mb-1"><i class="align-middle me-1" data-feather="info" style="width: 14px; height: 14px;"></i> Quyền hạn của Nhân viên:</div>
                            <ul class="mb-0 ps-3">
                                <li>Được phép: Quản lý đơn hàng, Quản lý khách hàng, Đổi trả (RMA), Đánh giá sản phẩm, Tra cứu kho sản phẩm.</li>
                                <li class="text-danger fw-semibold">Bị hạn chế: Không thể xem Báo cáo doanh thu, Không tạo/sửa Khuyến mãi, Không quản lý nhân sự, Không sửa Cấu hình website.</li>
                            </ul>
                        </div>
                        <div id="box-quyen-admin" class="mt-2 p-3 rounded d-none" style="background: #fef2f2; border: 1px solid #fecaca; font-size: 0.8rem; color: #991b1b;">
                            <div class="fw-bold mb-1"><i class="align-middle me-1" data-feather="shield" style="width: 14px; height: 14px;"></i> Quyền hạn của Quản trị viên:</div>
                            <ul class="mb-0 ps-3">
                                <li>Toàn quyền truy cập 100% tất cả các tính năng, báo cáo tài chính, cấu hình hệ thống, tạo voucher và phân quyền nhân sự.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-outline-secondary px-4">Hủy</a>
                        <button type="submit" class="btn text-white px-4" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
                            <i class="align-middle me-1" data-feather="user-plus"></i> Tạo tài khoản nhân viên
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function hienThiGiaiThichQuyen() {
    let sel = document.getElementById("optloai");
    let boxNv = document.getElementById("box-quyen-nhanvien");
    let boxAd = document.getElementById("box-quyen-admin");
    if (sel.value === "1") {
        boxNv.classList.add("d-none");
        boxAd.classList.remove("d-none");
    } else {
        boxNv.classList.remove("d-none");
        boxAd.classList.add("d-none");
    }
}

function validateForm() {
    let sodt = document.getElementById("txtsodt").value.trim();
    let phonePattern = /^[0-9]{10,11}$/;
    if (!phonePattern.test(sodt)) {
        alert("Số điện thoại không hợp lệ (Phải từ 10 - 11 chữ số)!");
        return false;
    }
    return true;
}
</script>

<?php include("../inc/bottom.php"); ?>
