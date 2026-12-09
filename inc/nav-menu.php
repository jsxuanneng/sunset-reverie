<?php
/**
 * Primary navigation dropdowns.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jsxn_get_nav_dropdown_items' ) ) {
	/**
	 * Return in-page links for selected primary menu items.
	 *
	 * @param object $item Nav menu item.
	 * @return array<int, array<string, string>>
	 */
	function jsxn_get_nav_dropdown_items( $item ) {
		if ( empty( $item->url ) ) {
			return array();
		}

		$item_url = untrailingslashit( $item->url );
		$about_url = untrailingslashit( jsxn_get_about_url() );

		if ( $item_url === $about_url ) {
			$about_base = trailingslashit( jsxn_get_about_url() );

			return array(
				array( 'label' => __( 'Who we are', 'jiangsu-xuanneng' ), 'url' => $about_base . '#about-intro' ),
				array( 'label' => __( 'Development', 'jiangsu-xuanneng' ), 'url' => $about_base . '#about-development' ),
				array( 'label' => __( 'Technical advantages', 'jiangsu-xuanneng' ), 'url' => $about_base . '#about-advantages' ),
				array( 'label' => __( 'Quality & Capacity', 'jiangsu-xuanneng' ), 'url' => $about_base . '#about-quality' ),
				array( 'label' => __( 'Certifications & patents', 'jiangsu-xuanneng' ), 'url' => $about_base . '#about-certificates' ),
			);
		}

		$products_archive = untrailingslashit( (string) get_post_type_archive_link( 'product' ) );

		if ( $item_url === $products_archive ) {
			$product_items = array();

			foreach ( jsxn_product_category_links() as $category ) {
				$product_items[] = array(
					'label' => $category['name'],
					'url'   => $category['url'],
				);
			}

			return $product_items;
		}

		$insights_url = untrailingslashit( jsxn_get_insights_url() );

		if ( $item_url === $insights_url ) {
			$insights_items = array();
			$term_ids       = (array) get_option( 'jsxn_category_term_ids', array() );

			if ( empty( $term_ids ) ) {
				$term_ids = array(
					'project-cases'      => 148,
					'engineering-guides' => 150,
					'company-news'       => 154,
					'maintenance-tips'   => 152,
				);
			}

			foreach ( $term_ids as $english_term_id ) {
				$term = get_term( jsxn_get_localized_term_id( (int) $english_term_id ), 'category' );
				if ( ! $term || is_wp_error( $term ) ) {
					continue;
				}

				$term_link = get_term_link( (int) $term->term_id, 'category' );
				if ( is_wp_error( $term_link ) ) {
					continue;
				}

				$insights_items[] = array(
					'label' => $term->name,
					'url'   => $term_link,
				);
			}

			return $insights_items;
		}

		$support_url = untrailingslashit( jsxn_get_support_url() );

		if ( $item_url === $support_url ) {
			$support_base = trailingslashit( jsxn_get_support_url() );

			return array(
				array( 'label' => __( 'Support services', 'jiangsu-xuanneng' ), 'url' => $support_base . '#support-services' ),
				array( 'label' => __( 'How support works', 'jiangsu-xuanneng' ), 'url' => $support_base . '#support-process' ),
				array( 'label' => __( 'Our commitment', 'jiangsu-xuanneng' ), 'url' => $support_base . '#support-promise' ),
				array( 'label' => __( 'Frequently asked questions', 'jiangsu-xuanneng' ), 'url' => $support_base . '#support-faq' ),
				array( 'label' => __( 'Contact support', 'jiangsu-xuanneng' ), 'url' => $support_base . '#support-contact' ),
			);
		}

		if ( 'why' === parse_url( $item->url, PHP_URL_FRAGMENT ) ) {
			$home_base = trailingslashit( jsxn_home_url() );

			return array(
				array( 'label' => __( 'Factory overview', 'jiangsu-xuanneng' ), 'url' => $home_base . '#why' ),
				array( 'label' => __( 'Production process', 'jiangsu-xuanneng' ), 'url' => $home_base . '#process' ),
				array( 'label' => __( 'Company', 'jiangsu-xuanneng' ), 'url' => $home_base . '#company' ),
			);
		}

		return array();
	}
}

