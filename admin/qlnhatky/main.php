<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1"><strong>Nhật Ký Thao Tác &amp; Kiểm Vết (Audit Log)</strong></h1>
            <span class="text-muted small">Ghi vết và giám sát các hành động nhạy cảm: duyệt đơn hàng, cân chỉnh kho ml, đổi trả</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if ($isRoot && (int)$thongke["quahan"] > 0): ?>
                <button type="button" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalDonDep">
                    <i data-feather="trash-2" style="width:14px;height:14px;"></i> Dọn dẹp log cũ (<?= (int)$thongke["quahan"] ?>)
                </button>
            <?php endif; ?>
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.82rem; padding: 0.5rem 1rem; border-radius: 20px;">
                Tổng cộng: <?= (int)$thongke["tong"] ?> bản ghi
            </span>
        </div>
    </div>

    <?php if ($thongbao != ""): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            <?= h($thongbao) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($loi != ""): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#fee2e2;color:#991b1b">
            <i class="align-middle me-2" data-feather="alert-circle"></i>
            <?= h($loi) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid var(--luxury-gold-dark) !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Tổng số nhật ký</div>
                            <div class="h4 fw-bold mb-0 mt-1" style="font-family: var(--font-serif);"><?= (int)$thongke["tong"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: rgba(197,168,128,0.15); color: var(--luxury-gold-dark);">
                            <i data-feather="activity" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Hoạt động hôm nay</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-success" style="font-family: var(--font-serif);"><?= (int)$thongke["homnay"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #ecfdf5; color: #059669;">
                            <i data-feather="clock" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #f59e0b !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Thao tác nghiệp vụ</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-warning" style="font-family: var(--font-serif);"><?= (int)$thongke["nhaycam"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #fffbeb; color: #d97706;">
                            <i data-feather="shield" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #6b7280 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Log cũ (&gt; 30 ngày)</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-secondary" style="font-family: var(--font-serif);"><?= (int)$thongke["quahan"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #f3f4f6; color: #4b5563;">
                            <i data-feather="archive" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form method="get" action="index.php" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i data-feather="search" style="width:14px;height:14px;"></i></span>
                        <input type="text" class="form-control border-start-0" name="tukhoa" value="<?= h($tukhoa) ?>" placeholder="Tìm theo người thực hiện, hành động, chi tiết...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select form-select-sm" name="loai" onchange="this.form.submit()">
                        <option value="" <?= $loai === "" ? "selected" : "" ?>>Tất cả phân loại nhật ký</option>
                        <option value="don-hang" <?= $loai === "don-hang" ? "selected" : "" ?>>📦 Đơn hàng &amp; Giao dịch</option>
                        <option value="kho-ml" <?= $loai === "kho-ml" ? "selected" : "" ?>>💧 Cân chỉnh tồn kho ML</option>
                        <option value="doi-tra" <?= $loai === "doi-tra" ? "selected" : "" ?>>🔄 Đổi / Trả hàng (RMA)</option>
                        <option value="dang-nhap" <?= $loai === "dang-nhap" ? "selected" : "" ?>>🔑 Đăng nhập tài khoản</option>
                        <option value="he-thong" <?= $loai === "he-thong" ? "selected" : "" ?>>⚙️ Cấu hình hệ thống khác</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark btn-sm flex-fill">Lọc nhật ký</button>
                    <?php if ($loai !== "" || $tukhoa !== ""): ?>
                        <a href="index.php" class="btn btn-outline-secondary btn-sm" title="Đặt lại bộ lọc"><i data-feather="refresh-cw" style="width:14px;height:14px;"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold">Danh sách nhật ký thao tác (<?= (int)$tongdong ?> kết quả)</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small" style="font-size:0.75rem; letter-spacing:0.04em;">
                    <tr>
                        <th class="ps-3" style="width:60px;">ID</th>
                        <th style="width:160px;">Thời gian</th>
                        <th style="min-width:160px;">Người thực hiện</th>
                        <th style="width:130px;">Phân loại</th>
                        <th style="min-width:180px;">Hành động</th>
                        <th class="pe-3" style="min-width:280px;">Chi tiết ghi vết</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($dsNhatKy)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i data-feather="file-text" style="width:40px;height:40px;" class="mb-2 d-block mx-auto text-muted"></i>
                            Chưa có dữ liệu nhật ký phù hợp với bộ lọc.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $loaiColor = [
                        "don-hang" => ["bg" => "rgba(59, 130, 246, 0.12)", "text" => "#2563eb", "icon" => "package", "label" => "Đơn hàng"],
                        "kho-ml" => ["bg" => "rgba(245, 158, 11, 0.12)", "text" => "#d97706", "icon" => "droplet", "label" => "Kho ML"],
                        "doi-tra" => ["bg" => "rgba(16, 185, 129, 0.12)", "text" => "#059669", "icon" => "repeat", "label" => "Đổi trả"],
                        "dang-nhap" => ["bg" => "rgba(6, 182, 212, 0.12)", "text" => "#0891b2", "icon" => "log-in", "label" => "Đăng nhập"],
                        "he-thong" => ["bg" => "rgba(107, 114, 128, 0.12)", "text" => "#4b5563", "icon" => "settings", "label" => "Hệ thống"]
                    ];
                    ?>
                    <?php foreach ($dsNhatKy as $nkItem): ?>
                        <?php
                        $cfg = $loaiColor[$nkItem["loailog"]] ?? $loaiColor["he-thong"];
                        $isToday = (date("Y-m-d", strtotime($nkItem["thoigian"])) === date("Y-m-d"));
                        ?>
                        <tr>
                            <td class="ps-3 fw-bold text-muted" style="font-size:0.8rem;">#<?= (int)$nkItem["id"] ?></td>
                            <td>
                                <div>
                                    <strong class="d-block" style="font-size:0.82rem;"><?= date("d/m/Y", strtotime($nkItem["thoigian"])) ?></strong>
                                    <span class="text-muted small" style="font-size:0.75rem;"><?= date("H:i:s", strtotime($nkItem["thoigian"])) ?></span>
                                    <?php if ($isToday): ?>
                                        <span class="badge bg-success-subtle text-success p-1 px-1 rounded-pill" style="font-size:0.6rem;">Hôm nay</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong class="d-block" style="font-size:0.85rem;"><?= h($nkItem["hoten"]) ?></strong>
                                    <?php if (!empty($nkItem["email"])): ?>
                                        <span class="text-muted small d-block" style="font-size:0.72rem;"><?= h($nkItem["email"]) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($nkItem["nguoidung_id"])): ?>
                                        <span class="badge bg-light text-dark border small" style="font-size:0.65rem;">UID: #<?= (int)$nkItem["nguoidung_id"] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary small" style="font-size:0.65rem;">System Cron</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background:<?= $cfg["bg"] ?>; color:<?= $cfg["text"] ?>; font-size:0.72rem; padding: 0.35rem 0.65rem;">
                                    <i data-feather="<?= $cfg["icon"] ?>" style="width:11px;height:11px;"></i> <?= $cfg["label"] ?>
                                </span>
                            </td>
                            <td>
                                <strong style="font-size:0.86rem; color:var(--luxury-black);"><?= h($nkItem["hanhdong"]) ?></strong>
                            </td>
                            <td class="pe-3">
                                <div class="p-2 rounded bg-light border small text-break" style="font-size:0.8rem; line-height:1.45; max-width:440px;">
                                    <?= h($nkItem["chitiet"]) ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($sotrang > 1): ?>
            <div class="card-footer bg-white py-3 border-top d-flex justify-content-between align-items-center">
                <span class="small text-muted">Trang <?= (int)$trang ?> / <?= (int)$sotrang ?></span>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <?php if ($trang > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="index.php?loai=<?= h($loai) ?>&tukhoa=<?= urlencode($tukhoa) ?>&trang=<?= $trang - 1 ?>">Trước</a>
                            </li>
                        <?php endif; ?>
                        <?php for ($p = 1; $p <= $sotrang; $p++): ?>
                            <li class="page-item <?= $p === $trang ? "active" : "" ?>">
                                <a class="page-link" href="index.php?loai=<?= h($loai) ?>&tukhoa=<?= urlencode($tukhoa) ?>&trang=<?= $p ?>"><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($trang < $sotrang): ?>
                            <li class="page-item">
                                <a class="page-link" href="index.php?loai=<?= h($loai) ?>&tukhoa=<?= urlencode($tukhoa) ?>&trang=<?= $trang + 1 ?>">Sau</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($isRoot): ?>
<div class="modal fade" id="modalDonDep" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="index.php" class="modal-content border-0 shadow">
            <input type="hidden" name="action" value="dondep">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fs-6"><i data-feather="trash-2" class="me-2" style="width:16px;height:16px;"></i> Xác nhận dọn dẹp nhật ký cũ</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-muted mb-3">
                    Thao tác này sẽ dọn dẹp vĩnh viễn các bản ghi nhật ký hệ thống cũ hơn số ngày chỉ định để tối ưu dung lượng cơ sở dữ liệu.
                </p>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Xóa các bản ghi cũ hơn:</label>
                    <select class="form-select form-select-sm" name="songay">
                        <option value="30" selected>Cũ hơn 30 ngày (Khuyến nghị)</option>
                        <option value="60">Cũ hơn 60 ngày</option>
                        <option value="90">Cũ hơn 90 ngày</option>
                        <option value="180">Cũ hơn 180 ngày (6 tháng)</option>
                    </select>
                </div>
                <div class="alert alert-warning border-0 small py-2 mb-0" style="background:#fffbeb;color:#b45309;">
                    <i data-feather="alert-triangle" class="me-1" style="width:14px;height:14px;"></i> Thao tác không thể khôi phục sau khi xác nhận.
                </div>
            </div>
            <div class="modal-footer bg-light p-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Hủy bỏ</button>
                <button type="submit" class="btn btn-danger btn-sm">Tiến hành dọn dẹp</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php include("../inc/bottom.php"); ?>

