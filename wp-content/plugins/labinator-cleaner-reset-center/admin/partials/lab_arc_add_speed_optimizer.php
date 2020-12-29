<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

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
	<h2><?php esc_html_e( 'Labinator Speed Optimizer', 'labinator-cleaner-reset-center' ); ?></h2>

    <form method="post" action="options.php" id="lcrc_options">
        <?php settings_fields('lcrc_options'); ?>
        <?php do_settings_sections('lcrc_options'); ?>
        <?php submit_button(); ?>

        <script>
            (function ($) {
                $(".lcrc-tooltip").hover(function(){
                    $(this).closest("tr").find(".lcrc-tooltip-text-container").show();
                },function(){
                    $(this).closest("tr").find(".lcrc-tooltip-text-container").hide();
                });
            }(jQuery));
        </script>
    </form>
</div>