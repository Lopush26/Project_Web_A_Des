/**
 * Fade-in on Scroll (Intersection Observer API)
 * - Hormati prefers-reduced-motion
 * - Fail-safe: elemen tidak akan pernah tersangkut pada opacity: 0
 */
(function () {
    'use strict';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targets = Array.from(document.querySelectorAll('.stat-card, .card, .action-bar, .auth-card'));

    if (targets.length === 0) return;

    if (reducedMotion || !('IntersectionObserver' in window)) {
        targets.forEach(el => el.classList.add('is-visible'));
        return;
    }

    // Aktifkan state animasi hanya setelah JS siap
    document.documentElement.classList.add('js-reveal');

    targets.forEach((el, idx) => {
        el.classList.add('reveal-item');
        // Stagger ringan untuk kartu yang tampil bersamaan, dibatasi agar tetap cepat
        const delayMs = Math.min((idx % 4) * 55, 165);
        el.style.transitionDelay = `${delayMs}ms`;
    });

    function revealElement(el) {
        el.classList.add('is-visible');
    }

    // Tampilkan langsung elemen yang sudah berada di dalam atau di atas viewport saat load
    const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
    targets.forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < viewportHeight * 0.96) {
            revealElement(el);
        }
    });

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting || entry.boundingClientRect.top < 0) {
                revealElement(entry.target);
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.05,
        rootMargin: '0px 0px -16px 0px'
    });

    targets.forEach(el => {
        if (!el.classList.contains('is-visible')) {
            observer.observe(el);
        }
    });

    // Fail-safe jika pengguna melakukan scroll sangat cepat atau terjadi perubahan tinggi dinamis
    let scrollCheckTimer = null;
    window.addEventListener('scroll', function () {
        if (scrollCheckTimer) return;
        scrollCheckTimer = setTimeout(() => {
            scrollCheckTimer = null;
            const vh = window.innerHeight || document.documentElement.clientHeight;
            targets.forEach(el => {
                if (!el.classList.contains('is-visible')) {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < vh) {
                        revealElement(el);
                        observer.unobserve(el);
                    }
                }
            });
        }, 120);
    }, { passive: true });

    // Fail-safe akhir: pastikan seluruh elemen terlihat paling lambat 1.5 detik setelah load
    setTimeout(() => {
        targets.forEach(el => {
            if (!el.classList.contains('is-visible')) {
                revealElement(el);
                observer.unobserve(el);
            }
        });
    }, 1500);
})();
