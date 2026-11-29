<?php
/**
 * Title: Opening
 * Slug: field-and-vine/opening
 * Categories: field-and-vine-sections
 * Description: Home only: one photo from a set of three to five, chosen on each visit, with an ivory text panel, then a charcoal strip of three numbered links.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-opening","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fv-opening">
<!-- wp:gallery {"linkTo":"none","sizeSlug":"full","className":"fv-opening-photos"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped fv-opening-photos"></figure>
<!-- /wp:gallery -->

<!-- wp:group {"className":"fv-opening-panel","layout":{"type":"default"}} -->
<div class="wp-block-group fv-opening-panel">
<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">[One line on who we are]</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[One sentence that follows the heading]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"nav","align":"full","className":"fv-strip","backgroundColor":"charcoal","textColor":"ivory","layout":{"type":"constrained"}} -->
<nav class="wp-block-group alignfull fv-strip has-ivory-color has-charcoal-background-color has-text-color has-background" aria-label="Explore">
<!-- wp:group {"className":"fv-strip-items","layout":{"type":"default"}} -->
<div class="wp-block-group fv-strip-items">
<!-- wp:group {"className":"fv-strip-item","layout":{"type":"default"}} -->
<div class="wp-block-group fv-strip-item">
<!-- wp:paragraph {"className":"fv-number"} -->
<p class="fv-number">01</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fv-strip-link"} -->
<p class="fv-strip-link"><a href="/our-work/">Our Work</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-strip-item","layout":{"type":"default"}} -->
<div class="wp-block-group fv-strip-item">
<!-- wp:paragraph {"className":"fv-number"} -->
<p class="fv-number">02</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fv-strip-link"} -->
<p class="fv-strip-link"><a href="/how-we-build/">How We Build</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-strip-item","layout":{"type":"default"}} -->
<div class="wp-block-group fv-strip-item">
<!-- wp:paragraph {"className":"fv-number"} -->
<p class="fv-number">03</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fv-strip-link"} -->
<p class="fv-strip-link"><a href="#where-we-build">Where we build</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</nav>
<!-- /wp:group -->
