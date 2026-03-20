<?php
/**
 * Archive template.
 *
 * @package GrowMySecurity
 */

get_header();
?>
<div class="gms-page-shell">
	<div class="gms-container">
		<header class="gms-archive-header">
			<div class="gms-eyebrow"><?php esc_html_e( 'Archive', 'grow-my-security' ); ?></div>
			<h1><?php the_archive_title(); ?></h1>
			<div class="gms-archive-description"><?php the_archive_description(); ?></div>
		</header>

		<div class="gms-card-grid gms-card-grid--archive">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'gms-post-card' ); ?>>
						<a class="gms-post-card__media" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'gms-card' ); ?>
							<?php endif; ?>
						</a>
						<div class="gms-post-card__body">
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
						</div>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No content found yet.', 'grow-my-security' ); ?></p>
			<?php endif; ?>
		</div>

		<?php the_posts_pagination(); ?>
	</div>
</div>
<?php get_footer(); ?>
