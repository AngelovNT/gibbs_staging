<?php

// get user email
$current_user = wp_get_current_user();

function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}


$email = $current_user->user_email;
$first_name =  $current_user->first_name;
$last_name =  $current_user->last_name;
$first_hour = explode(' ',$data->_hour, 3)[0];
$first_hour = explode(':',$first_hour)[0];
$second_hour = explode(' ',$data->_hour, 3)[2];
$second_hour = explode(':',$second_hour)[0];
// get meta of listing

// get first images
$gallery = get_post_meta( $data->listing_id, '_gallery', true );
$instant_booking = get_post_meta( $data->listing_id, '_instant_booking', true );
$listing_type = get_post_meta( $data->listing_id, '_listing_type', true );

foreach ( (array) $gallery as $attachment_id => $attachment_url )
{
    $image = wp_get_attachment_image_src( $attachment_id, 'listeo-gallery' );
    break;
}

?>


<div class="row" <?php if(isMobile()){?> style="display: flex;flex-direction: column-reverse;" <?php }?>>
    <!-- Content
    ================================================== -->
    <div class="col-lg-8 col-md-8 padding-right-30">
    
        <h3 class="margin-top-0 margin-bottom-30"><?php esc_html_e('Personal Details', 'listeo_core'); ?></h3>

        <form id="booking-confirmation" action="" method="POST">
            <input type="hidden" name="confirmed" value="yessir" />
            <input type="hidden" name="discount-type" value="<?php echo $_POST['discount'];?>" />
            <input type="hidden" name="value" value="<?php echo $data->submitteddata; ?>" />
            <?php
            $servicesTax = 0;
            $bookable_services = listeo_get_bookable_services($data->listing_id);
            $i = 0;
            foreach ($bookable_services as $key => $service) {

                $countable = array_column($data->services,'value');
                if(in_array(sanitize_title($service['name']),array_column($data->services,'service'))) {
                    if($service['tax'] > 0){
                        $servicesTax += (($service['tax']/100) * $service['price'])*$countable[$i];
                    }
                    $i++;
                }

            }  ?>
            <input type="hidden" name="taxPrice" value="<?php echo ($servicesTax + $data->taxprice); ?>" />
            <?php
            $bookable_services = listeo_get_bookable_services($data->listing_id);
            foreach ($bookable_services as $key => $service) {
                $countable = array_column($data->services,'value');
                $i = 0;
                if(in_array(sanitize_title($service['name']),array_column($data->services,'service'))) {
                    if($service['tax'] > 0){
                        $servicesTax += (($service['tax']/100) * $service['price'])*$countable[$i];
                    }
                    $i++;
                }
            } ?>
            <div class="row">

                <div class="col-md-6">
                    <label><?php esc_html_e('First Name', 'listeo_core'); ?></label>
                    <input type="text" name="firstname" value="<?php esc_html_e($first_name); ?>" >
                </div>

                <div class="col-md-6">
                    <label><?php esc_html_e('Last Name', 'listeo_core'); ?></label>
                    <input type="text" name="lastname" value="<?php esc_html_e($last_name); ?>" >
                </div>

<!--                Hide email and telephone-->
<!--                <div class="col-md-6">-->
<!--                    <div class="input-with-icon medium-icons">-->
<!--                        <label>--><?php //esc_html_e('E-Mail Address', 'listeo_core'); ?><!--</label>-->
<!--                        <input type="text" name="email" value="--><?php //esc_html_e($email); ?><!--" >-->
<!--                        <i class="im im-icon-Mail"></i>-->
<!--                    </div>-->
<!--                </div>-->
<!---->
<!--                <div class="col-md-6">-->
<!--                    <div class="input-with-icon medium-icons">-->
<!--                        <label>--><?php //esc_html_e('Phone', 'listeo_core'); ?><!--</label>-->
<!--                        <input type="text" name="phone" value="--><?php //esc_html_e( get_user_meta( $current_user->ID, 'billing_phone', true) ); ?><!--" >-->
<!--                        <i class="im im-icon-Phone-2"></i>-->
<!--                    </div>-->
<!--                </div>-->
                <!-- /// -->
                <?php if(get_option('listeo_add_address_fields_booking_form')) : ?>
                    <div class="col-md-6">

                        <label><?php esc_html_e('Street Address', 'listeo_core'); ?></label>
                        <input type="text" name="billing_address_1" value="<?php esc_html_e( get_user_meta( $current_user->ID, 'billing_address_1', true) ); ?>" >

                    </div>

                    <div class="col-md-6">

                        <label><?php esc_html_e('Postcode/ZIP', 'listeo_core'); ?></label>
                        <input type="text" name="billing_postcode" value="<?php esc_html_e( get_user_meta( $current_user->ID, 'billing_postcode', true) ); ?>" >

                    </div>
                    <div class="col-md-6">

                        <label><?php esc_html_e('Town', 'listeo_core'); ?></label>
                        <input type="text" name="billing_city" value="<?php esc_html_e( get_user_meta( $current_user->ID, 'billing_country', true) ); ?>" >

                    </div>
                    <div class="col-md-6">

                        <label><?php esc_html_e('Country', 'listeo_core'); ?></label>
                        <input type="text" name="billing_country" value="<?php esc_html_e( get_user_meta( $current_user->ID, 'billing_country', true) ); ?>" >

                    </div>
                <?php endif; ?>
                <!-- /// -->
                <div class="col-md-12 margin-top-15">
                    <label><?php esc_html_e('Message', 'listeo_core'); ?></label>
                    <textarea name="message" placeholder="<?php esc_html_e('En kort melding angående henvendelsen eller noe du lurer på (valgfritt)','listeo_core'); ?>" id="booking_message" cols="20"></textarea>
                </div>

            </div>
        </form>
        <div class="pdfDoc" style="background:#f9f9f9;font-family:source sans pro;padding:15px;">
        <h4 style="font-weight: bolder">Utleier krever at du har lest og godkjent betingelser før forespørsel kan sendes</h4>

        <div id="pdfLinks">
            <?php for ($i = 0; $i < 10; $i++) {
                $link = get_post_custom_values($key = '_pdf_document'.$i,$data->listing_id)[0];
                $path = explode("/", $link);
                $linkName = end($path);
                if($link != null){ ?>
                    <i class='fa fa-file-download'></i><span style='margin-left:5px;'><a style='color:#0C7868;' target='_blank' href='<?php echo $link?>'><?php echo $linkName ?></a></span><br>
                <?php }
            }?>
        </div>

        <div class="row">
            <input style="margin: 0 0 0 15px;width: auto;height:auto;" type="checkbox" id="pdfApprove">
            <span>Jeg har lest og godkjenner betingelsene</span>
        </div>
    </div>

    <?php

    $openingHours = get_post_meta($data->listing_id,'_slots');
    $openingHoursTest = explode(',',$openingHours[0],7);

    $counter = 0;
    foreach ($openingHoursTest as $dayHours){

        if (strlen($dayHours) > 3)
            $boolVariable = true;
        else
            $boolVariable = false;
        switch ($counter) {
            case 0:
                $mondayHours = $boolVariable;
                break;
            case 1:
                $tuesdayHours = $boolVariable;
                break;
            case 2:
                $wednesdayHours = $boolVariable;
                break;
            case 3:
                $thursdayHours = $boolVariable;
                break;
            case 4:
                $fridayHours = $boolVariable;
                break;
            case 5:
                $saturdayHours = $boolVariable;
                break;
            case 6:
                $sundayHours = $boolVariable;
                break;
        }
        $counter++;
    }

    ?>


    <div id="repeatedBookingElement">

