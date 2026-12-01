<?php
/**
 * 404 template.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<main id="primary" class="site-main">
		<section class="error-404 not-found">
			<h1 class="page-title"><?php esc_html_e( 'Page not found', 'jiangsu-xuanneng' ); ?></h1>
			<p><?php esc_html_e( 'The page you requested does not exist.', 'jiangsu-xuanneng' ); ?></p>
			<p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to home', 'jiangsu-xuanneng' ); ?>
				</a>
			</p>
		</section>
	</main>

<?php
get_footer();
