<?php
/**
 * Insights archive template.
 *
 * Template Name: Insights
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_image = jsxn_get_page_image_url( 'hero_image', 'jsxn_about_entrance_banner_image' );
$hero_style = $hero_image
	? sprintf( ' style="%s"', esc_attr( sprintf( '--contact-hero-image: url(%s);', $hero_image ) ) )
	: '';
$contact_url = jsxn_get_contact_url();
$paged       = max( 1, (int) get_query_var( 'paged' ) );

$hero_title   = jsxn_page_field( 'hero_title', __( 'Engineering notes, project cases and company updates.', 'jiangsu-xuanneng' ) );
$hero_lead    = jsxn_page_field( 'hero_lead', __( 'Practical guidance for belt conveying, bulk material handling and heavy-duty project delivery.', 'jiangsu-xuanneng' ) );
$all_label    = jsxn_page_field( 'all_label', __( 'All articles', 'jiangsu-xuanneng' ) );
$empty_text   = jsxn_page_field( 'empty_text', __( 'Articles are being prepared. Please check back soon.', 'jiangsu-xuanneng' ) );
$cta_eyebrow  = jsxn_page_field( 'cta_eyebrow', __( 'Talk to an engineer', 'jiangsu-xuanneng' ) );
$cta_title    = jsxn_page_field( 'cta_title', __( 'Need help with a conveying project?', 'jiangsu-xuanneng' ) );
$cta_lead     = jsxn_page_field( 'cta_lead', __( 'Share your material, capacity and site layout. Our team will recommend a configuration.', 'jiangsu-xuanneng' ) );

$args = array(
	'post_type'           => 'post',
	'posts_per_page'      => 6,
	'paged'               => $paged,
	'ignore_sticky_posts' => true,
);
if ( function_exists( 'pll_current_language' ) && pll_current_language() ) {
	$args['lang'] = pll_current_language();
}
$insights_query = new WP_Query( $args );

get_header();
?>

	<main id="primary" class="site-main insights-main">
		<section class="contact-hero insights-hero"<?php echo $hero_style; ?>>
			<div class="home-container">
				<p class="home-eyebrow home-eyebrow--light">JSDC / <?php esc_html_e( 'Insights', 'jiangsu-xuanneng' ); ?></p>
				<h1><?php echo esc_html( $hero_title ); ?></h1>
				<p class="home-lead home-lead--light"><?php echo esc_html( $hero_lead ); ?></p>
			</div>
		</section>

		<section class="home-section insights-list">
			<div class="home-container">
				<?php jsxn_breadcrumb(); ?>
				<div class="insights-filters">
					<a class="insights-filter<?php echo is_home() || ! is_category() ? ' is-active' : ''; ?>" href="<?php echo esc_url( jsxn_get_insights_url() ); ?>">
						<?php echo esc_html( $all_label ); ?>
					</a>
					<?php
					$categories = get_categories( array( 'hide_empty' => true ) );
					foreach ( $categories as $category ) :
						?>
						<a class="insights-filter<?php echo is_category( $category->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
							<?php echo esc_html( $category->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>

				<?php if ( $insights_query->have_posts() ) : ?>
					<div class="insights-grid">
						<?php
						while ( $insights_query->have_posts() ) :
							$insights_query->the_post();
							get_template_part( 'template-parts/content', 'insight-card' );
						endwhile;
						?>
					</div>

					<?php
					$pagination = paginate_links(
						array(
							'current'      => $paged,
							'total'        => (int) $insights_query->max_num_pages,
							'type'         => 'list',
							'mid_size'     => 2,
							'prev_text'    => __( 'Previous page', 'jiangsu-xuanneng' ),
							'next_text'    => __( 'Next page', 'jiangsu-xuanneng' ),
							'aria_current' => 'page',
						)
					);

					if ( $pagination ) :
						?>
						<nav class="insights-pagination" aria-label="<?php esc_attr_e( 'Article pagination', 'jiangsu-xuanneng' ); ?>">
							<?php echo wp_kses_post( $pagination ); ?>
						</nav>
						<?php
					endif;
					?>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<p><?php echo esc_html( $empty_text ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="home-section home-cta insights-cta">
			<div class="home-container home-cta__grid">
				<div>
					<p class="home-eyebrow home-eyebrow--light">02 / <?php echo esc_html( $cta_eyebrow ); ?></p>
					<h2><?php echo esc_html( $cta_title ); ?></h2>
					<p class="home-lead home-lead--light"><?php echo esc_html( $cta_lead ); ?></p>
				</div>
				<div class="home-cta__actions">
					<a class="button" href="<?php echo esc_url( $contact_url ); ?>">
						<?php esc_html_e( 'Request a Quote', 'jiangsu-xuanneng' ); ?>
						<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
					</a>
				</div>
			</div>
		</section>
	</main>

<?php
get_footer();
