<?php
/**
 * Title: Available listings
 * Slug: field-and-vine/available-listings
 * Categories: field-and-vine-galleries
 * Description: Our listings in Order as listing rows, one card to a row with its image on the left and its text on the right, each tagged with its type, followed by the "Nothing listed that fits?" card as the last row, which stays in place. No pricing.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section">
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
<p class="fv-head-line has-small-font-size">[One line on what we list]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-listings","layout":{"type":"default"}} -->
<div class="wp-block-group fv-listings">
<!-- wp:query {"queryId":5,"query":{"perPage":100,"pages":0,"offset":0,"postType":"fv_listing","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"fv-query-contents"} -->
<div class="wp-block-query fv-query-contents">
<!-- wp:post-template {"className":"fv-cards"} -->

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

<!-- wp:group {"className":"fv-point fv-nothing-listed","layout":{"type":"default"}} -->
<div class="wp-block-group fv-point fv-nothing-listed">
<!-- wp:paragraph {"className":"fv-number"} -->
<p class="fv-number">—</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Nothing listed that fits?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">[One line: tell us where you would like to build]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/contact/">Contact us</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
