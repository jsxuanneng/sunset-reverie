<?php
/**
 * Template Name: Home
 *
 * Marks the static Home page so ACF fields are attached to it.
 * The actual front page markup lives in front-page.php.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>

<?php
get_footer();
