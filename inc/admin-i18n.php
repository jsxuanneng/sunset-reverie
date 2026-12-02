<?php
/**
 * Load theme admin translations only in wp-admin.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'jsxn_load_admin_translations', 5 );
/**
 * Load zh_CN labels for theme-registered admin UI only.
 */
function jsxn_load_admin_translations() {
	if ( ! is_admin() ) {
		return;
	}

	$locale = determine_locale();
	if ( 0 !== strpos( $locale, 'zh_CN' ) ) {
		return;
	}

	$translation_file = get_template_directory() . '/languages/zh_CN.l10n.php';
	if ( ! file_exists( $translation_file ) ) {
		return;
	}

	load_textdomain( 'jiangsu-xuanneng', $translation_file, $locale );
}
