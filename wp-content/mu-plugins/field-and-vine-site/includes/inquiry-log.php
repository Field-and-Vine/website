<?php
/**
 * Sends each contact form submission to the Inquiry Log, the company's record
 * of submissions kept to measure the website. The log is a Google Sheet that
 * a company Apps Script web app fills, one row per request.
 *
 * A request carries only the log's fields and the environment the submission
 * was made on: the day it was received, what the visitor is planning, how they
 * heard about us, the page they came from, where they'd like to build and
 * whether the spam hold held it. The name, email address, phone number and
 * message stay in the form's entry and its notification.
 *
 * The request goes out after the submission is saved and the visitor has their
 * answer, so the form never waits on it, and the form's notification goes out
 * whether or not the web app answers. A request is repeated only when nothing
 * can have been written: the web app answered busy, or wasn't reached.
 *
 * An administrator sets the web app's address and key under Settings → Site
 * details, on each environment. The environment is worked out here, so both
 * environments hold the same address and key and a copy between them changes
 * nothing.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

const FIELD_AND_VINE_INQUIRY_LOG_URL_OPTION = 'field_and_vine_inquiry_log_web_app_url';
const FIELD_AND_VINE_INQUIRY_LOG_KEY_OPTION = 'field_and_vine_inquiry_log_key';
const FIELD_AND_VINE_INQUIRY_LOG_SEND       = 'field_and_vine_inquiry_log_send';
const FIELD_AND_VINE_INQUIRY_LOG_MAX_TEXT   = 1000;

/**
 * The form field the log's "What they're planning" is read from, for the
 * form's "What are you planning?" question once it is added.
 */
const FIELD_AND_VINE_INQUIRY_LOG_PLANNING_FIELD = 'planning';

/**
 * Minutes to wait before each repeat of a request that wasn't reached or was
 * answered busy.
 *
 * @return int[]
 */
function field_and_vine_inquiry_log_retry_minutes() {
	return array( 5, 30, 120 );
}

/**
 * The web app's address and key, each an empty string when not set.
 *
 * @return array{url: string, key: string}
 */
function field_and_vine_inquiry_log_settings() {
	return array(
		'url' => (string) get_option( FIELD_AND_VINE_INQUIRY_LOG_URL_OPTION, '' ),
		'key' => (string) get_option( FIELD_AND_VINE_INQUIRY_LOG_KEY_OPTION, '' ),
	);
}

/**
 * Writes a line to the PHP error log, never with the key or a visitor's answer.
 *
 * @param string $message What happened.
 */
