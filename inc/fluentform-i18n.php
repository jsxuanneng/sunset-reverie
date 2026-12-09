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
					'Heavy Duty Belt Conveyor',
					'Troughed Belt Conveyor',
					'Overland Belt Conveyor',
					'Conveyor Idlers',
					'Conveyor Pulleys',
					'Other / Not sure yet',
				),
			),
			'project_details'    => array( 'label' => 'Project Details', 'placeholder' => 'Material, distance, incline, site conditions and any drawings' ),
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
					'Schwerlast-Gurtförderer',
					'Muldenförderer',
					'Fernförderer',
					'Förderrollen',
					'Fördertrommeln',
					'Sonstiges / noch unklar',
				),
			),
			'project_details'    => array( 'label' => 'Projektdetails', 'placeholder' => 'Material, Entfernung, Steigung, Standortbedingungen und Zeichnungen' ),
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
					'Тяжёлый ленточный конвейер',
					'Лотковый конвейер',
					'Магистральный конвейер',
					'Конвейерные ролики',
					'Конвейерные барабаны',
					'Другое / пока не знаю',
				),
			),
			'project_details'    => array( 'label' => 'Детали проекта', 'placeholder' => 'Материал, расстояние, уклон, условия площадки и чертежи' ),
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
					'重型皮带输送机',
					'槽型皮带输送机',
					'长距离皮带输送机',
					'输送机托辊',
					'输送机滚筒',
					'其他 / 暂不确定',
				),
			),
			'project_details'    => array( 'label' => '项目详情', 'placeholder' => '物料、距离、倾角、现场条件及相关图纸' ),
			'_submit'            => array( 'label' => '提交询盘' ),
			'_required'          => array( 'message' => '此项为必填项' ),
			'_email'             => array( 'message' => '请输入有效的邮箱地址' ),
			'_success'           => array( 'message' => '感谢您的询盘，我们已收到您的信息，团队将尽快与您联系。' ),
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
	$name    = isset( $field['settings']['name'] ) ? $field['settings']['name'] : '';

	if ( ! $name && isset( $field['attributes']['name'] ) ) {
		$name = $field['attributes']['name'];
	}

	if ( ! $name || ! isset( $strings[ $name ] ) ) {
		return $field;
	}

	$translation = $strings[ $name ];

	if ( isset( $translation['label'] ) ) {
		$field['settings']['label']             = $translation['label'];
		$field['settings']['admin_field_label'] = $translation['label'];
	}

	if ( isset( $translation['placeholder'] ) ) {
		$field['attributes']['placeholder'] = $translation['placeholder'];
		$field['settings']['placeholder']   = $translation['placeholder'];
	}

	if ( isset( $translation['options'] ) && isset( $field['settings']['advanced_options'] ) ) {
		foreach ( $field['settings']['advanced_options'] as $index => $option ) {
			if ( isset( $translation['options'][ $index ] ) ) {
				$field['settings']['advanced_options'][ $index ]['label'] = $translation['options'][ $index ];
			}
		}
	}

	if ( isset( $field['settings']['validation_rules'] ) && is_array( $field['settings']['validation_rules'] ) ) {
		foreach ( $field['settings']['validation_rules'] as $rule => $config ) {
			if ( 'required' === $rule && isset( $strings['_required']['message'] ) ) {
				$field['settings']['validation_rules'][ $rule ]['message'] = $strings['_required']['message'];
			} elseif ( 'email' === $rule && isset( $strings['_email']['message'] ) ) {
				$field['settings']['validation_rules'][ $rule ]['message'] = $strings['_email']['message'];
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

	if ( isset( $strings['_submit']['label'] ) && isset( $field['settings']['button_ui']['text'] ) ) {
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

	$confirmation['messageToShow'] = $strings['_success']['message'];

	return $confirmation;
}
add_filter( 'fluentform/form_submission_confirmation', 'jsxn_fluentform_translate_confirmation', 10, 3 );
