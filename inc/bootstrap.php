<?php
/**
 * Theme bootstrap.
 *
 * Provisions pages, menus, categories and settings on the first request
 * after the theme is activated on a fresh site. Idempotent: existing
 * records are reused, never duplicated.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'JSXN_BOOTSTRAP_VERSION' ) ) {
	define( 'JSXN_BOOTSTRAP_VERSION', '13' );
}

add_action( 'init', 'jsxn_bootstrap_site', 20 );

/**
 * Run the provisioning pass once per version.
 */
function jsxn_bootstrap_site() {
	if ( (int) get_option( 'jsxn_bootstrap_version', 0 ) >= JSXN_BOOTSTRAP_VERSION ) {
		return;
	}

	if ( get_transient( 'jsxn_bootstrap_lock' ) ) {
		return;
	}

	set_transient( 'jsxn_bootstrap_lock', 1, 5 * MINUTE_IN_SECONDS );

	if ( function_exists( 'pll_languages_list' ) ) {
		$languages = pll_languages_list( array( 'fields' => 'slug' ) );

		if ( count( array_intersect( array( 'en', 'de', 'ru', 'zh' ), (array) $languages ) ) < 4 ) {
			update_option( 'jsxn_bootstrap_pending_languages', 1 );
			delete_transient( 'jsxn_bootstrap_lock' );
			return;
		}
	}

	delete_option( 'jsxn_bootstrap_pending_languages' );

	$page_ids = jsxn_bootstrap_pages();
	jsxn_bootstrap_dedupe_menus();
	jsxn_bootstrap_menus( $page_ids );
	jsxn_bootstrap_prune_retired_menu_items();
	jsxn_bootstrap_categories();
	jsxn_bootstrap_settings( $page_ids );

	update_option( 'jsxn_bootstrap_version', JSXN_BOOTSTRAP_VERSION );
	delete_transient( 'jsxn_bootstrap_lock' );
}

/**
 * Page definitions: title, slug and template per language.
 *
 * @return array<string, array<string, array<int, string>>>
 */
function jsxn_bootstrap_page_map() {
	return array(
		'en' => array(
			'home'     => array( 'Home', 'home', 'template-home.php' ),
			'about'    => array( 'About JSDC', 'about', 'page-about.php' ),
			'insights' => array( 'Insights', 'insights', 'page-insights.php' ),
			'contact'  => array( 'Contact', 'contact', 'page-contact.php' ),
			'support'  => array( 'Technical Support', 'support', 'page-support.php' ),
		),
		'de' => array(
			'home'     => array( 'Startseite', 'startseite', 'template-home.php' ),
			'about'    => array( 'Über uns', 'ueber-uns', 'page-about.php' ),
			'insights' => array( 'Einblicke', 'insights-2', 'page-insights.php' ),
			'contact'  => array( 'Kontakt', 'kontakt', 'page-contact.php' ),
			'support'  => array( 'Technischer Support', 'technischer-support', 'page-support.php' ),
		),
		'ru' => array(
			'home'     => array( 'Главная', 'glavnaya', 'template-home.php' ),
			'about'    => array( 'О нас', 'o-nas', 'page-about.php' ),
			'insights' => array( 'Инсайты', 'insights-3', 'page-insights.php' ),
			'contact'  => array( 'Контакты', 'kontakty', 'page-contact.php' ),
			'support'  => array( 'Техническая поддержка', 'tekhnicheskaya-podderzhka', 'page-support.php' ),
		),
		'zh' => array(
			'home'     => array( '首页', 'shouye', 'template-home.php' ),
			'about'    => array( '关于我们', 'guanyu-women', 'page-about.php' ),
			'insights' => array( '技术文章', 'insights-4', 'page-insights.php' ),
			'contact'  => array( '联系我们', 'lianxi-women', 'page-contact.php' ),
			'support'  => array( '技术支持', 'jishu-zhichi', 'page-support.php' ),
		),
		'fr' => array(
			'home'     => array( 'Accueil', 'accueil', 'template-home.php' ),
			'about'    => array( 'À propos', 'a-propos', 'page-about.php' ),
			'insights' => array( 'Actualités', 'actualites', 'page-insights.php' ),
			'contact'  => array( 'Contact', 'nous-contacter', 'page-contact.php' ),
			'support'  => array( 'Support technique', 'support-technique', 'page-support.php' ),
		),
		'es' => array(
			'home'     => array( 'Inicio', 'inicio', 'template-home.php' ),
			'about'    => array( 'Sobre nosotros', 'sobre-nosotros', 'page-about.php' ),
			'insights' => array( 'Perspectivas', 'perspectivas', 'page-insights.php' ),
			'contact'  => array( 'Contacto', 'contacto', 'page-contact.php' ),
			'support'  => array( 'Soporte técnico', 'soporte-tecnico', 'page-support.php' ),
		),
		'ar' => array(
			'home'     => array( 'الرئيسية', 'al-raisiyya', 'template-home.php' ),
			'about'    => array( 'من نحن', 'man-nahnu', 'page-about.php' ),
			'insights' => array( 'مقالات', 'maqalat', 'page-insights.php' ),
			'contact'  => array( 'اتصل بنا', 'ittisal-bina', 'page-contact.php' ),
			'support'  => array( 'الدعم الفني', 'al-dam-al-fanni', 'page-support.php' ),
		),
	);
}

