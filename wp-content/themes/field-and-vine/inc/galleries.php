<?php
/**
 * Project and Listing galleries: the lead photo, then the facts row, then
 * the rest of the photos in rows set by each photo's own shape; plans shown
 * whole; and the larger view a gallery photo opens.
 *
 * An entry's photos are one Gallery block in its "fv-entry-photos" section,
 * followed by its facts row, so editors add and order photos in one place.
 * The layout is worked out as the page is shown, so a new photo takes its
 * place without anyone marking it.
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
 * Sets the photos after the lead into rows of two by shape, keeping their
 * order as far as pairing allows: two landscape photos side by side, or two
 * portrait photos side by side in portrait slots. A row is placed when its
 * second photo comes up. What is left at the end:
 *
 * - one landscape and one portrait: side by side at the same height ("mixed");
 * - one portrait only: beside the last two landscape photos, stacked ("trio");
 *   with no landscape pair to join, it stands alone in a portrait slot;
 * - one landscape only: across the full width ("wide").
 *
 * Each row lists its photos as array( index, slot ), the slot being
 * "landscape", "portrait" or "wide".
 *
 * @param string[] $shapes Each photo's shape, in the editor's order.
 * @return array[] Rows, each array( 'type' => string, 'items' => array[] ).
 */
function field_and_vine_gallery_rows( $shapes ) {
	$rows = array();
	$wait = array(
		'landscape' => null,
		'portrait'  => null,
	);

	foreach ( array_values( $shapes ) as $index => $shape ) {
		$shape = 'portrait' === $shape ? 'portrait' : 'landscape';
		if ( null === $wait[ $shape ] ) {
			$wait[ $shape ] = $index;
			continue;
		}
		$rows[]         = array(
			'type'  => $shape . 's',
			'items' => array( array( $wait[ $shape ], $shape ), array( $index, $shape ) ),
		);
		$wait[ $shape ] = null;
	}

	$landscape = $wait['landscape'];
	$portrait  = $wait['portrait'];

	if ( null !== $portrait && null !== $landscape ) {
		$rows[] = array(
			'type'  => 'mixed',
			'items' => array( array( $portrait, 'portrait' ), array( $landscape, 'landscape' ) ),
		);
	} elseif ( null !== $portrait ) {
		$pair = null;
		for ( $i = count( $rows ) - 1; $i >= 0; $i-- ) {
			if ( 'landscapes' === $rows[ $i ]['type'] ) {
				$pair = $rows[ $i ]['items'];
				array_splice( $rows, $i, 1 );
				break;
			}
		}
		$rows[] = $pair
			? array(
				'type'  => 'trio',
				'items' => array_merge( array( array( $portrait, 'portrait' ) ), $pair ),
			)
			: array(
				'type'  => 'single',
				'items' => array( array( $portrait, 'portrait' ) ),
			);
	} elseif ( null !== $landscape ) {
		$rows[] = array(
			'type'  => 'wide',
			'items' => array( array( $landscape, 'wide' ) ),
		);
	}

	return $rows;
}

/**
 * The share of the content width a photo takes in each row and slot, for its
 * sizes attribute. A mixed row's columns are 9:16 and a trio's 9:8, so each
 * photo keeps its slot's shape at the row's height.
 *
 * @param string $row  Row type.
 * @param string $slot Slot.
 * @return float
 */
function field_and_vine_photo_share( $row, $slot ) {
	if ( 'wide' === $slot ) {
		return 1.0;
	}
	if ( 'mixed' === $row ) {
		return 'portrait' === $slot ? 0.36 : 0.64;
	}
	if ( 'trio' === $row ) {
		return 'portrait' === $slot ? 0.53 : 0.47;
	}
	return 0.5;
}

