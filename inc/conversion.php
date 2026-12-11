<?php
/**
 * Conversion helpers for international B2B visitors.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jsxn_whatsapp_number' ) ) {
	/**
	 * WhatsApp number in international format, digits only.
	 *
	 * @return string
	 */
	function jsxn_whatsapp_number() {
		$language = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'en';
		$option   = 'jsxn_whatsapp_' . sanitize_key( $language );
		$number   = trim( (string) get_option( $option, '' ) );

		if ( ! $number ) {
			$number = '8615190292118';
		}

		return (string) apply_filters( 'jsxn_whatsapp_number', $number );
	}
}

if ( ! function_exists( 'jsxn_whatsapp_url' ) ) {
	/**
	 * Build a WhatsApp click-to-chat URL.
	 *
	 * @param string $text Optional pre-filled message.
	 * @return string
	 */
	function jsxn_whatsapp_url( $text = '' ) {
		$number = preg_replace( '/\D+/', '', jsxn_whatsapp_number() );

		if ( ! $number ) {
			return '';
		}

		$url = 'https://wa.me/' . $number;

		if ( '' !== $text ) {
			$url .= '?text=' . rawurlencode( $text );
		}

		return $url;
	}
}

if ( ! function_exists( 'jsxn_floating_contact_position' ) ) {
	/**
	 * Fixed contact buttons position: right, left or hidden.
	 *
	 * @return string
	 */
	function jsxn_floating_contact_position() {
		$value = trim( (string) get_option( 'jsxn_floating_contact_position', 'right' ) );

		return in_array( $value, array( 'left', 'right', 'hidden' ), true ) ? $value : 'right';
	}
}

if ( ! function_exists( 'jsxn_contact_email' ) ) {
	/**
	 * Configurable public inquiry email address.
	 *
	 * @return string
	 */
	function jsxn_contact_email() {
		$email = trim( (string) get_option( 'jsxn_contact_email', '' ) );

		if ( ! $email ) {
			$email = 'admin@dazzlingconveyor.com';
		}

		return (string) apply_filters( 'jsxn_contact_email', $email );
	}
}

if ( ! function_exists( 'jsxn_contact_email_url' ) ) {
	/**
	 * Build a mailto URL from the configured email address.
	 *
	 * @return string
	 */
	function jsxn_contact_email_url() {
		$email = sanitize_email( jsxn_contact_email() );

		return $email ? 'mailto:' . $email : '';
	}
}

if ( ! function_exists( 'jsxn_contact_phone' ) ) {
	/**
	 * Configurable public phone number shown to international buyers.
	 *
	 * @return string
	 */
	function jsxn_contact_phone() {
		$phone = trim( (string) get_option( 'jsxn_contact_phone', '' ) );

		if ( ! $phone ) {
			$phone = '+86 15190292118';
		}

		return (string) apply_filters( 'jsxn_contact_phone', $phone );
	}
}

if ( ! function_exists( 'jsxn_contact_phone_url' ) ) {
	/**
	 * Build a tel URL from the configured phone number.
	 *
	 * @return string
	 */
	function jsxn_contact_phone_url() {
		$phone  = jsxn_contact_phone();
		$prefix = preg_match( '/^\+/', $phone ) ? '+' : '';
		$digits = preg_replace( '/\D+/', '', $phone );

		return $digits ? 'tel:' . $prefix . $digits : '';
	}
}

if ( ! function_exists( 'jsxn_response_time' ) ) {
	/**
	 * Response promise shown near inquiry entry points.
	 *
	 * @return string
	 */
	function jsxn_response_time() {
		return (string) apply_filters(
			'jsxn_response_time',
			__( 'Reply within 24h · China Standard Time (UTC+8)', 'jiangsu-xuanneng' )
		);
	}
}

if ( ! function_exists( 'jsxn_product_source_term' ) ) {
	/**
	 * Get a product category by its English source slug regardless of the current language.
	 *
	 * @param string $slug English category slug.
	 * @return WP_Term|null
	 */
	function jsxn_product_source_term( $slug ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'slug'       => $slug,
				'lang'       => 'en',
				'hide_empty' => false,
				'number'     => 1,
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return null;
		}

		return $terms[0];
	}
}

