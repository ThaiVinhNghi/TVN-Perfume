document.addEventListener("DOMContentLoaded", function () {
    const tabButtons = document.querySelectorAll("[data-luxury-tab]");
    const tabPanes = document.querySelectorAll("[data-luxury-pane]");

    tabButtons.forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            const targetId = this.getAttribute("data-luxury-tab");

            tabButtons.forEach(function (b) {
                b.classList.remove("active");
            });
            this.classList.add("active");

            tabPanes.forEach(function (pane) {
                if (pane.id === targetId) {
                    pane.classList.remove("d-none");
                    pane.style.opacity = "0";
                    setTimeout(function () {
                        pane.style.transition = "opacity 0.3s ease";
                        pane.style.opacity = "1";
                    }, 10);
                } else {
                    pane.classList.add("d-none");
                }
            });
        });
    });

    const newsletterForm = document.getElementById("luxury-newsletter-form");
    if (newsletterForm) {
        newsletterForm.addEventListener("submit", function (e) {
            e.preventDefault();
            const input = newsletterForm.querySelector("input[type='email']");
            const feedback = document.getElementById("luxury-newsletter-feedback");
            if (input && input.value.trim() !== "") {
                if (feedback) {
                    feedback.classList.remove("d-none");
                    feedback.textContent = "Cảm ơn bạn đã đăng ký! Mã ưu đãi 10% cho đơn hàng đầu tiên đã được chuẩn bị.";
                }
                input.value = "";
            }
        });
    }

    const smoothLinks = document.querySelectorAll('a[href^="#"]');
    smoothLinks.forEach(function (link) {
        link.addEventListener("click", function (e) {
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            }
        });
    });

    const topbarEl = document.getElementById("topbarCarousel");
    if (topbarEl && typeof bootstrap !== "undefined" && bootstrap.Carousel) {
        const topbarCarousel = bootstrap.Carousel.getOrCreateInstance(topbarEl, {
            interval: 2800,
            ride: "carousel",
            pause: false,
            wrap: true,
            touch: true
        });
        topbarCarousel.cycle();
    }

    const liveSearchInputs = document.querySelectorAll(".live-search-input");
    liveSearchInputs.forEach(function (input) {
        const wrapper = input.closest(".luxury-search-wrapper");
        if (!wrapper) return;
        const dropdown = wrapper.querySelector(".luxury-search-dropdown");
        if (!dropdown) return;

        let debounceTimer = null;

        input.addEventListener("input", function () {
            clearTimeout(debounceTimer);
            const query = this.value.trim();
            if (query.length < 1) {
                dropdown.innerHTML = "";
                dropdown.style.display = "none";
                return;
            }

            debounceTimer = setTimeout(function () {
                fetch("index.php?action=livesearch&q=" + encodeURIComponent(query))
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (!Array.isArray(data) || data.length === 0) {
                            dropdown.innerHTML = '<div class="p-3 text-center text-muted small">Không tìm thấy sản phẩm phù hợp</div>';
                            dropdown.style.display = "block";
                            return;
                        }

                        let html = "";
                        data.forEach(function (item) {
                            const imgHtml = item.hinhanh
                                ? '<img src="' + item.hinhanh + '" class="luxury-search-thumb" alt="' + item.tenchai + '">'
                                : '<div class="luxury-search-thumb-empty"><i class="bi bi-droplet"></i></div>';
                            
                            html += '<a href="index.php?action=detail&id=' + item.id + '" class="luxury-search-item">' +
                                        imgHtml +
                                        '<div class="luxury-search-info">' +
                                            '<div class="luxury-search-brand">' + (item.tenthuonghieu || "") + '</div>' +
                                            '<div class="luxury-search-name">' + item.tenchai + '</div>' +
                                            '<div class="text-muted" style="font-size:0.7rem;">Chai ' + item.dungtichchai + 'ml · Chiết 2-20ml</div>' +
                                        '</div>' +
                                        '<div class="luxury-search-price">' + item.giavon_format + '</div>' +
                                    '</a>';
                        });

                        html += '<a href="index.php?action=group&tukhoa=' + encodeURIComponent(query) + '" class="luxury-search-footer">' +
                                    'Xem tất cả kết quả cho "' + query + '" <i class="bi bi-arrow-right ms-1"></i>' +
                                '</a>';

                        dropdown.innerHTML = html;
                        dropdown.style.display = "block";
                    })
                    .catch(function () {
                        dropdown.style.display = "none";
                    });
            }, 200);
        });

        input.addEventListener("focus", function () {
            if (this.value.trim().length >= 1 && dropdown.children.length > 0) {
                dropdown.style.display = "block";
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

    document.addEventListener("keydown", function (e) {
        if (e.ctrlKey && e.shiftKey && (e.key === "a" || e.key === "A" || e.code === "KeyA")) {
            e.preventDefault();
            window.location.href = "../admin/ktnguoidung/index.php";
        }
    });
});

