<?php
/**
 * Single template.
 *
 * @package GrowMySecurity
 */

get_header();

$is_elementor_single = (bool) get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
?>
<div class="gms-page-shell">
	<?php if ( $is_elementor_single ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	<?php else : ?>
		<div class="gms-container gms-article-shell">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'gms-article' ); ?>>
					<header class="gms-article-header">
						<div class="gms-eyebrow"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? __( 'Article', 'grow-my-security' ) ); ?></div>
						<h1><?php the_title(); ?></h1>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="gms-article-featured"><?php the_post_thumbnail( 'large' ); ?></div>
						<?php endif; ?>
					</header>
					<div class="gms-article-content">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
