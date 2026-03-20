<?php
/**
 * CTA banner widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Cta_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-cta-banner';
	}

	public function get_title() {
		return __( 'GMS CTA Banner', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'CTA Content', 'grow-my-security' ),
			]
		);
		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Contact Us',
				'title'       => 'Ready to build trust that drives revenue?',
				'description' => 'You bring the expertise, we turn it into visibility, credibility, and pipeline momentum.',
			]
		);
		$this->add_control( 'button_text', [ 'label' => __( 'Button Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Schedule a Free Consultation' ] );
		$this->add_control( 'button_url', [ 'label' => __( 'Button URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );
		$this->add_control(
			'image',
			[
				'label'   => __( 'Image', 'grow-my-security' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \gms_asset( 'assets/images/image-3.png' ) ],
			]
		);
		$this->end_controls_section();

		$this->add_widget_style_controls( 'cta_section_style', '{{WRAPPER}} .gms-widget' );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<section class="gms-widget gms-cta-banner">
			<div class="gms-cta-banner__copy">
				<?php $this->render_section_heading( $settings ); ?>
				<a class="gms-button" href="<?php echo esc_url( $settings['button_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['button_text'] ); ?></a>
			</div>
			<div class="gms-cta-banner__media">
				<?php if ( ! empty( $settings['image']['url'] ) ) : ?>
					<img src="<?php echo esc_url( $settings['image']['url'] ); ?>" alt="">
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
