<?php
/**
 * Starting layouts: a new Project or Listing opens in the editor with its
 * page's sections, from the patterns "field-and-vine/project-layout" and
 * "field-and-vine/listing-layout". The site plugin registers both entry
 * types; the theme gives them their layouts.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sets each entry type's starting layout once the plugin has registered it.
 */
function field_and_vine_set_entry_layouts() {
	$layouts = array(
		'fv_project' => 'field-and-vine/project-layout',
		'fv_listing' => 'field-and-vine/listing-layout',
	);
	foreach ( $layouts as $post_type => $pattern ) {
		$object = get_post_type_object( $post_type );
		if ( $object ) {
			$object->template = array( array( 'core/pattern', array( 'slug' => $pattern ) ) );
		}
	}
}
add_action( 'init', 'field_and_vine_set_entry_layouts', 20 );
