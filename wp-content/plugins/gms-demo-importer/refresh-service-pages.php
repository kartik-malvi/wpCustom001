<?php
/**
 * Refresh imported child service pages with the latest Elementor data.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$config    = gms_get_demo_config();
$theme_url = get_stylesheet_directory_uri();
$site_url  = home_url();

foreach ( $config['services'] as $service ) {
	$page = get_page_by_path( 'services/' . $service['slug'], OBJECT, 'page' );

	if ( ! $page ) {
		continue;
	}

	$data = gms_get_service_template( $service, $config, $theme_url, $site_url );

	update_post_meta( $page->ID, '_elementor_edit_mode', 'builder' );
	update_post_meta( $page->ID, '_elementor_template_type', 'wp-page' );
	update_post_meta( $page->ID, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.31.0' );
	update_post_meta( $page->ID, '_elementor_data', wp_slash( wp_json_encode( $data['content'] ) ) );
	update_post_meta( $page->ID, '_elementor_page_settings', $data['page_settings'] ?? [] );
	delete_post_meta( $page->ID, '_elementor_element_cache' );
	delete_post_meta( $page->ID, '_elementor_page_assets' );
	delete_post_meta( $page->ID, '_elementor_css' );
	clean_post_cache( $page->ID );
}

if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

flush_rewrite_rules();

echo "service-pages-refreshed\n";