/**
 * Find the inquiry form ID by title, falling back to form 3.
 *
 * @return int
 */
function jsxn_bootstrap_find_inquiry_form() {
	global $wpdb;

	$table = $wpdb->prefix . 'fluentform_forms';

	if ( ! $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) ) {
		return 0;
	}

	$id = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT id FROM {$table} WHERE title LIKE %s ORDER BY id ASC LIMIT 1",
			'%Project Inquiry%'
		)
	);

	return $id ? (int) $id : 3;
}

/**
 * Create or update all localized pages and link their translations.
 *
 * @return array<string, array<string, int>>
 */
function jsxn_bootstrap_pages() {
	$map        = jsxn_bootstrap_page_map();
	$ids        = array();
	$stored     = (array) get_option( 'jsxn_bootstrap_page_ids', array() );
	$contact_ff = jsxn_bootstrap_find_inquiry_form();

	foreach ( $map as $lang => $pages ) {
		foreach ( $pages as $key => $definition ) {
			list( $title, $slug, $template ) = $definition;

			$page_id = 0;

			// Prefer the ID recorded on a previous run: titles and slugs are
			// editorial fields, so resolving by slug would recreate a page
			// after someone renamed it in wp-admin.
			if ( isset( $stored[ $lang ][ $key ] ) ) {
				$existing = get_post( (int) $stored[ $lang ][ $key ] );

				if ( $existing && 'page' === $existing->post_type && 'trash' !== $existing->post_status ) {
					$page_id = (int) $existing->ID;
				}
			}

			if ( ! $page_id ) {
				$page = get_page_by_path( $slug, OBJECT, 'page' );

				if ( $page ) {
					$page_id = (int) $page->ID;
				}
			}

			if ( ! $page_id ) {
				$content = 'contact' === $key && $contact_ff
					? '[fluentform id="' . (int) $contact_ff . '"]'
					: '';

				$page_id = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => $title,
						'post_name'    => $slug,
						'post_content' => $content,
					),
					true
				);

				if ( is_wp_error( $page_id ) ) {
					continue;
				}
			} elseif ( 'contact' === $key && $contact_ff ) {
				$page = get_post( $page_id );

				if ( $page && '' === trim( (string) $page->post_content ) ) {
					wp_update_post(
						array(
							'ID'           => (int) $page_id,
							'post_content' => '[fluentform id="' . (int) $contact_ff . '"]',
						)
					);
				}
			}

			$current_template = (string) get_post_meta( $page_id, '_wp_page_template', true );

			// An explicit template chosen in wp-admin wins over the seeder.
			if ( '' === $current_template || 'default' === $current_template ) {
				update_post_meta( $page_id, '_wp_page_template', $template );
			}

			if ( function_exists( 'pll_set_post_language' ) ) {
				pll_set_post_language( (int) $page_id, $lang );
			}

			$ids[ $lang ][ $key ] = (int) $page_id;
		}
	}

	if ( function_exists( 'pll_save_post_translations' ) ) {
		foreach ( array( 'home', 'about', 'insights', 'contact', 'support' ) as $key ) {
			$translations = array();

			foreach ( $ids as $lang => $pages ) {
				if ( isset( $pages[ $key ] ) ) {
					$translations[ $lang ] = $pages[ $key ];
				}
			}

			if ( count( $translations ) > 1 ) {
				pll_save_post_translations( $translations );
			}
		}
	}

	update_option( 'jsxn_bootstrap_page_ids', $ids );

	return $ids;
}

