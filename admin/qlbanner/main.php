<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Quản Lý Banner &amp; Slider Trang Chủ</strong></h1>
            <span class="text-muted small">Cấu hình slider chính, poster bộ sưu tập và banner sự kiện trên giao diện TVN Perfume</span>
        </div>
        <a href="index.php?action=them" class="btn text-white px-3 py-2 rounded-2" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
            <i class="align-middle me-1" data-feather="plus"></i> Thêm banner mới
        </a>
    </div>

    <?php if ($thongbao !== ""): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            <?php
            $msgMap = [
                'them_thanhcong' => 'Thêm mới banner thành công.',
                'sua_thanhcong' => 'Cập nhật banner thành công.',
                'doitrangthai_thanhcong' => 'Đã thay đổi trạng thái hiển thị của banner.',
                'xoa_thanhcong' => 'Đã xóa banner khỏi hệ thống.',
                'khong_tim_thay' => 'Không tìm thấy dữ liệu banner yêu cầu.'
            ];
            echo h($msgMap[$thongbao] ?? $thongbao);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-6">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid var(--luxury-gold-dark) !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Tổng số banner</div>
                            <div class="h4 fw-bold mb-0 mt-1" style="font-family: var(--font-serif);"><?= (int)$tongbanner ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: rgba(197,168,128,0.15); color: var(--luxury-gold-dark);">
                            <i data-feather="image" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-6">
            <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:0.05em; font-size:0.72rem;">Đang hiển thị</div>
                            <div class="h4 fw-bold mb-0 mt-1 text-success" style="font-family: var(--font-serif);"><?= (int)$danghienthi ?></div>
                        </div>
                        <div class="rounded-circle p-2" style="background: #ecfdf5; color: #10b981;">
                            <i data-feather="eye" style="width:20px;height:20px;"></i>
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
                    <select name="vitri" class="form-select">
                        <option value="">-- Mọi vị trí hiển thị --</option>
                        <option value="slider_chinh" <?= $vitri === 'slider_chinh' ? 'selected' : '' ?>>Slider chính trang chủ</option>
                        <option value="banner_quangcao" <?= $vitri === 'banner_quangcao' ? 'selected' : '' ?>>Banner sự kiện / Giữa trang</option>
                        <option value="banner_bosuutap" <?= $vitri === 'banner_bosuutap' ? 'selected' : '' ?>>Poster bộ sưu tập Niche</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="trangthai" class="form-select">
                        <option value="">-- Mọi trạng thái --</option>
                        <option value="1" <?= $trangthai === '1' ? 'selected' : '' ?>>Đang hiển thị</option>
                        <option value="0" <?= $trangthai === '0' ? 'selected' : '' ?>>Đã ẩn</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn text-white px-3 flex-grow-1" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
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
                        <th class="ps-3 py-3" style="width: 140px;">Hình ảnh</th>
                        <th>Tiêu đề &amp; Phụ đề</th>
                        <th>Vị trí</th>
                        <th>Đường dẫn liên kết</th>
                        <th>Thứ tự</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($danhsach)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i data-feather="image" style="width: 32px; height: 32px; stroke-width: 1.5; color: var(--luxury-gold);" class="mb-2"></i>
                                <div>Chưa có banner nào trong hệ thống.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($danhsach as $b): 
                            $imgSrc = strpos($b['hinhanh'], 'http') === 0 ? $b['hinhanh'] : '../../images/' . $b['hinhanh'];
                        ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="rounded border overflow-hidden" style="width: 120px; height: 60px; background: #f8f9fa;">
                                        <img src="<?= h($imgSrc) ?>" alt="<?= h($b['tieude']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= h($b['tieude']) ?></div>
                                    <?php if (!empty($b['phude'])): ?>
                                        <div class="text-muted small"><?= h($b['phude']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $viTriMap = [
                                        'slider_chinh' => '<span class="badge bg-primary">Slider chính</span>',
                                        'banner_quangcao' => '<span class="badge bg-info text-dark">Banner sự kiện</span>',
                                        'banner_bosuutap' => '<span class="badge bg-warning text-dark">Poster bộ sưu tập</span>'
                                    ];
                                    echo $viTriMap[$b['vitri']] ?? '<span class="badge bg-secondary">' . h($b['vitri']) . '</span>';
                                    ?>
                                </td>
                                <td>
                                    <span class="text-muted small" style="max-width: 200px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?= h($b['lienket'] ?? '#') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= (int)$b['thutuhienthi'] ?></span>
                                </td>
                                <td>
                                    <?php if ((int)$b['trangthai'] === 1): ?>
                                        <span class="badge bg-success">Hiển thị</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Đã ẩn</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="index.php?action=doitrangthai&id=<?= $b['id'] ?>" class="btn btn-outline-secondary" title="Ẩn/Hiện">
                                            <i data-feather="<?= (int)$b['trangthai'] === 1 ? 'eye-off' : 'eye' ?>" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="index.php?action=sua&id=<?= $b['id'] ?>" class="btn btn-outline-primary" title="Chỉnh sửa">
                                            <i data-feather="edit-2" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="index.php?action=xoa&id=<?= $b['id'] ?>" class="btn btn-outline-danger" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa banner này?')">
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

