<?php
/**
 * A gallery of cards: the cards of a Query Loop whose Post Template carries
 * the class "fv-card-gallery", such as Our Work's custom homes and Home's run
 * of our work, set in rows that share one three-column grid, as the Website
 * Design Standards' Cards pattern sets a gallery.
 *
 * Which card goes where depends on how many there are, so each card's place
 * is worked out as the page is shown and written on it as classes and two
 * custom properties, which style.css applies on desktop.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Each card's place in a gallery of $count cards, on a grid of six tracks,
 * where a card takes two tracks, a large card four, and a card in a row of
 * two three:
 *
 * - The gallery opens with a large card on the left and two stacked cards
 *   on the right. After it, rows of three alternate with the same group set
 *   the other way round, the large card on the right. The first card of
 *   each group is its large card.
 * - Leftover cards run two to a row at the end, so every row is full. When
 *   one card would be left alone, the last four run two to a row.
 * - A single card, the one case that can't fill a row, takes half a row.
 *
 * On tablets the cards run two to a row: the first card takes the whole
 * row, and so does the last when it would otherwise be alone.
 *
 * @param int $count Number of cards.
 * @return array[] For each card: 'kind' ("large", "stacked", "third" or
 *                 "half"), 'col' and 'row' (CSS grid lines) and
 *                 'full_tablet' (bool).
 */
function field_and_vine_card_gallery_places( $count ) {
	$count = max( 0, (int) $count );

	// Units of three, then rows of two: none, one, or two when one card would be left alone.
	$threes = intdiv( $count, 3 );
	$left   = $count % 3;
	$twos   = 0;
	if ( 2 === $left ) {
		$twos = 1;
	} elseif ( 1 === $left && $threes > 0 ) {
		--$threes;
		$twos = 2;
	}

	$places = array();
	$row    = 1;
	for ( $unit = 0; $unit < $threes; $unit++ ) {
		if ( 1 === $unit % 2 ) {
			// A row of three.
			foreach ( array( 1, 3, 5 ) as $col ) {
				$places[] = array(
					'kind' => 'third',
					'col'  => $col . ' / span 2',
					'row'  => (string) $row,
				);
			}
			++$row;
			continue;
		}

		// A group: the large card on the left (units 0, 4, 8 …) or on the right (units 2, 6 …).
		$large_left = 0 === $unit % 4;
		$places[]   = array(
			'kind' => 'large',
			'col'  => ( $large_left ? 1 : 3 ) . ' / span 4',
			'row'  => $row . ' / span 2',
		);
		foreach ( array( $row, $row + 1 ) as $stack_row ) {
			$places[] = array(
				'kind' => 'stacked',
				'col'  => ( $large_left ? 5 : 1 ) . ' / span 2',
				'row'  => (string) $stack_row,
			);
		}
		$row += 2;
	}

	for ( $i = 0; $i < $twos; $i++ ) {
		foreach ( array( 1, 4 ) as $col ) {
			$places[] = array(
				'kind' => 'half',
				'col'  => $col . ' / span 3',
				'row'  => (string) $row,
			);
		}
		++$row;
	}

	if ( 1 === $count ) {
		$places[] = array(
			'kind' => 'half',
			'col'  => '1 / span 3',
			'row'  => '1',
		);
	}

	foreach ( $places as $i => $place ) {
		$places[ $i ]['full_tablet'] = 0 === $i || ( $count - 1 === $i && 1 === $i % 2 );
	}

	return $places;
}

/**
 * Writes each card's place on a gallery's cards: the class
 * "fv-card-<kind>", "fv-card-full-tablet" where it takes the whole row on
 * tablets, and the custom properties --fv-card-col and --fv-card-row.
 *
 * @param string $content Rendered Post Template.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_layout_card_gallery( $content, $block ) {
	if ( ! field_and_vine_block_has_class( $block, 'fv-card-gallery' ) ) {
		return $content;
	}

	$card  = array(
		'tag_name'   => 'li',
		'class_name' => 'wp-block-post',
	);
	$tags  = new WP_HTML_Tag_Processor( $content );
	$count = 0;
	while ( $tags->next_tag( $card ) ) {
		++$count;
	}

	$places = field_and_vine_card_gallery_places( $count );
	$tags   = new WP_HTML_Tag_Processor( $content );
	$index  = 0;
	while ( $tags->next_tag( $card ) && isset( $places[ $index ] ) ) {
		$place = $places[ $index++ ];
		$tags->add_class( 'fv-card-' . $place['kind'] );
		if ( $place['full_tablet'] ) {
			$tags->add_class( 'fv-card-full-tablet' );
		}
		$style = trim( (string) $tags->get_attribute( 'style' ) );
		$style = ( '' !== $style ? rtrim( $style, ';' ) . ';' : '' ) . '--fv-card-col:' . $place['col'] . ';--fv-card-row:' . $place['row'];
		$tags->set_attribute( 'style', $style );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-template', 'field_and_vine_layout_card_gallery', 10, 2 );
