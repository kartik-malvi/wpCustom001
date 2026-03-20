<?php
/**
 * Service detail layout widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Service_Detail_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-service-detail';
	}

	public function get_title() {
		return __( 'GMS Service Detail', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-single-post';
	}

	protected function register_controls() {
		$config = \gms_get_demo_config();

		$this->start_controls_section(
			'section_sidebar',
			[
				'label' => __( 'Sidebar', 'grow-my-security' ),
			]
		);

		$nav_repeater = new Repeater();
		$nav_repeater->add_control( 'title', [ 'label' => __( 'Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ] );
		$nav_repeater->add_control( 'url', [ 'label' => __( 'URL', 'grow-my-security' ), 'type' => Controls_Manager::URL ] );
		$nav_repeater->add_control(
			'is_active',
			[
				'label'        => __( 'Active Item', 'grow-my-security' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$nav_defaults = [];
		foreach ( $config['services'] as $index => $service ) {
			$nav_defaults[] = [
				'title'     => $service['nav_title'] ?? $service['title'],
				'url'       => [ 'url' => home_url( '/services/' . $service['slug'] . '/' ) ],
				'is_active' => 0 === $index ? 'yes' : '',
			];
		}

		$this->add_control(
			'nav_items',
			[
				'label'       => __( 'Navigation Items', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $nav_repeater->get_controls(),
				'default'     => $nav_defaults,
				'title_field' => '{{{ title }}}',
			]
		);

		$this->add_control( 'contact_title', [ 'label' => __( 'Contact Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Contact with us for any advice' ] );
		$this->add_control( 'contact_text', [ 'label' => __( 'Contact Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Need help? Talk to an expert' ] );
		$this->add_control( 'contact_phone', [ 'label' => __( 'Contact Phone', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => $config['branding']['phone'] ] );
		$this->end_controls_section();

		$this->start_controls_section(
			'section_overview',
			[
				'label' => __( 'Overview', 'grow-my-security' ),
			]
		);
		$this->add_control( 'overview_title', [ 'label' => __( 'Overview Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Service Overview' ] );
		$this->add_control(
			'overview_text',
			[
				'label'   => __( 'Overview Text', 'grow-my-security' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => "If you're a CMO, you've probably had that conversation: should we optimize for leads instead of impressions?\n\nThe best way to build availability is consistent, trust-first visibility. That is the invisible groundwork demand generation depends on.\n\nGrow My Security Company takes a data-driven and testing-first approach to help businesses of all sizes win with clearer positioning, better authority signals, and more credible conversion pathways.",
			]
		);
		$this->add_control(
			'overview_image',
			[
				'label'   => __( 'Overview Image', 'grow-my-security' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \gms_asset( 'assets/images/service-overview.png' ) ],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_features',
			[
				'label' => __( 'Features', 'grow-my-security' ),
			]
		);
		$this->add_control( 'features_title', [ 'label' => __( 'Features Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Key Features' ] );
		$this->add_control( 'features_text', [ 'label' => __( 'Features Intro', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Our services are designed to empower your brand with creativity, strategy, and cutting-edge technology. We combine innovative thinking with data-driven insights to deliver solutions that are visually strong, strategically sound, and performance-focused.' ] );

		$feature_repeater = new Repeater();
		$feature_repeater->add_control( 'icon', [ 'label' => __( 'Icon Label', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'AD' ] );
		$feature_repeater->add_control( 'title', [ 'label' => __( 'Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ] );
		$feature_repeater->add_control( 'text', [ 'label' => __( 'Text', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$feature_repeater->add_control( 'bullets', [ 'label' => __( 'Bullets', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ) ] );

		$this->add_control(
			'features',
			[
				'label'       => __( 'Feature Cards', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $feature_repeater->get_controls(),
				'default'     => [
					[
						'icon'    => 'AD',
						'title'   => 'Custom Advertising',
						'text'    => 'We create unique brand identities that reflect your vision, values, and market positioning.',
						'bullets' => "SEO Optimization\nSEO Optimization\nSocial Media Management",
					],
					[
						'icon'    => 'CS',
						'title'   => 'Creative Solutions',
						'text'    => 'We create unique brand identities that reflect your vision, values, and market positioning.',
						'bullets' => "SEO Optimization\nContent Marketing\nSocial Media Management",
					],
				],
				'title_field' => '{{{ title }}}',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_benefits',
			[
				'label' => __( 'Benefits', 'grow-my-security' ),
			]
		);
		$this->add_control( 'benefits_title', [ 'label' => __( 'Benefits Title', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Our Benefits' ] );
		$this->add_control( 'benefits_text', [ 'label' => __( 'Benefits Intro', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Choosing means partnering with a team dedicated to delivering exceptional creative solutions that drive real business success. Here are the key benefits you will enjoy when working with us.' ] );
		$this->add_control( 'benefits_items', [ 'label' => __( 'Benefit Items', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'default' => "Tailored Strategies|Custom solutions designed specifically around your brand goals, audience, and industry challenges.\nData-Driven Insights|Leveraging analytics to inform decisions and optimize performance across all marketing channels.\nInnovative Tools|Utilizing the latest tools and software to keep your brand agile, visible, and effective." ] );
		$this->add_control(
			'benefits_image',
			[
				'label'   => __( 'Benefits Image', 'grow-my-security' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \gms_asset( 'assets/images/home-solution-media.png' ) ],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_faq',
			[
				'label' => __( 'FAQ', 'grow-my-security' ),
			]
		);
		$faq_repeater = new Repeater();
		$faq_repeater->add_control( 'question', [ 'label' => __( 'Question', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'label_block' => true ] );
		$faq_repeater->add_control( 'answer', [ 'label' => __( 'Answer', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA ] );
		$this->add_control(
			'faq_items',
			[
				'label'       => __( 'FAQ Items', 'grow-my-security' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $faq_repeater->get_controls(),
				'default'     => $config['faqs'],
				'title_field' => '{{{ question }}}',
			]
		);
		$this->end_controls_section();

		$this->add_widget_style_controls( 'service_detail_section_style', '{{WRAPPER}} .gms-widget' );
	}

	private function render_paragraphs( string $text ): void {
		foreach ( preg_split( '/\r\n\r\n|\n\n|\r\r/', trim( $text ) ) as $paragraph ) {
			$paragraph = trim( $paragraph );
			if ( '' === $paragraph ) {
				continue;
			}
			echo '<p>' . esc_html( $paragraph ) . '</p>';
		}
	}

	private function render_benefits( string $text ): void {
		echo '<div class="gms-service-benefits__list">';
		foreach ( preg_split( '/\r\n|\r|\n/', trim( $text ) ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}

			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			echo '<article class="gms-service-benefit">';
			echo '<h3>' . esc_html( $parts[0] ?? '' ) . '</h3>';
			if ( ! empty( $parts[1] ) ) {
				echo '<p>' . esc_html( $parts[1] ) . '</p>';
			}
			echo '</article>';
		}
		echo '</div>';
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<section class="gms-widget gms-service-detail">
			<aside class="gms-service-detail__sidebar">
				<nav class="gms-service-detail__nav" aria-label="<?php esc_attr_e( 'Service navigation', 'grow-my-security' ); ?>">
					<?php foreach ( $settings['nav_items'] as $item ) : ?>
						<a class="gms-service-detail__nav-link <?php echo 'yes' === ( $item['is_active'] ?? '' ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $item['url']['url'] ?? '#' ); ?>">
							<span><?php echo esc_html( $item['title'] ?? '' ); ?></span>
							<span aria-hidden="true">&rarr;</span>
						</a>
					<?php endforeach; ?>
				</nav>
				<div class="gms-service-detail__contact">
					<h3><?php echo esc_html( $settings['contact_title'] ?? '' ); ?></h3>
					<p><?php echo esc_html( $settings['contact_text'] ?? '' ); ?></p>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $settings['contact_phone'] ?? '' ) ); ?>"><?php echo esc_html( $settings['contact_phone'] ?? '' ); ?></a>
				</div>
			</aside>
			<div class="gms-service-detail__content">
				<?php if ( ! empty( $settings['overview_image']['url'] ) ) : ?>
					<div class="gms-service-detail__overview-media">
						<img src="<?php echo esc_url( $settings['overview_image']['url'] ); ?>" alt="">
					</div>
				<?php endif; ?>
				<section class="gms-service-detail__section">
					<h2><?php echo esc_html( $settings['overview_title'] ?? '' ); ?></h2>
					<div class="gms-service-detail__prose">
						<?php $this->render_paragraphs( $settings['overview_text'] ?? '' ); ?>
					</div>
				</section>
				<section class="gms-service-detail__section">
					<h2><?php echo esc_html( $settings['features_title'] ?? '' ); ?></h2>
					<p class="gms-service-detail__intro"><?php echo esc_html( $settings['features_text'] ?? '' ); ?></p>
					<div class="gms-service-detail__features">
						<?php foreach ( $settings['features'] as $feature ) : ?>
							<article class="gms-service-feature-card">
								<div class="gms-service-feature-card__icon" aria-hidden="true"><?php echo esc_html( $feature['icon'] ?? 'AD' ); ?></div>
								<h3><?php echo esc_html( $feature['title'] ?? '' ); ?></h3>
								<p><?php echo esc_html( $feature['text'] ?? '' ); ?></p>
								<?php if ( ! empty( $feature['bullets'] ) ) : ?>
									<ul>
										<?php foreach ( preg_split( '/\r\n|\r|\n/', $feature['bullets'] ) as $bullet ) : ?>
											<?php if ( '' === trim( $bullet ) ) { continue; } ?>
											<li><?php echo esc_html( trim( $bullet ) ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				</section>
				<section class="gms-service-detail__section gms-service-detail__benefits">
					<div class="gms-service-detail__benefits-copy">
						<h2><?php echo esc_html( $settings['benefits_title'] ?? '' ); ?></h2>
						<p class="gms-service-detail__intro"><?php echo esc_html( $settings['benefits_text'] ?? '' ); ?></p>
						<?php $this->render_benefits( $settings['benefits_items'] ?? '' ); ?>
					</div>
					<?php if ( ! empty( $settings['benefits_image']['url'] ) ) : ?>
						<div class="gms-service-detail__benefits-media">
							<img src="<?php echo esc_url( $settings['benefits_image']['url'] ); ?>" alt="">
						</div>
					<?php endif; ?>
				</section>
				<section class="gms-service-detail__section gms-service-detail__faq">
					<div class="gms-faq-list">
						<?php foreach ( $settings['faq_items'] as $item ) : ?>
							<div class="gms-faq-item">
								<button class="gms-faq-question" type="button"><?php echo esc_html( $item['question'] ?? '' ); ?></button>
								<div class="gms-faq-answer">
									<p><?php echo esc_html( $item['answer'] ?? '' ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</section>
			</div>
		</section>
		<?php
	}
}
