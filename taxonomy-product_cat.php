<?php
/**
 * Product category archive.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<main id="primary" class="site-main">
		<?php jsxn_breadcrumb(); ?>

		<header class="page-header">
			<?php
			the_archive_title( '<h1 class="page-title">', '</h1>' );
			$term = get_queried_object();
			if ( $term && ! empty( $term->description ) ) {
				echo '<div class="archive-description">' . wp_kses_post( $term->description ) . '</div>';
			}

			$category_intro = '';
			$category_faq_title = __( 'Frequently asked questions', 'jiangsu-xuanneng' );

			if ( $term && function_exists( 'get_field' ) ) {
				$intro = get_field( 'category_intro', $term );
				if ( is_string( $intro ) && '' !== $intro ) {
					$category_intro = $intro;
				}
				$faq_title = get_field( 'category_faq_title', $term );
				if ( is_string( $faq_title ) && '' !== $faq_title ) {
					$category_faq_title = $faq_title;
				}
			}

			$category_faqs = jsxn_category_faqs( $term );
			?>
		</header>

		<div class="product-archive-layout">
			<aside class="product-archive-sidebar">
				<?php get_template_part( 'template-parts/product', 'categories' ); ?>
			</aside>
			<div class="product-archive-content">
			<?php get_template_part( 'template-parts/product', 'loop' ); ?>

			<section class="category-seo-intro">
				<p>
					<?php
					if ( '' !== $category_intro ) {
						echo esc_html( $category_intro );
					} elseif ( $term && ! empty( $term->name ) ) {
						echo esc_html(
							sprintf(
								/* translators: %s: product category name. */
								__( 'JSDC engineers and manufactures %s for bulk material handling projects. Share your material, capacity, route and site conditions for a project-specific recommendation.', 'jiangsu-xuanneng' ),
								$term->name
							)
						);
					} else {
						esc_html_e( 'JSDC engineers and manufactures bulk material handling equipment. Share your material, capacity, route and site conditions for a project-specific recommendation.', 'jiangsu-xuanneng' );
					}
					?>
				</p>
			</section>

			<section class="category-faq">
				<h2><?php echo esc_html( $category_faq_title ); ?></h2>
				<?php foreach ( $category_faqs as $faq ) : ?>
					<?php if ( empty( $faq['question'] ) && empty( $faq['answer'] ) ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<details>
						<summary><?php echo esc_html( isset( $faq['question'] ) ? $faq['question'] : '' ); ?></summary>
						<p><?php echo esc_html( isset( $faq['answer'] ) ? $faq['answer'] : '' ); ?></p>
					</details>
				<?php endforeach; ?>
			</section>
			</div>
		</div>
	</main>

<?php
get_footer();
