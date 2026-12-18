<?php
/**
 * Reusable template tags.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jsxn_arrow' ) ) {
	/**
	 * Return the "carry on" arrow glyph for the current text direction.
	 *
	 * Neutral glyphs are not mirrored by the browser, so right-to-left locales
	 * need the left arrow printed explicitly.
	 *
	 * @return string
	 */
	function jsxn_arrow() {
		return ( function_exists( 'is_rtl' ) && is_rtl() ) ? '←' : '→';
	}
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

if ( ! function_exists( 'jsxn_field_value_is_empty' ) ) {
	/**
	 * Check whether an ACF value should trigger an English image fallback.
	 *
	 * @param mixed $value Field value.
	 * @return bool
	 */
	function jsxn_field_value_is_empty( $value ) {
		if ( is_array( $value ) ) {
			foreach ( $value as $item ) {
				if ( is_array( $item ) ) {
					if ( ! empty( $item['ID'] ) || ! empty( $item['url'] ) || ! empty( $item['image'] ) ) {
						return false;
					}
					continue;
				}

				if ( is_numeric( $item ) && (int) $item > 0 ) {
					return false;
				}

				if ( is_string( $item ) && '' !== trim( $item ) ) {
					return false;
				}
			}

			return true;
		}

		return null === $value || false === $value || '' === trim( (string) $value );
	}
}

if ( ! function_exists( 'jsxn_is_image_field' ) ) {
	/**
	 * Whether a field stores images rather than localizable copy.
	 *
	 * @param string $name Field name.
	 * @return bool
	 */
	function jsxn_is_image_field( $name ) {
		$name = (string) $name;

		if ( in_array( $name, array( 'show_cover_image', 'image_alt', 'image_url' ), true ) ) {
			return false;
		}

		if ( in_array(
			$name,
			array(
				'gallery',
				'hero_image',
				'cover_image',
				'culture_image',
				'home_certificates',
				'certificates',
				'about_advantage_photos',
				'about_capabilities',
				'about_quality_photos',
				'about_certificates',
			),
			true
		) ) {
			return true;
		}

		return (bool) preg_match( '/(^|_)(image|images|photo|photos|gallery|thumb|thumbnail|picture)(_|$)/i', $name );
	}
}

if ( ! function_exists( 'jsxn_get_english_source_id' ) ) {
	/**
	 * Resolve the English source post for a Polylang translation.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function jsxn_get_english_source_id( $post_id ) {
		static $sources = array();

		$post_id = (int) $post_id;
		if ( ! $post_id || isset( $sources[ $post_id ] ) ) {
			return isset( $sources[ $post_id ] ) ? (int) $sources[ $post_id ] : 0;
		}

		$source = 0;

		if ( function_exists( 'pll_get_post_language' ) && function_exists( 'pll_get_post' ) ) {
			$language = (string) pll_get_post_language( $post_id, 'slug' );
			if ( '' !== $language && 'en' !== $language ) {
				$translated = pll_get_post( $post_id, 'en' );
				if ( $translated && (int) $translated !== $post_id ) {
					$source = (int) $translated;
				}
			}
		}

		$sources[ $post_id ] = $source;

		return $source;
	}
}

if ( ! function_exists( 'jsxn_get_raw_field_value' ) ) {
	/**
	 * Read an ACF field or legacy post meta without image fallback.
	 *
	 * @param string $name    Field name.
	 * @param int    $post_id Post ID.
	 * @return mixed
	 */
	function jsxn_get_raw_field_value( $name, $post_id ) {
		if ( function_exists( 'get_field' ) ) {
			$value = get_field( $name, $post_id );
			if ( null !== $value && false !== $value && '' !== $value ) {
				return $value;
			}
		}

		return get_post_meta( $post_id, $name, true );
	}
}

if ( ! function_exists( 'jsxn_get_field_with_image_fallback' ) ) {
	/**
	 * Read a field, inheriting empty image fields from the English source.
	 *
	 * @param string   $name    Field name.
	 * @param int|null $post_id Post ID.
	 * @return mixed
	 */
	function jsxn_get_field_with_image_fallback( $name, $post_id = null ) {
		$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
		$value   = $post_id ? jsxn_get_raw_field_value( $name, $post_id ) : '';

		if ( jsxn_field_value_is_empty( $value ) && jsxn_is_image_field( $name ) && $post_id ) {
			$source_id = jsxn_get_english_source_id( $post_id );
			if ( $source_id ) {
				$source_value = jsxn_get_raw_field_value( $name, $source_id );
				if ( ! jsxn_field_value_is_empty( $source_value ) ) {
					$value = $source_value;
				}
			}
		}

		return $value;
	}
}

if ( ! function_exists( 'jsxn_normalize_product_field' ) ) {
	/**
	 * Treat legacy English defaults as empty so translated fallbacks run.
	 *
	 * @param string $name  Field name.
	 * @param mixed  $value Field value.
	 * @return mixed
	 */
	function jsxn_normalize_product_field( $name, $value ) {
		if ( ! is_string( $value ) ) {
			return $value;
		}

		$legacy = array(
			'buying_info_title' => 'Buying information',
		);

		if ( isset( $legacy[ $name ] ) && trim( $value ) === $legacy[ $name ] ) {
			return '';
		}

		return $value;
	}
}

if ( ! function_exists( 'jsxn_trade_terms_with_exw' ) ) {
	/**
	 * Upgrade saved legacy trade-term strings to include EXW.
	 *
	 * @param mixed $value Trade terms value.
	 * @return mixed
	 */
	function jsxn_trade_terms_with_exw( $value ) {
		if ( ! is_string( $value ) || '' === trim( $value ) || false !== stripos( $value, 'EXW' ) ) {
			return $value;
		}

		$replacements = array(
			'FOB / CIF / CFR'     => 'FOB / CIF / CFR / EXW',
			'FOB, CIF and CFR'    => 'FOB, CIF, CFR and EXW',
			'FOB、CIF 和 CFR'      => 'FOB、CIF、CFR 和 EXW',
			'FOB, CIF und CFR'    => 'FOB, CIF, CFR und EXW',
			'FOB, CIF и CFR'      => 'FOB, CIF, CFR и EXW',
			'FOB, CIF et CFR'     => 'FOB, CIF, CFR et EXW',
			'FOB, CIF y CFR'      => 'FOB, CIF, CFR y EXW',
			'FOB وCIF وCFR'       => 'FOB وCIF وCFR وEXW',
		);

		return str_ireplace( array_keys( $replacements ), array_values( $replacements ), $value );
	}
}

if ( ! function_exists( 'jsxn_get_product_field' ) ) {
	/**
	 * Read an ACF field with a post meta fallback.
	 *
	 * @param string   $name    Field name.
	 * @param int|null $post_id Post ID.
	 * @return mixed
	 */
	function jsxn_get_product_field( $name, $post_id = null ) {
		$post_id = $post_id ? $post_id : get_the_ID();
		$value   = jsxn_get_field_with_image_fallback( $name, $post_id );

		return jsxn_normalize_product_field( $name, $value );
	}
}

if ( ! function_exists( 'jsxn_home_url' ) ) {
	/**
	 * Return the language-aware home URL.
	 *
	 * @return string
	 */
	function jsxn_home_url() {
		return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	}
}

if ( ! function_exists( 'jsxn_get_contact_url' ) ) {
	/**
	 * Return the contact page URL with a safe fallback.
	 *
	 * @return string
	 */
	function jsxn_get_contact_url() {
		static $url = null;

		if ( null !== $url ) {
			return $url;
		}

		$page_id = 0;
		$query   = new WP_Query(
			array(
				'post_type'           => 'page',
				'pagename'            => 'contact',
				'posts_per_page'      => 1,
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
				'lang'                => 'en',
			)
		);

		if ( $query->have_posts() ) {
			$page_id = (int) $query->posts[0]->ID;
		}
		wp_reset_postdata();

		if ( ! $page_id ) {
			$page    = get_page_by_path( 'contact' );
			$page_id = $page ? (int) $page->ID : 0;
		}

		if ( $page_id && function_exists( 'pll_get_post' ) ) {
			$translated_id = pll_get_post( $page_id );
			if ( $translated_id ) {
				$page_id = (int) $translated_id;
			}
		}

		$url = $page_id ? get_permalink( $page_id ) : home_url( '/contact/' );

		return $url;
	}
}

