<?php
/**
 * Sends each contact form submission to the Inquiry Log, the company's record
 * of submissions kept to measure the website. Only what that record holds is
 * sent: the day received, what the visitor is planning, how they heard about
 * us, the page they came from, where they'd like to build and whether the
 * spam hold held it. The name, email address, phone number and message stay
 * in the form's entry and its notification.
 *
 * The record is a Google Sheet filled by a company Apps Script web app. An
 * administrator sets its address and key under Settings → Site details. The
 * submission is sent after the visitor has their answer, and a failed send is
 * tried again later. Production's submissions are always taken; the web app
 * takes Development's only while a test is running.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

const FIELD_AND_VINE_INQUIRY_LOG_OPTION = 'field_and_vine_inquiry_log';
const FIELD_AND_VINE_INQUIRY_LOG_RETRY  = 'field_and_vine_inquiry_log_retry';

/**
 * Minutes to wait before each retry of a failed send.
 *
 * @return int[]
 */
function field_and_vine_inquiry_log_retry_minutes() {
	return array( 5, 30, 120 );
}

/**
 * The saved web app address and key, each an empty string when not set.
 *
 * @return array{url: string, key: string}
 */
function field_and_vine_inquiry_log_settings() {
	$stored = get_option( FIELD_AND_VINE_INQUIRY_LOG_OPTION, array() );
	$stored = is_array( $stored ) ? $stored : array();
	return array(
		'url' => isset( $stored['url'] ) ? (string) $stored['url'] : '',
		'key' => isset( $stored['key'] ) ? (string) $stored['key'] : '',
	);
}

/**
 * What one submission sends: only the Inquiry Log's fields, and an ID that
 * lets the web app ignore a repeat without saying which entry it was.
 *
 * @param int    $insert_id The entry's ID.
 * @param array  $form_data The submission's fields, by name.
 * @param object $form      The Fluent Forms form.
 * @return array
 */
function field_and_vine_inquiry_log_submission( $insert_id, $form_data, $form ) {
	$text = function ( $name ) use ( $form_data ) {
		$value = isset( $form_data[ $name ] ) ? $form_data[ $name ] : '';
		$value = is_array( $value ) ? implode( ', ', array_filter( $value, 'is_scalar' ) ) : (string) $value;
		return mb_substr( trim( wp_strip_all_tags( $value ) ), 0, 500 );
	};

	$environment = field_and_vine_site_is_production() ? 'production' : 'development';
	$form_id     = is_object( $form ) && isset( $form->id ) ? (int) $form->id : 0;

	return array(
		'environment' => $environment,
		'submission'  => array(
			'id'           => substr( hash_hmac( 'sha256', $environment . '|' . $form_id . '|' . (int) $insert_id, wp_salt( 'auth' ) ), 0, 32 ),
			'received'     => wp_date( 'Y-m-d', null, new DateTimeZone( 'America/New_York' ) ),
			'planning'     => $text( 'planning' ),
			'heardAbout'   => $text( 'heard_about' ),
			'previousPage' => $text( 'previous_page' ),
			'buildWhere'   => $text( 'build_location' ),
			'held'         => field_and_vine_form_has_link( $form_data, $form ),
		),
	);
}

/**
 * Queues a contact form submission to be sent once the visitor has their
 * answer. It runs after the spam hold. Only the contact form, the form with
 * the "How did you hear about us?" field, is sent.
 *
 * @param int    $insert_id The entry's ID.
 * @param array  $form_data The submission's fields, by name.
 * @param object $form      The Fluent Forms form.
 */
function field_and_vine_inquiry_log_queue( $insert_id, $form_data, $form ) {
	if ( ! is_array( $form_data ) || ! array_key_exists( 'heard_about', $form_data ) ) {
		return;
	}
	$settings = field_and_vine_inquiry_log_settings();
	if ( '' === $settings['url'] || '' === $settings['key'] ) {
		return;
	}

	$GLOBALS['field_and_vine_inquiry_log_queue'][] = field_and_vine_inquiry_log_submission( $insert_id, $form_data, $form );
	if ( ! has_action( 'shutdown', 'field_and_vine_inquiry_log_send_queued' ) ) {
		add_action( 'shutdown', 'field_and_vine_inquiry_log_send_queued', 20 );
	}
}
add_action( 'fluentform/submission_inserted', 'field_and_vine_inquiry_log_queue', 20, 3 );

