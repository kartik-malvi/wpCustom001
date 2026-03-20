<?php
/**
 * Grow My Security theme bootstrap.
 *
 * @package GrowMySecurity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-data.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/elementor.php';

function gms_theme_version() {
	$theme = wp_get_theme( 'grow-my-security' );

	return $theme->get( 'Version' ) ?: '1.0.0';
}

function gms_asset_version( $relative_path ) {
	$absolute_path = get_theme_file_path( $relative_path );

	if ( file_exists( $absolute_path ) ) {
		return (string) filemtime( $absolute_path );
	}

	return gms_theme_version();
}

function gms_theme_setup() {
	load_theme_textdomain( 'grow-my-security', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', [ 'height' => 75, 'width' => 250, 'flex-height' => true, 'flex-width' => true ] );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );

	register_nav_menus(
		[
			'primary' => __( 'Primary Menu', 'grow-my-security' ),
			'footer'  => __( 'Footer Menu', 'grow-my-security' ),
		]
	);

	add_image_size( 'gms-card', 760, 520, true );
	add_editor_style(
		[
			'assets/css/fonts.css',
			'assets/css/editor.css',
		]
	);
}
add_action( 'after_setup_theme', 'gms_theme_setup' );

function gms_enqueue_assets() {
	wp_enqueue_style(
		'grow-my-security-fonts',
		get_theme_file_uri( 'assets/css/fonts.css' ),
		[],
		gms_asset_version( 'assets/css/fonts.css' )
	);

	wp_enqueue_style(
		'grow-my-security-style',
		get_stylesheet_uri(),
		[ 'grow-my-security-fonts' ],
		gms_asset_version( 'style.css' )
	);
	wp_add_inline_style( 'grow-my-security-style', gms_get_dynamic_theme_css() );

	wp_enqueue_script(
		'grow-my-security-script',
		get_template_directory_uri() . '/assets/js/theme.js',
		[],
		gms_asset_version( 'assets/js/theme.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'gms_enqueue_assets' );

function gms_hex_to_rgba( $color, float $alpha ): string {
	$color = sanitize_hex_color( $color );

	if ( ! $color ) {
		return 'rgba(239, 32, 20, ' . $alpha . ')';
	}

	$red   = hexdec( substr( $color, 1, 2 ) );
	$green = hexdec( substr( $color, 3, 2 ) );
	$blue  = hexdec( substr( $color, 5, 2 ) );

	return sprintf( 'rgba(%d, %d, %d, %.2f)', $red, $green, $blue, $alpha );
}

function gms_get_dynamic_theme_css() {
	$defaults               = gms_get_theme_style_defaults();
	$accent                 = sanitize_hex_color( get_theme_mod( 'gms_accent_color', $defaults['gms_accent_color'] ) ) ?: $defaults['gms_accent_color'];
	$background             = sanitize_hex_color( get_theme_mod( 'gms_background_color', $defaults['gms_background_color'] ) ) ?: $defaults['gms_background_color'];
	$background_alt         = sanitize_hex_color( get_theme_mod( 'gms_background_alt_color', $defaults['gms_background_alt_color'] ) ) ?: $defaults['gms_background_alt_color'];
	$surface                = sanitize_hex_color( get_theme_mod( 'gms_surface_color', $defaults['gms_surface_color'] ) ) ?: $defaults['gms_surface_color'];
	$surface_alt            = sanitize_hex_color( get_theme_mod( 'gms_surface_alt_color', $defaults['gms_surface_alt_color'] ) ) ?: $defaults['gms_surface_alt_color'];
	$text                   = sanitize_hex_color( get_theme_mod( 'gms_text_color', $defaults['gms_text_color'] ) ) ?: $defaults['gms_text_color'];
	$text_muted             = sanitize_hex_color( get_theme_mod( 'gms_text_muted_color', $defaults['gms_text_muted_color'] ) ) ?: $defaults['gms_text_muted_color'];
	$heading                = gms_get_font_stack( (string) get_theme_mod( 'gms_heading_font', $defaults['gms_heading_font'] ), $defaults['gms_heading_font'] );
	$body                   = gms_get_font_stack( (string) get_theme_mod( 'gms_body_font', $defaults['gms_body_font'] ), $defaults['gms_body_font'] );
	$base_font_size         = gms_sanitize_positive_float( get_theme_mod( 'gms_base_font_size', $defaults['gms_base_font_size'] ) );
	$content_width          = gms_sanitize_positive_int( get_theme_mod( 'gms_content_width', $defaults['gms_content_width'] ) );
	$content_gutter         = gms_sanitize_positive_int( get_theme_mod( 'gms_content_gutter', $defaults['gms_content_gutter'] ) );
	$section_gap            = gms_sanitize_positive_int( get_theme_mod( 'gms_section_gap', $defaults['gms_section_gap'] ) );
	$button_radius          = gms_sanitize_positive_int( get_theme_mod( 'gms_button_radius', $defaults['gms_button_radius'] ) );
	$header_background      = sanitize_hex_color( get_theme_mod( 'gms_header_background_color', $defaults['gms_header_background_color'] ) ) ?: $defaults['gms_header_background_color'];
	$footer_background      = sanitize_hex_color( get_theme_mod( 'gms_footer_background_color', $defaults['gms_footer_background_color'] ) ) ?: $defaults['gms_footer_background_color'];
	$site_background_image  = esc_url_raw( (string) get_theme_mod( 'gms_site_background_image', $defaults['gms_site_background_image'] ) );
	$site_background_css    = $site_background_image ? 'url("' . $site_background_image . '")' : 'none';
	$accent_glow            = gms_hex_to_rgba( $accent, 0.38 );

	return sprintf(
		':root{--gms-accent:%1$s;--gms-accent-soft:%1$s;--gms-accent-glow:%2$s;--gms-bg:%3$s;--gms-bg-2:%4$s;--gms-surface:%5$s;--gms-surface-2:%6$s;--gms-text:%7$s;--gms-text-muted:%8$s;--gms-text-subtle:%8$s;--gms-font-heading:%9$s;--gms-font-body:%10$s;--gms-base-font-size:%11$spx;--gms-content-width:%12$spx;--gms-content-gutter:%13$spx;--gms-section-gap:%14$spx;--gms-button-radius:%15$spx;--gms-header-bg:%16$s;--gms-footer-bg:%17$s;--gms-site-bg-image:%18$s;}',
		$accent,
		$accent_glow,
		$background,
		$background_alt,
		$surface,
		$surface_alt,
		$text,
		$text_muted,
		$heading,
		$body,
		$base_font_size,
		$content_width,
		$content_gutter,
		$section_gap,
		$button_radius,
		$header_background,
		$footer_background,
		$site_background_css
	);
}

function gms_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'gms_excerpt_more' );

function gms_render_fallback_primary_menu() {
	$config = gms_get_demo_config();

	echo '<ul class="gms-nav-list">';
	foreach ( $config['pages'] as $page ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( home_url( '/' . $page['slug'] . '/' ) ),
			esc_html( $page['title'] )
		);
	}
	echo '</ul>';
}

function gms_get_logo_markup() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );

	if ( $custom_logo_id ) {
		return wp_get_attachment_image( $custom_logo_id, 'full', false, [ 'class' => 'gms-logo-image', 'alt' => get_bloginfo( 'name' ) ] );
	}

	return sprintf(
		'<img class="gms-logo-image" src="%s" alt="%s">',
		esc_url( gms_asset( 'assets/images/logo.png' ) ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}
