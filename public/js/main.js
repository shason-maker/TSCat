// main.js - RPGViệt: Khởi tạo UI & Xác thực dữ liệu người dùng bằng JavaScript

document.addEventListener('DOMContentLoaded', function () {
    try {
        // Tooltip Bootstrap
        const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltipEls.forEach(el => new bootstrap.Tooltip(el));
    } catch (err) {
        console.warn('Tooltip init skipped:', err);
    }

    /**
     * Hàm trợ giúp hiển thị trạng thái hợp lệ / lỗi cho input Bootstrap
     */
    function setFieldValidity(input, isValid, customMsg) {
        if (!input) return true;
        if (isValid) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            const feedback = input.parentElement?.querySelector('.invalid-feedback');
            if (feedback && customMsg) {
                feedback.textContent = customMsg;
            }
        }
        return isValid;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const usernameRegex = /^[a-zA-Z0-9_]{3,30}$/;
    const slugRegex = /^[a-z0-9-]+$/;

    // 1. Xác thực Form Đăng nhập
    const formLogin = document.getElementById('formLogin');
    if (formLogin) {
        formLogin.addEventListener('submit', function (e) {
            const identity = document.getElementById('loginIdentity');
            const password = document.getElementById('loginPassword');
            let valid = true;

            if (!setFieldValidity(identity, identity.value.trim().length >= 3)) valid = false;
            if (!setFieldValidity(password, password.value.length >= 6)) valid = false;

            if (!valid) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    }

    // 2. Xác thực Form Đăng ký
    const formRegister = document.getElementById('formRegister');
    if (formRegister) {
        formRegister.addEventListener('submit', function (e) {
            const username = document.getElementById('regUsername');
            const fullName = document.getElementById('regFullName');
            const email = document.getElementById('regEmail');
            const password = document.getElementById('regPassword');
            const confirm = document.getElementById('regConfirm');
            let valid = true;

            if (!setFieldValidity(username, usernameRegex.test(username.value.trim()))) valid = false;
            if (!setFieldValidity(fullName, fullName.value.trim().length >= 2)) valid = false;
            if (!setFieldValidity(email, emailRegex.test(email.value.trim()))) valid = false;
            if (!setFieldValidity(password, password.value.length >= 6)) valid = false;
            if (!setFieldValidity(confirm, confirm.value !== '' && confirm.value === password.value)) valid = false;

            if (!valid) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    }

    // 3. Xác thực Form Thanh toán Giỏ hàng
    const formCheckout = document.getElementById('formCheckout');
    if (formCheckout) {
        formCheckout.addEventListener('submit', function (e) {
            const name = document.getElementById('chkName');
            const email = document.getElementById('chkEmail');
            let valid = true;

            if (!setFieldValidity(name, name.value.trim().length >= 2)) valid = false;
            if (!setFieldValidity(email, emailRegex.test(email.value.trim()))) valid = false;

            if (!valid) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    }

    // 4. Xác thực Cập nhật số lượng Giỏ hàng
    const formCartUpdate = document.getElementById('formCartUpdate');
    if (formCartUpdate) {
        formCartUpdate.addEventListener('submit', function (e) {
            const qtyInputs = formCartUpdate.querySelectorAll('.js-cart-qty');
            let valid = true;
            qtyInputs.forEach(inp => {
                const val = Number(inp.value);
                if (!Number.isInteger(val) || val < 1 || val > 99) {
                    inp.classList.add('is-invalid');
                    valid = false;
                } else {
                    inp.classList.remove('is-invalid');
                }
            });
            if (!valid) {
                e.preventDefault();
                alert('Số lượng mỗi sản phẩm phải là số nguyên từ 1 đến 99.');
            }
        });
    }

    // 5. Xác thực Form Đánh giá bản dịch
    const formReview = document.getElementById('formReview');
    if (formReview) {
        formReview.addEventListener('submit', function (e) {
            const comment = document.getElementById('revComment');
            const len = comment.value.trim().length;
            const valid = setFieldValidity(comment, len >= 10 && len <= 500);
            if (!valid) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    }

    // 6. Xác thực Form Tìm kiếm (chặn chuỗi chỉ toàn khoảng trắng khi không chọn engine)
    document.querySelectorAll('.js-search-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            const qInput = form.querySelector('input[name="q"]');
            const engineSelect = form.querySelector('select[name="engine"]');
            if (qInput && !engineSelect && qInput.value.trim() === '') {
                e.preventDefault();
                qInput.classList.add('is-invalid');
                qInput.focus();
            } else if (qInput) {
                qInput.classList.remove('is-invalid');
            }
        });
    });

    function validateFileInput(input, allowedExts, maxMB) {
        if (!input || !input.files || input.files.length === 0) return true;
        const file = input.files[0];
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const maxBytes = maxMB * 1024 * 1024;
        const ok = allowedExts.includes(ext) && file.size <= maxBytes;
        return setFieldValidity(input, ok);
    }

    // 7. Xác thực Form Admin: Thêm/Sửa Game (bao gồm file ảnh bìa)
    const formAdminGame = document.getElementById('formAdminGame');
    if (formAdminGame) {
        formAdminGame.addEventListener('submit', function (e) {
            const title = document.getElementById('gameTitle');
            const engine = document.getElementById('gameEngine');
            const slug = document.getElementById('gameSlug');
            const coverFile = document.getElementById('gameCoverFile');
            let valid = true;

            if (!setFieldValidity(title, title.value.trim().length >= 2)) valid = false;
            if (!setFieldValidity(engine, engine.value !== '')) valid = false;
            if (slug && slug.value.trim() !== '') {
                if (!setFieldValidity(slug, slugRegex.test(slug.value.trim()))) valid = false;
            }
            if (!validateFileInput(coverFile, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], 2)) valid = false;

            if (!valid) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    }

    // 8. Xác thực Form Admin: Thêm/Sửa Bản dịch (bao gồm file patch)
    const formAdminTranslation = document.getElementById('formAdminTranslation');
    if (formAdminTranslation) {
        formAdminTranslation.addEventListener('submit', function (e) {
            const title = document.getElementById('transTitle');
            const game = document.getElementById('transGame');
            const slug = document.getElementById('transSlug');
            const price = document.getElementById('transPrice');
            const progress = document.getElementById('transProgress');
            const demo = document.getElementById('transDemo');
            const patchFile = document.getElementById('transPatchFile');
            let valid = true;

            if (!setFieldValidity(title, title.value.trim().length >= 5)) valid = false;
            if (!setFieldValidity(game, game.value !== '')) valid = false;
            if (slug && slug.value.trim() !== '') {
                if (!setFieldValidity(slug, slugRegex.test(slug.value.trim()))) valid = false;
            }
            if (!setFieldValidity(price, price.value !== '' && Number(price.value) >= 0)) valid = false;
            const pVal = Number(progress.value);
            if (!setFieldValidity(progress, progress.value !== '' && pVal >= 0 && pVal <= 100)) valid = false;

            if (!validateFileInput(patchFile, ['zip', 'rar', '7z', 'txt', 'apk'], 50)) valid = false;

            if (demo && demo.value.trim() !== '') {
                let isUrlValid = false;
                try {
                    const u = new URL(demo.value.trim());
                    isUrlValid = (u.protocol === 'http:' || u.protocol === 'https:');
                } catch (_) {
                    isUrlValid = false;
                }
                if (!setFieldValidity(demo, isUrlValid)) valid = false;
            }

            if (!valid) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    }

    // 9. Xác thực Form QL Khách hàng / QL Người dùng (nhánh feat/auth-controller)
    document.querySelectorAll('.js-user-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            const username = form.querySelector('input[name="username"]');
            const email = form.querySelector('input[name="email"]');
            const balance = form.querySelector('input[name="balance"]');
            const password = form.querySelector('input[name="password"]');
            let valid = true;

            if (!setFieldValidity(username, usernameRegex.test(username.value.trim()))) valid = false;
            if (!setFieldValidity(email, emailRegex.test(email.value.trim()))) valid = false;
            if (balance && !setFieldValidity(balance, balance.value !== '' && Number(balance.value) >= 0)) valid = false;
            if (password) {
                const required = password.hasAttribute('required');
                const ok = required ? password.value.length >= 6 : (password.value === '' || password.value.length >= 6);
                if (!setFieldValidity(password, ok)) valid = false;
            }

            if (!valid) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });

    // 10. CG Image Slider & Phóng to ảnh giới thiệu game trong Modal
    const cgSlider = document.getElementById('cgSlider');
    const cgMainImg = document.getElementById('cgMainImg');
    const cgCounter = document.getElementById('cgCounter');
    const cgThumbs = cgSlider ? Array.from(cgSlider.querySelectorAll('.cg-thumb-item')) : [];
    let cgIndex = 0;

    function showCgSlide(newIdx) {
        if (!cgMainImg || cgThumbs.length === 0) return;
        cgIndex = (newIdx + cgThumbs.length) % cgThumbs.length;
        const activeThumb = cgThumbs[cgIndex];
        const src = activeThumb.getAttribute('data-src') || '';
        const caption = activeThumb.getAttribute('data-caption') || 'Ảnh giới thiệu';

        cgMainImg.src = src;
        cgMainImg.alt = caption;
        if (cgCounter) {
            cgCounter.textContent = (cgIndex + 1) + ' / ' + cgThumbs.length;
        }
        cgThumbs.forEach((btn, idx) => btn.classList.toggle('active', idx === cgIndex));
        activeThumb.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });

        const modalImg = document.getElementById('screenshotModalImg');
        const modalCaption = document.getElementById('screenshotModalCaption');
        if (modalImg) modalImg.src = src;
        if (modalCaption) modalCaption.textContent = caption;
    }

    if (cgSlider && cgThumbs.length > 0) {
        cgThumbs.forEach((btn, idx) => {
            btn.addEventListener('click', () => showCgSlide(idx));
        });
        cgSlider.querySelectorAll('.js-cg-prev').forEach(btn => {
            btn.addEventListener('click', () => showCgSlide(cgIndex - 1));
        });
        cgSlider.querySelectorAll('.js-cg-next').forEach(btn => {
            btn.addEventListener('click', () => showCgSlide(cgIndex + 1));
        });
        cgSlider.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') showCgSlide(cgIndex - 1);
            if (e.key === 'ArrowRight') showCgSlide(cgIndex + 1);
        });
    }

    const previewModal = document.getElementById('screenshotPreviewModal');
    if (previewModal && cgMainImg) {
        previewModal.addEventListener('show.bs.modal', function () {
            const modalImg = document.getElementById('screenshotModalImg');
            const modalCaption = document.getElementById('screenshotModalCaption');
            if (modalImg) modalImg.src = cgMainImg.src;
            if (modalCaption) modalCaption.textContent = cgMainImg.alt || 'Ảnh giới thiệu';
        });
    }

    // 11. Slideshow ảnh nền Hero Banner (đổi ảnh sau mỗi 4 giây)
    const heroSlides = document.querySelectorAll('.hero-banner .hero-slide');
    if (heroSlides.length > 1) {
        let currentSlide = 0;
        setInterval(function () {
            heroSlides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % heroSlides.length;
            heroSlides[currentSlide].classList.add('active');
        }, 4000);
    }
});
