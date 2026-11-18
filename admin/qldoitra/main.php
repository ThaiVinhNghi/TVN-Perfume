<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Đổi / Trả Hàng (RMA & Cân Đối Kho ML)</strong></h1>
            <span class="text-muted small">Cân đối kho nước hoa 2 chiều theo số ml thực tế và bù trừ chênh lệch giá</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.82rem; padding: 0.5rem 1rem; border-radius: 20px;">
                Tổng cộng: <?= (int)$thongke["tong"] ?> yêu cầu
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
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Tổng yêu cầu</div>
                            <div class="h4 fw-bold mb-0 mt-1" style="font-family: var(--font-serif);"><?= (int)$thongke["tong"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: rgba(197,168,128,0.15); color: var(--luxury-gold-dark);">
                            <i data-feather="repeat" style="width:20px;height:20px;"></i>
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
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Chờ xử lý</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-warning" style="font-family: var(--font-serif);"><?= (int)$thongke["cho"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #fffbeb; color: #d97706;">
                            <i data-feather="clock" style="width:20px;height:20px;"></i>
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
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Đã duyệt hoàn tất</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-success" style="font-family: var(--font-serif);"><?= (int)$thongke["daduyet"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #ecfdf5; color: #059669;">
                            <i data-feather="check-square" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #ef4444 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Tiền hoàn chênh lệch</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-danger" style="font-family: var(--font-serif);"><?= tien($thongke["tonghoan"]) ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #fef2f2; color: #dc2626;">
                            <i data-feather="dollar-sign" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form method="get" action="index.php" class="row g-2 align-items-center">
                <input type="hidden" name="tt" value="<?= h($tt) ?>">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i data-feather="search" style="width:14px;height:14px;"></i></span>
                        <input type="text" name="tukhoa" class="form-control border-start-0" placeholder="Tìm theo tên khách, SĐT, mã đơn #..." value="<?= h($tukhoa) ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="loai" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Tất cả loại yêu cầu --</option>
                        <option value="Trả hàng" <?= ($loai === "Trả hàng") ? "selected" : "" ?>>Trả hàng (Hoàn tiền & ml)</option>
                        <option value="Đổi hàng" <?= ($loai === "Đổi hàng") ? "selected" : "" ?>>Đổi hàng (Cân đối 2 chiều)</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-dark px-3">Lọc kết quả</button>
                    <?php if ($tt !== "" || $loai !== "" || $tukhoa !== ""): ?>
                        <a href="index.php" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2" 
           style="<?= ($tt === "") ? 'background: var(--luxury-black); color: var(--luxury-gold-light); border: 1px solid var(--luxury-gold); font-weight: 600;' : 'background: #ffffff; color: var(--luxury-text); border: 1px solid var(--luxury-border); font-weight: 500;' ?> border-radius: 20px; text-decoration: none;"
           href="index.php?loai=<?= urlencode($loai) ?>&tukhoa=<?= urlencode($tukhoa) ?>">
            <span>Tất cả</span>
            <span class="badge rounded-pill" style="<?= ($tt === "") ? 'background: var(--luxury-gold); color: var(--luxury-black);' : 'background: #f1ece4; color: var(--luxury-black);' ?>">
                <?= (int)$thongke["tong"] ?>
            </span>
        </a>
        <a class="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2" 
           style="<?= ($tt === "Chờ xử lý") ? 'background: var(--luxury-black); color: var(--luxury-gold-light); border: 1px solid var(--luxury-gold); font-weight: 600;' : 'background: #ffffff; color: var(--luxury-text); border: 1px solid var(--luxury-border); font-weight: 500;' ?> border-radius: 20px; text-decoration: none;"
           href="index.php?tt=<?= urlencode('Chờ xử lý') ?>&loai=<?= urlencode($loai) ?>&tukhoa=<?= urlencode($tukhoa) ?>">
            <span>Chờ xử lý</span>
            <span class="badge rounded-pill bg-warning text-dark">
                <?= (int)$thongke["cho"] ?>
            </span>
        </a>
        <a class="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2" 
           style="<?= ($tt === "Đã duyệt") ? 'background: var(--luxury-black); color: var(--luxury-gold-light); border: 1px solid var(--luxury-gold); font-weight: 600;' : 'background: #ffffff; color: var(--luxury-text); border: 1px solid var(--luxury-border); font-weight: 500;' ?> border-radius: 20px; text-decoration: none;"
           href="index.php?tt=<?= urlencode('Đã duyệt') ?>&loai=<?= urlencode($loai) ?>&tukhoa=<?= urlencode($tukhoa) ?>">
            <span>Đã duyệt</span>
            <span class="badge rounded-pill bg-success text-white">
                <?= (int)$thongke["daduyet"] ?>
            </span>
        </a>
        <a class="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2" 
           style="<?= ($tt === "Từ chối") ? 'background: var(--luxury-black); color: var(--luxury-gold-light); border: 1px solid var(--luxury-gold); font-weight: 600;' : 'background: #ffffff; color: var(--luxury-text); border: 1px solid var(--luxury-border); font-weight: 500;' ?> border-radius: 20px; text-decoration: none;"
           href="index.php?tt=<?= urlencode('Từ chối') ?>&loai=<?= urlencode($loai) ?>&tukhoa=<?= urlencode($tukhoa) ?>">
            <span>Từ chối</span>
            <span class="badge rounded-pill bg-danger text-white">
                <?= (int)$thongke["tuchoi"] ?>
            </span>
        </a>
    </div>

    <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0" style="color: var(--luxury-black);">
                <i class="align-middle me-1" data-feather="list"></i> Danh Sách Yêu Cầu Đổi / Trả Hàng
            </h5>
            <span class="text-muted small">Hiển thị <?= count($dsYeuCau) ?> bản ghi</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 90px;">Mã YC</th>
                            <th style="width: 100px;">Đơn hàng</th>
                            <th>Khách hàng</th>
                            <th style="width: 130px;">Phân loại</th>
                            <th>Nội dung / Mẫu đổi</th>
                            <th style="width: 140px;">Tiền chênh lệch</th>
                            <th style="width: 160px;">Thời gian</th>
                            <th style="width: 130px;">Trạng thái</th>
                            <th class="text-end" style="width: 140px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($dsYeuCau)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="align-middle mb-2 d-block mx-auto" data-feather="inbox" style="width: 32px; height: 32px; stroke-width: 1.5;"></i>
                                <div>Không có yêu cầu đổi trả nào trong mục này.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dsYeuCau as $item): ?>
                            <?php
                            $badgeLoai = ($item["loaiyeucau"] === "Trả hàng")
                                ? "background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;"
                                : "background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe;";

                            $badgeTT = [
                                "Chờ xử lý" => "background: #fffbeb; color: #b45309; border: 1px solid #fde68a;",
                                "Đã duyệt"  => "background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;",
                                "Từ chối"   => "background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;"
                            ][$item["trangthai"]] ?? "background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb;";
                            ?>
                            <tr>
                                <td>
                                    <strong class="text-dark" style="font-family: var(--font-serif); font-size: 0.95rem;">
                                    </strong>
                                </td>
                                <td>
                                    <a href="../qldonhang/index.php?action=chitiet&id=<?= (int)$item["donhang_id"] ?>" 
                                       class="fw-semibold text-decoration-none" style="color: var(--luxury-gold-dark);">
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= h($item["hoten"]) ?></div>
                                    <div class="text-muted small"><?= h($item["sodienthoai"]) ?></div>
                                </td>
                                <td>
                                    <span class="badge px-2 py-1" style="<?= $badgeLoai ?>">
                                        <?= h($item["loaiyeucau"]) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($item["loaiyeucau"] === "Đổi hàng"): ?>
                                        <div class="small fw-semibold text-dark">
                                            Đổi sang: <?= h($item["tenchai_moi"] ?? "Mẫu chiết") ?> (<?= ml($item["dungtich_moi"] ?? 0) ?>ml × <?= (int)$item["soluongmoi"] ?>)
                                        </div>
                                    <?php endif; ?>
                                    <div class="text-muted small text-truncate" style="max-width: 260px;" title="<?= h($item["lydo"]) ?>">
                                        <?= h($item["lydo"]) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($item["loaiyeucau"] === "Trả hàng"): ?>
                                        <span class="fw-bold text-danger"><?= tien($item["tongtien_donhang"]) ?></span>
                                        <div class="text-muted small" style="font-size:0.75rem;">Hoàn toàn bộ</div>
                                    <?php else: ?>
                                        <?php if ((float)$item["sotienlech"] > 0): ?>
                                            <span class="fw-bold text-success">+<?= tien($item["sotienlech"]) ?></span>
                                            <div class="text-muted small" style="font-size:0.75rem;">Hoàn thừa cho khách</div>
                                        <?php elseif ((float)$item["sotienlech"] < 0): ?>
                                            <span class="fw-bold text-warning"><?= tien(abs($item["sotienlech"])) ?></span>
                                            <div class="text-muted small" style="font-size:0.75rem;">Khách bù thêm</div>
                                        <?php else: ?>
                                            <span class="text-muted small">Ngang giá (0đ)</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small text-dark"><?= date("d/m/Y H:i", strtotime($item["ngayyeucau"])) ?></div>
                                    <?php if (!empty($item["ngayxuly"])): ?>
                                        <div class="text-muted small" style="font-size:0.75rem;">Xử lý: <?= date("d/m/Y H:i", strtotime($item["ngayxuly"])) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge px-2 py-1" style="<?= $badgeTT ?>">
                                        <?= h($item["trangthai"]) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="index.php?action=chitiet&id=<?= (int)$item["id"] ?>" 
                                           class="btn btn-light border" title="Xem chi tiết & cân đối kho">
                                            <i class="align-middle" data-feather="eye"></i>
                                        </a>
                                        <?php if ($item["trangthai"] === "Chờ xử lý"): ?>
                                            <button type="button" class="btn btn-light border text-success" title="Duyệt yêu cầu" 
                                                    onclick="moModalDuyet(<?= (int)$item["id"] ?>, '<?= h($item["loaiyeucau"]) ?>')">
                                                <i class="align-middle" data-feather="check"></i>
                                            </button>
                                            <button type="button" class="btn btn-light border text-danger" title="Từ chối" 
                                                    onclick="moModalTuChoi(<?= (int)$item["id"] ?>)">
                                                <i class="align-middle" data-feather="x"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDuyet" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="index.php" class="modal-content border-0 shadow">
            <input type="hidden" name="action" value="duyet">
            <input type="hidden" name="id" id="duyet_id" value="">
            <div class="modal-header bg-light py-3">
                <h5 class="modal-title fw-bold" style="color: var(--luxury-black);">
                    <i class="align-middle text-success me-1" data-feather="check-circle"></i> Xác Nhận Duyệt Đổi / Trả Hàng
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-warning small mb-3 border-0" style="background:#fffbeb; color:#92400e;">
                    <i class="align-middle me-1" data-feather="alert-triangle"></i>
                    <strong>Lưu ý hệ thống:</strong> Khi duyệt, hệ thống sẽ tự động thực thi chu trình khép kín:
                    <ul class="mb-0 mt-1 ps-3">
                        <li>Hoàn lại số ml nước hoa của mẫu chiết cũ vào chai gốc.</li>
                        <li>Trừ số ml nước hoa của mẫu chiết mới khỏi chai gốc (nếu là Đổi hàng).</li>
                        <li>Ghi nhận chênh lệch hoàn tiền vào đơn hàng.</li>
                    </ul>
                </div>
                <p class="mb-0 text-muted">Bạn có chắc chắn muốn duyệt yêu cầu <strong id="duyet_label" class="text-dark">#...</strong>?</p>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-sm btn-success px-3">Xác nhận Duyệt</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalTuChoi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="index.php" class="modal-content border-0 shadow">
            <input type="hidden" name="action" value="tuchoi">
            <input type="hidden" name="id" id="tuchoi_id" value="">
            <div class="modal-header bg-light py-3">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="align-middle text-danger me-1" data-feather="x-circle"></i> Từ Chối Yêu Cầu Đổi / Trả Hàng
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lý do từ chối gửi khách hàng <span class="text-danger">*</span></label>
                    <textarea name="lydo" class="form-control" rows="3" required placeholder="Nhập lý do chi tiết (ví dụ: Chai đã bóc seal quá 48h, mức hao hụt vượt quy định...)..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                <button type="submit" class="btn btn-sm btn-danger px-3">Xác nhận Từ Chối</button>
            </div>
        </form>
    </div>
</div>

<script>
function moModalDuyet(id, loai) {
    document.getElementById('duyet_id').value = id;
    document.getElementById('duyet_label').textContent = '#' + id + ' (' + loai + ')';
    new bootstrap.Modal(document.getElementById('modalDuyet')).show();
}

function moModalTuChoi(id) {
    document.getElementById('tuchoi_id').value = id;
    new bootstrap.Modal(document.getElementById('modalTuChoi')).show();
}
</script>

<?php include("../inc/bottom.php"); ?>
