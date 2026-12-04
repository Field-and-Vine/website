<?php
/**
 * Title: Not found, Lot 404
 * Slug: field-and-vine/not-found
 * Categories: field-and-vine-sections
 * Inserter: no
 * Description: The 404 page's photo-and-text split carrying its title: the Lot 404 illustration across two of the content grid's three columns, and its label, two-line heading, line and two links in the third. No closing invitation; its links do that job.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

$field_and_vine_lot_404 = field_and_vine_theme_file_path_url( 'assets/images/lot-404.svg' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section fv-not-found","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section fv-not-found">
<!-- wp:group {"className":"fv-split","layout":{"type":"default"}} -->
<div class="wp-block-group fv-split">
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"fv-illustration"} -->
<figure class="wp-block-image size-full fv-illustration"><img src="<?php echo esc_url( $field_and_vine_lot_404 ); ?>" alt="An empty lakeshore lot with tall pines, a dock reaching into the lake with two Adirondack chairs at its end, and a sign reading Lot 404 with a gull perched on top." width="1576" height="1060" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"fv-split-text","layout":{"type":"default"}} -->
<div class="wp-block-group fv-split-text">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><span class="fv-line">This page isn’t here.</span> <span class="fv-line">A lake house could be.</span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>You’ve stumbled across Lot 404. We think it has potential.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fv-link-row","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group fv-link-row">
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/">Take me home</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/available/">See places to build</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
