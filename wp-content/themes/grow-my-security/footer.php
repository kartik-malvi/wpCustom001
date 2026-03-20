<?php
/**
 * Theme footer.
 *
 * @package GrowMySecurity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) {
	return;
}

$config = gms_get_demo_config();
?>
	</main>
	<footer class="gms-site-footer">
		<div class="gms-container gms-footer-grid">
			<div class="gms-footer-brand">
				<a class="gms-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo wp_kses_post( gms_get_logo_markup() ); ?>
				</a>
				<p><?php echo esc_html( $config['branding']['tagline'] ); ?></p>
				<div class="gms-footer-contact">
					<a href="mailto:<?php echo esc_attr( $config['branding']['email'] ); ?>"><?php echo esc_html( $config['branding']['email'] ); ?></a>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $config['branding']['phone'] ) ); ?>"><?php echo esc_html( $config['branding']['phone'] ); ?></a>
				</div>
				<div class="gms-badge"><?php esc_html_e( 'Veteran-led', 'grow-my-security' ); ?></div>
			</div>

			<div>
				<h4><?php esc_html_e( 'Company', 'grow-my-security' ); ?></h4>
				<ul class="gms-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About', 'grow-my-security' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'grow-my-security' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Privacy & Policy', 'grow-my-security' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Terms & Services', 'grow-my-security' ); ?></a></li>
				</ul>
			</div>

			<div>
				<h4><?php esc_html_e( 'Services', 'grow-my-security' ); ?></h4>
				<ul class="gms-footer-links">
					<?php foreach ( array_slice( $config['services'], 0, 6 ) as $service ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/services/' . $service['slug'] . '/' ) ); ?>"><?php echo esc_html( $service['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4><?php esc_html_e( 'Industries', 'grow-my-security' ); ?></h4>
				<ul class="gms-footer-links">
					<?php foreach ( array_slice( $config['industries'], 0, 6 ) as $industry ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/industries/' ) ); ?>"><?php echo esc_html( $industry ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4><?php esc_html_e( 'Resources', 'grow-my-security' ); ?></h4>
				<ul class="gms-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/resources-insights/' ) ); ?>"><?php esc_html_e( 'Blogs', 'grow-my-security' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/press-media/' ) ); ?>"><?php esc_html_e( 'Media', 'grow-my-security' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/podcast/' ) ); ?>"><?php esc_html_e( 'Podcast', 'grow-my-security' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php esc_html_e( 'FAQ', 'grow-my-security' ); ?></a></li>
				</ul>
			</div>
		</div>
		<div class="gms-container gms-footer-bottom">
			<p><?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $config['branding']['company'] ); ?>. <?php esc_html_e( 'All rights reserved.', 'grow-my-security' ); ?></p>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
