<?php
/**
 * Shared helpers used by every module's render callback.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ */
/* Settings / colors                                                   */
/* ------------------------------------------------------------------ */

function s3sp_settings_defaults() {
	return array(
		'brand1'        => '#1f3a4d',
		'brand2'        => '#b08d57',
		'brand3'        => '#6b7f6a',
		'light'         => '#ffffff',
		'dark'          => '#1a1a1a',
		'cream'         => '#f6f1ea',
		'text_light'    => '#ffffff',
		'text_dark'     => '#222222',
		'crumb_size'    => '',
		'crumb_text'    => '#1f3a4d',
		'crumb_hover'   => '#b08d57',
		'crumb_above'   => 'no',
		'crumb_sep'     => '',
		'btn_shape'     => 'rounded',
		'btn_filled_bg' => '#b08d57',
		'btn_filled_text' => '#ffffff',
		'btn_filled_hover_bg' => '',
		'btn_filled_hover_text' => '',
		'btn_secondary_hover_bg' => '',
		'btn_secondary_hover_text' => '',
		'btn_outline_bg' => '',
		'btn_outline_text' => '',
		'btn_outline_hover_bg' => '',
		'btn_outline_hover_text' => '',
		'btn_secondary_bg' => '#1f3a4d',
		'btn_secondary_text' => '#ffffff',
		'btn_transform' => 'uppercase',
		'w_narrow'      => '760',
		'w_default'     => '1100',
		'w_wide'        => '1300',
		'pad_s'         => '40',
		'pad_m'         => '80',
		'pad_l'         => '120',
		'pad_xl'        => '160',
		'currency'      => '$',
		'faq_schema'    => 'yes',
	);
}

/**
 * Salient's saved theme options (Salient > Accent Colors etc.). Empty array when Salient is not active.
 */
function s3sp_salient_options() {
	if ( function_exists( 'get_nectar_theme_options' ) ) {
		$o = get_nectar_theme_options();
	} else {
		$o = get_option( 'salient_redux', array() );
	}
	return is_array( $o ) ? $o : array();
}

/**
 * Which Salient color feeds which preset when the plugin field is left blank.
 * key => array( Salient option key, label shown on the settings page ).
 */
function s3sp_color_sources() {
	return array(
		'brand1' => array( 'accent-color', 'Salient Accent Color' ),
		'brand2' => array( 'extra-color-1', 'Salient Extra Color #1' ),
		'brand3' => array( 'extra-color-2', 'Salient Extra Color #2' ),
		'dark'   => array( 'extra-color-3', 'Salient Extra Color #3' ),
		// Breadcrumbs: text = Accent Color, hover = Extra Color #1 (both overridable on the settings page).
		'crumb_text'  => array( 'accent-color', 'Salient Accent Color' ),
		'crumb_hover' => array( 'extra-color-1', 'Salient Extra Color #1' ),
	);
}

/**
 * A size in px from a settings field: '' when blank or not a usable number, otherwise the number
 * (decimals allowed, "16" and "16px" both work) kept between $min and $max.
 */
function s3sp_clean_size( $value, $min = 8, $max = 60 ) {
	$n = preg_replace( '/[^0-9.]/', '', (string) $value );
	if ( '' === $n || ! is_numeric( $n ) || (float) $n <= 0 ) {
		return '';
	}
	$n = max( $min, min( $max, (float) $n ) );
	return rtrim( rtrim( number_format( $n, 2, '.', '' ), '0' ), '.' );
}

/**
 * The heading font Salient is set to use (Salient > Typography, Heading 2, then 3, then 1).
 * Returns array( 'family' => '', 'weight' => '' ); both are empty when Salient has none set.
 * Used only for the few non-heading elements that borrow the heading font (prices, numbers, tab labels).
 * Real headings (H1 to H6) are left alone so Salient styles them directly.
 */
function s3sp_salient_heading_font() {
	$o = s3sp_salient_options();
	foreach ( array( 'h2_font_family', 'h3_font_family', 'h1_font_family' ) as $k ) {
		if ( empty( $o[ $k ] ) || ! is_array( $o[ $k ] ) || empty( $o[ $k ]['font-family'] ) || ! is_string( $o[ $k ]['font-family'] ) ) {
			continue;
		}
		$family = preg_replace( '/[^a-zA-Z0-9 ,\'"\-_]/', '', $o[ $k ]['font-family'] );
		if ( '' === trim( $family ) ) {
			continue;
		}
		$weight = isset( $o[ $k ]['font-weight'] ) ? (int) $o[ $k ]['font-weight'] : 0;
		return array(
			'family' => '"' . str_replace( '"', '', trim( $family ) ) . '"',
			'weight' => $weight > 0 ? (string) $weight : '',
		);
	}
	return array( 'family' => '', 'weight' => '' );
}

