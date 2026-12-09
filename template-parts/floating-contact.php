<?php
/**
 * Fixed quick contact buttons with WhatsApp chat window.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$greeting         = __( 'Hello, I would like a quote for a conveyor system.', 'jiangsu-xuanneng' );
$phone_url        = jsxn_contact_phone_url();
$email_url        = jsxn_contact_email_url();
$whatsapp_url     = jsxn_whatsapp_url( $greeting );
$whatsapp_base    = jsxn_whatsapp_url();
$position         = function_exists( 'jsxn_floating_contact_position' ) ? jsxn_floating_contact_position() : 'right';

if ( 'hidden' === $position || ( ! $phone_url && ! $email_url && ! $whatsapp_url ) ) {
	return;
}
?>
<div class="floating-contact floating-contact--<?php echo esc_attr( $position ); ?>" aria-label="<?php esc_attr_e( 'Quick contact', 'jiangsu-xuanneng' ); ?>">
	<?php if ( $phone_url ) : ?>
		<a class="floating-contact__button floating-contact__button--phone" href="<?php echo esc_url( $phone_url ); ?>" aria-label="<?php esc_attr_e( 'Call us', 'jiangsu-xuanneng' ); ?>">
			<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
				<path d="M6.62 10.79a15.053 15.053 0 0 0 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
			</svg>
			<span class="floating-contact__label"><?php echo esc_html( jsxn_contact_phone() ); ?></span>
		</a>
	<?php endif; ?>

	<?php if ( $email_url ) : ?>
		<a class="floating-contact__button floating-contact__button--email" href="<?php echo esc_url( $email_url ); ?>" aria-label="<?php echo esc_attr( jsxn_contact_email() ); ?>">
			<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
				<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4.2-8 4.8-8-4.8V6l8 4.8L20 6v2.2Z"/>
			</svg>
			<span class="floating-contact__label"><?php echo esc_html( jsxn_contact_email() ); ?></span>
		</a>
	<?php endif; ?>

	<?php if ( $whatsapp_url ) : ?>
		<div class="floating-contact__item floating-contact__item--whatsapp">
			<a class="floating-contact__button floating-contact__button--whatsapp jsxn-chat-toggle" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp" aria-expanded="false" aria-controls="jsxn-whatsapp-chat">
				<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
					<path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2zm0 18.15c-1.54 0-3.04-.41-4.36-1.19l-.31-.18-3.11.81.83-3.03-.2-.31a8.22 8.22 0 0 1-1.27-4.4c0-4.55 3.7-8.25 8.25-8.25 2.2 0 4.27.86 5.83 2.42a8.18 8.18 0 0 1 2.42 5.83c0 4.55-3.7 8.3-8.28 8.3zm4.52-6.13c-.25-.13-1.46-.72-1.68-.8-.23-.08-.39-.13-.56.13-.16.25-.64.8-.79.97-.14.16-.29.18-.53.06-.25-.13-1.05-.39-2-1.23-.74-.45-1.24-1-1.39-1.17-.14-.16-.15-.31-.07-.45.08-.13.19-.33.29-.5.1-.16.13-.29.2-.48.06-.19.03-.35-.02-.49-.05-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.44 1.03 2.61c.13.16 1.78 2.71 4.31 3.8.6.26 1.07.42 1.44.54.6.19 1.15.17 1.58.1.48-.07 1.46-.6 1.67-1.17.2-.58.2-1.07.14-1.18-.06-.1-.23-.16-.48-.29z"/>
				</svg>
			</a>

			<div class="floating-contact__chat" id="jsxn-whatsapp-chat" data-wa-url="<?php echo esc_url( $whatsapp_base ); ?>" role="dialog" aria-label="WhatsApp">
				<div class="floating-contact__chat__head">
					<span class="floating-contact__chat__dot" aria-hidden="true"></span>
					<span>WhatsApp</span>
					<button class="floating-contact__chat__close jsxn-chat-close" type="button" aria-label="<?php esc_attr_e( 'Close', 'jiangsu-xuanneng' ); ?>">&times;</button>
				</div>
				<div class="floating-contact__chat__body jsxn-chat-body">
					<p class="floating-contact__chat__message"><?php echo esc_html( jsxn_response_time() ); ?></p>
				</div>
				<form class="floating-contact__chat__form jsxn-chat-form" data-contact-url="<?php echo esc_url( jsxn_get_contact_url() ); ?>">
					<textarea class="floating-contact__chat__input jsxn-chat-input" name="message" rows="2" placeholder="<?php esc_attr_e( 'Type a message...', 'jiangsu-xuanneng' ); ?>" aria-label="<?php esc_attr_e( 'Message', 'jiangsu-xuanneng' ); ?>"><?php echo esc_textarea( $greeting ); ?></textarea>
					<button class="floating-contact__chat__send" type="submit">
						<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
							<path d="M2.01 21 23 12 2.01 3 2 10l15 2-15 2 .01 7Z"/>
						</svg>
						<span><?php esc_html_e( 'Send message', 'jiangsu-xuanneng' ); ?></span>
					</button>
				</form>
			</div>
		</div>
	<?php endif; ?>
</div>
