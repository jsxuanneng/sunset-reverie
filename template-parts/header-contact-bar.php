<?php
/**
 * Header top bar with configurable social media links.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$social_networks = jsxn_social_networks();
?>
<div class="site-topbar" aria-label="<?php esc_attr_e( 'Social media', 'jiangsu-xuanneng' ); ?>">
	<div class="home-container site-topbar__inner">
		<span class="site-topbar__tagline"><?php esc_html_e( 'Belt conveyor solutions worldwide', 'jiangsu-xuanneng' ); ?></span>
		<div class="site-topbar__socials">
			<?php foreach ( $social_networks as $network => $data ) : ?>
				<?php $url = trim( (string) get_option( 'jsxn_social_' . $network, '' ) ); ?>
				<?php if ( ! $url ) : ?>
					<?php continue; ?>
				<?php endif; ?>
				<a class="site-topbar__social site-topbar__social--<?php echo esc_attr( $network ); ?>" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $data['label'] ); ?>" aria-label="<?php echo esc_attr( $data['label'] ); ?>">
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
						<path d="<?php echo esc_attr( $data['path'] ); ?>"/>
					</svg>
					<span class="site-topbar__social-label"><?php echo esc_html( $data['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</div>
