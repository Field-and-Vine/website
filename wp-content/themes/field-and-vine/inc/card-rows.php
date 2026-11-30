<?php
/**
 * Full rows in a card set: a group with the class "fv-card-set", such as
 * Our Work's remodels band, whose Query Loop cards and the text cards after
 * them share one three-column grid. Every row is full, with leftover cards
 * set as the Website Design Standards' Cards pattern sets a gallery's:
 * two to a row at the end, or the last four two to a row when one card
 * would be left alone.
 *
 * Three-column grids whose cards are the grid's own children, such as
 * numbered cards (fv-grid-3), get the same rows from style.css alone. A card
 * set's cards sit at two levels, a Query Loop's and the text cards', so
 * style.css can't count them, and each card's place is written on it here
 * as the page is shown.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Which cards in a row of three-column cards run two to a row, so every
 * row is full: none when the count divides by three, the last two when two
 * are left over, and the last four when one would be left alone. A single
 * card, the one case that can't fill a row, takes half a row.
 *
 * @param int $count Number of cards.
 * @return int[] Zero-based indexes of the cards that take half a row.
 */
function field_and_vine_card_row_halves( $count ) {
	$count = max( 0, (int) $count );
	$left  = $count % 3;
	if ( 2 === $left ) {
		$from = $count - 2;
	} elseif ( 1 === $left ) {
		$from = max( 0, $count - 4 );
	} else {
		return array();
	}
	return range( $from, $count - 1 );
}

/**
 * Marks each card of a card set that runs two to a row with the class
 * "fv-card-half", and, where the count is odd, the last card with
 * "fv-card-full-tablet", since tablets set the cards two to a row.
 *
 * @param string $content Rendered group.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_layout_card_set( $content, $block ) {
	if ( ! field_and_vine_block_has_class( $block, 'fv-card-set' ) ) {
		return $content;
	}

	// A set's cards: the Query Loop's items, then the text cards after it.
	$is_card = static function ( $tags ) {
		return ( 'LI' === $tags->get_tag() && $tags->has_class( 'wp-block-post' ) )
			|| ( 'DIV' === $tags->get_tag() && $tags->has_class( 'fv-text-card' ) );
	};

	$tags  = new WP_HTML_Tag_Processor( $content );
	$count = 0;
	while ( $tags->next_tag() ) {
		if ( $is_card( $tags ) ) {
			++$count;
		}
	}

	$halves = array_flip( field_and_vine_card_row_halves( $count ) );
	$tags   = new WP_HTML_Tag_Processor( $content );
	$index  = 0;
	while ( $tags->next_tag() ) {
		if ( ! $is_card( $tags ) ) {
			continue;
		}
		if ( isset( $halves[ $index ] ) ) {
			$tags->add_class( 'fv-card-half' );
		}
		if ( 1 === $count % 2 && $count - 1 === $index ) {
			$tags->add_class( 'fv-card-full-tablet' );
		}
		++$index;
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', 'field_and_vine_layout_card_set', 20, 2 );
