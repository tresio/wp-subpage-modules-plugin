<?php
/**
 * WPBakery panel definitions for every module.
 *
 * Every default shown in a panel is read from s3sp_defaults(), the same table
 * the renderers and saved templates use.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ */
/* Builders                                                            */
/* ------------------------------------------------------------------ */

/** array( 'key' => 'Label' ) -> WPBakery dropdown format array( 'Label' => 'key' ). */
function s3sp_opts( $pairs ) {
	$o = array();
	foreach ( $pairs as $key => $label ) {
		$o[ $label ] = (string) $key;
	}
	return $o;
}

/**
 * Add the default from the shared table to a param definition.
 */
function s3sp_p( $tag, $p ) {
	$name     = $p['param_name'];
	$defaults = s3sp_defaults( $tag );

	if ( 'content' === $name ) {
		$p['std']   = $defaults['content'];
		$p['value'] = $defaults['content'];
		return $p;
	}
	if ( 'param_group' === $p['type'] ) {
		if ( isset( $defaults['atts'][ $name ] ) ) {
			$p['value'] = $defaults['atts'][ $name ];
		}
		return $p;
	}
	if ( isset( $defaults['atts'][ $name ] ) && ! in_array( $p['type'], array( 'attach_image', 'vc_link', 'colorpicker' ), true ) ) {
		$p['std'] = $defaults['atts'][ $name ];
	}
	if ( 'textarea_safe' === $p['type'] && isset( $defaults['atts'][ $name ] ) ) {
		$p['value'] = $defaults['atts'][ $name ];
	}
	if ( 'colorpicker' === $p['type'] && ! empty( $defaults['atts'][ $name ] ) ) {
		$p['value'] = $defaults['atts'][ $name ];
	}
	return $p;
}

function s3sp_group_params( $tag, $group, $params ) {
	$out = array();
	foreach ( $params as $p ) {
		$p['group'] = $group;
		$out[]      = s3sp_p( $tag, $p );
	}
	return $out;
}

function s3sp_level_param( $tag, $levels = array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4' ) ) {
	return array(
		'type'        => 'dropdown',
		'heading'     => 'Heading level',
		'param_name'  => 'heading_level',
		'value'       => s3sp_opts( $levels ),
		'description' => 'Pick the level that fits the page outline. The page title is the only H1.',
	);
}

function s3sp_heading_param( $label = 'Heading' ) {
	return array(
		'type'        => 'textfield',
		'heading'     => $label,
		'param_name'  => 'heading',
		'admin_label' => true,
		'description' => 'Plain text. Use &lt;br&gt; for a line break.',
	);
}

function s3sp_eyebrow_param() {
	return array(
		'type'        => 'textfield',
		'heading'     => 'Eyebrow (small label above the heading)',
		'param_name'  => 'eyebrow',
	);
}

function s3sp_subheading_param( $name = 'subheading', $label = 'Subheading' ) {
	return array(
		'type'       => 'textfield',
		'heading'    => $label,
		'param_name' => $name,
	);
}

function s3sp_yesno( $name, $label, $desc = '', $extra = array() ) {
	return array_merge(
		array(
			'type'        => 'dropdown',
			'heading'     => $label,
			'param_name'  => $name,
			'value'       => s3sp_opts( array( 'yes' => 'Yes', 'no' => 'No' ) ),
			'description' => $desc,
		),
		$extra
	);
}

function s3sp_content_param( $label = 'Copy' ) {
	return array(
		'type'       => 'textarea_html',
		'heading'    => $label,
		'param_name' => 'content',
		'holder'     => 'div',
	);
}

function s3sp_mobile_order_param() {
	return array(
		'type'        => 'dropdown',
		'heading'     => 'Order on mobile',
		'param_name'  => 'mobile_order',
		'value'       => s3sp_opts( array( 'image' => 'Image first', 'text' => 'Text first' ) ),
		'description' => 'Which half stacks on top on phones.',
	);
}

/**
 * One button's fields, in order: label, URL, open in new tab, style.
 */
function s3sp_one_button_params( $prefix, $heading, $default_style_note = '', $url_note = '' ) {
	$styles = array( 'filled' => 'Filled', 'filled_solid' => 'Filled, no border on hover', 'outline' => 'Outline', 'secondary' => 'Secondary' );
	return array(
		array(
			'type'        => 'textfield',
			'heading'     => $heading . ' label',
			'param_name'  => $prefix . '_label',
			'description' => 'The text on the button. Leave the URL empty for no button.',
		),
		array(
			'type'        => 'textfield',
			'heading'     => $heading . ' URL',
			'param_name'  => $prefix . '_link',
			'description' => '' !== $url_note ? $url_note : 'For example /contact/ or https://example.com. For phone numbers use tel:5551234567.',
		),
		array(
			'type'        => 'dropdown',
			'heading'     => $heading . ': open link',
			'param_name'  => $prefix . '_new_tab',
			'value'       => s3sp_opts( array( 'no' => 'In the same tab', 'yes' => 'In a new tab' ) ),
		),
		array(
			'type'       => 'dropdown',
			'heading'    => $heading . ' style',
			'param_name' => $prefix . '_style',
			'value'      => s3sp_opts( $styles ),
		),
	);
}

/** Buttons group: two optional buttons. */
function s3sp_button_params( $tag, $group = 'Buttons' ) {
	return s3sp_group_params(
		$tag,
		$group,
		array_merge(
			s3sp_one_button_params( 'btn1', 'Button 1' ),
			s3sp_one_button_params( 'btn2', 'Button 2' )
		)
	);
}

