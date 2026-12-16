<?php
/**
 * ACF fields for the conversion home page.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'jsxn_register_home_fields' );
/**
 * Register home page fields when ACF is active.
 */
function jsxn_register_home_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$fields = array();

	$fields[] = array(
		'key'           => 'field_jsxn_home_seo_title',
		'label'         => __( 'SEO Title', 'jiangsu-xuanneng' ),
		'name'          => 'seo_title',
		'type'          => 'text',
		'instructions'  => __( 'Leave empty to use theme default. Set per language.', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_seo_description',
		'label'         => __( 'SEO Description', 'jiangsu-xuanneng' ),
		'name'          => 'seo_description',
		'type'          => 'textarea',
		'rows'          => 3,
		'instructions'  => __( 'Leave empty to use theme default. Set per language.', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_hero_title',
		'label'   => __( 'Hero Title', 'jiangsu-xuanneng' ),
		'name'    => 'hero_title',
		'type'    => 'text',
	);

	$fields[] = array(
		'key'          => 'field_jsxn_home_hero_accent',
		'label'        => __( 'Hero Accent Word', 'jiangsu-xuanneng' ),
		'name'         => 'hero_accent',
		'type'         => 'text',
		'instructions' => __( 'A word or phrase already present in the hero title. It is highlighted in red.', 'jiangsu-xuanneng' ),
	);

	foreach ( range( 1, JSXN_HOME_HERO_SLIDES ) as $caption_number ) {
		$fields[] = array(
			'key'   => 'field_jsxn_home_hero_caption_' . $caption_number,
			'label' => sprintf( __( 'Hero Slide %d Caption', 'jiangsu-xuanneng' ), $caption_number ),
			'name'  => 'hero_slide_' . $caption_number . '_caption',
			'type'  => 'text',
		);
	}

	$fields[] = array(
		'key'     => 'field_jsxn_home_hero_subtitle',
		'label'   => __( 'Hero Subtitle', 'jiangsu-xuanneng' ),
		'name'    => 'hero_subtitle',
		'type'    => 'text',
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_hero_description',
		'label'   => __( 'Hero Description', 'jiangsu-xuanneng' ),
		'name'    => 'hero_description',
		'type'    => 'textarea',
		'rows'    => 3,
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$fields[] = array(
			'key'   => 'field_jsxn_home_hero_fact_' . $i . '_label',
			'label' => sprintf( __( 'Statistic %d Label', 'jiangsu-xuanneng' ), $i ),
			'name'  => 'hero_fact_' . $i . '_label',
			'type'  => 'text',
		);

		$fields[] = array(
			'key'   => 'field_jsxn_home_hero_fact_' . $i . '_value',
			'label' => sprintf( __( 'Statistic %d Value', 'jiangsu-xuanneng' ), $i ),
			'name'  => 'hero_fact_' . $i . '_value',
			'type'  => 'text',
		);
	}

	$fields[] = array(
		'key'           => 'field_jsxn_home_hero_image',
		'label'         => __( 'Hero Image', 'jiangsu-xuanneng' ),
		'name'          => 'hero_image',
		'type'          => 'image',
		'return_format' => 'array',
		'preview_size'  => 'medium',
	);

	foreach ( range( 1, JSXN_HOME_HERO_SLIDES ) as $slide_number ) {
		$fields[] = array(
			'key'           => 'field_jsxn_home_hero_slide_' . $slide_number,
			'label'         => sprintf( __( 'Hero Slide %d Image', 'jiangsu-xuanneng' ), $slide_number ),
			'name'          => 'hero_slide_' . $slide_number . '_image',
			'type'          => 'image',
			'instructions'  => __( 'Recommended 16:9, compressed JPEG/WebP. Slide 1 is the LCP image.', 'jiangsu-xuanneng' ),
			'return_format' => 'array',
			'preview_size'  => 'medium',
		);
	}

	$fields[] = array(
		'key'           => 'field_jsxn_home_hero_primary_label',
		'label'         => __( 'Primary CTA Label', 'jiangsu-xuanneng' ),
		'name'          => 'hero_primary_label',
		'type'          => 'text',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_hero_primary_url',
		'label'         => __( 'Primary CTA URL', 'jiangsu-xuanneng' ),
		'name'          => 'hero_primary_url',
		'type'          => 'url',
		'default_value' => home_url( '/products/' ),
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_hero_secondary_label',
		'label'         => __( 'Secondary CTA Label', 'jiangsu-xuanneng' ),
		'name'          => 'hero_secondary_label',
		'type'          => 'text',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_hero_secondary_url',
		'label'         => __( 'Secondary CTA URL', 'jiangsu-xuanneng' ),
		'name'          => 'hero_secondary_url',
		'type'          => 'url',
		'instructions'  => __( 'Leave empty to use the contact page of the current language.', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_lines_title',
		'label'   => __( 'Product Lines Title', 'jiangsu-xuanneng' ),
		'name'    => 'lines_title',
		'type'    => 'text',
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_lines_description',
		'label'   => __( 'Product Lines Description', 'jiangsu-xuanneng' ),
		'name'    => 'lines_description',
		'type'    => 'textarea',
		'rows'    => 3,
	);

	for ( $i = 1; $i <= 7; $i++ ) {
		$fields[] = array(
			'key'           => 'field_jsxn_home_line_' . $i . '_title',
			'label'         => sprintf( __( 'Product Line %d Title', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'line_' . $i . '_title',
			'type'          => 'text',
		);

		$fields[] = array(
			'key'           => 'field_jsxn_home_line_' . $i . '_description',
			'label'         => sprintf( __( 'Product Line %d Description', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'line_' . $i . '_description',
			'type'          => 'textarea',
			'rows'          => 3,
		);

		$fields[] = array(
			'key'           => 'field_jsxn_home_line_' . $i . '_image',
			'label'         => sprintf( __( 'Product Line %d Image', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'line_' . $i . '_image',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'thumbnail',
		);

		$fields[] = array(
			'key'  => 'field_jsxn_home_line_' . $i . '_url',
			'label' => sprintf( __( 'Product Line %d URL', 'jiangsu-xuanneng' ), $i ),
			'name' => 'line_' . $i . '_url',
			'type' => 'url',
		);
	}

	$fields[] = array(
		'key'     => 'field_jsxn_home_why_title',
		'label'   => __( 'Why JSDC Title', 'jiangsu-xuanneng' ),
		'name'    => 'why_title',
		'type'    => 'text',
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_why_description',
		'label'   => __( 'Why JSDC Description', 'jiangsu-xuanneng' ),
		'name'    => 'why_description',
		'type'    => 'textarea',
		'rows'    => 3,
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_why_image',
		'label'         => __( 'Why JSDC Image', 'jiangsu-xuanneng' ),
		'name'          => 'why_image',
		'type'          => 'image',
		'instructions'  => __( 'Factory or manufacturing image. Loaded below the fold; compressed WebP/AVIF preferred.', 'jiangsu-xuanneng' ),
		'return_format' => 'array',
		'preview_size'  => 'medium',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_why_background_image',
		'label'         => __( 'Why JSDC Background Image', 'jiangsu-xuanneng' ),
		'name'          => 'why_background_image',
		'type'          => 'image',
		'instructions'  => __( 'Optional section background image. Falls back to Why JSDC Image when empty.', 'jiangsu-xuanneng' ),
		'return_format' => 'array',
		'preview_size'  => 'medium',
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$fields[] = array(
			'key'   => 'field_jsxn_home_why_' . $i . '_title',
			'label' => sprintf( __( 'Reason %d Title', 'jiangsu-xuanneng' ), $i ),
			'name'  => 'why_' . $i . '_title',
			'type'  => 'text',
		);

		$fields[] = array(
			'key'   => 'field_jsxn_home_why_' . $i . '_text',
			'label' => sprintf( __( 'Reason %d Text', 'jiangsu-xuanneng' ), $i ),
			'name'  => 'why_' . $i . '_text',
			'type'  => 'textarea',
			'rows'  => 3,
		);
	}

	// Industries section.
	$fields[] = array(
		'key'           => 'field_jsxn_home_industries_title',
		'label'         => __( 'Industries Title', 'jiangsu-xuanneng' ),
		'name'          => 'industries_title',
		'type'          => 'text',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_industries_description',
		'label'         => __( 'Industries Description', 'jiangsu-xuanneng' ),
		'name'          => 'industries_description',
		'type'          => 'textarea',
		'rows'          => 3,
	);

	$industry_scenes = array(
		array(
			'key'   => 'field_jsxn_home_industry_scene_1',
			'label' => __( 'Industry Scene 1', 'jiangsu-xuanneng' ),
			'name'  => 'industry_scene_1',
		),
		array(
			'key'   => 'field_jsxn_home_industry_scene_2',
			'label' => __( 'Industry Scene 2', 'jiangsu-xuanneng' ),
			'name'  => 'industry_scene_2',
		),
		array(
			'key'   => 'field_jsxn_home_industry_scene_3',
			'label' => __( 'Industry Scene 3', 'jiangsu-xuanneng' ),
			'name'  => 'industry_scene_3',
		),
	);

	foreach ( $industry_scenes as $scene ) {
		$fields[] = array(
			'key'           => $scene['key'] . '_image',
			'label'         => sprintf( __( '%s Image', 'jiangsu-xuanneng' ), $scene['label'] ),
			'name'          => $scene['name'] . '_image',
			'type'          => 'image',
			'instructions'  => __( 'If empty, the matching product line image is used.', 'jiangsu-xuanneng' ),
			'return_format' => 'array',
			'preview_size'  => 'medium',
		);

		$fields[] = array(
			'key'   => $scene['key'] . '_title',
			'label' => sprintf( __( '%s Title', 'jiangsu-xuanneng' ), $scene['label'] ),
			'name'  => $scene['name'] . '_title',
			'type'  => 'text',
		);

		$fields[] = array(
			'key'   => $scene['key'] . '_text',
			'label' => sprintf( __( '%s Text', 'jiangsu-xuanneng' ), $scene['label'] ),
			'name'  => $scene['name'] . '_text',
			'type'  => 'textarea',
			'rows'  => 2,
		);
	}

	for ( $i = 1; $i <= 6; $i++ ) {
		$fields[] = array(
			'key'   => 'field_jsxn_home_industry_tag_' . $i,
			'label' => sprintf( __( 'Industry Tag %d', 'jiangsu-xuanneng' ), $i ),
			'name'  => 'industry_tag_' . $i,
			'type'  => 'text',
		);
	}

	// About JSDC section.
	$fields[] = array(
		'key'           => 'field_jsxn_home_company_title',
		'label'         => __( 'About JSDC Title', 'jiangsu-xuanneng' ),
		'name'          => 'company_title',
		'type'          => 'text',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_company_description',
		'label'         => __( 'About JSDC Description', 'jiangsu-xuanneng' ),
		'name'          => 'company_description',
		'type'          => 'textarea',
		'rows'          => 4,
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_company_link_label',
		'label'         => __( 'About JSDC Link Label', 'jiangsu-xuanneng' ),
		'name'          => 'company_link_label',
		'type'          => 'text',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_company_image',
		'label'         => __( 'About JSDC Image', 'jiangsu-xuanneng' ),
		'name'          => 'company_image',
		'type'          => 'image',
		'instructions'  => __( 'Factory or company building image. Falls back to the site option.', 'jiangsu-xuanneng' ),
		'return_format' => 'array',
		'preview_size'  => 'medium',
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$fields[] = array(
			'key'   => 'field_jsxn_home_company_stat_' . $i . '_value',
			'label' => sprintf( __( 'Statistic %d Value', 'jiangsu-xuanneng' ), $i ),
			'name'  => 'company_stat_' . $i . '_value',
			'type'  => 'text',
		);

		$fields[] = array(
			'key'   => 'field_jsxn_home_company_stat_' . $i . '_label',
			'label' => sprintf( __( 'Statistic %d Label', 'jiangsu-xuanneng' ), $i ),
			'name'  => 'company_stat_' . $i . '_label',
			'type'  => 'text',
		);
	}

	$fields[] = array(
		'key'           => 'field_jsxn_home_projects_title',
		'label'         => __( 'Featured Projects Title', 'jiangsu-xuanneng' ),
		'name'          => 'projects_title',
		'type'          => 'text',
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$fields[] = array(
			'key'           => 'field_jsxn_home_project_' . $i . '_title',
			'label'         => sprintf( __( 'Project %d Title', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'project_' . $i . '_title',
			'type'          => 'text',
		);

		$fields[] = array(
			'key'           => 'field_jsxn_home_project_' . $i . '_image',
			'label'         => sprintf( __( 'Project %d Image', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'project_' . $i . '_image',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		);

		$fields[] = array(
			'key'           => 'field_jsxn_home_project_' . $i . '_country',
			'label'         => sprintf( __( 'Project %d Country', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'project_' . $i . '_country',
			'type'          => 'text',
		);

		$fields[] = array(
			'key'           => 'field_jsxn_home_project_' . $i . '_material',
			'label'         => sprintf( __( 'Project %d Material', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'project_' . $i . '_material',
			'type'          => 'text',
		);

		$fields[] = array(
			'key'           => 'field_jsxn_home_project_' . $i . '_capacity',
			'label'         => sprintf( __( 'Project %d Capacity', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'project_' . $i . '_capacity',
			'type'          => 'text',
		);

		$fields[] = array(
			'key'           => 'field_jsxn_home_project_' . $i . '_scope',
			'label'         => sprintf( __( 'Project %d Scope', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'project_' . $i . '_scope',
			'type'          => 'text',
		);

		$fields[] = array(
			'key'           => 'field_jsxn_home_project_' . $i . '_link',
			'label'         => sprintf( __( 'Project %d Link', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'project_' . $i . '_link',
			'type'          => 'url',
		);
	}

	$fields[] = array(
		'key'           => 'field_jsxn_home_trust_title',
		'label'         => __( 'Trust Section Title', 'jiangsu-xuanneng' ),
		'name'          => 'trust_title',
		'type'          => 'text',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_export_countries',
		'label'         => __( 'Customers Served', 'jiangsu-xuanneng' ),
		'name'          => 'export_countries',
		'type'          => 'text',
		'instructions'  => __( 'Shown in the home page trust block. Leave empty to use the default.', 'jiangsu-xuanneng' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$fields[] = array(
			'key'           => 'field_jsxn_home_cert_' . $i,
			'label'         => sprintf( __( 'Certification %d', 'jiangsu-xuanneng' ), $i ),
			'name'          => 'cert_' . $i,
			'type'          => 'text',
		);
	}

	$certificate_images = jsxn_acf_repeater(
		'home_certificates',
		__( 'Certificate & Patent Images', 'jiangsu-xuanneng' ),
		'home_certificates',
		array(
			'image' => array(
				'label' => __( 'Image', 'jiangsu-xuanneng' ),
				'type'  => 'image',
				'extra' => array(
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
			),
			'alt' => __( 'Alt Text', 'jiangsu-xuanneng' ),
		)
	);
	$certificate_images['instructions'] = __( 'Leave empty to inherit the English images.', 'jiangsu-xuanneng' );
	$fields[]                           = $certificate_images;

	$fields[] = array(
		'key'           => 'field_jsxn_home_projects_description',
		'label'         => __( 'Featured Projects Description', 'jiangsu-xuanneng' ),
		'name'          => 'projects_description',
		'type'          => 'textarea',
		'rows'          => 3,
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_process_title',
		'label'         => __( 'How We Work Title', 'jiangsu-xuanneng' ),
		'name'          => 'process_title',
		'type'          => 'text',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_process_description',
		'label'         => __( 'How We Work Description', 'jiangsu-xuanneng' ),
		'name'          => 'process_description',
		'type'          => 'textarea',
		'rows'          => 3,
	);

	for ( $step = 1; $step <= 4; $step++ ) {
		$fields[] = array(
			'key'           => 'field_jsxn_home_process_' . $step . '_title',
			'label'         => sprintf( __( 'Process Step %d Title', 'jiangsu-xuanneng' ), $step ),
			'name'          => 'process_' . $step . '_title',
			'type'          => 'text',
		);
		$fields[] = array(
			'key'           => 'field_jsxn_home_process_' . $step . '_text',
			'label'         => sprintf( __( 'Process Step %d Text', 'jiangsu-xuanneng' ), $step ),
			'name'          => 'process_' . $step . '_text',
			'type'          => 'textarea',
			'rows'          => 2,
		);
	}

	$fields[] = array(
		'key'           => 'field_jsxn_home_insights_title',
		'label'         => __( 'Insights Title', 'jiangsu-xuanneng' ),
		'name'          => 'insights_title',
		'type'          => 'text',
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_cta_title',
		'label'   => __( 'CTA Title', 'jiangsu-xuanneng' ),
		'name'    => 'cta_title',
		'type'    => 'text',
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_cta_description',
		'label'   => __( 'CTA Description', 'jiangsu-xuanneng' ),
		'name'    => 'cta_description',
		'type'    => 'textarea',
		'rows'    => 3,
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_cta_label',
		'label'   => __( 'CTA Button Label', 'jiangsu-xuanneng' ),
		'name'    => 'cta_label',
		'type'    => 'text',
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_cta_url',
		'label'         => __( 'CTA Button URL', 'jiangsu-xuanneng' ),
		'name'          => 'cta_url',
		'type'          => 'url',
		'instructions'  => __( 'Leave empty to use the contact page of the current language.', 'jiangsu-xuanneng' ),
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_jsxn_home_page',
			'title'    => __( 'Home Page Content', 'jiangsu-xuanneng' ),
			'fields'   => $fields,
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-home.php',
					),
				),
			),
			'active' => 1,
		)
	);
}
