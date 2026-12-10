<?php
/**
 * About page template.
 *
 * Template Name: About
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hero_image = jsxn_get_page_image_url( 'hero_image', 'jsxn_about_entrance_banner_image' );
$hero_image = $hero_image ? $hero_image : (string) get_option( 'jsxn_about_entrance_image', '' );
$hero_image = $hero_image ? $hero_image : (string) get_option( 'jsxn_contact_hero_image', '' );
$hero_style = $hero_image
	? sprintf( ' style="%s"', esc_attr( sprintf( '--contact-hero-image: url(%s);', $hero_image ) ) )
	: '';
$entrance_image   = jsxn_get_page_image_url( 'entrance_image', 'jsxn_about_entrance_image' );
$culture_image    = function_exists( 'get_field' ) ? get_field( 'culture_image' ) : null;
$culture_image_id = 0;

if ( is_array( $culture_image ) && ! empty( $culture_image['ID'] ) ) {
	$culture_image_id = (int) $culture_image['ID'];
} elseif ( is_numeric( $culture_image ) ) {
	$culture_image_id = (int) $culture_image;
}

$certificate_source = jsxn_page_repeater( 'certificates', array() );

if ( empty( $certificate_source ) ) {
	$certificate_source = (array) get_option( 'jsxn_about_certificates', array() );
}

$certificates = array();

foreach ( $certificate_source as $certificate_row ) {
	if ( ! is_array( $certificate_row ) ) {
		continue;
	}

	$certificate_id = 0;

	if ( ! empty( $certificate_row['image'] ) ) {
		if ( is_array( $certificate_row['image'] ) ) {
			$certificate_id = isset( $certificate_row['image']['ID'] ) ? (int) $certificate_row['image']['ID'] : 0;
		} else {
			$certificate_id = (int) $certificate_row['image'];
		}
	} elseif ( ! empty( $certificate_row['id'] ) ) {
		$certificate_id = (int) $certificate_row['id'];
	}

	$certificate_url = $certificate_id ? (string) wp_get_attachment_url( $certificate_id ) : '';

	if ( ! $certificate_url && ! empty( $certificate_row['url'] ) ) {
		$certificate_url = (string) $certificate_row['url'];
	}

	if ( ! $certificate_url ) {
		continue;
	}

	$certificates[] = array(
		'id'  => $certificate_id,
		'url' => $certificate_url,
		'alt' => isset( $certificate_row['alt'] ) ? (string) $certificate_row['alt'] : '',
	);
}

$contact_url = jsxn_get_contact_url();
$cta_step    = $certificates ? '08' : '07';

$hero_title   = jsxn_page_field( 'hero_title', __( 'Built for heavy material. Engineered for continuous operation.', 'jiangsu-xuanneng' ) );
$hero_lead    = jsxn_page_field( 'hero_lead', __( 'Since 2015, JSDC has designed, manufactured and installed belt conveying systems for mining, ports, quarries and bulk material projects.', 'jiangsu-xuanneng' ) );
$intro_title  = jsxn_page_field( 'intro_title', __( 'A manufacturer, not a trading middleman.', 'jiangsu-xuanneng' ) );
$intro_extra  = jsxn_page_field( 'intro_extra', __( 'Our Wuxi facility combines standardized production, an in-house R&D lab and complete testing equipment. From belt conveyors to idlers, pulleys and storage systems, we serve cement, aggregate, mining and port projects at home and abroad.', 'jiangsu-xuanneng' ) );

$stats_default = array(
	array( 'value' => '2015', 'label' => __( 'Founded', 'jiangsu-xuanneng' ) ),
	array( 'value' => '26+', 'label' => __( 'Patents & awards', 'jiangsu-xuanneng' ) ),
	array( 'value' => '50+', 'label' => __( 'Industries served', 'jiangsu-xuanneng' ) ),
	array( 'value' => '300+', 'label' => __( 'Cities covered', 'jiangsu-xuanneng' ) ),
);
$stats = jsxn_page_repeater( 'stats', $stats_default );

$development_title = jsxn_page_field( 'development_title', __( 'A clear path from local workshop to global projects.', 'jiangsu-xuanneng' ) );
$timeline_default = array(
	array( 'year' => '2015', 'text' => __( 'Founded in Wuxi with a focus on energy-saving conveyor systems rather than low-cost imitation.', 'jiangsu-xuanneng' ) ),
	array( 'year' => '2015–2018', 'text' => __( 'Developed the JSDC energy-saving conveyor system with 10–25% energy efficiency improvement; obtained ISO9001, ISO14001 and ISO45001 certifications.', 'jiangsu-xuanneng' ) ),
	array( 'year' => '2019–Now', 'text' => __( 'Recognized as a national high-tech enterprise; built an IP portfolio of invention and utility model patents and upgraded automated production.', 'jiangsu-xuanneng' ) ),
	array( 'year' => __( 'Global', 'jiangsu-xuanneng' ), 'text' => __( 'Deployed self-developed conveying and silo technologies in 12 Belt and Road countries with 48-hour localized service response.', 'jiangsu-xuanneng' ) ),
	array( 'year' => __( 'Future', 'jiangsu-xuanneng' ), 'text' => __( 'Continue delivering heavy-duty conveying systems worldwide.', 'jiangsu-xuanneng' ) ),
);
$timeline = jsxn_page_repeater( 'timeline', $timeline_default );

$advantages_title = jsxn_page_field( 'advantages_title', __( 'Engineering depth backed by manufacturing scale.', 'jiangsu-xuanneng' ) );
$advantages_default = array(
	array( 'title' => __( 'Industry specialization', 'jiangsu-xuanneng' ), 'text' => __( '20 years serving central enterprises, with a full-chain team covering R&D, production and after-sales.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Self-developed systems', 'jiangsu-xuanneng' ), 'text' => __( 'Conveying and silo technologies applied in 12 Belt and Road countries; localized service network with 48-hour response.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Own factory', 'jiangsu-xuanneng' ), 'text' => __( 'Independent production from raw materials to finished goods, with one-stop ODM/OEM and 15–20% lower terminal cost through scale.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Energy-saving design', 'jiangsu-xuanneng' ), 'text' => __( 'Unique material formulation and manufacturing process reduce rolling friction and improve energy efficiency by 10–25%.', 'jiangsu-xuanneng' ) ),
);
$advantages = jsxn_page_repeater( 'advantages', $advantages_default );

$advantage_photos = jsxn_page_repeater( 'advantage_photos', array() );

$culture_title = jsxn_page_field( 'culture_title', __( 'Innovation, manufacturing and long-term responsibility.', 'jiangsu-xuanneng' ) );
$culture_leads_default = array(
	array( 'label' => __( 'Mission', 'jiangsu-xuanneng' ), 'text' => __( 'Create quality life through innovation and manufacturing.', 'jiangsu-xuanneng' ) ),
	array( 'label' => __( 'Vision', 'jiangsu-xuanneng' ), 'text' => __( 'Become a globally trusted benchmark for intelligent manufacturing.', 'jiangsu-xuanneng' ) ),
);
$culture_leads = jsxn_page_repeater( 'culture_leads', $culture_leads_default );

$culture_values_default = array(
	array( 'label' => __( 'Craftsmanship', 'jiangsu-xuanneng' ), 'text' => __( '20 years of dedicated manufacturing and the ultimate pursuit of product professionalism.', 'jiangsu-xuanneng' ) ),
	array( 'label' => __( 'Collaboration', 'jiangsu-xuanneng' ), 'text' => __( 'Seamless cross-department integration with 1+1>2 team efficiency.', 'jiangsu-xuanneng' ) ),
	array( 'label' => __( 'Responsibility', 'jiangsu-xuanneng' ), 'text' => __( 'Invest 5% of annual revenue in green production.', 'jiangsu-xuanneng' ) ),
	array( 'label' => __( 'Growth', 'jiangsu-xuanneng' ), 'text' => __( 'Employees receive an average of 300 hours of skill training per year.', 'jiangsu-xuanneng' ) ),
);
$culture_values = jsxn_page_repeater( 'culture_values', $culture_values_default );

$capabilities_title = jsxn_page_field( 'capabilities_title', __( 'Engineering support from first sketch to commissioning.', 'jiangsu-xuanneng' ) );
$capabilities_default = array(
	array( 'title' => __( 'Site survey', 'jiangsu-xuanneng' ), 'text' => __( 'Structural capacity analysis based on real site conditions.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Custom engineering', 'jiangsu-xuanneng' ), 'text' => __( 'Every conveyor is sized around material, capacity and distance.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( '3D drawing', 'jiangsu-xuanneng' ), 'text' => __( 'Fast drawing output to move from concept to layout quickly.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Fast delivery', 'jiangsu-xuanneng' ), 'text' => __( 'Short project cycles with installation and spare parts support.', 'jiangsu-xuanneng' ) ),
);
$capabilities = jsxn_page_repeater( 'capabilities', $capabilities_default );

$quality_title = jsxn_page_field( 'quality_title', __( 'Quality you can trace, capacity you can verify.', 'jiangsu-xuanneng' ) );
$quality_steps_default = array(
	array( 'title' => __( 'Shot blasting & painting', 'jiangsu-xuanneng' ), 'text' => __( 'Steel surfaces are shot blasted to remove rust and then painted with controlled coatings for corrosion protection.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'In-process control', 'jiangsu-xuanneng' ), 'text' => __( 'Welding, machining and dynamic balancing are verified at each production stage.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Final inspection', 'jiangsu-xuanneng' ), 'text' => __( 'Belt tracking, rotation and assembly performance are tested before shipment.', 'jiangsu-xuanneng' ) ),
);
$quality_steps = jsxn_page_repeater( 'quality_steps', $quality_steps_default );
$quality_photos = jsxn_page_repeater( 'quality_photos', array() );

$certificates_title = jsxn_page_field( 'certificates_title', __( 'Verified qualifications behind every project.', 'jiangsu-xuanneng' ) );
$cta_title = jsxn_page_field( 'cta_title', __( 'Have a bulk handling project?', 'jiangsu-xuanneng' ) );
$cta_lead  = jsxn_page_field( 'cta_lead', __( 'Share your material, capacity and site layout. Our engineers will recommend a configuration.', 'jiangsu-xuanneng' ) );
?>

	<main id="primary" class="site-main about-main">
		<section class="contact-hero about-hero"<?php echo $hero_style; ?>>
			<div class="home-container">
				<p class="home-eyebrow home-eyebrow--light">JSDC / <?php esc_html_e( 'About', 'jiangsu-xuanneng' ); ?></p>
				<h1><?php echo esc_html( $hero_title ); ?></h1>
				<p class="home-lead home-lead--light"><?php echo esc_html( $hero_lead ); ?></p>
			</div>
		</section>

		<section id="about-intro" class="home-section about-intro">
			<div class="home-container about-intro__grid">
				<div>
					<p class="home-eyebrow">01 / <?php esc_html_e( 'Who we are', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $intro_title ); ?></h2>
					<div class="about-intro__body"><?php the_content(); ?></div>
					<p><?php echo esc_html( $intro_extra ); ?></p>
				</div>
				<div class="about-stats">
					<?php foreach ( $stats as $stat ) : ?>
						<div class="about-stat">
							<strong><?php echo esc_html( isset( $stat['value'] ) ? $stat['value'] : '' ); ?></strong>
							<span><?php echo esc_html( isset( $stat['label'] ) ? $stat['label'] : '' ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section id="about-development" class="home-section about-timeline">
			<div class="home-container about-timeline__layout<?php echo $entrance_image ? '' : ' about-timeline__layout--no-media'; ?>">
				<div class="about-timeline__content">
					<p class="home-eyebrow">02 / <?php esc_html_e( 'Development', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $development_title ); ?></h2>
					<ol class="about-timeline__list">
						<?php foreach ( $timeline as $step ) : ?>
							<li class="about-timeline__item">
								<span class="about-timeline__year"><?php echo esc_html( $step['year'] ); ?></span>
								<p><?php echo esc_html( $step['text'] ); ?></p>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
				<?php if ( $entrance_image ) : ?>
					<figure class="about-section-media">
						<img
							src="<?php echo esc_url( $entrance_image ); ?>"
							alt="<?php echo esc_attr__( 'JSDC factory entrance in Wuxi, Jiangsu, China.', 'jiangsu-xuanneng' ); ?>"
							<?php echo jsxn_image_url_attributes( $entrance_image ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							loading="lazy"
							decoding="async"
						>
						<figcaption><?php esc_html_e( 'JSDC factory entrance in Wuxi, Jiangsu, China.', 'jiangsu-xuanneng' ); ?></figcaption>
					</figure>
				<?php endif; ?>
			</div>
		</section>

		<section id="about-advantages" class="home-section about-advantages">
			<div class="home-container about-advantages__layout<?php echo $advantage_photos ? '' : ' about-advantages__layout--no-media'; ?>">
				<?php if ( $advantage_photos ) : ?>
					<div class="about-advantages__photos">
						<?php foreach ( $advantage_photos as $photo ) : ?>
							<?php
							$photo_value = isset( $photo['image'] ) ? $photo['image'] : 0;
							if ( is_array( $photo_value ) ) {
								$photo_id = ! empty( $photo_value['ID'] ) ? (int) $photo_value['ID'] : 0;
							} else {
								$photo_id = (int) $photo_value;
							}
							?>
							<?php if ( $photo_id ) : ?>
								<figure class="about-advantage-photo">
									<?php
									echo wp_get_attachment_image(
										$photo_id,
										'medium_large',
										false,
										array(
											'alt'      => esc_attr__( 'JSDC conveyor manufacturing workshop.', 'jiangsu-xuanneng' ),
											'loading'  => 'lazy',
											'decoding' => 'async',
										)
									);
									?>
								</figure>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<div class="about-advantages__content">
					<p class="home-eyebrow">03 / <?php esc_html_e( 'Technical advantages', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $advantages_title ); ?></h2>
					<div class="about-advantages__grid">
						<?php foreach ( $advantages as $index => $advantage ) : ?>
							<article class="about-advantage">
								<span class="about-advantage__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
								<h3><?php echo esc_html( $advantage['title'] ); ?></h3>
								<p><?php echo esc_html( $advantage['text'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

		<section id="about-culture" class="home-section about-culture">
			<div class="home-container about-culture__layout<?php echo $culture_image_id ? '' : ' about-culture__layout--no-media'; ?>">
				<div class="about-culture__content">
					<p class="home-eyebrow">04 / <?php esc_html_e( 'Corporate culture', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $culture_title ); ?></h2>
					<div class="about-culture__lead">
						<?php foreach ( $culture_leads as $culture_item ) : ?>
							<article class="about-culture__item about-culture__item--lead">
								<span class="about-culture__label"><?php echo esc_html( $culture_item['label'] ); ?></span>
								<p><?php echo esc_html( $culture_item['text'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
					<div class="about-culture__values">
						<?php foreach ( $culture_values as $index => $culture_value ) : ?>
							<article class="about-culture__value">
								<span class="about-culture__value-num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
								<div>
									<h3><?php echo esc_html( $culture_value['label'] ); ?></h3>
									<p><?php echo esc_html( $culture_value['text'] ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
				<?php if ( $culture_image_id ) : ?>
					<figure class="about-section-media">
						<?php
						echo wp_get_attachment_image(
							$culture_image_id,
							'large',
							false,
							array(
								'alt'      => esc_attr__( 'Conveyor frames, pulleys and components in fabrication.', 'jiangsu-xuanneng' ),
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						);
						?>
						<figcaption><?php esc_html_e( 'Precision fabrication is built into every project.', 'jiangsu-xuanneng' ); ?></figcaption>
					</figure>
				<?php endif; ?>
			</div>
		</section>

		<section id="about-capabilities" class="home-section about-capabilities">
			<div class="home-container">
				<p class="home-eyebrow home-eyebrow--light">05 / <?php esc_html_e( 'Core capabilities', 'jiangsu-xuanneng' ); ?></p>
				<h2><?php echo esc_html( $capabilities_title ); ?></h2>
				<div class="about-capabilities__grid">
					<?php foreach ( $capabilities as $index => $capability ) : ?>
						<?php
						$image_value = isset( $capability['image'] ) ? $capability['image'] : 0;
						if ( is_array( $image_value ) ) {
							$image_id = ! empty( $image_value['ID'] ) ? (int) $image_value['ID'] : 0;
						} else {
							$image_id = (int) $image_value;
						}
						?>
						<article class="about-capability">
							<?php if ( $image_id ) : ?>
								<?php
								echo wp_get_attachment_image(
									$image_id,
									'large',
									false,
									array(
										'alt'      => esc_attr( $capability['title'] ),
										'loading'  => 'lazy',
										'decoding' => 'async',
									)
								);
								?>
							<?php endif; ?>
							<div class="about-capability__body">
								<span class="about-capability__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
								<h3><?php echo esc_html( $capability['title'] ); ?></h3>
								<p><?php echo esc_html( $capability['text'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section id="about-quality" class="home-section about-quality">
			<div class="home-container">
				<p class="home-eyebrow">06 / <?php esc_html_e( 'Quality & Capacity', 'jiangsu-xuanneng' ); ?></p>
				<h2><?php echo esc_html( $quality_title ); ?></h2>
				<div class="about-quality__steps">
					<?php foreach ( $quality_steps as $index => $quality_step ) : ?>
						<article class="about-quality__step">
							<span class="about-advantage__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<h3><?php echo esc_html( $quality_step['title'] ); ?></h3>
							<p><?php echo esc_html( $quality_step['text'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
				<?php if ( $quality_photos ) : ?>
					<div class="about-quality__gallery">
						<?php foreach ( $quality_photos as $quality_photo ) : ?>
							<?php
							$quality_image_value = isset( $quality_photo['image'] ) ? $quality_photo['image'] : 0;
							if ( is_array( $quality_image_value ) ) {
								$quality_image_id = ! empty( $quality_image_value['ID'] ) ? (int) $quality_image_value['ID'] : 0;
							} else {
								$quality_image_id = (int) $quality_image_value;
							}

							if ( ! $quality_image_id ) {
								continue;
							}

							$quality_caption = isset( $quality_photo['caption'] ) ? (string) $quality_photo['caption'] : '';
							?>
							<figure class="about-quality__shot">
								<?php
								echo wp_get_attachment_image(
									$quality_image_id,
									'medium_large',
									false,
									array(
										'alt'      => $quality_caption ? esc_attr( $quality_caption ) : esc_attr__( 'JSDC conveyor production workshop.', 'jiangsu-xuanneng' ),
										'loading'  => 'lazy',
										'decoding' => 'async',
									)
								);
								?>
								<?php if ( $quality_caption ) : ?>
									<figcaption><?php echo esc_html( $quality_caption ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( $certificates ) : ?>
			<section id="about-certificates" class="home-section about-certificates">
				<div class="home-container">
					<p class="home-eyebrow">07 / <?php esc_html_e( 'Certifications & patents', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $certificates_title ); ?></h2>
					<div class="about-certificates__slider">
						<button
							class="about-certificates__nav about-certificates__nav--prev"
							type="button"
							aria-label="<?php esc_attr_e( 'Previous certificate', 'jiangsu-xuanneng' ); ?>"
						>
						</button>
						<div class="about-certificates__track">
							<?php foreach ( $certificates as $index => $certificate ) : ?>
								<figure class="about-certificate">
									<?php
									$certificate_id  = ! empty( $certificate['id'] ) ? (int) $certificate['id'] : 0;
									$certificate_alt = ! empty( $certificate['alt'] ) ? $certificate['alt'] : __( 'JSDC certificate and patent document', 'jiangsu-xuanneng' );

									if ( $certificate_id && function_exists( 'jsxn_lightbox_image' ) ) :
										jsxn_lightbox_image(
											$certificate_id,
											'medium_large',
											array(
												'class'     => 'about-certificate__image',
												'alt'       => $certificate_alt,
												'loading'   => 'lazy',
												'decoding'  => 'async',
												'draggable' => 'false',
												'zoom_tip'  => __( 'Click to enlarge', 'jiangsu-xuanneng' ),
											)
										);
								else :
									$certificate_url = function_exists( 'jsxn_maybe_webp_url' ) ? jsxn_maybe_webp_url( $certificate['url'] ) : $certificate['url'];
									?>
									<img
										src="<?php echo esc_url( $certificate_url ); ?>"
										alt="<?php echo esc_attr( $certificate_alt ); ?>"
										<?php echo jsxn_image_url_attributes( $certificate_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										loading="lazy"
										decoding="async"
										draggable="false"
									>
								<?php endif; ?>
									<figcaption><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></figcaption>
								</figure>
							<?php endforeach; ?>
						</div>
						<button
							class="about-certificates__nav about-certificates__nav--next"
							type="button"
							aria-label="<?php esc_attr_e( 'Next certificate', 'jiangsu-xuanneng' ); ?>"
						>
						</button>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="home-section home-cta about-cta">
			<div class="home-container home-cta__grid">
				<div>
					<p class="home-eyebrow home-eyebrow--light"><?php echo esc_html( $cta_step ); ?> / <?php esc_html_e( 'Work with us', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $cta_title ); ?></h2>
					<p class="home-lead home-lead--light"><?php echo esc_html( $cta_lead ); ?></p>
				</div>
				<div class="home-cta__actions">
					<a class="button" href="<?php echo esc_url( $contact_url ); ?>">
						<?php esc_html_e( 'Request a Quote', 'jiangsu-xuanneng' ); ?>
						<span aria-hidden="true">→</span>
					</a>
				</div>
			</div>
		</section>
	</main>

<?php
get_footer();
