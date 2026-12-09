<?php
/**
 * Unified theme settings center.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'jsxn_theme_settings_menu' );
/**
 * Register the unified settings page under Appearance.
 */
function jsxn_theme_settings_menu() {
	add_theme_page(
		__( 'Theme Settings', 'jiangsu-xuanneng' ),
		__( 'Theme Settings', 'jiangsu-xuanneng' ),
		'manage_options',
		'jsxn-theme-settings',
		'jsxn_theme_settings_page'
	);
}

/**
 * Available tabs.
 *
 * @return array<string,string>
 */
function jsxn_theme_settings_tabs() {
	return array(
		'general' => __( 'Contact & Tracking', 'jiangsu-xuanneng' ),
		'images'  => __( 'Image Optimizer', 'jiangsu-xuanneng' ),
		'content' => __( 'Content Fields', 'jiangsu-xuanneng' ),
		'site'    => __( 'Site & Plugins', 'jiangsu-xuanneng' ),
	);
}

/**
 * Resolve the current-language edit link for a page option.
 *
 * @param string $option Option key holding the source page ID.
 * @return string
 */
function jsxn_theme_settings_page_link( $option ) {
	$page_id = (int) get_option( $option, 0 );

	if ( $page_id && function_exists( 'pll_get_post' ) ) {
		$translated = pll_get_post( $page_id );
		if ( $translated ) {
			$page_id = (int) $translated;
		}
	}

	if ( $page_id ) {
		return admin_url( 'post.php?post=' . $page_id . '&action=edit' );
	}

	return admin_url( 'edit.php?post_type=page' );
}

/**
 * Render the unified settings page.
 */
