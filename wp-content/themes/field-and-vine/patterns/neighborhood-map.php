<?php
/**
 * Title: Neighborhood map
 * Slug: field-and-vine/neighborhood-map
 * Categories: field-and-vine-sections
 * Description: The illustrative Belle Meade plan in brand colors, with its lots numbered and no sale or build status, and an invitation to ask what is available. Its section's anchor, lot-map, is the target of the page's "View the lot map" link.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

$field_and_vine_map = field_and_vine_theme_file_path_url( 'assets/images/belle-meade-map.svg' );
?>
<!-- wp:group {"tagName":"section","anchor":"lot-map","align":"full","className":"fv-section","layout":{"type":"constrained"}} -->
<section id="lot-map" class="wp-block-group alignfull fv-section">
<!-- wp:group {"className":"fv-head","layout":{"type":"default"}} -->
<div class="wp-block-group fv-head">
<!-- wp:group {"className":"fv-head-title","layout":{"type":"default"}} -->
<div class="wp-block-group fv-head-title">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">[Label]</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">[Section heading]</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"fv-head-line","fontSize":"small"} -->
<p class="fv-head-line has-small-font-size">[One line on the neighborhood]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fv-map"} -->
<figure class="wp-block-image size-full fv-map"><img src="<?php echo esc_url( $field_and_vine_map ); ?>" alt="Illustrative neighborhood plan of Belle Meade, with its 48 homesites numbered, its streets, green space, pond, and the clubhouse and pool at the southeast corner"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/contact/">Ask what is available</a></p>
<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
