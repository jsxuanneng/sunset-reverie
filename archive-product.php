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
		<header class="page-header">
			<h1 class="page-title"><?php post_type_archive_title(); ?></h1>
		</header>

		<?php get_template_part( 'template-parts/product', 'loop' ); ?>
	</main>

<?php
get_footer();
