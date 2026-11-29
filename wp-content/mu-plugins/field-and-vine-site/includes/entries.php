<?php
/**
 * Projects and Listings: the entries the Our Work and Available galleries
 * show, with the fields their cards and pages carry.
 *
 * Projects live at /our-work/<public-name>/ and Listings at
 * /available/<public-name>/. Both are flat and have no archive, since Our
 * Work and Available are pages. Each entry's Order (menu_order) sets its
 * place in its gallery, lowest first.
 *
 * A home for sale is a Listing, shown under Available, and also a Project
 * whose "Listing" field names that Listing. While the Listing is published,
 * the Project's card links to the Listing and the Project's own address
 * redirects there. When the home sells, unpublishing the Listing returns the
 * Project to its own page.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

// Raise this when the entries' addresses change, to rebuild WordPress's
// rewrite rules once.
const FIELD_AND_VINE_ENTRIES_REWRITE_VERSION = '1';

/**
 * The entries' fields, in the order the details panel and the facts row show
 * them. A field with choices stores the choice's key and shows its label;
 * "in_facts" marks the fields in the page's facts row. Location is the town
 * or township shown above the entry's name on its page and its cards; it is
 * not in the facts row, which carries the fuller Setting.
 *
 * @return array<string, array<string, array{label: string, in_facts: bool, help?: string, choices?: array<string, string>}>>
 */
function field_and_vine_entry_fields() {
	$location = array(
		'label'    => __( 'Location', 'field-and-vine' ),
		'in_facts' => false,
		'help'     => __( 'The town or township shown above the name on the page and its cards, such as Texas Township.', 'field-and-vine' ),
	);

	return array(
		'fv_project' => array(
			'fv_location'  => $location,
			'fv_setting'   => array(
				'label'    => __( 'Setting', 'field-and-vine' ),
				'in_facts' => true,
			),
			'fv_type'      => array(
				'label'    => __( 'Type', 'field-and-vine' ),
				'in_facts' => true,
				'choices'  => array(
					'new-home'   => __( 'New home', 'field-and-vine' ),
					'remodel'    => __( 'Remodel', 'field-and-vine' ),
					'commercial' => __( 'Commercial', 'field-and-vine' ),
				),
			),
			'fv_completed' => array(
				'label'    => __( 'Completed', 'field-and-vine' ),
				'in_facts' => true,
			),
			'fv_style'     => array(
				'label'    => __( 'Style', 'field-and-vine' ),
				'in_facts' => true,
			),
			'fv_status'    => array(
				'label'    => __( 'Status', 'field-and-vine' ),
				'in_facts' => false,
				'choices'  => array(
					'finished'           => __( 'Finished', 'field-and-vine' ),
					'under-construction' => __( 'Under construction', 'field-and-vine' ),
				),
			),
		),
		'fv_listing' => array(
			'fv_location' => $location,
			'fv_setting'  => array(
				'label'    => __( 'Setting', 'field-and-vine' ),
				'in_facts' => true,
			),
			'fv_type'    => array(
				'label'    => __( 'Type', 'field-and-vine' ),
				'in_facts' => true,
				'choices'  => array(
					'home'         => __( 'Home', 'field-and-vine' ),
					'lot'          => __( 'Lot', 'field-and-vine' ),
					'planned-home' => __( 'Planned home', 'field-and-vine' ),
				),
			),
			'fv_size'    => array(
				'label'    => __( 'Size', 'field-and-vine' ),
				'in_facts' => true,
			),
			'fv_status'  => array(
				'label'    => __( 'Status', 'field-and-vine' ),
				'in_facts' => true,
				'choices'  => array(
					'available'          => __( 'Available', 'field-and-vine' ),
					'under-construction' => __( 'Under construction', 'field-and-vine' ),
					'not-yet-started'    => __( 'Not yet started', 'field-and-vine' ),
				),
			),
		),
	);
}

/**
 * Registers Projects and Listings.
 */
