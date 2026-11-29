<?php
/**
 * How the theme's blocks render: the menu's current page, blocks whose bound
 * detail is not set, the footer's social links and the gallery photos' sizes.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * The path of the section the visitor is in, such as /our-work/. A Project
 * belongs to Our Work and a Listing to Available.
 *
 * @return string
 */
function field_and_vine_current_section_path() {
	static $path = null;
	if ( null !== $path ) {
		return $path;
	}

	if ( is_singular( 'fv_project' ) ) {
		$url = home_url( '/our-work/' );
	} elseif ( is_singular( 'fv_listing' ) ) {
		$url = home_url( '/available/' );
	} elseif ( is_singular() ) {
		$url = (string) get_permalink();
	} else {
		$url = '';
	}

	$path = field_and_vine_url_path( $url );
	return $path;
}

/**
 * A URL's path with a trailing slash, or an empty string.
 *
 * @param string $url Absolute or root-relative URL.
 * @return string
 */
function field_and_vine_url_path( $url ) {
	$path = wp_parse_url( (string) $url, PHP_URL_PATH );
	return is_string( $path ) && '' !== $path ? trailingslashit( $path ) : '';
}

/**
 * Marks the menu link of the page or section the visitor is on, so the
 * current page is underlined and announced to screen readers.
 *
 * @param string $content Rendered link.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_mark_current_menu_link( $content, $block ) {
	$url     = isset( $block['attrs']['url'] ) ? $block['attrs']['url'] : '';
	$current = field_and_vine_current_section_path();
	if ( '' === $current || field_and_vine_url_path( $url ) !== $current || field_and_vine_url_path( home_url( '/' ) ) === $current ) {
		return $content;
	}

	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( 'li' ) ) {
		$tags->add_class( 'current-menu-item' );
	}
	if ( $tags->next_tag( 'a' ) ) {
		$tags->set_attribute( 'aria-current', 'page' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'field_and_vine_mark_current_menu_link', 10, 2 );

/**
 * Marks the header's Contact button on the Contact page.
 *
 * @param string $content Rendered button.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_mark_current_button( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'fv-header-contact' ) ) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( 'a' ) && field_and_vine_url_path( (string) $tags->get_attribute( 'href' ) ) === field_and_vine_current_section_path() ) {
		$tags->set_attribute( 'aria-current', 'page' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/button', 'field_and_vine_mark_current_button', 10, 2 );

/**
 * Leaves out a paragraph or heading whose bound value is empty, such as a
 * site detail that is not set or a Project field left blank, so no empty
 * line or stray label shows.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_hide_empty_bound_block( $content, $block ) {
	if ( empty( $block['attrs']['metadata']['bindings'] ) ) {
		return $content;
	}
	return '' === trim( html_entity_decode( wp_strip_all_tags( $content ) ) ) ? '' : $content;
}
add_filter( 'render_block_core/paragraph', 'field_and_vine_hide_empty_bound_block', 20, 2 );
add_filter( 'render_block_core/heading', 'field_and_vine_hide_empty_bound_block', 20, 2 );

/**
 * Fills the footer's place for social links, a group with the class
 * "fv-social-links", from Settings → Site details. With no links set, the
 * place is left out.
 *
 * @param string $content Rendered group.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_render_social_links( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'fv-social-links' ) ) {
		return $content;
	}

	$links = function_exists( 'field_and_vine_site_detail' ) ? (array) field_and_vine_site_detail( 'social_links' ) : array();
	$items = '';
	foreach ( $links as $url ) {
		$items .= sprintf(
			'<li><a href="%1$s" rel="noopener me">%2$s</a></li>',
			esc_url( $url ),
			esc_html( field_and_vine_social_link_name( $url ) )
		);
	}
	if ( '' === $items ) {
		return '';
	}
	return sprintf(
		'<ul class="fv-social-links" aria-label="%1$s">%2$s</ul>',
		esc_attr__( 'Social links', 'field-and-vine' ),
		$items
	);
}
add_filter( 'render_block_core/group', 'field_and_vine_render_social_links', 10, 2 );

/**
 * A social profile's name for its link, such as "Instagram" for an
 * instagram.com address; otherwise the address's host.
 *
 * @param string $url Profile address.
 * @return string
 */
