<?php
/**
 * Service archive grid widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Service_Grid_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-service-grid';
	}

	public function get_title() {
		return __( 'GMS Service Grid', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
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
			'show_heading',
			[
				'label'        => __( 'Show Heading', 'grow-my-security' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Services',
				'title'       => 'Creative services built for impact',
				'description' => 'A full stack of trust-led growth services designed for security brands.',
			]
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'icon',
			[
				'label'       => __( 'Icon Label', 'grow-my-security' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'AD',
				'label_block' => true,
			]
		);
		$repeater->add_control( 'title', [ 'label' => __( 'Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'label_block' => true ] );
		$repeater->add_control( 'text', [ 'label' => __( 'Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$repeater->add_control( 'bullets', [ 'label' => __( 'Bullets', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ) ] );
		$repeater->add_control( 'button_text', [ 'label' => __( 'Button Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Learn More' ] );
		$repeater->add_control( 'button_url', [ 'label' => __( 'Button URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );

		$defaults = array_map(
			static function ( $service ) {
				return [
					'icon'        => $service['icon'] ?? 'SRV',
					'title'       => $service['title'],
					'text'        => $service['description'],
					'bullets'     => implode( "\n", $service['bullets'] ),
					'button_text' => 'Learn More',
					'button_url'  => [ 'url' => home_url( '/services/' . $service['slug'] . '/' ) ],
				];
			},
			$config['services']
		);

		$this->add_control(
			'cards',
			[
				'label'       => __( 'Cards', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $defaults,
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		$this->add_widget_style_controls( 'service_grid_section_style', '{{WRAPPER}} .gms-widget' );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<section class="gms-widget gms-service-grid">
			<?php if ( 'yes' === ( $settings['show_heading'] ?? '' ) ) : ?>
				<?php $this->render_section_heading( $settings ); ?>
			<?php endif; ?>
			<div class="gms-service-grid__items">
				<?php foreach ( $settings['cards'] as $card ) : ?>
					<article class="gms-service-tile">
						<div class="gms-service-tile__icon" aria-hidden="true"><?php echo esc_html( $card['icon'] ?? 'SRV' ); ?></div>
						<h3><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
						<p><?php echo esc_html( $card['text'] ?? '' ); ?></p>
						<?php if ( ! empty( $card['bullets'] ) ) : ?>
							<ul class="gms-service-tile__list">
								<?php foreach ( preg_split( '/\r\n|\r|\n/', $card['bullets'] ) as $line ) : ?>
									<?php if ( '' === trim( $line ) ) { continue; } ?>
									<li><?php echo esc_html( trim( $line ) ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( ! empty( $card['button_text'] ) ) : ?>
							<a class="gms-service-tile__button" href="<?php echo esc_url( $card['button_url']['url'] ?? '#' ); ?>">
								<?php echo esc_html( $card['button_text'] ); ?>
							</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
