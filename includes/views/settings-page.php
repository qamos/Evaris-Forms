<?php
/**
 * Страница настроек плагина
 *
 * @package Evaris_Forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap evaris-forms-settings">
	<h1>
		<span class="evaris-forms-logo">📩</span>
		<?php esc_html_e( 'Evaris Forms Settings', 'evaris-forms' ); ?>
	</h1>

	<div class="evaris-forms-header">
		<p><?php esc_html_e( 'Configure form submissions to Telegram and Email.', 'evaris-forms' ); ?></p>
		<p>
			<a href="https://evaris.ru/products/evaris-forms/" target="_blank" class="evaris-forms-link">
				<?php esc_html_e( 'Plugin Page', 'evaris-forms' ); ?>
			</a>
			|
			<a href="<?php echo esc_url( plugin_dir_url( dirname( dirname( __FILE__ ) ) ) . 'INSTRUCTION_RU.md' ); ?>" target="_blank" class="evaris-forms-link">
				<?php esc_html_e( 'Instructions (RU)', 'evaris-forms' ); ?>
			</a>
			|
			<a href="<?php echo esc_url( plugin_dir_url( dirname( dirname( __FILE__ ) ) ) . 'INSTRUCTION_EN.md' ); ?>" target="_blank" class="evaris-forms-link">
				<?php esc_html_e( 'Instructions (EN)', 'evaris-forms' ); ?>
			</a>
			|
			<a href="https://t.me/qamos" target="_blank" class="evaris-forms-link">
				<?php esc_html_e( 'Support', 'evaris-forms' ); ?>
			</a>
		</p>
	</div>

	<div class="evaris-forms-container">
		<div class="evaris-forms-main">
			<form method="post" action="options.php">
				<?php
				settings_fields( 'evaris_forms_settings' );
				do_settings_sections( 'evaris-forms' );
				submit_button();
				?>
			</form>

			<div class="evaris-forms-test-section">
				<h3><?php esc_html_e( 'Test Telegram Connection', 'evaris-forms' ); ?></h3>
				<p><?php esc_html_e( 'Click the button below to send a test message to your Telegram.', 'evaris-forms' ); ?></p>
				<button type="button" id="evaris-test-telegram" class="button button-secondary">
					<?php esc_html_e( 'Send Test Message', 'evaris-forms' ); ?>
				</button>
				<span id="evaris-test-result"></span>
			</div>
		</div>

		<div class="evaris-forms-sidebar">
			<div class="evaris-forms-box">
				<h3><?php esc_html_e( 'How to Use', 'evaris-forms' ); ?></h3>
				<p><?php esc_html_e( 'Add a contact form to any page using shortcode:', 'evaris-forms' ); ?></p>
				<code>[evaris_contact_form]</code>

				<p><?php esc_html_e( 'Or customize fields:', 'evaris-forms' ); ?></p>
				<code>[evaris_form fields="name,email,message" required="email"]</code>

				<h4><?php esc_html_e( 'Available fields:', 'evaris-forms' ); ?></h4>
				<ul>
					<li><code>name</code> — <?php esc_html_e( 'Name', 'evaris-forms' ); ?></li>
					<li><code>email</code> — <?php esc_html_e( 'Email', 'evaris-forms' ); ?></li>
					<li><code>phone</code> — <?php esc_html_e( 'Phone', 'evaris-forms' ); ?></li>
					<li><code>message</code> — <?php esc_html_e( 'Message', 'evaris-forms' ); ?></li>
					<li><code>subject</code> — <?php esc_html_e( 'Subject', 'evaris-forms' ); ?></li>
					<li><code>company</code> — <?php esc_html_e( 'Company', 'evaris-forms' ); ?></li>
				</ul>
			</div>

			<div class="evaris-forms-box">
				<h3><?php esc_html_e( 'Telegram Setup', 'evaris-forms' ); ?></h3>
				<ol>
					<li><?php esc_html_e( 'Open Telegram and find @BotFather', 'evaris-forms' ); ?></li>
					<li><?php esc_html_e( 'Send /newbot and follow instructions', 'evaris-forms' ); ?></li>
					<li><?php esc_html_e( 'Copy the token and paste it above', 'evaris-forms' ); ?></li>
					<li><?php esc_html_e( 'Find @userinfobot and send /start', 'evaris-forms' ); ?></li>
					<li><?php esc_html_e( 'Copy your Chat ID', 'evaris-forms' ); ?></li>
				</ol>
			</div>

			<div class="evaris-forms-box evaris-forms-promo">
				<h3><?php esc_html_e( 'Need a Website?', 'evaris-forms' ); ?></h3>
				<p><?php esc_html_e( 'We develop websites on WordPress and Bitrix. Professional approach, modern design.', 'evaris-forms' ); ?></p>
				<a href="https://evaris.ru/" target="_blank" class="button button-primary">
					<?php esc_html_e( 'Visit Evaris.ru', 'evaris-forms' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>

<script>
jQuery(document).ready(function($) {
	$('#evaris-test-telegram').on('click', function() {
		var $btn = $(this);
		var $result = $('#evaris-test-result');
		
		$btn.prop('disabled', true);
		$result.html('<span style="color: #666;">Sending...</span>');
		
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'evaris_forms_test_telegram'
			},
			success: function(response) {
				if (response.success) {
					$result.html('<span style="color: #46b450;">✓ ' + response.data.message + '</span>');
				} else {
					$result.html('<span style="color: #dc3232;">✗ ' + response.data.message + '</span>');
				}
			},
			error: function() {
				$result.html('<span style="color: #dc3232;">✗ Connection error</span>');
			},
			complete: function() {
				$btn.prop('disabled', false);
			}
		});
	});
});
</script>
