<?php
/**
 * Structured data additions.
 *
 * Single source of truth: every entity below is built by one function and then
 * routed either into Rank Math's graph (when Rank Math owns the JSON-LD output)
 * or into the theme's own fallback graph. Never build the same entity twice.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jsxn_feed_noindex_headers' ) ) {
	/**
	 * Ask search engines not to index RSS/Atom feeds.
	 *
	 * Feeds do not print a robots meta tag, so the hint is sent as an
	 * X-Robots-Tag response header through wp_headers.
	 *
	 * @param array $headers Response headers.
	 * @return array
	 */
	function jsxn_feed_noindex_headers( $headers ) {
		if ( is_feed() ) {
			$headers['X-Robots-Tag'] = 'noindex, follow';
		}
		return $headers;
	}
}
add_filter( 'wp_headers', 'jsxn_feed_noindex_headers' );

if ( ! function_exists( 'jsxn_rank_math_schema_active' ) ) {
	/**
	 * Whether Rank Math is active and owns the JSON-LD graph.
	 *
	 * When true the theme must NOT print its own <script type="application/ld+json">,
	 * otherwise the page ends up with two graphs sharing the same @id values.
	 *
	 * @return bool
	 */
	function jsxn_rank_math_schema_active() {
		$active = false;

		if ( class_exists( 'RankMath' ) ) {
			$active = true;

			if ( class_exists( 'RankMath\Helper' ) && method_exists( 'RankMath\Helper', 'is_module_active' ) ) {
				$active = (bool) \RankMath\Helper::is_module_active( 'rich-snippet' );
			}
		}

		/**
		 * Filter whether Rank Math owns the structured data output.
		 *
		 * @param bool $active Whether Rank Math schema output is active.
		 */
		return (bool) apply_filters( 'jsxn_rank_math_schema_active', $active );
	}
}

if ( ! function_exists( 'jsxn_schema_has_type' ) ) {
	/**
	 * Check whether a graph already contains an entity of one of the given types.
	 *
	 * @param array $data  Graph entities.
	 * @param array $types Schema types to look for.
	 * @return bool
	 */
	function jsxn_schema_has_type( $data, $types ) {
		foreach ( (array) $data as $entity ) {
			if ( ! is_array( $entity ) || empty( $entity['@type'] ) ) {
				continue;
			}

			$entity_types = (array) $entity['@type'];

			foreach ( (array) $types as $type ) {
				if ( in_array( $type, $entity_types, true ) ) {
					return true;
				}
			}
		}

		return false;
	}
}

if ( ! function_exists( 'jsxn_schema_logo_url' ) ) {
	/**
	 * Resolve a real logo URL for the Organization entity.
	 *
	 * Never fall back to a theme path that may not exist: an empty string makes
	 * the caller skip the property instead of publishing a 404 image.
	 *
	 * @return string
	 */
	function jsxn_schema_logo_url() {
		$logo_id = (int) get_theme_mod( 'custom_logo' );

		if ( $logo_id ) {
			$logo_url = wp_get_attachment_url( $logo_id );

			if ( $logo_url ) {
				return $logo_url;
			}
		}

		if ( function_exists( 'get_site_icon_url' ) ) {
			$icon_url = get_site_icon_url( 512 );

			if ( $icon_url ) {
				return $icon_url;
			}
		}

		return '';
	}
}

if ( ! function_exists( 'jsxn_organization_defaults' ) ) {
	/**
	 * Default organization profile values used when an option is empty.
	 *
	 * @return array<string,string>
	 */
	function jsxn_organization_defaults() {
		return array(
			'jsxn_org_name'          => 'Jiangsu Dazzling Conveyor Belt Co., Ltd.',
			'jsxn_org_legal_name'    => 'Jiangsu Dazzling Conveyor Belt Co., Ltd.',
			'jsxn_org_founding_date' => '2015',
			'jsxn_org_street'        => 'Tianrun Yuan, Huishan District',
			'jsxn_org_locality'      => 'Wuxi',
			'jsxn_org_region'        => 'Jiangsu',
			'jsxn_org_country'       => 'CN',
		);
	}
}