if ( ! function_exists( 'jsxn_is_nav_item_active' ) ) {
	/**
	 * Whether a menu item should be marked active for the current view.
	 *
	 * @param object $item Nav menu item.
	 * @return bool
	 */
	function jsxn_is_nav_item_active( $item ) {
		if ( empty( $item->url ) || parse_url( $item->url, PHP_URL_FRAGMENT ) ) {
			return false;
		}

		$item_path    = parse_url( $item->url, PHP_URL_PATH );
		$request_uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
		$current_path = parse_url( $request_uri, PHP_URL_PATH );

		if ( ! $item_path || ! $current_path ) {
			return false;
		}

		$item_path    = trailingslashit( $item_path );
		$current_path = trailingslashit( $current_path );

		if ( $item_path === $current_path ) {
			return true;
		}

		if ( false !== strpos( $item_path, '/products/' ) && ( is_singular( 'product' ) || is_post_type_archive( 'product' ) || is_tax( 'product_cat' ) ) ) {
			return true;
		}

		if ( false !== strpos( $item_path, '/insights' ) && ( is_singular( 'post' ) || is_category() || is_home() ) ) {
			return true;
		}

		return false;
	}
}

if ( ! class_exists( 'JSXN_Nav_Menu_Walker' ) ) {
	/**
	 * Append in-page dropdowns to selected top-level menu items.
	 */
	class JSXN_Nav_Menu_Walker extends Walker_Nav_Menu {
		/**
		 * Add a dropdown marker class to matching top-level items.
		 *
		 * @param string   $output          Menu HTML.
		 * @param object   $data_object     Menu item.
		 * @param int      $depth           Menu depth.
		 * @param stdClass $args            Menu arguments.
		 * @param int      $current_object_id Current object ID.
		 */
		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			$has_fragment = 0 === $depth && ! empty( $data_object->url ) && parse_url( $data_object->url, PHP_URL_FRAGMENT );

			if ( $has_fragment ) {
				$data_object->classes = array_diff(
					(array) $data_object->classes,
					array( 'current-menu-item', 'current_page_item', 'current-menu-ancestor', 'menu-item-home' )
				);
			}

			if ( 0 === $depth ) {
				if ( jsxn_get_nav_dropdown_items( $data_object ) ) {
					$data_object->classes[] = 'menu-item--has-dropdown';
				}

				if ( jsxn_is_nav_item_active( $data_object ) ) {
					$data_object->classes[] = 'is-active';
				}
			}

			$output_before = $output;
			parent::start_el( $output, $data_object, $depth, $args, $current_object_id );

			if ( $has_fragment ) {
				$current_html = substr( $output, strlen( $output_before ) );
				$current_html = preg_replace( '/\s+aria-current="page"/', '', $current_html );
				$output       = $output_before . $current_html;
			}
		}

		/**
		 * Print the dropdown before the parent item closes.
		 *
		 * @param string   $output      Menu HTML.
		 * @param object   $data_object Menu item.
		 * @param int      $depth       Menu depth.
		 * @param stdClass $args        Menu arguments.
		 */
		public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
			if ( 0 === $depth ) {
				$dropdown_items = jsxn_get_nav_dropdown_items( $data_object );

				if ( $dropdown_items ) {
					$output .= '<ul class="sub-menu">';
					foreach ( $dropdown_items as $dropdown_item ) {
						$output .= '<li class="menu-item"><a href="' . esc_url( $dropdown_item['url'] ) . '">' . esc_html( $dropdown_item['label'] ) . '</a></li>';
					}
					$output .= '</ul>';
				}
			}

			parent::end_el( $output, $data_object, $depth, $args );
		}
	}
}
