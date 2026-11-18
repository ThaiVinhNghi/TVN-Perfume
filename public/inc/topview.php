<div class="d-flex flex-column">
    <?php foreach ($mathangxemnhieu as $x): ?>
        <div class="d-flex align-items-center border-bottom py-2">
            <a class="text-decoration-none d-flex align-items-center" href="index.php?action=detail&id=<?php echo (int)$x["id"]; ?>">
                <?php if (!empty($x["hinhanh"])): ?>
                    <img style="width:64px;height:64px;object-fit:cover" class="img-thumbnail me-2"
                         src="../<?php echo htmlspecialchars($x["hinhanh"], ENT_QUOTES, "UTF-8"); ?>"
                         alt="<?php echo htmlspecialchars($x["tenchai"], ENT_QUOTES, "UTF-8"); ?>">
                <?php endif; ?>
                <span>
                    <strong class="text-dark"><?php echo htmlspecialchars($x["tenchai"], ENT_QUOTES, "UTF-8"); ?></strong><br>
                    <small class="text-muted"><?php echo (int)$x["luotxem"]; ?> lượt xem</small>
                </span>
            </a>
        </div>
    <?php endforeach; ?>
</div>
