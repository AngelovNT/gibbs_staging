<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get global variable
global $lab_arc_model;

// Database Table Status
$total_posts              = $lab_arc_model->lab_arc_get_total_count( 'posts' );
$total_postmeta           = $lab_arc_model->lab_arc_get_total_count( 'postmeta' );
$total_comments           = $lab_arc_model->lab_arc_get_total_count( 'comments' );
$total_commentmeta        = $lab_arc_model->lab_arc_get_total_count( 'commentmeta' );
$total_users              = $lab_arc_model->lab_arc_get_total_count( 'users' );
$total_usermeta           = $lab_arc_model->lab_arc_get_total_count( 'usermeta' );
$total_term_relationships = $lab_arc_model->lab_arc_get_total_count( 'term_relationships' );
$total_term_taxonomy      = $lab_arc_model->lab_arc_get_total_count( 'term_taxonomy' );
$total_terms              = $lab_arc_model->lab_arc_get_total_count( 'terms' );
$total_termmeta           = $lab_arc_model->lab_arc_get_total_count( 'termmeta' );
$total_options            = $lab_arc_model->lab_arc_get_total_count( 'options' );
$total_tables             = $lab_arc_model->lab_arc_get_total_count( 'tables' );

// Count
$revisions           = $lab_arc_model->lab_arc_get_cleaning_count( 'revisions' );
$auto_drafts         = $lab_arc_model->lab_arc_get_cleaning_count( 'auto_drafts' );
$deleted_posts       = $lab_arc_model->lab_arc_get_cleaning_count( 'deleted_posts' );
$orphan_postmeta     = $lab_arc_model->lab_arc_get_cleaning_count( 'orphan_postmeta' );
$duplicated_postmeta = $lab_arc_model->lab_arc_get_cleaning_count( 'duplicated_postmeta' );
$oembed_postmeta     = $lab_arc_model->lab_arc_get_cleaning_count( 'oembed_postmeta' );

$unapproved_comments    = $lab_arc_model->lab_arc_get_cleaning_count( 'unapproved_comments' );
$spam_comments          = $lab_arc_model->lab_arc_get_cleaning_count( 'spam_comments' );
$deleted_comments       = $lab_arc_model->lab_arc_get_cleaning_count( 'deleted_comments' );
$orphan_commentmeta     = $lab_arc_model->lab_arc_get_cleaning_count( 'orphan_commentmeta' );
$duplicated_commentmeta = $lab_arc_model->lab_arc_get_cleaning_count( 'duplicated_commentmeta' );

$orphan_usermeta     = $lab_arc_model->lab_arc_get_cleaning_count( 'orphan_usermeta' );
$duplicated_usermeta = $lab_arc_model->lab_arc_get_cleaning_count( 'duplicated_usermeta' );

$orphan_term_relationships = $lab_arc_model->lab_arc_get_cleaning_count( 'orphan_term_relationships' );
$unused_terms              = $lab_arc_model->lab_arc_get_cleaning_count( 'unused_terms' );
$orphan_termmeta           = $lab_arc_model->lab_arc_get_cleaning_count( 'orphan_termmeta' );
$duplicated_termmeta       = $lab_arc_model->lab_arc_get_cleaning_count( 'duplicated_termmeta' );

$transient_options = $lab_arc_model->lab_arc_get_cleaning_count( 'transient_options' );

?>

