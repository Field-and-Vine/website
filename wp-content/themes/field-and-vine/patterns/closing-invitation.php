<?php
/**
 * Title: Closing invitation
 * Slug: field-and-vine/closing-invitation
 * Categories: field-and-vine-contact
 * Description: A card inviting the reader to get in touch, worded for its page, with the Contact us button and the phone number and email address from Settings → Site details.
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

<!-- wp:group {"className":"fv-ways","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group fv-ways">
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"phone_link"}}}}} -->
<p></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"email_link"}}}}} -->
<p></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