/**
 * Remove duplicate top-level menu items by URL, keeping the earliest one.
 */
function jsxn_bootstrap_dedupe_menus() {
	foreach ( wp_get_nav_menus() as $menu ) {
		$lang  = function_exists( 'pll_get_term_language' ) ? pll_get_term_language( (int) $menu->term_id, 'slug' ) : 'en';
		$seen  = array();
		$items = wp_get_nav_menu_items( (int) $menu->term_id, array( 'post_status' => 'publish' ) );

		if ( ! $items ) {
			continue;
		}

		$root_products = home_url( '/products/' );

		usort(
			$items,
			static function ( $a, $b ) {
				return (int) $a->menu_order - (int) $b->menu_order;
			}
		);

		foreach ( $items as $item ) {
			if ( 0 !== (int) $item->menu_item_parent ) {
				continue;
			}

			if ( 'en' !== $lang && untrailingslashit( $item->url ) === untrailingslashit( $root_products ) ) {
				wp_delete_post( (int) $item->ID, true );
				continue;
			}

			$key = untrailingslashit( $item->url );

			if ( isset( $seen[ $key ] ) ) {
				wp_delete_post( (int) $item->ID, true );
				continue;
			}

			$seen[ $key ] = (int) $item->ID;
		}
	}
}

/**
 * Create or update the four primary menus.
 *
 * @param array<string, array<string, int>> $page_ids Page IDs by language.
 */
function jsxn_bootstrap_menus( $page_ids ) {
	$labels = array(
		'en' => array( 'Home', 'About', 'Insights', 'Products', 'Support', 'Contact' ),
		'de' => array( 'Startseite', 'Über uns', 'Einblicke', 'Produkte', 'Support', 'Kontakt' ),
		'ru' => array( 'Главная', 'О нас', 'Инсайты', 'Продукция', 'Поддержка', 'Контакты' ),
		'zh' => array( '首页', '关于我们', '技术文章', '产品', '技术支持', '联系我们' ),
		'fr' => array( 'Accueil', 'À propos', 'Actualités', 'Produits', 'Support', 'Contact' ),
		'es' => array( 'Inicio', 'Nosotros', 'Perspectivas', 'Productos', 'Soporte', 'Contacto' ),
		'ar' => array( 'الرئيسية', 'من نحن', 'مقالات', 'المنتجات', 'الدعم', 'اتصل بنا' ),
	);

	$menu_ids = array();

	foreach ( $labels as $lang => $titles ) {
		$menu_name = 'Primary Menu ' . strtoupper( $lang );
		$menu      = get_term_by( 'name', $menu_name, 'nav_menu' );

		if ( ! $menu ) {
			$menu_id = wp_create_nav_menu( $menu_name );
		} else {
			$menu_id = (int) $menu->term_id;
		}

		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			continue;
		}

		if ( function_exists( 'pll_set_term_language' ) ) {
			pll_set_term_language( (int) $menu_id, $lang );
		}

		$menu_ids[ $lang ] = (int) $menu_id;
		$items             = jsxn_bootstrap_menu_urls( $lang, $page_ids );

		foreach ( $titles as $index => $title ) {
			$url = $items[ $index ];

			if ( ! jsxn_bootstrap_has_menu_url( (int) $menu_id, $url ) ) {
				jsxn_bootstrap_add_menu_item( (int) $menu_id, $title, $url, $index + 1 );
			}
		}
	}

	$translations = array_filter( $menu_ids );

	if ( function_exists( 'pll_save_term_translations' ) && count( $translations ) > 1 ) {
		pll_save_term_translations( $translations );
	}

	if ( isset( $menu_ids['en'] ) ) {
		set_theme_mod( 'nav_menu_locations', array( 'menu-1' => $menu_ids['en'] ) );
	}

	jsxn_bootstrap_assign_menu_locations( $menu_ids );
}

