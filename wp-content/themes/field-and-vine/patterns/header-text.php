<?php
/**
 * Title: Text with a section header
 * Slug: field-and-vine/header-text
 * Categories: field-and-vine-sections
 * Description: A numbered section header, its thin divider, then a paragraph and a link at reading width, with no photo, such as How We Build's "Where you start".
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
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-prose","layout":{"type":"default"}} -->
<div class="wp-block-group fv-prose">
<!-- wp:paragraph -->
<p>[Paragraph]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-fv-arrow"} -->
<p class="is-style-fv-arrow"><a href="/">[Link]</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
