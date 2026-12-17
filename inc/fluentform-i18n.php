<?php
/**
 * Polylang translations for the shared Fluent Forms inquiry form.
 *
 * Fluent Forms (free) keeps one set of labels for all languages. This
 * module rewrites the visible strings at render time based on the
 * current Polylang language, so a single form works on all locales.
 *
 * @package SunsetReverie
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inquiry form translations keyed by field name.
 *
 * @return array<string, array<string, array<string, string|array<int, string>>>>
 */
function jsxn_fluentform_strings() {
	return array(
		'en' => array(
			'full_name'          => array( 'label' => 'Full Name', 'placeholder' => 'Your name' ),
			'work_email'         => array( 'label' => 'Work Email', 'placeholder' => 'name@company.com' ),
			'company'            => array( 'label' => 'Company', 'placeholder' => 'Company name' ),
			'phone_whatsapp'     => array( 'label' => 'Phone / WhatsApp', 'placeholder' => '+00 000 000 0000' ),
			'country'            => array( 'label' => 'Country', 'placeholder' => 'Country / region' ),
			'required_capacity'  => array( 'label' => 'Required Capacity', 'placeholder' => 'e.g. 300 t/h' ),
			'product_of_interest' => array(
				'label'       => 'Product of Interest',
				'placeholder' => 'Select a product line',
				'options'     => array(
					'Belt Conveyor',
					'Screw Conveyor',
					'Bucket Elevator',
					'Stacker Conveyor',
					'Ship Loader',
					'Mining/Terminal Silo',
					'Conveyor Components',
					'Other / Not sure yet',
				),
			),
			'project_details'    => array( 'label' => 'Project Details', 'placeholder' => 'Material, distance, incline and site conditions' ),
			'_submit'            => array( 'label' => 'Send Inquiry' ),
			'_required'          => array( 'message' => 'This field is required' ),
			'_email'             => array( 'message' => 'Please enter a valid email address' ),
			'_success'           => array( 'message' => 'Thank you. Your inquiry has been received. Our team will contact you shortly.' ),
		),
		'de' => array(
			'full_name'          => array( 'label' => 'Vollständiger Name', 'placeholder' => 'Ihr Name' ),
			'work_email'         => array( 'label' => 'Geschäftliche E-Mail', 'placeholder' => 'name@firma.de' ),
			'company'            => array( 'label' => 'Unternehmen', 'placeholder' => 'Firmenname' ),
			'phone_whatsapp'     => array( 'label' => 'Telefon / WhatsApp', 'placeholder' => '+00 000 000 0000' ),
			'country'            => array( 'label' => 'Land', 'placeholder' => 'Land / Region' ),
			'required_capacity'  => array( 'label' => 'Benötigte Kapazität', 'placeholder' => 'z. B. 300 t/h' ),
			'product_of_interest' => array(
				'label'       => 'Interessiertes Produkt',
				'placeholder' => 'Produktlinie auswählen',
				'options'     => array(
					'Gurtförderer',
					'Schneckenförderer',
					'Becherwerk',
					'Stapelförderer',
					'Schiffbelader',
					'Silo (Bergbau/Terminal)',
					'Förderkomponenten',
					'Sonstiges / noch unklar',
				),
			),
			'project_details'    => array( 'label' => 'Projektdetails', 'placeholder' => 'Material, Entfernung, Steigung und Standortbedingungen' ),
			'_submit'            => array( 'label' => 'Anfrage senden' ),
			'_required'          => array( 'message' => 'Dieses Feld ist erforderlich' ),
			'_email'             => array( 'message' => 'Bitte geben Sie eine gültige E-Mail-Adresse ein' ),
			'_success'           => array( 'message' => 'Vielen Dank. Ihre Anfrage ist bei uns eingegangen. Unser Team meldet sich in Kürze bei Ihnen.' ),
		),
		'ru' => array(
			'full_name'          => array( 'label' => 'Полное имя', 'placeholder' => 'Ваше имя' ),
			'work_email'         => array( 'label' => 'Рабочая электронная почта', 'placeholder' => 'name@company.ru' ),
			'company'            => array( 'label' => 'Компания', 'placeholder' => 'Название компании' ),
			'phone_whatsapp'     => array( 'label' => 'Телефон / WhatsApp', 'placeholder' => '+00 000 000 0000' ),
			'country'            => array( 'label' => 'Страна', 'placeholder' => 'Страна / регион' ),
			'required_capacity'  => array( 'label' => 'Требуемая производительность', 'placeholder' => 'напр. 300 т/ч' ),
			'product_of_interest' => array(
				'label'       => 'Интересующий продукт',
				'placeholder' => 'Выберите линейку продуктов',
				'options'     => array(
					'Ленточный конвейер',
					'Винтовой конвейер',
					'Ковшовый элеватор',
					'Стакер-конвейер',
					'Судопогрузчик',
					'Силос (карьер/терминал)',
					'Компоненты конвейера',
					'Другое / пока не знаю',
				),
			),
			'project_details'    => array( 'label' => 'Детали проекта', 'placeholder' => 'Материал, расстояние, уклон и условия площадки' ),
			'_submit'            => array( 'label' => 'Отправить запрос' ),
			'_required'          => array( 'message' => 'Это поле обязательно для заполнения' ),
			'_email'             => array( 'message' => 'Пожалуйста, введите корректный адрес электронной почты' ),
			'_success'           => array( 'message' => 'Спасибо. Ваш запрос получен. Наша команда свяжется с вами в ближайшее время.' ),
		),
		'zh' => array(
			'full_name'          => array( 'label' => '姓名', 'placeholder' => '请输入您的姓名' ),
			'work_email'         => array( 'label' => '工作邮箱', 'placeholder' => 'name@company.com' ),
			'company'            => array( 'label' => '公司名称', 'placeholder' => '请输入公司名称' ),
			'phone_whatsapp'     => array( 'label' => '电话 / WhatsApp', 'placeholder' => '+00 000 000 0000' ),
			'country'            => array( 'label' => '国家 / 地区', 'placeholder' => '请输入国家或地区' ),
			'required_capacity'  => array( 'label' => '需求产能', 'placeholder' => '例如 300 吨/小时' ),
			'product_of_interest' => array(
				'label'       => '感兴趣的产品',
				'placeholder' => '请选择产品类型',
				'options'     => array(
					'皮带输送机',
					'螺旋输送机',
					'斗式提升机',
					'堆垛输送机',
					'装船机',
					'矿山/码头筒仓',
					'输送机部件',
					'其他 / 暂不确定',
				),
			),
			'project_details'    => array( 'label' => '项目详情', 'placeholder' => '物料、距离、倾角与现场条件' ),
			'_submit'            => array( 'label' => '提交询盘' ),
			'_required'          => array( 'message' => '此项为必填项' ),
			'_email'             => array( 'message' => '请输入有效的邮箱地址' ),
			'_success'           => array( 'message' => '感谢您的询盘，我们已收到您的信息，团队将尽快与您联系。' ),
		),
		'fr' => array(
			'full_name'          => array( 'label' => 'Nom complet', 'placeholder' => 'Votre nom' ),
			'work_email'         => array( 'label' => 'E-mail professionnel', 'placeholder' => 'nom@entreprise.com' ),
			'company'            => array( 'label' => 'Société', 'placeholder' => 'Nom de l’entreprise' ),
			'phone_whatsapp'     => array( 'label' => 'Téléphone / WhatsApp', 'placeholder' => '+00 000 000 0000' ),
			'country'            => array( 'label' => 'Pays', 'placeholder' => 'Pays / région' ),
			'required_capacity'  => array( 'label' => 'Capacité requise', 'placeholder' => 'p. ex. 300 t/h' ),
			'product_of_interest' => array(
				'label'       => 'Produit concerné',
				'placeholder' => 'Sélectionnez une gamme',
				'options'     => array(
					'Convoyeur à bande',
					'Convoyeur à vis',
					'Élévateur à godets',
					'Convoyeur-empileur',
					'Chargeur de navire',
					'Silo (mine / terminal)',
					'Composants de convoyeur',
					'Autre / À définir',
				),
			),
			'project_details'    => array( 'label' => 'Détails du projet', 'placeholder' => 'Matériau, distance, inclinaison et conditions du site' ),
			'_submit'            => array( 'label' => 'Envoyer la demande' ),
			'_required'          => array( 'message' => 'Ce champ est obligatoire' ),
			'_email'             => array( 'message' => 'Veuillez saisir une adresse e-mail valide' ),
			'_success'           => array( 'message' => 'Merci. Votre demande a bien été reçue. Notre équipe vous contactera prochainement.' ),
		),
		'es' => array(
			'full_name'          => array( 'label' => 'Nombre completo', 'placeholder' => 'Su nombre' ),
			'work_email'         => array( 'label' => 'Correo profesional', 'placeholder' => 'nombre@empresa.com' ),
			'company'            => array( 'label' => 'Empresa', 'placeholder' => 'Nombre de la empresa' ),
			'phone_whatsapp'     => array( 'label' => 'Teléfono / WhatsApp', 'placeholder' => '+00 000 000 0000' ),
			'country'            => array( 'label' => 'País', 'placeholder' => 'País / región' ),
			'required_capacity'  => array( 'label' => 'Capacidad requerida', 'placeholder' => 'p. ej. 300 t/h' ),
			'product_of_interest' => array(
				'label'       => 'Producto de interés',
				'placeholder' => 'Seleccione una línea',
				'options'     => array(
					'Transportador de banda',
					'Transportador de tornillo',
					'Elevador de cangilones',
					'Transportador apilador',
					'Cargador de barcos',
					'Silo (minería / terminal)',
					'Componentes de transportador',
					'Otro / Por definir',
				),
			),
			'project_details'    => array( 'label' => 'Detalles del proyecto', 'placeholder' => 'Material, distancia, inclinación y condiciones del sitio' ),
			'_submit'            => array( 'label' => 'Enviar consulta' ),
			'_required'          => array( 'message' => 'Este campo es obligatorio' ),
			'_email'             => array( 'message' => 'Introduzca una dirección de correo válida' ),
			'_success'           => array( 'message' => 'Gracias. Hemos recibido su consulta. Nuestro equipo se pondrá en contacto con usted en breve.' ),
		),
		'ar' => array(
			'full_name'          => array( 'label' => 'الاسم الكامل', 'placeholder' => 'اسمك' ),
			'work_email'         => array( 'label' => 'البريد الإلكتروني المهني', 'placeholder' => 'name@company.com' ),
			'company'            => array( 'label' => 'الشركة', 'placeholder' => 'اسم الشركة' ),
			'phone_whatsapp'     => array( 'label' => 'الهاتف / واتساب', 'placeholder' => '+00 000 000 0000' ),
			'country'            => array( 'label' => 'البلد', 'placeholder' => 'البلد / المنطقة' ),
			'required_capacity'  => array( 'label' => 'السعة المطلوبة', 'placeholder' => 'مثال: 300 طن/ساعة' ),
			'product_of_interest' => array(
				'label'       => 'المنتج المطلوب',
				'placeholder' => 'اختر خط الإنتاج',
				'options'     => array(
					'سير ناقل',
					'ناقل لولبي',
					'مصعد بالدلاء',
					'ناقل تكديس',
					'محمل سفن',
					'صومعة (تعدين / محطة)',
					'مكونات الناقل',
					'أخرى / غير محدد',
				),
			),
			'project_details'    => array( 'label' => 'تفاصيل المشروع', 'placeholder' => 'المادة والمسافة والميل وظروف الموقع' ),
			'_submit'            => array( 'label' => 'إرسال الاستفسار' ),
			'_required'          => array( 'message' => 'هذا الحقل مطلوب' ),
			'_email'             => array( 'message' => 'يرجى إدخال بريد إلكتروني صحيح' ),
			'_success'           => array( 'message' => 'شكرًا لك. تم استلام استفسارك وسيتواصل فريقنا معك قريبًا.' ),
		),
	);
}