if ( ! function_exists( 'jsxn_organization_options' ) ) {
	/**
	 * Editable organization profile fields.
	 *
	 * @return array<string,string>
	 */
	function jsxn_organization_options() {
		return array(
			'jsxn_org_name'          => __( 'Organization name', 'jiangsu-xuanneng' ),
			'jsxn_org_legal_name'    => __( 'Legal name', 'jiangsu-xuanneng' ),
			'jsxn_org_founding_date' => __( 'Founding date (YYYY)', 'jiangsu-xuanneng' ),
			'jsxn_org_street'        => __( 'Street address', 'jiangsu-xuanneng' ),
			'jsxn_org_locality'      => __( 'City / locality', 'jiangsu-xuanneng' ),
			'jsxn_org_region'        => __( 'State / region', 'jiangsu-xuanneng' ),
			'jsxn_org_country'       => __( 'Country code (ISO 3166-1 alpha-2)', 'jiangsu-xuanneng' ),
		);
	}
}

if ( ! function_exists( 'jsxn_organization_value' ) ) {
	/**
	 * Read one organization profile option, falling back to the default.
	 *
	 * @param string $option Option key.
	 * @return string
	 */
	function jsxn_organization_value( $option ) {
		$defaults = jsxn_organization_defaults();
		$default  = isset( $defaults[ $option ] ) ? $defaults[ $option ] : '';
		$value    = trim( (string) get_option( $option, '' ) );

		return '' !== $value ? $value : $default;
	}
}

if ( ! function_exists( 'jsxn_schema_organization' ) ) {
	/**
	 * Build the Organization entity.
	 *
	 * @return array<string,mixed>
	 */
	function jsxn_schema_organization() {
		$logo_url = jsxn_schema_logo_url();
		$hero_url = (string) get_option( 'jsxn_about_entrance_image', '' );
		$hero_url = $hero_url ? $hero_url : (string) get_option( 'jsxn_contact_hero_image', '' );

		$organization = array(
			'@type'         => 'Organization',
			'@id'           => home_url( '/#organization' ),
			'name'          => jsxn_organization_value( 'jsxn_org_name' ),
			'legalName'     => jsxn_organization_value( 'jsxn_org_legal_name' ),
			'alternateName' => 'JSDC',
			'url'           => home_url( '/' ),
			'foundingDate'  => jsxn_organization_value( 'jsxn_org_founding_date' ),
			'email'         => jsxn_contact_email(),
			'telephone'     => jsxn_contact_phone(),
			'address'       => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => jsxn_organization_value( 'jsxn_org_street' ),
				'addressLocality' => jsxn_organization_value( 'jsxn_org_locality' ),
				'addressRegion'   => jsxn_organization_value( 'jsxn_org_region' ),
				'addressCountry'  => jsxn_organization_value( 'jsxn_org_country' ),
			),
			'areaServed'    => 'Worldwide',
			'knowsAbout'    => array(
				'Belt conveyor systems',
				'Stacker conveyors',
				'Ship loaders',
				'Industrial silos',
				'Bulk storage systems',
				'Conveyor idlers',
				'Conveyor pulleys',
				'Bulk material handling',
				'Port conveying systems',
				'Mining conveying systems',
			),
			'contactPoint'  => array(
				'@type'       => 'ContactPoint',
				'contactType' => 'sales',
				'email'       => jsxn_contact_email(),
				'telephone'   => jsxn_contact_phone(),
				'areaServed'  => 'Worldwide',
			),
		);

		if ( $logo_url ) {
			$organization['logo'] = $logo_url;
		}

		if ( $hero_url ) {
			$organization['image'] = $hero_url;
		} elseif ( $logo_url ) {
			$organization['image'] = $logo_url;
		}

		$same_as = array();
		foreach ( array_keys( jsxn_social_networks() ) as $network ) {
			$url = trim( (string) get_option( 'jsxn_social_' . $network, '' ) );

			if ( '' !== $url && filter_var( $url, FILTER_VALIDATE_URL ) ) {
				$same_as[] = $url;
			}
		}

		if ( $same_as ) {
			$organization['sameAs'] = array_values( array_unique( $same_as ) );
		}

		return $organization;
	}
}

