<?php
/**
 * Title: Closing invitation
 * Slug: field-and-vine/closing-invitation
 * Categories: field-and-vine-contact
 * Description: A card inviting the reader to get in touch, worded for its page, ending with the Contact us button. The phone number and email address are in the footer.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section fv-invitation","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section fv-invitation">
<!-- wp:group {"className":"is-style-fv-card fv-invitation-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-fv-card fv-invitation-card">
<!-- wp:heading -->
<h2 class="wp-block-heading">[Invitation heading for this page]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[One or two sentences inviting the reader to get in touch]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Contact us</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
