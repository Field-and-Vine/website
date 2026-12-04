/**
 * Sends the Google Analytics tag one generate_lead event for each contact form
 * submission that succeeds, which the monthly website report counts. The site
 * plugin loads it only where the tag is output, on Production.
 *
 * Fluent Forms announces a successful submission three ways: a jQuery event on
 * the form, a jQuery event on the page's body and a browser event on the
 * document. Only the browser event is listened for, so each submission is
 * counted once. A submission that fails announces only fluentform_submission_failed
 * and sends nothing. The contact form is the form with the "How did you hear
 * about us?" field, heard_about.
 */
( function () {
	'use strict';

	document.addEventListener( 'fluentform_submission_success', function ( event ) {
		var form = event && event.detail ? event.detail.form : null;
		if ( ! form || typeof form.querySelector !== 'function' || ! form.querySelector( '[name="heard_about"]' ) ) {
			return;
		}
		if ( typeof window.gtag === 'function' ) {
			window.gtag( 'event', 'generate_lead' );
		}
	} );
}() );
