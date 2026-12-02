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

$hero_title       = jsxn_get_home_field( 'hero_title' );
$hero_accent      = jsxn_get_home_field( 'hero_accent' );
$hero_subtitle    = jsxn_get_home_field( 'hero_subtitle' );
$hero_description = jsxn_get_home_field( 'hero_description' );
$hero_primary_url = jsxn_get_home_field( 'hero_primary_url' );

if ( ! $hero_title ) {
	$hero_title = __( 'Belt Conveyor Systems for Mining, Ports and Bulk Materials', 'jiangsu-xuanneng' );
}
if ( ! $hero_subtitle ) {
	$hero_subtitle = __( 'JSDC designs, manufactures and delivers complete belt conveying systems for continuous bulk material handling.', 'jiangsu-xuanneng' );
}
if ( ! $hero_description ) {
	$hero_description = __( 'From heavy-duty and overland conveyors to troughed, sidewall and incline systems, we engineer reliable conveying solutions around your material, capacity and site conditions.', 'jiangsu-xuanneng' );
}
if ( ! $hero_primary_url ) {
	$hero_primary_url = $products_url;
}

$hero_image  = jsxn_get_home_field( 'hero_image' );
$hero_slides = array();

foreach ( range( 1, 3 ) as $slide_number ) {
	$slide   = jsxn_get_home_field( 'hero_slide_' . $slide_number . '_image' );
	$caption = jsxn_get_home_field( 'hero_slide_' . $slide_number . '_caption' );

	if ( ( is_array( $slide ) && ! empty( $slide['ID'] ) ) || is_numeric( $slide ) ) {
		$hero_slides[] = array(
			'image'   => $slide,
			'caption' => $caption,
		);
	}
}

if ( empty( $hero_slides ) && ( ( is_array( $hero_image ) && ! empty( $hero_image['ID'] ) ) || is_numeric( $hero_image ) ) ) {
	$hero_slides[] = array(
		'image'   => $hero_image,
		'caption' => $hero_title,
	);
}

$has_hero_image = ! empty( $hero_slides );
$hero_cta_label = jsxn_get_home_field( 'hero_primary_label' );
$hero_cta_label = $hero_cta_label ? $hero_cta_label : __( 'Explore Belt Conveyors', 'jiangsu-xuanneng' );
$inquiry_label  = jsxn_get_home_field( 'hero_secondary_label' );
$inquiry_label  = $inquiry_label ? $inquiry_label : __( 'Send Inquiry', 'jiangsu-xuanneng' );

$hero_title_html = esc_html( $hero_title );
if ( $hero_accent && false !== strpos( $hero_title, $hero_accent ) ) {
	$hero_title_html = str_replace(
		esc_html( $hero_accent ),
		'<span class="home-hero__accent">' . esc_html( $hero_accent ) . '</span>',
		$hero_title_html
	);
}

$hero_facts = array(
	array(
		'label' => __( 'Founded', 'jiangsu-xuanneng' ),
		'value' => __( '2015', 'jiangsu-xuanneng' ),
	),
	array(
		'label' => __( 'Quality system', 'jiangsu-xuanneng' ),
		'value' => 'ISO 9001',
	),
	array(
		'label' => __( 'Scope', 'jiangsu-xuanneng' ),
		'value' => __( 'Design to commissioning', 'jiangsu-xuanneng' ),
	),
	array(
		'label' => __( 'Location', 'jiangsu-xuanneng' ),
		'value' => __( 'Wuxi, China', 'jiangsu-xuanneng' ),
	),
);

$lines_title       = jsxn_get_home_field( 'lines_title' );
$lines_description = jsxn_get_home_field( 'lines_description' );
$lines_title       = $lines_title ? $lines_title : __( 'Belt Conveyor Solutions', 'jiangsu-xuanneng' );
$lines_description = $lines_description ? $lines_description : __( 'Heavy-duty, long-distance and custom belt conveyor systems for mining, ports, aggregate and cement plants.', 'jiangsu-xuanneng' );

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
$why_title = $why_title ? $why_title : __( 'Built for Continuous Bulk Handling', 'jiangsu-xuanneng' );

$why_description = jsxn_get_home_field( 'why_description' );
$why_description = $why_description ? $why_description : __( 'JSDC combines conveyor engineering, heavy-duty fabrication and project delivery for reliable long-term operation.', 'jiangsu-xuanneng' );