/**
 * Remove retired anchor items (Factory, Industries) from the primary menus.
 *
 * Both entries pointed at home-page sections rather than real pages, so they
 * never produced a page to clean up. Keep this idempotent: it only looks at
 * menus created by jsxn_bootstrap_menus() and only at those two fragments.
 */
function jsxn_bootstrap_prune_retired_menu_items() {
	$retired = array( '#why', '#industries' );

	foreach ( (array) wp_get_nav_menus() as $menu ) {
		if ( 0 !== strpos( $menu->name, 'Primary Menu ' ) ) {
			continue;
		}

		foreach ( (array) wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) ) as $item ) {
			$url = untrailingslashit( (string) $item->url );

			foreach ( $retired as $fragment ) {
				if ( $fragment === substr( $url, -strlen( $fragment ) ) ) {
					wp_delete_post( (int) $item->ID, true );
					break;
				}
			}
		}
	}
}

/**
 * Bind every language menu to the primary location.
 *
 * Polylang keeps the per-language theme locations in its own option, so the
 * English theme mod above is not enough: without this map the fr/de/ru/zh
 * sites that were added later render no navigation at all.
 *
 * @param array<string, int> $menu_ids Menu IDs by language.
 */
function jsxn_bootstrap_assign_menu_locations( $menu_ids ) {
	$menu_ids = array_filter( array_map( 'intval', $menu_ids ) );

	if ( ! $menu_ids ) {
		return;
	}

	$option = get_option( 'polylang' );

	if ( ! is_array( $option ) ) {
		return;
	}

	$theme = get_template();

	$option['nav_menus'] = isset( $option['nav_menus'] ) && is_array( $option['nav_menus'] ) ? $option['nav_menus'] : array();
	$option['nav_menus'][ $theme ] = isset( $option['nav_menus'][ $theme ] ) && is_array( $option['nav_menus'][ $theme ] ) ? $option['nav_menus'][ $theme ] : array();
	$option['nav_menus'][ $theme ]['menu-1'] = $menu_ids;

	update_option( 'polylang', $option );
}

/**
 * Build the menu URLs for one language.
 *
 * @param string $lang     Language slug.
 * @param array  $page_ids Page IDs.
 * @return array<int, string>
 */
function jsxn_bootstrap_menu_urls( $lang, $page_ids ) {
	if ( 'en' === $lang || ! function_exists( 'pll_home_url' ) ) {
		$root_url = home_url( '/' );
	} else {
		$root_url = pll_home_url( $lang );
	}

	if ( ! is_string( $root_url ) || '' === $root_url ) {
		$root_url = home_url( '/' );
	}

	$root_url = trailingslashit( $root_url );

	$urls = array(
		$root_url,
		isset( $page_ids[ $lang ]['about'] ) ? get_permalink( $page_ids[ $lang ]['about'] ) : $root_url . 'about/',
		isset( $page_ids[ $lang ]['insights'] ) ? get_permalink( $page_ids[ $lang ]['insights'] ) : $root_url . 'insights/',
		$root_url . 'products/',
		isset( $page_ids[ $lang ]['support'] ) ? get_permalink( $page_ids[ $lang ]['support'] ) : $root_url . 'support/',
		isset( $page_ids[ $lang ]['contact'] ) ? get_permalink( $page_ids[ $lang ]['contact'] ) : $root_url . 'contact/',
	);

	return $urls;
}

