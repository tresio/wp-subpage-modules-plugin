<?php
/**
 * Render callbacks for every module.
 *
 * Every module is mobile-first: the markup is a single stacked flow, and the
 * stylesheet (assets/css/s3sp-modules.css) adds columns at the tablet (690px),
 * laptop (1000px) and large desktop (1400px) breakpoints.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ */
/* Shared fragments                                                    */
/* ------------------------------------------------------------------ */

function s3sp_pick( $value, $allowed, $fallback ) {
	return in_array( $value, $allowed, true ) ? $value : $fallback;
}

/**
 * Standard text block: eyebrow, heading, optional subheading, body copy, buttons.
 */
function s3sp_text_block( $a, $content, $tag, $opts = array() ) {
	$html  = s3sp_eyebrow( isset( $a['eyebrow'] ) ? $a['eyebrow'] : '' );
	$html .= s3sp_heading( isset( $a['heading'] ) ? $a['heading'] : '', isset( $a['heading_level'] ) ? $a['heading_level'] : 'h2' );
	if ( ! empty( $a['subheading'] ) ) {
		$html .= '<p class="s3sp-subheading">' . s3sp_text( $a['subheading'] ) . '</p>';
	}
	if ( empty( $opts['no_content'] ) ) {
		$html .= '<div class="s3sp-richtext">' . s3sp_content( $content, $tag ) . '</div>';
	}
	if ( empty( $opts['no_buttons'] ) ) {
		$html .= s3sp_buttons( $a );
	}
	return $html;
}

/**
 * Media for the image side of a split layout: image, or inline video.
 */
function s3sp_split_media( $a, $sizes = '(min-width:690px) 50vw, 100vw' ) {
	$type = isset( $a['media_type'] ) ? $a['media_type'] : 'image';
	$url  = ! empty( $a['video_url'] ) ? $a['video_url'] : '';
	$img  = s3sp_image_html( $a['image'], '', 's3sp-media__img', 'full', $sizes );

	// Video player with controls (must be chosen).
	if ( 'video' === $type && '' !== $url ) {
		return s3sp_video_html( $url, $a['image'], 'inline' );
	}
	// Autoplay background-style video: muted, looping, no controls. The image is the poster underneath.
	if ( 'video_bg' === $type && '' !== $url ) {
		$off  = isset( $a['media_off_mobile'] ) && 'yes' === $a['media_off_mobile'];
		$html = $img . s3sp_video_html( $url, $a['image'], 'auto', $off );
		if ( isset( $a['video_pause_btn'] ) && 'yes' === $a['video_pause_btn'] ) {
			$html .= '<button type="button" class="s3sp-video-toggle" data-s3sp-toggle aria-label="Pause video"' . ( $off ? ' data-s3sp-nomobile="1"' : '' ) . '><span class="s3sp-video-toggle__icon" aria-hidden="true"></span></button>';
		}
		return $html;
	}
	return $img;
}

/* ------------------------------------------------------------------ */
/* 1. Hero                                                             */
/* ------------------------------------------------------------------ */