if ( ! function_exists( 'jsxn_get_inquiry_url' ) ) {
	/**
	 * Return the contact page URL, optionally carrying a product line and
	 * pointing at the inquiry form block.
	 *
	 * @param string $product Product line label pre-selected on the form.
	 * @return string
	 */
	function jsxn_get_inquiry_url( $product = '' ) {
		$url     = jsxn_get_contact_url();
		$product = is_string( $product ) ? trim( wp_strip_all_tags( $product ) ) : '';

		if ( '' !== $product ) {
			$url = add_query_arg( 'jsxn_product', $product, $url );
		}

		return $url . '#inquiry-form';
	}
}

if ( ! function_exists( 'jsxn_product_inquiry_line' ) ) {
	/**
	 * Map a product to the inquiry form's product line option.
	 *
	 * Values must match the "Product of Interest" option values in the
	 * Fluent Forms inquiry form and its translations.
	 *
	 * @param int $post_id Product ID. Defaults to the current post.
	 * @return string Product line label, or an empty string.
	 */
	function jsxn_product_inquiry_line( $post_id = 0 ) {
		$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

		if ( ! $post_id ) {
			return '';
		}

		$lines = array(
			'belt-conveyor'           => 'Belt Conveyor',
			'incline-belt-conveyor'   => 'Belt Conveyor',
			'overland-belt-conveyor'  => 'Belt Conveyor',
			'sidewall-belt-conveyor'  => 'Belt Conveyor',
			'screw-conveyor'          => 'Screw Conveyor',
			'bucket-elevator'         => 'Bucket Elevator',
			'stacker-conveyor'        => 'Stacker Conveyor',
			'ship-loader'             => 'Ship Loader',
			'mining-terminal-silo'    => 'Mining/Terminal Silo',
			'conveyor-components'     => 'Conveyor Components',
			'belt-cleaners'           => 'Conveyor Components',
			'idlers'                  => 'Conveyor Components',
			'pulleys'                 => 'Conveyor Components',
		);

		$terms = get_the_terms( $post_id, 'product_cat' );

		if ( ! $terms || is_wp_error( $terms ) ) {
			return '';
		}

		foreach ( $terms as $term ) {
			if ( isset( $lines[ $term->slug ] ) ) {
				return $lines[ $term->slug ];
			}
		}

		return '';
	}
}

if ( ! function_exists( 'jsxn_about_certificates' ) ) {
	/**
	 * Collect certificate and patent images from the About page.
	 *
	 * Used by the About page slider and the homepage trust strip so both
	 * read the same source.
	 *
	 * @return array<int, array{id:int,url:string,alt:string}>
	 */
	function jsxn_about_certificates() {
		$source = array();

		if ( is_front_page() && function_exists( 'jsxn_get_home_field' ) ) {
			$home_rows = jsxn_get_home_field( 'home_certificates' );
			if ( is_array( $home_rows ) ) {
				$source = $home_rows;
			}
		}

		if ( empty( $source ) && function_exists( 'jsxn_page_repeater' ) ) {
			$source = jsxn_page_repeater( 'certificates', array() );
		}

		if ( empty( $source ) ) {
			$source = (array) get_option( 'jsxn_about_certificates', array() );
		}

		$certificates = array();

		foreach ( $source as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$image_id = 0;

			if ( ! empty( $row['image'] ) ) {
				if ( is_array( $row['image'] ) ) {
					$image_id = isset( $row['image']['ID'] ) ? (int) $row['image']['ID'] : 0;
				} else {
					$image_id = (int) $row['image'];
				}
			} elseif ( ! empty( $row['id'] ) ) {
				$image_id = (int) $row['id'];
			}

			$url = $image_id ? (string) wp_get_attachment_url( $image_id ) : '';

			if ( ! $url && ! empty( $row['url'] ) ) {
				$url = (string) $row['url'];
			}

			if ( ! $url ) {
				continue;
			}

			$certificates[] = array(
				'id'  => $image_id,
				'url' => $url,
				'alt' => isset( $row['alt'] ) ? (string) $row['alt'] : '',
			);
		}

		return $certificates;
	}
}

if ( ! function_exists( 'jsxn_get_about_url' ) ) {
	/**
	 * Return the about page URL with a safe fallback.
	 *
	 * @return string
	 */
	function jsxn_get_about_url() {
		static $url = null;

		if ( null !== $url ) {
			return $url;
		}

		$page_id = (int) get_option( 'jsxn_about_page_id', 0 );

		if ( $page_id && function_exists( 'pll_get_post' ) ) {
			$translated_id = pll_get_post( $page_id );
			if ( $translated_id ) {
				$page_id = (int) $translated_id;
			}
		}

		$url = $page_id ? get_permalink( $page_id ) : jsxn_home_url() . 'about/';

		return $url;
	}
}

if ( ! function_exists( 'jsxn_get_insights_url' ) ) {
	/**
	 * Return the insights page URL with a safe fallback.
	 *
	 * @return string
	 */
	function jsxn_get_insights_url() {
		static $url = null;

		if ( null !== $url ) {
			return $url;
		}

		$page_id = (int) get_option( 'jsxn_insights_page_id', 0 );

		if ( $page_id && function_exists( 'pll_get_post' ) ) {
			$translated_id = pll_get_post( $page_id );
			if ( $translated_id ) {
				$page_id = (int) $translated_id;
			}
		}

		$url = $page_id ? get_permalink( $page_id ) : jsxn_home_url() . 'insights/';

		return $url;
	}
}

if ( ! function_exists( 'jsxn_legal_page_url' ) ) {
	/**
	 * Return a legal page URL in the current language.
	 *
	 * @param string $slug English source page slug.
	 * @return string
	 */
	function jsxn_legal_page_url( $slug ) {
		static $urls = array();

		$language = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';
		$cache_key = ( $language ? $language : 'default' ) . ':' . $slug;

		if ( isset( $urls[ $cache_key ] ) ) {
			return $urls[ $cache_key ];
		}

		$page = get_page_by_path( $slug, OBJECT, 'page' );
		$page_id = $page ? (int) $page->ID : 0;

		if ( $page_id && function_exists( 'pll_get_post' ) ) {
			$translated_id = pll_get_post( $page_id );
			if ( $translated_id ) {
				$page_id = (int) $translated_id;
			}
		}

		$urls[ $cache_key ] = $page_id ? get_permalink( $page_id ) : home_url( '/' . $slug . '/' );

		return $urls[ $cache_key ];
	}
}

if ( ! function_exists( 'jsxn_get_support_url' ) ) {
	/**
	 * Return the technical support page URL with a safe fallback.
	 *
	 * @return string
	 */
	function jsxn_get_support_url() {
		static $url = null;

		if ( null !== $url ) {
			return $url;
		}

		$page_id = (int) get_option( 'jsxn_support_page_id', 0 );

		if ( $page_id && function_exists( 'pll_get_post' ) ) {
			$translated_id = pll_get_post( $page_id );
			if ( $translated_id ) {
				$page_id = (int) $translated_id;
			}
		}

		$url = $page_id ? get_permalink( $page_id ) : jsxn_home_url() . 'support/';

		return $url;
	}
}