/**
 * Get translations for the current language.
 *
 * @return array<string, array<string, string|array<int, string>>>
 */
function jsxn_fluentform_current_strings() {
	$strings = jsxn_fluentform_strings();
	$lang    = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'en';

	if ( ! $lang || ! isset( $strings[ $lang ] ) ) {
		$lang = 'en';
	}

	return $strings[ $lang ];
}

/**
 * English source strings, used to detect untouched form fields.
 *
 * @return array<string, array<string, string|array<int, string>>>
 */
function jsxn_fluentform_source_strings() {
	$strings = jsxn_fluentform_strings();

	return isset( $strings['en'] ) ? $strings['en'] : array();
}

/**
 * Whether a rendered value may be replaced by the localized one.
 *
 * The form is shared by all languages, so the only reliable signal that an
 * editor did not customize a field is that it still holds the English
 * source copy (or nothing at all). Anything else is treated as deliberate
 * and left untouched.
 *
 * @param string $current Value currently stored on the field.
 * @param string $source  English source value.
 * @return bool
 */
function jsxn_fluentform_should_translate( $current, $source ) {
	$current = trim( (string) $current );

	return '' === $current || $current === (string) $source;
}

/**
 * Rewrite field label, placeholder, help text, validation messages and options.
 *
 * @param array $field Fluent Forms field data.
 * @return array
 */
