<?php
/**
 * The company's site details and the Google Analytics measurement ID, set by
 * an administrator under Settings → Site details and read by the theme.
 *
 * The public repository never carries contact details, so they live here in
 * WordPress. The theme reads them with field_and_vine_site_detail() or the
 * block binding source "field-and-vine/site-details".
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

const FIELD_AND_VINE_SITE_DETAILS_OPTION = 'field_and_vine_site_details';
const FIELD_AND_VINE_ANALYTICS_OPTION    = 'field_and_vine_analytics_measurement_id';

/**
 * The details an administrator sets, in the order the settings page shows them.
 *
 * @return array<string, array{label: string, type: string, section: string, description?: string}>
 */
function field_and_vine_site_detail_fields() {
	return array(
		'address_street'           => array(
			'label'   => __( 'Street address', 'field-and-vine' ),
			'type'    => 'text',
			'section' => 'office',
		),
		'address_locality'         => array(
			'label'   => __( 'City', 'field-and-vine' ),
			'type'    => 'text',
			'section' => 'office',
		),
		'address_region'           => array(
			'label'       => __( 'State', 'field-and-vine' ),
			'type'        => 'text',
			'section'     => 'office',
			'description' => __( 'Two-letter abbreviation, such as MI.', 'field-and-vine' ),
		),
		'address_postal_code'      => array(
			'label'   => __( 'ZIP code', 'field-and-vine' ),
			'type'    => 'text',
			'section' => 'office',
		),
		'address_directions_url'   => array(
			'label'       => __( 'Directions link', 'field-and-vine' ),
			'type'        => 'url',
			'section'     => 'office',
			'description' => __( 'Where the Contact page\'s "Directions" link and the footer\'s address link go.', 'field-and-vine' ),
		),
		'phone'                    => array(
			'label'       => __( 'Phone number', 'field-and-vine' ),
			'type'        => 'text',
			'section'     => 'office',
			'description' => __( 'As the site shows it, such as 555-555-0100.', 'field-and-vine' ),
		),
		'email'                    => array(
			'label'   => __( 'Email address', 'field-and-vine' ),
			'type'    => 'email',
			'section' => 'office',
		),
		'license_number'           => array(
			'label'       => __( 'Builder\'s license number', 'field-and-vine' ),
			'type'        => 'text',
			'section'     => 'office',
			'description' => __( 'The number only; the footer adds "Builder\'s license #".', 'field-and-vine' ),
		),
		'latitude'                 => array(
			'label'       => __( 'Office latitude', 'field-and-vine' ),
			'type'        => 'latitude',
			'section'     => 'map',
			'description' => __( 'Decimal degrees, north positive, such as 42.1234.', 'field-and-vine' ),
		),
		'longitude'                => array(
			'label'       => __( 'Office longitude', 'field-and-vine' ),
			'type'        => 'longitude',
			'section'     => 'map',
			'description' => __( 'Decimal degrees, west negative, such as -85.1234.', 'field-and-vine' ),
		),
		'coordinates_directions_url' => array(
			'label'       => __( 'Coordinates directions link', 'field-and-vine' ),
			'type'        => 'url',
			'section'     => 'map',
			'description' => __( 'The map link the structured data gives when the office has no directions link. The footer shows the coordinates as plain text.', 'field-and-vine' ),
		),
		'listing_links'            => array(
			'label'       => __( 'Business Profile and listings', 'field-and-vine' ),
			'type'        => 'url_list',
			'section'     => 'listings',
			'description' => __( 'One address per line, each starting with https://: the Google Business Profile and each listing that carries the business details exactly. Add a listing once it is corrected and remove one that is closed. They appear in the structured data only, not in the footer.', 'field-and-vine' ),
		),
		'social_links'             => array(
			'label'       => __( 'Social links', 'field-and-vine' ),
			'type'        => 'url_list',
			'section'     => 'social',
			'description' => __( 'One profile address per line, each starting with https://. Leave empty until the site has social profiles. They show in the footer and in the structured data.', 'field-and-vine' ),
		),
	);
}