if ( ! function_exists( 'jsxn_get_post_cover_id' ) ) {
	/**
	 * Resolve the article cover image ID.
	 *
	 * @param int|null $post_id Post ID.
	 * @return int
	 */
	function jsxn_get_post_cover_id( $post_id = null ) {
		$post_id = $post_id ? $post_id : get_the_ID();
		$cover   = jsxn_get_field_with_image_fallback( 'cover_image', $post_id );

		if ( is_array( $cover ) && ! empty( $cover['ID'] ) ) {
			return (int) $cover['ID'];
		}

		if ( is_numeric( $cover ) ) {
			return (int) $cover;
		}

		return (int) get_post_thumbnail_id( $post_id );
	}
}

if ( ! function_exists( 'jsxn_show_post_cover' ) ) {
	/**
	 * Whether the article detail page should display its cover image.
	 *
	 * @param int|null $post_id Post ID.
	 * @return bool
	 */
	function jsxn_show_post_cover( $post_id = null ) {
		$post_id = $post_id ? $post_id : get_the_ID();
		$value   = get_post_meta( $post_id, 'show_cover_image', true );

		if ( '' === $value ) {
			return true;
		}

		return '1' === (string) $value;
	}
}

if ( ! function_exists( 'jsxn_get_product_hero_id' ) ) {
	/**
	 * Resolve the product hero image ID.
	 *
	 * @param int|null $post_id Post ID.
	 * @return int
	 */
	function jsxn_get_product_hero_id( $post_id = null ) {
		$post_id = $post_id ? $post_id : get_the_ID();
		$hero    = jsxn_get_product_field( 'hero_image', $post_id );

		if ( is_array( $hero ) && ! empty( $hero['ID'] ) ) {
			return (int) $hero['ID'];
		}

		if ( is_numeric( $hero ) ) {
			return (int) $hero;
		}

		return (int) get_post_thumbnail_id( $post_id );
	}
}

if ( ! function_exists( 'jsxn_get_localized_term_id' ) ) {
	/**
	 * Resolve the current-language term for a fixed English term ID.
	 *
	 * @param int $english_term_id English taxonomy term ID.
	 * @return int
	 */
	function jsxn_get_localized_term_id( $english_term_id ) {
		$term_id = (int) $english_term_id;

		if ( $term_id && function_exists( 'pll_get_term' ) ) {
			$translated = pll_get_term( $term_id );
			if ( $translated ) {
				return (int) $translated;
			}
		}

		return $term_id;
	}
}

if ( ! function_exists( 'jsxn_get_project_cases_term_id' ) ) {
	/**
	 * Return the English Project Cases term ID from theme options.
	 *
	 * @return int
	 */
	function jsxn_get_project_cases_term_id() {
		$term_ids = (array) get_option( 'jsxn_category_term_ids', array() );
		$term_id  = isset( $term_ids['project-cases'] ) ? (int) $term_ids['project-cases'] : 0;

		return $term_id ? $term_id : 148;
	}
}

if ( ! function_exists( 'jsxn_is_project_case' ) ) {
	/**
	 * Whether the current post belongs to the localized Project Cases category.
	 *
	 * @return bool
	 */
	function jsxn_is_project_case() {
		$term_id = jsxn_get_localized_term_id( jsxn_get_project_cases_term_id() );

		return $term_id && has_term( array( $term_id ), 'category' );
	}
}

if ( ! function_exists( 'jsxn_get_related_case_posts' ) ) {
	/**
	 * Get project case articles for the current language.
	 *
	 * @param int $limit Maximum number of cases.
	 * @return array
	 */
	function jsxn_get_related_case_posts( $limit = 3 ) {
		$term_id = jsxn_get_localized_term_id( jsxn_get_project_cases_term_id() );

		if ( ! $term_id ) {
			return array();
		}

		$args = array(
			'post_type'           => 'post',
			'cat'                 => $term_id,
			'posts_per_page'      => absint( $limit ),
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		);

		if ( function_exists( 'pll_current_language' ) ) {
			$args['lang'] = pll_current_language();
		}

		$query = new WP_Query( $args );
		$posts = $query->posts;
		wp_reset_postdata();

		return $posts;
	}
}

if ( ! function_exists( 'jsxn_get_related_component_products' ) ) {
	/**
	 * Get conveyor component products for the current language.
	 *
	 * @param int $limit Maximum number of products.
	 * @return array
	 */
	function jsxn_get_related_component_products( $limit = 3 ) {
		$source = function_exists( 'jsxn_product_source_term' ) ? jsxn_product_source_term( 'conveyor-components' ) : null;

		if ( ! $source ) {
			return array();
		}

		$term_id = jsxn_get_localized_term_id( (int) $source->term_id );

		if ( ! $term_id ) {
			return array();
		}

		$args = array(
			'post_type'           => 'product',
			'posts_per_page'      => absint( $limit ),
			'post__not_in'        => array( get_the_ID() ),
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'tax_query'           => array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => array( $term_id ),
				),
			),
		);

		if ( function_exists( 'pll_current_language' ) ) {
			$args['lang'] = pll_current_language();
		}

		$query = new WP_Query( $args );
		$posts = $query->posts;
		wp_reset_postdata();

		return $posts;
	}
}

if ( ! function_exists( 'jsxn_image_alt' ) ) {
	/**
	 * Resolve a descriptive alt text for an attachment.
	 *
	 * The curated media-library alt always wins. When it is empty, fall back to
	 * the title of the content the image illustrates so no meaningful image is
	 * rendered with alt="".
	 *
	 * @param int    $image_id Attachment ID.
	 * @param string $fallback Descriptive fallback (usually the content title).
	 * @return string
	 */
	function jsxn_image_alt( $image_id, $fallback = '' ) {
		$alt = $image_id ? trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) : '';

		if ( '' !== $alt ) {
			return $alt;
		}

		$fallback = trim( (string) $fallback );

		if ( '' !== $fallback ) {
			return $fallback;
		}

		return $image_id ? (string) get_the_title( $image_id ) : '';
	}
}

if ( ! function_exists( 'jsxn_image_url_attributes' ) ) {
	/**
	 * Build dimensions, srcset and sizes for a manually printed image URL.
	 *
	 * @param string $url Image URL, optionally a theme-generated WebP URL.
	 * @return string Escaped attribute string.
	 */
	function jsxn_image_url_attributes( $url ) {
		$url = trim( (string) $url );

		if ( '' === $url ) {
			return '';
		}

		$attachment_id = 0;
		$candidates    = array( $url );

		if ( preg_match( '/\.webp(?=[?#]|$)/i', $url ) ) {
			foreach ( array( '.jpg', '.jpeg', '.png' ) as $extension ) {
				$candidates[] = preg_replace( '/\.webp(?=[?#]|$)/i', $extension, $url );
			}
		}

		foreach ( $candidates as $candidate ) {
			$attachment_id = attachment_url_to_postid( $candidate );
			if ( $attachment_id ) {
				break;
			}
		}

		if ( ! $attachment_id ) {
			return '';
		}

		$attributes = array();

		$full = wp_get_attachment_image_src( $attachment_id, 'full' );
		if ( $full && ! empty( $full[1] ) && ! empty( $full[2] ) ) {
			$attributes['width']  = (int) $full[1];
			$attributes['height'] = (int) $full[2];
		}

		$srcset = wp_get_attachment_image_srcset( $attachment_id, 'full' );
		if ( $srcset ) {
			$attributes['srcset'] = $srcset;
		}

		$sizes = wp_get_attachment_image_sizes( $attachment_id, 'full' );
		if ( $sizes ) {
			$attributes['sizes'] = $sizes;
		}

		$html = '';
		foreach ( $attributes as $name => $value ) {
			$html .= ' ' . $name . '="' . esc_attr( (string) $value ) . '"';
		}

		return $html;
	}
}