/**
 * Weight Salient uses for bold text (Typography > General HTML elements > Bold), or '' when it has none.
 * Bold and strong tags already get it from Salient directly; this is for the few labels the modules
 * make bold with a class (price names, read-more links).
 */
function s3sp_salient_bold_weight() {
	$o = s3sp_salient_options();
	if ( empty( $o['bold_font_family'] ) || ! is_array( $o['bold_font_family'] ) || empty( $o['bold_font_family']['font-weight'] ) ) {
		return '';
	}
	$w = (int) $o['bold_font_family']['font-weight'];
	return ( $w >= 100 && $w <= 900 ) ? (string) $w : '';
}

function s3sp_salient_color( $option_key ) {
	$o = s3sp_salient_options();
	if ( empty( $o[ $option_key ] ) || ! is_string( $o[ $option_key ] ) ) {
		return '';
	}
	$hex = sanitize_hex_color( trim( $o[ $option_key ] ) );
	return $hex ? $hex : '';
}

/**
 * Settings with blanks resolved: Salient colors where mapped, otherwise the plugin's built-in defaults.
 * Buttons follow the resolved palette when Salient supplies an accent color.
 */
function s3sp_resolved_defaults() {
	$d = s3sp_settings_defaults();
	foreach ( s3sp_color_sources() as $key => $src ) {
		$c = s3sp_salient_color( $src[0] );
		if ( '' !== $c ) {
			$d[ $key ] = $c;
		}
	}
	if ( '' !== s3sp_salient_color( 'accent-color' ) ) {
		$d['btn_filled_bg']    = $d['brand1'];
		$d['btn_secondary_bg'] = $d['dark'];
	}
	return $d;
}

/**
 * A darker shade of a hex color (used when no hover color is set). $amount 0 to 1.
 */
function s3sp_darken( $hex, $amount = 0.15 ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return '#000000';
	}
	$out = '#';
	foreach ( array( 0, 2, 4 ) as $i ) {
		$out .= str_pad( dechex( (int) round( hexdec( substr( $hex, $i, 2 ) ) * ( 1 - $amount ) ) ), 2, '0', STR_PAD_LEFT );
	}
	return $out;
}

/**
 * A color exactly as saved on the settings page ('' when left blank), without Salient or built-in fallbacks.
 */
function s3sp_saved_color( $key ) {
	$saved = get_option( 's3sp_brand', array() );
	if ( ! is_array( $saved ) || empty( $saved[ $key ] ) ) {
		return '';
	}
	$c = sanitize_hex_color( trim( (string) $saved[ $key ] ) );
	return $c ? $c : '';
}

function s3sp_get_settings() {
	$saved = get_option( 's3sp_brand', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$out    = s3sp_resolved_defaults();
	$colors = function_exists( 's3sp_color_keys' ) ? s3sp_color_keys() : array();
	foreach ( $saved as $k => $v ) {
		if ( in_array( $k, $colors, true ) && '' === trim( (string) $v ) ) {
			continue; // blank color = use Salient / built-in default
		}
		$out[ $k ] = $v;
	}
	// Hover colors: blank filled hover = a darker shade of the filled background.
	// Blank secondary hover stays blank, which keeps the secondary button's original hover look.
	if ( '' === trim( (string) $out['btn_filled_hover_bg'] ) ) {
		$out['btn_filled_hover_bg'] = s3sp_darken( $out['btn_filled_bg'] );
	}
	return $out;
}

function s3sp_is_dark( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return false;
	}
	$r = hexdec( substr( $hex, 0, 2 ) ) / 255;
	$g = hexdec( substr( $hex, 2, 2 ) ) / 255;
	$b = hexdec( substr( $hex, 4, 2 ) ) / 255;
	$lum = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
	return $lum < 0.5;
}

/**
 * Resolve a background setting to a hex color ('' when none).
 */
