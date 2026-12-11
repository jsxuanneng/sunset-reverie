<?php
/**
 * Header top bar with configurable social media links.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$social_networks   = jsxn_social_networks();
$contact_phone     = jsxn_contact_phone();
$contact_phone_url = jsxn_contact_phone_url();
$contact_email     = jsxn_contact_email();
$contact_email_url = jsxn_contact_email_url();
?>
<div class="site-topbar" aria-label="<?php esc_attr_e( 'Contact and social media', 'jiangsu-xuanneng' ); ?>">
	<div class="home-container site-topbar__inner">
		<div class="site-topbar__start">
			<span class="site-topbar__tagline"><?php esc_html_e( 'Belt conveyor solutions worldwide', 'jiangsu-xuanneng' ); ?></span>
			<div class="site-topbar__links">
				<?php if ( $contact_phone_url ) : ?>
					<a class="site-topbar__link site-topbar__link--phone" href="<?php echo esc_url( $contact_phone_url ); ?>" aria-label="<?php echo esc_attr( $contact_phone ); ?>">
						<span class="site-topbar__label"><?php esc_html_e( 'Phone', 'jiangsu-xuanneng' ); ?></span>
						<span class="site-topbar__value"><?php echo esc_html( $contact_phone ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $contact_email_url ) : ?>
					<a class="site-topbar__link site-topbar__link--email" href="<?php echo esc_url( $contact_email_url ); ?>" aria-label="<?php echo esc_attr( $contact_email ); ?>">
						<span class="site-topbar__label"><?php esc_html_e( 'Email', 'jiangsu-xuanneng' ); ?></span>
						<span class="site-topbar__value"><?php echo esc_html( $contact_email ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
		<div class="site-topbar__socials">
			<?php foreach ( $social_networks as $network => $data ) : ?>
				<?php $url = trim( (string) get_option( 'jsxn_social_' . $network, '' ) ); ?>
				<?php if ( ! $url ) : ?>
					<?php continue; ?>
				<?php endif; ?>
				<a class="site-topbar__social site-topbar__social--<?php echo esc_attr( $network ); ?>" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $data['label'] ); ?>" aria-label="<?php echo esc_attr( $data['label'] ); ?>">
					<?php jsxn_social_icon( $data ); ?>
					<span class="site-topbar__social-label"><?php echo esc_html( $data['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</div>
