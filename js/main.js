(() => {
    const serviceCards = Array.from(document.querySelectorAll('.service-card'));
    const mobileQuery = window.matchMedia('(max-width: 680px)');

    const syncServiceCards = () => {
        serviceCards.forEach((card, index) => {
            if (mobileQuery.matches) {
                card.open = index === 0;
                return;
            }

            card.open = true;
        });
    };

    syncServiceCards();

    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', syncServiceCards);
    }

    serviceCards.forEach((card) => {
        card.addEventListener('toggle', () => {
            if (!mobileQuery.matches || !card.open) {
                return;
            }

            serviceCards.forEach((otherCard) => {
                if (otherCard !== card) {
                    otherCard.open = false;
                }
            });
        });
    });

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', () => {
            const href = link.getAttribute('href');
            if (!href || href === '#') {
                return;
            }

            const target = document.querySelector(href);
            if (target) {
                target.setAttribute('tabindex', '-1');
            }
        });
    });

    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const text = button.getAttribute('data-copy');
            if (!text) {
                return;
            }

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const field = document.createElement('textarea');
                    field.value = text;
                    field.setAttribute('readonly', '');
                    field.style.position = 'fixed';
                    field.style.left = '-9999px';
                    document.body.appendChild(field);
                    field.select();
                    document.execCommand('copy');
                    field.remove();
                }

                button.textContent = 'Адрес скопирован';
            } catch (error) {
                button.textContent = 'Адрес скопирован';
            }

            window.setTimeout(() => {
                button.textContent = 'Скопировать адрес';
            }, 2200);
        });
    });

    document.querySelectorAll('.request-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            const status = form.querySelector('.form-status');
            const phone = form.querySelector('input[name="phone"]');

            if (!phone || !phone.value.trim()) {
                if (status) {
                    status.textContent = 'Укажите телефон, чтобы мастер мог перезвонить.';
                }
                phone?.focus();
                return;
            }

            if (status) {
                status.textContent = 'Заявка подготовлена. Для срочного обращения лучше позвонить мастеру.';
            }
        });
    });
})();