<div class="wrap">
	<h2><?php esc_html_e( 'Labinator Advanced Database Cleaner', 'labinator-cleaner-reset-center' ); ?></h2>
	<div class="ui warning message">
		<div class="header">
			<?php esc_html_e( 'Important Note:', 'labinator-cleaner-reset-center' ); ?>
		</div>
		<p>
			<?php esc_html_e( 'You are always advised to fully backup your website and database before you select any option.<br />Please check the options carefully and don\'t proceed with any operation unless you know precisely what you are doing.', 'labinator-cleaner-reset-center' ) ?>
		</p>
	</div>
	<div class="lab-arc-db-clean-sections">
		<div class="lab-arc-db-clean-types ui top attached tabular menu">
			<a href="#" id="#lab_arc_db_clean_post" class="lab-arc-db-clean-tabs lab-arc-db-clean-tab-active item active" data-tab="clean-post"><?php esc_html_e( 'Clean Posts', 'labinator-cleaner-reset-center' ); ?></a>
			<a href="#" id="#lab_arc_db_clean_comment" class="lab-arc-db-clean-tabs item" data-tab="clean-comment"><?php esc_html_e( 'Clean Comments', 'labinator-cleaner-reset-center' ); ?></a>
			<a href="#" id="#lab_arc_db_clean_user" class="lab-arc-db-clean-tabs item" data-tab="clean-user"><?php esc_html_e( 'Clean User Meta', 'labinator-cleaner-reset-center' ); ?></a>
			<a href="#" id="#lab_arc_db_clean_term" class="lab-arc-db-clean-tabs item" data-tab="clean-term"><?php esc_html_e( 'Clean Terms', 'labinator-cleaner-reset-center' ); ?></a>
			<a href="#" id="#lab_arc_db_clean_option" class="lab-arc-db-clean-tabs item" data-tab="clean-option"><?php esc_html_e( 'Clean Options', 'labinator-cleaner-reset-center' ); ?></a>
			<a href="#" id="#lab_arc_db_clean_db" class="lab-arc-db-clean-tabs item" data-tab="clean-db"><?php esc_html_e( 'Clean Database', 'labinator-cleaner-reset-center' ); ?></a>
		</div>
		<div id="lab_arc_db_clean_post" data-tab="clean-post" class="ui bottom attached tab segment active">
			<h3><?php esc_html_e( 'Clean Posts', 'labinator-cleaner-reset-center' ); ?></h3>
			<p><?php echo wp_kses_post( sprintf( __( 'There are a total of <strong class="attention"><span class="lab-arc-db-clean-type-posts">%1$s</span> Posts</strong> and <strong class="attention"><span class="lab-arc-db-clean-type-postmeta">%2$s</span> Post Meta</strong>.', 'labinator-cleaner-reset-center' ), number_format_i18n( $total_posts ), number_format_i18n( $total_postmeta ) ) ); ?></p>
			<div class="lab-arc-db-clean-message"></div>
			<table class="widefat lab-arc-db-cleaner">
				<thead>
				<tr>
					<th class="lab-arc-db-clean-details-col"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-count-col"><?php esc_html_e( 'Count', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-percent-col"><?php esc_html_e( '% Of', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-action-col"><?php esc_html_e( 'Action', 'labinator-cleaner-reset-center' ); ?></th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Revisions', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $revisions ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $revisions, $total_posts ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $revisions ) ): ?>
							<button data-action="clean" data-clean_name="revisions" data-clean_type="posts" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="revisions" data-clean_type="posts" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr class="alternate">
					<td>
						<strong><?php esc_html_e( 'Auto Drafts', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $auto_drafts ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $auto_drafts, $total_posts ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $auto_drafts ) ): ?>
							<button data-action="clean" data-clean_name="auto_drafts" data-clean_type="posts" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="auto_drafts" data-clean_type="posts" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Deleted Posts', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $deleted_posts ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $deleted_posts, $total_posts ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $deleted_posts ) ): ?>
							<button data-action="clean" data-clean_name="deleted_posts" data-clean_type="posts" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="deleted_posts" data-clean_type="posts" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr class="alternate">
					<td>
						<strong><?php esc_html_e( 'Orphaned Post Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $orphan_postmeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $orphan_postmeta, $total_postmeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $orphan_postmeta ) ): ?>
							<button data-action="clean" data-clean_name="orphan_postmeta" data-clean_type="postmeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="orphan_postmeta" data-clean_type="postmeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Duplicated Post Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $duplicated_postmeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $duplicated_postmeta, $total_postmeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $duplicated_postmeta ) ): ?>
							<button data-action="clean" data-clean_name="duplicated_postmeta" data-clean_type="postmeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="duplicated_postmeta" data-clean_type="postmeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr class="alternate">
					<td>
						<strong><?php esc_html_e( 'oEmbed Caches In Post Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $oembed_postmeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $oembed_postmeta, $total_postmeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $oembed_postmeta ) ): ?>
							<button data-action="clean" data-clean_name="oembed_postmeta" data-clean_type="postmeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="oembed_postmeta" data-clean_type="postmeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				</tbody>
			</table>
			<?php do_action( 'lab_arc_db_clean_posts' ); ?>
			<p>&nbsp;</p>
		</div>
		<div id="lab_arc_db_clean_comment" data-tab="clean-comment" class="ui bottom attached tab segment">
			<h3><?php esc_html_e( 'Clean Comments', 'labinator-cleaner-reset-center' ); ?></h3>
			<p><?php printf( __( 'There are a total of <strong class="attention"><span class="lab-arc-db-clean-type-comments">%1$s</span> Comments</strong> and <strong class="attention"><span class="lab-arc-db-clean-type-commentmeta">%2$s</span> Comment Meta</strong>.', 'labinator-cleaner-reset-center' ), number_format_i18n( $total_comments ), number_format_i18n( $total_commentmeta ) ); ?></p>
			<div class="lab-arc-db-clean-message"></div>
			<table class="widefat lab-arc-db-cleaner">
				<thead>
				<tr>
					<th class="lab-arc-db-clean-details-col"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-count-col"><?php esc_html_e( 'Count', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-percent-col"><?php esc_html_e( '% Of', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-action-col"><?php esc_html_e( 'Action', 'labinator-cleaner-reset-center' ); ?></th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Unapproved Comments', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $unapproved_comments ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $unapproved_comments, $total_comments ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $unapproved_comments ) ): ?>
							<button data-action="clean" data-clean_name="unapproved_comments" data-clean_type="comments" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="unapproved_comments" data-clean_type="comments" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr class="alternate">
					<td>
						<strong><?php esc_html_e( 'Spammed Comments', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $spam_comments ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $spam_comments, $total_comments ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $spam_comments ) ): ?>
							<button data-action="clean" data-clean_name="spam_comments" data-clean_type="comments" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="spam_comments" data-clean_type="comments" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Deleted Comments', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $deleted_comments ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $deleted_comments, $total_comments ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $deleted_comments ) ): ?>
							<button data-action="clean" data-clean_name="deleted_comments" data-clean_type="comments" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="deleted_comments" data-clean_type="comments" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr class="alternate">
					<td>
						<strong><?php esc_html_e( 'Orphaned Comment Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $orphan_commentmeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $orphan_commentmeta, $total_commentmeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $orphan_commentmeta ) ): ?>
							<button data-action="clean" data-clean_name="orphan_commentmeta" data-clean_type="commentmeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="orphan_commentmeta" data-clean_type="commentmeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Duplicated Comment Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $duplicated_commentmeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $duplicated_commentmeta, $total_commentmeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $duplicated_commentmeta ) ): ?>
							<button data-action="clean" data-clean_name="duplicated_commentmeta" data-clean_type="commentmeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="duplicated_commentmeta" data-clean_type="commentmeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				</tbody>
			</table>
			<?php do_action( 'lab_arc_db_clean_comments' ); ?>
			<p>&nbsp;</p>
		</div>
		<div id="lab_arc_db_clean_user" data-tab="clean-user" class="ui bottom attached tab segment">
			<h3><?php esc_html_e( 'Clean User Meta', 'labinator-cleaner-reset-center' ); ?></h3>
			<p><?php printf( __( 'There are a total of <strong class="attention"><span class="lab-arc-db-clean-type-users">%1$s</span> Users</strong> and <strong class="attention"><span class="lab-arc-db-clean-type-usermeta">%2$s</span> User Meta</strong>.', 'labinator-cleaner-reset-center' ), number_format_i18n( $total_users ), number_format_i18n( $total_usermeta ) ); ?></p>
			<div class="lab-arc-db-clean-message"></div>
			<table class="widefat lab-arc-db-cleaner">
				<thead>
				<tr>
					<th class="lab-arc-db-clean-details-col"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-count-col"><?php esc_html_e( 'Count', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-percent-col"><?php esc_html_e( '% Of', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-action-col"><?php esc_html_e( 'Action', 'labinator-cleaner-reset-center' ); ?></th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Orphaned User Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $orphan_usermeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $orphan_usermeta, $total_usermeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $orphan_usermeta ) ): ?>
							<button data-action="clean" data-clean_name="orphan_usermeta" data-clean_type="usermeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="orphan_usermeta" data-clean_type="usermeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr class="alternate">
					<td>
						<strong><?php esc_html_e( 'Duplicated User Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $duplicated_usermeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $duplicated_usermeta, $total_usermeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $duplicated_usermeta ) ): ?>
							<button data-action="clean" data-clean_name="duplicated_usermeta" data-clean_type="usermeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="duplicated_usermeta" data-clean_type="usermeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				</tbody>
			</table>
			<?php do_action( 'lab_arc_db_clean_users' ); ?>
			<p>&nbsp;</p>
		</div>
		<div id="lab_arc_db_clean_term" data-tab="clean-term" class="ui bottom attached tab segment">
			<h3><?php esc_html_e( 'Clean Term', 'labinator-cleaner-reset-center' ); ?></h3>
			<p><?php printf( __( 'There are a total of <strong class="attention "><span class="lab-arc-db-clean-type-terms">%1$s</span> Terms</strong>, <strong class="attention "><span class="lab-arc-db-clean-type-termmeta">%2$s</span> Term Meta</strong>, <strong class="attention"><span class="lab-arc-db-clean-type-term_taxonomy">%3$s</span> Term Taxonomy</strong> and <strong class="attention"><span class="lab-arc-db-clean-type-term_relationships">%4$s</span> Term Relationships</strong>.', 'labinator-cleaner-reset-center' ), number_format_i18n( $total_terms ), number_format_i18n( $total_termmeta ), number_format_i18n( $total_term_taxonomy ), number_format_i18n( $total_term_relationships ) ); ?></p>
			<div class="lab-arc-db-clean-message"></div>
			<table class="widefat lab-arc-db-cleaner">
				<thead>
				<tr>
					<th class="lab-arc-db-clean-details-col"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-count-col"><?php esc_html_e( 'Count', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-percent-col"><?php esc_html_e( '% Of', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-action-col"><?php esc_html_e( 'Action', 'labinator-cleaner-reset-center' ); ?></th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Orphaned Term Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $orphan_termmeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $orphan_termmeta, $total_termmeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $orphan_termmeta ) ): ?>
							<button data-action="clean" data-clean_name="orphan_termmeta" data-clean_type="termmeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="orphan_termmeta" data-clean_type="termmeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr class="alternate">
					<td>
						<strong><?php esc_html_e( 'Duplicated Term Meta', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $duplicated_termmeta ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $duplicated_termmeta, $total_termmeta ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $duplicated_termmeta ) ): ?>
							<button data-action="clean" data-clean_name="duplicated_termmeta" data-clean_type="termmeta" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="duplicated_termmeta" data-clean_type="termmeta" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Orphaned Term Relationship', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $orphan_term_relationships ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $orphan_term_relationships, $total_term_relationships ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $orphan_term_relationships ) ): ?>
							<button data-action="clean" data-clean_name="orphan_term_relationships" data-clean_type="term_relationships" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="orphan_term_relationships" data-clean_type="term_relationships" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				<tr class="alternate">
					<td>
						<strong><?php esc_html_e( 'Unused Terms', 'labinator-cleaner-reset-center' ); ?></strong>
						<p><?php esc_html_e( 'Note that some unused terms might belong to draft posts that have not been published yet. Only clean this when you do not have any draft posts.', 'labinator-cleaner-reset-center' ); ?></p>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $unused_terms ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $unused_terms, $total_terms ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $unused_terms ) ): ?>
							<button data-action="clean" data-clean_name="unused_terms" data-clean_type="terms" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="unused_terms" data-clean_type="terms" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				</tbody>
			</table>
			<?php do_action( 'lab_arc_db_clean_terms' ); ?>
			<p>&nbsp;</p>
		</div>
		<div id="lab_arc_db_clean_option" data-tab="clean-option" class="ui bottom attached tab segment">
			<h3><?php esc_html_e( 'Clean Options', 'labinator-cleaner-reset-center' ); ?></h3>
			<p><?php printf( __( 'There are a total of <strong class="attention"><span class="lab-arc-db-clean-type-options">%s</span> Options</strong>.', 'labinator-cleaner-reset-center' ), number_format_i18n( $total_options ) ); ?></p>
			<div class="lab-arc-db-clean-message"></div>
			<table class="widefat lab-arc-db-cleaner">
				<thead>
				<tr>
					<th class="lab-arc-db-clean-details-col"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-count-col"><?php esc_html_e( 'Count', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-percent-col"><?php esc_html_e( '% Of', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-action-col"><?php esc_html_e( 'Action', 'labinator-cleaner-reset-center' ); ?></th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Transient Options', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $transient_options ); ?></span>
					</td>
					<td>
						<span class="lab-arc-db-clean-percentage"><?php echo $lab_arc_model->lab_arc_format_percentage( $transient_options, $total_options ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $transient_options ) ): ?>
							<button data-action="clean" data-clean_name="transient_options" data-clean_type="options" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="transient_options" data-clean_type="options" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				</tbody>
			</table>
			<?php do_action( 'lab_arc_db_clean_option' ); ?>
			<p>&nbsp;</p>
		</div>
		<div id="lab_arc_db_clean_db" data-tab="clean-db" class="ui bottom attached tab segment">
			<h3><?php esc_html_e( 'Clean Database', 'labinator-cleaner-reset-center' ); ?></h3>
			<p><?php printf( __( 'There are a total of <strong class="attention"><span class="lab-arc-db-clean-type-tables">%s</span> Tables</strong>.', 'labinator-cleaner-reset-center' ), number_format_i18n( $total_tables ) ); ?></p>
			<div class="lab-arc-db-clean-message"></div>
			<table class="widefat lab-arc-db-cleaner">
				<thead>
				<tr>
					<th class="lab-arc-db-clean-details-col"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-count-col"><?php esc_html_e( 'Count', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-percent-col"><?php esc_html_e( '% Of', 'labinator-cleaner-reset-center' ); ?></th>
					<th class="lab-arc-db-clean-action-col"><?php esc_html_e( 'Action', 'labinator-cleaner-reset-center' ); ?></th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td>
						<strong><?php esc_html_e( 'Optimize Tables', 'labinator-cleaner-reset-center' ); ?></strong>
						<p class="lab-arc-db-clean-details-data"></p>
					</td>
					<td>
						<span class="lab-arc-db-clean-count"><?php echo number_format_i18n( $total_tables ); ?></span>
					</td>
					<td>
						<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
					</td>
					<td>
						<?php if ( ! empty( $total_tables ) ): ?>
							<button data-action="clean" data-clean_name="optimize_database" data-clean_type="tables" class="button button-primary lab-arc-btn-clean"><?php esc_html_e( 'Clean', 'labinator-cleaner-reset-center' ); ?></button>
							<button data-action="clean_details" data-clean_name="optimize_database" data-clean_type="tables" class="button lab-arc-btn-clean-details"><?php esc_html_e( 'Details', 'labinator-cleaner-reset-center' ); ?></button>
							<?php
						else: ?>
							<?php esc_html_e( 'N/A', 'labinator-cleaner-reset-center' ); ?>
							<?php
						endif; ?>
					</td>
				</tr>
				</tbody>
			</table>
			<?php do_action( 'lab_arc_db_clean_database' ); ?>
			<p>&nbsp;</p>
		</div>
	</div>
	<div class="ui raised segment">
		<h3 class="lab-arc-clean-all-head"><?php esc_html_e( 'All-In-One Cleaner Option', 'labinator-cleaner-reset-center' ); ?></h3>
		<div class="ui grid">
			<div class="ten wide column lab-arc-clean-all-info">
				<div class="ui info message">
					<p class="lab-arc-clean-all-body"><?php esc_html_e( 'The "Clean All" button will delete all the entries that require cleaning. Please check all the tabs above before proceeding.', 'labinator-cleaner-reset-center' ); ?></p>
				</div>
			</div>
			<div class="six wide column lab-arc-clean-all-div">
				<div class="lab-arc-db-clean-all">
					<button class="ui red button lab-arc-btn-clean-all"><?php esc_html_e( 'Clean All', 'labinator-cleaner-reset-center' ); ?></button>
				</div>
			</div>
		</div>
	</div>
</div>
