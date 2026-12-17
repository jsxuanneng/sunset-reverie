<?php
/**
 * Drawing upload for the inquiry form.
 *
 * Fluent Forms (free) has no file upload field, so drawings are uploaded to
 * a private folder before the inquiry is submitted. The upload returns a
 * random token that the form carries in a hidden field; the token is resolved
 * again when the notification e-mail is assembled and the files are attached.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'JSXN_DRAWINGS_MAX_FILES' ) ) {
	define( 'JSXN_DRAWINGS_MAX_FILES', 3 );
}

if ( ! defined( 'JSXN_DRAWINGS_MAX_BYTES' ) ) {
	define( 'JSXN_DRAWINGS_MAX_BYTES', 10 * MB_IN_BYTES );
}

if ( ! defined( 'JSXN_DRAWINGS_MAX_TOTAL_BYTES' ) ) {
	define( 'JSXN_DRAWINGS_MAX_TOTAL_BYTES', 25 * MB_IN_BYTES );
}

if ( ! defined( 'JSXN_DRAWINGS_TTL' ) ) {
	define( 'JSXN_DRAWINGS_TTL', 2 * DAY_IN_SECONDS );
}

/**
 * Allowed file extensions.
 *
 * Includes neutral CAD formats plus native SOLIDWORKS and Autodesk Inventor
 * files. These are stored in a private folder, not in the media library.
 *
 * @return array<int, string>
 */
function jsxn_drawings_allowed_exts() {
	$default = array(
		'pdf',
		'jpg',
		'jpeg',
		'png',
		'zip',
		'dwg',
		'dxf',
		'step',
		'stp',
		'iges',
		'igs',
		'stl',
		'sldprt',
		'sldasm',
		'slddrw',
		'ipt',
		'iam',
		'idw',
	);

	return (array) apply_filters( 'jsxn_drawings_allowed_exts', $default );
}

/**
 * MIME types used for the upload validation.
 *
 * WordPress has no MIME entry for most CAD formats. These mappings are used
 * for the private upload endpoint only, without widening the global
 * media-library whitelist.
 *
 * @return array<string, string>
 */
function jsxn_drawings_mime_map() {
	return array(
		'dwg'    => 'application/acad',
		'dxf'    => 'application/dxf',
		'step'   => 'application/step',
		'stp'    => 'application/step',
		'iges'   => 'application/iges',
		'igs'    => 'application/iges',
		'stl'    => 'application/sla',
		'sldprt' => 'application/vnd.solidworks.part',
		'sldasm' => 'application/vnd.solidworks.assembly',
		'slddrw' => 'application/vnd.solidworks.drawing',
		'ipt'    => 'application/vnd.autodesk.inventor.part',
		'iam'    => 'application/vnd.autodesk.inventor.assembly',
		'idw'    => 'application/vnd.autodesk.inventor.drawing',
	);
}

/**
 * Localized interface strings for the upload widget.
 *
 * @return array<string, string>
 */