/** Section Settings group, identical on every module. */
function s3sp_section_params( $tag, $skip = array() ) {
	$presets = array(
		'brand1' => 'Brand 1',
		'brand2' => 'Brand 2',
		'brand3' => 'Brand 3',
		'light'  => 'Light',
		'dark'   => 'Dark',
		'cream'  => 'Cream',
	);
	$pads    = array( 'none' => 'None', 's' => 'Small', 'm' => 'Medium', 'l' => 'Large', 'xl' => 'Extra large' );
	$opacity = array();
	for ( $i = 0; $i <= 80; $i += 10 ) {
		$opacity[ (string) $i ] = $i . '%';
	}

	$params = array(
		array(
			'type'        => 'textfield',
			'heading'     => 'Section anchor (ID)',
			'param_name'  => 'anchor',
			'description' => 'Lets Quick Links jump here. Letters, numbers and hyphens, no #. Example: intro-content',
		),
		array(
			'type'       => 'dropdown',
			'heading'    => 'Section background',
			'param_name' => 'bg_type',
			'value'      => s3sp_opts(
				array(
					'none'   => 'None (transparent)',
					'preset' => 'Brand color preset',
					'custom' => 'Custom color',
					'image'  => 'Image',
					'video'  => 'Video (MP4)',
				)
			),
		),
		array(
			'type'       => 'dropdown',
			'heading'    => 'Color preset',
			'param_name' => 'bg_preset',
			'value'      => s3sp_opts( $presets ),
			'dependency' => array( 'element' => 'bg_type', 'value' => array( 'preset' ) ),
		),
		array(
			'type'       => 'colorpicker',
			'heading'    => 'Custom color',
			'param_name' => 'bg_color',
			'dependency' => array( 'element' => 'bg_type', 'value' => array( 'custom' ) ),
		),
		array(
			'type'        => 'attach_image',
			'heading'     => 'Background image (also the video poster)',
			'param_name'  => 'bg_image',
			'dependency'  => array( 'element' => 'bg_type', 'value' => array( 'image', 'video' ) ),
		),
		array(
			'type'        => 'textfield',
			'heading'     => 'MP4 video URL',
			'param_name'  => 'bg_video',
			'description' => 'Upload the MP4 to the Media Library and paste its URL. Plays muted and looped.',
			'dependency'  => array( 'element' => 'bg_type', 'value' => array( 'video' ) ),
		),
		s3sp_yesno(
			'video_off_mobile',
			'Turn video off on mobile',
			'Recommended. Phones show the poster image instead, which saves data and battery.',
			array( 'dependency' => array( 'element' => 'bg_type', 'value' => array( 'video' ) ) )
		),
		array(
			'type'       => 'colorpicker',
			'heading'    => 'Overlay color',
			'param_name' => 'overlay_color',
			'dependency' => array( 'element' => 'bg_type', 'value' => array( 'image', 'video' ) ),
		),
		array(
			'type'        => 'dropdown',
			'heading'     => 'Overlay strength',
			'param_name'  => 'overlay_opacity',
			'value'       => s3sp_opts( $opacity ),
			'description' => 'Darkens the image so text stays readable.',
			'dependency'  => array( 'element' => 'bg_type', 'value' => array( 'image', 'video' ) ),
		),
		array(
			'type'        => 'dropdown',
			'heading'     => 'Text color',
			'param_name'  => 'text_scheme',
			'value'       => s3sp_opts( array( 'auto' => 'Automatic (follows the background)', 'light' => 'Light text (white)', 'dark' => 'Dark text' ) ),
			'description' => 'Automatic picks by how light or dark the background is. Mid-tone colors can land either way, so choose Light or Dark to force it. In the Hero this controls the text column.',
		),
		array(
			'type'       => 'dropdown',
			'heading'    => 'Space above',
			'param_name' => 'pad_top',
			'value'      => s3sp_opts( $pads ),
		),
		array(
			'type'       => 'dropdown',
			'heading'    => 'Space below',
			'param_name' => 'pad_bottom',
			'value'      => s3sp_opts( $pads ),
		),
		array(
			'type'        => 'dropdown',
			'heading'     => 'Content width',
			'param_name'  => 'content_width',
			'value'       => s3sp_opts( array( 'narrow' => 'Narrow', 'default' => 'Default', 'wide' => 'Wide', 'full' => 'Full width' ) ),
			'description' => 'Widths are set on the Settings > S3E Subpages screen.',
		),
		array(
			'type'        => 'checkbox',
			'heading'     => 'Hide on',
			'param_name'  => 'hide_on',
			'value'       => array(
				'Large desktop (1400px and up)' => 'large',
				'Laptop (1000 to 1399px)'       => 'laptop',
				'Tablet (690 to 999px)'         => 'tablet',
				'Mobile (under 690px)'          => 'mobile',
			),
		),
		array(
			'type'        => 'textfield',
			'heading'     => 'Extra CSS class',
			'param_name'  => 'el_class',
		),
	);

	$params = array_values(
		array_filter(
			$params,
			function ( $p ) use ( $skip ) {
				return ! in_array( $p['param_name'], $skip, true );
			}
		)
	);
	return s3sp_group_params( $tag, 'Section Settings', $params );
}

/** Icon fields used inside repeaters (Boxed Content, Treatment Overview). */
function s3sp_icon_params() {
	return array(
		array(
			'type'       => 'dropdown',
			'heading'    => 'Icon',
			'param_name' => 'icon_type',
			'value'      => s3sp_opts( array( 'none' => 'No icon', 'library' => 'Icon library (Font Awesome)', 'image' => 'Upload PNG or SVG' ) ),
		),
		array(
			'type'       => 'iconpicker',
			'heading'    => 'Library icon',
			'param_name' => 'icon_fontawesome',
			'settings'   => array( 'emptyIcon' => true, 'iconsPerPage' => 200 ),
			'dependency' => array( 'element' => 'icon_type', 'value' => 'library' ),
		),
		array(
			'type'       => 'attach_image',
			'heading'    => 'Icon image',
			'param_name' => 'icon_image',
			'dependency' => array( 'element' => 'icon_type', 'value' => 'image' ),
		),
	);
}

/** Base array shared by every element. */
function s3sp_element( $name, $tag, $desc, $params, $extra = array() ) {
	return array_merge(
		array(
			'name'                    => $name,
			'base'                    => $tag,
			'category'                => S3SP_CATEGORY,
			'description'             => $desc,
			'icon'                    => 'icon-wpb-layer-shape-text',
			'show_settings_on_create' => true,
			'params'                  => $params,
		),
		$extra
	);
}

/* ------------------------------------------------------------------ */
/* Classes WPBakery needs for container elements                       */
/* ------------------------------------------------------------------ */

function s3sp_define_vc_classes() {
	static $done = false;
	if ( $done || ! class_exists( 'WPBakeryShortCodesContainer' ) || ! class_exists( 'WPBakeryShortCode' ) ) {
		return;
	}
	$done = true;

	if ( ! class_exists( 'WPBakeryShortCode_S3sp_Tabs' ) ) {
		class WPBakeryShortCode_S3sp_Tabs extends WPBakeryShortCodesContainer {}
	}
	if ( ! class_exists( 'WPBakeryShortCode_S3sp_Pricing' ) ) {
		class WPBakeryShortCode_S3sp_Pricing extends WPBakeryShortCodesContainer {}
	}
	if ( ! class_exists( 'WPBakeryShortCode_S3sp_Pricing_Tab' ) ) {
		class WPBakeryShortCode_S3sp_Pricing_Tab extends WPBakeryShortCodesContainer {}
	}
	if ( ! class_exists( 'WPBakeryShortCode_S3sp_Tab' ) ) {
		class WPBakeryShortCode_S3sp_Tab extends WPBakeryShortCode {}
	}
	if ( ! class_exists( 'WPBakeryShortCode_S3sp_Pricing_Group' ) ) {
		class WPBakeryShortCode_S3sp_Pricing_Group extends WPBakeryShortCode {}
	}
}
s3sp_define_vc_classes();
add_action( 'vc_before_init', 's3sp_define_vc_classes', 1 );
add_action( 'init', 's3sp_define_vc_classes', 1 );

