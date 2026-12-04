<?php
/**
 * The contact form's "Previous page" field. The site's contact form is a
 * Fluent Forms form with a hidden field named previous_page, which records
 * the page a visitor came from. A script in the visitor's browser fills it,
 * since a value written into the page would be cached with the page and sent
 * for every visitor alike. On Production the same script carries the event
 * that counts a sent form in Google Analytics.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads the script on pages that show a form. Fluent Forms queues its
 * submission script only when it renders a form, and by the footer every form
 * on the page has rendered, so the script loads exactly where a form is.
 */
function field_and_vine_enqueue_previous_page() {
	if ( ! wp_script_is( 'fluent-form-submission', 'enqueued' ) ) {
		return;
	}

	$path = FIELD_AND_VINE_SITE_DIR . '/assets/previous-page.js';
	wp_enqueue_script(
		'field-and-vine-previous-page',
		set_url_scheme( WPMU_PLUGIN_URL . '/field-and-vine-site/assets/previous-page.js' ),
		array( 'jquery', 'fluent-form-submission' ),
		FIELD_AND_VINE_SITE_VERSION . '-' . (string) filemtime( $path ),
		true
	);

	// On Production, where the Analytics tag loads, a sent form is counted in Google Analytics as a
	// generate_lead event, which the monthly website report reads as the contact form's submissions.
	if ( field_and_vine_site_is_production() ) {
		wp_add_inline_script(
			'field-and-vine-previous-page',
			"jQuery( document ).on( 'fluentform_submission_success', function () { if ( typeof window.gtag === 'function' ) { window.gtag( 'event', 'generate_lead', { form_name: 'contact' } ); } } );"
		);
	}
}
add_action( 'wp_footer', 'field_and_vine_enqueue_previous_page', 1 );