<!--        <h4>Repeat booking</h4>-->
<!--        <div id="repeatOptions" style="display:inline">-->
<!--            <div class="row">-->
<!--                <label class="col-md-5" for="option1">Repeat every week to select date-->
<!--                    <input style="margin: revert;" class="col-lg-2 repeat" id="option1" type="radio" name="repeat" value="option1"/>-->
<!--                </label>-->
<!--                <label class="col-md-4" for="option2">Repeat every other week-->
<!--                    <input style="margin: revert;" class="col-lg-2 repeat" id="option2" type="radio" name="repeat" value="option2"/>-->
<!--                </label>-->
<!--                <label class="col-md-3" for="option3">Repea once a month-->
<!--                    <input style="margin: revert;" class="col-lg-2 repeat" id="option3" type="radio" name="repeat" value="option3"/>-->
<!--                </label>-->
<!--            </div>-->
<!--        </div>-->

        <!-- second part -->
        <div class="selectDates" style="display: none">
            <div class="row">
                <div class="col-md-12 date">
                    <h4>Til dato</h4>
                    <div class="row">
                        <div class="col-md-8">
                            <input id='repeatToDate' type="date" class="d">
                        </div>

                        <div class="col-md-4" style="text-align: right; display:none;">
                            <a id="repeatBookingButtonMultiplyDaysOne" class="button">Check Availability</a>
                        </div>
                        <div class="col-md-4" style="text-align: right; display:none;">
                            <a id="repeatBookingButtonMultiplyDaysTwo" class="button">Check Availability</a>
                        </div>
                        <div class="col-md-4" style="text-align: right; display:none;">
                            <a id="repeatBookingButtonMultiplyDaysThree" class="button">Check Availability</a>
                        </div>
                    </div>
                </div>
            </div>
            <div id="repeatDays" class="row days">
                <div class="col-md-1" style="
                <?php if (!$mondayHours): ?>
                        pointer-events:none;
                <?php endif; ?>
                        float:left; text-align: center; margin: 0px 1px 0px 1px">
                    <label class="Man">Man<br>
                        <input id="repeatMan" style=" width: 20px;height: 20px;" type="checkbox"/>
                    </label>
                </div>
                <div class="col-md-1" style="
                <?php if (!$tuesdayHours): ?>
                        pointer-events:none;
                <?php endif; ?>
                        float:left; text-align: center; margin: 0px 1px 0px 1px">
                    <label class="Tir">Tir<br>
                        <input id="repeatTir" style=" width: 20px;height: 20px;" type="checkbox"/>
                    </label>
                </div>
                <div class="col-md-1" style="
                <?php if (!$wednesdayHours): ?>
                        pointer-events:none;
                <?php endif; ?>
                        float:left;text-align: center; margin: 0px 1px 0px 1px">
                    <label class="Ons">Ons<br>
                        <input id="repeatOns" style=" width: 20px;height: 20px;" type="checkbox"/>
                    </label>
                </div>
                <div class="col-md-1" style="
                <?php if (!$thursdayHours): ?>
                        pointer-events:none;
                <?php endif; ?>
                        float:left;text-align: center; margin: 0px 1px 0px 1px">
                    <label class="Tor">Tor<br>
                        <input id="repeatTor" style=" width: 20px;height: 20px;" type="checkbox"/>
                    </label>
                </div>
                <div class="col-md-1" style="
                <?php if (!$fridayHours): ?>
                        pointer-events:none;
                <?php endif; ?>
                        float:left; text-align: center; margin: 0px 1px 0px 1px">
                    <label class="Fre">Fre<br>
                        <input id="repeatFre" style=" width: 20px;height: 20px;" type="checkbox"/>
                    </label>
                </div>
                <div class="col-md-1" style="
                <?php if (!$saturdayHours): ?>
                        pointer-events:none;
                <?php endif; ?>
                        float:left; text-align: center; margin: 0px 1px 0px 1px">
                    <label class="Lorx">Lor<br>
                        <input id="repeatLor" style=" width: 20px;height: 20px;" type="checkbox"/>
                    </label>
                </div>
                <div class="col-md-1" style="
                <?php if (!$sundayHours): ?>
                        pointer-events:none;
                <?php endif; ?>
                        float:left; text-align: center; margin: 0px 1px 0px 1px">
                    <label class="Son">Son<br>
                        <input id="repeatSon" style=" width: 20px;height: 20px;" type="checkbox"/>
                    </label>
                </div>
                <div class="secondRepeatdButtons">
                    <div class="col-md-4" style="text-align: right; display:none;">
                        <a id="repeatBookingButton" class="button">Check Availability</a>
                    </div>
                    <div class="col-md-4" style="text-align: right;display:none;">
                        <a id="repeatBookingButtonOptionTwo" class="button">Check Availability</a>
                    </div>
                    <div class="col-md-4" style="text-align: right;display:none;">
                        <a id="repeatBookingButtonOptionThree" class="button">Check Availability</a>
                    </div>
                </div>
            </div>
        </div>

        <div id="availableDates">
            <ul id="listOfAvailableDates">

            </ul>
        </div>
    </div>

    <!--after repeat booking-->
    <a href="#" class="button booking-confirmation-btn margin-top-20"><div class="loadingspinner"></div><span class="book-now-text">
				<?php
                if(get_option('listeo_disable_payments')) {
                    ($instant_booking == 'on') ? esc_html_e('Confirm', 'listeo_core') : esc_html_e('Confirm and Book', 'listeo_core') ;
                } else {
                    ($instant_booking == 'on') ? esc_html_e('Confirm and Pay', 'listeo_core') : esc_html_e('Confirm and Book', 'listeo_core') ;
                }
                ?></span></a>
    <p style="<?php if(!isMobile()){?> width: 27%; <?php } ?> text-align: center;">Du blir ikke belastet ennå</p>
    </div>

    <!-- Sidebar
    ================================================== -->
    <div class="col-lg-4 col-md-4 margin-top-0 margin-bottom-60">

    <!-- Booking Summary -->
    <div class="listing-item-container compact order-summary-widget">
        <div class="listing-item">
            <img src="<?php echo $image[0]; ?>" alt="">

            <div class="listing-item-content">
                <?php $rating = get_post_meta($data->listing_id, 'listeo-avg-rating', true);
                if(isset($rating) && $rating > 0 ) : ?>
                    <div class="numerical-rating" data-rating="<?php $rating_value = esc_attr(round($rating,1)); printf("%0.1f",$rating_value); ?>"></div>
                <?php endif; ?>
                <h3><?php echo get_the_title($data->listing_id); ?></h3>
                <?php if(get_the_listing_address($data->listing_id)) { ?><span><?php the_listing_address($data->listing_id); ?></span><?php } ?>
            </div>
        </div>
    </div>
    <div class="boxed-widget opening-hours summary margin-top-0">
        <h3><i class="fa fa-calendar-check-o"></i> <?php esc_html_e('Booking Summary', 'listeo_core'); ?></h3>
        <?php
        $currency_abbr = get_option( 'listeo_currency' );
        $currency_postion = get_option( 'listeo_currency_postion' );
        $currency_symbol = Listeo_Core_Listing::get_currency_symbol($currency_abbr);

        ?>
        <ul id="booking-confirmation-summary">

            <li id='booking-confirmation-summary-date'>
                <?php esc_html_e('Date', 'listeo_core'); ?> <span><?php echo $data->date_start; ?> <?php if ( isset( $data->date_end ) && $data->date_start != $data->date_end ) echo '<b> - </b>' . $data->date_end; ?></span>
            </li>
            <?php if ( isset($data->_hour) ) { ?>
                <li id='booking-confirmation-summary-time'>
                    <?php esc_html_e('Time', 'listeo_core'); ?> <span><?php echo $data->_hour; if(isset($data->_hour_end)) { echo ' - '; echo $data->_hour_end; }; ?></span>
                </li>
            <?php } ?>
            <?php $max_guests = get_post_meta($data->listing_id,"_max_guests",true);
            if(get_option('listeo_remove_guests')){
                $max_guests = 1;
            }
            if(!get_option('listeo_remove_guests')) : ?>

                <?php if ( isset( $data->adults ) || isset( $data->childrens ) ) { ?>
                    <li id='booking-confirmation-summary-guests'>
                        <?php
                            $ar = json_encode(get_the_terms($data->listing_id, 'listing_category'));
							$category_id = substr($ar, 12);
                            $category_id = substr($category_id, 0, strpos($category_id, ","));
                            if($category_id == '164' || $category_id == '165' || $category_id == '297' || $category_id == '314' || $category_id == '82'){
                                echo 'Antall gjester';
                            }else{
                                echo 'Antall';
                            }
                        ?>
                        <span><?php if ( isset( $data->adults ) ) echo $data->adults;
                            if ( isset( $data->childrens ) ) echo $data->childrens . ' Childrens ';
                            ?></span>
                    </li>
                <?php }

            endif;

            if ( isset( $data->tickets )) { ?>
                <li id='booking-confirmation-summary-tickets'>
                    <?php esc_html_e('Tickets', 'listeo_core'); ?> <span><?php if ( isset( $data->tickets ) ) echo $data->tickets;?></span>
                </li>
            <?php } ?>

            <?php if($data->normal_price>0 && $data->price>0): ?>

                <li class="total-costs"><?php esc_html_e('Valgt tid', 'listeo_core'); ?><span>
						<?php if($currency_postion == 'before') { echo $currency_symbol.' '; } echo $data->normal_price; if($currency_postion == 'after') { echo ' '.$currency_symbol; } ?></span></li>
            <?php endif; ?>

            <?php if( isset($data->services) && !empty($data->services)) { ?>
                <li id='booking-confirmation-summary-services'>
                    <h5 id="summary-services"><?php esc_html_e('Additional Services','listeo_core'); ?></h5>
                    <ul>
                        <?php
                        $servicesTax = 0;
                        $bookable_services = listeo_get_bookable_services($data->listing_id);
                        $i = 0;
                        if($listing_type == 'rental') {
                            if(isset($data->date_start) && !empty($data->date_start) && isset($data->date_end) && !empty($data->date_end)){

                                $firstDay = new DateTime( $data->date_start );
                                $lastDay = new DateTime( $data->date_end . '23:59:59') ;

                                $days = $lastDay->diff($firstDay)->format("%a");
                            } else {
                                $days = 1;
                            }
                        } else {
                            $days = 1;
                        }
                        if(isset($data->adults)){
                            $guests = $data->adults;
                        } else{
                            $guests = $data->tickets;
                        }


                        foreach ($bookable_services as $key => $service) {

                            // $data->date_start
                            // $data->date_end;
                            // days

                            $countable = array_column($data->services,'value');

                            if(in_array(sanitize_title($service['name']),array_column($data->services,'service'))) {
                                ?>
                                <li>
							 			<span><?php
                                            if(empty($service['price']) || $service['price'] == 0) {
                                                esc_html_e('Free','listeo_core');
                                            } else {
                                                if($currency_postion == 'before') { echo $currency_symbol.' '; }
                                                $s_price = listeo_calculate_service_price($service, $guests, $days, $countable[$i] );
                                                $s_price += (($service['tax']/100) * $s_price);
                                                echo $s_price;
                                                if($currency_postion == 'after') { echo ' '.$currency_symbol; }
                                            }
                                            ?> (ink. mva)</span>
                                    <?php echo esc_html(  $service['name'] );
                                    if( isset($countable[$i]) && $countable[$i] > 1 ) { ?>
                                        <em>(*<?php echo $countable[$i];?>)</em>
                                    <?php } ?>
                                </li>
                                <?php
                                    if($service['tax'] > 0){
                                        $servicesTax += (($service['tax']/100) * $service['price'])*$countable[$i];
                                    }
                                    $i++;
                            }

                        }  ?>
                    </ul>
                </li>
            <?php } ?>

            <?php if($data->price>0): ?>
                <li class="total-costs"><?php esc_html_e('Total mva', 'listeo_core'); ?><span>
						<?php if($currency_postion == 'before') { echo $currency_symbol.' '; } echo
                        ($data->taxprice + $servicesTax); if($currency_postion == 'after') { echo ' '.$currency_symbol; } ?></span></li>
            <?php endif; ?>

            <?php if($data->price>0): ?>

                <li class="total-costs"><?php esc_html_e('Totalsum (ink. mva)', 'listeo_core'); ?><span>
						<?php if($currency_postion == 'before') { echo $currency_symbol.' '; } echo $data->price; if($currency_postion == 'after') { echo ' '.$currency_symbol; } ?></span></li>
            <?php endif; ?>
        </ul>
    </div>
    <!-- Booking Summary / End -->

