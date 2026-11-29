/**
 * Fills the contact form's hidden "Previous page" field with the page the
 * visitor came from, or leaves it empty for a direct visit. It runs in the
 * visitor's browser, so every visitor sends their own previous page and the
 * page cache never fixes one value into the page.
 */
( function () {
	'use strict';

	function fill( root ) {
		var fields = root.querySelectorAll( 'form.frm-fluent-form input[type="hidden"][name="previous_page"]' );
		for ( var i = 0; i < fields.length; i++ ) {
			fields[ i ].value = document.referrer || '';
		}
	}

	fill( document );

	// A form that starts later, such as one opened in a popup, is filled when Fluent Forms starts it.
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'fluentform_init', function ( event, form ) {
			var element = form && form[ 0 ];
			if ( element && element.parentNode ) {
				fill( element.parentNode );
			}
		} );
	}
}() );
