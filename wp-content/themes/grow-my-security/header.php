<?php
/**
 * Theme header.
 *
 * @package GrowMySecurity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) {
	return;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="gms-site-shell">
	<header class="gms-site-header">
		<div class="gms-container gms-header-inner">
			<a class="gms-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo wp_kses_post( gms_get_logo_markup() ); ?>
			</a>

			<button class="gms-nav-toggle" type="button" aria-expanded="false" aria-controls="gms-primary-nav">
				<span></span><span></span><span></span>
			</button>

			<nav id="gms-primary-nav" class="gms-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'grow-my-security' ); ?>">
				<?php
				wp_nav_menu(
					[
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'gms-nav-list',
						'fallback_cb'    => 'gms_render_fallback_primary_menu',
					]
				);
				?>
			</nav>

			<a class="gms-audit-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">
				<?php esc_html_e( 'Website Audit', 'grow-my-security' ); ?>
			</a>
		</div>
	</header>
	<main class="gms-site-main">
