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
	$map    = array(
		'zh_CN' => 'zh_CN',
		'de_DE' => 'de_DE',
		'ru_RU' => 'ru_RU',
		'fr_FR' => 'fr_FR',
		'es_ES' => 'es_ES',
		'ar'    => 'ar',
	);

	$language = '';

	foreach ( $map as $prefix => $file ) {
		if ( 0 === strpos( $locale, $prefix ) ) {
			$language = $file;
			break;
		}
	}

	if ( ! $language ) {
		return;
	}

	$translation_file = get_template_directory() . '/languages/' . $language . '.l10n.php';
	if ( ! file_exists( $translation_file ) ) {
		return;
	}

	load_textdomain( 'jiangsu-xuanneng', $translation_file, $locale );
}

add_action( 'after_setup_theme', 'jsxn_load_rank_math_chinese', 0 );
add_action( 'init', 'jsxn_load_rank_math_chinese', 20 );
/**
 * Load the bundled Rank Math Chinese translation in wp-admin.
 *
 * The theme ships the MO file so a fresh deployment is translated without
 * any extra step. Rank Math builds its module titles/descriptions on
 * `after_setup_theme` priority 2, so the early hook is required for those
 * cached strings to be translated. The `init` hook re-asserts the same
 * catalog for translations rendered later.
 */
function jsxn_load_rank_math_chinese() {
	if ( ! is_admin() ) {
		return;
	}

	$locale = determine_locale();

	if ( 0 !== strpos( $locale, 'zh_CN' ) ) {
		return;
	}

	$mo_file = get_template_directory() . '/languages/seo-by-rank-math-zh_CN.mo';

	if ( ! file_exists( $mo_file ) ) {
		return;
	}

	load_textdomain( 'seo-by-rank-math', $mo_file, $locale );
}