function jsxn_fluentform_translate_field( $field ) {
	if ( ! is_array( $field ) || empty( $field['element'] ) ) {
		return $field;
	}

	$strings = jsxn_fluentform_current_strings();
	$source  = jsxn_fluentform_source_strings();
	$name    = isset( $field['settings']['name'] ) ? $field['settings']['name'] : '';

	if ( ! $name && isset( $field['attributes']['name'] ) ) {
		$name = $field['attributes']['name'];
	}

	if ( ! $name || ! isset( $strings[ $name ] ) ) {
		return $field;
	}

	$translation = $strings[ $name ];
	$english     = isset( $source[ $name ] ) ? $source[ $name ] : array();

	if ( isset( $translation['label'] ) ) {
		$current_label = isset( $field['settings']['label'] ) ? $field['settings']['label'] : '';
		$english_label = isset( $english['label'] ) ? $english['label'] : '';

		if ( jsxn_fluentform_should_translate( $current_label, $english_label ) ) {
			$field['settings']['label']             = $translation['label'];
			$field['settings']['admin_field_label'] = $translation['label'];
		}
	}

	if ( isset( $translation['placeholder'] ) ) {
		$current_placeholder = isset( $field['attributes']['placeholder'] )
			? $field['attributes']['placeholder']
			: ( isset( $field['settings']['placeholder'] ) ? $field['settings']['placeholder'] : '' );
		$english_placeholder = isset( $english['placeholder'] ) ? $english['placeholder'] : '';

		if ( jsxn_fluentform_should_translate( $current_placeholder, $english_placeholder ) ) {
			$field['attributes']['placeholder'] = $translation['placeholder'];
			$field['settings']['placeholder']   = $translation['placeholder'];
		}
	}

	if ( isset( $translation['options'] ) && isset( $field['settings']['advanced_options'] ) ) {
		foreach ( $field['settings']['advanced_options'] as $index => $option ) {
			if ( ! isset( $translation['options'][ $index ] ) ) {
				continue;
			}

			$current_option = isset( $option['label'] ) ? $option['label'] : '';
			$english_option = isset( $english['options'][ $index ] ) ? $english['options'][ $index ] : '';

			if ( jsxn_fluentform_should_translate( $current_option, $english_option ) ) {
				$field['settings']['advanced_options'][ $index ]['label'] = $translation['options'][ $index ];
			}
		}
	}

	if ( isset( $field['settings']['validation_rules'] ) && is_array( $field['settings']['validation_rules'] ) ) {
		foreach ( $field['settings']['validation_rules'] as $rule => $config ) {
			if ( ! in_array( $rule, array( 'required', 'email' ), true ) ) {
				continue;
			}

			$key = '_' . $rule;

			if ( ! isset( $strings[ $key ]['message'] ) ) {
				continue;
			}

			$current_message = isset( $config['message'] ) ? $config['message'] : '';
			$english_message = isset( $source[ $key ]['message'] ) ? $source[ $key ]['message'] : '';

			if ( jsxn_fluentform_should_translate( $current_message, $english_message ) ) {
				$field['settings']['validation_rules'][ $rule ]['message'] = $strings[ $key ]['message'];
			}
		}
	}

	return $field;
}

