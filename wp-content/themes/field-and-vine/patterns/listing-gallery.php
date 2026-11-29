<?php
/**
 * Title: Listing gallery: photos and facts
 * Slug: field-and-vine/listing-gallery
 * Categories: field-and-vine-entries
 * Description: The page's photos and facts row. The first photo leads and the facts row (Setting, Type, Size and Status from the Listing details) shows directly below it, then the rest of the photos in landscape pairs, portrait pairs and full-width photos, with the Listing story set after the first row beside the next landscape photo. Tapping a photo opens it larger. No pricing.
 * Post Types: fv_listing
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section fv-entry-photos","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section fv-entry-photos">
<!-- wp:gallery {"linkTo":"none","sizeSlug":"large","className":"fv-gallery"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped fv-gallery"></figure>
<!-- /wp:gallery -->

<!-- wp:group {"className":"fv-facts","layout":{"type":"default"}} -->
<div class="wp-block-group fv-facts">
<!-- wp:group {"className":"fv-fact","layout":{"type":"default"}} -->
<div class="wp-block-group fv-fact">
<!-- wp:paragraph {"className":"fv-fact-label"} -->
<p class="fv-fact-label">Setting</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fv-fact-value","metadata":{"bindings":{"content":{"source":"field-and-vine/entry","args":{"key":"fv_setting"}}}}} -->
<p class="fv-fact-value"></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-fact","layout":{"type":"default"}} -->
<div class="wp-block-group fv-fact">
<!-- wp:paragraph {"className":"fv-fact-label"} -->
<p class="fv-fact-label">Type</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fv-fact-value","metadata":{"bindings":{"content":{"source":"field-and-vine/entry","args":{"key":"fv_type"}}}}} -->
<p class="fv-fact-value"></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-fact","layout":{"type":"default"}} -->
<div class="wp-block-group fv-fact">
<!-- wp:paragraph {"className":"fv-fact-label"} -->
<p class="fv-fact-label">Size</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fv-fact-value","metadata":{"bindings":{"content":{"source":"field-and-vine/entry","args":{"key":"fv_size"}}}}} -->
<p class="fv-fact-value"></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-fact","layout":{"type":"default"}} -->
<div class="wp-block-group fv-fact">
<!-- wp:paragraph {"className":"fv-fact-label"} -->
<p class="fv-fact-label">Status</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fv-fact-value","metadata":{"bindings":{"content":{"source":"field-and-vine/entry","args":{"key":"fv_status"}}}}} -->
<p class="fv-fact-value"></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
