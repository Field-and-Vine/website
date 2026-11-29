<?php
/**
 * Title: Cards: one large beside two
 * Slug: field-and-vine/cards-feature
 * Categories: field-and-vine-cards
 * Description: One large card beside two stacked cards, with a numbered heading and a link to more.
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
<p class="is-style-fv-label">01 · [Section]</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">[Section heading]</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"fv-head-line","fontSize":"small"} -->
<p class="fv-head-line has-small-font-size">[One line introducing the cards]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-feature","layout":{"type":"default"}} -->
<div class="wp-block-group fv-feature">
<!-- wp:group {"className":"is-style-fv-card fv-card-lead","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-fv-card fv-card-lead">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"fv-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group fv-card-body">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">[Location]</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"card-title"} -->
<h3 class="wp-block-heading has-card-title-font-size"><a href="/our-work/">[Home name]</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">[One line on the home and its setting]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-stack","layout":{"type":"default"}} -->
<div class="wp-block-group fv-stack">
<!-- wp:group {"className":"is-style-fv-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-fv-card">
<!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img alt="" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"fv-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group fv-card-body">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">[Location]</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"card-title"} -->
<h3 class="wp-block-heading has-card-title-font-size"><a href="/our-work/">[Home name]</a></h3>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-fv-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-fv-card">
<!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img alt="" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"fv-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group fv-card-body">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">[Location]</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"card-title"} -->
<h3 class="wp-block-heading has-card-title-font-size"><a href="/our-work/">[Home name]</a></h3>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/our-work/">[Link to more]</a></p>
<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
