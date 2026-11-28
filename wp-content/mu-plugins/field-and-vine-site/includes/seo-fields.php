<?php
/**
 * The SEO Framework's per-entry title and description, readable and writable
 * through the REST API by whoever can edit the entry, so the agent user can
 * fill them in.
 *
 * The SEO Framework keeps them as the post meta "_genesis_title" and
 * "_genesis_description". Their names start with an underscore, which hides
 * them from the REST API until they are registered with an auth callback.
 * They appear in a page's, post's, project's or listing's "meta" field.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the two fields while The SEO Framework is active.
 */
function field_and_vine_register_seo_fields() {
	if ( ! function_exists( 'tsf' ) && ! defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
		return;
	}

	$fields = array(
		'_genesis_title'       => __( 'Search title (The SEO Framework)', 'field-and-vine' ),
		'_genesis_description' => __( 'Search description (The SEO Framework)', 'field-and-vine' ),
	);

	foreach ( array( 'page', 'post', 'fv_project', 'fv_listing' ) as $post_type ) {
		foreach ( $fields as $key => $description ) {
			register_post_meta(
				$post_type,
				$key,
				array(
					'type'              => 'string',
					'description'       => $description,
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => true,
					'sanitize_callback' => 'sanitize_text_field',
					'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
}
add_action( 'init', 'field_and_vine_register_seo_fields', 20 );
