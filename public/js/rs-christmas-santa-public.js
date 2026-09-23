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

    });
})();
