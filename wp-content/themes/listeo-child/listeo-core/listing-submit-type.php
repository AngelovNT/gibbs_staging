<?php

/* Determine the type of form */
if(isset($_GET["action"])) {
	$form_type = $_GET["action"];
} else {
	$form_type = 'submit';
}
$current_user = wp_get_current_user();
$roles = $current_user->roles;
$role = array_shift( $roles );
if(!in_array($role,array('administrator','admin','owner'))) :
	$template_loader = new Listeo_Core_Template_Loader;
	$template_loader->get_template_part( 'account/owner_only');
	return;
endif;
?>
<form action="<?php  echo esc_url( $data->action ); ?>" method="post" id="submit-listing-form" class="listing-manager-form" enctype="multipart/form-data">

	<div id="add-listing">

		<!-- Section -->
		<div class="add-listing-section type-selection">

			<!-- Headline -->
			<div class="add-listing-headline">
				<h3><?php esc_html_e('Choose Listing Type','listeo_core') ?></h3>
			</div>
			<?php 	$listing_types = get_option('listeo_listing_types',array( 'service', 'rental', 'event' ));
					if(empty($listing_types)) { $listing_types = array('service'); }
				?>
			<div class="row">
				<div class="col-lg-12">
					<div class="listing-type-container">

						<?php
						 	$category_type = 'event';

							$catsArray = array(63,129,89,130,93,162);
							$listing_category_terms = get_terms( array(
							          'taxonomy' => 'listing_category',
							          'include' => $catsArray,
							          'hide_empty'  => false,
							          'orderby'  => 'include',
					        ));

							// Loop all the categories in the tye
					       	foreach($listing_category_terms as $key => $value){

					       		// Manually set the category types to listing_category categories

								$category_type = 'service';

					       		?>

								<a onclick="document.querySelector('input[name=listing_top_category]').value = <?php echo $value->term_id; ?>;" href="#" class="listing-type" data-type="<?php echo $category_type; ?>" style="min-width:calc(100%/2.5);">
									<?php

									// get category icon
									$icon = get_term_meta($value->term_id,'icon',true);

									// Default icon if missing
							        if(empty($icon)) { $icon = 'im im-icon-Globe' ; }

							        ?>
									<span class="listing-type-icon"><i class="<?php echo $icon; ?>"></i></span>
									<h3 class="listing_type_top_category" data-type="<?php echo $value->term_id; ?>"><?php echo $value->name; ?></h3>
									<p>Passende for:
										<?php $q_args = array(
											'pad_counts' => 'true',
											'hide_empty' => false,
											'parent' => $value->term_id,
										);
								       	$passendeFor = get_terms( 'listing_category', $q_args);
								       	$onlyNames = array();
								       	foreach($passendeFor as $k => $v){
								       		array_push($onlyNames, $v->name);
								       	}
										$str = implode (", ", $onlyNames);
										echo $str;
								       	?>
									</p>
								</a>

					       	<?php }

						?>

						<input type="hidden" id="listing_type" name="_listing_type">
					</div>
					<div class="add-listing-headline">
						<h4><?php esc_html_e('Tilbyr du noe som ikke passer i kategoriene over? Ta kontakt med oss på kontakt@gibbs.no','listeo_core') ?></h4>
					</div>
				</div>
			</div>

		</div>
	<div class="submit-page">
	<p>
	<h3> <h3>
		<input type="hidden" 	name="listeo_core_form" 		value="<?php echo $data->form; ?>" />
		<input type="hidden" 	name="listing_id" 				value="<?php echo esc_attr( $data->listing_id ); ?>" />
		<input type="hidden" 	name="step" 					value="<?php echo esc_attr( $data->step ); ?>" />
		<input type="hidden"	name="listing_top_category"		value="" />
		<button type="submit" name="continue"  style="display: none" class="button margin-top-20"><?php echo esc_attr( $data->submit_button_text ); ?> <i class="fa fa-arrow-circle-right"></i></button>
	</p>

</form>
</div>
</div>
