<?php
/**
 * Project and Listing pages: the lead photo, then the facts row, then the
 * gallery's rows by each photo's own shape, with the story set beside a
 * gallery photo after the first row; plans shown whole; and the larger view
 * a gallery photo opens.
 *
 * An entry's photos are one Gallery block in its "fv-entry-photos" section,
 * followed by its facts row, so editors add and order photos in one place.
 * Its story ("fv-story") is a section of its own after the photos. The
 * layout is worked out as the page is shown, so a new photo takes its place
 * without anyone marking it.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a block carries a class in its "className" attribute.
 *
 * @param array  $block Parsed block.
 * @param string $class Class name.
 * @return bool
 */
function field_and_vine_block_has_class( $block, $class ) {
	$classes = isset( $block['attrs']['className'] ) ? preg_split( '/\s+/', (string) $block['attrs']['className'] ) : array();
	return in_array( $class, $classes, true );
}

/**
 * A photo's shape from its own width and height: "portrait" when it is
 * taller than wide, otherwise "landscape".
 *
 * @param int $attachment_id Media item ID.
 * @return string
 */
function field_and_vine_photo_shape( $attachment_id ) {
	$meta = $attachment_id ? wp_get_attachment_metadata( (int) $attachment_id ) : false;
	if ( is_array( $meta ) && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && (int) $meta['height'] > (int) $meta['width'] ) {
		return 'portrait';
	}
	return 'landscape';
}

/**
 * The narrowest photo that may run the full width of a gallery, in pixels:
 * the Website Design Standards' Photo Size minimum for a full-width gallery
 * photo.
 */
const FIELD_AND_VINE_FULL_WIDTH_MIN = 1600;

/**
 * Whether a photo is narrower than the full-width minimum, measured by the
 * width of the largest version the media library holds. A photo whose width
 * isn't known counts as wide enough.
 *
 * @param int $attachment_id Media item ID.
 * @return bool
 */
function field_and_vine_photo_is_narrow( $attachment_id ) {
	$meta = $attachment_id ? wp_get_attachment_metadata( (int) $attachment_id ) : false;
	return is_array( $meta ) && ! empty( $meta['width'] ) && (int) $meta['width'] < FIELD_AND_VINE_FULL_WIDTH_MIN;
}

/**
 * Sets the photos after the lead into the gallery's rows, as the Website
 * Design Standards' Project gallery and Project story patterns set them:
 *
 * - Each photo pairs with the next photo of the same shape: two landscape
 *   photos side by side ("landscapes") or two portrait photos side by side
 *   ("portraits"). Rows come in the order of their first photo, so the
 *   gallery otherwise keeps the editor's order.
 * - With a story, the story follows the first row, beside the next
 *   landscape photo after that row ("story"). When no landscape photo
 *   follows the first row, the story comes first, beside the gallery's first
 *   landscape photo, with no row before it. With no landscape photo at all,
 *   the story stands on its own after the first row.
 * - The count of rows of pairs starts after the story's row (from the start
 *   when there is no story). After every two rows of pairs, the next
 *   landscape photo runs the full width ("wide"). A full-width photo follows
 *   a landscape pair: when the second of the two is a portrait pair, the
 *   next landscape pair comes first.
 * - A photo narrower than the full-width minimum never runs full width. When
 *   a full-width photo is due and the next landscape photo is narrow, it
 *   pairs with the next landscape photo instead and the count isn't reset,
 *   so the next landscape photo wide enough runs full width.
 * - A landscape photo left without a partner runs the full width when it is
 *   wide enough. A narrow landscape photo or a portrait left without one,
 *   which the standards avoid in choosing each gallery, stands alone in its
 *   own shape's slot ("single").
 *
 * Each row lists its photos as array( index, slot ), the slot being
 * "landscape", "portrait", "wide" or "story". A story row with no photo
 * has no items.
 *
 * @param string[] $shapes     Each photo's shape, in the editor's order.
 * @param bool     $with_story Whether the page has a story to place.
 * @param bool[]   $narrow     Whether each photo is narrower than the full-width minimum.
 * @return array[] Rows, each array( 'type' => string, 'items' => array[] ).
 */
