<?php
/**
 * Home's opening photo: one photo from a set of three to five, chosen as the
 * page loads.
 *
 * The set is a Gallery block with the class "fv-opening-photos" in Home's
 * opening, so the photos are added, removed and replaced in the editor like
 * any gallery. The page is cached whole, so the choice can't be made on the
 * server: the opening is shown with an empty image, and a small script right
 * after it picks one photo from the set and fills the image in before the
 * browser first paints it, so no other photo shows first. The same photo
 * isn't picked twice in a row in one browser where it can remember the last.
 * Without the script, the first photo of the set shows.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * The opening's photos from the set's images, in the editor's order. Each
 * carries what its image needs: the file, its sizes for the browser to choose
 * from, its own width and height, and its alt text.
 *
 * @param array $block Parsed Gallery block.
 * @return array[]
 */
function field_and_vine_opening_photo_set( $block ) {
	$photos = array();
	foreach ( (array) $block['innerBlocks'] as $inner ) {
		$id = isset( $inner['attrs']['id'] ) ? (int) $inner['attrs']['id'] : 0;
		if ( 'core/image' !== $inner['blockName'] || ! $id || ! wp_attachment_is_image( $id ) ) {
			continue;
		}

		$image = wp_get_attachment_image_src( $id, 'full' );
		if ( ! $image ) {
			continue;
		}

		$photos[] = array(
			'src'    => $image[0],
			'srcset' => (string) wp_get_attachment_image_srcset( $id, 'full' ),
			'w'      => (int) $image[1],
			'h'      => (int) $image[2],
			'alt'    => trim( wp_strip_all_tags( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ),
		);
	}
	return $photos;
}

/**
 * One opening image's attributes as HTML.
 *
 * @param array $photo A photo from field_and_vine_opening_photo_set().
 * @return string
 */
function field_and_vine_opening_image_attributes( $photo ) {
	$html = sprintf(
		'src="%1$s" alt="%2$s" width="%3$d" height="%4$d" sizes="100vw"',
		esc_url( $photo['src'] ),
		esc_attr( $photo['alt'] ),
		$photo['w'],
		$photo['h']
	);
	if ( '' !== $photo['srcset'] ) {
		$html .= sprintf( ' srcset="%s"', esc_attr( $photo['srcset'] ) );
	}
	return $html;
}

/**
 * Shows the opening's set as one photo, chosen in the visitor's browser.
 *
 * @param string $content Rendered gallery.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_render_opening_photos( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( ! preg_match( '/(^|\s)fv-opening-photos(\s|$)/', $class ) ) {
		return $content;
	}

	$photos = field_and_vine_opening_photo_set( $block );
	if ( ! $photos ) {
		return '';
	}

	if ( 1 === count( $photos ) ) {
		return sprintf(
			'<figure class="wp-block-image fv-opening-photo"><img %s fetchpriority="high" decoding="async"></figure>',
			field_and_vine_opening_image_attributes( $photos[0] )
		);
	}

	// Picks a photo, skipping the one this browser showed last, and fills in the empty image.
	$script = '(function(f){var p=JSON.parse(f.getAttribute("data-fv-photos")),i=f.querySelector("img"),n=p.length,c=Math.floor(Math.random()*n),k="fvOpeningPhoto";'
		. 'try{var l=parseInt(localStorage.getItem(k),10);if(c===l){c=(l+1+Math.floor(Math.random()*(n-1)))%n}localStorage.setItem(k,String(c))}catch(e){}'
		. 'p=p[c];i.alt=p.alt;i.width=p.w;i.height=p.h;if(p.srcset){i.srcset=p.srcset}i.src=p.src;i.hidden=false})(document.currentScript.parentNode);';

	return sprintf(
		'<figure class="wp-block-image fv-opening-photo" data-fv-photos="%1$s"><img alt="" sizes="100vw" fetchpriority="high" decoding="async" hidden><script>%2$s</script><noscript><img %3$s></noscript></figure>',
		esc_attr( wp_json_encode( $photos ) ),
		$script,
		field_and_vine_opening_image_attributes( $photos[0] )
	);
}
add_filter( 'render_block_core/gallery', 'field_and_vine_render_opening_photos', 10, 2 );