/**
 * Sends the queued submissions after the visitor's answer has gone out, so
 * the form never waits on the web app.
 */
function field_and_vine_inquiry_log_send_queued() {
	$queue = isset( $GLOBALS['field_and_vine_inquiry_log_queue'] ) ? (array) $GLOBALS['field_and_vine_inquiry_log_queue'] : array();
	$GLOBALS['field_and_vine_inquiry_log_queue'] = array();
	if ( ! $queue ) {
		return;
	}
	if ( function_exists( 'fastcgi_finish_request' ) ) {
		while ( ob_get_level() > 0 ) {
			ob_end_flush();
		}
		fastcgi_finish_request();
	}
	foreach ( $queue as $payload ) {
		field_and_vine_inquiry_log_send( $payload, 0 );
	}
}

/**
 * Sends one submission, scheduling a retry when the web app can't be reached
 * or asks for one. A refusal, such as a wrong key, is not retried.
 *
 * @param array $payload The submission, without the key.
 * @param int   $attempt How many sends came before this one.
 */
function field_and_vine_inquiry_log_send( $payload, $attempt ) {
	$settings = field_and_vine_inquiry_log_settings();
	if ( '' === $settings['url'] || '' === $settings['key'] || ! is_array( $payload ) ) {
		return;
	}

	$result = field_and_vine_inquiry_log_post( $settings['url'], array_merge( array( 'action' => 'add', 'key' => $settings['key'] ), $payload ) );
	if ( 'retry' !== $result ) {
		return;
	}

	$delays = field_and_vine_inquiry_log_retry_minutes();
	if ( $attempt < count( $delays ) ) {
		wp_schedule_single_event( time() + $delays[ $attempt ] * MINUTE_IN_SECONDS, FIELD_AND_VINE_INQUIRY_LOG_RETRY, array( $payload, $attempt + 1 ) );
	} else {
		error_log( 'Field and Vine Site: a contact form submission could not be sent to the Inquiry Log after ' . ( $attempt + 1 ) . ' tries.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
}
add_action( FIELD_AND_VINE_INQUIRY_LOG_RETRY, 'field_and_vine_inquiry_log_send', 10, 2 );

/**
 * Posts to the web app. Apps Script answers a POST with a redirect to its
 * result, which is read with a GET; WordPress would repeat the POST there, so
 * the redirect is followed here.
 *
 * @param string $url  The web app's address.
 * @param array  $body The request.
 * @return string "added", "refused" or "retry".
 */
function field_and_vine_inquiry_log_post( $url, $body ) {
	$response = wp_remote_post(
		$url,
		array(
			'timeout'     => 20,
			'redirection' => 0,
			'headers'     => array( 'Content-Type' => 'application/json' ),
			'body'        => wp_json_encode( $body ),
		)
	);
	if ( is_wp_error( $response ) ) {
		return 'retry';
	}

	$code     = (int) wp_remote_retrieve_response_code( $response );
	$location = (string) wp_remote_retrieve_header( $response, 'location' );
	if ( $code >= 300 && $code < 400 && 0 === strpos( $location, 'https://' ) ) {
		$response = wp_remote_get( $location, array( 'timeout' => 20 ) );
		if ( is_wp_error( $response ) ) {
			return 'retry';
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
	}

	$answer = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( 200 !== $code || ! is_array( $answer ) || ! isset( $answer['ok'] ) ) {
		return 'retry';
	}
	if ( true === $answer['ok'] ) {
		return 'added';
	}
	$error = isset( $answer['error'] ) ? (string) $answer['error'] : '';
	if ( in_array( $error, array( 'busy', 'internal' ), true ) ) {
		return 'retry';
	}
	if ( 'not_accepted' !== $error ) {
		error_log( 'Field and Vine Site: the Inquiry Log refused a contact form submission (' . sanitize_key( $error ) . ').' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
	return 'refused';
}

/**
 * Keeps a web app address of the form Apps Script gives a deployment, and
 * the saved key unless a new one is entered.
 *
 * @param mixed $input Submitted values.
 * @return array{url: string, key: string}
 */
function field_and_vine_sanitize_inquiry_log( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$previous = field_and_vine_inquiry_log_settings();

	$url = isset( $input['url'] ) ? trim( (string) $input['url'] ) : '';
	if ( '' !== $url && ! preg_match( '#^https://script\.google\.com/macros/s/[A-Za-z0-9_-]+/exec$#', $url ) ) {
		if ( function_exists( 'add_settings_error' ) ) {
			add_settings_error( FIELD_AND_VINE_INQUIRY_LOG_OPTION, 'field-and-vine-inquiry-log-url', __( 'The Inquiry Log web app address was not saved. It starts with https://script.google.com/macros/s/ and ends in /exec.', 'field-and-vine' ) );
		}
		$url = $previous['url'];
	}

	$key = isset( $input['key'] ) ? trim( (string) $input['key'] ) : '';
	if ( ! empty( $input['remove_key'] ) ) {
		$key = '';
	} elseif ( '' === $key ) {
		$key = $previous['key'];
	}

	return array(
		'url' => $url,
		'key' => $key,
	);
}

/**
 * Registers the setting.
 */
function field_and_vine_register_inquiry_log_setting() {
	register_setting(
		'field_and_vine_site',
		FIELD_AND_VINE_INQUIRY_LOG_OPTION,
		array(
			'type'              => 'object',
			'description'       => __( 'Where contact form submissions are sent for the Inquiry Log.', 'field-and-vine' ),
			'sanitize_callback' => 'field_and_vine_sanitize_inquiry_log',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'field_and_vine_register_inquiry_log_setting' );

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
			echo '<p>' . esc_html__( 'Each contact form submission is sent to the Inquiry Log without the visitor\'s name, email address, phone number or message. Leave the address empty to send nothing.', 'field-and-vine' ) . '</p>';
		},
		$page
	);

	add_settings_field(
		'field_and_vine_inquiry_log_url',
		esc_html__( 'Web app address', 'field-and-vine' ),
		function () {
			$settings = field_and_vine_inquiry_log_settings();
			printf(
				'<input type="url" class="large-text code" id="field-and-vine-inquiry-log-url" name="%1$s[url]" value="%2$s" placeholder="https://script.google.com/macros/s/…/exec" />',
				esc_attr( FIELD_AND_VINE_INQUIRY_LOG_OPTION ),
				esc_attr( $settings['url'] )
			);
		},
		$page,
		'field_and_vine_inquiry_log',
		array( 'label_for' => 'field-and-vine-inquiry-log-url' )
	);

	add_settings_field(
		'field_and_vine_inquiry_log_key',
		esc_html__( 'Key', 'field-and-vine' ),
		function () {
			$settings = field_and_vine_inquiry_log_settings();
			printf(
				'<input type="password" class="regular-text code" id="field-and-vine-inquiry-log-key" name="%1$s[key]" value="" autocomplete="new-password" />',
				esc_attr( FIELD_AND_VINE_INQUIRY_LOG_OPTION )
			);
			if ( '' !== $settings['key'] ) {
				printf(
					'<p class="description">%1$s</p><label><input type="checkbox" name="%2$s[remove_key]" value="1" /> %3$s</label>',
					esc_html__( 'A key is saved. Leave this empty to keep it, or enter a new one to replace it.', 'field-and-vine' ),
					esc_attr( FIELD_AND_VINE_INQUIRY_LOG_OPTION ),
					esc_html__( 'Remove the saved key', 'field-and-vine' )
				);
			}
		},
		$page,
		'field_and_vine_inquiry_log',
		array( 'label_for' => 'field-and-vine-inquiry-log-key' )
	);
}
add_action( 'admin_menu', 'field_and_vine_add_inquiry_log_settings', 20 );