if ( ! function_exists( 'jsxn_schema_faq_node' ) ) {
	/**
	 * Build the FAQPage entity from the rows the templates render.
	 *
	 * @return array<string,mixed>|null Null when the page has no visible FAQ.
	 */
	function jsxn_schema_faq_node() {
		if ( ! is_page_template( 'page-support.php' ) && ! is_tax( 'product_cat' ) ) {
			return null;
		}

		$faq_base = get_permalink();
		$faq_rows = array();

		if ( is_tax( 'product_cat' ) ) {
			$term      = get_queried_object();
			$term_link = $term ? get_term_link( $term, 'product_cat' ) : '';

			if ( ! is_wp_error( $term_link ) && $term_link ) {
				$faq_base = $term_link;
			}

			$faq_rows = jsxn_category_faqs( $term );
		} else {
			$faq_rows = jsxn_support_faqs();
		}

		$faq_questions = jsxn_schema_faq_questions( $faq_rows );

		if ( empty( $faq_questions ) ) {
			return null;
		}

		return array(
			'@type'      => 'FAQPage',
			'@id'        => $faq_base . '#faq',
			'mainEntity' => $faq_questions,
		);
	}
}

if ( ! function_exists( 'jsxn_schema_blog_node' ) ) {
	/**
	 * Build the Blog entity for the insights listing only.
	 *
	 * A Blog entity must not be emitted on single posts.
	 *
	 * @return array<string,mixed>|null
	 */
	function jsxn_schema_blog_node() {
		if ( ! is_page_template( 'page-insights.php' ) && ! is_category() ) {
			return null;
		}

		return array(
			'@type'      => 'Blog',
			'@id'        => home_url( '/#blog' ),
			'name'       => __( 'JSDC Insights', 'jiangsu-xuanneng' ),
			'url'        => jsxn_get_insights_url(),
			'publisher'  => array( '@id' => home_url( '/#organization' ) ),
		);
	}
}

if ( ! function_exists( 'jsxn_schema_product_node' ) ) {
	/**
	 * Build the Product entity for a product page.
	 *
	 * @param int $product_id Product ID.
	 * @return array<string,mixed>
	 */
	function jsxn_schema_product_node( $product_id ) {
		$hero_id       = function_exists( 'jsxn_get_product_hero_id' ) ? jsxn_get_product_hero_id( $product_id ) : 0;
		$product_image = $hero_id ? wp_get_attachment_image_url( $hero_id, 'full' ) : '';
		$terms         = get_the_terms( $product_id, 'product_cat' );

		$product = array(
			'@type'        => 'Product',
			'@id'          => get_permalink( $product_id ) . '#product',
			'name'         => get_the_title( $product_id ),
			'description'  => jsxn_schema_product_description( $product_id ),
			'url'          => get_permalink( $product_id ),
			'category'     => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '',
			'manufacturer' => array( '@id' => home_url( '/#organization' ) ),
			'brand'        => array( '@id' => home_url( '/#organization' ) ),
		);

		if ( $product_image ) {
			$product['image'] = $product_image;
		}

		return $product;
	}
}

add_action( 'wp_head', 'jsxn_output_x_default_hreflang', 2 );
/**
 * Output x-default hreflang when no multilingual plugin owns hreflang.
 *
 * Polylang already emits x-default on the front page and deliberately emits
 * nothing on paged URLs, so the theme must stay silent when it is active.
 */
function jsxn_output_x_default_hreflang() {
	if ( function_exists( 'pll_the_languages' ) || defined( 'POLYLANG_VERSION' ) ) {
		return;
	}

	if ( ! is_front_page() ) {
		return;
	}

	echo '<link rel="alternate" href="' . esc_url( home_url( '/' ) ) . '" hreflang="x-default" />' . "\n";
}

/**
 * Add x-default through Polylang's hreflang list.
 *
 * Polylang only emits x-default when the default language slug is visible in
 * URLs. This site hides it, so the theme supplies the missing value instead.
 *
 * @param array<string,string> $hreflangs Hreflang map keyed by language code.
 * @return array<string,string>
 */
