/**
 * Rs Christmas Santa - Canvas Snowfall Effect
 * High performance, responsive, lightweight 60fps snow animation.
 * Vanilla JS — no jQuery dependency.
 *
 * @since 1.1.0
 */
(function() {
    'use strict';

    // Configuration constants.
    var MIN_RADIUS       = 1.2;
    var MAX_RADIUS_ADD   = 3;
    var MIN_SPEED        = 0.6;
    var MAX_SPEED_ADD    = 1.5;
    var SWAY_MIN         = 0.005;
    var SWAY_MAX_ADD     = 0.02;
    var SWAY_AMPLITUDE   = 0.8;
    var MIN_OPACITY      = 0.3;
    var MAX_OPACITY_ADD  = 0.6;
    var RESET_OFFSET     = 5;

    document.addEventListener('DOMContentLoaded', function() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var snowConfig = window.rsChristmasSantaSnowConfig || null;
        if (!snowConfig || !snowConfig.enabled) {
            return;
        }

        var canvas = document.createElement('canvas');
        canvas.id = 'rs-christmas-snow-canvas';
        canvas.style.position = 'fixed';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100vw';
        canvas.style.height = '100vh';
        canvas.style.pointerEvents = 'none';
        canvas.style.zIndex = '9999';
        document.body.appendChild(canvas);

        var ctx = canvas.getContext('2d');
        if (!ctx) return;

        var width = 0;
        var height = 0;
        var flakes = [];
        var maxFlakes = parseInt(snowConfig.flakeCount, 10) || 75;
        var flakeColor = snowConfig.color || 'rgba(255, 255, 255, 0.8)';
        var isPaused = false;
        var animationFrameId = null;

        function resize() {
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = width;
            canvas.height = height;
        }

        function createFlakes() {
            flakes = [];
            for (var i = 0; i < maxFlakes; i++) {
                flakes.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    r: Math.random() * MAX_RADIUS_ADD + MIN_RADIUS,
                    d: Math.random() * maxFlakes,
                    speed: Math.random() * MAX_SPEED_ADD + MIN_SPEED,
                    sway: Math.random() * SWAY_MAX_ADD + SWAY_MIN,
                    swayAngle: Math.random() * Math.PI * 2,
                    opacity: Math.random() * MAX_OPACITY_ADD + MIN_OPACITY
                });
            }
        }

        function update() {
            for (var i = 0; i < flakes.length; i++) {
                var f = flakes[i];
                f.swayAngle += f.sway;
                f.y += f.speed;
                f.x += Math.sin(f.swayAngle) * SWAY_AMPLITUDE;

                if (f.y > height + RESET_OFFSET) {
                    f.y = -RESET_OFFSET;
                    f.x = Math.random() * width;
                }
                if (f.x > width + RESET_OFFSET) {
                    f.x = -RESET_OFFSET;
                } else if (f.x < -RESET_OFFSET) {
                    f.x = width + RESET_OFFSET;
                }
            }
        }

        function draw() {
            ctx.clearRect(0, 0, width, height);
            ctx.fillStyle = flakeColor;
            ctx.beginPath();
            for (var i = 0; i < flakes.length; i++) {
                var f = flakes[i];
                ctx.moveTo(f.x, f.y);
                ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2, true);
            }
            ctx.fill();
        }

        function loop() {
            if (!isPaused) {
                update();
                draw();
            }
            animationFrameId = requestAnimationFrame(loop);
        }

        window.addEventListener('resize', function() {
            resize();
        });

        document.addEventListener('visibilitychange', function() {
            isPaused = document.hidden;
            if (document.hidden && animationFrameId) {
                cancelAnimationFrame(animationFrameId);
                animationFrameId = null;
            } else if (!document.hidden && !animationFrameId) {
                loop();
            }
        });

        resize();
        createFlakes();
        loop();
    });
})();
