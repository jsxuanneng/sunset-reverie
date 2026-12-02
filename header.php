<?php
/**
 * Site header.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'jiangsu-xuanneng' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="site-header__inner">
			<div class="site-branding">
				<p class="site-title">
					<a href="<?php echo esc_url( jsxn_home_url() ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				</p>
				<p class="site-description"><?php echo esc_html( get_bloginfo( 'description', 'display' ) ); ?></p>
			</div>

			<div class="site-header__tools">
				<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'jiangsu-xuanneng' ); ?>">
					<details class="nav-mobile">
						<summary><?php esc_html_e( 'Menu', 'jiangsu-xuanneng' ); ?></summary>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-1',
								'menu_id'        => 'primary-menu',
								'menu_class'     => 'nav-list',
								'container'      => false,
								'depth'          => 2,
							)
						);
						?>
					</details>
				</nav>

				<?php jsxn_language_switcher(); ?>
			</div>
		</div>
	</header>
