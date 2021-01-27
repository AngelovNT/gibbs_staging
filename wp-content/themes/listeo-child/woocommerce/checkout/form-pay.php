<?php
/**
 * Pay for order form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-pay.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;
if(isset($_GET['invoice-success']) && $_GET['invoice-success'] == 1){
    include('invoice-success.php');
}else{

	$totals = $order->get_order_item_totals();

	$user = wp_get_current_user();
	$user_name = get_user_meta( intval($user), 'billing_first_name',true);

    $user_last_name = get_user_meta( intval($user), 'billing_last_name',true);
    $user_city = get_user_meta( intval($user), 'billing_city',true);
    $user_postcode = get_user_meta( intval($user), 'billing_postcode',true);
    $user_country = get_user_meta( intval($user), 'billing_country',true);
    $user_phone = get_user_meta( intval($user), 'billing_phone',true);
    $user_email = get_user_meta( intval($user), 'billing_email',true);


    $user_company_name = get_user_meta( intval($user), 'billing_company',true);
	$user_address = get_user_meta(intval($user), 'billing_address_1',true);
	$user_personal_number = get_user_meta(intval($user),'personal_number',true);
	$user_company_number = get_user_meta(intval($user),'company_number',true);
	?>

<form id="order_review" class="listeo-pay-form" method="post">

	<table class="shop_table">
		<thead>
			<tr>
				<th class="product-name" colspan="2"><?php esc_html_e( 'Product', 'listeo' ); ?></th>
<!--				<th class="product-quantity">--><?php //esc_html_e( 'Qty', 'listeo' ); ?><!--</th>-->
				<th class="product-total"><?php esc_html_e( 'Totals', 'listeo' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( count( $order->get_items() ) > 0 ) : ?>
				<?php foreach ( $order->get_items() as $item_id => $item ) :

					$services = get_post_meta($order->get_id(),'listeo_services',true);
					?>
					<?php
					if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
						continue;
					}
					?>
					<tr class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'order_item', $item, $order ) ); ?>">
						<td class="product-name" colspan="2">
							<?php
								echo apply_filters( 'woocommerce_order_item_name', esc_html( $item->get_name() ), $item, false ); // @codingStandardsIgnoreLine

									do_action( 'woocommerce_order_item_meta_start', $item_id, $item, $order, false );

									wc_display_item_meta( $item );

									do_action( 'woocommerce_order_item_meta_end', $item_id, $item, $order, false );

								?>
								<?php
								$booking_id = get_post_meta($order->get_id(),'booking_id',true);
								if($booking_id){
									$bookings = new Listeo_Core_Bookings_Calendar;
									$booking_data = $bookings->get_booking($booking_id);

									$listing_id = get_post_meta($order->get_id(),'listing_id',true);

									//get post type to show proper date
									$listing_type = get_post_meta($listing_id,'_listing_type', true);
									echo '<div class="inner-booking-list">';
									if($listing_type == 'rental') { ?>
										<h5><?php esc_html_e('Dates:', 'listeo_core'); ?></h5>
										<?php echo date_i18n(get_option( 'date_format' ), strtotime($booking_data['date_start'])); ?> - <?php echo date_i18n(get_option( 'date_format' ), strtotime($booking_data['date_end'])); ?></li>
									<?php } else if($listing_type == 'service') { ?>
											<h5><?php esc_html_e('Dates:', 'listeo_core'); ?></h5>
											<?php echo date_i18n(get_option( 'date_format' ), strtotime($booking_data['date_start'])); ?>
											<?php esc_html_e('at','listeo_core'); ?> <?php echo date_i18n(get_option( 'time_format' ), strtotime($booking_data['date_start'])); ?> <?php if($booking_data['date_start'] != $booking_data['date_end']) echo  '- '.date_i18n(get_option( 'time_format' ), strtotime($booking_data['date_end'])); ?></li>
									<?php } else { //event?>


											<?php echo date_i18n(get_option( 'date_format' ), strtotime($booking_data['date_start'])); ?>
												<?php
												$event_start = get_post_meta($listing_id,'_event_date', true);
												$event_date = explode(' ', $event_start);
												if( isset($event_date[1]) ) { ?>
												<?php esc_html_e('at','listeo_core'); ?>

											<?php echo date_i18n(get_option( 'time_format' ), strtotime($event_date[1]));
										}?>

									<?php } ?>
									</div>
									<div class="inner-booking-list">
										<h5><?php esc_html_e('Extra Services:', 'listeo_core'); ?></h5>
										<?php echo listeo_get_extra_services_html($services); //echo wpautop( $details->service); ?>
									</div>
									<?php
										$details = json_decode($booking_data['comment']);
										if (
											(isset($details->childrens) && $details->childrens > 0)
											||
											(isset($details->adults) && $details->adults > 0)
											||
											(isset($details->tickets) && $details->tickets > 0)
										) { ?>
										<div class="inner-booking-list">
											<h5><?php esc_html_e('Booking Details:', 'listeo_core'); ?></h5>
											<ul class="booking-list">
												<li class="highlighted" id="details">
												<?php if( isset($details->childrens) && $details->childrens > 0) : ?>
													<?php printf( _n( '%d Child', '%s Children', $details->childrens, 'listeo_core' ), $details->childrens ) ?>
												<?php endif; ?>
												<?php if( isset($details->adults)  && $details->adults > 0) : ?>
													<?php printf( _n( '%d Guest', '%s Guests', $details->adults, 'listeo_core' ), $details->adults ) ?>
												<?php endif; ?>
												<?php if( isset($details->tickets)  && $details->tickets > 0) : ?>
													<?php printf( _n( '%d Ticket', '%s Tickets', $details->tickets, 'listeo_core' ), $details->tickets ) ?>
												<?php endif; ?>
												</li>
											</ul>
										</div>
										<?php }



							}
							?>
						</td>
<!--						<td class="product-quantity">--><?php //echo apply_filters( 'woocommerce_order_item_quantity_html', ' <strong class="product-quantity">' . sprintf( '&times; %s', esc_html( $item->get_quantity() ) ) . '</strong>', $item ); ?><!--</td>--><?php //// @codingStandardsIgnoreLine ?>
						<td class="product-subtotal"><?php echo wp_kses_post($order->get_formatted_line_subtotal( $item )); ?></td><?php // @codingStandardsIgnoreLine ?>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
		<tfoot>
			<?php if ( $totals ) : ?>
				<?php foreach ( $totals as $total ) : ?>
					<tr>
						<th scope="row" colspan="2"><?php echo wp_kses_post($total['label']); ?></th><?php // @codingStandardsIgnoreLine ?>
						<td class="product-total"><?php echo wp_kses_post($total['value']); ?></td><?php // @codingStandardsIgnoreLine ?>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tfoot>
	</table>

		<div id="payment">
			<?php if ( $order->needs_payment() ) : ?>
				<ul class="wc_payment_methods payment_methods methods">
					<?php
					if ( ! empty( $available_gateways ) ) {
						foreach ( $available_gateways as $gateway ) {
							wc_get_template( 'checkout/payment-method.php', array( 'gateway' => $gateway ) );
                            if(esc_attr( $gateway->id ) == 'dibs_easy' ):
                                ?>
                                <div class="dibs-easy-form">
                                    <p>Utleier vil sende faktura til deg utenfor gibbs.</p>
                                    <div class="row user-info-form" style="">
                                        <div class="col-xs-3 col-md-3">
                                            <div style="font-weight: bold;" >first name<span style="font-weight: lighter;color: red;">*</span></div>
                                            <input style="line-height: inherit; height: 25px;font-size: 12px;" class="dibs-first-name" type="text" value="<?php if($user_name){echo $user_name;}else{ echo 'first';}?>">
                                        </div>
                                        <div class="col-xs-3 col-md-3">
                                            <div style="font-weight: bold;">last_name<span style="font-weight: lighter;color: red;">*</span></div>
                                            <input style="line-height: inherit; height: 25px;font-size: 12px;" class="dibs-last-name" type="text" value="<?php if($user_last_name){echo $user_last_name;}else{ echo 'last';}?>">
                                        </div>
                                        <div class="col-xs-3 col-md-3">
                                            <div class="invoice-number-change" style="font-weight: bold;">email<span style="font-weight: lighter;color: red;">*</span></div>
                                            <input style="line-height: inherit; height: 25px;font-size: 12px;"	 class="dibs-email" type="text" value="<?php if($user_email){echo $user_email;}else{ echo 'email';}?>">
                                        </div>
                                        <div class="col-xs-3 col-md-3">
                                            <div class="invoice-number-change" style="font-weight: bold;">phone<span style="font-weight: lighter;color: red;">*</span></div>
                                            <input style="line-height: inherit; height: 25px;font-size: 12px;"	 class="dibs-phone" type="text" value="<?php if($user_phone){echo $user_phone;}else{ echo 'phone';}?>">
                                        </div>
                                    </div>
                                    <div class="row user-info-form" style="">
                                        <div class="col-xs-3 col-md-3">
                                            <div style="font-weight: bold;" >Adresse<span style="font-weight: lighter;color: red;">*</span></div>
                                            <input style="line-height: inherit; height: 25px;font-size: 12px;" class="dibs-address" type="text" value="<?php if($user_address){echo $user_address;}else{ echo 'address';}?>">
                                        </div>
                                        <div class="col-xs-3 col-md-3">
                                            <div style="font-weight: bold;">zipcode<span style="font-weight: lighter;color: red;">*</span></div>
                                            <input style="line-height: inherit; height: 25px;font-size: 12px;" class="dibs-postcode" type="text" value="<?php if($user_postcode){echo $user_postcode;}else{ echo 'postcode';}?>">
                                        </div>
                                        <div class="col-xs-3 col-md-3">
                                            <div class="invoice-number-change" style="font-weight: bold;">city<span style="font-weight: lighter;color: red;">*</span></div>
                                            <input style="line-height: inherit; height: 25px;font-size: 12px;"	 class="dibs-city" type="text" value="<?php if($user_city){echo $user_city;}else{ echo 'city';}?>">
                                        </div>
                                        <div class="col-xs-3 col-md-3">
                                            <div class="invoice-number-change" style="font-weight: bold;">country<span style="font-weight: lighter;color: red;">*</span></div>
                                            <input style="line-height: inherit; height: 25px;font-size: 12px;"	 class="dibs-country" type="text" value="<?php if($user_country){echo $user_country;}else{ echo 'country';}?>">
                                        </div>
                                    </div>
                                </div>

                            <?php
                            endif;
						}
					} else {
						echo '<li class="woocommerce-notice woocommerce-notice--info woocommerce-info">' . apply_filters( 'woocommerce_no_available_payment_methods_message', esc_html__( 'Sorry, it seems that there are no available payment methods for your location. Please contact us if you require assistance or wish to make alternate arrangements.', 'listeo' ) ) . '</li>'; // @codingStandardsIgnoreLine
					}
					?>
					<li class="invoice-method">
						<input id="payment_method_invoice" type="radio" class="input-radio" name="payment_method" value="invoice" data-order_button_text="">
						<label> Få tilsendt faktura fra utleier </label>
					</li>
					<div class="payment_box payment_method_invoice" style="display: block;">
						<p>Utleier vil sende faktura til deg utenfor gibbs.</p>
						<div class="row radio-buttons" style="padding: 10px 10px 0px 10px;">
							<div class="col-xs-12 col-md-12">
								<input style="float:left;" type="radio" id="company-radio" name="type-radio" value="company">
								<label style="margin-left: 20px;" for="company-radio">Organisasjoner/Bedrifter</label>

							</div>
							<div class="col-xs-12 col-md-12">
								<input style="float:left;" type="radio" id="person-radio" name="type-radio" value="person">
								<label style="margin-left: 20px;" for="person-radio">Privatpersoner</label>
							</div>
						</div>
						<div class="row user-info-form" style="visibility:none;">
							<div class="col-xs-12 col-md-12">
								<div style="font-weight: bold;" >Navn<span style="font-weight: lighter;color: red;">*</span></div>
								<input style="line-height: inherit; height: 25px;font-size: 12px;" class="invoice-name" type="text" value="<?php if($user_company_name){echo $user_company_name;}else{ echo 'Bedrift';}?>">
							</div>
							<div class="col-xs-6 col-md-6">
								<div style="font-weight: bold;">Adresse<span style="font-weight: lighter;color: red;">*</span></div>
								<input style="line-height: inherit; height: 25px;font-size: 12px;" class="invoice-address" type="text" value="<?php if($user_address){echo $user_address;}else{ echo 'Address';}?>">
							</div>
							<div class="col-xs-6 col-md-6">
								<div class="invoice-number-change" style="font-weight: bold;">Personnumber<span style="font-weight: lighter;color: red;">*</span></div>
								<input style="line-height: inherit; height: 25px;font-size: 12px;"	 class="invoice-number" type="text" value="<?php if($user_company_number){echo $user_company_number;}else{ echo 'Org nummer';}?>">
							</div>
						</div>
					</div>
				</ul>
			<?php endif; ?>
			<div class="form-row">
				<input type="hidden" name="woocommerce_pay" value="1" />

				<?php wc_get_template( 'checkout/terms.php' ); ?>

				<?php do_action( 'woocommerce_pay_order_before_submit' ); ?>

				<?php echo apply_filters( 'woocommerce_pay_order_button_html', '<button type="submit" class="button alt" id="place_order" value="' . esc_attr( $order_button_text ) . '" data-value="' . esc_attr( $order_button_text ) . '">' . esc_html( $order_button_text ) . '</button>' ); // @codingStandardsIgnoreLine ?>

				<?php do_action( 'woocommerce_pay_order_after_submit' ); ?>

				<?php wp_nonce_field( 'woocommerce-pay', 'woocommerce-pay-nonce' ); ?>
			</div>
		</div>
	</form>
	<button class="button alt" type="submit" style="display:none;"  id="invoice_pay_button" value="Pay using invoice" data-value="Pay using invoice">Betal med faktura</button>
    <button class="button alt" type="submit" style="display:none;"  id="dibs_pay_button" value="Pay using invoice" data-value="Pay using invoice">Betal for ordren</button>
    <?php

    ?>

	<div class='invoice-success' style="display: none; box-shadow: grey 0px 0px 100px 5px; z-index: 1000; text-align: center; background: white; position: absolute; top: 60%; width: 100%;">
		<?php include('invoice-success.php');?>
	</div>
<?php }


?>
<script>
	jQuery(document).ready(function(){


		jQuery('#payment_method_invoice').on('click', function(){
			jQuery('.payment_method_invoice').slideDown("slow");
			jQuery('.payment_box.payment_method_paypal').hide();
			jQuery('.payment_box.payment_method_vipps').hide();
			jQuery('.payment_box.payment_method_stripe').hide();
			jQuery('.dibs-easy-form').hide();
			jQuery('#invoice_pay_button').show();
            jQuery('#dibs_pay_button').hide();

            jQuery('#place_order').hide();
			console.log('invoice radio clicked');

		});

        jQuery('.payment_method_paypal').on('click', function(){
            jQuery('.payment_box.payment_method_vipps').hide();
            jQuery('.payment_box.payment_method_stripe').hide();
            jQuery('.dibs-easy-form').hide();
            jQuery('#invoice_pay_button').hide();
            jQuery('#place_order').show();
            jQuery('#dibs_pay_button').hide();


        });

		jQuery('.wc_payment_method').on('click', function(){
			jQuery('#payment_method_invoice').prop('checked', false);
			jQuery('.payment_method_invoice').hide();
			jQuery('#invoice_pay_button').hide();

		});

		jQuery('.radio-buttons').on('click', function(){
			var name = '<?php if($user_name){echo $user_name;}else{echo 'Navn';}?>'
			var company = '<?php if($user_company_name){echo $user_company_name;}else{echo 'Bedrift';}?>'
			var address = '<?php if($user_address){echo $user_address;}else{echo 'Adresse';}?>';
			var personalNumber = '<?php if($user_personal_number){echo $user_personal_number;}else{echo 'Personnummer';}?>';
			var companyNumber = '<?php if($user_company_number){echo $user_company_number;}else{echo 'Org nummer';}?>';
			if(jQuery('.radio-buttons input[name=type-radio]:checked').val() =='person'){
				jQuery('.invoice-number-change').text('Personnummer');
				jQuery('.user-info-form').show();
				jQuery('.invoice-name').attr('value',`${name}`);
				jQuery('.invoice-number').attr('value',`${personalNumber}`);
				jQuery('.invoice-address').attr('value',`${address}`);

			}else{
				jQuery('.invoice-number-change').text('Org nummer');

				jQuery('.user-info-form').show();
				jQuery('.invoice-name').attr('value',`${company}`);
				jQuery('.invoice-number').attr('value',`${companyNumber}`);
				jQuery('.invoice-address').attr('value',`${address}`);

			}
		});


		jQuery('#invoice_pay_button').on('click', function(){
            jQuery('#dibs_pay_button').hide();

            var origin = window.location.origin;
			var _name = jQuery('.invoice-name').val();
			var _number = jQuery('.invoice-number').val();
			var _address = jQuery('.invoice-address').val();
			var _type;
			var _booking_id = '	<?php
								$order_id = $order->get_id();
								global $wpdb;
								$results = $wpdb->get_results("SELECT `ID` FROM `" . $wpdb->prefix . "bookings_calendar` WHERE `order_id` = '$order_id' ");
								echo $results[0]->ID;
								?>';
			var allow = false;
			if(jQuery('#person-radio').is(':checked')){
				_type = 'person';
				allow = true;
			}else if(jQuery('#company-radio').is(':checked')){
				_type = 'company';
				allow = true;
			}else{
				alert('Please select company or person!');
				allow = false;
			}
			if(allow){
				if(_name == 'Navn' || _number == 'Org nummer' || _name == 'Bedrift' || _number == 'Personnummer' || _address == 'Adresse'){
					alert('Fill the empty fields!');
					return false;
				}else{
					var ajax_data = {
						'action': 'invoice_radio_button',
						'name': _name,
						'address': _address,
						'number': _number,
						'type': _type,
						'booking_id': _booking_id
					};

					jQuery.ajax({
						type: "POST",
						url: listeo.ajaxurl,
						data: ajax_data,
						success: function () {
							jQuery('.invoice-success').fadeIn(1000);
							setTimeout(() => {
								window.open(`${origin}/gibbstest/dashboard/my-bookings/?status=waiting`,'_self');
							}, 3000);
						}
					});
				}
			}

		});


        jQuery('#payment_method_dibs_easy').on('click', function(){
            jQuery('.dibs-easy-form').slideDown('slow');
            jQuery('.payment_box.payment_method_paypal').hide();
            jQuery('.payment_box.payment_method_vipps').hide();
            jQuery('.payment_box.payment_method_stripe').hide();
            jQuery('.payment_box.payment_method_invoice').hide();
            jQuery('#dibs_pay_button').show();
            jQuery('#place_order').hide();
            console.log('nets radio clicked');

        });

        jQuery('#dibs_pay_button').on('click', function(){

            var _name = jQuery('.dibs-first-name').val();
            var _last_name = jQuery('.dibs-last-name').val();
            var _email = jQuery('.dibs-email').val();
            var _phone = jQuery('.dibs-phone').val();
            var _address = jQuery('.dibs-address').val();
            var _postcode = jQuery('.dibs-postcode').val();
            var _city = jQuery('.dibs-city').val();
            var _country = jQuery('.dibs-country').val();


            if(_name == 'first' || _last_name == 'last'){
                alert('Fill the empty fields!');
                return false;
            }else{
                var ajax_data = {
                    'action': 'nets_user_form',
                    'name': _name,
                    'last_name' : _last_name,
                    'email': _email,
                    'phone' : _phone,
                    'address': _address,
                    'postcode': _postcode,
                    'city' : _city,
                    'country' : _country,
                    'order_id': <?php echo $order->get_id()?>
                };

                jQuery.ajax({
                    type: "POST",
                    url: listeo.ajaxurl,
                    data: ajax_data,
                    success: function (data) {
                        console.log('NETS SUCCESS');
                        setTimeout(function(){
                            jQuery('#place_order').click();

                        }, 2000);
                    }
                });
            }

        });
	});
</script>