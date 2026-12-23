<?php
/**
 * 404 template with legacy URL recovery and related content suggestions.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extract the last URL path segment as a legacy slug and readable keywords.
 *
 * @return array{slug:string,keywords:string,path:string}
 */
function jsxn_404_request_info() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	$path = is_string( $path ) ? rawurldecode( $path ) : '';

	$segments = array_values( array_filter( explode( '/', trim( $path, '/' ) ), 'strlen' ) );
	$raw      = empty( $segments ) ? '' : end( $segments );
	$raw      = preg_replace( '/\.(html?|php|aspx?)$/i', '', $raw );

	return array(
		'slug'     => sanitize_title( $raw ),
		'keywords' => sanitize_text_field( trim( str_replace( array( '-', '_', '+' ), ' ', $raw ) ) ),
		'path'     => $path,
	);
}

/**
 * Redirect a legacy URL with 301 when its slug uniquely matches published content.
 *
 * Only GET requests to HTML-like paths are handled; static assets, REST API,
 * admin and ajax requests are left untouched.
 */
function jsxn_404_maybe_redirect_legacy() {
	if ( ! apply_filters( 'jsxn_404_legacy_redirect', true ) ) {
		return;
	}

	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
		return;
	}

	if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'GET' !== strtoupper( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) {
		return;
	}

	$info = jsxn_404_request_info();
	$path = $info['path'];
	$slug = $info['slug'];

	if ( preg_match( '/\.(jpe?g|png|gif|webp|avif|svg|ico|css|js|map|woff2?|ttf|eot|pdf|zip|rar|mp4|webm|xml|json|txt)$/i', $path )
		|| preg_match( '#^/(wp-admin|wp-json|wp-content|wp-includes|xmlrpc\.php|wp-login\.php|feed)(/|$)#i', $path ) ) {
		return;
	}

	if ( '' === $slug || strlen( $slug ) < 3 ) {
		return;
	}

	$matches = get_posts(
		array(
			'post_type'           => array( 'product', 'page', 'post' ),
			'post_status'         => 'publish',
			'post_name__in'       => array( $slug ),
			'posts_per_page'      => 10,
			'no_found_rows'       => true,
			'suppress_filters'    => true,
			'ignore_sticky_posts' => true,
		)
	);

	if ( empty( $matches ) ) {
		return;
	}

	$current_lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '';
	$target_id    = 0;

	if ( 1 === count( $matches ) ) {
		$target_id = (int) $matches[0]->ID;
	} elseif ( $current_lang && function_exists( 'pll_get_post_language' ) ) {
		foreach ( $matches as $match ) {
			if ( pll_get_post_language( (int) $match->ID ) === $current_lang ) {
				$target_id = (int) $match->ID;
				break;
			}
		}
	}

	if ( ! $target_id ) {
		return;
	}

	if ( function_exists( 'pll_get_post' ) && $current_lang ) {
		$translated_id = pll_get_post( $target_id, $current_lang );
		if ( $translated_id ) {
			$target_id = (int) $translated_id;
		}
	}

	$target_url = get_permalink( $target_id );
	if ( ! $target_url ) {
		return;
	}

	$target_path = wp_parse_url( $target_url, PHP_URL_PATH );
	if ( $target_path && untrailingslashit( $target_path ) === untrailingslashit( $path ) ) {
		return;
	}

	wp_safe_redirect( $target_url, 301, 'JSDC Legacy URL' );
	exit;
}
jsxn_404_maybe_redirect_legacy();

$jsxn_404       = jsxn_404_request_info();
$jsxn_keywords  = $jsxn_404['keywords'];
$jsxn_has_terms = strlen( $jsxn_keywords ) >= 3;

$jsxn_product_args = array(
	'post_type'           => 'product',
	'posts_per_page'      => 4,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
$jsxn_content_args = array(
	'post_type'           => array( 'post', 'page' ),
	'posts_per_page'      => 6,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

if ( $jsxn_has_terms ) {
	$jsxn_product_args['s']              = $jsxn_keywords;
	$jsxn_product_args['search_columns'] = array( 'post_title', 'post_excerpt' );
	$jsxn_content_args['s']              = $jsxn_keywords;
	$jsxn_content_args['search_columns'] = array( 'post_title', 'post_excerpt' );
}

$jsxn_products_query = new WP_Query( $jsxn_product_args );
$jsxn_content_query  = new WP_Query( $jsxn_content_args );

if ( ! $jsxn_products_query->have_posts() ) {
	$jsxn_products_query = new WP_Query(
		array(
			'post_type'           => 'product',
			'posts_per_page'      => 4,
			'orderby'             => 'date',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

if ( ! $jsxn_content_query->have_posts() ) {
	$jsxn_content_query = new WP_Query(
		array(
			'post_type'           => array( 'post', 'page' ),
			'posts_per_page'      => 6,
			'orderby'             => 'date',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

get_header();
?>

	<main id="primary" class="site-main error404-main">
		<section class="search-hero error404-hero">
			<div class="home-container">
				<?php jsxn_breadcrumb(); ?>
				<p class="home-eyebrow home-eyebrow--light"><?php esc_html_e( 'Page not found', 'jiangsu-xuanneng' ); ?></p>
				<h1><?php esc_html_e( 'The page you requested does not exist.', 'jiangsu-xuanneng' ); ?></h1>
				<?php if ( '' !== $jsxn_404['path'] ) : ?>
					<p class="error404-hero__path"><code><?php echo esc_html( $jsxn_404['path'] ); ?></code></p>
				<?php endif; ?>
				<div class="search-hero__form">
					<?php jsxn_search_form(); ?>
				</div>
				<div class="error404-actions">
					<a class="button" href="<?php echo esc_url( jsxn_home_url() ); ?>">
						<?php esc_html_e( 'Back to home', 'jiangsu-xuanneng' ); ?>
					</a>
					<a class="button button--ghost" href="<?php echo esc_url( jsxn_get_contact_url() ); ?>">
						<?php esc_html_e( 'Get a Quote', 'jiangsu-xuanneng' ); ?>
					</a>
				</div>
			</div>
		</section>

		<div class="home-container search-results error404-results">
			<?php if ( $jsxn_products_query->have_posts() ) : ?>
				<section class="search-group">
					<h2 class="search-group__title">
						<?php esc_html_e( 'Products', 'jiangsu-xuanneng' ); ?>
						<span class="search-group__count"><?php echo esc_html( (string) $jsxn_products_query->post_count ); ?></span>
					</h2>
					<div class="product-grid search-group__products">
						<?php
						while ( $jsxn_products_query->have_posts() ) :
							$jsxn_products_query->the_post();
							get_template_part( 'template-parts/content', 'product' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( $jsxn_content_query->have_posts() ) : ?>
				<section class="search-group">
					<h2 class="search-group__title">
						<?php esc_html_e( 'Articles and pages', 'jiangsu-xuanneng' ); ?>
						<span class="search-group__count"><?php echo esc_html( (string) $jsxn_content_query->post_count ); ?></span>
					</h2>
					<ul class="search-list">
						<?php
						while ( $jsxn_content_query->have_posts() ) :
							$jsxn_content_query->the_post();
							?>
							<li class="search-item">
								<a class="search-item__link" href="<?php the_permalink(); ?>" rel="bookmark">
									<span class="search-item__type"><?php echo esc_html( jsxn_search_result_type_label( get_post_type() ) ); ?></span>
									<span class="search-item__title"><?php the_title(); ?></span>
									<span class="search-item__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></span>
								</a>
							</li>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</ul>
				</section>
			<?php endif; ?>
		</div>
	</main>

<?php
get_footer();
