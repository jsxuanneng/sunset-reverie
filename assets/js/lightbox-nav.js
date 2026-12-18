( function () {
	'use strict';

	function getScope( box ) {
		return box.closest( '.product-gallery, .about-certificates__track, .article-content' );
	}

	Array.prototype.forEach.call(
		document.querySelectorAll( '.product-lightbox' ),
		function ( box ) {
			var scope = getScope( box );
			if ( scope && scope.querySelectorAll( '.product-lightbox' ).length > 1 ) {
				scope.classList.add( 'has-lightbox-nav' );
			}
		}
	);

	document.addEventListener(
		'click',
		function ( event ) {
			var button = event.target.closest( '.product-lightbox__nav-btn' );
			if ( ! button ) {
				return;
			}

			event.preventDefault();

			var box = button.closest( '.product-lightbox' );
			var scope = box ? getScope( box ) : null;
			if ( ! scope ) {
				return;
			}

			var boxes = Array.prototype.slice.call( scope.querySelectorAll( '.product-lightbox' ) );
			var toggles = boxes.map( function ( item ) {
				return item.querySelector( '.product-lightbox__toggle' );
			} );

			if ( toggles.length < 2 ) {
				return;
			}

			var index = boxes.indexOf( box );
			var direction = button.classList.contains( 'product-lightbox__nav-btn--next' ) ? 1 : -1;
			var nextIndex = ( index + direction + boxes.length ) % boxes.length;

			toggles[ index ].checked = false;
			toggles[ nextIndex ].checked = true;
		},
		false
	);
}() );
