/**
 * Constellation Cursor Effect — canvas terintegrasi dengan design system
 * ---------------------------------------------------------------------
 * - position: fixed; inset: 0; pointer-events: none; z-index: 0 (di CSS)
 * - Warna dibaca dari CSS custom properties (--color-primary / --color-accent)
 * - Nonaktif pada layar kecil, pointer kasar, tab tersembunyi, dan
 *   prefers-reduced-motion: reduce
 * - Ringan: jumlah partikel menyesuaikan luas layar, DPR dibatasi 2
 */
(function () {
    'use strict';

    if (!document.body) {
        return;
    }

    var motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    var coarseQuery = window.matchMedia('(pointer: coarse)');

    var canvas = document.getElementById('constellation-canvas');
    if (!canvas) {
        canvas = document.createElement('canvas');
        canvas.id = 'constellation-canvas';
        canvas.setAttribute('aria-hidden', 'true');
        document.body.insertBefore(canvas, document.body.firstChild);
    }

    var ctx = canvas.getContext('2d');
    if (!ctx) {
        canvas.style.display = 'none';
        return;
    }

    var isAuthPage = document.body.classList.contains('auth-page');
    var LINK_DISTANCE = 135;
    var CURSOR_RADIUS = 185;
    var MAX_PARTICLES = 60;

    var width = 0;
    var height = 0;
    var dpr = 1;
    var particles = [];
    var rafId = null;
    var running = false;
    var resizeTimer = null;

    var mouse = { x: null, y: null, active: false };
    var smoothMouse = { x: null, y: null };
    var palette = { primary: '2, 142, 197', accent: '214, 54, 148' };

    function clampChannel(value) {
        return Math.max(0, Math.min(255, value));
    }

    function hexToRgb(hex) {
        var value = String(hex || '').trim().replace('#', '');
        if (value.length === 3) {
            value = value.charAt(0) + value.charAt(0) +
                value.charAt(1) + value.charAt(1) +
                value.charAt(2) + value.charAt(2);
        }
        if (!/^[0-9a-fA-F]{6}$/.test(value)) {
            return null;
        }
        var number = parseInt(value, 16);
        return [
            clampChannel((number >> 16) & 255),
            clampChannel((number >> 8) & 255),
            clampChannel(number & 255)
        ].join(', ');
    }

    function readPalette() {
        var styles = window.getComputedStyle(document.documentElement);
        var primary = hexToRgb(styles.getPropertyValue('--color-primary')) || '2, 142, 197';
        var accent = hexToRgb(styles.getPropertyValue('--color-accent')) || '214, 54, 148';
        palette.primary = primary;
        palette.accent = accent;
    }

    function shouldRun() {
        return !motionQuery.matches &&
            !coarseQuery.matches &&
            window.innerWidth >= 768;
    }

    function particleCount() {
        var estimated = Math.round((width * height) / 42000);
        return Math.max(26, Math.min(MAX_PARTICLES, estimated));
    }

    function createParticle() {
        var baseVx = (Math.random() - 0.5) * 0.5;
        var baseVy = (Math.random() - 0.5) * 0.5;
        return {
            x: Math.random() * width,
            y: Math.random() * height,
            vx: baseVx,
            vy: baseVy,
            baseVx: baseVx,
            baseVy: baseVy,
            r: Math.random() * 1.5 + 1.5,
            isAccent: Math.random() < 0.2
        };
    }

    function initParticles() {
        var count = particleCount();
        particles = [];
        for (var i = 0; i < count; i++) {
            particles.push(createParticle());
        }
    }

    function resize() {
        if (!shouldRun()) {
            stop();
            canvas.style.display = 'none';
            return;
        }

        canvas.style.display = 'block';
        width = window.innerWidth;
        height = window.innerHeight;
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        if (particles.length !== particleCount()) {
            initParticles();
        }
    }

    function draw() {
        if (!running) {
            return;
        }
        if (document.hidden || !shouldRun()) {
            stop();
            return;
        }

        ctx.clearRect(0, 0, width, height);

        if (mouse.active && mouse.x !== null && mouse.y !== null) {
            if (smoothMouse.x === null) {
                smoothMouse.x = mouse.x;
                smoothMouse.y = mouse.y;
            } else {
                smoothMouse.x += (mouse.x - smoothMouse.x) * 0.22;
                smoothMouse.y += (mouse.y - smoothMouse.y) * 0.22;
            }
        }

        // Halo lembut di sekitar kursor.
        if (mouse.active && smoothMouse.x !== null && smoothMouse.y !== null) {
            var halo = ctx.createRadialGradient(
                smoothMouse.x, smoothMouse.y, 0,
                smoothMouse.x, smoothMouse.y, CURSOR_RADIUS * 0.75
            );
            if (isAuthPage) {
                halo.addColorStop(0, 'rgba(255, 255, 255, 0.2)');
                halo.addColorStop(0.5, 'rgba(' + palette.accent + ', 0.08)');
                halo.addColorStop(1, 'rgba(255, 255, 255, 0)');
            } else {
                halo.addColorStop(0, 'rgba(' + palette.primary + ', 0.13)');
                halo.addColorStop(0.55, 'rgba(' + palette.accent + ', 0.055)');
                halo.addColorStop(1, 'rgba(' + palette.primary + ', 0)');
            }
            ctx.beginPath();
            ctx.arc(smoothMouse.x, smoothMouse.y, CURSOR_RADIUS * 0.75, 0, Math.PI * 2);
            ctx.fillStyle = halo;
            ctx.fill();
        }

        for (var i = 0; i < particles.length; i++) {
            var p = particles[i];
            var nearCursor = false;
            var cursorDist = Infinity;

            if (mouse.active && smoothMouse.x !== null && smoothMouse.y !== null) {
                var mdx = smoothMouse.x - p.x;
                var mdy = smoothMouse.y - p.y;
                cursorDist = Math.hypot(mdx, mdy);

                if (cursorDist < CURSOR_RADIUS && cursorDist > 18) {
                    nearCursor = true;
                    var pull = (1 - cursorDist / CURSOR_RADIUS) * 0.035;
                    p.vx += (mdx / cursorDist) * pull;
                    p.vy += (mdy / cursorDist) * pull;
                }
            }

            p.vx += (p.baseVx - p.vx) * 0.02;
            p.vy += (p.baseVy - p.vy) * 0.02;
            p.x += p.vx;
            p.y += p.vy;

            if (p.x < 0) { p.x = 0; p.vx *= -1; p.baseVx *= -1; }
            if (p.x > width) { p.x = width; p.vx *= -1; p.baseVx *= -1; }
            if (p.y < 0) { p.y = 0; p.vy *= -1; p.baseVy *= -1; }
            if (p.y > height) { p.y = height; p.vy *= -1; p.baseVy *= -1; }

            ctx.beginPath();
            ctx.arc(p.x, p.y, nearCursor ? p.r * 1.25 : p.r, 0, Math.PI * 2);
            if (isAuthPage) {
                ctx.fillStyle = p.isAccent
                    ? 'rgba(' + palette.accent + ', 0.9)'
                    : 'rgba(255, 255, 255, 0.78)';
            } else {
                ctx.fillStyle = p.isAccent
                    ? 'rgba(' + palette.accent + ', 0.56)'
                    : 'rgba(' + palette.primary + ', 0.52)';
            }
            ctx.fill();

            for (var j = i + 1; j < particles.length; j++) {
                var q = particles[j];
                var dx = p.x - q.x;
                var dy = p.y - q.y;
                var dist = Math.hypot(dx, dy);

                if (dist < LINK_DISTANCE) {
                    var strength = 1 - dist / LINK_DISTANCE;
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(q.x, q.y);
                    if (isAuthPage) {
                        ctx.strokeStyle = 'rgba(255, 255, 255, ' + (strength * 0.32).toFixed(3) + ')';
                    } else {
                        ctx.strokeStyle = 'rgba(' + palette.primary + ', ' + (strength * 0.22).toFixed(3) + ')';
                    }
                    ctx.lineWidth = 0.9;
                    ctx.stroke();
                }
            }

            if (mouse.active && smoothMouse.x !== null && smoothMouse.y !== null && cursorDist < CURSOR_RADIUS) {
                var linkStrength = 1 - cursorDist / CURSOR_RADIUS;
                ctx.beginPath();
                ctx.moveTo(p.x, p.y);
                ctx.lineTo(smoothMouse.x, smoothMouse.y);
                if (isAuthPage) {
                    ctx.strokeStyle = p.isAccent
                        ? 'rgba(' + palette.accent + ', ' + (linkStrength * 0.65).toFixed(3) + ')'
                        : 'rgba(255, 255, 255, ' + (linkStrength * 0.52).toFixed(3) + ')';
                } else {
                    ctx.strokeStyle = p.isAccent
                        ? 'rgba(' + palette.accent + ', ' + (linkStrength * 0.5).toFixed(3) + ')'
                        : 'rgba(' + palette.primary + ', ' + (linkStrength * 0.5).toFixed(3) + ')';
                }
                ctx.lineWidth = 1.1;
                ctx.stroke();
            }
        }

        if (mouse.active && smoothMouse.x !== null && smoothMouse.y !== null) {
            ctx.beginPath();
            ctx.arc(smoothMouse.x, smoothMouse.y, 3, 0, Math.PI * 2);
            ctx.fillStyle = isAuthPage
                ? 'rgba(255, 255, 255, 0.9)'
                : 'rgba(' + palette.accent + ', 0.75)';
            ctx.fill();
        }

        rafId = window.requestAnimationFrame(draw);
    }

    function start() {
        if (running || !shouldRun()) {
            return;
        }
        readPalette();
        resize();
        if (!particles.length) {
            initParticles();
        }
        running = true;
        rafId = window.requestAnimationFrame(draw);
    }

    function stop() {
        running = false;
        if (rafId) {
            window.cancelAnimationFrame(rafId);
            rafId = null;
        }
    }

    function restartIfNeeded() {
        if (shouldRun()) {
            start();
        } else {
            stop();
            canvas.style.display = 'none';
        }
    }

    window.addEventListener('mousemove', function (event) {
        if (!running) {
            return;
        }
        mouse.x = event.clientX;
        mouse.y = event.clientY;
        mouse.active = true;
    }, { passive: true });

    window.addEventListener('mousedown', function (event) {
        if (!running) {
            return;
        }
        var cx = event.clientX;
        var cy = event.clientY;
        for (var i = 0; i < particles.length; i++) {
            var p = particles[i];
            var dx = p.x - cx;
            var dy = p.y - cy;
            var dist = Math.hypot(dx, dy);
            if (dist < CURSOR_RADIUS && dist > 1) {
                var impulse = (1 - dist / CURSOR_RADIUS) * 2.2;
                p.vx += (dx / dist) * impulse;
                p.vy += (dy / dist) * impulse;
            }
        }
    }, { passive: true });

    window.addEventListener('mouseleave', function () {
        mouse.active = false;
    }, { passive: true });

    window.addEventListener('resize', function () {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(restartIfNeeded, 150);
    }, { passive: true });

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stop();
        } else if (shouldRun()) {
            start();
        }
    });

    if (typeof motionQuery.addEventListener === 'function') {
        motionQuery.addEventListener('change', restartIfNeeded);
        coarseQuery.addEventListener('change', restartIfNeeded);
    } else if (typeof motionQuery.addListener === 'function') {
        motionQuery.addListener(restartIfNeeded);
        coarseQuery.addListener(restartIfNeeded);
    }

    restartIfNeeded();
})();
