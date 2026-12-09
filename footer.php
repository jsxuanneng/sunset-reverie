<?php
/**
 * Site footer.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$products_url = get_post_type_archive_link( 'product' );
$products_url = $products_url ? $products_url : jsxn_home_url() . 'products/';
$contact_url  = jsxn_get_contact_url();
$home_url     = jsxn_home_url();
$contact_email  = jsxn_contact_email();
$contact_phone  = jsxn_contact_phone();
$footer_logo_id = (int) get_theme_mod( 'custom_logo' );
$social_networks = jsxn_social_networks();

$footer_brand_description  = jsxn_footer_field( 'footer_brand_description', __( 'Engineered belt conveying systems for mining, ports, quarries and bulk material projects.', 'jiangsu-xuanneng' ) );
$footer_brand_location     = jsxn_footer_field( 'footer_brand_location', __( 'Wuxi · China', 'jiangsu-xuanneng' ) );
$footer_socials_title      = jsxn_footer_field( 'footer_socials_title', __( 'Follow JSDC', 'jiangsu-xuanneng' ) );
$footer_products_title     = jsxn_footer_field( 'footer_products_title', __( 'Products', 'jiangsu-xuanneng' ) );
$footer_products_all_label = jsxn_footer_field( 'footer_products_all_label', __( 'All Products', 'jiangsu-xuanneng' ) );
$footer_company_title      = jsxn_footer_field( 'footer_company_title', __( 'Company', 'jiangsu-xuanneng' ) );
$footer_inquiry_title      = jsxn_footer_field( 'footer_inquiry_title', __( 'General inquiry', 'jiangsu-xuanneng' ) );
$footer_response_text      = jsxn_footer_field( 'footer_inquiry_response', jsxn_response_time() );
$footer_cta_label          = jsxn_footer_field( 'footer_cta_label', __( 'Get a Quote', 'jiangsu-xuanneng' ) );
$footer_copyright          = jsxn_footer_field( 'footer_copyright', '© {year} Jiangsu Xuanneng Conveyor Belt Co.' );

$footer_product_defaults = array();
foreach ( array_slice( jsxn_hero_categories(), 0, 4 ) as $category ) {
	$footer_product_defaults[] = array(
		'label' => $category['name'],
		'url'   => $category['url'],
	);
}
$footer_product_defaults[] = array(
	'label' => $footer_products_all_label,
	'url'   => $products_url,
);
$footer_product_links = jsxn_footer_repeater( 'footer_products_links', $footer_product_defaults );

$footer_company_links = jsxn_footer_repeater(
	'footer_company_links',
	array(
		array( 'label' => __( 'Home', 'jiangsu-xuanneng' ), 'url' => $home_url ),
		array( 'label' => __( 'About', 'jiangsu-xuanneng' ), 'url' => jsxn_get_about_url() ),
		array( 'label' => __( 'Insights', 'jiangsu-xuanneng' ), 'url' => jsxn_get_insights_url() ),
		array( 'label' => __( 'Factory', 'jiangsu-xuanneng' ), 'url' => $home_url . '#why' ),
		array( 'label' => __( 'Industries', 'jiangsu-xuanneng' ), 'url' => $home_url . '#industries' ),
		array( 'label' => __( 'How we work', 'jiangsu-xuanneng' ), 'url' => $home_url . '#process' ),
		array( 'label' => __( 'Contact', 'jiangsu-xuanneng' ), 'url' => $contact_url ),
	)
);

$footer_legal_links = jsxn_footer_repeater(
	'footer_legal_links',
	array(
		array( 'label' => __( 'Privacy', 'jiangsu-xuanneng' ), 'url' => jsxn_legal_page_url( 'privacy-policy' ) ),
		array( 'label' => __( 'Terms', 'jiangsu-xuanneng' ), 'url' => jsxn_legal_page_url( 'terms' ) ),
		array( 'label' => __( 'Cookies', 'jiangsu-xuanneng' ), 'url' => jsxn_legal_page_url( 'cookie-policy' ) ),
		array( 'label' => __( 'Imprint', 'jiangsu-xuanneng' ), 'url' => jsxn_legal_page_url( 'imprint' ) ),
	)
);
?>

	<footer id="colophon" class="site-footer">
		<div class="footer-main">
			<div class="home-container footer-grid">
				<div class="footer-brand">
					<div class="footer-brand__logo">
						<?php if ( $footer_logo_id ) : ?>
							<?php
							$footer_logo_alt = (string) get_post_meta( $footer_logo_id, '_wp_attachment_image_alt', true );
							echo wp_get_attachment_image(
								$footer_logo_id,
								'full',
								false,
								array(
									'class'   => 'footer-brand__logo-image',
									'alt'     => $footer_logo_alt ? $footer_logo_alt : get_bloginfo( 'name' ),
									'loading' => 'lazy',
									'decoding' => 'async',
								)
							);
							?>
						<?php else : ?>
							<span class="footer-brand__name">JSDC</span>
						<?php endif; ?>
					</div>
					<p class="footer-brand__desc"><?php echo esc_html( $footer_brand_description ); ?></p>
					<p class="footer-brand__location"><?php echo esc_html( $footer_brand_location ); ?></p>

					<?php
					$footer_socials = array();
					foreach ( $social_networks as $network => $data ) {
						$url = trim( (string) get_option( 'jsxn_social_' . $network, '' ) );
						if ( $url ) {
							$footer_socials[ $network ] = array(
								'label' => $data['label'],
								'path'  => $data['path'],
								'url'   => $url,
							);
						}
					}
					?>
					<?php if ( $footer_socials ) : ?>
						<div class="footer-socials">
							<span class="footer-socials__title"><?php echo esc_html( $footer_socials_title ); ?></span>
							<div class="footer-socials__links">
								<?php foreach ( $footer_socials as $network => $data ) : ?>
									<a class="footer-socials__link footer-socials__link--<?php echo esc_attr( $network ); ?>" href="<?php echo esc_url( $data['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $data['label'] ); ?>">
										<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
											<path d="<?php echo esc_attr( $data['path'] ); ?>"/>
										</svg>
										<span><?php echo esc_html( $data['label'] ); ?></span>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<div class="footer-column">
					<h2 class="footer-title"><?php echo esc_html( $footer_products_title ); ?></h2>
					<ul class="footer-list">
						<?php foreach ( $footer_product_links as $link ) : ?>
							<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="footer-column">
					<h2 class="footer-title"><?php echo esc_html( $footer_company_title ); ?></h2>
					<ul class="footer-list">
						<?php foreach ( $footer_company_links as $link ) : ?>
							<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="footer-column footer-column--contact">
					<h2 class="footer-title"><?php echo esc_html( $footer_inquiry_title ); ?></h2>
					<ul class="footer-list footer-contact">
						<li><a href="<?php echo esc_url( jsxn_contact_email_url() ); ?>"><?php echo esc_html( $contact_email ); ?></a></li>
						<li><a href="<?php echo esc_url( jsxn_contact_phone_url() ); ?>"><?php echo esc_html( $contact_phone ); ?></a></li>
						<?php $whatsapp_url = jsxn_whatsapp_url( __( 'Hello, I would like a quote for a conveyor system.', 'jiangsu-xuanneng' ) ); ?>
						<?php if ( $whatsapp_url ) : ?>
							<li><a href="<?php echo esc_url( $whatsapp_url ); ?>" rel="noopener" target="_blank">WhatsApp</a></li>
						<?php endif; ?>
						<li class="footer-response"><?php echo esc_html( $footer_response_text ); ?></li>
					</ul>
					<a class="button footer-cta" href="<?php echo esc_url( $contact_url ); ?>">
						<?php echo esc_html( $footer_cta_label ); ?>
					</a>
				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<div class="home-container footer-bottom__inner">
				<span><?php echo esc_html( str_replace( '{year}', gmdate( 'Y' ), $footer_copyright ) ); ?></span>
				<span class="footer-legal">
					<?php foreach ( $footer_legal_links as $link ) : ?>
						<a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a>
					<?php endforeach; ?>
				</span>
			</div>
		</div>
	</footer>

	<?php if ( ! is_page_template( 'page-contact.php' ) ) : ?>
		<?php $mobile_whatsapp = jsxn_whatsapp_url( __( 'Hello, I would like a quote for a conveyor system.', 'jiangsu-xuanneng' ) ); ?>
		<div class="mobile-cta-bar" aria-label="<?php esc_attr_e( 'Quick inquiry', 'jiangsu-xuanneng' ); ?>">
			<a class="mobile-cta-bar__quote" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Get a Quote', 'jiangsu-xuanneng' ); ?></a>
			<?php if ( $mobile_whatsapp ) : ?>
				<a class="mobile-cta-bar__chat" href="<?php echo esc_url( $mobile_whatsapp ); ?>" rel="noopener" target="_blank">WhatsApp</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>

<?php get_template_part( 'template-parts/floating-contact' ); ?>

<?php wp_footer(); ?>
</body>
</html>
