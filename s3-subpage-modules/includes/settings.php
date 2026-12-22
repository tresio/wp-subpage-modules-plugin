<?php
/**
 * Brand settings page: Settings -> S3E Subpages.
 * One screen per site. Output as CSS custom properties that every module reads.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s3sp_settings_fields() {
	return array(
		'Color presets'  => array(
			'brand1'     => array( 'Brand 1', 'color' ),
			'brand2'     => array( 'Brand 2', 'color' ),
			'brand3'     => array( 'Brand 3', 'color' ),
			'light'      => array( 'Light', 'color' ),
			'dark'       => array( 'Dark', 'color' ),
			'cream'      => array( 'Cream', 'color' ),
			'text_light' => array( 'Text on dark backgrounds', 'color' ),
			'text_dark'  => array( 'Text on light backgrounds', 'color' ),
		),
		'Breadcrumb options' => array(
			'crumb_size'  => array( 'Breadcrumb font size (px)', 'size' ),
			'crumb_text'  => array( 'Breadcrumb text color', 'color' ),
			'crumb_hover' => array( 'Breadcrumb hover color', 'color' ),
			'crumb_above' => array( 'Breadcrumb position in the hero', 'select', array( 'no' => 'Below the H1 (default)', 'yes' => 'Above the H1' ) ),
			'crumb_sep'   => array( 'Breadcrumb divider character', 'char' ),
		),
		'Buttons'        => array(
			'btn_shape'          => array( 'Shape', 'select', array( 'square' => 'Square', 'rounded' => 'Rounded', 'pill' => 'Pill' ) ),
			'btn_transform'      => array( 'Text transform', 'select', array( 'none' => 'None', 'uppercase' => 'Uppercase' ) ),
			'btn_filled_bg'      => array( 'Filled button background', 'color' ),
			'btn_filled_text'    => array( 'Filled button text', 'color' ),
			'btn_filled_hover_bg' => array( 'Filled button background hover color', 'color' ),
			'btn_filled_hover_text' => array( 'Filled button text hover color', 'color' ),
			'btn_secondary_bg'   => array( 'Secondary button background', 'color' ),
			'btn_secondary_text' => array( 'Secondary button text', 'color' ),
			'btn_secondary_hover_bg' => array( 'Secondary button background hover color', 'color' ),
			'btn_secondary_hover_text' => array( 'Secondary button text hover color', 'color' ),
			'btn_outline_bg'     => array( 'Outline button background', 'color' ),
			'btn_outline_text'   => array( 'Outline button text', 'color' ),
			'btn_outline_hover_bg' => array( 'Outline button background hover color', 'color' ),
			'btn_outline_hover_text' => array( 'Outline button text hover color', 'color' ),
		),
		'Layout'         => array(
			'w_narrow'  => array( 'Narrow content width (px)', 'number' ),
			'w_default' => array( 'Default content width (px)', 'number' ),
			'w_wide'    => array( 'Wide content width (px)', 'number' ),
			'pad_s'     => array( 'Section padding S (px, large desktop)', 'number' ),
			'pad_m'     => array( 'Section padding M (px, large desktop)', 'number' ),
			'pad_l'     => array( 'Section padding L (px, large desktop)', 'number' ),
			'pad_xl'    => array( 'Section padding XL (px, large desktop)', 'number' ),
		),
		'Miscellaneous'  => array(
			'currency'   => array( 'Currency symbol for pricing', 'text' ),
			'faq_schema' => array( 'Output FAQ schema markup', 'select', array( 'yes' => 'Yes', 'no' => 'No' ) ),
		),
	);
}

function s3sp_register_settings() {
	register_setting(
		's3sp_settings',
		's3sp_brand',
		array(
			'type'              => 'array',
			'sanitize_callback' => 's3sp_sanitize_settings',
		)
	);
}
add_action( 'admin_init', 's3sp_register_settings' );

function s3sp_color_keys() {
	$keys = array();
	foreach ( s3sp_settings_fields() as $fields ) {
		foreach ( $fields as $key => $def ) {
			if ( 'color' === $def[1] ) {
				$keys[] = $key;
			}
		}
	}
	return $keys;
}

function s3sp_sanitize_settings( $input ) {
	$defaults = s3sp_settings_defaults();
	$out      = array();
	foreach ( s3sp_settings_fields() as $group => $fields ) {
		foreach ( $fields as $key => $def ) {
			$val = isset( $input[ $key ] ) ? $input[ $key ] : ( 'color' === $def[1] ? '' : $defaults[ $key ] );
			switch ( $def[1] ) {
				case 'color':
					// Blank (or invalid) stays blank: it resolves to Salient's color, then the built-in default.
					$clean = sanitize_hex_color( trim( (string) $val ) );
					$out[ $key ] = $clean ? $clean : '';
					break;
				case 'number':
					$out[ $key ] = (string) max( 0, absint( $val ) );
					break;
				case 'size':
					// Blank = the stylesheet's default size.
					$out[ $key ] = s3sp_clean_size( $val );
					break;
				case 'char':
					// Blank = the built-in double arrow.
					$out[ $key ] = s3sp_clean_sep( $val );
					break;
				case 'select':
					$out[ $key ] = array_key_exists( $val, $def[2] ) ? $val : $defaults[ $key ];
					break;
				default:
					$out[ $key ] = sanitize_text_field( $val );
			}
		}
	}
	return $out;
}

function s3sp_settings_menu() {
	add_options_page( 'S3E Subpages', 'S3E Subpages', 'manage_options', 's3sp-settings', 's3sp_settings_page' );
}
add_action( 'admin_menu', 's3sp_settings_menu' );

function s3sp_settings_admin_assets( $hook ) {
	if ( 'settings_page_s3sp-settings' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
	wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".s3sp-color").wpColorPicker();});' );
}
add_action( 'admin_enqueue_scripts', 's3sp_settings_admin_assets' );

/**
 * Help text for the button colors that have no Salient mapping: what a blank field does.
 */
