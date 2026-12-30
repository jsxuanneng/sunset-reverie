<?php
/**
 * Front-end performance hints.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jsxn_lcp_image_id' ) ) {
	/**
	 * Resolve the first visible hero slide image ID.
	 *
	 * @return int
	 */
	function jsxn_lcp_image_id() {
		if ( ! is_front_page() || ! function_exists( 'jsxn_get_home_field' ) ) {
			return 0;
		}

		for ( $slide_number = 1; $slide_number <= JSXN_HOME_HERO_SLIDES; $slide_number++ ) {
			$slide = jsxn_get_home_field( 'hero_slide_' . $slide_number . '_image' );

			if ( is_array( $slide ) && ! empty( $slide['ID'] ) ) {
				return (int) $slide['ID'];
			}

			if ( is_numeric( $slide ) && (int) $slide > 0 ) {
				return (int) $slide;
			}
		}

		$hero = jsxn_get_home_field( 'hero_image' );

		if ( is_array( $hero ) && ! empty( $hero['ID'] ) ) {
			return (int) $hero['ID'];
		}

		if ( is_numeric( $hero ) && (int) $hero > 0 ) {
			return (int) $hero;
		}

		return 0;
	}
}

if ( ! function_exists( 'jsxn_hero_lcp_image_sizes' ) ) {
	/**
	 * Sizes attribute shared by the first hero slide markup and its preload.
	 *
	 * On phones this resolves to the 1024px candidate instead of the 1536px one.
	 *
	 * @return string
	 */
	function jsxn_hero_lcp_image_sizes() {
		return '(max-width: 767px) 380px, 100vw';
	}
}

if ( ! function_exists( 'jsxn_preload_lcp_image' ) ) {
	/**
	 * Preload the LCP hero image with the same srcset used by the markup.
	 */
	function jsxn_preload_lcp_image() {
		$image_id = jsxn_lcp_image_id();

		if ( ! $image_id ) {
			return;
		}

		$src = wp_get_attachment_image_url( $image_id, 'full' );

		if ( ! $src ) {
			return;
		}

		$srcset = wp_get_attachment_image_srcset( $image_id, 'full' );
		$sizes  = jsxn_hero_lcp_image_sizes();

		$type = '';
	if ( function_exists( 'jsxn_maybe_webp_url' ) ) {
		$webp_src = jsxn_maybe_webp_url( $src );
		if ( preg_match( '/\.webp(?:[?#]|$)/i', $webp_src ) ) {
			$type = ' type="image/webp"';
		}
	}

	// Keep href as the fallback for browsers without imagesrcset support.
	printf( '<link rel="preload" as="image"%s href="%s"', $type, esc_url( $src ) );

		if ( $srcset ) {
			printf( ' imagesrcset="%s"', esc_attr( $srcset ) );
		}

		if ( $sizes ) {
			printf( ' imagesizes="%s"', esc_attr( $sizes ) );
		}

		echo ' fetchpriority="high">';
	}
}
add_action( 'wp_head', 'jsxn_preload_lcp_image', 1 );

if ( ! function_exists( 'jsxn_page_hero_lcp_url' ) ) {
	/**
	 * Resolve the CSS background hero used as the LCP image on About/Contact.
	 *
	 * @return string
	 */
	function jsxn_page_hero_lcp_url() {
		if ( is_page_template( 'page-about.php' ) && function_exists( 'jsxn_get_page_image_url' ) ) {
			$hero = jsxn_get_page_image_url( 'hero_image', 'jsxn_about_entrance_banner_image' );
			$hero = $hero ? $hero : (string) get_option( 'jsxn_about_entrance_image', '' );

			return $hero ? $hero : (string) get_option( 'jsxn_contact_hero_image', '' );
		}

		if ( is_page_template( 'page-contact.php' ) && function_exists( 'jsxn_get_page_image_url' ) ) {
			return (string) jsxn_get_page_image_url( 'hero_image', 'jsxn_contact_hero_image' );
		}

		return '';
	}
}

if ( ! function_exists( 'jsxn_preload_page_hero_image' ) ) {
	/**
	 * Preload the CSS background hero before stylesheets are parsed.
	 */
	function jsxn_preload_page_hero_image() {
		$src = jsxn_page_hero_lcp_url();

		if ( '' === $src ) {
			return;
		}

		$type = '';
		if ( preg_match( '/\.webp(?:[?#]|$)/i', $src ) ) {
			$type = ' type="image/webp"';
		}

		printf( '<link rel="preload" as="image"%s href="%s" fetchpriority="high">', $type, esc_url( $src ) );
	}
}
add_action( 'wp_head', 'jsxn_preload_page_hero_image', 1 );
