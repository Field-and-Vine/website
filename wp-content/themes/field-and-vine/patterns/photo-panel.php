<?php
/**
 * Title: Photo panel on charcoal
 * Slug: field-and-vine/photo-panel
 * Categories: field-and-vine-sections
 * Description: A charcoal panel pairing a photo with text and a link.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section">
<!-- wp:group {"className":"fv-panel","layout":{"type":"default"},"backgroundColor":"charcoal","textColor":"ivory"} -->
<div class="wp-block-group fv-panel has-ivory-color has-charcoal-background-color has-text-color has-background">
<!-- wp:image {"sizeSlug":"large","className":"fv-panel-photo"} -->
<figure class="wp-block-image size-large fv-panel-photo"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"fv-panel-text","layout":{"type":"default"}} -->
<div class="wp-block-group fv-panel-text">
<!-- wp:group {"className":"fv-panel-item","layout":{"type":"default"}} -->
<div class="wp-block-group fv-panel-item">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">[Label]</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">[Heading]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">[Two lines on the subject]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/belle-meade/">[Link]</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