function field_and_vine_register_entry_types() {
	$common = array(
		'public'           => true,
		'hierarchical'     => false,
		'has_archive'      => false,
		'show_in_rest'     => true,
		'map_meta_cap'     => true,
		'capability_type'  => 'post',
		'delete_with_user' => false,
		'supports'         => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields', 'revisions' ),
	);

	register_post_type(
		'fv_project',
		array_merge(
			$common,
			array(
				'labels'        => array(
					'name'                  => __( 'Projects', 'field-and-vine' ),
					'singular_name'         => __( 'Project', 'field-and-vine' ),
					'add_new_item'          => __( 'Add New Project', 'field-and-vine' ),
					'edit_item'             => __( 'Edit Project', 'field-and-vine' ),
					'new_item'              => __( 'New Project', 'field-and-vine' ),
					'view_item'             => __( 'View Project', 'field-and-vine' ),
					'search_items'          => __( 'Search Projects', 'field-and-vine' ),
					'not_found'             => __( 'No projects found.', 'field-and-vine' ),
					'not_found_in_trash'    => __( 'No projects found in Trash.', 'field-and-vine' ),
					'all_items'             => __( 'All Projects', 'field-and-vine' ),
					'item_published'        => __( 'Project published.', 'field-and-vine' ),
					'item_updated'          => __( 'Project updated.', 'field-and-vine' ),
					'item_reverted_to_draft' => __( 'Project reverted to draft.', 'field-and-vine' ),
				),
				'description'   => __( 'A project shown in Our Work.', 'field-and-vine' ),
				'menu_position' => 20,
				'menu_icon'     => 'dashicons-admin-home',
				'rest_base'     => 'projects',
				'rewrite'       => array(
					'slug'       => 'our-work',
					'with_front' => false,
					'feeds'      => false,
					'pages'      => false,
				),
			)
		)
	);

	register_post_type(
		'fv_listing',
		array_merge(
			$common,
			array(
				'labels'        => array(
					'name'                  => __( 'Listings', 'field-and-vine' ),
					'singular_name'         => __( 'Listing', 'field-and-vine' ),
					'add_new_item'          => __( 'Add New Listing', 'field-and-vine' ),
					'edit_item'             => __( 'Edit Listing', 'field-and-vine' ),
					'new_item'              => __( 'New Listing', 'field-and-vine' ),
					'view_item'             => __( 'View Listing', 'field-and-vine' ),
					'search_items'          => __( 'Search Listings', 'field-and-vine' ),
					'not_found'             => __( 'No listings found.', 'field-and-vine' ),
					'not_found_in_trash'    => __( 'No listings found in Trash.', 'field-and-vine' ),
					'all_items'             => __( 'All Listings', 'field-and-vine' ),
					'item_published'        => __( 'Listing published.', 'field-and-vine' ),
					'item_updated'          => __( 'Listing updated.', 'field-and-vine' ),
					'item_reverted_to_draft' => __( 'Listing reverted to draft.', 'field-and-vine' ),
				),
				'description'   => __( 'A place to build shown under Available.', 'field-and-vine' ),
				'menu_position' => 21,
				'menu_icon'     => 'dashicons-location',
				'rest_base'     => 'listings',
				'rewrite'       => array(
					'slug'       => 'available',
					'with_front' => false,
					'feeds'      => false,
					'pages'      => false,
				),
			)
		)
	);

	foreach ( field_and_vine_entry_fields() as $post_type => $fields ) {
		foreach ( $fields as $key => $field ) {
			$schema = array( 'type' => 'string' );
			if ( isset( $field['choices'] ) ) {
				// An empty value leaves the field unset.
				$schema['enum'] = array_merge( array( '' ), array_keys( $field['choices'] ) );
			}

			register_post_meta(
				$post_type,
				$key,
				array(
					'type'              => 'string',
					'description'       => $field['label'],
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => array( 'schema' => $schema ),
					'sanitize_callback' => function ( $value ) use ( $field ) {
						$value = sanitize_text_field( (string) $value );
						if ( isset( $field['choices'] ) && ! isset( $field['choices'][ $value ] ) ) {
							return '';
						}
						return $value;
					},
					'auth_callback'     => 'field_and_vine_can_edit_entry_meta',
				)
			);
		}
	}

	register_post_meta(
		'fv_project',
		'fv_listing',
		array(
			'type'              => 'integer',
			'description'       => __( 'The Listing this home is for sale under; its Our Work card links there while the Listing is published.', 'field-and-vine' ),
			'single'            => true,
			'default'           => 0,
			'show_in_rest'      => true,
			'sanitize_callback' => function ( $value ) {
				$id = absint( $value );
				return ( $id && 'fv_listing' === get_post_type( $id ) ) ? $id : 0;
			},
			'auth_callback'     => 'field_and_vine_can_edit_entry_meta',
		)
	);
}
add_action( 'init', 'field_and_vine_register_entry_types' );

/**
 * Lets whoever can edit an entry change its fields.
 *
 * @param bool   $allowed  Whether the user may change the field.
 * @param string $meta_key Field key.
 * @param int    $post_id  Entry ID.
 * @return bool
 */
function field_and_vine_can_edit_entry_meta( $allowed, $meta_key, $post_id ) {
	return current_user_can( 'edit_post', $post_id );
}

/**
 * Rebuilds the rewrite rules once when the entries' addresses change.
 */
function field_and_vine_flush_entry_rewrite_rules() {
	if ( FIELD_AND_VINE_ENTRIES_REWRITE_VERSION !== get_option( 'field_and_vine_entries_rewrite_version' ) ) {
		flush_rewrite_rules( false );
		update_option( 'field_and_vine_entries_rewrite_version', FIELD_AND_VINE_ENTRIES_REWRITE_VERSION, true );
	}
}
add_action( 'init', 'field_and_vine_flush_entry_rewrite_rules', 99 );

