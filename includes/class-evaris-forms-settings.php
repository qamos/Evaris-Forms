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
}
