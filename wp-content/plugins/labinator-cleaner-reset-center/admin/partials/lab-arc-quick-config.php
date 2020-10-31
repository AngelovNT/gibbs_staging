<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get global variable
global $lab_arc_model;

$permalinks             = get_option( 'permalink_structure' ); // Get permalink from options
$default_comment_status = get_option( 'default_comment_status' ); // Get default comment status options
$default_pingback_flag  = get_option( 'default_pingback_flag' ); // Get default ping back status
$default_ping_status    = get_option( 'default_ping_status' ); // Get default ping status
$avatar_default         = get_option( 'avatar_default' ); // Get default avatar
$discussion_url         = admin_url( 'options-discussion.php' ); // Get discussion url
$permalink_url          = admin_url( 'options-permalink.php' ); // Get permalink url
?>
<div class="wrap lab-arc-quick-config">
	<?php if ( isset( $_GET['lab_arc_cnfg_success'] ) ) { ?>
		<div class="lab-arc-blk-op-message">
			<div class='updated'>
				<p><?php esc_html_e( 'The action has been performed successfully!', 'labinator-cleaner-reset-center' ); ?></p>
			</div>
		</div>
		<?php
	} ?>
	<h2><?php esc_html_e( 'Labinator Quick Configurations', 'labinator-cleaner-reset-center' ); ?></h2>
	<div class="ui info message">
		<div class="header"><?php esc_html_e( 'Notes:', 'labinator-cleaner-reset-center' ); ?></div>
		<ul class="list">
			<li><?php echo sprintf( __( 'Note 1: For changing the value of the avatar to another value, you can check the settings page at: <a target="_blank" href="%s">%s</a>', 'labinator-cleaner-reset-center' ), $discussion_url, $discussion_url ); ?></li>
			<li><?php echo sprintf( __( 'Note 2: For advanced changes to the permalinks, please access the full settings page at: <a target="_blank" href="%s">%s</a>', 'labinator-cleaner-reset-center' ), $permalink_url, $permalink_url ); ?></li>
		</ul>
	</div>
	<br />
	<form method="POST" action="" id="lab_arc_quick_config_form">
		<table class="ui celled definition collapsing table">
			<thead class="full-width">
			<tr>
				<th>
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_config_all" class="lab-arc-cnfg-all"> <label></label>
					</div>
				</th>
				<th class="lab-arc-config-all"><?php esc_html_e( 'Name Of Configuration', 'labinator-cleaner-reset-center' ); ?></th>
				<th class="lab-arc-config-all"><?php esc_html_e( 'Current Value', 'labinator-cleaner-reset-center' ); ?></th>
			</tr>
			</thead>
			<tbody>
			<tr>
				<td class="collapsing lab-arc-quick-cnfg-tgl-btn">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_quick_cnfg[cnfg][permalinks]" class="lab-arc-cnfg-permalinks" />
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Set the permalinks to "/post-name/"', 'labinator-cleaner-reset-center' ); ?></td>
				<td>
					<span>
							<?php
							if ( $permalinks == '/%year%/%monthnum%/%day%/%postname%/' ) {
								esc_html_e( 'Day and Name', 'labinator-cleaner-reset-center' );
							} else if ( $permalinks == '/%year%/%monthnum%/%postname%/' ) {
								esc_html_e( 'Month and Name', 'labinator-cleaner-reset-center' );
							} else if ( $permalinks == '/archives/%post_id%' ) {
								esc_html_e( 'Numeric', 'labinator-cleaner-reset-center' );
							} else if ( $permalinks == '/%postname%/' ) {
								esc_html_e( 'Post Name', 'labinator-cleaner-reset-center' );
							} else if ( empty( $permalinks ) ) {
								esc_html_e( 'Plain', 'labinator-cleaner-reset-center' );
							} else {
								esc_html_e( 'Custom Structure', 'labinator-cleaner-reset-center' );
							}
							?>
					</span>
				</td>
			</tr>
			<tr>
				<td class="collapsing lab-arc-quick-cnfg-tgl-btn">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_quick_cnfg[cnfg][default_comment_status]" class="lab-arc-cnfg-default-comment-status" />
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Stop people from posting comments on new articles', 'labinator-cleaner-reset-center' ); ?></td>
				<td>
					<span><?php echo ! empty( $default_comment_status ) && $default_comment_status == 'open' ? 'Enabled' : 'Disabled'; ?></span>
				</td>
			</tr>
			<tr>
				<td class="collapsing lab-arc-quick-cnfg-tgl-btn">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_quick_cnfg[cnfg][default_pingback_flag]" class="lab-arc-cnfg-default-pingback-flag" />
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Disable all attempts to notify any blogs linked to from the article', 'labinator-cleaner-reset-center' ); ?></td>
				<td><span><?php echo ! empty( $default_pingback_flag ) ? 'Enabled' : 'Disabled'; ?></span></td>
			</tr>
			<tr>
				<td class="collapsing lab-arc-quick-cnfg-tgl-btn">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_quick_cnfg[cnfg][default_ping_status]" class="lab-arc-cnfg-default-ping-status" />
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Disable all link notifications from other blogs (pingbacks and trackbacks) on new articles', 'labinator-cleaner-reset-center' ); ?></td>
				<td>
					<span><?php echo ! empty( $default_ping_status ) && $default_ping_status == 'open' ? 'Enabled' : 'Disabled'; ?></span>
				</td>
			</tr>
			<tr>
				<td class="collapsing lab-arc-quick-cnfg-tgl-btn">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_quick_cnfg[cnfg][avatar_default]" class="lab-arc-cnfg-avatar-default">
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Set the default avatar to the "Gravatar logo"', 'labinator-cleaner-reset-center' ); ?></td>
				<td>
					<span>
							<?php
							if ( $avatar_default == 'mystery' ) {
								esc_html_e( 'Mystery Person', 'labinator-cleaner-reset-center' );
							} else if ( $avatar_default == 'blank' ) {
								esc_html_e( 'Blank', 'labinator-cleaner-reset-center' );
							} else if ( $avatar_default == 'gravatar_default' ) {
								esc_html_e( 'Gravatar', 'labinator-cleaner-reset-center' );
							} else if ( $avatar_default == 'identicon' ) {
								esc_html_e( 'Identicon (Generated)', 'labinator-cleaner-reset-center' );
							} else if ( $avatar_default == 'wavatar' ) {
								esc_html_e( 'Wavatar (Generated)', 'labinator-cleaner-reset-center' );
							} else if ( $avatar_default == 'monsterid' ) {
								esc_html_e( 'MonsterID (Generated)', 'labinator-cleaner-reset-center' );
							} else if ( $avatar_default == 'retro' ) {
								esc_html_e( 'Retro (Generated)', 'labinator-cleaner-reset-center' );
							}
							?>
					</span>
				</td>
			</tr>
			</tbody>
			<tfoot class="full-width">
			<tr>
				<th>
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_config_all" class="lab-arc-cnfg-all"> <label></label>
					</div>
				</th>
				<th colspan="2" class="lab-arc-blk-cnfg-btn">
					<input type="submit" value="<?php esc_html_e( 'Save All', 'labinator-cleaner-reset-center' ); ?>" class="ui red button lab-arc-quick-config-btn" name="lab_arc_quick_config_btn">
				</th>
			</tr>
			</tfoot>
		</table>
	</form>
</div>