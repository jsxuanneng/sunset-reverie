/**
 * Close header disclosure widgets (search, language switcher, mobile menu)
 * when the user clicks outside them or presses Escape.
 */
( function () {
	'use strict';

	var header = document.querySelector( '.site-header' );

	if ( ! header ) {
		return;
	}

	function closeAll( except ) {
		header.querySelectorAll( 'details[open]' ).forEach( function ( item ) {
			if ( except && ( item === except || item.contains( except ) ) ) {
				return;
			}

			item.open = false;
		} );
	}

	document.addEventListener(
		'click',
		function ( event ) {
			var target = event.target;

			if ( ! ( target instanceof Element ) ) {
				return;
			}

			// Clicks inside the header: only keep the disclosure that owns the target.
			if ( header.contains( target ) ) {
				closeAll( target.closest( 'details' ) );
				return;
			}

			closeAll( null );
		},
		false
	);

	document.addEventListener(
		'keydown',
		function ( event ) {
			if ( 'Escape' === event.key || 'Esc' === event.key ) {
				closeAll( null );
			}
		},
		false
	);

	// Close other widgets when one opens.
	header.addEventListener(
		'toggle',
		function ( event ) {
			var item = event.target;

			if ( ! ( item instanceof HTMLDetailsElement ) || ! item.open ) {
				return;
			}

			closeAll( item );
		},
		true
	);
} )();
