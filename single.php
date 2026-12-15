<?php
/**
 * Single insight article template.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<main id="primary" class="site-main article-main">
		<?php
		while ( have_posts() ) :
			the_post();

			$categories    = get_the_category();
			$category_id   = $categories ? (int) $categories[0]->term_id : 0;
			$related_posts = new WP_Query(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => 3,
					'post__not_in'        => array( get_the_ID() ),
					'cat'                 => $category_id,
					'ignore_sticky_posts' => true,
				)
			);
			if ( ! $related_posts->have_posts() ) {
				$related_posts = new WP_Query(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => 3,
						'post__not_in'        => array( get_the_ID() ),
						'ignore_sticky_posts' => true,
					)
				);
			}
			$related_products = new WP_Query(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 2,
					'no_found_rows'  => true,
				)
			);

			$toc_items    = array();
			$section_index = 0;
			$article_content = apply_filters( 'the_content', get_post_field( 'post_content', get_the_ID() ) );
			$article_content = preg_replace_callback(
				'/<h([23])([^>]*)>(.*?)<\/h\1>/i',
				function ( $matches ) use ( &$toc_items, &$section_index ) {
					$section_index++;
					$anchor = 'article-section-' . $section_index;
					$label  = wp_strip_all_tags( $matches[3] );
					$attrs  = preg_replace( '/\s+id=["\'][^"\']*["\']/i', '', $matches[2] );
					$toc_items[] = array(
						'anchor' => $anchor,
						'label'  => $label,
					);
					return '<h' . $matches[1] . $attrs . ' id="' . esc_attr( $anchor ) . '">' . $matches[3] . '</h' . $matches[1] . '>';
				},
				$article_content
			);
			$cover_id           = jsxn_get_post_cover_id();
			$show_article_cover = $cover_id && jsxn_show_post_cover();
			$is_project_case    = jsxn_is_project_case();
			?>

			<article class="article-hero<?php echo $is_project_case ? ' article-hero--case' : ''; ?>">
				<div class="home-container">
					<?php jsxn_breadcrumb(); ?>
					<h1><?php the_title(); ?></h1>
					<p class="article-hero__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<span aria-hidden="true">·</span>
						<span><?php echo esc_html( get_the_author() ); ?></span>
					</p>
					<?php if ( $is_project_case && has_excerpt() ) : ?>
						<p class="article-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</article>

			<?php if ( $show_article_cover ) : ?>
				<div class="home-container article-image">
					<?php echo wp_get_attachment_image( $cover_id, 'large', false, array( 'alt' => jsxn_image_alt( $cover_id, get_the_title() ), 'decoding' => 'async' ) ); ?>
				</div>
			<?php endif; ?>

			<section class="article-body<?php echo $show_article_cover ? '' : ' article-body--no-cover'; ?>">
				<div class="home-container article-layout">
					<div class="article-content entry-content">
						<?php
						echo $article_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						wp_link_pages(
							array(
								'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'jiangsu-xuanneng' ),
								'after'  => '</div>',
							)
						);
						?>
					</div>
					<aside class="article-aside">
						<?php if ( $is_project_case ) : ?>
							<div class="article-case__facts">
								<h2><?php esc_html_e( 'Project at a glance', 'jiangsu-xuanneng' ); ?></h2>
								<dl>
									<?php if ( $categories ) : ?>
										<dt><?php esc_html_e( 'Category', 'jiangsu-xuanneng' ); ?></dt>
										<dd><?php echo esc_html( $categories[0]->name ); ?></dd>
									<?php endif; ?>
									<dt><?php esc_html_e( 'Published', 'jiangsu-xuanneng' ); ?></dt>
									<dd><?php echo esc_html( get_the_date() ); ?></dd>
								</dl>
							</div>
						<?php endif; ?>
						<?php if ( $toc_items ) : ?>
							<nav class="article-toc" aria-label="<?php esc_attr_e( 'In this article', 'jiangsu-xuanneng' ); ?>">
								<h2><?php esc_html_e( 'In this article', 'jiangsu-xuanneng' ); ?></h2>
								<ol>
									<?php foreach ( $toc_items as $toc_item ) : ?>
										<li><a href="#<?php echo esc_attr( $toc_item['anchor'] ); ?>"><?php echo esc_html( $toc_item['label'] ); ?></a></li>
									<?php endforeach; ?>
								</ol>
							</nav>
						<?php endif; ?>
						<div class="article-aside__box">
							<h2><?php esc_html_e( 'Need a solution?', 'jiangsu-xuanneng' ); ?></h2>
							<p><?php esc_html_e( 'Our engineers can size a conveyor around your material and site.', 'jiangsu-xuanneng' ); ?></p>
							<a class="button" href="<?php echo esc_url( jsxn_get_contact_url() ); ?>">
								<?php esc_html_e( 'Get a Quote', 'jiangsu-xuanneng' ); ?>
							</a>
						</div>
					</aside>
				</div>
			</section>

			<?php if ( $related_products->have_posts() ) : ?>
				<section class="home-section article-related<?php echo $is_project_case ? ' article-related--case' : ''; ?>">
					<div class="home-container">
						<?php if ( $is_project_case ) : ?>
							<p class="home-eyebrow"><?php esc_html_e( 'Project case', 'jiangsu-xuanneng' ); ?></p>
							<h2><?php esc_html_e( 'Equipment used in this project.', 'jiangsu-xuanneng' ); ?></h2>
							<div class="product-related-grid">
								<?php
								while ( $related_products->have_posts() ) :
									$related_products->the_post();
									$product_image_id = jsxn_get_product_hero_id();
									?>
									<a class="product-related-card" href="<?php the_permalink(); ?>">
										<span class="product-related-card__media">
											<?php
											if ( $product_image_id ) {
												echo wp_get_attachment_image(
													$product_image_id,
													'medium_large',
													false,
													array(
														'class'    => 'product-related-card__image',
														'alt'      => jsxn_image_alt( $product_image_id, get_the_title() ),
														'loading'  => 'lazy',
														'decoding' => 'async',
													)
												);
											}
											?>
										</span>
										<span class="product-related-card__content">
											<span class="product-related-card__title"><?php the_title(); ?></span>
											<span class="product-related-card__link"><?php esc_html_e( 'View Product', 'jiangsu-xuanneng' ); ?> <span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span></span>
										</span>
									</a>
									<?php
								endwhile;
								wp_reset_postdata();
								?>
							</div>
						<?php else : ?>
							<p class="home-eyebrow"><?php esc_html_e( 'Related products', 'jiangsu-xuanneng' ); ?></p>
							<h2><?php esc_html_e( 'Equipment mentioned in this article.', 'jiangsu-xuanneng' ); ?></h2>
							<div class="article-related__grid">
								<?php
								while ( $related_products->have_posts() ) :
									$related_products->the_post();
									?>
									<a class="article-related__product" href="<?php the_permalink(); ?>">
										<span><?php the_title(); ?></span>
										<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
									</a>
									<?php
								endwhile;
								wp_reset_postdata();
								?>
							</div>
						<?php endif; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( $related_posts->have_posts() ) : ?>
				<section class="home-section article-related article-related--posts">
					<div class="home-container">
						<p class="home-eyebrow"><?php esc_html_e( 'More insights', 'jiangsu-xuanneng' ); ?></p>
						<h2><?php esc_html_e( 'Keep reading.', 'jiangsu-xuanneng' ); ?></h2>
						<div class="insights-grid">
							<?php
							while ( $related_posts->have_posts() ) :
								$related_posts->the_post();
								get_template_part( 'template-parts/content', 'insight-card' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'jiangsu-xuanneng' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'jiangsu-xuanneng' ) . '</span> <span class="nav-title">%title</span>',
				)
			);
			?>
		<?php endwhile; ?>
	</main>

<?php
get_footer();
