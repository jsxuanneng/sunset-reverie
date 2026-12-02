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
	define( 'JSXN_THEME_VERSION', '0.10.5' );
}

foreach ( array(
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/cpt.php',
	'inc/acf.php',
	'inc/acf-home.php',
	'inc/admin-i18n.php',
	'inc/template-tags.php',
) as $jsxn_module ) {
	require_once get_theme_file_path( $jsxn_module );
}
