<?php
/**
 * Title: Our Work gallery
 * Slug: field-and-vine/our-work-gallery
 * Categories: field-and-vine-galleries
 * Description: Our Work's custom homes, in the order their Order sets, as a gallery on one three-column grid: a large card beside two stacked cards, then rows of three alternating with the same group set the other way round, and rows of two at the end. Homes being built carry an "Under construction" tag, and a home for sale links to its listing.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section fv-gallery-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section fv-gallery-section">
<!-- wp:query {"queryId":2,"query":{"perPage":100,"pages":0,"offset":0,"postType":"fv_project","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"fvType":["new-home"]},"className":"fv-query-gallery"} -->
<div class="wp-block-query fv-query-gallery">
<!-- wp:post-template {"className":"fv-cards fv-card-gallery"} -->

<!-- wp:group {"className":"is-style-fv-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-fv-card">
<!-- wp:post-featured-image {"aspectRatio":"4/3","sizeSlug":"large"} /-->

<!-- wp:paragraph {"className":"fv-tag","metadata":{"bindings":{"content":{"source":"field-and-vine/entry","args":{"key":"fv_card_tag"}}}}} -->
<p class="fv-tag"></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fv-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group fv-card-body">
<!-- wp:paragraph {"className":"is-style-fv-label","metadata":{"bindings":{"content":{"source":"field-and-vine/entry","args":{"key":"fv_location"}}}}} -->
<p class="is-style-fv-label"></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"card-title"} /-->

<!-- wp:post-excerpt {"showMoreOnNewLine":false,"fontSize":"small"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</section>
<!-- /wp:group -->
