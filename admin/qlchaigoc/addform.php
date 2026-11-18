<?php
include("../inc/top.php");

$v = [
    "tenchai"       => $old["txttenchai"] ?? "",
    "thuonghieu_id" => $old["optthuonghieu"] ?? 0,
    "nhomhuong_id"  => $old["optnhomhuong"] ?? 0,
    "nongdo"        => $old["optnongdo"] ?? "",
    "gioitinh"      => $old["optgioitinh"] ?? 2,
    "huongdau"      => $old["txthuongdau"] ?? "",
    "huonggiua"     => $old["txthuonggiua"] ?? "",
    "huongcuoi"     => $old["txthuongcuoi"] ?? "",
    "mota"          => $old["txtmota"] ?? "",
    "hinhanh"       => "",
    "dungtichchai"  => $old["txtdungtichchai"] ?? "",
    "giavon"        => $old["txtgiavon"] ?? 0,
    "trangthai"     => $old["opttrangthai"] ?? 1,
];
$lathem = true;
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Thêm Chai Nước Hoa Mới</strong></h1>
            <span class="text-muted small">Khai báo thông tin chai gốc full-size và thiết lập dung tích ban đầu</span>
        </div>
        <div>
            <a href="index.php" class="btn btn-outline-dark btn-sm">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Danh sách chai gốc
            </a>
        </div>
    </div>

    <?php if ($loi != ""): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <?php echo h($loi); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="edit-3"></i> Biểu Mẫu Nhập Nước Hoa Mới</h5>
        </div>
        <div class="card-body p-4">
            <form method="post" action="index.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                <input type="hidden" name="action" value="xulythem">

                <?php include("fields.php"); ?>

                <div class="mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                    <a href="index.php" class="btn btn-outline-secondary px-4 py-2">Hủy bỏ</a>
                    <button class="btn btn-primary px-4 py-2" type="submit">
                        <i class="align-middle me-1" data-feather="check"></i> Lưu và tạo chai gốc
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