$reasons = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$reason_title = jsxn_get_home_field( 'why_' . $i . '_title' );
	$reason_text  = jsxn_get_home_field( 'why_' . $i . '_text' );

	if ( ! $reason_title ) {
		$reason_title = __( 'Project-specific Engineering', 'jiangsu-xuanneng' );
	}
	if ( ! $reason_text ) {
		$reason_text = __( 'Conveyor design based on material, capacity, route, incline and site conditions.', 'jiangsu-xuanneng' );
	}

	$reasons[] = array(
		'title' => $reason_title,
		'text'  => $reason_text,
	);
}

$industries = array(
	__( 'Cement & concrete', 'jiangsu-xuanneng' ),
	__( 'Mining & quarrying', 'jiangsu-xuanneng' ),
	__( 'Ports & terminals', 'jiangsu-xuanneng' ),
	__( 'Asphalt plants', 'jiangsu-xuanneng' ),
	__( 'Power & energy', 'jiangsu-xuanneng' ),
	__( 'Fertilizer & chemical', 'jiangsu-xuanneng' ),
);

$industry_scenes = array(
	array(
		'title' => __( 'Mining & quarrying', 'jiangsu-xuanneng' ),
		'text'  => __( 'High-capacity haulage from pit to crusher with fewer trucks and transfer points.', 'jiangsu-xuanneng' ),
		'image' => 'line_1_image',
	),
	array(
		'title' => __( 'Ports & terminals', 'jiangsu-xuanneng' ),
		'text'  => __( 'Continuous ship-to-shore and stockyard conveying for bulk terminals.', 'jiangsu-xuanneng' ),
		'image' => 'line_3_image',
	),
	array(
		'title' => __( 'Aggregate & cement', 'jiangsu-xuanneng' ),
		'text'  => __( 'Reliable transfer for quarry, crusher, kiln and storage systems.', 'jiangsu-xuanneng' ),
		'image' => 'line_4_image',
	),
);

$process_steps = array(
	array(
		'title' => __( 'Consultation', 'jiangsu-xuanneng' ),
		'text'  => __( 'Share material, capacity, distance and site layout.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Engineering', 'jiangsu-xuanneng' ),
		'text'  => __( 'We size the belt, drive, supports and discharge points.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Manufacturing', 'jiangsu-xuanneng' ),
		'text'  => __( 'Fabrication and quality checks in our Wuxi workshop.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Installation & service', 'jiangsu-xuanneng' ),
		'text'  => __( 'Delivery, commissioning and spare parts support.', 'jiangsu-xuanneng' ),
	),
);

$cta_title = jsxn_get_home_field( 'cta_title' );
$cta_title = $cta_title ? $cta_title : __( 'Need a Belt Conveyor for Your Project?', 'jiangsu-xuanneng' );

$cta_description = jsxn_get_home_field( 'cta_description' );
$cta_description = $cta_description ? $cta_description : __( 'Send material, capacity, belt width, conveying distance and site conditions. Our team will recommend the right configuration.', 'jiangsu-xuanneng' );

$cta_label = jsxn_get_home_field( 'cta_label' );
$cta_label = $cta_label ? $cta_label : __( 'Request a Quote', 'jiangsu-xuanneng' );

$cta_url = jsxn_get_home_field( 'cta_url' );
$cta_url = $cta_url ? $cta_url : $contact_url;

