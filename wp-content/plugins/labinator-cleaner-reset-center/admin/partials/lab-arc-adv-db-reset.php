<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get global variable
global $lab_arc_model;

$tables    = $lab_arc_model->lab_arc_get_tables(); // Get all tables from database
$wp_tables = $lab_arc_model->lab_arc_get_wp_tables(); // Get all WordPress db tables

?>
<div class="wrap">
	<?php if ( isset( $_GET['lab_arc_res_success'] ) ) { ?>
		<div class="lab-arc-blk-op-message">
			<div class='updated'>
				<p><?php esc_html_e( 'The action has been performed successfully!', 'labinator-cleaner-reset-center' ); ?></p>
			</div>
		</div>
		<?php
	} ?>
	<h2><?php esc_html_e( 'Labinator Advanced Database Reset', 'labinator-cleaner-reset-center' ); ?></h2>
	<div class="ui warning message">
		<div class="header">
			<?php esc_html_e( 'Important Note:', 'labinator-cleaner-reset-center' ); ?>
		</div>
		<p>
			<?php esc_html_e( 'You are always advised to fully backup your website and database before you select any option.<br />Please check the options carefully and don\'t proceed with any operation unless you know precisely what you are doing.', 'labinator-cleaner-reset-center' ) ?>
		</p>
	</div>
	<!-- Warning Message Starts -->
	<div id="lab_arc_db_res_all">
		<div class="ui message lab-arc-res-all-mes">
			<div class="header"><?php esc_html_e( 'This database reset operation will do the following:', 'labinator-cleaner-reset-center' ); ?></div>
			<ul class="list">
				<li><?php esc_html_e( 'This reset operation makes a fresh installation of your WordPress. Therefore, any data in your database will be lost completely including all your content, pages, and posts.', 'labinator-cleaner-reset-center' ); ?></li>
				<li><?php esc_html_e( 'This reset operation does not delete or modify any of your plugins/themes files or server files.', 'labinator-cleaner-reset-center' ); ?></li>
				<li><?php esc_html_e( 'All your plugins will be deactivated except this one. You might need to reactivate them manually after this operation.', 'labinator-cleaner-reset-center' ); ?></li>
				<li><?php esc_html_e( 'The current admin user will be recreated with its current password. All other users and administrators will be deleted.', 'labinator-cleaner-reset-center' ); ?></li>
				<li><?php esc_html_e( 'After the completion of the reset operation, you will be redirected to the WordPress login page.', 'labinator-cleaner-reset-center' ); ?></li>
			</ul>
		</div>
	</div>
	<!-- Warning Message Ends -->
	<!-- List of tables -->
	<table class="ui small table">
		<thead class="full-width">
		<tr>
			<th class="lab-arc-db-reset-th ten wide"><?php esc_html_e( 'Table', 'labinator-cleaner-reset-center' ); ?></th>
			<th class="lab-arc-adv-db-reset four wide"><?php esc_html_e( 'Operation to be performed', 'labinator-cleaner-reset-center' ); ?></th>
		</tr>
		</thead>
		<tbody>
		<?php
		foreach ( $tables as $table_key => $table_val ) {
			foreach ( $table_val as $table_name ) {

				echo '<tr>';
				echo '<td>' . $table_name . '</td>';
				if ( in_array( $table_name, $wp_tables ) ) {
					echo '<td>' . __( 'Reset', 'labinator-cleaner-reset-center' ) . '</td>';
				} else {
					echo '<td>' . __( 'Delete', 'labinator-cleaner-reset-center' ) . '</td>';
				}
				echo '</tr>';
			}
		}
		?>
		</tbody>
	</table>
	<input type="button" value="<?php esc_html_e( 'Reset All', 'labinator-cleaner-reset-center' ); ?>" class="ui red button lab-arc-db-res-all-btn" name="lab_arc_db_res">
</div>
<!-- Modal for resetting database -->
<div class="ui modal">
	<div class="header"><?php esc_html_e( 'Reset Database', 'labinator-cleaner-reset-center' ); ?></div>
	<div class="content">
		<?php
		esc_html_e( 'Click the green button if you want to reset your database to the default installation. This option deletes all your customizations and content of wordpress. Click the red button to terminate the action.', 'labinator-cleaner-reset-center' );
		?>
	</div>
	<div class="actions lab-arc-db-res-action">
		<form id="lab_arc_db_res_all" name="lab_arc_db_res_all" method="POST">
			<div class="ui red deny button lab-arc-db-res-popup-btn"><?php esc_html_e( 'No, Cancel the Operation', 'labinator-cleaner-reset-center' ); ?></div>
			<input type="submit" value="<?php esc_html_e( 'Yes, Reset Everything', 'labinator-cleaner-reset-center' ); ?>" class="ui green button lab-arc-db-res-popup-btn" name="lab_arc_db_res_all_btn">
		</form>
	</div>
</div>
