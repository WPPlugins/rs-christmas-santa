/**
 * Rs Christmas Santa - Public Frontend Script
 * Vanilla JS — no jQuery dependency.
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {

        // ---- Santa pop-up close handler ----
        var popUpCloseBtn = document.getElementById('rs_pop_up_close');
        if (popUpCloseBtn) {
            popUpCloseBtn.addEventListener('click', function(e) {
                e.preventDefault();
                var popUp = document.getElementById('rs_pop_up');
                if (popUp) {
                    popUp.style.transition = 'opacity 0.4s ease';
                    popUp.style.opacity = '0';
                    setTimeout(function() {
                        popUp.style.display = 'none';
                    }, 400);
                }
            });
        }

        // ---- Holiday Announcement Banner close handler ----
        var bannerCloseBtn = document.getElementById('rs_xmas_banner_close');
        var banner = document.getElementById('rs_xmas_announcement_bar');

        if (banner && sessionStorage.getItem('rs_xmas_banner_dismissed') === '1') {
            banner.style.display = 'none';
        }

        if (bannerCloseBtn && banner) {
            bannerCloseBtn.addEventListener('click', function(e) {
                e.preventDefault();
                // slideUp effect: animate height to 0
                banner.style.transition = 'height 0.3s ease, opacity 0.3s ease, padding 0.3s ease, margin 0.3s ease';
                banner.style.overflow = 'hidden';
                banner.style.height = banner.offsetHeight + 'px';
                // Force reflow so the browser registers the explicit height
                banner.offsetHeight; // eslint-disable-line no-unused-expressions
                banner.style.height = '0';
                banner.style.opacity = '0';
                banner.style.paddingTop = '0';
                banner.style.paddingBottom = '0';
                banner.style.marginTop = '0';
                banner.style.marginBottom = '0';
                setTimeout(function() {
                    banner.style.display = 'none';
                }, 300);
                sessionStorage.setItem('rs_xmas_banner_dismissed', '1');
            });
        }

        // ==========================================================================
        // PRO: Secret Gift Box, Modal & Exit-Intent Controller
        // ==========================================================================
        var proConfig = window.rsChristmasSantaProConfig || {};
        var giftModal = document.getElementById('rs-santa-gift-modal-backdrop') || document.getElementById('rs-santa-gift-modal') || document.querySelector('.rs-santa-modal-backdrop');
        var giftBoxBtn = document.getElementById('rs-santa-giftbox') || document.getElementById('rs-santa-giftbox-trigger') || document.querySelector('.rs-santa-giftbox-trigger');

        function openGiftModal() {
            if (!giftModal) {
                giftModal = document.getElementById('rs-santa-gift-modal-backdrop') || document.getElementById('rs-santa-gift-modal') || document.querySelector('.rs-santa-modal-backdrop');
            }
            if (!giftModal) {
                return;
            }
            giftModal.style.display = 'flex';
            if (typeof window.rsLaunchConfetti === 'function') {
                window.rsLaunchConfetti();
            }
        }

        function closeGiftModal() {
            if (!giftModal) {
                giftModal = document.getElementById('rs-santa-gift-modal-backdrop') || document.getElementById('rs-santa-gift-modal') || document.querySelector('.rs-santa-modal-backdrop');
            }
            if (!giftModal) {
                return;
            }
            giftModal.style.display = 'none';
        }

        // Expose open helper globally so parachute drops or custom events can invoke it
        window.rsOpenSantaGiftModal = openGiftModal;
        window.rsCloseSantaGiftModal = closeGiftModal;

        // Floating gift box button click
        if (giftBoxBtn) {
            giftBoxBtn.addEventListener('click', function(e) {
                e.preventDefault();
                openGiftModal();
            });
        }

        // Modal backdrop and close button
        if (giftModal) {
            giftModal.addEventListener('click', function(e) {
                if (e.target === giftModal || e.target.classList.contains('rs-santa-modal-close') || e.target.closest('.rs-santa-modal-close')) {
                    e.preventDefault();
                    closeGiftModal();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && giftModal.style.display === 'flex') {
                    closeGiftModal();
                }
            });
        }

        // Coupon code clipboard copy
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.rs-santa-modal-copy-btn, #rs-santa-copy-btn, .rs-santa-coupon-copy-btn');
            if (!btn) {
                return;
            }
            e.preventDefault();
            var code = btn.getAttribute('data-coupon') || (document.querySelector('.rs-santa-modal-code, #rs-santa-coupon-val') ? document.querySelector('.rs-santa-modal-code, #rs-santa-coupon-val').innerText.trim() : '');
            if (!code) {
                return;
            }

            function showCopied() {
                btn.classList.add('copied');
                var origText = btn.innerHTML;
                btn.innerText = '✓ Copied!';
                if (typeof window.rsLaunchConfetti === 'function') {
                    window.rsLaunchConfetti();
                }
                setTimeout(function() {
                    btn.classList.remove('copied');
                    btn.innerHTML = origText;
                }, 2500);
            }

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(showCopied).catch(function() {
                    fallbackCopy(code, showCopied);
                });
            } else {
                fallbackCopy(code, showCopied);
            }
        });

        function fallbackCopy(text, callback) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try {
                document.execCommand('copy');
                if (callback) {
                    callback();
                }
            } catch (err) {}
            document.body.removeChild(ta);
        }

        // Exit-Intent Trigger (Pro only)
        if (proConfig.exitIntentEnabled && !sessionStorage.getItem('rs_santa_exit_shown')) {
            var exitTriggered = false;
            document.addEventListener('mouseleave', function(e) {
                if (exitTriggered) {
                    return;
                }
                // Check if user's cursor leaves through the top of the viewport
                if (e.clientY <= 15) {
                    exitTriggered = true;
                    sessionStorage.setItem('rs_santa_exit_shown', '1');
                    openGiftModal();
                }
            });
        }

    });
})();
