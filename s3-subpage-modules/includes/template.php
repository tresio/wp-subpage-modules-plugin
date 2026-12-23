<?php
/**
 * Saved WPBakery templates: a new subpage starts with the standard sections in place.
 *
 * Each module sits in its own full-width, zero-padding Salient row so Salient's
 * built-in row animations apply per section; the module draws its own background.
 * Content comes from s3sp_sc(), which reads the single defaults table.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s3sp_tpl_row( $inner ) {
	return '[vc_row type="full_width_content" top_padding="0" bottom_padding="0"]'
		. '[vc_column column_padding="no-extra-padding" column_padding_position="all" width="1/1"]'
		. $inner
		. '[/vc_column][/vc_row]';
}

function s3sp_tpl_build( $modules ) {
	$out = '';
	foreach ( $modules as $m ) {
		$out .= s3sp_tpl_row( $m );
	}
	return $out;
}

function s3sp_templates() {
	$cream = array( 'bg_type' => 'preset', 'bg_preset' => 'cream' );

	$standard = array(
		s3sp_sc( 's3sp_hero' ),
		s3sp_sc( 's3sp_quick_links' ),
		s3sp_sc( 's3sp_intro', array( 'anchor' => 'intro-content' ) ),
		s3sp_sc( 's3sp_two_col_image', array( 'anchor' => 'two-columns-with-image' ) ),
		s3sp_sc( 's3sp_overview' ),
		s3sp_sc( 's3sp_two_col_text', array_merge( $cream, array( 'heading' => 'Section Heading Goes Here' ) ) ),
		s3sp_sc( 's3sp_two_col_text', array( 'layout' => 'stacked', 'heading' => 'Section Heading Goes Here' ) ),
		s3sp_sc( 's3sp_ba_slider', array( 'anchor' => 'before-after-slider' ) ),
		s3sp_sc( 's3sp_video_slider', array( 'anchor' => 'video-slider' ) ),
		s3sp_sc( 's3sp_image_slider', array( 'anchor' => 'image-slider' ) ),
		s3sp_sc( 's3sp_full_text', array( 'anchor' => 'full-width-text', 'heading' => 'Section Heading Goes Here' ) ),
		s3sp_sc( 's3sp_three_col_text', array( 'heading' => 'Section Heading Goes Here' ) ),
		s3sp_sc( 's3sp_quote' ),
		s3sp_sc( 's3sp_pricing', array( 'anchor' => 'services-menu-with-pricing' ) ),
		s3sp_sc( 's3sp_cta', array( 'anchor' => 'subpage-cta', 'heading' => 'CTA Heading Goes Here' ) ),
		s3sp_sc( 's3sp_two_col_image', array( 'anchor' => 'two-columns-with-image-2', 'image_position' => 'right', 'heading' => 'Section Heading Goes Here' ) ),
		s3sp_sc( 's3sp_two_col_video', array( 'anchor' => 'two-columns-with-video' ) ),
		s3sp_sc( 's3sp_tabs', array( 'anchor' => 'tabbed-services', 'heading' => 'Section Heading Goes Here' ) ),
		s3sp_sc( 's3sp_boxes' ),
		s3sp_sc( 's3sp_faq', array( 'anchor' => 'faq-accordion' ) ),
		s3sp_sc( 's3sp_intro', array( 'heading' => 'Section Heading Goes Here' ) ),
	);

	return array(
		array(
			'name'    => 'S3E Subpages | Standard Subpage',
			'weight'  => 10,
			'content' => s3sp_tpl_build( $standard ),
		),
	);
}

function s3sp_register_templates( $templates ) {
	$templates = is_array( $templates ) ? $templates : array();
	foreach ( s3sp_templates() as $t ) {
		$templates[] = array(
			'name'         => $t['name'],
			'weight'       => $t['weight'],
			'custom_class' => 's3sp-template',
			'image_path'   => S3SP_URL . 'assets/img/template-thumb.svg',
			'content'      => $t['content'],
		);
	}
	return $templates;
}
add_filter( 'vc_load_default_templates', 's3sp_register_templates' );

/**
 * Salient replaces WPBakery's template dialog with "Salient Studio" + "My templates" and hides the
 * "Default Templates" tab, so templates registered through vc_load_default_templates never show.
 * WPBakery stores My templates in the option "wpb_js_templates" (id => name/template), so we write
 * ours there under stable ids (s3sp_*). Refreshed when S3SP_VERSION changes; other entries untouched.
 */
function s3sp_sync_user_templates() {
	if ( ! is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	if ( get_option( 's3sp_tpl_synced' ) === S3SP_VERSION ) {
		return;
	}
	$store = get_option( 'wpb_js_templates', array() );
	$store = is_array( $store ) ? $store : array();

	// Ours go first and in this order; anything with the same name or a retired name is replaced.
	$ours   = array();
	$names  = array();
	foreach ( s3sp_templates() as $t ) {
		$id           = 's3sp_' . str_replace( '-', '_', sanitize_title( $t['name'] ) );
		$names[]      = $t['name'];
		$ours[ $id ]  = array(
			'name'     => $t['name'],
			'template' => $t['content'],
		);
	}
	$retired = array( 'S3 Subpages | Full Treatment Page', 'S3 Subpages | Standard Subpage', 'S3 Subpages | Pricing Page', 'S3E Subpages | Pricing Page', 'S3E Subpages | Full Treatment Page' );
	$rest    = array();
	foreach ( $store as $key => $entry ) {
		$name = is_array( $entry ) && isset( $entry['name'] ) ? $entry['name'] : '';
		if ( isset( $ours[ $key ] ) || in_array( $name, $names, true ) || in_array( $name, $retired, true ) || 0 === strpos( (string) $key, 's3sp_' ) ) {
			continue;
		}
		$rest[ $key ] = $entry;
	}
	$store = $ours + $rest;
	update_option( 'wpb_js_templates', $store );
	update_option( 's3sp_tpl_synced', S3SP_VERSION, false );
}
add_action( 'admin_init', 's3sp_sync_user_templates', 99 );
