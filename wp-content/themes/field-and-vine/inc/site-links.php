<?php
/**
 * The company's contact details as the design shows them: the phone number
 * and email address as links, the office address on two lines, on its own or
 * as a link to directions, the directions link, the map coordinates, the
 * license line and the copyright.
 *
 * They are built from the site plugin's Settings → Site details when each
 * page is shown, so the repository never carries them and a change there
 * reaches every page. Blocks show them through the block binding source
 * "field-and-vine/site-links", with the key as "key", such as
 * {"key":"phone_link"}. A block whose detail is not set is left out.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * The keys the binding source offers, with their labels for the editor.
 *
 * @return array<string, string>
 */
function field_and_vine_site_link_keys() {
	return array(
		'phone_link'       => __( 'Phone number, as a link', 'field-and-vine' ),
		'email_link'       => __( 'Email address, as a link', 'field-and-vine' ),
		'address_lines'    => __( 'Office address, on two lines', 'field-and-vine' ),
		'address_link'     => __( 'Office address, on two lines, linking to directions', 'field-and-vine' ),
		'directions_link'  => __( 'Directions link', 'field-and-vine' ),
		'coordinates'      => __( 'Map coordinates', 'field-and-vine' ),
		'license_line'     => __( 'Builder\'s license line', 'field-and-vine' ),
		'copyright'        => __( 'Copyright line with the current year', 'field-and-vine' ),
	);
}

/**
 * One site link or line as HTML, or an empty string when its details are not
 * set or the site plugin is not loaded.
 *
 * @param string $key Key from field_and_vine_site_link_keys().
 * @return string
 */
function field_and_vine_site_link( $key ) {
	if ( 'copyright' === $key ) {
		return sprintf(
			/* translators: %s: the current year. */
			esc_html__( '© %s Field and Vine Development Group LLC', 'field-and-vine' ),
			esc_html( wp_date( 'Y' ) )
		);
	}

	if ( ! function_exists( 'field_and_vine_site_details' ) ) {
		return '';
	}
	$details = field_and_vine_site_details();

	switch ( $key ) {
		case 'phone_link':
			return field_and_vine_site_link_html( $details['phone_url'], $details['phone'] );

		case 'email_link':
			return field_and_vine_site_link_html( $details['email_url'], $details['email'] );

		case 'address_lines':
			return field_and_vine_address_lines( $details );

		case 'address_link':
			$lines = field_and_vine_address_lines( $details );
			if ( '' === $lines || '' === (string) $details['address_directions_url'] ) {
				return $lines;
			}
			return sprintf(
				'<a href="%1$s" rel="noopener">%2$s</a>',
				esc_url( $details['address_directions_url'] ),
				$lines
			);

		case 'directions_link':
			return field_and_vine_site_link_html( $details['address_directions_url'], __( 'Directions', 'field-and-vine' ), true );

		case 'coordinates':
			return esc_html( $details['coordinates'] );

		case 'license_line':
			if ( '' === $details['license_number'] ) {
				return '';
			}
			/* translators: %s: the builder's license number. */
			return esc_html( sprintf( __( 'Builder\'s license #%s', 'field-and-vine' ), $details['license_number'] ) );
	}

	return '';
}

/**
 * The office address on two lines, the street and then the city, state and
 * ZIP code, escaped and joined by a line break; empty when none is set.
 *
 * @param array $details Site details from field_and_vine_site_details().
 * @return string
 */
function field_and_vine_address_lines( $details ) {
	$second = trim( implode( ', ', array_filter( array( $details['address_locality'], trim( $details['address_region'] . ' ' . $details['address_postal_code'] ) ), 'strlen' ) ) );
	$lines  = array_filter( array( esc_html( $details['address_street'] ), esc_html( $second ) ), 'strlen' );
	return implode( '<br>', $lines );
}

/**
 * A link, or an empty string when either part is missing.
 *
 * @param string $url      Address.
 * @param string $text     Link text.
 * @param bool   $external Whether the link opens another site, such as a map.
 * @return string
 */
function field_and_vine_site_link_html( $url, $text, $external = false ) {
	if ( '' === (string) $url || '' === (string) $text ) {
		return '';
	}
	$protocols = array( 'http', 'https', 'tel', 'mailto' );
	return sprintf(
		'<a href="%1$s"%2$s>%3$s</a>',
		esc_url( $url, $protocols ),
		$external ? ' rel="noopener"' : '',
		esc_html( $text )
	);
}

/**
 * Registers the binding source.
 */
function field_and_vine_register_site_links_binding() {
	register_block_bindings_source(
		'field-and-vine/site-links',
		array(
			'label'              => __( 'Field and Vine site details', 'field-and-vine' ),
			'get_value_callback' => function ( $source_args ) {
				$key = isset( $source_args['key'] ) ? (string) $source_args['key'] : '';
				return field_and_vine_site_link( $key );
			},
		)
	);
}
add_action( 'init', 'field_and_vine_register_site_links_binding' );

/**
 * Shows the same details in the editor, so a pattern reads there as it does
 * on the site. They are the public details every page already shows.
 */
function field_and_vine_enqueue_site_links_editor() {
	$path = get_parent_theme_file_path( 'assets/js/editor.js' );
	wp_enqueue_script(
		'field-and-vine-editor',
		get_parent_theme_file_uri( 'assets/js/editor.js' ),
		array( 'wp-blocks', 'wp-dom-ready' ),
		field_and_vine_theme_version() . '-' . (string) filemtime( $path ),
		true
	);

	$values = array();
	foreach ( array_keys( field_and_vine_site_link_keys() ) as $key ) {
		$values[ $key ] = wp_strip_all_tags( str_replace( '<br>', ' · ', field_and_vine_site_link( $key ) ) );
	}
	wp_add_inline_script(
		'field-and-vine-editor',
		'window.fieldAndVineSiteLinks = ' . wp_json_encode(
			array(
				'label'  => __( 'Field and Vine site details', 'field-and-vine' ),
				'labels' => field_and_vine_site_link_keys(),
				'values' => $values,
				'empty'  => __( 'Not set in Settings → Site details', 'field-and-vine' ),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'field_and_vine_enqueue_site_links_editor' );