function field_and_vine_social_link_name( $url ) {
	$host  = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$host  = preg_replace( '/^(www\.|m\.)/', '', $host );
	$names = array(
		'instagram.com' => 'Instagram',
		'facebook.com'  => 'Facebook',
		'linkedin.com'  => 'LinkedIn',
		'houzz.com'     => 'Houzz',
		'pinterest.com' => 'Pinterest',
		'youtube.com'   => 'YouTube',
		'x.com'         => 'X',
		'twitter.com'   => 'X',
		'threads.net'   => 'Threads',
	);
	return isset( $names[ $host ] ) ? $names[ $host ] : $host;
}

/**
 * Tells the browser how wide each photo of a Project or Listing gallery (the
 * "fv-gallery" Gallery) shows, so it picks a file large enough for it. Left to
 * WordPress, the "large" size's sizes attribute caps every photo at 1024px,
 * so the first photo, which runs the full content width of up to 1200px,
 * would load the 1024px file and be enlarged. The other photos sit two to a
 * row with a 16px gap. The widths follow theme.json: content up to 1200px and
 * side margins of 5vw, between 20px and 64px.
 *
 * @param string $content Rendered gallery.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_gallery_image_sizes( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'fv-gallery' ) ) {
		return $content;
	}

	$lead = '(min-width: 1328px) 1200px, (min-width: 1280px) calc(100vw - 128px), (min-width: 400px) 90vw, calc(100vw - 40px)';
	$pair = '(min-width: 1328px) 592px, (min-width: 1280px) calc(50vw - 72px), (min-width: 400px) calc(45vw - 8px), calc(50vw - 28px)';

	// WordPress adds each photo's srcset after the blocks render, and keeps a
	// sizes attribute that is already there, so it is set on every photo here.
	$tags  = new WP_HTML_Tag_Processor( $content );
	$first = true;
	while ( $tags->next_tag( 'img' ) ) {
		$tags->set_attribute( 'sizes', $first ? $lead : $pair );
		$first = false;
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/gallery', 'field_and_vine_gallery_image_sizes', 10, 2 );

/**
 * Gives the Belle Meade map (the "fv-map" Image) the plan's own width and
 * height, read from the SVG file, so the browser keeps its space while it
 * loads and the page doesn't shift. Pages built from the pattern keep the
 * image's markup in their content, so the size is added as the page shows.
 *
 * @param string $content Rendered image.
 * @param array  $block   Parsed block.
 * @return string
 */
function field_and_vine_map_image_size( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'fv-map' ) ) {
		return $content;
	}

	$size = field_and_vine_map_size();
	if ( ! $size ) {
		return $content;
	}

	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( 'img' ) && null === $tags->get_attribute( 'width' ) && null === $tags->get_attribute( 'height' ) ) {
		$tags->set_attribute( 'width', (string) $size[0] );
		$tags->set_attribute( 'height', (string) $size[1] );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'field_and_vine_map_image_size', 10, 2 );

/**
 * The map's width and height from its SVG's root element, or null.
 *
 * @return int[]|null
 */
function field_and_vine_map_size() {
	static $size = false;
	if ( false !== $size ) {
		return $size;
	}

	$size = null;
	$head = file_get_contents( get_theme_file_path( 'assets/images/belle-meade-map.svg' ), false, null, 0, 1024 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( is_string( $head ) && preg_match( '/<svg\b[^>]*\bwidth="(\d+)"[^>]*\bheight="(\d+)"/', $head, $match ) ) {
		$size = array( (int) $match[1], (int) $match[2] );
	}
	return $size;
}
