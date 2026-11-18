<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><strong>Cấu Hình Thông Tin Hệ Thống</strong></h1>
            <span class="text-muted small">Quản lý nhận diện thương hiệu, thông tin showroom, cổng thanh toán và chính sách TVN Perfume</span>
        </div>
    </div>

    <?php if ($thongbao !== ""): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background:#ecfdf5;color:#065f46">
            <i class="align-middle me-2" data-feather="check-circle"></i>
            Đã cập nhật các thông số cấu hình website thành công.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <input type="hidden" name="action" value="luu">

        <div class="row g-4">
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                    <div class="list-group list-group-flush rounded-3" id="configTabs" role="tablist">
                        <button type="button" class="list-group-item list-group-item-action active py-3 d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#tab-chung" role="tab">
                            <i data-feather="globe" style="width:18px;height:18px;"></i> Thông tin chung
                        </button>
                        <button type="button" class="list-group-item list-group-item-action py-3 d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#tab-lienhe" role="tab">
                            <i data-feather="phone-call" style="width:18px;height:18px;"></i> Showroom &amp; Liên hệ
                        </button>
                        <button type="button" class="list-group-item list-group-item-action py-3 d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#tab-thanhtoan" role="tab">
                            <i data-feather="credit-card" style="width:18px;height:18px;"></i> Cước ship &amp; Thanh toán
                        </button>
                        <button type="button" class="list-group-item list-group-item-action py-3 d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#tab-mangxahoi" role="tab">
                            <i data-feather="share-2" style="width:18px;height:18px;"></i> Mạng xã hội
                        </button>
                        <button type="button" class="list-group-item list-group-item-action py-3 d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#tab-chinhsach" role="tab">
                            <i data-feather="shield" style="width:18px;height:18px;"></i> Cam kết &amp; Chính sách
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tab-chung" role="tabpanel">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="card-title mb-0 fw-bold"><i data-feather="globe" class="me-2" style="width:18px;height:18px;color:var(--luxury-gold-dark);"></i>Nhận diện thương hiệu</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tên thương hiệu / Shop</label>
                                    <input type="text" name="cauhinh[ten_shop]" class="form-control" value="<?= h($cauhinh['ten_shop'] ?? 'TVN Perfume') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Khẩu hiệu (Slogan)</label>
                                    <input type="text" name="cauhinh[slogan]" class="form-control" value="<?= h($cauhinh['slogan'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-lienhe" role="tabpanel">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="card-title mb-0 fw-bold"><i data-feather="phone-call" class="me-2" style="width:18px;height:18px;color:var(--luxury-gold-dark);"></i>Showroom &amp; Hotline phục vụ</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Hotline CSKH &amp; Zalo</label>
                                        <input type="text" name="cauhinh[hotline]" class="form-control" value="<?= h($cauhinh['hotline'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Email hỗ trợ giao dịch</label>
                                        <input type="email" name="cauhinh[email]" class="form-control" value="<?= h($cauhinh['email'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Địa chỉ Showroom Hà Nội</label>
                                        <input type="text" name="cauhinh[diachi_hanoi]" class="form-control" value="<?= h($cauhinh['diachi_hanoi'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Địa chỉ Showroom TP. Hồ Chí Minh</label>
                                        <input type="text" name="cauhinh[diachi_hcm]" class="form-control" value="<?= h($cauhinh['diachi_hcm'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Khung giờ mở cửa đón khách</label>
                                        <input type="text" name="cauhinh[gio_lamviec]" class="form-control" value="<?= h($cauhinh['gio_lamviec'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-thanhtoan" role="tabpanel">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="card-title mb-0 fw-bold"><i data-feather="truck" class="me-2" style="width:18px;height:18px;color:var(--luxury-gold-dark);"></i>Chính sách cước vận chuyển</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Mức miễn phí ship toàn quốc (VNĐ)</label>
                                        <input type="number" name="cauhinh[freeship_toithieu]" class="form-control" value="<?= h($cauhinh['freeship_toithieu'] ?? '500000') ?>">
                                        <div class="form-text">Đơn hàng đạt từ số tiền này sẽ được freeship.</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Phí vận chuyển đồng giá (VNĐ)</label>
                                        <input type="number" name="cauhinh[phiship_macdinh]" class="form-control" value="<?= h($cauhinh['phiship_macdinh'] ?? '30000') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="card-title mb-0 fw-bold"><i data-feather="credit-card" class="me-2" style="width:18px;height:18px;color:var(--luxury-gold-dark);"></i>Cổng thanh toán điện tử VNPay Sandbox</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Terminal ID (vnp_TmnCode)</label>
                                        <input type="text" name="cauhinh[vnp_tmncode]" class="form-control" value="<?= h($cauhinh['vnp_tmncode'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Secret Key (vnp_HashSecret)</label>
                                        <input type="text" name="cauhinh[vnp_hashsecret]" class="form-control" value="<?= h($cauhinh['vnp_hashsecret'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">URL thanh toán cổng VNPay Sandbox</label>
                                        <input type="text" name="cauhinh[vnp_url]" class="form-control" value="<?= h($cauhinh['vnp_url'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="card-title mb-0 fw-bold"><i data-feather="dollar-sign" class="me-2" style="width:18px;height:18px;color:var(--luxury-gold-dark);"></i>Tài khoản ngân hàng nhận thanh toán</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Tên ngân hàng</label>
                                        <input type="text" name="cauhinh[nganhang_ten]" class="form-control" value="<?= h($cauhinh['nganhang_ten'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Số tài khoản</label>
                                        <input type="text" name="cauhinh[nganhang_stk]" class="form-control" value="<?= h($cauhinh['nganhang_stk'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Chủ tài khoản thụ hưởng</label>
                                        <input type="text" name="cauhinh[nganhang_chutk]" class="form-control" value="<?= h($cauhinh['nganhang_chutk'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-mangxahoi" role="tabpanel">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="card-title mb-0 fw-bold"><i data-feather="share-2" class="me-2" style="width:18px;height:18px;color:var(--luxury-gold-dark);"></i>Kênh truyền thông &amp; Mạng xã hội</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Facebook URL</label>
                                        <input type="url" name="cauhinh[facebook_url]" class="form-control" value="<?= h($cauhinh['facebook_url'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Instagram URL</label>
                                        <input type="url" name="cauhinh[instagram_url]" class="form-control" value="<?= h($cauhinh['instagram_url'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">TikTok URL</label>
                                        <input type="url" name="cauhinh[tiktok_url]" class="form-control" value="<?= h($cauhinh['tiktok_url'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-chinhsach" role="tabpanel">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="card-title mb-0 fw-bold"><i data-feather="shield" class="me-2" style="width:18px;height:18px;color:var(--luxury-gold-dark);"></i>Tóm tắt chính sách &amp; Cam kết</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Chính sách đổi trả (RMA)</label>
                                    <textarea name="cauhinh[chinhsach_doitra]" class="form-control" rows="3"><?= h($cauhinh['chinhsach_doitra'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn text-white px-4 py-2" style="background: var(--luxury-black); border: 1px solid var(--luxury-gold-dark);">
                            <i class="align-middle me-1" data-feather="save"></i> Lưu toàn bộ cấu hình
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include("../inc/bottom.php"); ?>

