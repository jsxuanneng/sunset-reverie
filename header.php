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

<body <?php body_class( is_front_page() ? 'jsxn-header-overlay' : '' ); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'jiangsu-xuanneng' ); ?></a>

	<?php get_template_part( 'template-parts/header', 'contact-bar' ); ?>

	<header id="masthead" class="site-header">
		<div class="site-header__inner">
			<div class="site-branding">
				<a class="site-branding__link" href="<?php echo esc_url( jsxn_home_url() ); ?>" rel="home" aria-label="<?php esc_attr_e( 'Home', 'jiangsu-xuanneng' ); ?>">
					<?php
					$logo_id = (int) get_theme_mod( 'custom_logo' );

					if ( $logo_id ) {
						$logo_alt = get_post_meta( $logo_id, '_wp_attachment_image_alt', true );
						echo wp_get_attachment_image(
							$logo_id,
							'full',
							false,
							array(
								'class'         => 'custom-logo',
								'alt'           => $logo_alt ? $logo_alt : get_bloginfo( 'name' ),
								'decoding'      => 'async',
								'loading'       => 'eager',
								'fetchpriority' => 'auto',
							)
						);
					} else {
						?>
						<span class="site-title"><?php bloginfo( 'name' ); ?></span>
						<?php
					}
					?>
					<span class="site-branding__divider" aria-hidden="true"></span>
					<span class="site-branding__text">
						<span class="site-branding__line"><?php esc_html_e( 'Jiangsu Xuanneng', 'jiangsu-xuanneng' ); ?></span>
						<span class="site-branding__line site-branding__line--muted"><?php esc_html_e( 'Conveyor Belt Co.', 'jiangsu-xuanneng' ); ?></span>
					</span>
				</a>
			</div>

			<div class="site-header__tools">
				<?php if ( has_nav_menu( 'menu-1' ) ) : ?>
					<nav class="main-navigation main-navigation--desktop" aria-label="<?php esc_attr_e( 'Primary Menu', 'jiangsu-xuanneng' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-1',
								'menu_id'        => 'primary-menu',
								'menu_class'     => 'nav-list nav-list--desktop',
								'container'      => false,
								'depth'          => 2,
								'walker'         => new JSXN_Nav_Menu_Walker(),
							)
						);
						?>
					</nav>

					<nav id="site-navigation" class="main-navigation main-navigation--mobile" aria-label="<?php esc_attr_e( 'Primary Menu', 'jiangsu-xuanneng' ); ?>">
						<details class="nav-mobile">
							<summary class="nav-mobile__toggle">
								<span class="nav-mobile__icon" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'jiangsu-xuanneng' ); ?></span>
							</summary>
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'menu-1',
									'menu_id'        => 'primary-menu-mobile',
									'menu_class'     => 'nav-list nav-list--mobile',
									'container'      => false,
									'depth'          => 2,
									'walker'         => new JSXN_Nav_Menu_Walker(),

								)
							);
							?>
						</details>
					</nav>
				<?php endif; ?>

				<details class="site-search">
					<summary class="site-search__toggle">
						<span class="site-search__icon" aria-hidden="true"></span>
						<span class="screen-reader-text"><?php esc_html_e( 'Search', 'jiangsu-xuanneng' ); ?></span>
					</summary>
					<div class="site-search__panel">
						<?php jsxn_search_form(); ?>
					</div>
				</details>

				<?php jsxn_language_switcher(); ?>

				<a class="button site-header__cta" href="<?php echo esc_url( jsxn_get_contact_url() ); ?>">
					<?php esc_html_e( 'Get a Quote', 'jiangsu-xuanneng' ); ?>
				</a>
			</div>
		</div>
	</header>
