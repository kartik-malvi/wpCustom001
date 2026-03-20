<?php
/**
 * Front page template.
 *
 * @package GrowMySecurity
 */

get_header();
?>
<div class="gms-page-shell gms-page-shell--front">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</div>
<?php get_footer(); ?>
