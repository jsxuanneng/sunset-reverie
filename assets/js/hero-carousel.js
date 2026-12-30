(function () {
	'use strict';

	var carousel = document.querySelector('.home-carousel');
	var hero = carousel ? carousel.closest('.home-hero') : null;

	if (!carousel || !hero) {
		return;
	}

	var slides = Array.prototype.slice.call(
		hero.querySelectorAll('.home-carousel__state')
	);

	if (slides.length < 2) {
		return;
	}

	var slideElements = Array.prototype.slice.call(
		hero.querySelectorAll('.home-carousel__slide')
	);

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	var timer = null;
	var paused = false;

	function currentIndex() {
		return slides.findIndex(function (slide) {
			return slide.checked;
		});
	}

	function loadSlide(index) {
		var slide = slideElements[index];

		if (!slide) {
			return;
		}

		var image = slide.querySelector('.home-carousel__image');

		if (!image) {
			return;
		}

		var dataSrc = image.getAttribute('data-src');
		var dataSrcset = image.getAttribute('data-srcset');

		if (!dataSrc && !dataSrcset) {
			return;
		}

		var dataSizes = image.getAttribute('data-sizes');

		image.setAttribute('loading', 'eager');

		if (dataSizes) {
			image.setAttribute('sizes', dataSizes);
			image.removeAttribute('data-sizes');
		}

		if (dataSrcset) {
			image.setAttribute('srcset', dataSrcset);
			image.removeAttribute('data-srcset');
		}

		if (dataSrc) {
			image.setAttribute('src', dataSrc);
			image.removeAttribute('data-src');
		}
	}

	function loadAround() {
		var index = currentIndex();

		if (index < 0) {
			index = 0;
		}

		loadSlide(index);
		loadSlide((index + 1) % slides.length);
	}

	function stop() {
		if (timer) {
			window.clearInterval(timer);
			timer = null;
		}
	}

	function advance() {
		var current = currentIndex();
		var next = (current + 1) % slides.length;
		slides[next].checked = true;
	}

	function start() {
		stop();

		if (reduceMotion.matches || document.hidden) {
			return;
		}

		timer = window.setInterval(function () {
			if (!paused) {
				advance();
			}
		}, 6000);
	}

	carousel.addEventListener('mouseenter', function () {
		paused = true;
	});

	carousel.addEventListener('mouseleave', function () {
		paused = false;
	});

	carousel.addEventListener('focusin', function () {
		paused = true;
	});

	carousel.addEventListener('focusout', function () {
		paused = false;
	});

	hero.addEventListener('change', function () {
		loadAround();
		paused = false;
		start();
	});

	document.addEventListener('visibilitychange', function () {
		if (document.hidden) {
			stop();
		} else {
			start();
		}
	});

	if (typeof reduceMotion.addEventListener === 'function') {
		reduceMotion.addEventListener('change', start);
	}

	function scheduleLoadAround() {
		window.setTimeout(loadAround, 400);
	}

	if (document.readyState === 'complete') {
		scheduleLoadAround();
	} else {
		window.addEventListener('load', scheduleLoadAround);
	}

	start();
})();