function jsxn_drawings_strings() {
	$strings = array(
		'en' => array(
			'title'      => 'Drawings / layouts (optional)',
			'help'       => 'PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS (SLDPRT/SLDASM/SLDDRW) or Inventor (IPT/IAM/IDW). Up to 10 MB each and 3 files.',
			'button'     => 'Choose files',
			'uploading'  => 'Uploading…',
			'uploaded'   => 'Upload complete — attached to this inquiry:',
			'error_type' => 'This file type is not accepted. Use PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS or Inventor files.',
			'error_size' => 'The file is larger than 10 MB.',
			'error_count' => 'You can upload up to 3 files.',
			'error_failed' => 'The upload failed. Please try again, or e-mail the drawings to us.',
			'error_session' => 'Your session expired. Please reload the page and try again.',
		),
		'de' => array(
			'title'      => 'Zeichnungen / Layouts (optional)',
			'help'       => 'PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS (SLDPRT/SLDASM/SLDDRW) oder Inventor (IPT/IAM/IDW). Je max. 10 MB und insgesamt 3 Dateien.',
			'button'     => 'Dateien auswählen',
			'uploading'  => 'Wird hochgeladen…',
			'uploaded'   => 'Upload abgeschlossen — an diese Anfrage angehängt:',
			'error_type' => 'Dieser Dateityp wird nicht akzeptiert. Bitte PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS oder Inventor verwenden.',
			'error_size' => 'Die Datei ist größer als 10 MB.',
			'error_count' => 'Sie können bis zu 3 Dateien hochladen.',
			'error_failed' => 'Der Upload ist fehlgeschlagen. Bitte erneut versuchen oder die Zeichnungen per E-Mail senden.',
			'error_session' => 'Ihre Sitzung ist abgelaufen. Bitte laden Sie die Seite neu und versuchen Sie es erneut.',
		),
		'ru' => array(
			'title'      => 'Чертежи / планировки (необязательно)',
			'help'       => 'PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS (SLDPRT/SLDASM/SLDDRW) или Inventor (IPT/IAM/IDW). До 10 МБ каждый и до 3 файлов.',
			'button'     => 'Выбрать файлы',
			'uploading'  => 'Загрузка…',
			'uploaded'   => 'Загрузка завершена — прикреплено к запросу:',
			'error_type' => 'Этот тип файла не принимается. Используйте PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS или Inventor.',
			'error_size' => 'Размер файла превышает 10 МБ.',
			'error_count' => 'Можно загрузить до 3 файлов.',
			'error_failed' => 'Не удалось загрузить файл. Повторите попытку или отправьте чертежи по электронной почте.',
			'error_session' => 'Сессия истекла. Перезагрузите страницу и повторите попытку.',
		),
		'zh' => array(
			'title'      => '图纸 / 布置图（选填）',
			'help'       => '支持 PDF、JPG、PNG、ZIP，以及 DWG、DXF、STEP/STP、IGES/IGS、STL、SOLIDWORKS（SLDPRT/SLDASM/SLDDRW）和 Inventor（IPT/IAM/IDW）文件，单个不超过 10MB，最多 3 个。',
			'button'     => '选择文件',
			'uploading'  => '正在上传…',
			'uploaded'   => '上传完成 — 已附加到本次询盘：',
			'error_type' => '不支持该文件类型，请使用 PDF、JPG、PNG、ZIP、DWG、DXF、STEP/STP、IGES/IGS、STL、SOLIDWORKS 或 Inventor 文件。',
			'error_size' => '文件超过 10MB。',
			'error_count' => '最多只能上传 3 个文件。',
			'error_failed' => '上传失败，请重试，或将图纸直接发送到我们的邮箱。',
			'error_session' => '页面已过期，请刷新后重试。',
		),
		'fr' => array(
			'title'      => 'Plans / implantations (facultatif)',
			'help'       => 'PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS (SLDPRT/SLDASM/SLDDRW) ou Inventor (IPT/IAM/IDW), 10 Mo max. par fichier et 3 fichiers au total.',
			'button'     => 'Choisir des fichiers',
			'uploading'  => 'Envoi en cours…',
			'uploaded'   => 'Téléchargement terminé — joint à cette demande :',
			'error_type' => 'Ce type de fichier n’est pas accepté. Utilisez PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS ou Inventor.',
			'error_size' => 'Le fichier dépasse 10 Mo.',
			'error_count' => 'Vous pouvez envoyer jusqu’à 3 fichiers.',
			'error_failed' => 'L’envoi a échoué. Réessayez ou envoyez les plans par e-mail.',
			'error_session' => 'Votre session a expiré. Rechargez la page et réessayez.',
		),
		'es' => array(
			'title'      => 'Planos / disposiciones (opcional)',
			'help'       => 'PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS (SLDPRT/SLDASM/SLDDRW) o Inventor (IPT/IAM/IDW), máx. 10 MB por archivo y 3 archivos en total.',
			'button'     => 'Elegir archivos',
			'uploading'  => 'Subiendo…',
			'uploaded'   => 'Carga completada — adjunto a esta solicitud:',
			'error_type' => 'Tipo de archivo no admitido. Use PDF, JPG, PNG, ZIP, DWG, DXF, STEP/STP, IGES/IGS, STL, SOLIDWORKS o Inventor.',
			'error_size' => 'El archivo supera los 10 MB.',
			'error_count' => 'Puede enviar hasta 3 archivos.',
			'error_failed' => 'No se pudo subir el archivo. Inténtelo de nuevo o envíe los planos por correo electrónico.',
			'error_session' => 'La sesión ha caducado. Recargue la página e inténtelo de nuevo.',
		),
		'ar' => array(
			'title'      => 'المخططات / الرسومات (اختياري)',
			'help'       => 'PDF أو JPG أو PNG أو ZIP، وصيغ DWG وDXF وSTEP/STP وIGES/IGS وSTL وSOLIDWORKS (SLDPRT/SLDASM/SLDDRW) وInventor (IPT/IAM/IDW)، بحد أقصى 10 ميغابايت للملف و3 ملفات إجمالًا.',
			'button'     => 'اختيار الملفات',
			'uploading'  => 'جارٍ الرفع…',
			'uploaded'   => 'اكتمل الرفع — مرفق بهذا الطلب:',
			'error_type' => 'نوع الملف غير مدعوم. استخدم PDF أو JPG أو PNG أو ZIP أو DWG أو DXF أو STEP/STP أو IGES/IGS أو STL أو SOLIDWORKS أو Inventor.',
			'error_size' => 'حجم الملف يتجاوز 10 ميغابايت.',
			'error_count' => 'يمكن رفع 3 ملفات كحد أقصى.',
			'error_failed' => 'فشل رفع الملف. أعد المحاولة أو أرسل المخططات بالبريد الإلكتروني.',
			'error_session' => 'انتهت الجلسة. أعد تحميل الصفحة وحاول مرة أخرى.',
		),
	);

	$language = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'en';

	if ( ! $language || ! isset( $strings[ $language ] ) ) {
		$language = 'en';
	}

	return $strings[ $language ];
}