if ( ! function_exists( 'jsxn_lightbox_image' ) ) {
	/**
	 * Print an image with a CSS-only zoom overlay.
	 *
	 * No JavaScript is required: a visually hidden checkbox drives the overlay,
	 * and clicking the backdrop or close control unchecks it.
	 *
	 * @param int                  $image_id   Attachment ID.
	 * @param string               $size       Thumbnail size for the visible image.
	 * @param array<string,string> $image_args Attributes for the visible image. May include `image_html`.
	 */
	function jsxn_lightbox_image( $image_id, $size, $image_args = array() ) {
		static $instance = 0;

		$image_id = (int) $image_id;

		if ( ! $image_id ) {
			return;
		}

		if ( empty( $image_args['alt'] ) ) {
			$image_args['alt'] = jsxn_image_alt( $image_id, get_the_title() );
		}

		$image_html = '';
		if ( ! empty( $image_args['image_html'] ) ) {
			$image_html = (string) $image_args['image_html'];
			unset( $image_args['image_html'] );
		}

		$zoom_tip = '';
		if ( ! empty( $image_args['zoom_tip'] ) ) {
			$zoom_tip = (string) $image_args['zoom_tip'];
			unset( $image_args['zoom_tip'] );
		}

		if ( '' === $image_html ) {
			$image_html = wp_get_attachment_image( $image_id, $size, false, $image_args );
		}

		if ( ! $image_html ) {
			return;
		}

		$large_url = wp_get_attachment_image_url( $image_id, 'large' );

		if ( ! $large_url ) {
			echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}

		$instance++;
		$toggle_id  = 'product-lightbox-' . $instance;
		$close_text = __( 'Close image', 'jiangsu-xuanneng' );

		echo '<div class="product-lightbox">';
		echo '<input class="product-lightbox__toggle" type="checkbox" id="' . esc_attr( $toggle_id ) . '">';
		echo '<label class="product-lightbox__trigger" for="' . esc_attr( $toggle_id ) . '" aria-label="' . esc_attr( $image_args['alt'] ) . '">' . $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $zoom_tip ) {
			echo '<span class="product-lightbox__tip" aria-hidden="true">' . esc_html( $zoom_tip ) . '</span>';
		}
		echo '</label>';
		echo '<div class="product-lightbox__overlay">';
		echo '<label class="product-lightbox__backdrop" for="' . esc_attr( $toggle_id ) . '" aria-label="' . esc_attr( $close_text ) . '"></label>';
		echo '<div class="product-lightbox__dialog">';
		echo '<img src="' . esc_url( $large_url ) . '" alt="' . esc_attr( $image_args['alt'] ) . '"' . jsxn_image_url_attributes( $large_url ) . ' loading="lazy" decoding="async">';
		echo '<label class="product-lightbox__close" for="' . esc_attr( $toggle_id ) . '" role="button" aria-label="' . esc_attr( $close_text ) . '"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M5 5 19 19M19 5 5 19"/></svg></label>';
		echo '<div class="product-lightbox__nav">';
		echo '<button class="product-lightbox__nav-btn product-lightbox__nav-btn--prev" type="button" aria-label="' . esc_attr__( 'Previous image', 'jiangsu-xuanneng' ) . '"></button>';
		echo '<button class="product-lightbox__nav-btn product-lightbox__nav-btn--next" type="button" aria-label="' . esc_attr__( 'Next image', 'jiangsu-xuanneng' ) . '"></button>';
		echo '</div>';
		echo '</div>';
		echo '</div>';
		echo '</div>';
	}
}

if ( ! function_exists( 'jsxn_product_lightbox_image' ) ) {
	/**
	 * Backward-compatible alias for product templates.
	 *
	 * @param int                  $image_id   Attachment ID.
	 * @param string               $size       Thumbnail size.
	 * @param array<string,string> $image_args Image attributes.
	 */
	function jsxn_product_lightbox_image( $image_id, $size, $image_args = array() ) {
		jsxn_lightbox_image( $image_id, $size, $image_args );
	}
}

if ( ! function_exists( 'jsxn_content_images_lightbox' ) ) {
	/**
	 * Reuse the existing CSS-only lightbox for article content images.
	 *
	 * Content may use either Gutenberg figure markup or a bare <img> tag. Both
	 * are supported when the image can be resolved to a media-library item via
	 * its `wp-image-{id}` class or its source URL.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	function jsxn_content_images_lightbox( $content ) {
		if ( ! is_singular( 'post' ) || ! function_exists( 'jsxn_lightbox_image' ) || '' === trim( (string) $content ) ) {
			return $content;
		}

		return preg_replace_callback(
			'/<img\b([^>]*)>/i',
			function ( $matches ) {
				$image_attrs = $matches[1];
				$image_id    = 0;

				if ( preg_match( '/wp-image-(\d+)/i', $image_attrs, $id_match ) ) {
					$image_id = (int) $id_match[1];
				}

				if ( ! $image_id && preg_match( '/\bsrc=["\']([^"\']+)["\']/i', $image_attrs, $src_match ) ) {
					$src      = html_entity_decode( $src_match[1], ENT_QUOTES, 'UTF-8' );
					$image_id = function_exists( 'attachment_url_to_postid' ) ? (int) attachment_url_to_postid( $src ) : 0;
				}

				if ( ! $image_id || ! wp_attachment_is_image( $image_id ) ) {
					return $matches[0];
				}

				$alt = '';
				if ( preg_match( '/\balt=["\']([^"\']*)["\']/i', $image_attrs, $alt_match ) ) {
					$alt = html_entity_decode( $alt_match[1], ENT_QUOTES, 'UTF-8' );
				}

				ob_start();
				jsxn_lightbox_image(
					$image_id,
					'large',
					array(
						'image_html' => $matches[0],
						'alt'        => $alt,
						'zoom_tip'   => __( 'Click to enlarge', 'jiangsu-xuanneng' ),
					)
				);

				return (string) ob_get_clean();
			},
			$content
		);
	}
	add_filter( 'the_content', 'jsxn_content_images_lightbox', 9 );
}

if ( ! function_exists( 'jsxn_product_hero_image' ) ) {
	/**
	 * Print the product hero image with LCP-friendly attributes.
	 */
	function jsxn_product_hero_image() {
		$image_id = jsxn_get_product_hero_id();

		if ( ! $image_id ) {
			return;
		}

		jsxn_product_lightbox_image(
			$image_id,
			'large',
			array(
				'class'         => 'product-hero__image',
				'alt'           => jsxn_image_alt( $image_id, get_the_title() ),
				'fetchpriority' => 'high',
				'decoding'      => 'async',
			)
		);
	}
}

if ( ! function_exists( 'jsxn_product_gallery_ids' ) ) {
	/**
	 * Collect product gallery attachment IDs.
	 *
	 * @param int|null $post_id Post ID.
	 * @return array<int,int>
	 */
	function jsxn_product_gallery_ids( $post_id = null ) {
		$gallery   = jsxn_get_product_field( 'gallery', $post_id );
		$image_ids = array();

		if ( is_array( $gallery ) ) {
			foreach ( $gallery as $image ) {
				if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
					$image_ids[] = (int) $image['ID'];
				} elseif ( is_numeric( $image ) ) {
					$image_ids[] = (int) $image;
				}
			}
		}

		return array_values( array_unique( array_filter( $image_ids ) ) );
	}
}

