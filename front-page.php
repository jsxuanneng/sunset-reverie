<?php
/**
 * Conversion-focused front page.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$products_url = get_post_type_archive_link( 'product' );
$products_url = $products_url ? $products_url : home_url( '/products/' );
$contact_url  = jsxn_get_contact_url();

$hero_eyebrow     = jsxn_get_home_field( 'hero_eyebrow' );
$hero_title       = jsxn_get_home_field( 'hero_title' );
$hero_subtitle    = jsxn_get_home_field( 'hero_subtitle' );
$hero_description = jsxn_get_home_field( 'hero_description' );
$hero_primary_url = jsxn_get_home_field( 'hero_primary_url' );

if ( ! $hero_eyebrow ) {
	$hero_eyebrow = __( 'JSDC — Bulk Material Handling Systems', 'jiangsu-xuanneng' );
}
if ( ! $hero_title ) {
	$hero_title = __( 'Reliable Conveying Systems for Mining, Ports and Bulk Materials', 'jiangsu-xuanneng' );
}
if ( ! $hero_subtitle ) {
	$hero_subtitle = __( 'JSDC designs, manufactures and delivers complete conveying, stacking and storage systems.', 'jiangsu-xuanneng' );
}
if ( ! $hero_description ) {
	$hero_description = __( 'From bulk material conveying to ship loading and asphalt mixing plants, we provide project-specific engineering for demanding industrial applications.', 'jiangsu-xuanneng' );
}
if ( ! $hero_primary_url ) {
	$hero_primary_url = $products_url;
}

$hero_image = jsxn_get_home_field( 'hero_image' );
$hero_slides = array();

foreach ( range( 1, 3 ) as $slide_number ) {
	$slide = jsxn_get_home_field( 'hero_slide_' . $slide_number . '_image' );

	if ( ( is_array( $slide ) && ! empty( $slide['ID'] ) ) || is_numeric( $slide ) ) {
		$hero_slides[] = $slide;
	}
}

if ( empty( $hero_slides ) && ( ( is_array( $hero_image ) && ! empty( $hero_image['ID'] ) ) || is_numeric( $hero_image ) ) ) {
	$hero_slides[] = $hero_image;
}

$has_hero_image = ! empty( $hero_slides );
$hero_cta_label  = jsxn_get_home_field( 'hero_primary_label' );
$hero_cta_label  = $hero_cta_label ? $hero_cta_label : __( 'View Products', 'jiangsu-xuanneng' );
$inquiry_label   = jsxn_get_home_field( 'hero_secondary_label' );
$inquiry_label   = $inquiry_label ? $inquiry_label : __( 'Send Inquiry', 'jiangsu-xuanneng' );

$lines_title       = jsxn_get_home_field( 'lines_title' );
$lines_description = jsxn_get_home_field( 'lines_description' );
$lines_title       = $lines_title ? $lines_title : __( 'Our Product Lines', 'jiangsu-xuanneng' );
$lines_description = $lines_description ? $lines_description : __( 'From single conveyors to complete bulk handling systems.', 'jiangsu-xuanneng' );

$default_lines = array(
	array(
		'title' => __( 'Heavy Duty Belt Conveyor', 'jiangsu-xuanneng' ),
		'text'  => __( 'High-capacity conveying for large bulk materials in mining, ports and heavy industry.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Troughed Belt Conveyor', 'jiangsu-xuanneng' ),
		'text'  => __( 'The proven design for continuous bulk conveying with stable belt tracking and reduced spillage.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Overland Belt Conveyor', 'jiangsu-xuanneng' ),
		'text'  => __( 'Long-distance conveying across complex terrain, reducing truck haulage and transfer points.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Sidewall & Incline Belt Conveyor', 'jiangsu-xuanneng' ),
		'text'  => __( 'Space-saving conveying at steep angles with corrugated sidewalls and cross cleats.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Conveyor Components', 'jiangsu-xuanneng' ),
		'text'  => __( 'Idlers, pulleys and wear parts engineered for reliable conveyor operation.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Custom Conveyor Systems', 'jiangsu-xuanneng' ),
		'text'  => __( 'EPC-ready design, fabrication and project integration for complete belt conveyor systems.', 'jiangsu-xuanneng' ),
	),
);

$product_lines = array();
for ( $i = 1; $i <= 6; $i++ ) {
	$title = jsxn_get_home_field( 'line_' . $i . '_title' );
	if ( ! $title ) {
		$title = $default_lines[ $i - 1 ]['title'];
	}

	$text = jsxn_get_home_field( 'line_' . $i . '_description' );
	if ( ! $text ) {
		$text = $default_lines[ $i - 1 ]['text'];
	}

	$url = jsxn_get_home_field( 'line_' . $i . '_url' );
	if ( ! $url ) {
		$url = $products_url;
	}

	$product_lines[] = array(
		'title' => $title,
		'text'  => $text,
		'url'   => $url,
		'image' => 'line_' . $i . '_image',
	);
}

$why_title = jsxn_get_home_field( 'why_title' );
$why_title = $why_title ? $why_title : __( 'Why Choose JSDC', 'jiangsu-xuanneng' );

$default_reasons = array(
	array(
		'title' => __( 'Project-grade Engineering', 'jiangsu-xuanneng' ),
		'text'  => __( 'Design, manufacturing, procurement and project integration for complete conveying systems.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Heavy-duty Manufacturing', 'jiangsu-xuanneng' ),
		'text'  => __( 'Larger rollers, stronger bearings and heavier frames for demanding bulk material conditions.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Global Project Experience', 'jiangsu-xuanneng' ),
		'text'  => __( 'Delivered systems for gold mines, asphalt plants and bulk ports with stable operating capacity.', 'jiangsu-xuanneng' ),
	),
);

$reasons = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$title = jsxn_get_home_field( 'why_' . $i . '_title' );
	$text  = jsxn_get_home_field( 'why_' . $i . '_text' );

	$reasons[] = array(
		'title' => $title ? $title : $default_reasons[ $i - 1 ]['title'],
		'text'  => $text ? $text : $default_reasons[ $i - 1 ]['text'],
	);
}

$featured_title = jsxn_get_home_field( 'featured_title' );
$featured_title = $featured_title ? $featured_title : __( 'Featured Products', 'jiangsu-xuanneng' );

$cta_title = jsxn_get_home_field( 'cta_title' );
$cta_title = $cta_title ? $cta_title : __( 'Need a Custom Conveying Solution?', 'jiangsu-xuanneng' );

$cta_description = jsxn_get_home_field( 'cta_description' );
$cta_description = $cta_description ? $cta_description : __( 'Send your material, capacity and site conditions. Our team will recommend the right system.', 'jiangsu-xuanneng' );

$cta_label = jsxn_get_home_field( 'cta_label' );
$cta_label = $cta_label ? $cta_label : __( 'Send Inquiry', 'jiangsu-xuanneng' );

$cta_url = jsxn_get_home_field( 'cta_url' );
$cta_url = $cta_url ? $cta_url : $contact_url;

get_header();
?>

	<main id="primary" class="site-main home-main">
		<section class="home-hero<?php echo $has_hero_image ? '' : ' home-hero--no-image'; ?>">
			<?php foreach ( $hero_slides as $slide_index => $slide ) : ?>
				<?php
				$slide_id = 0;

				if ( is_array( $slide ) && ! empty( $slide['ID'] ) ) {
					$slide_id = (int) $slide['ID'];
				} elseif ( is_numeric( $slide ) ) {
					$slide_id = (int) $slide;
				}
				?>
				<input
					<?php checked( 1, $slide_index + 1 ); ?>
					class="home-carousel__state"
					type="radio"
					name="home-carousel"
					id="home-carousel-<?php echo esc_attr( $slide_index + 1 ); ?>"
				>
			<?php endforeach; ?>

			<div class="home-hero__layout">
				<div class="home-hero__content">
					<p class="home-hero__eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></p>
					<h1><?php echo esc_html( $hero_title ); ?></h1>
					<p class="home-hero__subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
					<p class="home-hero__description"><?php echo esc_html( $hero_description ); ?></p>
					<div class="home-hero__actions">
						<a class="button" href="<?php echo esc_url( $hero_primary_url ); ?>"><?php echo esc_html( $hero_cta_label ); ?></a>
						<a class="button button--ghost" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $inquiry_label ); ?></a>
					</div>
				</div>

				<?php if ( $has_hero_image ) : ?>
					<div class="home-carousel" role="group" aria-roledescription="carousel" aria-label="<?php echo esc_attr( $hero_title ); ?>">
						<div class="home-carousel__track">
							<?php foreach ( $hero_slides as $slide_index => $slide ) : ?>
								<?php
								$slide_id = 0;

								if ( is_array( $slide ) && ! empty( $slide['ID'] ) ) {
									$slide_id = (int) $slide['ID'];
								} elseif ( is_numeric( $slide ) ) {
									$slide_id = (int) $slide;
								}

								if ( ! $slide_id ) {
									continue;
								}

								$image_args = array(
									'class'    => 'home-carousel__image',
									'alt'      => sprintf( '%s — %02d', $hero_title, $slide_index + 1 ),
									'decoding' => 'async',
								);

								if ( 0 === $slide_index ) {
									$image_args['fetchpriority'] = 'high';
								} else {
									$image_args['loading'] = 'lazy';
								}
								?>
								<figure class="home-carousel__slide">
									<?php echo wp_get_attachment_image( $slide_id, 'large', false, $image_args ); ?>
								</figure>
							<?php endforeach; ?>
						</div>

						<?php if ( count( $hero_slides ) > 1 ) : ?>
							<div class="home-carousel__pagination">
								<?php foreach ( $hero_slides as $slide_index => $slide ) : ?>
									<label class="home-carousel__dot" for="home-carousel-<?php echo esc_attr( $slide_index + 1 ); ?>">
										<span class="screen-reader-text">
											<?php
											printf(
												/* translators: %d: slide number. */
												esc_html__( 'Show image %d', 'jiangsu-xuanneng' ),
												(int) ( $slide_index + 1 )
											);
											?>
										</span>
										<span aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $slide_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<section class="home-section home-lines">
			<header class="home-section__header">
				<h2><?php echo esc_html( $lines_title ); ?></h2>
				<p><?php echo esc_html( $lines_description ); ?></p>
			</header>

			<div class="home-lines__grid">
				<?php foreach ( $product_lines as $line ) : ?>
					<a class="home-line" href="<?php echo esc_url( $line['url'] ); ?>">
						<span class="home-line__media">
							<?php jsxn_home_image( $line['image'], 'home-line__image', false, $line['title'] ); ?>
						</span>
						<span class="home-line__body">
							<span class="home-line__title"><?php echo esc_html( $line['title'] ); ?></span>
							<span class="home-line__text"><?php echo esc_html( $line['text'] ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="home-section home-why">
			<header class="home-section__header">
				<h2><?php echo esc_html( $why_title ); ?></h2>
			</header>

			<div class="home-why__grid">
				<?php foreach ( $reasons as $reason ) : ?>
					<article class="home-reason">
						<h3><?php echo esc_html( $reason['title'] ); ?></h3>
						<p><?php echo esc_html( $reason['text'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( jsxn_get_home_field( 'why_image' ) ) : ?>
				<div class="home-why__media">
					<?php jsxn_home_image( 'why_image', 'home-why__image', false, $why_title ); ?>
				</div>
			<?php endif; ?>
		</section>

		<section class="home-section home-featured">
			<header class="home-section__header">
				<h2><?php echo esc_html( $featured_title ); ?></h2>
				<?php if ( jsxn_get_home_field( 'featured_description' ) ) : ?>
					<p><?php echo esc_html( jsxn_get_home_field( 'featured_description' ) ); ?></p>
				<?php endif; ?>
			</header>

			<?php
			$featured_query = new WP_Query(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 3,
					'no_found_rows'  => true,
					'orderby'        => 'date',
					'order'          => 'DESC',
				)
			);

			if ( $featured_query->have_posts() ) :
				?>
				<div class="product-grid<?php echo 1 === $featured_query->post_count ? ' product-grid--single' : ''; ?>">
					<?php
					while ( $featured_query->have_posts() ) :
						$featured_query->the_post();
						get_template_part( 'template-parts/content', 'product' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php endif; ?>
		</section>

		<section id="contact" class="home-section home-cta">
			<h2><?php echo esc_html( $cta_title ); ?></h2>
			<p><?php echo esc_html( $cta_description ); ?></p>
			<a class="button" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
		</section>
	</main>

<?php
get_footer();
