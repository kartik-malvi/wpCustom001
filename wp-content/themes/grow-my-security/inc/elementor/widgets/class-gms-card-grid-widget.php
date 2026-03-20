<?php
/**
 * Reusable card grid widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Card_Grid_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-card-grid';
	}

	public function get_title() {
		return __( 'GMS Card Grid', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	protected function register_controls() {
		$config = \gms_get_demo_config();

		$this->start_controls_section(
			'section_heading',
			[
				'label' => __( 'Section Heading', 'grow-my-security' ),
			]
		);
		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Services',
				'title'       => 'Building Security Solutions with Intelligent Services',
				'description' => 'If your buyers are technical and your product is complex, you are in the right place.',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_cards',
			[
				'label' => __( 'Cards', 'grow-my-security' ),
			]
		);

		$repeater = new Repeater();
		$repeater->add_control( 'meta', [ 'label' => __( 'Meta', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$repeater->add_control( 'title', [ 'label' => __( 'Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ] );
		$repeater->add_control( 'text', [ 'label' => __( 'Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$repeater->add_control( 'bullets', [ 'label' => __( 'Bullets', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ) ] );
		$repeater->add_control( 'button_text', [ 'label' => __( 'Button Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Learn More' ] );
		$repeater->add_control( 'button_url', [ 'label' => __( 'Button URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );

		$cards = array_map(
			static function ( $service ) {
				return [
					'meta'        => 'Service',
					'title'       => $service['title'],
					'text'        => $service['description'],
					'bullets'     => implode( "\n", $service['bullets'] ),
					'button_text' => 'Learn More',
				];
			},
			array_slice( $config['services'], 0, 6 )
		);

		$this->add_control(
			'cards',
			[
				'label'       => __( 'Cards', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $cards,
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		$this->add_widget_style_controls( 'card_grid_section_style', '{{WRAPPER}} .gms-widget' );
		$this->add_box_style_controls( 'card_box', '{{WRAPPER}} .gms-service-card' );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<section class="gms-widget">
			<?php $this->render_section_heading( $settings ); ?>
			<div class="gms-card-grid-widget">
				<?php foreach ( $settings['cards'] as $card ) : ?>
					<article class="gms-service-card">
						<?php if ( ! empty( $card['meta'] ) ) : ?>
							<div class="gms-service-card__meta"><?php echo esc_html( $card['meta'] ); ?></div>
						<?php endif; ?>
						<h3><?php echo esc_html( $card['title'] ); ?></h3>
						<p><?php echo esc_html( $card['text'] ); ?></p>
						<?php if ( ! empty( $card['bullets'] ) ) : ?>
							<ul>
								<?php foreach ( preg_split( '/\r\n|\r|\n/', $card['bullets'] ) as $line ) : ?>
									<?php if ( '' === trim( $line ) ) { continue; } ?>
									<li><?php echo esc_html( trim( $line ) ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( ! empty( $card['button_text'] ) ) : ?>
							<div class="gms-card-action">
								<a class="gms-button-outline" href="<?php echo esc_url( $card['button_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $card['button_text'] ); ?></a>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
