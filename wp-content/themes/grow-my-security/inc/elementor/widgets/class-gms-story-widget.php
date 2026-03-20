<?php
/**
 * Story widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Story_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-story';
	}

	public function get_title() {
		return __( 'GMS Story', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-image-rollover';
	}

	protected function register_controls() {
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
				'default' => 'split-cards',
				'options' => [
					'split-cards'   => __( 'Split Cards', 'grow-my-security' ),
					'problem-list'  => __( 'Problem List', 'grow-my-security' ),
					'media-content' => __( 'Media + Content', 'grow-my-security' ),
				],
			]
		);

		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Our Story',
				'title'       => 'Origin Story',
				'description' => 'After spending nearly 20 years climbing the security corporate ladder, Anthony noticed a heightened need for strategic company growth within the security industry.',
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
		$this->add_control( 'supporting_text', [ 'label' => __( 'Supporting Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$this->add_control( 'copy_secondary', [ 'label' => __( 'Secondary Copy', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$this->add_control( 'highlight_text', [ 'label' => __( 'Highlight Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$this->add_control( 'bullets', [ 'label' => __( 'Bullets', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ) ] );
		$this->add_control( 'chips', [ 'label' => __( 'Chips', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ) ] );
		$this->add_control( 'button_text', [ 'label' => __( 'Button Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$this->add_control( 'button_url', [ 'label' => __( 'Button URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );
		$this->add_control( 'value_label', [ 'label' => __( 'Value Label', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Value' ] );

		$repeater = new Repeater();
		$repeater->add_control( 'title', [ 'label' => __( 'Value Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT ] );
		$repeater->add_control( 'text', [ 'label' => __( 'Value Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$this->add_control(
			'values',
			[
				'label'       => __( 'Value Cards', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'title' => 'Truth Over Tactics', 'text' => 'Integrity-driven strategy designed for high-trust markets.' ],
					[ 'title' => 'Empathy in Action', 'text' => 'Messaging that respects cautious, risk-aware buyers.' ],
					[ 'title' => 'Collective Growth', 'text' => 'Systems that compound visibility and authority over time.' ],
				],
				'title_field' => '{{{ title }}}',
			]
		);
		$this->end_controls_section();

		$this->add_widget_style_controls( 'story_section_style', '{{WRAPPER}} .gms-widget' );
		$this->add_box_style_controls( 'story_box', '{{WRAPPER}} .gms-story-card' );
	}

	private function render_rich_copy( string $text ): void {
		if ( '' === trim( $text ) ) {
			return;
		}

		foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $paragraph ) {
			if ( '' === trim( $paragraph ) ) {
				continue;
			}
			echo '<p>' . esc_html( trim( $paragraph ) ) . '</p>';
		}
	}

	private function render_list_items( string $text, string $class_name ): void {
		if ( '' === trim( $text ) ) {
			return;
		}

		echo '<div class="' . esc_attr( $class_name ) . '">';
		foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $item ) {
			if ( '' === trim( $item ) ) {
				continue;
			}
			echo '<span>' . esc_html( trim( $item ) ) . '</span>';
		}
		echo '</div>';
	}

	protected function render() {
		$settings = $this->get_settings();
		$layout   = $settings['layout'] ?? 'split-cards';
		$values   = $settings['values'] ?? [];

		if ( 'problem-list' === $layout ) :
			?>
			<section class="gms-widget gms-story-layout gms-story-layout--problem">
				<div class="gms-story-layout__intro">
					<?php $this->render_section_heading( $settings ); ?>
					<?php $this->render_rich_copy( $settings['supporting_text'] ?? '' ); ?>
					<?php $this->render_rich_copy( $settings['copy_secondary'] ?? '' ); ?>
				</div>
				<div class="gms-problem-list">
					<?php foreach ( $values as $value ) : ?>
						<article class="gms-problem-item">
							<div class="gms-problem-item__marker" aria-hidden="true"></div>
							<div class="gms-problem-item__body">
								<h3><?php echo esc_html( $value['title'] ?? '' ); ?></h3>
								<p><?php echo esc_html( $value['text'] ?? '' ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
			<?php
			return;
		endif;

		if ( 'media-content' === $layout ) :
			?>
			<section class="gms-widget gms-story-layout gms-story-layout--media">
				<div class="gms-story-layout__media">
					<?php if ( ! empty( $settings['image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['image']['url'] ); ?>" alt="">
					<?php endif; ?>
				</div>
				<div class="gms-story-layout__content">
					<?php $this->render_section_heading( $settings ); ?>
					<?php if ( ! empty( $settings['highlight_text'] ) ) : ?>
						<div class="gms-story-highlight"><?php echo esc_html( $settings['highlight_text'] ); ?></div>
					<?php endif; ?>
					<?php $this->render_rich_copy( $settings['supporting_text'] ?? '' ); ?>
					<?php $this->render_rich_copy( $settings['copy_secondary'] ?? '' ); ?>
					<?php if ( ! empty( $settings['bullets'] ) ) : ?>
						<ul class="gms-story-bullets">
							<?php foreach ( preg_split( '/\r\n|\r|\n/', $settings['bullets'] ) as $bullet ) : ?>
								<?php if ( '' === trim( $bullet ) ) { continue; } ?>
								<li><?php echo esc_html( trim( $bullet ) ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php $this->render_list_items( $settings['chips'] ?? '', 'gms-story-chips' ); ?>
					<?php if ( ! empty( $settings['button_text'] ) ) : ?>
						<a class="gms-button" href="<?php echo esc_url( $settings['button_url']['url'] ?? '#' ); ?>"><?php echo esc_html( $settings['button_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</section>
			<?php
			return;
		endif;
		?>
		<section class="gms-widget gms-story-grid">
			<div class="gms-story-card">
				<?php $this->render_section_heading( $settings ); ?>
				<div class="gms-card-grid">
					<?php foreach ( $values as $value ) : ?>
						<div class="gms-story-card">
							<div class="gms-story-card__meta"><?php echo esc_html( $settings['value_label'] ?? 'Value' ); ?></div>
							<h3><?php echo esc_html( $value['title'] ?? '' ); ?></h3>
							<p><?php echo esc_html( $value['text'] ?? '' ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="gms-story-card__media">
				<?php if ( ! empty( $settings['image']['url'] ) ) : ?>
					<img src="<?php echo esc_url( $settings['image']['url'] ); ?>" alt="">
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
