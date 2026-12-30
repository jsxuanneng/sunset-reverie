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
$about_url    = jsxn_get_about_url();
$insights_url = jsxn_get_insights_url();
$about_image_field = jsxn_get_home_field( 'company_image' );
$about_image  = '';

if ( is_array( $about_image_field ) && ! empty( $about_image_field['url'] ) ) {
	$about_image = (string) $about_image_field['url'];
} elseif ( is_numeric( $about_image_field ) ) {
	$about_image = (string) wp_get_attachment_url( (int) $about_image_field );
}

$about_image = $about_image ? $about_image : (string) get_option( 'jsxn_about_entrance_banner_image', '' );
$about_image = $about_image ? $about_image : (string) get_option( 'jsxn_about_entrance_image', '' );
if ( function_exists( 'jsxn_maybe_webp_url' ) ) {
	$about_image = jsxn_maybe_webp_url( $about_image );
}

$hero_title       = jsxn_get_home_field( 'hero_title' );
$hero_accent      = jsxn_get_home_field( 'hero_accent' );
$hero_subtitle    = jsxn_get_home_field( 'hero_subtitle' );
$hero_description = jsxn_get_home_field( 'hero_description' );
$hero_primary_url   = jsxn_get_home_field( 'hero_primary_url' );
$hero_secondary_url = jsxn_get_home_field( 'hero_secondary_url' );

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
if ( ! $hero_secondary_url ) {
	$hero_secondary_url = $contact_url;
}

$hero_image  = jsxn_get_home_field( 'hero_image' );
$hero_slides = array();

