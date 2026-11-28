<?php
/**
 * Title: Photo and text
 * Slug: field-and-vine/photo-text
 * Categories: field-and-vine-sections
 * Description: A photo on the left and text on the right.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section">
<!-- wp:group {"className":"fv-split","layout":{"type":"default"}} -->
<div class="wp-block-group fv-split">
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img alt="" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"fv-split-text","layout":{"type":"default"}} -->
<div class="wp-block-group fv-split-text">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">[Label]</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">[Heading]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Two sentences on the subject]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/our-work/">[Link]</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
