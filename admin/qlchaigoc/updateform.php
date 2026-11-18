<?php
include("../inc/top.php");

$v = [
    "tenchai"       => $c["tenchai"],
    "thuonghieu_id" => $c["thuonghieu_id"],
    "nhomhuong_id"  => $c["nhomhuong_id"],
    "nongdo"        => $c["nongdo"],
    "gioitinh"      => $c["gioitinh"],
    "huongdau"      => $c["huongdau"],
    "huonggiua"     => $c["huonggiua"],
    "huongcuoi"     => $c["huongcuoi"],
    "mota"          => $c["mota"],
    "hinhanh"       => $c["hinhanh"],
    "dungtichchai"  => $c["dungtichchai"],
    "giavon"        => $c["giavon"],
    "trangthai"     => $c["trangthai"],
];
$lathem = false;
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Chỉnh Sửa Chai Gốc</strong></h1>
            <span class="text-muted small">Cập nhật thông tin: <?php echo h($c["tenchai"]); ?></span>
        </div>
        <div>
            <a href="index.php?action=chitiet&id=<?php echo $c["id"]; ?>" class="btn btn-outline-dark btn-sm">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Xem chi tiết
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
            <h5 class="card-title mb-0" style="color: var(--luxury-black);"><i class="align-middle me-1" data-feather="edit"></i> Chỉnh Sửa Dữ Liệu Nước Hoa</h5>
        </div>
        <div class="card-body p-4">
            <form method="post" action="index.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION["csrf_token"] ?? ""); ?>">
                <input type="hidden" name="action" value="xulysua">
                <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">

                <?php include("fields.php"); ?>

                <div class="mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                    <a href="index.php?action=chitiet&id=<?php echo $c["id"]; ?>" class="btn btn-outline-secondary px-4 py-2">Hủy bỏ</a>
                    <button class="btn btn-primary px-4 py-2" type="submit">
                        <i class="align-middle me-1" data-feather="save"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
