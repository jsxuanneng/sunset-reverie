<?php
/**
 * Front page SEO title and description.
 *
 * Rank Math derives the home title from the static page title (Home),
 * which is too generic. Provide localized, descriptive titles instead.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Localized front-page SEO copy.
 *
 * @return array<string, array<string, string>>
 */
function jsxn_home_seo_copy() {
	return array(
		'en' => array(
			'title'       => 'JSDC | Bulk Material Handling: Conveyors, Silos & Ship Loaders',
			'description' => 'JSDC designs and manufactures belt conveyors, stacker conveyors, ship loaders, industrial silos, idlers and pulleys for mining, ports and bulk material projects worldwide.',
		),
		'de' => array(
			'title'       => 'JSDC | Schüttguttechnik: Förderer, Silos & Schiffsbelader',
			'description' => 'JSDC entwickelt und fertigt Gurtförderer, Stapelförderer, Schiffsbelader, Schüttgutsilos, Rollen und Trommeln für Bergbau, Häfen und Schüttgutprojekte weltweit.',
		),
		'ru' => array(
			'title'       => 'JSDC | Конвейеры, силосы и судопогрузчики для сыпучих материалов',
			'description' => 'JSDC проектирует и производит ленточные и штабелирующие конвейеры, судопогрузчики, промышленные силосы, ролики и барабаны для горнодобычи, портов и сыпучих материалов.',
		),
		'zh' => array(
			'title'       => 'JSDC 江苏炫能 | 散料输送设备：输送机、堆垛机、装船机与筒仓',
			'description' => '江苏炫能 JSDC 设计制造带式输送机、堆垛输送机、装船机、工业筒仓、托辊和滚筒，服务矿山、港口、砂石骨料及散料处理项目。',
		),
		'fr' => array(
			'title'       => 'JSDC | Convoyeurs, silos et chargeurs de navires pour vrac',
			'description' => 'JSDC conçoit et fabrique convoyeurs à bande, convoyeurs empileurs, chargeurs de navires, silos industriels, rouleaux et tambours pour mines, ports et manutention en vrac.',
		),
		'es' => array(
			'title'       => 'JSDC | Transportadores, silos y cargadores de barcos para graneles',
			'description' => 'JSDC diseña y fabrica transportadores de banda, apiladores, cargadores de barcos, silos industriales, rodillos y poleas para minería, puertos y proyectos de graneles.',
		),
		'ar' => array(
			'title'       => 'JSDC | سيور ناقلة وصوامع ومحملات سفن لمناولة المواد السائبة',
			'description' => 'تصمم JSDC وتصنع السيور الناقلة وناقلات التكديس ومحملات السفن والصوامع الصناعية والبكرات والطنابير لمشروعات التعدين والموانئ ومناولة المواد السائبة.',
		),
	);
}

/**
 * Get the SEO copy for the current language.
 *
 * @return array<string, string>
 */
function jsxn_home_seo_current() {
	$copy = jsxn_home_seo_copy();
	$lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'en';

	if ( ! $lang || ! isset( $copy[ $lang ] ) ) {
		$lang = 'en';
	}

	$copy = $copy[ $lang ];

	// ACF values take priority so keywords can be edited in wp-admin.
	if ( function_exists( 'jsxn_get_home_field' ) ) {
		$custom_title = jsxn_get_home_field( 'seo_title' );
		$custom_desc  = jsxn_get_home_field( 'seo_description' );

		if ( is_string( $custom_title ) && '' !== trim( $custom_title ) ) {
			$copy['title'] = $custom_title;
		}

		if ( is_string( $custom_desc ) && '' !== trim( $custom_desc ) ) {
			$copy['description'] = $custom_desc;
		}
	}

	return $copy;
}

/**
 * Apply the home title before WordPress builds the document title.
 *
 * @param string $title Incoming title.
 * @return string
 */
function jsxn_home_document_title( $title ) {
	if ( ! is_front_page() ) {
		return $title;
	}

	$copy = jsxn_home_seo_current();

	return $copy['title'];
}
add_filter( 'pre_get_document_title', 'jsxn_home_document_title', 999 );

/**
 * Apply the home title through Rank Math's own filter.
 *
 * @param string $title Rank Math title.
 * @return string
 */
function jsxn_home_rank_math_title( $title ) {
	if ( ! is_front_page() ) {
		return $title;
	}

	$copy = jsxn_home_seo_current();

	return $copy['title'];
}
add_filter( 'rank_math/frontend/title', 'jsxn_home_rank_math_title', 999 );

/**
 * Apply the home description through Rank Math.
 *
 * @param string $description Rank Math description.
 * @return string
 */
function jsxn_home_rank_math_description( $description ) {
	if ( ! is_front_page() ) {
		return $description;
	}

	$copy = jsxn_home_seo_current();

	return $copy['description'];
}
add_filter( 'rank_math/frontend/description', 'jsxn_home_rank_math_description', 999 );
