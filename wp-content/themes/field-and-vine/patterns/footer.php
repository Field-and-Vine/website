<?php
/**
 * Title: Footer
 * Slug: field-and-vine/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: The charcoal footer in four parts: the logo, description and license line; the contact group, set as the Contact page's details are, with Call, Email and Office; links to each menu page; and the copyright, map coordinates, social links and Privacy. Contact details come from Settings → Site details.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

$field_and_vine_links = array(
	'/our-work/'     => __( 'Our Work', 'field-and-vine' ),
	'/how-we-build/' => __( 'How We Build', 'field-and-vine' ),
	'/available/'    => __( 'Available', 'field-and-vine' ),
	'/belle-meade/'  => __( 'Belle Meade', 'field-and-vine' ),
	'/about/'        => __( 'About', 'field-and-vine' ),
	'/contact/'      => __( 'Contact', 'field-and-vine' ),
);
?>
<!-- wp:group {"tagName":"footer","align":"full","className":"fv-footer","backgroundColor":"charcoal","textColor":"ivory","layout":{"type":"constrained"}} -->
<footer class="wp-block-group alignfull fv-footer has-ivory-color has-charcoal-background-color has-text-color has-background">
	<!-- wp:group {"className":"fv-footer-columns","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
	<div class="wp-block-group fv-footer-columns">
		<!-- wp:group {"className":"fv-footer-brand","layout":{"type":"flow"}} -->
		<div class="wp-block-group fv-footer-brand">
			<!-- wp:image {"width":"175px","sizeSlug":"full","linkDestination":"custom","className":"fv-footer-logo"} -->
			<figure class="wp-block-image size-full is-resized fv-footer-logo"><a href="/"><img src="<?php echo esc_url( field_and_vine_theme_file_path_url( 'assets/images/logo-primary-full-name-reversed.svg' ) ); ?>" alt="<?php esc_attr_e( 'Field and Vine Development Group, home', 'field-and-vine' ); ?>" style="width:175px"/></a></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Custom homes and lake homes in Greater Kalamazoo and along the Southwest Michigan lakeshore.', 'field-and-vine' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"fv-footer-license","metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"license_line"}}}}} -->
			<p class="fv-footer-license"></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"fv-contact-details fv-footer-contact","layout":{"type":"default"}} -->
		<div class="wp-block-group fv-contact-details fv-footer-contact">
			<!-- wp:group {"className":"fv-detail","layout":{"type":"default"}} -->
			<div class="wp-block-group fv-detail">
				<!-- wp:paragraph {"className":"fv-detail-label"} -->
				<p class="fv-detail-label"><?php esc_html_e( 'Call', 'field-and-vine' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"phone_link"}}}}} -->
				<p></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"fv-detail","layout":{"type":"default"}} -->
			<div class="wp-block-group fv-detail">
				<!-- wp:paragraph {"className":"fv-detail-label"} -->
				<p class="fv-detail-label"><?php esc_html_e( 'Email', 'field-and-vine' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"email_link"}}}}} -->
				<p></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"fv-detail","layout":{"type":"default"}} -->
			<div class="wp-block-group fv-detail">
				<!-- wp:paragraph {"className":"fv-detail-label"} -->
				<p class="fv-detail-label"><?php esc_html_e( 'Office', 'field-and-vine' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"address_lines"}}}}} -->
				<p></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Visits by appointment', 'field-and-vine' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"directions_link"}}}}} -->
				<p></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"tagName":"nav","className":"fv-footer-explore","layout":{"type":"flow"}} -->
		<nav class="wp-block-group fv-footer-explore" aria-labelledby="fv-footer-explore">
			<!-- wp:heading {"level":2,"className":"fv-footer-heading","anchor":"fv-footer-explore"} -->
			<h2 class="wp-block-heading fv-footer-heading" id="fv-footer-explore"><?php esc_html_e( 'Explore', 'field-and-vine' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"fv-footer-links"} -->
			<ul class="wp-block-list fv-footer-links">
				<?php foreach ( $field_and_vine_links as $field_and_vine_path => $field_and_vine_label ) : ?>
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_attr( $field_and_vine_path ); ?>"><?php echo esc_html( $field_and_vine_label ); ?></a></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</nav>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"fv-footer-base","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group fv-footer-base">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"copyright"}}}}} -->
		<p></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"fv-footer-coordinates","metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"coordinates_link"}}}}} -->
		<p class="fv-footer-coordinates"></p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"fv-footer-end","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group fv-footer-end">
			<!-- wp:group {"className":"fv-social-links","layout":{"type":"flex"}} -->
			<div class="wp-block-group fv-social-links"></div>
			<!-- /wp:group -->

			<!-- wp:paragraph -->
			<p><a href="/privacy/"><?php esc_html_e( 'Privacy', 'field-and-vine' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</footer>
<!-- /wp:group -->