function jsxn_add_polylang_x_default_hreflang( $hreflangs ) {
	if ( ! is_array( $hreflangs ) || isset( $hreflangs['x-default'] ) || ! is_front_page() ) {
		return $hreflangs;
	}

	$hreflangs['x-default'] = function_exists( 'pll_home_url' ) ? pll_home_url( 'en' ) : home_url( '/' );

	return $hreflangs;
}
add_filter( 'pll_rel_hreflang_attributes', 'jsxn_add_polylang_x_default_hreflang' );

if ( ! function_exists( 'jsxn_output_structured_data' ) ) {
	/**
	 * Output theme-owned JSON-LD when the SEO plugin does not provide it.
	 */
	function jsxn_output_structured_data() {
		if ( jsxn_rank_math_schema_active() ) {
			return;
		}

		if ( ! apply_filters( 'jsxn_output_structured_data', true ) ) {
			return;
		}

		$graph = array( jsxn_schema_organization() );

		$breadcrumb_node = jsxn_schema_breadcrumb_node();
		if ( $breadcrumb_node ) {
			$graph[] = $breadcrumb_node;
		}

		if ( is_front_page() ) {
			$graph[] = array(
				'@type'      => 'WebSite',
				'@id'        => home_url( '/#website' ),
				'name'       => get_bloginfo( 'name' ),
				'url'        => home_url( '/' ),
				'publisher'  => array( '@id' => home_url( '/#organization' ) ),
			);
		}

		if ( is_singular( 'post' ) ) {
			$post_id = get_the_ID();
			$graph[] = array(
				'@type'            => 'Article',
				'@id'              => get_permalink( $post_id ) . '#article',
				'headline'         => get_the_title( $post_id ),
				'datePublished'    => get_the_date( 'c', $post_id ),
				'dateModified'     => get_the_modified_date( 'c', $post_id ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ),
				),
				'publisher'        => array( '@id' => home_url( '/#organization' ) ),
				'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => get_permalink( $post_id ) ),
			);
		}

		$faq_node = jsxn_schema_faq_node();
		if ( $faq_node ) {
			$graph[] = $faq_node;
		}

		$blog_node = jsxn_schema_blog_node();
		if ( $blog_node ) {
			$graph[] = $blog_node;
		}

		if ( is_singular( 'product' ) ) {
			$graph[] = jsxn_schema_product_node( get_the_ID() );
		}

		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		) . '</script>';
	}
}
add_action( 'wp_head', 'jsxn_output_structured_data', 20 );

if ( ! function_exists( 'jsxn_inject_rank_math_schema' ) ) {
	/**
	 * Add theme entities to Rank Math's graph without duplicating its entities.
	 *
	 * @param array $data Rank Math graph entities.
	 * @return array
	 */
	function jsxn_inject_rank_math_schema( $data ) {
		if ( ! is_array( $data ) ) {
			$data = array();
		}

		$organization = jsxn_schema_organization();
		$publisher    = ( isset( $data['publisher'] ) && is_array( $data['publisher'] ) ) ? $data['publisher'] : array();

		if ( ! empty( $publisher['@id'] ) && $publisher['@id'] === $organization['@id'] ) {
			// Same @id: enrich Rank Math's entity instead of adding a conflicting twin.
			$data['publisher'] = array_merge( $organization, $publisher );
		} elseif ( ! jsxn_schema_has_type( $data, array( 'Organization' ) ) ) {
			$data['jsxnOrganization'] = $organization;
		}

		$faq_node = jsxn_schema_faq_node();
		if ( $faq_node && ! jsxn_schema_has_type( $data, array( 'FAQPage' ) ) ) {
			$data['jsxnFAQPage'] = $faq_node;
		}

		$blog_node = jsxn_schema_blog_node();
		if ( $blog_node && ! jsxn_schema_has_type( $data, array( 'Blog' ) ) ) {
			$data['jsxnBlog'] = $blog_node;
		}

		if ( is_singular( 'product' ) && ! jsxn_schema_has_type( $data, array( 'Product', 'WooCommerceProduct', 'EDDProduct' ) ) ) {
			$data['jsxnProduct'] = jsxn_schema_product_node( get_the_ID() );
		}

		return $data;
	}
}
add_filter( 'rank_math/json_ld', 'jsxn_inject_rank_math_schema', 20 );

