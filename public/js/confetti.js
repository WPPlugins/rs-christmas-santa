/**
 * Rs Christmas Santa - Confetti Celebration Burst
 * Triggers a festive confetti explosion on page load (once per session).
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var config = window.rsChristmasConfettiConfig || null;
        if (!config || !config.enabled) return;

        // Only fire once per session
        if (sessionStorage.getItem('rs_confetti_fired') === '1') return;
        sessionStorage.setItem('rs_confetti_fired', '1');

        // Optional delay before burst
        var delay = parseInt(config.delay, 10) || 800;

        window.rsLaunchConfetti = fireBurst;

        setTimeout(function() {
            fireBurst();
        }, delay);

        function fireBurst() {
            var canvas = document.createElement('canvas');
            canvas.id = 'rs-confetti-canvas';
            canvas.style.position = 'fixed';
            canvas.style.top = '0';
            canvas.style.left = '0';
            canvas.style.width = '100vw';
            canvas.style.height = '100vh';
            canvas.style.pointerEvents = 'none';
            canvas.style.zIndex = '999999';
            document.body.appendChild(canvas);

            var ctx = canvas.getContext('2d');
            if (!ctx) return;

            var W = window.innerWidth;
            var H = window.innerHeight;
            canvas.width = W;
            canvas.height = H;

            var colors = config.colors || ['#ff4136', '#2ecc40', '#ffd700', '#0074d9', '#ff851b', '#b10dc9', '#ffffff'];
            var pieces = [];
            var totalPieces = 180;
            var gravity = 0.35;
            var startTime = Date.now();
            var duration = 4500; // ms

            // Create confetti pieces bursting from two points
            for (var i = 0; i < totalPieces; i++) {
                var originX = (i % 2 === 0) ? W * 0.25 : W * 0.75;
                var angle = (Math.random() * Math.PI * 0.8) + Math.PI * 0.1; // upward arc
                var speed = Math.random() * 14 + 6;
                pieces.push({
                    x: originX + (Math.random() - 0.5) * 60,
                    y: H * 0.6,
                    vx: Math.cos(angle) * speed * (Math.random() > 0.5 ? 1 : -1),
                    vy: -Math.sin(angle) * speed,
                    w: Math.random() * 8 + 4,
                    h: Math.random() * 6 + 3,
                    color: colors[Math.floor(Math.random() * colors.length)],
                    rotation: Math.random() * Math.PI * 2,
                    rotSpeed: (Math.random() - 0.5) * 0.2,
                    wobble: Math.random() * 10,
                    wobbleSpeed: Math.random() * 0.1 + 0.03
                });
            }

            function animate() {
                var elapsed = Date.now() - startTime;
                if (elapsed > duration) {
                    canvas.remove();
                    return;
                }

                ctx.clearRect(0, 0, W, H);

                var fadeAlpha = elapsed > duration * 0.7 ? 1 - ((elapsed - duration * 0.7) / (duration * 0.3)) : 1;

                for (var i = 0; i < pieces.length; i++) {
                    var p = pieces[i];
                    p.x += p.vx;
                    p.vy += gravity;
                    p.y += p.vy;
                    p.vx *= 0.99;
                    p.rotation += p.rotSpeed;
                    p.wobble += p.wobbleSpeed;

                    ctx.save();
                    ctx.translate(p.x + Math.sin(p.wobble) * 3, p.y);
                    ctx.rotate(p.rotation);
                    ctx.globalAlpha = Math.max(0, fadeAlpha);
                    ctx.fillStyle = p.color;
                    ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
                    ctx.restore();
                }

                requestAnimationFrame(animate);
            }

            animate();
        }
    });
})();