function field_and_vine_gallery_rows( $shapes, $with_story = false, $narrow = array() ) {
	$shapes = array_values(
		array_map(
			function ( $shape ) {
				return 'portrait' === $shape ? 'portrait' : 'landscape';
			},
			(array) $shapes
		)
	);
	$narrow = array_values( (array) $narrow );
	$count  = count( $shapes );
	$used   = array_fill( 0, $count, false );
	$rows   = array();
	$pairs  = 0;
	$last   = '';
	$story  = $with_story ? 'waiting' : 'done';

	// The first photo not yet placed, from $from on, of a shape or of either.
	$next = function ( $shape, $from ) use ( &$used, $shapes, $count ) {
		for ( $i = $from; $i < $count; $i++ ) {
			if ( ! $used[ $i ] && ( null === $shape || $shapes[ $i ] === $shape ) ) {
				return $i;
			}
		}
		return null;
	};
	$is_narrow = function ( $i ) use ( $narrow ) {
		return ! empty( $narrow[ $i ] );
	};

	/*
	 * When no landscape photo follows the first row, the story sits beside
	 * the gallery's first landscape photo, with no row before it.
	 */
	if ( 'waiting' === $story && $count > 0 ) {
		$first_row = array( 0 );
		$partner   = $next( $shapes[0], 1 );
		if ( null !== $partner ) {
			$first_row[] = $partner;
		}
		$after = null;
		for ( $i = 0; $i < $count; $i++ ) {
			if ( 'landscape' === $shapes[ $i ] && ! in_array( $i, $first_row, true ) ) {
				$after = $i;
				break;
			}
		}
		$first_landscape = $next( 'landscape', 0 );
		if ( null === $after && null !== $first_landscape ) {
			$used[ $first_landscape ] = true;
			$rows[]                   = array(
				'type'  => 'story',
				'items' => array( array( $first_landscape, 'story' ) ),
			);
			$story                    = 'done';
		}
	}

	$first = $next( null, 0 );
	while ( null !== $first ) {
		if ( 'ready' === $story ) {
			// The story's row; the count of rows of pairs starts after it.
			$story = 'done';
			$photo = $next( 'landscape', 0 );
			$items = array();
			if ( null !== $photo ) {
				$used[ $photo ] = true;
				$items[]        = array( $photo, 'story' );
			}
			$rows[] = array(
				'type'  => 'story',
				'items' => $items,
			);
			$pairs  = 0;
			$last   = '';
		} elseif ( $pairs >= 2 && 'landscape' === $last && null !== $next( 'landscape', 0 ) ) {
			$photo          = $next( 'landscape', 0 );
			$used[ $photo ] = true;
			if ( ! $is_narrow( $photo ) ) {
				$rows[] = array(
					'type'  => 'wide',
					'items' => array( array( $photo, 'wide' ) ),
				);
				$pairs  = 0;
				$last   = '';
			} else {
				// Too narrow to run full width: it pairs, and the next landscape photo wide enough runs full width.
				$partner = $next( 'landscape', $photo + 1 );
				if ( null !== $partner ) {
					$used[ $partner ] = true;
					$rows[]           = array(
						'type'  => 'landscapes',
						'items' => array( array( $photo, 'landscape' ), array( $partner, 'landscape' ) ),
					);
					++$pairs;
				} else {
					$rows[] = array(
						'type'  => 'single',
						'items' => array( array( $photo, 'landscape' ) ),
					);
				}
			}
		} else {
			$shape          = $shapes[ $first ];
			$used[ $first ] = true;
			$partner        = $next( $shape, $first + 1 );
			if ( null !== $partner ) {
				$used[ $partner ] = true;
				$rows[]           = array(
					'type'  => $shape . 's',
					'items' => array( array( $first, $shape ), array( $partner, $shape ) ),
				);
				++$pairs;
				$last = $shape;
			} elseif ( 'landscape' === $shape && ! $is_narrow( $first ) ) {
				$rows[] = array(
					'type'  => 'wide',
					'items' => array( array( $first, 'wide' ) ),
				);
				$pairs  = 0;
				$last   = '';
			} else {
				$rows[] = array(
					'type'  => 'single',
					'items' => array( array( $first, $shape ) ),
				);
			}
			if ( 'waiting' === $story ) {
				$story = 'ready';
			}
		}
		$first = $next( null, 0 );
	}

	if ( 'done' !== $story ) {
		$rows[] = array(
			'type'  => 'story',
			'items' => array(),
		);
	}

	return $rows;
}

