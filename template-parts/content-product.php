<?php
/**
 * Product card.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'product-card' ); ?>>
	<a class="product-card__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'medium_large',
				array(
					'class'    => 'product-card__image',
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		}
		?>
	</a>

	<div class="product-card__body">
		<?php the_title( '<h2 class="product-card__title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>

		<div class="product-card__excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a class="button button--ghost" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'View Product', 'jiangsu-xuanneng' ); ?>
		</a>
	</div>
</article>
