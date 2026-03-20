<?php
/**
 * Services accordion widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Services_Accordion_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-services-accordion';
	}

	public function get_title() {
		return __( 'GMS Services Accordion', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'grow-my-security' ),
			]
		);

		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Our Services',
				'title'       => 'Building Security Solutions with Intelligent Services',
				'description' => 'If your buyers are technical and your product is complex, you are in the right place.',
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => __( 'Image', 'grow-my-security' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \gms_asset( 'assets/images/image-3.png' ) ],
			]
		);
		$this->add_control( 'button_text', [ 'label' => __( 'Button Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'View All Services' ] );
		$this->add_control( 'button_url', [ 'label' => __( 'Button URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );

		$repeater = new Repeater();
		$repeater->add_control( 'title', [ 'label' => __( 'Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ] );
		$repeater->add_control( 'summary', [ 'label' => __( 'Summary', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$repeater->add_control( 'tags', [ 'label' => __( 'Tags', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ) ] );

		$this->add_control(
			'items',
			[
				'label'       => __( 'Items', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'title'   => 'Marketing Services',
						'summary' => 'If your buyers are technical and your product is complex, you are in the right place.',
						'tags'    => "SEO\nAEO\nGEO",
					],
					[
						'title'   => 'Leads Generation',
						'summary' => 'High-intent demand systems built for trust-sensitive markets.',
						'tags'    => '',
					],
					[
						'title'   => 'Fractional CMO',
						'summary' => 'Senior strategic guidance without hiring a full internal team.',
						'tags'    => '',
					],
					[
						'title'   => 'Web Development',
						'summary' => 'Secure, conversion-ready website systems tailored to security brands.',
						'tags'    => '',
					],
					[
						'title'   => 'AI Solutions',
						'summary' => 'Responsible AI-assisted content and visibility workflows for technical audiences.',
						'tags'    => '',
					],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		$this->add_widget_style_controls( 'services_accordion_section_style', '{{WRAPPER}} .gms-widget' );
	}

	protected function render() {
		$settings = $this->get_settings();
		$items    = $settings['items'] ?? [];

		if ( empty( $items ) ) {
			return;
		}
		?>
		<section class="gms-widget gms-services-showcase">
			<div class="gms-services-showcase__intro">
				<?php $this->render_section_heading( $settings ); ?>
				<div class="gms-service-accordion">
					<?php foreach ( $items as $index => $item ) : ?>
						<article class="gms-service-accordion__item <?php echo 0 === $index ? 'is-open' : ''; ?>">
							<button class="gms-service-accordion__button" type="button">
								<span><?php echo esc_html( $item['title'] ?? '' ); ?></span>
								<span class="gms-service-accordion__toggle" aria-hidden="true"></span>
							</button>
							<div class="gms-service-accordion__panel">
								<?php if ( ! empty( $item['summary'] ) ) : ?>
									<p><?php echo esc_html( $item['summary'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $item['tags'] ) ) : ?>
									<div class="gms-service-accordion__tags">
										<?php foreach ( preg_split( '/\r\n|\r|\n/', $item['tags'] ) as $tag ) : ?>
											<?php if ( '' === trim( $tag ) ) { continue; } ?>
											<span><?php echo esc_html( trim( $tag ) ); ?></span>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<?php if ( ! empty( $settings['button_text'] ) ) : ?>
					<a class="gms-button" href="<?php echo esc_url( $settings['button_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['button_text'] ); ?></a>
				<?php endif; ?>
			</div>
			<div class="gms-services-showcase__media">
				<?php if ( ! empty( $settings['image']['url'] ) ) : ?>
					<img src="<?php echo esc_url( $settings['image']['url'] ); ?>" alt="">
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
