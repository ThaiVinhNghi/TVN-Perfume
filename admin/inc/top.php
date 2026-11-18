<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="preconnect" href="https://fonts.gstatic.com">

	<title>Trang quản trị - TVN Perfume</title>

	<link href="../inc/css/app.css?v=<?php echo time(); ?>" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
	<script src="../inc/js/app.js"></script>
	<script>if(window.Chart){if(Chart.defaults&&Chart.defaults.font){Chart.defaults.font.family="'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif";}if(Chart.defaults&&Chart.defaults.global){Chart.defaults.global.defaultFontFamily="'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif";}}</script>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&subset=vietnamese&display=swap" rel="stylesheet">
</head>

<body>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand luxury-admin-brand" href="../ktnguoidung/index.php">
					TVN<span>PERFUME</span>
				</a>

				<ul class="sidebar-nav">
					<li class="sidebar-header text-info">
						HỆ THỐNG
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "ktnguoidung") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../ktnguoidung/index.php">
							<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Bảng điều khiển</span>
						</a>
					</li>

					<?php if (isset($_SESSION["nguoidung"]) && (int)$_SESSION["nguoidung"]["loai"] === 1) { ?>
						<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlnguoidung") !== false) echo "active"; ?>">
							<a class="sidebar-link" href="../qlnguoidung/index.php">
								<i class="align-middle" data-feather="shield"></i>
								<span class="align-middle">Quản lý nhân viên</span>
							</a>
						</li>
						<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlnhatky") !== false) echo "active"; ?>">
							<a class="sidebar-link" href="../qlnhatky/index.php">
								<i class="align-middle" data-feather="activity"></i>
								<span class="align-middle">Nhật ký hệ thống</span>
							</a>
						</li>
					<?php } ?>

					<li class="sidebar-header text-info">
						KINH DOANH &amp; KHÁCH HÀNG
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlkhachhang") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlkhachhang/index.php">
							<i class="align-middle" data-feather="users"></i> <span class="align-middle">Quản lý khách hàng</span>
						</a>
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qldonhang") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../qldonhang/index.php">
							<i class="align-middle" data-feather="truck"></i> <span class="align-middle">Quản lý đơn hàng</span>
						</a>
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qldoitra") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../qldoitra/index.php">
							<i class="align-middle" data-feather="repeat"></i> <span class="align-middle">Đổi / Trả hàng (RMA)</span>
						</a>
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qldanhgia") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../qldanhgia/index.php">
							<i class="align-middle" data-feather="message-square"></i> <span class="align-middle">Quản lý đánh giá</span>
						</a>
					</li>

					<?php if (isset($_SESSION["nguoidung"]) && (int)$_SESSION["nguoidung"]["loai"] === 1) { ?>
						<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlthongke") !== false) echo "active"; ?>">
							<a class="sidebar-link" href="../qlthongke/index.php">
								<i class="align-middle" data-feather="bar-chart-2"></i> <span class="align-middle">Báo cáo doanh thu</span>
							</a>
						</li>

						<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlkhuyenmai") !== false) echo "active"; ?>">
							<a class="sidebar-link" href="../qlkhuyenmai/index.php">
								<i class="align-middle" data-feather="shopping-bag"></i> <span class="align-middle">Khuyến mãi &amp; Voucher</span>
							</a>
						</li>
					<?php } ?>

					<li class="sidebar-header text-info">
						KHO &amp; SẢN PHẨM
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlchaigoc") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlchaigoc/index.php">
							<i class="align-middle" data-feather="package"></i> <span class="align-middle">Quản lý chai gốc</span>
						</a>
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlvochiet") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlvochiet/index.php">
							<i class="align-middle" data-feather="box"></i> <span class="align-middle">Quản lý vỏ chai chiết</span>
						</a>
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlthuonghieu") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlthuonghieu/index.php">
							<i class="align-middle" data-feather="grid"></i> <span class="align-middle">Quản lý thương hiệu</span>
						</a>
					</li>

					<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlnhomhuong") !== false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlnhomhuong/index.php">
							<i class="align-middle" data-feather="layers"></i> <span class="align-middle">Quản lý nhóm hương</span>
						</a>
					</li>

					<?php if (isset($_SESSION["nguoidung"]) && (int)$_SESSION["nguoidung"]["loai"] === 1) { ?>
						<li class="sidebar-header text-info">
							CẤU HÌNH WEBSITE
						</li>

						<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlcauhinh") !== false) echo "active"; ?>">
							<a class="sidebar-link" href="../qlcauhinh/index.php">
								<i class="align-middle" data-feather="settings"></i> <span class="align-middle">Thông tin</span>
							</a>
						</li>

						<li class="sidebar-item <?php if (strpos($_SERVER['REQUEST_URI'], "qlbanner") !== false) echo "active"; ?>">
							<a class="sidebar-link" href="../qlbanner/index.php">
								<i class="align-middle" data-feather="image"></i> <span class="align-middle">Hình ảnh / Banner</span>
							</a>
						</li>
					<?php } ?>
				</ul>
			</div>
		</nav>

		<div class="main">
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a class="sidebar-toggle js-sidebar-toggle">
					<i class="hamburger align-self-center"></i>
				</a>

				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align align-items-center">
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="bell"></i>
									<span class="indicator">1</span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
								<div class="dropdown-menu-header">
									1 thông báo mới
								</div>
								<div class="list-group">
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-danger" data-feather="alert-circle"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">Đơn hàng mới</div>
												<div class="text-muted small mt-1">Xem danh sách đơn hàng chờ xác nhận.</div>
												<div class="text-muted small mt-1">5 phút trước</div>
											</div>
										</div>
									</a>

								</div>
								<div class="dropdown-menu-footer">
									<a href="#" class="text-muted">Tất cả thông báo</a>
								</div>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="messagesDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="message-square"></i>
									<span class="indicator">1</span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="messagesDropdown">
								<div class="dropdown-menu-header">
									<div class="position-relative">
										1 tin nhắn mới
									</div>
								</div>
								<div class="list-group">
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<?php
												$hinhanh = $_SESSION["nguoidung"]["hinhanh"] ?? "";

												if (empty($hinhanh) || !file_exists("../../images/users/" . $hinhanh)) {
													$imgSrc = "../../images/users/user.png";
												} else {
													$imgSrc = "../../images/users/" . $hinhanh;
												}
												?>
												<img src="<?php echo htmlspecialchars($imgSrc, ENT_QUOTES, "UTF-8"); ?>" class="avatar img-fluid rounded-circle" alt="<?php echo htmlspecialchars($_SESSION["nguoidung"]["hoten"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">Hệ thống</div>
												<div class="text-muted small mt-1">Chào mừng bạn đến với trang quản trị nước hoa niche.</div>
												<div class="text-muted small mt-1">Hôm nay</div>
											</div>
										</div>
									</a>

								</div>
								<div class="dropdown-menu-footer">
									<a href="#" class="text-muted">Tất cả tin nhắn</a>
								</div>
							</div>
						</li>


						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
								<i class="align-middle" data-feather="settings"></i>
							</a>

							<a class="nav-link dropdown-toggle d-none d-sm-inline-flex align-items-center" href="#" data-bs-toggle="dropdown">
								<img src="<?php echo htmlspecialchars($imgSrc, ENT_QUOTES, "UTF-8"); ?>" class="avatar img-fluid rounded me-1" alt="Tài khoản" />
								<span class="text-dark">
									Chào <?php if (isset($_SESSION["nguoidung"])) echo htmlspecialchars($_SESSION["nguoidung"]["hoten"], ENT_QUOTES, "UTF-8");
											else echo "bạn"; ?>
								</span>
								<?php if (isset($_SESSION["nguoidung"]["loai"])): ?>
									<?php if ((int)$_SESSION["nguoidung"]["loai"] === 1): ?>
										<span class="badge bg-danger ms-2 px-2 py-1" style="font-size:0.68rem; letter-spacing: 0.03em;">Admin</span>
									<?php elseif ((int)$_SESSION["nguoidung"]["loai"] === 2): ?>
										<span class="badge bg-primary ms-2 px-2 py-1" style="font-size:0.68rem; letter-spacing: 0.03em;">Nhân viên</span>
									<?php endif; ?>
								<?php endif; ?>
							</a>

							<div class="dropdown-menu dropdown-menu-end">
								<a class="dropdown-item" href="../ktnguoidung/index.php?action=hoso"><i class="align-middle me-1" data-feather="user"></i> Hồ sơ cá nhân</a>
								<a class="dropdown-item" href="../ktnguoidung/index.php?action=matkhau"><i class="align-middle me-1" data-feather="key"></i> Đổi mật khẩu</a>

								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="../ktnguoidung/index.php?action=dangxuat"><i class="align-middle me-1" data-feather="log-out"></i> Đăng xuất</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>

			<main class="content">
				<div class="container-fluid p-0">