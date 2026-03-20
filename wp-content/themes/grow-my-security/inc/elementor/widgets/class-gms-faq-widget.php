<?php
/**
 * FAQ widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Faq_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-faq';
	}

	public function get_title() {
		return __( 'GMS FAQ', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function register_controls() {
		$config = \gms_get_demo_config();
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'FAQ Content', 'grow-my-security' ),
			]
		);
		$this->add_control(
			'layout',
			[
				'label'   => __( 'Layout', 'grow-my-security' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'stacked',
				'options' => [
					'stacked' => __( 'Stacked', 'grow-my-security' ),
					'split'   => __( 'Split', 'grow-my-security' ),
				],
			]
		);
		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'FAQ',
				'title'       => 'Read Frequently Asked Question',
				'description' => 'Straight answers about how we are helping brands find their voice and connect with their audience in meaningful ways.',
			]
		);
		$this->add_control( 'primary_button_text', [ 'label' => __( 'Primary Button Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$this->add_control( 'primary_button_url', [ 'label' => __( 'Primary Button URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );
		$this->add_control( 'secondary_button_text', [ 'label' => __( 'Secondary Button Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$this->add_control( 'secondary_button_url', [ 'label' => __( 'Secondary Button URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );
		$this->add_control( 'footer_text', [ 'label' => __( 'Footer Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$this->add_control( 'footer_link_text', [ 'label' => __( 'Footer Link Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$this->add_control( 'footer_link_url', [ 'label' => __( 'Footer Link URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );

		$repeater = new Repeater();
		$repeater->add_control( 'question', [ 'label' => __( 'Question', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ] );
		$repeater->add_control( 'answer', [ 'label' => __( 'Answer', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$this->add_control(
			'items',
			[
				'label'       => __( 'Questions', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $config['faqs'],
				'title_field' => '{{{ question }}}',
			]
		);
		$this->end_controls_section();

		$this->add_widget_style_controls( 'faq_section_style', '{{WRAPPER}} .gms-widget' );
		$this->add_box_style_controls( 'faq_box', '{{WRAPPER}} .gms-faq-item' );
	}

	protected function render_faq_items( array $items ): void {
		?>
		<div class="gms-faq-list">
			<?php foreach ( $items as $index => $item ) : ?>
				<div class="gms-faq-item <?php echo 0 === $index ? 'is-open' : ''; ?>">
					<button class="gms-faq-question" type="button"><?php echo esc_html( $item['question'] ?? '' ); ?></button>
					<div class="gms-faq-answer">
						<p><?php echo esc_html( $item['answer'] ?? '' ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	protected function render() {
		$settings = $this->get_settings();
		$items    = $settings['items'] ?? [];

		if ( empty( $items ) ) {
			return;
		}

		if ( 'split' === ( $settings['layout'] ?? 'stacked' ) ) :
			?>
			<section class="gms-widget gms-faq-layout gms-faq-layout--split">
				<div class="gms-faq-layout__intro">
					<?php $this->render_section_heading( $settings ); ?>
					<div class="gms-faq-layout__actions">
						<?php if ( ! empty( $settings['primary_button_text'] ) ) : ?>
							<a class="gms-button" href="<?php echo esc_url( $settings['primary_button_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['primary_button_text'] ); ?></a>
						<?php endif; ?>
						<?php if ( ! empty( $settings['secondary_button_text'] ) ) : ?>
							<a class="gms-button-outline" href="<?php echo esc_url( $settings['secondary_button_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['secondary_button_text'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
				<div class="gms-faq-layout__content">
					<?php $this->render_faq_items( $items ); ?>
					<?php if ( ! empty( $settings['footer_text'] ) || ! empty( $settings['footer_link_text'] ) ) : ?>
						<p class="gms-faq-layout__footer">
							<?php echo esc_html( $settings['footer_text'] ?? '' ); ?>
							<?php if ( ! empty( $settings['footer_link_text'] ) ) : ?>
								<a href="<?php echo esc_url( $settings['footer_link_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['footer_link_text'] ); ?></a>
							<?php endif; ?>
						</p>
					<?php endif; ?>
				</div>
			</section>
			<?php
			return;
		endif;
		?>
		<section class="gms-widget">
			<?php $this->render_section_heading( $settings ); ?>
			<?php $this->render_faq_items( $items ); ?>
		</section>
		<?php
	}
}
