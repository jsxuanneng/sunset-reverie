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
		'key'     => 'field_jsxn_home_hero_eyebrow',
		'label'   => __( 'Hero Eyebrow', 'jiangsu-xuanneng' ),
		'name'    => 'hero_eyebrow',
		'type'    => 'text',
		'default_value' => __( 'JSDC — Bulk Material Handling Systems', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_hero_title',
		'label'   => __( 'Hero Title', 'jiangsu-xuanneng' ),
		'name'    => 'hero_title',
		'type'    => 'text',
		'default_value' => __( 'Reliable Conveying Systems for Mining, Ports and Bulk Materials', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'          => 'field_jsxn_home_hero_accent',
		'label'        => __( 'Hero Accent Word', 'jiangsu-xuanneng' ),
		'name'         => 'hero_accent',
		'type'         => 'text',
		'instructions' => __( 'A word or phrase already present in the hero title. It is highlighted in red.', 'jiangsu-xuanneng' ),
	);

	foreach ( range( 1, 3 ) as $caption_number ) {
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
		'default_value' => __( 'JSDC designs, manufactures and delivers complete conveying, stacking and storage systems.', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_hero_description',
		'label'   => __( 'Hero Description', 'jiangsu-xuanneng' ),
		'name'    => 'hero_description',
		'type'    => 'textarea',
		'rows'    => 3,
		'default_value' => __( 'From bulk material conveying to ship loading and asphalt mixing plants, we provide project-specific engineering for demanding industrial applications.', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_hero_image',
		'label'         => __( 'Hero Image', 'jiangsu-xuanneng' ),
		'name'          => 'hero_image',
		'type'          => 'image',
		'return_format' => 'array',
		'preview_size'  => 'medium',
	);

	foreach ( range( 1, 3 ) as $slide_number ) {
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
		'default_value' => __( 'View Products', 'jiangsu-xuanneng' ),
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
		'default_value' => __( 'Send Inquiry', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'           => 'field_jsxn_home_hero_secondary_url',
		'label'         => __( 'Secondary CTA URL', 'jiangsu-xuanneng' ),
		'name'          => 'hero_secondary_url',
		'type'          => 'url',
		'default_value' => home_url( '/contact/' ),
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_lines_title',
		'label'   => __( 'Product Lines Title', 'jiangsu-xuanneng' ),
		'name'    => 'lines_title',
		'type'    => 'text',
		'default_value' => __( 'Our Product Lines', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_lines_description',
		'label'   => __( 'Product Lines Description', 'jiangsu-xuanneng' ),
		'name'    => 'lines_description',
		'type'    => 'textarea',
		'rows'    => 3,
		'default_value' => __( 'From single conveyors to complete bulk handling systems.', 'jiangsu-xuanneng' ),
	);

	for ( $i = 1; $i <= 6; $i++ ) {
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
		'default_value' => __( 'Why Choose JSDC', 'jiangsu-xuanneng' ),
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

	$fields[] = array(
		'key'     => 'field_jsxn_home_featured_title',
		'label'   => __( 'Featured Products Title', 'jiangsu-xuanneng' ),
		'name'    => 'featured_title',
		'type'    => 'text',
		'default_value' => __( 'Featured Products', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_featured_description',
		'label'   => __( 'Featured Products Description', 'jiangsu-xuanneng' ),
		'name'    => 'featured_description',
		'type'    => 'textarea',
		'rows'    => 3,
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_cta_title',
		'label'   => __( 'CTA Title', 'jiangsu-xuanneng' ),
		'name'    => 'cta_title',
		'type'    => 'text',
		'default_value' => __( 'Need a Custom Conveying Solution?', 'jiangsu-xuanneng' ),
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
		'default_value' => __( 'Send Inquiry', 'jiangsu-xuanneng' ),
	);

	$fields[] = array(
		'key'     => 'field_jsxn_home_cta_url',
		'label'   => __( 'CTA Button URL', 'jiangsu-xuanneng' ),
		'name'    => 'cta_url',
		'type'    => 'url',
		'default_value' => home_url( '/contact/' ),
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
