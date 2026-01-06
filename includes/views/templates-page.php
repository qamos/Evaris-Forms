<?php
/**
 * Страница управления шаблонами форм
 *
 * @package Evaris_Forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Обработка действий
if ( isset( $_POST['evaris_forms_action'] ) && check_admin_referer( 'evaris_forms_templates' ) ) {
	$action = sanitize_text_field( $_POST['evaris_forms_action'] );
	$templates = get_option( 'evaris_forms_templates', array() );

	if ( $action === 'save' && isset( $_POST['template_name'] ) ) {
		$template_name = sanitize_text_field( $_POST['template_name'] );
		
		// Если редактируем существующий шаблон, используем его ключ, иначе создаем новый
		if ( isset( $_POST['template_key'] ) && ! empty( $_POST['template_key'] ) ) {
			$template_key = sanitize_key( $_POST['template_key'] );
		} else {
			$template_key = sanitize_key( str_replace( ' ', '-', strtolower( $template_name ) ) );
		}

		$templates[ $template_key ] = array(
			'name'       => $template_name,
			'title'      => sanitize_text_field( $_POST['template_title'] ?? '' ),
			'fields'     => sanitize_text_field( $_POST['template_fields'] ?? 'name,email,phone,message' ),
			'required'   => sanitize_text_field( $_POST['template_required'] ?? 'email' ),
			'button_text' => sanitize_text_field( $_POST['template_button_text'] ?? get_option( 'evaris_forms_button_text', 'Отправить' ) ),
			'class'      => sanitize_text_field( $_POST['template_class'] ?? '' ),
			'show_labels' => isset( $_POST['template_show_labels'] ) ? true : false,
		);

		update_option( 'evaris_forms_templates', $templates );
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Template saved successfully!', 'evaris-forms' ) . '</p></div>';
	} elseif ( $action === 'delete' && isset( $_POST['template_key'] ) ) {
		$template_key = sanitize_key( $_POST['template_key'] );
		if ( isset( $templates[ $template_key ] ) ) {
			unset( $templates[ $template_key ] );
			update_option( 'evaris_forms_templates', $templates );
			echo '<div class="notice notice-success"><p>' . esc_html__( 'Template deleted successfully!', 'evaris-forms' ) . '</p></div>';
		}
	}
}

$templates = get_option( 'evaris_forms_templates', array() );
$editing_template = isset( $_GET['edit'] ) ? sanitize_key( $_GET['edit'] ) : null;
$template_to_edit = $editing_template && isset( $templates[ $editing_template ] ) ? $templates[ $editing_template ] : null;
?>

<div class="wrap evaris-forms-templates">
	<h1>
		<span class="evaris-forms-logo">📋</span>
		<?php esc_html_e( 'Form Templates', 'evaris-forms' ); ?>
	</h1>

	<div class="evaris-forms-templates-container">
		<div class="evaris-forms-main">
			<?php if ( $template_to_edit ) : ?>
				<!-- Редактирование шаблона -->
				<h2><?php esc_html_e( 'Edit Template', 'evaris-forms' ); ?></h2>
				<form method="post" action="">
					<?php wp_nonce_field( 'evaris_forms_templates' ); ?>
					<input type="hidden" name="evaris_forms_action" value="save">
					<input type="hidden" name="template_key" value="<?php echo esc_attr( $editing_template ); ?>">

					<table class="form-table">
						<tr>
							<th><label for="template_name"><?php esc_html_e( 'Template Name', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_name" name="template_name" value="<?php echo esc_attr( $template_to_edit['name'] ); ?>" class="regular-text" required>
								<p class="description"><?php esc_html_e( 'Internal name for the template', 'evaris-forms' ); ?></p>
							</td>
						</tr>
						<tr>
							<th><label for="template_title"><?php esc_html_e( 'Form Title', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_title" name="template_title" value="<?php echo esc_attr( $template_to_edit['title'] ?? '' ); ?>" class="regular-text">
							</td>
						</tr>
						<tr>
							<th><label for="template_fields"><?php esc_html_e( 'Fields', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_fields" name="template_fields" value="<?php echo esc_attr( $template_to_edit['fields'] ?? 'name,email,phone,message' ); ?>" class="regular-text" required>
								<p class="description"><?php esc_html_e( 'Comma-separated list: name,email,phone,message,subject,company', 'evaris-forms' ); ?></p>
							</td>
						</tr>
						<tr>
							<th><label for="template_required"><?php esc_html_e( 'Required Fields', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_required" name="template_required" value="<?php echo esc_attr( $template_to_edit['required'] ?? 'email' ); ?>" class="regular-text">
								<p class="description"><?php esc_html_e( 'Comma-separated list of required fields', 'evaris-forms' ); ?></p>
							</td>
						</tr>
						<tr>
							<th><label for="template_button_text"><?php esc_html_e( 'Button Text', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_button_text" name="template_button_text" value="<?php echo esc_attr( $template_to_edit['button_text'] ?? get_option( 'evaris_forms_button_text', 'Отправить' ) ); ?>" class="regular-text">
							</td>
						</tr>
						<tr>
							<th><label for="template_class"><?php esc_html_e( 'CSS Classes', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_class" name="template_class" value="<?php echo esc_attr( $template_to_edit['class'] ?? '' ); ?>" class="regular-text">
								<p class="description"><?php esc_html_e( 'e.g., evaris-form-dark evaris-form-compact', 'evaris-forms' ); ?></p>
							</td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Show Labels', 'evaris-forms' ); ?></th>
							<td>
								<label>
									<input type="checkbox" name="template_show_labels" value="1" <?php checked( $template_to_edit['show_labels'] ?? true, true ); ?>>
									<?php esc_html_e( 'Show field labels', 'evaris-forms' ); ?>
								</label>
							</td>
						</tr>
					</table>

					<p class="submit">
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Template', 'evaris-forms' ); ?></button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=evaris-forms-templates' ) ); ?>" class="button"><?php esc_html_e( 'Cancel', 'evaris-forms' ); ?></a>
					</p>
				</form>
			<?php else : ?>
				<!-- Создание нового шаблона -->
				<h2><?php esc_html_e( 'Create New Template', 'evaris-forms' ); ?></h2>
				<form method="post" action="">
					<?php wp_nonce_field( 'evaris_forms_templates' ); ?>
					<input type="hidden" name="evaris_forms_action" value="save">

					<table class="form-table">
						<tr>
							<th><label for="template_name"><?php esc_html_e( 'Template Name', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_name" name="template_name" value="" class="regular-text" required>
								<p class="description"><?php esc_html_e( 'Internal name for the template', 'evaris-forms' ); ?></p>
							</td>
						</tr>
						<tr>
							<th><label for="template_title"><?php esc_html_e( 'Form Title', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_title" name="template_title" value="" class="regular-text">
							</td>
						</tr>
						<tr>
							<th><label for="template_fields"><?php esc_html_e( 'Fields', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_fields" name="template_fields" value="name,email,phone,message" class="regular-text" required>
								<p class="description"><?php esc_html_e( 'Comma-separated list: name,email,phone,message,subject,company', 'evaris-forms' ); ?></p>
							</td>
						</tr>
						<tr>
							<th><label for="template_required"><?php esc_html_e( 'Required Fields', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_required" name="template_required" value="email" class="regular-text">
								<p class="description"><?php esc_html_e( 'Comma-separated list of required fields', 'evaris-forms' ); ?></p>
							</td>
						</tr>
						<tr>
							<th><label for="template_button_text"><?php esc_html_e( 'Button Text', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_button_text" name="template_button_text" value="<?php echo esc_attr( get_option( 'evaris_forms_button_text', 'Отправить' ) ); ?>" class="regular-text">
							</td>
						</tr>
						<tr>
							<th><label for="template_class"><?php esc_html_e( 'CSS Classes', 'evaris-forms' ); ?></label></th>
							<td>
								<input type="text" id="template_class" name="template_class" value="" class="regular-text">
								<p class="description"><?php esc_html_e( 'e.g., evaris-form-dark evaris-form-compact', 'evaris-forms' ); ?></p>
							</td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Show Labels', 'evaris-forms' ); ?></th>
							<td>
								<label>
									<input type="checkbox" name="template_show_labels" value="1" checked>
									<?php esc_html_e( 'Show field labels', 'evaris-forms' ); ?>
								</label>
							</td>
						</tr>
					</table>

					<p class="submit">
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Create Template', 'evaris-forms' ); ?></button>
					</p>
				</form>
			<?php endif; ?>

			<!-- Список шаблонов -->
			<?php if ( ! empty( $templates ) ) : ?>
				<h2><?php esc_html_e( 'Saved Templates', 'evaris-forms' ); ?></h2>
				<table class="wp-list-table widefat fixed striped">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Name', 'evaris-forms' ); ?></th>
							<th><?php esc_html_e( 'Fields', 'evaris-forms' ); ?></th>
							<th><?php esc_html_e( 'Required', 'evaris-forms' ); ?></th>
							<th><?php esc_html_e( 'Shortcode', 'evaris-forms' ); ?></th>
							<th><?php esc_html_e( 'Actions', 'evaris-forms' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $templates as $key => $template ) : ?>
							<tr>
								<td><strong><?php echo esc_html( $template['name'] ); ?></strong></td>
								<td><?php echo esc_html( $template['fields'] ?? '—' ); ?></td>
								<td><?php echo esc_html( $template['required'] ?? '—' ); ?></td>
								<td><code>[evaris_form template="<?php echo esc_attr( $key ); ?>"]</code></td>
								<td>
									<a href="<?php echo esc_url( add_query_arg( 'edit', $key, admin_url( 'admin.php?page=evaris-forms-templates' ) ) ); ?>" class="button button-small"><?php esc_html_e( 'Edit', 'evaris-forms' ); ?></a>
									<form method="post" action="" style="display: inline;">
										<?php wp_nonce_field( 'evaris_forms_templates' ); ?>
										<input type="hidden" name="evaris_forms_action" value="delete">
										<input type="hidden" name="template_key" value="<?php echo esc_attr( $key ); ?>">
										<button type="submit" class="button button-small" onclick="return confirm('<?php esc_attr_e( 'Are you sure?', 'evaris-forms' ); ?>');"><?php esc_html_e( 'Delete', 'evaris-forms' ); ?></button>
									</form>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<div class="evaris-forms-sidebar">
			<div class="evaris-forms-box">
				<h3><?php esc_html_e( 'How to Use Templates', 'evaris-forms' ); ?></h3>
				<p><?php esc_html_e( 'Create form templates with predefined settings and use them with a simple shortcode:', 'evaris-forms' ); ?></p>
				<code>[evaris_form template="template-name"]</code>
				<p><?php esc_html_e( 'Templates allow you to:', 'evaris-forms' ); ?></p>
				<ul>
					<li><?php esc_html_e( 'Save form configurations', 'evaris-forms' ); ?></li>
					<li><?php esc_html_e( 'Reuse forms across pages', 'evaris-forms' ); ?></li>
					<li><?php esc_html_e( 'Quickly create different form types', 'evaris-forms' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
</div>