/**
 * The share of the content width a photo takes in each slot, for its sizes
 * attribute.
 *
 * @param string $slot Slot.
 * @return float
 */
function field_and_vine_photo_share( $slot ) {
	if ( 'wide' === $slot || 'lead' === $slot ) {
		return 1.0;
	}
	if ( 'story' === $slot ) {
		return 0.56;
	}
	return 0.5;
}

/**
 * Moves an entry's story into its photos section before the page is built,
 * so the photos' layout can set it beside a gallery photo after the first
 * row. The story is the "fv-story" group of a section after the photos
 * section; that section is left out once its story has moved, unless it
 * holds something else. Pages without both are left as they are.
 *
 * Runs on the_content before do_blocks(), on Projects and Listings only.
 *
 * @param string $content Post content.
 * @return string
 */
function field_and_vine_join_entry_story( $content ) {
	if ( ! in_array( get_post_type(), array( 'fv_project', 'fv_listing' ), true ) || false === strpos( $content, 'fv-entry-photos' ) || false === strpos( $content, 'fv-story' ) ) {
		return $content;
	}

	$blocks    = parse_blocks( $content );
	$photos_at = null;
	$story_at  = null;
	$story_in  = null;
	foreach ( $blocks as $i => $block ) {
		if ( 'core/group' !== $block['blockName'] ) {
			continue;
		}
		if ( null === $photos_at ) {
			if ( field_and_vine_block_has_class( $block, 'fv-entry-photos' ) ) {
				$photos_at = $i;
			}
			continue;
		}
		foreach ( $block['innerBlocks'] as $j => $inner ) {
			if ( 'core/group' === $inner['blockName'] && field_and_vine_block_has_class( $inner, 'fv-story' ) ) {
				$story_at = $i;
				$story_in = $j;
				break 2;
			}
		}
	}
	if ( null === $story_at ) {
		return $content;
	}

	// Take the story out of its section, and the section out of the page if nothing else is left in it.
	$section = $blocks[ $story_at ];
	$story   = $section['innerBlocks'][ $story_in ];
	array_splice( $section['innerBlocks'], $story_in, 1 );
	$null_seen = -1;
	foreach ( $section['innerContent'] as $k => $chunk ) {
		if ( null === $chunk && ++$null_seen === $story_in ) {
			array_splice( $section['innerContent'], $k, 1 );
			break;
		}
	}
	if ( $section['innerBlocks'] ) {
		$blocks[ $story_at ] = $section;
	} else {
		array_splice( $blocks, $story_at, 1 );
	}

	// Add it to the end of the photos section.
	$photos                  = $blocks[ $photos_at ];
	$photos['innerBlocks'][] = $story;
	$close                   = count( $photos['innerContent'] ) > 1 && is_string( end( $photos['innerContent'] ) ) ? array_pop( $photos['innerContent'] ) : '';
	$photos['innerContent'][] = "\n\n";
	$photos['innerContent'][] = null;
	$photos['innerContent'][] = $close;
	$blocks[ $photos_at ]     = $photos;

	return serialize_blocks( $blocks );
}
add_filter( 'the_content', 'field_and_vine_join_entry_story', 8 );

/**
 * A gallery block holding some of the entry's rows: a copy of the page's
 * Gallery, with each row a wrapper around its photos. Each photo carries
 * its slot in the "fvSlot" attribute and its width share in "fvShare",
 * which field_and_vine_render_entry_photo() turns into classes and a sizes
 * attribute.
 *
 * @param array   $gallery Parsed Gallery block.
 * @param array[] $photos  The photos after the lead.
 * @param array[] $rows    Rows from field_and_vine_gallery_rows().
 * @return array
 */