</div>

</div>

<?php
$_SESSION['date_start'] = $data->date_start;
$_SESSION['date_end'] = $data->date_end;
$_SESSION['time'] = $data->_hour; // both start and end
$_SESSION['title'] = get_the_title($data->listing_id);

$_SESSION['id'] = $data->listing_id;
$_SESSION['status'] = 'waiting';
?>
<script>

    //get Week function
    Date.prototype.getWeek = function() {
        var date = new Date(this.getTime());
        date.setHours(0, 0, 0, 0);
        date.setDate(date.getDate() + 3 - (date.getDay() + 6) % 7);
        var week1 = new Date(date.getFullYear(), 0, 4);
        return 1 + Math.round(((date.getTime() - week1.getTime()) / 86400000
            - 3 + (week1.getDay() + 6) % 7) / 7);
    }

    function getDates(startDate, stopDate, checkMon, checkTue, checkWen, checkThu, checkFri, checkSut, checkSun) {
        let dateArray = [];
        let currentDate = moment(startDate);
        let endDate = moment(stopDate);
        while (currentDate <= endDate) {
            currentDate = new Date(currentDate);
            switch (currentDate.getDay()) {
                case 0:
                    if (checkSun)
                        dateArray.push(moment(currentDate).format('MM/DD/YYYY'));
                    break;
                case 1:
                    if (checkMon)
                        dateArray.push(moment(currentDate).format('MM/DD/YYYY'));
                    break;
                case 2:
                    if (checkTue)
                        dateArray.push(moment(currentDate).format('MM/DD/YYYY'));
                    break;
                case 3:
                    if (checkWen)
                        dateArray.push(moment(currentDate).format('MM/DD/YYYY'));
                    break;
                case 4:
                    if (checkThu) {
                        dateArray.push(moment(currentDate).format('MM/DD/YYYY'));
                    }
                    break;
                case 5:
                    if (checkFri) {
                        dateArray.push(moment(currentDate).format('MM/DD/YYYY'));
                    }
                    break;
                case 6:
                    if (checkSut) {
                        dateArray.push(moment(currentDate).format('MM/DD/YYYY'));
                    }
                    break;
            }
            currentDate = moment(currentDate).add(1, 'days');
        }
        return dateArray;
    }

    if(jQuery('#pdfLinks').children().length == 0){
        jQuery('#pdfApprove').click();
        jQuery('.pdfDoc').hide();
    }

    if(!jQuery('#pdfApprove').is(':checked')){
        jQuery('.booking-confirmation-btn').css('pointer-events','none');
    }

    jQuery('#pdfApprove').change(function() {
        if(!jQuery('#pdfApprove').is(':checked')){
            jQuery('.booking-confirmation-btn').css('pointer-events','none');
        }else{
            jQuery('.booking-confirmation-btn').css('pointer-events','');
        }
    });

    <?php if($data->date_start == null):?>
    jQuery('#repeatedBookingElement').hide();
    <?php endif; ?>

    <?php if($data->date_start != null):?>

    jQuery('#repeatOptions input').change(function(){
        <?php if ($data->date_start != $data->date_end ):?>
        jQuery('.selectDates .date a').parent().hide()
        if(jQuery('#repeatOptions input:eq(0)').is(':checked')){
            jQuery('#repeatBookingButtonMultiplyDaysOne').parent().show();
        }else if(jQuery('#repeatOptions input:eq(1)').is(':checked')){
            jQuery('#repeatBookingButtonMultiplyDaysTwo').parent().show();
        }else if(jQuery('#repeatOptions input:eq(2)').is(':checked')){
            jQuery('#repeatBookingButtonMultiplyDaysThree').parent().show();
        }
        <?php else:?>
        jQuery('.selectDates .secondRepeatdButtons a').parent().hide()
        if(jQuery('#repeatOptions input:eq(0)').is(':checked')){
            jQuery('#repeatBookingButton').parent().show();
        }else if(jQuery('#repeatOptions input:eq(1)').is(':checked')){
            jQuery('#repeatBookingButtonOptionTwo').parent().show();
        }else if(jQuery('#repeatOptions input:eq(2)').is(':checked')){
            jQuery('#repeatBookingButtonOptionThree').parent().show();
        }
        <?php endif; ?>
    });

    <?php if ($data->date_start != $data->date_end ):
    $reservationFirstDay = strtotime($data->date_start);
    $resStartDay = date('N',$reservationFirstDay);
    $reservationSecondDay = strtotime($data->date_end);
    $resEndDay = date('N',$reservationSecondDay);
    ?>
    let startCounter = <?php echo $resStartDay?>;
    let endCounter = <?php echo $resEndDay?>;

    if(startCounter > endCounter){
        for (let i = startCounter; i < 8 ; i++) {
            switch (i){
                case 1:
                    jQuery('#repeatMan').attr("checked", "checked");
                    break;
                case 2:
                    jQuery('#repeatTir').attr("checked", "checked");
                    break;
                case 3:
                    jQuery('#repeatOns').attr("checked", "checked");
                    break;
                case 4:
                    jQuery('#repeatTor').attr("checked", "checked");
                    break;
                case 5:
                    jQuery('#repeatFre').attr("checked", "checked");
                    break;
                case 6:
                    jQuery('#repeatLor').attr("checked", "checked");
                    break;
                case 7:
                    jQuery('#repeatSon').attr("checked", "checked");
                    break;
            }
        }
        for (let j = 1; j <= endCounter ; j++) {
            switch (j){
                case 1:
                    jQuery('#repeatMan').attr("checked", "checked");
                    break;
                case 2:
                    jQuery('#repeatTir').attr("checked", "checked");
                    break;
                case 3:
                    jQuery('#repeatOns').attr("checked", "checked");
                    break;
                case 4:
                    jQuery('#repeatTor').attr("checked", "checked");
                    break;
                case 5:
                    jQuery('#repeatFre').attr("checked", "checked");
                    break;
                case 6:
                    jQuery('#repeatLor').attr("checked", "checked");
                    break;
                case 7:
                    jQuery('#repeatSon').attr("checked", "checked");
                    break;
            }
        }
    }else {
        for (let i = startCounter; i <= endCounter; i++) {
            switch (i) {
                case 1:
                    jQuery('#repeatMan').attr("checked", "checked");
                    break;
                case 2:
                    jQuery('#repeatTir').attr("checked", "checked");
                    break;
                case 3:
                    jQuery('#repeatOns').attr("checked", "checked");
                    break;
                case 4:
                    jQuery('#repeatTor').attr("checked", "checked");
                    break;
                case 5:
                    jQuery('#repeatFre').attr("checked", "checked");
                    break;
                case 6:
                    jQuery('#repeatLor').attr("checked", "checked");
                    break;
                case 7:
                    jQuery('#repeatSon').attr("checked", "checked");
                    break;
            }
        }
    }
    jQuery('#repeatDays').hide();
    <?php endif; ?>

    jQuery('#repeatBookingButton').on('click',function(){

        jQuery('#listOfAvailableDates').empty()

        if(jQuery('#repeatToDate').val() == ''){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DATE</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        let repeatEndDate = jQuery('#repeatToDate').val();
        let repeatMon = jQuery('#repeatMan').is(':checked');
        let repeatTue = jQuery('#repeatTir').is(':checked');
        let repeatWen = jQuery('#repeatOns').is(':checked');
        let repeatThu = jQuery('#repeatTor').is(':checked');
        let repeatFri = jQuery('#repeatFre').is(':checked');
        let repeatSut = jQuery('#repeatLor').is(':checked');
        let repeatSun = jQuery('#repeatSon').is(':checked');

        if(!(repeatMon || repeatTue || repeatWen || repeatThu || repeatFri || repeatSut || repeatSun)){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DAYS</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        ajax_data = {
            'action': 'listeo_check_repeat_booking_availability',
            'repeat_end_date' : repeatEndDate,
            'listing_id': <?php echo $data->listing_id ?>,
            'date_from' : <?php echo json_encode($data->date_start) ?>,
            'date_to' : <?php echo json_encode($data->date_end) ?>,
            'hour_from' : <?php echo $first_hour ?>,
            'hour_to' :  <?php echo $second_hour ?>
        };

        jQuery.ajax({
            type: 'POST', dataType: 'json',
            url: listeo.ajaxurl,
            data: ajax_data,

            success: function(data){
                let reservations = data.reservations;
                let endDate = jQuery('#repeatToDate').val();
                let startDate=new Date('<?php echo $data->date_start; ?>');
                startDate.setDate(startDate.getDate() + 1);
                let dates = getDates(startDate,endDate,repeatMon,repeatTue,repeatWen,repeatThu,repeatFri,repeatSut,repeatSun);

                dates.forEach(myFunction);

                function myFunction(item) {
                    if(reservations.includes(item)){
                        let tagli = `<li style="pointer-events: none; color: red;"><input style="width: auto; height: auto;" type='checkbox' value='${item}'><span style="text-decoration:line-through">  ${item}</span></li>`;
                        jQuery('#listOfAvailableDates').append(tagli);
                    }else{
                        let tagli = `<li><input style="width: auto; height: auto;" type='checkbox' value='${item}'><span>  ${item}</span></li>`;
                        jQuery('#listOfAvailableDates').append(tagli);
                    }
                }

            }

        });

    });
    jQuery('#repeatBookingButtonOptionTwo').on('click',function(){

        jQuery('#listOfAvailableDates').empty()

        if(jQuery('#repeatToDate').val() == ''){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DATE</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        let repeatEndDate = jQuery('#repeatToDate').val();
        let repeatMon = jQuery('#repeatMan').is(':checked');
        let repeatTue = jQuery('#repeatTir').is(':checked');
        let repeatWen = jQuery('#repeatOns').is(':checked');
        let repeatThu = jQuery('#repeatTor').is(':checked');
        let repeatFri = jQuery('#repeatFre').is(':checked');
        let repeatSut = jQuery('#repeatLor').is(':checked');
        let repeatSun = jQuery('#repeatSon').is(':checked');

        if(!(repeatMon || repeatTue || repeatWen || repeatThu || repeatFri || repeatSut || repeatSun)){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DAYS</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        ajax_data = {
            'action': 'listeo_check_repeat_booking_availability',
            'repeat_end_date' : repeatEndDate,
            'listing_id': <?php echo $data->listing_id ?>,
            'date_from' : <?php echo json_encode($data->date_start) ?>,
            'date_to' : <?php echo json_encode($data->date_end) ?>,
            'hour_from' : <?php echo $first_hour ?>,
            'hour_to' :  <?php echo $second_hour ?>
        };

        jQuery.ajax({
            type: 'POST', dataType: 'json',
            url: listeo.ajaxurl,
            data: ajax_data,

            success: function(data){
                let reservations = data.reservations;
                let endDate = jQuery('#repeatToDate').val();
                let startDate= new Date ('<?php echo $data->date_start; ?>');
                startDate.setDate(startDate.getDate() + 1);
                let dates = getDates(startDate,endDate,repeatMon,repeatTue,repeatWen,repeatThu,repeatFri,repeatSut,repeatSun);
                let oddOrEven = startDate.getWeek() % 2;

                dates.forEach(myFunction);

                function myFunction(item) {
                    if(reservations.includes(item)){
                        newItem = new Date(item);
                        if((newItem.getWeek()%2) == oddOrEven){
                            let tagli = `<li style="pointer-events: none; color: red;"><input style="width: auto; height: auto;" type='checkbox' value='${item}'><span style="text-decoration:line-through">  ${item}</span></li>`;
                            jQuery('#listOfAvailableDates').append(tagli);
                        }
                    }else{
                        newItem = new Date(item);
                        if((newItem.getWeek()%2) == oddOrEven){
                            let tagli = `<li><input style="width: auto; height: auto;" type='checkbox' value='${item}'><span>  ${item}</span></li>`;
                            jQuery('#listOfAvailableDates').append(tagli);
                        }
                    }
                }

            }

        });

    });
    jQuery('#repeatBookingButtonOptionThree').on('click',function(){

        jQuery('#listOfAvailableDates').empty()

        if(jQuery('#repeatToDate').val() == ''){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DATE</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        let repeatEndDate = jQuery('#repeatToDate').val();
        let repeatMon = jQuery('#repeatMan').is(':checked');
        let repeatTue = jQuery('#repeatTir').is(':checked');
        let repeatWen = jQuery('#repeatOns').is(':checked');
        let repeatThu = jQuery('#repeatTor').is(':checked');
        let repeatFri = jQuery('#repeatFre').is(':checked');
        let repeatSut = jQuery('#repeatLor').is(':checked');
        let repeatSun = jQuery('#repeatSon').is(':checked');

        if(!(repeatMon || repeatTue || repeatWen || repeatThu || repeatFri || repeatSut || repeatSun)){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DAYS</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        ajax_data = {
            'action': 'listeo_check_repeat_booking_availability',
            'repeat_end_date' : repeatEndDate,
            'listing_id': <?php echo $data->listing_id ?>,
            'date_from' : <?php echo json_encode($data->date_start) ?>,
            'date_to' : <?php echo json_encode($data->date_end) ?>,
            'hour_from' : <?php echo $first_hour ?>,
            'hour_to' :  <?php echo $second_hour ?>
        };

        jQuery.ajax({
            type: 'POST', dataType: 'json',
            url: listeo.ajaxurl,
            data: ajax_data,

            success: function(data){
                let reservations = data.reservations;
                let endDate = jQuery('#repeatToDate').val();
                let startDate= new Date ('<?php echo $data->date_start; ?>');
                startDate.setDate(startDate.getDate() + 1);
                let dates = getDates(startDate,endDate,repeatMon,repeatTue,repeatWen,repeatThu,repeatFri,repeatSut,repeatSun);

                dates.forEach(myFunction);

                function myFunction(item) {
                    let tagli;
                    if(reservations.includes(item)){
                        tagli = `<li style="pointer-events: none; color: red;"><input style="display:inline; width: auto; height: auto;" type='radio' name='monthDates' value='${item}'><span style="text-decoration:line-through">  ${item}</span></li>`;
                    }else{
                        tagli = `<li><input style="display:inline; width: auto; height: auto;" type='radio' name='monthDates' value='${item}'><span>  ${item}</span></li>`;
                    }
                    jQuery('#listOfAvailableDates').append(tagli);
                }

            }

        });

    });

    jQuery('#repeatBookingButtonMultiplyDaysOne').on('click',function(){

        jQuery('#listOfAvailableDates').empty();

        if(jQuery('#repeatToDate').val() == ''){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DATE</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        let repeatEndDate = jQuery('#repeatToDate').val();
        let repeatMon = jQuery('#repeatMan').is(':checked');
        let repeatTue = jQuery('#repeatTir').is(':checked');
        let repeatWen = jQuery('#repeatOns').is(':checked');
        let repeatThu = jQuery('#repeatTor').is(':checked');
        let repeatFri = jQuery('#repeatFre').is(':checked');
        let repeatSut = jQuery('#repeatLor').is(':checked');
        let repeatSun = jQuery('#repeatSon').is(':checked');

        let endDate = jQuery('#repeatToDate').val();
        let startDate=new Date('<?php echo $data->date_end; ?>');
        startDate.setDate(startDate.getDate() + 1);
        let dates = getDates(startDate,endDate,repeatMon,repeatTue,repeatWen,repeatThu,repeatFri,repeatSut,repeatSun);

        let check = 0;
        jQuery('#repeatDays input').each(function(){
            if(jQuery(this).is(':checked')){
                check++;
            }
        })
        let sumDates = [];
        let finalDates = [];

        dates.forEach((element) => {
            sumDates.push(element);
            if(sumDates.length === check) {
                finalDates.push(sumDates);
                sumDates = [];
            }
        });

        ajax_data = {
            'action': 'listeo_check_repeat_booking_availability_multiply_days',
            'repeat_end_date' : repeatEndDate,
            'listing_id': <?php echo $data->listing_id ?>,
            'date_from' : <?php echo json_encode($data->date_start) ?>,
            'date_to' : <?php echo json_encode($data->date_end) ?>,
            'hour_from' : <?php echo $first_hour ?>,
            'hour_to' :  <?php echo $second_hour ?>,
            'repeatMon' : jQuery('#repeatMan').is(':checked'),
            'repeatTue' : jQuery('#repeatTir').is(':checked'),
            'repeatWen' : jQuery('#repeatOns').is(':checked'),
            'repeatThu' : jQuery('#repeatTor').is(':checked'),
            'repeatFri' : jQuery('#repeatFre').is(':checked'),
            'repeatSut' : jQuery('#repeatLor').is(':checked'),
            'repeatSun' : jQuery('#repeatSon').is(':checked'),
            'availableDates' : finalDates
        };

        jQuery.ajax({
            type: 'POST', dataType: 'json',
            url: listeo.ajaxurl,
            data: ajax_data,

            success: function(data){
                let newFinalDates = data.finalDates;
                function searchForArray(haystack, needle){
                    let i, j, current, currentNeedle;
                    for(i = 0; i < haystack.length; ++i){
                        if(needle[i] !== undefined) {
                            if (needle[i].length === haystack[i].length) {
                                current = haystack[i];
                                currentNeedle = needle[i];
                                for (j = 0; j < currentNeedle.length && currentNeedle[j] === current[j]; ++j) ;
                                if (j === currentNeedle.length) {
                                    let tagli = `<li style="margin: 25px;"><input style="width: auto; height: auto;" type='checkbox' value='${current[0] +' - '+current[current.length-1]}'><span>  ${current[0] +' - '+current[current.length-1]}</span></li>`;
                                    jQuery('#listOfAvailableDates').append(tagli);
                                }
                            }
                        }else {
                            current = haystack[i];
                            console.log(current);
                            let tagli = `<li style="margin: 25px;pointer-events: none; color: red;"><input style="width: auto; height: auto;" type='checkbox' value='${current[0] +' - '+current[current.length-1]}'><span style="text-decoration:line-through">  ${current[0] +' - '+current[current.length-1]}</span></li>`;
                            jQuery('#listOfAvailableDates').append(tagli);
                        }
                    }
                }

                searchForArray(finalDates,newFinalDates);
            }

        });

    });
    jQuery('#repeatBookingButtonMultiplyDaysTwo').on('click',function(){

        jQuery('#listOfAvailableDates').empty();

        if(jQuery('#repeatToDate').val() == ''){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DATE</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        let repeatEndDate = jQuery('#repeatToDate').val();
        let repeatMon = jQuery('#repeatMan').is(':checked');
        let repeatTue = jQuery('#repeatTir').is(':checked');
        let repeatWen = jQuery('#repeatOns').is(':checked');
        let repeatThu = jQuery('#repeatTor').is(':checked');
        let repeatFri = jQuery('#repeatFre').is(':checked');
        let repeatSut = jQuery('#repeatLor').is(':checked');
        let repeatSun = jQuery('#repeatSon').is(':checked');

        let endDate = jQuery('#repeatToDate').val();
        let startDate=new Date('<?php echo $data->date_end; ?>');
        startDate.setDate(startDate.getDate() + 1);
        let dates = getDates(startDate,endDate,repeatMon,repeatTue,repeatWen,repeatThu,repeatFri,repeatSut,repeatSun);

        let check = 0;
        jQuery('#repeatDays input').each(function(){
            if(jQuery(this).is(':checked')){
                check++;
            }
        })
        let sumDates = [];
        let finalDates = [];

        dates.forEach((element) => {
            sumDates.push(element);
            if(sumDates.length === check) {
                finalDates.push(sumDates);
                sumDates = [];
            }
        });

        ajax_data = {
            'action': 'listeo_check_repeat_booking_availability_multiply_days',
            'repeat_end_date' : repeatEndDate,
            'listing_id': <?php echo $data->listing_id ?>,
            'date_from' : <?php echo json_encode($data->date_start) ?>,
            'date_to' : <?php echo json_encode($data->date_end) ?>,
            'hour_from' : <?php echo $first_hour ?>,
            'hour_to' :  <?php echo $second_hour ?>,
            'repeatMon' : jQuery('#repeatMan').is(':checked'),
            'repeatTue' : jQuery('#repeatTir').is(':checked'),
            'repeatWen' : jQuery('#repeatOns').is(':checked'),
            'repeatThu' : jQuery('#repeatTor').is(':checked'),
            'repeatFri' : jQuery('#repeatFre').is(':checked'),
            'repeatSut' : jQuery('#repeatLor').is(':checked'),
            'repeatSun' : jQuery('#repeatSon').is(':checked'),
            'availableDates' : finalDates
        };

        jQuery.ajax({
            type: 'POST', dataType: 'json',
            url: listeo.ajaxurl,
            data: ajax_data,

            success: function(data){
                let newFinalDates = data.finalDates;
                let oddOrEven = startDate.getWeek() % 2;
                function searchForArray(haystack, needle){
                    let i, j, current, currentNeedle, newItem;
                    for(i = 0; i < haystack.length; ++i){
                        if(needle[i] !== undefined) {
                            if (needle[i].length === haystack[i].length) {
                                current = haystack[i];
                                currentNeedle = needle[i];
                                for (j = 0; j < currentNeedle.length && currentNeedle[j] === current[j]; ++j) ;
                                if (j === currentNeedle.length) {
                                    newItem = new Date(current[0]);
                                    if((newItem.getWeek()%2) === oddOrEven) {
                                        let tagli = `<li style="margin: 25px;"><input style="width: auto; height: auto;" type='checkbox' value='${current[0] + ' - ' + current[current.length - 1]}'><span>  ${current[0] + ' - ' + current[current.length - 1]}</span></li>`;
                                        jQuery('#listOfAvailableDates').append(tagli);
                                    }
                                }
                            }
                        }else {
                            current = haystack[i];
                            newItem = new Date(current[0]);
                            if((newItem.getWeek()%2) === oddOrEven) {
                                let tagli = `<li style="margin: 25px;pointer-events: none; color: red;"><input style="width: auto; height: auto;" type='checkbox' value='${current[0] + ' - ' + current[current.length - 1]}'><span style="text-decoration:line-through">  ${current[0] + ' - ' + current[current.length - 1]}</span></li>`;
                                jQuery('#listOfAvailableDates').append(tagli);
                            }
                        }
                    }
                }

                searchForArray(finalDates,newFinalDates);
            }

        });

    });
    jQuery('#repeatBookingButtonMultiplyDaysThree').on('click',function(){

        jQuery('#listOfAvailableDates').empty();

        if(jQuery('#repeatToDate').val() == ''){
            let tagli = `<li style="pointer-events: none; color: red;"><span>PLEASE SELECT DATE</span></li>`;
            jQuery('#listOfAvailableDates').append(tagli);
            return ;
        }

        let repeatEndDate = jQuery('#repeatToDate').val();
        let repeatMon = jQuery('#repeatMan').is(':checked');
        let repeatTue = jQuery('#repeatTir').is(':checked');
        let repeatWen = jQuery('#repeatOns').is(':checked');
        let repeatThu = jQuery('#repeatTor').is(':checked');
        let repeatFri = jQuery('#repeatFre').is(':checked');
        let repeatSut = jQuery('#repeatLor').is(':checked');
        let repeatSun = jQuery('#repeatSon').is(':checked');

        let endDate = jQuery('#repeatToDate').val();
        let startDate=new Date('<?php echo $data->date_end; ?>');
        startDate.setDate(startDate.getDate() + 1);
        let dates = getDates(startDate,endDate,repeatMon,repeatTue,repeatWen,repeatThu,repeatFri,repeatSut,repeatSun);

        let check = 0;
        jQuery('#repeatDays input').each(function(){
            if(jQuery(this).is(':checked')){
                check++;
            }
        })
        let sumDates = [];
        let finalDates = [];

        dates.forEach((element) => {
            sumDates.push(element);
            if(sumDates.length === check) {
                finalDates.push(sumDates);
                sumDates = [];
            }
        });

        ajax_data = {
            'action': 'listeo_check_repeat_booking_availability_multiply_days',
            'repeat_end_date' : repeatEndDate,
            'listing_id': <?php echo $data->listing_id ?>,
            'date_from' : <?php echo json_encode($data->date_start) ?>,
            'date_to' : <?php echo json_encode($data->date_end) ?>,
            'hour_from' : <?php echo $first_hour ?>,
            'hour_to' :  <?php echo $second_hour ?>,
            'repeatMon' : jQuery('#repeatMan').is(':checked'),
            'repeatTue' : jQuery('#repeatTir').is(':checked'),
            'repeatWen' : jQuery('#repeatOns').is(':checked'),
            'repeatThu' : jQuery('#repeatTor').is(':checked'),
            'repeatFri' : jQuery('#repeatFre').is(':checked'),
            'repeatSut' : jQuery('#repeatLor').is(':checked'),
            'repeatSun' : jQuery('#repeatSon').is(':checked'),
            'availableDates' : finalDates
        };

        jQuery.ajax({
            type: 'POST', dataType: 'json',
            url: listeo.ajaxurl,
            data: ajax_data,

            success: function(data){
                let newFinalDates = data.finalDates;
                function searchForArray(haystack, needle){
                    let i, j, current, currentNeedle;
                    for(i = 0; i < haystack.length; ++i){
                        if(needle[i] !== undefined) {
                            if (needle[i].length === haystack[i].length) {
                                current = haystack[i];
                                currentNeedle = needle[i];
                                for (j = 0; j < currentNeedle.length && currentNeedle[j] === current[j]; ++j) ;
                                if (j === currentNeedle.length) {
                                    let tagli = `<li style="margin: 25px;"><input style="display:inline; width: auto; height: auto;" type='radio' name='monthDates' value='${current[0] +' - '+current[current.length-1]}'><span>  ${current[0] +' - '+current[current.length-1]}</span></li>`;
                                    jQuery('#listOfAvailableDates').append(tagli);
                                }
                            }
                        }else {
                            current = haystack[i];
                            let tagli = `<li style="margin: 25px;pointer-events: none; color: red;"><input style="display:inline; width: auto; height: auto;" type='radio' name='monthDates' value='${current[0] +' - '+current[current.length-1]}'><span style="text-decoration:line-through">  ${current[0] +' - '+current[current.length-1]}</span></li>`;
                            jQuery('#listOfAvailableDates').append(tagli);
                        }
                    }
                }

                searchForArray(finalDates,newFinalDates);
            }

        });

    });
    <?php endif; ?>

    jQuery('.booking-confirmation-btn').on('click',function(){

        let informations = <?php echo wp_unslash(htmlspecialchars_decode($_POST['value'])) ?>;
        let firstName = jQuery("input[name='firstname']").val();
        let lastName = jQuery("input[name='lastname']").val();
        let message = jQuery("textarea[name='message']").val();
        let billing_address_1 = jQuery("input[name='billing_address_1']").val();
        let billing_postcode = jQuery("input[name='billing_postcode']").val();
        let billing_city = jQuery("input[name='billing_city']").val();
        let billing_country = jQuery("input[name='billing_country']").val();

        let allDates = [];
        if(jQuery('#repeatOptions input').is(':checked')){
            if(jQuery('#availableDates ul li').length && jQuery('#availableDates ul li input:checked').length){
                jQuery('#availableDates ul li input:checked').each(function(){
                    allDates.push(jQuery(this).val());
                });
            }
        }

        let counter = 0;
        while (counter < allDates.length){

            if(allDates[counter].includes('-')){
                res = allDates[counter].split(' ');
                informations.date_start = res[0];
                informations.date_end = res[2];
            }else {
                informations.date_start = allDates[counter];
                informations.date_end = allDates[counter];
            }

            ajax_data = {
                'action': 'insert_repeat_booking',
                'value': informations,
                'firstname': firstName,
                'lastname': lastName,
                'message': message,
                'billing_address_1': billing_address_1,
                'billing_postcode': billing_postcode,
                'billing_city': billing_city,
                'billing_country': billing_country
            };

            jQuery.ajax({
                type: 'POST', dataType: 'json',
                url: listeo.ajaxurl,
                data: ajax_data,

                success: function(data){
                    console.log('repeated success');
                }

            });
            counter++;
        }

    });

</script>