<?php
$ban = conban($c);
?>
<div class="col">
    <div class="card h-100 luxury-product-card shadow-sm">
        <a href="index.php?action=detail&id=<?php echo (int)$c["id"]; ?>" class="position-relative overflow-hidden d-block">
            <?php if ($c["hinhanh"]): ?>
                <img src="../<?php echo h($c["hinhanh"]); ?>" class="card-img-top luxury-card-img" alt="<?php echo h($c["tenchai"]); ?>" style="object-fit:cover;height:240px">
            <?php else: ?>
                <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="height:240px">Chưa có ảnh</div>
            <?php endif; ?>
            <?php if (!$ban): ?>
                <span class="badge bg-dark position-absolute top-0 start-0 m-2 px-2 py-1 uppercase-tracking">Hết hàng</span>
            <?php endif; ?>
        </a>
        <div class="card-body d-flex flex-column p-3">
            <span class="luxury-brand text-uppercase"><?php echo h($c["tenthuonghieu"]); ?></span>
            <h6 class="luxury-title mt-1 mb-2">
                <a href="index.php?action=detail&id=<?php echo (int)$c["id"]; ?>" class="text-decoration-none text-dark">
                    <?php echo h($c["tenchai"]); ?>
                </a>
            </h6>
            <div class="small text-muted mb-2">
                <?php echo h($c["tennhomhuong"]); ?>
                <?php if ($c["nongdo"]) echo " · " . h($c["nongdo"]); ?>
            </div>
            <div class="d-flex flex-wrap gap-1 mb-3">
                <span class="badge rounded-pill bg-light text-secondary border" style="font-size:0.68rem; font-weight:500;">Chai <?php echo ml($c["dungtichchai"]); ?>ml</span>
                <span class="badge rounded-pill" style="font-size:0.68rem; font-weight:500; background:rgba(197, 168, 128, 0.15); color:var(--luxury-gold-dark); border:1px solid rgba(197, 168, 128, 0.3);">Chiết 2 · 5 · 10 · 20ml</span>
            </div>
            <div class="mt-auto pt-2 border-top border-light d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Giá gốc chai</div>
                    <?php if (!empty($c["giavon"]) && (float)$c["giavon"] > 0): ?>
                        <strong class="luxury-price" style="font-size: 1.05rem;"><?php echo tien($c["giavon"]); ?></strong>
                    <?php elseif ($c["giathapnhat"] !== null): ?>
                        <strong class="luxury-price" style="font-size: 1.05rem;"><?php echo tien($c["giathapnhat"]); ?></strong>
                    <?php else: ?>
                        <span class="text-muted small">Liên hệ</span>
                    <?php endif; ?>
                </div>
                <a href="index.php?action=detail&id=<?php echo (int)$c["id"]; ?>" class="btn btn-sm btn-luxury-outline">Chọn mua</a>
            </div>
        </div>
    </div>
</div>
