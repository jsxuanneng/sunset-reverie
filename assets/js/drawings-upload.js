( function () {
	'use strict';

	var root = document.querySelector( '[data-jsxn-upload]' );
	if ( ! root ) {
		return;
	}

	var input = root.querySelector( '.jsxn-drawings__input' );
	var button = root.querySelector( '.jsxn-drawings__button' );
	var status = root.querySelector( '.jsxn-drawings__status' );
	var tokenField = document.querySelector( 'input[name="drawing_token"]' );

	if ( ! input || ! status ) {
		return;
	}

	var endpoint = root.getAttribute( 'data-endpoint' ) || '';
	var nonce = root.getAttribute( 'data-nonce' ) || '';
	var maxFiles = parseInt( root.getAttribute( 'data-max-files' ), 10 ) || 3;
	var maxBytes = parseInt( root.getAttribute( 'data-max-bytes' ), 10 ) || 0;

	var messages = {
		uploading: root.getAttribute( 'data-msg-uploading' ) || '',
		uploaded: root.getAttribute( 'data-msg-uploaded' ) || '',
		type: root.getAttribute( 'data-msg-type' ) || '',
		size: root.getAttribute( 'data-msg-size' ) || '',
		count: root.getAttribute( 'data-msg-count' ) || '',
		failed: root.getAttribute( 'data-msg-failed' ) || ''
	};

	function setStatus( text, isError, isSuccess ) {
		status.textContent = text || '';
		status.classList.toggle( 'is-error', !! isError );
		status.classList.toggle( 'is-success', !! isSuccess );
	}

	function resetToken() {
		if ( tokenField ) {
			tokenField.value = '';
		}
	}

	function isAllowed( file ) {
		var name = ( file.name || '' ).toLowerCase();
		return /\.(pdf|jpe?g|png|zip|dwg|dxf|step|stp|iges|igs|stl|sldprt|sldasm|slddrw|ipt|iam|idw)$/.test( name );
	}

	input.addEventListener( 'change', function () {
		var files = Array.prototype.slice.call( input.files || [] );

		if ( ! files.length ) {
			return;
		}

		if ( ! endpoint || ! nonce ) {
			setStatus( messages.failed, true );
			return;
		}

		if ( files.length > maxFiles ) {
			setStatus( messages.count, true );
			input.value = '';
			resetToken();
			return;
		}

		for ( var i = 0; i < files.length; i++ ) {
			if ( ! isAllowed( files[ i ] ) ) {
				setStatus( messages.type, true );
				input.value = '';
				resetToken();
				return;
			}

			if ( maxBytes && files[ i ].size > maxBytes ) {
				setStatus( messages.size, true );
				input.value = '';
				resetToken();
				return;
			}
		}

		var data = new FormData();
		data.append( 'action', root.getAttribute( 'data-action' ) || 'jsxn_upload_drawings' );
		data.append( 'nonce', nonce );

		for ( var j = 0; j < files.length; j++ ) {
			data.append( 'drawings[]', files[ j ], files[ j ].name );
		}

		input.disabled = true;
		if ( button ) {
			button.classList.add( 'is-busy' );
		}
		resetToken();
		setStatus( messages.uploading, false );

		window
			.fetch( endpoint, {
				method: 'POST',
				credentials: 'same-origin',
				body: data
			} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( result ) {
				if ( ! result || ! result.success || ! result.data || ! result.data.token ) {
					throw new Error( ( result && result.data && result.data.message ) || messages.failed );
				}

				if ( tokenField ) {
					tokenField.value = result.data.token;
				} else {
					throw new Error( messages.failed );
				}

				var names = result.data.files || [];
				setStatus( messages.uploaded + ' ' + names.join( ', ' ), false, true );
			} )
			.catch( function ( error ) {
				resetToken();
				input.value = '';
				setStatus( ( error && error.message ) || messages.failed, true );
			} )
			.then( function () {
				input.disabled = false;
				if ( button ) {
					button.classList.remove( 'is-busy' );
				}
			} );
	} );
}() );