/**
 * Lays out an entry's photos section as the page is shown: the gallery's
 * first photo becomes the lead, followed by the facts row and then the rest
 * of the photos in rows (field_and_vine_gallery_rows()). Each photo carries
 * its slot in the "fvSlot" attribute and its width share in "fvShare", which
 * field_and_vine_render_entry_photo() turns into classes and a sizes
 * attribute. The section is a top-level block of the entry's content, so
 * the inner blocks set here are the ones WordPress renders.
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
	foreach ( $parsed_block['innerBlocks'] as $i => $inner ) {
		if ( null === $gallery_at && 'core/gallery' === $inner['blockName'] && field_and_vine_block_has_class( $inner, 'fv-gallery' ) ) {
			$gallery_at = $i;
		} elseif ( null === $facts_at && 'core/group' === $inner['blockName'] && field_and_vine_block_has_class( $inner, 'fv-facts' ) ) {
			$facts_at = $i;
		}
	}
	if ( null === $gallery_at ) {
		return $parsed_block;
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
	if ( ! $photos ) {
		return $parsed_block;
	}

	$lead                    = array_shift( $photos );
	$lead['attrs']['fvSlot'] = 'lead';
	$lead['attrs']['fvShare'] = 1.0;

	// The rest of the photos, row by row, each row a wrapper around its photos.
	$chunks = $gallery['innerContent'];
	$open   = is_string( reset( $chunks ) ) ? reset( $chunks ) : '';
	$close  = count( $chunks ) > 1 && is_string( end( $chunks ) ) ? end( $chunks ) : '';

	$ids = array();
	foreach ( $photos as $photo ) {
		if ( ! empty( $photo['attrs']['id'] ) ) {
			$ids[] = (int) $photo['attrs']['id'];
		}
	}
	if ( ! empty( $lead['attrs']['id'] ) ) {
		$ids[] = (int) $lead['attrs']['id'];
	}
	update_meta_cache( 'post', $ids );

	$shapes = array();
	foreach ( $photos as $photo ) {
		$shapes[] = field_and_vine_photo_shape( isset( $photo['attrs']['id'] ) ? (int) $photo['attrs']['id'] : 0 );
	}

	$rest    = array();
	$content = array( $open );
	foreach ( field_and_vine_gallery_rows( $shapes ) as $row ) {
		$content[] = '<div class="fv-gallery-row fv-gallery-row-' . $row['type'] . '">';
		foreach ( $row['items'] as $item ) {
			list( $index, $slot ) = $item;
			$photo                     = $photos[ $index ];
			$photo['attrs']['fvSlot']  = $slot;
			$photo['attrs']['fvShare'] = field_and_vine_photo_share( $row['type'], $slot );
			$rest[]                    = $photo;
			$content[]                 = null;
		}
		$content[] = '</div>';
	}
	$content[] = $close;

	$gallery['innerBlocks']  = $rest;
	$gallery['innerContent'] = $content;

	// The section: the lead photo, the facts row, then the rest of the photos.
	$blocks = array();
	foreach ( $parsed_block['innerBlocks'] as $i => $inner ) {
		if ( $i === $facts_at ) {
			continue;
		}
		if ( $i !== $gallery_at ) {
			$blocks[] = $inner;
			continue;
		}
		$blocks[] = $lead;
		if ( null !== $facts_at ) {
			$blocks[] = $parsed_block['innerBlocks'][ $facts_at ];
		}
		if ( $rest ) {
			$blocks[] = $gallery;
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
 * The phone size of a gallery photo: 560px wide, made for every photo
 * alongside WordPress's own sizes. A photo after the lead takes about half
 * the screen on a phone, about 167px on a 390px phone, which a 3x screen
 * fills with about 500 pixels, so phones load this file in place of the
 * 768px one. Desktops need more than 560 pixels for the same photo (600px at
 * 1x), so they keep the files they loaded before. To go back to WordPress's
 * sizes on phones, stop field_and_vine_render_entry_photo() adding it.
 */
const FIELD_AND_VINE_PHONE_PHOTO_SIZE  = 'fv-phone-gallery';
const FIELD_AND_VINE_PHONE_PHOTO_WIDTH = 560;

/**
 * Registers the phone size. Its height follows each photo's own shape.
 */
function field_and_vine_register_phone_photo_size() {
	add_image_size( FIELD_AND_VINE_PHONE_PHOTO_SIZE, FIELD_AND_VINE_PHONE_PHOTO_WIDTH, 0 );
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
 * Renders an entry photo's slot and any image's plan mark: the figure gets
 * "fv-photo" and its slot's class ("fv-slot-lead", "fv-slot-landscape",
 * "fv-slot-portrait" or "fv-slot-wide"), the image a sizes attribute for the
 * width it shows at, and a plan "fv-plan", so it shows whole.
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
		$tags->set_attribute( 'sizes', field_and_vine_photo_sizes( $share ) );

		/*
		 * Photos after the lead also offer their phone size, where the photo
		 * is at least that wide on a desktop (1200px of content), so desktops
		 * keep their files. A portrait beside one landscape photo, 432px wide
		 * there, keeps WordPress's sizes.
		 */
		if ( 'lead' !== $slot && 1200 * $share >= FIELD_AND_VINE_PHONE_PHOTO_WIDTH && ! empty( $block['attrs']['id'] ) && ! $tags->get_attribute( 'srcset' ) ) {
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
