<?php
/**
 * Product archive.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<main id="primary" class="site-main">
		<?php jsxn_breadcrumb(); ?>

		<header class="page-header">
			<h1 class="page-title"><?php post_type_archive_title(); ?></h1>
		</header>

		<div class="product-archive-layout">
			<aside class="product-archive-sidebar">
				<?php get_template_part( 'template-parts/product', 'categories' ); ?>
			</aside>
			<div class="product-archive-content">
				<?php get_template_part( 'template-parts/product', 'loop' ); ?>
			</div>
		</div>
	</main>

<?php
get_footer();