/**
 * Sanitizes the site details an administrator saves.
 *
 * @param mixed $input Submitted values.
 * @return array<string, string|string[]>
 */
function field_and_vine_sanitize_site_details( $input ) {
	$input  = is_array( $input ) ? $input : array();
	$output = array();

	foreach ( field_and_vine_site_detail_fields() as $key => $field ) {
		$value = isset( $input[ $key ] ) ? $input[ $key ] : '';

		switch ( $field['type'] ) {
			case 'url_list':
				$lines = is_array( $value ) ? $value : preg_split( '/\R/', (string) $value );
				$urls  = array();
				foreach ( $lines as $line ) {
					$url = field_and_vine_sanitize_site_url( $line );
					if ( '' !== $url ) {
						$urls[] = $url;
					} elseif ( '' !== trim( (string) $line ) ) {
						field_and_vine_site_details_error( $key, $field['label'] );
					}
				}
				$output[ $key ] = array_values( array_unique( $urls ) );
				break;

			case 'url':
				$output[ $key ] = field_and_vine_sanitize_site_url( $value );
				if ( '' === $output[ $key ] && '' !== trim( (string) $value ) ) {
					field_and_vine_site_details_error( $key, $field['label'] );
				}
				break;

			case 'email':
				$email          = sanitize_email( (string) $value );
				$output[ $key ] = is_email( $email ) ? $email : '';
				if ( '' === $output[ $key ] && '' !== trim( (string) $value ) ) {
					field_and_vine_site_details_error( $key, $field['label'] );
				}
				break;

			case 'latitude':
			case 'longitude':
				$number = trim( (string) $value );
				$limit  = 'latitude' === $field['type'] ? 90 : 180;
				$valid  = (bool) preg_match( '/^-?\d{1,3}(\.\d+)?$/', $number ) && abs( (float) $number ) <= $limit;
				$output[ $key ] = $valid ? $number : '';
				if ( ! $valid && '' !== $number ) {
					field_and_vine_site_details_error( $key, $field['label'] );
				}
				break;

			default:
				$output[ $key ] = sanitize_text_field( (string) $value );
		}
	}

	return $output;
}

/**
 * Keeps an http or https address, or returns an empty string.
 *
 * @param mixed $value Submitted address.
 * @return string
 */
function field_and_vine_sanitize_site_url( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value || ! preg_match( '#^https?://#i', $value ) ) {
		return '';
	}
	return (string) esc_url_raw( $value, array( 'http', 'https' ) );
}

/**
 * Tells the administrator that a value was not saved.
 *
 * @param string $key   Field key.
 * @param string $label Field label.
 */
function field_and_vine_site_details_error( $key, $label ) {
	// The settings screen shows these; other saves, such as WP-CLI's, have none.
	if ( ! function_exists( 'add_settings_error' ) ) {
		return;
	}
	add_settings_error(
		FIELD_AND_VINE_SITE_DETAILS_OPTION,
		'field-and-vine-' . $key,
		/* translators: %s: field label. */
		sprintf( __( '%s was not saved because it is not in the expected form.', 'field-and-vine' ), $label )
	);
}

/**
 * Keeps a Google Analytics measurement ID, such as G-ABC123XYZ, or an empty
 * string.
 *
 * @param mixed $value Submitted ID.
 * @return string
 */
function field_and_vine_sanitize_measurement_id( $value ) {
	$value = strtoupper( trim( (string) $value ) );
	if ( '' === $value || preg_match( '/^G-[A-Z0-9]{4,20}$/', $value ) ) {
		return $value;
	}
	if ( ! function_exists( 'add_settings_error' ) ) {
		return (string) get_option( FIELD_AND_VINE_ANALYTICS_OPTION, '' );
	}
	add_settings_error(
		FIELD_AND_VINE_ANALYTICS_OPTION,
		'field-and-vine-measurement-id',
		__( 'The measurement ID was not saved. It starts with G- followed by letters and numbers.', 'field-and-vine' )
	);
	return (string) get_option( FIELD_AND_VINE_ANALYTICS_OPTION, '' );
}

