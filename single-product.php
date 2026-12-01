<?php
/**
 * Single product.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();

			$hero_id       = jsxn_get_product_hero_id();
			$spec_rows     = jsxn_product_spec_rows();
			$key_features  = jsxn_get_product_field( 'key_features' );
			$gallery       = jsxn_get_product_field( 'gallery' );
			$product_terms = get_the_terms( get_the_ID(), 'product_cat' );
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'product-single' ); ?>>
				<?php jsxn_product_breadcrumb(); ?>

				<header class="product-hero">
					<?php if ( $hero_id ) : ?>
						<div class="product-hero__media">
							<?php jsxn_product_hero_image(); ?>
						</div>
					<?php endif; ?>

					<div class="product-hero__content">
						<?php if ( $product_terms && ! is_wp_error( $product_terms ) ) : ?>
							<p class="product-category"><?php echo esc_html( $product_terms[0]->name ); ?></p>
						<?php endif; ?>

						<h1 class="product-title"><?php the_title(); ?></h1>

						<?php if ( has_excerpt() ) : ?>
							<div class="product-excerpt"><?php the_excerpt(); ?></div>
						<?php endif; ?>

						<a class="button" href="<?php echo esc_url( jsxn_get_contact_url() ); ?>">
							<?php esc_html_e( 'Request a Quote', 'jiangsu-xuanneng' ); ?>
						</a>
					</div>
				</header>

				<section class="product-section product-overview">
					<h2><?php esc_html_e( 'Product Overview', 'jiangsu-xuanneng' ); ?></h2>
					<div class="product-description entry-content">
						<?php the_content(); ?>
					</div>
				</section>

				<?php if ( $key_features ) : ?>
					<section class="product-section product-features-section">
						<h2><?php esc_html_e( 'Key Features', 'jiangsu-xuanneng' ); ?></h2>
						<?php jsxn_product_key_features(); ?>
					</section>
				<?php endif; ?>

				<?php if ( ! empty( $spec_rows ) ) : ?>
					<section class="product-section product-specs-section">
						<h2><?php esc_html_e( 'Technical Specifications', 'jiangsu-xuanneng' ); ?></h2>
						<?php jsxn_product_specs_table(); ?>
					</section>
				<?php endif; ?>

				<?php if ( ! empty( $gallery ) ) : ?>
					<section class="product-section product-gallery-section">
						<h2><?php esc_html_e( 'Product Gallery', 'jiangsu-xuanneng' ); ?></h2>
						<?php jsxn_product_gallery(); ?>
					</section>
				<?php endif; ?>

				<section class="product-section product-cta">
					<h2><?php esc_html_e( 'Need a Custom Conveying Solution?', 'jiangsu-xuanneng' ); ?></h2>
					<p><?php esc_html_e( 'Send your material, capacity and site conditions. Our team will recommend the right conveyor system.', 'jiangsu-xuanneng' ); ?></p>
					<a class="button" href="<?php echo esc_url( jsxn_get_contact_url() ); ?>">
						<?php esc_html_e( 'Send Inquiry', 'jiangsu-xuanneng' ); ?>
					</a>
				</section>
			</article>
			<?php
		endwhile;
		?>
	</main>

<?php
get_footer();
