/**
 * Rs Christmas Santa - Santa Sleigh Fly-Across
 * Periodically animates a Santa sleigh across the viewport.
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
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

            // Pro: Parachute Gift Drop
            if (config.giftDrop) {
                setTimeout(function() {
                    if (!container.parentNode) return;
                    var rect = container.getBoundingClientRect();
                    var dropX = rect.left + rect.width / 2;
                    if (dropX < 60 || dropX > window.innerWidth - 60) {
                        dropX = window.innerWidth / 2;
                    }

                    var dropEl = document.createElement('div');
                    dropEl.className = 'rs-sleigh-parachute-drop';
                    dropEl.style.left = dropX + 'px';
                    dropEl.innerHTML = '<span class="rs-parachute-emoji">🪂</span><span class="rs-parachute-gift">🎁</span>';
                    dropEl.setAttribute('role', 'button');
                    dropEl.setAttribute('tabindex', '0');
                    dropEl.setAttribute('title', 'Catch Santa\'s secret gift!');
                    document.body.appendChild(dropEl);

                    function onDropClick(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (typeof window.rsLaunchConfetti === 'function') {
                            window.rsLaunchConfetti();
                        }
                        if (dropEl.parentNode) dropEl.parentNode.removeChild(dropEl);
                        var modal = document.getElementById('rs-santa-gift-modal-backdrop');
                        if (modal) modal.classList.add('rs-active');
                    }

                    dropEl.addEventListener('click', onDropClick);

                    setTimeout(function() {
                        if (dropEl.parentNode) dropEl.parentNode.removeChild(dropEl);
                    }, 8000);
                }, durationMs * 0.4);
            }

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
