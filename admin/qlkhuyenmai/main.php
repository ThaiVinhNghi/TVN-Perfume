<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Chương Trình Khuyến Mãi &amp; Voucher</strong></h1>
            <span class="text-muted small">Quản lý mã giảm giá, voucher chiết khấu và ưu đãi độc quyền TVN Perfume</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php?action=them" class="btn text-white px-3 py-2 rounded-2" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
                <i class="align-middle me-1" data-feather="plus"></i> Tạo mã khuyến mãi mới
            </a>
        </div>
    </div>

    <?php if ($thongbao !== ""): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            <?php
            $msgMap = [
                'them_thanhcong' => 'Thêm mới mã khuyến mãi thành công.',
                'sua_thanhcong' => 'Cập nhật mã khuyến mãi thành công.',
                'doitrangthai_thanhcong' => 'Đã thay đổi trạng thái kích hoạt của mã khuyến mãi.',
                'xoa_thanhcong' => 'Đã xóa mã khuyến mãi khỏi hệ thống.',
                'khong_tim_thay' => 'Không tìm thấy dữ liệu mã khuyến mãi yêu cầu.'
            ];
            echo h($msgMap[$thongbao] ?? $thongbao);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid var(--luxury-gold-dark) !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Tổng chương trình</div>
                            <div class="h4 fw-bold mb-0 mt-1" style="font-family: var(--font-serif);"><?= (int)$tongchuongtrinh ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: rgba(197,168,128,0.15); color: var(--luxury-gold-dark);">
                            <i data-feather="gift" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Đang diễn ra</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-success" style="font-family: var(--font-serif);"><?= (int)$dangchay ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #ecfdf5; color: #10b981;">
                            <i data-feather="activity" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #6366f1 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Lượt đã sử dụng</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-primary" style="font-family: var(--font-serif);"><?= (int)$dasudungtong ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #eef2ff; color: #6366f1;">
                            <i data-feather="check-square" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="index.php" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i data-feather="search" style="width:16px;height:16px;"></i></span>
                        <input type="text" name="tukhoa" class="form-control border-start-0" placeholder="Tìm theo mã KM hoặc tên chương trình..." value="<?= h($tukhoa) ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="trangthai" class="form-select">
                        <option value="">-- Mọi trạng thái --</option>
                        <option value="1" <?= $trangthai === '1' ? 'selected' : '' ?>>Đang kích hoạt</option>
                        <option value="0" <?= $trangthai === '0' ? 'selected' : '' ?>>Tạm ngừng</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn text-white px-3" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
                        <i class="align-middle me-1" data-feather="filter"></i> Lọc
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Đặt lại</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #faf8f5;">
                    <tr class="text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <th class="ps-3 py-3">Mã Voucher</th>
                        <th>Chương trình &amp; Mô tả</th>
                        <th>Mức ưu đãi</th>
                        <th>Áp dụng tối thiểu</th>
                        <th>Đã dùng / Tổng</th>
                        <th>Thời hạn</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($danhsach)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i data-feather="tag" style="width: 32px; height: 32px; stroke-width: 1.5; color: var(--luxury-gold);" class="mb-2"></i>
                                <div>Chưa có chương trình khuyến mãi nào phù hợp.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($danhsach as $km): 
                            $isExpired = date('Y-m-d H:i:s') > $km['ngayketthuc'];
                            $isUpcoming = date('Y-m-d H:i:s') < $km['ngaybatdau'];
                        ?>
                            <tr>
                                <td class="ps-3">
                                    <span class="badge px-2 py-1 fw-bold" style="background: var(--luxury-black); color: var(--luxury-gold); font-family: var(--font-sans); font-size: 0.88rem; border: 1px dashed var(--luxury-gold);">
                                        <?= h($km['makm']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= h($km['tenkm']) ?></div>
                                    <?php if (!empty($km['mota'])): ?>
                                        <div class="text-muted small" style="max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?= h($km['mota']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($km['loai'] === 'phantram'): ?>
                                        <span class="fw-bold text-danger"><?= (float)$km['giatri'] ?>%</span>
                                        <?php if ((float)$km['giamtoida'] > 0): ?>
                                            <div class="text-muted small">Tối đa <?= tien($km['giamtoida']) ?></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="fw-bold text-danger"><?= tien($km['giatri']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="text-dark"><?= tien($km['dontoithieu']) ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span><?= (int)$km['dasudung'] ?> / <?= (int)$km['soluong'] ?></span>
                                        <?php
                                        $percent = ((int)$km['soluong'] > 0) ? round(((int)$km['dasudung'] / (int)$km['soluong']) * 100) : 0;
                                        ?>
                                        <div class="progress flex-grow-1" style="height: 5px; width: 50px;">
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: <?= min($percent, 100) ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small text-muted">
                                        <div><i data-feather="calendar" style="width: 12px; height: 12px;"></i> <?= date('d/m/Y', strtotime($km['ngaybatdau'])) ?></div>
                                        <div>đến <?= date('d/m/Y', strtotime($km['ngayketthuc'])) ?></div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ((int)$km['trangthai'] !== 1): ?>
                                        <span class="badge bg-secondary">Tạm ngưng</span>
                                    <?php elseif ($isExpired): ?>
                                        <span class="badge bg-danger">Hết hạn</span>
                                    <?php elseif ($isUpcoming): ?>
                                        <span class="badge bg-info text-dark">Sắp diễn ra</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Đang chạy</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="index.php?action=doitrangthai&id=<?= $km['id'] ?>" class="btn btn-outline-secondary" title="Bật/Tắt trạng thái">
                                            <i data-feather="<?= (int)$km['trangthai'] === 1 ? 'pause' : 'play' ?>" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="index.php?action=sua&id=<?= $km['id'] ?>" class="btn btn-outline-primary" title="Chỉnh sửa">
                                            <i data-feather="edit-2" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="index.php?action=xoa&id=<?= $km['id'] ?>" class="btn btn-outline-danger" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa mã khuyến mãi <?= h($km['makm']) ?>?')">
                                            <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                        </a>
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

<?php include("../inc/bottom.php"); ?>

