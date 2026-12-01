<?php
/**
 * Product CPT and taxonomy.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'jsxn_register_product_cpt' );
/**
 * Register product post type and product category taxonomy.
 */
function jsxn_register_product_cpt() {
	register_post_type(
		'product',
		array(
			'labels'       => array(
				'name'          => __( 'Products', 'jiangsu-xuanneng' ),
				'singular_name' => __( 'Product', 'jiangsu-xuanneng' ),
				'add_new_item'  => __( 'Add New Product', 'jiangsu-xuanneng' ),
				'edit_item'     => __( 'Edit Product', 'jiangsu-xuanneng' ),
				'all_items'     => __( 'All Products', 'jiangsu-xuanneng' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array(
				'slug'       => 'products',
				'with_front' => false,
			),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-products',
		)
	);

	register_taxonomy(
		'product_cat',
		'product',
		array(
			'labels'       => array(
				'name'          => __( 'Product Categories', 'jiangsu-xuanneng' ),
				'singular_name' => __( 'Product Category', 'jiangsu-xuanneng' ),
			),
			'hierarchical' => true,
			'public'       => true,
			'rewrite'      => array(
				'slug'       => 'product-category',
				'with_front' => false,
			),
			'show_in_rest' => true,
		)
	);
}

add_action( 'init', 'jsxn_flush_rewrite_rules_once', 20 );
/**
 * Flush rewrite rules once after the CPT is introduced.
 */
function jsxn_flush_rewrite_rules_once() {
	if ( get_option( 'jsxn_rewrite_flushed' ) ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'jsxn_rewrite_flushed', 1 );
}
