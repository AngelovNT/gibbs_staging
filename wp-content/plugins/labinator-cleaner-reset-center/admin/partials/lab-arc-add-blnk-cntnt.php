<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<div class="wrap">
	<?php if ( isset( $_GET['lab_arc_blnk_data_success'] ) ) { ?>
		<div class="lab-arc-blk-op-message">
			<div class='updated'>
				<p><?php esc_html_e( 'The action has been performed successfully!', 'labinator-cleaner-reset-center' ); ?></p>
			</div>
		</div>
		<?php
	} ?>
	<h2><?php esc_html_e( 'Labinator Add Blank Content', 'labinator-cleaner-reset-center' ); ?></h2>
	<div class="ui raised padded text container segment lab-arc-add-blnk-cntnt">
		<div class="column">
			<form method="POST" id="lab-arc-add-blnk-cntnt">
				<div class="html ui top attached segment lab-arc-add-cntnt-block">
					<div class="ui top attached label lab-arc-add-cntnt-block-head">
						<div class="ui fitted checkbox">
							<input type="checkbox" name="lab_arc_create_cat" class="lab-arc-create-cat" id="lab_arc_create_cat" data-id="#lab_arc_create_cat_textarea">
							<label></label>
						</div>
						<div class="lab-arc-create-cat-label">
							<label for="lab_arc_create_cat"><?php esc_html_e( 'Create Multiple Categories', 'labinator-cleaner-reset-center' ); ?></label>
						</div>
					</div>
					<div class="ui form" id="lab_arc_create_cat_textarea">
						<div class="field">
							<textarea name="lab_arc_create_cat_data" placeholder="<?php esc_html_e( 'Please put Categories name seperated by commas(,)', 'labinator-cleaner-reset-center' ); ?>"></textarea>
						</div>
					</div>
				</div>
				<div class="html ui top attached segment lab-arc-add-cntnt-block">
					<div class="ui top attached label lab-arc-add-cntnt-block-head">
						<div class="ui fitted checkbox">
							<input type="checkbox" name="lab_arc_create_page" id="lab_arc_create_page" class="lab-arc-create-page" data-id="#lab_arc_create_page_textarea">
							<label></label>
						</div>
						<div class="lab-arc-create-page-label">
							<label for="lab_arc_create_page"><?php esc_html_e( 'Create Multiple Pages', 'labinator-cleaner-reset-center' ); ?></label>
						</div>
					</div>
					<div class="ui form" id="lab_arc_create_page_textarea">
						<div class="field">
							<textarea name="lab_arc_create_page_data" placeholder="<?php esc_html_e( 'Please put Pages name seperated by commas(,)', 'labinator-cleaner-reset-center' ); ?>"></textarea>
						</div>
					</div>
				</div>
				<div class="html ui top attached segment lab-arc-add-cntnt-block">
					<div class="ui top attached label lab-arc-add-cntnt-block-head">
						<div class="ui fitted checkbox">
							<input type="checkbox" name="lab_arc_create_post" id="lab_arc_create_post" class="lab-arc-create-post" data-id="#lab_arc_create_post_textarea">
							<label></label>
						</div>
						<div class="lab-arc-create-post-label">
							<label for="lab_arc_create_post"><?php esc_html_e( 'Create Multiple Posts', 'labinator-cleaner-reset-center' ); ?></label>
						</div>
					</div>
					<div class="ui form" id="lab_arc_create_post_textarea">
						<div class="field">
							<textarea name="lab_arc_create_post_data" placeholder="<?php esc_html_e( 'Please put Posts name seperated by commas(,)', 'labinator-cleaner-reset-center' ); ?>"></textarea>
						</div>
					</div>
				</div>
				<div class="lab-arc-add-blnk-cntnt-action">
					<input type="submit" class="ui fluid red button lab-arc-blnk-cntnt-btn" name="lab_arc_blnk_cntnt_btn" value="<?php esc_html_e( 'Create All', 'labinator-cleaner-reset-center' ); ?>">
				</div>
			</form>
		</div>
	</div>
</div>