        </main>
        
        <footer class="luxury-footer">
            <div class="container px-4 px-lg-5">
                <div class="row g-4 mb-4">
                    <div class="col-lg-4 col-md-6">
                        <h5 class="luxury-brand-logo mb-3">TVN<span>PERFUME</span></h5>
                        <p class="small text-light-50 mb-3" style="line-height:1.7">
                            Thương hiệu nước hoa niche và mẫu chiết cao cấp lấy cảm hứng từ kinh đô hương sắc Milan. Chúng tôi đồng hành cùng bạn trên hành trình khám phá những kiệt tác hương thơm nghệ thuật độc bản.
                        </p>
                        <div class="small text-light-50">
                            <p class="mb-1"><i class="bi bi-geo-alt me-2 text-warning"></i> Milan Flagship Inspiration · Hà Nội & TP. Hồ Chí Minh</p>
                            <p class="mb-1"><i class="bi bi-telephone me-2 text-warning"></i> Hotline: 1900 TVN (09:00 - 21:30)</p>
                            <p class="mb-0"><i class="bi bi-envelope me-2 text-warning"></i> Email: contact@tvnperfume.vn</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-6">
                        <h6 class="text-uppercase tracking-wider">Thương hiệu</h6>
                        <?php foreach (array_slice($thuonghieu, 0, 6) as $hang): ?>
                            <a href="index.php?action=group&loai=thuonghieu&id=<?php echo (int)$hang["id"]; ?>">
                                <?php echo htmlspecialchars($hang["tenthuonghieu"], ENT_QUOTES, "UTF-8"); ?>
                            </a>
                        <?php endforeach; ?>
                        <a href="index.php?action=group" class="text-warning small mt-2">Xem tất cả <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="col-lg-3 col-md-3 col-6">
                        <h6 class="text-uppercase tracking-wider">Nhóm hương</h6>
                        <?php foreach (array_slice($nhomhuong, 0, 6) as $nhom): ?>
                            <a href="index.php?action=group&loai=nhomhuong&id=<?php echo (int)$nhom["id"]; ?>">
                                <?php echo htmlspecialchars($nhom["tennhomhuong"], ENT_QUOTES, "UTF-8"); ?>
                            </a>
                        <?php endforeach; ?>
                        <a href="index.php?action=group" class="text-warning small mt-2">Khám phá nốt hương <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="col-lg-3 col-md-12">
                        <h6 class="text-uppercase tracking-wider">Dịch vụ & Cam kết</h6>
                        <a href="index.php?action=tracuudon"><i class="bi bi-box-seam me-1"></i> Tra cứu vận đơn nhanh</a>
                        <a href="#the-decant-lab"><i class="bi bi-droplet me-1"></i> Quy trình chiết vô trùng</a>
                        <a href="#"><i class="bi bi-shield-check me-1"></i> Cam kết 100% chính hãng</a>
                        <a href="#"><i class="bi bi-arrow-repeat me-1"></i> Chính sách đổi trả & bảo hiểm chai</a>
                        <div class="mt-3 pt-3 border-top border-secondary">
                            <span class="small text-uppercase d-block mb-2 text-light-50" style="font-size:0.7rem;letter-spacing:0.1em">Phương thức thanh toán</span>
                            <div class="d-flex gap-2 fs-5 text-secondary">
                                <i class="bi bi-credit-card"></i>
                                <i class="bi bi-cash-coin"></i>
                                <i class="bi bi-wallet2"></i>
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-light-50">
                    <p class="m-0 mb-2 mb-md-0">© <?php echo date("Y"); ?> TVN Perfume. Niche Perfumery & Decants. All rights reserved.</p>
                    <div>
                        <a href="#top" class="d-inline text-light-50 text-decoration-none">Về đầu trang <i class="bi bi-arrow-up"></i></a>
                    </div>
                </div>
            </div>
        </footer>
        <script src="js/main.js?v=<?php echo time(); ?>"></script>
        <script>
        (function () {
            function ganTimKiemLive() {
                var inputs = document.querySelectorAll(".live-search-input");
                inputs.forEach(function (input) {
                    if (input.dataset.boundLiveSearch === "1") return;
                    input.dataset.boundLiveSearch = "1";

                    var wrapper = input.closest(".luxury-search-wrapper");
                    if (!wrapper) {
                        wrapper = input.parentElement;
                        wrapper.classList.add("luxury-search-wrapper");
                    }
                    var dropdown = wrapper.querySelector(".luxury-search-dropdown");
                    if (!dropdown) {
                        dropdown = document.createElement("div");
                        dropdown.className = "luxury-search-dropdown shadow";
                        dropdown.style.display = "none";
                        wrapper.appendChild(dropdown);
                    }

                    var timer = null;

                    function timKiem() {
                        var query = input.value.trim();
                        if (query.length < 1) {
                            dropdown.innerHTML = "";
                            dropdown.style.display = "none";
                            return;
                        }

                        clearTimeout(timer);
                        timer = setTimeout(function () {
                            var endpoint = (window.location.pathname.indexOf("/public/") !== -1 || window.location.pathname.endsWith("/public"))
                                ? "index.php?action=livesearch&q=" + encodeURIComponent(query)
                                : "public/index.php?action=livesearch&q=" + encodeURIComponent(query);

                            fetch(endpoint)
                                .then(function (r) { return r.json(); })
                                .then(function (data) {
                                    if (!Array.isArray(data) || data.length === 0) {
                                        dropdown.innerHTML = '<div class="p-3 text-center text-muted small">Không tìm thấy sản phẩm phù hợp</div>';
                                        dropdown.style.display = "block";
                                        return;
                                    }

                                    var html = "";
                                    data.forEach(function (item) {
                                        var imgTag = item.hinhanh
                                            ? '<img src="' + item.hinhanh + '" class="luxury-search-thumb" alt="' + item.tenchai + '" style="width:46px;height:46px;object-fit:contain;background:#fff;border:1px solid #eee;border-radius:3px;padding:2px;flex-shrink:0;">'
                                            : '<div class="luxury-search-thumb-empty" style="width:46px;height:46px;background:#f8f9fa;border:1px solid #eee;border-radius:3px;display:flex;align-items:center;justify-content:center;color:#999;flex-shrink:0;"><i class="bi bi-droplet"></i></div>';

                                        html += '<a href="index.php?action=detail&id=' + item.id + '" class="luxury-search-item" style="display:flex;align-items:center;gap:12px;padding:10px 14px;text-decoration:none;color:#111;border-bottom:1px solid #f2ede7;">' +
                                                    imgTag +
                                                    '<div class="luxury-search-info" style="flex-grow:1;min-width:0;">' +
                                                        '<div class="luxury-search-brand" style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.12em;color:#777;font-weight:600;">' + (item.tenthuonghieu || "") + '</div>' +
                                                        '<div class="luxury-search-name" style="font-size:0.88rem;font-weight:600;color:#111;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + item.tenchai + '</div>' +
                                                        '<div class="text-muted" style="font-size:0.7rem;">Chai ' + item.dungtichchai + 'ml · Chiết 2-20ml</div>' +
                                                    '</div>' +
                                                    '<div class="luxury-search-price" style="font-size:0.85rem;font-weight:600;color:#8c6d3f;font-family:var(--font-sans);font-variant-numeric:tabular-nums;flex-shrink:0;">' + item.giavon_format + '</div>' +
                                                '</a>';
                                    });

                                    html += '<a href="index.php?action=group&tukhoa=' + encodeURIComponent(query) + '" class="luxury-search-footer" style="display:block;text-align:center;padding:10px 14px;background:#faf8f5;font-size:0.78rem;font-weight:600;color:#8c6d3f;text-decoration:none;border-top:1px solid #e0d8cf;">' +
                                                'Xem tất cả kết quả cho "' + query + '" <i class="bi bi-arrow-right ms-1"></i>' +
                                            '</a>';

                                    dropdown.innerHTML = html;
                                    dropdown.style.display = "block";
                                })
                                .catch(function () {
                                    dropdown.style.display = "none";
                                });
                        }, 150);
                    }

                    input.addEventListener("input", timKiem);
                    input.addEventListener("focus", function () {
                        if (input.value.trim().length >= 1) {
                            timKiem();
                        }
                    });

                    document.addEventListener("click", function (e) {
                        if (!wrapper.contains(e.target)) {
                            dropdown.style.display = "none";
                        }
                    });

                    input.addEventListener("keydown", function (e) {
                        if (e.key === "Escape") {
                            dropdown.style.display = "none";
                        }
                    });
                });
            }

            if (document.readyState === "loading") {
                document.addEventListener("DOMContentLoaded", ganTimKiemLive);
            } else {
                ganTimKiemLive();
            }
        })();
        </script>
        <?php @include(__DIR__ . "/survey_modal.php"); ?>
    </body>
</html>
