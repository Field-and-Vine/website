<?php
/**
 * The Google Analytics tag, output on Production only, with the measurement
 * ID an administrator sets under Settings → Site details, and the event it
 * sends for each contact form submission that succeeds. Development, and any
 * site that is not Production, outputs neither.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * The measurement ID the tag uses: the one set under Site details, on
 * Production only, or an empty string where no tag is output.
 *
 * @return string
 */
function field_and_vine_analytics_measurement_id() {
	if ( ! field_and_vine_site_is_production() ) {
		return '';
	}

	$id = (string) get_option( FIELD_AND_VINE_ANALYTICS_OPTION, '' );
	return preg_match( '/^G-[A-Z0-9]{4,20}$/', $id ) ? $id : '';
}

/**
 * Prints the tag in the page head on Production when a valid ID is set.
 */
function field_and_vine_print_analytics_tag() {
	$id = field_and_vine_analytics_measurement_id();
	if ( '' === $id ) {
		return;
	}

	wp_print_script_tag(
		array(
			'async' => true,
			'src'   => 'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $id ),
		)
	);
	wp_print_inline_script_tag(
		'window.dataLayer = window.dataLayer || [];' .
		'function gtag(){dataLayer.push(arguments);}' .
		"gtag('js', new Date());" .
		'gtag(\'config\', ' . wp_json_encode( $id ) . ');'
	);
}
add_action( 'wp_head', 'field_and_vine_print_analytics_tag', 5 );

/**
 * Loads the script that sends the tag a generate_lead event for each contact
 * form submission that succeeds, on pages that show a form, wherever the tag
 * is output. Fluent Forms queues its submission script only when it renders a
 * form, and by the footer every form on the page has rendered.
 */
function field_and_vine_enqueue_form_event() {
	if ( '' === field_and_vine_analytics_measurement_id() || ! wp_script_is( 'fluent-form-submission', 'enqueued' ) ) {
		return;
	}

	$path = FIELD_AND_VINE_SITE_DIR . '/assets/form-event.js';
	wp_enqueue_script(
		'field-and-vine-form-event',
		set_url_scheme( WPMU_PLUGIN_URL . '/field-and-vine-site/assets/form-event.js' ),
		array( 'fluent-form-submission' ),
		FIELD_AND_VINE_SITE_VERSION . '-' . (string) filemtime( $path ),
		true
	);
}
add_action( 'wp_footer', 'field_and_vine_enqueue_form_event', 1 );
