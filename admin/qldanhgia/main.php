<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Đánh Giá &amp; Cảm Nhận Mùi Hương</strong></h1>
            <span class="text-muted small">Kiểm duyệt, quản lý hiển thị các phản hồi và trải nghiệm mùi hương từ khách hàng</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge" style="background: rgba(197, 168, 128, 0.18); color: var(--luxury-gold-dark); font-size: 0.82rem; padding: 0.5rem 1rem; border-radius: 20px;">
                Tổng cộng: <?= (int)$thongke["tong"] ?> đánh giá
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
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Tổng đánh giá</div>
                            <div class="h4 fw-bold mb-0 mt-1" style="font-family: var(--font-serif);"><?= (int)$thongke["tong"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: rgba(197,168,128,0.15); color: var(--luxury-gold-dark);">
                            <i data-feather="message-square" style="width:20px;height:20px;"></i>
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
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Điểm trung bình</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-warning" style="font-family: var(--font-serif);">
                                <?= number_format((float)$thongke["diem_tb"], 1) ?> <span style="font-size: 0.95rem;">⭐</span>
                            </div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #fffbeb; color: #d97706;">
                            <i data-feather="star" style="width:20px;height:20px;"></i>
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
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Đang hiển thị</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-success" style="font-family: var(--font-serif);"><?= (int)$thongke["hienthi"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #ecfdf5; color: #059669;">
                            <i data-feather="eye" style="width:20px;height:20px;"></i>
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
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Đã ẩn / Tạm khóa</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-secondary" style="font-family: var(--font-serif);"><?= (int)$thongke["daan"] ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #f3f4f6; color: #4b5563;">
                            <i data-feather="eye-off" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form method="get" action="index.php" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i data-feather="search" style="width:14px;height:14px;"></i></span>
                        <input type="text" class="form-control border-start-0" name="tukhoa" value="<?= h($tukhoa) ?>" placeholder="Tìm theo tên nước hoa, khách hàng, nội dung...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm" name="tt" onchange="this.form.submit()">
                        <option value="-1" <?= $tt === -1 ? "selected" : "" ?>>Tất cả trạng thái hiển thị</option>
                        <option value="1" <?= $tt === 1 ? "selected" : "" ?>>Đang hiển thị công khai (<?= (int)$thongke["hienthi"] ?>)</option>
                        <option value="0" <?= $tt === 0 ? "selected" : "" ?>>Đã ẩn khỏi web (<?= (int)$thongke["daan"] ?>)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm" name="sao" onchange="this.form.submit()">
                        <option value="-1" <?= $sao === -1 ? "selected" : "" ?>>Tất cả số sao</option>
                        <option value="5" <?= $sao === 5 ? "selected" : "" ?>>⭐⭐⭐⭐⭐ (5 sao - <?= (int)$thongke["sao5"] ?>)</option>
                        <option value="4" <?= $sao === 4 ? "selected" : "" ?>>⭐⭐⭐⭐ (4 sao - <?= (int)$thongke["sao4"] ?>)</option>
                        <option value="3" <?= $sao === 3 ? "selected" : "" ?>>⭐⭐⭐ (3 sao - <?= (int)$thongke["sao3"] ?>)</option>
                        <option value="2" <?= $sao === 2 ? "selected" : "" ?>>⭐⭐ (2 sao - <?= (int)$thongke["sao2"] ?>)</option>
                        <option value="1" <?= $sao === 1 ? "selected" : "" ?>>⭐ (1 sao - <?= (int)$thongke["sao1"] ?>)</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark btn-sm flex-fill">Lọc dữ liệu</button>
                    <?php if ($tt !== -1 || $sao !== -1 || $tukhoa !== ""): ?>
                        <a href="index.php" class="btn btn-outline-secondary btn-sm" title="Đặt lại bộ lọc"><i data-feather="refresh-cw" style="width:14px;height:14px;"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold">Danh sách đánh giá sản phẩm (<?= (int)$tongdong ?> kết quả)</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small" style="font-size:0.75rem; letter-spacing:0.04em;">
                    <tr>
                        <th class="ps-3" style="width:60px;">ID</th>
                        <th style="min-width:200px;">Nước hoa</th>
                        <th style="min-width:160px;">Khách hàng</th>
                        <th style="width:130px;">Đánh giá</th>
                        <th style="min-width:240px;">Cảm nhận mùi hương</th>
                        <th style="width:120px;">Trạng thái</th>
                        <th class="pe-3 text-end" style="width:130px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($dsDanhGia)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i data-feather="inbox" style="width:40px;height:40px;" class="mb-2 d-block mx-auto text-muted"></i>
                            Không tìm thấy đánh giá nào phù hợp với điều kiện lọc.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dsDanhGia as $item): ?>
                        <tr>
                            <td class="ps-3 fw-bold text-muted">#<?= (int)$item["id"] ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($item["hinhanh"])): ?>
                                        <img src="../../<?= h($item["hinhanh"]) ?>" class="rounded border" style="width:42px;height:42px;object-fit:cover;" alt="">
                                    <?php endif; ?>
                                    <div>
                                        <span class="d-block text-uppercase text-muted" style="font-size:0.68rem; color:var(--luxury-gold-dark)!important; font-weight:600;"><?= h($item["tenthuonghieu"]) ?></span>
                                        <span class="fw-bold text-dark" style="font-size:0.86rem;"><?= h($item["tenchai"]) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong class="d-block" style="font-size:0.88rem;"><?= h($item["hoten"]) ?></strong>
                                    <?php if (!empty($item["email"])): ?>
                                        <span class="text-muted small d-block" style="font-size:0.75rem;"><?= h($item["email"]) ?></span>
                                    <?php endif; ?>
                                    <span class="text-muted small" style="font-size:0.72rem;"><?= date("d/m/Y H:i", strtotime($item["ngay"])) ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="text-warning small mb-1">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="align-middle" data-feather="star" style="width:13px;height:13px;fill:<?= $s <= (int)$item["sosao"] ? "#f59e0b" : "none" ?>;color:#f59e0b;"></i>
                                    <?php endfor; ?>
                                    <span class="text-dark fw-bold ms-1" style="font-size:0.82rem;"><?= (int)$item["sosao"] ?>/5</span>
                                </div>
                                <?php if (!empty($item["do_bamtoa"])): ?>
                                    <span class="badge rounded-pill" style="background:rgba(197,168,128,0.18); color:var(--luxury-gold-dark); font-size:0.68rem;">
                                        <?= h($item["do_bamtoa"]) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="max-width:320px; font-size:0.83rem; line-height:1.45; color:#374151;">
                                    <?php
                                    $nd = h($item["noidung"]);
                                    if (mb_strlen($nd) > 100):
                                        echo mb_substr($nd, 0, 100) . "... ";
                                    ?>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modalDG<?= $item["id"] ?>" class="small fw-semibold text-primary">Xem thêm</a>
                                    <?php else: ?>
                                        <?= nl2br($nd) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ((int)$item["trangthai"] === 1): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">
                                        <i data-feather="check-circle" style="width:12px;height:12px;" class="me-1"></i> Hiển thị
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill small">
                                        <i data-feather="eye-off" style="width:12px;height:12px;" class="me-1"></i> Đã ẩn
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <form method="post" action="index.php" class="d-inline">
                                        <input type="hidden" name="action" value="doitrangthai">
                                        <input type="hidden" name="id" value="<?= (int)$item["id"] ?>">
                                        <?php if ((int)$item["trangthai"] === 1): ?>
                                            <input type="hidden" name="trangthaimoi" value="0">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm" title="Ẩn đánh giá khỏi trang web">
                                                <i data-feather="eye-off" style="width:14px;height:14px;"></i>
                                            </button>
                                        <?php else: ?>
                                            <input type="hidden" name="trangthaimoi" value="1">
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="Duyệt hiển thị đánh giá công khai">
                                                <i data-feather="eye" style="width:14px;height:14px;"></i>
                                            </button>
                                        <?php endif; ?>
                                    </form>

                                    <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalDG<?= $item["id"] ?>" title="Xem chi tiết đầy đủ">
                                        <i data-feather="info" style="width:14px;height:14px;"></i>
                                    </button>

                                    <form method="post" action="index.php" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn đánh giá #<?= (int)$item['id'] ?>?');">
                                        <input type="hidden" name="action" value="xoa">
                                        <input type="hidden" name="id" value="<?= (int)$item["id"] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Xóa vĩnh viễn">
                                            <i data-feather="trash-2" style="width:14px;height:14px;"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="modal fade text-start" id="modalDG<?= $item["id"] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-dark text-white">
                                                <h5 class="modal-title fs-6"><i data-feather="message-square" class="me-2" style="width:16px;height:16px;"></i> Chi tiết đánh giá #<?= (int)$item["id"] ?></h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                                                    <?php if (!empty($item["hinhanh"])): ?>
                                                        <img src="../../<?= h($item["hinhanh"]) ?>" class="rounded border" style="width:55px;height:55px;object-fit:cover;" alt="">
                                                    <?php endif; ?>
                                                    <div>
                                                        <span class="text-uppercase small text-muted d-block"><?= h($item["tenthuonghieu"]) ?></span>
                                                        <h6 class="fw-bold mb-1"><?= h($item["tenchai"]) ?></h6>
                                                        <span class="badge" style="background:rgba(197,168,128,0.2);color:var(--luxury-gold-dark);">Mã chai: #<?= (int)$item["chaigoc_id"] ?></span>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <div class="small text-muted mb-1">Khách hàng gửi:</div>
                                                    <strong><?= h($item["hoten"]) ?></strong>
                                                    <?php if (!empty($item["email"])): ?>
                                                        <span class="text-muted small ms-2">(<?= h($item["email"]) ?>)</span>
                                                    <?php endif; ?>
                                                    <div class="small text-muted"><?= date("d/m/Y H:i:s", strtotime($item["ngay"])) ?></div>
                                                </div>

                                                <div class="mb-3">
                                                    <div class="small text-muted mb-1">Xếp hạng sao &amp; Độ bám tỏa:</div>
                                                    <div class="text-warning mb-1">
                                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                                            <i class="align-middle" data-feather="star" style="width:15px;height:15px;fill:<?= $s <= (int)$item["sosao"] ? "#f59e0b" : "none" ?>;color:#f59e0b;"></i>
                                                        <?php endfor; ?>
                                                        <span class="text-dark fw-bold ms-1"><?= (int)$item["sosao"] ?> / 5 sao</span>
                                                    </div>
                                                    <?php if (!empty($item["do_bamtoa"])): ?>
                                                        <span class="badge bg-light text-dark border">Độ bám tỏa: <?= h($item["do_bamtoa"]) ?></span>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="mb-3">
                                                    <div class="small text-muted mb-1">Nội dung cảm nhận mùi hương:</div>
                                                    <div class="p-3 bg-light rounded border small" style="line-height:1.6; white-space:pre-wrap;"><?= h($item["noidung"]) ?></div>
                                                </div>

                                                <div>
                                                    <div class="small text-muted mb-1">Trạng thái duyệt:</div>
                                                    <?php if ((int)$item["trangthai"] === 1): ?>
                                                        <span class="badge bg-success">Đang hiển thị công khai trên website</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Đã bị ẩn khỏi trang chi tiết</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light p-2">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                            </div>
                                        </div>
                                    </div>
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
                                <a class="page-link" href="index.php?tt=<?= h($tt) ?>&sao=<?= h($sao) ?>&tukhoa=<?= urlencode($tukhoa) ?>&trang=<?= $trang - 1 ?>">Trước</a>
                            </li>
                        <?php endif; ?>
                        <?php for ($p = 1; $p <= $sotrang; $p++): ?>
                            <li class="page-item <?= $p === $trang ? "active" : "" ?>">
                                <a class="page-link" href="index.php?tt=<?= h($tt) ?>&sao=<?= h($sao) ?>&tukhoa=<?= urlencode($tukhoa) ?>&trang=<?= $p ?>"><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($trang < $sotrang): ?>
                            <li class="page-item">
                                <a class="page-link" href="index.php?tt=<?= h($tt) ?>&sao=<?= h($sao) ?>&tukhoa=<?= urlencode($tukhoa) ?>&trang=<?= $trang + 1 ?>">Sau</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>

