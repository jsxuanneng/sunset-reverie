<?php
/**
 * Configurable analytics and per-language WhatsApp numbers.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jsxn_analytics_options' ) ) {
	/**
	 * Available analytics and contact options.
	 *
	 * @return array<string,string>
	 */
	function jsxn_analytics_options() {
		return array(
			'jsxn_contact_email' => __( 'Public inquiry email', 'jiangsu-xuanneng' ),
			'jsxn_contact_phone' => __( 'Public phone number', 'jiangsu-xuanneng' ),
			'jsxn_ga4_id'        => __( 'GA4 Measurement ID', 'jiangsu-xuanneng' ),
			'jsxn_clarity_id'    => __( 'Microsoft Clarity Project ID', 'jiangsu-xuanneng' ),
			'jsxn_whatsapp_en'   => __( 'WhatsApp number — English', 'jiangsu-xuanneng' ),
			'jsxn_whatsapp_de'   => __( 'WhatsApp number — Deutsch', 'jiangsu-xuanneng' ),
			'jsxn_whatsapp_ru'   => __( 'WhatsApp number — Русский', 'jiangsu-xuanneng' ),
			'jsxn_whatsapp_zh'   => __( 'WhatsApp number — 中文', 'jiangsu-xuanneng' ),
			'jsxn_social_facebook'  => __( 'Facebook URL', 'jiangsu-xuanneng' ),
			'jsxn_social_instagram' => __( 'Instagram URL', 'jiangsu-xuanneng' ),
			'jsxn_social_tiktok'    => __( 'TikTok URL', 'jiangsu-xuanneng' ),
			'jsxn_social_youtube'   => __( 'YouTube URL', 'jiangsu-xuanneng' ),
			'jsxn_social_linkedin'  => __( 'LinkedIn URL', 'jiangsu-xuanneng' ),
		);
	}
}

add_action( 'admin_menu', 'jsxn_analytics_admin_menu' );
/**
 * Register the settings page.
 */
function jsxn_analytics_admin_menu() {
	add_options_page(
		__( 'Conversion & Contact', 'jiangsu-xuanneng' ),
		__( 'Conversion & Contact', 'jiangsu-xuanneng' ),
		'manage_options',
		'jsxn-conversion-tracking',
		'jsxn_analytics_settings_page'
	);
}

/**
 * Redirect the legacy settings page before any admin output is sent.
 */
function jsxn_analytics_legacy_redirect() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ! isset( $_GET['page'] ) || 'jsxn-conversion-tracking' !== sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
		return;
	}

	wp_safe_redirect( admin_url( 'admin.php?page=jsxn-theme-settings&tab=general' ) );
	exit;
}
add_action( 'admin_init', 'jsxn_analytics_legacy_redirect' );

/**
 * Fallback content for the legacy settings page if reached after output started.
 */
function jsxn_analytics_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$url = admin_url( 'admin.php?page=jsxn-theme-settings&tab=general' );

	echo '<div class="wrap">';
	echo '<h1>' . esc_html__( 'Conversion & Contact', 'jiangsu-xuanneng' ) . '</h1>';
	echo '<p><a href="' . esc_url( $url ) . '">' . esc_html__( 'Continue to Theme Settings → Contact & Tracking', 'jiangsu-xuanneng' ) . '</a></p>';
	echo '</div>';
}

add_action( 'wp_head', 'jsxn_analytics_head', 1 );
/**
 * Output GA4 and Clarity snippets when configured.
 */
function jsxn_analytics_head() {
	$ga4_id     = trim( (string) get_option( 'jsxn_ga4_id', '' ) );
	$clarity_id = trim( (string) get_option( 'jsxn_clarity_id', '' ) );

	if ( $ga4_id ) {
		$language = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'en';
		?>
		<script async src="<?php echo esc_url( 'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $ga4_id ) ); ?>"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', <?php echo wp_json_encode( $ga4_id ); ?>, {language: <?php echo wp_json_encode( $language ); ?>});
		</script>
		<?php
	}

	if ( $clarity_id ) {
		?>
		<script type="text/javascript">
			window.clarity=function(){(window.clarity.q=window.clarity.q||[]).push(arguments)};
			clarity('set', <?php echo wp_json_encode( $clarity_id ); ?>);
			clarity('start');
		</script>
		<script async src="https://www.clarity.ms/tag/<?php echo esc_attr( rawurlencode( $clarity_id ) ); ?>"></script>
		<?php
	}
}

add_action( 'wp_enqueue_scripts', 'jsxn_analytics_scripts' );
/**
 * Enqueue conversion event tracking.
 */
function jsxn_analytics_scripts() {
	$ga4_id = trim( (string) get_option( 'jsxn_ga4_id', '' ) );

	if ( ! $ga4_id ) {
		return;
	}

	wp_enqueue_script(
		'jsxn-conversion-events',
		get_template_directory_uri() . '/assets/js/conversion-events.js',
		array(),
		JSXN_THEME_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'jsxn-conversion-events',
		'jsxnAnalytics',
		array(
			'language' => function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'en',
		)
	);
}