function s3sp_render_hero( $atts, $content = '' ) {
	$a      = s3sp_atts( 's3sp_hero', $atts );
	$layout = s3sp_pick( $a['layout'], array( 'text_left', 'image_left', 'full' ), 'text_left' );
	$mob    = s3sp_pick( $a['mobile_order'], array( 'image', 'text' ), 'image' );
	$minh   = s3sp_pick( $a['min_height'], array( 'auto', 's', 'm', 'l' ), 'm' );

	// Full width: its own image (with adjustable overlay) takes over from the Section background.
	$ha = $a;
	if ( 'full' === $layout && '' !== trim( (string) $a['layout_bg_image'] ) ) {
		$ha['bg_type']         = 'image';
		$ha['bg_image']        = $a['layout_bg_image'];
		$ha['overlay_opacity'] = $a['layout_bg_overlay'];
		$ha['overlay_color']   = $a['layout_bg_overlay_color'];
	}

	$col_color = s3sp_color_for( $a['col_bg_type'], $a['col_bg_preset'], $a['col_bg_color'] );
	$col_img   = 'image' === $a['col_bg_type'] ? s3sp_image_html( $a['col_bg_image'], '', 's3sp__bg-img', 'full', '(min-width:690px) 50vw, 100vw' ) : '';
	// Text color override wins; otherwise follow the column background, or the section when the column has none.
	if ( in_array( $a['text_scheme'], array( 'light', 'dark' ), true ) ) {
		$col_scheme = $a['text_scheme'];
	} elseif ( '' !== $col_color ) {
		$col_scheme = s3sp_is_dark( $col_color ) ? 'light' : 'dark';
	} elseif ( '' !== $col_img ) {
		$col_scheme = 'light';
	} else {
		$col_scheme = s3sp_section_scheme( $ha );
	}

	// Breadcrumbs sit below the H1 unless the brand settings put them above it (crumbs, H1, body copy).
	$bs     = s3sp_get_settings();
	$above  = isset( $bs['crumb_above'] ) && 'yes' === $bs['crumb_above'];
	$crumbs = s3sp_breadcrumbs_html( $a['crumbs_mode'], s3sp_group( $a['crumbs'] ) );
	$text   = '<div class="s3sp-hero__text-inner' . ( $above && '' !== $crumbs ? ' s3sp-hero__text-inner--crumbs-top' : '' ) . '">';
	if ( $above ) {
		$text .= $crumbs;
	}
	$text .= s3sp_heading( $a['h1'], 'h1' );
	if ( ! $above ) {
		$text .= $crumbs;
	}
	$text .= '<div class="s3sp-richtext">' . s3sp_content( $content, 's3sp_hero' ) . '</div>';
	$text .= s3sp_buttons( $a );
	$text .= '</div>';

	$html = s3sp_section_open(
		$ha,
		'hero',
		array(
			'nopad' => true,
			'class' => 's3sp-hero--' . $layout . ' s3sp-hero--h-' . $minh . ' s3sp--mob-' . $mob,
		)
	);

	if ( 'full' === $layout ) {
		$html .= '<div class="s3sp__inner s3sp-hero__full">' . $text . '</div>';
	} else {
		$style = '' !== $col_color ? ' style="background-color:' . esc_attr( $col_color ) . '"' : '';
		$media = s3sp_image_html( $a['image'], '', 's3sp-media__img', 'full', '(min-width:690px) 50vw, 100vw' );
		$html .= '<div class="s3sp-hero__grid">';
		$html .= '<div class="s3sp-hero__text s3sp--text-' . $col_scheme . '"' . $style . '>';
		if ( '' !== $col_img ) {
			$html .= '<div class="s3sp__bg" aria-hidden="true">' . $col_img . '<span class="s3sp__overlay" style="background:#000;opacity:.45"></span></div>';
		}
		$html .= $text . '</div>';
		$html .= '<div class="s3sp-hero__media">' . $media . '</div>';
		$html .= '</div>';
	}

	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_hero', 's3sp_render_hero' );

/* ------------------------------------------------------------------ */
/* 2. Quick Links (Table of Contents)                                  */
/* ------------------------------------------------------------------ */

function s3sp_render_quick_links( $atts, $content = '' ) {
	$a    = s3sp_atts( 's3sp_quick_links', $atts );
	$cols = s3sp_pick( $a['columns'], array( '1', '2', '3' ), '2' );
	$rows = s3sp_group( $a['links'] );

	$html  = s3sp_section_open( $a, 'quick-links', array( 'class' => $a['smooth'] === 'yes' ? 's3sp--smooth' : '' ) );
	$html .= '<div class="s3sp__inner">';
	$html .= '<div class="s3sp-header s3sp-header--center">' . s3sp_heading( $a['heading'], $a['heading_level'] ) . '</div>';
	$html .= '<ol class="s3sp-ql s3sp-ql--c' . esc_attr( $cols ) . '">';
	$n = 0;
	foreach ( $rows as $row ) {
		$label = s3sp_row( $row, 'label', '' );
		if ( '' === $label ) {
			continue;
		}
		$n++;
		$anchor = '#' . ltrim( trim( s3sp_row( $row, 'anchor', s3sp_slug( $label ) ) ), '#' );
		$num    = 'yes' === $a['numbered'] ? '<span class="s3sp-ql__n">' . esc_html( str_pad( (string) $n, 2, '0', STR_PAD_LEFT ) ) . '</span>' : '';
		$html  .= '<li><a href="' . esc_attr( $anchor ) . '">' . $num . '<span class="s3sp-ql__t">' . esc_html( $label ) . '</span></a></li>';
	}
	$html .= '</ol></div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_quick_links', 's3sp_render_quick_links' );

/* ------------------------------------------------------------------ */
/* 3. Intro Content                                                    */
/* ------------------------------------------------------------------ */

function s3sp_render_intro( $atts, $content = '' ) {
	$a     = s3sp_atts( 's3sp_intro', $atts );
	$align = s3sp_pick( $a['alignment'], array( 'center', 'left' ), 'center' );

	$html  = s3sp_section_open( $a, 'intro', array( 'class' => 's3sp-align-' . $align ) );
	$html .= '<div class="s3sp__inner"><div class="s3sp-intro__body">';
	$html .= s3sp_text_block( $a, $content, 's3sp_intro' );
	$html .= '</div></div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_intro', 's3sp_render_intro' );

/* ------------------------------------------------------------------ */
/* 4. Two Columns with Image                                           */
/* ------------------------------------------------------------------ */

function s3sp_render_two_col_image( $atts, $content = '' ) {
	$a     = s3sp_atts( 's3sp_two_col_image', $atts );
	$pos   = s3sp_pick( $a['image_position'], array( 'left', 'right' ), 'left' );
	$style = s3sp_pick( $a['image_style'], array( 'edge', 'squared', 'rounded', 'framed' ), 'edge' );
	$mob   = s3sp_pick( $a['mobile_order'], array( 'image', 'text' ), 'image' );
	$edge  = ( 'edge' === $style );

	$grid  = '<div class="s3sp-split s3sp-split--' . $pos . ' s3sp-split--' . $style . '">';
	$grid .= '<div class="s3sp-split__media">' . s3sp_split_media( $a ) . '</div>';
	$grid .= '<div class="s3sp-split__text"><div class="s3sp-split__text-inner">' . s3sp_text_block( $a, $content, 's3sp_two_col_image' ) . '</div></div>';
	$grid .= '</div>';

	$html = s3sp_section_open( $a, 'two-col-image', array( 'nopad' => $edge, 'class' => 's3sp--mob-' . $mob ) );
	$html .= $edge ? $grid : '<div class="s3sp__inner">' . $grid . '</div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_two_col_image', 's3sp_render_two_col_image' );

/* ------------------------------------------------------------------ */
/* 4b. Two Columns with Video (lightbox)                               */
/* ------------------------------------------------------------------ */

function s3sp_render_two_col_video( $atts, $content = '' ) {
	$a     = s3sp_atts( 's3sp_two_col_video', $atts );
	$pos   = s3sp_pick( $a['video_position'], array( 'left', 'right' ), 'left' );
	$style = s3sp_pick( $a['image_style'], array( 'edge', 'squared', 'rounded', 'framed' ), 'edge' );
	$mob   = s3sp_pick( $a['mobile_order'], array( 'image', 'text' ), 'image' );
	$edge  = ( 'edge' === $style );

	$grid  = '<div class="s3sp-split s3sp-split--' . $pos . ' s3sp-split--' . $style . ' s3sp-split--video">';
	$grid .= '<div class="s3sp-split__media">' . s3sp_video_trigger( $a['video_url'], $a['image'], $a['heading'], 's3sp-vid--fill', 'full', '(min-width:690px) 50vw, 100vw' ) . '</div>';
	$grid .= '<div class="s3sp-split__text"><div class="s3sp-split__text-inner">' . s3sp_text_block( $a, $content, 's3sp_two_col_video' ) . '</div></div>';
	$grid .= '</div>';

	$html  = s3sp_section_open( $a, 'two-col-video', array( 'nopad' => $edge, 'class' => 's3sp--mob-' . $mob ) );
	$html .= $edge ? $grid : '<div class="s3sp__inner">' . $grid . '</div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_two_col_video', 's3sp_render_two_col_video' );

/* ------------------------------------------------------------------ */
/* 5. Two Columns, Text Only                                           */
/* ------------------------------------------------------------------ */

function s3sp_render_two_col_text( $atts, $content = '' ) {
	$a      = s3sp_atts( 's3sp_two_col_text', $atts );
	$layout = s3sp_pick( $a['layout'], array( 'split', 'stacked' ), 'split' );
	$ratio  = s3sp_pick( $a['ratio'], array( '50', '40', '33' ), '50' );
	$flip   = 'yes' === $a['flip'];
	$div    = 'yes' === $a['divider'];

	$head  = '<div class="' . ( 'stacked' === $layout ? 's3sp-twostack__head' : 's3sp-twocol__head' ) . '">';
	$head .= s3sp_eyebrow( $a['eyebrow'] );
	$head .= s3sp_heading( $a['heading'], $a['heading_level'] );
	if ( '' !== trim( (string) $a['subheading'] ) ) {
		$head .= '<p class="s3sp-subheading">' . s3sp_text( $a['subheading'] ) . '</p>';
	}
	$head .= '</div>';

	if ( 'stacked' === $layout ) {
		$defaults = s3sp_defaults( 's3sp_two_col_text' );
		$norm     = function ( $t ) {
			return preg_replace( '/\s+/', ' ', trim( (string) $t ) );
		};
		// Untouched default copy holds two paragraphs for the split layout; show only the first on the left here.
		if ( '' === trim( wp_strip_all_tags( (string) $content ) ) || $norm( $content ) === $norm( $defaults['content'] ) ) {
			$left = substr( $defaults['content'], 0, strpos( $defaults['content'], '</p>' ) + 4 );
		} else {
			$left = $content;
		}
		$right = (string) $a['copy_right'];
		if ( function_exists( 'vc_value_from_safe' ) && '' !== $right ) {
			$right = vc_value_from_safe( $right );
		}
		if ( '' === trim( wp_strip_all_tags( $right ) ) ) {
			$right = $defaults['atts']['copy_right'];
		}
		$cols  = '<div class="s3sp-twostack__cols">';
		$cols .= '<div class="s3sp-twostack__col"><div class="s3sp-richtext">' . s3sp_content( $left, 's3sp_two_col_text' ) . '</div></div>';
		$cols .= '<div class="s3sp-twostack__col"><div class="s3sp-richtext">' . wpautop( wp_kses_post( $right ) ) . '</div></div>';
		$cols .= '</div>';
		$btns  = s3sp_buttons( $a, 's3sp-buttons--center' );

		$html  = s3sp_section_open( $a, 'two-col-text' );
		$html .= '<div class="s3sp__inner"><div class="s3sp-twostack' . ( $div ? ' s3sp-twostack--divider' : '' ) . '">' . $head . $cols . ( '' !== $btns ? '<div class="s3sp-twostack__actions">' . $btns . '</div>' : '' ) . '</div></div>';
		return $html . s3sp_section_close();
	}

	$copy  = '<div class="s3sp-twocol__copy"><div class="s3sp-richtext">' . s3sp_content( $content, 's3sp_two_col_text' ) . '</div>' . s3sp_buttons( $a ) . '</div>';

	$classes = 's3sp-twocol s3sp-twocol--r' . $ratio . ( $flip ? ' s3sp-twocol--flip' : '' ) . ( $div ? ' s3sp-twocol--divider' : '' );

	$html  = s3sp_section_open( $a, 'two-col-text' );
	$html .= '<div class="s3sp__inner"><div class="' . esc_attr( $classes ) . '">' . $head . $copy . '</div></div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_two_col_text', 's3sp_render_two_col_text' );

/* ------------------------------------------------------------------ */
/* Three Columns, Text Only                                            */
/* ------------------------------------------------------------------ */

function s3sp_render_three_col_text( $atts, $content = '' ) {
	$a   = s3sp_atts( 's3sp_three_col_text', $atts );
	$div = 'yes' === $a['divider'];

	$head  = '<div class="s3sp-threecol__head">';
	$head .= s3sp_eyebrow( $a['eyebrow'] );
	$head .= s3sp_heading( $a['heading'], $a['heading_level'] );
	if ( '' !== trim( (string) $a['subheading'] ) ) {
		$head .= '<p class="s3sp-subheading">' . s3sp_text( $a['subheading'] ) . '</p>';
	}
	$head .= '</div>';

	$defaults = s3sp_defaults( 's3sp_three_col_text' );
	$cols     = '<div class="s3sp-threecol__cols">';
	// First column is the element's Copy field; an empty column shows its default copy.
	$cols .= '<div class="s3sp-threecol__col"><div class="s3sp-richtext">' . s3sp_content( $content, 's3sp_three_col_text' ) . '</div></div>';
	foreach ( array( 'copy_2', 'copy_3' ) as $key ) {
		$text = (string) $a[ $key ];
		if ( function_exists( 'vc_value_from_safe' ) && '' !== $text ) {
			$text = vc_value_from_safe( $text );
		}
		if ( '' === trim( wp_strip_all_tags( $text ) ) ) {
			$text = $defaults['atts'][ $key ];
		}
		$cols .= '<div class="s3sp-threecol__col"><div class="s3sp-richtext">' . wpautop( wp_kses_post( $text ) ) . '</div></div>';
	}
	$cols .= '</div>';
	$btns  = s3sp_buttons( $a, 's3sp-buttons--center' );

	$html  = s3sp_section_open( $a, 'three-col-text' );
	$html .= '<div class="s3sp__inner"><div class="s3sp-threecol' . ( $div ? ' s3sp-threecol--divider' : '' ) . '">' . $head . $cols . ( '' !== $btns ? '<div class="s3sp-threecol__actions">' . $btns . '</div>' : '' ) . '</div></div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_three_col_text', 's3sp_render_three_col_text' );

/* ------------------------------------------------------------------ */
/* 7. Full Width, Text Only                                            */
/* ------------------------------------------------------------------ */

function s3sp_render_full_text( $atts, $content = '' ) {
	$a     = s3sp_atts( 's3sp_full_text', $atts );
	$align = s3sp_pick( $a['alignment'], array( 'center', 'left' ), 'center' );

	$html  = s3sp_section_open( $a, 'full-text', array( 'class' => 's3sp-align-' . $align ) );
	$html .= '<div class="s3sp__inner"><div class="s3sp-fulltext__body">' . s3sp_text_block( $a, $content, 's3sp_full_text' ) . '</div></div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_full_text', 's3sp_render_full_text' );

/* ------------------------------------------------------------------ */
/* 8. Subpage CTA                                                      */
/* ------------------------------------------------------------------ */

function s3sp_render_cta( $atts, $content = '' ) {
	$a      = s3sp_atts( 's3sp_cta', $atts );
	$layout = s3sp_pick( $a['layout'], array( 'text_only', 'image_left', 'image_right', 'background' ), 'text_only' );
	$style  = s3sp_pick( $a['image_style'], array( 'edge', 'squared', 'rounded', 'framed' ), 'framed' );
	$pos    = s3sp_pick( $a['text_position'], array( 'left', 'center', 'right' ), 'center' );
	$mob    = s3sp_pick( $a['mobile_order'], array( 'image', 'text' ), 'image' );
	$is_img = ( 'image_left' === $layout || 'image_right' === $layout );
	$edge   = $is_img && 'edge' === $style;

	$text = '<div class="s3sp-cta__text">' . s3sp_text_block( $a, $content, 's3sp_cta' ) . '</div>';

	// Background only: its own full-width image (with overlay) takes over from the Section background, and a minimum height applies.
	$ha   = $a;
	$opts = array( 'nopad' => $edge, 'class' => 's3sp-cta--' . $layout . ' s3sp--mob-' . $mob );
	if ( 'background' === $layout ) {
		if ( '' !== trim( (string) $a['layout_bg_image'] ) ) {
			$ha['bg_type']         = 'image';
			$ha['bg_image']        = $a['layout_bg_image'];
			$ha['overlay_opacity'] = $a['layout_bg_overlay'];
			$ha['overlay_color']   = $a['layout_bg_overlay_color'];
		}
		$h = (int) preg_replace( '/[^0-9]/', '', (string) $a['bg_height'] );
		$h = $h > 0 ? max( 150, min( 1600, $h ) ) : 480;
		$opts['style'] = 'min-height:' . $h . 'px';
	}
	$html = s3sp_section_open( $ha, 'cta', $opts );

	if ( $is_img ) {
		$side = 'image_left' === $layout ? 'left' : 'right';
		$grid  = '<div class="s3sp-split s3sp-split--' . $side . ' s3sp-split--' . $style . '">';
		$grid .= '<div class="s3sp-split__media">' . s3sp_image_html( $a['image'], '', 's3sp-media__img', 'full', '(min-width:690px) 50vw, 100vw' ) . '</div>';
		$grid .= '<div class="s3sp-split__text"><div class="s3sp-split__text-inner">' . $text . '</div></div>';
		$grid .= '</div>';
		$html .= $edge ? $grid : '<div class="s3sp__inner">' . $grid . '</div>';
	} elseif ( 'background' === $layout ) {
		$html .= '<div class="s3sp__inner s3sp-cta__pos s3sp-cta__pos--' . $pos . '">' . $text . '</div>';
	} else {
		$html .= '<div class="s3sp__inner s3sp-cta__pos s3sp-cta__pos--center">' . $text . '</div>';
	}

	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_cta', 's3sp_render_cta' );

/* ------------------------------------------------------------------ */
/* 9. Tabbed Services (parent) + Service Tab (child)                   */
/* ------------------------------------------------------------------ */

function s3sp_render_tabs( $atts, $content = '' ) {
	$a = s3sp_atts( 's3sp_tabs', $atts );

	if ( '' === trim( (string) $content ) ) {
		$d       = s3sp_defaults( 's3sp_tabs' );
		$content = $d['content'];
	}
	$tabs = s3sp_children( $content, 's3sp_tab' );
	$tdef = s3sp_default_atts( 's3sp_tab' );

	$layout  = s3sp_pick( $a['panel_layout'], array( 'split', 'stacked' ), 'split' );
	$default = max( 1, min( count( $tabs ), (int) $a['default_tab'] ) );

	$nav    = '';
	$panels = '';
	foreach ( $tabs as $i => $t ) {
		$ta    = shortcode_atts( $tdef, $t['atts'], 's3sp_tab' );
		$label = '' !== trim( $ta['label'] ) ? $ta['label'] : 'Tab ' . ( $i + 1 );
		$slug  = '' !== trim( $ta['slug'] ) ? s3sp_slug( $ta['slug'] ) : s3sp_slug( $label );
		$slug  = '' !== $slug ? $slug : 'tab-' . ( $i + 1 );
		$on    = ( $i + 1 === $default );

		$nav .= '<button type="button" role="tab" class="s3sp-tabs__tab' . ( $on ? ' is-active' : '' ) . '" id="tabbtn-' . esc_attr( $slug ) . '" aria-controls="tab-' . esc_attr( $slug ) . '" aria-selected="' . ( $on ? 'true' : 'false' ) . '" data-s3sp-tab="' . esc_attr( $slug ) . '">' . esc_html( $label ) . '</button>';

		$title = '' !== trim( $ta['panel_title'] ) ? esc_html( $ta['panel_title'] ) : '';
		$link  = s3sp_link_parts( $ta['title_link'] );
		if ( $title && '' !== $link['url'] ) {
			$title = '<a href="' . esc_url( $link['url'] ) . '"' . ( $link['target'] ? ' target="' . esc_attr( trim( $link['target'] ) ) . '"' : '' ) . '>' . $title . '</a>';
		}
		$title_html = $title ? '<div class="s3sp-tabs__title"><h3 class="s3sp-heading s3sp-heading--h3">' . $title . '</h3></div>' : '';
		$body       = '<div class="s3sp-richtext">' . s3sp_content( $t['content'], 's3sp_tab' ) . '</div>';
		$img        = s3sp_image_html( $ta['image'], '', 's3sp-media__img', 'large', '(min-width:1000px) 40vw, 100vw' );
		if ( $img ) {
			$body .= '<div class="s3sp-tabs__media">' . $img . '</div>';
		}
		$body .= s3sp_button( $ta['btn_link'], $ta['btn_label'], 'outline', $ta['btn_new_tab'] );

		$panels .= '<div class="s3sp-tabs__panel' . ( $on ? ' is-active' : '' ) . '" id="tab-' . esc_attr( $slug ) . '" role="tabpanel" aria-labelledby="tabbtn-' . esc_attr( $slug ) . '">';
		$panels .= '<h3 class="s3sp-tabs__acchead"><button type="button" class="s3sp-tabs__acc" aria-expanded="' . ( $on ? 'true' : 'false' ) . '" data-s3sp-tab="' . esc_attr( $slug ) . '">' . esc_html( $label ) . '<span class="s3sp-acc-icon" aria-hidden="true"></span></button></h3>';
		$panels .= '<div class="s3sp-tabs__body"><div class="s3sp-tabs__split s3sp-tabs__split--' . $layout . '">' . $title_html . '<div class="s3sp-tabs__copy">' . $body . '</div></div></div>';
		$panels .= '</div>';
	}

	$html  = s3sp_section_open( $a, 'tabs' );
	$html .= '<div class="s3sp__inner">';
	$html .= '<div class="s3sp-header s3sp-header--center">' . s3sp_heading( $a['heading'], $a['heading_level'] );
	if ( '' !== trim( (string) $a['intro'] ) ) {
		$html .= '<div class="s3sp-richtext">' . wpautop( wp_kses_post( $a['intro'] ) ) . '</div>';
	}
	$html .= '</div>';
	$html .= '<div class="s3sp-tabs s3sp-tabs--m-accordion" data-s3sp-tabs>';
	$html .= '<div class="s3sp-tabs__nav" role="tablist">' . $nav . '</div>';
	$html .= '<div class="s3sp-tabs__panels">' . $panels . '</div>';
	$html .= '</div></div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_tabs', 's3sp_render_tabs' );
add_shortcode( 's3sp_tab', '__return_empty_string' );

/* ------------------------------------------------------------------ */
/* 10. FAQ Accordion                                                   */
/* ------------------------------------------------------------------ */

function s3sp_render_faq( $atts, $content = '' ) {
	$a      = s3sp_atts( 's3sp_faq', $atts );
	$layout = s3sp_pick( $a['layout'], array( 'split', 'stacked' ), 'split' );
	$icon   = s3sp_pick( $a['icon'], array( 'plus', 'chevron' ), 'plus' );
	$rows   = s3sp_group( $a['items'] );
	static $uid = 0;
	$uid++;

	$head = '<div class="s3sp-faq__head">' . s3sp_heading( $a['heading'], $a['heading_level'] );
	if ( '' !== trim( (string) $a['intro'] ) ) {
		$head .= '<div class="s3sp-richtext">' . wpautop( wp_kses_post( $a['intro'] ) ) . '</div>';
	}
	$head .= '</div>';

	$list = '<div class="s3sp-faq__list s3sp-faq--' . $icon . '" data-s3sp-faq data-one="' . ( 'yes' === $a['one_at_a_time'] ? '1' : '0' ) . '">';
	$i    = 0;
	foreach ( $rows as $row ) {
		$q = s3sp_row( $row, 'question', '' );
		if ( '' === $q ) {
			continue;
		}
		$ans  = s3sp_row( $row, 'answer', '' );
		$open = ( 0 === $i && 'yes' === $a['first_open'] );
		$id   = 's3sp-faq-' . $uid . '-' . $i;
		$list .= '<div class="s3sp-faq__item' . ( $open ? ' is-open' : '' ) . '">';
		$list .= '<h3 class="s3sp-faq__q"><button type="button" aria-expanded="' . ( $open ? 'true' : 'false' ) . '" aria-controls="' . esc_attr( $id ) . '">' . esc_html( $q ) . '<span class="s3sp-acc-icon" aria-hidden="true"></span></button></h3>';
		$list .= '<div class="s3sp-faq__a" id="' . esc_attr( $id ) . '"' . ( $open ? '' : ' hidden' ) . '><div class="s3sp-richtext">' . wpautop( wp_kses_post( $ans ) ) . '</div></div>';
		$list .= '</div>';
		if ( 'yes' === $a['schema'] ) {
			s3sp_faq_schema_add( $q, $ans );
		}
		$i++;
	}
	$list .= '</div>';

	$html  = s3sp_section_open( $a, 'faq', array( 'class' => 's3sp-faq--layout-' . $layout ) );
	$html .= '<div class="s3sp__inner"><div class="s3sp-faq">' . $head . $list . '</div></div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_faq', 's3sp_render_faq' );

/* ------------------------------------------------------------------ */
/* 11. Services Menu / Pricing                                         */
/* ------------------------------------------------------------------ */

function s3sp_price_html( $price, $suffix, $show_currency ) {
	$price = trim( (string) $price );
	if ( '' === $price ) {
		return '';
	}
	$s   = s3sp_get_settings();
	$sym = ( 'yes' === $show_currency && preg_match( '/^[0-9]/', $price ) ) ? $s['currency'] : '';
	$out = esc_html( $sym . $price );
	if ( '' !== trim( (string) $suffix ) ) {
		$out .= '<span class="s3sp-prow__suffix">' . esc_html( $suffix ) . '</span>';
	}
	return $out;
}

function s3sp_render_pricing( $atts, $content = '' ) {
	$a = s3sp_atts( 's3sp_pricing', $atts );

	if ( '' === trim( (string) $content ) ) {
		$d       = s3sp_defaults( 's3sp_pricing' );
		$content = $d['content'];
	}
	$tabs   = s3sp_children( $content, 's3sp_pricing_tab' );
	$tdef   = s3sp_default_atts( 's3sp_pricing_tab' );
	$gdef   = s3sp_default_atts( 's3sp_pricing_group' );
	$tabbed = ( 'yes' === $a['show_tabs'] && count( $tabs ) > 1 );
	$rowst  = s3sp_pick( $a['row_style'], array( 'divider', 'leader' ), 'divider' );

	$nav    = '';
	$panels = '';
	foreach ( $tabs as $i => $t ) {
		$ta    = shortcode_atts( $tdef, $t['atts'], 's3sp_pricing_tab' );
		$label = '' !== trim( $ta['label'] ) ? $ta['label'] : 'Tab ' . ( $i + 1 );
		$slug  = '' !== trim( $ta['slug'] ) ? s3sp_slug( $ta['slug'] ) : s3sp_slug( $label );
		$slug  = '' !== $slug ? $slug : 'tab-' . ( $i + 1 );
		$on    = ( 0 === $i );

		$nav .= '<button type="button" role="tab" class="s3sp-tabs__tab' . ( $on ? ' is-active' : '' ) . '" id="tabbtn-' . esc_attr( $slug ) . '" aria-controls="tab-' . esc_attr( $slug ) . '" aria-selected="' . ( $on ? 'true' : 'false' ) . '" data-s3sp-tab="' . esc_attr( $slug ) . '">' . esc_html( $label ) . '</button>';

		$body = '';
		if ( '' !== trim( (string) $ta['heading'] ) ) {
			$body .= '<h3 class="s3sp-heading s3sp-heading--h3 s3sp-pricing__tabhead">' . s3sp_text( $ta['heading'] ) . '</h3>';
		}
		if ( '' !== trim( (string) $ta['intro'] ) ) {
			$body .= '<div class="s3sp-richtext s3sp-pricing__tabintro">' . wpautop( wp_kses_post( $ta['intro'] ) ) . '</div>';
		}
		foreach ( s3sp_children( $t['content'], 's3sp_pricing_group' ) as $g ) {
			$ga   = shortcode_atts( $gdef, $g['atts'], 's3sp_pricing_group' );
			$body .= '<div class="s3sp-pgroup">';
			if ( '' !== trim( (string) $ga['title'] ) ) {
				$body .= '<h4 class="s3sp-heading s3sp-heading--h4 s3sp-pgroup__title">' . s3sp_text( $ga['title'] ) . '</h4>';
			}
			$body .= '<ul class="s3sp-prows s3sp-prows--' . $rowst . '">';
			foreach ( s3sp_group( $ga['rows'] ) as $row ) {
				$name = s3sp_row( $row, 'name', '' );
				if ( '' === $name ) {
					continue;
				}
				$price = s3sp_price_html( s3sp_row( $row, 'price', '' ), s3sp_row( $row, 'suffix', '' ), $a['show_currency'] );
				$body .= '<li class="s3sp-prow"><div class="s3sp-prow__main"><span class="s3sp-prow__name">' . esc_html( $name ) . '</span><span class="s3sp-prow__leader" aria-hidden="true"></span>';
				if ( '' !== $price ) {
					$body .= '<span class="s3sp-prow__price">' . $price . '</span>';
				}
				$body .= '</div>';
				if ( '' !== s3sp_row( $row, 'note', '' ) ) {
					$body .= '<span class="s3sp-prow__note">' . esc_html( s3sp_row( $row, 'note', '' ) ) . '</span>';
				}
				if ( '' !== s3sp_row( $row, 'desc', '' ) ) {
					$body .= '<p class="s3sp-prow__desc">' . esc_html( s3sp_row( $row, 'desc', '' ) ) . '</p>';
				}
				$body .= '</li>';
			}
			$body .= '</ul>';
			if ( '' !== trim( (string) $ga['footnote'] ) ) {
				$body .= '<p class="s3sp-pgroup__foot">' . s3sp_text( $ga['footnote'] ) . '</p>';
			}
			$body .= '</div>';
		}

		$panels .= '<div class="s3sp-tabs__panel' . ( $on ? ' is-active' : '' ) . '" id="tab-' . esc_attr( $slug ) . '" role="tabpanel" aria-labelledby="tabbtn-' . esc_attr( $slug ) . '"><div class="s3sp-tabs__body">' . $body . '</div></div>';
	}

	$html  = s3sp_section_open( $a, 'pricing' );
	$html .= '<div class="s3sp__inner">';
	$html .= '<div class="s3sp-header s3sp-header--center">' . s3sp_heading( $a['heading'], $a['heading_level'] );
	if ( '' !== trim( (string) $a['intro'] ) ) {
		$html .= '<div class="s3sp-richtext">' . wpautop( wp_kses_post( $a['intro'] ) ) . '</div>';
	}
	$html .= '</div>';
	$html .= '<div class="s3sp-tabs s3sp-tabs--m-scroll' . ( $tabbed ? '' : ' s3sp-tabs--flat' ) . '"' . ( $tabbed ? ' data-s3sp-tabs' : '' ) . '>';
	if ( $tabbed ) {
		$html .= '<div class="s3sp-tabs__nav" role="tablist">' . $nav . '</div>';
	}
	$html .= '<div class="s3sp-tabs__panels">' . $panels . '</div></div>';
	$html .= s3sp_buttons( $a, 's3sp-buttons--center' );
	$html .= '</div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_pricing', 's3sp_render_pricing' );
add_shortcode( 's3sp_pricing_tab', '__return_empty_string' );
add_shortcode( 's3sp_pricing_group', '__return_empty_string' );

/* ------------------------------------------------------------------ */
/* 12. Boxed Content                                                   */
/* ------------------------------------------------------------------ */

function s3sp_render_boxes( $atts, $content = '' ) {
	$a     = s3sp_atts( 's3sp_boxes', $atts );
	$cols  = s3sp_pick( $a['columns'], array( '2', '3', 'full' ), '3' );
	$style = s3sp_pick( $a['box_style'], array( 'filled', 'outlined', 'shadow' ), 'filled' );
	$align = s3sp_pick( $a['alignment'], array( 'center', 'left' ), 'center' );
	$rows  = array_slice( s3sp_group( $a['boxes'] ), 0, 8 );

	$corners = s3sp_pick( $a['corners'], array( 'squared', 'rounded' ), 'squared' );

	// Corner radius (px) only matters for Rounded. Accepts "20" or "20px"; blank
	// or unreadable falls back to 16, and anything over 60 is capped at 60.
	$radius = trim( preg_replace( '/[^0-9.]/', '', (string) $a['corner_radius'] ) );
	$radius = ( '' === $radius || ! is_numeric( $radius ) ) ? 16 : (int) max( 0, min( 60, round( (float) $radius ) ) );

	// Header: every part is optional, and nothing (not even the wrapper) is
	// printed for a part that was left blank. The intro never falls back to the
	// placeholder copy.
	$inner = s3sp_eyebrow( $a['eyebrow'] );
	$inner .= s3sp_heading( $a['heading'], $a['heading_level'] );
	if ( '' !== trim( (string) $a['subheader'] ) ) {
		$inner .= '<p class="s3sp-subheading">' . s3sp_text( $a['subheader'] ) . '</p>';
	}
	$intro = s3sp_content( $content, 's3sp_boxes', true );
	if ( '' !== trim( wp_strip_all_tags( $intro ) ) ) {
		$inner .= '<div class="s3sp-richtext">' . $intro . '</div>';
	}
	$head = '' === $inner ? '' : '<div class="s3sp-header s3sp-header--center">' . $inner . '</div>';

	$grid_style = 'rounded' === $corners ? ' style="--s3sp-box-radius:' . $radius . 'px;"' : '';
	$grid       = '<div class="s3sp-boxes s3sp-boxes--c' . $cols . ' s3sp-boxes--' . $style . ' s3sp-boxes--' . $align . ' s3sp-boxes--' . $corners . '"' . $grid_style . '>';
	foreach ( $rows as $row ) {
		$bg    = s3sp_color_for( 'custom', '', s3sp_row( $row, 'bg_color', '' ) );
		$tx    = s3sp_color_for( 'custom', '', s3sp_row( $row, 'text_color', '' ) );
		$vars  = '';
		$cls   = '';
		if ( '' !== $bg ) {
			$vars .= 'background:' . $bg . ';';
			$cls   = ' s3sp-box--custom ' . ( s3sp_is_dark( $bg ) ? 's3sp--text-light' : 's3sp--text-dark' );
		}
		if ( '' !== $tx ) {
			$vars .= 'color:' . $tx . ';';
		}
		$grid .= '<div class="s3sp-box' . $cls . '"' . ( $vars ? ' style="' . esc_attr( $vars ) . '"' : '' ) . '>';
		$grid .= s3sp_icon_html( $row );
		$title = s3sp_row( $row, 'title', '' );
		if ( '' !== $title ) {
			// H3 by default, H2 on request. "h3s" is a real H3 that takes its look from Salient's H4 settings:
			// Salient's own nectar-inherit-h4 class carries the H4 font, size, line height and weight,
			// including the tablet and mobile sizes.
			$tt    = s3sp_pick( s3sp_row( $row, 'title_tag', 'h3' ), array( 'h3', 'h3s', 'h2' ), 'h3' );
			$small = 'h3s' === $tt;
			$tag   = $small ? 'h3' : $tt;
			$grid .= '<' . $tag . ' class="s3sp-heading s3sp-heading--h3 s3sp-box__title' . ( $small ? ' s3sp-box__title--small nectar-inherit-h4' : '' ) . '">' . s3sp_text( $title ) . '</' . $tag . '>';
		}
		$text = s3sp_row( $row, 'text', '' );
		if ( '' !== $text ) {
			$grid .= '<div class="s3sp-richtext">' . wpautop( wp_kses_post( $text ) ) . '</div>';
		}
		$grid .= s3sp_button_html( s3sp_row( $row, 'link', '' ), 'outline', 'Learn More' );
		$grid .= '</div>';
	}
	$grid .= '</div>';

	$html  = s3sp_section_open( $a, 'boxes' );
	$html .= '<div class="s3sp__inner">' . $head . $grid . '</div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_boxes', 's3sp_render_boxes' );

/* ------------------------------------------------------------------ */
/* 13. Featured Quote / Testimonial                                    */
/* ------------------------------------------------------------------ */

function s3sp_stars_html( $rating ) {
	$n = max( 0, min( 5, (int) $rating ) );
	if ( 0 === $n ) {
		return '';
	}
	return '<div class="s3sp-stars" role="img" aria-label="' . esc_attr( $n . ' out of 5 stars' ) . '">' . str_repeat( '<span aria-hidden="true">&#9733;</span>', $n ) . str_repeat( '<span class="s3sp-stars__off" aria-hidden="true">&#9733;</span>', 5 - $n ) . '</div>';
}

function s3sp_render_quote( $atts, $content = '' ) {
	$a      = s3sp_atts( 's3sp_quote', $atts );
	$mode   = s3sp_pick( $a['mode'], array( 'single', 'slider' ), 'single' );
	$style  = s3sp_pick( $a['style'], array( 'boxed', 'plain' ), 'boxed' );
	$quotes = s3sp_group( $a['quotes'] );
	if ( 'single' === $mode ) {
		$quotes = array_slice( $quotes, 0, 1 );
	}

	$cards = '';
	foreach ( $quotes as $q ) {
		$text = s3sp_row( $q, 'quote', '' );
		if ( '' === $text ) {
			continue;
		}
		$card  = '<figure class="s3sp-quote-card s3sp-quote-card--' . $style . '">';
		if ( 'yes' === $a['show_photo'] ) {
			$photo = s3sp_image_html( s3sp_row( $q, 'photo', '' ), '', 's3sp-quote-card__photo', 'thumbnail' );
			if ( $photo ) {
				$card .= '<div class="s3sp-quote-card__photo-wrap">' . $photo . '</div>';
			}
		}
		if ( 'yes' === $a['show_stars'] ) {
			$card .= s3sp_stars_html( s3sp_row( $q, 'rating', '' ) );
		}
		$card .= '<blockquote><p>' . s3sp_text( $text ) . '</p></blockquote>';
		$name  = s3sp_row( $q, 'name', '' );
		$role  = s3sp_row( $q, 'role', '' );
		if ( '' !== $name || '' !== $role ) {
			$card .= '<figcaption>' . ( '' !== $name ? '<strong>' . esc_html( $name ) . '</strong>' : '' ) . ( '' !== $role ? '<span>' . esc_html( $role ) . '</span>' : '' ) . '</figcaption>';
		}
		$card .= '</figure>';
		$cards .= 'slider' === $mode ? '<div class="s3sp-slider__slide">' . $card . '</div>' : $card;
	}

	$head  = '<div class="s3sp-header s3sp-header--center">' . s3sp_eyebrow( $a['eyebrow'] ) . s3sp_heading( $a['heading'], $a['heading_level'] ) . '</div>';

	if ( 'slider' === $mode ) {
		$body = '<div class="s3sp-slider s3sp-slider--quote" data-s3sp-slider data-autoplay="' . ( 'yes' === $a['autoplay'] ? '1' : '0' ) . '" data-speed="7000" data-loop="1" data-dots="' . ( 'yes' === $a['dots'] ? '1' : '0' ) . '" data-arrows="' . ( 'yes' === $a['arrows'] ? '1' : '0' ) . '"><div class="s3sp-slider__viewport"><div class="s3sp-slider__track">' . $cards . '</div></div></div>';
	} else {
		$body = $cards;
	}

	$html  = s3sp_section_open( $a, 'quote' );
	$html .= '<div class="s3sp__inner">' . $head . $body . '</div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_quote', 's3sp_render_quote' );

/* ------------------------------------------------------------------ */
/* 14. Treatment Overview                                              */
/* ------------------------------------------------------------------ */

function s3sp_render_overview( $atts, $content = '' ) {
	$a    = s3sp_atts( 's3sp_overview', $atts );
	$cols = s3sp_pick( $a['columns'], array( '2', '3' ), '3' );
	$ipos = s3sp_pick( $a['icon_position'], array( 'left', 'top' ), 'left' );
	$rows = array_slice( s3sp_group( $a['items'] ), 0, 6 );

	$has_intro = '' !== trim( (string) $a['intro'] );
	$divider   = 'yes' === $a['divider'];

	// Without an intro the heading sits closer to the items (20% less space); see .s3sp-header--tight.
	$head = '<div class="s3sp-header s3sp-header--center' . ( $has_intro ? '' : ' s3sp-header--tight' . ( 'top' === $ipos ? ' s3sp-header--tight-top' : '' ) ) . '">' . s3sp_heading( $a['heading'], $a['heading_level'] );
	if ( $has_intro ) {
		$head .= '<div class="s3sp-richtext">' . wpautop( wp_kses_post( $a['intro'] ) ) . '</div>';
	}
	$head .= '</div>';

	$grid = '<div class="s3sp-overview s3sp-overview--c' . $cols . ' s3sp-overview--icon-' . $ipos . ( $divider ? ' s3sp-overview--divider' : '' ) . '">';
	foreach ( $rows as $row ) {
		$label = s3sp_row( $row, 'label', '' );
		$value = s3sp_row( $row, 'value', '' );
		if ( '' === $label && '' === $value ) {
			continue;
		}
		$grid .= '<div class="s3sp-ov-item">' . s3sp_icon_html( $row ) . '<div class="s3sp-ov-item__text">';
		$grid .= '' !== $label ? '<h3 class="s3sp-heading s3sp-heading--h4 s3sp-ov-item__label">' . s3sp_text( $label ) . '</h3>' : '';
		$grid .= '' !== $value ? '<p class="s3sp-ov-item__value">' . s3sp_text( $value ) . '</p>' : '';
		$grid .= '</div></div>';
	}
	$grid .= '</div>';

	$html  = s3sp_section_open( $a, 'overview' );
	$html .= '<div class="s3sp__inner">' . $head . $grid . '</div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_overview', 's3sp_render_overview' );

/* ------------------------------------------------------------------ */
/* 6. Before & After Slider                                            */
/* ------------------------------------------------------------------ */

function s3sp_case_media( $row, $with_labels = true ) {
	$before = s3sp_image_html( s3sp_row( $row, 'image', '' ), '', 's3sp-ba__img', 'large', '(min-width:1000px) 40vw, 90vw' );
	$after  = s3sp_image_html( s3sp_row( $row, 'image_after', '' ), '', 's3sp-ba__img', 'large', '(min-width:1000px) 20vw, 45vw' );
	if ( $before && $after ) {
		$b = $with_labels ? '<figcaption>Before</figcaption>' : '';
		$f = $with_labels ? '<figcaption>After</figcaption>' : '';
		return '<div class="s3sp-ba__pair"><figure>' . $before . $b . '</figure><figure>' . $after . $f . '</figure></div>';
	}
	return '<div class="s3sp-ba__single">' . ( $before ? $before : $after ) . '</div>';
}

function s3sp_render_ba_slider( $atts, $content = '' ) {
	$a      = s3sp_atts( 's3sp_ba_slider', $atts );
	$layout = s3sp_pick( $a['layout'], array( 'single', 'two', 'featured' ), 'single' );
	$rows   = s3sp_group( $a['cases'] );

	$slides = '';
	foreach ( $rows as $row ) {
		$media = s3sp_case_media( $row );
		$label = s3sp_row( $row, 'label', '' );
		$prov  = s3sp_row( $row, 'provider', '' );
		$desc  = s3sp_row( $row, 'desc', '' );
		$link  = s3sp_link_parts( s3sp_row( $row, 'link', '' ) );

		if ( 'single' === $layout ) {
			$text = '';
			if ( '' !== $label ) {
				$text .= '<h3 class="s3sp-heading s3sp-heading--h3 s3sp-ba__label">' . s3sp_text( $label ) . '</h3>';
			}
			if ( '' !== $prov ) {
				$text .= '<p class="s3sp-ba__provider">' . s3sp_text( $prov ) . '</p>';
			}
			if ( '' !== $desc ) {
				$text .= '<p class="s3sp-ba__desc">' . s3sp_text( $desc ) . '</p>';
			}
			if ( '' !== $link['url'] ) {
				$text .= '<a class="s3sp-readmore" href="' . esc_url( $link['url'] ) . '"' . ( $link['target'] ? ' target="' . esc_attr( trim( $link['target'] ) ) . '"' : '' ) . '>' . esc_html( $link['title'] ? $link['title'] : 'Read More' ) . '</a>';
			}
			$inner = '<div class="s3sp-ba__case"><div class="s3sp-ba__media">' . $media . '</div><div class="s3sp-ba__info">' . $text . '</div></div>';
		} else {
			$cap = '';
			if ( '' !== $label ) {
				$cap .= '<span class="s3sp-ba__label-sm">' . s3sp_text( $label ) . '</span>';
			}
			if ( '' !== $desc ) {
				$cap .= '<span class="s3sp-ba__cap">' . s3sp_text( $desc ) . '</span>';
			}
			$inner = '<figure class="s3sp-ba__case s3sp-ba__case--stack">' . $media . ( '' !== $cap ? '<figcaption class="s3sp-ba__caption">' . $cap . '</figcaption>' : '' ) . '</figure>';
		}
		$slides .= '<div class="s3sp-slider__slide">' . $inner . '</div>';
	}

	$head  = '<div class="s3sp-header s3sp-header--center">' . s3sp_heading( $a['heading'], $a['heading_level'] );
	if ( '' !== trim( (string) $a['disclaimer'] ) ) {
		$head .= '<p class="s3sp-disclaimer">' . s3sp_text( $a['disclaimer'] ) . '</p>';
	}
	$head .= '</div>';

	$slider = '<div class="s3sp-slider s3sp-ba s3sp-ba--' . $layout . '" data-s3sp-slider data-layout="' . esc_attr( $layout ) . '" data-autoplay="' . ( 'yes' === $a['autoplay'] ? '1' : '0' ) . '" data-speed="6000" data-loop="' . ( 'yes' === $a['loop'] ? '1' : '0' ) . '" data-dots="0" data-arrows="' . ( 'yes' === $a['arrows'] ? '1' : '0' ) . '"><div class="s3sp-slider__viewport"><div class="s3sp-slider__track">' . $slides . '</div></div></div>';

	$html  = s3sp_section_open( $a, 'ba' );
	$html .= '<div class="s3sp__inner">' . $head . $slider . s3sp_buttons( $a, 's3sp-buttons--center' ) . '</div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_ba_slider', 's3sp_render_ba_slider' );

/* ------------------------------------------------------------------ */
/* 19. Video Slider (lightbox videos)                                  */
/* ------------------------------------------------------------------ */

function s3sp_render_video_slider( $atts, $content = '' ) {
	$a      = s3sp_atts( 's3sp_video_slider', $atts );
	$layout = s3sp_pick( $a['layout'], array( 'one', 'two', 'three', 'detail' ), 'one' );
	$rows   = s3sp_group( $a['videos'] );
	$sizes  = array(
		'one'    => '(min-width:1000px) 800px, 92vw',
		'two'    => '(min-width:690px) 45vw, 92vw',
		'three'  => '(min-width:1000px) 30vw, (min-width:690px) 45vw, 92vw',
		'detail' => '(min-width:1000px) 55vw, 92vw',
	);

	$slides = '';
	foreach ( $rows as $row ) {
		$title = s3sp_row( $row, 'title', '' );
		$desc  = s3sp_row( $row, 'desc', '' );
		$link  = s3sp_link_parts( s3sp_row( $row, 'link', '' ) );
		$media = '<div class="s3sp-ba__media s3sp-vs__media">' . s3sp_video_trigger( s3sp_row( $row, 'video_url', '' ), s3sp_row( $row, 'image', '' ), $title, 's3sp-vid--ratio', 'large', $sizes[ $layout ] ) . '</div>';

		if ( 'detail' === $layout ) {
			$text = '';
			if ( '' !== $title ) {
				$text .= '<h3 class="s3sp-heading s3sp-heading--h3 s3sp-ba__label">' . s3sp_text( $title ) . '</h3>';
			}
			if ( '' !== $desc ) {
				$text .= '<p class="s3sp-ba__desc">' . s3sp_text( $desc ) . '</p>';
			}
			if ( '' !== $link['url'] ) {
				$text .= '<a class="s3sp-readmore" href="' . esc_url( $link['url'] ) . '"' . ( $link['target'] ? ' target="' . esc_attr( trim( $link['target'] ) ) . '"' : '' ) . '>' . esc_html( $link['title'] ? $link['title'] : 'Read More' ) . '</a>';
			}
			$inner = '<div class="s3sp-ba__case s3sp-vs__case">' . $media . '<div class="s3sp-ba__info">' . $text . '</div></div>';
		} else {
			$cap = '';
			if ( '' !== $title ) {
				$cap .= '<span class="s3sp-ba__label-sm">' . s3sp_text( $title ) . '</span>';
			}
			if ( '' !== $desc ) {
				$cap .= '<span class="s3sp-ba__cap">' . s3sp_text( $desc ) . '</span>';
			}
			$inner = '<figure class="s3sp-ba__case s3sp-ba__case--stack s3sp-vs__case">' . $media . ( '' !== $cap ? '<figcaption class="s3sp-ba__caption">' . $cap . '</figcaption>' : '' ) . '</figure>';
		}
		$slides .= '<div class="s3sp-slider__slide">' . $inner . '</div>';
	}

	$head  = s3sp_heading( $a['heading'], $a['heading_level'] );
	$intro = s3sp_content( $content, 's3sp_video_slider', true );
	if ( '' !== trim( wp_strip_all_tags( $intro ) ) ) {
		$head .= '<div class="s3sp-richtext">' . $intro . '</div>';
	}
	$head = '' === $head ? '' : '<div class="s3sp-header s3sp-header--center">' . $head . '</div>';

	$slider = '<div class="s3sp-slider s3sp-vs s3sp-vs--' . $layout . '" data-s3sp-slider data-layout="' . esc_attr( $layout ) . '" data-autoplay="' . ( 'yes' === $a['autoplay'] ? '1' : '0' ) . '" data-speed="6000" data-loop="' . ( 'yes' === $a['loop'] ? '1' : '0' ) . '" data-dots="0" data-arrows="' . ( 'yes' === $a['arrows'] ? '1' : '0' ) . '"><div class="s3sp-slider__viewport"><div class="s3sp-slider__track">' . $slides . '</div></div></div>';

	$html  = s3sp_section_open( $a, 'video-slider' );
	$html .= '<div class="s3sp__inner">' . $head . $slider . s3sp_buttons( $a, 's3sp-buttons--center' ) . '</div>';
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_video_slider', 's3sp_render_video_slider' );

/* ------------------------------------------------------------------ */
/* Image Slider                                                        */
/* ------------------------------------------------------------------ */

function s3sp_render_image_slider( $atts, $content = '' ) {
	$a      = s3sp_atts( 's3sp_image_slider', $atts );
	$ratio  = s3sp_pick( $a['ratio'], array( 'square', 'portrait', 'landscape' ), 'square' );
	$corner = s3sp_pick( $a['corners'], array( 'squared', 'rounded' ), 'squared' );
	$arrow  = s3sp_pick( $a['arrow_color'], array( 'primary', 'secondary', 'outline' ), 'primary' );
	$offset = 'yes' === $a['offset'];
	$sizes  = '(min-width:1400px) 26vw, (min-width:690px) 31vw, 92vw';

	$ids = array();
	foreach ( preg_split( '/[\s,]+/', trim( (string) $a['images'] ) ) as $id ) {
		if ( '' !== $id && ctype_digit( $id ) && (int) $id > 0 ) {
			$ids[] = (int) $id;
		}
	}

	$zoom   = 'yes' === $a['lightbox'];
	$total  = 0;
	$ids    = array_slice( $ids, 0, 40 );
	foreach ( $ids as $id ) {
		if ( '' !== s3sp_image_url( $id ) ) {
			$total++;
		}
	}
	static $group_no = 0;
	$group_no++;

	$slides = '';
	$n      = 0;
	foreach ( $ids as $id ) {
		$img = s3sp_image_html( $id, '', 's3sp-is__img', 'large', $sizes );
		if ( '' === $img ) {
			continue;
		}
		if ( $zoom ) {
			$big = wp_get_attachment_image_url( $id, '2048x2048' );
			$big = $big ? $big : s3sp_image_url( $id );
			$alt = function_exists( 'get_post_meta' ) ? trim( wp_strip_all_tags( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) : '';
			if ( '' !== $big ) {
				$img = '<a class="s3sp-is__zoom" href="' . esc_url( $big ) . '" data-s3sp-lightbox data-type="image" data-embed="' . esc_url( $big ) . '" data-title="' . esc_attr( $alt ) . '" data-group="s3sp-is-' . (int) $group_no . '" data-index="' . (int) $n . '" aria-haspopup="dialog" aria-label="' . esc_attr( 'View larger image ' . ( $n + 1 ) . ' of ' . $total . ( '' !== $alt ? ': ' . $alt : '' ) ) . '">' . $img . '</a>';
			}
		}
		$slides .= '<div class="s3sp-slider__slide s3sp-is__slide' . ( 1 === $n % 2 ? ' s3sp-is__alt' : '' ) . '"><div class="s3sp-is__frame">' . $img . '</div></div>';
		$n++;
	}
	if ( '' === $slides ) {
		// No images yet: quiet grey frames so the module still lays out while it is being built.
		for ( $n = 0; $n < 6; $n++ ) {
			$slides .= '<div class="s3sp-slider__slide s3sp-is__slide' . ( 1 === $n % 2 ? ' s3sp-is__alt' : '' ) . '"><div class="s3sp-is__frame"><span class="s3sp-is__ph" aria-hidden="true"></span></div></div>';
		}
	}

	$head  = s3sp_heading( $a['heading'], $a['heading_level'] );
	$intro = s3sp_content( $content, 's3sp_image_slider', true );
	if ( '' !== trim( wp_strip_all_tags( $intro ) ) ) {
		$head .= '<div class="s3sp-richtext">' . $intro . '</div>';
	}
	$head = '' === $head ? '' : '<div class="s3sp__inner"><div class="s3sp-header s3sp-header--center">' . $head . '</div></div>';

	$classes = 's3sp-slider s3sp-is s3sp-is--' . $ratio . ' s3sp-is--' . $corner . ' s3sp-is--arrow-' . $arrow . ( $offset ? ' s3sp-is--offset' : '' ) . ( $zoom ? ' s3sp-is--zoom' : '' );
	$slider  = '<div class="s3sp-is__wrap"><div class="' . $classes . '"' . ( $zoom ? ' data-clone-click="1"' : '' ) . ' data-s3sp-slider data-layout="image" data-autoplay="' . ( 'yes' === $a['autoplay'] ? '1' : '0' ) . '" data-speed="5000" data-loop="' . ( 'yes' === $a['loop'] ? '1' : '0' ) . '" data-dots="0" data-arrows="' . ( 'yes' === $a['arrows'] ? '1' : '0' ) . '"><div class="s3sp-slider__viewport"><div class="s3sp-slider__track">' . $slides . '</div></div></div></div>';

	$html  = s3sp_section_open( $a, 'image-slider' );
	$html .= $head . $slider;
	return $html . s3sp_section_close();
}
add_shortcode( 's3sp_image_slider', 's3sp_render_image_slider' );
