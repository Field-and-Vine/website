<?php
/**
 * Plugin Name: Field and Vine Site
 * Description: The site's own entry types, details and functions, kept apart from the theme: Projects and Listings with their galleries' ordering, the company's site details, The SEO Framework's title and description in the REST API and the 404 page's title, the Google Analytics tag on Production, loaded after the page with its event for each contact form submission, the company's structured data, the contact form's Previous page field, its hold on likely spam and the Inquiry Log each submission is sent to, the mark that keeps a plan from being cropped and photos delivered as WebP at quality 82.
 * Version: 1.12.0
 *
 * WordPress loads only the PHP files directly inside mu-plugins, so this file
 * loads the plugin's folder, field-and-vine-site/. The deploys write that
 * folder before this file.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

define( 'FIELD_AND_VINE_SITE_VERSION', '1.12.0' );
define( 'FIELD_AND_VINE_SITE_DIR', __DIR__ . '/field-and-vine-site' );

/**
 * Whether this is the Production site. WP Engine defines PWP_NAME as the
 * environment's name; anywhere else, including Development, this is false.
 *
 * @return bool
 */
function field_and_vine_site_is_production() {
	return defined( 'PWP_NAME' ) && 'fieldandvine' === PWP_NAME;
}

$field_and_vine_site_includes = array(
	'site-details.php',
	'entries.php',
	'editor.php',
	'galleries.php',
	'media.php',
	'photo-files.php',
	'seo-fields.php',
	'analytics.php',
	'structured-data.php',
	'forms.php',
	'form-spam.php',
	'inquiry-log.php',
);

// An incomplete deploy leaves the plugin off rather than stopping the site.
foreach ( $field_and_vine_site_includes as $field_and_vine_site_include ) {
	if ( ! is_readable( FIELD_AND_VINE_SITE_DIR . '/includes/' . $field_and_vine_site_include ) ) {
		return;
	}
}

foreach ( $field_and_vine_site_includes as $field_and_vine_site_include ) {
	require_once FIELD_AND_VINE_SITE_DIR . '/includes/' . $field_and_vine_site_include;
}

unset( $field_and_vine_site_includes, $field_and_vine_site_include );