if ( ! function_exists( 'jsxn_schema_breadcrumb_node' ) ) {
	/**
	 * Build a BreadcrumbList from the breadcrumb trail used by templates.
	 *
	 * @return array<string,mixed>|null
	 */
	function jsxn_schema_breadcrumb_node() {
		if ( is_front_page() || ! class_exists( '\RankMath\Frontend\Breadcrumbs' ) ) {
			return null;
		}

		$trail = \RankMath\Frontend\Breadcrumbs::get();
		if ( ! $trail ) {
			return null;
		}

		$crumbs = $trail->get_crumbs();
		if ( empty( $crumbs ) ) {
			return null;
		}

		$canonical = class_exists( '\RankMath\Paper\Paper' ) ? \RankMath\Paper\Paper::get()->get_canonical() : '';
		$canonical = $canonical ? $canonical : get_permalink();

		$entity = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $canonical . '#breadcrumb',
			'itemListElement' => array(),
		);

		$position = 1;
		foreach ( $crumbs as $crumb ) {
			if ( ! empty( $crumb['hide_in_schema'] ) || empty( $crumb[1] ) ) {
				continue;
			}

			$entity['itemListElement'][] = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'item'     => array(
					'@id'  => $crumb[1],
					'name' => $crumb[0],
				),
			);

			++$position;
		}

		return empty( $entity['itemListElement'] ) ? null : $entity;
	}
}

if ( ! function_exists( 'jsxn_add_breadcrumb_schema' ) ) {
	/**
	 * Ensure Rank Math emits BreadcrumbList when its Schema module is active.
	 *
	 * @param array<string,mixed> $data JSON-LD graph.
	 * @return array<string,mixed>
	 */
	function jsxn_add_breadcrumb_schema( $data ) {
		if ( ! is_array( $data ) || isset( $data['BreadcrumbList'] ) ) {
			return $data;
		}

		$node = jsxn_schema_breadcrumb_node();
		if ( $node ) {
			$data['BreadcrumbList'] = $node;
		}

		return $data;
	}
}
add_filter( 'rank_math/json_ld', 'jsxn_add_breadcrumb_schema', 30 );

if ( ! function_exists( 'jsxn_seo_current_language' ) ) {
	/**
	 * Current Polylang language slug, defaulting to English.
	 *
	 * @return string
	 */
	function jsxn_seo_current_language() {
		$lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '';

		return $lang ? $lang : 'en';
	}
}

if ( ! function_exists( 'jsxn_rank_math_home_label_setting' ) ) {
	/**
	 * Read `breadcrumbs_home_label` exactly as stored in wp_options.
	 *
	 * get_option() must not be used here. Polylang registers this Rank Math
	 * option as translatable and rewrites its value on read, so a label the
	 * editor customized looks identical to the translated default. Only the
	 * raw row still tells us whether a human touched the field.
	 *
	 * @return string
	 */
	function jsxn_rank_math_home_label_setting() {
		static $label = null;

		if ( null !== $label ) {
			return $label;
		}

		global $wpdb;

		$raw = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT option_value FROM {$wpdb->options} WHERE option_name = %s",
				'rank-math-options-general'
			)
		);

		$options = maybe_unserialize( $raw );
		$label   = is_array( $options ) && isset( $options['breadcrumbs_home_label'] )
			? trim( (string) $options['breadcrumbs_home_label'] )
			: '';

		return $label;
	}
}

