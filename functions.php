<?php
/**
 * Theme bootstrap. Only loads feature modules.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'JSXN_THEME_VERSION' ) ) {
	define( 'JSXN_THEME_VERSION', '0.24.58' );
}

if ( ! defined( 'JSXN_HOME_HERO_SLIDES' ) ) {
	define( 'JSXN_HOME_HERO_SLIDES', 5 );
}

foreach ( array(
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/cpt.php',
	'inc/acf.php',
	'inc/acf-home.php',
	'inc/acf-pages.php',
	'inc/acf-footer.php',
	'inc/footer-settings.php',
	'inc/admin-i18n.php',
	'inc/fluentform-i18n.php',
	'inc/template-tags.php',
	'inc/conversion.php',
	'inc/drawings-upload.php',
	'inc/analytics.php',
	'inc/performance.php',
	'inc/nav-menu.php',
	'inc/search.php',
	'inc/image-optimizer.php',
	'inc/bootstrap.php',
	'inc/seo.php',
	'inc/seo-home.php',
	'inc/theme-settings.php',
) as $jsxn_module ) {
	require_once get_theme_file_path( $jsxn_module );
}
