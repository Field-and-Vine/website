<?php
/**
 * The Google Analytics tag, output on Production only, with the measurement
 * ID an administrator sets under Settings → Site details. Development, and
 * any site that is not Production, outputs nothing.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints the tag in the page head on Production when a valid ID is set.
 */
function field_and_vine_print_analytics_tag() {
	if ( ! field_and_vine_site_is_production() ) {
		return;
	}

	$id = (string) get_option( FIELD_AND_VINE_ANALYTICS_OPTION, '' );
	if ( ! preg_match( '/^G-[A-Z0-9]{4,20}$/', $id ) ) {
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