if ( ! function_exists( 'jsxn_product_category_url' ) ) {
	/**
	 * Get a localized product category URL by English slug.
	 *
	 * @param string $slug English product category slug.
	 * @return string
	 */
	function jsxn_product_category_url( $slug ) {
		$term = jsxn_product_source_term( $slug );

		if ( ! $term ) {
			return get_post_type_archive_link( 'product' ) ?: home_url( '/products/' );
		}

		if ( function_exists( 'pll_get_term' ) ) {
			$translated_id = pll_get_term( (int) $term->term_id );

			if ( $translated_id ) {
				$translated = get_term( (int) $translated_id, 'product_cat' );
				if ( $translated && ! is_wp_error( $translated ) ) {
					$term = $translated;
				}
			}
		}

		$link = get_term_link( $term->term_id, 'product_cat' );

		if ( is_wp_error( $link ) ) {
			return get_post_type_archive_link( 'product' ) ?: home_url( '/products/' );
		}

		return (string) $link;
	}
}

if ( ! function_exists( 'jsxn_product_url_by_slug' ) ) {
	/**
	 * Get a localized product URL by its English slug.
	 *
	 * @param string $slug English product slug.
	 * @return string
	 */
	function jsxn_product_url_by_slug( $slug ) {
		$product = get_page_by_path( $slug, OBJECT, 'product' );

		if ( ! $product ) {
			return '';
		}

		if ( function_exists( 'pll_get_post' ) ) {
			$translated_id = pll_get_post( (int) $product->ID );
			if ( $translated_id ) {
				$translated = get_post( (int) $translated_id );
				if ( $translated ) {
					$product = $translated;
				}
			}
		}

		return (string) get_permalink( $product );
	}
}

if ( ! function_exists( 'jsxn_product_category_slugs' ) ) {
	/**
	 * Top-level product category slugs in display order.
	 *
	 * The seven lines the site was designed around keep their fixed order.
	 * Any additional top-level category created in wp-admin is appended
	 * alphabetically, so a new product line shows up without a code change.
	 *
	 * @return array<int, string>
	 */
	function jsxn_product_category_slugs() {
		static $slugs = null;

		if ( null !== $slugs ) {
			return $slugs;
		}

		$preferred = array(
			'belt-conveyor',
			'screw-conveyor',
			'bucket-elevator',
			'stacker-conveyor',
			'ship-loader',
			'mining-terminal-silo',
			'conveyor-components',
		);

		// Component pages that are reached from the components line, not from
		// the top-level product navigation. They stay top-level terms so their
		// URLs keep working, but they are not product lines.
		$component_slugs = array( 'idlers', 'pulleys' );

		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'lang'       => 'en',
				'parent'     => 0,
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			$slugs = $preferred;

			return $slugs;
		}

		$found = wp_list_pluck( $terms, 'slug' );
		$found = array_map( 'strval', $found );
		$found = array_values( array_diff( $found, $component_slugs ) );
		$slugs = array();

		foreach ( $preferred as $slug ) {
			if ( in_array( $slug, $found, true ) ) {
				$slugs[] = $slug;
			}
		}

		foreach ( $found as $slug ) {
			if ( ! in_array( $slug, $slugs, true ) ) {
				$slugs[] = $slug;
			}
		}

		/**
		 * Filter the product line slugs used by navigation, hero chips and footer.
		 *
		 * @param array<int, string> $slugs English product category slugs.
		 */
		$slugs = (array) apply_filters( 'jsxn_product_category_slugs', $slugs );

		return $slugs;
	}
}

if ( ! function_exists( 'jsxn_product_term_localized' ) ) {
	/**
	 * Resolve an English product category slug to its current-language term.
	 *
	 * @param string $slug English category slug.
	 * @return WP_Term|null
	 */
	function jsxn_product_term_localized( $slug ) {
		$term = jsxn_product_source_term( $slug );

		if ( ! $term ) {
			return null;
		}

		if ( function_exists( 'pll_get_term' ) ) {
			$translated_id = pll_get_term( (int) $term->term_id );

			if ( $translated_id ) {
				$translated = get_term( (int) $translated_id, 'product_cat' );

				if ( $translated && ! is_wp_error( $translated ) ) {
					return $translated;
				}
			}
		}

		return $term;
	}
}

