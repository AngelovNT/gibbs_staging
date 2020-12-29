<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get global variable
global $lab_arc_model;

// Get post types
$post_types = get_post_types( array(
	'_builtin' => false,
) );

// Get taxonomies
$taxonomies = get_taxonomies( array(
	'_builtin' => false,
) );

// Get theme
$themes = wp_get_themes();

// Database Table Status
$total_pages           = $lab_arc_model->lab_arc_get_total_count_for_type( 'page', 'post_type' );
$total_posts           = $lab_arc_model->lab_arc_get_total_count_for_type( 'post', 'post_type' );
$total_categories      = $lab_arc_model->lab_arc_get_total_count_for_type( 'category', 'taxonomy' );
$total_tags            = $lab_arc_model->lab_arc_get_total_count_for_type( 'post_tag', 'taxonomy' );
$total_comments        = $lab_arc_model->lab_arc_get_total_count_for_type( 'post_comment', 'comment' );
$total_attachments     = $lab_arc_model->lab_arc_get_total_count_for_type( 'attachment', 'post_type' );
$total_sidebar_widgets = $lab_arc_model->lab_arc_get_total_count_for_type( 'sidebar', 'sidebar' );
$total_menus           = $lab_arc_model->lab_arc_get_total_count_for_type( 'menu', 'nav_menu' );
$total_theme           = 0;
$total_plugins         = count( get_option( 'active_plugins' ) );

foreach ( $post_types as $post_type ) {

	$total_post_type[ $post_type ] = $lab_arc_model->lab_arc_get_total_count_for_type( $post_type, 'post_type' ); // Get post_type count

}
foreach ( $taxonomies as $taxonomy ) {

	$total_taxonomy_type[ $taxonomy ] = $lab_arc_model->lab_arc_get_total_count_for_type( $taxonomy, 'taxonomy' ); // Get taxonomy count

}
foreach ( $themes as $theme ) {
	if ( strip_tags( $theme->author ) != 'the WordPress team' ) {
		$total_theme++; // Get theme count

	}
}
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
	<h2><?php esc_html_e( 'Labinator Bulk Delete Operations', 'labinator-cleaner-reset-center' ); ?></h2>
	<div class="ui warning message">
		<div class="header">
			<?php esc_html_e( 'Important Note:', 'labinator-cleaner-reset-center' ); ?>
		</div>
		<p>
			<?php esc_html_e( 'You are always advised to fully backup your website and database before you select any option.<br />Please check the options carefully and don\'t proceed with any operation unless you know precisely what you are doing.', 'labinator-cleaner-reset-center' ) ?>
		</p>
	</div>
	<form method="POST" action="" id="lab_arc_del_op_form">
		<table class="ui compact celled definition table">
			<thead class="full-width">
			<tr>
				<th>
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del_all" class="lab-arc-del-all"> <label></label>
					</div>
				</th>
				<th class="lab-arc-crt"><?php esc_html_e( 'Bulk Delete Operations', 'labinator-cleaner-reset-center' ); ?></th>
				<th><?php esc_html_e( 'Number of Entries', 'labinator-cleaner-reset-center' ); ?></th>
			</tr>
			</thead>
			<tbody>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[post_type][page]" class="lab-arc-del-pages">
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all pages', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_pages; ?></td>
			</tr>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[post_type][post]" class="lab-arc-del-posts">
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all posts', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_posts; ?></td>
			</tr>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[taxonomy][category]" class="lab-arc-del-cat">
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all categories', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_categories - 1; ?></td>
			</tr>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[taxonomy][post_tag]" class="lab-arc-del-tag">
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all tags', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_tags; ?></td>
			</tr>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[comment][comment]" class="lab-arc-del-comment">
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all comments', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_comments; ?></td>
			</tr>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[post_type][attachment]" class="lab-arc-del-attachment">
						<label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all attachments and uploads', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_attachments; ?></td>
			</tr>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[widget]" class="lab-arc-del-widget"> <label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all sidebar widgets', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_sidebar_widgets; ?></td>
			</tr>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[menu]" class="lab-arc-del-menu"> <label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all menus and their associated entries or links', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_menus; ?></td>
			</tr>
			<?php
			if ( ! empty( $total_post_type ) ) {
				foreach ( $total_post_type as $post_type_key => $post_type_val ) {

					$post_type_obj = get_post_type_object( $post_type_key );
					$post_label    = $post_type_obj->labels->singular_name;
					echo '<tr>';
					echo '<td class="collapsing">';
					echo '<div class="ui fitted slider checkbox">';
					echo '<input type="checkbox" name="lab_arc_del[post_type][' . $post_type_key . ']" class="lab-arc-del-' . $post_type_key . '"> <label></label>';
					echo '</div>';
					echo '</td>';
					echo '<td>' . __( 'Delete all ', 'labinator-cleaner-reset-center' ) . $post_label . '</td>';
					echo '<td>' . $post_type_val . '</td>';
					echo '</tr>';
				}
			}
			?>
			<?php
			if ( ! empty( $total_taxonomy_type ) ) {
				foreach ( $total_taxonomy_type as $taxonomy_type_key => $taxonomy_type_val ) {

					$tax_obj   = get_taxonomy( $taxonomy_type_key );
					$tax_label = $tax_obj->label;
					echo '<tr>';
					echo '<td class="collapsing">';
					echo '<div class="ui fitted slider checkbox">';
					echo '<input type="checkbox" name="lab_arc_del[taxonomy][' . $taxonomy_type_key . ']" class="lab-arc-del-' . $taxonomy_type_key . '"> <label></label>';
					echo '</div>';
					echo '</td>';
					echo '<td>' . __( 'Delete all ', 'labinator-cleaner-reset-center' ) . $tax_label . '</td>';
					echo '<td>' . $taxonomy_type_val . '</td>';
					echo '</tr>';
				}
			}
			?>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[theme]" class="lab-arc-del-theme"> <label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Delete all themes except the current active one and the default WordPress themes', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_theme; ?></td>
			</tr>
			<tr>
				<td class="collapsing">
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del[plugin]" class="lab-arc-del-plugin"> <label></label>
					</div>
				</td>
				<td><?php esc_html_e( 'Deactivate all plugins except the (Labinator Cleaner & Reset Center) plugin', 'labinator-cleaner-reset-center' ); ?></td>
				<td><?php echo $total_plugins - 1; ?></td>
			</tr>
			</tbody>
			<tfoot class="full-width">
			<tr>
				<th>
					<div class="ui fitted slider checkbox">
						<input type="checkbox" name="lab_arc_del_all" class="lab-arc-del-all"> <label></label>
					</div>
				</th>
				<th colspan="2" class="lab-arc-blk-op-del-btn">
					<input type="submit" value="<?php esc_html_e( 'Delete All Selections', 'labinator-cleaner-reset-center' ); ?>" class="ui red button lab-arc-crt-del-btn" name="lab_arc_del_btn">
				</th>
			</tr>
			</tfoot>
		</table>
	</form>
</div>
