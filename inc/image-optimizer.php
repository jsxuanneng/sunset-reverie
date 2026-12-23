<?php
/**
 * Lightweight WebP image optimization.
 *
 * Converts uploaded JPG/PNG images to WebP using GD and serves the WebP
 * version to browsers that support it, keeping the original as fallback.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'imagewebp' ) ) {
	return;
}

/**
 * Get the WebP quality setting.
 *
 * @return int
 */
function jsxn_webp_quality() {
	$quality = (int) get_option( 'jsxn_webp_quality', 82 );

	return max( 40, min( 95, $quality ) );
}

/**
 * Get the WebP path/URL for an image attachment file.
 *
 * @param string $file Absolute path to the original image.
 * @return string
 */
function jsxn_webp_path( $file ) {
	return preg_replace( '/\.(jpe?g|png)$/i', '.webp', $file );
}

/**
 * Rebuild a URL from wp_parse_url() parts.
 *
 * @param array $parts URL parts.
 * @return string
 */
function jsxn_build_url( $parts ) {
	$url = '';

	if ( ! empty( $parts['scheme'] ) ) {
		$url .= $parts['scheme'] . ':';
	}

	if ( ! empty( $parts['host'] ) ) {
		$url .= '//';
		if ( ! empty( $parts['user'] ) ) {
			$url .= $parts['user'];
			if ( isset( $parts['pass'] ) ) {
				$url .= ':' . $parts['pass'];
			}
			$url .= '@';
		}
		$url .= $parts['host'];
		if ( ! empty( $parts['port'] ) ) {
			$url .= ':' . $parts['port'];
		}
	}

	if ( isset( $parts['path'] ) ) {
		$url .= $parts['path'];
	}

	if ( isset( $parts['query'] ) && '' !== $parts['query'] ) {
		$url .= '?' . $parts['query'];
	}

	if ( isset( $parts['fragment'] ) && '' !== $parts['fragment'] ) {
		$url .= '#' . $parts['fragment'];
	}

	return $url;
}

/**
 * Replace an uploads image URL with its WebP counterpart when the file exists.
 *
 * Handles URLs stored manually in ACF fields, options or custom markup that
 * bypass the WordPress attachment filters. Query strings and fragments are
 * preserved.
 *
 * @param mixed $url Image URL.
 * @return mixed
 */
function jsxn_maybe_webp_url( $url ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return $url;
	}

	$parts = wp_parse_url( $url );

	if ( ! is_array( $parts ) || empty( $parts['path'] ) ) {
		return $url;
	}

	if ( ! preg_match( '/\.(jpe?g|png)$/i', $parts['path'] ) ) {
		return $url;
	}

	$uploads   = wp_upload_dir();
	$site_part = wp_parse_url( trailingslashit( $uploads['baseurl'] ) );

	$url_host  = isset( $parts['host'] ) ? strtolower( $parts['host'] ) : '';
	$site_host = isset( $site_part['host'] ) ? strtolower( $site_part['host'] ) : '';

	if ( $url_host && $site_host && $url_host !== $site_host ) {
		return $url;
	}

	$url_path  = '/' . ltrim( $parts['path'], '/' );
	$site_path = isset( $site_part['path'] ) ? '/' . trim( $site_part['path'], '/' ) : '/';
	$site_path = ( '/' === $site_path || '//' === $site_path ) ? '/' : trailingslashit( $site_path );

	if ( 0 !== strpos( $url_path, $site_path ) ) {
		return $url;
	}

	$relative = ltrim( substr( $url_path, strlen( $site_path ) ), '/' );
	$file     = trailingslashit( $uploads['basedir'] ) . str_replace( '/', DIRECTORY_SEPARATOR, rawurldecode( $relative ) );

	if ( ! file_exists( jsxn_webp_path( $file ) ) ) {
		return $url;
	}

	$parts['path'] = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $parts['path'] );

	return jsxn_build_url( $parts );
}

/**
 * Recursively replace image URLs in ACF field values.
 *
 * @param mixed $value ACF value.
 * @return mixed
 */
function jsxn_maybe_webp_value( $value ) {
	if ( is_string( $value ) ) {
		return jsxn_maybe_webp_url( $value );
	}

	if ( is_array( $value ) ) {
		foreach ( $value as $key => $item ) {
			$value[ $key ] = jsxn_maybe_webp_value( $item );
		}
	}

	return $value;
}
add_filter( 'acf/format_value', 'jsxn_maybe_webp_value', 20, 1 );

/**
 * Convert a single image file to WebP.
 *
 * @param string $file    Absolute path to the source image.
 * @param int    $quality WebP quality.
 * @return bool
 */
