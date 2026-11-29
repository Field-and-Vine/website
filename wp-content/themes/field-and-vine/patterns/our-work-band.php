<?php
/**
 * Title: Remodels and commercial band
 * Slug: field-and-vine/our-work-band
 * Categories: field-and-vine-galleries
 * Description: The warm ivory band below the homes: a line presenting remodels and commercial buildouts as work we take on, their cards in Order with any text card in the same rows, and an invitation to get in touch.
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
<h2 class="wp-block-heading">[Remodels and commercial work]</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"fv-head-line","fontSize":"small"} -->
<p class="fv-head-line has-small-font-size">[One line presenting remodels and commercial buildouts as work we take on]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-card-set","layout":{"type":"default"}} -->
<div class="wp-block-group fv-card-set">
<!-- wp:query {"queryId":3,"query":{"perPage":100,"pages":0,"offset":0,"postType":"fv_project","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"fvType":["remodel","commercial"]},"className":"fv-query-contents"} -->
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

<!-- wp:group {"className":"is-style-fv-card fv-text-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-fv-card fv-text-card">
<!-- wp:group {"className":"fv-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group fv-card-body">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">[Location]</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"card-title"} -->
<h3 class="wp-block-heading has-card-title-font-size">[Work shown in text only]</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">[One line on the work]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/contact/">Contact us</a></p>
<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
