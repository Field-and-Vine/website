<?php
/**
 * The Google Analytics tag, output on Production only, with the measurement
 * ID an administrator sets under Settings → Site details. Development, and
 * any site that is not Production, outputs nothing.
 *
 * The page head sets up gtag() and queues the page view, so the page view,
 * and any event the page sends before Google's script arrives, waits in the
 * data layer from the first moment. Google's script itself is added only once
 * the page has finished loading, at the browser's next idle moment and at most
 * two seconds later, so its download and its work don't compete with the
 * page's first render. It then sends what is queued. A visit that leaves
 * before the page has finished loading isn't counted.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints the tag in the page head on Production when a valid ID is set: the
 * queued configuration, and a loader that adds Google's script after the page
 * has loaded.
 */
function field_and_vine_print_analytics_tag() {
	if ( ! field_and_vine_site_is_production() ) {
		return;
	}

	$id = (string) get_option( FIELD_AND_VINE_ANALYTICS_OPTION, '' );
	if ( ! preg_match( '/^G-[A-Z0-9]{4,20}$/', $id ) ) {
		return;
	}

	$src = 'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $id );
	wp_print_inline_script_tag(
		'window.dataLayer = window.dataLayer || [];' .
		'function gtag(){dataLayer.push(arguments);}' .
		"gtag('js', new Date());" .
		'gtag(\'config\', ' . wp_json_encode( $id ) . ');' .
		'(function(){' .
		'function load(){var s=document.createElement(\'script\');s.async=true;s.src=' . wp_json_encode( $src ) . ';document.head.appendChild(s);}' .
		'function idle(){if(\'requestIdleCallback\' in window){requestIdleCallback(load,{timeout:2000});}else{setTimeout(load,1);}}' .
		'if(document.readyState===\'complete\'){idle();}else{window.addEventListener(\'load\',idle,{once:true});}' .
		'})();'
	);
}
add_action( 'wp_head', 'field_and_vine_print_analytics_tag', 5 );
