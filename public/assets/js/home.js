(function () {
    'use strict';

    function getPerView(slider) {
        var perView = parseInt(slider.dataset.perView || '1', 10);
        if (window.innerWidth < 576) {
            return 1;
        }
        if (window.innerWidth < 992) {
            return Math.min(2, perView);
        }
        return perView;
    }

    function getGap(slider) {
        var track = slider.querySelector('.mini-slider-track');
        if (!track) {
            return 0;
        }
        var gap = window.getComputedStyle(track).gap || window.getComputedStyle(track).columnGap || '0';
        return parseFloat(gap) || 0;
    }

    function initMiniSlider(slider) {
        var track = slider.querySelector('.mini-slider-track');
        var viewport = slider.querySelector('.mini-slider-viewport');
        var slides = slider.querySelectorAll('.mini-slider-slide');
        var dotsWrap = slider.querySelector('.mini-slider-dots');
        var sliderId = slider.id;

        if (!track || !viewport || slides.length === 0) {
            return;
        }

        var index = 0;
        var autoplayMs = parseInt(slider.dataset.autoplay || '0', 10);
        var timer = null;

        function maxIndex() {
            return Math.max(0, slides.length - getPerView(slider));
        }

        function layoutSlides() {
            var perView = getPerView(slider);
            var gap = getGap(slider);
            var viewportWidth = viewport.clientWidth;
            var slideWidth = perView === 1
                ? viewportWidth
                : (viewportWidth - gap * (perView - 1)) / perView;

            slides.forEach(function (slide) {
                slide.style.flex = '0 0 ' + slideWidth + 'px';
                slide.style.width = slideWidth + 'px';
                slide.style.maxWidth = slideWidth + 'px';
            });
        }

        function goTo(i) {
            layoutSlides();

            index = Math.max(0, Math.min(i, maxIndex()));

            var gap = getGap(slider);
            var slideWidth = slides[0].getBoundingClientRect().width;
            var offset = index * (slideWidth + gap);

            track.style.transform = 'translate3d(-' + offset + 'px, 0, 0)';

            if (dotsWrap) {
                dotsWrap.querySelectorAll('.mini-slider-dot').forEach(function (dot, di) {
                    dot.classList.toggle('is-active', di === index);
                });
            }
        }

        function next() {
            goTo(index >= maxIndex() ? 0 : index + 1);
        }

        function prev() {
            goTo(index <= 0 ? maxIndex() : index - 1);
        }

        function buildDots() {
            if (!dotsWrap || slides.length <= 1) {
                if (dotsWrap) {
                    dotsWrap.innerHTML = '';
                }
                return;
            }

            dotsWrap.innerHTML = '';
            var total = maxIndex() + 1;

            for (var d = 0; d < total; d++) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'mini-slider-dot' + (d === 0 ? ' is-active' : '');
                dot.setAttribute('aria-label', 'Go to slide ' + (d + 1));
                dot.dataset.index = String(d);
                dot.addEventListener('click', function () {
                    goTo(parseInt(this.dataset.index, 10));
                    restartAutoplay();
                });
                dotsWrap.appendChild(dot);
            }
        }

        function restartAutoplay() {
            if (!autoplayMs) {
                return;
            }
            clearInterval(timer);
            timer = setInterval(next, autoplayMs);
        }

        document.querySelectorAll('[data-slider="' + sliderId + '"]').forEach(function (controls) {
            var prevBtn = controls.querySelector('.slider-btn-prev');
            var nextBtn = controls.querySelector('.slider-btn-next');
            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    prev();
                    restartAutoplay();
                });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    next();
                    restartAutoplay();
                });
            }
        });

        layoutSlides();
        buildDots();
        goTo(0);
        restartAutoplay();

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                buildDots();
                goTo(Math.min(index, maxIndex()));
            }, 150);
        });

        slider.addEventListener('mouseenter', function () {
            if (autoplayMs) {
                clearInterval(timer);
            }
        });

        slider.addEventListener('mouseleave', restartAutoplay);
    }

    document.querySelectorAll('.mini-slider').forEach(initMiniSlider);
})();
