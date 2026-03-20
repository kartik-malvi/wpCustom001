<?php
/**
 * Post grid widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Post_Grid_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-post-grid';
	}

	public function get_title() {
		return __( 'GMS Post Grid', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-post-list';
	}

	protected function register_controls() {
		$config = \gms_get_demo_config();
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'grow-my-security' ),
			]
		);
		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Blogs',
				'title'       => 'Resources & Insights',
				'description' => 'Thoughtful articles, commentary, and insight built specifically for high-trust markets.',
			]
		);
		$this->add_control( 'button_text', [ 'label' => __( 'Button Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$this->add_control( 'button_url', [ 'label' => __( 'Button URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );

		$repeater = new Repeater();
		$repeater->add_control( 'meta', [ 'label' => __( 'Meta', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$repeater->add_control( 'title', [ 'label' => __( 'Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'label_block' => true ] );
		$repeater->add_control( 'excerpt', [ 'label' => __( 'Excerpt', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$repeater->add_control( 'image', [ 'label' => __( 'Image', 'grow-my-security' ), 'type' => Controls_Manager::MEDIA ] );
		$repeater->add_control( 'url', [ 'label' => __( 'URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );
		$defaults = array_map(
			static function ( $post, $index ) {
				$meta = [ 'Website Design', 'AI Trend', 'AI Trend' ];

				return [
					'meta'    => $post['meta'] ?? ( $meta[ $index ] ?? 'Blog' ),
					'title'   => $post['title'],
					'excerpt' => $post['excerpt'],
					'image'   => [ 'url' => $post['image'] ],
				];
			},
			$config['blog_posts'],
			array_keys( $config['blog_posts'] )
		);
		$this->add_control(
			'items',
			[
				'label'       => __( 'Posts', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $defaults,
				'title_field' => '{{{ title }}}',
			]
		);
		$this->end_controls_section();

		$this->add_widget_style_controls( 'post_grid_section_style', '{{WRAPPER}} .gms-widget' );
		$this->add_box_style_controls( 'post_box', '{{WRAPPER}} .gms-post-card' );
	}

	protected function render() {
		$settings = $this->get_settings();
		?>
		<section class="gms-widget gms-posts-section">
			<?php $this->render_section_heading( $settings ); ?>
			<div class="gms-post-grid-widget">
				<?php foreach ( $settings['items'] as $item ) : ?>
					<article class="gms-post-card">
						<a class="gms-post-card__media" href="<?php echo esc_url( $item['url']['url'] ?? '#' ); ?>">
							<?php if ( ! empty( $item['image']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="">
							<?php endif; ?>
						</a>
						<div class="gms-post-card__body">
							<?php if ( ! empty( $item['meta'] ) ) : ?>
								<div class="gms-post-card__meta"><?php echo esc_html( $item['meta'] ); ?></div>
							<?php endif; ?>
							<h3><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
							<p><?php echo esc_html( $item['excerpt'] ?? '' ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ( ! empty( $settings['button_text'] ) ) : ?>
				<div class="gms-posts-section__actions">
					<a class="gms-button" href="<?php echo esc_url( $settings['button_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['button_text'] ); ?></a>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