function jsxn_theme_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs    = jsxn_theme_settings_tabs();
	$tab     = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
	$message = '';

	if ( ! isset( $tabs[ $tab ] ) ) {
		$tab = 'general';
	}

	if ( 'general' === $tab && isset( $_POST['jsxn_analytics_save'] ) && check_admin_referer( 'jsxn_analytics_save' ) ) {
		foreach ( array_keys( jsxn_analytics_options() ) as $option ) {
			$value = isset( $_POST[ $option ] ) ? wp_unslash( $_POST[ $option ] ) : '';
			$value = 'jsxn_contact_email' === $option ? sanitize_email( $value ) : sanitize_text_field( $value );
			update_option( $option, $value );
		}

		$position = isset( $_POST['jsxn_floating_contact_position'] ) ? sanitize_text_field( wp_unslash( $_POST['jsxn_floating_contact_position'] ) ) : 'right';
		$position = in_array( $position, array( 'left', 'right', 'hidden' ), true ) ? $position : 'right';
		update_option( 'jsxn_floating_contact_position', $position );

		$message = __( 'Settings saved.', 'jiangsu-xuanneng' );
	}

	if ( 'general' === $tab && isset( $_POST['jsxn_organization_save'] ) && check_admin_referer( 'jsxn_organization_save' ) ) {
		foreach ( array_keys( jsxn_organization_options() ) as $option ) {
			$value = isset( $_POST[ $option ] ) ? sanitize_text_field( wp_unslash( $_POST[ $option ] ) ) : '';

			if ( 'jsxn_org_country' === $option ) {
				$value = strtoupper( $value );
			}

			update_option( $option, $value );
		}

		$message = __( 'Organization profile saved.', 'jiangsu-xuanneng' );
	}

	if ( 'images' === $tab ) {
		if ( isset( $_POST['jsxn_webp_quality'] ) && check_admin_referer( 'jsxn_webp_quality' ) ) {
			update_option( 'jsxn_webp_quality', min( 95, max( 40, (int) $_POST['jsxn_webp_quality'] ) ) );
			$message = __( 'Quality setting saved.', 'jiangsu-xuanneng' );
		}

		if ( isset( $_POST['jsxn_webp_convert'] ) && check_admin_referer( 'jsxn_webp_convert' ) ) {
			$done = 0;
			foreach ( jsxn_webp_source_files() as $file ) {
				if ( jsxn_convert_to_webp( $file, jsxn_webp_quality() ) ) {
					$done++;
				}
			}

			$message = sprintf(
				/* translators: %d: number of converted images. */
				esc_html__( 'Converted %d images to WebP.', 'jiangsu-xuanneng' ),
				$done
			);
		}
	}
	?>
	<div class="wrap jsxn-settings">
		<h1><?php esc_html_e( 'Theme Settings', 'jiangsu-xuanneng' ); ?></h1>
		<p><?php esc_html_e( 'All theme options are grouped here. Content fields stay on each page, product, category or article editor and are linked below.', 'jiangsu-xuanneng' ); ?></p>

		<?php if ( $message ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a class="nav-tab <?php echo $tab === $slug ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=jsxn-theme-settings&tab=' . $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'general' === $tab ) : ?>
			<form method="post">
				<?php wp_nonce_field( 'jsxn_analytics_save' ); ?>
				<table class="form-table">
					<?php foreach ( jsxn_analytics_options() as $option => $label ) : ?>
						<tr>
							<th scope="row"><label for="<?php echo esc_attr( $option ); ?>"><?php echo esc_html( $label ); ?></label></th>
							<td><input class="regular-text" id="<?php echo esc_attr( $option ); ?>" name="<?php echo esc_attr( $option ); ?>" value="<?php echo esc_attr( (string) get_option( $option, '' ) ); ?>"></td>
						</tr>
					<?php endforeach; ?>
					<tr>
						<th scope="row"><label for="jsxn_floating_contact_position"><?php esc_html_e( 'Floating button position', 'jiangsu-xuanneng' ); ?></label></th>
						<td>
							<select id="jsxn_floating_contact_position" name="jsxn_floating_contact_position">
								<option value="right" <?php selected( 'right', get_option( 'jsxn_floating_contact_position', 'right' ) ); ?>><?php esc_html_e( 'Right', 'jiangsu-xuanneng' ); ?></option>
								<option value="left" <?php selected( 'left', get_option( 'jsxn_floating_contact_position', 'right' ) ); ?>><?php esc_html_e( 'Left', 'jiangsu-xuanneng' ); ?></option>
								<option value="hidden" <?php selected( 'hidden', get_option( 'jsxn_floating_contact_position', 'right' ) ); ?>><?php esc_html_e( 'Hidden', 'jiangsu-xuanneng' ); ?></option>
							</select>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save', 'jiangsu-xuanneng' ), 'primary', 'jsxn_analytics_save' ); ?>
			</form>

			<h2><?php esc_html_e( 'Organization profile (structured data)', 'jiangsu-xuanneng' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Output in the Organization schema for search engines. Leave a field empty to keep the built-in default shown in the placeholder.', 'jiangsu-xuanneng' ); ?></p>
			<form method="post">
				<?php wp_nonce_field( 'jsxn_organization_save' ); ?>
				<table class="form-table">
					<?php
					$organization_defaults = jsxn_organization_defaults();
					foreach ( jsxn_organization_options() as $option => $label ) :
						$organization_default = isset( $organization_defaults[ $option ] ) ? $organization_defaults[ $option ] : '';
						?>
						<tr>
							<th scope="row"><label for="<?php echo esc_attr( $option ); ?>"><?php echo esc_html( $label ); ?></label></th>
							<td>
								<input class="regular-text" id="<?php echo esc_attr( $option ); ?>" name="<?php echo esc_attr( $option ); ?>" value="<?php echo esc_attr( (string) get_option( $option, '' ) ); ?>" placeholder="<?php echo esc_attr( $organization_default ); ?>">
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
				<?php submit_button( __( 'Save', 'jiangsu-xuanneng' ), 'primary', 'jsxn_organization_save' ); ?>
			</form>

		<?php elseif ( 'images' === $tab ) : ?>
			<?php $stats = jsxn_webp_stats(); ?>
			<table class="form-table">
				<tr>
					<th scope="row"><?php esc_html_e( 'Status', 'jiangsu-xuanneng' ); ?></th>
					<td>
						<?php
						printf(
							/* translators: 1: converted count, 2: total count. */
							esc_html__( '%1$d of %2$d images converted.', 'jiangsu-xuanneng' ),
							(int) $stats['converted'],
							(int) $stats['total']
						);
						?>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'WebP Quality', 'jiangsu-xuanneng' ); ?></th>
					<td>
						<form method="post">
							<?php wp_nonce_field( 'jsxn_webp_quality' ); ?>
							<input type="number" name="jsxn_webp_quality" min="40" max="95" value="<?php echo esc_attr( jsxn_webp_quality() ); ?>">
							<?php submit_button( __( 'Save', 'jiangsu-xuanneng' ), 'secondary', 'submit', false ); ?>
						</form>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Batch Convert', 'jiangsu-xuanneng' ); ?></th>
					<td>
						<form method="post">
							<?php wp_nonce_field( 'jsxn_webp_convert' ); ?>
							<?php submit_button( __( 'Convert remaining images', 'jiangsu-xuanneng' ), 'primary', 'jsxn_webp_convert', false ); ?>
						</form>
					</td>
				</tr>
			</table>

		<?php elseif ( 'content' === $tab ) : ?>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Field Group', 'jiangsu-xuanneng' ); ?></th>
						<th><?php esc_html_e( 'Where to edit', 'jiangsu-xuanneng' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					$groups = array(
						array( __( 'Home Page Content', 'jiangsu-xuanneng' ), jsxn_theme_settings_page_link( 'page_on_front' ) ),
						array( __( 'Footer Content', 'jiangsu-xuanneng' ), admin_url( 'admin.php?page=jsxn-footer-content' ) ),
						array( __( 'Contact Page Content', 'jiangsu-xuanneng' ), jsxn_theme_settings_page_link( 'jsxn_contact_page_id' ) ),
						array( __( 'About Page Content', 'jiangsu-xuanneng' ), jsxn_theme_settings_page_link( 'jsxn_about_page_id' ) ),
						array( __( 'Support Page Content', 'jiangsu-xuanneng' ), jsxn_theme_settings_page_link( 'jsxn_support_page_id' ) ),
						array( __( 'Insights Page Content', 'jiangsu-xuanneng' ), jsxn_theme_settings_page_link( 'jsxn_insights_page_id' ) ),
						array( __( 'Product Basics & Technical Specs', 'jiangsu-xuanneng' ), admin_url( 'edit.php?post_type=product' ) ),
						array( __( 'Product Category Content', 'jiangsu-xuanneng' ), admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ) ),
						array( __( 'Article Cover', 'jiangsu-xuanneng' ), admin_url( 'edit.php?post_type=post' ) ),
					);
					foreach ( $groups as $group ) :
						?>
						<tr>
							<td><strong><?php echo esc_html( $group[0] ); ?></strong></td>
							<td><a href="<?php echo esc_url( $group[1] ); ?>"><?php esc_html_e( 'Edit content', 'jiangsu-xuanneng' ); ?> &rarr;</a></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p class="description"><?php esc_html_e( 'Each language has its own field values. Switch the admin language or use the Polylang language switcher on the editor page.', 'jiangsu-xuanneng' ); ?></p>

		<?php else : ?>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Setting', 'jiangsu-xuanneng' ); ?></th>
						<th><?php esc_html_e( 'Where to edit', 'jiangsu-xuanneng' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					$links = array(
						array( __( 'Site Logo', 'jiangsu-xuanneng' ), admin_url( 'customize.php?autofocus%5Bsection%5D=title_tagline' ) ),
						array( __( 'Primary Menu', 'jiangsu-xuanneng' ), admin_url( 'nav-menus.php' ) ),
						array( __( 'Front Page Setting', 'jiangsu-xuanneng' ), admin_url( 'options-reading.php' ) ),
						array( __( 'Languages (Polylang)', 'jiangsu-xuanneng' ), admin_url( 'admin.php?page=mlang' ) ),
						array( __( 'String Translations', 'jiangsu-xuanneng' ), admin_url( 'admin.php?page=mlang_strings' ) ),
						array( __( 'Rank Math SEO', 'jiangsu-xuanneng' ), admin_url( 'admin.php?page=rank-math' ) ),
						array( __( 'Fluent Forms', 'jiangsu-xuanneng' ), admin_url( 'admin.php?page=fluent_forms' ) ),
					);
					foreach ( $links as $link ) :
						?>
						<tr>
							<td><strong><?php echo esc_html( $link[0] ); ?></strong></td>
							<td><a href="<?php echo esc_url( $link[1] ); ?>"><?php esc_html_e( 'Open settings', 'jiangsu-xuanneng' ); ?> &rarr;</a></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}