function s3sp_color_for( $type, $preset, $custom ) {
	if ( 'preset' === $type ) {
		$s = s3sp_get_settings();
		$allowed = array( 'brand1', 'brand2', 'brand3', 'light', 'dark', 'cream' );
		return in_array( $preset, $allowed, true ) ? $s[ $preset ] : '';
	}
	if ( 'custom' === $type ) {
		return preg_match( '/^#[0-9a-fA-F]{3,8}$/', (string) $custom ) ? $custom : '';
	}
	return '';
}

/* ------------------------------------------------------------------ */
/* Shortcode attribute + content handling                              */
/* ------------------------------------------------------------------ */

/**
 * shortcode_atts() using the single defaults table.
 */
function s3sp_atts( $tag, $atts ) {
	return shortcode_atts( s3sp_default_atts( $tag ), (array) $atts, $tag );
}

/**
 * Body copy: falls back to the default copy when the saved content is empty
 * (an untouched WPBakery element), then runs it through wpautop + kses.
 */
function s3sp_content( $content, $tag, $allow_empty = false ) {
	$content = (string) $content;
	if ( '' === trim( wp_strip_all_tags( $content ) ) && ! $allow_empty ) {
		$d       = s3sp_defaults( $tag );
		$content = isset( $d['content'] ) ? $d['content'] : '';
	}
	return wpautop( wp_kses_post( do_shortcode( $content ) ) );
}

/**
 * Find child shortcodes inside a parent's content. Returns
 * array( array( 'atts' => array, 'content' => string ), ... ).
 *
 * WPBakery saves a child that has no inner content without a closing tag
 * ([s3sp_pricing_group ... ] on its own), so a closing tag is optional: a child
 * owns the text up to its own closing tag, but only if that tag appears before
 * the next child of the same kind starts.
 */
