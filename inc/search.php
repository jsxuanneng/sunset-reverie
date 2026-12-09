<?php
/**
 * Site search: results scope, robots and form helpers.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'pre_get_posts', 'jsxn_extend_search_post_types' );
/**
 * Include products in front-end search results.
 *
 * @param WP_Query $query Query object.
 */
function jsxn_extend_search_post_types( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}

	$query->set( 'post_type', array( 'post', 'page', 'product' ) );
	$query->set( 'posts_per_page', 12 );
}

add_filter( 'rank_math/frontend/robots', 'jsxn_noindex_search' );
/**
 * Keep search result pages out of the index.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function jsxn_noindex_search( $robots ) {
	if ( is_search() ) {
		$robots['index']  = 'noindex';
		$robots['follow'] = 'follow';
	}

	return $robots;
}

if ( ! function_exists( 'jsxn_get_search_url' ) ) {
	/**
	 * Return the language-aware search results URL for a query.
	 *
	 * @param string $query Optional search query.
	 * @return string
	 */
	function jsxn_get_search_url( $query = '' ) {
		$url = home_url( '/' );

		if ( '' === $query ) {
			return $url;
		}

		return add_query_arg( 's', rawurlencode( $query ), $url );
	}
}

if ( ! function_exists( 'jsxn_search_form' ) ) {
	/**
	 * Print the site search form.
	 *
	 * @param string $class Optional extra form class.
	 */
	function jsxn_search_form( $class = '' ) {
		$form_class = 'site-search__form';

		if ( $class ) {
			$form_class .= ' ' . $class;
		}
		?>
		<form class="<?php echo esc_attr( $form_class ); ?>" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="site-search-field"><?php esc_html_e( 'Search products, articles and pages', 'jiangsu-xuanneng' ); ?></label>
			<input
				id="site-search-field"
				class="site-search__field"
				type="search"
				name="s"
				value="<?php echo esc_attr( get_search_query() ); ?>"
				placeholder="<?php esc_attr_e( 'Search products, articles and pages', 'jiangsu-xuanneng' ); ?>"
				autocomplete="off"
			>
			<button class="site-search__submit" type="submit">
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'jiangsu-xuanneng' ); ?></span>
				<span class="site-search__submit-icon" aria-hidden="true"></span>
			</button>
		</form>
		<?php
	}
}

if ( ! function_exists( 'jsxn_search_result_type_label' ) ) {
	/**
	 * Human readable label for a search result post type.
	 *
	 * @param string $post_type Post type slug.
	 * @return string
	 */
	function jsxn_search_result_type_label( $post_type ) {
		switch ( $post_type ) {
			case 'product':
				return __( 'Product', 'jiangsu-xuanneng' );
			case 'page':
				return __( 'Page', 'jiangsu-xuanneng' );
			default:
				return __( 'Article', 'jiangsu-xuanneng' );
		}
	}
}