if ( ! function_exists( 'jsxn_breadcrumb_strings' ) ) {
	/**
	 * Localized breadcrumb labels for Rank Math.
	 *
	 * Rank Math builds the visible trail and the BreadcrumbList schema from the
	 * same crumb array, so translating these labels keeps both in sync.
	 *
	 * Only `breadcrumbs_home_label` is exposed in Rank Math → General Settings.
	 * As soon as an editor changes it away from the shipped default, that value
	 * wins and the theme stops overriding it. The 404 / search / archive
	 * strings have no Rank Math setting, so they always come from this table.
	 *
	 * @param array<string,string> $strings Breadcrumb labels.
	 * @return array<string,string>
	 */
	function jsxn_breadcrumb_strings( $strings ) {
		if ( ! is_array( $strings ) ) {
			$strings = array();
		}

		$labels = array(
			'fr' => array(
				'home'           => 'Accueil',
				'error404'       => '404 : page introuvable',
				'search_format'  => 'Résultats pour %s',
				'archive_format' => 'Archive pour %s',
			),
			'es' => array(
				'home'           => 'Inicio',
				'error404'       => '404: página no encontrada',
				'search_format'  => 'Resultados para %s',
				'archive_format' => 'Archivo de %s',
			),
			'ar' => array(
				'home'           => 'الرئيسية',
				'error404'       => '404: الصفحة غير موجودة',
				'search_format'  => 'نتائج البحث عن %s',
				'archive_format' => 'أرشيف %s',
			),
			'de' => array(
				'home'           => 'Startseite',
				'error404'       => '404: Seite nicht gefunden',
				'search_format'  => 'Ergebnisse für %s',
				'archive_format' => 'Archiv für %s',
			),
			'ru' => array(
				'home'           => 'Главная',
				'error404'       => '404: страница не найдена',
				'search_format'  => 'Результаты для %s',
				'archive_format' => 'Архив за %s',
			),
			'zh' => array(
				'home'           => '首页',
				'error404'       => '404：页面未找到',
				'search_format'  => '“%s”的搜索结果',
				'archive_format' => '%s 归档',
			),
		);

		$lang = jsxn_seo_current_language();

		if ( ! isset( $labels[ $lang ] ) ) {
			return $strings;
		}

		$localized = $labels[ $lang ];

		$home_setting = jsxn_rank_math_home_label_setting();

		$home_is_custom = '' !== $home_setting
			&& 'Home' !== $home_setting
			&& $home_setting !== $localized['home'];

		if ( $home_is_custom ) {
			// Use the stored value directly: Rank Math + Polylang would return
			// the untranslated original for this key, hiding the editor's text.
			$localized['home'] = $home_setting;
		}

		return array_merge( $strings, $localized );
	}
}
add_filter( 'rank_math/frontend/breadcrumb/strings', 'jsxn_breadcrumb_strings', 10, 1 );

if ( ! function_exists( 'jsxn_product_archive_seo_copy' ) ) {
	/**
	 * Localized product archive meta description.
	 *
	 * @return array<string,string>
	 */
	function jsxn_product_archive_seo_copy() {
		return array(
			'en' => 'Explore JSDC belt conveyors, stacker conveyors, ship loaders, industrial silos, idlers and pulleys for mining, ports, quarries and bulk material projects.',
			'de' => 'Entdecken Sie JSDC-Gurtförderer, Stapelförderer, Schiffsbelader, Schüttgutsilos, Rollen und Trommeln für Bergbau, Häfen, Steinbrüche und Schüttgutprojekte.',
			'ru' => 'Ознакомьтесь с ленточными и штабелирующими конвейерами, судопогрузчиками, промышленными силосами, роликами и барабанами JSDC для горнодобычи, портов, карьеров и проектов сыпучих материалов.',
			'zh' => '浏览 JSDC 带式输送机、堆垛输送机、装船机、工业筒仓、托辊与滚筒，适用于矿山、港口、采石场和散料处理项目。',
		);
	}
}

if ( ! function_exists( 'jsxn_product_archive_description' ) ) {
	/**
	 * Apply the localized description on the product archive.
	 *
	 * @param string $description Incoming description.
	 * @return string
	 */
	function jsxn_product_archive_description( $description ) {
		if ( ! is_post_type_archive( 'product' ) ) {
			return $description;
		}

		$copy = jsxn_product_archive_seo_copy();
		$lang = jsxn_seo_current_language();

		return isset( $copy[ $lang ] ) ? $copy[ $lang ] : $copy['en'];
	}
}
add_filter( 'rank_math/frontend/description', 'jsxn_product_archive_description', 20 );