function s3sp_button_color_notes() {
	return array(
		'btn_filled_hover_bg'      => 'Blank: the "Filled, no border on hover" style uses a darker shade of the filled background, and the plain Filled style turns see-through.',
		'btn_filled_hover_text'    => 'Blank: the "Filled, no border on hover" style keeps its button text color, and the plain Filled style uses the button background color.',
		'btn_secondary_hover_bg'   => 'Blank: the secondary button turns see-through with an outline on hover. A color gives it a solid hover background with no outline.',
		'btn_secondary_hover_text' => 'Blank: the secondary button text uses the secondary background color when it turns see-through, or the secondary button text color when a hover background is set.',
		'btn_outline_bg'           => 'Blank: see-through.',
		'btn_outline_text'         => 'Blank: the surrounding text color. The outline uses the same color.',
		'btn_outline_hover_bg'     => 'Blank: the filled button background color.',
		'btn_outline_hover_text'   => 'Blank: the filled button text color.',
	);
}

/**
 * Help text for the breadcrumb fields.
 */
function s3sp_crumb_notes() {
	return array(
		'crumb_size' => 'Blank: slightly smaller than the surrounding body text. Enter a number such as 15 (8 to 60).',
		'crumb_above' => 'Below the H1 is the default. Above the H1 shows the breadcrumbs first, then the H1, then the body copy in every Hero module. A Hero set to hide its breadcrumbs still shows none.',
		'crumb_sep'  => 'Blank: the double arrow. Or enter one character, such as / or . or | or &gt; (up to 3 characters). It applies to every breadcrumb on the site.',
	);
}