function field_and_vine_gallery_part( $gallery, $photos, $rows ) {
	$chunks = $gallery['innerContent'];
	$open   = is_string( reset( $chunks ) ) ? reset( $chunks ) : '';
	$close  = count( $chunks ) > 1 && is_string( end( $chunks ) ) ? end( $chunks ) : '';

	$inner   = array();
	$content = array( $open );
	foreach ( $rows as $row ) {
		$content[] = '<div class="fv-gallery-row fv-gallery-row-' . $row['type'] . '">';
		foreach ( $row['items'] as $item ) {
			list( $index, $slot )      = $item;
			$photo                     = $photos[ $index ];
			$photo['attrs']['fvSlot']  = $slot;
			$photo['attrs']['fvShare'] = field_and_vine_photo_share( $slot );
			$inner[]                   = $photo;
			$content[]                 = null;
		}
		$content[] = '</div>';
	}
	$content[] = $close;

	$gallery['innerBlocks']  = $inner;
	$gallery['innerContent'] = $content;
	return $gallery;
}

/**
 * The story's row: a photo-and-text split with the gallery photo on the
 * left and the story's text on the right, or the text on its own when no
 * photo is left for it. An image placed in the story itself isn't shown,
 * since the story's photo comes from the gallery.
 *
 * @param array      $story Parsed "fv-story" group.
 * @param array|null $photo Parsed image block, or null.
 * @return array
 */
function field_and_vine_story_row( $story, $photo ) {
	$inner = array();
	if ( $photo ) {
		$photo['attrs']['fvSlot']  = 'story';
		$photo['attrs']['fvShare'] = field_and_vine_photo_share( 'story' );
		$inner[]                   = $photo;
	}
	foreach ( $story['innerBlocks'] as $block ) {
		if ( 'core/image' !== $block['blockName'] ) {
			$inner[] = $block;
		}
	}

	$class   = 'wp-block-group fv-story ' . ( $photo ? 'fv-split fv-story-split' : 'fv-story-alone' );
	$content = array( '<div class="' . esc_attr( $class ) . '">' );
	foreach ( $inner as $i => $block ) {
		if ( $i > 0 ) {
			$content[] = "\n\n";
		}
		$content[] = null;
	}
	$content[] = '</div>';

	return array(
		'blockName'    => 'core/group',
		'attrs'        => array(
			'className' => trim( str_replace( 'wp-block-group', '', $class ) ),
			'layout'    => array( 'type' => 'default' ),
		),
		'innerBlocks'  => $inner,
		'innerHTML'    => '<div class="' . esc_attr( $class ) . '"></div>',
		'innerContent' => $content,
	);
}

/**
 * Lays out an entry's photos section as the page is shown: the gallery's
 * first photo becomes the lead, followed by the facts row, the gallery's
 * first row, the story beside the next landscape photo, and the rest of the
 * gallery (field_and_vine_gallery_rows()). The gallery is shown as two
 * Gallery blocks, before and after the story. The section is a top-level
 * block of the entry's content, so the inner blocks set here are the ones
 * WordPress renders.
 *
 * @param array $parsed_block Parsed block.
 * @return array
 */
