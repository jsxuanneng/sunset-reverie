<?php
/**
 * Insights card.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article class="insight-card">
	<a class="insight-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php
		$cover_id = jsxn_get_post_cover_id();
		if ( $cover_id ) {
			echo wp_get_attachment_image(
				$cover_id,
				'medium_large',
				false,
				array(
					'alt'      => jsxn_image_alt( $cover_id, get_the_title() ),
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		}
		?>
	</a>
	<div class="insight-card__body">
		<p class="insight-card__meta">
			<?php
			$categories = get_the_category();
			if ( $categories ) {
				echo esc_html( $categories[0]->name );
			}
			?>
			<span aria-hidden="true">·</span>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</p>
		<h3 class="insight-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<p class="insight-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt() ? get_the_excerpt() : get_the_content(), 24 ) ); ?></p>
		<div class="insight-card__actions">
			<a class="insight-card__link" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Read article', 'jiangsu-xuanneng' ); ?>
				<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
			</a>
			<a class="insight-card__inquiry" href="<?php echo esc_url( jsxn_get_contact_url() ); ?>">
				<?php esc_html_e( 'Get a Quote', 'jiangsu-xuanneng' ); ?>
			</a>
		</div>
	</div>
</article>