function s3sp_children( $content, $child_tag ) {
	$out     = array();
	$content = (string) $content;
	$tag     = preg_quote( $child_tag, '/' );
	if ( ! preg_match_all( '/\[' . $tag . '(\s[^\]]*)?\]/', $content, $open, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		return $out;
	}
	$close = '[/' . $child_tag . ']';
	$count = count( $open );
	for ( $i = 0; $i < $count; $i++ ) {
		$start = $open[ $i ][0][1] + strlen( $open[ $i ][0][0] );
		$limit = ( $i + 1 < $count ) ? $open[ $i + 1 ][0][1] : strlen( $content );
		$seg   = substr( $content, $start, $limit - $start );
		$end   = strpos( $seg, $close );
		$atts  = shortcode_parse_atts( isset( $open[ $i ][1] ) ? trim( $open[ $i ][1][0] ) : '' );
		$out[] = array(
			'atts'    => is_array( $atts ) ? $atts : array(),
			'content' => false === $end ? '' : substr( $seg, 0, $end ),
		);
	}
	return $out;
}

/**
 * Parse a param_group value into rows.
 */
function s3sp_group( $value ) {
	if ( empty( $value ) ) {
		return array();
	}
	if ( function_exists( 'vc_param_group_parse_atts' ) ) {
		$rows = vc_param_group_parse_atts( $value );
	} else {
		$rows = json_decode( urldecode( $value ), true );
	}
	return is_array( $rows ) ? $rows : array();
}

function s3sp_row( $row, $key, $default = '' ) {
	return ( is_array( $row ) && isset( $row[ $key ] ) && '' !== $row[ $key ] ) ? $row[ $key ] : $default;
}

function s3sp_slug( $text ) {
	$text = strtolower( trim( wp_strip_all_tags( (string) $text ) ) );
	$text = preg_replace( '/[^a-z0-9]+/', '-', $text );
	return trim( $text, '-' );
}

/* ------------------------------------------------------------------ */
/* Escaping / small output helpers                                     */
/* ------------------------------------------------------------------ */

/**
 * Inline text with the few tags the design uses (line breaks).
 */
function s3sp_text( $text ) {
	$allowed = array(
		'strong' => array(),
		'b'      => array(),
		'br'     => array(),
		'span'   => array( 'class' => array() ),
	);
	return wp_kses( (string) $text, $allowed );
}

function s3sp_heading( $text, $level = 'h2', $class = '' ) {
	$text = trim( (string) $text );
	if ( '' === $text ) {
		return '';
	}
	$level = in_array( $level, array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $level : 'h2';
	return sprintf(
		'<%1$s class="s3sp-heading s3sp-heading--%1$s %2$s">%3$s</%1$s>',
		$level,
		esc_attr( $class ),
		s3sp_text( $text )
	);
}

function s3sp_eyebrow( $text ) {
	$text = trim( (string) $text );
	return '' === $text ? '' : '<p class="s3sp-eyebrow">' . s3sp_text( $text ) . '</p>';
}

function s3sp_link_parts( $value ) {
	$empty = array(
		'url'    => '',
		'title'  => '',
		'target' => '',
		'rel'    => '',
	);
	if ( empty( $value ) || ! function_exists( 'vc_build_link' ) ) {
		return $empty;
	}
	$link = vc_build_link( $value );
	return array_merge( $empty, is_array( $link ) ? $link : array() );
}

/**
 * Break a button URL field into url / title / target / rel.
 * New buttons store a plain URL (https://..., /contact/, #anchor, tel:555...).
 * Buttons saved by earlier versions used the WPBakery link string
 * ("url:%2Fcontact%2F|title:Book|target:_blank|rel:"), which is still understood.
 */
function s3sp_button_parts( $value ) {
	$parts = array(
		'url'    => '',
		'title'  => '',
		'target' => '',
		'rel'    => '',
	);
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return $parts;
	}
	if ( 0 === strpos( $value, 'url:' ) || false !== strpos( $value, '|title:' ) ) {
		foreach ( explode( '|', $value ) as $piece ) {
			$kv = explode( ':', $piece, 2 );
			if ( 2 === count( $kv ) && isset( $parts[ $kv[0] ] ) ) {
				$parts[ $kv[0] ] = trim( rawurldecode( $kv[1] ) );
			}
		}
		return $parts;
	}
	$parts['url'] = $value;
	return $parts;
}

/**
 * One button. $new_tab is 'yes' to open in a new tab (an older link string that
 * already carries target=_blank also opens in a new tab).
 */
function s3sp_button( $url, $label = '', $style = 'filled', $new_tab = 'no', $fallback = 'Learn More', $extra_class = '' ) {
	$link = s3sp_button_parts( $url );
	if ( '' === $link['url'] ) {
		return '';
	}
	$style = in_array( $style, array( 'filled', 'filled_solid', 'outline', 'secondary' ), true ) ? $style : 'filled';
	$label = trim( (string) $label );
	// A button saved by an earlier version keeps the title it was saved with, unless
	// the label field holds something other than a module's built-in sample label.
	if ( '' !== $link['title'] && ( '' === $label || in_array( $label, array( 'Request a Consultation' ), true ) ) ) {
		$label = $link['title'];
	}
	$text  = '' !== $label ? $label : $fallback;
	$blank = ( 'yes' === $new_tab ) || ( false !== strpos( $link['target'], '_blank' ) );
	$attrs = $blank ? ' target="_blank" rel="noopener"' : '';
	return sprintf(
		'<a class="s3sp-btn s3sp-btn--%1$s %2$s" href="%3$s"%4$s>%5$s</a>',
		esc_attr( str_replace( '_', '-', $style ) ),
		esc_attr( $extra_class ),
		esc_url( $link['url'] ),
		$attrs,
		esc_html( $text )
	);
}

/** Kept for callers that pass a link string only. */
function s3sp_button_html( $value, $style = 'filled', $fallback = 'Learn More', $extra_class = '' ) {
	return s3sp_button( $value, '', $style, 'no', $fallback, $extra_class );
}

/**
 * Up to two buttons from the standard btn1_* / btn2_* fields:
 * label, URL, open in new tab, style.
 */
function s3sp_buttons( $a, $align_class = '' ) {
	$html = '';
	foreach ( array( 1 => 'filled', 2 => 'outline' ) as $n => $default_style ) {
		$k     = 'btn' . $n . '_';
		$html .= s3sp_button(
			isset( $a[ $k . 'link' ] ) ? $a[ $k . 'link' ] : '',
			isset( $a[ $k . 'label' ] ) ? $a[ $k . 'label' ] : '',
			isset( $a[ $k . 'style' ] ) ? $a[ $k . 'style' ] : $default_style,
			isset( $a[ $k . 'new_tab' ] ) ? $a[ $k . 'new_tab' ] : 'no'
		);
	}
	if ( '' === $html ) {
		return '';
	}
	return '<div class="s3sp-buttons ' . esc_attr( $align_class ) . '">' . $html . '</div>';
}

/* ------------------------------------------------------------------ */
/* Images / video / icons                                              */
/* ------------------------------------------------------------------ */

/**
 * <img> through wp_get_attachment_image() so the output always carries a real
 * srcset/sizes. Hand-built <img> tags can be shrunk by theme rules such as
 * `img:not([srcset]){width:auto}`.
 */
function s3sp_image_html( $attach_id, $alt = '', $class = '', $size = 'full', $sizes = '' ) {
	$attach_id = is_string( $attach_id ) ? trim( explode( ',', $attach_id )[0] ) : $attach_id;
	if ( empty( $attach_id ) || ! is_numeric( $attach_id ) ) {
		return '';
	}
	$attrs = array();
	if ( '' !== $alt ) {
		$attrs['alt'] = $alt;
	}
	if ( $class ) {
		$attrs['class'] = $class;
	}
	if ( $sizes ) {
		$attrs['sizes'] = $sizes;
	}
	$html = wp_get_attachment_image( (int) $attach_id, $size, false, $attrs );
	return $html ? $html : '';
}

function s3sp_image_url( $attach_id ) {
	$attach_id = is_string( $attach_id ) ? trim( explode( ',', $attach_id )[0] ) : $attach_id;
	if ( empty( $attach_id ) || ! is_numeric( $attach_id ) ) {
		return '';
	}
	$url = wp_get_attachment_image_url( (int) $attach_id, 'full' );
	return $url ? $url : '';
}

/**
 * MP4 video. mode 'bg' = muted looping background (started by JS so it can be
 * skipped on mobile); mode 'inline' = visible player with controls.
 */
function s3sp_video_html( $url, $poster_id = '', $mode = 'bg', $off_mobile = true ) {
	$url = esc_url( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	$poster = s3sp_image_url( $poster_id );
	$poster_attr = $poster ? ' poster="' . esc_url( $poster ) . '"' : '';
	if ( 'inline' === $mode ) {
		return '<video class="s3sp-video s3sp-video--inline" controls playsinline preload="metadata"' . $poster_attr . '><source src="' . $url . '" type="video/mp4"></video>';
	}
	if ( 'auto' === $mode ) {
		// Autoplay banner video in a media column: muted, looping, no controls. Starts when scrolled into view.
		return '<video class="s3sp-video s3sp-video--inline s3sp-video--auto" muted loop playsinline preload="none" data-s3sp-video data-src="' . $url . '"' . ( $off_mobile ? ' data-s3sp-nomobile="1"' : '' ) . $poster_attr . '></video>';
	}
	return '<video class="s3sp-video s3sp-video--bg" muted loop playsinline preload="none" data-s3sp-video data-src="' . $url . '"' . ( $off_mobile ? ' data-s3sp-nomobile="1"' : '' ) . $poster_attr . '></video>';
}

/**
 * Icon from a repeater row (icon_type none|library|image).
 */
function s3sp_icon_html( $row ) {
	$type = s3sp_row( $row, 'icon_type', 'none' );
	if ( 'library' === $type ) {
		$cls = s3sp_row( $row, 'icon_fontawesome', '' );
		if ( '' === $cls ) {
			return '';
		}
		if ( function_exists( 'vc_icon_element_fonts_enqueue' ) ) {
			vc_icon_element_fonts_enqueue( 'fontawesome' );
		}
		$cls = preg_replace( '/[^a-zA-Z0-9\-_ ]/', '', $cls );
		return '<span class="s3sp-icon" aria-hidden="true"><i class="' . esc_attr( $cls ) . '"></i></span>';
	}
	if ( 'image' === $type ) {
		$img = s3sp_image_html( s3sp_row( $row, 'icon_image', '' ), '', 's3sp-icon__img', 'medium' );
		return $img ? '<span class="s3sp-icon s3sp-icon--img" aria-hidden="true">' . $img . '</span>' : '';
	}
	return '';
}

/* ------------------------------------------------------------------ */
/* Breadcrumbs                                                         */
/* ------------------------------------------------------------------ */

function s3sp_breadcrumbs_html( $mode, $manual_rows ) {
	if ( 'hidden' === $mode ) {
		return '';
	}
	$items = array();
	if ( 'manual' === $mode ) {
		foreach ( (array) $manual_rows as $row ) {
			$label = s3sp_row( $row, 'label', '' );
			if ( '' !== $label ) {
				$items[] = array( $label, s3sp_row( $row, 'url', '' ) );
			}
		}
	} else {
		$items[] = array( 'Home', home_url( '/' ) );
		$id      = get_queried_object_id();
		if ( $id ) {
			$anc = array_reverse( (array) get_post_ancestors( $id ) );
			foreach ( $anc as $aid ) {
				$items[] = array( get_the_title( $aid ), get_permalink( $aid ) );
			}
			$items[] = array( get_the_title( $id ), '' );
		}
	}
	if ( count( $items ) < 2 ) {
		return '';
	}
	$html = '<nav class="s3sp-breadcrumbs" aria-label="Breadcrumb"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $it ) {
		$label = esc_html( $it[0] );
		if ( $i < $last && '' !== $it[1] ) {
			$html .= '<li><a href="' . esc_url( $it[1] ) . '">' . $label . '</a></li>';
		} else {
			$html .= '<li' . ( $i === $last ? ' aria-current="page"' : '' ) . '><span>' . $label . '</span></li>';
		}
	}
	return $html . '</ol></nav>';
}

/* ------------------------------------------------------------------ */
/* Section wrapper                                                     */
/* ------------------------------------------------------------------ */

/**
 * Opening markup for a module: <section> + background layer (color, image or
 * video, with overlay). Close with s3sp_section_close().
 *
 * $opts: 'class' extra classes, 'nopad' ignore the section padding settings
 * (used by modules whose image bleeds to the edge).
 */
/**
 * Text scheme ('light' = white text, 'dark' = dark text) for a section's background, honoring the
 * Text color override ('light' / 'dark'); 'auto' follows the background.
 */
function s3sp_section_scheme( $a ) {
	$override = isset( $a['text_scheme'] ) ? $a['text_scheme'] : 'auto';
	if ( 'light' === $override || 'dark' === $override ) {
		return $override;
	}
	$type  = $a['bg_type'];
	$color = s3sp_color_for( $type, $a['bg_preset'], $a['bg_color'] );
	$dark  = '' !== $color ? s3sp_is_dark( $color ) : false;
	if ( 'image' === $type || 'video' === $type ) {
		$dark = (int) $a['overlay_opacity'] >= 35;
	}
	return $dark ? 'light' : 'dark';
}

function s3sp_section_open( $a, $mod, $opts = array() ) {
	$type  = $a['bg_type'];
	$color = s3sp_color_for( $type, $a['bg_preset'], $a['bg_color'] );
	$bg    = '';

	if ( 'image' === $type || 'video' === $type ) {
		$opacity = max( 0, min( 90, (int) $a['overlay_opacity'] ) ) / 100;
		$ov_color = preg_match( '/^#[0-9a-fA-F]{3,8}$/', (string) $a['overlay_color'] ) ? $a['overlay_color'] : '#000000';
		$media = '';
		if ( 'video' === $type && '' !== trim( (string) $a['bg_video'] ) ) {
			$media = s3sp_video_html( $a['bg_video'], $a['bg_image'], 'bg', 'yes' === $a['video_off_mobile'] );
			$media .= s3sp_image_html( $a['bg_image'], '', 's3sp__bg-img s3sp__bg-poster', 'full', '100vw' );
		} else {
			$media = s3sp_image_html( $a['bg_image'], '', 's3sp__bg-img', 'full', '100vw' );
		}
		if ( '' !== $media ) {
			$bg = '<div class="s3sp__bg" aria-hidden="true">' . $media . '<span class="s3sp__overlay" style="background:' . esc_attr( $ov_color ) . ';opacity:' . esc_attr( $opacity ) . '"></span></div>';
		}
	}

	$scheme = s3sp_section_scheme( $a );

	$classes = array( 's3sp', 's3sp-' . $mod, 's3sp--text-' . $scheme );
	if ( empty( $opts['nopad'] ) ) {
		$pads = array( 'none', 's', 'm', 'l', 'xl' );
		$classes[] = 's3sp-pt-' . ( in_array( $a['pad_top'], $pads, true ) ? $a['pad_top'] : 'm' );
		$classes[] = 's3sp-pb-' . ( in_array( $a['pad_bottom'], $pads, true ) ? $a['pad_bottom'] : 'm' );
	} else {
		$classes[] = 's3sp--nopad';
	}
	$widths = array( 'narrow', 'default', 'wide', 'full' );
	$classes[] = 's3sp-w-' . ( in_array( $a['content_width'], $widths, true ) ? $a['content_width'] : 'default' );
	foreach ( array_filter( array_map( 'trim', explode( ',', (string) $a['hide_on'] ) ) ) as $h ) {
		if ( in_array( $h, array( 'large', 'laptop', 'tablet', 'mobile' ), true ) ) {
			$classes[] = 's3sp-hide-' . $h;
		}
	}
	if ( ! empty( $opts['class'] ) ) {
		$classes[] = $opts['class'];
	}
	if ( ! empty( $a['el_class'] ) ) {
		$classes[] = $a['el_class'];
	}

	$css_bits = array();
	if ( '' !== $color ) {
		$css_bits[] = 'background-color:' . $color;
	}
	if ( ! empty( $opts['style'] ) ) {
		$css_bits[] = $opts['style'];
	}
	$style = $css_bits ? ' style="' . esc_attr( implode( ';', $css_bits ) ) . '"' : '';
	$id    = '' !== trim( (string) $a['anchor'] ) ? ' id="' . esc_attr( ltrim( trim( $a['anchor'] ), '#' ) ) . '"' : '';

	return '<section' . $id . ' class="' . esc_attr( implode( ' ', array_filter( $classes ) ) ) . '"' . $style . '>' . $bg;
}

function s3sp_section_close() {
	return '</section>';
}

/* ------------------------------------------------------------------ */
/* FAQ schema (one combined block per page)                            */
/* ------------------------------------------------------------------ */

function s3sp_faq_schema_add( $question, $answer ) {
	global $s3sp_faq_schema;
	if ( ! is_array( $s3sp_faq_schema ) ) {
		$s3sp_faq_schema = array();
	}
	$s3sp_faq_schema[] = array(
		'@type'          => 'Question',
		'name'           => wp_strip_all_tags( $question ),
		'acceptedAnswer' => array(
			'@type' => 'Answer',
			'text'  => wp_strip_all_tags( $answer ),
		),
	);
}

function s3sp_print_faq_schema() {
	global $s3sp_faq_schema;
	if ( empty( $s3sp_faq_schema ) ) {
		return;
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $s3sp_faq_schema,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/* ------------------------------------------------------------------ */
/* Shortcode string builder (templates + default_content)              */
/* ------------------------------------------------------------------ */

/**
 * Build "[tag a="b"]content[/tag]" from the defaults table. $over replaces
 * individual attributes; empty attributes are left out (the renderer falls back
 * to the same defaults). $content null = use the default copy.
 */
function s3sp_sc( $tag, $over = array(), $content = null ) {
	$d    = s3sp_defaults( $tag );
	$atts = array_merge( $d['atts'], $over );
	$out  = '[' . $tag;
	foreach ( $atts as $k => $v ) {
		if ( '' === (string) $v ) {
			continue;
		}
		$out .= ' ' . $k . '="' . str_replace( '"', '&quot;', (string) $v ) . '"';
	}
	$out .= ']';
	if ( null === $content ) {
		$content = $d['content'];
	}
	return $out . $content . '[/' . $tag . ']';
}

/* ------------------------------------------------------------------ */
/* Video lightbox                                                      */
/* ------------------------------------------------------------------ */

/**
 * Turn a pasted video address into what the lightbox needs. Understands YouTube (watch, youtu.be,
 * shorts, live, embed), Vimeo (including unlisted links with a hash) and direct MP4/WebM files.
 * Returns array( type, id, embed, watch, thumb ) or an empty array when the address is not a video.
 */
function s3sp_video_embed( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return array();
	}
	if ( 0 === strpos( $url, '//' ) ) {
		$url = 'https:' . $url;
	}
	if ( ! preg_match( '#^https?://#i', $url ) ) {
		$url = 'https://' . $url;
	}
	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) ) {
		return array();
	}
	$host = strtolower( preg_replace( '/^(www\.|m\.)/', '', $parts['host'] ) );
	$path = isset( $parts['path'] ) ? $parts['path'] : '';
	$q    = array();
	if ( ! empty( $parts['query'] ) ) {
		parse_str( $parts['query'], $q );
	}

	// YouTube.
	$yt = '';
	if ( 'youtu.be' === $host && preg_match( '#^/([A-Za-z0-9_-]{11})#', $path, $m ) ) {
		$yt = $m[1];
	} elseif ( in_array( $host, array( 'youtube.com', 'youtube-nocookie.com', 'music.youtube.com' ), true ) ) {
		if ( isset( $q['v'] ) && preg_match( '/^[A-Za-z0-9_-]{11}$/', (string) $q['v'] ) ) {
			$yt = $q['v'];
		} elseif ( preg_match( '#^/(?:embed|shorts|live|v)/([A-Za-z0-9_-]{11})#', $path, $m ) ) {
			$yt = $m[1];
		}
	}
	if ( '' !== $yt ) {
		$start = 0;
		$t     = isset( $q['t'] ) ? (string) $q['t'] : ( isset( $q['start'] ) ? (string) $q['start'] : '' );
		if ( preg_match( '/^(\d+)s?$/', $t, $m ) ) {
			$start = (int) $m[1];
		} elseif ( preg_match( '/^(?:(\d+)h)?(?:(\d+)m)?(?:(\d+)s)?$/', $t, $m ) && '' !== $t ) {
			$start = ( (int) $m[1] ) * 3600 + ( isset( $m[2] ) ? (int) $m[2] : 0 ) * 60 + ( isset( $m[3] ) ? (int) $m[3] : 0 );
		}
		return array(
			'type'  => 'youtube',
			'id'    => $yt,
			'embed' => 'https://www.youtube-nocookie.com/embed/' . $yt . '?autoplay=1&rel=0&playsinline=1' . ( $start > 0 ? '&start=' . $start : '' ),
			'watch' => 'https://www.youtube.com/watch?v=' . $yt . ( $start > 0 ? '&t=' . $start . 's' : '' ),
			'thumb' => 'https://i.ytimg.com/vi/' . $yt . '/hqdefault.jpg',
		);
	}

	// Vimeo.
	if ( in_array( $host, array( 'vimeo.com', 'player.vimeo.com' ), true ) && preg_match( '#^/(?:video/)?(\d{6,12})(?:/([a-f0-9]{6,12}))?#i', $path, $m ) ) {
		$hash = ! empty( $m[2] ) ? $m[2] : ( isset( $q['h'] ) && preg_match( '/^[a-f0-9]{6,12}$/i', (string) $q['h'] ) ? $q['h'] : '' );
		return array(
			'type'  => 'vimeo',
			'id'    => $m[1],
			'embed' => 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1' . ( '' !== $hash ? '&h=' . $hash : '' ),
			'watch' => 'https://vimeo.com/' . $m[1] . ( '' !== $hash ? '/' . $hash : '' ),
			'thumb' => '',
		);
	}

	// A direct video file.
	if ( preg_match( '#\.(mp4|webm|m4v|mov)$#i', $path ) ) {
		return array(
			'type'  => 'file',
			'id'    => '',
			'embed' => esc_url_raw( $url ),
			'watch' => esc_url_raw( $url ),
			'thumb' => '',
		);
	}
	return array();
}