function field_and_vine_layout_entry_photos( $parsed_block ) {
	if ( 'core/group' !== $parsed_block['blockName'] || ! field_and_vine_block_has_class( $parsed_block, 'fv-entry-photos' ) ) {
		return $parsed_block;
	}

	$gallery_at = null;
	$facts_at   = null;
	$story_at   = null;
	foreach ( $parsed_block['innerBlocks'] as $i => $inner ) {
		if ( null === $gallery_at && 'core/gallery' === $inner['blockName'] && field_and_vine_block_has_class( $inner, 'fv-gallery' ) ) {
			$gallery_at = $i;
		} elseif ( null === $facts_at && 'core/group' === $inner['blockName'] && field_and_vine_block_has_class( $inner, 'fv-facts' ) ) {
			$facts_at = $i;
		} elseif ( null === $story_at && 'core/group' === $inner['blockName'] && field_and_vine_block_has_class( $inner, 'fv-story' ) ) {
			$story_at = $i;
		}
	}
	if ( null === $gallery_at ) {
		return $parsed_block;
	}

	// A story that holds only placeholders is left out, so it takes no photo.
	$story = null === $story_at ? null : $parsed_block['innerBlocks'][ $story_at ];
	if ( $story && function_exists( 'field_and_vine_block_status' ) && 'content' !== field_and_vine_block_status( $story ) ) {
		$story = null;
	}

	$gallery = $parsed_block['innerBlocks'][ $gallery_at ];
	$photos  = array_values(
		array_filter(
			$gallery['innerBlocks'],
			function ( $inner ) {
				return 'core/image' === $inner['blockName'];
			}
		)
	);

	$lead = null;
	if ( $photos ) {
		$lead                     = array_shift( $photos );
		$lead['attrs']['fvSlot']  = 'lead';
		$lead['attrs']['fvShare'] = field_and_vine_photo_share( 'lead' );
	}

	$ids = array();
	foreach ( array_merge( $lead ? array( $lead ) : array(), $photos ) as $photo ) {
		if ( ! empty( $photo['attrs']['id'] ) ) {
			$ids[] = (int) $photo['attrs']['id'];
		}
	}
	update_meta_cache( 'post', $ids );

	$shapes = array();
	$narrow = array();
	foreach ( $photos as $photo ) {
		$id       = isset( $photo['attrs']['id'] ) ? (int) $photo['attrs']['id'] : 0;
		$shapes[] = field_and_vine_photo_shape( $id );
		$narrow[] = field_and_vine_photo_is_narrow( $id );
	}

	// The rows before the story, the story's row, and the rows after it.
	$before    = array();
	$after     = array();
	$story_row = null;
	foreach ( field_and_vine_gallery_rows( $shapes, null !== $story, $narrow ) as $row ) {
		if ( 'story' === $row['type'] ) {
			$story_row = $row;
		} elseif ( null === $story_row ) {
			$before[] = $row;
		} else {
			$after[] = $row;
		}
	}

	// The section: the lead photo, the facts row, the first rows, the story and the rest of the photos.
	$blocks = array();
	foreach ( $parsed_block['innerBlocks'] as $i => $inner ) {
		if ( $i === $facts_at || $i === $story_at ) {
			continue;
		}
		if ( $i !== $gallery_at ) {
			$blocks[] = $inner;
			continue;
		}
		if ( $lead ) {
			$blocks[] = $lead;
		}
		if ( null !== $facts_at ) {
			$blocks[] = $parsed_block['innerBlocks'][ $facts_at ];
		}
		if ( $before ) {
			$blocks[] = field_and_vine_gallery_part( $gallery, $photos, $before );
		}
		if ( $story_row ) {
			$photo    = $story_row['items'] ? $photos[ $story_row['items'][0][0] ] : null;
			$blocks[] = field_and_vine_story_row( $story, $photo );
		}
		if ( $after ) {
			$blocks[] = field_and_vine_gallery_part( $gallery, $photos, $after );
		}
	}

	$chunks = $parsed_block['innerContent'];
	$open   = is_string( reset( $chunks ) ) ? reset( $chunks ) : '';
	$close  = count( $chunks ) > 1 && is_string( end( $chunks ) ) ? end( $chunks ) : '';

	$content = array( $open );
	foreach ( $blocks as $i => $inner ) {
		if ( $i > 0 ) {
			$content[] = "\n\n";
		}
		$content[] = null;
	}
	$content[] = $close;

	$parsed_block['innerBlocks']  = $blocks;
	$parsed_block['innerContent'] = $content;
	return $parsed_block;
}
add_filter( 'render_block_data', 'field_and_vine_layout_entry_photos', 20 );

/**
 * A sizes attribute for a photo that takes a share of the content width.
 * The widths follow theme.json: content up to 1200px and side margins of
 * 5vw, between 20px and 64px.
 *
 * @param float $share Share of the content width, up to 1.
 * @return string
 */
