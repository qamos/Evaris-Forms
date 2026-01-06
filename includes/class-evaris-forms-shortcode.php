<?php
/**
 * Класс для работы с шорткодами
 *
 * @package Evaris_Forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Evaris_Forms_Shortcode {

	/**
	 * Конструктор
	 */
	public function __construct() {
		add_shortcode( 'evaris_form', array( $this, 'render_form' ) );
		add_shortcode( 'evaris_contact_form', array( $this, 'render_contact_form' ) );
	}

	/**
	 * Базовая форма
	 *
	 * @param array $atts Атрибуты шорткода
	 * @return string
	 */
	public function render_form( $atts ) {
		// Определяем значение show_labels по умолчанию
		$default_show_labels = get_option( 'evaris_forms_show_labels', true );
		
		// Получаем обязательные поля по умолчанию
		$default_required = get_option( 'evaris_forms_default_required_fields', array( 'email' ) );
		$default_required_str = is_array( $default_required ) ? implode( ',', $default_required ) : 'email';

		$atts = shortcode_atts( array(
			'id'          => 'evaris-form-' . uniqid(),
			'title'       => get_option( 'evaris_forms_form_title', '' ),
			'fields'      => 'name,email,phone,message',
			'required'    => $default_required_str,
			'button_text' => get_option( 'evaris_forms_button_text', __( 'Send', 'evaris-forms' ) ),
			'class'       => '',
			'show_labels' => $default_show_labels ? '1' : '0',
			'template'   => '',
		), $atts, 'evaris_form' );

		// Если указан шаблон, загружаем его настройки
		if ( ! empty( $atts['template'] ) ) {
			$template = $this->get_form_template( $atts['template'] );
			if ( $template ) {
				$atts = array_merge( $atts, $template );
			}
		}

		// Обработка show_labels из шорткода (может быть '1', '0', 'true', 'false', true, false)
		if ( isset( $atts['show_labels'] ) ) {
			$atts['show_labels'] = filter_var( $atts['show_labels'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE );
			if ( $atts['show_labels'] === null ) {
				$atts['show_labels'] = $default_show_labels;
			}
		} else {
			$atts['show_labels'] = $default_show_labels;
		}

		$fields   = array_map( 'trim', explode( ',', $atts['fields'] ) );
		$required = array_map( 'trim', explode( ',', $atts['required'] ) );

		ob_start();
		?>
		<div class="evaris-form-wrapper <?php echo esc_attr( $atts['class'] ); ?>">
			<?php if ( ! empty( $atts['title'] ) ) : ?>
				<h3 class="evaris-form-title"><?php echo esc_html( $atts['title'] ); ?></h3>
			<?php endif; ?>

			<form class="evaris-form" id="<?php echo esc_attr( $atts['id'] ); ?>" method="post">
				<?php wp_nonce_field( 'evaris_forms_nonce', 'evaris_forms_nonce' ); ?>
				<input type="hidden" name="form_id" value="<?php echo esc_attr( $atts['id'] ); ?>">
				<input type="hidden" name="page_url" value="<?php echo esc_url( get_permalink() ); ?>">

				<?php foreach ( $fields as $field ) : ?>
					<?php $this->render_field( $field, in_array( $field, $required ), $atts['show_labels'] ); ?>
				<?php endforeach; ?>

				<div class="evaris-form-group evaris-form-submit">
					<button type="submit" class="evaris-form-button">
						<span class="evaris-form-button-text"><?php echo esc_html( $atts['button_text'] ); ?></span>
						<span class="evaris-form-spinner"></span>
					</button>
				</div>

				<div class="evaris-form-message" style="display: none;"></div>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Контактная форма (предустановленная)
	 *
	 * @param array $atts Атрибуты шорткода
	 * @return string
	 */
	public function render_contact_form( $atts ) {
		$default_title = get_option( 'evaris_forms_form_title', __( 'Contact us', 'evaris-forms' ) );
		$default_required = get_option( 'evaris_forms_default_required_fields', array( 'email' ) );
		$default_required_str = is_array( $default_required ) ? implode( ',', $default_required ) : 'email';
		
		$atts = shortcode_atts( array(
			'title'       => $default_title,
			'button_text' => get_option( 'evaris_forms_button_text', __( 'Send message', 'evaris-forms' ) ),
			'class'       => '',
			'required'    => $default_required_str,
		), $atts, 'evaris_contact_form' );

		return $this->render_form( array(
			'id'          => 'evaris-contact-form',
			'title'       => $atts['title'],
			'fields'      => 'name,email,phone,message',
			'required'    => ! empty( $atts['required'] ) ? $atts['required'] : 'name,email',
			'button_text' => $atts['button_text'],
			'class'       => 'evaris-contact-form ' . $atts['class'],
		) );
	}

	/**
	 * Получить шаблон формы
	 *
	 * @param string $template_name Имя шаблона
	 * @return array|false
	 */
	private function get_form_template( $template_name ) {
		$templates = get_option( 'evaris_forms_templates', array() );
		if ( isset( $templates[ $template_name ] ) ) {
			return $templates[ $template_name ];
		}
		return false;
	}

	/**
	 * Рендер поля формы
	 *
	 * @param string $field       Название поля
	 * @param bool   $required    Обязательное поле
	 * @param bool   $show_labels Показывать ли labels
	 */
	private function render_field( $field, $required = false, $show_labels = true ) {
		$required_attr = $required ? 'required' : '';
		$required_mark = $required ? '<span class="evaris-form-required">*</span>' : '';

		// Получаем настройки для поля
		$label = get_option( 'evaris_forms_label_' . $field, '' );
		$placeholder = get_option( 'evaris_forms_placeholder_' . $field, '' );

		// Значения по умолчанию, если не заданы в настройках
		$default_labels = array(
			'name'    => __( 'Name', 'evaris-forms' ),
			'email'   => __( 'Email', 'evaris-forms' ),
			'phone'   => __( 'Phone', 'evaris-forms' ),
			'message' => __( 'Message', 'evaris-forms' ),
			'subject' => __( 'Subject', 'evaris-forms' ),
			'company' => __( 'Company', 'evaris-forms' ),
		);

		$default_placeholders = array(
			'name'    => __( 'Your name', 'evaris-forms' ),
			'email'   => __( 'your@email.com', 'evaris-forms' ),
			'phone'   => __( '+7 (999) 123-45-67', 'evaris-forms' ),
			'message' => __( 'Your message...', 'evaris-forms' ),
			'subject' => __( 'Subject', 'evaris-forms' ),
			'company' => __( 'Company name', 'evaris-forms' ),
		);

		$field_label = ! empty( $label ) ? $label : $default_labels[ $field ];
		$field_placeholder = ! empty( $placeholder ) ? $placeholder : $default_placeholders[ $field ];

		switch ( $field ) {
			case 'name':
				?>
				<div class="evaris-form-group">
					<?php if ( $show_labels ) : ?>
						<label for="evaris-name"><?php echo esc_html( $field_label ); ?> <?php echo $required_mark; ?></label>
					<?php endif; ?>
					<input type="text" id="evaris-name" name="name" placeholder="<?php echo esc_attr( $field_placeholder ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;

			case 'email':
				?>
				<div class="evaris-form-group">
					<?php if ( $show_labels ) : ?>
						<label for="evaris-email"><?php echo esc_html( $field_label ); ?> <?php echo $required_mark; ?></label>
					<?php endif; ?>
					<input type="email" id="evaris-email" name="email" placeholder="<?php echo esc_attr( $field_placeholder ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;

			case 'phone':
				?>
				<div class="evaris-form-group">
					<?php if ( $show_labels ) : ?>
						<label for="evaris-phone"><?php echo esc_html( $field_label ); ?> <?php echo $required_mark; ?></label>
					<?php endif; ?>
					<input type="tel" id="evaris-phone" name="phone" placeholder="<?php echo esc_attr( $field_placeholder ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;

			case 'message':
				?>
				<div class="evaris-form-group">
					<?php if ( $show_labels ) : ?>
						<label for="evaris-message"><?php echo esc_html( $field_label ); ?> <?php echo $required_mark; ?></label>
					<?php endif; ?>
					<textarea id="evaris-message" name="message" rows="4" placeholder="<?php echo esc_attr( $field_placeholder ); ?>" <?php echo $required_attr; ?>></textarea>
				</div>
				<?php
				break;

			case 'subject':
				?>
				<div class="evaris-form-group">
					<?php if ( $show_labels ) : ?>
						<label for="evaris-subject"><?php echo esc_html( $field_label ); ?> <?php echo $required_mark; ?></label>
					<?php endif; ?>
					<input type="text" id="evaris-subject" name="subject" placeholder="<?php echo esc_attr( $field_placeholder ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;

			case 'company':
				?>
				<div class="evaris-form-group">
					<?php if ( $show_labels ) : ?>
						<label for="evaris-company"><?php echo esc_html( $field_label ); ?> <?php echo $required_mark; ?></label>
					<?php endif; ?>
					<input type="text" id="evaris-company" name="company" placeholder="<?php echo esc_attr( $field_placeholder ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;
		}
	}
}

// Инициализация
new Evaris_Forms_Shortcode();
