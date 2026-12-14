/**
 * Rs Christmas Santa - Admin JavaScript
 * Vanilla JS — no jQuery dependency.
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        var previewImg = document.getElementById('rs-preview-santa-img');

        // ---- Santa popup picker interaction ----
        var popupPicker = document.getElementById('rs_popup_picker');
        if (popupPicker) {
            var popupRadios = popupPicker.querySelectorAll('.rs-picker-item input[type="radio"]');
            popupRadios.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    // Remove selected class from all items in this picker
                    popupPicker.querySelectorAll('.rs-picker-item').forEach(function(item) {
                        item.classList.remove('selected');
                    });
                    // Add selected to parent
                    var parent = this.closest('.rs-picker-item');
                    if (parent) parent.classList.add('selected');

                    // Update preview
                    var previewUrl = this.getAttribute('data-preview-url') || this.dataset.previewUrl;
                    if (previewUrl && previewImg) {
                        previewImg.setAttribute('src', previewUrl);
                    }
                });
            });
        }

        // ---- Countdown picker interaction ----
        var countdownPicker = document.getElementById('rs_countdown_picker');
        if (countdownPicker) {
            var countdownRadios = countdownPicker.querySelectorAll('.rs-picker-item input[type="radio"]');
            countdownRadios.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    countdownPicker.querySelectorAll('.rs-picker-item').forEach(function(item) {
                        item.classList.remove('selected');
                    });
                    var parent = this.closest('.rs-picker-item');
                    if (parent) parent.classList.add('selected');

                    var previewUrl = this.getAttribute('data-preview-url') || this.dataset.previewUrl;
                    if (previewUrl && previewImg) {
                        previewImg.setAttribute('src', previewUrl);
                    }
                });
            });
        }

        // ---- Flying animation selector change in preview ----
        var flyingTypeSelect = document.querySelector('select[name="rs_christmas_santa_awesome_santa_flying_type"]');
        if (flyingTypeSelect && previewImg) {
            flyingTypeSelect.addEventListener('change', function() {
                var animClass = this.value;
                previewImg.className = '';
                previewImg.classList.add('animated', animClass);
            });
        }

        // ---- Copy Countdown Shortcode to clipboard ----
        var copyBtn = document.getElementById('rs-copy-shortcode-btn');
        var codeElem = document.getElementById('rs-countdown-code');

        function copyShortcode() {
            var text = '[rs_christmas_santa_count_down]';
            var doFeedback = function() {
                if (!copyBtn) return;
                var icon = copyBtn.querySelector('.dashicons');
                if (icon) {
                    icon.className = 'dashicons dashicons-yes';
                    copyBtn.classList.add('copied');
                    setTimeout(function() {
                        icon.className = 'dashicons dashicons-admin-page';
                        copyBtn.classList.remove('copied');
                    }, 1800);
                }
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(doFeedback).catch(function() {
                    fallbackCopy(text, doFeedback);
                });
            } else {
                fallbackCopy(text, doFeedback);
            }
        }

        function fallbackCopy(text, cb) {
            var input = document.createElement('textarea');
            input.value = text;
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();
            try {
                document.execCommand('copy');
                if (cb) cb();
            } catch (e) {}
            document.body.removeChild(input);
        }

        if (copyBtn) copyBtn.addEventListener('click', copyShortcode);
        if (codeElem) codeElem.addEventListener('click', copyShortcode);

        // ---- PRO: Media Uploader for Custom Mascot & Music ----
        function setupMediaUploader(btnId, inputId, title, type) {
            var btn = document.getElementById(btnId);
            var input = document.getElementById(inputId);
            if (!btn || !input) return;

            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (typeof wp === 'undefined' || !wp.media) return;

                var frame = wp.media({
                    title: title,
                    button: { text: 'Use Selected Media' },
                    multiple: false,
                    library: { type: type }
                });

                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    input.value = attachment.url;
                    if (inputId === 'rs_santa_pro_custom_mascot_url' && previewImg) {
                        previewImg.setAttribute('src', attachment.url);
                    }
                });

                frame.open();
            });
        }

        setupMediaUploader('rs_santa_custom_mascot_btn', 'rs_santa_pro_custom_mascot_url', 'Select Custom Mascot Artwork', 'image');
        setupMediaUploader('rs_santa_custom_music_btn', 'rs_santa_pro_custom_music_url', 'Select Custom Holiday MP3', 'audio');
    });
})();