function jsxn_convert_to_webp( $file, $quality = 0 ) {
	if ( ! file_exists( $file ) || ! is_writable( dirname( $file ) ) ) {
		return false;
	}

	$quality = $quality ? $quality : jsxn_webp_quality();

	if ( ! function_exists( 'wp_get_image_mime' ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	$mime = wp_get_image_mime( $file );

	if ( ! in_array( $mime, array( 'image/jpeg', 'image/png' ), true ) ) {
		return false;
	}

	$image = 'image/jpeg' === $mime ? imagecreatefromjpeg( $file ) : imagecreatefrompng( $file );

	if ( false === $image ) {
		return false;
	}

	// Preserve transparency for PNG.
	if ( 'image/png' === $mime ) {
		imagepalettetotruecolor( $image );
		imagealphablending( $image, true );
		imagesavealpha( $image, true );
	}

	$webp_path = jsxn_webp_path( $file );
	$result    = imagewebp( $image, $webp_path, $quality );
	imagedestroy( $image );

	if ( $result && file_exists( $webp_path ) ) {
		@chmod( $webp_path, 0644 );
		return true;
	}

	return false;
}

/**
 * Convert generated image sizes to WebP after upload.
 *
 * @param array $metadata Attachment metadata.
 * @param int   $attachment_id Attachment ID.
 * @return array
 */
function jsxn_generate_webp_variants( $metadata, $attachment_id ) {
	if ( empty( $metadata['file'] ) || ! isset( $metadata['sizes'] ) ) {
		return $metadata;
	}

	$upload_dir = wp_upload_dir();
	$base_dir   = trailingslashit( $upload_dir['basedir'] );
	$file       = $base_dir . $metadata['file'];

	jsxn_convert_to_webp( $file );

	foreach ( $metadata['sizes'] as $size ) {
		if ( empty( $size['file'] ) ) {
			continue;
		}

		$size_file = dirname( $file ) . '/' . $size['file'];
		jsxn_convert_to_webp( $size_file );
	}

	return $metadata;
}
add_filter( 'wp_generate_attachment_metadata', 'jsxn_generate_webp_variants', 20, 2 );

/**
 * Serve WebP URL when available.
 *
 * @param array|false $image Image data.
 * @return array|false
 */
function jsxn_maybe_webp_src( $image ) {
	if ( ! is_array( $image ) || empty( $image[0] ) ) {
		return $image;
	}

	$image[0] = jsxn_maybe_webp_url( $image[0] );

	return $image;
}
add_filter( 'wp_get_attachment_image_src', 'jsxn_maybe_webp_src', 20, 1 );

/**
 * Replace srcset URLs with WebP counterparts.
 *
 * @param array $sources Srcset sources.
 * @return array
 */
function jsxn_maybe_webp_srcset( $sources ) {
	foreach ( $sources as &$source ) {
		if ( ! empty( $source['url'] ) ) {
			$source['url'] = jsxn_maybe_webp_url( $source['url'] );
		}
	}

	unset( $source );

	return $sources;
}
add_filter( 'wp_calculate_image_srcset', 'jsxn_maybe_webp_srcset', 20, 1 );

/**
 * Collect all JPG/PNG files under uploads recursively.
 *
 * @return array<int, string>
 */
function jsxn_webp_source_files() {
	$upload_dir = wp_upload_dir();
	$base       = trailingslashit( $upload_dir['basedir'] );
	$files      = array();

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $base, FilesystemIterator::SKIP_DOTS )
	);

	foreach ( $iterator as $file ) {
		if ( $file->isFile() && preg_match( '/\.(jpe?g|png)$/i', $file->getFilename() ) ) {
			$files[] = $file->getPathname();
		}
	}

	return $files;
}

/**
 * Count unconverted JPG/PNG files in uploads.
 *
 * @return array{total:int,converted:int,pending:int}
 */
function jsxn_webp_stats() {
	$files   = jsxn_webp_source_files();
	$pending = 0;

	foreach ( $files as $file ) {
		if ( ! file_exists( jsxn_webp_path( $file ) ) ) {
			$pending++;
		}
	}

	return array(
		'total'     => count( $files ),
		'converted' => count( $files ) - $pending,
		'pending'   => $pending,
	);
}

/**
 * Register the admin tool page.
 */
function jsxn_webp_admin_menu() {
	add_management_page(
		__( 'Image Optimizer', 'jiangsu-xuanneng' ),
		__( 'Image Optimizer', 'jiangsu-xuanneng' ),
		'manage_options',
		'jsxn-image-optimizer',
		'jsxn_webp_admin_page'
	);
}
add_action( 'admin_menu', 'jsxn_webp_admin_menu' );

/**
 * Redirect the legacy tool page before any admin output is sent.
 */
function jsxn_webp_legacy_redirect() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ! isset( $_GET['page'] ) || 'jsxn-image-optimizer' !== sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
		return;
	}

	wp_safe_redirect( admin_url( 'admin.php?page=jsxn-theme-settings&tab=images' ) );
	exit;
}
add_action( 'admin_init', 'jsxn_webp_legacy_redirect' );

/**
 * Fallback content for the legacy tool page if reached after output started.
 */
function jsxn_webp_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$url = admin_url( 'admin.php?page=jsxn-theme-settings&tab=images' );

	echo '<div class="wrap">';
	echo '<h1>' . esc_html__( 'Image Optimizer', 'jiangsu-xuanneng' ) . '</h1>';
	echo '<p><a href="' . esc_url( $url ) . '">' . esc_html__( 'Continue to Theme Settings → Image Optimizer', 'jiangsu-xuanneng' ) . '</a></p>';
	echo '</div>';
}
