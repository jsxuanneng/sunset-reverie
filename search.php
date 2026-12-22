<?php
/**
 * Search results template.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$search_query = get_search_query();

$products_query = new WP_Query(
	array(
		'post_type'           => 'product',
		'posts_per_page'      => 6,
		's'                   => $search_query,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

$content_query = new WP_Query(
	array(
		'post_type'           => array( 'post', 'page' ),
		'posts_per_page'      => 10,
		's'                   => $search_query,
		'ignore_sticky_posts' => true,
	)
);

get_header();
?>

	<main id="primary" class="site-main search-main">
		<section class="search-hero">
			<div class="home-container">
				<?php jsxn_breadcrumb(); ?>
				<p class="home-eyebrow home-eyebrow--light"><?php esc_html_e( 'Search', 'jiangsu-xuanneng' ); ?></p>
				<h1>
					<?php
					if ( '' !== $search_query ) {
						printf(
							/* translators: %s: search query. */
							esc_html__( 'Results for “%s”', 'jiangsu-xuanneng' ),
							esc_html( $search_query )
						);
					} else {
						esc_html_e( 'Search the site', 'jiangsu-xuanneng' );
					}
					?>
				</h1>
				<div class="search-hero__form">
					<?php jsxn_search_form(); ?>
				</div>
			</div>
		</section>

		<div class="home-container search-results">
			<?php if ( $products_query->have_posts() ) : ?>
				<section class="search-group">
					<h2 class="search-group__title">
						<?php esc_html_e( 'Products', 'jiangsu-xuanneng' ); ?>
						<span class="search-group__count"><?php echo esc_html( (string) $products_query->post_count ); ?></span>
					</h2>
					<div class="product-grid search-group__products">
						<?php
						while ( $products_query->have_posts() ) :
							$products_query->the_post();
							get_template_part( 'template-parts/content', 'product' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( $content_query->have_posts() ) : ?>
				<section class="search-group">
					<h2 class="search-group__title">
						<?php esc_html_e( 'Articles and pages', 'jiangsu-xuanneng' ); ?>
						<span class="search-group__count"><?php echo esc_html( (string) $content_query->found_posts ); ?></span>
					</h2>
					<ul class="search-list">
						<?php
						while ( $content_query->have_posts() ) :
							$content_query->the_post();
							?>
							<li class="search-item">
								<a class="search-item__link" href="<?php the_permalink(); ?>" rel="bookmark">
									<span class="search-item__type"><?php echo esc_html( jsxn_search_result_type_label( get_post_type() ) ); ?></span>
									<span class="search-item__title"><?php the_title(); ?></span>
									<span class="search-item__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></span>
								</a>
							</li>
							<?php
						endwhile;
						?>
					</ul>

					<?php
					$search_pagination = paginate_links(
						array(
							'current'      => max( 1, (int) get_query_var( 'paged' ) ),
							'total'        => (int) $content_query->max_num_pages,
							'type'         => 'list',
							'prev_text'    => __( 'Previous page', 'jiangsu-xuanneng' ),
							'next_text'    => __( 'Next page', 'jiangsu-xuanneng' ),
							'aria_current' => 'page',
						)
					);
					if ( $search_pagination ) :
						?>
						<nav class="search-pagination" aria-label="<?php esc_attr_e( 'Search results pagination', 'jiangsu-xuanneng' ); ?>">
							<?php echo wp_kses_post( $search_pagination ); ?>
						</nav>
						<?php
					endif;
					wp_reset_postdata();
					?>
				</section>
			<?php endif; ?>

			<?php if ( ! $products_query->have_posts() && ! $content_query->have_posts() ) : ?>
				<section class="search-empty">
					<h2><?php esc_html_e( 'Nothing found', 'jiangsu-xuanneng' ); ?></h2>
					<p><?php esc_html_e( 'No products, articles or pages match your search. Try a different keyword such as “belt conveyor”, “idler” or “pulley”.', 'jiangsu-xuanneng' ); ?></p>
				</section>
			<?php endif; ?>
		</div>
	</main>

<?php
get_footer();
