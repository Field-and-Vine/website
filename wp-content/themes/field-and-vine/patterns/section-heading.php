<?php
/**
 * Title: Numbered section heading
 * Slug: field-and-vine/section-heading
 * Categories: field-and-vine-sections
 * Description: A number before the section's label, the section heading and a short line beside it.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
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
<p class="fv-head-line has-small-font-size">[One line introducing the section]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
