<?php
/**
 * ACF fields for editable page content.
 *
 * Fields are attached by page template so every language version of a
 * page stores its own content. Templates fall back to translated strings
 * when fields are empty, keeping fresh installs fully readable.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'jsxn_register_page_media_fields' );
/**
 * Register page field groups when ACF is active.
 */
function jsxn_register_page_media_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_jsxn_page_contact',
			'title'    => __( 'Contact Page Content', 'jiangsu-xuanneng' ),
			'fields'   => jsxn_acf_contact_fields(),
			'location' => jsxn_acf_location( 'page-contact.php' ),
			'menu_order' => 20,
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_jsxn_page_about',
			'title'    => __( 'About Page Content', 'jiangsu-xuanneng' ),
			'fields'   => jsxn_acf_about_fields(),
			'location' => jsxn_acf_location( 'page-about.php' ),
			'menu_order' => 20,
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_jsxn_page_support',
			'title'    => __( 'Support Page Content', 'jiangsu-xuanneng' ),
			'fields'   => jsxn_acf_support_fields(),
			'location' => jsxn_acf_location( 'page-support.php' ),
			'menu_order' => 20,
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_jsxn_page_insights',
			'title'    => __( 'Insights Page Content', 'jiangsu-xuanneng' ),
			'fields'   => jsxn_acf_insights_fields(),
			'location' => jsxn_acf_location( 'page-insights.php' ),
			'menu_order' => 20,
		)
	);
}

/**
 * Build a location rule for a page template.
 *
 * @param string $template Template file name.
 * @return array
 */
function jsxn_acf_location( $template ) {
	return array(
		array(
			array(
				'param'    => 'page_template',
				'operator' => '==',
				'value'    => $template,
			),
		),
	);
}

/**
 * Create a text or textarea field definition.
 *
 * @param string $key     Unique suffix.
 * @param string $label   Field label.
 * @param string $name    Field name.
 * @param string $type    Field type.
 * @param array  $extra   Extra attributes.
 * @return array
 */
function jsxn_acf_field( $key, $label, $name, $type = 'text', $extra = array() ) {
	return array_merge(
		array(
			'key'   => 'field_jsxn_' . $key,
			'label' => __( $label, 'jiangsu-xuanneng' ),
			'name'  => $name,
			'type'  => $type,
		),
		$extra
	);
}

/**
 * Create a repeater field with text subfields.
 *
 * @param string $key       Unique suffix.
 * @param string $label     Field label.
 * @param string $name      Field name.
 * @param array  $subfields Subfield definitions: name => label.
 * @return array
 */
function jsxn_acf_repeater( $key, $label, $name, $subfields ) {
	$fields = array();

	foreach ( $subfields as $sub_name => $sub_label ) {
		if ( is_array( $sub_label ) ) {
			$fields[] = jsxn_acf_field(
				$key . '_' . $sub_name,
				isset( $sub_label['label'] ) ? $sub_label['label'] : $sub_name,
				$sub_name,
				isset( $sub_label['type'] ) ? $sub_label['type'] : 'text',
				isset( $sub_label['extra'] ) ? $sub_label['extra'] : array()
			);
		} else {
			$fields[] = jsxn_acf_field( $key . '_' . $sub_name, $sub_label, $sub_name );
		}
	}

	return array(
		'key'           => 'field_jsxn_' . $key,
		'label'         => __( $label, 'jiangsu-xuanneng' ),
		'name'          => $name,
		'type'          => 'repeater',
		'sub_fields'    => $fields,
		'layout'        => 'table',
		'button_label'  => __( 'Add row', 'jiangsu-xuanneng' ),
	);
}

/**
 * Create an image field definition.
 *
 * @param string $key     Unique suffix.
 * @param string $label   Field label.
 * @param string $name    Field name.
 * @param string $instructions Optional instructions.
 * @return array
 */
function jsxn_acf_image( $key, $label, $name, $instructions = '' ) {
	return jsxn_acf_field(
		$key,
		$label,
		$name,
		'image',
		array(
			'instructions'  => $instructions ? __( $instructions, 'jiangsu-xuanneng' ) : '',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		)
	);
}

/**
 * Contact page fields.
 *
 * @return array
 */
