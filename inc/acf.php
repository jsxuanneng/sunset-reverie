<?php
/**
 * ACF field groups for product data. Registered in PHP so the structure lives in Git.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'jsxn_register_product_fields' );
/**
 * Register product field groups when ACF is active.
 */
function jsxn_register_product_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$location = array(
		array(
			array(
				'param'    => 'post_type',
				'operator' => '==',
				'value'    => 'product',
			),
		),
	);

	$hidden = array(
		'custom_fields',
		'discussion',
		'comments',
		'trackbacks',
		'author',
		'format',
		'tags',
		'categories',
		'featured_image',
		'page_attributes',
	);

	acf_add_local_field_group(
		array(
			'key'                   => 'group_jsxn_product_basics',
			'title'                 => __( 'Product Basics', 'jiangsu-xuanneng' ),
			'fields'                => array(
				array(
					'key'     => 'field_jsxn_product_intro',
					'label'   => '',
					'name'    => '',
					'type'    => 'message',
					'message' => __( 'Fill in English product details. Fields marked with a red dot are important for product cards and SEO.', 'jiangsu-xuanneng' ),
					'new_lines' => 'wpautop',
				),
				array(
					'key'          => 'field_jsxn_model_number',
					'label'        => __( 'Model Number', 'jiangsu-xuanneng' ),
					'name'         => 'model_number',
					'type'         => 'text',
					'instructions' => __( 'Example: JSDC-HDBC-3000.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_jsxn_material',
					'label'        => __( 'Material', 'jiangsu-xuanneng' ),
					'name'         => 'material',
					'type'         => 'text',
					'instructions' => __( 'Main structure and contact material.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_jsxn_moq',
					'label'        => __( 'MOQ', 'jiangsu-xuanneng' ),
					'name'         => 'moq',
					'type'         => 'number',
					'instructions' => __( 'Use 1 for one set or project-based supply.', 'jiangsu-xuanneng' ),
					'min'          => 1,
					'step'         => 1,
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_jsxn_lead_time',
					'label'        => __( 'Lead Time', 'jiangsu-xuanneng' ),
					'name'         => 'lead_time',
					'type'         => 'text',
					'instructions' => __( 'Example: 30-60 days after deposit.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_jsxn_packaging',
					'label'        => __( 'Packaging', 'jiangsu-xuanneng' ),
					'name'         => 'packaging',
					'type'         => 'text',
					'instructions' => __( 'Export packing or project-specific packing.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_jsxn_certifications',
					'label'        => __( 'Certifications', 'jiangsu-xuanneng' ),
					'name'         => 'certifications',
					'type'         => 'checkbox',
					'instructions' => __( 'Only select certifications that actually apply.', 'jiangsu-xuanneng' ),
					'choices'      => array(
						'CE'       => 'CE',
						'ISO9001'  => 'ISO 9001',
						'ISO14001' => 'ISO 14001',
						'TUV'      => 'TUV',
					),
					'layout'       => 'horizontal',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_jsxn_key_features',
					'label'        => __( 'Key Features', 'jiangsu-xuanneng' ),
					'name'         => 'key_features',
					'type'         => 'textarea',
					'instructions' => __( 'One feature per line. The front end renders each line as a list item.', 'jiangsu-xuanneng' ),
					'rows'         => 4,
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_jsxn_hero_image',
					'label'         => __( 'Hero Image', 'jiangsu-xuanneng' ),
					'name'          => 'hero_image',
					'type'          => 'image',
					'instructions'  => __( 'LCP image. Recommended 1600x900, WebP/AVIF, under 150 KB. Do not use a lazy-loaded image here.', 'jiangsu-xuanneng' ),
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_jsxn_gallery',
					'label'         => __( 'Gallery', 'jiangsu-xuanneng' ),
					'name'          => 'gallery',
					'type'          => 'gallery',
					'instructions'  => __( 'Below-fold images. Compress before upload; these are lazy-loaded.', 'jiangsu-xuanneng' ),
					'return_format' => 'array',
					'preview_size'  => 'thumbnail',
					'wrapper'       => array( 'width' => '50' ),
				),
			),
			'location'              => $location,
			'menu_order'            => 10,
			'position'              => 'acf_after_title',
			'style'                 => 'seamless',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => $hidden,
			'active'                => 1,
		)
	);

	acf_add_local_field_group(
		array(
			'key'                   => 'group_jsxn_product_specs',
			'title'                 => __( 'Product Technical Specs', 'jiangsu-xuanneng' ),
			'fields'                => array(
				array(
					'key'          => 'field_jsxn_capacity',
					'label'        => __( 'Capacity', 'jiangsu-xuanneng' ),
					'name'         => 'capacity',
					'type'         => 'text',
					'instructions' => __( 'Example: 3000 t/h (reference project).', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_jsxn_belt_width',
					'label'        => __( 'Belt Width', 'jiangsu-xuanneng' ),
					'name'         => 'belt_width',
					'type'         => 'text',
					'instructions' => __( 'Example: 1200 mm or customizable.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_jsxn_belt_speed',
					'label'        => __( 'Belt Speed', 'jiangsu-xuanneng' ),
					'name'         => 'belt_speed',
					'type'         => 'text',
					'instructions' => __( 'Example: 0-5.0 m/s.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_jsxn_conveying_length',
					'label'        => __( 'Conveying Length', 'jiangsu-xuanneng' ),
					'name'         => 'conveying_length',
					'type'         => 'text',
					'instructions' => __( 'Example: 1,200 m or customizable.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_jsxn_inclination',
					'label'        => __( 'Inclination', 'jiangsu-xuanneng' ),
					'name'         => 'inclination',
					'type'         => 'text',
					'instructions' => __( 'Example: 18 degrees or horizontal.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_jsxn_material_type',
					'label'        => __( 'Material Handled', 'jiangsu-xuanneng' ),
					'name'         => 'material_type',
					'type'         => 'text',
					'instructions' => __( 'Ore, coal, aggregate, cement clinker, etc.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_jsxn_application',
					'label'        => __( 'Application', 'jiangsu-xuanneng' ),
					'name'         => 'application',
					'type'         => 'text',
					'instructions' => __( 'Mining, ports, quarries, cement plants, etc.', 'jiangsu-xuanneng' ),
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_jsxn_customization',
					'label'        => __( 'Customization Notes', 'jiangsu-xuanneng' ),
					'name'         => 'customization',
					'type'         => 'textarea',
					'instructions' => __( 'Explain what can be customized and what information the customer needs to provide.', 'jiangsu-xuanneng' ),
					'rows'         => 4,
				),
			),
			'location'              => $location,
			'menu_order'            => 20,
			'position'              => 'normal',
			'style'                 => 'seamless',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => $hidden,
			'active'                => 1,
		)
	);
}
