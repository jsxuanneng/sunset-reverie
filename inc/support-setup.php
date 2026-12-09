<?php
/**
 * One-time provisioning for the technical support page.
 *
 * Creates the four language versions and adds the matching menu items.
 * A one-time repair pass also restores missing contact items.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_loaded', 'jsxn_provision_support_page', 5 );

/**
 * Provision the support page and synchronize primary menus.
 */
function jsxn_provision_support_page() {
	$existing_page_id = (int) get_option( 'jsxn_support_page_id' );

	if ( ! $existing_page_id ) {
		$existing_page_id = jsxn_support_create_pages();
	}

	if ( ! $existing_page_id ) {
		return;
	}

	if ( get_option( 'jsxn_support_menus_ready' ) ) {
		return;
	}

	if ( get_transient( 'jsxn_support_menus_lock' ) ) {
		return;
	}

	set_transient( 'jsxn_support_menus_lock', 1, 2 * MINUTE_IN_SECONDS );

	jsxn_support_ensure_menu_items( $existing_page_id );
	jsxn_support_ensure_contact_items();

	update_option( 'jsxn_support_menus_ready', 1 );
	delete_transient( 'jsxn_support_menus_lock' );
}

/**
 * Create the four localized support pages.
 *
 * @return int English page ID, or zero on failure.
 */
function jsxn_support_create_pages() {
	if ( ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) {
		return 0;
	}

	$locales = array(
		'en' => array( 'title' => 'Technical Support', 'slug' => 'support', 'menu' => 'Support' ),
		'de' => array( 'title' => 'Technischer Support', 'slug' => 'technischer-support', 'menu' => 'Support' ),
		'ru' => array( 'title' => 'Техническая поддержка', 'slug' => 'tekhnicheskaya-podderzhka', 'menu' => 'Поддержка' ),
		'zh' => array( 'title' => '技术支持', 'slug' => 'jishu-zhichi', 'menu' => '技术支持' ),
	);

	$page_ids = array();

	foreach ( $locales as $lang => $data ) {
		$existing = get_page_by_path( $data['slug'], OBJECT, 'page' );
		$page_id  = $existing ? (int) $existing->ID : 0;

		if ( ! $page_id ) {
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $data['title'],
					'post_name'    => $data['slug'],
					'post_content' => '',
				),
				true
			);
		}

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			continue;
		}

		$page_id = (int) $page_id;
		update_post_meta( $page_id, '_wp_page_template', 'page-support.php' );
		pll_set_post_language( $page_id, $lang );
		$page_ids[ $lang ] = $page_id;
	}

	if ( empty( $page_ids['en'] ) ) {
		return 0;
	}

	pll_save_post_translations( $page_ids );
	update_option( 'jsxn_support_page_id', $page_ids['en'] );

	return (int) $page_ids['en'];
}

/**
 * Ensure every primary menu has a valid support item.
 *
 * @param int $en_page_id English support page ID.
 */
function jsxn_support_ensure_menu_items( $en_page_id ) {
	$locales = array(
		'en' => 'Support',
		'de' => 'Support',
		'ru' => 'Поддержка',
		'zh' => '技术支持',
	);

	foreach ( $locales as $lang => $title ) {
		$page_id = function_exists( 'pll_get_post' ) ? pll_get_post( $en_page_id, $lang ) : $en_page_id;

		if ( ! $page_id ) {
			continue;
		}

		jsxn_support_sync_menu_item( $lang, (int) $page_id, $title );
	}
}

/**
 * Ensure every primary menu still has a contact item.
 */
function jsxn_support_ensure_contact_items() {
	$query = new WP_Query(
		array(
			'post_type'           => 'page',
			'pagename'            => 'contact',
			'posts_per_page'      => 1,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'lang'                => 'en',
			'fields'              => 'ids',
		)
	);

	$en_page_id = $query->have_posts() ? (int) $query->posts[0] : 0;
	wp_reset_postdata();

	if ( ! $en_page_id ) {
		return;
	}

	$locales = array(
		'en' => 'Contact',
		'de' => 'Kontakt',
		'ru' => 'Kontakte',
		'zh' => '联系我们',
	);

	foreach ( $locales as $lang => $title ) {
		$page_id = function_exists( 'pll_get_post' ) ? pll_get_post( $en_page_id, $lang ) : $en_page_id;

		if ( ! $page_id ) {
			continue;
		}

		jsxn_support_sync_menu_item( $lang, (int) $page_id, $title, true );
	}
}

/**
 * Make sure a language menu contains a valid page item.
 *
 * @param string $lang    Language slug.
 * @param int    $page_id Target page ID.
 * @param string $title   Menu label.
 * @param bool   $append  Append to the end instead of before the last item.
 */
function jsxn_support_sync_menu_item( $lang, $page_id, $title, $append = false ) {
	$menu_id = jsxn_support_get_menu_id( $lang );

	if ( ! $menu_id ) {
		return;
	}

	$items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'publish' ) );

	foreach ( (array) $items as $item ) {
		if ( 'page' === $item->object && (int) $item->object_id === (int) $page_id ) {
			return;
		}
	}

	$top_items = array();

	foreach ( (array) $items as $item ) {
		if ( 0 === (int) $item->menu_item_parent ) {
			$top_items[] = $item;
		}
	}

	usort(
		$top_items,
		static function ( $a, $b ) {
			return (int) $a->menu_order - (int) $b->menu_order;
		}
	);

	$order = $append
		? count( $top_items ) + 1
		: ( empty( $top_items ) ? 1 : (int) end( $top_items )->menu_order );

	if ( ! $append ) {
		foreach ( $top_items as $item ) {
			if ( (int) $item->menu_order >= $order ) {
				wp_update_post(
					array(
						'ID'         => (int) $item->ID,
						'menu_order' => (int) $item->menu_order + 1,
					)
				);
			}
		}
	}

	$item_id = wp_insert_post(
		array(
			'post_type'   => 'nav_menu_item',
			'post_status' => 'publish',
			'post_title'  => $title,
			'menu_order'  => $order,
		)
	);

	if ( is_wp_error( $item_id ) || ! $item_id ) {
		return;
	}

	update_post_meta( $item_id, '_menu_item_type', 'post_type' );
	update_post_meta( $item_id, '_menu_item_object', 'page' );
	update_post_meta( $item_id, '_menu_item_object_id', (int) $page_id );
	update_post_meta( $item_id, '_menu_item_url', '' );
	update_post_meta( $item_id, '_menu_item_menu_item_parent', 0 );
	update_post_meta( $item_id, '_menu_item_target', '' );
	update_post_meta( $item_id, '_menu_item_classes', array() );
	update_post_meta( $item_id, '_menu_item_xfn', '' );

	wp_set_post_terms( (int) $item_id, array( (int) $menu_id ), 'nav_menu' );
}

/**
 * Find the primary menu assigned to a language.
 *
 * @param string $lang Language slug.
 * @return int
 */
function jsxn_support_get_menu_id( $lang ) {
	$menus = wp_get_nav_menus();

	foreach ( $menus as $menu ) {
		$menu_lang = function_exists( 'pll_get_term_language' )
			? pll_get_term_language( (int) $menu->term_id, 'slug' )
			: 'en';

		if ( $lang === $menu_lang ) {
			return (int) $menu->term_id;
		}
	}

	return 0;
}
