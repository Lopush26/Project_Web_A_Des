/**
 * Interactive Constellation Cursor Effect (Modular, Ringan, Non-blocking)
 * - pointer-events: none di belakang konten utama (tidak pernah menghalangi klik/teks)
 * - Responsif terhadap kursor (jaring konstelasi magnetik + halo lembut + ripple klik)
 * - Menyesuaikan kontras otomatis di halaman login (gradasi biru) & halaman aplikasi (putih-biru)
 * - Nonaktif otomatis pada mobile (< 768px), touch device, tab tersembunyi, & prefers-reduced-motion
 */
(function () {
    'use strict';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const coarsePointer = window.matchMedia('(pointer: coarse)').matches;
    if (reducedMotion || coarsePointer || window.innerWidth < 768) {
        return;
    }

    let canvas = document.getElementById('constellation-canvas');
    if (!canvas) {
        canvas = document.createElement('canvas');
        canvas.id = 'constellation-canvas';
        canvas.setAttribute('aria-hidden', 'true');
        document.body.prepend(canvas);
    }

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const isAuthPage = document.body.classList.contains('auth-page');
    const MAX_PARTICLES = 42;
    const LINK_DISTANCE = 135;
    const CURSOR_RADIUS = 185;

    let width = 0;
    let height = 0;
    let dpr = Math.min(window.devicePixelRatio || 1, 2);
    let particles = [];
    let rafId = null;

    const mouse = { x: null, y: null, active: false };
    const smoothMouse = { x: null, y: null };

    function resize() {
        if (window.innerWidth < 768) {
            canvas.style.display = 'none';
            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
            return;
        }

        canvas.style.display = 'block';
        width = window.innerWidth;
        height = window.innerHeight;
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        if (particles.length === 0) {
            initParticles();
        }
    }

    function initParticles() {
        particles = [];
        for (let i = 0; i < MAX_PARTICLES; i++) {
            const baseVx = (Math.random() - 0.5) * 0.55;
            const baseVy = (Math.random() - 0.5) * 0.55;
            particles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: baseVx,
                vy: baseVy,
                baseVx: baseVx,
                baseVy: baseVy,
                r: Math.random() * 1.6 + 1.6,
                isAccent: i % 5 === 0 // ~20% partikel aksen Hot Pink terukur
            });
        }
    }

    function draw() {
        if (document.hidden || window.innerWidth < 768) {
            rafId = null;
            return;
        }

        ctx.clearRect(0, 0, width, height);

        // Interpolasi halus posisi kursor
        if (mouse.active && mouse.x !== null && mouse.y !== null) {
            if (smoothMouse.x === null) {
                smoothMouse.x = mouse.x;
                smoothMouse.y = mouse.y;
            } else {
                smoothMouse.x += (mouse.x - smoothMouse.x) * 0.22;
                smoothMouse.y += (mouse.y - smoothMouse.y) * 0.22;
            }
        }

        // Halo lembut di sekitar kursor agar terasa hidup dan terhubung
        if (mouse.active && smoothMouse.x !== null && smoothMouse.y !== null) {
            const grad = ctx.createRadialGradient(
                smoothMouse.x, smoothMouse.y, 0,
                smoothMouse.x, smoothMouse.y, CURSOR_RADIUS * 0.75
            );
            if (isAuthPage) {
                grad.addColorStop(0, 'rgba(255, 255, 255, 0.22)');
                grad.addColorStop(0.5, 'rgba(214, 54, 148, 0.08)');
                grad.addColorStop(1, 'rgba(255, 255, 255, 0)');
            } else {
                grad.addColorStop(0, 'rgba(2, 142, 197, 0.14)');
                grad.addColorStop(0.55, 'rgba(214, 54, 148, 0.06)');
                grad.addColorStop(1, 'rgba(2, 142, 197, 0)');
            }
            ctx.beginPath();
            ctx.arc(smoothMouse.x, smoothMouse.y, CURSOR_RADIUS * 0.75, 0, Math.PI * 2);
            ctx.fillStyle = grad;
            ctx.fill();
        }

        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];

            // Tarikan magnetik lembut menuju kursor
            let nearCursor = false;
            let cursorDist = Infinity;
            if (mouse.active && smoothMouse.x !== null && smoothMouse.y !== null) {
                const mdx = smoothMouse.x - p.x;
                const mdy = smoothMouse.y - p.y;
                cursorDist = Math.hypot(mdx, mdy);

                if (cursorDist < CURSOR_RADIUS && cursorDist > 18) {
                    nearCursor = true;
                    const pull = (1 - cursorDist / CURSOR_RADIUS) * 0.035;
                    p.vx += (mdx / cursorDist) * pull;
                    p.vy += (mdy / cursorDist) * pull;
                }
            }

            // Kembalikan kecepatan secara halus ke aliran dasar
            p.vx += (p.baseVx - p.vx) * 0.02;
            p.vy += (p.baseVy - p.vy) * 0.02;

            p.x += p.vx;
            p.y += p.vy;

            if (p.x < 0) { p.x = 0; p.vx *= -1; p.baseVx *= -1; }
            if (p.x > width) { p.x = width; p.vx *= -1; p.baseVx *= -1; }
            if (p.y < 0) { p.y = 0; p.vy *= -1; p.baseVy *= -1; }
            if (p.y > height) { p.y = height; p.vy *= -1; p.baseVy *= -1; }

            // Gambar titik node
            const radius = nearCursor ? p.r * 1.25 : p.r;
            ctx.beginPath();
            ctx.arc(p.x, p.y, radius, 0, Math.PI * 2);
            if (isAuthPage) {
                ctx.fillStyle = p.isAccent
                    ? 'rgba(253, 186, 224, 0.85)'
                    : 'rgba(255, 255, 255, 0.78)';
            } else {
                ctx.fillStyle = p.isAccent
                    ? 'rgba(214, 54, 148, 0.58)'
                    : 'rgba(2, 142, 197, 0.55)';
            }
            ctx.fill();

            // Garis antar partikel terdekat
            for (let j = i + 1; j < particles.length; j++) {
                const q = particles[j];
                const dx = p.x - q.x;
                const dy = p.y - q.y;
                const dist = Math.hypot(dx, dy);

                if (dist < LINK_DISTANCE) {
                    const strength = 1 - dist / LINK_DISTANCE;
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(q.x, q.y);
                    if (isAuthPage) {
                        ctx.strokeStyle = `rgba(255, 255, 255, ${(strength * 0.34).toFixed(3)})`;
                    } else {
                        ctx.strokeStyle = `rgba(2, 142, 197, ${(strength * 0.25).toFixed(3)})`;
                    }
                    ctx.lineWidth = 0.9;
                    ctx.stroke();
                }
            }

            // Garis interaksi langsung ke kursor
            if (mouse.active && smoothMouse.x !== null && smoothMouse.y !== null && cursorDist < CURSOR_RADIUS) {
                const strength = 1 - cursorDist / CURSOR_RADIUS;
                ctx.beginPath();
                ctx.moveTo(p.x, p.y);
                ctx.lineTo(smoothMouse.x, smoothMouse.y);
                if (isAuthPage) {
                    ctx.strokeStyle = p.isAccent
                        ? `rgba(253, 186, 224, ${(strength * 0.65).toFixed(3)})`
                        : `rgba(255, 255, 255, ${(strength * 0.55).toFixed(3)})`;
                } else {
                    ctx.strokeStyle = p.isAccent
                        ? `rgba(214, 54, 148, ${(strength * 0.52).toFixed(3)})`
                        : `rgba(2, 142, 197, ${(strength * 0.52).toFixed(3)})`;
                }
                ctx.lineWidth = 1.15;
                ctx.stroke();
            }
        }

        // Titik pusat kursor halus
        if (mouse.active && smoothMouse.x !== null && smoothMouse.y !== null) {
            ctx.beginPath();
            ctx.arc(smoothMouse.x, smoothMouse.y, 3, 0, Math.PI * 2);
            ctx.fillStyle = isAuthPage ? 'rgba(255, 255, 255, 0.9)' : 'rgba(214, 54, 148, 0.72)';
            ctx.fill();
        }

        rafId = requestAnimationFrame(draw);
    }

    window.addEventListener('mousemove', function (e) {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
        mouse.active = true;
    }, { passive: true });

    window.addEventListener('mousedown', function (e) {
        if (window.innerWidth < 768) return;
        const cx = e.clientX;
        const cy = e.clientY;
        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            const dx = p.x - cx;
            const dy = p.y - cy;
            const dist = Math.hypot(dx, dy);
            if (dist < CURSOR_RADIUS && dist > 1) {
                const impulse = (1 - dist / CURSOR_RADIUS) * 2.2;
                p.vx += (dx / dist) * impulse;
                p.vy += (dy / dist) * impulse;
            }
        }
    }, { passive: true });

    window.addEventListener('mouseleave', function () {
        mouse.active = false;
    }, { passive: true });

    window.addEventListener('resize', function () {
        resize();
        if (!rafId && !document.hidden && window.innerWidth >= 768) {
            rafId = requestAnimationFrame(draw);
        }
    }, { passive: true });

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden && !rafId && window.innerWidth >= 768) {
            rafId = requestAnimationFrame(draw);
        }
    });

    resize();
    if (window.innerWidth >= 768) {
        rafId = requestAnimationFrame(draw);
    }
})();
