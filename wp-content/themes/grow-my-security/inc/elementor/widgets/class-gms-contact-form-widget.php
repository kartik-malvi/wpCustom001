<?php
/**
 * Contact form widget.
 *
 * @package GrowMySecurity
 */

namespace GMS\Elementor\Widgets;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Contact_Form_Widget extends GMS_Widget_Base {
	public function get_name() {
		return 'gms-contact-form';
	}

	public function get_title() {
		return __( 'GMS Contact Form', 'grow-my-security' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	protected function register_controls() {
		$config = \gms_get_demo_config();
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Contact Content', 'grow-my-security' ),
			]
		);
		$this->add_section_heading_controls(
			[
				'eyebrow'     => 'Contact Us',
				'title'       => 'Ready to build trust-led pipeline?',
				'description' => 'Let’s build a stronger pipeline for your security business that is secure, scalable, and measurable.',
			]
		);
		$this->add_control( 'email', [ 'label' => __( 'Email', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => $config['branding']['email'] ] );
		$this->add_control( 'phone', [ 'label' => __( 'Phone', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => $config['branding']['phone'] ] );
		$this->add_control( 'address', [ 'label' => __( 'Address', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => $config['branding']['address'] ] );
		$this->add_control( 'hours', [ 'label' => __( 'Working Hours', 'grow-my-security' ), 'type' => Controls_Manager::TEXT, 'default' => 'Monday-Friday, 09:00AM - 06:00PM' ] );
		$this->add_control( 'services_list', [ 'label' => __( 'Services List', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ) ] );
		$this->add_control( 'footer_chips', [ 'label' => __( 'Footer Chips', 'grow-my-security' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'One per line.', 'grow-my-security' ), 'default' => "24-48 hour response\nNo spam, ever\nLocal experts" ] );
		$this->end_controls_section();

		$this->add_widget_style_controls( 'contact_form_section_style', '{{WRAPPER}} .gms-widget' );
	}

	private function render_lines( string $text, string $tag = 'li' ): void {
		foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $line ) {
			if ( '' === trim( $line ) ) {
				continue;
			}
			echo '<' . esc_attr( $tag ) . '>' . esc_html( trim( $line ) ) . '</' . esc_attr( $tag ) . '>';
		}
	}

	protected function render() {
		$settings = $this->get_settings();
		$config   = \gms_get_demo_config();
		$services = $settings['services_list'] ?? '';

		if ( '' === trim( $services ) ) {
			$services = implode(
				"\n",
				[
					'Branding Services',
					'Search Engine Optimization',
					'Fractional CMO Services',
					'Social Media Marketing',
					'Website Design',
					'Website Development',
					'Advertising Services',
					'AI Solutions',
				]
			);
		}
		?>
		<section class="gms-widget gms-contact-widget">
			<div class="gms-contact-widget__panel">
				<?php $this->render_section_heading( $settings ); ?>
				<div class="gms-contact-widget__services">
					<h3><?php esc_html_e( 'What service you’ll get', 'grow-my-security' ); ?></h3>
					<ul>
						<?php $this->render_lines( $services ); ?>
					</ul>
				</div>
				<div class="gms-contact-widget__details">
					<div class="gms-contact-detail-card">
						<strong><?php esc_html_e( 'Phone', 'grow-my-security' ); ?></strong>
						<span><?php echo esc_html( $settings['phone'] ); ?></span>
					</div>
					<div class="gms-contact-detail-card">
						<strong><?php esc_html_e( 'Email', 'grow-my-security' ); ?></strong>
						<span><?php echo esc_html( $settings['email'] ); ?></span>
					</div>
					<div class="gms-contact-detail-card">
						<strong><?php esc_html_e( 'Head Office', 'grow-my-security' ); ?></strong>
						<span><?php echo esc_html( $settings['address'] ); ?></span>
					</div>
					<div class="gms-contact-detail-card">
						<strong><?php esc_html_e( 'Working Hours', 'grow-my-security' ); ?></strong>
						<span><?php echo esc_html( $settings['hours'] ); ?></span>
					</div>
				</div>
			</div>
			<form class="gms-contact-widget__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="gms_contact_form">
				<?php wp_nonce_field( 'gms_contact_form', 'gms_contact_nonce' ); ?>
				<h3><?php esc_html_e( 'Start your project today - no obligation', 'grow-my-security' ); ?></h3>
				<label>
					<span><?php esc_html_e( 'Full Name', 'grow-my-security' ); ?></span>
					<input type="text" name="full_name" placeholder="Enter full name" required>
				</label>
				<label>
					<span><?php esc_html_e( 'Email Address', 'grow-my-security' ); ?></span>
					<input type="email" name="email" placeholder="Enter email address" required>
				</label>
				<label>
					<span><?php esc_html_e( 'Phone', 'grow-my-security' ); ?></span>
					<input type="text" name="phone" placeholder="+91 1234567890">
				</label>
				<label>
					<span><?php esc_html_e( 'Services you’re interested in', 'grow-my-security' ); ?></span>
					<select name="service_interest">
						<?php foreach ( $config['services'] as $service ) : ?>
							<option value="<?php echo esc_attr( $service['title'] ); ?>"><?php echo esc_html( $service['title'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label>
					<span><?php esc_html_e( 'Project description', 'grow-my-security' ); ?></span>
					<textarea name="message" placeholder="Tell us more about your project, timeline, budget, or other specific requirements."></textarea>
				</label>
				<div class="gms-form-submit">
					<button type="submit"><?php esc_html_e( 'Get My Free Quote', 'grow-my-security' ); ?></button>
				</div>
				<?php if ( ! empty( $settings['footer_chips'] ) ) : ?>
					<div class="gms-contact-widget__chips">
						<?php foreach ( preg_split( '/\r\n|\r|\n/', $settings['footer_chips'] ) as $chip ) : ?>
							<?php if ( '' === trim( $chip ) ) { continue; } ?>
							<span><?php echo esc_html( trim( $chip ) ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</form>
		</section>
		<?php
	}
}
