<?php
/**
 * Title: Page intro
 * Slug: field-and-vine/page-intro
 * Categories: field-and-vine-sections
 * Description: A page's label, its main heading and one line beside it. Opens every page that doesn't open with a photo-and-text split carrying its title, except Home. Content that follows it directly takes a thin divider below it.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section fv-intro","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section fv-intro">
<!-- wp:paragraph {"className":"is-style-fv-label"} -->
<p class="is-style-fv-label">[Page name]</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fv-intro-row","layout":{"type":"default"}} -->
<div class="wp-block-group fv-intro-row">
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">[Page heading]</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"fv-intro-line"} -->
<p class="fv-intro-line">[One line on what the page holds]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
