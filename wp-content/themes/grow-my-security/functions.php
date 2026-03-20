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

function gms_get_dynamic_theme_css() {
	$accent     = get_theme_mod( 'gms_accent_color', '#ef2014' );
	$background = get_theme_mod( 'gms_background_color', '#130b0a' );
	$heading    = get_theme_mod( 'gms_heading_font', 'Manrope' );
	$body       = get_theme_mod( 'gms_body_font', 'Inter' );

	return sprintf(
		':root{--gms-accent:%1$s;--gms-bg:%2$s;--gms-font-heading:"%3$s",sans-serif;--gms-font-body:"%4$s",sans-serif;}',
		sanitize_hex_color( $accent ) ?: '#ef2014',
		sanitize_hex_color( $background ) ?: '#130b0a',
		esc_html( $heading ),
		esc_html( $body )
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
