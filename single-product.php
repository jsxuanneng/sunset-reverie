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

	<main id="primary" class="site-main product-main">
		<?php
		while ( have_posts() ) :
			the_post();

			$hero_id       = jsxn_get_product_hero_id();
			$spec_rows     = jsxn_product_spec_rows();
			$key_features  = jsxn_get_product_field( 'key_features' );
			$gallery_ids   = jsxn_product_gallery_ids();
			$media_ids     = array_values( array_unique( array_merge( $hero_id ? array( (int) $hero_id ) : array(), $gallery_ids ) ) );
			$product_terms = get_the_terms( get_the_ID(), 'product_cat' );
			$inquiry_url   = jsxn_get_inquiry_url( jsxn_product_inquiry_line() );
			$related_cases = jsxn_get_related_case_posts( 3 );
			$related_components = jsxn_get_related_component_products( 3 );

			$buying_info_title = jsxn_get_product_field( 'buying_info_title' );
			$buying_info_title = $buying_info_title ? $buying_info_title : __( 'Buying information', 'jiangsu-xuanneng' );

			$buying_rows      = jsxn_get_product_field( 'buying_info' );
			$buying_defaults = array(
				array( 'term' => __( 'Lead time', 'jiangsu-xuanneng' ), 'value' => __( 'Confirmed after engineering review and order confirmation.', 'jiangsu-xuanneng' ) ),
				array( 'term' => __( 'Customization', 'jiangsu-xuanneng' ), 'value' => __( 'Capacity, route, incline, material and discharge points are engineered per project.', 'jiangsu-xuanneng' ) ),
				array( 'term' => __( 'Installation', 'jiangsu-xuanneng' ), 'value' => __( 'Supervision, commissioning and training can be included in the scope.', 'jiangsu-xuanneng' ) ),
				array( 'term' => __( 'Trade terms', 'jiangsu-xuanneng' ), 'value' => 'FOB / CIF / CFR / EXW · T/T' ),
				array( 'term' => __( 'Spare parts', 'jiangsu-xuanneng' ), 'value' => __( 'Recommended spare parts list included with the quotation.', 'jiangsu-xuanneng' ) ),
			);
			if ( ! is_array( $buying_rows ) || empty( $buying_rows ) ) {
				$buying_rows = $buying_defaults;
			} else {
				foreach ( $buying_rows as &$buying_row ) {
					if ( is_array( $buying_row ) && isset( $buying_row['value'] ) ) {
						$buying_row['value'] = jsxn_trade_terms_with_exw( $buying_row['value'] );
					}
				}
				unset( $buying_row );
			}
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'product-single' ); ?>>
				<?php jsxn_product_breadcrumb(); ?>

				<header class="product-hero">
					<?php if ( ! empty( $media_ids ) ) : ?>
						<div class="product-hero__media">
							<?php jsxn_product_gallery( $media_ids ); ?>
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

						<div class="product-hero__actions">
							<a class="button" href="<?php echo esc_url( $inquiry_url ); ?>">
								<?php esc_html_e( 'Request a Quote', 'jiangsu-xuanneng' ); ?>
							</a>
							<?php
							$datasheet          = jsxn_product_datasheet();
							$datasheet_host     = wp_parse_url( $datasheet['url'], PHP_URL_HOST );
							$site_host          = wp_parse_url( home_url(), PHP_URL_HOST );
							$datasheet_external = $datasheet_host && $site_host && $datasheet_host !== $site_host;
							?>
							<a class="button button--ghost" href="<?php echo esc_url( $datasheet['url'] ); ?>"<?php echo $datasheet_external ? ' rel="noopener" target="_blank"' : ''; ?>>
								<?php echo esc_html( $datasheet['label'] ); ?>
							</a>
						</div>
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

				<section class="product-section product-purchase-info">
					<h2><?php echo esc_html( $buying_info_title ); ?></h2>
					<dl>
						<?php foreach ( $buying_rows as $row ) : ?>
							<?php if ( empty( $row['term'] ) && empty( $row['value'] ) ) : ?>
								<?php continue; ?>
							<?php endif; ?>
							<div>
								<dt><?php echo esc_html( isset( $row['term'] ) ? $row['term'] : '' ); ?></dt>
								<dd><?php echo esc_html( isset( $row['value'] ) ? $row['value'] : '' ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</section>

				<?php if ( ! empty( $related_cases ) ) : ?>
					<section class="product-section product-related-section">
						<h2><?php esc_html_e( 'Related project cases', 'jiangsu-xuanneng' ); ?></h2>
						<div class="product-related-grid">
							<?php foreach ( $related_cases as $case ) : ?>
								<?php $case_cover_id = jsxn_get_post_cover_id( $case->ID ); ?>
								<a class="product-related-card" href="<?php echo esc_url( get_permalink( $case ) ); ?>">
									<span class="product-related-card__media">
										<?php
										if ( $case_cover_id ) {
											echo wp_get_attachment_image(
												$case_cover_id,
												'medium_large',
												false,
												array(
													'class'    => 'product-related-card__image',
													'alt'      => jsxn_image_alt( $case_cover_id, get_the_title( $case ) ),
													'loading'  => 'lazy',
													'decoding' => 'async',
												)
											);
										}
										?>
									</span>
									<span class="product-related-card__content">
										<span class="product-related-card__title"><?php echo esc_html( get_the_title( $case ) ); ?></span>
										<span class="product-related-card__link"><?php esc_html_e( 'Read case', 'jiangsu-xuanneng' ); ?> <span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span></span>
									</span>
								</a>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( ! empty( $related_components ) ) : ?>
					<section class="product-section product-related-section product-related-section--components">
						<h2><?php esc_html_e( 'Related components', 'jiangsu-xuanneng' ); ?></h2>
						<div class="product-related-grid product-related-grid--compact">
							<?php foreach ( $related_components as $component ) : ?>
								<?php $component_image_id = jsxn_get_product_hero_id( $component->ID ); ?>
								<a class="product-related-card" href="<?php echo esc_url( get_permalink( $component ) ); ?>">
									<span class="product-related-card__media">
										<?php
										if ( $component_image_id ) {
											echo wp_get_attachment_image(
												$component_image_id,
												'medium_large',
												false,
												array(
													'class'    => 'product-related-card__image',
													'alt'      => jsxn_image_alt( $component_image_id, get_the_title( $component ) ),
													'loading'  => 'lazy',
													'decoding' => 'async',
												)
											);
										}
										?>
									</span>
									<span class="product-related-card__content">
										<span class="product-related-card__title"><?php echo esc_html( get_the_title( $component ) ); ?></span>
										<span class="product-related-card__link"><?php esc_html_e( 'View component', 'jiangsu-xuanneng' ); ?> <span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span></span>
									</span>
								</a>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

				<section class="product-section product-cta">
					<h2><?php esc_html_e( 'Need a Custom Conveying Solution?', 'jiangsu-xuanneng' ); ?></h2>
					<p><?php esc_html_e( 'Send your material, capacity and site conditions. Our team will recommend the right conveyor system.', 'jiangsu-xuanneng' ); ?></p>
					<a class="button" href="<?php echo esc_url( $inquiry_url ); ?>">
						<?php esc_html_e( 'Request a Quote', 'jiangsu-xuanneng' ); ?>
					</a>
				</section>
			</article>
			<?php
		endwhile;
		?>
		<a class="product-sticky-cta" href="<?php echo esc_url( $inquiry_url ); ?>"><?php esc_html_e( 'Request a Quote', 'jiangsu-xuanneng' ); ?></a>
	</main>

<?php
get_footer();
