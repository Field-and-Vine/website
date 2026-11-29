<?php
/**
 * Title: Our work, first three
 * Slug: field-and-vine/home-work
 * Categories: field-and-vine-galleries
 * Description: Home's run of our work: a numbered heading, the first three custom homes in Order as one large card beside two stacked cards on the three-column grid, and a link to Our Work.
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
<p class="is-style-fv-label">01 · Our Work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">[Section heading]</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"fv-head-line","fontSize":"small"} -->
<p class="fv-head-line has-small-font-size">[One line on the homes we build]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:query {"queryId":4,"query":{"perPage":3,"pages":0,"offset":0,"postType":"fv_project","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"fvType":["new-home"]},"className":"fv-query-gallery"} -->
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

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/our-work/">[See all our work]</a></p>
<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
