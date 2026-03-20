<?php
/**
 * Generic page template.
 *
 * @package GrowMySecurity
 */

get_header();

$is_elementor_page = (bool) get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
$contact_status    = isset( $_GET['gms_contact'] ) ? sanitize_key( wp_unslash( $_GET['gms_contact'] ) ) : '';
?>
<div class="gms-page-shell">
	<?php if ( $is_elementor_page ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	<?php else : ?>
		<div class="gms-container gms-page-container">
			<?php if ( 'success' === $contact_status ) : ?>
				<div class="gms-notice"><?php esc_html_e( 'Thanks. Your request has been sent.', 'grow-my-security' ); ?></div>
			<?php endif; ?>

			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
