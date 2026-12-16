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

	<?php
	global $wp_query;

	$pagination = paginate_links(
		array(
			'current'      => max( 1, (int) get_query_var( 'paged' ) ),
			'total'        => (int) $wp_query->max_num_pages,
			'type'         => 'list',
			'mid_size'     => 2,
			'prev_text'    => __( 'Previous page', 'jiangsu-xuanneng' ),
			'next_text'    => __( 'Next page', 'jiangsu-xuanneng' ),
			'aria_current' => 'page',
		)
	);

	if ( $pagination ) :
		?>
		<nav class="product-pagination" aria-label="<?php esc_attr_e( 'Product pagination', 'jiangsu-xuanneng' ); ?>">
			<?php echo wp_kses_post( $pagination ); ?>
		</nav>
		<?php
	endif;
	?>
<?php else : ?>
	<?php get_template_part( 'template-parts/content', 'none', array( 'heading_tag' => 'h2' ) ); ?>
<?php endif; ?>
