<?php
/**
 * Photo files: every JPEG photo is delivered as WebP, at quality 82, and an
 * image block always shows its media item's current file.
 *
 * WordPress makes a photo's sizes when it is uploaded. With JPEG mapped to
 * WebP here, it writes each size, and the full size at the photo's own pixel
 * width and height, as WebP, and keeps the uploaded JPEG untouched as the
 * media item's original, which later sizes are made from. Uploads made in the
 * block editor, whose sizes the browser may make, follow the same mapping,
 * since WordPress tells the browser the format to make them in. If the
 * server's image editor can't write WebP, WordPress keeps JPEG. PNG and other
 * formats stay as they are, such as the Site Icon.
 *
 * WebP is saved at quality 82, the quality WordPress uses for JPEG. Left to
 * itself, WordPress saves WebP at 86, at which detailed photos come out about
 * as large as the JPEGs they replace; at 82 they are about a sixth smaller and
 * still closer to the original. Other formats keep WordPress's own quality.
 *
 * Photos already in the media library get their WebP files, at this quality,
 * when their sizes are made again with WP-CLI's "wp media regenerate", which
 * works from each original.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Makes WordPress save JPEG photos' sizes, and their full size, as WebP.
 *
 * @param array $formats Source MIME type => MIME type to save it as.
 * @return array
 */
function field_and_vine_photo_output_format( $formats ) {
	$formats               = is_array( $formats ) ? $formats : array();
	$formats['image/jpeg'] = 'image/webp';
	return $formats;
}
add_filter( 'image_editor_output_format', 'field_and_vine_photo_output_format' );

/**
 * Saves WebP at quality 82 instead of WordPress's 86 for WebP. Applies to
 * every WebP WordPress writes, the sizes made from a JPEG and from a WebP
 * upload alike, and to the quality WordPress reports for sizes the browser
 * makes. Any other format's quality passes through unchanged.
 *
 * @param int    $quality   Quality WordPress would use.
 * @param string $mime_type MIME type being saved.
 * @return int
 */
function field_and_vine_photo_quality( $quality, $mime_type ) {
	return 'image/webp' === $mime_type ? 82 : $quality;
}
add_filter( 'wp_editor_set_quality', 'field_and_vine_photo_quality', 10, 2 );

/**
 * Points an image block at its media item's current file for the block's
 * size. A page's saved content keeps the address the photo had when it was
 * placed, such as its JPEG; once the sizes are made again as WebP, that file
 * is gone, and WordPress adds no srcset to an address it doesn't recognize.
 * Runs before the theme's own image filters and before WordPress adds the
 * srcset, so both see the current file.
 *
 * @param string $content Rendered image block.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_current_photo_file( $content, $block ) {
	$id = isset( $block['attrs']['id'] ) ? (int) $block['attrs']['id'] : 0;
	if ( $id <= 0 || '' === $content || ! wp_attachment_is_image( $id ) ) {
		return $content;
	}

	$size = isset( $block['attrs']['sizeSlug'] ) && is_string( $block['attrs']['sizeSlug'] ) ? $block['attrs']['sizeSlug'] : 'full';
	$url  = wp_get_attachment_image_url( $id, $size );
	if ( ! $url ) {
		return $content;
	}

	$tags = new WP_HTML_Tag_Processor( $content );
	if ( ! $tags->next_tag( 'img' ) ) {
		return $content;
	}
	$src = (string) $tags->get_attribute( 'src' );
	if ( '' === $src || ! str_contains( $src, '/wp-content/uploads/' ) || wp_basename( strtok( $src, '?' ) ) === wp_basename( $url ) ) {
		return $content;
	}

	// Keep the address's form, relative or with the host, as content has it.
	$path = wp_parse_url( $url, PHP_URL_PATH );
	$tags->set_attribute( 'src', preg_match( '#^https?://#i', $src ) ? $url : $path );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'field_and_vine_current_photo_file', 5, 2 );