/**
 * Private storage folder for pending drawings.
 *
 * @return string Absolute path without trailing slash, or an empty string.
 */
function jsxn_drawings_store_dir() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	$dir = trailingslashit( $uploads['basedir'] ) . 'jsxn-drawings';

	if ( ! wp_mkdir_p( $dir ) ) {
		return '';
	}

	if ( ! file_exists( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	if ( ! file_exists( $dir . '/.htaccess' ) ) {
		$rules = "<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n"
			. "<IfModule !mod_authz_core.c>\n\tOrder allow,deny\n\tDeny from all\n</IfModule>\n";
		file_put_contents( $dir . '/.htaccess', $rules ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	return $dir;
}

/**
 * Remove drawings that were never attached to an inquiry.
 */
function jsxn_drawings_cleanup() {
	if ( get_transient( 'jsxn_drawings_cleanup_lock' ) ) {
		return;
	}

	set_transient( 'jsxn_drawings_cleanup_lock', 1, DAY_IN_SECONDS );

	$dir = jsxn_drawings_store_dir();

	if ( '' === $dir ) {
		return;
	}

	$files = glob( $dir . '/*' );
	$limit = time() - ( 14 * DAY_IN_SECONDS );

	foreach ( (array) $files as $file ) {
		if ( ! is_file( $file ) || false !== strpos( basename( $file ), '.htaccess' ) || 'index.php' === basename( $file ) ) {
			continue;
		}

		if ( filemtime( $file ) < $limit ) {
			wp_delete_file( $file );
		}
	}
}

/**
 * Resolve the files behind an upload token.
 *
 * @param string $token Upload token from the hidden form field.
 * @return array<int, string> Absolute file paths.
 */
function jsxn_drawings_token_paths( $token ) {
	$token = is_string( $token ) ? trim( $token ) : '';

	if ( ! preg_match( '/^[A-Za-z0-9]{20,64}$/', $token ) ) {
		return array();
	}

	$stored = get_transient( 'jsxn_draw_' . $token );

	if ( ! is_array( $stored ) || empty( $stored['files'] ) ) {
		return array();
	}

	$dir  = jsxn_drawings_store_dir();
	$paths = array();

	if ( '' === $dir ) {
		return array();
	}

	foreach ( (array) $stored['files'] as $file ) {
		$path = isset( $file['path'] ) ? (string) $file['path'] : '';

		if ( '' === $path || 0 !== strpos( $path, $dir . '/' ) || ! is_file( $path ) ) {
			continue;
		}

		$paths[] = $path;
	}

	return $paths;
}

/**
 * Handle an AJAX drawing upload.
 */
function jsxn_handle_drawing_upload() {
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

	$strings = jsxn_drawings_strings();

	if ( ! wp_verify_nonce( $nonce, 'jsxn_drawings' ) ) {
		wp_send_json_error( array( 'message' => $strings['error_session'] ), 403 );
	}

	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'jsxn_drawings_rate_' . md5( $ip );
	$count = (int) get_transient( $key );

	if ( $count >= 12 ) {
		wp_send_json_error( array( 'message' => $strings['error_failed'] ), 429 );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	if ( empty( $_FILES['drawings'] ) || ! isset( $_FILES['drawings']['name'] ) ) {
		wp_send_json_error( array( 'message' => $strings['error_failed'] ) );
	}

	$names   = (array) $_FILES['drawings']['name'];
	$tmps    = (array) $_FILES['drawings']['tmp_name'];
	$sizes   = (array) $_FILES['drawings']['size'];
	$errors  = (array) $_FILES['drawings']['error'];
	$allowed = jsxn_drawings_allowed_exts();
	$total   = 0;
	$queued  = array();

	$names = array_values( array_filter( $names, 'strlen' ) );

	if ( count( $names ) > JSXN_DRAWINGS_MAX_FILES ) {
		wp_send_json_error( array( 'message' => $strings['error_count'] ) );
	}

	foreach ( array_keys( $names ) as $index ) {
		$error = isset( $errors[ $index ] ) ? (int) $errors[ $index ] : UPLOAD_ERR_NO_FILE;

		if ( UPLOAD_ERR_NO_FILE === $error ) {
			continue;
		}

		if ( UPLOAD_ERR_OK !== $error ) {
			wp_send_json_error( array( 'message' => $strings['error_failed'] ) );
		}

		$original = sanitize_file_name( (string) $names[ $index ] );
		$ext      = strtolower( (string) pathinfo( $original, PATHINFO_EXTENSION ) );
		$size     = isset( $sizes[ $index ] ) ? (int) $sizes[ $index ] : 0;
		$tmp      = isset( $tmps[ $index ] ) ? (string) $tmps[ $index ] : '';

		if ( ! in_array( $ext, $allowed, true ) ) {
			wp_send_json_error( array( 'message' => $strings['error_type'] ) );
		}

		if ( $size <= 0 || $size > JSXN_DRAWINGS_MAX_BYTES ) {
			wp_send_json_error( array( 'message' => $strings['error_size'] ) );
		}

		$total += $size;

		if ( $total > JSXN_DRAWINGS_MAX_TOTAL_BYTES ) {
			wp_send_json_error( array( 'message' => $strings['error_size'] ) );
		}

		$mimes = array_merge( wp_get_mime_types(), jsxn_drawings_mime_map() );

		foreach ( $allowed as $extension ) {
			if ( ! isset( $mimes[ $extension ] ) ) {
				$mimes[ $extension ] = 'application/octet-stream';
			}
		}

		$check = wp_check_filetype( $original, $mimes );

		if ( empty( $check['ext'] ) || empty( $check['type'] ) || ! is_uploaded_file( $tmp ) ) {
			wp_send_json_error( array( 'message' => $strings['error_type'] ) );
		}

		// Images are actively spoofable; keep WordPress' content check for them.
		// CAD formats are private attachment data with no reliable fileinfo MIME,
		// so they are validated by the explicit extension whitelist above.
		if ( in_array( $ext, array( 'jpg', 'jpeg', 'png' ), true ) ) {
			$image_check = wp_check_filetype_and_ext( $tmp, $original, $mimes );

			if ( empty( $image_check['ext'] ) ) {
				wp_send_json_error( array( 'message' => $strings['error_type'] ) );
			}
		}

		$queued[] = array(
			'original' => $original,
			'tmp'      => $tmp,
			'ext'      => $ext,
		);
	}

	if ( ! $queued ) {
		wp_send_json_error( array( 'message' => $strings['error_failed'] ) );
	}

	$dir = jsxn_drawings_store_dir();

	if ( '' === $dir ) {
		wp_send_json_error( array( 'message' => $strings['error_failed'] ) );
	}

	$token  = (string) wp_generate_password( 32, false, false );
	$stored = array();

	foreach ( $queued as $index => $file ) {
		$target = $dir . '/' . $token . '-' . ( $index + 1 ) . '.' . $file['ext'];

		if ( ! move_uploaded_file( $file['tmp'], $target ) ) {
			foreach ( $stored as $done ) {
				wp_delete_file( $done['path'] );
			}

			wp_send_json_error( array( 'message' => $strings['error_failed'] ) );
		}

		$stored[] = array(
			'path' => $target,
			'name' => $file['original'],
		);
	}

	set_transient(
		'jsxn_draw_' . $token,
		array(
			'files'   => $stored,
			'created' => time(),
		),
		JSXN_DRAWINGS_TTL
	);

	jsxn_drawings_cleanup();

	wp_send_json_success(
		array(
			'token' => $token,
			'files' => wp_list_pluck( $stored, 'name' ),
		)
	);
}
add_action( 'wp_ajax_jsxn_upload_drawings', 'jsxn_handle_drawing_upload' );
add_action( 'wp_ajax_nopriv_jsxn_upload_drawings', 'jsxn_handle_drawing_upload' );

/**
 * Attach uploaded drawings to the notification e-mail.
 *
 * @param array  $attachments Absolute paths already queued.
 * @param array  $email_data  Notification settings.
 * @param array  $form_data   Submitted values.
 * @param object $entry       Entry object.
 * @param object $form        Form object.
 * @return array
 */
function jsxn_drawings_email_attachments( $attachments, $email_data, $form_data, $entry = null, $form = null ) {
	$attachments = is_array( $attachments ) ? $attachments : array();
	$token       = isset( $form_data['drawing_token'] ) ? $form_data['drawing_token'] : '';

	if ( is_array( $token ) ) {
		$token = reset( $token );
	}

	foreach ( jsxn_drawings_token_paths( $token ) as $path ) {
		if ( ! in_array( $path, $attachments, true ) ) {
			$attachments[] = $path;
		}
	}

	return $attachments;
}
add_filter( 'fluentform/email_attachments', 'jsxn_drawings_email_attachments', 10, 5 );
