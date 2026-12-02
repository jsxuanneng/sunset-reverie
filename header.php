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
				<?php
				$logo_id = (int) get_theme_mod( 'custom_logo' );

				if ( $logo_id ) {
					$logo_alt = get_post_meta( $logo_id, '_wp_attachment_image_alt', true );
					?>
					<a class="custom-logo-link" href="<?php echo esc_url( jsxn_home_url() ); ?>" rel="home">
						<?php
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
						?>
					</a>
					<?php
				} else {
					?>
					<p class="site-title">
						<a href="<?php echo esc_url( jsxn_home_url() ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</p>
					<?php
				}
				?>
				<span class="site-branding__divider" aria-hidden="true"></span>
				<div class="site-branding__text">
					<span class="site-branding__line"><?php esc_html_e( 'Jiangsu Xuanneng', 'jiangsu-xuanneng' ); ?></span>
					<span class="site-branding__line site-branding__line--muted"><?php esc_html_e( 'Conveyor Belt Co.', 'jiangsu-xuanneng' ); ?></span>
				</div>
			</div>

			<div class="site-header__tools">
				<?php if ( has_nav_menu( 'menu-1' ) ) : ?>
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
				<?php endif; ?>

				<?php jsxn_language_switcher(); ?>

				<a class="button site-header__cta" href="<?php echo esc_url( jsxn_home_url() . '#contact' ); ?>">
					<?php esc_html_e( 'Get a Quote', 'jiangsu-xuanneng' ); ?>
				</a>
			</div>
		</div>
	</header>
