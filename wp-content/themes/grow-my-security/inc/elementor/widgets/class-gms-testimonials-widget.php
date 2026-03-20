<?php
/**
 * Testimonials widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Testimonials_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-testimonials';
	}

	public function get_title() {
		return __( 'GMS Testimonials', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	protected function register_controls() {
		$config = \gms_get_demo_config();

		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'grow-my-security' ),
			]
		);
		$this->add_control(
			'layout',
			[
				'label'   => __( 'Layout', 'grow-my-security' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => [
					'grid'     => __( 'Grid', 'grow-my-security' ),
					'featured' => __( 'Featured Quote', 'grow-my-security' ),
				],
			]
		);
		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Testimonials',
				'title'       => 'Who you work with matters.',
				'description' => 'Trust-first outcomes for security brands that need authority before the first conversation.',
			]
		);
		$this->add_control( 'background_word', [ 'label' => __( 'Background Word', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Testimonials' ] );

		$repeater = new Repeater();
		$repeater->add_control( 'quote', [ 'label' => __( 'Quote', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$repeater->add_control( 'name', [ 'label' => __( 'Name', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$repeater->add_control( 'role', [ 'label' => __( 'Role', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );

		$this->add_control(
			'items',
			[
				'label'       => __( 'Testimonials', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $config['testimonials'],
				'title_field' => '{{{ name }}}',
			]
		);
		$this->end_controls_section();

		$this->add_widget_style_controls( 'testimonials_section_style', '{{WRAPPER}} .gms-widget' );
		$this->add_box_style_controls( 'testimonials_box', '{{WRAPPER}} .gms-testimonial-card' );
	}

	protected function render() {
		$settings = $this->get_settings();
		$items    = $settings['items'] ?? [];

		if ( empty( $items ) ) {
			return;
		}

		if ( 'featured' === ( $settings['layout'] ?? 'grid' ) ) :
			$item = $items[0];
			?>
			<section class="gms-widget gms-testimonials-block gms-testimonials-block--featured">
				<?php if ( ! empty( $settings['background_word'] ) ) : ?>
					<div class="gms-testimonials-block__word" aria-hidden="true"><?php echo esc_html( $settings['background_word'] ); ?></div>
				<?php endif; ?>
				<div class="gms-testimonial-card gms-testimonial-card--featured">
					<blockquote><?php echo esc_html( $item['quote'] ?? '' ); ?></blockquote>
					<cite>
						<strong><?php echo esc_html( $item['name'] ?? '' ); ?></strong>
						<?php if ( ! empty( $item['role'] ) ) : ?>
							<span><?php echo esc_html( $item['role'] ); ?></span>
						<?php endif; ?>
					</cite>
				</div>
			</section>
			<?php
			return;
		endif;
		?>
		<section class="gms-widget">
			<?php $this->render_section_heading( $settings ); ?>
			<div class="gms-testimonials">
				<?php foreach ( $items as $item ) : ?>
					<div class="gms-testimonial-card">
						<blockquote><?php echo esc_html( $item['quote'] ?? '' ); ?></blockquote>
						<cite><?php echo esc_html( $item['name'] ?? '' ); ?>, <?php echo esc_html( $item['role'] ?? '' ); ?></cite>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
