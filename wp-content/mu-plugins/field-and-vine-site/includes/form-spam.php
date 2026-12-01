<?php
/**
 * Holds likely spam from the contact form for review, so it doesn't arrive
 * looking like a client's inquiry. Fluent Forms rejects bots with its
 * honeypot and token checks, which are set in its global settings; what gets
 * past them is mostly people pasting sales pitches and links. A submission
 * with a link in what the visitor typed is saved under Spam in the form's
 * entries, where an administrator can review it and change its status, and
 * its notification still goes to the form's recipients at once, marked as
 * held, so a client who shares a listing or a plan is never missed.
 *
 * Fluent Forms' own settings can't do this without its Pro version, whose
 * notification conditions would be needed, so the rule uses its hooks.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a submission has a link in what the visitor typed: an address
 * starting with http: or https:, or www., in any case. Every field is
 * checked except the email address, which can't hold a link, and hidden
 * fields, which the page fills, such as Previous page, which holds the
 * address the visitor came from.
 *
 * @param array  $data The submission's fields, by name.
 * @param object $form The Fluent Forms form.
 * @return bool
 */
function field_and_vine_form_has_link( $data, $form ) {
	if ( ! is_array( $data ) || ! is_object( $form ) || ! class_exists( '\FluentForm\App\Modules\Form\FormFieldsParser' ) ) {
		return false;
	}

	$inputs = \FluentForm\App\Modules\Form\FormFieldsParser::getInputs( $form, array( 'element' ) );
	foreach ( (array) $inputs as $name => $input ) {
		$element = is_array( $input ) && isset( $input['element'] ) ? $input['element'] : '';
		if ( in_array( $element, array( 'input_email', 'input_hidden' ), true ) || ! isset( $data[ $name ] ) ) {
			continue;
		}

		$value = $data[ $name ];
		$text  = is_array( $value ) ? implode( ' ', array_filter( $value, 'is_scalar' ) ) : (string) $value;
		if ( preg_match( '/\bhttps?\s*:|\bwww\./i', $text ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Saves a submission with a link under Spam in the form's entries and notes
 * why in the entry's log. It runs before Fluent Forms sends notifications,
 * which still go out, marked, as the filters below set. An administrator
 * who finds a real inquiry there changes its status; nothing is sent again.
 *
 * @param int    $insert_id The entry's ID.
 * @param array  $form_data The submission's fields, by name.
 * @param object $form      The Fluent Forms form.
 */
function field_and_vine_hold_form_spam( $insert_id, $form_data, $form ) {
	if ( ! field_and_vine_form_has_link( $form_data, $form ) || ! class_exists( '\FluentForm\App\Models\Submission' ) ) {
		return;
	}

	\FluentForm\App\Models\Submission::where( 'id', (int) $insert_id )->update( array( 'status' => 'spam' ) );

	do_action(
		'fluentform/log_data',
		array(
			'parent_source_id' => $form->id,
			'source_type'      => 'submission_item',
			'source_id'        => (int) $insert_id,
			'component'        => 'Field and Vine Site',
			'status'           => 'info',
			'title'            => 'Held as possible spam',
			'description'      => 'The submission has a link in it, so it was saved under Spam and its notification was marked as held.',
		)
	);
}
add_action( 'fluentform/submission_inserted', 'field_and_vine_hold_form_spam', 5, 3 );

/**
 * Gives a held submission's notification its own subject, so it doesn't
 * read as an inquiry and an inbox filter can set it aside.
 *
 * @param string $subject      The notification's subject.
 * @param array  $notification The notification's settings.
 * @param array  $data         The submission's fields, by name.
 * @param object $form         The Fluent Forms form.
 * @return string
 */
function field_and_vine_held_form_subject( $subject, $notification, $data, $form ) {
	if ( ! field_and_vine_form_has_link( $data, $form ) ) {
		return $subject;
	}

	$name = isset( $data['name'] ) && is_scalar( $data['name'] ) ? trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $data['name'] ) ) ) : '';
	$name = mb_substr( $name, 0, 80 );

	return '' === $name ? 'Held as possible spam: website message' : 'Held as possible spam: website message from ' . $name;
}
add_filter( 'fluentform/email_subject', 'field_and_vine_held_form_subject', 10, 4 );

/**
 * Opens a held submission's notification with why it was held and a
 * caution about its links, which can lead to phishing pages.
 *
 * @param string $body         The notification's body.
 * @param array  $notification The notification's settings.
 * @param array  $data         The submission's fields, by name.
 * @param object $form         The Fluent Forms form.
 * @return string
 */
function field_and_vine_held_form_body( $body, $notification, $data, $form ) {
	if ( ! field_and_vine_form_has_link( $data, $form ) ) {
		return $body;
	}

	$note = 'This message has a link in it, so the website held it as possible spam. It is saved under Spam in the contact form\'s entries. Check who sent it before you reply, and don\'t open its links unless you know the sender.';

	if ( false === strpos( $body, '<' ) ) {
		return $note . "\n\n" . $body;
	}

	$paragraph = '<p style="margin:0 0 16px;padding:12px 16px;border:2px solid #49453F;font-weight:bold;">' . esc_html( $note ) . '</p>';
	if ( preg_match( '/<body\b[^>]*>/i', $body, $match, PREG_OFFSET_CAPTURE ) ) {
		$at = $match[0][1] + strlen( $match[0][0] );
		return substr( $body, 0, $at ) . $paragraph . substr( $body, $at );
	}

	return $paragraph . $body;
}
add_filter( 'fluentform/email_body', 'field_and_vine_held_form_body', 10, 4 );

/**
 * Keeps a visitor's form token good for a day rather than Fluent Forms' one
 * hour. The browser asks for the token when the visitor starts the form and
 * never renews it, so someone who writes for more than an hour would
 * otherwise be refused on sending. Bots that run the page's script get a
 * fresh token either way, so the longer life costs little protection.
 *
 * @return int Seconds.
 */
function field_and_vine_form_token_lifetime() {
	return DAY_IN_SECONDS;
}
add_filter( 'fluentform/token_expiration_time', 'field_and_vine_form_token_lifetime' );
