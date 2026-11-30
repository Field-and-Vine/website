<?php
/**
 * Title: Homes in Belle Meade
 * Slug: field-and-vine/belle-meade-homes
 * Categories: field-and-vine-galleries
 * Description: The Projects whose Setting names Belle Meade, in Order, as a card gallery on one three-column grid: a large card beside two stacked cards, then rows of three alternating with the same group set the other way round, and rows of two at the end. A line that we build any of its floor plans follows.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section","backgroundColor":"warm-ivory","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section has-warm-ivory-background-color has-background">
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
</div>
<!-- /wp:group -->

<!-- wp:query {"queryId":6,"query":{"perPage":100,"pages":0,"offset":0,"postType":"fv_project","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"fvSetting":"Belle Meade"},"className":"fv-query-grid"} -->
<div class="wp-block-query fv-query-grid">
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

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="https://bellemeadecottageliving.com/floor-plans/">[Belle Meade floor plans]</a></p>
<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
