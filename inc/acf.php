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
 * Hide the legacy model number field from product editing; products are project-based.
 */
add_filter( 'acf/prepare_field/name=model_number', '__return_false' );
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
				array(
					'key'           => 'field_jsxn_datasheet',
					'label'         => __( 'Datasheet', 'jiangsu-xuanneng' ),
					'name'          => 'datasheet',
					'type'          => 'file',
					'instructions'  => __( 'PDF or document. Leave empty to show Request Datasheet.', 'jiangsu-xuanneng' ),
					'return_format' => 'array',
				),
				array(
					'key'     => 'field_jsxn_datasheet_label',
					'label'   => __( 'Datasheet Button Label', 'jiangsu-xuanneng' ),
					'name'    => 'datasheet_label',
					'type'    => 'text',
					'instructions' => __( 'Optional override for the product hero button.', 'jiangsu-xuanneng' ),
				),
				array(
					'key'     => 'field_jsxn_buying_info_title',
					'label'   => __( 'Buying Information Title', 'jiangsu-xuanneng' ),
					'name'    => 'buying_info_title',
					'type'    => 'text',
				),
				array(
					'key'           => 'field_jsxn_buying_info',
					'label'         => __( 'Buying Information', 'jiangsu-xuanneng' ),
					'name'          => 'buying_info',
					'type'          => 'repeater',
					'instructions'  => __( 'Leave empty to use the default trade and service information.', 'jiangsu-xuanneng' ),
					'button_label'  => __( 'Add row', 'jiangsu-xuanneng' ),
					'layout'        => 'table',
					'sub_fields'    => array(
						array(
							'key'   => 'field_jsxn_buying_term',
							'label' => __( 'Term', 'jiangsu-xuanneng' ),
							'name'  => 'term',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_jsxn_buying_value',
							'label' => __( 'Value', 'jiangsu-xuanneng' ),
							'name'  => 'value',
							'type'  => 'textarea',
							'rows'  => 2,
						),
					),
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

add_action( 'acf/init', 'jsxn_register_product_category_fields' );
/**
 * Register product category SEO and FAQ fields.
 */
function jsxn_register_product_category_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_jsxn_product_category',
			'title'    => __( 'Product Category Content', 'jiangsu-xuanneng' ),
			'fields'   => array(
				array(
					'key'           => 'field_jsxn_cat_intro',
					'label'         => __( 'SEO Intro Text', 'jiangsu-xuanneng' ),
					'name'          => 'category_intro',
					'type'          => 'textarea',
					'rows'          => 3,
					'instructions'  => __( 'Leave empty to use the translated theme default.', 'jiangsu-xuanneng' ),
				),
				array(
					'key'     => 'field_jsxn_cat_faq_title',
					'label'   => __( 'FAQ Title', 'jiangsu-xuanneng' ),
					'name'    => 'category_faq_title',
					'type'    => 'text',
				),
				array(
					'key'           => 'field_jsxn_cat_faqs',
					'label'         => __( 'Category FAQs', 'jiangsu-xuanneng' ),
					'name'          => 'category_faqs',
					'type'          => 'repeater',
					'button_label'  => __( 'Add FAQ', 'jiangsu-xuanneng' ),
					'layout'        => 'table',
					'sub_fields'    => array(
						array(
							'key'   => 'field_jsxn_cat_faq_question',
							'label' => __( 'Question', 'jiangsu-xuanneng' ),
							'name'  => 'question',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_jsxn_cat_faq_answer',
							'label' => __( 'Answer', 'jiangsu-xuanneng' ),
							'name'  => 'answer',
							'type'  => 'textarea',
							'rows'  => 3,
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'product_cat',
					),
				),
			),
			'active' => 1,
		)
	);
}

add_action( 'acf/init', 'jsxn_register_post_fields' );
/**
 * Register the article cover field group.
 */
function jsxn_register_post_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_jsxn_post_cover',
			'title'    => __( 'Article Cover', 'jiangsu-xuanneng' ),
			'fields'   => array(
				array(
					'key'           => 'field_jsxn_cover_image',
					'label'         => __( 'Cover Image', 'jiangsu-xuanneng' ),
					'name'          => 'cover_image',
					'type'          => 'image',
					'instructions'  => __( 'Used on the article list, related posts and optionally the article detail page. Recommended 1600x900 WebP under 150 KB.', 'jiangsu-xuanneng' ),
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
				array(
					'key'           => 'field_jsxn_show_cover_image',
					'label'         => __( 'Show cover on article page', 'jiangsu-xuanneng' ),
					'name'          => 'show_cover_image',
					'type'          => 'true_false',
					'instructions'  => __( 'Turn off to hide the cover image at the top of the article detail page. The card image stays unchanged.', 'jiangsu-xuanneng' ),
					'default_value' => 1,
					'ui'            => 1,
					'ui_on_text'    => __( 'Show', 'jiangsu-xuanneng' ),
					'ui_off_text'   => __( 'Hide', 'jiangsu-xuanneng' ),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
			'menu_order'            => 5,
			'position'              => 'acf_after_title',
			'style'                 => 'seamless',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => 1,
		)
	);
}
