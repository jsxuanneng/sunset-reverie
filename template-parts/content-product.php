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
		$hero_id = jsxn_get_product_hero_id();
		if ( $hero_id ) {
			echo wp_get_attachment_image(
				$hero_id,
				'medium_large',
				false,
				array(
					'class'    => 'product-card__image',
					'alt'      => jsxn_image_alt( $hero_id, get_the_title() ),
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
