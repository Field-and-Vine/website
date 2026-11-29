<?php
/**
 * The contact form's look. The site's form is a Fluent Forms form set to
 * "Inherit Theme Style", and style.css styles it with the Screen Brand
 * Standards' form fields, buttons and states, so neither of Fluent Forms'
 * own public stylesheets loads: its default visual stylesheet is turned off
 * with its own filter, and its layout stylesheet, whose few rules the form
 * uses are carried in style.css, is taken out before the page prints its
 * styles. The browser's own validation is turned off, so Fluent Forms shows
 * every error. A small script keeps the form's first error in sight below the
 * sticky header.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'fluentform/load_default_public', '__return_false' );

/**
 * Turns off the browser's own validation on every Fluent Forms form. An email
 * field is a native email input, so without this the browser stops a send
 * with a malformed address and shows its own bubble, and Fluent Forms never
 * shows the field's message. Fluent Forms still checks every field in the
 * visitor's browser before sending and again on the server.
 *
 * @param array $attributes The form element's attributes.
 * @return array
 */
function field_and_vine_form_novalidate( $attributes ) {
	if ( is_array( $attributes ) ) {
		$attributes['novalidate'] = 'novalidate';
	}
	return $attributes;
}
add_filter( 'fluentform/form_attributes', 'field_and_vine_form_novalidate' );

/**
 * Takes Fluent Forms' public stylesheets out of the page. A block theme
 * renders the page's content, and so the form, before the head is printed,
 * so the stylesheets are queued by the time the head prints its styles; a
 * form rendered later would print them in the footer, which this also
 * covers.
 */
function field_and_vine_remove_form_styles() {
	foreach ( array( 'fluent-form-styles', 'fluentform-public-default' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_print_styles', 'field_and_vine_remove_form_styles', 100 );
add_action( 'wp_print_footer_scripts', 'field_and_vine_remove_form_styles', 1 );

/**
 * Loads the form script on pages that show a form. Fluent Forms queues its
 * submission script only when it renders a form, and by the footer every
 * form on the page has rendered.
 */
function field_and_vine_enqueue_form_script() {
	if ( ! wp_script_is( 'fluent-form-submission', 'enqueued' ) ) {
		return;
	}

	wp_enqueue_script(
		'field-and-vine-form',
		get_theme_file_uri( 'assets/js/form.js' ),
		array( 'jquery', 'fluent-form-submission' ),
		field_and_vine_theme_version() . '-' . (string) filemtime( get_theme_file_path( 'assets/js/form.js' ) ),
		true
	);
}
add_action( 'wp_footer', 'field_and_vine_enqueue_form_script', 1 );
