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
		$atts = shortcode_atts( array(
			'id'          => 'evaris-form-' . uniqid(),
			'title'       => '',
			'fields'      => 'name,email,phone,message',
			'required'    => 'email',
			'button_text' => get_option( 'evaris_forms_button_text', __( 'Send', 'evaris-forms' ) ),
			'class'       => '',
		), $atts, 'evaris_form' );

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
					<?php $this->render_field( $field, in_array( $field, $required ) ); ?>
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
		$atts = shortcode_atts( array(
			'title'       => __( 'Contact us', 'evaris-forms' ),
			'button_text' => get_option( 'evaris_forms_button_text', __( 'Send message', 'evaris-forms' ) ),
			'class'       => '',
		), $atts, 'evaris_contact_form' );

		return $this->render_form( array(
			'id'          => 'evaris-contact-form',
			'title'       => $atts['title'],
			'fields'      => 'name,email,phone,message',
			'required'    => 'name,email',
			'button_text' => $atts['button_text'],
			'class'       => 'evaris-contact-form ' . $atts['class'],
		) );
	}

	/**
	 * Рендер поля формы
	 *
	 * @param string $field    Название поля
	 * @param bool   $required Обязательное поле
	 */
	private function render_field( $field, $required = false ) {
		$required_attr = $required ? 'required' : '';
		$required_mark = $required ? '<span class="evaris-form-required">*</span>' : '';

		switch ( $field ) {
			case 'name':
				?>
				<div class="evaris-form-group">
					<label for="evaris-name"><?php esc_html_e( 'Name', 'evaris-forms' ); ?> <?php echo $required_mark; ?></label>
					<input type="text" id="evaris-name" name="name" placeholder="<?php esc_attr_e( 'Your name', 'evaris-forms' ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;

			case 'email':
				?>
				<div class="evaris-form-group">
					<label for="evaris-email"><?php esc_html_e( 'Email', 'evaris-forms' ); ?> <?php echo $required_mark; ?></label>
					<input type="email" id="evaris-email" name="email" placeholder="<?php esc_attr_e( 'your@email.com', 'evaris-forms' ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;

			case 'phone':
				?>
				<div class="evaris-form-group">
					<label for="evaris-phone"><?php esc_html_e( 'Phone', 'evaris-forms' ); ?> <?php echo $required_mark; ?></label>
					<input type="tel" id="evaris-phone" name="phone" placeholder="<?php esc_attr_e( '+7 (999) 123-45-67', 'evaris-forms' ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;

			case 'message':
				?>
				<div class="evaris-form-group">
					<label for="evaris-message"><?php esc_html_e( 'Message', 'evaris-forms' ); ?> <?php echo $required_mark; ?></label>
					<textarea id="evaris-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Your message...', 'evaris-forms' ); ?>" <?php echo $required_attr; ?>></textarea>
				</div>
				<?php
				break;

			case 'subject':
				?>
				<div class="evaris-form-group">
					<label for="evaris-subject"><?php esc_html_e( 'Subject', 'evaris-forms' ); ?> <?php echo $required_mark; ?></label>
					<input type="text" id="evaris-subject" name="subject" placeholder="<?php esc_attr_e( 'Subject', 'evaris-forms' ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;

			case 'company':
				?>
				<div class="evaris-form-group">
					<label for="evaris-company"><?php esc_html_e( 'Company', 'evaris-forms' ); ?> <?php echo $required_mark; ?></label>
					<input type="text" id="evaris-company" name="company" placeholder="<?php esc_attr_e( 'Company name', 'evaris-forms' ); ?>" <?php echo $required_attr; ?>>
				</div>
				<?php
				break;
		}
	}
}

// Инициализация
new Evaris_Forms_Shortcode();