function field_and_vine_photo_sizes( $share ) {
	$share = max( 0.1, min( 1.0, (float) $share ) );
	if ( $share >= 1.0 ) {
		return '(min-width: 1328px) 1200px, (min-width: 1280px) calc(100vw - 128px), (min-width: 400px) 90vw, calc(100vw - 40px)';
	}
	$factor = rtrim( rtrim( number_format( $share, 2, '.', '' ), '0' ), '.' );
	return sprintf(
		'(min-width: 1328px) %1$dpx, (min-width: 1280px) calc((100vw - 128px) * %2$s), (min-width: 400px) calc(90vw * %2$s), calc((100vw - 40px) * %2$s)',
		(int) round( 1200 * $share ),
		$factor
	);
}

/**
 * A sizes attribute for the photo of a photo-and-text split, such as the
 * one beside a Project's story: 7 of the split's 12 columns, less its 56px
 * gap, wider than 860px, and the full content width below that, where the
 * split stacks.
 *
 * @return string
 */
function field_and_vine_split_photo_sizes() {
	return '(min-width: 1328px) 667px, (min-width: 1280px) calc((100vw - 184px) * 0.5833), (min-width: 861px) calc((90vw - 56px) * 0.5833), (min-width: 400px) 90vw, calc(100vw - 40px)';
}

/**
 * The phone size of a gallery photo: 560px wide, made for every photo
 * alongside WordPress's own sizes. A photo after the lead takes about half
 * the screen on a phone, about 167px on a 390px phone, which a 3x screen
 * fills with about 500 pixels, so 3x phones load this file in place of the
 * 768px one, and phones of lower density the 360px size below. Desktops need more than 560 pixels for the same photo (600px at
 * 1x), so they keep the files they loaded before. To go back to WordPress's
 * sizes on phones, stop field_and_vine_render_entry_photo() adding it.
 */
const FIELD_AND_VINE_PHONE_PHOTO_SIZE  = 'fv-phone-gallery';
const FIELD_AND_VINE_PHONE_PHOTO_WIDTH = 560;

/**
 * Sizes made for every photo, between WordPress's own 300, 768, 1024 and
 * 1536px, so a phone loads a file close to the width it shows the photo at,
 * whatever its screen's density. WordPress offers them in every photo's
 * srcset, and the browser takes the smallest file at least as wide as the
 * photo shows on its screen:
 *
 * - 360px: a gallery photo in a pair on a phone of up to about 2x density,
 *   such as PageSpeed's test phone, which shows it about 310 pixels wide.
 * - 680px: a photo across a phone's content width, such as the lead, the
 *   photo beside the story, a full-width gallery photo or a card, at up to
 *   about 1.8x, about 650 pixels on PageSpeed's test phone.
 * - 1152px: the same photo on a 3x phone, about 1,060 pixels on a 393px
 *   iPhone, which would otherwise load the 1536px file.
 *
 * A pair's photo on a 3x phone keeps the 560px phone size. Each size's height
 * follows the photo's own shape.
 */
const FIELD_AND_VINE_PHOTO_SIZES = array(
	'fv-360'  => 360,
	'fv-680'  => 680,
	'fv-1152' => 1152,
);

/**
 * Registers the phone size and the sizes between WordPress's own.
 */
function field_and_vine_register_phone_photo_size() {
	add_image_size( FIELD_AND_VINE_PHONE_PHOTO_SIZE, FIELD_AND_VINE_PHONE_PHOTO_WIDTH, 0 );
	foreach ( FIELD_AND_VINE_PHOTO_SIZES as $name => $width ) {
		add_image_size( $name, $width, 0 );
	}
}
add_action( 'after_setup_theme', 'field_and_vine_register_phone_photo_size' );

/**
 * Keeps the phone size out of every srcset WordPress builds, so only the
 * gallery photos that field_and_vine_render_entry_photo() gives it load it,
 * and lead photos, Home's opening, cards and photos beside text keep their
 * files.
 *
 * @param array $sources       Candidates keyed by width.
 * @param array $size_array    Requested width and height.
 * @param string $image_src    The image's address.
 * @param array $image_meta    Media item's metadata.
 * @return array
 */
