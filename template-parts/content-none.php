<?php
/**
 * No content part.
 *
 * @package Jiangsu_Xuanneng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jsxn_heading_tag = isset( $args['heading_tag'] ) && in_array( $args['heading_tag'], array( 'h1', 'h2' ), true ) ? $args['heading_tag'] : 'h1';
?>

<section class="no-results not-found">
	<<?php echo esc_html( $jsxn_heading_tag ); ?> class="page-title"><?php esc_html_e( 'Nothing Found', 'jiangsu-xuanneng' ); ?></<?php echo esc_html( $jsxn_heading_tag ); ?>>
	<p><?php esc_html_e( 'No content matches this request.', 'jiangsu-xuanneng' ); ?></p>
</section>