if ( ! function_exists( 'jsxn_product_gallery' ) ) {
	/**
	 * Print the product gallery as a stage with clickable thumbnails.
	 *
	 * @param array<int,int>|null $image_ids Optional attachment IDs.
	 */
	function jsxn_product_gallery( $image_ids = null ) {
		if ( ! is_array( $image_ids ) || empty( $image_ids ) ) {
			$image_ids = jsxn_product_gallery_ids();
		}

		$image_ids = array_values( array_unique( array_filter( array_map( 'intval', (array) $image_ids ) ) ) );

		if ( empty( $image_ids ) ) {
			return;
		}

		$classes = count( $image_ids ) > 1 ? 'product-gallery' : 'product-gallery product-gallery--single';

		echo '<div class="' . esc_attr( $classes ) . '" data-product-gallery>';

		echo '<div class="product-gallery__stage">';
		foreach ( $image_ids as $index => $image_id ) {
			$image_args = array(
				'class'    => 'product-gallery__image',
				'alt'      => jsxn_image_alt( $image_id, get_the_title() ),
				'decoding' => 'async',
			);

			if ( 0 === $index ) {
				$image_args['loading']      = 'eager';
				$image_args['fetchpriority'] = 'high';
			} else {
				$image_args['loading'] = 'lazy';
			}

			echo '<div class="product-gallery__slide' . ( 0 === $index ? ' is-active' : '' ) . '" data-index="' . (int) $index . '">';
			jsxn_product_lightbox_image( $image_id, 'large', $image_args );
			echo '</div>';
		}
		echo '</div>';

		if ( count( $image_ids ) > 1 ) {
			echo '<div class="product-gallery__thumbs">';
			foreach ( $image_ids as $index => $image_id ) {
				$alt = jsxn_image_alt( $image_id, get_the_title() );
				echo '<button class="product-gallery__thumb' . ( 0 === $index ? ' is-active' : '' ) . '" type="button" data-index="' . (int) $index . '" aria-label="' . esc_attr( $alt ) . '" aria-pressed="' . ( 0 === $index ? 'true' : 'false' ) . '">';
				echo wp_get_attachment_image(
					$image_id,
					'thumbnail',
					false,
					array(
						'class'    => 'product-gallery__thumb-image',
						'alt'      => $alt,
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</button>';
			}
			echo '</div>';
		}
		echo '</div>';
	}
}

if ( ! function_exists( 'jsxn_product_key_features' ) ) {
	/**
	 * Print key features as a list.
	 */
	function jsxn_product_key_features() {
		$features = jsxn_get_product_field( 'key_features' );

		if ( is_array( $features ) ) {
			$features = implode( "\n", $features );
		}

		$lines = preg_split( '/\r\n|\r|\n/', (string) $features );
		$lines = array_filter( array_map( 'trim', (array) $lines ) );

		if ( empty( $lines ) ) {
			return;
		}

		echo '<ul class="product-features">';
		foreach ( $lines as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
	}
}

if ( ! function_exists( 'jsxn_product_spec_rows' ) ) {
	/**
	 * Build a list of non-empty product specification rows.
	 *
	 * @param int|null $post_id Post ID.
	 * @return array<string, string>
	 */
	function jsxn_product_spec_rows( $post_id = null ) {
		$field_map = array(
			__( 'Capacity', 'jiangsu-xuanneng' )       => 'capacity',
			__( 'Belt Width', 'jiangsu-xuanneng' )      => 'belt_width',
			__( 'Belt Speed', 'jiangsu-xuanneng' )      => 'belt_speed',
			__( 'Conveying Length', 'jiangsu-xuanneng' ) => 'conveying_length',
			__( 'Inclination', 'jiangsu-xuanneng' )     => 'inclination',
			__( 'Material Handled', 'jiangsu-xuanneng' ) => 'material_type',
			__( 'Application', 'jiangsu-xuanneng' )     => 'application',
			__( 'Lead Time', 'jiangsu-xuanneng' )       => 'lead_time',
			__( 'Packaging', 'jiangsu-xuanneng' )       => 'packaging',
			__( 'Certifications', 'jiangsu-xuanneng' )  => 'certifications',
		);

		$rows = array();

		foreach ( $field_map as $label => $field_name ) {
			$value = jsxn_get_product_field( $field_name, $post_id );

			if ( is_array( $value ) ) {
				$value = implode( ', ', array_filter( array_map( 'strval', $value ) ) );
			}

			$value = trim( (string) $value );
			if ( '' !== $value ) {
				$rows[ $label ] = $value;
			}
		}

		return $rows;
	}
}

if ( ! function_exists( 'jsxn_product_specs_table' ) ) {
	/**
	 * Print the product specification table.
	 */
	function jsxn_product_specs_table() {
		$rows = jsxn_product_spec_rows();

		if ( empty( $rows ) ) {
			return;
		}

		echo '<table class="product-specs"><tbody>';
		foreach ( $rows as $label => $value ) {
			echo '<tr>';
			echo '<th scope="row">' . esc_html( $label ) . '</th>';
			echo '<td>' . esc_html( $value ) . '</td>';
			echo '</tr>';
		}
		echo '</tbody></table>';
	}
}

if ( ! function_exists( 'jsxn_breadcrumb' ) ) {
	/**
	 * Print a breadcrumb that mirrors Rank Math's BreadcrumbList Schema.
	 *
	 * Rank Math builds both the HTML trail and the JSON-LD from the same crumbs,
	 * so the visible trail and the structured data can never drift apart.
	 */
	function jsxn_breadcrumb() {
		if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
			rank_math_the_breadcrumbs();
			return;
		}

		echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'jiangsu-xuanneng' ) . '">';
		echo '<a href="' . esc_url( jsxn_home_url() ) . '">' . esc_html__( 'Home', 'jiangsu-xuanneng' ) . '</a>';
		echo '<span aria-hidden="true">/</span>';

		if ( is_singular( 'product' ) ) {
			$archive_url = get_post_type_archive_link( 'product' );
			if ( $archive_url ) {
				echo '<a href="' . esc_url( $archive_url ) . '">' . esc_html__( 'Products', 'jiangsu-xuanneng' ) . '</a>';
				echo '<span aria-hidden="true">/</span>';
			}

			$terms = get_the_terms( get_the_ID(), 'product_cat' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$term = reset( $terms );
				echo '<a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
				echo '<span aria-hidden="true">/</span>';
			}
		}

		$current = is_singular() ? get_the_title() : get_the_archive_title();
		echo '<span aria-current="page">' . esc_html( $current ) . '</span>';
		echo '</nav>';
	}
}

if ( ! function_exists( 'jsxn_product_breadcrumb' ) ) {
	/**
	 * Backward-compatible alias for product templates.
	 */
	function jsxn_product_breadcrumb() {
		jsxn_breadcrumb();
	}
}

if ( ! function_exists( 'jsxn_get_home_page_id' ) ) {
	/**
	 * Resolve the static home page ID.
	 *
	 * @return int
	 */
	function jsxn_get_home_page_id() {
		static $ids = array();

		$language = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';
		$cache_key = $language ? $language : 'default';

		if ( isset( $ids[ $cache_key ] ) ) {
			return $ids[ $cache_key ];
		}

		$page_id = (int) get_option( 'page_on_front' );

		if ( $page_id && function_exists( 'pll_get_post' ) ) {
			$translated_id = pll_get_post( $page_id );
			if ( $translated_id ) {
				$page_id = (int) $translated_id;
			}
		}

		if ( ! $page_id ) {
			$page = get_page_by_path( 'home' );
			$page_id = $page ? (int) $page->ID : 0;

			if ( $page_id && function_exists( 'pll_get_post' ) ) {
				$translated_id = pll_get_post( $page_id );
				if ( $translated_id ) {
					$page_id = (int) $translated_id;
				}
			}
		}

		$ids[ $cache_key ] = $page_id;

		return $page_id;
	}
}

if ( ! function_exists( 'jsxn_home_legacy_defaults' ) ) {
	/**
	 * Legacy English ACF defaults for home page text fields.
	 *
	 * These strings used to be registered as ACF default_value, which made
	 * empty fields render in English instead of triggering __() fallbacks.
	 * Keep this map so already-saved defaults are treated as empty too.
	 *
	 * @return array<string, string>
	 */
	function jsxn_home_legacy_defaults() {
		static $defaults = null;

		if ( null !== $defaults ) {
			return $defaults;
		}

		$defaults = array(
			'hero_title'               => 'Belt Conveyor Systems for Mining, Ports and Bulk Materials',
			'hero_subtitle'            => 'JSDC designs, manufactures and delivers complete belt conveying systems for continuous bulk material handling.',
			'hero_description'         => 'From heavy-duty and overland conveyors to troughed, sidewall and incline systems, we engineer reliable conveying solutions around your material, capacity and site conditions.',
			'hero_primary_label'       => 'View Products',
			'hero_secondary_label'     => 'Get a Quote',
			'lines_title'              => 'Product Categories',
			'lines_description'        => 'Conveying systems, bulk handling equipment and components for mining, ports and industry.',
			'why_title'                => 'Built for Continuous Bulk Handling',
			'industries_title'         => 'Built for the materials you actually move.',
			'industries_description'   => 'Cement, aggregate, coal, fertilizer and asphalt each behave differently in a conveyor. We size the belt, drive and discharge around the material, not the catalogue.',
			'company_title'            => 'Trusted manufacturer behind every conveyor.',
			'company_description'      => 'Founded in 2015 in Wuxi, JSDC combines in-house engineering, standard production and complete testing. 26+ patents and awards support every custom conveying project.',
			'company_link_label'       => 'Learn about JSDC',
			'projects_title'           => 'Projects delivered worldwide',
			'trust_title'              => 'Qualified for demanding projects',
			'export_countries'         => '200+ customers served',
			'projects_description'     => 'Representative applications across mining, ports and bulk material handling. Project details are confirmed during engineering.',
			'process_title'            => 'From your material to a running conveyor.',
			'process_description'      => 'One accountable team from first calculation to commissioning and spare parts.',
			'insights_title'           => 'Ideas, cases and engineering notes.',
			'cta_title'                => 'Need a Belt Conveyor for Your Project?',
			'cta_label'                => 'Request a Quote',
		);

		foreach ( range( 1, 3 ) as $i ) {
			$defaults[ 'project_' . $i . '_title' ] = 'Bulk handling conveyor project';
		}

		$processes = array(
			array( 'Consultation', 'Share material, capacity, distance and site layout.' ),
			array( 'Engineering', 'We size the belt, drive, supports and discharge points.' ),
			array( 'Manufacturing', 'Fabrication and quality checks in our Wuxi workshop.' ),
			array( 'Installation & service', 'Delivery, commissioning and spare parts support.' ),
		);

		foreach ( $processes as $i => $process ) {
			$step = $i + 1;
			$defaults[ 'process_' . $step . '_title' ] = $process[0];
			$defaults[ 'process_' . $step . '_text' ]  = $process[1];
		}

		return $defaults;
	}
}

if ( ! function_exists( 'jsxn_normalize_home_field' ) ) {
	/**
	 * Treat saved legacy English defaults as empty so translated fallbacks run.
	 *
	 * @param string $name  Field name.
	 * @param mixed  $value Field value.
	 * @return mixed
	 */
	function jsxn_normalize_home_field( $name, $value ) {
		if ( ! is_string( $value ) ) {
			return $value;
		}

		$defaults = jsxn_home_legacy_defaults();

		if ( isset( $defaults[ $name ] ) && trim( $value ) === trim( $defaults[ $name ] ) ) {
			return '';
		}

		return $value;
	}
}

if ( ! function_exists( 'jsxn_get_home_field' ) ) {
	/**
	 * Read a home page field.
	 *
	 * @param string $name Field name.
	 * @return mixed
	 */
	function jsxn_get_home_field( $name ) {
		$page_id = jsxn_get_home_page_id();

		if ( ! $page_id ) {
			return '';
		}

		$value = jsxn_get_product_field( $name, $page_id );

		return jsxn_normalize_home_field( $name, $value );
	}
}

if ( ! function_exists( 'jsxn_home_image' ) ) {
	/**
	 * Print a home page image with LCP or lazy attributes.
	 *
	 * @param string $name  Field name.
	 * @param string $class CSS class.
	 * @param bool   $hero  Whether this is the LCP image.
	 * @param string $alt   Optional localized alt text.
	 */
	function jsxn_home_image( $name, $class = '', $hero = false, $alt = '' ) {
		$image = jsxn_get_home_field( $name );
		$id    = 0;

		if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
			$id = (int) $image['ID'];
		} elseif ( is_numeric( $image ) ) {
			$id = (int) $image;
		}

		if ( ! $id ) {
			return;
		}

		$atts = array(
			'class'    => $class,
			'decoding' => 'async',
		);

		if ( '' !== $alt ) {
			$atts['alt'] = $alt;
		}

		if ( $hero ) {
			$atts['fetchpriority'] = 'high';
		} else {
			$atts['loading'] = 'lazy';
		}

		echo wp_get_attachment_image( $id, $hero ? 'large' : 'medium_large', false, $atts );
	}
}

