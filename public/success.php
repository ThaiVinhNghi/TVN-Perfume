<?php include("inc/top.php"); ?>

<div class="container mt-4 mb-5">
    <div class="alert alert-success">
        <h4 class="alert-heading">Đặt hàng thành công!</h4>
        Mã đơn hàng của bạn là <strong>#<?php echo (int)$donhang["id"]; ?></strong>,
        đặt lúc <?php echo date("d/m/Y H:i", strtotime($donhang["ngay"])); ?>.
        Chúng tôi sẽ liên hệ xác nhận đơn qua số điện thoại bạn đã cung cấp. Thanh toán khi nhận hàng.
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr><th>Sản phẩm</th><th>Dung tích</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr>
            </thead>
            <tbody>
            <?php foreach ($chitiet as $ct): ?>
                <tr>
                    <td>
                        <small class="text-muted"><?php echo h($ct["tenthuonghieu"]); ?></small><br>
                        <?php echo h($ct["tenchai"]); ?>
                    </td>
                    <td><?php echo ml($ct["dungtich"]); ?> ml</td>
                    <td><?php echo tien($ct["dongia"]); ?></td>
                    <td><?php echo (int)$ct["soluong"]; ?></td>
                    <td class="text-danger"><?php echo tien($ct["thanhtien"]); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php foreach (($dsset_don ?? []) as $s): ?>
                <tr style="background: #faf8f5;">
                    <td>
                        <span class="badge bg-dark mb-1" style="font-size: 0.65rem; color: var(--luxury-gold-light);">DISCOVERY SET (-<?php echo (int)$s["phantramgiam"]; ?>%)</span><br>
                        <strong><?php echo h($s["tenhop"]); ?></strong>
                        <?php if (!empty($s["tenkhach"])): ?>
                            <div class="small" style="color: var(--luxury-gold-dark);">Khắc hộp: <strong><?php echo h($s["tenkhach"]); ?></strong></div>
                        <?php endif; ?>
                        <?php if (!empty($s["loinhan"])): ?>
                            <div class="small text-muted fst-italic">Lời nhắn: “<?php echo h($s["loinhan"]); ?>”</div>
                        <?php endif; ?>
                        <div class="small text-muted mt-1">
                            <?php
                            $dsTen = array_map(function($it) { return $it["tenchai"] . " (" . ml($it["dungtich"]) . "ml)"; }, $s["items"] ?? []);
                            echo h(implode(" · ", $dsTen));
                            ?>
                        </div>
                    </td>
                    <td><?php echo (int)$s["soong"]; ?>×<?php echo ml($s["dungtich_ong"]); ?> ml</td>
                    <td>
                        <small class="text-muted text-decoration-line-through d-block"><?php echo tien($s["giagoc_le"]); ?></small>
                        <?php echo tien($s["giaban_combo"]); ?>
                    </td>
                    <td><?php echo (int)$s["soluong"]; ?></td>
                    <td class="text-danger fw-bold"><?php echo tien($s["thanhtien"]); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Tổng tiền</th>
                    <th class="text-danger fs-5"><?php echo tien($donhang["tongtien"]); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <a href="index.php" class="btn btn-luxury-search px-4 py-2">Tiếp tục mua sắm</a>
</div>

<?php include("inc/bottom.php"); ?>
