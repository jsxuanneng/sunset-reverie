(function () {
	'use strict';

	var header = document.getElementById('masthead');

	if (!header || !document.body.classList.contains('jsxn-header-overlay')) {
		return;
	}

	var threshold = 16;
	var ticking = false;

	function update() {
		var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
		header.classList.toggle('is-scrolled', scrollTop > threshold);
		ticking = false;
	}

	function requestUpdate() {
		if (!ticking) {
			ticking = true;
			window.requestAnimationFrame(update);
		}
	}

	update();

	window.addEventListener('scroll', requestUpdate, { passive: true });
	window.addEventListener('resize', requestUpdate, { passive: true });
})();
