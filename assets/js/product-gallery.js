( function () {
	'use strict';

	function setActive( scope, index ) {
		var slides = Array.prototype.slice.call( scope.querySelectorAll( '.product-gallery__slide' ) );
		var thumbs = Array.prototype.slice.call( scope.querySelectorAll( '.product-gallery__thumb' ) );

		if ( ! slides[ index ] || ! thumbs[ index ] ) {
			return;
		}

		slides.forEach( function ( slide, slideIndex ) {
			slide.classList.toggle( 'is-active', slideIndex === index );
		} );

		thumbs.forEach( function ( thumb, thumbIndex ) {
			var active = thumbIndex === index;
			thumb.classList.toggle( 'is-active', active );
			thumb.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
		} );
	}

	document.addEventListener(
		'click',
		function ( event ) {
			var target = event.target;
			if ( ! target || ! target.closest ) {
				return;
			}

			var thumb = target.closest( '.product-gallery__thumb' );
			if ( ! thumb ) {
				return;
			}

			var scope = thumb.closest( '[data-product-gallery]' );
			if ( ! scope ) {
				return;
			}

			var index = parseInt( thumb.getAttribute( 'data-index' ), 10 );
			if ( isNaN( index ) ) {
				return;
			}

			event.preventDefault();
			setActive( scope, index );
		},
		false
	);

	document.addEventListener(
		'change',
		function ( event ) {
			var toggle = event.target;
			if ( ! toggle || ! toggle.classList || ! toggle.classList.contains( 'product-lightbox__toggle' ) || ! toggle.checked ) {
				return;
			}

			var scope = toggle.closest( '[data-product-gallery]' );
			if ( ! scope ) {
				return;
			}

			var boxes = Array.prototype.slice.call( scope.querySelectorAll( '.product-gallery__slide .product-lightbox' ) );
			var index = boxes.indexOf( toggle.closest( '.product-lightbox' ) );
			if ( index >= 0 ) {
				setActive( scope, index );
			}
		},
		false
	);
}() );
