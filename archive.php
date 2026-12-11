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
					<?php the_posts_navigation(); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Articles are being prepared. Please check back soon.', 'jiangsu-xuanneng' ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	</main>

<?php
get_footer();
