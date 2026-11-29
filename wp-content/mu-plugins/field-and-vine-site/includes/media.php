<?php
/**
 * Plans in the media library: a floor plan or site plan is marked on its
 * media item, so the theme shows it whole, never cropped, wherever it
 * appears, including on cards.
 *
 * The mark is the attachment's post meta "fv_plan". Editors set it with the
 * "Plan" checkbox in the media item's details, which show in the Media
 * Library and in the editor's media window when choosing an image or a
 * featured image. It is also in the REST API's "meta" for media.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the plan mark on media items.
 */
function field_and_vine_register_plan_meta() {
	register_post_meta(
		'attachment',
		'fv_plan',
		array(
			'type'              => 'boolean',
			'description'       => __( 'A floor plan or site plan, shown whole and never cropped.', 'field-and-vine' ),
			'single'            => true,
			'default'           => false,
			'show_in_rest'      => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'field_and_vine_register_plan_meta' );

/**
 * Whether a media item is marked as a plan.
 *
 * @param int $attachment_id Media item ID.
 * @return bool
 */
function field_and_vine_is_plan( $attachment_id ) {
	$attachment_id = (int) $attachment_id;
	return $attachment_id > 0 && (bool) get_post_meta( $attachment_id, 'fv_plan', true );
}

/**
 * Adds the "Plan" checkbox to an image's details in the Media Library and
 * the editor's media window. A hidden field marks that the checkbox was on
 * the form, so an unticked box clears the mark only when it was shown.
 *
 * @param array   $fields     Fields shown for the media item.
 * @param WP_Post $attachment Media item.
 * @return array
 */
function field_and_vine_plan_field( $fields, $attachment ) {
	if ( ! wp_attachment_is_image( $attachment ) ) {
		return $fields;
	}

	$name = 'attachments[' . (int) $attachment->ID . ']';
	$id   = 'fv-plan-' . (int) $attachment->ID;

	$fields['fv_plan'] = array(
		'label' => __( 'Plan', 'field-and-vine' ),
		'input' => 'html',
		'html'  => sprintf(
			'<input type="hidden" name="%1$s[fv_plan_shown]" value="1" /><label for="%2$s"><input type="checkbox" id="%2$s" name="%1$s[fv_plan]" value="1"%3$s /> %4$s</label>',
			esc_attr( $name ),
			esc_attr( $id ),
			checked( field_and_vine_is_plan( $attachment->ID ), true, false ),
			esc_html__( 'Floor plan or site plan: show it whole, never cropped', 'field-and-vine' )
		),
	);
	return $fields;
}
add_filter( 'attachment_fields_to_edit', 'field_and_vine_plan_field', 10, 2 );

/**
 * Saves the "Plan" checkbox when its form is sent.
 *
 * @param array $post       Media item's data being saved.
 * @param array $attachment The media item's fields from the form.
 * @return array
 */
function field_and_vine_save_plan_field( $post, $attachment ) {
	if ( empty( $attachment['fv_plan_shown'] ) || empty( $post['ID'] ) || ! current_user_can( 'edit_post', (int) $post['ID'] ) ) {
		return $post;
	}
	if ( ! empty( $attachment['fv_plan'] ) ) {
		update_post_meta( (int) $post['ID'], 'fv_plan', true );
	} else {
		delete_post_meta( (int) $post['ID'], 'fv_plan' );
	}
	return $post;
}
add_filter( 'attachment_fields_to_save', 'field_and_vine_save_plan_field', 10, 2 );
