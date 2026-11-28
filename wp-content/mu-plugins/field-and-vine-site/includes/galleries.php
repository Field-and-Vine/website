<?php
/**
 * What the Our Work and Available galleries need from the entries: Query
 * Loops that pick entries by type or setting and order them by Order, the
 * tag a card shows, and a card line that is only the entry's own excerpt.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Narrows a Query Loop of Projects or Listings by the keys a gallery pattern
 * adds to the block's "query" attribute, and orders it by Order:
 *
 * - "fvType": one type or a list, such as ["remodel","commercial"]. A Project
 *   with no type counts as a new home.
 * - "fvSetting": entries whose Setting contains this text, such as
 *   "Belle Meade".
 *
 * Entries with the same Order fall back to their titles.
 *
 * @param array    $query Query arguments.
 * @param WP_Block $block The Query Loop's post template block.
 * @return array
 */
function field_and_vine_gallery_query_vars( $query, $block ) {
	$settings   = isset( $block->context['query'] ) && is_array( $block->context['query'] ) ? $block->context['query'] : array();
	$post_types = (array) ( isset( $query['post_type'] ) ? $query['post_type'] : array() );
	$entries    = array_intersect( $post_types, array( 'fv_project', 'fv_listing' ) );
	if ( ! $entries ) {
		return $query;
	}

	$meta = array();

	if ( ! empty( $settings['fvType'] ) ) {
		$types = array_values( array_filter( array_map( 'sanitize_key', (array) $settings['fvType'] ) ) );
		if ( in_array( 'new-home', $types, true ) && in_array( 'fv_project', $entries, true ) ) {
			$meta[] = array(
				'relation' => 'OR',
				array(
					'key'     => 'fv_type',
					'value'   => array_merge( $types, array( '' ) ),
					'compare' => 'IN',
				),
				array(
					'key'     => 'fv_type',
					'compare' => 'NOT EXISTS',
				),
			);
		} else {
			$meta[] = array(
				'key'     => 'fv_type',
				'value'   => $types,
				'compare' => 'IN',
			);
		}
	}

	if ( ! empty( $settings['fvSetting'] ) && is_string( $settings['fvSetting'] ) ) {
		$meta[] = array(
			'key'     => 'fv_setting',
			'value'   => sanitize_text_field( $settings['fvSetting'] ),
			'compare' => 'LIKE',
		);
	}

	if ( $meta ) {
		$existing           = isset( $query['meta_query'] ) && is_array( $query['meta_query'] ) ? $query['meta_query'] : array();
		$query['meta_query'] = array_merge( array( 'relation' => 'AND' ), $existing ? array( $existing ) : array(), $meta ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	}

	$query['orderby'] = array(
		'menu_order' => 'ASC',
		'title'      => 'ASC',
	);
	unset( $query['order'] );

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'field_and_vine_gallery_query_vars', 10, 2 );

/**
 * The tag a gallery card shows on its photo: "Under construction" for a
 * Project being built, and a Listing's type (Home, Lot or Planned home).
 * Finished Projects carry no tag; "Sold" is never shown.
 *
 * @param int|WP_Post|null $post Entry; defaults to the current post.
 * @return string
 */
function field_and_vine_entry_tag( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( 'fv_project' === $post->post_type ) {
		return 'under-construction' === get_post_meta( $post->ID, 'fv_status', true ) ? field_and_vine_entry_field( 'fv_status', $post ) : '';
	}
	if ( 'fv_listing' === $post->post_type ) {
		return field_and_vine_entry_field( 'fv_type', $post );
	}
	return '';
}

/**
 * A Project's or Listing's card line is its own excerpt. WordPress would
 * otherwise make one from the page's text when the excerpt is empty.
 *
 * @param string  $excerpt The excerpt.
 * @param WP_Post $post    The entry.
 * @return string
 */
function field_and_vine_entry_card_excerpt( $excerpt, $post = null ) {
	$post = get_post( $post );
	if ( $post && in_array( $post->post_type, array( 'fv_project', 'fv_listing' ), true ) ) {
		return $post->post_excerpt;
	}
	return $excerpt;
}
add_filter( 'get_the_excerpt', 'field_and_vine_entry_card_excerpt', 20, 2 );
