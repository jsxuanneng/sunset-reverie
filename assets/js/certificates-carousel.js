( function () {
	'use strict';

	var slider = document.querySelector( '.about-certificates__slider' );
	if ( ! slider ) {
		return;
	}

	var track = slider.querySelector( '.about-certificates__track' );
	var prev = slider.querySelector( '.about-certificates__nav--prev' );
	var next = slider.querySelector( '.about-certificates__nav--next' );
	if ( ! track || ! prev || ! next ) {
		return;
	}

	function step() {
		return Math.max( 260, track.clientWidth * 0.55 );
	}

	prev.addEventListener( 'click', function () {
		track.scrollBy( { left: -step(), behavior: 'smooth' } );
	} );

	next.addEventListener( 'click', function () {
		track.scrollBy( { left: step(), behavior: 'smooth' } );
	} );

	var didInitialScroll = false;
	function scrollOnceOnLoad() {
		if ( didInitialScroll || track.scrollLeft > 0 ) {
			return;
		}
		didInitialScroll = true;
		track.scrollLeft = step();
	}

	if ( document.readyState === 'complete' ) {
		window.requestAnimationFrame( scrollOnceOnLoad );
	} else {
		window.addEventListener( 'load', function () {
			window.requestAnimationFrame( scrollOnceOnLoad );
		} );
	}

	var isDragging = false;
	var dragMoved = false;
	var startX = 0;
	var startScroll = 0;

	track.addEventListener( 'pointerdown', function ( event ) {
		isDragging = true;
		dragMoved = false;
		startX = event.clientX;
		startScroll = track.scrollLeft;
		track.classList.add( 'is-dragging' );
	} );

	track.addEventListener( 'pointermove', function ( event ) {
		if ( ! isDragging ) {
			return;
		}
		var delta = event.clientX - startX;
		if ( Math.abs( delta ) > 6 ) {
			dragMoved = true;
		}
		track.scrollLeft = startScroll - delta;
	} );

	function endDrag( event ) {
		if ( ! isDragging ) {
			return;
		}
		isDragging = false;
		window.setTimeout( function () {
			track.classList.remove( 'is-dragging' );
		}, 160 );
	}

	track.addEventListener( 'pointerup', endDrag );
	track.addEventListener( 'pointercancel', endDrag );
	track.addEventListener( 'pointerleave', endDrag );

	track.addEventListener(
		'click',
		function ( event ) {
			if ( dragMoved ) {
				event.preventDefault();
				dragMoved = false;
			}
		},
		true
	);
}() );
