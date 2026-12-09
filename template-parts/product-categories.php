<?php
/**
 * Hierarchical product category navigation for the archive sidebar.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tree            = function_exists( 'jsxn_product_category_tree' ) ? jsxn_product_category_tree() : array();
$products_url    = get_post_type_archive_link( 'product' ) ?: home_url( '/products/' );
$current_term_id = is_tax( 'product_cat' ) ? (int) get_queried_object_id() : 0;

if ( ! $tree ) {
	return;
}
?>
<nav class="product-category-nav" aria-label="<?php esc_attr_e( 'Product categories', 'jiangsu-xuanneng' ); ?>">
	<h2 class="product-category-nav__title"><?php esc_html_e( 'Product categories', 'jiangsu-xuanneng' ); ?></h2>
	<ul class="product-tree">
		<li class="product-tree__item">
			<a class="product-tree__link<?php echo $current_term_id ? '' : ' is-current'; ?>" href="<?php echo esc_url( $products_url ); ?>"><?php esc_html_e( 'All Products', 'jiangsu-xuanneng' ); ?></a>
		</li>
		<?php
		$render_nodes = function ( $nodes ) use ( &$render_nodes ) {
			foreach ( $nodes as $node ) {
				$classes = 'product-tree__link';
				if ( ! empty( $node['current'] ) ) {
					$classes .= ' is-current';
				} elseif ( ! empty( $node['ancestor'] ) ) {
					$classes .= ' is-ancestor';
				}
				?>
				<li class="product-tree__item">
					<a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( $node['url'] ); ?>"<?php echo ! empty( $node['current'] ) ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $node['name'] ); ?>
					</a>
					<?php if ( ! empty( $node['children'] ) ) : ?>
						<ul class="product-tree__children">
							<?php $render_nodes( $node['children'] ); ?>
						</ul>
					<?php endif; ?>
				</li>
				<?php
			}
		};
		$render_nodes( $tree );
		?>
	</ul>
</nav>
