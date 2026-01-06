<?php
/**
 * Plugin Name: Evaris Forms
 * Plugin URI: https://evaris.ru/products/evaris-forms/
 * Description: Простые формы с отправкой заявок в Telegram и на Email. Создано digital-агентством Evaris.
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: Evaris Digital Agency
 * Author URI: https://evaris.ru/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: evaris-forms
 * Domain Path: /languages
 */

// Защита от прямого доступа
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Константы плагина
define( 'EVARIS_FORMS_VERSION', '1.0.0' );
define( 'EVARIS_FORMS_PATH', plugin_dir_path( __FILE__ ) );
define( 'EVARIS_FORMS_URL', plugin_dir_url( __FILE__ ) );
define( 'EVARIS_FORMS_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Основной класс плагина
 */
class Evaris_Forms {

	/**
	 * Единственный экземпляр класса
	 */
	private static $instance = null;

	/**
	 * Получить экземпляр класса
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Конструктор
	 */
	private function __construct() {
		$this->load_dependencies();
		$this->init_hooks();
	}

	/**
	 * Загрузка зависимостей
	 */
	private function load_dependencies() {
		require_once EVARIS_FORMS_PATH . 'includes/class-evaris-forms-settings.php';
		require_once EVARIS_FORMS_PATH . 'includes/class-evaris-forms-telegram.php';
		require_once EVARIS_FORMS_PATH . 'includes/class-evaris-forms-shortcode.php';
		require_once EVARIS_FORMS_PATH . 'includes/class-evaris-forms-ajax.php';
	}

	/**
	 * Инициализация хуков
	 */
	private function init_hooks() {
		// Активация/деактивация
		register_activation_hook( __FILE__, array( $this, 'activate' ) );
		register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );

		// Инициализация
		add_action( 'init', array( $this, 'init' ) );
		add_action( 'admin_init', array( $this, 'admin_init' ) );

		// Подключение ресурсов
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_enqueue_scripts' ) );

		// Меню админки
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );

		// Ссылки на странице плагинов
		add_filter( 'plugin_action_links_' . EVARIS_FORMS_BASENAME, array( $this, 'plugin_action_links' ) );
	}

	/**
	 * Активация плагина
	 */
	public function activate() {
		// Создаем таблицу для хранения заявок
		global $wpdb;
		$table_name = $wpdb->prefix . 'evaris_forms_submissions';
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			form_id varchar(50) NOT NULL,
			name varchar(255) DEFAULT '',
			email varchar(255) DEFAULT '',
			phone varchar(50) DEFAULT '',
			message text,
			extra_data longtext,
			page_url varchar(500) DEFAULT '',
			ip_address varchar(45) DEFAULT '',
			user_agent varchar(500) DEFAULT '',
			telegram_sent tinyint(1) DEFAULT 0,
			email_sent tinyint(1) DEFAULT 0,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id)
		) $charset_collate;";

		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		dbDelta( $sql );

		// Настройки по умолчанию (русский язык)
		$defaults = array(
			'telegram_bot_token' => '',
			'telegram_chat_id'   => '',
			'email_to'           => get_option( 'admin_email' ),
			'email_subject'      => 'Новая заявка с сайта',
			'form_title'         => 'Свяжитесь с нами',
			'success_message'    => 'Спасибо! Ваше сообщение отправлено.',
			'error_message'      => 'Произошла ошибка. Пожалуйста, попробуйте еще раз.',
			'button_text'        => 'Отправить',
			'show_labels'        => true,
			'default_required_fields' => array( 'email' ),
			'enable_telegram'    => false,
			'enable_email'       => true,
			'save_to_db'         => true,
			'primary_color'      => '#e84c3d',
			// Labels
			'label_name'         => 'Имя',
			'label_email'        => 'Email',
			'label_phone'        => 'Телефон',
			'label_message'      => 'Сообщение',
			'label_subject'      => 'Тема',
			'label_company'      => 'Компания',
			// Placeholders
			'placeholder_name'   => 'Ваше имя',
			'placeholder_email'  => 'your@email.com',
			'placeholder_phone'  => '+7 (999) 123-45-67',
			'placeholder_message' => 'Ваше сообщение...',
			'placeholder_subject' => 'Тема сообщения',
			'placeholder_company' => 'Название компании',
		);

		foreach ( $defaults as $key => $value ) {
			if ( false === get_option( 'evaris_forms_' . $key ) ) {
				add_option( 'evaris_forms_' . $key, $value );
			}
		}

		// Очистка rewrite rules
		flush_rewrite_rules();
	}

	/**
	 * Деактивация плагина
	 */
	public function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Инициализация
	 */
	public function init() {
		load_plugin_textdomain( 'evaris-forms', false, dirname( EVARIS_FORMS_BASENAME ) . '/languages' );
	}

	/**
	 * Инициализация админки
	 */
	public function admin_init() {
		// Регистрация настроек
		Evaris_Forms_Settings::register_settings();
	}

	/**
	 * Подключение скриптов и стилей на фронте
	 */
	public function enqueue_scripts() {
		wp_enqueue_style(
			'evaris-forms',
			EVARIS_FORMS_URL . 'assets/css/evaris-forms.css',
			array(),
			EVARIS_FORMS_VERSION
		);

		// Добавляем кастомный цвет через inline стили
		$primary_color = get_option( 'evaris_forms_primary_color', '#e84c3d' );
		if ( empty( $primary_color ) ) {
			$primary_color = '#e84c3d';
		}
		$primary_color_dark = $this->darken_color( $primary_color, 10 );
		$primary_color_rgb = $this->hex_to_rgb( $primary_color );
		
		$custom_css = "
			.evaris-form-wrapper {
				--evaris-primary-color: {$primary_color} !important;
				--evaris-primary-color-dark: {$primary_color_dark} !important;
				--evaris-primary-color-rgb: {$primary_color_rgb} !important;
			}
			.evaris-form-button {
				background-color: {$primary_color} !important;
			}
			.evaris-form-button:hover {
				background-color: {$primary_color_dark} !important;
			}
			.evaris-form-required {
				color: {$primary_color} !important;
			}
			.evaris-form input[type=\"text\"]:focus,
			.evaris-form input[type=\"email\"]:focus,
			.evaris-form input[type=\"tel\"]:focus,
			.evaris-form textarea:focus {
				border-color: {$primary_color} !important;
				box-shadow: 0 0 0 3px rgba({$primary_color_rgb}, 0.1) !important;
			}
			.evaris-form-wrapper.evaris-form-dark input:focus,
			.evaris-form-wrapper.evaris-form-dark textarea:focus {
				border-color: {$primary_color} !important;
			}
		";
		
		wp_add_inline_style( 'evaris-forms', $custom_css );

		wp_enqueue_script(
			'evaris-forms',
			EVARIS_FORMS_URL . 'assets/js/evaris-forms.js',
			array( 'jquery' ),
			EVARIS_FORMS_VERSION,
			true
		);

		wp_localize_script( 'evaris-forms', 'evarisFormsAjax', array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'evaris_forms_nonce' ),
			'loading' => __( 'Sending...', 'evaris-forms' ),
		) );
	}

	/**
	 * Затемнение цвета
	 *
	 * @param string $hex_color HEX цвет
	 * @param int    $percent   Процент затемнения
	 * @return string
	 */
	private function darken_color( $hex_color, $percent ) {
		$hex_color = str_replace( '#', '', $hex_color );
		
		// Обработка короткого формата (#fff -> #ffffff)
		if ( strlen( $hex_color ) === 3 ) {
			$hex_color = $hex_color[0] . $hex_color[0] . $hex_color[1] . $hex_color[1] . $hex_color[2] . $hex_color[2];
		}
		
		$rgb = array_map( 'hexdec', str_split( $hex_color, 2 ) );
		
		foreach ( $rgb as &$color ) {
			$color = max( 0, min( 255, round( $color - ( $color * $percent / 100 ) ) ) );
		}
		
		return '#' . implode( '', array_map( function( $c ) {
			return str_pad( dechex( $c ), 2, '0', STR_PAD_LEFT );
		}, $rgb ) );
	}

	/**
	 * Конвертация HEX в RGB
	 *
	 * @param string $hex_color HEX цвет
	 * @return string
	 */
	private function hex_to_rgb( $hex_color ) {
		$hex_color = str_replace( '#', '', $hex_color );
		
		// Обработка короткого формата (#fff -> #ffffff)
		if ( strlen( $hex_color ) === 3 ) {
			$hex_color = $hex_color[0] . $hex_color[0] . $hex_color[1] . $hex_color[1] . $hex_color[2] . $hex_color[2];
		}
		
		$rgb = array_map( 'hexdec', str_split( $hex_color, 2 ) );
		return implode( ', ', $rgb );
	}

	/**
	 * Подключение скриптов и стилей в админке
	 */
	public function admin_enqueue_scripts( $hook ) {
		if ( 'toplevel_page_evaris-forms' !== $hook && 'evaris-forms_page_evaris-forms-submissions' !== $hook && 'evaris-forms_page_evaris-forms-instructions' !== $hook && 'evaris-forms_page_evaris-forms-templates' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'evaris-forms-admin',
			EVARIS_FORMS_URL . 'assets/css/evaris-forms-admin.css',
			array(),
			EVARIS_FORMS_VERSION
		);

		// Добавляем кастомный цвет для админки
		$primary_color = get_option( 'evaris_forms_primary_color', '#e84c3d' );
		$primary_color_dark = $this->darken_color( $primary_color, 15 );
		
		$custom_css = "
			:root {
				--evaris-admin-primary-color: {$primary_color};
				--evaris-admin-primary-color-dark: {$primary_color_dark};
			}
		";
		
		wp_add_inline_style( 'evaris-forms-admin', $custom_css );
	}

	/**
	 * Добавление меню в админку
	 */
	public function admin_menu() {
		add_menu_page(
			__( 'Evaris Forms', 'evaris-forms' ),
			__( 'Evaris Forms', 'evaris-forms' ),
			'manage_options',
			'evaris-forms',
			array( $this, 'render_settings_page' ),
			'dashicons-email-alt',
			30
		);

		add_submenu_page(
			'evaris-forms',
			__( 'Settings', 'evaris-forms' ),
			__( 'Settings', 'evaris-forms' ),
			'manage_options',
			'evaris-forms',
			array( $this, 'render_settings_page' )
		);

		add_submenu_page(
			'evaris-forms',
			__( 'Submissions', 'evaris-forms' ),
			__( 'Submissions', 'evaris-forms' ),
			'manage_options',
			'evaris-forms-submissions',
			array( $this, 'render_submissions_page' )
		);

		add_submenu_page(
			'evaris-forms',
			__( 'Instructions', 'evaris-forms' ),
			__( 'Instructions', 'evaris-forms' ),
			'manage_options',
			'evaris-forms-instructions',
			array( $this, 'render_instructions_page' )
		);

		add_submenu_page(
			'evaris-forms',
			__( 'Templates', 'evaris-forms' ),
			__( 'Templates', 'evaris-forms' ),
			'manage_options',
			'evaris-forms-templates',
			array( $this, 'render_templates_page' )
		);
	}

	/**
	 * Страница настроек
	 */
	public function render_settings_page() {
		include EVARIS_FORMS_PATH . 'includes/views/settings-page.php';
	}

	/**
	 * Страница заявок
	 */
	public function render_submissions_page() {
		include EVARIS_FORMS_PATH . 'includes/views/submissions-page.php';
	}

	/**
	 * Страница инструкций
	 */
	public function render_instructions_page() {
		include EVARIS_FORMS_PATH . 'includes/views/instructions-page.php';
	}

	/**
	 * Страница шаблонов
	 */
	public function render_templates_page() {
		include EVARIS_FORMS_PATH . 'includes/views/templates-page.php';
	}

	/**
	 * Ссылки на странице плагинов
	 */
	public function plugin_action_links( $links ) {
		$settings_link = '<a href="' . admin_url( 'admin.php?page=evaris-forms' ) . '">' . __( 'Settings', 'evaris-forms' ) . '</a>';
		array_unshift( $links, $settings_link );
		return $links;
	}
}

/**
 * Инициализация плагина
 */
function evaris_forms() {
	return Evaris_Forms::get_instance();
}

// Запуск
evaris_forms();
