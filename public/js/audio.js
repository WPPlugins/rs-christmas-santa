/**
 * Rs Christmas Santa - Audio Player Script
 * Modern, robust HTML5 audio player controls.
 * Vanilla JS — no jQuery dependency.
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        var audioDiv = document.getElementById('rs_audio_div');
        if (!audioDiv) return;

        var audioEl = document.getElementById('mytrack');
        if (!audioEl) return;

        var playBtn      = document.getElementById('rs_playButton');
        var currentTime  = document.getElementById('rs_currentTime');
        var fullDuration = document.getElementById('rs_fullDuration');
        var progressBar  = document.getElementById('rs_progressBar');
        var defaultBar   = document.getElementById('rs_defaultBar');
        var closeBtn     = document.getElementById('rs_audio_close');

        function formatTime(seconds) {
            if (isNaN(seconds) || seconds < 0) return '0:00';
            var mins = Math.floor(seconds / 60);
            var secs = Math.floor(seconds % 60);
            return mins + ':' + (secs < 10 ? '0' : '') + secs;
        }

        function updateProgress() {
            if (!audioEl.duration) return;
            var current = audioEl.currentTime;
            var duration = audioEl.duration;
            if (currentTime) {
                currentTime.textContent = formatTime(current);
            }
            var percent = (current / duration) * 100;
            if (progressBar) {
                progressBar.style.width = percent + '%';
            }
        }

        // Duration loaded
        audioEl.addEventListener('loadedmetadata', function() {
            if (fullDuration) {
                fullDuration.textContent = formatTime(audioEl.duration);
            }
        });

        // Time update
        audioEl.addEventListener('timeupdate', updateProgress);

        // Play/pause toggle
        if (playBtn) {
            playBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (audioEl.paused) {
                    audioEl.play().then(function() {
                        playBtn.classList.add('playing');
                    }).catch(function(err) {
                        console.log('Audio autoplay prevented or error:', err);
                    });
                } else {
                    audioEl.pause();
                    playBtn.classList.remove('playing');
                }
            });
        }

        // Progress bar click / seek
        if (defaultBar) {
            defaultBar.addEventListener('click', function(e) {
                if (!audioEl.duration) return;
                var rect = defaultBar.getBoundingClientRect();
                var clickX = e.clientX - rect.left;
                var seekPercent = Math.max(0, Math.min(1, clickX / rect.width));
                audioEl.currentTime = seekPercent * audioEl.duration;
                updateProgress();
            });
        }

        // Track ended
        audioEl.addEventListener('ended', function() {
            if (playBtn) playBtn.classList.remove('playing');
            if (currentTime) currentTime.textContent = '0:00';
            if (progressBar) progressBar.style.width = '0%';
        });

        // Close button
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                audioEl.pause();
                audioDiv.style.transition = 'opacity 0.3s ease';
                audioDiv.style.opacity = '0';
                setTimeout(function() {
                    audioDiv.style.display = 'none';
                }, 300);
            });
        }
    });
})();