function jsxn_acf_contact_fields() {
	return array(
		jsxn_acf_image( 'contact_hero_image', 'Hero Image', 'hero_image' ),
		jsxn_acf_field( 'contact_hero_title', 'Hero Title', 'hero_title' ),
		jsxn_acf_field( 'contact_hero_lead', 'Hero Lead', 'hero_lead', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_field( 'contact_checklist_title', 'Checklist Title', 'checklist_title' ),
		jsxn_acf_repeater(
			'contact_checklist',
			'What to Include',
			'checklist',
			array( 'item' => 'Item' )
		),
		jsxn_acf_field( 'contact_delivery_title', 'Delivery Title', 'delivery_title' ),
		jsxn_acf_field( 'contact_delivery_text', 'Delivery Text', 'delivery_text', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_field( 'contact_note', 'Engineer Note', 'note', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_field( 'contact_privacy_note', 'Form Privacy Text', 'form_privacy_text', 'textarea', array( 'rows' => 2 ) ),
		jsxn_acf_field( 'contact_direct_title', 'Direct Contact Title', 'direct_contact_title' ),
		jsxn_acf_field( 'contact_terms_title', 'Commercial Terms Title', 'terms_title' ),
		jsxn_acf_field(
			'contact_terms_trade',
			'Trade Terms Value',
			'trade_terms',
			'text',
			array( 'default_value' => 'FOB / CIF / CFR / EXW' )
		),
		jsxn_acf_field( 'contact_terms_payment', 'Payment Terms Value', 'payment_terms' ),
		jsxn_acf_field( 'contact_terms_lead', 'Lead Time Value', 'lead_time_terms' ),
		jsxn_acf_field( 'contact_terms_warranty', 'Warranty & Spares Value', 'warranty_terms' ),
	);
}

/**
 * About page fields.
 *
 * @return array
 */
function jsxn_acf_about_fields() {
	$fields = array(
		jsxn_acf_image( 'about_hero_image', 'Hero Image', 'hero_image' ),
		jsxn_acf_field( 'about_hero_title', 'Hero Title', 'hero_title' ),
		jsxn_acf_field( 'about_hero_lead', 'Hero Lead', 'hero_lead', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_field( 'about_intro_title', 'Intro Title', 'intro_title' ),
		jsxn_acf_field( 'about_intro_extra', 'Intro Extra Text', 'intro_extra', 'textarea', array( 'rows' => 4 ) ),
		jsxn_acf_image( 'about_entrance_image', 'Factory Entrance Image', 'entrance_image' ),

		jsxn_acf_repeater(
			'about_stats',
			'Key Statistics',
			'stats',
			array(
				'value' => 'Value',
				'label' => 'Label',
			)
		),

		jsxn_acf_field( 'about_development_title', 'Development Title', 'development_title' ),
		jsxn_acf_repeater(
			'about_timeline',
			'Development Timeline',
			'timeline',
			array(
				'year' => 'Year / Period',
				'text' => 'Description',
			)
		),

		jsxn_acf_field( 'about_advantages_section_title', 'Advantages Title', 'advantages_title' ),
		jsxn_acf_repeater(
			'about_advantages',
			'Technical Advantages',
			'advantages',
			array(
				'title' => 'Title',
				'text'  => 'Description',
			)
		),

		jsxn_acf_repeater(
			'about_advantage_photos',
			'Workshop Photos',
			'advantage_photos',
			array(
				'image' => array(
					'label' => 'Image',
					'type'  => 'image',
					'extra' => array(
						'return_format' => 'id',
						'preview_size'  => 'medium',
					),
				),
			)
		),

		jsxn_acf_field( 'about_culture_title', 'Culture Title', 'culture_title' ),
		jsxn_acf_image( 'about_culture_image', 'Culture Image', 'culture_image', 'Workshop or production photo shown beside the culture block.' ),
		jsxn_acf_repeater(
			'about_culture_leads',
			'Mission & Vision',
			'culture_leads',
			array(
				'label' => 'Label',
				'text'  => 'Text',
			)
		),
		jsxn_acf_repeater(
			'about_culture_values',
			'Core Values',
			'culture_values',
			array(
				'label' => 'Label',
				'text'  => 'Text',
			)
		),

		jsxn_acf_field( 'about_capabilities_section_title', 'Capabilities Title', 'capabilities_title' ),
		jsxn_acf_repeater(
			'about_capabilities',
			'Core Capabilities',
			'capabilities',
			array(
				'title' => 'Title',
				'text'  => 'Description',
				'image' => array(
					'label' => 'Image',
					'type'  => 'image',
					'extra' => array(
						'return_format' => 'id',
						'preview_size'  => 'medium',
					),
				),
			)
		),

		jsxn_acf_field( 'about_quality_title', 'Quality Title', 'quality_title' ),
		jsxn_acf_repeater(
			'about_quality_steps',
			'Quality Steps',
			'quality_steps',
			array(
				'title' => 'Title',
				'text'  => 'Description',
			)
		),
		jsxn_acf_repeater(
			'about_quality_photos',
			'Quality Gallery',
			'quality_photos',
			array(
				'image'   => array(
					'label' => 'Image',
					'type'  => 'image',
					'extra' => array(
						'return_format' => 'id',
						'preview_size'  => 'medium',
					),
				),
				'caption' => 'Caption',
			)
		),

		jsxn_acf_field( 'about_certificates_title', 'Certificates Title', 'certificates_title' ),
		jsxn_acf_repeater(
			'about_certificates',
			'Certificates & Patents',
			'certificates',
			array(
				'image' => array(
					'label' => 'Image',
					'type'  => 'image',
					'extra' => array(
						'return_format' => 'id',
						'preview_size'  => 'medium',
					),
				),
				'alt'   => 'Alt Text',
			)
		),
		jsxn_acf_field( 'about_cta_title', 'CTA Title', 'cta_title' ),
		jsxn_acf_field( 'about_cta_lead', 'CTA Lead', 'cta_lead', 'textarea', array( 'rows' => 3 ) ),
	);

	return $fields;
}

/**
 * Support page fields.
 *
 * @return array
 */
function jsxn_acf_support_fields() {
	return array(
		jsxn_acf_image(
			'support_hero_image',
			'Hero Background Image',
			'hero_image',
			'Shown behind the support page hero title. Leave empty for a plain dark hero.'
		),
		jsxn_acf_field( 'support_hero_title', 'Hero Title', 'hero_title' ),
		jsxn_acf_field( 'support_hero_lead', 'Hero Lead', 'hero_lead', 'textarea', array( 'rows' => 3 ) ),

		jsxn_acf_field( 'support_services_section_title', 'Services Title', 'services_title' ),
		jsxn_acf_field( 'support_services_lead', 'Services Lead', 'services_lead', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_repeater(
			'support_services',
			'Support Services',
			'services',
			array(
				'title' => 'Title',
				'text'  => 'Description',
			)
		),

		jsxn_acf_field( 'support_process_title', 'Process Title', 'process_title' ),
		jsxn_acf_field( 'support_process_lead', 'Process Lead', 'process_lead', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_repeater(
			'support_steps',
			'Support Steps',
			'steps',
			array(
				'title' => 'Title',
				'text'  => 'Description',
			)
		),

		jsxn_acf_field( 'support_promise_eyebrow', 'Commitment Label', 'promise_eyebrow' ),
		jsxn_acf_field( 'support_promise_title', 'Commitment Title', 'promise_title' ),
		jsxn_acf_repeater(
			'support_promises',
			'Commitments',
			'promises',
			array(
				'num'   => 'Figure',
				'title' => 'Title',
				'text'  => 'Description',
			)
		),

		jsxn_acf_field( 'support_faq_title', 'FAQ Title', 'faq_title' ),
		jsxn_acf_field( 'support_faq_lead', 'FAQ Lead', 'faq_lead', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_repeater(
			'support_faqs',
			'FAQ Items',
			'faqs',
			array(
				'question' => 'Question',
				'answer'   => 'Answer',
			)
		),

		jsxn_acf_field( 'support_cta_title', 'CTA Title', 'cta_title' ),
		jsxn_acf_field( 'support_cta_lead', 'CTA Lead', 'cta_lead', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_field( 'support_cta_button', 'CTA Button Label', 'cta_button' ),
	);
}

/**
 * Insights page fields.
 *
 * @return array
 */
function jsxn_acf_insights_fields() {
	return array(
		jsxn_acf_image( 'insights_hero_image', 'Hero Image', 'hero_image' ),
		jsxn_acf_field( 'insights_hero_title', 'Hero Title', 'hero_title' ),
		jsxn_acf_field( 'insights_hero_lead', 'Hero Lead', 'hero_lead', 'textarea', array( 'rows' => 3 ) ),
		jsxn_acf_field( 'insights_all_label', 'All Articles Label', 'all_label' ),
		jsxn_acf_field( 'insights_empty', 'Empty State Text', 'empty_text', 'textarea', array( 'rows' => 2 ) ),
		jsxn_acf_field( 'insights_cta_eyebrow', 'CTA Label', 'cta_eyebrow' ),
		jsxn_acf_field( 'insights_cta_title', 'CTA Title', 'cta_title' ),
		jsxn_acf_field( 'insights_cta_lead', 'CTA Lead', 'cta_lead', 'textarea', array( 'rows' => 3 ) ),
	);
}

if ( ! function_exists( 'jsxn_page_field' ) ) {
	/**
	 * Read a page field with a translated fallback.
	 *
	 * @param string $name     Field name.
	 * @param string $fallback Default translated string.
	 * @return string
	 */
	function jsxn_page_field( $name, $fallback = '' ) {
		$value = function_exists( 'jsxn_get_field_with_image_fallback' )
			? jsxn_get_field_with_image_fallback( $name, get_the_ID() )
			: ( function_exists( 'get_field' ) ? get_field( $name ) : '' );

		if ( is_string( $value ) && '' !== $value ) {
			return $value;
		}

		return $fallback;
	}
}

if ( ! function_exists( 'jsxn_page_repeater' ) ) {
	/**
	 * Read a repeater field with defaults.
	 *
	 * @param string $name     Field name.
	 * @param array  $defaults Default rows.
	 * @return array
	 */
	function jsxn_page_repeater( $name, $defaults ) {
		$rows = function_exists( 'jsxn_get_field_with_image_fallback' )
			? jsxn_get_field_with_image_fallback( $name, get_the_ID() )
			: ( function_exists( 'get_field' ) ? get_field( $name ) : array() );

		if ( is_array( $rows ) && function_exists( 'jsxn_get_english_source_id' ) && get_the_ID() ) {
			$source_id = jsxn_get_english_source_id( get_the_ID() );

			if ( $source_id && function_exists( 'jsxn_get_raw_field_value' ) ) {
				$source_rows = jsxn_get_raw_field_value( $name, $source_id );

				if ( is_array( $source_rows ) ) {
					foreach ( $rows as $index => &$row ) {
						if ( ! is_array( $row ) || ! empty( $row['image'] ) ) {
							continue;
						}

						if ( isset( $source_rows[ $index ] ) && is_array( $source_rows[ $index ] ) && ! empty( $source_rows[ $index ]['image'] ) ) {
							$row['image'] = $source_rows[ $index ]['image'];
						}
					}
					unset( $row );
				}
			}
		}

		if ( ! is_array( $rows ) || empty( $rows ) ) {
			return $defaults;
		}

		$clean = array();

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$clean[] = array_filter(
				$row,
				static function ( $value ) {
					return null !== $value && false !== $value;
				}
			);
		}

		return $clean ? $clean : $defaults;
	}
}

if ( ! function_exists( 'jsxn_get_page_image_url' ) ) {
	/**
	 * Backward-compatible alias for page image resolution.
	 *
	 * @param string $field  ACF field name.
	 * @param string $option Legacy option name.
	 * @return string
	 */
	function jsxn_get_page_image_url( $field, $option = '' ) {
		return jsxn_page_image_url( $field, $option );
	}
}

if ( ! function_exists( 'jsxn_page_image_url' ) ) {
	/**
	 * Resolve a page image URL from ACF with an option fallback.
	 *
	 * @param string $field  ACF field name on the current page.
	 * @param string $option Legacy option name.
	 * @return string
	 */
	function jsxn_page_image_url( $field, $option = '' ) {
		$value = function_exists( 'jsxn_get_field_with_image_fallback' )
			? jsxn_get_field_with_image_fallback( $field, get_the_ID() )
			: ( function_exists( 'get_field' ) ? get_field( $field ) : '' );
		$url   = '';

		if ( is_array( $value ) && ! empty( $value['url'] ) ) {
			$url = (string) $value['url'];
		} elseif ( is_numeric( $value ) ) {
			$url = (string) wp_get_attachment_url( (int) $value );
		} elseif ( is_string( $value ) && '' !== $value ) {
			$url = $value;
		}

		if ( ! $url && $option ) {
			$url = (string) get_option( $option, '' );
		}

		if ( function_exists( 'jsxn_maybe_webp_url' ) ) {
			$url = jsxn_maybe_webp_url( $url );
		}

		return $url;
	}
}