if ( ! function_exists( 'jsxn_language_switcher' ) ) {
	/**
	 * Print a details-based Polylang language dropdown with flags.
	 */
	function jsxn_language_switcher() {
		if ( ! function_exists( 'pll_the_languages' ) ) {
			return;
		}

		$languages = pll_the_languages(
			array(
				'raw'           => 1,
				'hide_if_empty' => 0,
				'show_flags'    => 1,
				'show_labels'   => 'name',
			)
		);

		if ( empty( $languages ) || ! is_array( $languages ) ) {
			return;
		}

		$flag_image = static function ( $flag_html ) {
			if ( ! $flag_html || ! preg_match( '/<img[^>]+src="([^"]+)"/i', $flag_html, $matches ) ) {
				return '';
			}

			return '<img class="lang-switcher__flag-img" src="' . esc_attr( $matches[1] ) . '" alt="">';
		};

		$current = null;
		foreach ( $languages as $language ) {
			if ( ! empty( $language['current_lang'] ) ) {
				$current = $language;
				break;
			}
		}

		if ( ! $current ) {
			$current = reset( $languages );
		}

		$current_name = ! empty( $current['name'] ) ? $current['name'] : $current['slug'];
		$current_code = strtoupper( sanitize_key( $current['slug'] ) );
		$current_flag = ! empty( $current['flag'] ) ? $current['flag'] : '';

		echo '<details class="lang-switcher" aria-label="' . esc_attr__( 'Language switcher', 'jiangsu-xuanneng' ) . '">';
		echo '<summary class="lang-switcher__toggle">';
		$current_flag_html = $flag_image( $current_flag );
		if ( $current_flag_html ) {
			echo '<span class="lang-switcher__flag">' . $current_flag_html . '</span>';
		}
		echo '<span class="lang-switcher__name">' . esc_html( $current_name ) . '</span>';
		echo '<span class="lang-switcher__code">' . esc_html( $current_code ) . '</span>';
		echo '<span class="lang-switcher__chevron" aria-hidden="true"></span>';
		echo '</summary>';

		echo '<ul class="lang-switcher__menu">';

		foreach ( $languages as $language ) {
			$name       = ! empty( $language['name'] ) ? $language['name'] : $language['slug'];
			$locale     = ! empty( $language['locale'] ) ? $language['locale'] : $language['slug'];
			$is_current = ! empty( $language['current_lang'] );
			$url        = ! empty( $language['url'] ) ? $language['url'] : '';
			$flag       = ! empty( $language['flag'] ) ? $language['flag'] : '';

			if ( ! empty( $language['no_translation'] ) && function_exists( 'pll_home_url' ) ) {
				$url = pll_home_url( $language['slug'] );
			}

			$option        = '';
			$flag_html     = $flag_image( $flag );
			if ( $flag_html ) {
				$option .= '<span class="lang-switcher__flag">' . $flag_html . '</span>';
			}
			$option .= '<span>' . esc_html( $name ) . '</span>';
			$option .= '<span class="lang-switcher__option-code">' . esc_html( strtoupper( sanitize_key( $language['slug'] ) ) ) . '</span>';

			echo '<li class="lang-item' . ( $is_current ? ' is-current' : '' ) . '">';

			if ( $is_current ) {
				echo '<span class="lang-switcher__option is-current" aria-current="page" lang="' . esc_attr( $locale ) . '">' . $option . '</span>';
			} else {
				echo '<a class="lang-switcher__option" href="' . esc_url( $url ) . '" hreflang="' . esc_attr( $locale ) . '" lang="' . esc_attr( $locale ) . '">' . $option . '</a>';
			}

			echo '</li>';
		}

		echo '</ul>';
		echo '</details>';
	}
}

