document.addEventListener('DOMContentLoaded', () => {
    // 1. Account dropdown toggle
    document.querySelectorAll('[data-dropdown-trigger]').forEach((trigger) => {
        const targetId = trigger.getAttribute('data-dropdown-trigger');
        const menu = document.getElementById(targetId);
        if (!menu) return;

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.classList.toggle('is-open');
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('.account-dropdown.is-open').forEach((el) => {
            el.classList.remove('is-open');
        });
    });

    // 2. Mobile drawer toggle
    document.querySelectorAll('[data-drawer-open]').forEach((btn) => {
        const drawerId = btn.getAttribute('data-drawer-open');
        const drawer = document.getElementById(drawerId);
        if (!drawer) return;

        btn.addEventListener('click', () => drawer.classList.add('is-open'));
    });

    document.querySelectorAll('[data-drawer-close]').forEach((btn) => {
        const drawerId = btn.getAttribute('data-drawer-close');
        const drawer = document.getElementById(drawerId);
        if (!drawer) return;

        btn.addEventListener('click', () => drawer.classList.remove('is-open'));
    });

    document.querySelectorAll('.mobile-drawer').forEach((drawer) => {
        drawer.addEventListener('click', (e) => {
            if (e.target === drawer) {
                drawer.classList.remove('is-open');
            }
        });
    });

    // 3. Modals
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        const modalId = btn.getAttribute('data-modal-open');
        const modal = document.getElementById(modalId);
        if (!modal) return;
        btn.addEventListener('click', () => modal.classList.add('is-open'));
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        const modalId = btn.getAttribute('data-modal-close');
        const modal = document.getElementById(modalId);
        if (!modal) return;
        btn.addEventListener('click', () => modal.classList.remove('is-open'));
    });

    document.querySelectorAll('.modal-backdrop').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('is-open');
            }
        });
    });

    // 4. Toast close buttons
    document.querySelectorAll('[data-toast-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const toast = btn.closest('.toast-card');
            if (toast) {
                toast.remove();
            }
        });
    });

    // 5. Image Carousel (Beranda & Detail Studio)
    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const slides = JSON.parse(carousel.getAttribute('data-slides') || '[]');
        if (!slides.length) return;

        const imgEl = carousel.querySelector('[data-carousel-img]');
        const dots = carousel.querySelectorAll('[data-carousel-dot]');
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');
        let current = 0;

        const render = (idx) => {
            current = (idx + slides.length) % slides.length;
            if (imgEl) {
                imgEl.src = slides[current];
            }
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i === current);
            });
        };

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => render(i));
        });
        if (prevBtn) {
            prevBtn.addEventListener('click', () => render(current - 1));
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', () => render(current + 1));
        }
    });

    // 6. Interactive Calendar Slot Picker
    const calendarSelectionBox = document.getElementById('calendar-selection-box');
    if (calendarSelectionBox) {
        const summaryStudioDate = document.getElementById('sel-studio-date');
        const summaryTimeRange = document.getElementById('sel-time-range');
        const summaryPrice = document.getElementById('sel-duration-price');
        const continueLink = document.getElementById('sel-continue-link');
        const activeDayInput = document.getElementById('calendar-active-date-label');

        const formatRupiah = (num) => 'Rp' + Number(num).toLocaleString('id-ID');

        document.querySelectorAll('[data-slot-pick]').forEach((slotBtn) => {
            slotBtn.addEventListener('click', () => {
                if (slotBtn.classList.contains('is-booked') || slotBtn.classList.contains('is-blocked')) {
                    return;
                }

                document.querySelectorAll('[data-slot-pick].is-selected').forEach((el) => {
                    el.classList.remove('is-selected');
                });
                slotBtn.classList.add('is-selected');

                const studioSlug = slotBtn.getAttribute('data-studio-slug');
                const studioName = slotBtn.getAttribute('data-studio-name');
                const pricePerHour = Number(slotBtn.getAttribute('data-price') || 80000);
                const startTime = slotBtn.getAttribute('data-time');
                const endHour = String(parseInt(startTime.split('.')[0], 10) + 2).padStart(2, '0') + '.00';
                const dateLabel = activeDayInput ? activeDayInput.value : '2 November 2026';

                if (summaryStudioDate) {
                    summaryStudioDate.textContent = `${studioName} · ${dateLabel}`;
                }
                if (summaryTimeRange) {
                    summaryTimeRange.textContent = `${startTime}–${endHour} WIB`;
                }
                if (summaryPrice) {
                    summaryPrice.textContent = `2 jam · ${formatRupiah(pricePerHour * 2)}`;
                }
                if (continueLink) {
                    const base = continueLink.getAttribute('data-base-url');
                    const params = new URLSearchParams({
                        studio: studioSlug,
                        date: dateLabel,
                        start_time: startTime,
                    });
                    continueLink.href = `${base}?${params.toString()}`;
                }
            });
        });
    }

    // 7. Buat Reservasi live summary calculator
    const bookingForm = document.getElementById('booking-create-form');
    if (bookingForm) {
        const studioSelect = bookingForm.querySelector('[name="studio_slug"]');
        const dateSelect = bookingForm.querySelector('[name="date"]');
        const startSelect = bookingForm.querySelector('[name="start_time"]');
        const durationSelect = bookingForm.querySelector('[name="duration"]');

        const endHint = document.getElementById('booking-end-hint');
        const availText = document.getElementById('booking-avail-text');
        const sumStudio = document.getElementById('sum-studio');
        const sumDate = document.getElementById('sum-date');
        const sumTime = document.getElementById('sum-time');
        const sumRate = document.getElementById('sum-rate');
        const sumDuration = document.getElementById('sum-duration');
        const sumSubtotal = document.getElementById('sum-subtotal');
        const sumTotal = document.getElementById('sum-total');
        const sumMethod = document.getElementById('sum-payment-method');
        const paymentSelect = bookingForm.querySelector('[name="payment_method"]');
        const qrisPanel = document.getElementById('payment-qris-panel');
        const bankPanel = document.getElementById('payment-bank-panel');

        const formatRupiah = (num) => 'Rp' + Number(num).toLocaleString('id-ID');

        const updateSummary = () => {
            if (!studioSelect || !dateSelect || !startSelect || !durationSelect) return;
            const opt = studioSelect.options[studioSelect.selectedIndex];
            const studioName = opt.getAttribute('data-name') || opt.textContent.trim();
            const rate = Number(opt.getAttribute('data-price') || 80000);
            const dateStr = dateSelect.value;
            const startStr = startSelect.value;
            const duration = Number(durationSelect.value || 2);
            const startHour = parseInt(startStr.split('.')[0], 10);
            const endStr = String(startHour + duration).padStart(2, '0') + '.00';
            const subtotal = rate * duration;

            if (endHint) endHint.textContent = `Sesi berakhir pukul ${endStr} WIB.`;
            if (availText) availText.textContent = `Studio dapat digunakan pada ${dateStr} pukul ${startStr}–${endStr} WIB.`;
            if (sumStudio) sumStudio.textContent = studioName;
            if (sumDate) sumDate.textContent = dateStr.replace(/^[A-Za-z]+,\s*/, '');
            if (sumTime) sumTime.textContent = `${startStr}–${endStr} WIB`;
            if (sumRate) sumRate.textContent = formatRupiah(rate);
            if (sumDuration) sumDuration.textContent = `${duration} jam`;
            if (sumSubtotal) sumSubtotal.textContent = formatRupiah(subtotal);
            if (sumTotal) sumTotal.textContent = formatRupiah(subtotal);
            if (sumMethod && paymentSelect) sumMethod.textContent = paymentSelect.value;
            if (qrisPanel && bankPanel && paymentSelect) {
                const isQris = paymentSelect.value.includes('QRIS');
                qrisPanel.style.borderColor = isQris ? '#0a2947' : '#d5d5d5';
                qrisPanel.style.borderWidth = isQris ? '2px' : '1px';
                bankPanel.style.borderColor = !isQris ? '#0a2947' : '#d5d5d5';
                bankPanel.style.borderWidth = !isQris ? '2px' : '1px';
            }
        };

        [studioSelect, dateSelect, startSelect, durationSelect, paymentSelect].forEach((el) => {
            if (el) el.addEventListener('change', updateSummary);
        });
        updateSummary();
    }

    // 8. File upload trigger & filename preview
    document.querySelectorAll('[data-file-trigger]').forEach((btn) => {
        const inputId = btn.getAttribute('data-file-trigger');
        const labelId = btn.getAttribute('data-file-label');
        const input = document.getElementById(inputId);
        const label = labelId ? document.getElementById(labelId) : null;
        if (!input) return;

        btn.addEventListener('click', () => input.click());
        input.addEventListener('change', () => {
            if (label && input.files.length > 0) {
                const names = Array.from(input.files).map((f) => f.name).join(', ');
                label.textContent = `File dipilih: ${names}`;
            }
        });
    });

    // 9. Admin studio edit quick fill / status filter
    const printBtn = document.querySelector('[data-print-proof]');
    if (printBtn) {
        printBtn.addEventListener('click', () => window.print());
    }
});
