<?php
/**
 * Demo importer plugin logic.
 *
 * @package GrowMySecurity
 */

namespace GMS\Demo_Importer;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Plugin {
	public static function boot() {
		add_action( 'admin_menu', [ __CLASS__, 'register_page' ] );
		add_action( 'admin_post_gms_run_demo_import', [ __CLASS__, 'handle_import' ] );
	}

	public static function register_page() {
		add_theme_page(
			__( 'GMS Demo Import', 'gms-demo-importer' ),
			__( 'GMS Demo Import', 'gms-demo-importer' ),
			'manage_options',
			'gms-demo-import',
			[ __CLASS__, 'render_page' ]
		);
	}

	public static function render_page() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Grow My Security Demo Import', 'gms-demo-importer' ); ?></h1>
			<p><?php esc_html_e( 'This imports the prebuilt pages, menu, and theme settings. If Elementor is active, page templates will be applied automatically.', 'gms-demo-importer' ); ?></p>
			<p><?php esc_html_e( 'If the GMS Site Core plugin is installed, it will be activated automatically during import so runtime content types and form handlers are available.', 'gms-demo-importer' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="gms_run_demo_import">
				<?php wp_nonce_field( 'gms_run_demo_import', 'gms_import_nonce' ); ?>
				<?php submit_button( __( 'Import Demo', 'gms-demo-importer' ) ); ?>
			</form>
		</div>
		<?php
	}

