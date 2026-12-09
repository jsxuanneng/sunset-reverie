<?php
/**
 * ACF fields for editable footer content.
 *
 * Fields are attached to the front page template so each Polylang language
 * keeps its own footer links and labels. footer.php falls back to translated
 * defaults when a field is empty.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'jsxn_register_footer_fields' );
/**
 * Register the footer field group when ACF is active.
 */
function jsxn_register_footer_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) || ! function_exists( 'jsxn_acf_field' ) ) {
		return;
	}

	$link_subs = array(
		'label' => 'Link Label',
		'url'   => 'Link URL',
	);

	acf_add_local_field_group(
		array(
			'key'        => 'group_jsxn_footer',
			'title'      => __( 'Footer Content', 'jiangsu-xuanneng' ),
			'fields'     => array(
				jsxn_acf_field( 'footer_brand_description', 'Footer Brand Description', 'footer_brand_description', 'textarea', array( 'rows' => 3 ) ),
				jsxn_acf_field( 'footer_brand_location', 'Footer Location', 'footer_brand_location' ),
				jsxn_acf_field( 'footer_socials_title', 'Footer Socials Title', 'footer_socials_title' ),
				jsxn_acf_field( 'footer_products_title', 'Footer Products Title', 'footer_products_title' ),
				jsxn_acf_field( 'footer_products_all_label', 'Footer All Products Label', 'footer_products_all_label' ),
				jsxn_acf_repeater( 'footer_products_links', 'Footer Product Links', 'footer_products_links', $link_subs ),
				jsxn_acf_field( 'footer_company_title', 'Footer Company Title', 'footer_company_title' ),
				jsxn_acf_repeater( 'footer_company_links', 'Footer Company Links', 'footer_company_links', $link_subs ),
				jsxn_acf_field( 'footer_inquiry_title', 'Footer Inquiry Title', 'footer_inquiry_title' ),
				jsxn_acf_field( 'footer_inquiry_response', 'Footer Response Text', 'footer_inquiry_response' ),
				jsxn_acf_field( 'footer_cta_label', 'Footer CTA Label', 'footer_cta_label' ),
				jsxn_acf_field( 'footer_copyright', 'Footer Copyright Name', 'footer_copyright' ),
				jsxn_acf_repeater( 'footer_legal_links', 'Footer Legal Links', 'footer_legal_links', $link_subs ),
			),
			'location'   => jsxn_acf_location( 'front-page.php' ),
			'menu_order' => 21,
		)
	);
}

if ( ! function_exists( 'jsxn_footer_field' ) ) {
	/**
	 * Read a footer text field with a translated fallback.
	 *
	 * @param string $name     Field name.
	 * @param string $fallback Default translated string.
	 * @return string
	 */
	function jsxn_footer_field( $name, $fallback = '' ) {
		$value = function_exists( 'jsxn_get_home_field' ) ? jsxn_get_home_field( $name ) : '';

		if ( is_string( $value ) && '' !== $value ) {
			return $value;
		}

		return $fallback;
	}
}

if ( ! function_exists( 'jsxn_footer_repeater' ) ) {
	/**
	 * Read a footer link repeater, falling back to default rows.
	 *
	 * @param string $name     Field name.
	 * @param array  $defaults Default rows with label/url keys.
	 * @return array
	 */
	function jsxn_footer_repeater( $name, $defaults ) {
		$page_id = function_exists( 'jsxn_get_home_page_id' ) ? jsxn_get_home_page_id() : 0;
		$rows    = $page_id && function_exists( 'get_field' ) ? get_field( $name, $page_id ) : array();

		if ( ! is_array( $rows ) || empty( $rows ) ) {
			return $defaults;
		}

		$clean = array();

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) || empty( $row['label'] ) || empty( $row['url'] ) ) {
				continue;
			}

			$clean[] = array(
				'label' => (string) $row['label'],
				'url'   => (string) $row['url'],
			);
		}

		return $clean ? $clean : $defaults;
	}
}
