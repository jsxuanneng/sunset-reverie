<?php
/**
 * Product archive loop.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<?php if ( have_posts() ) : ?>
	<div class="product-grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'product' );
		endwhile;
		?>
	</div>

	<?php the_posts_navigation(); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/content', 'none', array( 'heading_tag' => 'h2' ) ); ?>
<?php endif; ?>