/**
 * Registers the two settings.
 */
function field_and_vine_register_site_settings() {
	register_setting(
		'field_and_vine_site',
		FIELD_AND_VINE_SITE_DETAILS_OPTION,
		array(
			'type'              => 'object',
			'description'       => __( 'The company\'s contact details and links for the site.', 'field-and-vine' ),
			'sanitize_callback' => 'field_and_vine_sanitize_site_details',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);

	register_setting(
		'field_and_vine_site',
		FIELD_AND_VINE_ANALYTICS_OPTION,
		array(
			'type'              => 'string',
			'description'       => __( 'The Google Analytics measurement ID, output on Production only.', 'field-and-vine' ),
			'sanitize_callback' => 'field_and_vine_sanitize_measurement_id',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'field_and_vine_register_site_settings' );

/**
 * Adds Settings → Site details for administrators.
 */
function field_and_vine_add_site_details_page() {
	add_options_page(
		__( 'Site details', 'field-and-vine' ),
		__( 'Site details', 'field-and-vine' ),
		'manage_options',
		'field-and-vine-site-details',
		'field_and_vine_render_site_details_page'
	);

	$page     = 'field-and-vine-site-details';
	$sections = array(
		'office' => array( __( 'Office and contact', 'field-and-vine' ), __( 'Shown in the footer, on Contact and in the company\'s structured data.', 'field-and-vine' ) ),
		'map'    => array( __( 'Map coordinates', 'field-and-vine' ), __( 'Shown in the footer\'s bottom line, linking to directions.', 'field-and-vine' ) ),
		'listings' => array( __( 'Business Profile and listings', 'field-and-vine' ), __( 'Tell Google that these pages describe the same business as this site.', 'field-and-vine' ) ),
		'social' => array( __( 'Social links', 'field-and-vine' ), '' ),
	);

	foreach ( $sections as $id => $section ) {
		$description = $section[1];
		add_settings_section(
			'field_and_vine_' . $id,
			$section[0],
			function () use ( $description ) {
				if ( '' !== $description ) {
					echo '<p>' . esc_html( $description ) . '</p>';
				}
			},
			$page
		);
	}

	foreach ( field_and_vine_site_detail_fields() as $key => $field ) {
		add_settings_field(
			'field_and_vine_' . $key,
			esc_html( $field['label'] ),
			'field_and_vine_render_site_detail_field',
			$page,
			'field_and_vine_' . $field['section'],
			array(
				'key'       => $key,
				'field'     => $field,
				'label_for' => 'field-and-vine-' . $key,
			)
		);
	}

	add_settings_section(
		'field_and_vine_analytics',
		__( 'Google Analytics', 'field-and-vine' ),
		function () {
			echo '<p>' . esc_html__( 'The tag is output on Production only. Development outputs nothing, whatever is set here.', 'field-and-vine' ) . '</p>';
		},
		$page
	);

	add_settings_field(
		'field_and_vine_measurement_id',
		esc_html__( 'Measurement ID', 'field-and-vine' ),
		function () {
			printf(
				'<input type="text" class="regular-text code" id="field-and-vine-measurement-id" name="%1$s" value="%2$s" placeholder="G-XXXXXXXXXX" />',
				esc_attr( FIELD_AND_VINE_ANALYTICS_OPTION ),
				esc_attr( (string) get_option( FIELD_AND_VINE_ANALYTICS_OPTION, '' ) )
			);
		},
		$page,
		'field_and_vine_analytics',
		array( 'label_for' => 'field-and-vine-measurement-id' )
	);
}
add_action( 'admin_menu', 'field_and_vine_add_site_details_page' );

/**
 * Renders one site detail's input.
 *
 * @param array $args Field arguments.
 */
function field_and_vine_render_site_detail_field( $args ) {
	$key     = $args['key'];
	$field   = $args['field'];
	$details = field_and_vine_stored_site_details();
	$value   = isset( $details[ $key ] ) ? $details[ $key ] : '';
	$name    = FIELD_AND_VINE_SITE_DETAILS_OPTION . '[' . $key . ']';
	$id      = 'field-and-vine-' . $key;

	if ( 'url_list' === $field['type'] ) {
		printf(
			'<textarea class="large-text code" rows="4" id="%1$s" name="%2$s">%3$s</textarea>',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_textarea( implode( "\n", (array) $value ) )
		);
	} else {
		$types = array(
			'url'   => 'url',
			'email' => 'email',
		);
		printf(
			'<input type="%1$s" class="regular-text" id="%2$s" name="%3$s" value="%4$s" />',
			esc_attr( isset( $types[ $field['type'] ] ) ? $types[ $field['type'] ] : 'text' ),
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( (string) $value )
		);
	}

	if ( ! empty( $field['description'] ) ) {
		echo '<p class="description">' . esc_html( $field['description'] ) . '</p>';
	}
}

/**
 * Renders Settings → Site details.
 */
function field_and_vine_render_site_details_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'field_and_vine_site' );
			do_settings_sections( 'field-and-vine-site-details' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * The stored details, with every key present.
 *
 * @return array<string, string|string[]>
 */
function field_and_vine_stored_site_details() {
	$stored  = get_option( FIELD_AND_VINE_SITE_DETAILS_OPTION, array() );
	$stored  = is_array( $stored ) ? $stored : array();
	$details = array();
	foreach ( field_and_vine_site_detail_fields() as $key => $field ) {
		$empty           = 'url_list' === $field['type'] ? array() : '';
		$details[ $key ] = isset( $stored[ $key ] ) ? $stored[ $key ] : $empty;
	}
	return $details;
}

/**
 * Every site detail, with the forms the theme shows built from them:
 *
 * - address: the office address on one line;
 * - phone_url: a tel: link for the phone number;
 * - email_url: a mailto: link for the email address;
 * - coordinates: the map coordinates as the footer shows them, such as
 *   "42.1234° N, 85.1234° W".
 *
 * @return array<string, string|string[]>
 */
function field_and_vine_site_details() {
	$details = field_and_vine_stored_site_details();

	$region_line        = trim( $details['address_region'] . ' ' . $details['address_postal_code'] );
	$details['address'] = implode( ', ', array_filter( array( $details['address_street'], $details['address_locality'], $region_line ), 'strlen' ) );

	$digits = preg_replace( '/\D/', '', $details['phone'] );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	$details['phone_url'] = '' !== $digits ? 'tel:+' . $digits : '';
	$details['email_url'] = '' !== $details['email'] ? 'mailto:' . $details['email'] : '';

	$details['coordinates'] = '';
	if ( '' !== $details['latitude'] && '' !== $details['longitude'] ) {
		$details['coordinates'] = sprintf(
			'%1$s° %2$s, %3$s° %4$s',
			ltrim( $details['latitude'], '-' ),
			'-' === substr( $details['latitude'], 0, 1 ) ? 'S' : 'N',
			ltrim( $details['longitude'], '-' ),
			'-' === substr( $details['longitude'], 0, 1 ) ? 'W' : 'E'
		);
	}

	return $details;
}

/**
 * One site detail, or an empty string when it is not set. Social links come
 * back as a list of addresses.
 *
 * @param string $key Detail key, such as "phone" or "address".
 * @return string|string[]
 */
function field_and_vine_site_detail( $key ) {
	$details = field_and_vine_site_details();
	return isset( $details[ $key ] ) ? $details[ $key ] : '';
}

/**
 * Lets the theme's blocks show a site detail through the block binding
 * source "field-and-vine/site-details", with the detail's key as "key".
 */
function field_and_vine_register_site_details_binding() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'field-and-vine/site-details',
		array(
			'label'              => __( 'Site details', 'field-and-vine' ),
			'get_value_callback' => function ( $source_args ) {
				$key   = isset( $source_args['key'] ) ? (string) $source_args['key'] : '';
				$value = 'social_links' === $key ? '' : field_and_vine_site_detail( $key );
				return is_string( $value ) ? $value : '';
			},
		)
	);
}
add_action( 'init', 'field_and_vine_register_site_details_binding' );
