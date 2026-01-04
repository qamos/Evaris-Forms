<?php
/**
 * Страница просмотра заявок
 *
 * @package Evaris_Forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;
$table_name = $wpdb->prefix . 'evaris_forms_submissions';

// Пагинация
$per_page     = 20;
$current_page = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
$offset       = ( $current_page - 1 ) * $per_page;

// Получение данных
$total_items = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
$submissions = $wpdb->get_results(
	$wpdb->prepare(
		"SELECT * FROM $table_name ORDER BY created_at DESC LIMIT %d OFFSET %d",
		$per_page,
		$offset
	)
);

$total_pages = ceil( $total_items / $per_page );
?>

<div class="wrap evaris-forms-submissions">
	<h1>
		<span class="evaris-forms-logo">📋</span>
		<?php esc_html_e( 'Form Submissions', 'evaris-forms' ); ?>
		<span class="evaris-forms-count"><?php echo esc_html( $total_items ); ?></span>
	</h1>

	<?php if ( empty( $submissions ) ) : ?>
		<div class="evaris-forms-empty">
			<p><?php esc_html_e( 'No submissions yet.', 'evaris-forms' ); ?></p>
		</div>
	<?php else : ?>
		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th scope="col" class="column-id"><?php esc_html_e( 'ID', 'evaris-forms' ); ?></th>
					<th scope="col" class="column-date"><?php esc_html_e( 'Date', 'evaris-forms' ); ?></th>
					<th scope="col" class="column-name"><?php esc_html_e( 'Name', 'evaris-forms' ); ?></th>
					<th scope="col" class="column-email"><?php esc_html_e( 'Email', 'evaris-forms' ); ?></th>
					<th scope="col" class="column-phone"><?php esc_html_e( 'Phone', 'evaris-forms' ); ?></th>
					<th scope="col" class="column-message"><?php esc_html_e( 'Message', 'evaris-forms' ); ?></th>
					<th scope="col" class="column-status"><?php esc_html_e( 'Status', 'evaris-forms' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $submissions as $submission ) : ?>
					<tr>
						<td class="column-id"><?php echo esc_html( $submission->id ); ?></td>
						<td class="column-date">
							<?php echo esc_html( date_i18n( 'd.m.Y H:i', strtotime( $submission->created_at ) ) ); ?>
						</td>
						<td class="column-name"><?php echo esc_html( $submission->name ?: '—' ); ?></td>
						<td class="column-email">
							<?php if ( $submission->email ) : ?>
								<a href="mailto:<?php echo esc_attr( $submission->email ); ?>">
									<?php echo esc_html( $submission->email ); ?>
								</a>
							<?php else : ?>
								—
							<?php endif; ?>
						</td>
						<td class="column-phone">
							<?php if ( $submission->phone ) : ?>
								<a href="tel:<?php echo esc_attr( $submission->phone ); ?>">
									<?php echo esc_html( $submission->phone ); ?>
								</a>
							<?php else : ?>
								—
							<?php endif; ?>
						</td>
						<td class="column-message">
							<?php
							$message = $submission->message;
							if ( strlen( $message ) > 100 ) {
								$message = substr( $message, 0, 100 ) . '...';
							}
							echo esc_html( $message ?: '—' );
							?>
						</td>
						<td class="column-status">
							<?php if ( $submission->telegram_sent ) : ?>
								<span class="evaris-status evaris-status-success" title="<?php esc_attr_e( 'Sent to Telegram', 'evaris-forms' ); ?>">📱</span>
							<?php endif; ?>
							<?php if ( $submission->email_sent ) : ?>
								<span class="evaris-status evaris-status-success" title="<?php esc_attr_e( 'Sent to Email', 'evaris-forms' ); ?>">📧</span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php if ( $total_pages > 1 ) : ?>
			<div class="tablenav bottom">
				<div class="tablenav-pages">
					<span class="displaying-num">
						<?php
						printf(
							/* translators: %s: number of items */
							_n( '%s item', '%s items', $total_items, 'evaris-forms' ),
							number_format_i18n( $total_items )
						);
						?>
					</span>
					<span class="pagination-links">
						<?php
						$pagination_args = array(
							'base'      => add_query_arg( 'paged', '%#%' ),
							'format'    => '',
							'prev_text' => '&laquo;',
							'next_text' => '&raquo;',
							'total'     => $total_pages,
							'current'   => $current_page,
						);
						echo paginate_links( $pagination_args );
						?>
					</span>
				</div>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</div>