function field_and_vine_srcset_without_phone_size( $sources, $size_array, $image_src, $image_meta ) {
	$phone = isset( $image_meta['sizes'][ FIELD_AND_VINE_PHONE_PHOTO_SIZE ] ) ? $image_meta['sizes'][ FIELD_AND_VINE_PHONE_PHOTO_SIZE ] : null;
	if ( ! is_array( $sources ) || ! $phone || empty( $phone['width'] ) || empty( $phone['file'] ) ) {
		return $sources;
	}
	$width = (int) $phone['width'];
	if ( isset( $sources[ $width ]['url'] ) && wp_basename( $sources[ $width ]['url'] ) === $phone['file'] ) {
		unset( $sources[ $width ] );
	}
	return $sources;
}
add_filter( 'wp_calculate_image_srcset', 'field_and_vine_srcset_without_phone_size', 10, 4 );

/**
 * A gallery photo's srcset with the phone size added: WordPress's own
 * candidates for the photo, then its phone size. Empty when the photo has no
 * phone size yet, so WordPress adds its usual srcset.
 *
 * @param int    $attachment_id Media item ID.
 * @param string $size          The block's size, such as "large".
 * @return string
 */
function field_and_vine_phone_photo_srcset( $attachment_id, $size ) {
	$meta  = wp_get_attachment_metadata( $attachment_id );
	$phone = is_array( $meta ) && isset( $meta['sizes'][ FIELD_AND_VINE_PHONE_PHOTO_SIZE ] ) ? $meta['sizes'][ FIELD_AND_VINE_PHONE_PHOTO_SIZE ] : null;
	$file  = image_get_intermediate_size( $attachment_id, FIELD_AND_VINE_PHONE_PHOTO_SIZE );
	if ( ! $phone || empty( $phone['width'] ) || ! $file || empty( $file['url'] ) ) {
		return '';
	}
	$srcset = wp_get_attachment_image_srcset( $attachment_id, $size, $meta );
	if ( ! $srcset ) {
		return '';
	}
	return $srcset . ', ' . $file['url'] . ' ' . (int) $phone['width'] . 'w';
}

