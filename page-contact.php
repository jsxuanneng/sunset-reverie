<?php
/**
 * Contact page with the Fluent Forms inquiry form.
 *
 * Template Name: Contact
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_hero_image = jsxn_get_page_image_url( 'hero_image', 'jsxn_contact_hero_image' );
$contact_hero_style = $contact_hero_image
	? sprintf( ' style="%s"', esc_attr( sprintf( '--contact-hero-image: url(%s);', $contact_hero_image ) ) )
	: '';

$contact_hero_title = jsxn_page_field( 'hero_title', __( 'Tell us what you need to move.', 'jiangsu-xuanneng' ) );
$contact_hero_lead  = jsxn_page_field( 'hero_lead', __( 'Share your material, capacity and site conditions. We will recommend a suitable conveying system and prepare a quotation.', 'jiangsu-xuanneng' ) );
$checklist_title    = jsxn_page_field( 'checklist_title', __( 'What to include', 'jiangsu-xuanneng' ) );
$checklist_default  = array(
	array( 'item' => __( 'Material type and bulk density', 'jiangsu-xuanneng' ) ),
	array( 'item' => __( 'Required capacity in t/h', 'jiangsu-xuanneng' ) ),
	array( 'item' => __( 'Conveying distance and incline', 'jiangsu-xuanneng' ) ),
	array( 'item' => __( 'Site layout and discharge points', 'jiangsu-xuanneng' ) ),
);
$checklist          = jsxn_page_repeater( 'checklist', $checklist_default );
$delivery_title     = jsxn_page_field( 'delivery_title', __( 'Where we deliver', 'jiangsu-xuanneng' ) );
$delivery_text      = jsxn_page_field( 'delivery_text', __( 'Engineered and manufactured in Wuxi, China. Serving mining, port and bulk material projects worldwide.', 'jiangsu-xuanneng' ) );
$contact_note       = jsxn_page_field( 'note', __( 'Our engineers review every inquiry before preparing a solution. The more site detail you share, the faster we can size the conveyor.', 'jiangsu-xuanneng' ) );
$privacy_note       = jsxn_page_field( 'form_privacy_text', __( 'By submitting this form you agree that we may use your details to respond to your inquiry. See our', 'jiangsu-xuanneng' ) );
$direct_title       = jsxn_page_field( 'direct_contact_title', __( 'Talk to us directly', 'jiangsu-xuanneng' ) );
$terms_title        = jsxn_page_field( 'terms_title', __( 'Commercial terms', 'jiangsu-xuanneng' ) );
$trade_terms        = jsxn_page_field( 'trade_terms', 'FOB / CIF / CFR / EXW' );
$trade_terms        = jsxn_trade_terms_with_exw( $trade_terms );
$payment_terms      = jsxn_page_field( 'payment_terms', __( 'T/T, confirmed per project', 'jiangsu-xuanneng' ) );
$lead_time_terms    = jsxn_page_field( 'lead_time_terms', __( 'Confirmed after engineering review', 'jiangsu-xuanneng' ) );
$warranty_terms     = jsxn_page_field( 'warranty_terms', __( 'Warranty and spare parts plan provided with the quotation', 'jiangsu-xuanneng' ) );
$contact_email      = jsxn_contact_email();
$contact_phone      = jsxn_contact_phone();

get_header();
?>

	<main id="primary" class="site-main contact-main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<section class="contact-hero"<?php echo $contact_hero_style; ?>>
				<div class="home-container">
					<h1><?php echo esc_html( $contact_hero_title ); ?></h1>
					<p class="contact-hero__lead"><?php echo esc_html( $contact_hero_lead ); ?></p>
				</div>
			</section>

			<section class="contact-body">
				<div class="home-container contact-grid">
					<div class="contact-form-card" id="inquiry-form">
						<?php if ( function_exists( 'jsxn_drawings_strings' ) ) : ?>
							<?php $drawings_strings = jsxn_drawings_strings(); ?>
							<div
								class="contact-upload"
								data-jsxn-upload
								data-endpoint="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
								data-action="jsxn_upload_drawings"
								data-nonce="<?php echo esc_attr( wp_create_nonce( 'jsxn_drawings' ) ); ?>"
								data-max-files="<?php echo esc_attr( JSXN_DRAWINGS_MAX_FILES ); ?>"
								data-max-bytes="<?php echo esc_attr( JSXN_DRAWINGS_MAX_BYTES ); ?>"
								data-msg-uploading="<?php echo esc_attr( $drawings_strings['uploading'] ); ?>"
								data-msg-uploaded="<?php echo esc_attr( $drawings_strings['uploaded'] ); ?>"
								data-msg-type="<?php echo esc_attr( $drawings_strings['error_type'] ); ?>"
								data-msg-size="<?php echo esc_attr( $drawings_strings['error_size'] ); ?>"
								data-msg-count="<?php echo esc_attr( $drawings_strings['error_count'] ); ?>"
								data-msg-failed="<?php echo esc_attr( $drawings_strings['error_failed'] ); ?>"
							>
								<p class="contact-upload__title"><?php echo esc_html( $drawings_strings['title'] ); ?></p>
								<label class="contact-upload__control">
									<input class="jsxn-drawings__input" type="file" name="drawings[]" accept=".pdf,.jpg,.jpeg,.png,.zip,.dwg,.dxf,.step,.stp,.iges,.igs,.stl,.sldprt,.sldasm,.slddrw,.ipt,.iam,.idw" multiple>
									<span class="jsxn-drawings__button"><?php echo esc_html( $drawings_strings['button'] ); ?></span>
								</label>
								<p class="contact-upload__help"><?php echo esc_html( $drawings_strings['help'] ); ?></p>
								<p class="jsxn-drawings__status" role="status" aria-live="polite"></p>
							</div>
						<?php endif; ?>
						<?php the_content(); ?>
						<p class="contact-form-note">
							<?php echo esc_html( $privacy_note ); ?>
							<a href="<?php echo esc_url( jsxn_legal_page_url( 'privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'jiangsu-xuanneng' ); ?></a>.
						</p>
					</div>

					<aside class="contact-aside">
						<div class="contact-aside__block contact-aside__block--direct">
							<h2><?php echo esc_html( $direct_title ); ?></h2>
							<ul class="contact-direct-list">
								<?php $contact_whatsapp = jsxn_whatsapp_url( __( 'Hello, I would like a quote for a conveyor system.', 'jiangsu-xuanneng' ) ); ?>
								<?php if ( $contact_whatsapp ) : ?>
									<li><a class="contact-direct-link--primary" href="<?php echo esc_url( $contact_whatsapp ); ?>" rel="noopener" target="_blank">WhatsApp</a></li>
								<?php endif; ?>
								<li><a href="<?php echo esc_url( jsxn_contact_email_url() ); ?>"><?php echo esc_html( $contact_email ); ?></a></li>
								<li><a href="<?php echo esc_url( jsxn_contact_phone_url() ); ?>"><?php echo esc_html( $contact_phone ); ?></a></li>
							</ul>
							<p class="contact-direct-response"><?php echo esc_html( jsxn_response_time() ); ?></p>
						</div>

						<div class="contact-aside__block">
							<h2><?php echo esc_html( $checklist_title ); ?></h2>
							<ul class="contact-checklist">
								<?php foreach ( $checklist as $item ) : ?>
									<li><?php echo esc_html( isset( $item['item'] ) ? $item['item'] : '' ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>

						<div class="contact-aside__block">
							<h2><?php echo esc_html( $delivery_title ); ?></h2>
							<p><?php echo esc_html( $delivery_text ); ?></p>
						</div>

						<div class="contact-aside__block">
							<h2><?php echo esc_html( $terms_title ); ?></h2>
							<dl class="contact-terms">
								<div><dt><?php esc_html_e( 'Trade terms', 'jiangsu-xuanneng' ); ?></dt><dd><?php echo esc_html( $trade_terms ); ?></dd></div>
								<div><dt><?php esc_html_e( 'Payment', 'jiangsu-xuanneng' ); ?></dt><dd><?php echo esc_html( $payment_terms ); ?></dd></div>
								<div><dt><?php esc_html_e( 'Lead time', 'jiangsu-xuanneng' ); ?></dt><dd><?php echo esc_html( $lead_time_terms ); ?></dd></div>
								<div><dt><?php esc_html_e( 'Warranty & spares', 'jiangsu-xuanneng' ); ?></dt><dd><?php echo esc_html( $warranty_terms ); ?></dd></div>
							</dl>
						</div>

						<div class="contact-aside__note">
							<p><?php echo esc_html( $contact_note ); ?></p>
						</div>
					</aside>
				</div>
			</section>
			<?php
		endwhile;
		?>
	</main>

<?php
get_footer();
