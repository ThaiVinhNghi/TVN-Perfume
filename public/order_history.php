<?php include("inc/top.php"); ?>

<?php
$nhantt = [0 => "Đã hủy", 1 => "Mới đặt", 2 => "Đã xác nhận", 3 => "Đang giao", 4 => "Hoàn tất"];
$mautt = [0 => "secondary", 1 => "warning text-dark", 2 => "info text-white", 3 => "primary", 4 => "success"];
?>

<div class="container py-4 mb-5">
    <div class="d-flex flex-wrap gap-2 mb-4 border-bottom pb-3 align-items-center justify-content-between">
        <div class="d-flex gap-2">
            <a href="index.php?action=profile" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-person-badge me-1"></i> Hồ sơ của tôi
            </a>
            <a href="index.php?action=lichsudon" class="btn btn-luxury-search rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-clock-history me-1"></i> Đơn hàng của tôi
            </a>
            <a href="index.php?action=sothich" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-stars me-1"></i> Gu hương &amp; Sở thích
            </a>
            <a href="index.php?action=danhgiasanpham" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-chat-heart me-1"></i> Đánh giá sản phẩm
            </a>
            <a href="index.php?action=doihang" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-arrow-repeat me-1"></i> Đổi hàng
            </a>
            <a href="index.php?action=trahang" class="btn btn-outline-dark rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-arrow-return-left me-1"></i> Trả hàng
            </a>
        </div>
        <span class="text-muted small">Xin chào, <strong><?php echo h($_SESSION["nguoidung"]["hoten"] ?? ""); ?></strong></span>
    </div>

    <div class="mb-4">
        <h1 class="h3 fw-bold mb-0" style="font-family: var(--font-serif); color: var(--luxury-black);"><i class="bi bi-clock-history me-2" style="color: var(--luxury-gold-dark);"></i> Lịch sử đơn hàng</h1>
    </div>

    <?php if (empty($dsdon)): ?>
        <div class="alert alert-light border my-4 py-4 text-center">
            <i class="bi bi-bag-x fs-1 text-muted d-block mb-2"></i>
            Bạn chưa có đơn hàng nào tại shop.
            <div class="mt-3">
                <a href="index.php?action=group" class="btn btn-luxury-search px-4 py-2">Khám phá nước hoa ngay</a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-responsive shadow-sm border rounded" style="border-color: var(--luxury-border) !important;">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Địa chỉ giao hàng</th>
                        <th>Tổng tiền &amp; Thanh toán</th>
                        <th>Trạng thái</th>
                        <th class="text-center" style="min-width: 230px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dsdon as $d): ?>
                        <?php
                        $pttt = strtoupper($d["hinhthucthanhtoan"] ?? "COD");
                        $ctList = $dschitiet[$d["id"]] ?? [];
                        ?>
                        <tr>
                            <td class="ps-3"><strong>#<?php echo (int)$d["id"]; ?></strong></td>
                            <td class="small text-muted"><?php echo date("d/m/Y H:i", strtotime($d["ngay"])); ?></td>
                            <td class="small"><?php echo h($d["diachi"] ?: "Địa chỉ mặc định"); ?></td>
                            <td>
                                <div class="fw-bold" style="color: var(--luxury-gold-dark);"><?php echo tien($d["tongtien"]); ?></div>
                                <?php if ($pttt === "VNPAY"): ?>
                                    <?php if (!empty($d["datt"]) && (int)$d["datt"] === 1): ?>
                                        <div class="small mt-1" style="font-size: 0.72rem; line-height: 1.35;">
                                            <span class="badge bg-success-subtle text-success border border-success">Đã thanh toán VNPAY</span>
                                            <div class="text-success fw-semibold mt-1">Thu khi nhận: 0đ</div>
                                        </div>
                                    <?php else: ?>
                                        <div class="small mt-1" style="font-size: 0.72rem; line-height: 1.35;">
                                            <span class="badge bg-danger-subtle text-danger border border-danger">VNPAY (Chưa thanh toán)</span>
                                            <div class="text-danger fw-semibold mt-1">Thu khi nhận: <?php echo tien($d["tongtien"]); ?></div>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="small text-muted mt-1" style="font-size: 0.72rem;">Tiền mặt (COD)</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $mautt[$d["trangthai"]] ?? "secondary"; ?>">
                                    <?php echo h($nhantt[$d["trangthai"]] ?? "Không xác định"); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <button type="button" class="btn btn-outline-dark btn-sm rounded-1 px-2" data-bs-toggle="modal" data-bs-target="#modalDonHang<?php echo (int)$d['id']; ?>">
                                        <i class="bi bi-eye me-1"></i> Xem chi tiết
                                    </button>
                                    <a href="index.php?action=tracuudon&txtmadon=<?php echo (int)$d["id"]; ?>&txtsdt=<?php echo urlencode($_SESSION["nguoidung"]["sodienthoai"] ?? ""); ?>" class="btn btn-luxury-search btn-sm rounded-1 px-2">
                                        <i class="bi bi-geo-alt me-1"></i> Tra cứu đơn
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php foreach ($dsdon as $d): ?>
            <?php
            $pttt = strtoupper($d["hinhthucthanhtoan"] ?? "COD");
            $ctList = $dschitiet[$d["id"]] ?? [];
            ?>
            <div class="modal fade" id="modalDonHang<?php echo (int)$d['id']; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo (int)$d['id']; ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content rounded-2 border" style="border-color: var(--luxury-border) !important;">
                        <div class="modal-header bg-light py-3 border-bottom">
                            <div>
                                <h5 class="modal-title fw-bold mb-0" id="modalLabel<?php echo (int)$d['id']; ?>" style="font-family: var(--font-serif); color: var(--luxury-black);">
                                    Chi tiết đơn hàng #<?php echo (int)$d["id"]; ?>
                                </h5>
                                <small class="text-muted">Đặt lúc: <?php echo date("d/m/Y H:i", strtotime($d["ngay"])); ?></small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row g-3 mb-4 pb-3 border-bottom">
                                <div class="col-md-6">
                                    <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.7rem;">Địa chỉ nhận hàng</div>
                                    <div class="small fw-semibold text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?php echo h($d["diachi"] ?: "Địa chỉ mặc định"); ?></div>
                                    <div class="text-muted small mt-1">Trạng thái: <span class="badge bg-<?php echo $mautt[$d["trangthai"]] ?? "secondary"; ?>"><?php echo h($nhantt[$d["trangthai"]] ?? "Không xác định"); ?></span></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.7rem;">Phương thức thanh toán</div>
                                    <?php if ($pttt === "VNPAY"): ?>
                                        <?php if (!empty($d["datt"]) && (int)$d["datt"] === 1): ?>
                                            <div class="p-2 rounded border" style="background:#f0fdf4; border-color: #bbf7d0 !important;">
                                                <div class="fw-bold text-success small"><i class="bi bi-shield-check me-1"></i> Cổng thanh toán điện tử VNPAY (Đã thanh toán)</div>
                                                <div class="d-flex justify-content-between small text-muted mt-1">
                                                    <span>Giá gốc đơn hàng:</span>
                                                    <strong class="text-dark"><?php echo tien($d["tongtien"]); ?></strong>
                                                </div>
                                                <div class="d-flex justify-content-between small text-success">
                                                    <span>Đã thanh toán bằng thẻ:</span>
                                                    <strong><?php echo tien($d["tongtien"]); ?></strong>
                                                </div>
                                                <div class="d-flex justify-content-between small text-success fw-bold border-top pt-1 mt-1">
                                                    <span>Cần thanh toán khi nhận:</span>
                                                    <span class="badge bg-success text-white fs-6">0đ</span>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="p-2 rounded border" style="background:#fff5f5; border-color: #fecaca !important;">
                                                <div class="fw-bold text-danger small"><i class="bi bi-exclamation-circle-fill me-1"></i> VNPAY (Chưa thanh toán / Quá thời gian)</div>
                                                <div class="d-flex justify-content-between small text-muted mt-1">
                                                    <span>Giá gốc đơn hàng:</span>
                                                    <strong class="text-dark"><?php echo tien($d["tongtien"]); ?></strong>
                                                </div>
                                                <div class="d-flex justify-content-between small text-danger">
                                                    <span>Trạng thái VNPAY:</span>
                                                    <strong>Chưa thanh toán</strong>
                                                </div>
                                                <div class="d-flex justify-content-between small text-danger fw-bold border-top pt-1 mt-1">
                                                    <span>Cần thanh toán khi nhận (COD):</span>
                                                    <span class="badge bg-danger text-white fs-6"><?php echo tien($d["tongtien"]); ?></span>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="p-2 rounded border" style="background:#fafafa;">
                                            <div class="fw-bold text-dark small"><i class="bi bi-cash me-1"></i> Thanh toán tiền mặt khi nhận hàng (COD)</div>
                                            <div class="d-flex justify-content-between small text-muted mt-1">
                                                <span>Giá gốc đơn hàng:</span>
                                                <strong class="text-dark"><?php echo tien($d["tongtien"]); ?></strong>
                                            </div>
                                            <div class="d-flex justify-content-between small text-dark fw-bold border-top pt-1 mt-1">
                                                <span>Thu tiền khi nhận hàng:</span>
                                                <span style="color: var(--luxury-gold-dark);"><?php echo tien($d["tongtien"]); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <h6 class="fw-bold mb-3" style="font-family: var(--font-serif); color: var(--luxury-black);"><i class="bi bi-box-seam me-1" style="color: var(--luxury-gold-dark);"></i> Danh sách sản phẩm trong đơn</h6>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr class="small text-uppercase text-muted" style="font-size:0.72rem;">
                                            <th>Sản phẩm</th>
                                            <th class="text-center">Quy cách</th>
                                            <th class="text-center">SL</th>
                                            <th class="text-end">Đơn giá</th>
                                            <th class="text-end">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($ctList as $ct): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if (!empty($ct["hinhanh"])): ?>
                                                            <img src="../<?php echo h($ct["hinhanh"]); ?>" class="rounded border" style="width: 40px; height: 40px; object-fit: cover;" alt="">
                                                        <?php endif; ?>
                                                        <div>
                                                            <span class="d-block text-uppercase text-muted" style="font-size: 0.65rem; color: var(--luxury-gold-dark) !important;"><?php echo h($ct["tenthuonghieu"]); ?></span>
                                                            <strong style="font-size: 0.85rem;"><?php echo h($ct["tenchai"]); ?></strong>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center"><span class="badge rounded-0" style="background: rgba(197, 168, 128, 0.15); color: var(--luxury-gold-dark); font-size: 0.68rem;"><?php echo ml($ct["dungtich"]); ?> ml</span></td>
                                                <td class="text-center small"><?php echo (int)$ct["soluong"]; ?></td>
                                                <td class="text-end small"><?php echo tien($ct["dongia"]); ?></td>
                                                <td class="text-end fw-bold" style="color: var(--luxury-black);"><?php echo tien($ct["thanhtien"]); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php foreach (($dsset_don[$d["id"]] ?? []) as $s): ?>
                                            <tr style="background: #faf8f5;">
                                                <td>
                                                    <span class="badge bg-dark mb-1" style="font-size: 0.62rem; color: var(--luxury-gold-light);">DISCOVERY SET -<?php echo (int)$s["phantramgiam"]; ?>%</span>
                                                    <div class="fw-bold text-dark" style="font-size: 0.85rem;"><?php echo h($s["tenhop"]); ?></div>
                                                    <?php if (!empty($s["tenkhach"])): ?>
                                                        <div class="small" style="font-size: 0.72rem; color: var(--luxury-gold-dark);">Khắc: <strong><?php echo h($s["tenkhach"]); ?></strong></div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($s["loinhan"])): ?>
                                                        <div class="small text-muted fst-italic" style="font-size: 0.7rem;">“<?php echo h($s["loinhan"]); ?>”</div>
                                                    <?php endif; ?>
                                                    <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                                        <?php
                                                        $dsTen = array_map(function($it) { return $it["tenchai"] . " (" . ml($it["dungtich"]) . "ml)"; }, $s["items"] ?? []);
                                                        echo h(implode(" · ", $dsTen));
                                                        ?>
                                                    </div>
                                                </td>
                                                <td class="text-center"><span class="badge rounded-0 bg-dark text-white" style="font-size: 0.68rem;"><?php echo (int)$s["soong"]; ?>×<?php echo ml($s["dungtich_ong"]); ?> ml</span></td>
                                                <td class="text-center small"><?php echo (int)$s["soluong"]; ?></td>
                                                <td class="text-end small"><?php echo tien($s["giaban_combo"]); ?></td>
                                                <td class="text-end fw-bold" style="color: var(--luxury-black);"><?php echo tien($s["thanhtien"]); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="4" class="text-end py-2 text-muted small">Giá gốc đơn hàng:</th>
                                            <th class="text-end py-2 fw-bold" style="font-family: var(--font-serif); font-size: 1.05rem; color: var(--luxury-black);"><?php echo tien($d["tongtien"]); ?></th>
                                        </tr>
                                        <?php if ($pttt === "VNPAY"): ?>
                                            <?php if (!empty($d["datt"]) && (int)$d["datt"] === 1): ?>
                                                <tr style="background: #f0fdf4;">
                                                    <th colspan="4" class="text-end py-2 text-success small">Đã thanh toán thẻ VNPAY:</th>
                                                    <th class="text-end py-2 fw-bold text-success">-<?php echo tien($d["tongtien"]); ?></th>
                                                </tr>
                                                <tr style="background: #f0fdf4;">
                                                    <th colspan="4" class="text-end py-2 text-success small">Số tiền thu khi nhận hàng:</th>
                                                    <th class="text-end py-2 fw-bold text-success" style="font-size: 1.15rem;">0đ</th>
                                                </tr>
                                            <?php else: ?>
                                                <tr style="background: #fff5f5;">
                                                    <th colspan="4" class="text-end py-2 text-danger small">Trạng thái thanh toán:</th>
                                                    <th class="text-end py-2 fw-bold text-danger">Chưa thanh toán qua VNPAY</th>
                                                </tr>
                                                <tr style="background: #fff5f5;">
                                                    <th colspan="4" class="text-end py-2 text-danger small">Cần thanh toán khi nhận hàng (COD):</th>
                                                    <th class="text-end py-2 fw-bold text-danger" style="font-family: var(--font-serif); font-size: 1.1rem;"><?php echo tien($d["tongtien"]); ?></th>
                                                </tr>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <tr>
                                                <th colspan="4" class="text-end py-2 text-muted small">Số tiền thu khi nhận hàng (COD):</th>
                                                <th class="text-end py-2 fw-bold" style="font-family: var(--font-serif); font-size: 1.1rem; color: var(--luxury-gold-dark);"><?php echo tien($d["tongtien"]); ?></th>
                                            </tr>
                                        <?php endif; ?>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer bg-light py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                            <a href="index.php?action=tracuudon&txtmadon=<?php echo (int)$d["id"]; ?>&txtsdt=<?php echo urlencode($_SESSION["nguoidung"]["sodienthoai"] ?? ""); ?>" class="btn btn-luxury-search btn-sm">
                                <i class="bi bi-geo-alt me-1"></i> Tra cứu hành trình (Live Map)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>

