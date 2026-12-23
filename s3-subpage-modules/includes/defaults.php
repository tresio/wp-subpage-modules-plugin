<?php
/**
 * Single source of truth for every module's default values.
 *
 * The WPBakery panel (vc-map.php), the render callbacks (shortcodes.php) and the
 * saved templates (template.php) ALL read from here. WPBakery does not save a
 * field's panel default into the shortcode when the editor never opens that
 * field, so the render side must fall back to these exact same values. Keeping
 * one array makes it impossible for the two to drift apart.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Encode repeater rows the way WPBakery stores a param_group value.
 */
function s3sp_group_encode( $rows ) {
	return rawurlencode( wp_json_encode( $rows ) );
}

/**
 * Dummy pricing tabs for the Services Menu with Pricing module: four categories, one group each,
 * four lorem ipsum services per group with a price and a short description.
 */
function s3sp_pricing_dummy_tabs() {
	$lines = array(
		array(
			'Category One',
			array(
				array( 'Lorem Ipsum Dolor', '600', '+', '', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.' ),
				array( 'Consectetur Adipiscing', '925', '+', '', 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip.' ),
				array( 'Eiusmod Tempor', '1,200', '', 'saves $200', 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.' ),
				array( 'Incididunt Labore', '450', '+', '', 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt.' ),
			),
		),
		array(
			'Category Two',
			array(
				array( 'Magna Aliqua', '350', '/month', '', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.' ),
				array( 'Quis Nostrud', '450', '/month', '', 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo.' ),
				array( 'Exercitation Ullamco', '550', '/month', '', 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat.' ),
				array( 'Laboris Nisi', '700', '/month', 'best value', 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia.' ),
			),
		),
		array(
			'Category Three',
			array(
				array( 'Aliquip Commodo', '275', '', '', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nemo enim ipsam voluptatem quia.' ),
				array( 'Consequat Duis', '395', '+', '', 'Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil.' ),
				array( 'Aute Irure', '500', '', '', 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium.' ),
				array( 'Reprehenderit Voluptate', '640', '+', 'saves $60', 'Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet.' ),
			),
		),
		array(
			'Category Four',
			array(
				array( 'Velit Esse', '150', '', '', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.' ),
				array( 'Cillum Dolore', '225', '+', '', 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip.' ),
				array( 'Fugiat Nulla', '300', '', '', 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat.' ),
				array( 'Pariatur Excepteur', '425', '+', '', 'Sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim.' ),
			),
		),
	);

	$out = '';
	foreach ( $lines as $i => $line ) {
		$rows = array();
		foreach ( $line[1] as $r ) {
			$rows[] = array( 'name' => $r[0], 'price' => $r[1], 'suffix' => $r[2], 'note' => $r[3], 'desc' => $r[4] );
		}
		$slug = strtolower( str_replace( ' ', '-', $line[0] ) );
		$out .= '[s3sp_pricing_tab label="' . $line[0] . '" slug="' . $slug . '" heading="' . $line[0] . '"]'
			. '[s3sp_pricing_group title="Service Line ' . ( $i + 1 ) . '" footnote="" rows="' . s3sp_group_encode( $rows ) . '"][/s3sp_pricing_group]'
			. '[/s3sp_pricing_tab]';
	}
	return $out;
}

/**
 * Section settings shared by every module.
 */
function s3sp_common_defaults() {
	return array(
		'anchor'          => '',
		'bg_type'         => 'none',
		'bg_preset'       => 'light',
		'bg_color'        => '',
		'bg_image'        => '',
		'bg_video'        => '',
		'video_off_mobile' => 'yes',
		'overlay_color'   => '#000000',
		'overlay_opacity' => '40',
		'text_scheme'     => 'auto',
		'pad_top'         => 'm',
		'pad_bottom'      => 'm',
		'content_width'   => 'default',
		'hide_on'         => '',
		'el_class'        => '',
	);
}

/**
 * Two optional buttons shared by several modules.
 */
function s3sp_button_defaults() {
	return array(
		'btn1_label'   => '',
		'btn1_link'    => '',
		'btn1_new_tab' => 'no',
		'btn1_style'   => 'filled',
		'btn2_label'   => '',
		'btn2_link'    => '',
		'btn2_new_tab' => 'no',
		'btn2_style'   => 'outline',
	);
}

/**
 * Defaults for one module tag: array( 'atts' => array(...), 'content' => '...' ).
 * Pass no tag to get the whole table.
 */
function s3sp_defaults( $tag = '' ) {
	static $table = null;

	if ( null === $table ) {
		$c   = s3sp_common_defaults();
		$btn = s3sp_button_defaults();

		$para_a = '<p>Replace this paragraph with your own copy. Explain the treatment, who it is for, and what a patient can expect, in a clear and reassuring tone.</p>';
		$para_b = '<p>Add a second paragraph to give more detail. Short paragraphs are easier to read on a phone, so keep each one to two or three sentences.</p>';

		$table = array();

		$table['s3sp_hero'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'pad_top'      => 'none',
					'pad_bottom'   => 'none',
					'layout'       => 'text_left',
					'h1'           => 'Treatment Name',
					'crumbs_mode'  => 'auto',
					'crumbs'       => s3sp_group_encode(
						array(
							array( 'label' => 'Home', 'url' => '/' ),
							array( 'label' => 'Treatments', 'url' => '#' ),
							array( 'label' => 'Treatment Name', 'url' => '' ),
						)
					),
					'btn2_style'   => 'outline',
					'image'        => '',
					'col_bg_type'  => 'preset',
					'col_bg_preset' => 'brand1',
					'col_bg_color' => '',
					'col_bg_image' => '',
					'layout_bg_image'         => '',
					'layout_bg_overlay'       => '40',
					'layout_bg_overlay_color' => '#000000',
					'min_height'   => 'm',
					'mobile_order' => 'image',
				)
			),
			'content' => '<p>Write a short introduction to this page. One or two sentences that tell the visitor what this treatment is and why it matters.</p>',
		);

		$table['s3sp_quick_links'] = array(
			'atts'    => array_merge(
				$c,
				array(
					'heading'       => 'Table of Contents',
					'heading_level' => 'h2',
					'columns'       => '2',
					'numbered'      => 'no',
					'smooth'        => 'yes',
					'links'         => s3sp_group_encode(
						array(
							array( 'label' => '1. Label Number One', 'anchor' => '#intro-content' ),
							array( 'label' => '2. Label Number Two', 'anchor' => '#two-columns-with-image' ),
							array( 'label' => '3. Label Number Three', 'anchor' => '#before-after-slider' ),
							array( 'label' => '4. Label Number Four', 'anchor' => '#full-width-text' ),
							array( 'label' => '5. Label Number Five', 'anchor' => '#two-columns-with-image-2' ),
							array( 'label' => '6. Label Number Six', 'anchor' => '#tabbed-services' ),
							array( 'label' => '7. Label Number Seven', 'anchor' => '#faq-accordion' ),
							array( 'label' => '8. Label Number Eight', 'anchor' => '#subpage-cta' ),
						)
					),
				)
			),
		);

		$table['s3sp_intro'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'content_width' => 'narrow',
					'eyebrow'       => '',
					'heading'       => 'Section Heading Goes Here',
					'heading_level' => 'h2',
					'subheading'    => '',
					'alignment'     => 'center',
				)
			),
			'content' => $para_a . $para_b,
		);

		$table['s3sp_two_col_image'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'image_position' => 'left',
					'media_type'     => 'image',
					'image'          => '',
					'video_url'      => '',
					'video_pause_btn' => 'no',
					'media_off_mobile' => 'no',
					'image_style'    => 'edge',
					'eyebrow'        => '',
					'heading'        => 'Section Heading Goes Here',
					'heading_level'  => 'h2',
					'mobile_order'   => 'image',
				)
			),
			'content' => $para_a . $para_b,
		);

		$table['s3sp_two_col_video'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'video_position' => 'left',
					'video_url'      => '',
					'image'          => '',
					'image_style'    => 'edge',
					'eyebrow'        => '',
					'heading'        => 'Section Heading Goes Here',
					'heading_level'  => 'h2',
					'mobile_order'   => 'image',
				)
			),
			'content' => $para_a . $para_b,
		);

		$table['s3sp_two_col_text'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'eyebrow'       => '',
					'heading'       => 'Section Heading Goes Here',
					'heading_level' => 'h2',
					'subheading'    => '',
					'layout'        => 'split',
					'copy_right'    => 'Add a second paragraph to give more detail. Short paragraphs are easier to read on a phone, so keep each one to two or three sentences.',
					'flip'          => 'no',
					'ratio'         => '50',
					'divider'       => 'yes',
				)
			),
			'content' => $para_a . $para_b,
		);

		$table['s3sp_three_col_text'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'eyebrow'       => '',
					'heading'       => 'Section Heading Goes Here',
					'heading_level' => 'h2',
					'subheading'    => '',
					'copy_2'        => 'Add a second column of copy here. Keep each paragraph to two or three sentences so it stays easy to read on a phone.',
					'copy_3'        => 'Add a third column of copy here. Three short columns work best for steps, benefits or a few related points.',
					'divider'       => 'yes',
				)
			),
			'content' => '<p>Replace this paragraph with your own copy. Explain the treatment, who it is for, and what a patient can expect, in a clear and reassuring tone.</p>',
		);

		$table['s3sp_full_text'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'eyebrow'       => '',
					'heading'       => 'Full Width Heading',
					'heading_level' => 'h2',
					'alignment'     => 'left',
				)
			),
			'content' => $para_a . '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>',
		);

		$table['s3sp_cta'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'pad_top'       => 'l',
					'pad_bottom'    => 'l',
					'layout'        => 'text_only',
					'bg_type'       => 'preset',
					'bg_preset'     => 'dark',
					'image'         => '',
					'image_style'   => 'framed',
					'layout_bg_image'   => '',
					'layout_bg_overlay' => '40',
					'layout_bg_overlay_color' => '#000000',
					'bg_height'     => '480',
					'video_off_mobile' => 'no',
					'text_position' => 'center',
					'eyebrow'       => '',
					'heading'       => 'CTA Heading Goes Here',
					'heading_level' => 'h2',
					'btn1_label'    => 'Request a Consultation',
					'btn1_link'     => '/contact/',
					'mobile_order'  => 'image',
				)
			),
			'content' => '<p>Schedule a consultation and let us create a plan that is right for you.</p>',
		);

		$table['s3sp_tabs'] = array(
			'atts'    => array_merge(
				$c,
				array(
					'heading'       => 'Our Services',
					'heading_level' => 'h2',
					'intro'         => 'Explore the options below to find the right fit.',
					'panel_layout'  => 'split',
					'default_tab'   => '1',
				)
			),
			'content' => '[s3sp_tab label="Option One" slug="option-one" panel_title="Option One"]' . $para_a . '[/s3sp_tab]'
				. '[s3sp_tab label="Option Two" slug="option-two" panel_title="Option Two"]' . $para_a . '[/s3sp_tab]'
				. '[s3sp_tab label="Option Three" slug="option-three" panel_title="Option Three"]' . $para_a . '[/s3sp_tab]',
		);

		$table['s3sp_tab'] = array(
			'atts'    => array(
				'label'       => 'Option One',
				'slug'        => '',
				'panel_title' => 'Option One',
				'title_link'  => '',
				'image'       => '',
				'btn_label'   => '',
				'btn_link'    => '',
				'btn_new_tab' => 'no',
			),
			'content' => $para_a,
		);

		$table['s3sp_faq'] = array(
			'atts' => array_merge(
				$c,
				array(
					'content_width' => 'wide',
					'heading'       => 'Frequently Asked Questions',
					'heading_level' => 'h2',
					'intro'         => '',
					'layout'        => 'split',
					'first_open'    => 'yes',
					'one_at_a_time' => 'yes',
					'icon'          => 'plus',
					'schema'        => 'yes',
					'items'         => s3sp_group_encode(
						array(
							array( 'question' => 'How long does the treatment take?', 'answer' => 'Most appointments take between 30 and 60 minutes. Your provider will give you a more precise estimate during your consultation.' ),
							array( 'question' => 'What is recovery like?', 'answer' => 'Recovery varies from person to person. Most patients return to normal activities within a few days.' ),
							array( 'question' => 'When will I see results?', 'answer' => 'Early changes are often visible within a couple of weeks, with full results developing over the following months.' ),
						)
					),
				)
			),
		);

		$table['s3sp_pricing'] = array(
			'atts'    => array_merge(
				$c,
				$btn,
				array(
					'content_width'  => 'default',
					'heading'        => 'Our Pricing',
					'heading_level'  => 'h2',
					'intro'          => 'Prices are estimates. Book a consultation for a personalized quote.',
					'show_tabs'      => 'yes',
					'row_style'      => 'divider',
					'show_currency'  => 'yes',
				)
			),
			'content' => s3sp_pricing_dummy_tabs(),
		);

		$table['s3sp_pricing_tab'] = array(
			'atts'    => array(
				'label'   => 'Category One',
				'slug'    => '',
				'heading' => 'Category One',
				'intro'   => '',
			),
			'content' => '',
		);

		$table['s3sp_pricing_group'] = array(
			'atts'    => array(
				'title'    => 'Group Title',
				'footnote' => '',
				'rows'     => s3sp_group_encode(
					array(
						array( 'name' => 'Treatment A', 'price' => '600', 'suffix' => '+', 'note' => '', 'desc' => '' ),
						array( 'name' => 'Treatment B', 'price' => '925', 'suffix' => '+', 'note' => '', 'desc' => '' ),
					)
				),
			),
			'content' => '',
		);

		$table['s3sp_boxes'] = array(
			'atts'    => array_merge(
				$c,
				array(
					'eyebrow'       => '',
					'heading'       => 'Section Heading Goes Here',
					'heading_level' => 'h2',
					'subheader'     => 'A short supporting line',
					'columns'       => '3',
					'box_style'     => 'filled',
					'alignment'     => 'center',
					'corners'       => 'squared',
					'corner_radius' => '16',
					'boxes'         => s3sp_group_encode(
						array(
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'title' => 'First Box', 'title_tag' => 'h3', 'text' => 'lorem ipsum dolor sit amet consectetur adipiscing elit rerum id vel quis illum consectetur cupidatat aliquip vero dolorum veniam nobis deserunt magna facilis et lorem do occaecat nihil expedita culpa nobis velit eu pariatur et quo molestias excepteur omnis eiusmod similique harum in consequatur nihil culpa cupidatat laboris laborum tempore', 'link' => '', 'bg_color' => '', 'text_color' => '' ),
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'title' => 'Second Box', 'title_tag' => 'h3', 'text' => 'lorem ipsum dolor sit amet consectetur adipiscing elit rerum id vel quis illum consectetur cupidatat aliquip vero dolorum veniam nobis deserunt magna facilis et lorem do occaecat nihil expedita culpa nobis velit eu pariatur et quo molestias excepteur omnis eiusmod similique harum in consequatur nihil culpa cupidatat laboris laborum tempore', 'link' => '', 'bg_color' => '', 'text_color' => '' ),
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'title' => 'Third Box', 'title_tag' => 'h3', 'text' => 'lorem ipsum dolor sit amet consectetur adipiscing elit rerum id vel quis illum consectetur cupidatat aliquip vero dolorum veniam nobis deserunt magna facilis et lorem do occaecat nihil expedita culpa nobis velit eu pariatur et quo molestias excepteur omnis eiusmod similique harum in consequatur nihil culpa cupidatat laboris laborum tempore', 'link' => '', 'bg_color' => '', 'text_color' => '' ),
						)
					),
				)
			),
			'content' => '<p>Add a short introduction above the boxes.</p>',
		);

		$table['s3sp_quote'] = array(
			'atts' => array_merge(
				$c,
				array(
					'bg_type'       => 'preset',
					'bg_preset'     => 'cream',
					'content_width' => 'narrow',
					'mode'          => 'single',
					'eyebrow'       => 'A Message From Our Team',
					'heading'       => 'In Their Own Words',
					'heading_level' => 'h2',
					'show_photo'    => 'no',
					'show_stars'    => 'no',
					'style'         => 'boxed',
					'dots'          => 'yes',
					'arrows'        => 'yes',
					'autoplay'      => 'no',
					'quotes'        => s3sp_group_encode(
						array(
							array( 'quote' => 'Replace this with a short, genuine quote from a patient or from the provider.', 'name' => 'Name', 'role' => 'Title or Treatment', 'photo' => '', 'rating' => '5' ),
							array( 'quote' => 'Add more quotes to turn this into a rotating slider. Each one can have its own photo and rating.', 'name' => 'Another Name', 'role' => 'Title or Treatment', 'photo' => '', 'rating' => '5' ),
						)
					),
				)
			),
		);

		$table['s3sp_overview'] = array(
			'atts' => array_merge(
				$c,
				array(
					'bg_type'       => 'preset',
					'bg_preset'     => 'brand1',
					'heading'       => 'Treatment Overview',
					'heading_level' => 'h2',
					'intro'         => '',
					'columns'       => '3',
					'icon_position' => 'left',
					'divider'       => 'no',
					'items'         => s3sp_group_encode(
						array(
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'label' => 'Treatment Label', 'value' => 'Lorem ipsum dolor sit amet' ),
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'label' => 'Treatment Label', 'value' => 'Lorem ipsum dolor sit amet' ),
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'label' => 'Treatment Label', 'value' => 'Lorem ipsum dolor sit amet' ),
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'label' => 'Treatment Label', 'value' => 'Lorem ipsum dolor sit amet' ),
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'label' => 'Treatment Label', 'value' => 'Lorem ipsum dolor sit amet' ),
							array( 'icon_type' => 'none', 'icon_fontawesome' => '', 'icon_image' => '', 'label' => 'Treatment Label', 'value' => 'Lorem ipsum dolor sit amet' ),
						)
					),
				)
			),
		);

		$table['s3sp_ba_slider'] = array(
			'atts' => array_merge(
				$c,
				array(
					'layout'        => 'two',
					'heading'       => 'Before &amp; After',
					'heading_level' => 'h2',
					'disclaimer'    => 'Individual results vary. Photos are of real patients.',
					'arrows'        => 'yes',
					'autoplay'      => 'no',
					'loop'          => 'yes',
					'btn1_label'    => '',
					'btn1_link'     => '',
					'btn1_new_tab'  => 'no',
					'btn1_style'    => 'outline',
					'cases'         => s3sp_group_encode(
						array(
							array( 'image' => '', 'image_after' => '', 'label' => 'Case #1', 'provider' => 'Provider: Provider Name', 'desc' => 'A short description of this patient and the treatment performed.', 'link' => '' ),
							array( 'image' => '', 'image_after' => '', 'label' => 'Case #2', 'provider' => 'Provider: Provider Name', 'desc' => 'A short description of this patient and the treatment performed.', 'link' => '' ),
							array( 'image' => '', 'image_after' => '', 'label' => 'Case #3', 'provider' => 'Provider: Provider Name', 'desc' => 'A short description of this patient and the treatment performed.', 'link' => '' ),
							array( 'image' => '', 'image_after' => '', 'label' => 'Case #4', 'provider' => 'Provider: Provider Name', 'desc' => 'A short description of this patient and the treatment performed.', 'link' => '' ),
						)
					),
				)
			),
		);

		$table['s3sp_video_slider'] = array(
			'atts'    => array_merge(
				$c,
				array(
					'layout'        => 'one',
					'heading'       => 'Watch Our Videos',
					'heading_level' => 'h2',
					'arrows'        => 'yes',
					'autoplay'      => 'no',
					'loop'          => 'yes',
					'btn1_label'    => '',
					'btn1_link'     => '',
					'btn1_new_tab'  => 'no',
					'btn1_style'    => 'outline',
					'videos'        => s3sp_group_encode(
						array(
							array( 'video_url' => '', 'image' => '', 'title' => 'Video Title', 'desc' => 'A short description of this video.', 'link' => '' ),
							array( 'video_url' => '', 'image' => '', 'title' => 'Video Title', 'desc' => 'A short description of this video.', 'link' => '' ),
							array( 'video_url' => '', 'image' => '', 'title' => 'Video Title', 'desc' => 'A short description of this video.', 'link' => '' ),
						)
					),
				)
			),
			'content' => '<p>Add one or two short sentences here to introduce the videos, or clear this field to leave it out.</p>',
		);

		$table['s3sp_image_slider'] = array(
			'atts'    => array_merge(
				$c,
				array(
					'heading'       => 'Our Gallery',
					'heading_level' => 'h2',
					'images'        => '',
					'offset'        => 'no',
					'lightbox'      => 'no',
					'ratio'         => 'square',
					'corners'       => 'squared',
					'arrows'        => 'yes',
					'arrow_color'   => 'primary',
					'autoplay'      => 'no',
					'loop'          => 'yes',
				)
			),
			'content' => '<p>Add one or two short sentences here to introduce the images, or clear this field to leave it out.</p>',
		);

		// Every entry carries a 'content' key, empty for self-closing modules.
		foreach ( $table as $key => $entry ) {
			if ( ! isset( $entry['content'] ) ) {
				$table[ $key ]['content'] = '';
			}
		}
	}

	if ( '' === $tag ) {
		return $table;
	}
	return isset( $table[ $tag ] ) ? $table[ $tag ] : array(
		'atts'    => array(),
		'content' => '',
	);
}

/**
 * Just the attribute defaults for a tag (what shortcode_atts() needs).
 */
function s3sp_default_atts( $tag ) {
	$d = s3sp_defaults( $tag );
	return $d['atts'];
}
