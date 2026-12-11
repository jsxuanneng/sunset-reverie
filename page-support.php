<?php
/**
 * Technical support page.
 *
 * Template Name: Support
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$support_hero_image = jsxn_get_page_image_url( 'hero_image', '' );
$support_hero_style = $support_hero_image
	? sprintf( ' style="%s"', esc_attr( sprintf( '--contact-hero-image: url(%s);', $support_hero_image ) ) )
	: '';

$hero_title = jsxn_page_field( 'hero_title', __( 'Technical support that keeps conveyors running.', 'jiangsu-xuanneng' ) );
$hero_lead  = jsxn_page_field( 'hero_lead', __( 'From commissioning to spare parts and troubleshooting, our engineers support your conveyor system throughout its service life.', 'jiangsu-xuanneng' ) );

$services_title = jsxn_page_field( 'services_title', __( 'Support services', 'jiangsu-xuanneng' ) );
$services_lead  = jsxn_page_field( 'services_lead', __( 'Practical help at every stage, delivered by the same team that designed and built your system.', 'jiangsu-xuanneng' ) );
$services_default = array(
	array( 'title' => __( 'Installation & commissioning', 'jiangsu-xuanneng' ), 'text' => __( 'On-site guidance to get your conveyor running safely and on schedule.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Spare parts supply', 'jiangsu-xuanneng' ), 'text' => __( 'Genuine idlers, pulleys, belts and wear parts, matched to your original configuration.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Preventive maintenance', 'jiangsu-xuanneng' ), 'text' => __( 'Inspection plans and maintenance schedules built around your material and duty cycle.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Remote diagnostics', 'jiangsu-xuanneng' ), 'text' => __( 'Fast troubleshooting by phone, email or video, with guidance for your local team.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'On-site service', 'jiangsu-xuanneng' ), 'text' => __( 'Engineers travel to your plant for complex faults, alignment and performance tuning.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Operator training', 'jiangsu-xuanneng' ), 'text' => __( 'Practical training for safe operation, daily checks and common adjustments.', 'jiangsu-xuanneng' ) ),
);
$services = jsxn_page_repeater( 'services', $services_default );

$process_title = jsxn_page_field( 'process_title', __( 'How support works', 'jiangsu-xuanneng' ) );
$process_lead  = jsxn_page_field( 'process_lead', __( 'A clear path from your first message to a confirmed solution.', 'jiangsu-xuanneng' ) );
$steps_default = array(
	array( 'title' => __( 'Submit a request', 'jiangsu-xuanneng' ), 'text' => __( 'Tell us your equipment model, site conditions and the issue you are seeing.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Engineer review', 'jiangsu-xuanneng' ), 'text' => __( 'A conveying engineer assesses the problem and defines the next step.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Solution & schedule', 'jiangsu-xuanneng' ), 'text' => __( 'We confirm parts, remote steps or an on-site visit, with a clear timeline.', 'jiangsu-xuanneng' ) ),
	array( 'title' => __( 'Follow-up', 'jiangsu-xuanneng' ), 'text' => __( 'We verify the result and record the solution for future reference.', 'jiangsu-xuanneng' ) ),
);
$steps = jsxn_page_repeater( 'steps', $steps_default );

$promise_eyebrow = jsxn_page_field( 'promise_eyebrow', __( 'Our commitment', 'jiangsu-xuanneng' ) );
$promise_title   = jsxn_page_field( 'promise_title', __( 'One accountable team, from first sketch to spare parts.', 'jiangsu-xuanneng' ) );
$promises_default = array(
	array( 'num' => '48h', 'title' => __( 'After-sales response', 'jiangsu-xuanneng' ), 'text' => __( 'A localized after-sales network covering Kazakhstan, Iran and Brazil targets a 48-hour response. Urgent downtime cases are prioritized.', 'jiangsu-xuanneng' ) ),
	array( 'num' => '24/7', 'title' => __( 'Lifecycle support', 'jiangsu-xuanneng' ), 'text' => __( 'Engineering, manufacturing, commissioning and spare parts stay with one team for the life of your conveyor.', 'jiangsu-xuanneng' ) ),
	array( 'num' => '100%', 'title' => __( 'Genuine parts', 'jiangsu-xuanneng' ), 'text' => __( 'Wear parts are matched to your original drawing and material specification, not substituted with generic components.', 'jiangsu-xuanneng' ) ),
);
$promises = jsxn_page_repeater( 'promises', $promises_default );

$faq_title = jsxn_page_field( 'faq_title', __( 'Frequently asked questions', 'jiangsu-xuanneng' ) );
$faq_lead  = jsxn_page_field( 'faq_lead', __( 'The details that help us resolve a support case faster.', 'jiangsu-xuanneng' ) );
$faqs = jsxn_support_faqs();

$support_email     = jsxn_contact_email();
$support_email_url = jsxn_contact_email_url();
$support_phone     = jsxn_contact_phone();
$support_phone_url = jsxn_contact_phone_url();

$cta_title  = jsxn_page_field( 'cta_title', __( 'Need help with an existing conveyor?', 'jiangsu-xuanneng' ) );
$cta_lead   = jsxn_page_field( 'cta_lead', __( 'Share your equipment details and the issue you are facing. Our engineers will respond with a practical next step.', 'jiangsu-xuanneng' ) );
$cta_button = jsxn_page_field( 'cta_button', __( 'Contact support', 'jiangsu-xuanneng' ) );

get_header();
?>

	<main id="primary" class="site-main support-main">
		<section class="contact-hero support-hero"<?php echo $support_hero_style; ?>>
			<div class="home-container">
				<h1><?php echo esc_html( $hero_title ); ?></h1>
				<p class="contact-hero__lead"><?php echo esc_html( $hero_lead ); ?></p>
			</div>
		</section>

		<section class="support-section support-services" id="support-services">
			<div class="home-container">
				<div class="home-section-head">
					<h2><?php echo esc_html( $services_title ); ?></h2>
					<p class="home-lead"><?php echo esc_html( $services_lead ); ?></p>
				</div>

				<div class="support-service-grid">
					<?php foreach ( $services as $index => $service ) : ?>
						<article class="support-service">
							<span class="support-service__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<h3><?php echo esc_html( isset( $service['title'] ) ? $service['title'] : '' ); ?></h3>
							<p><?php echo esc_html( isset( $service['text'] ) ? $service['text'] : '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="support-section support-process" id="support-process">
			<div class="home-container">
				<div class="home-section-head">
					<h2><?php echo esc_html( $process_title ); ?></h2>
					<p class="home-lead"><?php echo esc_html( $process_lead ); ?></p>
				</div>

				<ol class="support-process-grid">
					<?php foreach ( $steps as $index => $step ) : ?>
						<li class="support-process-step">
							<span class="support-process-step__num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<h3><?php echo esc_html( isset( $step['title'] ) ? $step['title'] : '' ); ?></h3>
							<p><?php echo esc_html( isset( $step['text'] ) ? $step['text'] : '' ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<section class="support-section support-promise" id="support-promise">
			<div class="home-container">
				<p class="home-eyebrow"><?php echo esc_html( $promise_eyebrow ); ?></p>
				<h2><?php echo esc_html( $promise_title ); ?></h2>
				<div class="support-promise__grid">
					<?php foreach ( $promises as $promise ) : ?>
						<div class="support-promise__item">
							<span class="support-promise__num"><?php echo esc_html( isset( $promise['num'] ) ? $promise['num'] : '' ); ?></span>
							<h3><?php echo esc_html( isset( $promise['title'] ) ? $promise['title'] : '' ); ?></h3>
							<p><?php echo esc_html( isset( $promise['text'] ) ? $promise['text'] : '' ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="support-section support-faq" id="support-faq">
			<div class="home-container support-faq__layout">
				<div class="support-faq__intro">
					<h2><?php echo esc_html( $faq_title ); ?></h2>
					<p class="home-lead"><?php echo esc_html( $faq_lead ); ?></p>

					<div class="support-faq__contact">
						<h3><?php esc_html_e( 'Talk to us directly', 'jiangsu-xuanneng' ); ?></h3>
						<p><?php echo esc_html( jsxn_response_time() ); ?></p>
						<div class="support-faq__contact-links">
							<?php if ( $support_email_url ) : ?>
								<a href="<?php echo esc_url( $support_email_url ); ?>"><span><?php esc_html_e( 'Email', 'jiangsu-xuanneng' ); ?>:</span> <?php echo esc_html( $support_email ); ?></a>
							<?php endif; ?>
							<?php if ( $support_phone_url ) : ?>
								<a href="<?php echo esc_url( $support_phone_url ); ?>"><span><?php esc_html_e( 'Phone', 'jiangsu-xuanneng' ); ?>:</span> <?php echo esc_html( $support_phone ); ?></a>
							<?php endif; ?>
						</div>
						<a class="button" href="<?php echo esc_url( jsxn_get_contact_url() ); ?>"><?php esc_html_e( 'Get a Quote', 'jiangsu-xuanneng' ); ?></a>
					</div>
				</div>

				<div class="support-faq__list">
					<?php foreach ( $faqs as $faq ) : ?>
						<details class="support-faq__item">
							<summary><?php echo esc_html( isset( $faq['question'] ) ? $faq['question'] : '' ); ?></summary>
							<p><?php echo esc_html( isset( $faq['answer'] ) ? $faq['answer'] : '' ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="support-cta" id="support-contact">
			<div class="home-container support-cta__grid">
				<div>
					<h2><?php echo esc_html( $cta_title ); ?></h2>
					<p class="home-lead home-lead--light"><?php echo esc_html( $cta_lead ); ?></p>
				</div>
				<div class="support-cta__actions">
					<a class="button" href="<?php echo esc_url( jsxn_get_contact_url() ); ?>"><?php echo esc_html( $cta_button ); ?></a>
				</div>
			</div>
		</section>
	</main>

<?php
get_footer();