foreach ( array( 'input_text', 'input_email', 'input_number', 'textarea', 'select', 'radio', 'checkboxes' ) as $jsxn_ff_element ) {
	add_filter(
		'fluentform/rendering_field_data_' . $jsxn_ff_element,
		'jsxn_fluentform_translate_field',
		10,
		1
	);
}

/**
 * Translate the submit button label.
 *
 * @param array $field Button field data.
 * @return array
 */
function jsxn_fluentform_translate_button( $field ) {
	if ( ! is_array( $field ) || ! isset( $field['element'] ) || 'button' !== $field['element'] ) {
		return $field;
	}

	$strings = jsxn_fluentform_current_strings();
	$source  = jsxn_fluentform_source_strings();

	if ( ! isset( $strings['_submit']['label'] ) ) {
		return $field;
	}

	$current = isset( $field['settings']['button_ui']['text'] ) ? $field['settings']['button_ui']['text'] : '';
	$english = isset( $source['_submit']['label'] ) ? $source['_submit']['label'] : '';

	if ( jsxn_fluentform_should_translate( $current, $english ) ) {
		$field['settings']['button_ui']['text'] = $strings['_submit']['label'];
	}

	return $field;
}
add_filter( 'fluentform/rendering_field_data_button', 'jsxn_fluentform_translate_button', 10, 1 );