function field_and_vine_inquiry_log_note( $message ) {
	error_log( 'Field and Vine Site, Inquiry Log: ' . $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
}

/**
 * Whether a form is the contact form: the form with the "How did you hear
 * about us?" field, heard_about.
 *
 * @param array  $data The submission's fields, by name.
 * @param object $form The Fluent Forms form.
 * @return bool
 */
function field_and_vine_inquiry_log_is_contact_form( $data, $form ) {
	if ( is_object( $form ) && class_exists( '\FluentForm\App\Modules\Form\FormFieldsParser' ) ) {
		$inputs = \FluentForm\App\Modules\Form\FormFieldsParser::getInputs( $form );
		return is_array( $inputs ) && isset( $inputs['heard_about'] );
	}
	return is_array( $data ) && array_key_exists( 'heard_about', $data );
}

/**
 * One answer as text: a list joined with commas, trimmed, and cut to the
 * length the web app takes, which it counts as JavaScript does.
 *
 * @param mixed $value The submitted value.
 * @return string
 */
function field_and_vine_inquiry_log_text( $value ) {
	if ( is_array( $value ) ) {
		$value = implode( ', ', array_filter( $value, 'is_scalar' ) );
	}
	$text = trim( is_scalar( $value ) ? (string) $value : '' );
	if ( '' === $text || ! function_exists( 'mb_substr' ) ) {
		return substr( $text, 0, FIELD_AND_VINE_INQUIRY_LOG_MAX_TEXT );
	}

	$text = mb_substr( $text, 0, FIELD_AND_VINE_INQUIRY_LOG_MAX_TEXT, 'UTF-8' );
	// A character outside the Basic Multilingual Plane, such as an emoji, counts twice there.
	while ( strlen( (string) mb_convert_encoding( $text, 'UTF-16LE', 'UTF-8' ) ) / 2 > FIELD_AND_VINE_INQUIRY_LOG_MAX_TEXT ) {
		$text = mb_substr( $text, 0, -1, 'UTF-8' );
	}
	return $text;
}

/**
 * The site's own page in an address, as a path such as /our-work/, or an
 * empty string for an address on another site. The query and fragment are
 * left out, since they can carry a visitor's details.
 *
 * @param mixed $address A full address.
 * @return string
 */
function field_and_vine_inquiry_log_site_page( $address ) {
	$parts = wp_parse_url( trim( is_scalar( $address ) ? (string) $address : '' ) );
	$home  = wp_parse_url( home_url( '/' ) );
	if ( ! is_array( $parts ) || empty( $parts['host'] ) || ! is_array( $home ) || empty( $home['host'] ) ) {
		return '';
	}

	$host      = strtolower( $parts['host'] );
	$home_host = preg_replace( '/^www\./', '', strtolower( $home['host'] ) );
	if ( $host !== $home_host && $host !== 'www.' . $home_host ) {
		return '';
	}

	$path = isset( $parts['path'] ) && '' !== $parts['path'] ? $parts['path'] : '/';
	return field_and_vine_inquiry_log_text( $path );
}

/**
 * What one submission sends, without the key: only the Inquiry Log's fields
 * and the environment, as the web app's request sets them.
 *
 * Page they came from is the site's page the visitor reached the form from,
 * from the Previous page field; when the visitor came from another site or
 * straight to the form, it is the page the form is on, from the Sent from
 * field.
 *
 * @param array  $data The submission's fields, by name.
 * @param object $form The Fluent Forms form.
 * @return array
 */
function field_and_vine_inquiry_log_request( $data, $form ) {
	$data  = is_array( $data ) ? $data : array();
	$value = function ( $name ) use ( $data ) {
		return isset( $data[ $name ] ) ? $data[ $name ] : '';
	};

	$page = field_and_vine_inquiry_log_site_page( $value( 'previous_page' ) );
	if ( '' === $page ) {
		$page = field_and_vine_inquiry_log_site_page( $value( 'sent_from' ) );
	}

	return array(
		'environment'        => field_and_vine_site_is_production() ? 'production' : 'development',
		'dateReceived'       => wp_date( 'Y-m-d', time(), new DateTimeZone( 'America/New_York' ) ),
		'planning'           => field_and_vine_inquiry_log_text( $value( FIELD_AND_VINE_INQUIRY_LOG_PLANNING_FIELD ) ),
		'heardAbout'         => field_and_vine_inquiry_log_text( $value( 'heard_about' ) ),
		'pageCameFrom'       => $page,
		'buildWhere'         => field_and_vine_inquiry_log_text( $value( 'build_location' ) ),
		'heldAsPossibleSpam' => field_and_vine_form_has_link( $data, $form ),
	);
}

/**
 * Takes the contact form's submission once it is saved, after the spam hold
 * has run and before the notifications, and sends it when the request ends.
 *
 * @param int    $insert_id The entry's ID.
 * @param array  $form_data The submission's fields, by name.
 * @param object $form      The Fluent Forms form.
 */
function field_and_vine_inquiry_log_queue( $insert_id, $form_data, $form ) {
	if ( ! field_and_vine_inquiry_log_is_contact_form( $form_data, $form ) ) {
		return;
	}

	$settings = field_and_vine_inquiry_log_settings();
	if ( '' === $settings['url'] || '' === $settings['key'] ) {
		field_and_vine_inquiry_log_note( 'a contact form submission was not sent, because the web app address or key is not set under Settings → Site details.' );
		return;
	}

	$GLOBALS['field_and_vine_inquiry_log_queue'][] = field_and_vine_inquiry_log_request( $form_data, $form );
	if ( ! has_action( 'shutdown', 'field_and_vine_inquiry_log_send_queued' ) ) {
		add_action( 'shutdown', 'field_and_vine_inquiry_log_send_queued', 20 );
	}
}
add_action( 'fluentform/submission_inserted', 'field_and_vine_inquiry_log_queue', 6, 3 );

/**
 * Sends the queued submissions once the visitor's answer has gone out. Under
 * PHP-FPM, as on WP Engine, the answer is finished first; anywhere else the
 * submissions are handed to WP-Cron, which sends them in a later request.
 */
function field_and_vine_inquiry_log_send_queued() {
	$queue = isset( $GLOBALS['field_and_vine_inquiry_log_queue'] ) ? (array) $GLOBALS['field_and_vine_inquiry_log_queue'] : array();
	$GLOBALS['field_and_vine_inquiry_log_queue'] = array();
	if ( ! $queue ) {
		return;
	}

	if ( ! function_exists( 'fastcgi_finish_request' ) ) {
		foreach ( $queue as $request ) {
			wp_schedule_single_event( time(), FIELD_AND_VINE_INQUIRY_LOG_SEND, array( $request, 0, wp_generate_uuid4() ) );
		}
		return;
	}

	// WordPress has flushed its own output buffers by now; this flushes any left that can be.
	for ( $level = ob_get_level(); $level > 0; $level-- ) {
		$status = ob_get_status();
		if ( empty( $status['flags'] ) || ! ( $status['flags'] & PHP_OUTPUT_HANDLER_REMOVABLE ) || ! ob_end_flush() ) {
			break;
		}
	}
	fastcgi_finish_request();

	foreach ( $queue as $request ) {
		field_and_vine_inquiry_log_send( $request, 0 );
	}
}

/**
 * Sends one submission and, when nothing can have been written, schedules it
 * again: after the web app answered busy, or when it wasn't reached.
 *
 * @param array $request The submission, without the key.
 * @param int   $attempt How many sends came before this one.
 */
function field_and_vine_inquiry_log_send( $request, $attempt = 0 ) {
	$settings = field_and_vine_inquiry_log_settings();
	if ( ! is_array( $request ) ) {
		return;
	}
	if ( '' === $settings['url'] || '' === $settings['key'] ) {
		field_and_vine_inquiry_log_note( 'a contact form submission was not sent, because the web app address or key is not set under Settings → Site details.' );
		return;
	}

	$result = field_and_vine_inquiry_log_post( $settings['url'], array_merge( array( 'key' => $settings['key'] ), $request ) );
	if ( 'repeat' !== $result ) {
		return;
	}

	$delays  = field_and_vine_inquiry_log_retry_minutes();
	$attempt = (int) $attempt;
	if ( $attempt < count( $delays ) ) {
		wp_schedule_single_event( time() + $delays[ $attempt ] * MINUTE_IN_SECONDS, FIELD_AND_VINE_INQUIRY_LOG_SEND, array( $request, $attempt + 1, wp_generate_uuid4() ) );
	} else {
		field_and_vine_inquiry_log_note( 'a contact form submission was not sent after ' . ( $attempt + 1 ) . ' tries.' );
	}
}
add_action( FIELD_AND_VINE_INQUIRY_LOG_SEND, 'field_and_vine_inquiry_log_send', 10, 2 );

/**
 * Whether a failed request never reached the web app: the address couldn't be
 * found, the connection couldn't be made or its encryption couldn't be set up.
 * A request that timed out after connecting may have been written, so it
 * doesn't count.
 *
 * @param WP_Error $error The failure.
 * @return bool
 */
function field_and_vine_inquiry_log_unreached( $error ) {
	$message = is_wp_error( $error ) ? $error->get_error_message() : '';
	return (bool) preg_match( '/cURL error (?:(?:5|6|7|35|60):|28: (?:Connection timed out|Resolving timed out|Failed to connect))/i', $message );
}

/**
 * Posts one request to the web app. Apps Script runs the request and answers
 * with a redirect to its result, which is read with a GET; WordPress would
 * repeat the POST there, so the redirect is followed here.
 *
 * @param string $url  The web app's address.
 * @param array  $body The request, with the key.
 * @return string "added", "refused", "unknown" or "repeat".
 */
function field_and_vine_inquiry_log_post( $url, $body ) {
	$response = wp_remote_post(
		$url,
		array(
			'timeout'     => 40,
			'redirection' => 0,
			'headers'     => array( 'Content-Type' => 'application/json' ),
			'body'        => wp_json_encode( $body ),
		)
	);
	if ( is_wp_error( $response ) ) {
		if ( field_and_vine_inquiry_log_unreached( $response ) ) {
			field_and_vine_inquiry_log_note( 'the web app was not reached; the submission will be sent again.' );
			return 'repeat';
		}
		field_and_vine_inquiry_log_note( 'the web app did not answer, so the submission may not have been added; it is not sent again.' );
		return 'unknown';
	}

	$code     = (int) wp_remote_retrieve_response_code( $response );
	$location = (string) wp_remote_retrieve_header( $response, 'location' );
	if ( $code >= 300 && $code < 400 ) {
		if ( 0 !== strpos( $location, 'https://' ) ) {
			field_and_vine_inquiry_log_note( 'the web app answered with a redirect that could not be followed (HTTP ' . $code . '); the submission is not sent again.' );
			return 'unknown';
		}
		$response = wp_remote_get( $location, array( 'timeout' => 15 ) );
		if ( is_wp_error( $response ) ) {
			field_and_vine_inquiry_log_note( 'the web app\'s answer could not be read, so the submission may not have been added; it is not sent again.' );
			return 'unknown';
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
	}

	$answer = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( 200 !== $code || ! is_array( $answer ) || ! isset( $answer['ok'] ) ) {
		field_and_vine_inquiry_log_note( 'the web app\'s answer was not one it gives (HTTP ' . $code . '), so the submission may not have been added; it is not sent again.' );
		return 'unknown';
	}
	if ( true === $answer['ok'] ) {
		return 'added';
	}

	$error = isset( $answer['error'] ) && is_string( $answer['error'] ) ? sanitize_key( $answer['error'] ) : '';
	if ( 'busy' === $error ) {
		field_and_vine_inquiry_log_note( 'the web app was busy; the submission will be sent again.' );
		return 'repeat';
	}
	field_and_vine_inquiry_log_note( 'the web app refused a contact form submission (' . ( '' === $error ? 'no reason given' : $error ) . '); it is not sent again.' );
	return 'refused';
}

/**
 * Keeps a web app address of the form Apps Script gives a deployment, or an
 * empty string, which sends nothing.
 *
 * @param mixed $value Submitted address.
 * @return string
 */
function field_and_vine_sanitize_inquiry_log_url( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value || preg_match( '#^https://script\.google\.com/macros/s/[A-Za-z0-9_-]+/exec$#', $value ) ) {
		return $value;
	}
	if ( function_exists( 'add_settings_error' ) ) {
		add_settings_error(
			FIELD_AND_VINE_INQUIRY_LOG_URL_OPTION,
			'field-and-vine-inquiry-log-url',
			__( 'The Inquiry Log web app address was not saved. It starts with https://script.google.com/macros/s/ and ends in /exec.', 'field-and-vine' )
		);
	}
	return (string) get_option( FIELD_AND_VINE_INQUIRY_LOG_URL_OPTION, '' );
}

/**
 * Keeps the saved key unless a new one is entered, since the key is never
 * shown on the page again once saved.
 *
 * @param mixed $value Submitted key.
 * @return string
 */
function field_and_vine_sanitize_inquiry_log_key( $value ) {
	$saved = (string) get_option( FIELD_AND_VINE_INQUIRY_LOG_KEY_OPTION, '' );
	$value = trim( is_scalar( $value ) ? (string) $value : '' );
	if ( '' === $value ) {
		return $saved;
	}
	if ( preg_match( '/^[\x21-\x7E]{16,256}$/', $value ) ) {
		return $value;
	}
	if ( function_exists( 'add_settings_error' ) ) {
		add_settings_error(
			FIELD_AND_VINE_INQUIRY_LOG_KEY_OPTION,
			'field-and-vine-inquiry-log-key',
			__( 'The Inquiry Log key was not saved. Copy it again from the Apps Script project\'s Script Properties, without spaces.', 'field-and-vine' )
		);
	}
	return $saved;
}

/**
 * Registers the two settings.
 */
function field_and_vine_register_inquiry_log_settings() {
	register_setting(
		'field_and_vine_site',
		FIELD_AND_VINE_INQUIRY_LOG_URL_OPTION,
		array(
			'type'              => 'string',
			'description'       => __( 'The Inquiry Log web app\'s address, INQUIRY_LOG_WEB_APP_URL.', 'field-and-vine' ),
			'sanitize_callback' => 'field_and_vine_sanitize_inquiry_log_url',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);

	register_setting(
		'field_and_vine_site',
		FIELD_AND_VINE_INQUIRY_LOG_KEY_OPTION,
		array(
			'type'              => 'string',
			'description'       => __( 'The Inquiry Log key, INQUIRY_LOG_KEY.', 'field-and-vine' ),
			'sanitize_callback' => 'field_and_vine_sanitize_inquiry_log_key',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'field_and_vine_register_inquiry_log_settings' );

/**
 * Adds the Inquiry Log section to Settings → Site details. The key is never
 * shown again once saved.
 */
function field_and_vine_add_inquiry_log_settings() {
	$page = 'field-and-vine-site-details';

	add_settings_section(
		'field_and_vine_inquiry_log',
		__( 'Inquiry Log', 'field-and-vine' ),
		function () {
			echo '<p>' . esc_html__( 'Each contact form submission is sent to the Inquiry Log web app without the visitor\'s name, email address, phone number or message. Copy both values from the Inquiry Log Apps Script project\'s Script Properties, under the names shown. Production and Development hold the same values. Leave the address empty to send nothing.', 'field-and-vine' ) . '</p>';
		},
		$page
	);

	add_settings_field(
		'field_and_vine_inquiry_log_web_app_url',
		esc_html__( 'Web app address (INQUIRY_LOG_WEB_APP_URL)', 'field-and-vine' ),
		function () {
			printf(
				'<input type="url" class="large-text code" id="field-and-vine-inquiry-log-web-app-url" name="%1$s" value="%2$s" placeholder="https://script.google.com/macros/s/…/exec" />',
				esc_attr( FIELD_AND_VINE_INQUIRY_LOG_URL_OPTION ),
				esc_attr( (string) get_option( FIELD_AND_VINE_INQUIRY_LOG_URL_OPTION, '' ) )
			);
		},
		$page,
		'field_and_vine_inquiry_log',
		array( 'label_for' => 'field-and-vine-inquiry-log-web-app-url' )
	);

	add_settings_field(
		'field_and_vine_inquiry_log_key',
		esc_html__( 'Key (INQUIRY_LOG_KEY)', 'field-and-vine' ),
		function () {
			printf(
				'<input type="password" class="regular-text code" id="field-and-vine-inquiry-log-key" name="%1$s" value="" autocomplete="new-password" spellcheck="false" />',
				esc_attr( FIELD_AND_VINE_INQUIRY_LOG_KEY_OPTION )
			);
			$description = '' === (string) get_option( FIELD_AND_VINE_INQUIRY_LOG_KEY_OPTION, '' )
				? __( 'No key is saved.', 'field-and-vine' )
				: __( 'A key is saved and is never shown. Leave this empty to keep it, or paste a new one to replace it.', 'field-and-vine' );
			echo '<p class="description">' . esc_html( $description ) . '</p>';
		},
		$page,
		'field_and_vine_inquiry_log',
		array( 'label_for' => 'field-and-vine-inquiry-log-key' )
	);
}
add_action( 'admin_menu', 'field_and_vine_add_inquiry_log_settings', 20 );