/**
 * One field of an entry as the site shows it: the label for a field with
 * choices, or the text as entered.
 *
 * @param string           $key  Field key, such as "fv_setting".
 * @param int|WP_Post|null $post Entry; defaults to the current post.
 * @return string
 */
function field_and_vine_entry_field( $key, $post = null ) {
	$post   = get_post( $post );
	$fields = $post ? field_and_vine_entry_fields() : array();
	if ( ! $post || ! isset( $fields[ $post->post_type ][ $key ] ) ) {
		return '';
	}
	$field = $fields[ $post->post_type ][ $key ];
	$value = (string) get_post_meta( $post->ID, $key, true );
	if ( isset( $field['choices'] ) ) {
		return isset( $field['choices'][ $value ] ) ? $field['choices'][ $value ] : '';
	}
	return $value;
}

/**
 * An entry's facts row: each field that has a value, in order, as
 * array( 'key' => ..., 'label' => ..., 'value' => ... ).
 *
 * @param int|WP_Post|null $post Entry; defaults to the current post.
 * @return array<int, array{key: string, label: string, value: string}>
 */
function field_and_vine_entry_facts( $post = null ) {
	$post   = get_post( $post );
	$fields = $post ? field_and_vine_entry_fields() : array();
	if ( ! $post || ! isset( $fields[ $post->post_type ] ) ) {
		return array();
	}
	$facts = array();
	foreach ( $fields[ $post->post_type ] as $key => $field ) {
		$value = field_and_vine_entry_field( $key, $post );
		if ( $field['in_facts'] && '' !== $value ) {
			$facts[] = array(
				'key'   => $key,
				'label' => $field['label'],
				'value' => $value,
			);
		}
	}
	return $facts;
}

/**
 * The published Listing a Project's home is for sale under, if any.
 *
 * @param int|WP_Post|null $post Project; defaults to the current post.
 * @return WP_Post|null
 */
function field_and_vine_project_listing( $post = null ) {
	$post = get_post( $post );
	if ( ! $post || 'fv_project' !== $post->post_type ) {
		return null;
	}
	$listing = get_post( (int) get_post_meta( $post->ID, 'fv_listing', true ) );
	if ( ! $listing || 'fv_listing' !== $listing->post_type || 'publish' !== $listing->post_status ) {
		return null;
	}
	return $listing;
}

/**
 * On the public site, a Project whose home is for sale links to its Listing,
 * so gallery cards built from the Project's link go there. The editor and the
 * REST API keep the Project's own address.
 *
 * @param string  $link   The Project's address.
 * @param WP_Post $post   The entry.
 * @param bool    $leavename Whether the address keeps its name placeholder.
 * @param bool    $sample Whether this is a sample address.
 * @return string
 */
function field_and_vine_project_link( $link, $post, $leavename = false, $sample = false ) {
	if ( 'fv_project' !== $post->post_type || $leavename || $sample || is_admin() || wp_is_serving_rest_request() ) {
		return $link;
	}
	$listing = field_and_vine_project_listing( $post );
	return $listing ? get_permalink( $listing ) : $link;
}
add_filter( 'post_type_link', 'field_and_vine_project_link', 10, 4 );

/**
 * Sends a visit to a for-sale Project's own address on to its Listing, for as
 * long as the Listing is published. Previews still show the Project.
 */
function field_and_vine_redirect_listed_project() {
	if ( ! is_singular( 'fv_project' ) || is_preview() ) {
		return;
	}
	$listing = field_and_vine_project_listing( get_queried_object() );
	if ( $listing ) {
		wp_safe_redirect( get_permalink( $listing ), 302, 'Field and Vine Site' );
		exit;
	}
}
add_action( 'template_redirect', 'field_and_vine_redirect_listed_project' );

/**
 * Lets the theme's blocks show an entry's field through the block binding
 * source "field-and-vine/entry", with the field's key as "key", such as
 * {"key":"fv_location"}. Fields with choices show their labels. The key
 * "fv_card_tag" gives the tag a gallery card shows, from
 * field_and_vine_entry_tag().
 */
function field_and_vine_register_entry_binding() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'field-and-vine/entry',
		array(
			'label'              => __( 'Project or listing field', 'field-and-vine' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => function ( $source_args, $block_instance ) {
				$key     = isset( $source_args['key'] ) ? (string) $source_args['key'] : '';
				$post_id = isset( $block_instance->context['postId'] ) ? (int) $block_instance->context['postId'] : get_the_ID();
				if ( ! $post_id || ( ! is_post_publicly_viewable( $post_id ) && ! current_user_can( 'read_post', $post_id ) ) ) {
					return '';
				}
				if ( 'fv_card_tag' === $key ) {
					return field_and_vine_entry_tag( $post_id );
				}
				return field_and_vine_entry_field( $key, $post_id );
			},
		)
	);
}
add_action( 'init', 'field_and_vine_register_entry_binding' );
