<?php
/**
 * Класс для работы с Telegram API
 *
 * @package Evaris_Forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Evaris_Forms_Telegram {

	/**
	 * URL API Telegram
	 */
	const API_URL = 'https://api.telegram.org/bot';

	/**
	 * Отправка сообщения в Telegram
	 *
	 * @param array $data Данные формы
	 * @return bool|WP_Error
	 */
	public static function send( $data ) {
		$bot_token = get_option( 'evaris_forms_telegram_bot_token' );
		$chat_id   = get_option( 'evaris_forms_telegram_chat_id' );

		if ( empty( $bot_token ) || empty( $chat_id ) ) {
			return new WP_Error( 'missing_credentials', __( 'Telegram bot token or chat ID is missing', 'evaris-forms' ) );
		}

		$message = self::format_message( $data );
		$url     = self::API_URL . $bot_token . '/sendMessage';

		$response = wp_remote_post( $url, array(
			'body' => array(
				'chat_id'    => $chat_id,
				'text'       => $message,
				'parse_mode' => 'HTML',
			),
			'timeout' => 10,
		) );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( empty( $body['ok'] ) ) {
			$error_message = isset( $body['description'] ) ? $body['description'] : __( 'Unknown Telegram error', 'evaris-forms' );
			return new WP_Error( 'telegram_error', $error_message );
		}

		return true;
	}

	/**
	 * Форматирование сообщения
	 *
	 * @param array $data Данные формы
	 * @return string
	 */
	private static function format_message( $data ) {
		$site_name = get_bloginfo( 'name' );
		$message   = "📩 <b>" . __( 'New form submission', 'evaris-forms' ) . "</b>\n";
		$message  .= "🌐 <b>" . __( 'Site:', 'evaris-forms' ) . "</b> " . esc_html( $site_name ) . "\n\n";

		if ( ! empty( $data['name'] ) ) {
			$message .= "👤 <b>" . __( 'Name:', 'evaris-forms' ) . "</b> " . esc_html( $data['name'] ) . "\n";
		}

		if ( ! empty( $data['email'] ) ) {
			$message .= "📧 <b>" . __( 'Email:', 'evaris-forms' ) . "</b> " . esc_html( $data['email'] ) . "\n";
		}

		if ( ! empty( $data['phone'] ) ) {
			$message .= "📱 <b>" . __( 'Phone:', 'evaris-forms' ) . "</b> " . esc_html( $data['phone'] ) . "\n";
		}

		if ( ! empty( $data['message'] ) ) {
			$message .= "\n💬 <b>" . __( 'Message:', 'evaris-forms' ) . "</b>\n" . esc_html( $data['message'] ) . "\n";
		}

		// Дополнительные поля
		if ( ! empty( $data['extra_data'] ) && is_array( $data['extra_data'] ) ) {
			$message .= "\n📋 <b>" . __( 'Additional info:', 'evaris-forms' ) . "</b>\n";
			foreach ( $data['extra_data'] as $key => $value ) {
				$message .= "• <b>" . esc_html( $key ) . ":</b> " . esc_html( $value ) . "\n";
			}
		}

		if ( ! empty( $data['page_url'] ) ) {
			$message .= "\n🔗 <b>" . __( 'Page:', 'evaris-forms' ) . "</b> " . esc_url( $data['page_url'] );
		}

		$message .= "\n\n⏰ " . current_time( 'd.m.Y H:i:s' );

		return $message;
	}

	/**
	 * Тест подключения к Telegram
	 *
	 * @return bool|WP_Error
	 */
	public static function test_connection() {
		$bot_token = get_option( 'evaris_forms_telegram_bot_token' );
		$chat_id   = get_option( 'evaris_forms_telegram_chat_id' );

		if ( empty( $bot_token ) || empty( $chat_id ) ) {
			return new WP_Error( 'missing_credentials', __( 'Please enter Bot Token and Chat ID', 'evaris-forms' ) );
		}

		$test_data = array(
			'name'     => 'Test User',
			'email'    => 'test@example.com',
			'message'  => __( 'This is a test message from Evaris Forms plugin. If you see this, the connection is working!', 'evaris-forms' ),
			'page_url' => home_url(),
		);

		return self::send( $test_data );
	}
}
