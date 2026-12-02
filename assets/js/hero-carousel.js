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

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	var timer = null;
	var paused = false;

	function stop() {
		if (timer) {
			window.clearInterval(timer);
			timer = null;
		}
	}

	function advance() {
		var current = slides.findIndex(function (slide) {
			return slide.checked;
		});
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

	carousel.addEventListener('change', function () {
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

	start();
})();
