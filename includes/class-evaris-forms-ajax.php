<?php
/**
 * Класс для обработки AJAX запросов
 *
 * @package Evaris_Forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Evaris_Forms_Ajax {

	/**
	 * Конструктор
	 */
	public function __construct() {
		add_action( 'wp_ajax_evaris_forms_submit', array( $this, 'handle_submission' ) );
		add_action( 'wp_ajax_nopriv_evaris_forms_submit', array( $this, 'handle_submission' ) );
		add_action( 'wp_ajax_evaris_forms_test_telegram', array( $this, 'test_telegram' ) );
	}

	/**
	 * Обработка отправки формы
	 */
	public function handle_submission() {
		// Проверка nonce
		if ( ! wp_verify_nonce( $_POST['evaris_forms_nonce'], 'evaris_forms_nonce' ) ) {
			wp_send_json_error( array(
				'message' => __( 'Security check failed', 'evaris-forms' ),
			) );
		}

		// Сбор данных
		$data = array(
			'form_id'    => sanitize_text_field( $_POST['form_id'] ?? '' ),
			'name'       => sanitize_text_field( $_POST['name'] ?? '' ),
			'email'      => sanitize_email( $_POST['email'] ?? '' ),
			'phone'      => sanitize_text_field( $_POST['phone'] ?? '' ),
			'message'    => sanitize_textarea_field( $_POST['message'] ?? '' ),
			'page_url'   => esc_url_raw( $_POST['page_url'] ?? '' ),
			'ip_address' => $this->get_client_ip(),
			'user_agent' => sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ?? '' ),
		);

		// Дополнительные поля
		$extra_fields = array( 'subject', 'company' );
		$extra_data   = array();
		foreach ( $extra_fields as $field ) {
			if ( ! empty( $_POST[ $field ] ) ) {
				$extra_data[ $field ] = sanitize_text_field( $_POST[ $field ] );
			}
		}
		$data['extra_data'] = $extra_data;

		// Валидация
		if ( empty( $data['email'] ) && empty( $data['phone'] ) ) {
			wp_send_json_error( array(
				'message' => __( 'Please provide email or phone number', 'evaris-forms' ),
			) );
		}

		$telegram_sent = false;
		$email_sent    = false;

		// Отправка в Telegram
		if ( get_option( 'evaris_forms_enable_telegram' ) ) {
			$result = Evaris_Forms_Telegram::send( $data );
			$telegram_sent = ( $result === true );
		}

		// Отправка на Email
		if ( get_option( 'evaris_forms_enable_email' ) ) {
			$email_sent = $this->send_email( $data );
		}

		// Сохранение в БД
		if ( get_option( 'evaris_forms_save_to_db' ) ) {
			$this->save_to_database( $data, $telegram_sent, $email_sent );
		}

		// Результат
		if ( $telegram_sent || $email_sent || get_option( 'evaris_forms_save_to_db' ) ) {
			wp_send_json_success( array(
				'message' => get_option( 'evaris_forms_success_message', __( 'Thank you! Your message has been sent.', 'evaris-forms' ) ),
			) );
		} else {
			wp_send_json_error( array(
				'message' => get_option( 'evaris_forms_error_message', __( 'Something went wrong. Please try again.', 'evaris-forms' ) ),
			) );
		}
	}

	/**
	 * Отправка Email
	 *
	 * @param array $data Данные формы
	 * @return bool
	 */
	private function send_email( $data ) {
		$to      = get_option( 'evaris_forms_email_to', get_option( 'admin_email' ) );
		$subject = get_option( 'evaris_forms_email_subject', __( 'New form submission', 'evaris-forms' ) );
		$subject = $subject . ' - ' . get_bloginfo( 'name' );

		$message = $this->format_email_message( $data );

		$headers = array(
			'Content-Type: text/html; charset=UTF-8',
		);

		if ( ! empty( $data['email'] ) ) {
			$headers[] = 'Reply-To: ' . $data['email'];
		}

		return wp_mail( $to, $subject, $message, $headers );
	}

	/**
	 * Форматирование Email сообщения
	 *
	 * @param array $data Данные формы
	 * @return string
	 */
	private function format_email_message( $data ) {
		$message = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
		$message .= '<div style="max-width: 600px; margin: 0 auto; padding: 20px;">';
		$primary_color = get_option( 'evaris_forms_primary_color', '#e84c3d' );
		$message .= '<h2 style="color: ' . esc_attr( $primary_color ) . '; border-bottom: 2px solid ' . esc_attr( $primary_color ) . '; padding-bottom: 10px;">' . __( 'New form submission', 'evaris-forms' ) . '</h2>';
		$message .= '<table style="width: 100%; border-collapse: collapse;">';

		if ( ! empty( $data['name'] ) ) {
			$message .= '<tr><td style="padding: 10px 0; border-bottom: 1px solid #eee;"><strong>' . __( 'Name:', 'evaris-forms' ) . '</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #eee;">' . esc_html( $data['name'] ) . '</td></tr>';
		}

		if ( ! empty( $data['email'] ) ) {
			$message .= '<tr><td style="padding: 10px 0; border-bottom: 1px solid #eee;"><strong>' . __( 'Email:', 'evaris-forms' ) . '</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #eee;"><a href="mailto:' . esc_attr( $data['email'] ) . '">' . esc_html( $data['email'] ) . '</a></td></tr>';
		}

		if ( ! empty( $data['phone'] ) ) {
			$message .= '<tr><td style="padding: 10px 0; border-bottom: 1px solid #eee;"><strong>' . __( 'Phone:', 'evaris-forms' ) . '</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #eee;"><a href="tel:' . esc_attr( $data['phone'] ) . '">' . esc_html( $data['phone'] ) . '</a></td></tr>';
		}

		if ( ! empty( $data['message'] ) ) {
			$message .= '<tr><td style="padding: 10px 0; border-bottom: 1px solid #eee; vertical-align: top;"><strong>' . __( 'Message:', 'evaris-forms' ) . '</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #eee;">' . nl2br( esc_html( $data['message'] ) ) . '</td></tr>';
		}

		// Дополнительные поля
		if ( ! empty( $data['extra_data'] ) ) {
			foreach ( $data['extra_data'] as $key => $value ) {
				$message .= '<tr><td style="padding: 10px 0; border-bottom: 1px solid #eee;"><strong>' . esc_html( ucfirst( $key ) ) . ':</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #eee;">' . esc_html( $value ) . '</td></tr>';
			}
		}

		if ( ! empty( $data['page_url'] ) ) {
			$message .= '<tr><td style="padding: 10px 0; border-bottom: 1px solid #eee;"><strong>' . __( 'Page:', 'evaris-forms' ) . '</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #eee;"><a href="' . esc_url( $data['page_url'] ) . '">' . esc_html( $data['page_url'] ) . '</a></td></tr>';
		}

		$message .= '</table>';
		$message .= '<p style="margin-top: 20px; color: #888; font-size: 12px;">' . __( 'Sent from', 'evaris-forms' ) . ' ' . get_bloginfo( 'name' ) . ' | ' . current_time( 'd.m.Y H:i:s' ) . '</p>';
		$message .= '</div></body></html>';

		return $message;
	}

	/**
	 * Сохранение в базу данных
	 *
	 * @param array $data          Данные формы
	 * @param bool  $telegram_sent Отправлено в Telegram
	 * @param bool  $email_sent    Отправлено на Email
	 */
	private function save_to_database( $data, $telegram_sent, $email_sent ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'evaris_forms_submissions';

		$wpdb->insert(
			$table_name,
			array(
				'form_id'       => $data['form_id'],
				'name'          => $data['name'],
				'email'         => $data['email'],
				'phone'         => $data['phone'],
				'message'       => $data['message'],
				'extra_data'    => maybe_serialize( $data['extra_data'] ),
				'page_url'      => $data['page_url'],
				'ip_address'    => $data['ip_address'],
				'user_agent'    => $data['user_agent'],
				'telegram_sent' => $telegram_sent ? 1 : 0,
				'email_sent'    => $email_sent ? 1 : 0,
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d' )
		);
	}

	/**
	 * Получение IP клиента
	 *
	 * @return string
	 */
	private function get_client_ip() {
		$ip_keys = array( 'HTTP_CF_CONNECTING_IP', 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR' );
		
		foreach ( $ip_keys as $key ) {
			if ( ! empty( $_SERVER[ $key ] ) ) {
				$ip = sanitize_text_field( $_SERVER[ $key ] );
				if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
					return $ip;
				}
			}
		}
		
		return '0.0.0.0';
	}

	/**
	 * Тест подключения Telegram
	 */
	public function test_telegram() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied', 'evaris-forms' ) ) );
		}

		$result = Evaris_Forms_Telegram::test_connection();

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'message' => __( 'Test message sent successfully!', 'evaris-forms' ) ) );
	}
}

// Инициализация
new Evaris_Forms_Ajax();
