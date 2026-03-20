<?php
/**
 * Compact page hero widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Page_Hero_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-page-hero';
	}

	public function get_title() {
		return __( 'GMS Page Hero', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'grow-my-security' ),
			]
		);

		$this->add_control(
			'variant',
			[
				'label'   => __( 'Variant', 'grow-my-security' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'service',
				'options' => [
					'service' => __( 'Service Archive', 'grow-my-security' ),
					'detail'  => __( 'Service Detail', 'grow-my-security' ),
				],
			]
		);

		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Services',
				'title'       => 'Creative Services built for impact',
				'description' => 'We help technical teams earn credibility and belief, turning what they know into visible, measurable trust that drives real opportunity.',
			]
		);

		$this->add_control(
			'art_image',
			[
				'label'   => __( 'Art Image', 'grow-my-security' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \gms_asset( 'assets/images/services-hero-art.png' ) ],
			]
		);

		$this->add_control(
			'background_image',
			[
				'label' => __( 'Background Image', 'grow-my-security' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'primary_text',
			[
				'label'   => __( 'Primary Button Text', 'grow-my-security' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Get a free audit',
			]
		);

		$this->add_control(
			'primary_url',
			[
				'label' => __( 'Primary Button URL', 'grow-my-security' ),
				'type'  => Controls_Manager::URL,
			]
		);

		$this->add_control(
			'secondary_text',
			[
				'label' => __( 'Secondary Button Text', 'grow-my-security' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$this->add_control(
			'secondary_url',
			[
				'label' => __( 'Secondary Button URL', 'grow-my-security' ),
				'type'  => Controls_Manager::URL,
			]
		);

		$this->end_controls_section();

		$this->add_widget_style_controls( 'page_hero_section_style', '{{WRAPPER}} .gms-page-hero' );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$variant  = $settings['variant'] ?? 'service';
		$styles   = [];

		if ( ! empty( $settings['background_image']['url'] ) ) {
			$styles[] = '--gms-page-hero-bg: url("' . esc_url( $settings['background_image']['url'] ) . '")';
		}
		?>
		<section class="gms-widget gms-page-hero gms-page-hero--<?php echo esc_attr( $variant ); ?>"<?php echo empty( $styles ) ? '' : ' style="' . esc_attr( implode( ';', $styles ) ) . '"'; ?>>
			<div class="gms-page-hero__copy">
				<?php if ( ! empty( $settings['eyebrow'] ) ) : ?>
					<div class="gms-eyebrow"><?php echo esc_html( $settings['eyebrow'] ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $settings['title'] ) ) : ?>
					<h1><?php echo esc_html( $settings['title'] ); ?></h1>
				<?php endif; ?>
				<?php if ( ! empty( $settings['description'] ) ) : ?>
					<p><?php echo esc_html( $settings['description'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $settings['primary_text'] ) || ! empty( $settings['secondary_text'] ) ) : ?>
					<div class="gms-page-hero__actions">
						<?php if ( ! empty( $settings['primary_text'] ) ) : ?>
							<a class="gms-button" href="<?php echo esc_url( $settings['primary_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['primary_text'] ); ?></a>
						<?php endif; ?>
						<?php if ( ! empty( $settings['secondary_text'] ) ) : ?>
							<a class="gms-button-outline" href="<?php echo esc_url( $settings['secondary_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['secondary_text'] ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $settings['art_image']['url'] ) ) : ?>
				<div class="gms-page-hero__art">
					<img src="<?php echo esc_url( $settings['art_image']['url'] ); ?>" alt="">
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
