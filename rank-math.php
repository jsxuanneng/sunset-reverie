<?php
/**
 * Rank Math theme integration.
 *
 * Rank Math automatically loads this file during plugin bootstrap, before the
 * theme's functions.php and before it caches its settings. Setting overrides
 * must live here to take effect on the first read.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jsxn_rank_math_company_knowledge_graph' ) ) {
	/**
	 * Force Company as Rank Math's Knowledge Graph type.
	 *
	 * Without WooCommerce/EDD Rank Math defaults to Person, which makes the
	 * publisher entity a Person on a B2B manufacturer site and leaves our own
	 * Organization as a disconnected twin.
	 *
	 * @param mixed $options Raw rank-math-options-titles value.
	 * @return mixed
	 */
	function jsxn_rank_math_company_knowledge_graph( $options ) {
		if ( ! apply_filters( 'jsxn_rank_math_company_knowledge_graph', true ) ) {
			return $options;
		}

		if ( ! is_array( $options ) ) {
			$options = array();
		}

		$options['knowledgegraph_type'] = 'company';

		return $options;
	}
}
add_filter( 'option_rank-math-options-titles', 'jsxn_rank_math_company_knowledge_graph', 20 );
