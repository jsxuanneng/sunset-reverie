<?php
/**
 * Theme setup: supports, menus, content width.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', 'jsxn_setup' );
/**
 * Register theme features.
 */
function jsxn_setup() {
	load_theme_textdomain( 'jiangsu-xuanneng', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 112,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Rank Math must emit BreadcrumbList Schema; templates reuse the same trail.
	add_theme_support( 'rank-math-breadcrumbs' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'menu-1' => __( 'Primary Menu', 'jiangsu-xuanneng' ),
		)
	);
}

add_action( 'after_setup_theme', 'jsxn_content_width', 0 );
/**
 * Set the global content width.
 */
function jsxn_content_width() {
	$GLOBALS['content_width'] = 1200;
}
