<?php
/**
 * Asset loading and wp_head cleanup.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'jsxn_enqueue_assets' );
/**
 * Enqueue the compiled stylesheet and the front-page carousel script.
 */
function jsxn_enqueue_assets() {
	wp_enqueue_style(
		'jsxn-style',
		get_stylesheet_uri(),
		array(),
		JSXN_THEME_VERSION
	);

	wp_enqueue_script(
		'jsxn-header',
		get_template_directory_uri() . '/assets/js/header.js',
		array(),
		JSXN_THEME_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'jsxn-hero-carousel',
			get_template_directory_uri() . '/assets/js/hero-carousel.js',
			array(),
			JSXN_THEME_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );

add_action( 'wp_print_styles', 'jsxn_dequeue_dashicons', 100 );
/**
 * Do not load dashicons on the front end.
 */
function jsxn_dequeue_dashicons() {
	if ( ! is_admin() ) {
		wp_dequeue_style( 'dashicons' );
	}
}

add_filter( 'wp_resource_hints', 'jsxn_remove_wp_resource_hints', 10, 2 );
/**
 * Remove the s.w.org DNS prefetch hint.
 *
 * @param array  $urls Resource hints.
 * @param string $type Hint type.
 * @return array
 */
function jsxn_remove_wp_resource_hints( $urls, $type ) {
	if ( 'dns-prefetch' !== $type ) {
		return $urls;
	}

	return array_values(
		array_filter(
			$urls,
			static function ( $url ) {
				return false === strpos( $url, 's.w.org' );
			}
		)
	);
}

add_action( 'wp_footer', 'jsxn_deregister_embed_script', 1 );
/**
 * Do not load wp-embed.
 */
function jsxn_deregister_embed_script() {
	wp_deregister_script( 'wp-embed' );
}
