<?php
/**
 * Structured data describing the company as a home builder, with its service
 * area and the contact details from Settings → Site details.
 *
 * This is the site's one source of business structured data; The SEO
 * Framework is configured around it.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * The company's structured data, as an array ready for JSON.
 *
 * @return array<string, mixed>
 */
function field_and_vine_business_structured_data() {
	$details = field_and_vine_site_details();

	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'GeneralContractor',
		'@id'         => home_url( '/#business' ),
		'name'        => 'Field and Vine',
		'legalName'   => 'Field and Vine Development Group LLC',
		'description' => 'Custom homes and lake homes in Greater Kalamazoo and along the Southwest Michigan lakeshore.',
		'url'         => home_url( '/' ),
		// From the Business Overview and the Website Overview: Greater
		// Kalamazoo, including its inland lakes, then the Lake Michigan
		// lakeshore in Southwest Michigan.
		'areaServed'  => array(
			array(
				'@type' => 'Place',
				'name'  => 'Greater Kalamazoo, Michigan',
			),
			array(
				'@type' => 'Place',
				'name'  => 'Lake Michigan lakeshore, Southwest Michigan',
			),
		),
	);

	$logo_id = (int) get_option( 'site_logo' );
	$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	if ( $logo ) {
		$data['logo']  = $logo;
		$data['image'] = $logo;
	}

	if ( '' !== $details['phone_url'] ) {
		$data['telephone'] = substr( $details['phone_url'], 4 );
	}
	if ( '' !== $details['email'] ) {
		$data['email'] = $details['email'];
	}

	if ( '' !== $details['address_street'] ) {
		$data['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $details['address_street'],
				'addressLocality' => $details['address_locality'],
				'addressRegion'   => $details['address_region'],
				'postalCode'      => $details['address_postal_code'],
				'addressCountry'  => 'US',
			),
			'strlen'
		);
	}

	if ( '' !== $details['latitude'] && '' !== $details['longitude'] ) {
		$data['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) $details['latitude'],
			'longitude' => (float) $details['longitude'],
		);
	}

	$map = '' !== $details['address_directions_url'] ? $details['address_directions_url'] : $details['coordinates_directions_url'];
	if ( '' !== $map ) {
		$data['hasMap'] = $map;
	}

	if ( ! empty( $details['social_links'] ) ) {
		$data['sameAs'] = array_values( $details['social_links'] );
	}

	return $data;
}

/**
 * Prints the structured data in the head of every public page.
 */
function field_and_vine_print_business_structured_data() {
	wp_print_inline_script_tag(
		wp_json_encode( field_and_vine_business_structured_data(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ),
		array(
			'type' => 'application/ld+json',
			'id'   => 'field-and-vine-business',
		)
	);
}
add_action( 'wp_head', 'field_and_vine_print_business_structured_data', 20 );