	public static function handle_import() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'gms-demo-importer' ) );
		}

		check_admin_referer( 'gms_run_demo_import', 'gms_import_nonce' );

		self::run_import();

		wp_safe_redirect( admin_url( 'themes.php?page=gms-demo-import&imported=1' ) );
		exit;
	}

	public static function run_import(): void {
		self::ensure_core_plugin();

		$theme_demo_file = get_stylesheet_directory() . '/inc/demo-data.php';

		if ( ! file_exists( $theme_demo_file ) ) {
			throw new \RuntimeException( 'The Grow My Security theme must be active before importing the demo.' );
		}

		require_once $theme_demo_file;

		$config     = \gms_get_demo_config();
		$theme_url  = get_stylesheet_directory_uri();
		$site_url   = home_url();
		$page_map   = [];
		$template_map = [
			'home'            => 'home.json',
			'about-us'        => 'about-us.json',
			'services'        => 'services.json',
			'industries'      => 'industries.json',
			'resources-insights' => 'resources-insights.json',
			'faq'             => 'faq.json',
			'contact-us'      => 'contact-us.json',
			'press-media'     => 'press-media.json',
			'podcast'         => 'podcast.json',
			'single-service-page' => 'single-service-page.json',
			'single-blog-page'    => 'single-blog-page.json',
			'single-press-page'   => 'single-press-page.json',
		];

		foreach ( $config['pages'] as $page ) {
			$page_id = self::upsert_page( $page['title'], $page['slug'] );
			$page_map[ $page['slug'] ] = $page_id;

			if ( isset( $template_map[ $page['slug'] ] ) ) {
				self::assign_elementor_template( $page_id, $template_map[ $page['slug'] ], $theme_url, $site_url );
			}
		}

		self::create_demo_services( $config, $theme_url, $site_url, $page_map['services'] ?? 0 );
		self::create_demo_posts( $config );
		self::create_menu( $config, $page_map );
		self::import_theme_mods();
		self::configure_elementor_runtime();

		if ( isset( $page_map['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_map['home'] );
		}

		if ( isset( $page_map['resources-insights'] ) ) {
			update_option( 'page_for_posts', $page_map['resources-insights'] );
		}

		self::clear_elementor_cache();

		flush_rewrite_rules();
	}

	private static function upsert_page( string $title, string $slug ): int {
		return self::upsert_content_post( $title, $slug, 'page' );
	}

	private static function upsert_content_post( string $title, string $slug, string $post_type, string $content = '', string $excerpt = '', array $overrides = [] ): int {
		$lookup_path = $slug;
		$post        = null;

		if ( 'page' === $post_type && ! empty( $overrides['post_parent'] ) ) {
			$parent = get_post( (int) $overrides['post_parent'] );

			if ( $parent instanceof \WP_Post ) {
				$lookup_path = $parent->post_name . '/' . $slug;
			}
		}

		$post = get_page_by_path( $lookup_path, OBJECT, $post_type );

		if ( ! $post && 'post' === $post_type ) {
			$existing = get_posts(
				[
					'name'        => $slug,
					'post_type'   => $post_type,
					'post_status' => 'any',
					'numberposts' => 1,
				]
			);
			$post = $existing[0] ?? null;
		}

		$postarr = [
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_type'    => $post_type,
			'post_status'  => 'publish',
			'post_content' => $content,
			'post_excerpt' => $excerpt,
		];
		$postarr = array_merge( $postarr, $overrides );

		if ( $post ) {
			$postarr['ID'] = $post->ID;
			return (int) wp_update_post( $postarr, true );
		}

		return (int) wp_insert_post( $postarr, true );
	}

	private static function assign_elementor_template( int $post_id, string $template_file, string $theme_url, string $site_url, string $template_type = 'wp-page' ): void {
		$path = dirname( __DIR__ ) . '/data/pages/' . $template_file;

		if ( ! file_exists( $path ) ) {
			return;
		}

		$raw = file_get_contents( $path );
		$raw = str_replace( [ '{{theme_url}}', '{{site_url}}' ], [ $theme_url, $site_url ], $raw );
		$data = json_decode( $raw, true );

		if ( ! is_array( $data ) || empty( $data['content'] ) ) {
			return;
		}

		self::assign_elementor_data( $post_id, $data, $template_type );
	}

	private static function assign_elementor_data( int $post_id, array $data, string $template_type = 'wp-page' ): void {
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', $template_type );
		update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.31.0' );
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data['content'] ) ) );
		update_post_meta( $post_id, '_elementor_page_settings', $data['page_settings'] ?? [] );
		delete_post_meta( $post_id, '_elementor_element_cache' );
		delete_post_meta( $post_id, '_elementor_page_assets' );
		delete_post_meta( $post_id, '_elementor_css' );
		clean_post_cache( $post_id );
	}

	private static function create_demo_services( array $config, string $theme_url, string $site_url, int $parent_page_id ): void {
		foreach ( $config['services'] as $service ) {
			$post_id = self::upsert_content_post(
				$service['title'],
				$service['slug'],
				'page',
				'',
				$service['description'],
				[
					'post_parent' => $parent_page_id,
				]
			);

			$template = \gms_get_service_template( $service, $config, $theme_url, $site_url );
			self::assign_elementor_data( $post_id, $template, 'wp-page' );
		}
	}

	private static function create_demo_posts( array $config ): void {
		self::seed_posts_for_type( $config['blog_posts'], 'post' );

		if ( post_type_exists( 'press_item' ) ) {
			self::seed_posts_for_type( $config['press_items'], 'press_item' );
		}

		if ( post_type_exists( 'podcast_episode' ) ) {
			self::seed_posts_for_type( $config['podcasts'], 'podcast_episode' );
		}
	}

	private static function seed_posts_for_type( array $items, string $post_type ): void {
		foreach ( $items as $item ) {
			$content = $item['content'] ?? implode(
				"\n\n",
				[
					$item['excerpt'],
					'This demo entry is included so the archive, card grids, and single templates have real content immediately after import.',
				]
			);

			self::upsert_content_post(
				$item['title'],
				$item['slug'],
				$post_type,
				wpautop( $content ),
				$item['excerpt']
			);
		}
	}

	private static function clear_elementor_cache(): void {
		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}

		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	private static function configure_elementor_runtime(): void {
		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}

		update_option( 'elementor_css_print_method', 'internal' );
	}

	private static function ensure_core_plugin(): void {
		$plugin_file = 'gms-site-core/gms-site-core.php';
		$plugin_path = WP_PLUGIN_DIR . '/' . $plugin_file;

		if ( ! file_exists( $plugin_path ) ) {
			return;
		}

		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		if ( is_plugin_active( $plugin_file ) ) {
			return;
		}

		$result = activate_plugin( $plugin_file );

		if ( is_wp_error( $result ) ) {
			throw new \RuntimeException( 'Failed to activate the GMS Site Core plugin.' );
		}
	}

	private static function create_menu( array $config, array $page_map ): void {
		$menu_name = 'Grow My Security';
		$menu      = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $menu_name );

		$existing_items = wp_get_nav_menu_items( $menu_id );

		if ( ! empty( $existing_items ) ) {
			foreach ( $existing_items as $item ) {
				wp_delete_post( $item->ID, true );
			}
		}

		$primary_slugs = [ 'home', 'services', 'industries', 'resources-insights', 'contact-us' ];

		foreach ( $primary_slugs as $slug ) {
			$page_id = $page_map[ $slug ] ?? 0;

			if ( ! $page_id ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				[
					'menu-item-title'     => get_the_title( $page_id ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				]
			);
		}

		$locations = get_theme_mod( 'nav_menu_locations', [] );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	private static function import_theme_mods(): void {
		$file = dirname( __DIR__ ) . '/data/customizer.dat';

		if ( ! file_exists( $file ) ) {
			return;
		}

		$data = json_decode( file_get_contents( $file ), true );

		if ( empty( $data['theme_mods'] ) ) {
			return;
		}

		foreach ( $data['theme_mods'] as $key => $value ) {
			set_theme_mod( $key, $value );
		}
	}
}
