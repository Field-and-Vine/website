<?php
/**
 * Theme setup: stylesheets, block styles, pattern categories and the
 * patterns WordPress would otherwise offer.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * The theme's version, used to refresh cached stylesheets and scripts.
 *
 * @return string
 */
function field_and_vine_theme_version() {
	return (string) wp_get_theme( get_template() )->get( 'Version' );
}

/**
 * The address of a file in the theme, relative to the site's root, such as
 * /wp-content/themes/field-and-vine/assets/images/logo-secondary.svg.
 *
 * Patterns inserted into a page keep their addresses in the page's content,
 * and content moves from Development to Production with the database, so
 * those addresses carry no host.
 *
 * @param string $file Path inside the theme.
 * @return string
 */
function field_and_vine_theme_file_path_url( $file ) {
	return wp_make_link_relative( get_theme_file_uri( $file ) );
}

/**
 * Sets up the theme's editor style and leaves out WordPress's own patterns,
 * so the editor offers only the site's.
 */
function field_and_vine_setup() {
	add_editor_style( 'style.css' );
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'field_and_vine_setup' );

// Patterns from the WordPress.org directory would arrive from outside the site.
add_filter( 'should_load_remote_block_patterns', '__return_false' );

/**
 * Loads the theme stylesheet on the front end.
 */
function field_and_vine_enqueue_styles() {
	wp_enqueue_style(
		'field-and-vine-style',
		get_parent_theme_file_uri( 'style.css' ),
		array(),
		field_and_vine_theme_version() . '-' . (string) filemtime( get_parent_theme_file_path( 'style.css' ) )
	);
}
add_action( 'wp_enqueue_scripts', 'field_and_vine_enqueue_styles' );

/**
 * Asks the browser for the headline font first, with the stylesheet, so
 * every page's main heading, such as Home's opening heading, shows in its
 * own font from the first paint rather than swapping in after it.
 */
function field_and_vine_preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/newsreader-titles.woff2' ) )
	);
}
add_action( 'wp_head', 'field_and_vine_preload_fonts', 1 );

/**
 * The block styles the Screen Brand Standards' components use, offered in
 * the editor's Styles panel.
 */
function field_and_vine_register_block_styles() {
	$styles = array(
		'core/paragraph' => array(
			'fv-label' => __( 'Label', 'field-and-vine' ),
			'fv-arrow' => __( 'Arrow link', 'field-and-vine' ),
		),
		'core/heading'   => array(
			'fv-label' => __( 'Label', 'field-and-vine' ),
		),
		'core/group'     => array(
			'fv-card' => __( 'Card', 'field-and-vine' ),
		),
	);
	foreach ( $styles as $block => $block_styles ) {
		foreach ( $block_styles as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'field_and_vine_register_block_styles' );

/**
 * The categories the site's patterns are grouped under in the inserter.
 */
function field_and_vine_register_pattern_categories() {
	$categories = array(
		'field-and-vine-sections'  => __( 'Field and Vine: sections', 'field-and-vine' ),
		'field-and-vine-cards'     => __( 'Field and Vine: cards', 'field-and-vine' ),
		'field-and-vine-galleries' => __( 'Field and Vine: galleries', 'field-and-vine' ),
		'field-and-vine-entries'   => __( 'Field and Vine: project and listing pages', 'field-and-vine' ),
		'field-and-vine-contact'   => __( 'Field and Vine: invitations and contact', 'field-and-vine' ),
	);
	foreach ( $categories as $slug => $label ) {
		register_block_pattern_category( $slug, array( 'label' => $label ) );
	}
}
add_action( 'init', 'field_and_vine_register_pattern_categories' );
