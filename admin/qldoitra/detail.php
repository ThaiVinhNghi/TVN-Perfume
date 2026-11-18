<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="index.php" class="btn btn-sm btn-outline-secondary py-1 px-2 d-inline-flex align-items-center gap-1">
                    <i data-feather="arrow-left" style="width:14px;height:14px;"></i> Quay lại
                </a>
                <h1 class="h3 mb-0"><strong>Yêu Cầu Đổi / Trả #DT-<?= (int)$yeucau["id"] ?></strong></h1>
            </div>
            <span class="text-muted small">Cân đối tồn kho ml nước hoa & đối soát chênh lệch tài chính</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php
            $badgeTT = [
                "Chờ xử lý" => "background: #fffbeb; color: #b45309; border: 1px solid #fde68a;",
                "Đã duyệt"  => "background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;",
                "Từ chối"   => "background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;"
            ][$yeucau["trangthai"]] ?? "background: #f3f4f6; color: #4b5563;";
            ?>
            <span class="badge px-3 py-2 fs-6" style="<?= $badgeTT ?>">
                <?= h($yeucau["trangthai"]) ?>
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

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold" style="color: var(--luxury-black);">
                        <i class="align-middle me-1 text-muted" data-feather="repeat"></i>
                        1. CÂN ĐỐI KHO 2 CHIỀU & BÙ TRỪ TÀI CHÍNH
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded border h-100" style="background: #faf8f5; border-color: var(--luxury-border, #e6dfd5) !important;">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-danger text-white px-2 py-1">Chiều 1: Hoàn ML cũ</span>
                                    <i data-feather="corner-down-left" class="text-danger" style="width:18px;height:18px;"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-2">Sản phẩm hoàn trả vào kho:</h6>
                                <?php
                                $tongMlHoan = 0;
                                foreach ($dsCu as $sp):
                                    $ml = (float)$sp["dungtich"] * (int)$sp["soluong"];
                                    $tongMlHoan += $ml;
                                ?>
                                    <div class="d-flex justify-content-between small text-muted py-1 border-bottom border-light">
                                        <span><?= h($sp["tenchai"]) ?> (<?= ml($sp["dungtich"]) ?>ml × <?= (int)$sp["soluong"] ?>)</span>
                                        <strong class="text-success">+<?= ml($ml) ?>ml</strong>
                                    </div>
                                <?php endforeach; ?>
                                <div class="d-flex justify-content-between fw-bold text-dark mt-2 pt-1">
                                    <span>Tổng ML hoàn chai gốc:</span>
                                    <span class="text-success fs-6">+<?= ml($tongMlHoan) ?> ml</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 rounded border h-100" style="background: #faf8f5; border-color: var(--luxury-border, #e6dfd5) !important;">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-primary text-white px-2 py-1">Chiều 2: Trừ ML mới</span>
                                    <i data-feather="corner-up-right" class="text-primary" style="width:18px;height:18px;"></i>
                                </div>
                                <?php if ($yeucau["loaiyeucau"] === "Đổi hàng" && !empty($yeucau["tenchai_moi"])): ?>
                                    <?php
                                    $mlTru = (float)$yeucau["dungtich_moi"] * (int)$yeucau["soluongmoi"];
                                    ?>
                                    <h6 class="fw-bold text-dark mb-2">Mẫu mới chiết giao khách:</h6>
                                    <div class="d-flex justify-content-between small text-muted py-1 border-bottom border-light">
                                        <span><?= h($yeucau["tenchai_moi"]) ?> (<?= ml($yeucau["dungtich_moi"]) ?>ml × <?= (int)$yeucau["soluongmoi"] ?>)</span>
                                        <strong class="text-danger">-<?= ml($mlTru) ?>ml</strong>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted py-1 border-bottom border-light">
                                        <span>Tồn kho hiện tại của chai mới:</span>
                                        <span class="fw-semibold text-dark"><?= ml($yeucau["dungtichconlai_moi"] ?? 0) ?> ml</span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold text-dark mt-2 pt-1">
                                        <span>Tổng ML trừ chai gốc mới:</span>
                                        <span class="text-danger fs-6">-<?= ml($mlTru) ?> ml</span>
                                    </div>
                                <?php else: ?>
                                    <h6 class="fw-bold text-dark mb-2">Không chiết mẫu mới:</h6>
                                    <p class="text-muted small mb-0">Khách chọn hoàn tiền 100%. Không phát sinh thao tác trừ tồn kho chai mới.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded border" style="background: #ffffff; border-color: var(--luxury-border, #e6dfd5) !important;">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-1">
                            <i data-feather="dollar-sign" class="text-warning" style="width:18px;height:18px;"></i>
                            Đối Soát Tài Chính & Chênh Lệch Tiền
                        </h6>
                        <div class="row g-2 small">
                            <div class="col-sm-4">
                                <span class="text-muted">Tổng tiền đơn cũ:</span>
                                <div class="fw-bold text-dark fs-6"><?= tien($yeucau["tongtien_donhang"]) ?></div>
                            </div>
                            <div class="col-sm-4">
                                <span class="text-muted">Giá trị mẫu mới:</span>
                                <div class="fw-bold text-dark fs-6">
                                    <?php if ($yeucau["loaiyeucau"] === "Đổi hàng"): ?>
                                        <?= tien((float)($yeucau["giaban_moi"] ?? 0) * (int)$yeucau["soluongmoi"]) ?>
                                    <?php else: ?>
                                        0đ (Khách trả lại)
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <span class="text-muted">Khoản hoàn / bù:</span>
                                <div>
                                    <?php if ($yeucau["loaiyeucau"] === "Trả hàng"): ?>
                                        <span class="fw-bold text-danger fs-6"><?= tien($yeucau["tongtien_donhang"]) ?></span>
                                        <span class="badge bg-danger small ms-1">Hoàn 100%</span>
                                    <?php else: ?>
                                        <?php
                                        $tongCu = (float)$yeucau["tongtien_donhang"];
                                        $tongMoi = (float)($yeucau["giaban_moi"] ?? 0) * (int)$yeucau["soluongmoi"];
                                        $chenh = $tongCu - $tongMoi;
                                        ?>
                                        <?php if ($chenh > 0): ?>
                                            <span class="fw-bold text-success fs-6"><?= tien($chenh) ?></span>
                                            <span class="badge bg-success small ms-1">Hoàn tiền thừa</span>
                                        <?php elseif ($chenh < 0): ?>
                                            <span class="fw-bold text-warning fs-6"><?= tien(abs($chenh)) ?></span>
                                            <span class="badge bg-warning text-dark small ms-1">Khách bù thêm</span>
                                        <?php else: ?>
                                            <span class="fw-bold text-muted fs-6">0đ</span>
                                            <span class="badge bg-secondary small ms-1">Ngang giá</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold" style="color: var(--luxury-black);">
                        <i class="align-middle me-1 text-muted" data-feather="box"></i>
                        2. DANH SÁCH MẪU CHIẾT TRONG ĐƠN HÀNG GỐC (#DH-<?= (int)$yeucau["donhang_id"] ?>)
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nước hoa</th>
                                    <th style="width: 100px;">Dung tích</th>
                                    <th class="text-center" style="width: 70px;">SL</th>
                                    <th class="text-end" style="width: 130px;">Đơn giá</th>
                                    <th class="text-end" style="width: 140px;">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dsCu as $sp): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if (!empty($sp["hinhanh"])): ?>
                                                    <img src="../../<?= h($sp["hinhanh"]) ?>" alt="" style="width:40px;height:40px;object-fit:contain;background:#f9f9f9;border-radius:4px;">
                                                <?php endif; ?>
                                                <div>
                                                    <div class="fw-semibold text-dark"><?= h($sp["tenchai"]) ?></div>
                                                    <div class="text-muted small"><?= h($sp["tenthuonghieu"] ?? "") ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= ml($sp["dungtich"]) ?> ml</td>
                                        <td class="text-center"><?= (int)$sp["soluong"] ?></td>
                                        <td class="text-end"><?= tien($sp["giaban"]) ?></td>
                                        <td class="text-end fw-bold text-dark"><?= tien((float)$sp["giaban"] * (int)$sp["soluong"]) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold" style="color: var(--luxury-black); font-size: 0.95rem;">
                        <i class="align-middle me-1 text-muted" data-feather="user"></i> THÔNG TIN KHÁCH HÀNG
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" 
                             style="width: 44px; height: 44px; background: var(--luxury-gold-dark, #a37a4c); font-size: 1.1rem;">
                            <?= mb_substr($yeucau["hoten"], 0, 1) ?>
                        </div>
                        <div>
                            <div class="fw-bold text-dark"><?= h($yeucau["hoten"]) ?></div>
                            <div class="text-muted small">Khách hàng TVN Perfume</div>
                        </div>
                    </div>
                    <div class="small">
                        <div class="mb-2"><span class="text-muted">Số điện thoại:</span> <strong class="text-dark ms-1"><?= h($yeucau["sodienthoai"]) ?></strong></div>
                        <div class="mb-2"><span class="text-muted">Email:</span> <span class="text-dark ms-1"><?= h($yeucau["email"]) ?></span></div>
                        <div class="mb-2"><span class="text-muted">Đơn hàng gốc:</span> 
                            <a href="../qldonhang/index.php?action=chitiet&id=<?= (int)$yeucau["donhang_id"] ?>" class="ms-1 fw-bold text-decoration-none" style="color: var(--luxury-gold-dark);">
                            </a>
                        </div>
                        <div class="mb-2"><span class="text-muted">Ngày đặt đơn:</span> <span class="text-dark ms-1"><?= date("d/m/Y H:i", strtotime($yeucau["ngay_donhang"])) ?></span></div>
                        <div class="mb-0"><span class="text-muted">Ngày yêu cầu:</span> <span class="text-dark ms-1"><?= date("d/m/Y H:i", strtotime($yeucau["ngayyeucau"])) ?></span></div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold" style="color: var(--luxury-black); font-size: 0.95rem;">
                        <i class="align-middle me-1 text-muted" data-feather="message-square"></i> LÝ DO YÊU CẦU
                    </h5>
                </div>
                <div class="card-body p-4">
                    <p class="mb-0 text-dark small" style="white-space: pre-wrap; line-height: 1.6;"><?= h($yeucau["lydo"]) ?></p>
                </div>
            </div>

            <?php if ($yeucau["trangthai"] === "Chờ xử lý"): ?>
                <?php
                $khongDuMl = false;
                $mlCanDoi = 0;
                $mlHienTai = 0;
                if ($yeucau["loaiyeucau"] === "Đổi hàng" && !empty($yeucau["mauchietmoi_id"])) {
                    $mlCanDoi = (float)($yeucau["dungtich_moi"] ?? 0) * (int)$yeucau["soluongmoi"];
                    $mlHienTai = (float)($yeucau["dungtichconlai_moi"] ?? 0);
                    if ($mlHienTai < $mlCanDoi) {
                        $khongDuMl = true;
                    }
                }
                ?>
                <div class="card shadow-sm border-0" style="border-top: 3px solid var(--luxury-gold-dark) !important;">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="card-title mb-0 fw-bold text-success" style="font-size: 0.95rem;">
                            <i class="align-middle me-1" data-feather="check-circle"></i> XỬ LÝ YÊU CẦU
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($khongDuMl): ?>
                            <div class="alert alert-danger small mb-3 border-0" style="background: #fef2f2; color: #991b1b;">
                                <i class="align-middle me-1" data-feather="alert-octagon"></i>
                                <strong>Cảnh báo tồn kho:</strong> Chai gốc mới chỉ còn <strong><?= ml($mlHienTai) ?> ml</strong>, không đủ để đổi quy cách này (cần <strong><?= ml($mlCanDoi) ?> ml</strong>)! Vui lòng kiểm kê hoặc bổ sung chai gốc mới trước khi duyệt.
                            </div>
                        <?php endif; ?>
                        <p class="text-muted small mb-3">Thao tác duyệt sẽ hoàn trả/trừ ml kho và cập nhật đơn hàng ngay lập tức:</p>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn <?= $khongDuMl ? 'btn-secondary disabled' : 'btn-success' ?> fw-semibold py-2" 
                                    <?= $khongDuMl ? 'disabled' : 'onclick="moModalDuyet(' . (int)$yeucau["id"] . ', \'' . h($yeucau["loaiyeucau"]) . '\')"' ?>>
                                <i class="align-middle me-1" data-feather="check"></i> Duyệt Yêu Cầu Này
                            </button>
                            <button type="button" class="btn btn-outline-danger fw-semibold py-2" onclick="moModalTuChoi(<?= (int)$yeucau["id"] ?>)">
                                <i class="align-middle me-1" data-feather="x"></i> Từ Chối Yêu Cầu
                            </button>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="card shadow-sm border-0 bg-light">
                    <div class="card-body p-3 text-center">
                        <i data-feather="info" class="text-muted mb-1" style="width:20px;height:20px;"></i>
                        <div class="small text-muted">Yêu cầu này đã được xử lý vào lúc <strong><?= date("d/m/Y H:i", strtotime($yeucau["ngayxuly"])) ?></strong>.</div>
                    </div>
                </div>
            <?php endif; ?>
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
