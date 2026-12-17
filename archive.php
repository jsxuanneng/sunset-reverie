<?php
/**
 * Archive template for insights categories.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;

$insights_pagination = paginate_links(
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
?>

	<main id="primary" class="site-main insights-main insights-archive">
		<section class="home-section insights-archive__header">
			<div class="home-container">
				<?php jsxn_breadcrumb(); ?>
				<p class="home-eyebrow">JSDC / <?php esc_html_e( 'Insights', 'jiangsu-xuanneng' ); ?></p>
				<h1><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<div class="home-lead">', '</div>' ); ?>
				<a class="insight-card__link" href="<?php echo esc_url( jsxn_get_insights_url() ); ?>">
					<?php esc_html_e( 'All articles', 'jiangsu-xuanneng' ); ?>
					<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
				</a>
			</div>
		</section>

		<section class="home-section insights-list">
			<div class="home-container">
				<?php if ( have_posts() ) : ?>
					<div class="insights-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', 'insight-card' );
						endwhile;
						?>
					</div>
					<?php if ( $insights_pagination ) : ?>
						<nav class="insights-pagination" aria-label="<?php esc_attr_e( 'Article pagination', 'jiangsu-xuanneng' ); ?>">
							<?php echo wp_kses_post( $insights_pagination ); ?>
						</nav>
					<?php endif; ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Articles are being prepared. Please check back soon.', 'jiangsu-xuanneng' ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	</main>

<?php
get_footer();
