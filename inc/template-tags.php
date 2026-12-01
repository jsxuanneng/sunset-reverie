<?php
/**
 * Reusable template tags.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jsxn_posted_on' ) ) {
	/**
	 * Print the post date.
	 */
	function jsxn_posted_on() {
		printf(
			'<span class="posted-on"><time datetime="%1$s">%2$s</time></span>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);
	}
}

if ( ! function_exists( 'jsxn_posted_by' ) ) {
	/**
	 * Print the post author.
	 */
	function jsxn_posted_by() {
		printf(
			'<span class="byline">%s</span>',
			esc_html( get_the_author() )
		);
	}
}

if ( ! function_exists( 'jsxn_post_thumbnail' ) ) {
	/**
	 * Print the featured image with dimensions and lazy loading below the fold.
	 */
	function jsxn_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) {
			the_post_thumbnail(
				'post-thumbnail',
				array(
					'alt'      => the_title_attribute( array( 'echo' => false ) ),
					'decoding' => 'async',
				)
			);
			return;
		}

		printf(
			'<a class="post-thumbnail" href="%s" aria-hidden="true" tabindex="-1">%s</a>',
			esc_url( get_permalink() ),
			get_the_post_thumbnail(
				get_the_ID(),
				'post-thumbnail',
				array(
					'alt'      => the_title_attribute( array( 'echo' => false ) ),
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			)
		);
	}
}
