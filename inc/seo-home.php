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
			'title'       => 'JSDC | Belt Conveyor Systems for Mining, Ports & Bulk Material',
			'description' => 'JSDC designs and manufactures heavy-duty belt conveyor systems, idlers, pulleys and bulk handling equipment for mining, ports and quarry projects worldwide.',
		),
		'de' => array(
			'title'       => 'JSDC | Gurtförderer für Bergbau, Häfen und Schüttgut',
			'description' => 'JSDC entwickelt und fertigt Gurtförderer, Rollen, Trommeln und Schüttgut-Equipment für Bergbau, Häfen und Steinbrüche weltweit.',
		),
		'ru' => array(
			'title'       => 'JSDC | Ленточные конвейеры для горнодобычи, портов и сыпучих материалов',
			'description' => 'JSDC проектирует и производит ленточные конвейеры, ролики, барабаны и оборудование для сыпучих материалов для горнодобычи, портов и карьеров.',
		),
		'zh' => array(
			'title'       => 'JSDC 江苏炫能 | 矿山、港口与皮带输送系统',
			'description' => '江苏炫能 JSDC 专业设计制造重型皮带输送系统、托辊、滚筒及输送设备，服务矿山、港口与砂石骨料项目。',
		),
		'fr' => array(
			'title'       => 'JSDC | Convoyeurs à bande pour mines, ports et vrac',
			'description' => 'JSDC conçoit et fabrique des convoyeurs à bande robustes, des rouleaux, des tambours et des équipements de manutention pour les mines, les ports et les carrières.',
		),
		'es' => array(
			'title'       => 'JSDC | Transportadores de banda para minería, puertos y graneles',
			'description' => 'JSDC diseña y fabrica transportadores de banda, rodillos, poleas y equipos de manejo de materiales a granel para minería, puertos y canteras en todo el mundo.',
		),
		'ar' => array(
			'title'       => 'JSDC | أنظمة السيور الناقلة للتعدين والموانئ والمواد السائبة',
			'description' => 'تصمم JSDC وتصنع أنظمة سيور ناقلة ثقيلة وبكرات وطنابير ومعدات مناولة المواد السائبة لمشروعات التعدين والموانئ والمحاجر حول العالم.',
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