/**
 * Translate Fluent Forms global validation messages.
 *
 * @param array $messages Validation messages.
 * @return array
 */
function jsxn_fluentform_translate_messages( $messages ) {
	$strings = jsxn_fluentform_current_strings();

	if ( isset( $strings['_required']['message'] ) ) {
		$messages['required'] = $strings['_required']['message'];
	}

	if ( isset( $strings['_email']['message'] ) ) {
		$messages['email'] = $strings['_email']['message'];
	}

	return $messages;
}
add_filter( 'fluentform/form_submission_messages', 'jsxn_fluentform_translate_messages', 10, 1 );

/**
 * Whether the submitted form is a shared inquiry form.
 *
 * Forms 3 and 4 are the Project Inquiry and Quick Inquiry forms used by this
 * project. Their confirmation text must follow the current Polylang language
 * even when an older localized message was saved in the Fluent Forms form
 * settings. Other forms are only translated when they still use a known
 * success message from one of the theme's languages.
 *
 * @param object $form         Form object.
 * @param string $message      Stored confirmation message.
 * @return bool
 */
function jsxn_fluentform_is_inquiry_confirmation( $form, $message ) {
	$form_id = 0;

	if ( is_object( $form ) && isset( $form->id ) ) {
		$form_id = (int) $form->id;
	}

	if ( in_array( $form_id, array( 3, 4 ), true ) ) {
		return true;
	}

	$message = trim( (string) $message );

	if ( '' === $message ) {
		return false;
	}

	foreach ( jsxn_fluentform_strings() as $strings ) {
		$success = isset( $strings['_success']['message'] ) ? trim( (string) $strings['_success']['message'] ) : '';
		if ( $success && $success === $message ) {
			return true;
		}
	}

	return false;
}

/**
 * Translate the same-page confirmation message.
 *
 * The success text is a per-form setting, so it is not covered by the
 * rendering filters above. Fluent Forms 6.2+ exposes the confirmation
 * through this filter before the response is returned to the browser.
 *
 * @param array  $confirmation Confirmation settings.
 * @param array  $form_data    Submitted values.
 * @param object $form         Form object.
 * @return array
 */
function jsxn_fluentform_translate_confirmation( $confirmation, $form_data, $form ) {
	if ( ! is_array( $confirmation ) || empty( $confirmation['messageToShow'] ) ) {
		return $confirmation;
	}

	if ( isset( $confirmation['redirectTo'] ) && 'samePage' !== $confirmation['redirectTo'] ) {
		return $confirmation;
	}

	$strings = jsxn_fluentform_current_strings();

	if ( empty( $strings['_success']['message'] ) ) {
		return $confirmation;
	}

	if ( ! jsxn_fluentform_is_inquiry_confirmation( $form, $confirmation['messageToShow'] ) ) {
		return $confirmation;
	}

	$confirmation['messageToShow'] = $strings['_success']['message'];

	return $confirmation;
}
add_filter( 'fluentform/form_submission_confirmation', 'jsxn_fluentform_translate_confirmation', 10, 3 );
