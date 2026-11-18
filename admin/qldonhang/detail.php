<?php include("../inc/top.php"); ?>

<?php
$badgeStyles = [
    1 => 'background: #fffbeb; color: #b45309; border: 1px solid #fde68a;',
    2 => 'background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;',
    3 => 'background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;',
    4 => 'background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;',
    0 => 'background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb;'
];
$currentBadgeStyle = $badgeStyles[$donhang["trangthai"]] ?? 'background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb;';

$tienhang = 0;
foreach ($chitiet as $ct) {
    $tienhang += (float)$ct["thanhtien"];
}
foreach (($dsset_don ?? []) as $s) {
    $tienhang += (float)$s["thanhtien"];
}
$phiship = max(0, (float)$donhang["tongtien"] - $tienhang);
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <a href="index.php" class="btn btn-sm btn-outline-dark d-inline-flex align-items-center gap-1" style="border-radius: 20px; border-color: var(--luxury-border);">
                <i class="align-middle" data-feather="arrow-left" style="width: 15px; height: 15px;"></i>
                <span>Quay lại</span>
            </a>
            <div>
                <h1 class="h3 mb-0"><strong>Đơn Hàng #<?php echo (int)$donhang["id"]; ?></strong></h1>
            </div>
            <span class="badge px-3 py-2" style="<?php echo $currentBadgeStyle; ?> font-size: 0.82rem; font-weight: 600; border-radius: 20px;">
                <?php echo h($nhantt[$donhang["trangthai"]] ?? "?"); ?>
            </span>
        </div>
        <div class="d-flex gap-2">
            <a href="in_hoadon.php?id=<?php echo (int)$donhang["id"]; ?>" target="_blank" class="btn btn-primary d-inline-flex align-items-center gap-1 px-3 py-2">
                <i class="align-middle" data-feather="printer" style="width: 15px; height: 15px;"></i>
                <span>In phiếu xuất kho</span>
            </a>
        </div>
    </div>

    <?php if ($thongbao != ""): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            <?php echo h($thongbao); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($loi != ""): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <?php echo h($loi); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                        <i class="align-middle me-1" data-feather="user"></i> Thông Tin Giao Nhận
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width: 130px;" class="text-muted fw-normal">Ngày đặt:</th>
                            <td class="fw-semibold text-dark"><?php echo date("d/m/Y H:i", strtotime($donhang["ngay"])); ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Khách hàng:</th>
                            <td class="fw-semibold text-dark"><?php echo h($donhang["hoten"]); ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Email:</th>
                            <td><a href="mailto:<?php echo h($donhang["email"]); ?>" class="text-decoration-none text-dark"><?php echo h($donhang["email"]); ?></a></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Số điện thoại:</th>
                            <td class="fw-semibold text-dark"><?php echo h($donhang["sodienthoai"]); ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Địa chỉ nhận:</th>
                            <td class="text-dark"><?php echo h($donhang["diachi"] ?: "Nhận tại cửa hàng"); ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Ghi chú:</th>
                            <td class="fst-italic text-muted"><?php echo !empty($donhang["ghichu"]) ? nl2br(h($donhang["ghichu"])) : "Không có ghi chú"; ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Phương thức:</th>
                            <td>
                                <?php $isVnpay = strtolower((string)($donhang["hinhthucthanhtoan"] ?? "cod")) === "vnpay"; ?>
                                <?php if ($isVnpay): ?>
                                    <span class="badge px-2 py-1" style="background: rgba(197, 168, 128, 0.2); color: var(--luxury-gold-dark); border: 1px solid var(--luxury-gold);">
                                        VNPAY
                                    </span>
                                <?php else: ?>
                                    <span class="badge px-2 py-1 bg-light text-dark border">
                                        Tiền mặt (COD)
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Thanh toán:</th>
                            <td>
                                <?php if (!empty($donhang["datt"])): ?>
                                    <span class="badge px-2 py-1" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                                        <?php echo $isVnpay ? "Đã thanh toán online" : "Đã thanh toán (COD)"; ?>
                                    </span>
                                    <?php if (!empty($donhang["vnp_transaction_no"])): ?>
                                        <span class="small text-muted ms-1">(Mã GD: #<?php echo h($donhang["vnp_transaction_no"]); ?>)</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge px-2 py-1" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a;">
                                        Chưa thanh toán
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                        <i class="align-middle me-1" data-feather="sliders"></i> Xử Lý Trạng Thái
                    </h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="mb-3">
                            <span class="text-muted small">Trạng thái hiện tại:</span>
                            <span class="badge px-2 py-1 ms-1" style="<?php echo $currentBadgeStyle; ?> font-size: 0.8rem; border-radius: 12px;">
                                <?php echo h($nhantt[$donhang["trangthai"]] ?? "?"); ?>
                            </span>
                        </div>

                        <?php if (isset($buoctiep[$donhang["trangthai"]])): ?>
                            <?php [$ttmoi, $chuthuong] = $buoctiep[$donhang["trangthai"]]; ?>
                            <div class="d-flex flex-wrap gap-2 my-3">
                                <form method="post" action="index.php" class="d-inline">
                                    <input type="hidden" name="action" value="doitrangthai">
                                    <input type="hidden" name="id" value="<?php echo (int)$donhang["id"]; ?>">
                                    <input type="hidden" name="trangthaimoi" value="<?php echo $ttmoi; ?>">
                                    <button class="btn btn-primary px-3 py-2 d-inline-flex align-items-center gap-1">
                                        <i class="align-middle" data-feather="arrow-right-circle" style="width: 15px; height: 15px;"></i>
                                        <span><?php echo h($chuthuong); ?></span>
                                    </button>
                                </form>
                                <form method="post" action="index.php" class="d-inline"
                                      onsubmit="return confirm('Xác nhận hủy đơn hàng này? Dung tích ml của các mẫu chiết sẽ được tự động hoàn lại vào kho chai gốc.');">
                                    <input type="hidden" name="action" value="huy">
                                    <input type="hidden" name="id" value="<?php echo (int)$donhang["id"]; ?>">
                                    <button class="btn btn-outline-danger px-3 py-2 d-inline-flex align-items-center gap-1">
                                        <i class="align-middle" data-feather="x-circle" style="width: 15px; height: 15px;"></i>
                                        <span>Hủy đơn</span>
                                    </button>
                                </form>
                            </div>
                            <div class="p-3 bg-light rounded text-muted small mt-3" style="border: 1px dashed var(--luxury-border);">
                                <i class="align-middle me-1 text-primary" data-feather="info" style="width: 14px; height: 14px;"></i>
                                Chu trình chuyển tiếp: <strong>Mới đặt &rarr; Đã xác nhận &rarr; Đang giao &rarr; Hoàn tất</strong>. Hủy đơn sẽ tự động hoàn số ml về kho chai gốc tương ứng.
                            </div>
                        <?php elseif ($donhang["trangthai"] == 0): ?>
                            <div class="alert alert-secondary border-0 d-flex align-items-center gap-2 mb-0" style="background: #f3f4f6; color: #4b5563;">
                                <i class="align-middle" data-feather="alert-triangle"></i>
                                <span>Đơn hàng đã hủy. Toàn bộ dung tích ml của các mẫu chiết đã được tự động hoàn về kho chai gốc.</span>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success border-0 d-flex align-items-center gap-2 mb-0" style="background: #ecfdf5; color: #047857;">
                                <i class="align-middle" data-feather="check-circle"></i>
                                <span>Đơn hàng đã hoàn tất thành công. Giao dịch đã được ghi nhận vào báo cáo doanh thu.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                <i class="align-middle me-1" data-feather="package"></i> Chi Tiết Mẫu Chiết Nước Hoa
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">STT</th>
                            <th>Nước hoa & Mẫu chiết</th>
                            <th class="text-center" style="width: 130px;">Dung tích</th>
                            <th class="text-end" style="width: 140px;">Đơn giá</th>
                            <th class="text-center" style="width: 90px;">SL</th>
                            <th class="text-center" style="width: 130px;">ml trừ kho</th>
                            <th class="text-end" style="width: 160px;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($chitiet as $idx => $ct): ?>
                        <tr>
                            <td class="text-muted small"><?php echo $idx + 1; ?></td>
                            <td>
                                <div class="small text-uppercase tracking-wider fw-semibold" style="color: var(--luxury-gold-dark);">
                                    <?php echo h($ct["tenthuonghieu"]); ?>
                                </div>
                                <div class="fw-bold text-dark">
                                    <a href="../qlchaigoc/index.php?action=chitiet&id=<?php echo (int)$ct["chaigoc_id"]; ?>" class="text-dark text-decoration-none">
                                        <?php echo h($ct["tenchai"]); ?>
                                    </a>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">
                                    <?php echo ml($ct["dungtich"]); ?> ml
                                </span>
                            </td>
                            <td class="text-end text-muted"><?php echo tien($ct["dongia"]); ?></td>
                            <td class="text-center fw-semibold text-dark"><?php echo (int)$ct["soluong"]; ?></td>
                            <td class="text-center text-muted small"><?php echo ml($ct["mltru"]); ?> ml</td>
                            <td class="text-end fw-bold" style="color: var(--luxury-gold-dark);">
                                <?php echo tien($ct["thanhtien"]); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php
                    $sttOffset = count($chitiet);
                    foreach (($dsset_don ?? []) as $sIdx => $s):
                        $tongMlSet = (float)$s["dungtich_ong"] * (int)$s["soong"] * (int)$s["soluong"];
                    ?>
                        <tr style="background: #faf8f5;">
                            <td class="text-muted small"><?php echo $sttOffset + $sIdx + 1; ?></td>
                            <td>
                                <span class="badge bg-dark mb-1" style="font-size: 0.65rem; color: var(--luxury-gold-light);">
                                    BUNDLE · DISCOVERY SET (-<?php echo (int)$s["phantramgiam"]; ?>%)
                                </span>
                                <div class="fw-bold text-dark"><?php echo h($s["tenhop"]); ?></div>
                                <?php if (!empty($s["tenkhach"])): ?>
                                    <div class="small" style="color: var(--luxury-gold-dark);">
                                        <i class="bi bi-pen me-1"></i> Tên khắc hộp/nhãn: <strong><?php echo h($s["tenkhach"]); ?></strong>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($s["loinhan"])): ?>
                                    <div class="small text-muted fst-italic">
                                        <i class="bi bi-envelope-heart me-1"></i> Thiệp lời nhắn: “<?php echo h($s["loinhan"]); ?>”
                                    </div>
                                <?php endif; ?>
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    <?php foreach (($s["items"] ?? []) as $iIdx => $it): ?>
                                        <span class="badge bg-white text-dark border fw-normal" style="font-size: 0.72rem;">
                                            <?php echo ($iIdx + 1) . ". " . h($it["tenchai"]); ?> (<?php echo ml($it["dungtich"]); ?>ml · -<?php echo ml($it["mltru"]); ?>ml)
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-dark text-white">
                                    <?php echo (int)$s["soong"]; ?>×<?php echo ml($s["dungtich_ong"]); ?> ml
                                </span>
                            </td>
                            <td class="text-end text-muted">
                                <div class="small text-decoration-line-through"><?php echo tien($s["giagoc_le"]); ?></div>
                                <div class="text-dark fw-semibold"><?php echo tien($s["giaban_combo"]); ?></div>
                            </td>
                            <td class="text-center fw-semibold text-dark"><?php echo (int)$s["soluong"]; ?></td>
                            <td class="text-center text-muted small">
                                <?php echo ml($tongMlSet); ?> ml<br>
                                <span style="font-size: 0.68rem;">(<?php echo (int)$s["soong"] * (int)$s["soluong"]; ?> vỏ + <?php echo (int)$s["soluong"]; ?> hộp)</span>
                            </td>
                            <td class="text-end fw-bold" style="color: var(--luxury-gold-dark);">
                                <?php echo tien($s["thanhtien"]); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6" class="text-end text-muted fw-normal pt-3">Tiền hàng:</th>
                            <th class="text-end fw-semibold text-dark pt-3"><?php echo tien($tienhang); ?></th>
                        </tr>
                        <tr>
                            <th colspan="6" class="text-end text-muted fw-normal">Phí vận chuyển:</th>
                            <th class="text-end fw-semibold text-dark"><?php echo $phiship > 0 ? tien($phiship) : "Miễn phí"; ?></th>
                        </tr>
                        <tr class="table-light border-top">
                            <th colspan="6" class="text-end fs-5 fw-bold" style="color: var(--luxury-black); font-family: var(--font-serif);">TỔNG THU (COD):</th>
                            <th class="text-end fs-4 fw-bold" style="color: var(--luxury-gold-dark); font-family: var(--font-serif);">
                                <?php echo tien($donhang["tongtien"]); ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>