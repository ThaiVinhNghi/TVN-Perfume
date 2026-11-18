<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name("TVN_CLIENT_SESS");
    session_start();
}
if (isset($_SESSION["nguoidung"]) && in_array((int)($_SESSION["nguoidung"]["loai"] ?? 0), [1, 2], true)) {
    unset($_SESSION["nguoidung"]);
}
?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&subset=vietnamese&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="css/main.css?v=<?php echo time(); ?>" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
        <title>TVN Perfume · Nước hoa Niche & Mẫu chiết chính hãng</title>
    </head>
    <body id="top">
        
        <div class="luxury-topbar py-1 text-center">
            <div class="container position-relative">
                <div id="topbarCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2800" data-bs-pause="false">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <span class="topbar-content"><i class="bi bi-shield-check text-warning me-1"></i> 100% Nước hoa chính hãng từ Milan & Paris</span>
                        </div>
                        <div class="carousel-item">
                            <span class="topbar-content"><i class="bi bi-truck text-warning me-1"></i> Miễn phí vận chuyển toàn quốc từ 500.000đ</span>
                        </div>
                        <div class="carousel-item">
                            <span class="topbar-content"><i class="bi bi-gift text-warning me-1"></i> Tặng kèm mẫu thử cao cấp cho mỗi đơn hàng</span>
                        </div>
                        <div class="carousel-item">
                            <span class="topbar-content"><i class="bi bi-gem text-warning me-1"></i> TVN PERFUME · Thế giới nước hoa niche & mẫu chiết độc bản</span>
                        </div>
                        <div class="carousel-item">
                            <span class="topbar-content"><i class="bi bi-arrow-repeat text-warning me-1"></i> Đổi trả linh hoạt trong 7 ngày · Cam kết chuẩn Auth</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg luxury-navbar sticky-top">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand luxury-brand-logo" href="index.php">
                    TVN<span>PERFUME</span>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link <?php echo (($action ?? '') === 'group' && empty($_GET['loai']) && empty($_GET['tukhoa'])) ? 'active' : ''; ?>" href="index.php?action=group">Bộ sưu tập</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo (($action ?? '') === 'discoveryset') ? 'active' : ''; ?>" href="index.php?action=discoveryset"><i class="bi bi-gift me-1" style="color: var(--luxury-gold-dark);"></i>Discovery Set</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Thương hiệu</a>
                            <ul class="dropdown-menu border-0 shadow-sm rounded-0" aria-labelledby="navbarDropdown">                                
                                <?php foreach ($thuonghieu as $hang): ?>
                                    <li><a class="dropdown-item py-2" href="index.php?action=group&loai=thuonghieu&id=<?php echo (int)$hang["id"]; ?>">
                                        <?php echo htmlspecialchars($hang["tenthuonghieu"], ENT_QUOTES, "UTF-8"); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Nhóm hương</a>
                            <ul class="dropdown-menu border-0 shadow-sm rounded-0">
                                <?php foreach ($nhomhuong as $nhom): ?>
                                    <li><a class="dropdown-item py-2" href="index.php?action=group&loai=nhomhuong&id=<?php echo (int)$nhom["id"]; ?>">
                                        <?php echo htmlspecialchars($nhom["tennhomhuong"], ENT_QUOTES, "UTF-8"); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=tracuudon"><i class="bi bi-geo-alt"></i> Tra cứu đơn</a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center gap-2">
                        <a href="index.php?action=giohang" class="btn btn-luxury-cart d-flex align-items-center">
                            <i class="bi bi-bag me-2"></i> GIỎ HÀNG
                            <span id="badge-giohang" class="badge rounded-pill ms-2 badge-soluonggio"><?php echo (int)($soluonggio ?? 0); ?></span>
                        </a>

                        <?php if (!empty($dadangnhap)): ?>
                            <div class="dropdown">
                                <button class="btn btn-luxury-user dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person me-1"></i> <?php echo htmlspecialchars($_SESSION["nguoidung"]["hoten"] ?? "Tài khoản", ENT_QUOTES, "UTF-8"); ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-0" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item py-2" href="index.php?action=profile"><i class="bi bi-person-badge me-2"></i> Hồ sơ của tôi</a></li>
                                    <li><a class="dropdown-item py-2" href="index.php?action=lichsudon"><i class="bi bi-clock-history me-2"></i> Đơn hàng của tôi</a></li>
                                    <li><a class="dropdown-item py-2" href="index.php?action=sothich"><i class="bi bi-stars me-2"></i> Gu hương &amp; Sở thích</a></li>
                                    <li><a class="dropdown-item py-2" href="index.php?action=danhgiasanpham"><i class="bi bi-chat-heart me-2"></i> Đánh giá sản phẩm</a></li>
                                    <li><a class="dropdown-item py-2" href="index.php?action=doihang"><i class="bi bi-arrow-repeat me-2"></i> Đổi hàng</a></li>
                                    <li><a class="dropdown-item py-2" href="index.php?action=trahang"><i class="bi bi-arrow-return-left me-2"></i> Trả hàng &amp; Hoàn tiền</a></li>
                                    <li><a class="dropdown-item py-2" href="index.php?action=doimatkhau"><i class="bi bi-key me-2"></i> Đổi mật khẩu</a></li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li><a class="dropdown-item py-2 text-danger" href="index.php?action=dangxuat"><i class="bi bi-box-arrow-right me-2"></i> Đăng xuất</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="index.php?action=dangnhap" class="btn btn-luxury-user"><i class="bi bi-person me-1"></i> ĐĂNG NHẬP</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
        
        <main>