function s3sp_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s        = s3sp_get_settings();
	$raw      = get_option( 's3sp_brand', array() );
	$raw      = is_array( $raw ) ? $raw : array();
	$sources  = s3sp_color_sources();
	$resolved = s3sp_resolved_defaults();
	echo '<div class="wrap"><h1>S3E Subpages: Brand Settings</h1>';
	echo '<p>These settings style every S3E Subpages module on this site. Leave a color blank to use the matching Salient color (Brand 1 = Accent Color, Brand 2 to 3 = Extra Color #1 to #2, Dark = Extra Color #3, Breadcrumb text = Accent Color, Breadcrumb hover = Extra Color #1). Fonts are not set here: the modules use the fonts in Salient &gt; Typography (Heading 1 to 6 and Body).</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 's3sp_settings' );
	foreach ( s3sp_settings_fields() as $group => $fields ) {
		echo '<h2>' . esc_html( $group ) . '</h2><table class="form-table" role="presentation">';
		foreach ( $fields as $key => $def ) {
			$name = 's3sp_brand[' . $key . ']';
			echo '<tr><th scope="row"><label for="s3sp_' . esc_attr( $key ) . '">' . esc_html( $def[0] ) . '</label></th><td>';
			if ( 'select' === $def[1] ) {
				echo '<select id="s3sp_' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '">';
				foreach ( $def[2] as $v => $label ) {
					echo '<option value="' . esc_attr( $v ) . '"' . selected( $s[ $key ], $v, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
				$notes = s3sp_crumb_notes();
				if ( isset( $notes[ $key ] ) ) {
					echo '<p class="description">' . wp_kses( $notes[ $key ], array() ) . '</p>';
				}
			} else {
				$cls   = 'color' === $def[1] ? 's3sp-color' : ( in_array( $def[1], array( 'size', 'char' ), true ) ? 'small-text' : 'regular-text' );
				$type  = in_array( $def[1], array( 'number', 'size' ), true ) ? 'number' : 'text';
				$value = 'color' === $def[1] ? ( isset( $raw[ $key ] ) ? $raw[ $key ] : '' ) : $s[ $key ];
				$extra_attr = 'size' === $def[1] ? ' min="8" max="60" step="any" placeholder="Default"' : ( 'char' === $def[1] ? ' maxlength="3" placeholder="Default"' : '' );
				echo '<input type="' . esc_attr( $type ) . '" class="' . esc_attr( $cls ) . '" id="s3sp_' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . $extra_attr . '>';
				if ( in_array( $def[1], array( 'size', 'char' ), true ) ) {
					$notes = s3sp_crumb_notes();
					if ( isset( $notes[ $key ] ) ) {
						echo '<p class="description">' . wp_kses( $notes[ $key ], array() ) . '</p>';
					}
				}
				if ( 'color' === $def[1] ) {
					$notes = s3sp_button_color_notes();
					if ( isset( $notes[ $key ] ) ) {
						$extra = 'btn_filled_hover_bg' === $key ? ' (currently ' . $s[ $key ] . ')' : '';
						echo '<p class="description">' . esc_html( $notes[ $key ] . $extra ) . '</p></td></tr>';
						continue;
					}
					$from = isset( $sources[ $key ] ) && '' !== s3sp_salient_color( $sources[ $key ][0] ) ? $sources[ $key ][1] : ( in_array( $key, array( 'btn_filled_bg', 'btn_secondary_bg' ), true ) && '' !== s3sp_salient_color( 'accent-color' ) ? 'Brand palette' : 'Built-in default' );
					echo '<p class="description">Blank uses: ' . esc_html( $from ) . ' (currently ' . esc_html( $resolved[ $key ] ) . ')</p>';
				}
			}
			echo '</td></tr>';
		}
		echo '</table>';
	}
	submit_button();
	echo '</form></div>';
}

/**
 * CSS custom properties built from the saved settings.
 */
function s3sp_brand_css() {
	$s = s3sp_get_settings();

	$radius = array(
		'square'  => '0',
		'rounded' => '8px',
		'pill'    => '999px',
	);
	$r = isset( $radius[ $s['btn_shape'] ] ) ? $radius[ $s['btn_shape'] ] : '8px';

	$hf = s3sp_salient_heading_font();

	$vars = array(
		'--s3sp-brand1'         => $s['brand1'],
		'--s3sp-brand2'         => $s['brand2'],
		'--s3sp-brand3'         => $s['brand3'],
		'--s3sp-light'          => $s['light'],
		'--s3sp-dark'           => $s['dark'],
		'--s3sp-cream'          => $s['cream'],
		'--s3sp-text-light'     => $s['text_light'],
		'--s3sp-text-dark'      => $s['text_dark'],
		'--s3sp-crumb-text'     => $s['crumb_text'],
		'--s3sp-crumb-hover'    => $s['crumb_hover'],
		'--s3sp-btn-radius'     => $r,
		'--s3sp-btn-transform'  => 'uppercase' === $s['btn_transform'] ? 'uppercase' : 'none',
		'--s3sp-btn-bg'         => $s['btn_filled_bg'],
		'--s3sp-btn-text'       => $s['btn_filled_text'],
		'--s3sp-btn2-bg'        => $s['btn_secondary_bg'],
		'--s3sp-btn2-text'      => $s['btn_secondary_text'],
		'--s3sp-btn-hover-bg'   => '' !== s3sp_saved_color( 'btn_filled_hover_bg' ) ? s3sp_saved_color( 'btn_filled_hover_bg' ) : s3sp_darken( $s['btn_filled_bg'] ),
		'--s3sp-w-narrow'       => (int) $s['w_narrow'] . 'px',
		'--s3sp-w-default'      => (int) $s['w_default'] . 'px',
		'--s3sp-w-wide'         => (int) $s['w_wide'] . 'px',
		'--s3sp-pad-s'          => (int) $s['pad_s'] . 'px',
		'--s3sp-pad-m'          => (int) $s['pad_m'] . 'px',
		'--s3sp-pad-l'          => (int) $s['pad_l'] . 'px',
		'--s3sp-pad-xl'         => (int) $s['pad_xl'] . 'px',
	);

	// Heading font follows Salient's typography settings; nothing is written when Salient has none.
	if ( '' !== $hf['family'] ) {
		$vars['--s3sp-font-heading'] = $hf['family'];
	}
	if ( '' !== $hf['weight'] ) {
		$vars['--s3sp-weight-heading'] = $hf['weight'];
	}
	$crumb_size = s3sp_clean_size( $s['crumb_size'] );
	if ( '' !== $crumb_size ) {
		$vars['--s3sp-crumb-size'] = $crumb_size . 'px';
	}
	$bw = s3sp_salient_bold_weight();
	if ( '' !== $bw ) {
		$vars['--s3sp-weight-bold'] = $bw;
	}

	$css = ':root{';
	foreach ( $vars as $k => $v ) {
		$css .= $k . ':' . $v . ';';
	}
	$css .= '}';
	return $css . s3sp_crumb_override_css( $s ) . s3sp_button_override_css( $s );
}

/**
 * The breadcrumb font size, when one is set on this page. It is written as a rule (not only the
 * --s3sp-crumb-size variable) with !important on the nav and every crumb inside it, so the saved size
 * also wins over stray page-level or theme CSS aimed at the breadcrumbs. A blank field adds nothing.
 */
function s3sp_crumb_override_css( $s ) {
	$n    = '.s3sp.s3sp .s3sp-breadcrumbs';
	$css  = '';
	$size = s3sp_clean_size( isset( $s['crumb_size'] ) ? $s['crumb_size'] : '' );
	if ( '' !== $size ) {
		$css .= $n . ',' . $n . ' ol,' . $n . ' li,' . $n . ' a,' . $n . ' span{font-size:' . $size . 'px !important}';
	}
	// Custom divider: the character replaces the double-arrow mask. It is written as CSS unicode escapes
	// (digits and letters only), so nothing typed on the settings page can break out of the CSS string.
	$esc = s3sp_sep_css_escape( isset( $s['crumb_sep'] ) ? $s['crumb_sep'] : '' );
	if ( '' !== $esc ) {
		$css .= $n . ' li + li::before{content:"' . $esc . '";width:auto;height:auto;background:none;-webkit-mask:none;mask:none;margin:0 .6em;opacity:.7;line-height:1}';
	}
	return $css;
}

/**
 * Clean the divider character: plain text, no tags, trimmed, at most 3 characters. Blank = double arrow.
 */
function s3sp_clean_sep( $v ) {
	$v = trim( sanitize_text_field( (string) $v ) );
	if ( '' === $v ) {
		return '';
	}
	$chars = preg_split( '//u', $v, -1, PREG_SPLIT_NO_EMPTY );
	if ( ! is_array( $chars ) ) {
		return '';
	}
	return implode( '', array_slice( $chars, 0, 3 ) );
}

/**
 * The divider as a CSS content value made only of unicode escapes, e.g. "/" becomes \2f .
 */
function s3sp_sep_css_escape( $v ) {
	$v = s3sp_clean_sep( $v );
	if ( '' === $v ) {
		return '';
	}
	$out = '';
	foreach ( preg_split( '//u', $v, -1, PREG_SPLIT_NO_EMPTY ) as $ch ) {
		$cp = function_exists( 'mb_ord' ) ? mb_ord( $ch, 'UTF-8' ) : 0;
		if ( $cp < 32 ) {
			continue;
		}
		$out .= '\\' . dechex( $cp ) . ' ';
	}
	return $out;
}

/**
 * Rules for the button colors the person picked. A blank field adds nothing, so the
 * stylesheet's original look stays in place.
 */
function s3sp_button_override_css( $s ) {
	$g   = 's3sp_saved_color';
	$css = '';

	// Filled (both styles share these colors).
	$hb = $g( 'btn_filled_hover_bg' );
	$ht = $g( 'btn_filled_hover_text' );
	if ( '' !== $ht ) {
		$css .= '.s3sp.s3sp .s3sp-btn--filled-solid:hover,.s3sp.s3sp .s3sp-btn--filled-solid:focus-visible{color:' . $ht . ' !important}';
	}
	if ( '' !== $hb || '' !== $ht ) {
		// Plain Filled style: keeps its border on hover.
		$css .= '.s3sp.s3sp .s3sp-btn--filled:hover,.s3sp.s3sp .s3sp-btn--filled:focus-visible{'
			. ( '' !== $hb ? 'background:' . $hb . ' !important;' : '' )
			. 'border-color:' . $s['btn_filled_bg'] . ' !important;'
			. 'color:' . ( '' !== $ht ? $ht : ( '' !== $hb ? $s['btn_filled_text'] : $s['btn_filled_bg'] ) ) . ' !important}';
	}

	// Secondary.
	$hb = $g( 'btn_secondary_hover_bg' );
	$ht = $g( 'btn_secondary_hover_text' );
	if ( '' !== $hb || '' !== $ht ) {
		$css .= '.s3sp.s3sp .s3sp-btn--secondary:hover,.s3sp.s3sp .s3sp-btn--secondary:focus-visible{'
			. ( '' !== $hb ? 'background:' . $hb . ' !important;border-color:' . $hb . ' !important;' : 'border-color:' . $s['btn_secondary_bg'] . ' !important;' )
			. 'color:' . ( '' !== $ht ? $ht : ( '' !== $hb ? $s['btn_secondary_text'] : $s['btn_secondary_bg'] ) ) . ' !important}';
	}

	// Outline.
	$ob  = $g( 'btn_outline_bg' );
	$ot  = $g( 'btn_outline_text' );
	$ohb = $g( 'btn_outline_hover_bg' );
	$oht = $g( 'btn_outline_hover_text' );
	if ( '' !== $ob || '' !== $ot ) {
		$css .= '.s3sp.s3sp .s3sp-btn--outline{'
			. ( '' !== $ob ? 'background:' . $ob . ' !important;' : '' )
			. ( '' !== $ot ? 'color:' . $ot . ' !important;border-color:' . $ot . ' !important;' : '' )
			. '}';
	}
	if ( '' !== $ohb || '' !== $oht ) {
		$bg   = '' !== $ohb ? $ohb : $s['btn_filled_bg'];
		$css .= '.s3sp.s3sp .s3sp-btn--outline:hover,.s3sp.s3sp .s3sp-btn--outline:focus-visible{background:' . $bg . ' !important;border-color:' . $bg . ' !important;color:' . ( '' !== $oht ? $oht : $s['btn_filled_text'] ) . ' !important}';
	}
	return $css;
}


/**
 * One-time: sites that saved this page before blank colors meant "use Salient" stored the built-in
 * defaults. Clear any color still equal to a built-in default so it follows Salient from now on.
 */
function s3sp_migrate_color_blanks() {
	if ( '1' === get_option( 's3sp_colors_migrated' ) ) {
		return;
	}
	$saved = get_option( 's3sp_brand', array() );
	if ( is_array( $saved ) && $saved ) {
		$def = s3sp_settings_defaults();
		foreach ( s3sp_color_keys() as $key ) {
			if ( isset( $saved[ $key ] ) && strtolower( (string) $saved[ $key ] ) === strtolower( (string) $def[ $key ] ) ) {
				$saved[ $key ] = '';
			}
		}
		update_option( 's3sp_brand', $saved );
	}
	update_option( 's3sp_colors_migrated', '1', false );
}
add_action( 'admin_init', 's3sp_migrate_color_blanks' );