if ( ! function_exists( 'jsxn_support_faq_defaults' ) ) {
	/**
	 * Default support FAQ rows. Shared by the template and JSON-LD so the
	 * visible content and FAQPage schema can never drift apart.
	 *
	 * @return array<int,array<string,string>>
	 */
	function jsxn_support_faq_defaults() {
		return array(
			array( 'question' => __( 'What information should I include in a support request?', 'jiangsu-xuanneng' ), 'answer' => __( 'Your conveyor model or drawing, installation date, material handled, symptoms, photos or video, and site location.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'Do you supply spare parts for older systems?', 'jiangsu-xuanneng' ), 'answer' => __( 'Yes. Keep your original order number or component drawings, and we will match or reproduce the parts.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'Can you support installation overseas?', 'jiangsu-xuanneng' ), 'answer' => __( 'Yes. We provide remote guidance and can dispatch engineers for on-site commissioning and training.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'How quickly will I get a response?', 'jiangsu-xuanneng' ), 'answer' => __( 'Our localized after-sales network targets a 48-hour response. Urgent downtime cases are prioritized.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'Do you offer maintenance contracts?', 'jiangsu-xuanneng' ), 'answer' => __( 'We can define a periodic inspection and spare-parts plan based on your duty cycle and site conditions.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'What is the typical lead time?', 'jiangsu-xuanneng' ), 'answer' => __( 'Lead time is confirmed after engineering review and order confirmation, based on scope and component availability.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'Can the conveyor be customized?', 'jiangsu-xuanneng' ), 'answer' => __( 'Yes. Capacity, route, incline, material and discharge points are engineered per project.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'Do you support overseas installation?', 'jiangsu-xuanneng' ), 'answer' => __( 'We provide remote guidance and can dispatch engineers for on-site commissioning and training.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'Which spare parts are recommended?', 'jiangsu-xuanneng' ), 'answer' => __( 'A recommended spare parts list is included with the quotation and based on duty cycle and site conditions.', 'jiangsu-xuanneng' ) ),
			array( 'question' => __( 'What payment and trade terms do you use?', 'jiangsu-xuanneng' ), 'answer' => __( 'FOB, CIF, CFR and EXW are available. Payment is usually T/T and is confirmed per project.', 'jiangsu-xuanneng' ) ),
		);
	}
}

if ( ! function_exists( 'jsxn_filter_faq_rows' ) ) {
	/**
	 * Drop FAQ rows that would render as an empty question or answer.
	 *
	 * Templates and JSON-LD must consume the same filtered list, otherwise the
	 * visible FAQ count and the FAQPage entities drift apart.
	 *
	 * @param array<int,array<string,string>> $rows FAQ rows.
	 * @return array<int,array<string,string>>
	 */
	function jsxn_filter_faq_rows( $rows ) {
		$clean = array();

		foreach ( (array) $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$question = isset( $row['question'] ) ? trim( wp_strip_all_tags( (string) $row['question'] ) ) : '';
			$answer   = isset( $row['answer'] ) ? trim( wp_strip_all_tags( (string) $row['answer'] ) ) : '';
			$answer   = jsxn_trade_terms_with_exw( $answer );

			if ( '' === $question || '' === $answer ) {
				continue;
			}

			$row['answer'] = $answer;
			$clean[]       = $row;
		}

		return $clean;
	}
}

if ( ! function_exists( 'jsxn_support_faqs' ) ) {
	/**
	 * Support FAQ rows for the current page.
	 *
	 * @return array<int,array<string,string>>
	 */
	function jsxn_support_faqs() {
		return jsxn_filter_faq_rows( jsxn_page_repeater( 'faqs', jsxn_support_faq_defaults() ) );
	}
}

if ( ! function_exists( 'jsxn_category_faq_defaults' ) ) {
	/**
	 * Default product category FAQ rows.
	 *
	 * @return array<int,array<string,string>>
	 */
	function jsxn_category_faq_defaults() {
		return array(
			array(
				'question' => __( 'What information do you need for a quote?', 'jiangsu-xuanneng' ),
				'answer'   => __( 'Material type and bulk density, required capacity, conveying distance and incline, site layout and discharge points.', 'jiangsu-xuanneng' ),
			),
			array(
				'question' => __( 'Can this product be customized?', 'jiangsu-xuanneng' ),
				'answer'   => __( 'Yes. Capacity, route, incline, material and discharge points are engineered per project.', 'jiangsu-xuanneng' ),
			),
			array(
				'question' => __( 'What trade terms are available?', 'jiangsu-xuanneng' ),
				'answer'   => __( 'FOB, CIF, CFR and EXW are available. Payment is usually T/T and is confirmed per project.', 'jiangsu-xuanneng' ),
			),
		);
	}
}

if ( ! function_exists( 'jsxn_category_faqs' ) ) {
	/**
	 * Product category FAQ rows.
	 *
	 * @param WP_Term|null $term Category term.
	 * @return array<int,array<string,string>>
	 */
	function jsxn_category_faqs( $term = null ) {
		$term = $term ? $term : get_queried_object();
		$faqs = array();

		if ( $term && function_exists( 'get_field' ) ) {
			$stored = get_field( 'category_faqs', $term );
			if ( is_array( $stored ) && ! empty( $stored ) ) {
				$faqs = $stored;
			}
		}

		return jsxn_filter_faq_rows( $faqs ? $faqs : jsxn_category_faq_defaults() );
	}
}

if ( ! function_exists( 'jsxn_category_faq_title' ) ) {
	/**
	 * Product category FAQ title with translated fallback.
	 *
	 * @param WP_Term|null $term Category term.
	 * @return string
	 */
	function jsxn_category_faq_title( $term = null ) {
		$term = $term ? $term : get_queried_object();

		if ( $term && function_exists( 'get_field' ) ) {
			$title = get_field( 'category_faq_title', $term );
			if ( is_string( $title ) ) {
				$title = trim( $title );
				if ( '' !== $title && 'Frequently asked questions' !== $title ) {
					return $title;
				}
			}
		}

		return __( 'Frequently asked questions', 'jiangsu-xuanneng' );
	}
}

if ( ! function_exists( 'jsxn_schema_product_description' ) ) {
	/**
	 * Product description for JSON-LD, mirroring visible content.
	 *
	 * @param int $product_id Product ID.
	 * @return string
	 */
	function jsxn_schema_product_description( $product_id ) {
		$description = trim( wp_strip_all_tags( get_the_excerpt( $product_id ) ) );

		if ( '' === $description ) {
			$description = wp_trim_words( wp_strip_all_tags( get_the_content( null, false, $product_id ) ), 55, '' );
		}

		return $description;
	}
}

if ( ! function_exists( 'jsxn_schema_faq_questions' ) ) {
	/**
	 * Build FAQPage question nodes from the same rows the template renders.
	 *
	 * @param array<int,array<string,string>> $rows FAQ rows.
	 * @return array<int,array<string,mixed>>
	 */
	function jsxn_schema_faq_questions( $rows ) {
		$questions = array();

		foreach ( (array) $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$question = isset( $row['question'] ) ? trim( wp_strip_all_tags( (string) $row['question'] ) ) : '';
			$answer   = isset( $row['answer'] ) ? trim( wp_strip_all_tags( (string) $row['answer'] ) ) : '';

			if ( '' === $question || '' === $answer ) {
				continue;
			}

			$questions[] = array(
				'@type' => 'Question',
				'name'  => $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $answer,
				),
			);
		}

		return $questions;
	}
}