/**
 * The clickable video poster: a thumbnail with a play button. Clicking opens the lightbox (set up in
 * the plugin's script); without JavaScript the link simply opens the video in a new tab. A blank or
 * unreadable address prints a quiet placeholder so the module still lays out while it is being built.
 *
 * $thumb_id is a Media Library image. Blank uses the YouTube thumbnail when there is one.
 */
function s3sp_video_trigger( $url, $thumb_id = '', $title = '', $class = '', $size = 'large', $sizes = '' ) {
	$v   = s3sp_video_embed( $url );
	$img = s3sp_image_html( $thumb_id, '', 's3sp-media__img', $size, $sizes );
	if ( '' === $img && ! empty( $v['thumb'] ) ) {
		$img = '<img class="s3sp-media__img" src="' . esc_url( $v['thumb'] ) . '" alt="" loading="lazy" decoding="async">';
	}
	$play  = '<span class="s3sp-vid__play" aria-hidden="true"></span>';
	$class = trim( 's3sp-vid ' . $class );
	if ( empty( $v ) ) {
		return '<span class="' . esc_attr( $class . ' s3sp-vid--empty' ) . '">' . $img . $play . '</span>';
	}
	$title = trim( wp_strip_all_tags( (string) $title ) );
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $v['watch'] ) . '" target="_blank" rel="noopener" data-s3sp-lightbox data-type="' . esc_attr( $v['type'] ) . '" data-embed="' . esc_url( $v['embed'] ) . '" data-title="' . esc_attr( $title ) . '" aria-label="' . esc_attr( 'Play video' . ( '' !== $title ? ': ' . $title : '' ) ) . '" aria-haspopup="dialog">' . $img . $play . '</a>';
}