foreach ( range( 1, JSXN_HOME_HERO_SLIDES ) as $slide_number ) {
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
$quote_label    = jsxn_hero_cta_label( 'hero_secondary_label', __( 'Send Inquiry', 'jiangsu-xuanneng' ), __( 'Get a Quote', 'jiangsu-xuanneng' ) );
$products_label = jsxn_hero_cta_label( 'hero_primary_label', __( 'Explore Belt Conveyors', 'jiangsu-xuanneng' ), __( 'View Products', 'jiangsu-xuanneng' ) );
$hero_categories = jsxn_hero_categories();

$hero_title_html = esc_html( $hero_title );
if ( $hero_accent && false !== strpos( $hero_title, $hero_accent ) ) {
	$hero_title_html = str_replace(
		esc_html( $hero_accent ),
		'<span class="home-hero__accent">' . esc_html( $hero_accent ) . '</span>',
		$hero_title_html
	);
}

$projects_title = jsxn_get_home_field( 'projects_title' );
$projects_title = $projects_title ? $projects_title : __( 'Projects delivered worldwide', 'jiangsu-xuanneng' );

$projects = array();

for ( $i = 1; $i <= 3; $i++ ) {
	$title    = jsxn_get_home_field( 'project_' . $i . '_title' );
	$image    = jsxn_get_home_field( 'project_' . $i . '_image' );
	$country  = jsxn_get_home_field( 'project_' . $i . '_country' );
	$material = jsxn_get_home_field( 'project_' . $i . '_material' );
	$capacity = jsxn_get_home_field( 'project_' . $i . '_capacity' );
	$scope    = jsxn_get_home_field( 'project_' . $i . '_scope' );
	$link     = jsxn_get_home_field( 'project_' . $i . '_link' );

	if ( ! $country || ! $material ) {
		continue;
	}

	$projects[] = array(
		'title'    => $title ? $title : __( 'Bulk handling conveyor project', 'jiangsu-xuanneng' ),
		'image'    => $image ? 'project_' . $i . '_image' : '',
		'country'  => $country,
		'material' => $material,
		'capacity' => $capacity ? $capacity : __( 'Project-specific', 'jiangsu-xuanneng' ),
		'scope'    => $scope ? $scope : __( 'Confirmed during engineering', 'jiangsu-xuanneng' ),
		'link'     => $link ? $link : $insights_url,
	);
}

$has_projects  = ! empty( $projects );
$section_offset = $has_projects ? 0 : -1;

$trust_title = jsxn_get_home_field( 'trust_title' );
$trust_title = $trust_title ? $trust_title : __( 'Qualified for demanding projects', 'jiangsu-xuanneng' );
$export_countries = jsxn_get_home_field( 'export_countries' );
$export_countries = $export_countries ? $export_countries : __( '200+ customers served', 'jiangsu-xuanneng' );

$certifications = array(
	'ISO 9001',
	__( '26+ patents & awards', 'jiangsu-xuanneng' ),
	__( 'In-house engineering', 'jiangsu-xuanneng' ),
	__( 'Design to commissioning', 'jiangsu-xuanneng' ),
);
for ( $i = 1; $i <= 4; $i++ ) {
	$cert = jsxn_get_home_field( 'cert_' . $i );
	if ( $cert ) {
		$certifications[ $i - 1 ] = $cert;
	}
}

$home_certificates = jsxn_about_certificates();

$hero_fact_defaults = array(
	array(
		'label' => __( 'Founded', 'jiangsu-xuanneng' ),
		'value' => '2015',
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

$hero_facts = array();
foreach ( $hero_fact_defaults as $i => $fact ) {
	$step  = $i + 1;
	$label = jsxn_get_home_field( 'hero_fact_' . $step . '_label' );
	$value = jsxn_get_home_field( 'hero_fact_' . $step . '_value' );

	$hero_facts[] = array(
		'label' => $label ? $label : $fact['label'],
		'value' => $value ? $value : $fact['value'],
	);
}

$lines_title       = jsxn_get_home_field( 'lines_title' );
$lines_description = jsxn_get_home_field( 'lines_description' );
$lines_title       = $lines_title ? $lines_title : __( 'Product Categories', 'jiangsu-xuanneng' );
$lines_description = $lines_description ? $lines_description : __( 'Conveying systems, bulk handling equipment and components for mining, ports and industry.', 'jiangsu-xuanneng' );

$default_lines = array(
	array(
		'title' => __( 'Belt Conveyor', 'jiangsu-xuanneng' ),
		'text'  => __( 'Heavy-duty, long-distance and custom belt conveying systems for bulk materials.', 'jiangsu-xuanneng' ),
		'url'   => jsxn_product_category_url( 'belt-conveyor' ),
	),
	array(
		'title' => __( 'Screw Conveyor', 'jiangsu-xuanneng' ),
		'text'  => __( 'Enclosed screw conveying for powders, granules and industrial bulk materials.', 'jiangsu-xuanneng' ),
		'url'   => jsxn_product_category_url( 'screw-conveyor' ),
	),
	array(
		'title' => __( 'Bucket Elevator', 'jiangsu-xuanneng' ),
		'text'  => __( 'High-lift vertical handling of bulk materials with reliable bucket and belt design.', 'jiangsu-xuanneng' ),
		'url'   => jsxn_product_category_url( 'bucket-elevator' ),
	),
	array(
		'title' => __( 'Stacker Conveyor', 'jiangsu-xuanneng' ),
		'text'  => __( 'Radial, mobile, telescopic and luffing stacking systems for yards and ports.', 'jiangsu-xuanneng' ),
		'url'   => jsxn_product_category_url( 'stacker-conveyor' ),
	),
	array(
		'title' => __( 'Ship Loader', 'jiangsu-xuanneng' ),
		'text'  => __( 'Fixed, mobile, rail-mounted and telescopic loading solutions for bulk terminals.', 'jiangsu-xuanneng' ),
		'url'   => jsxn_product_category_url( 'ship-loader' ),
	),
	array(
		'title' => __( 'Mining/Terminal Silo', 'jiangsu-xuanneng' ),
		'text'  => __( 'Bulk storage and conveying interfaces for mining sites and bulk terminals.', 'jiangsu-xuanneng' ),
		'url'   => jsxn_product_category_url( 'mining-terminal-silo' ),
	),
	array(
		'title' => __( 'Conveyor Components', 'jiangsu-xuanneng' ),
		'text'  => __( 'Idlers, pulleys, belt cleaners and wear parts for reliable conveyor operation.', 'jiangsu-xuanneng' ),
		'url'   => jsxn_product_category_url( 'conveyor-components' ),
	),
);

$product_lines = array();
for ( $i = 1; $i <= 7; $i++ ) {
	$default  = $default_lines[ $i - 1 ];
	$title    = jsxn_get_home_field( 'line_' . $i . '_title' );
	$text     = jsxn_get_home_field( 'line_' . $i . '_description' );
	$url      = jsxn_get_home_field( 'line_' . $i . '_url' );

	if ( ! $title ) {
		$title = $default['title'];
	}
	if ( ! $text ) {
		$text = $default['text'];
	}
	if ( ! $url ) {
		$url = $default['url'];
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

$why_background_url = '';
foreach ( array( 'why_background_image', 'why_image' ) as $why_field_name ) {
	$why_field = jsxn_get_home_field( $why_field_name );
	if ( is_array( $why_field ) && ! empty( $why_field['url'] ) ) {
		$why_background_url = (string) $why_field['url'];
	} elseif ( is_numeric( $why_field ) ) {
		$why_background_url = (string) wp_get_attachment_url( (int) $why_field );
	} elseif ( is_string( $why_field ) ) {
		$why_background_url = $why_field;
	}
	if ( $why_background_url ) {
		break;
	}
}
if ( $why_background_url && 0 === strpos( $why_background_url, home_url( '/' ) ) ) {
	$why_background_url = wp_make_link_relative( $why_background_url );
}
$why_style = $why_background_url ? sprintf( ' style="%s"', esc_attr( sprintf( '--why-image: url(%s);', $why_background_url ) ) ) : '';

$why_reason_defaults = array(
	array(
		'title' => __( 'Project-specific Engineering', 'jiangsu-xuanneng' ),
		'text'  => __( 'Conveyor design based on material, capacity, route, incline and site conditions.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Heavy-duty Fabrication', 'jiangsu-xuanneng' ),
		'text'  => __( 'Larger pulleys, stronger bearings and heavier frames for demanding bulk material duty.', 'jiangsu-xuanneng' ),
	),
	array(
		'title' => __( 'Quality Control', 'jiangsu-xuanneng' ),
		'text'  => __( 'Incoming material inspection, fabrication checks, assembly and factory acceptance before shipment.', 'jiangsu-xuanneng' ),
	),
);

$reasons = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$reason_title = jsxn_get_home_field( 'why_' . $i . '_title' );
	$reason_text  = jsxn_get_home_field( 'why_' . $i . '_text' );

	if ( ! $reason_title ) {
		$reason_title = $why_reason_defaults[ $i - 1 ]['title'];
	}
	if ( ! $reason_text ) {
		$reason_text = $why_reason_defaults[ $i - 1 ]['text'];
	}

	$reasons[] = array(
		'title' => $reason_title,
		'text'  => $reason_text,
	);
}

$industry_defaults = array(
	__( 'Cement & concrete', 'jiangsu-xuanneng' ),
	__( 'Mining & quarrying', 'jiangsu-xuanneng' ),
	__( 'Ports & terminals', 'jiangsu-xuanneng' ),
	__( 'Asphalt plants', 'jiangsu-xuanneng' ),
	__( 'Power & energy', 'jiangsu-xuanneng' ),
	__( 'Fertilizer & chemical', 'jiangsu-xuanneng' ),
);

$industries = array();

foreach ( range( 1, 6 ) as $industry_index ) {
	$industry_value = jsxn_get_home_field( 'industry_tag_' . $industry_index );
	$industries[]   = $industry_value ? $industry_value : $industry_defaults[ $industry_index - 1 ];
}

$industry_scene_defaults = array(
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

$industry_scenes = array();

foreach ( range( 1, 3 ) as $scene_index ) {
	$default        = $industry_scene_defaults[ $scene_index - 1 ];
	$scene_title    = jsxn_get_home_field( 'industry_scene_' . $scene_index . '_title' );
	$scene_text     = jsxn_get_home_field( 'industry_scene_' . $scene_index . '_text' );
	$scene_image    = jsxn_get_home_field( 'industry_scene_' . $scene_index . '_image' );

	$industry_scenes[] = array(
		'title'      => $scene_title ? $scene_title : $default['title'],
		'text'       => $scene_text ? $scene_text : $default['text'],
		'image'      => $scene_image ? 'industry_scene_' . $scene_index . '_image' : $default['image'],
	);
}

$company_stat_defaults = array(
	array( 'value' => '2015', 'label' => __( 'Founded', 'jiangsu-xuanneng' ) ),
	array( 'value' => '26+', 'label' => __( 'Patents & awards', 'jiangsu-xuanneng' ) ),
	array( 'value' => '200+', 'label' => __( 'Customers served', 'jiangsu-xuanneng' ) ),
	array( 'value' => '3,000 t/h', 'label' => __( 'System capacity delivered', 'jiangsu-xuanneng' ) ),
);

$company_stats = array();

foreach ( range( 1, 4 ) as $stat_index ) {
	$default      = $company_stat_defaults[ $stat_index - 1 ];
	$stat_value   = jsxn_get_home_field( 'company_stat_' . $stat_index . '_value' );
	$stat_label   = jsxn_get_home_field( 'company_stat_' . $stat_index . '_label' );

	$company_stats[] = array(
		'value' => $stat_value ? $stat_value : $default['value'],
		'label' => $stat_label ? $stat_label : $default['label'],
	);
}

$process_title = jsxn_get_home_field( 'process_title' );
$process_title = $process_title ? $process_title : __( 'From your material to a running conveyor.', 'jiangsu-xuanneng' );

$process_description = jsxn_get_home_field( 'process_description' );
$process_description = $process_description ? $process_description : __( 'One accountable team from first calculation to commissioning and spare parts.', 'jiangsu-xuanneng' );

$process_defaults = array(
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

$process_steps = array();
foreach ( $process_defaults as $i => $process ) {
	$step = $i + 1;
	$title = jsxn_get_home_field( 'process_' . $step . '_title' );
	$text  = jsxn_get_home_field( 'process_' . $step . '_text' );
	$process_steps[] = array(
		'title' => $title ? $title : $process['title'],
		'text'  => $text ? $text : $process['text'],
	);
}

$projects_description = jsxn_get_home_field( 'projects_description' );
$projects_description = $projects_description ? $projects_description : __( 'Representative applications across mining, ports and bulk material handling. Project details are confirmed during engineering.', 'jiangsu-xuanneng' );

$insights_title = jsxn_get_home_field( 'insights_title' );
$insights_title = $insights_title ? $insights_title : __( 'Ideas, cases and engineering notes.', 'jiangsu-xuanneng' );

$cta_title = jsxn_get_home_field( 'cta_title' );
$cta_title = $cta_title ? $cta_title : __( 'Need a Belt Conveyor for Your Project?', 'jiangsu-xuanneng' );

$cta_description = jsxn_get_home_field( 'cta_description' );
$cta_description = $cta_description ? $cta_description : __( 'Send material, capacity, belt width, conveying distance and site conditions. Our team will recommend the right configuration.', 'jiangsu-xuanneng' );

$cta_label = jsxn_get_home_field( 'cta_label' );
$cta_label = $cta_label ? $cta_label : __( 'Request a Quote', 'jiangsu-xuanneng' );

$cta_url = jsxn_get_home_field( 'cta_url' );
$cta_url = $cta_url ? $cta_url : $contact_url;

$quick_form_id = function_exists( 'jsxn_quick_inquiry_form_id' ) ? jsxn_quick_inquiry_form_id() : 0;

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

							$figure_alt = $slide['caption'] ? $slide['caption'] : $hero_title;

							if ( 0 === $slide_index ) {
								$image_args = array(
									'class'         => 'home-carousel__image',
									'alt'           => $figure_alt,
									'decoding'      => 'async',
									'fetchpriority' => 'high',
								);
								if ( function_exists( 'jsxn_hero_lcp_image_sizes' ) ) {
									$image_args['sizes'] = jsxn_hero_lcp_image_sizes();
								}
								?>
								<figure class="home-carousel__slide">
									<?php echo wp_get_attachment_image( $slide_id, 'full', false, $image_args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</figure>
								<?php
							} else {
								$placeholder  = (string) wp_get_attachment_image_url( $slide_id, 'medium' );
								$large_url    = (string) wp_get_attachment_image_url( $slide_id, 'large' );
								$large_meta   = wp_get_attachment_image_src( $slide_id, 'large' );
								$large_srcset = (string) wp_get_attachment_image_srcset( $slide_id, 'large' );
								$large_sizes  = (string) wp_get_attachment_image_sizes( $slide_id, 'large' );
								?>
								<figure class="home-carousel__slide">
									<img
										class="home-carousel__image"
										src="<?php echo esc_url( $placeholder ); ?>"
										data-src="<?php echo esc_url( $large_url ); ?>"
										data-srcset="<?php echo esc_attr( $large_srcset ); ?>"
										data-sizes="<?php echo esc_attr( $large_sizes ); ?>"
										<?php if ( is_array( $large_meta ) ) : ?>
											width="<?php echo esc_attr( (string) $large_meta[1] ); ?>"
											height="<?php echo esc_attr( (string) $large_meta[2] ); ?>"
										<?php endif; ?>
										alt="<?php echo esc_attr( $figure_alt ); ?>"
										loading="lazy"
										decoding="async"
										fetchpriority="low"
									>
								</figure>
								<?php
							}
							?>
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
				<span><?php esc_html_e( 'Belt conveyor systems', 'jiangsu-xuanneng' ); ?></span>
				<span class="home-hero__rail-line"></span>
				<span><?php esc_html_e( 'Wuxi · China', 'jiangsu-xuanneng' ); ?></span>
			</p>

			<div class="home-hero__layout">
				<div class="home-hero__inner">
					<?php if ( $hero_categories ) : ?>
						<nav class="home-hero__chips" aria-label="<?php esc_attr_e( 'Product categories', 'jiangsu-xuanneng' ); ?>">
							<?php foreach ( $hero_categories as $category ) : ?>
								<a class="home-hero__chip" href="<?php echo esc_url( $category['url'] ); ?>"><?php echo esc_html( $category['name'] ); ?></a>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>

					<h1><?php echo $hero_title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>

					<p class="home-hero__lead"><?php echo esc_html( $hero_subtitle ); ?></p>

					<div class="home-hero__actions">
						<a class="button" href="<?php echo esc_url( $hero_secondary_url ); ?>">
							<?php echo esc_html( $quote_label ); ?>
							<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
						</a>
						<a class="button button--ghost" href="<?php echo esc_url( $hero_primary_url ); ?>"><?php echo esc_html( $products_label ); ?></a>
					</div>

					<p class="home-hero__response"><?php echo esc_html( jsxn_response_time() ); ?></p>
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
					<?php foreach ( array_slice( $product_lines, 0, 4 ) as $line ) : ?>
						<a class="home-product-card" href="<?php echo esc_url( $line['url'] ); ?>">
							<span class="home-product-card__media">
								<?php jsxn_home_image( $line['image'], 'home-product-card__image', false, $line['title'] ); ?>
							</span>
							<span class="home-product-card__body">
								<span>
									<span class="home-product-card__title"><?php echo esc_html( $line['title'] ); ?></span>
									<span class="home-product-card__desc"><?php echo esc_html( $line['text'] ); ?></span>
								</span>
								<span class="home-product-card__arrow" aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>

				<div class="home-product-tags">
					<?php foreach ( array_slice( $product_lines, 4, 3 ) as $line ) : ?>
						<a class="home-product-tag" href="<?php echo esc_url( $line['url'] ); ?>">
							<span class="home-product-tag__label"><?php esc_html_e( 'Also available', 'jiangsu-xuanneng' ); ?></span>
							<span class="home-product-tag__title"><?php echo esc_html( $line['title'] ); ?></span>
							<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section id="why" class="home-section home-factory"<?php echo $why_style; ?>>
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
						<h2><?php echo esc_html( jsxn_get_home_field( 'industries_title' ) ? jsxn_get_home_field( 'industries_title' ) : __( 'Built for the materials you actually move.', 'jiangsu-xuanneng' ) ); ?></h2>
					</div>
					<p class="home-lead"><?php echo esc_html( jsxn_get_home_field( 'industries_description' ) ? jsxn_get_home_field( 'industries_description' ) : __( 'Cement, aggregate, coal, fertilizer and asphalt each behave differently in a conveyor. We size the belt, drive and discharge around the material, not the catalogue.', 'jiangsu-xuanneng' ) ); ?></p>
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

		<?php if ( $has_projects ) : ?>
		<section id="projects" class="home-section home-projects">
			<div class="home-container">
				<div class="home-section-head">
					<div>
						<p class="home-eyebrow">04 / <?php esc_html_e( 'Featured projects', 'jiangsu-xuanneng' ); ?></p>
						<h2><?php echo esc_html( $projects_title ); ?></h2>
					</div>
					<p class="home-lead"><?php echo esc_html( $projects_description ); ?></p>
				</div>

				<div class="home-project-grid">
					<?php foreach ( $projects as $project ) : ?>
						<article class="home-project-card">
							<?php if ( $project['image'] ) : ?>
								<span class="home-project-card__media">
									<?php jsxn_home_image( $project['image'], 'home-project-card__image', false, $project['title'] ); ?>
								</span>
							<?php endif; ?>
							<p class="home-project-card__country"><?php echo esc_html( $project['country'] ); ?></p>
							<h3><?php echo esc_html( $project['title'] ); ?></h3>
							<dl>
								<div><dt><?php esc_html_e( 'Project material', 'jiangsu-xuanneng' ); ?></dt><dd><?php echo esc_html( $project['material'] ); ?></dd></div>
								<div><dt><?php esc_html_e( 'Project capacity', 'jiangsu-xuanneng' ); ?></dt><dd><?php echo esc_html( $project['capacity'] ); ?></dd></div>
								<div><dt><?php esc_html_e( 'Project scope', 'jiangsu-xuanneng' ); ?></dt><dd><?php echo esc_html( $project['scope'] ); ?></dd></div>
							</dl>
							<a href="<?php echo esc_url( $project['link'] ); ?>"><?php esc_html_e( 'View similar projects', 'jiangsu-xuanneng' ); ?> <span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span></a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<section id="trust" class="home-section home-trust">
			<div class="home-container home-trust__inner">
				<div>
					<p class="home-eyebrow home-eyebrow--light"><?php echo esc_html( sprintf( '%02d', 5 + $section_offset ) ); ?> / <?php esc_html_e( 'Qualification', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $trust_title ); ?></h2>
					<p class="home-lead home-lead--light"><?php echo esc_html( $export_countries ); ?></p>
				</div>
				<div class="home-trust__aside">
					<ul class="home-trust__badges">
						<?php foreach ( $certifications as $certification ) : ?>
							<li><?php echo esc_html( $certification ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php if ( $home_certificates ) : ?>
						<ul class="home-certificates">
							<?php foreach ( $home_certificates as $certificate ) : ?>
								<li class="home-certificate">
									<?php
									$certificate_alt = ! empty( $certificate['alt'] ) ? $certificate['alt'] : __( 'JSDC certificate and patent document', 'jiangsu-xuanneng' );

									if ( ! empty( $certificate['id'] ) && function_exists( 'jsxn_lightbox_image' ) ) :
										jsxn_lightbox_image(
											(int) $certificate['id'],
											'medium',
											array(
												'class'     => 'home-certificate__image',
												'alt'       => $certificate_alt,
												'loading'   => 'lazy',
												'decoding'  => 'async',
												'draggable' => 'false',
											)
										);
									else :
										$certificate_url = function_exists( 'jsxn_maybe_webp_url' ) ? jsxn_maybe_webp_url( $certificate['url'] ) : $certificate['url'];
										?>
										<img
											class="home-certificate__image"
											src="<?php echo esc_url( $certificate_url ); ?>"
											alt="<?php echo esc_attr( $certificate_alt ); ?>"
											<?php echo jsxn_image_url_attributes( $certificate_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											loading="lazy"
											decoding="async"
											draggable="false"
										>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section id="process" class="home-section home-process">
			<div class="home-container">
				<div class="home-section-head">
					<div>
						<p class="home-eyebrow"><?php echo esc_html( sprintf( '%02d', 6 + $section_offset ) ); ?> / <?php esc_html_e( 'How we work', 'jiangsu-xuanneng' ); ?></p>
						<h2><?php echo esc_html( $process_title ); ?></h2>
					</div>
					<p class="home-lead"><?php echo esc_html( $process_description ); ?></p>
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

		<section id="company" class="home-section home-company">
			<div class="home-container home-company__grid">
				<div>
					<p class="home-eyebrow"><?php echo esc_html( sprintf( '%02d', 7 + $section_offset ) ); ?> / <?php esc_html_e( 'About JSDC', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( jsxn_get_home_field( 'company_title' ) ? jsxn_get_home_field( 'company_title' ) : __( 'Trusted manufacturer behind every conveyor.', 'jiangsu-xuanneng' ) ); ?></h2>
					<p class="home-lead">
						<?php echo esc_html( jsxn_get_home_field( 'company_description' ) ? jsxn_get_home_field( 'company_description' ) : __( 'Founded in 2015 in Wuxi, JSDC combines in-house engineering, standard production and complete testing. 26+ patents and awards support every custom conveying project.', 'jiangsu-xuanneng' ) ); ?>
					</p>
					<a class="home-company__link" href="<?php echo esc_url( $about_url ); ?>">
						<?php echo esc_html( jsxn_get_home_field( 'company_link_label' ) ? jsxn_get_home_field( 'company_link_label' ) : __( 'Learn about JSDC', 'jiangsu-xuanneng' ) ); ?>
						<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
					</a>
				</div>
				<div class="home-company__visual">
					<?php if ( $about_image ) : ?>
						<img
							class="home-company__image"
							src="<?php echo esc_url( $about_image ); ?>"
							alt="<?php esc_attr_e( 'JSDC factory entrance in Wuxi, Jiangsu, China.', 'jiangsu-xuanneng' ); ?>"
							<?php echo jsxn_image_url_attributes( $about_image ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							loading="lazy"
							decoding="async"
						>
					<?php endif; ?>
					<div class="home-company__stats">
						<?php foreach ( $company_stats as $stat ) : ?>
							<div class="home-company__stat">
								<strong><?php echo esc_html( $stat['value'] ); ?></strong>
								<span><?php echo esc_html( $stat['label'] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

		<?php
		$latest_args = array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
		);
		if ( function_exists( 'pll_current_language' ) && pll_current_language() ) {
			$latest_args['lang'] = pll_current_language();
		}
		$latest_query = new WP_Query( $latest_args );
		?>

		<?php if ( $latest_query->have_posts() ) : ?>
			<section id="insights" class="home-section home-insights">
				<div class="home-container">
					<div class="home-section-head">
						<div>
							<p class="home-eyebrow"><?php echo esc_html( sprintf( '%02d', 8 + $section_offset ) ); ?> / <?php esc_html_e( 'Insights', 'jiangsu-xuanneng' ); ?></p>
							<h2><?php echo esc_html( $insights_title ); ?></h2>
						</div>
						<a class="insight-card__link" href="<?php echo esc_url( $insights_url ); ?>">
							<?php esc_html_e( 'All articles', 'jiangsu-xuanneng' ); ?>
							<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
						</a>
					</div>
					<div class="insights-grid">
						<?php
						while ( $latest_query->have_posts() ) :
							$latest_query->the_post();
							get_template_part( 'template-parts/content', 'insight-card' );
						endwhile;
						?>
					</div>
				</div>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>

		<section id="contact" class="home-section home-cta">
			<div class="home-container home-cta__grid home-cta__grid--form">
				<div class="home-cta__copy">
					<p class="home-eyebrow home-eyebrow--light"><?php echo esc_html( sprintf( '%02d', 9 + $section_offset ) ); ?> / <?php esc_html_e( 'Request a quote', 'jiangsu-xuanneng' ); ?></p>
					<h2><?php echo esc_html( $cta_title ); ?></h2>
					<p class="home-lead home-lead--light"><?php echo esc_html( $cta_description ); ?></p>
					<a class="home-cta__link" href="<?php echo esc_url( $cta_url ); ?>">
						<?php esc_html_e( 'Full inquiry form', 'jiangsu-xuanneng' ); ?>
						<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
					</a>
				</div>
				<?php if ( $quick_form_id ) : ?>
					<div class="home-cta__form contact-form-card">
						<p class="home-cta__form-title"><?php esc_html_e( 'Quick inquiry', 'jiangsu-xuanneng' ); ?></p>
						<p class="home-cta__form-note"><?php esc_html_e( 'Four fields is enough to start. We will ask for the rest by e-mail.', 'jiangsu-xuanneng' ); ?></p>
						<?php echo do_shortcode( '[fluentform id="' . (int) $quick_form_id . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php else : ?>
					<div class="home-cta__actions">
						<a class="button" href="<?php echo esc_url( $cta_url ); ?>">
							<?php echo esc_html( $cta_label ); ?>
							<span aria-hidden="true"><?php echo esc_html( jsxn_arrow() ); ?></span>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</main>

<?php
get_footer();
