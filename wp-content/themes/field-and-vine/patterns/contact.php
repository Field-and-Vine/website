<?php
/**
 * Title: Contact: form and details
 * Slug: field-and-vine/contact
 * Categories: field-and-vine-contact
 * Description: The contact form in a card beside a column with the phone number, email address and office from Settings → Site details. The card holds the form's place until the contact form is added.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"fv-section fv-contact-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fv-section fv-contact-section">
<!-- wp:group {"className":"fv-contact","layout":{"type":"default"}} -->
<div class="wp-block-group fv-contact">
<!-- wp:group {"className":"is-style-fv-card fv-form-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-fv-card fv-form-card">
<!-- wp:paragraph {"className":"fv-form-place"} -->
<p class="fv-form-place">[The contact form goes here]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-contact-details","layout":{"type":"default"}} -->
<div class="wp-block-group fv-contact-details">
<!-- wp:group {"className":"fv-detail","layout":{"type":"default"}} -->
<div class="wp-block-group fv-detail">
<!-- wp:paragraph {"className":"fv-detail-label"} -->
<p class="fv-detail-label">Call</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"phone_link"}}}}} -->
<p></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-detail","layout":{"type":"default"}} -->
<div class="wp-block-group fv-detail">
<!-- wp:paragraph {"className":"fv-detail-label"} -->
<p class="fv-detail-label">Email</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"email_link"}}}}} -->
<p></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"fv-detail","layout":{"type":"default"}} -->
<div class="wp-block-group fv-detail">
<!-- wp:paragraph {"className":"fv-detail-label"} -->
<p class="fv-detail-label">Office</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"address_lines"}}}}} -->
<p></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Visits by appointment</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"directions_link"}}}}} -->
<p></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
