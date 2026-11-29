<?php
/**
 * Title: Header
 * Slug: field-and-vine/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: The ivory header: the logo linking to Home, the menu with the current page underlined, the phone number from Settings → Site details and the Contact button. The folded menu also lists Contact, since it covers the header when open.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

$field_and_vine_menu = array(
	'/our-work/'     => __( 'Our Work', 'field-and-vine' ),
	'/how-we-build/' => __( 'How We Build', 'field-and-vine' ),
	'/available/'    => __( 'Available', 'field-and-vine' ),
	'/belle-meade/'  => __( 'Belle Meade', 'field-and-vine' ),
	'/about/'        => __( 'About', 'field-and-vine' ),
);
?>
<!-- wp:group {"tagName":"header","align":"full","className":"fv-header","backgroundColor":"ivory","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull fv-header has-ivory-background-color has-background">
	<!-- wp:group {"className":"fv-header-bar","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group fv-header-bar">
		<!-- wp:image {"width":"226px","sizeSlug":"full","linkDestination":"custom","className":"fv-logo"} -->
		<figure class="wp-block-image size-full is-resized fv-logo"><a href="/"><img src="<?php echo esc_url( field_and_vine_theme_file_path_url( 'assets/images/logo-secondary.svg' ) ); ?>" alt="<?php esc_attr_e( 'Field and Vine, home', 'field-and-vine' ); ?>" style="width:226px"/></a></figure>
		<!-- /wp:image -->

		<!-- wp:group {"className":"fv-header-tools","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
		<div class="wp-block-group fv-header-tools">
			<!-- wp:navigation {"overlayBackgroundColor":"ivory","overlayTextColor":"charcoal","hasIcon":false,"className":"fv-menu","ariaLabel":"<?php echo esc_attr__( 'Main', 'field-and-vine' ); ?>","layout":{"type":"flex","justifyContent":"right"}} -->
			<?php foreach ( $field_and_vine_menu as $field_and_vine_path => $field_and_vine_label ) : ?>
				<!-- wp:navigation-link <?php echo wp_json_encode( array( 'label' => $field_and_vine_label, 'url' => $field_and_vine_path, 'kind' => 'custom', 'isTopLevelLink' => true ) ); ?> /-->
			<?php endforeach; ?>
				<!-- wp:navigation-link <?php echo wp_json_encode( array( 'label' => __( 'Contact', 'field-and-vine' ), 'url' => '/contact/', 'kind' => 'custom', 'isTopLevelLink' => true, 'className' => 'fv-menu-contact' ) ); ?> /-->
			<!-- /wp:navigation -->

			<!-- wp:paragraph {"className":"fv-header-phone","metadata":{"bindings":{"content":{"source":"field-and-vine/site-links","args":{"key":"phone_link"}}}}} -->
			<p class="fv-header-phone"></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"fv-header-buttons"} -->
			<div class="wp-block-buttons fv-header-buttons">
				<!-- wp:button {"className":"fv-header-contact"} -->
				<div class="wp-block-button fv-header-contact"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php esc_html_e( 'Contact', 'field-and-vine' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</header>
<!-- /wp:group -->
