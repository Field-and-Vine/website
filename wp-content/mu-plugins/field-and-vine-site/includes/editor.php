<?php
/**
 * The "Project details" and "Listing details" panels in the block editor's
 * sidebar, where owners and agents set an entry's fields and its Order
 * (menu_order), its place in its gallery. Projects and Listings are flat, so
 * the panel also removes the editor's Parent setting for them.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads the panel when a Project or Listing is open in the block editor.
 */
function field_and_vine_enqueue_entry_panel() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$fields = field_and_vine_entry_fields();
	if ( ! $screen || ! isset( $fields[ $screen->post_type ] ) ) {
		return;
	}

	$path = FIELD_AND_VINE_SITE_DIR . '/assets/entry-panel.js';
	wp_enqueue_script(
		'field-and-vine-entry-panel',
		set_url_scheme( WPMU_PLUGIN_URL . '/field-and-vine-site/assets/entry-panel.js' ),
		array( 'wp-components', 'wp-core-data', 'wp-data', 'wp-editor', 'wp-element', 'wp-plugins' ),
		FIELD_AND_VINE_SITE_VERSION . '-' . (string) filemtime( $path ),
		true
	);

	$config = array(
		'title'   => 'fv_project' === $screen->post_type ? __( 'Project details', 'field-and-vine' ) : __( 'Listing details', 'field-and-vine' ),
		'fields'  => array(),
		'listing' => null,
		'order'   => array(
			'label' => __( 'Order', 'field-and-vine' ),
			'help'  => 'fv_project' === $screen->post_type
				? __( 'Lower numbers come first in the Our Work gallery.', 'field-and-vine' )
				: __( 'Lower numbers come first in the Available listings.', 'field-and-vine' ),
		),
	);
	foreach ( $fields[ $screen->post_type ] as $key => $field ) {
		$entry = array(
			'key'   => $key,
			'label' => $field['label'],
		);
		if ( isset( $field['help'] ) ) {
			$entry['help'] = $field['help'];
		}
		if ( isset( $field['choices'] ) ) {
			$entry['choices'] = array( array( 'value' => '', 'label' => __( 'Not set', 'field-and-vine' ) ) );
			foreach ( $field['choices'] as $value => $label ) {
				$entry['choices'][] = array( 'value' => $value, 'label' => $label );
			}
		}
		$config['fields'][] = $entry;
	}
	if ( 'fv_project' === $screen->post_type ) {
		$config['listing'] = array(
			'key'   => 'fv_listing',
			'label' => __( 'For sale under', 'field-and-vine' ),
			'none'  => __( 'Not for sale', 'field-and-vine' ),
			'help'  => __( 'While this Listing is published, the Our Work card links to it, and this project\'s address goes there too.', 'field-and-vine' ),
		);
	}

	wp_add_inline_script(
		'field-and-vine-entry-panel',
		'window.fieldAndVineEntryPanel = ' . wp_json_encode( $config ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'field_and_vine_enqueue_entry_panel' );
