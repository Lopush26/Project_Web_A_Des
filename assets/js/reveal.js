/**
 * Fade-in on Scroll — Intersection Observer API
 * ---------------------------------------------------------------------
 * Prinsip keselamatan:
 * 1. Tanpa JavaScript / tanpa IntersectionObserver  -> konten tetap terlihat.
 * 2. prefers-reduced-motion: reduce                   -> tanpa animasi.
 * 3. Scroll cepat / anchor / restore bfcache          -> fail-safe berlapis.
 * 4. Jika skrip gagal di tengah jalan                 -> kelas .js-reveal dilepas.
 * Tidak ada elemen yang boleh tertahan pada opacity: 0.
 */
(function () {
    'use strict';

    var SELECTOR = [
        '[data-reveal]',
        '.stat-card',
        '.card',
        '.action-bar',
        '.page-intro',
        '.auth-card'
    ].join(',');

    function revealAll(targets) {
        targets.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    function init() {
        var targets = Array.prototype.slice.call(document.querySelectorAll(SELECTOR));
        if (!targets.length) {
            return;
        }

        var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var supportsObserver = 'IntersectionObserver' in window;

        // Jalur aman: tidak ada animasi sama sekali.
        if (reducedMotion || !supportsObserver) {
            revealAll(targets);
            return;
        }

        var observer = null;

        try {
            // Kelas baru dipasang setelah observer siap, agar kegagalan apa pun
            // tidak membuat konten tersembunyi permanen.
            document.documentElement.classList.add('js-reveal');

            targets.forEach(function (el, index) {
                el.classList.add('reveal-item');
                var delay = Math.min((index % 6) * 45, 180);
                el.style.setProperty('--reveal-delay', delay + 'ms');
            });

            observer = new IntersectionObserver(function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting || entry.boundingClientRect.top < 0) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                rootMargin: '0px 0px -8% 0px',
                threshold: 0.01
            });

            var viewportHeight = window.innerHeight || document.documentElement.clientHeight;

            targets.forEach(function (el) {
                var rect = el.getBoundingClientRect();
                // Elemen yang sudah berada di viewport (termasuk saat membuka anchor)
                // langsung tampil tanpa menunggu scroll.
                if (rect.top < viewportHeight * 0.98 && rect.bottom > 0) {
                    el.classList.add('is-visible');
                } else {
                    observer.observe(el);
                }
            });

            // Fail-safe 1: cek posisi saat scroll (throttled) untuk scroll sangat cepat.
            var scrollTimer = null;
            function checkVisible() {
                if (scrollTimer) {
                    return;
                }
                scrollTimer = window.setTimeout(function () {
                    scrollTimer = null;
                    var vh = window.innerHeight || document.documentElement.clientHeight;
                    targets.forEach(function (el) {
                        if (el.classList.contains('is-visible')) {
                            return;
                        }
                        var rect = el.getBoundingClientRect();
                        if (rect.top < vh && rect.bottom > 0) {
                            el.classList.add('is-visible');
                            observer.unobserve(el);
                        }
                    });
                }, 100);
            }

            // Fail-safe 2: semua kondisi yang mengubah viewport / riwayat halaman.
            window.addEventListener('scroll', checkVisible, { passive: true });
            window.addEventListener('resize', checkVisible, { passive: true });
            window.addEventListener('pageshow', checkVisible);
            window.addEventListener('hashchange', checkVisible);
            document.addEventListener('visibilitychange', function () {
                if (!document.hidden) {
                    checkVisible();
                }
            });

            // Fail-safe 3: jaring terakhir. Apa pun yang terjadi, konten wajib terlihat.
            window.setTimeout(function () {
                revealAll(targets);
            }, 1800);
        } catch (error) {
            if (observer) {
                observer.disconnect();
            }
            document.documentElement.classList.remove('js-reveal');
            revealAll(targets);
            if (window.console && typeof window.console.warn === 'function') {
                window.console.warn('Reveal animation dinonaktifkan:', error);
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();
