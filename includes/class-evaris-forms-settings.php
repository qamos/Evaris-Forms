<?php
/**
 * Класс для работы с настройками
 *
 * @package Evaris_Forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Evaris_Forms_Settings {

	/**
	 * Регистрация настроек
	 */
	public static function register_settings() {
		// Telegram секция
		add_settings_section(
			'evaris_forms_telegram_section',
			__( 'Telegram Settings', 'evaris-forms' ),
			array( __CLASS__, 'telegram_section_callback' ),
			'evaris-forms'
		);

		// Email секция
		add_settings_section(
			'evaris_forms_email_section',
			__( 'Email Settings', 'evaris-forms' ),
			array( __CLASS__, 'email_section_callback' ),
			'evaris-forms'
		);

		// Общие настройки
		add_settings_section(
			'evaris_forms_general_section',
			__( 'Form Settings', 'evaris-forms' ),
			array( __CLASS__, 'general_section_callback' ),
			'evaris-forms'
		);

		// Настройки дизайна
		add_settings_section(
			'evaris_forms_design_section',
			__( 'Design Settings', 'evaris-forms' ),
			array( __CLASS__, 'design_section_callback' ),
			'evaris-forms'
		);

		// Поля Telegram
		register_setting( 'evaris_forms_settings', 'evaris_forms_enable_telegram' );
		add_settings_field(
			'evaris_forms_enable_telegram',
			__( 'Enable Telegram', 'evaris-forms' ),
			array( __CLASS__, 'checkbox_field' ),
			'evaris-forms',
			'evaris_forms_telegram_section',
			array( 'name' => 'evaris_forms_enable_telegram', 'description' => __( 'Send notifications to Telegram', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_telegram_bot_token', 'sanitize_text_field' );
		add_settings_field(
			'evaris_forms_telegram_bot_token',
			__( 'Bot Token', 'evaris-forms' ),
			array( __CLASS__, 'text_field' ),
			'evaris-forms',
			'evaris_forms_telegram_section',
			array( 'name' => 'evaris_forms_telegram_bot_token', 'description' => __( 'Get it from @BotFather', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_telegram_chat_id', 'sanitize_text_field' );
		add_settings_field(
			'evaris_forms_telegram_chat_id',
			__( 'Chat ID', 'evaris-forms' ),
			array( __CLASS__, 'text_field' ),
			'evaris-forms',
			'evaris_forms_telegram_section',
			array( 'name' => 'evaris_forms_telegram_chat_id', 'description' => __( 'Your chat/group ID. Use @userinfobot to get it.', 'evaris-forms' ) )
		);

		// Поля Email
		register_setting( 'evaris_forms_settings', 'evaris_forms_enable_email' );
		add_settings_field(
			'evaris_forms_enable_email',
			__( 'Enable Email', 'evaris-forms' ),
			array( __CLASS__, 'checkbox_field' ),
			'evaris-forms',
			'evaris_forms_email_section',
			array( 'name' => 'evaris_forms_enable_email', 'description' => __( 'Send notifications to Email', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_email_to', 'sanitize_email' );
		add_settings_field(
			'evaris_forms_email_to',
			__( 'Email To', 'evaris-forms' ),
			array( __CLASS__, 'text_field' ),
			'evaris-forms',
			'evaris_forms_email_section',
			array( 'name' => 'evaris_forms_email_to', 'description' => __( 'Email address to receive notifications', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_email_subject', 'sanitize_text_field' );
		add_settings_field(
			'evaris_forms_email_subject',
			__( 'Email Subject', 'evaris-forms' ),
			array( __CLASS__, 'text_field' ),
			'evaris-forms',
			'evaris_forms_email_section',
			array( 'name' => 'evaris_forms_email_subject', 'description' => __( 'Subject line for email notifications', 'evaris-forms' ) )
		);

		// Общие поля
		register_setting( 'evaris_forms_settings', 'evaris_forms_save_to_db' );
		add_settings_field(
			'evaris_forms_save_to_db',
			__( 'Save to Database', 'evaris-forms' ),
			array( __CLASS__, 'checkbox_field' ),
			'evaris-forms',
			'evaris_forms_general_section',
			array( 'name' => 'evaris_forms_save_to_db', 'description' => __( 'Save submissions to database', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_success_message', 'sanitize_text_field' );
		add_settings_field(
			'evaris_forms_success_message',
			__( 'Success Message', 'evaris-forms' ),
			array( __CLASS__, 'text_field' ),
			'evaris-forms',
			'evaris_forms_general_section',
			array( 'name' => 'evaris_forms_success_message', 'description' => __( 'Message shown after successful submission', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_error_message', 'sanitize_text_field' );
		add_settings_field(
			'evaris_forms_error_message',
			__( 'Error Message', 'evaris-forms' ),
			array( __CLASS__, 'text_field' ),
			'evaris-forms',
			'evaris_forms_general_section',
			array( 'name' => 'evaris_forms_error_message', 'description' => __( 'Message shown when submission fails', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_form_title', 'sanitize_text_field' );
		add_settings_field(
			'evaris_forms_form_title',
			__( 'Form Title', 'evaris-forms' ),
			array( __CLASS__, 'text_field' ),
			'evaris-forms',
			'evaris_forms_general_section',
			array( 'name' => 'evaris_forms_form_title', 'description' => __( 'Default title for contact forms (can be overridden in shortcode)', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_show_labels' );
		add_settings_field(
			'evaris_forms_show_labels',
			__( 'Show Field Labels', 'evaris-forms' ),
			array( __CLASS__, 'checkbox_field' ),
			'evaris-forms',
			'evaris_forms_general_section',
			array( 'name' => 'evaris_forms_show_labels', 'description' => __( 'Show labels above input fields. If disabled, only placeholders will be shown.', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_default_required_fields', array( __CLASS__, 'sanitize_required_fields' ) );
		add_settings_field(
			'evaris_forms_default_required_fields',
			__( 'Default Required Fields', 'evaris-forms' ),
			array( __CLASS__, 'required_fields_field' ),
			'evaris-forms',
			'evaris_forms_general_section',
			array( 'name' => 'evaris_forms_default_required_fields', 'description' => __( 'Select which fields should be required by default. Can be overridden in shortcode.', 'evaris-forms' ) )
		);

		register_setting( 'evaris_forms_settings', 'evaris_forms_button_text', 'sanitize_text_field' );
		add_settings_field(
			'evaris_forms_button_text',
			__( 'Button Text', 'evaris-forms' ),
			array( __CLASS__, 'text_field' ),
			'evaris-forms',
			'evaris_forms_general_section',
			array( 'name' => 'evaris_forms_button_text', 'description' => __( 'Submit button text', 'evaris-forms' ) )
		);

		// Поля дизайна
		register_setting( 'evaris_forms_settings', 'evaris_forms_primary_color', 'sanitize_hex_color' );
		add_settings_field(
			'evaris_forms_primary_color',
			__( 'Primary Color', 'evaris-forms' ),
			array( __CLASS__, 'color_field' ),
			'evaris-forms',
			'evaris_forms_design_section',
			array( 'name' => 'evaris_forms_primary_color', 'description' => __( 'Main color for buttons and accents (default: #e84c3d)', 'evaris-forms' ) )
		);

		// Настройки полей
		add_settings_section(
			'evaris_forms_fields_section',
			__( 'Field Labels & Placeholders', 'evaris-forms' ),
			array( __CLASS__, 'fields_section_callback' ),
			'evaris-forms'
		);

		// Labels для полей
		$field_labels = array(
			'name'    => __( 'Name', 'evaris-forms' ),
			'email'   => __( 'Email', 'evaris-forms' ),
			'phone'   => __( 'Phone', 'evaris-forms' ),
			'message' => __( 'Message', 'evaris-forms' ),
			'subject' => __( 'Subject', 'evaris-forms' ),
			'company' => __( 'Company', 'evaris-forms' ),
		);

		foreach ( $field_labels as $field => $default_label ) {
			register_setting( 'evaris_forms_settings', 'evaris_forms_label_' . $field, 'sanitize_text_field' );
			add_settings_field(
				'evaris_forms_label_' . $field,
				sprintf( __( '%s Label', 'evaris-forms' ), $default_label ),
				array( __CLASS__, 'text_field' ),
				'evaris-forms',
				'evaris_forms_fields_section',
				array( 'name' => 'evaris_forms_label_' . $field, 'description' => sprintf( __( 'Label text for %s field', 'evaris-forms' ), strtolower( $default_label ) ) )
			);
		}

		// Placeholders для полей
		$field_placeholders = array(
			'name'    => __( 'Your name', 'evaris-forms' ),
			'email'   => __( 'your@email.com', 'evaris-forms' ),
			'phone'   => __( '+7 (999) 123-45-67', 'evaris-forms' ),
			'message' => __( 'Your message...', 'evaris-forms' ),
			'subject' => __( 'Subject', 'evaris-forms' ),
			'company' => __( 'Company name', 'evaris-forms' ),
		);

		foreach ( $field_placeholders as $field => $default_placeholder ) {
			register_setting( 'evaris_forms_settings', 'evaris_forms_placeholder_' . $field, 'sanitize_text_field' );
			add_settings_field(
				'evaris_forms_placeholder_' . $field,
				sprintf( __( '%s Placeholder', 'evaris-forms' ), $field_labels[ $field ] ),
				array( __CLASS__, 'text_field' ),
				'evaris-forms',
				'evaris_forms_fields_section',
				array( 'name' => 'evaris_forms_placeholder_' . $field, 'description' => sprintf( __( 'Placeholder text for %s field', 'evaris-forms' ), strtolower( $field_labels[ $field ] ) ) )
			);
		}
	}

	/**
	 * Callback для секции Telegram
	 */
	public static function telegram_section_callback() {
		echo '<p>' . esc_html__( 'Configure Telegram bot to receive instant notifications.', 'evaris-forms' ) . '</p>';
	}

	/**
	 * Callback для секции Email
	 */
	public static function email_section_callback() {
		echo '<p>' . esc_html__( 'Configure email notifications for form submissions.', 'evaris-forms' ) . '</p>';
	}

	/**
	 * Callback для общей секции
	 */
	public static function general_section_callback() {
		echo '<p>' . esc_html__( 'General form settings and messages.', 'evaris-forms' ) . '</p>';
	}

	/**
	 * Callback для секции дизайна
	 */
	public static function design_section_callback() {
		echo '<p>' . esc_html__( 'Customize the appearance of your forms.', 'evaris-forms' ) . '</p>';
	}

	/**
	 * Callback для секции полей
	 */
	public static function fields_section_callback() {
		echo '<p>' . esc_html__( 'Customize field labels and placeholder texts. Leave empty to use default values.', 'evaris-forms' ) . '</p>';
	}

	/**
	 * Текстовое поле
	 */
	public static function text_field( $args ) {
		$value = get_option( $args['name'], '' );
		printf(
			'<input type="text" name="%s" value="%s" class="regular-text" />',
			esc_attr( $args['name'] ),
			esc_attr( $value )
		);
		if ( ! empty( $args['description'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
		}
	}

	/**
	 * Чекбокс
	 */
	public static function checkbox_field( $args ) {
		$value = get_option( $args['name'], false );
		printf(
			'<input type="checkbox" name="%s" value="1" %s />',
			esc_attr( $args['name'] ),
			checked( $value, true, false )
		);
		if ( ! empty( $args['description'] ) ) {
			printf( '<span class="description">%s</span>', esc_html( $args['description'] ) );
		}
	}

	/**
	 * Поле выбора цвета
	 */
	public static function color_field( $args ) {
		$value = get_option( $args['name'], '#e84c3d' );
		printf(
			'<input type="color" name="%s" value="%s" class="evaris-color-picker" />',
			esc_attr( $args['name'] ),
			esc_attr( $value )
		);
		if ( ! empty( $args['description'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
		}
	}

	/**
	 * Поле выбора обязательных полей
	 */
	public static function required_fields_field( $args ) {
		$value = get_option( $args['name'], array( 'email' ) );
		if ( ! is_array( $value ) ) {
			$value = array();
		}

		$fields = array(
			'name'    => __( 'Name', 'evaris-forms' ),
			'email'   => __( 'Email', 'evaris-forms' ),
			'phone'   => __( 'Phone', 'evaris-forms' ),
			'message' => __( 'Message', 'evaris-forms' ),
			'subject' => __( 'Subject', 'evaris-forms' ),
			'company' => __( 'Company', 'evaris-forms' ),
		);

		echo '<div style="display: flex; flex-wrap: wrap; gap: 15px;">';
		foreach ( $fields as $field => $label ) {
			$checked = in_array( $field, $value ) ? 'checked' : '';
			printf(
				'<label style="display: flex; align-items: center; gap: 5px;"><input type="checkbox" name="%s[]" value="%s" %s /> %s</label>',
				esc_attr( $args['name'] ),
				esc_attr( $field ),
				$checked,
				esc_html( $label )
			);
		}
		echo '</div>';

		if ( ! empty( $args['description'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
		}
	}

	/**
	 * Санитизация обязательных полей
	 */
	public static function sanitize_required_fields( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$allowed_fields = array( 'name', 'email', 'phone', 'message', 'subject', 'company' );
		return array_intersect( $input, $allowed_fields );
	}
}