if ( ! function_exists( 'jsxn_product_category_links' ) ) {
	/**
	 * All localized product categories for navigation.
	 *
	 * @return array<int, array{id:int,name:string,url:string,slug:string}>
	 */
	function jsxn_product_category_links() {
		$links = array();

		foreach ( jsxn_product_category_slugs() as $slug ) {
			$term = jsxn_product_term_localized( $slug );

			if ( ! $term ) {
				continue;
			}

			$link = get_term_link( $term->term_id, 'product_cat' );
			if ( ! is_wp_error( $link ) ) {
				$links[] = array(
					'id'   => (int) $term->term_id,
					'name' => $term->name,
					'url'  => (string) $link,
					'slug' => $term->slug,
				);
			}
		}

		return $links;
	}
}

if ( ! function_exists( 'jsxn_hero_categories' ) ) {
	/**
	 * Conveyor-only quick links used by hero chips and footer links.
	 *
	 * @return array<int, array{name:string,url:string}>
	 */
	function jsxn_hero_categories() {
		$links = array();

		foreach ( jsxn_product_category_slugs() as $slug ) {
			$term = jsxn_product_term_localized( $slug );

			if ( ! $term ) {
				continue;
			}

			$link = get_term_link( $term->term_id, 'product_cat' );

			if ( ! is_wp_error( $link ) ) {
				$links[] = array(
					'name' => $term->name,
					'url'  => (string) $link,
				);
			}
		}

		return $links;
	}
}

if ( ! function_exists( 'jsxn_quick_inquiry_form_id' ) ) {
	/**
	 * ID of the short inquiry form used on the front page.
	 *
	 * @return int
	 */
	function jsxn_quick_inquiry_form_id() {
		static $form_id = null;

		if ( null !== $form_id ) {
			return $form_id;
		}

		global $wpdb;

		$table = $wpdb->prefix . 'fluentform_forms';

		if ( ! $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) ) {
			$form_id = 0;
			return $form_id;
		}

		$found   = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE title = %s ORDER BY id ASC LIMIT 1", 'Quick Inquiry' ) );
		$form_id = $found ? (int) $found : 0;

		return $form_id;
	}
}

if ( ! function_exists( 'jsxn_product_datasheet' ) ) {
	/**
	 * Resolve a product datasheet URL and matching label.
	 *
	 * @return array{url:string,label:string}
	 */
	function jsxn_product_datasheet() {
		$value = function_exists( 'jsxn_get_product_field' ) ? jsxn_get_product_field( 'datasheet' ) : '';
		$url   = '';

		if ( is_array( $value ) && ! empty( $value['url'] ) ) {
			$url = (string) $value['url'];
		} elseif ( is_string( $value ) && '' !== $value ) {
			$url = $value;
		} else {
			$url = (string) get_option( 'jsxn_product_datasheet', '' );
		}

		if ( $url ) {
			$label = trim( (string) jsxn_get_product_field( 'datasheet_label' ) );

			return array(
				'url'   => $url,
				'label' => $label ? $label : __( 'Download Datasheet', 'jiangsu-xuanneng' ),
			);
		}

		return array(
			'url'   => function_exists( 'jsxn_get_inquiry_url' ) ? jsxn_get_inquiry_url( jsxn_product_inquiry_line() ) : add_query_arg( 'request', 'datasheet', jsxn_get_contact_url() ),
			'label' => __( 'Request Datasheet', 'jiangsu-xuanneng' ),
		);
	}
}

if ( ! function_exists( 'jsxn_hero_cta_label' ) ) {
	/**
	 * Normalize legacy CTA labels while keeping ACF overrides.
	 *
	 * @param string $field    ACF field name.
	 * @param string $legacy   Legacy value to replace.
	 * @param string $fallback New translated label.
	 * @return string
	 */
	function jsxn_hero_cta_label( $field, $legacy, $fallback ) {
		$value = function_exists( 'jsxn_get_home_field' ) ? jsxn_get_home_field( $field ) : '';
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( '' === $value || $value === $legacy ) {
			return $fallback;
		}

		return $value;
	}
}