/**
 * A card's photo on phones: up to 600px wide every card runs the content
 * width, its photo in a 4:3 frame that it fills (object-fit: cover). The
 * sizes attribute WordPress gives a featured image, the whole screen up to
 * 1024px, asks phones for a larger file than the card shows, so phones get a
 * condition of their own in front of it. A photo wider than 4:3 is cropped at
 * the sides to fill the frame, so it shows wider than the card by its share,
 * and asks for that much more. Wider screens keep WordPress's sizes, as does
 * "auto", which lets a browser that supports it measure a lazy-loaded card
 * itself.
 *
 * @param string $content Rendered featured image.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_card_photo_sizes( $content, $block ) {
	if ( '' === $content ) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( ! $tags->next_tag( 'img' ) ) {
		return $content;
	}
	$sizes = (string) $tags->get_attribute( 'sizes' );
	$width = (int) $tags->get_attribute( 'width' );
	$high  = (int) $tags->get_attribute( 'height' );
	if ( '' === $sizes || $width <= 0 || $high <= 0 ) {
		return $content;
	}

	$factor = max( 1.0, ( $width / $high ) / ( 4 / 3 ) );
	$factor = rtrim( rtrim( number_format( $factor, 2, '.', '' ), '0' ), '.' );
	$phone  = '1' === $factor
		? '(max-width: 399px) calc(100vw - 40px), (max-width: 600px) 90vw'
		: sprintf( '(max-width: 399px) calc((100vw - 40px) * %1$s), (max-width: 600px) calc(90vw * %1$s)', $factor );

	$parts = array_map( 'trim', explode( ',', $sizes, 2 ) );
	if ( 'auto' === strtolower( $parts[0] ) ) {
		$sizes = 'auto, ' . $phone . ( isset( $parts[1] ) && '' !== $parts[1] ? ', ' . $parts[1] : '' );
	} else {
		$sizes = $phone . ', ' . $sizes;
	}
	$tags->set_attribute( 'sizes', $sizes );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'field_and_vine_card_photo_sizes', 20, 2 );

/**
 * Renders an entry photo's slot and any image's plan mark: the figure gets
 * "fv-photo" and its slot's class ("fv-slot-lead", "fv-slot-landscape",
 * "fv-slot-portrait", "fv-slot-wide" or "fv-slot-story"), the image a sizes
 * attribute for the width it shows at, and a plan "fv-plan", so it shows
 * whole.
 *
 * @param string $content Rendered image.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_render_entry_photo( $content, $block ) {
	$slot    = isset( $block['attrs']['fvSlot'] ) ? sanitize_html_class( (string) $block['attrs']['fvSlot'] ) : '';
	$is_plan = function_exists( 'field_and_vine_is_plan' ) && ! empty( $block['attrs']['id'] ) && field_and_vine_is_plan( (int) $block['attrs']['id'] );
	if ( '' === $slot && ! $is_plan ) {
		return $content;
	}

	$tags = new WP_HTML_Tag_Processor( $content );
	if ( ! $tags->next_tag( 'figure' ) ) {
		return $content;
	}
	if ( '' !== $slot ) {
		$tags->add_class( 'fv-photo' );
		$tags->add_class( 'fv-slot-' . $slot );
	}
	if ( $is_plan ) {
		$tags->add_class( 'fv-plan' );
	}
	if ( '' !== $slot && $tags->next_tag( 'img' ) ) {
		$share = isset( $block['attrs']['fvShare'] ) ? (float) $block['attrs']['fvShare'] : 0.5;
		$tags->set_attribute( 'sizes', 'story' === $slot ? field_and_vine_split_photo_sizes() : field_and_vine_photo_sizes( $share ) );

		/*
		 * Gallery photos after the lead also offer their phone size, where
		 * the photo is at least that wide on a desktop (1200px of content),
		 * so desktops keep their files. The photo beside the story is a photo
		 * beside text, which runs the full width on phones, so it keeps
		 * WordPress's sizes.
		 */
		if ( ! in_array( $slot, array( 'lead', 'story' ), true ) && 1200 * $share >= FIELD_AND_VINE_PHONE_PHOTO_WIDTH && ! empty( $block['attrs']['id'] ) && ! $tags->get_attribute( 'srcset' ) ) {
			$size   = isset( $block['attrs']['sizeSlug'] ) && is_string( $block['attrs']['sizeSlug'] ) ? $block['attrs']['sizeSlug'] : 'full';
			$srcset = field_and_vine_phone_photo_srcset( (int) $block['attrs']['id'], $size );
			if ( '' !== $srcset ) {
				$tags->set_attribute( 'srcset', $srcset );
			}
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'field_and_vine_render_entry_photo', 10, 2 );

/**
 * Marks a featured image that is a plan, such as a planned home's concept
 * plan on its card, so it shows whole.
 *
 * @param string        $content  Rendered featured image.
 * @param array         $block    Parsed block.
 * @param WP_Block|null $instance Block instance, with the post in its context.
 * @return string
 */
function field_and_vine_render_featured_plan( $content, $block, $instance = null ) {
	if ( '' === $content || ! function_exists( 'field_and_vine_is_plan' ) ) {
		return $content;
	}
	$post_id = ( $instance instanceof WP_Block && isset( $instance->context['postId'] ) ) ? (int) $instance->context['postId'] : (int) get_the_ID();
	if ( ! field_and_vine_is_plan( (int) get_post_thumbnail_id( $post_id ) ) ) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag() ) {
		$tags->add_class( 'fv-plan' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'field_and_vine_render_featured_plan', 10, 3 );

/**
 * Loads the larger view on Project and Listing pages: tapping or clicking a
 * gallery photo opens it whole, with previous and next.
 */
function field_and_vine_enqueue_gallery_view() {
	if ( ! is_singular( array( 'fv_project', 'fv_listing' ) ) ) {
		return;
	}
	wp_enqueue_script(
		'field-and-vine-gallery',
		get_theme_file_uri( 'assets/js/gallery.js' ),
		array(),
		field_and_vine_theme_version() . '-' . (string) filemtime( get_theme_file_path( 'assets/js/gallery.js' ) ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'field_and_vine_enqueue_gallery_view' );
