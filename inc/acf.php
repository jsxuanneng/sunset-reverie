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

	acf_add_local_field_group(
		array(
			'key'    => 'group_jsxn_product_basics',
			'title'  => __( 'Product Basics', 'jiangsu-xuanneng' ),
			'fields' => array(
				array(
					'key'     => 'field_jsxn_model_number',
					'label'   => __( 'Model Number', 'jiangsu-xuanneng' ),
					'name'    => 'model_number',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_material',
					'label'   => __( 'Material', 'jiangsu-xuanneng' ),
					'name'    => 'material',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_moq',
					'label'   => __( 'MOQ', 'jiangsu-xuanneng' ),
					'name'    => 'moq',
					'type'    => 'number',
					'required' => 0,
					'min'     => 1,
				),
				array(
					'key'     => 'field_jsxn_lead_time',
					'label'   => __( 'Lead Time', 'jiangsu-xuanneng' ),
					'name'    => 'lead_time',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_packaging',
					'label'   => __( 'Packaging', 'jiangsu-xuanneng' ),
					'name'    => 'packaging',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_certifications',
					'label'   => __( 'Certifications', 'jiangsu-xuanneng' ),
					'name'    => 'certifications',
					'type'    => 'checkbox',
					'required' => 0,
					'choices' => array(
						'CE'      => 'CE',
						'ISO9001' => 'ISO 9001',
						'ISO14001' => 'ISO 14001',
						'TUV'     => 'TUV',
					),
				),
				array(
					'key'     => 'field_jsxn_key_features',
					'label'   => __( 'Key Features', 'jiangsu-xuanneng' ),
					'name'    => 'key_features',
					'type'    => 'textarea',
					'required' => 0,
					'rows'    => 4,
				),
				array(
					'key'           => 'field_jsxn_hero_image',
					'label'         => __( 'Hero Image', 'jiangsu-xuanneng' ),
					'name'          => 'hero_image',
					'type'          => 'image',
					'required'      => 0,
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
				array(
					'key'           => 'field_jsxn_gallery',
					'label'         => __( 'Gallery', 'jiangsu-xuanneng' ),
					'name'          => 'gallery',
					'type'          => 'gallery',
					'required'      => 0,
					'return_format' => 'array',
					'preview_size'  => 'thumbnail',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'product',
					),
				),
			),
			'active' => 1,
		)
	);

	acf_add_local_field_group(
		array(
			'key'    => 'group_jsxn_product_specs',
			'title'  => __( 'Product Technical Specs', 'jiangsu-xuanneng' ),
			'fields' => array(
				array(
					'key'     => 'field_jsxn_capacity',
					'label'   => __( 'Capacity', 'jiangsu-xuanneng' ),
					'name'    => 'capacity',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_belt_width',
					'label'   => __( 'Belt Width', 'jiangsu-xuanneng' ),
					'name'    => 'belt_width',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_belt_speed',
					'label'   => __( 'Belt Speed', 'jiangsu-xuanneng' ),
					'name'    => 'belt_speed',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_conveying_length',
					'label'   => __( 'Conveying Length', 'jiangsu-xuanneng' ),
					'name'    => 'conveying_length',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_inclination',
					'label'   => __( 'Inclination', 'jiangsu-xuanneng' ),
					'name'    => 'inclination',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_material_type',
					'label'   => __( 'Material Handled', 'jiangsu-xuanneng' ),
					'name'    => 'material_type',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_application',
					'label'   => __( 'Application', 'jiangsu-xuanneng' ),
					'name'    => 'application',
					'type'    => 'text',
					'required' => 0,
				),
				array(
					'key'     => 'field_jsxn_customization',
					'label'   => __( 'Customization Notes', 'jiangsu-xuanneng' ),
					'name'    => 'customization',
					'type'    => 'textarea',
					'required' => 0,
					'rows'    => 4,
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'product',
					),
				),
			),
			'active' => 1,
		)
	);
}
