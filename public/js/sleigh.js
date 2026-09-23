/**
 * Rs Christmas Santa - Santa Sleigh Fly-Across
 * Periodically animates a Santa sleigh across the viewport.
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        var config = window.rsChristmasSleighConfig || null;
        if (!config || !config.enabled) return;

        var interval = (parseInt(config.interval, 10) || 60) * 1000;
        var direction = config.direction || 'ltr';
        var speed = config.speed || '12s';
        var isFlying = false;

        function launchSleigh() {
            if (isFlying || document.hidden) return;
            isFlying = true;

            var container = document.createElement('div');
            container.className = 'rs-sleigh-container rs-sleigh-container--' + direction;
            container.style.setProperty('--rs-sleigh-speed', speed);
            container.setAttribute('aria-hidden', 'true');

            var inner = document.createElement('span');
            inner.className = 'rs-sleigh-inner';

            // Build the sleigh: reindeer + sleigh emoji composition
            if (direction === 'ltr') {
                inner.innerHTML = '<span class="rs-sleigh-emoji">🦌🦌</span><span class="rs-sleigh-emoji">🛷🎅</span>';
            } else {
                inner.innerHTML = '<span class="rs-sleigh-emoji">🎅🛷</span><span class="rs-sleigh-emoji">🦌🦌</span>';
            }

            container.appendChild(inner);
            document.body.appendChild(container);

            // Calculate actual animation duration
            var durationMs = parseFloat(speed) * 1000;

            setTimeout(function() {
                if (container.parentNode) {
                    container.parentNode.removeChild(container);
                }
                isFlying = false;
            }, durationMs + 500);
        }

        // First flight after a short delay
        setTimeout(launchSleigh, 3000);

        // Recurring flights
        setInterval(launchSleigh, interval);
    });
})();
