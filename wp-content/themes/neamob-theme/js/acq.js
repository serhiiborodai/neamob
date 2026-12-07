(function () {
    'use strict';

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var mobile = window.matchMedia('(max-width: 900px)');
    var pin = document.querySelector('[data-acq-pin]');
    var sticky = document.querySelector('[data-acq-sticky]');
    var slot = document.querySelector('[data-acq-slot]');
    var video = document.querySelector('[data-acq-video]');
    var fades = document.querySelectorAll('[data-acq-fade]');

    document.querySelectorAll('[data-acq-motion]').forEach(function (el) {
        if (reduce) {
            el.removeAttribute('autoplay');
            el.pause && el.pause();
            return;
        }
        var play = function () {
            var attempt = el.play();
            if (attempt && typeof attempt.catch === 'function') {
                attempt.catch(function () {});
            }
        };
        if (el.readyState >= 2) {
            play();
        } else {
            el.addEventListener('loadeddata', play, { once: true });
        }
    });

    if (!pin || !sticky || !slot || !video || reduce) {
        return;
    }

    var growRatio = 0.9;
    var holdRatio = 0.4;
    function place(progress) {
        var s = sticky.getBoundingClientRect();
        var sl = slot.getBoundingClientRect();
        var x = sl.left + (s.left - sl.left) * progress;
        var y = sl.top + (s.top - sl.top) * progress;
        var w = sl.width + (s.width - sl.width) * progress;
        var h = sl.height + (s.height - sl.height) * progress;

        video.style.position = 'absolute';
        video.style.left = (x - s.left) + 'px';
        video.style.top = (y - s.top) + 'px';
        video.style.width = w + 'px';
        video.style.height = h + 'px';
        video.style.borderRadius = '0';
        video.style.zIndex = progress > 0.02 ? '6' : '1';

        var fade = 1 - progress;
        fades.forEach(function (el) {
            el.style.opacity = String(fade);
            el.style.transform = 'translate3d(0,' + (-32 * progress) + 'px,0)';
        });
    }

    function release() {
        pin.style.height = '';
        video.style.position = '';
        video.style.left = '';
        video.style.top = '';
        video.style.width = '';
        video.style.height = '';
        video.style.zIndex = '';
        fades.forEach(function (el) {
            el.style.opacity = '';
            el.style.transform = '';
        });
    }

    function frame() {
        if (mobile.matches) {
            return;
        }
        var grow = window.innerHeight * growRatio;
        var rect = pin.getBoundingClientRect();
        var local = Math.max(0, -rect.top);
        place(Math.max(0, Math.min(1, local / grow)));
    }

    function size() {
        if (mobile.matches) {
            release();
            return;
        }
        var extra = window.innerHeight * (growRatio + holdRatio);
        pin.style.height = (window.innerHeight + extra) + 'px';
        frame();
    }

    function bindLenis() {
        if (window.neamobLenis && typeof window.neamobLenis.on === 'function' && !window.neamobLenis.__acqBound) {
            window.neamobLenis.on('scroll', frame);
            window.neamobLenis.__acqBound = true;
        }
    }

    size();
    window.addEventListener('scroll', frame, { passive: true });
    window.addEventListener('resize', size);
    if (typeof mobile.addEventListener === 'function') {
        mobile.addEventListener('change', size);
    }
    document.addEventListener('DOMContentLoaded', bindLenis);
    bindLenis();
})();
