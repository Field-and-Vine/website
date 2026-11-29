/**
 * Keeps the contact form's first error in sight below the sticky header.
 * When a send fails, Fluent Forms scrolls to the first field with an error,
 * but only to just below the top of the screen, where the header covers it.
 * Before it scrolls, this brings that field into view below the header, using
 * the page's scroll padding, so Fluent Forms finds it in view and leaves it.
 *
 * It also turns off the browser's own validation on every form. An email
 * field is a native email input, so without this the browser stops a send
 * with a malformed address and shows its own bubble, and Fluent Forms never
 * shows the field's message. Fluent Forms still checks every field in the
 * visitor's browser before sending and again on the server.
 */
( function ( $ ) {
	'use strict';

	if ( ! $ ) {
		return;
	}

	function reveal( event, data ) {
		var form = $( ( data && data.form ) || event.target );
		var response = data && data.response;
		var messages = response && response.responseJSON ? response.responseJSON.errors || response.responseJSON.data : response;
		if ( ! form.length || ! messages || 'object' !== typeof messages ) {
			return;
		}

		var group = null;
		form.find( '.ff-el-form-control' ).each( function () {
			var name = String( this.name || '' ).replace( '[]', '' );
			if ( name && Object.prototype.hasOwnProperty.call( messages, name ) ) {
				group = $( this ).closest( '.ff-el-group' )[ 0 ];
				return false;
			}
		} );
		if ( ! group ) {
			return;
		}

		var padding = parseFloat( window.getComputedStyle( document.documentElement ).scrollPaddingTop ) || 0;
		var box = group.getBoundingClientRect();
		if ( box.top < padding || box.bottom > window.innerHeight ) {
			group.scrollIntoView( { block: 'start', behavior: 'instant' } );
		}
	}

	$( '.frm-fluent-form' ).attr( 'novalidate', 'novalidate' );

	$( document.body ).on( 'fluentform_validation_failed fluentform_submission_failed', '.frm-fluent-form', reveal );
}( window.jQuery ) );
