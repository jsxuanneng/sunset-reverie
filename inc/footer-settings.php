<?php
/**
 * Dedicated admin page for editable footer content.
 *
 * The page embeds the footer ACF field group and targets the current-language
 * home page, so values stay per-language without forcing editors to open the
 * home page editor.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'jsxn_footer_settings_menu' );
/**
 * Register the footer settings page under Theme Settings.
 */
function jsxn_footer_settings_menu() {
	add_submenu_page(
		'jsxn-theme-settings',
		__( 'Footer Content', 'jiangsu-xuanneng' ),
		__( 'Footer Content', 'jiangsu-xuanneng' ),
		'manage_options',
		'jsxn-footer-content',
		'jsxn_footer_settings_page'
	);
}

add_action( 'admin_init', 'jsxn_footer_settings_form_head' );
/**
 * Process the embedded ACF form before any output is sent.
 */
function jsxn_footer_settings_form_head() {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	if ( 'jsxn-footer-content' === $page && function_exists( 'acf_form_head' ) ) {
		acf_form_head();
	}
}

/**
 * Render the footer settings page.
 */
function jsxn_footer_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$page_id = function_exists( 'jsxn_get_home_page_id' ) ? jsxn_get_home_page_id() : 0;

	echo '<div class="wrap jsxn-settings">';
	echo '<h1>' . esc_html__( 'Footer Content', 'jiangsu-xuanneng' ) . '</h1>';
	echo '<p class="description">' . esc_html__( 'Edit the footer links, labels and copyright for the current language. Leave a field empty to use the theme default.', 'jiangsu-xuanneng' ) . '</p>';

	jsxn_footer_settings_language_links();

	if ( ! $page_id ) {
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'No home page found. Set a static home page first.', 'jiangsu-xuanneng' ) . '</p></div>';
		echo '</div>';
		return;
	}

	if ( ! function_exists( 'acf_form' ) ) {
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'ACF is required to edit footer content.', 'jiangsu-xuanneng' ) . '</p></div>';
		echo '</div>';
		return;
	}

	acf_form(
		array(
			'post_id'         => (int) $page_id,
			'field_groups'    => array( 'group_jsxn_footer' ),
			'form'            => true,
			'submit_value'    => __( 'Save Footer Content', 'jiangsu-xuanneng' ),
			'updated_message' => __( 'Footer content saved.', 'jiangsu-xuanneng' ),
		)
	);

	echo '</div>';
}

/**
 * Render simple language links for Polylang sites.
 */
function jsxn_footer_settings_language_links() {
	if ( ! function_exists( 'pll_languages_list' ) || ! function_exists( 'pll_current_language' ) ) {
		return;
	}

	$languages = pll_languages_list( array( 'fields' => 'slug' ) );
	if ( ! is_array( $languages ) || count( $languages ) < 2 ) {
		return;
	}

	$current = (string) pll_current_language();
	$base    = admin_url( 'admin.php?page=jsxn-footer-content' );

	echo '<p class="jsxn-footer-languages">';

	foreach ( $languages as $language ) {
		$language = (string) $language;
		$url      = add_query_arg( 'lang', $language, $base );
		$label    = function_exists( 'pll_get_language' ) ? pll_get_language( $language, 'name' ) : $language;
		$label    = $label ? $label : strtoupper( $language );

		printf(
			'<a href="%s" style="%s">%s</a> ',
			esc_url( $url ),
			$language === $current ? 'font-weight:600;text-decoration:underline' : '',
			esc_html( $label )
		);
	}

	echo '</p>';
}
