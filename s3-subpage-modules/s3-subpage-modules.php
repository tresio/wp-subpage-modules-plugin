<?php
/**
 * Plugin Name: S3E Subpage Modules
 * Description: Reusable WPBakery modules (Salient theme) for building service, treatment and pricing subpages. Responsive across large desktop, laptop, tablet and mobile.
 * Version: 0.1.30
 * Author: Studio 3 Marketing
 * Requires PHP: 7.4
 * Text Domain: s3sp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'S3SP_VERSION', '0.1.30' );
define( 'S3SP_PATH', plugin_dir_path( __FILE__ ) );
define( 'S3SP_URL', plugin_dir_url( __FILE__ ) );
define( 'S3SP_CATEGORY', 'S3E Subpages' );

/**
 * Settings page and shared helpers load whether or not WPBakery is active,
 * so the Brand Settings screen is always reachable.
 */
require_once S3SP_PATH . 'includes/defaults.php';
require_once S3SP_PATH . 'includes/helpers.php';
require_once S3SP_PATH . 'includes/settings.php';
require_once S3SP_PATH . 'includes/updater.php';

function s3sp_init() {
	if ( ! defined( 'WPB_VC_VERSION' ) ) {
		add_action(
			'admin_notices',
			function () {
				echo '<div class="notice notice-error"><p><strong>S3E Subpage Modules</strong> requires WPBakery Page Builder to be active.</p></div>';
			}
		);
		return;
	}
	require_once S3SP_PATH . 'includes/shortcodes.php';
	require_once S3SP_PATH . 'includes/vc-map.php';
	require_once S3SP_PATH . 'includes/template.php';
}
add_action( 'plugins_loaded', 's3sp_init', 20 );

function s3sp_enqueue_assets() {
	wp_enqueue_style( 's3sp-modules', S3SP_URL . 'assets/css/s3sp-modules.css', array(), S3SP_VERSION );
	wp_add_inline_style( 's3sp-modules', s3sp_brand_css() );
	wp_enqueue_script( 's3sp-modules', S3SP_URL . 'assets/js/s3sp-modules.js', array(), S3SP_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 's3sp_enqueue_assets' );
add_action( 'vc_backend_editor_enqueue_js_css', 's3sp_enqueue_assets' );
add_action( 'vc_frontend_editor_enqueue_js_css', 's3sp_enqueue_assets' );

/* One combined FAQPage block per page, printed after all FAQ modules render. */
function s3sp_footer_schema() {
	$s = s3sp_get_settings();
	if ( 'yes' === $s['faq_schema'] ) {
		s3sp_print_faq_schema();
	}
}
add_action( 'wp_footer', 's3sp_footer_schema', 20 );
