<?php
/**
 * Hero slider widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Hero_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-hero';
	}

	public function get_title() {
		return __( 'GMS Hero', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	protected function register_controls() {
		$config = \gms_get_demo_config();
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Hero Content', 'grow-my-security' ),
			]
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'layout',
			[
				'label'   => __( 'Layout', 'grow-my-security' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'centered',
				'options' => [
					'centered' => __( 'Centered Slider', 'grow-my-security' ),
					'split'    => __( 'Split Hero', 'grow-my-security' ),
				],
			]
		);
		$repeater->add_control( 'label', [ 'label' => __( 'Label', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ] );
		$repeater->add_control( 'title', [ 'label' => __( 'Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'label_block' => true ] );
		$repeater->add_control( 'copy', [ 'label' => __( 'Copy', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'label_block' => true ] );
		$repeater->add_control( 'image', [ 'label' => __( 'Background Image', 'grow-my-security' ), 'type' => Controls_Manager::MEDIA ] );
		$repeater->add_control( 'art_image', [ 'label' => __( 'Art Image', 'grow-my-security' ), 'type' => Controls_Manager::MEDIA ] );
		$repeater->add_control( 'primary_text', [ 'label' => __( 'Primary CTA Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Explore More' ] );
		$repeater->add_control( 'primary_url', [ 'label' => __( 'Primary CTA URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );
		$repeater->add_control( 'secondary_text', [ 'label' => __( 'Secondary CTA Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'See How Growth Works' ] );
		$repeater->add_control( 'secondary_url', [ 'label' => __( 'Secondary CTA URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );
		$repeater->add_control( 'feature_points', [ 'label' => __( 'Feature Points', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ) ] );
		$repeater->add_control( 'scroll_label', [ 'label' => __( 'Scroll Label', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );

		$slides = array_map(
			static function ( $slide ) {
				return [
					'layout'         => 'centered',
					'label'          => $slide['label'],
					'title'          => $slide['title'],
					'copy'           => $slide['copy'],
					'image'          => [ 'url' => $slide['image'] ],
						'art_image'      => [ 'url' => '' ],
						'primary_text'   => $slide['primary_cta'],
						'secondary_text' => $slide['secondary_cta'],
						'feature_points' => '',
						'scroll_label'   => '',
					];
				},
				$config['hero_slides']
		);

		$this->add_control(
			'slides',
			[
				'label'       => __( 'Slides', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $slides,
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		$this->add_widget_style_controls( 'hero_section_style', '{{WRAPPER}} .gms-hero' );
		$this->add_box_style_controls( 'hero_box', '{{WRAPPER}} .gms-hero' );
	}

	protected function render() {
		$settings = $this->get_settings();

		if ( empty( $settings['slides'] ) ) {
			return;
		}

		$has_multiple_slides = count( $settings['slides'] ) > 1;
		?>
		<section class="gms-widget gms-hero" data-gms-slider>
			<?php foreach ( $settings['slides'] as $index => $slide ) : ?>
				<?php $layout = ! empty( $slide['layout'] ) ? $slide['layout'] : 'centered'; ?>
				<div class="gms-hero-slide gms-hero-slide--<?php echo esc_attr( $layout ); ?> <?php echo 0 === $index ? 'is-active' : ''; ?>">
					<?php if ( ! empty( $slide['image']['url'] ) ) : ?>
						<img class="gms-hero-slide__bg" src="<?php echo esc_url( $slide['image']['url'] ); ?>" alt="">
					<?php endif; ?>
					<div class="gms-hero-slide__overlay"></div>
					<div class="gms-hero-content gms-hero-content--<?php echo esc_attr( $layout ); ?>">
						<div class="gms-hero-copy gms-hero-copy--<?php echo esc_attr( $layout ); ?>">
							<?php if ( ! empty( $slide['label'] ) ) : ?>
								<div class="gms-eyebrow"><?php echo esc_html( $slide['label'] ); ?></div>
							<?php endif; ?>
							<h1><?php echo esc_html( $slide['title'] ); ?></h1>
							<p><?php echo esc_html( $slide['copy'] ); ?></p>
							<?php if ( ! empty( $slide['primary_text'] ) || ! empty( $slide['secondary_text'] ) ) : ?>
								<div class="gms-hero-actions">
									<?php if ( ! empty( $slide['primary_text'] ) ) : ?>
										<a class="gms-button" href="<?php echo esc_url( $slide['primary_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $slide['primary_text'] ); ?></a>
									<?php endif; ?>
									<?php if ( ! empty( $slide['secondary_text'] ) ) : ?>
										<a class="gms-button-outline" href="<?php echo esc_url( $slide['secondary_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $slide['secondary_text'] ); ?></a>
									<?php endif; ?>
									</div>
								<?php endif; ?>
								<?php if ( ! empty( $slide['feature_points'] ) ) : ?>
									<div class="gms-hero-points">
										<?php foreach ( preg_split( '/\r\n|\r|\n/', $slide['feature_points'] ) as $point ) : ?>
											<?php if ( '' === trim( $point ) ) { continue; } ?>
											<span><?php echo esc_html( trim( $point ) ); ?></span>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
								<?php if ( ! empty( $slide['scroll_label'] ) ) : ?>
									<div class="gms-hero-scroll">
										<span class="gms-hero-scroll__mouse" aria-hidden="true"></span>
										<span><?php echo esc_html( $slide['scroll_label'] ); ?></span>
									</div>
								<?php endif; ?>
							</div>
						<?php if ( 'split' === $layout && ! empty( $slide['art_image']['url'] ) ) : ?>
							<div class="gms-hero-art">
								<img src="<?php echo esc_url( $slide['art_image']['url'] ); ?>" alt="">
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
			<?php if ( $has_multiple_slides ) : ?>
				<div class="gms-hero-dots">
					<?php foreach ( $settings['slides'] as $index => $slide ) : ?>
						<button class="gms-hero-dot <?php echo 0 === $index ? 'is-active' : ''; ?>" type="button" aria-label="<?php echo esc_attr( 'Slide ' . ( $index + 1 ) ); ?>"></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
