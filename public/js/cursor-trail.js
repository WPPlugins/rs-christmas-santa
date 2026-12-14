/**
 * Rs Christmas Santa - Festive Cursor Trail
 * Lightweight canvas-based particle trail that follows the mouse.
 * Styles: snowflakes, stars, sparkles
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var config = window.rsChristmasCursorConfig || null;
        if (!config || !config.enabled) return;

        // Don't run on touch devices
        if ('ontouchstart' in window || navigator.maxTouchPoints > 0) return;

        var canvas = document.createElement('canvas');
        canvas.id = 'rs-cursor-trail-canvas';
        canvas.style.position = 'fixed';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100vw';
        canvas.style.height = '100vh';
        canvas.style.pointerEvents = 'none';
        canvas.style.zIndex = '99998';
        document.body.appendChild(canvas);

        var ctx = canvas.getContext('2d');
        if (!ctx) return;

        var width = window.innerWidth;
        var height = window.innerHeight;
        canvas.width = width;
        canvas.height = height;

        var particles = [];
        var mouseX = -100;
        var mouseY = -100;
        var lastSpawn = 0;
        var spawnRate = 40; // ms between spawns
        var style = config.style || 'snowflakes';
        var maxParticles = 35;
        var isPaused = false;

        window.addEventListener('resize', function() {
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = width;
            canvas.height = height;
        });

        document.addEventListener('mousemove', function(e) {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        document.addEventListener('visibilitychange', function() {
            isPaused = document.hidden;
        });

        function spawnParticle() {
            if (particles.length >= maxParticles) return;
            particles.push({
                x: mouseX,
                y: mouseY,
                life: 1.0,
                decay: Math.random() * 0.02 + 0.015,
                size: Math.random() * 6 + 4,
                vx: (Math.random() - 0.5) * 1.2,
                vy: Math.random() * 1.5 + 0.5,
                rotation: Math.random() * Math.PI * 2,
                rotSpeed: (Math.random() - 0.5) * 0.08
            });
        }

        function drawSnowflake(p) {
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rotation);
            ctx.globalAlpha = p.life;
            ctx.strokeStyle = 'rgba(255, 255, 255, ' + p.life + ')';
            ctx.lineWidth = 1.2;
            var s = p.size * 0.5;
            for (var i = 0; i < 6; i++) {
                var angle = (Math.PI / 3) * i;
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.lineTo(Math.cos(angle) * s, Math.sin(angle) * s);
                ctx.stroke();
                // Small branches
                var bx = Math.cos(angle) * s * 0.6;
                var by = Math.sin(angle) * s * 0.6;
                ctx.beginPath();
                ctx.moveTo(bx, by);
                ctx.lineTo(bx + Math.cos(angle + 0.6) * s * 0.3, by + Math.sin(angle + 0.6) * s * 0.3);
                ctx.stroke();
            }
            ctx.restore();
        }

        function drawStar(p) {
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rotation);
            ctx.globalAlpha = p.life;
            ctx.fillStyle = 'rgba(255, 215, 0, ' + p.life + ')';
            ctx.shadowColor = '#ffd700';
            ctx.shadowBlur = 6 * p.life;
            ctx.beginPath();
            var spikes = 5;
            var outerR = p.size * 0.5;
            var innerR = outerR * 0.4;
            for (var i = 0; i < spikes * 2; i++) {
                var r = (i % 2 === 0) ? outerR : innerR;
                var angle = (Math.PI / spikes) * i - Math.PI / 2;
                if (i === 0) {
                    ctx.moveTo(Math.cos(angle) * r, Math.sin(angle) * r);
                } else {
                    ctx.lineTo(Math.cos(angle) * r, Math.sin(angle) * r);
                }
            }
            ctx.closePath();
            ctx.fill();
            ctx.shadowBlur = 0;
            ctx.restore();
        }

        function drawSparkle(p) {
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rotation);
            ctx.globalAlpha = p.life;
            var s = p.size * 0.5;
            ctx.strokeStyle = 'rgba(255, 255, 255, ' + p.life + ')';
            ctx.lineWidth = 1.5;
            ctx.shadowColor = '#ffffff';
            ctx.shadowBlur = 8 * p.life;
            // Cross sparkle
            ctx.beginPath();
            ctx.moveTo(0, -s); ctx.lineTo(0, s);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(-s, 0); ctx.lineTo(s, 0);
            ctx.stroke();
            // Diagonal
            var ds = s * 0.6;
            ctx.beginPath();
            ctx.moveTo(-ds, -ds); ctx.lineTo(ds, ds);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(ds, -ds); ctx.lineTo(-ds, ds);
            ctx.stroke();
            ctx.shadowBlur = 0;
            ctx.restore();
        }

        var drawFuncs = {
            snowflakes: drawSnowflake,
            stars: drawStar,
            sparkles: drawSparkle
        };

        var drawParticle = drawFuncs[style] || drawSnowflake;

        function loop(timestamp) {
            if (!isPaused) {
                ctx.clearRect(0, 0, width, height);

                if (timestamp - lastSpawn > spawnRate && mouseX > 0 && mouseY > 0) {
                    spawnParticle();
                    lastSpawn = timestamp;
                }

                for (var i = particles.length - 1; i >= 0; i--) {
                    var p = particles[i];
                    p.x += p.vx;
                    p.y += p.vy;
                    p.rotation += p.rotSpeed;
                    p.life -= p.decay;

                    if (p.life <= 0) {
                        particles.splice(i, 1);
                        continue;
                    }

                    drawParticle(p);
                }
            }
            requestAnimationFrame(loop);
        }

        requestAnimationFrame(loop);
    });
})();