/* ------------------------------------------------------------------ */
/* Module definitions                                                  */
/* ------------------------------------------------------------------ */

function s3sp_register_modules() {
	static $done = false;
	if ( $done || ! function_exists( 'vc_map' ) ) {
		return;
	}
	$done = true;

	$levels = array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4' );

	/* 1. Hero ------------------------------------------------------- */
	$tag = 's3sp_hero';
	vc_map(
		s3sp_element(
			'S3E | Hero',
			$tag,
			'Page title (H1), breadcrumbs, intro and image',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						array(
							'type'        => 'textfield',
							'heading'     => 'Page title (H1)',
							'param_name'  => 'h1',
							'admin_label' => true,
							'description' => 'Always an H1.',
						),
						s3sp_content_param( 'Intro copy' ),
						array(
							'type'        => 'dropdown',
							'heading'     => 'Breadcrumbs',
							'param_name'  => 'crumbs_mode',
							'value'       => s3sp_opts(
								array(
									'auto'   => 'Automatic (from the page hierarchy)',
									'manual' => 'Manual',
									'hidden' => 'Hidden',
								)
							),
						),
						array(
							'type'       => 'param_group',
							'heading'    => 'Manual breadcrumbs',
							'param_name' => 'crumbs',
							'dependency' => array( 'element' => 'crumbs_mode', 'value' => array( 'manual' ) ),
							'params'     => array(
								array( 'type' => 'textfield', 'heading' => 'Label', 'param_name' => 'label', 'admin_label' => true ),
								array( 'type' => 'textfield', 'heading' => 'URL (leave empty for the current page)', 'param_name' => 'url' ),
							),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout & Image',
					array(
						array(
							'type'       => 'dropdown',
							'heading'    => 'Layout',
							'param_name' => 'layout',
							'value'      => s3sp_opts(
								array(
									'text_left'  => 'Text left, image right',
									'image_left' => 'Image left, text right',
									'full'       => 'Full width (uses the Section background)',
								)
							),
						),
						array(
							'type'       => 'attach_image',
							'heading'    => 'Image',
							'param_name' => 'image',
							'dependency' => array( 'element' => 'layout', 'value' => array( 'text_left', 'image_left' ) ),
						),
						array(
							'type'        => 'attach_image',
							'heading'     => 'Background image (full width)',
							'param_name'  => 'layout_bg_image',
							'description' => 'Fills the whole width of the hero. Leave empty to use the Section background tab instead.',
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'full' ) ),
						),
						array(
							'type'        => 'dropdown',
							'heading'     => 'Image overlay strength',
							'param_name'  => 'layout_bg_overlay',
							'value'       => s3sp_opts( array_combine( array_map( 'strval', range( 0, 90, 10 ) ), array_map( function ( $i ) { return $i . '%'; }, range( 0, 90, 10 ) ) ) ),
							'description' => 'Darkens (or tints) the image so the text stays readable. 0% shows the image untouched.',
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'full' ) ),
						),
						array(
							'type'        => 'colorpicker',
							'heading'     => 'Image overlay color',
							'param_name'  => 'layout_bg_overlay_color',
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'full' ) ),
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Text column background',
							'param_name' => 'col_bg_type',
							'value'      => s3sp_opts( array( 'none' => 'None', 'preset' => 'Brand color preset', 'custom' => 'Custom color', 'image' => 'Image' ) ),
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Color preset',
							'param_name' => 'col_bg_preset',
							'value'      => s3sp_opts( array( 'brand1' => 'Brand 1', 'brand2' => 'Brand 2', 'brand3' => 'Brand 3', 'light' => 'Light', 'dark' => 'Dark', 'cream' => 'Cream' ) ),
							'dependency' => array( 'element' => 'col_bg_type', 'value' => array( 'preset' ) ),
						),
						array(
							'type'       => 'colorpicker',
							'heading'    => 'Custom color',
							'param_name' => 'col_bg_color',
							'dependency' => array( 'element' => 'col_bg_type', 'value' => array( 'custom' ) ),
						),
						array(
							'type'       => 'attach_image',
							'heading'    => 'Background image',
							'param_name' => 'col_bg_image',
							'dependency' => array( 'element' => 'col_bg_type', 'value' => array( 'image' ) ),
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Minimum height',
							'param_name' => 'min_height',
							'value'      => s3sp_opts( array( 'auto' => 'Auto', 's' => 'Small', 'm' => 'Medium', 'l' => 'Large' ) ),
						),
						s3sp_mobile_order_param(),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag, array( 'pad_top', 'pad_bottom' ) )
			)
		)
	);

	/* 2. Quick Links ------------------------------------------------ */
	$tag = 's3sp_quick_links';
	vc_map(
		s3sp_element(
			'S3E | Quick Links (Table of Contents)',
			$tag,
			'Numbered jump links to sections on the page',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						array(
							'type'       => 'param_group',
							'heading'    => 'Links',
							'param_name' => 'links',
							'params'     => array(
								array( 'type' => 'textfield', 'heading' => 'Label', 'param_name' => 'label', 'admin_label' => true ),
								array(
									'type'        => 'textfield',
									'heading'     => 'Anchor',
									'param_name'  => 'anchor',
									'description' => 'The Section anchor (ID) of the module to jump to, e.g. #intro-content',
								),
							),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout',
					array(
						array(
							'type'       => 'dropdown',
							'heading'    => 'Columns',
							'param_name' => 'columns',
							'value'      => s3sp_opts( array( '1' => '1 column', '2' => '2 columns', '3' => '3 columns' ) ),
						),
						s3sp_yesno( 'numbered', 'Add 01, 02, 03 numbers', 'Off by default. The default labels already start with 1. 2. 3. so leave this off unless your labels are not numbered.' ),
						s3sp_yesno( 'smooth', 'Smooth scrolling' ),
					)
				),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 3. Intro Content --------------------------------------------- */
	$tag = 's3sp_intro';
	vc_map(
		s3sp_element(
			'S3E | Intro Content',
			$tag,
			'Centered heading and paragraphs under the hero',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_subheading_param(),
						s3sp_content_param(),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Text alignment',
							'param_name' => 'alignment',
							'value'      => s3sp_opts( array( 'center' => 'Center', 'left' => 'Left' ) ),
						),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 4. Two Columns with Image ------------------------------------ */
	$tag = 's3sp_two_col_image';
	vc_map(
		s3sp_element(
			'S3E | Two Columns with Image',
			$tag,
			'Image or video beside a heading and copy',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_content_param(),
					)
				),
				s3sp_group_params(
					$tag,
					'Image & Layout',
					array(
						array(
							'type'       => 'dropdown',
							'heading'    => 'Image position',
							'param_name' => 'image_position',
							'value'      => s3sp_opts( array( 'left' => 'Image left, text right', 'right' => 'Image right, text left' ) ),
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Media type',
							'param_name' => 'media_type',
							'value'      => s3sp_opts(
								array(
									'image'    => 'Image',
									'video_bg' => 'Autoplay background video (muted, looping, no controls)',
									'video'    => 'Video player with controls',
								)
							),
							'description' => 'Image is the usual choice. Both video options use the image below as the poster.',
						),
						array(
							'type'        => 'attach_image',
							'heading'     => 'Image (or video poster)',
							'param_name'  => 'image',
						),
						array(
							'type'        => 'textfield',
							'heading'     => 'MP4 video URL',
							'param_name'  => 'video_url',
							'description' => 'Upload the MP4 to the Media Library and paste its URL.',
							'dependency'  => array( 'element' => 'media_type', 'value' => array( 'video_bg', 'video' ) ),
						),
						s3sp_yesno(
							'video_pause_btn',
							'Show a pause / play button',
							'Lets visitors stop the motion.',
							array( 'dependency' => array( 'element' => 'media_type', 'value' => array( 'video_bg' ) ) )
						),
						s3sp_yesno(
							'media_off_mobile',
							'Turn the video off on mobile',
							'Phones show the poster image instead, which saves data and battery.',
							array( 'dependency' => array( 'element' => 'media_type', 'value' => array( 'video_bg' ) ) )
						),
						array(
							'type'        => 'dropdown',
							'heading'     => 'Image style',
							'param_name'  => 'image_style',
							'value'       => s3sp_opts( array( 'edge' => 'Edge to edge', 'squared' => 'Squared corners', 'rounded' => 'Rounded corners', 'framed' => 'Framed' ) ),
							'description' => 'Edge to edge ignores the Space above and below settings. Squared corners sits inside the content width with no frame.',
						),
						s3sp_mobile_order_param(),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 4b. Two Columns with Video ----------------------------------- */
	$tag = 's3sp_two_col_video';
	vc_map(
		s3sp_element(
			'S3E | Two Columns with Video',
			$tag,
			'Video (opens in a lightbox) beside a heading and copy',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_content_param(),
					)
				),
				s3sp_group_params(
					$tag,
					'Video & Layout',
					array(
						array(
							'type'       => 'dropdown',
							'heading'    => 'Video position',
							'param_name' => 'video_position',
							'value'      => s3sp_opts( array( 'left' => 'Video left, text right', 'right' => 'Video right, text left' ) ),
						),
						array(
							'type'        => 'textfield',
							'heading'     => 'Video URL',
							'param_name'  => 'video_url',
							'admin_label' => true,
							'description' => 'Paste a YouTube link (or Vimeo, or a direct MP4 link). The video opens in a lightbox when the thumbnail is clicked.',
						),
						array(
							'type'        => 'attach_image',
							'heading'     => 'Thumbnail image (optional)',
							'param_name'  => 'image',
							'description' => 'Leave empty to use the video\'s own YouTube thumbnail. Vimeo and MP4 videos need a thumbnail uploaded here.',
						),
						array(
							'type'        => 'dropdown',
							'heading'     => 'Video style',
							'param_name'  => 'image_style',
							'value'       => s3sp_opts( array( 'edge' => 'Edge to edge', 'squared' => 'Squared corners', 'rounded' => 'Rounded corners', 'framed' => 'Framed' ) ),
							'description' => 'Edge to edge ignores the Space above and below settings. Squared corners sits inside the content width with no frame.',
						),
						array(
							'type'        => 'dropdown',
							'heading'     => 'Order on mobile',
							'param_name'  => 'mobile_order',
							'value'       => s3sp_opts( array( 'image' => 'Video first', 'text' => 'Text first' ) ),
							'description' => 'Which half stacks on top on phones.',
						),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 5. Two Columns, Text Only ------------------------------------ */
	$tag = 's3sp_two_col_text';
	vc_map(
		s3sp_element(
			'S3E | Two Columns Text Only',
			$tag,
			'Heading beside copy, or centered heading above two copy columns',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_subheading_param(),
						s3sp_content_param( 'Copy' ),
						array(
							'type'        => 'textarea_safe',
							'heading'     => 'Right column copy',
							'param_name'  => 'copy_right',
							'description' => 'A blank line starts a new paragraph. Simple HTML such as links and bold is allowed.',
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'stacked' ) ),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout',
					array(
						array(
							'type'        => 'dropdown',
							'heading'     => 'Layout',
							'param_name'  => 'layout',
							'value'       => s3sp_opts(
								array(
									'split'   => 'Heading on the left, copy on the right',
									'stacked' => 'Centered heading above, copy in two columns',
								)
							),
							'description' => 'The copy field above is the right column in the first layout and the left column in the second.',
						),
						array_merge(
							s3sp_yesno( 'flip', 'Flip columns', 'Puts the copy on the left and the heading on the right.' ),
							array( 'dependency' => array( 'element' => 'layout', 'value' => array( 'split' ) ) )
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Column ratio',
							'param_name' => 'ratio',
							'value'      => s3sp_opts( array( '50' => '50 / 50', '40' => '40 / 60', '33' => '33 / 66' ) ),
							'dependency' => array( 'element' => 'layout', 'value' => array( 'split' ) ),
						),
						s3sp_yesno( 'divider', 'Show vertical divider line', 'Thin line centered between the two columns (a horizontal line when stacked on tablet and mobile).' ),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag )
			)
		)
	);

	/* Three Columns, Text Only ------------------------------------ */
	$tag = 's3sp_three_col_text';
	vc_map(
		s3sp_element(
			'S3E | Three Columns Text Only',
			$tag,
			'Centered heading above three copy columns',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_subheading_param(),
						s3sp_content_param( 'Column 1 copy' ),
						array(
							'type'        => 'textarea_safe',
							'heading'     => 'Column 2 copy',
							'param_name'  => 'copy_2',
							'description' => 'A blank line starts a new paragraph. Simple HTML such as links and bold is allowed.',
						),
						array(
							'type'        => 'textarea_safe',
							'heading'     => 'Column 3 copy',
							'param_name'  => 'copy_3',
							'description' => 'A blank line starts a new paragraph. Simple HTML such as links and bold is allowed.',
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout',
					array(
						s3sp_yesno( 'divider', 'Show divider lines', 'Thin vertical lines between the three columns (horizontal lines when the columns stack on tablet and mobile).' ),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 6. Before & After Slider ------------------------------------- */
	$tag = 's3sp_ba_slider';
	vc_map(
		s3sp_element(
			'S3E | Before & After Slider',
			$tag,
			'Patient photo cases in three layouts',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						array(
							'type'        => 'textfield',
							'heading'     => 'Disclaimer (small print)',
							'param_name'  => 'disclaimer',
						),
						array(
							'type'       => 'param_group',
							'heading'    => 'Cases (duplicate a row to add a case)',
							'param_name' => 'cases',
							'params'     => array(
								array( 'type' => 'attach_image', 'heading' => 'Before image (or a combined photo)', 'param_name' => 'image' ),
								array( 'type' => 'attach_image', 'heading' => 'After image (leave empty if the first photo is combined)', 'param_name' => 'image_after' ),
								array( 'type' => 'textfield', 'heading' => 'Case label', 'param_name' => 'label', 'admin_label' => true ),
								array( 'type' => 'textfield', 'heading' => 'Provider line', 'param_name' => 'provider' ),
								array( 'type' => 'textarea', 'heading' => 'Description', 'param_name' => 'desc' ),
								array( 'type' => 'vc_link', 'heading' => 'Link (Single layout only)', 'param_name' => 'link' ),
							),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout & Slider',
					array(
						array(
							'type'        => 'dropdown',
							'heading'     => 'Layout',
							'param_name'  => 'layout',
							'value'       => s3sp_opts(
								array(
									'single'   => 'One case with description (image left, details right)',
									'two'      => 'Two cases side by side',
									'featured' => 'One featured case, centered',
								)
							),
						),
						s3sp_yesno( 'arrows', 'Show arrows' ),
						s3sp_yesno( 'autoplay', 'Autoplay' ),
						s3sp_yesno( 'loop', 'Endless loop', 'On: after the last case the slider continues straight into the first, in both directions. Off: it stops at the ends.' ),
					)
				),
				s3sp_group_params(
					$tag,
					'Buttons',
					s3sp_one_button_params( 'btn1', 'Bottom button', '', 'For example /gallery/. Suggested label: See More Before & Afters' )
				),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 6b. Video Slider -------------------------------------------- */
	$tag = 's3sp_video_slider';
	vc_map(
		s3sp_element(
			'S3E | Video Slider',
			$tag,
			'Lightbox videos in one to three columns, or one with a description',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_content_param( 'Short copy (optional)' ),
						array(
							'type'       => 'param_group',
							'heading'    => 'Videos (duplicate a row to add a video)',
							'param_name' => 'videos',
							'params'     => array(
								array( 'type' => 'textfield', 'heading' => 'Video URL', 'param_name' => 'video_url', 'description' => 'A YouTube link (or Vimeo, or a direct MP4 link). It opens in a lightbox.' ),
								array( 'type' => 'attach_image', 'heading' => 'Thumbnail image (optional)', 'param_name' => 'image', 'description' => 'Leave empty to use the YouTube thumbnail.' ),
								array( 'type' => 'textfield', 'heading' => 'Video title', 'param_name' => 'title', 'admin_label' => true ),
								array( 'type' => 'textarea', 'heading' => 'Description', 'param_name' => 'desc' ),
								array( 'type' => 'vc_link', 'heading' => 'Link (description layout only)', 'param_name' => 'link' ),
							),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout & Slider',
					array(
						array(
							'type'        => 'dropdown',
							'heading'     => 'Layout',
							'param_name'  => 'layout',
							'value'       => s3sp_opts(
								array(
									'one'    => 'One video, centered',
									'two'    => 'Two videos side by side',
									'three'  => 'Three videos side by side',
									'detail' => 'One video with description (video left, details right)',
								)
							),
							'description' => 'With one video in the list, nothing else shows and there are no arrows. Add more videos and the slider moves between them.',
						),
						s3sp_yesno( 'arrows', 'Show arrows' ),
						s3sp_yesno( 'autoplay', 'Autoplay', 'Moves to the next video on its own. It pauses while a visitor points at or focuses the slider.' ),
						s3sp_yesno( 'loop', 'Endless loop', 'On: after the last video the slider continues straight into the first, in both directions. Off: it stops at the ends.' ),
					)
				),
				s3sp_group_params(
					$tag,
					'Buttons',
					s3sp_one_button_params( 'btn1', 'Bottom button', '', 'For example /videos/.' )
				),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 6c. Image Slider -------------------------------------------- */
	$tag = 's3sp_image_slider';
	vc_map(
		s3sp_element(
			'S3E | Image Slider',
			$tag,
			'A heading, short copy and a row of images that slide',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_content_param( 'Short copy (optional)' ),
						array(
							'type'        => 'attach_images',
							'heading'     => 'Images',
							'param_name'  => 'images',
							'description' => 'Pick all of the images at once. Drag them to change the order. Add at least 5 for the slider to move. The alt text comes from the Media Library.',
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout & Slider',
					array(
						s3sp_yesno( 'offset', 'Offset every other image', 'Off: every image lines up at the same top and bottom. On: the 2nd, 4th, 6th image and so on sit slightly lower. This only shows from tablet size up, and it stays an even pattern all the way around the loop when there is an even number of images.' ),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Image shape',
							'param_name' => 'ratio',
							'value'      => s3sp_opts( array( 'square' => 'Square', 'portrait' => 'Portrait (4:5)', 'landscape' => 'Landscape (3:2)' ) ),
							'description' => 'Every image is cropped to this shape so they all line up.',
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Corners',
							'param_name' => 'corners',
							'value'      => s3sp_opts( array( 'squared' => 'Squared', 'rounded' => 'Rounded' ) ),
						),
						s3sp_yesno( 'lightbox', 'Open images in a lightbox', 'Off by default. On: clicking an image opens a larger version over the page, with previous and next buttons to move through the rest of the images. Escape or the Close button closes it.' ),
						s3sp_yesno( 'arrows', 'Show previous and next arrows' ),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Arrow color',
							'param_name' => 'arrow_color',
							'value'      => s3sp_opts( array( 'primary' => 'Primary button color', 'secondary' => 'Secondary button color', 'outline' => 'Outline' ) ),
							'description' => 'Uses the colors from Settings > S3E Subpages.',
						),
						s3sp_yesno( 'autoplay', 'Autoplay', 'Moves to the next image on its own. It pauses while a visitor points at or focuses the slider.' ),
						s3sp_yesno( 'loop', 'Endless loop', 'On: after the last image the slider continues straight into the first, in both directions. Off: it stops at the ends.' ),
					)
				),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 7. Full Width, Text Only ------------------------------------- */
	$tag = 's3sp_full_text';
	vc_map(
		s3sp_element(
			'S3E | Full Width Text',
			$tag,
			'One wide block of copy with a heading',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_content_param(),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Text alignment',
							'param_name' => 'alignment',
							'value'      => s3sp_opts( array( 'center' => 'Center', 'left' => 'Left' ) ),
						),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 8. Subpage CTA ----------------------------------------------- */
	$tag = 's3sp_cta';
	vc_map(
		s3sp_element(
			'S3E | Subpage CTA',
			$tag,
			'Call to action with optional image, background and 1 or 2 buttons',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_content_param( 'Short copy' ),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout & Image',
					array(
						array(
							'type'        => 'dropdown',
							'heading'     => 'Layout',
							'param_name'  => 'layout',
							'value'       => s3sp_opts(
								array(
									'text_only'   => 'Text only, centered',
									'image_left'  => 'Image left, text right',
									'image_right' => 'Image right, text left',
									'background'  => 'Background only (text over the Section background)',
								)
							),
						),
						array(
							'type'        => 'attach_image',
							'heading'     => 'Column image',
							'param_name'  => 'image',
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'image_left', 'image_right' ) ),
						),
						array(
							'type'        => 'dropdown',
							'heading'     => 'Image style',
							'param_name'  => 'image_style',
							'value'       => s3sp_opts( array( 'edge' => 'Edge to edge', 'squared' => 'Squared corners', 'rounded' => 'Rounded corners', 'framed' => 'Framed' ) ),
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'image_left', 'image_right' ) ),
						),
						array(
							'type'        => 'attach_image',
							'heading'     => 'Background image (full width)',
							'param_name'  => 'layout_bg_image',
							'description' => 'Fills the whole width of the section. Leave empty to use the Section background tab instead.',
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'background' ) ),
						),
						array(
							'type'        => 'dropdown',
							'heading'     => 'Image overlay strength',
							'param_name'  => 'layout_bg_overlay',
							'value'       => s3sp_opts( array_combine( array_map( 'strval', range( 0, 80, 10 ) ), array_map( function ( $i ) { return $i . '%'; }, range( 0, 80, 10 ) ) ) ),
							'description' => 'Darkens (or tints) the background image so the text stays readable. 0% shows the image untouched.',
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'background' ) ),
						),
						array(
							'type'       => 'colorpicker',
							'heading'    => 'Image overlay color',
							'param_name' => 'layout_bg_overlay_color',
							'dependency' => array( 'element' => 'layout', 'value' => array( 'background' ) ),
						),
						array(
							'type'        => 'textfield',
							'heading'     => 'Section height (px)',
							'param_name'  => 'bg_height',
							'description' => 'The standard height is 480. Enter a number of pixels to make the section shorter or taller. It grows on its own if the text needs more room.',
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'background' ) ),
						),
						array(
							'type'        => 'dropdown',
							'heading'     => 'Text position',
							'param_name'  => 'text_position',
							'value'       => s3sp_opts( array( 'left' => 'Left', 'center' => 'Center', 'right' => 'Right' ) ),
							'dependency'  => array( 'element' => 'layout', 'value' => array( 'background' ) ),
						),
						array_merge(
							s3sp_mobile_order_param(),
							array( 'dependency' => array( 'element' => 'layout', 'value' => array( 'image_left', 'image_right' ) ) )
						),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 9. Tabbed Services ------------------------------------------- */
	$tag = 's3sp_tabs';
	vc_map(
		s3sp_element(
			'S3E | Tabbed Services',
			$tag,
			'Tabs on desktop, accordion on mobile. Add Service Tab items inside.',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						array(
							'type'       => 'textarea',
							'heading'    => 'Intro (under the heading)',
							'param_name' => 'intro',
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout',
					array(
						array(
							'type'       => 'dropdown',
							'heading'    => 'Panel layout',
							'param_name' => 'panel_layout',
							'value'      => s3sp_opts( array( 'split' => 'Title left, copy right', 'stacked' => 'Stacked' ) ),
						),
						array(
							'type'        => 'textfield',
							'heading'     => 'Tab open by default (number)',
							'param_name'  => 'default_tab',
						),
					)
				),
				s3sp_section_params( $tag )
			),
			array(
				'as_parent'       => array( 'only' => 's3sp_tab' ),
				'content_element' => true,
				'js_view'         => 'VcColumnView',
				'default_content' => s3sp_defaults( 's3sp_tabs' )['content'],
			)
		)
	);

	$tag = 's3sp_tab';
	vc_map(
		s3sp_element(
			'S3E | Service Tab',
			$tag,
			'One tab inside Tabbed Services',
			s3sp_group_params(
				$tag,
				'Content',
				array_merge(
				array(
					array(
						'type'        => 'textfield',
						'heading'     => 'Tab label',
						'param_name'  => 'label',
						'admin_label' => true,
						'description' => 'The text on the tab button.',
					),
					array(
						'type'        => 'textfield',
						'heading'     => 'Deep link slug',
						'param_name'  => 'slug',
						'description' => 'Optional. Lets a link such as #option-one open this tab. Leave empty to use the label.',
					),
					array(
						'type'        => 'textfield',
						'heading'     => 'Panel title',
						'param_name'  => 'panel_title',
					),
					array(
						'type'        => 'vc_link',
						'heading'     => 'Panel title link',
						'param_name'  => 'title_link',
					),
					s3sp_content_param( 'Panel copy' ),
					array(
						'type'        => 'attach_image',
						'heading'     => 'Image (optional)',
						'param_name'  => 'image',
					),
				),
				// Button label, URL, open in new tab (the tab button is always an outline button).
				array_slice( s3sp_one_button_params( 'btn', 'Button', '', 'Optional. For example /contact/ or https://example.com.' ), 0, 3 )
			)
			),
			array(
				'as_child'        => array( 'only' => 's3sp_tabs' ),
				'content_element' => true,
			)
		)
	);

	/* 10. FAQ Accordion -------------------------------------------- */
	$tag = 's3sp_faq';
	vc_map(
		s3sp_element(
			'S3E | FAQ Accordion',
			$tag,
			'Questions and answers that open and close',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						array(
							'type'       => 'textarea',
							'heading'    => 'Intro',
							'param_name' => 'intro',
						),
						array(
							'type'       => 'param_group',
							'heading'    => 'Questions (duplicate a row to add one)',
							'param_name' => 'items',
							'params'     => array(
								array( 'type' => 'textfield', 'heading' => 'Question', 'param_name' => 'question', 'admin_label' => true ),
								array( 'type' => 'textarea', 'heading' => 'Answer (simple HTML allowed)', 'param_name' => 'answer' ),
							),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout & Options',
					array(
						array(
							'type'       => 'dropdown',
							'heading'    => 'Layout',
							'param_name' => 'layout',
							'value'      => s3sp_opts( array( 'split' => 'Heading left, questions right', 'stacked' => 'Stacked' ) ),
						),
						s3sp_yesno( 'first_open', 'First question open' ),
						s3sp_yesno( 'one_at_a_time', 'Open one at a time' ),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Icon',
							'param_name' => 'icon',
							'value'      => s3sp_opts( array( 'plus' => 'Plus / minus', 'chevron' => 'Chevron' ) ),
						),
						s3sp_yesno( 'schema', 'Output FAQ schema markup', 'Search engines can show the questions. Several FAQ modules on one page are combined into one block.' ),
					)
				),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 11. Services Menu / Pricing ---------------------------------- */
	$tag = 's3sp_pricing';
	vc_map(
		s3sp_element(
			'S3E | Services Menu with Pricing',
			$tag,
			'Tabbed price list. Add Pricing Tab items, then Pricing Groups inside each.',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						array(
							'type'       => 'textarea',
							'heading'    => 'Intro',
							'param_name' => 'intro',
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout',
					array(
						s3sp_yesno( 'show_tabs', 'Show tab navigation', 'Turn off for a single price list with no tabs.' ),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Row style',
							'param_name' => 'row_style',
							'value'      => s3sp_opts( array( 'divider' => 'Divider lines', 'leader' => 'Dotted leader to the price' ) ),
						),
						s3sp_yesno( 'show_currency', 'Show currency symbol', 'The symbol is set on Settings > S3E Subpages.' ),
					)
				),
				s3sp_button_params( $tag ),
				s3sp_section_params( $tag )
			),
			array(
				'as_parent'       => array( 'only' => 's3sp_pricing_tab' ),
				'content_element' => true,
				'js_view'         => 'VcColumnView',
				'default_content' => s3sp_defaults( 's3sp_pricing' )['content'],
			)
		)
	);

	$tag = 's3sp_pricing_tab';
	vc_map(
		s3sp_element(
			'S3E | Pricing Tab',
			$tag,
			'One tab of the price list',
			s3sp_group_params(
				$tag,
				'Content',
				array(
					array( 'type' => 'textfield', 'heading' => 'Tab label', 'param_name' => 'label', 'admin_label' => true ),
					array(
						'type'        => 'textfield',
						'heading'     => 'Deep link slug',
						'param_name'  => 'slug',
						'description' => 'Optional. Lets a link such as #injectables open this tab.',
					),
					array( 'type' => 'textfield', 'heading' => 'Tab heading', 'param_name' => 'heading' ),
					array( 'type' => 'textarea', 'heading' => 'Tab intro', 'param_name' => 'intro' ),
				)
			),
			array(
				'as_parent'       => array( 'only' => 's3sp_pricing_group' ),
				'as_child'        => array( 'only' => 's3sp_pricing' ),
				'content_element' => true,
				'js_view'         => 'VcColumnView',
				'default_content' => s3sp_sc( 's3sp_pricing_group' ),
			)
		)
	);

	$tag = 's3sp_pricing_group';
	vc_map(
		s3sp_element(
			'S3E | Pricing Group',
			$tag,
			'A titled list of services and prices',
			s3sp_group_params(
				$tag,
				'Content',
				array(
					array( 'type' => 'textfield', 'heading' => 'Group title', 'param_name' => 'title', 'admin_label' => true ),
					array(
						'type'       => 'param_group',
						'heading'    => 'Rows (duplicate a row to add one)',
						'param_name' => 'rows',
						'params'     => array(
							array( 'type' => 'textfield', 'heading' => 'Service name', 'param_name' => 'name', 'admin_label' => true ),
							array( 'type' => 'textfield', 'heading' => 'Price', 'param_name' => 'price', 'description' => 'Numbers only for a $ sign to be added, e.g. 600. Or type text like Complimentary.' ),
							array( 'type' => 'textfield', 'heading' => 'After the price', 'param_name' => 'suffix', 'description' => 'For example: +   /unit   /month   (per area)' ),
							array( 'type' => 'textfield', 'heading' => 'Savings or note line', 'param_name' => 'note', 'description' => 'For example: saves $200' ),
							array( 'type' => 'textarea', 'heading' => 'Description (optional)', 'param_name' => 'desc' ),
						),
					),
					array( 'type' => 'textfield', 'heading' => 'Footnote (small print under the list)', 'param_name' => 'footnote' ),
				)
			),
			array(
				'as_child'        => array( 'only' => 's3sp_pricing_tab' ),
				'content_element' => true,
			)
		)
	);

	/* 12. Boxed Content -------------------------------------------- */
	$tag = 's3sp_boxes';
	vc_map(
		s3sp_element(
			'S3E | Boxed Content',
			$tag,
			'2 or 3 columns of boxes, or full width stacked boxes, up to 8',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						s3sp_subheading_param( 'subheader', 'Subheader' ),
						s3sp_content_param( 'Intro (above the boxes)' ),
						array(
							'type'        => 'param_group',
							'heading'     => 'Boxes (duplicate a row to add a box, up to 8)',
							'param_name'  => 'boxes',
							'params'      => array_merge(
								s3sp_icon_params(),
								array(
									array( 'type' => 'textfield', 'heading' => 'Title', 'param_name' => 'title', 'admin_label' => true ),
									array(
										'type'        => 'dropdown',
										'heading'     => 'Title tag',
										'param_name'  => 'title_tag',
										'value'       => s3sp_opts(
											array(
												'h3'  => 'H3 (default)',
												'h3s' => 'H3, smaller font (uses the Heading 4 size)',
												'h2'  => 'H2',
											)
										),
										'description' => 'H3 uses your Salient Heading 3 style. "H3, smaller font" is still an H3 for the page outline but is sized like Heading 4 in Salient > Typography > General HTML Elements, which suits long titles. H2 uses Heading 2, so it looks larger.',
									),
									array( 'type' => 'textarea', 'heading' => 'Text', 'param_name' => 'text' ),
									array( 'type' => 'vc_link', 'heading' => 'Link (optional)', 'param_name' => 'link' ),
									array( 'type' => 'colorpicker', 'heading' => 'Box background (overrides the style)', 'param_name' => 'bg_color' ),
									array( 'type' => 'colorpicker', 'heading' => 'Box text color', 'param_name' => 'text_color' ),
								)
							),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout',
					array(
						array(
							'type'       => 'dropdown',
							'heading'     => 'Columns',
							'param_name'  => 'columns',
							'value'       => s3sp_opts( array( '2' => '2 columns', '3' => '3 columns', 'full' => 'Full width columns' ) ),
							'description' => 'Full width columns stacks the boxes one under the other, each as wide as the content area, on every screen size. Good for boxes with a lot of copy.',
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Box style',
							'param_name' => 'box_style',
							'value'      => s3sp_opts( array( 'filled' => 'Filled', 'outlined' => 'Outlined', 'shadow' => 'Shadow' ) ),
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Box corners',
							'param_name' => 'corners',
							'value'      => s3sp_opts( array( 'squared' => 'Squared', 'rounded' => 'Rounded' ) ),
						),
						array(
							'type'        => 'textfield',
							'heading'     => 'Box corner radius (px)',
							'param_name'  => 'corner_radius',
							'description' => 'Default is 16. Enter a number from 0 to 60, for example 24. Higher is rounder.',
							'dependency'  => array( 'element' => 'corners', 'value' => array( 'rounded' ) ),
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Text alignment',
							'param_name' => 'alignment',
							'value'      => s3sp_opts( array( 'center' => 'Center', 'left' => 'Left' ) ),
							'description' => 'Applies to the icon, title and button. The body copy in a box is always left aligned.',
						),
					)
				),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 13. Featured Quote ------------------------------------------- */
	$tag = 's3sp_quote';
	vc_map(
		s3sp_element(
			'S3E | Featured Quote',
			$tag,
			'One quote, or a rotating slider of several',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_eyebrow_param(),
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						array(
							'type'       => 'param_group',
							'heading'    => 'Quotes (duplicate a row to add one)',
							'param_name' => 'quotes',
							'params'     => array(
								array( 'type' => 'textarea', 'heading' => 'Quote', 'param_name' => 'quote' ),
								array( 'type' => 'textfield', 'heading' => 'Name', 'param_name' => 'name', 'admin_label' => true ),
								array( 'type' => 'textfield', 'heading' => 'Title or treatment', 'param_name' => 'role' ),
								array( 'type' => 'attach_image', 'heading' => 'Photo (optional)', 'param_name' => 'photo' ),
								array(
									'type'       => 'dropdown',
									'heading'    => 'Star rating',
									'param_name' => 'rating',
									'value'      => s3sp_opts( array( '5' => '5 stars', '4' => '4 stars', '3' => '3 stars', '2' => '2 stars', '1' => '1 star' ) ),
								),
							),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout & Options',
					array(
						array(
							'type'        => 'dropdown',
							'heading'     => 'Mode',
							'param_name'  => 'mode',
							'value'       => s3sp_opts( array( 'single' => 'One quote only', 'slider' => 'Rotating slider' ) ),
							'description' => 'One quote only shows the first row.',
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Style',
							'param_name' => 'style',
							'value'      => s3sp_opts( array( 'boxed' => 'Boxed', 'plain' => 'Plain' ) ),
						),
						s3sp_yesno( 'show_photo', 'Show photo' ),
						s3sp_yesno( 'show_stars', 'Show star rating' ),
						s3sp_yesno( 'dots', 'Show dots', '', array( 'dependency' => array( 'element' => 'mode', 'value' => array( 'slider' ) ) ) ),
						s3sp_yesno( 'arrows', 'Show arrows', '', array( 'dependency' => array( 'element' => 'mode', 'value' => array( 'slider' ) ) ) ),
						s3sp_yesno( 'autoplay', 'Autoplay', '', array( 'dependency' => array( 'element' => 'mode', 'value' => array( 'slider' ) ) ) ),
					)
				),
				s3sp_section_params( $tag )
			)
		)
	);

	/* 14. Treatment Overview --------------------------------------- */
	$tag = 's3sp_overview';
	vc_map(
		s3sp_element(
			'S3E | Treatment Overview',
			$tag,
			'Quick facts in 2 or 3 columns with icons',
			array_merge(
				s3sp_group_params(
					$tag,
					'Content',
					array(
						s3sp_heading_param(),
						s3sp_level_param( $tag ),
						array(
							'type'       => 'textarea',
							'heading'    => 'Intro',
							'param_name' => 'intro',
						),
						array(
							'type'       => 'param_group',
							'heading'    => 'Items (duplicate a row to add one, up to 6)',
							'param_name' => 'items',
							'params'     => array_merge(
								s3sp_icon_params(),
								array(
									array( 'type' => 'textfield', 'heading' => 'Label', 'param_name' => 'label', 'admin_label' => true ),
									array( 'type' => 'textfield', 'heading' => 'Value', 'param_name' => 'value' ),
								)
							),
						),
					)
				),
				s3sp_group_params(
					$tag,
					'Layout',
					array(
						array(
							'type'       => 'dropdown',
							'heading'    => 'Columns',
							'param_name' => 'columns',
							'value'      => s3sp_opts( array( '2' => '2 columns', '3' => '3 columns' ) ),
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Icon position',
							'param_name' => 'icon_position',
							'value'      => s3sp_opts( array( 'left' => 'Left of the text', 'top' => 'Above the text' ) ),
						),
						array(
							'type'       => 'dropdown',
							'heading'    => 'Divider line under each item',
							'param_name' => 'divider',
							'value'      => s3sp_opts( array( 'no' => 'No divider (default)', 'yes' => 'Show a divider line' ) ),
						),
					)
				),
				s3sp_section_params( $tag )
			)
		)
	);
}

if ( did_action( 'vc_before_init' ) ) {
	s3sp_register_modules();
} else {
	add_action( 'vc_before_init', 's3sp_register_modules' );
}
