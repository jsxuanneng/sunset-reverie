<?php
/**
 * Reusable template tags.
 *
 * @package SunsetReverie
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

		if ( function_exists( 'get_field' ) ) {
			$value = get_field( $name, $post_id );
			if ( null !== $value && false !== $value && '' !== $value ) {
				return $value;
			}
		}

		return get_post_meta( $post_id, $name, true );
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
		$page = get_page_by_path( 'contact' );

		return $page ? get_permalink( $page ) : home_url( '/contact/' );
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

if ( ! function_exists( 'jsxn_product_hero_image' ) ) {
	/**
	 * Print the product hero image with LCP-friendly attributes.
	 */
	function jsxn_product_hero_image() {
		$image_id = jsxn_get_product_hero_id();

		if ( ! $image_id ) {
			return;
		}

		echo wp_get_attachment_image(
			$image_id,
			'large',
			false,
			array(
				'class'         => 'product-hero__image',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
			)
		);
	}
}

if ( ! function_exists( 'jsxn_product_gallery' ) ) {
	/**
	 * Print the product gallery with lazy loading.
	 */
	function jsxn_product_gallery() {
		$gallery = jsxn_get_product_field( 'gallery' );

		if ( ! is_array( $gallery ) || empty( $gallery ) ) {
			return;
		}

		$image_ids = array();

		foreach ( $gallery as $image ) {
			if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
				$image_ids[] = (int) $image['ID'];
			} elseif ( is_numeric( $image ) ) {
				$image_ids[] = (int) $image;
			}
		}

		if ( empty( $image_ids ) ) {
			return;
		}

		echo '<div class="product-gallery">';
		foreach ( $image_ids as $image_id ) {
			echo wp_get_attachment_image(
				$image_id,
				'medium_large',
				false,
				array(
					'class'    => 'product-gallery__image',
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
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
			__( 'Model Number', 'jiangsu-xuanneng' )   => 'model_number',
			__( 'Capacity', 'jiangsu-xuanneng' )       => 'capacity',
			__( 'Belt Width', 'jiangsu-xuanneng' )      => 'belt_width',
			__( 'Belt Speed', 'jiangsu-xuanneng' )      => 'belt_speed',
			__( 'Conveying Length', 'jiangsu-xuanneng' ) => 'conveying_length',
			__( 'Inclination', 'jiangsu-xuanneng' )     => 'inclination',
			__( 'Material Handled', 'jiangsu-xuanneng' ) => 'material_type',
			__( 'Application', 'jiangsu-xuanneng' )     => 'application',
			__( 'MOQ', 'jiangsu-xuanneng' )             => 'moq',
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

if ( ! function_exists( 'jsxn_product_breadcrumb' ) ) {
	/**
	 * Print a simple HTML breadcrumb. Schema is intentionally left to Rank Math.
	 */
	function jsxn_product_breadcrumb() {
		echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'jiangsu-xuanneng' ) . '">';
		echo '<a href="' . esc_url( jsxn_home_url() ) . '">' . esc_html__( 'Home', 'jiangsu-xuanneng' ) . '</a>';
		echo '<span aria-hidden="true">/</span>';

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

		echo '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
		echo '</nav>';
	}
}

if ( ! function_exists( 'jsxn_get_home_page_id' ) ) {
	/**
	 * Resolve the static home page ID.
	 *
	 * @return int
	 */
	function jsxn_get_home_page_id() {
		$page_id = (int) get_option( 'page_on_front' );

		if ( $page_id ) {
			return $page_id;
		}

		$page = get_page_by_path( 'home' );

		return $page ? (int) $page->ID : 0;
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

		return jsxn_get_product_field( $name, $page_id );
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
				'raw'              => 1,
				'hide_if_empty'    => 0,
				'show_flags'       => 1,
				'show_names'       => 1,
				'display_names_as' => 'name',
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
		$current_flag = ! empty( $current['flag'] ) ? $current['flag'] : '';

		echo '<details class="lang-switcher" aria-label="' . esc_attr__( 'Language switcher', 'jiangsu-xuanneng' ) . '">';
		echo '<summary class="lang-switcher__toggle">';
		$current_flag_html = $flag_image( $current_flag );
		if ( $current_flag_html ) {
			echo '<span class="lang-switcher__flag">' . $current_flag_html . '</span>';
		}
		echo '<span class="lang-switcher__name">' . esc_html( $current_name ) . '</span>';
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