/**
 * Whether a menu already has a custom item with this URL.
 *
 * @param int    $menu_id Menu term ID.
 * @param string $url     URL to look for.
 * @return bool
 */
function jsxn_bootstrap_has_menu_url( $menu_id, $url ) {
	$items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'publish' ) );

	foreach ( (array) $items as $item ) {
		if ( untrailingslashit( $item->url ) === untrailingslashit( $url ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Add a custom link menu item.
 *
 * @param int    $menu_id Menu term ID.
 * @param string $title   Label.
 * @param string $url     URL.
 * @param int    $order   Menu order.
 */
function jsxn_bootstrap_add_menu_item( $menu_id, $title, $url, $order ) {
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

	update_post_meta( $item_id, '_menu_item_type', 'custom' );
	update_post_meta( $item_id, '_menu_item_object', 'custom' );
	update_post_meta( $item_id, '_menu_item_object_id', (int) $item_id );
	update_post_meta( $item_id, '_menu_item_url', $url );
	update_post_meta( $item_id, '_menu_item_menu_item_parent', 0 );
	update_post_meta( $item_id, '_menu_item_target', '' );
	update_post_meta( $item_id, '_menu_item_classes', array() );
	update_post_meta( $item_id, '_menu_item_xfn', '' );

	wp_set_post_terms( (int) $item_id, array( (int) $menu_id ), 'nav_menu' );
}

/**
 * Create the four localized blog categories and link translations.
 */
function jsxn_bootstrap_categories() {
	$categories = array(
		'en' => array( 'project-cases' => 'Project Cases', 'engineering-guides' => 'Engineering Guides', 'company-news' => 'Company News', 'maintenance-tips' => 'Maintenance Tips' ),
		'de' => array( 'projektfaelle' => 'Projektfälle', 'technische-anleitungen' => 'Technische Anleitungen', 'unternehmensneuigkeiten' => 'Unternehmensneuigkeiten', 'wartungstipps' => 'Wartungstipps' ),
		'ru' => array( 'proekty' => 'Проекты', 'inzhenernye-gidy' => 'Инженерные руководства', 'novosti-kompanii' => 'Новости компании', 'sovety-po-ekspluatatsii' => 'Советы по эксплуатации' ),
		'zh' => array( 'xiangmu-anli' => '项目案例', 'gongcheng-zhinan' => '工程指南', 'gongsi-dongtai' => '公司动态', 'weihu-jiqiao' => '维护技巧' ),
		'fr' => array( 'etudes-de-cas' => 'Études de cas', 'guides-techniques' => 'Guides techniques', 'actualites-entreprise' => 'Actualités de l’entreprise', 'conseils-maintenance' => 'Conseils de maintenance' ),
		'es' => array( 'casos-de-exito' => 'Casos de éxito', 'guias-tecnicas' => 'Guías técnicas', 'noticias-empresa' => 'Noticias de la empresa', 'consejos-mantenimiento' => 'Consejos de mantenimiento' ),
		'ar' => array( 'dirasat-hala' => 'دراسات حالة', 'adillat-fanniyya' => 'أدلة فنية', 'akhbar-alsharika' => 'أخبار الشركة', 'nasaih-alsiyana' => 'نصائح الصيانة' ),
	);

	$term_ids = array();

	foreach ( $categories as $lang => $terms ) {
		foreach ( $terms as $slug => $name ) {
			$term = get_term_by( 'slug', $slug, 'category' );

			if ( ! $term ) {
				$result = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
				if ( is_wp_error( $result ) ) {
					continue;
				}
				$term_id = (int) $result['term_id'];
			} else {
				$term_id = (int) $term->term_id;
			}

			if ( function_exists( 'pll_set_term_language' ) ) {
				pll_set_term_language( $term_id, $lang );
			}

			$term_ids[ $lang ][ $slug ] = $term_id;
		}
	}

	if ( function_exists( 'pll_save_term_translations' ) ) {
		foreach ( array( 'project-cases', 'engineering-guides', 'company-news', 'maintenance-tips' ) as $slug ) {
			$translations = array();
			foreach ( $term_ids as $lang => $terms ) {
				if ( isset( $terms[ $slug ] ) ) {
					$translations[ $lang ] = $terms[ $slug ];
				}
			}
			if ( count( $translations ) > 1 ) {
				pll_save_term_translations( $translations );
			}
		}
	}

	if ( isset( $term_ids['en'] ) ) {
		update_option( 'jsxn_category_term_ids', $term_ids['en'] );
		update_option( 'jsxn_category_slugs', array_keys( $categories['en'] ) );
	}
}

/**
 * Write localized blogname / blogdescription translations to Polylang.
 *
 * Polylang registers these options as translatable strings, so setting the
 * English option alone leaves de/ru/zh with stale values. This writes an
 * MO entry per language.
 */
function jsxn_bootstrap_site_identity_translations() {
	if ( ! function_exists( 'PLL' ) || ! PLL() || ! class_exists( 'PLL_MO' ) ) {
		return;
	}

	$translations = array(
		'de' => array(
			'blogname'        => 'JSDC – Gurtförderer',
			'blogdescription' => 'Schwere Förderer für Bergbau, Häfen und Schüttgut',
		),
		'ru' => array(
			'blogname'        => 'JSDC – Ленточные конвейеры',
			'blogdescription' => 'Тяжёлые конвейеры для горнодобычи, портов и сыпучих материалов',
		),
		'zh' => array(
			'blogname'        => 'JSDC – 皮带输送系统',
			'blogdescription' => '矿山、港口与重型输送机',
		),
		'fr' => array(
			'blogname'        => 'JSDC – Systèmes de convoyeurs à bande',
			'blogdescription' => 'Convoyeurs lourds pour mines, ports et manutention en vrac',
		),
		'es' => array(
			'blogname'        => 'JSDC – Transportadores de banda',
			'blogdescription' => 'Transportadores pesados para minería, puertos y manejo de materiales a granel',
		),
		'ar' => array(
			'blogname'        => 'JSDC – أنظمة السيور الناقلة',
			'blogdescription' => 'سيور ناقلة ثقيلة للتعدين والموانئ ومناولة المواد السائبة',
		),
	);

	$languages = PLL()->model->get_languages_list();

	foreach ( (array) $languages as $language ) {
		if ( ! isset( $translations[ $language->slug ] ) ) {
			continue;
		}

		$mo = new PLL_MO();
		$mo->import_from_db( $language );

		foreach ( $translations[ $language->slug ] as $string => $value ) {
			$original = get_option( $string );

			if ( '' === $original ) {
				continue;
			}

			$mo->add_entry( $mo->make_entry( $original, $value ) );
		}

		$mo->export_to_db( $language );
	}
}

/**
 * Set the static front page and page ID options.
 *
 * @param array<string, array<string, int>> $page_ids Page IDs by language.
 */
function jsxn_bootstrap_settings( $page_ids ) {
	if ( isset( $page_ids['en']['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['en']['home'] );
	}

	update_option( 'blogname', 'JSDC – Belt Conveyor Systems' );
	update_option( 'blogdescription', 'Heavy-Duty Conveyors for Mining, Ports & Bulk Material Handling' );
	jsxn_bootstrap_site_identity_translations();

	foreach ( array( 'about', 'insights', 'contact', 'support' ) as $key ) {
		if ( isset( $page_ids['en'][ $key ] ) ) {
			update_option( 'jsxn_' . $key . '_page_id', $page_ids['en'][ $key ] );
		}
	}

	flush_rewrite_rules();
}