if ( ! function_exists( 'jsxn_product_category_tree' ) ) {
	/**
	 * Hierarchical product categories for the archive sidebar.
	 *
	 * Terms are localized through Polylang and ordered to match the site-wide
	 * product category structure. Empty categories stay visible so the full
	 * hierarchy is available even before products are added.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	function jsxn_product_category_tree() {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
				'number'     => 200,
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return array();
		}

		$localized = array();

		foreach ( $terms as $term ) {
			$node = $term;

			if ( function_exists( 'pll_get_term' ) ) {
				$translated_id = pll_get_term( (int) $term->term_id );
				if ( $translated_id ) {
					$translated = get_term( (int) $translated_id, 'product_cat' );
					if ( $translated && ! is_wp_error( $translated ) ) {
						$node = $translated;
					}
				}
			}

			$localized[ (int) $term->term_id ] = $node;
		}

		$nodes     = array();
		$by_parent = array();
		$top_order = array( 36, 328, 333, 38, 39, 40, 42 );

		foreach ( $terms as $term ) {
			$source_id  = (int) $term->term_id;
			$node       = $localized[ $source_id ];
			$node_id    = (int) $node->term_id;
			$parent_id  = 0;

			if ( (int) $term->parent && isset( $localized[ (int) $term->parent ] ) ) {
				$parent_id = (int) $localized[ (int) $term->parent ]->term_id;
			}

			$link = get_term_link( $node_id, 'product_cat' );
			if ( is_wp_error( $link ) ) {
				continue;
			}

			$english_id = $source_id;
			if ( function_exists( 'pll_get_term' ) ) {
				$english_term = pll_get_term( $source_id, 'en' );
				if ( $english_term ) {
					$english_id = (int) $english_term;
				}
			}

			if ( 0 === (int) $term->parent ) {
				$position = array_search( $english_id, $top_order, true );
				$rank     = false === $position ? 100 : (int) $position;
			} else {
				$rank = $english_id;
			}

			$nodes[ $node_id ] = array(
				'id'       => $node_id,
				'name'     => $node->name,
				'url'      => (string) $link,
				'parent'   => $parent_id,
				'count'    => (int) $node->count,
				'rank'     => $rank,
				'children' => array(),
			);

			$by_parent[ $parent_id ][] = $node_id;
		}

		$current_id = is_tax( 'product_cat' ) ? (int) get_queried_object_id() : 0;
		$path       = array();

		if ( $current_id && isset( $nodes[ $current_id ] ) ) {
			$path[]  = $current_id;
			$cursor  = $nodes[ $current_id ]['parent'];

			while ( $cursor && isset( $nodes[ $cursor ] ) && ! in_array( $cursor, $path, true ) ) {
				$path[] = $cursor;
				$cursor = $nodes[ $cursor ]['parent'];
			}
		}

		$build_branch = function ( $parent_id ) use ( &$build_branch, &$nodes, &$by_parent, $current_id, $path ) {
			$branch = array();
			$ids    = (array) ( $by_parent[ $parent_id ] ?? array() );

			usort(
				$ids,
				function ( $a, $b ) use ( $nodes ) {
					$rank_a = isset( $nodes[ $a ]['rank'] ) ? $nodes[ $a ]['rank'] : 100;
					$rank_b = isset( $nodes[ $b ]['rank'] ) ? $nodes[ $b ]['rank'] : 100;

					if ( $rank_a === $rank_b ) {
						return strcasecmp( $nodes[ $a ]['name'], $nodes[ $b ]['name'] );
					}

					return $rank_a < $rank_b ? -1 : 1;
				}
			);

			foreach ( $ids as $id ) {
				$node                = $nodes[ $id ];
				$node['current']     = ( $id === $current_id );
				$node['ancestor']    = ( $id !== $current_id && in_array( $id, $path, true ) );
				$node['children']    = $build_branch( $id );
				unset( $node['rank'] );
				$branch[ $id ]       = $node;
			}

			return $branch;
		};

		return $build_branch( 0 );
	}
}

if ( ! function_exists( 'jsxn_social_networks' ) ) {
	/**
	 * Social networks configured in Theme Settings.
	 *
	 * Each network carries its own brand colours so the top bar and the footer
	 * render the same coloured icon. A network only appears when its URL option
	 * has a value in wp-admin.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	function jsxn_social_networks() {
		return array(
			'facebook'   => array(
				'label' => 'Facebook',
				'color' => '#1877F2',
				'paths' => array(
					array( 'd' => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z' ),
				),
			),
			'instagram'  => array(
				'label' => 'Instagram',
				'color' => 'url(#jsxn-social-instagram)',
				'defs'  => '<linearGradient id="jsxn-social-instagram" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#FED373"/><stop offset=".3" stop-color="#F75373"/><stop offset=".65" stop-color="#B02BD7"/><stop offset="1" stop-color="#2FA8F8"/></linearGradient>',
				'paths' => array(
					array( 'd' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12s.014 3.667.072 4.947c.2 4.361 2.619 6.782 6.98 6.981 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948s-.014-3.667-.073-4.948c-.197-4.35-2.615-6.77-6.977-6.978C15.667.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z' ),
				),
			),
			'tiktok'     => array(
				'label' => 'TikTok',
				'color' => 'url(#jsxn-social-tiktok)',
				'defs'  => '<linearGradient id="jsxn-social-tiktok" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#25F4EE"/><stop offset=".5" stop-color="#7B5CFF"/><stop offset="1" stop-color="#FE2C55"/></linearGradient>',
				'paths' => array(
					array( 'd' => 'M6 0h12a6 6 0 0 1 6 6v12a6 6 0 0 1-6 6H6a6 6 0 0 1-6-6V6a6 6 0 0 1 6-6z', 'fill' => 'url(#jsxn-social-tiktok)' ),
					array( 'd' => 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.07-12.07z', 'fill' => '#FFFFFF', 'transform' => 'translate(4.8 4.8) scale(0.6)' ),
				),
			),
			'youtube'    => array(
				'label' => 'YouTube',
				'color' => '#FF0033',
				'paths' => array(
					array( 'd' => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814z' ),
					array( 'd' => 'M9.545 15.568V8.432L15.818 12l-6.273 3.568z', 'fill' => '#FFFFFF' ),
				),
			),
			'linkedin'   => array(
				'label' => 'LinkedIn',
				'color' => '#0A66C2',
				'paths' => array(
					array( 'd' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 1 1 0-4.125 2.062 2.062 0 0 1 0 4.125zM7.119 20.452H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z' ),
				),
			),
		);
	}
}

if ( ! function_exists( 'jsxn_social_icon' ) ) {
	/**
	 * Print the coloured SVG for one social network.
	 *
	 * @param array<string,mixed> $data Network definition from jsxn_social_networks().
	 * @return void
	 */
	function jsxn_social_icon( $data ) {
		$paths = isset( $data['paths'] ) ? $data['paths'] : array();

		if ( ! $paths ) {
			return;
		}

		$color   = isset( $data['color'] ) ? $data['color'] : 'currentColor';
		$viewbox = isset( $data['viewBox'] ) ? $data['viewBox'] : '0 0 24 24';

		echo '<svg viewBox="' . esc_attr( $viewbox ) . '" aria-hidden="true" focusable="false">';

		if ( ! empty( $data['defs'] ) ) {
			echo '<defs>' . $data['defs'] . '</defs>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		foreach ( $paths as $shape ) {
			$fill      = isset( $shape['fill'] ) ? $shape['fill'] : $color;
			$transform = isset( $shape['transform'] ) ? ' transform="' . esc_attr( $shape['transform'] ) . '"' : '';

			echo '<path d="' . esc_attr( $shape['d'] ) . '" fill="' . esc_attr( $fill ) . '"' . $transform . '/>';
		}

		echo '</svg>';
	}
}
