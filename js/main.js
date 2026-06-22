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
})();