get_header();
?>

	<main id="primary" class="site-main home-main">
		<section class="home-hero<?php echo $has_hero_image ? '' : ' home-hero--no-image'; ?>">
			<?php foreach ( $hero_slides as $slide_index => $slide ) : ?>
				<input
					<?php checked( 1, $slide_index + 1 ); ?>
					class="home-carousel__state"
					type="radio"
					name="home-carousel"
					id="home-carousel-<?php echo esc_attr( $slide_index + 1 ); ?>"
				>
			<?php endforeach; ?>

			<?php if ( $has_hero_image ) : ?>
				<div class="home-carousel" aria-roledescription="carousel" aria-label="<?php echo esc_attr( $hero_title ); ?>">
					<div class="home-carousel__track">
						<?php foreach ( $hero_slides as $slide_index => $slide ) : ?>
							<?php
							$slide_id = is_array( $slide['image'] ) && ! empty( $slide['image']['ID'] ) ? (int) $slide['image']['ID'] : (int) $slide['image'];

							if ( ! $slide_id ) {
								continue;
							}

							$image_args = array(
								'class'    => 'home-carousel__image',
								'alt'      => $slide['caption'] ? $slide['caption'] : $hero_title,
								'decoding' => 'async',
							);

							$image_size = 'large';
							if ( 0 === $slide_index ) {
								$image_args['fetchpriority'] = 'high';
								$image_size                 = 'full';
							} else {
								$image_args['loading']       = 'lazy';
								$image_args['fetchpriority'] = 'low';
							}
							?>
							<figure class="home-carousel__slide">
								<?php echo wp_get_attachment_image( $slide_id, $image_size, false, $image_args ); ?>
							</figure>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $has_hero_image ) : ?>
				<div class="home-hero__captions" aria-hidden="true">
					<?php foreach ( $hero_slides as $slide_index => $slide ) : ?>
						<div class="home-hero__caption">
							<span class="home-hero__caption-num"><?php echo esc_html( sprintf( '%02d / %02d', $slide_index + 1, count( $hero_slides ) ) ); ?></span>
							<p><?php echo esc_html( $slide['caption'] ? $slide['caption'] : $hero_title ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<p class="home-hero__rail" aria-hidden="true">
				<span>Belt conveyor systems</span>
				<span class="home-hero__rail-line"></span>
				<span>Wuxi · China</span>
			</p>

			<div class="home-hero__layout">
				<div class="home-hero__inner">
					<nav class="home-hero__lines" aria-label="<?php esc_attr_e( 'Belt conveyor product lines', 'jiangsu-xuanneng' ); ?>">
						<?php foreach ( array_slice( $product_lines, 0, 5 ) as $line ) : ?>
							<a href="<?php echo esc_url( $line['url'] ); ?>"><?php echo esc_html( $line['title'] ); ?></a>
						<?php endforeach; ?>
					</nav>

					<h1><?php echo $hero_title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>

					<p class="home-hero__lead"><?php echo esc_html( $hero_subtitle ); ?></p>

					<div class="home-hero__actions">
						<a class="button" href="<?php echo esc_url( $hero_primary_url ); ?>">
							<?php echo esc_html( $hero_cta_label ); ?>
							<span aria-hidden="true">→</span>
						</a>
						<a class="button button--ghost" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $inquiry_label ); ?></a>
					</div>
				</div>

				<div class="home-hero__plate">
					<dl class="home-hero__facts">
						<?php foreach ( $hero_facts as $fact ) : ?>
							<div class="home-hero__fact">
								<dt><?php echo esc_html( $fact['label'] ); ?></dt>
								<dd><?php echo esc_html( $fact['value'] ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>

					<?php if ( count( $hero_slides ) > 1 ) : ?>
						<div class="home-hero__dots">
							<?php foreach ( $hero_slides as $slide_index => $slide ) : ?>
								<label class="home-hero__dot" for="home-carousel-<?php echo esc_attr( $slide_index + 1 ); ?>">
									<span class="screen-reader-text">
										<?php
										printf(
											/* translators: %d: slide number. */
											esc_html__( 'Show image %d', 'jiangsu-xuanneng' ),
											(int) ( $slide_index + 1 )
										);
										?>
									</span>
								</label>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section id="products" class="home-section home-products">
			<div class="home-container">
				<div class="home-section-head">
					<div>
						<p class="home-eyebrow">01 / <?php esc_html_e( 'Product lines', 'jiangsu-xuanneng' ); ?></p>
						<h2><?php echo esc_html( $lines_title ); ?></h2>
					</div>
					<p class="home-lead"><?php echo esc_html( $lines_description ); ?></p>
				</div>

				<div class="home-product-grid">
					<?php foreach ( array_slice( $product_lines, 0, 4 ) as $index => $line ) : ?>
						<a class="home-product-card" href="<?php echo esc_url( $line['url'] ); ?>">
							<span class="home-product-card__media">
								<span class="home-product-card__index"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
								<?php jsxn_home_image( $line['image'], 'home-product-card__image', false, $line['title'] ); ?>
							</span>
							<span class="home-product-card__body">
								<span>
									<span class="home-product-card__title"><?php echo esc_html( $line['title'] ); ?></span>
									<span class="home-product-card__desc"><?php echo esc_html( $line['text'] ); ?></span>
								</span>
								<span class="home-product-card__arrow" aria-hidden="true">→</span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>

				<div class="home-product-tags">
					<?php foreach ( array_slice( $product_lines, 4, 2 ) as $line ) : ?>
						<a class="home-product-tag" href="<?php echo esc_url( $line['url'] ); ?>">
							<span class="home-product-tag__label"><?php esc_html_e( 'Also available', 'jiangsu-xuanneng' ); ?></span>
							<span class="home-product-tag__title"><?php echo esc_html( $line['title'] ); ?></span>
							<span aria-hidden="true">→</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section id="why" class="home-section home-factory">
			<div class="home-container home-factory__grid">
				<div class="home-factory__media">
					<?php jsxn_home_image( 'why_image', 'home-factory__image', false, $why_title ); ?>
				</div>

				<div class="home-factory__content">
					<p class="home-eyebrow home-eyebrow--light">02 / <?php esc_html_e( 'Why JSDC', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $why_title ); ?></h2>
					<p class="home-lead home-lead--light"><?php echo esc_html( $why_description ); ?></p>

					<div class="home-factory__reasons">
						<?php foreach ( $reasons as $index => $reason ) : ?>
							<div class="home-factory__reason">
								<span class="home-factory__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
								<div>
									<h3><?php echo esc_html( $reason['title'] ); ?></h3>
									<p><?php echo esc_html( $reason['text'] ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

		<section id="industries" class="home-section home-industries">
			<div class="home-container">
				<div class="home-section-head">
					<div>
						<p class="home-eyebrow">03 / <?php esc_html_e( 'Industries', 'jiangsu-xuanneng' ); ?></p>
						<h2><?php esc_html_e( 'Built for the materials you actually move.', 'jiangsu-xuanneng' ); ?></h2>
					</div>
					<p class="home-lead"><?php esc_html_e( 'Cement, aggregate, coal, fertilizer and asphalt each behave differently in a conveyor. We size the belt, drive and discharge around the material, not the catalogue.', 'jiangsu-xuanneng' ); ?></p>
				</div>

				<div class="home-industry-scenes">
					<?php foreach ( $industry_scenes as $scene ) : ?>
						<article class="home-industry-scene">
							<span class="home-industry-scene__media">
								<?php jsxn_home_image( $scene['image'], 'home-industry-scene__image', false, $scene['title'] ); ?>
							</span>
							<span class="home-industry-scene__body">
								<h3><?php echo esc_html( $scene['title'] ); ?></h3>
								<p><?php echo esc_html( $scene['text'] ); ?></p>
							</span>
						</article>
					<?php endforeach; ?>
				</div>

				<ul class="home-industry-tags">
					<?php foreach ( $industries as $index => $industry ) : ?>
						<li class="home-industry-tag">
							<span><?php echo esc_html( $industry ); ?></span>
							<span class="home-industry-tag__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<section id="process" class="home-section home-process">
			<div class="home-container">
				<div class="home-section-head">
					<div>
						<p class="home-eyebrow">04 / <?php esc_html_e( 'How we work', 'jiangsu-xuanneng' ); ?></p>
						<h2><?php esc_html_e( 'From your material to a running conveyor.', 'jiangsu-xuanneng' ); ?></h2>
					</div>
					<p class="home-lead"><?php esc_html_e( 'One accountable team from first calculation to commissioning and spare parts.', 'jiangsu-xuanneng' ); ?></p>
				</div>

				<ol class="home-process-grid">
					<?php foreach ( $process_steps as $index => $step ) : ?>
						<li class="home-process-step">
							<span class="home-process-step__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<h3><?php echo esc_html( $step['title'] ); ?></h3>
							<p><?php echo esc_html( $step['text'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<section id="contact" class="home-section home-cta">
			<div class="home-container home-cta__grid">
				<div>
					<p class="home-eyebrow home-eyebrow--light">05 / <?php esc_html_e( 'Request a quote', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $cta_title ); ?></h2>
					<p class="home-lead home-lead--light"><?php echo esc_html( $cta_description ); ?></p>
				</div>
				<div class="home-cta__actions">
					<a class="button" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $cta_label ); ?>
						<span aria-hidden="true">→</span>
					</a>
				</div>
			</div>
		</section>
	</main>

<?php
get_footer();
