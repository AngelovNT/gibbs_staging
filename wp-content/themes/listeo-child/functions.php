<?php
session_start();
//Assmaa
function halfHourTimes($format)
{
    $formatter = function ($time) use ($format) {
        return date($format, $time);
    };
    $halfHourSteps = range(0, 47 * 1800, 1800);
    return array_map($formatter, $halfHourSteps);
}

add_action('wp_enqueue_scripts', 'listeo_enqueue_styles');
function listeo_enqueue_styles()
{
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css', array('bootstrap', 'listeo-icons', 'listeo-woocommerce'));
    wp_enqueue_style('listeocore-child-style', get_stylesheet_directory_uri() . '/assets/css/custom.css', array('parent-style'));
    wp_enqueue_script('listeocore-child-script', get_stylesheet_directory_uri() . '/assets/js/custom.js', array('listeo-custom'));
}

add_action('wp_enqueue_scripts', 'listeo_enqueue_scripts');
function listeo_enqueue_scripts()
{
    wp_dequeue_script('listeo-custom');
    wp_enqueue_script('listeo-custom', get_stylesheet_directory_uri() . '/assets/js/parent-custom.js', array('jquery'), '20170821', true);
    wp_enqueue_script('listeocore-child-script', get_stylesheet_directory_uri() . '/assets/js/custom.js', array('listeo-custom'));
}

function remove_parent_theme_features()
{

}
add_action('after_setup_theme', 'remove_parent_theme_features', 10);

/**
 * Return custom field for categories, datetime, capactiy and price.
 */
add_filter('listeo_core_search_fields_half', function ($fields) {
    $fields = array_map(function ($field) {
        if (false === strpos($field['css_class'], 'mygibb')) {
            return $field;
        }

        if ('tax-listing_category' === $field['name']) {
            $field['type'] = 'mygibb-categories';
        } elseif ('_event_date' === $field['name']) {
            $field['type'] = 'mygibb-datetime';
        } elseif ('_rooms' === $field['name']) {
            $field['type'] = 'mygibb-capacity';
        } elseif ('_price' === $field['name']) {
            $field['type'] = 'mygibb-price';
        } elseif ('tax-region' === $field['name']) {
            $field['type'] = 'mygibb-location';
        }

        return $field;

    }, $fields);

    return $fields;
});

/**
 * Modify the WP_Query to include the capacity.
 */
add_filter('realto_get_listings', function ($query_args, $args) {
    foreach ($query_args as $key => $query_arg) {
        if ('meta_query' === $key) {
            foreach ($query_arg as $index => $meta) {
                if ('_rooms' === $meta['key']) {
                    $value = explode(',', $meta['value']);
                    $value = array_map(function ($v) {
                        return absint($v);
                    }, $value);

                    $room_query = array(
                        'relation' => 'OR',
                        array(
                            'key' => '_rooms',
                            'value' => $value,
                            'compare' => 'BETWEEN',
                            'type' => 'NUMERIC',
                        ),
                    );

                    $query_args['meta_query'][$index] = $room_query;
                    $query_args['meta_query']['relation'] = 'AND';
                }
            }
        }
    }

    return $query_args;
}, 10, 2);

/**
 * Modify the default WP sender name.
 */
add_filter('wp_mail_from_name', function ($from_name) {
    $from_name = 'gibbs.no';
    return $from_name;
});

/**
 * Modify the default WP sender email.
 */
add_filter('wp_mail_from', function ($from_email) {
    $from_email = 'no_reply@gibbs.no';
    return $from_email;
});

/**
 * Modify the registration class to enforce 8 characters password length.
 */
// $custom_listeo_core = Listeo_Core::instance();
// add_action( 'wp_ajax_nopriv_listeoajaxregister', function() {
//     if ( get_option('listeo_display_password_field') ) {
//         $password = sanitize_text_field(trim($_POST['password']));
//         if ( strlen( $password ) < 8 ) {
//             remove_action( 'wp_ajax_nopriv_listeoajaxregister', array( $custom_listeo_core->users, 'ajax_register' ) );

//             echo json_encode(
//                 array(
//                     'registered'=>false,
//                     'message'=> esc_html__( 'Password must be 8 characters in length', 'listeo_core' )
//                 )
//             );
//             die();
//         }
//     }
// }, 9 );

/**
 * Modify the registration class to enforce 8 characters password length while changing password.
 */
remove_action('init', array($custom_listeo_core->users, 'submit_change_password_form'));
add_action('init', function () {
    $error = false;
    if (isset($_POST['listeo_core-password-change']) && '1' == $_POST['listeo_core-password-change']) {
        $current_user = wp_get_current_user();
        if (!empty($_POST['current_pass']) && !empty($_POST['pass1']) && !empty($_POST['pass2'])) {

            if (!wp_check_password($_POST['current_pass'], $current_user->user_pass, $current_user->ID)) {
                /*$error = 'Your current password does not match. Please retry.';*/
                $error = 'error_1';
            } elseif ($_POST['pass1'] != $_POST['pass2']) {
                /*$error = 'The passwords do not match. Please retry.';*/
                $error = 'error_2';
            } elseif (strlen($_POST['pass1']) < 8) {
                /*$error = 'A bit short as a password, don\'t you think?';*/
                $error = 'error_3';
            } elseif (false !== strpos(wp_unslash($_POST['pass1']), "\\")) {
                /*$error = 'Password may not contain the character "\\" (backslash).';*/
                $error = 'error_4';
            } else {
                $user_id = wp_update_user(array('ID' => $current_user->ID, 'user_pass' => esc_attr($_POST['pass1'])));

                if (is_wp_error($user_id)) {
                    /*$error = 'An error occurred while updating your profile. Please retry.';*/
                    $error = 'error_5';
                } else {
                    $error = 'ok';
                    do_action('edit_user_profile_update', $current_user->ID);
                    wp_redirect(get_permalink() . '?updated_pass=true');
                    exit;
                }
            }

            if ($error == 'ok') {
                do_action('edit_user_profile_update', $current_user->ID);
                wp_redirect(get_permalink() . '?updated_pass=true');
                exit;
            } else {
                wp_redirect(get_permalink() . '?err_pass=' . $error);
                exit;

            }

        }
    } // end if
});

/* Custom Menu */
function wpb_main_nav_menu()
{
    register_nav_menu('main-nav', __('Main Nav'));
}
add_action('init', 'wpb_main_nav_menu');

function custom_my_listings($atts)
{

    if (isset($atts['status']) && !empty($atts['status'])) {
        $_REQUEST['status'] = $atts['status'];
    }
    return do_shortcode('[listeo_my_listings]');
}

add_shortcode('my_listings', 'custom_my_listings');

function showAccountDetailsWithoutExternalLinks($atts)
{

    // Get absolute path to file.
    $file = locate_template('my-account.php');

    // Check if file is found.
    if ($file) {
        ob_start();
        include $file;
        return ob_get_clean();
    }

    return 'could not find file template';

}

add_shortcode('my_account_no_external_links', 'showAccountDetailsWithoutExternalLinks');

function taxonomyGridOrderbyInclude($atts)
{

    // Get absolute path to file.
    $file = locate_template('taxonomy-grid.php');

    // Check if file is found.
    if ($file) {
        ob_start();
        include $file;
        return ob_get_clean();
    }

    return 'could not find file template';

}

add_shortcode('taxonomy-grid-orderby-include', 'taxonomyGridOrderbyInclude');

// Register child widgets.
include_once 'listeo-child-widgets.php';
function register_owner_widget_child()
{
    register_widget('custom_Listeo_Core_Owner_Widget');
}
add_action('widgets_init', 'register_owner_widget_child');

include_once 'child-classes/extended_listeo_core_listing.php';
include_once 'child-classes/extended_listeo_core_search.php';

add_action('after_setup_theme', 'remove_parent_theme_features', 10);

function change_date()
{
    $_POST['data_id'];
    $_POST['date_start'];
    $_POST['date_end'];

    $data = json_encode($_POST['comment']);

    Bookings_Admin_List::update_booking([
        'ID' => $_POST['data_id'],
        'date_start' => $_POST['date_start'],
        'date_end' => $_POST['date_end'],
        'comment' => $data,

    ]);
    wp_die();
}
add_action('wp_ajax_change_date', 'change_date', 10);

function repeat_booking_end_date()
{

    Listeo_Core_Bookings_Calendar::listeo_check_repeat_booking_availability($_POST['repeat_end_date']);
    wp_die();
}
add_action('wp_ajax_repeat_booking_end_date', 'repeat_booking_end_date', 10);

function db_insert($reservation_id, $status, $date_start, $date_end, $hour_start, $hour_end, $listing_id)
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'r';
    $_status = $status;
    $_date_start = $date_start;
    $_date_end = $date_end;
    $_hour_start = $hour_start;
    $_hour_end = $hour_end;
    $_listing_id = $listing_id;
    $_reservation_id = $reservation_id;
    $data = array(
        'reservation_id' => $_reservation_id,
        'status' => $_status,
        'date_start' => $_date_start,
        'date_end' => $_date_end,
        'hour_start' => $_hour_start,
        'hour_end' => $_hour_end,
        'listing_id' => $_listing_id,
    );
    $wpdb->insert($table_name, $data, $format = null);
}

function new_offer()
{
    $_POST['data_id'];
    $_POST['price'];
    $_POST['date_start'];
    $data = json_encode($_POST['comment']);

    Bookings_Admin_List::update_booking([
        'ID' => $_POST['data_id'],
        'comment' => $data,
        'price' => $_POST['price'],

    ]);
    wp_die();
}
add_action('wp_ajax_new_offer', 'new_offer', 10);

function change_status()
{
    $_POST['booking_id'];
    $_POST['status'];

    Listeo_Core_Bookings_Calendar::set_booking_status($_POST['booking_id'], $_POST['status']);

    wp_die();
}
add_action('wp_ajax_change_status', 'change_status', 10);

function ba_bookings()
{
    $date = $_SESSION['date'];
    $time = $_SESSION['time'];
    $id = $_SESSION['id'];
    return $id;
}

function db_update_test()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'r';
    $status = $_POST['status'];
    $reservation_id = $_POST['reservation_id'];
    $where = array('reservation_id' => $reservation_id);
    $data = array(
        'status' => $status,
    );

    $wpdb->update($table_name, $data, $where);
    wp_die();
}
add_action('wp_ajax_db_update_test', 'db_update_test', 10);

//invoice person/company 
function invoice_radio_button()
{
    $user_id = wp_get_current_user();

    $name = $_POST['name'];
    $address = $_POST['address'];
    $number = $_POST['number'];
    $type = $_POST['type'];
    $booking_id = $_POST['booking_id'];

    if($type == 'person'){
        update_user_meta( intval($user_id), 'personal_number', $number );
        update_user_meta( intval($user_id), 'billing_first_name', $name );
    }else{
        update_user_meta( intval($user_id), 'company_number', $number );
        update_user_meta( intval($user_id), 'billing_company', $name );
    }
    update_user_meta( intval($user_id), 'billing_address_1', $address );
    update_user_meta( intval($user_id), 'cptype', $type );


    add_post_meta( intval($booking_id), 'invoice_payment', 'true', true );
    update_post_meta ( intval($booking_id), 'invoice_payment', 'true' );
    Listeo_Core_Bookings_Calendar::set_booking_status(intval($booking_id), 'paid');

    wp_send_json(['reservations' => intval($booking_id)]);


    wp_die();
}

add_action('wp_ajax_invoice_radio_button', 'invoice_radio_button', 10);

//download invoice 
function download_invoice()
{
    global $wpdb;
    $user_id = wp_get_current_user();

    $from = $_POST['from'];
    $to = $_POST['to'];

    //generate invoice
    $xmlFile = array();
    $results = $wpdb->get_results("SELECT `order_id` FROM `" . $wpdb->prefix . "bookings_calendar` WHERE `date_start` >= '{$from}' AND `date_end` <= '{$to}'");
    foreach ($results as $key => $reservation) {
        if(isset($reservation->order_id)){
            $order = wc_get_order($reservation->order_id);
            $user_id = $order -> get_user_id();
            $booking_id = $reservation->order_id;
            $price = $order->get_total();
            $name = $order -> get_billing_first_name();
            $company = $order -> get_billing_company();
            $address = $order -> get_billing_address_1();
            $personal_number =  get_the_author_meta( 'personal_number', $user_id );
            $company_number = get_the_author_meta( 'company_number', $user_id );

            $arr = array (
                'booking_id' => $booking_id,
                'price' => $price,
                'name' => $name,
                'company' => $company,
                'address' => $address,
                'personal_number' => $personal_number,
                'company_number' => $company_number,
                'payment_method' => 'Faktura'
            );
            $doc = new DomDocument('1.0');
            // create root node
            $root = $doc->createElement('xml');
            $root = $doc->appendChild($root);

            foreach ($arr as $key => $val) {
                // add node for each row
                $occ = $doc->createElement('reservation');
                $occ = $root->appendChild($occ);
                // add a child node for each field
                foreach ($arr as $fieldname => $fieldvalue) {
                    $child = $doc->createElement($fieldname);
                    $child = $occ->appendChild($child);
                    $value = $doc->createTextNode($fieldvalue);
                    $value = $child->appendChild($value);
                }
            }
            $xml_string = $doc->saveXML() ;
            // array_push($xmlFile,array_flip($arr));
            // $xml = new SimpleXMLElement('<xml/>');
            // array_walk_recursive($xmlFile, array ($xml, 'addChild'));
        }


    }
    //write invoice
    $fp = get_stylesheet_directory();
    $file_path = $fp . '/invoices.xml';
    $myfile = fopen($file_path, "w") or die("Unable to open file!");
    $txt = $xml_string;
    fwrite($myfile, $txt);
    fclose($myfile);
    wp_send_json(['reservations' => $txt]);

    //set status to paid
    wp_die();
}
add_action('wp_ajax_download_invoice', 'download_invoice', 10);


add_filter('upload_mimes', 'custom_upload_xml');

function custom_upload_xml($mimes) {
    $mimes = array_merge($mimes, array('xml' => 'application/xml'));
    return $mimes;
}



add_action('wp_head', 'some_js');
function some_js()
{
    ?>
    <script type='text/javascript'>
        var hour = jQuery('.opening-hours #booking-confirmation-summary-time span').text();
        setTimeout(() => {
            jQuery('.single-slot-right input').val(99);
            jQuery('.single-slot-right ').css('pointer-events','none');
            jQuery('.single-slot-right ').css('opacity','0.5');
        }, 1000);
        jQuery(this).on('click', function(){
            jQuery('.single-slot-right input').val(99);

        });

    </script>
    <?php
}

add_action('wp_head', 'clear_trash_button');
function clear_trash_button()
{
    ?>
    <script>
        function loading(seconds){
            jQuery('.timer-loader').show();
            jQuery('.tabela').css('opacity','0.1');
            setTimeout(function(){
                jQuery('.timer-loader').hide();
                jQuery('.tabela').css('opacity','1');
            }, seconds);
        }
        jQuery(document).ready(function(){
            jQuery('span:contains(Nullstill)').on('click',function(){
                loading(1500);
                if(jQuery('#divtoshow').is(':visible')){
                    jQuery('.startDate').parent()[0].click();
                    jQuery('.nextbtn').click();

                    setTimeout(() => {
                        jQuery('.previousbtn').click();
                    }, 500);
                }else{
                    jQuery('.nextbtn').click();
                    setTimeout(() => {
                        jQuery('.previousbtn').click();
                    }, 500);
                }
                jQuery('.booking-sticky-footer .timenotifi').hide();
                jQuery('.booking-sticky-footer .timeSpan').hide();


                jQuery('.booking-sticky-footer .bsf-left h4').show();
                jQuery('.booking-estimated-cost').hide();
                jQuery('.bsf-leftDropdown').hide();
                jQuery('.bsf-left').show();
                jQuery('.booking-sticky-footer .button').text("Velg tid");
                jQuery('.poraka').hide();
            });
        });
    </script>
    <?php
}

add_action('wp_head', 'show_time_block');
function show_time_block()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            window.mobileCheck = function() {
                let check = false;
                (function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) check = true;})(navigator.userAgent||navigator.vendor||window.opera);
                return check;
            };

            jQuery('.time-price #listing-pricing-list h3').removeClass('margin-top-70');
            jQuery('.time-price #listing-pricing-list h3').css('margin-top','0');
            jQuery('.timenotifi').hide();
            jQuery('.fratil').hide();
            if(!mobileCheck()) {
                jQuery('table tr td label').on('click', function () {
                    jQuery('.timenotifi').show();
                    jQuery('.fratil').show();
                });
            }

        });


    </script>
    <?php
}

add_action('wp_head', 'from_dropdown');
function from_dropdown()
{
    ?>
    <script>
        jQuery(document).ready(function(){

            window.mobileCheck = function() {
                let check = false;
                (function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) check = true;})(navigator.userAgent||navigator.vendor||window.opera);
                return check;
            };

            var fromId = '';
            var toId = '';
            if(mobileCheck()){
                fromId = 'mobFromHours';
                toId = 'mobToHours';
            }else{
                fromId = 'fromHours';
                toId = 'toHours';
            }

            jQuery(`#${fromId}`).on('click').change(function () {
                if (jQuery('.endDate').length > 0) {
                    var cl = jQuery(`#${fromId} option:selected`).attr('data-cl');
                    cl = cl.replace(" ", ".");
                    cl = '.' + cl;
                    cl = cl.substring(0, cl.indexOf(' '));
                    jQuery(`#${toId} option:selected`).removeAttr('selected');
                    let x = jQuery('.endDate').parent()[0];
                    jQuery(`${cl} label`)[0].click();
                    setTimeout(() => {
                        x.click();
                    }, 200);
                }
                else {
                    var cl = jQuery(`#${fromId} option:selected`).attr('data-cl');
                    cl = cl.replace(" ", ".");
                    cl = '.' + cl;
                    cl = cl.substring(0, cl.indexOf(' '));
                    jQuery(`${cl} label`)[0].click();
                }
            });

            jQuery(`#${toId}`).on('click').change(function () {
                if (jQuery('.endDate').length > 0) {
                    jQuery('.endDate').removeClass('endDate');
                    var cl = jQuery(`#${toId} option:selected`).attr('data-cl');
                    cl = cl.replace(" ", ".");
                    cl = '.' + cl;
                    cl = cl.substring(0, cl.indexOf(' '));
                    jQuery('.startDate').parent()[0].click();
                    setTimeout(() => {
                        jQuery(`${cl} label`)[0].click();
                    }, 200);

                }
                else {
                    var cl = jQuery(`#${toId} option:selected`).attr('data-cl');
                    cl = cl.replace(" ", ".");
                    cl = '.' + cl;
                    cl = cl.substring(0, cl.indexOf(' '));
                    jQuery(`${cl} label`)[0].click();
                }
            });

        });
    </script>
    <?php
}

add_action('wp_head', 'hide_pay_now');
function hide_pay_now()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            if(jQuery('body').is('.page-id-52') &&  localStorage.noBooking == 'true'){
                jQuery('a:contains(Pay now)').remove();
                localStorage.removeItem("noBooking");
            }
            //hide footer in booking-summary
            if(jQuery('body').is('.page-id-52')){
                jQuery('#footer').hide();
            }
        });
    </script>
    <?php
}

add_action('wp_head', 'display_login');
function display_login()
{
    ?>
    <script>
        jQuery(document).ready(function(){

            if(jQuery('body').is('.user_not_logged_in') && jQuery('.tabela').length == 0){
                var ap = '<a href="https://www.gibbs.no/wp-login.php" class="button fullwidth margin-top-5 popup-with-zoom-anim clicktologin"><span class="book-now-text">Logg inn for å sende forespørsel</span></a>';
                jQuery('#widget_listing_owner-2').append(ap);
            }
            jQuery('.clicktologin').on('click', function(){
                var url = window.location.protocol+'//' + window.location.hostname;
                if(url != 'https://gibbs.no'){
                    window.open('https://www.gibbs.no/min-gibbs/my-profile/','_blank');
                }else{
                    jQuery('.sign-in').click();
                }
            });
            jQuery('input[value="Login"]').on('click', function(){
                setTimeout(() => {

                    location.reload();
                }, 5000);
            });
        });


    </script>
    <?php
}

add_action('wp_head', 'checkout_without_booking');
function checkout_without_booking()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            jQuery('#dashboard-page-content').on('click','.newoffer', function () {
                jQuery('.popup').show();
                element = jQuery(this).parent().parent();
            });

            jQuery('.pay').on('click',function(){
                let x = jQuery(this).parent().parent().attr('id');
                if( jQuery(`#${x} #billing_address_1`).text() == 'true ' ){
                    localStorage.setItem('checkout_disable', 'true');
                }else{
                    localStorage.setItem('checkout_disable', 'false');
                }
            });

            if( jQuery('body').is('.page-id-82') ){
                var checkout_disable = localStorage.getItem('checkout_disable');
                if (checkout_disable == 'true'){
                    jQuery('.shop_table thead tr .product-name').text('Custom request');
                    let z = jQuery('.shop_table tbody tr .product-name').children()[0];
                    z.style.display = 'none';
                    localStorage.setItem('checkout_disable', 'false');
                }
            }
        });
    </script>
    <?php
}

// SESSION PROBLEM HERE
function send_days()
{
    $_SESSION['totalDays'] = $_POST['totalDays'];
    $_SESSION['totalPrice'] = $_POST['totalPrice'];

    $data = array(
        'totalDays' => $_POST['totalDays'],
        'totalPrice' => $_POST['totalPrice'],
    );

    wp_send_json_success($data);
}
add_action('wp_ajax_send_days', 'send_days', 10);
add_action('wp_ajax_nopriv_send_days', 'send_days', 10);

function send_listingid()
{
    $_SESSION['_listingid'] = $_POST['_listingid'];

}
add_action('wp_ajax_send_listingid', 'send_listingid', 10);
add_action('wp_ajax_nopriv_send_listingid', 'send_listingid', 10);

add_action('wp_head', 'change_footer_mobile');
function change_footer_mobile()
{
    ?>
    <script>
        jQuery(document).ready(function(){

            jQuery('.time-slot').on('click',function(){
                if(jQuery('select#mobToHours option:selected').text() == "velg slutt-tid"){
                    setTimeout(() => {
                        jQuery('.booking-sticky-footer .button').text("Velg slutttid");
                    },100);
                }else{
                    setTimeout(() => {
                        jQuery('.booking-sticky-footer .button').text("Reserver");
                    },100);
                }
            });

            setTimeout(() => {
                window.mobileCheck = function() {
                    let check = false;
                    (function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) check = true;})(navigator.userAgent||navigator.vendor||window.opera);
                    return check;
                };

                if(mobileCheck()) {
                    jQuery('.booking-sticky-footer .bsf-left h4').html("<a style='text-decoration: none;color: black;'href='#booking-widget-anchor'>Trykk inni kalenderen for å velge starttid</a>");
                    jQuery('.booking-sticky-footer .bsf-left h4').css('font-size','small');
                    jQuery('.booking-sticky-footer .bsf-right').on('click', function(){
                        if(jQuery('#divtoshow').is(':visible') == true){
                            jQuery('.tabela').parent().removeClass('borderFunction1');
                            jQuery('.tabela').parent().addClass('borderFunction');
                            setTimeout(() => {
                                jQuery('.tabela').parent().removeClass('borderFunction');
                                jQuery('.tabela').parent().addClass('borderFunction1');
                            }, 800);

                        }else if(jQuery('.endDate').length > 0){
                            jQuery('html,body').animate({
                                scrollTop: jQuery('.book-now').offset().top-250
                            }, 'slow');
                            jQuery('.book-now').removeClass('booknowanimation1');
                            jQuery('.book-now').addClass('booknowanimation');
                            setTimeout(() => {
                                jQuery('.book-now').removeClass('booknowanimation');
                                jQuery('.book-now').addClass('booknowanimation1');
                            }, 3000);
                        }
                    });

                    // whole footer click
                    jQuery('.booking-sticky-footer').on('click', function(){
                        if(jQuery('.bsf-left h4').is(':visible')){
                            jQuery('.bsf-right a').removeAttr('href');
                            jQuery('html,body').animate({
                                scrollTop: jQuery('#booking-widget-anchor').offset().top
                            }, 'slow');
                            jQuery('.tabela').parent().removeClass('borderFunction1');
                            jQuery('.tabela').parent().addClass('borderFunction');
                            setTimeout(() => {
                                jQuery('.tabela').parent().removeClass('borderFunction');
                                jQuery('.tabela').parent().addClass('borderFunction1');
                            }, 800);
                        }else{
                            jQuery('.bsf-right a').attr('href','#booking-widget-anchor');
                        }

                    });
                }

            }, 300);
        });
    </script>
    <?php
}

add_action('wp_head', 'pdfFiles');
function pdfFiles()
{
    ?>
    <script>
        jQuery(document).ready(function() {
            let y = 1;
            let x = 0;

            jQuery('.remove-uploaded-file').on('click',function(){
                console.log(jQuery(this).parent().parent().remove());
            });

            if(jQuery('body').is('.page-id-73')){
                jQuery('.details').hide();
                let addButton = "<input id='addPdf' type='button' value='Legg til flere PDF'>";
                let addButtonPdf = "<input id='addStuffPdf' type='button' value='Legg til flere PDF'>";
                jQuery('.remove-uploaded-file').text('Fjern fil');
                jQuery('.pdf_documents').append(addButton);
                jQuery('.new_pdf_upload_for_stuff').append(addButtonPdf);
                let counter = 0;
                let counter1 = 0;
                jQuery('.pdf_documents').children().each(function(){
                    counter++;
                    if(jQuery(this).children().length == 2 && counter > 4){
                        jQuery(this).hide();
                    }else if(jQuery(this).children().length == 3){
                        y += 1;
                    }
                })
                jQuery('.new_pdf_upload_for_stuff').children().each(function(){
                    counter1++;
                    if(jQuery(this).children().length == 2 && counter1 > 2){
                        jQuery(this).hide();
                    }else if(jQuery(this).children().length == 3){
                        x += 1;
                    }
                })
            }

            jQuery('#addPdf').on('click',function(){
                if(y < 10){
                    y += 1;
                    jQuery('.pdf_documents').children()[y].style.display = "block";
                }else{
                    jQuery('#addPdf').css('pointer-events','none');
                }
            });
            jQuery('#addStuffPdf').on('click',function(){
                if(x < 5){
                    x += 1;
                    jQuery('.new_pdf_upload_for_stuff').children()[x].style.display = "block";
                }else{
                    jQuery('#addStuffPdf').css('pointer-events','none');
                }
            });

        });

    </script>
    <?php
}

add_action('wp_head', 'append_nobooking');
function append_nobooking()
{
    ?>
    <script type='text/javascript'>
        jQuery(document).ready(function(){
            //jQuery('.clicktologin .book-now-text').text('Logg inn for å sende forespørsel');
            var btn = '<input class="sendreq" type="button" value="Send forespørsel">';
            var minMax = '';
            var minPrice = "<?php echo get_post_custom_values($key = '_price_min')[0]; ?>";
            var maxPrice = "<?php echo get_post_custom_values($key = '_price_max')[0]; ?>";
            if((minPrice != "" && minPrice != "0") && (maxPrice == "" || maxPrice == "0")){
                minMax = `<div class='minMaxSpan' style='font-size:18px;text-align:center;font-weight:bolder;'><span>Pris fra: </span><span class='js-min-price'>${minPrice} kr</span></div>`;
            }else if((minPrice != "" && minPrice != "0") && (maxPrice != "" && maxPrice != "0")){
                minMax = `<div class='minMaxSpan' style='font-size:18px;text-align:center;font-weight:bolder;'><span>Pris: </span><span class='js-min-price'>${minPrice} kr - </span><span class='js-max-price'>${maxPrice} kr</span></div>`;
            }else{
                minMax = "<div class='minMaxSpan'></div>";
            }
            if(jQuery('#widget_booking_listings-2').length == 1){
                jQuery('.sendreq').remove();
                jQuery('.minMaxSpan').remove();
            }else{
                let sidebar = '<div id="widget_listing_owner-2" class="listing-widget widget listeo_core widget_listing_owner boxed-widget margin-bottom-35"></div>';
                jQuery('.sticky-wrapper .sticky').append(sidebar);
                jQuery('.boxed-widget').append(btn);
                jQuery('.boxed-widget').append(minMax);
                jQuery('#listing-pricing-list').hide();
                if(jQuery('.clicktologin').css('display') == 'none' || jQuery('.clicktologin').length == '0'){
                    jQuery('.sendreq').show();
                }else{
                    jQuery('.sendreq').hide();
                }
                jQuery('.hosted-by-title').hide();
                jQuery('.hosted-by-bio').hide();
                jQuery('.send-message-to-owner').hide();
                jQuery('#widget_listing_owner-2').prepend('<h3><i class="fa fa-calendar-check-o "></i>Booking</h3>');
            }

            var _listingid = jQuery('body').attr('class');
            _listingid = _listingid.substr(_listingid.indexOf('postid'));
            _listingid =  _listingid.substr(_listingid.indexOf('-')+1);
            _listingid =  _listingid.substr(0,_listingid.indexOf(' '));
            var _ajax_data1;
            jQuery('.sendreq').on('click', function(e){

                <?php
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        $url = "https://";
    } else {
        $url = "http://";
    }

    // Append the host(domain name, ip) to the URL.
    $url .= $_SERVER['HTTP_HOST'];

    // Append the requested resource location to the URL
    // $url.= $_SERVER['REQUEST_URI'];
    ?>

                var url ="<?php echo $url ?>";
                e.preventDefault();

                _ajax_data1 = {
                    'action': 'send_listingid',
                    '_listingid': _listingid,

                };

                jQuery.ajax({
                    type: "POST",
                    url: listeo.ajaxurl,
                    data: _ajax_data1,
                    dataType: 'json',
                    success: function (data) {
                        console.log('success',data);
                    },
                    fail: function(data){
                        console.log(data);
                    }
                });
                setTimeout(() => {
                    window.open(`${url}/booking-bekreftelse/`,"_self");
                }, 1000);


            });

            if(jQuery('body').is('.page-id-52')){
                jQuery('.sendreq').remove();
                jQuery('.minMaxSpan').remove();
            }
        });

    </script>
    <?php
}

add_action('wp_head', 'make_slots_available');
function make_slots_available()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            //check slot status
            if(jQuery("#_booking_status").is(':checked') == true){
                if(jQuery("#_slots_status").is(':checked') == false){
                    jQuery("#_slots_status").click();
                }
            }

            jQuery("#_booking_status").on('click',function(){
                if(jQuery("#_booking_status").is(':checked') == true){
                    if(jQuery("#_slots_status").is(':checked') == false){
                        jQuery("#_slots_status").click();
                    }
                }
            });
            jQuery('.form-field-_slots_status-container').hide();

            jQuery('select.chosen-select').change(function(){
                jQuery('.fm-input.pricing-bookable-options select option:selected').each(function(){
                    if(jQuery(this).text() == 'Multipliser med gjest '){
                        jQuery(this).parent().parent().parent().children()[3].style.display = 'none';
                    }else{
                        jQuery(this).parent().parent().parent().children()[3].style.display = 'block';
                    }
                });
            });

            jQuery('.checkboxHours').change(function() {
                if(jQuery('.checkboxHours').is(':checked')){
                    jQuery(this).parent().parent().find('.time-slot-start').attr('placeholder','00:00');
                    jQuery(this).parent().parent().find('.time-slot-end').attr('placeholder','24:00');
                }else{
                    jQuery(this).parent().parent().find('.time-slot-start').attr('placeholder','--|--');
                    jQuery(this).parent().parent().find('.time-slot-end').attr('placeholder','--|--');
                }
            });

            jQuery('.slots .day-slots .slots-container .single-slot-left').each(function(){
                if(jQuery(this).find('.single-slot-time').text() == '00:00 - 23:00'){
                    jQuery(this).find('.single-slot-time').text('00:00 - 24:00');
                }
            })

            jQuery("#submit-listing-form button:contains('Publiser')").on('click',function(){
                jQuery('.add-listing-section.row.menu.switcher-on .fm-input.pricing-ingredients input').each(function(){
                    if(jQuery(this).val() == ""){
                        jQuery(this).val(' ');
                    }
                });

                if(jQuery("#_booking_status").is(':checked') == true){
                    let x = jQuery('.basic_prices #_hour_price').val();
                    if(x != ''){
                        jQuery('.details #_price_min').val(x);
                    }else {
                        jQuery('.details #_price_min').val(0);
                    }
                    let z = parseInt(jQuery('.basic_prices #_weekday_price').val());
                    if(z > 0){
                        jQuery('#_price_max').val(z);
                    }else{
                        jQuery('#_price_max').val(parseInt(jQuery('.basic_prices #_normal_price').val()));
                    }
                }

                jQuery('.slots .day-slots').each(function(){
                    let start = jQuery(this).find('.time-slot-start').val();
                    let end = jQuery(this).find('.time-slot-end').val();

                    if(start != "" && end != ""){
                        jQuery(this).find('.slots-container .single-slot').remove();
                        jQuery(this).find('.add-slot-btn').click();
                    }

                    if(jQuery(this).find('.checkboxHours').is(':checked')){
                        jQuery(this).find('.slots-container .single-slot').remove();
                        jQuery(this).find('.time-slot-start').val("00:00");
                        jQuery(this).find('.time-slot-end').val("23:00");
                        jQuery(this).find('.add-slot-btn').click();
                    }

                });
            });
        });
    </script>
    <?php
}

add_action('wp_head', 'hide_price');
function hide_price()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            if(jQuery('body').is('.single-listing')){
                let x = 0;
                jQuery('#listing-pricing-list .pricing-list-container ul li span').each(function(){
                    if(jQuery(this).text() == 'kr' || jQuery(this).text() == '0kr'){
                        jQuery(this).parent().hide();
                        x++;
                    }
                });

                if(x == 3){
                    jQuery('.time-price').hide();
                }
            }
        });
    </script>
    <?php
}
//changes if listing has specific category

add_action('wp_head', 'if_category');
function if_category()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            if(jQuery('body').is('.page-id-73')){
                //booking checkbox value min max
                jQuery('#_booking_status').change(function(){
                    if(jQuery('#_booking_status').is(':checked')){
                        jQuery('.details').hide();
                    }else{
                        jQuery('.details').show();
                    }
                })

                //Change red notification for Fra pris
                if(jQuery('.notification.closeable.error.listing-manager-error p').text() == 'Fra pris er et obligatorisk felt'){
                    jQuery('.notification.closeable.error.listing-manager-error p').text('Timepris er obligatorisk felt. Hvis du ikke operer med timepris, legg inn dagsprisen i det Timepris feltet. Der etter skriv i feltet «Minimum timer som kan leies» 24')
                }

                jQuery('.form-field-_category-container').hide();
                jQuery('.form-field-listing_category-container #firstLv option').each(function(){
                    var val = jQuery(this).val();
                    //category is lokaler
                    if(val == 314 || val == 324 || val == 82 || val == 297 || val == 164 || val == 165 || val == -1 || val == 244 || val == 245 || val == 246 || val == 247 || val == 249 || val == 250 || val == 251 || val == 253 || val == 254 || val == 158){
                        jQuery('#_category').val('lokaler');
                        jQuery('.kapasitet').show();
                        //Add listing (only venue)
                        let url = window.location.protocol+'//'+ window.location.hostname+'/my-listings/add-listings/';
                        let currUrl = window.location.href;
                        if(url === currUrl){
                            setTimeout(function(){
                                if(jQuery('#firstLvRegion :selected').val() != -1){
                                    jQuery('#firstLvRegion option:eq(0)').prop('selected', true);
                                }
                            }, 200);
                        }
                    }else{
                        jQuery('.kapasitet').hide();
                        jQuery('.label-_friendly_address').html('Hvor leverer du til?<i class="tip" data-tip-content="Skriv hvor du leverer dine tjenester. Eksempel 1: Leverer til Hele Norge. Eksempel 2: Leverer kun til Østfold."><div class="tip-content">Skriv hvor du leverer dine tjenester. Eksempel 1: Leverer til Hele Norge. Eksempel 2: Leverer kun til Østfold.</div></i>')
                    }
                    //category is lokaler or utstyr
                    if(val == 314 || val == 324 || val == 82 || val == 297 || val == 164 || val == 165 || val == 166 || val == 305 || val == 169 || val == 173 || val == 168 || val == 171 || val == 172 || val == 223 || val == -1 || val == 244 || val == 245 || val == 246 || val == 247 || val == 249 || val == 250 || val == 251 || val == 253 || val == 254 || val == 158 || val == 343){
                        if(jQuery('.booking').css('display') == 'none'){
                            jQuery('.details').show();
                        }else if(jQuery("#_booking_status").is(':checked') == false){
                            jQuery('.details').show();
                        }else{
                            jQuery('.details').hide();
                        }
                    }else{
                        jQuery('.details').show();
                        jQuery('.booking').hide();
                        jQuery('.menu').hide();
                    }
                    //category utstyr
                    if(val == 166 || val == 305 || val == 169 || val == 173 || val == 168 || val == 171 || val == 172 || val == 223 || val == 343 || val == -1){
                        jQuery('#_category').val('utstr');
                        if(jQuery("#_booking_status").is(':checked')){
                            jQuery('#_count_per_guest').click();
                            jQuery('#_count_per_guest').hide();
                        }
                        jQuery('.form-field-_count_per_guest-container').hide();
                    }else{
                        jQuery('.form-field-_max_guests-container').hide();
                        jQuery('.form-field-_count_per_guest-container').hide();
                    }
                });
            }

        });
    </script>
    <?php
}

add_action('wp_head', 'change_guests_label');
function change_guests_label()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            //change span in header
            jQuery('#header .main-nav li span').css('left','0px');
            //change <i> in search-bar
            jQuery('.search #listeo_core-search-form #tax-listing_category i').first().attr('class','fa fa-binoculars');
            var cat = jQuery('.categoryName span').attr('data-cat');
            if(cat == 'lokaler'){
                jQuery('a:contains(Antall)').contents()[0].textContent = 'Antall gjester';
            }
        });
    </script>
    <?php
}

// Open in new tab (booking enabled button)
add_action('wp_head', 'submit_newtab_bookingcal');
function submit_newtab_bookingcal()
{
    ?>

 <script>
        // jQuery(document).ready(function(){
            // var btn;
            // if (window.location.pathname !== 'min-gibbs/my-profile/'){
            //     localStorage.setItem('url', window.location.href);
            // }
            // console.log('btn asdasdasdasd');

            // jQuery('#sign-in-dialog a[href="#tab2"]').on('click', function(){
            //     console.log('btn registered');
            //    var btn = jQuery('.register .button');

            // });
            // btn.on('click', function(){
            //    console.log('btn cliciked');
            //    window.open('https://www.gibbs.no/','_blank');


            // });

        // });
    </script>
    <?php
}

//move last hour on calendar
add_action('wp_head', 'change_lasthour_css');
function change_lasthour_css()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            var firstHour = jQuery('.halfright1').first();
			var lastHour = jQuery('.halfright1').last();
            var firstHourOffset = firstHour.offset();
            var lastHourOffset = lastHour.offset();

            if(firstHourOffset != lastHourOffset){
                console.log('lasthour postition not equal');
                lastHour.css('left','9px');
            }

        });
    </script>
    <?php
}

//capacity disable filter

add_action('wp_head', 'capacity_disable');
function capacity_disable()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            jQuery('.capacityClass').on('change', function(){
                var cap = jQuery('.capacityDisable');
                if(cap.css('visibility') == 'hidden'){
                    cap.css('visibility','visible');
                }
                for (let u = 0; u < 8; u++) {
                    var a = jQuery(`.capacityClass input:eq(${u})`);
                    a.prop('disabled', false);
                }

            });

            jQuery('.capacityDisable').on('click', function(){
                clearFiltersFor('#_standing-panel');

                // for (let u = 0; u < 8; u++) {
                //     var min = jQuery(`.capacityClass input:eq(${u})`).attr('data-slider-min');
                //     var max = jQuery(`.capacityClass input:eq(${u})`).attr('data-slider-max');
                //     jQuery(`.capacityClass input:eq(${u})`).attr('value',`${min},${max}`);
                //     console.log('val changed');
                //     jQuery('.capacityDisable').css('visibility','hidden');
                // }
            })

        });
    </script>
    <?php
}

add_action('wp_head', 'repeated_booking');
function repeated_booking()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            jQuery(".repeat").change(function () {
                if (this.checked && this.value === "option1") {
                    jQuery(".selectDates").show();
                } else if (this.checked && this.value === "option2") {
                    jQuery(".selectDates").show();
                } else if (this.checked && this.value === "option3") {
                    jQuery(".selectDates").show();
                } else{
                    jQuery(".selectDates").hide();
                }
            });

            let currUrl = window.location.href;
            let url = window.location.protocol+"//"+ window.location.hostname+"/";
            window.mobileCheck = function() {
                let check = false;
                (function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) check = true;})(navigator.userAgent||navigator.vendor||window.opera);
                return check;
            };
            if ((currUrl === url) || (jQuery('body').is(".single-listing"))){
                //Change browser message
                // Firefox 1.0+
                let isFirefox = typeof InstallTrigger !== 'undefined';

                // Safari 3.0+ "[object HTMLElementConstructor]"
                let isSafari = /constructor/i.test(window.HTMLElement) || (function (p) {
                    return p.toString() === "[object SafariRemoteNotification]";
                })(!window['safari'] || (typeof safari !== 'undefined' && safari.pushNotification));

                // Chrome 1 - 79
                let isChrome = !!window.chrome && (!!window.chrome.webstore || !!window.chrome.runtime);

                // Opera 8.0+
                let isOpera = (!!window.opr && !!opr.addons) || !!window.opera || navigator.userAgent.indexOf(' OPR/') >= 0;

                function isIpadOS() {
                    return navigator.maxTouchPoints &&
                        navigator.maxTouchPoints > 2 &&
                        /MacIntel/.test(navigator.platform);
                }

                if(mobileCheck()) {
                    let ua = navigator.userAgent;

                    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|mobile|CriOS/i.test(ua)) {
                        jQuery('#userAgentMessage').hide();
                    } else if (/Chrome/i.test(ua)) {
                        jQuery('#userAgentMessage').hide();
                    }
                }else {
                    if (isOpera) {
                        jQuery('#userAgentMessage').show();
                    } else if (!isFirefox && !isChrome && !isSafari) {
                        if(!isIpadOS) {
                            jQuery('#userAgentMessage').show();
                        }
                    }
                }
            }
        });
    </script>
    <?php
}

add_action('wp_ajax_listeo_check_repeat_booking_availability', 'listeo_check_repeat_booking_availability');
function listeo_check_repeat_booking_availability()
{

    global $wpdb;
    $listing_id = $_POST['listing_id'];
    $repeatDate = $_POST['repeat_end_date'];

    $start_date = $_POST['date_from'];
    $end_date = $_POST['date_to'];
    $first_hour = intval($_POST['hour_from']);
    $second_hour = intval($_POST['hour_to']);

    $newRepeatedDate = strtotime($repeatDate);
    $newFormattedRepeatedDate = date("m/d/Y", $newRepeatedDate);

    $reservations = [];

    $results = $wpdb->get_results("SELECT * FROM `" . $wpdb->prefix . "r` WHERE `listing_id` = '$listing_id' AND `status` = 'approved' AND `date_start` > '$end_date' AND `date_end` < '$newFormattedRepeatedDate'");

    foreach ($results as $result) {

        $db_first_hour = intval($result->hour_start);
        $db_second_hour = intval($result->hour_end);

        if ($result->date_start == $result->date_end) {
            if (!(($first_hour <= $db_first_hour && $second_hour <= $db_first_hour) || ($first_hour >= $db_second_hour && $second_hour >= $db_second_hour))) {
                array_push($reservations, $result->date_start);
            }
        } else {
            $period = new DatePeriod(
                new DateTime($result->date_start),
                new DateInterval('P1D'),
                new DateTime($result->date_end)
            );

            foreach ($period as $key => $value) {
                if ($key = 0) {
                    if (!(($first_hour <= $db_first_hour && $second_hour <= $db_first_hour))) {
                        array_push($reservations, $value->format('m/d/Y'));
                    }
                } else {
                    array_push($reservations, $value->format('m/d/Y'));
                }
            }

            if (!(($first_hour >= $db_second_hour && $second_hour >= $db_second_hour))) {
                array_push($reservations, $result->date_end);
            }
        }
    }

    wp_send_json(['reservations' => $reservations]);
}

add_action('wp_ajax_listeo_check_repeat_booking_availability_multiply_days', 'listeo_check_repeat_booking_availability_multiply_days');
function listeo_check_repeat_booking_availability_multiply_days()
{

    global $wpdb;
    $listing_id = $_POST['listing_id'];
    $repeatDate = $_POST['repeat_end_date'];

    $start_date = $_POST['date_from'];
    $end_date = $_POST['date_to'];
    $first_hour = intval($_POST['hour_from']);
    $second_hour = intval($_POST['hour_to']);
    $availableDates = $_POST['availableDates'];

    $newRepeatedDate = strtotime($repeatDate);
    $newFormattedRepeatedDate = date("m/d/Y", $newRepeatedDate);

    $reservations = [];
    $availableReservations = $availableDates;

    $timestampFirstDay = strtotime($start_date);
    $dayStart = date('N', $timestampFirstDay);
    $timestampSecondDay = strtotime($end_date);
    $dayEnd = date('N', $timestampSecondDay);

    $results = $wpdb->get_results("SELECT * FROM `" . $wpdb->prefix . "r` WHERE `listing_id` = '$listing_id' AND `status` = 'approved' AND `date_start` > '$end_date' AND `date_end` < '$newFormattedRepeatedDate'");

    foreach ($results as $result) {
//        $reservationFirstDay = strtotime($result->date_start);
        //        $resStartDay = date('N',$reservationFirstDay);
        //        $reservationSecondDay = strtotime($result->date_end);
        //        $resEndDay = date('N',$reservationSecondDay);

//        if(($resStartDay >= $dayStart && $resStartDay <= $dayEnd) || ($resEndDay >= $dayStart && $resEndDay <= $dayEnd)){
        array_push($reservations, [$result->date_start, $result->hour_start, $result->date_end, $result->hour_end]);
//        }
    }

    foreach ($reservations as $reservation) {
        $res_first_hour = intval($reservation[1]);
        $res_second_hour = intval($reservation[3]);

        if ($reservation[0] == $reservation[2]) {
            $arrayCounter = 0;
            foreach ($availableDates as $dates) {
                if (in_array($reservation[0], $dates)) {
                    if (!(($first_hour <= $res_first_hour && $second_hour <= $res_first_hour) || ($first_hour >= $res_second_hour && $second_hour >= $res_second_hour))) {
                        unset($availableDates[$arrayCounter]);
                    }
                }
                $arrayCounter++;
            }
        } else {

            $arrayCounter = 0;
            foreach ($availableDates as $dates) {

                if ($reservation[0] <= $dates[0] && $reservation[2] > $dates[0]) {
                    if ($reservation[2] == $dates[0]) {
                        if ($res_second_hour >= $second_hour) {
                            unset($availableDates[$arrayCounter]);
                        }
                    } else {
                        unset($availableDates[$arrayCounter]);
                    }
                } elseif ($reservation[0] == $dates[count($dates)]) {
                    if ($res_first_hour <= $second_hour) {
                        unset($availableDates[$arrayCounter]);
                    }
                }
                $arrayCounter++;
            }
        }
    }

    wp_send_json(['reservations' => $reservations, 'finalDates' => $availableDates]);
}

//if lokaler show capacity in search
add_action('wp_head', 'show_capacity');
function show_capacity()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            if(jQuery('.greenThenWhite').text() === 'Lokaler & uteområder'){
                jQuery('#_standing-panel').show();
            }else{
                jQuery('#_standing-panel').hide();

            }

        });
    </script>
    <?php
}
//get url before
add_action('wp_head', 'get_url');
function get_url()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            if(window.location.pathname == '/gibbs/min-gibbs/my-profile/'){

            }else{
                localStorage.setItem('redirect',`${window.location.pathname}`);
            }
            //Close button in header
            jQuery("#headerCloseButton").on('click',function (){
                jQuery('#userAgentMessage').remove();
            })
        });


    </script>
    <?php
}

//show capacity only on lokaler
add_action('wp_head', 'show_cap');
function show_cap()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            var url = window.location.href;
            let a = url.split('/');
            a.pop();
            var last = a[a.length - 1]
            if(last != 'lokaler-uteomrader'){
                jQuery('#_standing-panel').remove();
            }
        });


    </script>
    <?php
}

// add icons to add-listing
add_action('wp_head', 'add_icons');
function add_icons()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            jQuery('.form-field-_captest-container').append('<img class="sitting-icon" src="https://www.gibbs.no/wp-content/uploads/2020/10/sitting.svg" alt="sitting">');
            jQuery('.form-field-_standing-container').append('<img class="standing-icon" src="https://www.gibbs.no/wp-content/uploads/2020/10/standing.svg" alt="standing">');
            jQuery('.form-field-_banquet-container').append('<img class="allicons" src="https://www.gibbs.no/wp-content/uploads/2020/10/banquet.svg" alt="standing">');
            jQuery('.form-field-_theatre-container').append('<img class="allicons" src="https://www.gibbs.no/wp-content/uploads/2020/10/theatre.svg" alt="theatre">');
            jQuery('.form-field-_classroom-container').append('<img class="allicons" src="https://www.gibbs.no/wp-content/uploads/2020/10/classroom.svg" alt="classroom">');
            jQuery('.form-field-_horseshoe-container').append('<img class="allicons" src="https://www.gibbs.no/wp-content/uploads/2020/10/horseshoe.svg" alt="horseshoe">');
            jQuery('.form-field-_coronares-container').append('<img class="allicons" src="https://www.gibbs.no/wp-content/uploads/2020/10/coronares5.svg" alt="coronares5">');
            jQuery('.form-field-_squarefeet-container').append('<img class="allicons" src="https://www.gibbs.no/wp-content/uploads/2020/10/kvm.svg" alt="squarefeet">');

        });


    </script>
    <?php
}

add_action('wp_ajax_insert_repeat_booking', 'insert_repeat_booking');
function insert_repeat_booking()
{

    $_user_id = get_current_user_id();

    $data = $_POST['value'];

    $error = false;

    $services = (isset($data['services'])) ? $data['services'] : false;
    $comment_services = false;
    if (!empty($services)) {
        $currency_abbr = get_option('listeo_currency');
        $currency_postion = get_option('listeo_currency_postion');
        $currency_symbol = Listeo_Core_Listing::get_currency_symbol($currency_abbr);
        //$comment_services = '<ul>';
        $comment_services = array();
        $bookable_services = listeo_get_bookable_services($data['listing_id']);

        $firstDay = new DateTime($data['date_start']);
        $lastDay = new DateTime($data['date_start'] . '23:59:59');

        $days_between = $lastDay->diff($firstDay)->format("%a");
        $days_count = ($days_between == 0) ? 1 : $days_between;

        //since 1.3 change comment_service to json
        $countable = array_column($services, 'value');
        if (isset($data['adults'])) {
            $guests = $data['adults'];
        } else if (isset($data['tickets'])) {
            $guests = $data['tickets'];
        } else {
            $guests = 1;
        }
        $i = 0;
        foreach ($bookable_services as $key => $service) {

            if (in_array(sanitize_title($service['name']), array_column($services, 'service'))) {
                //$services_price += (float) preg_replace("/[^0-9\.]/", '', $service['price']);
                $comment_services[] = array(
                    'service' => $service,
                    'guests' => $guests,
                    'days' => $days_count,
                    'countable' => $countable[$i],
                    'price' => listeo_calculate_service_price($service, $data['adults'], $totalDays, $countable[$i]),
                );

                $i++;
            }

        }

    }
    $listing_meta = get_post_meta($data['listing_id'], '', true);
    // detect if website was refreshed
    $instant_booking = get_post_meta($data['listing_id'], '_instant_booking', true);

    set_transient('listeo_last_booking' . $_user_id, $data['listing_id'] . ' ' . $data['date_start'] . ' ' . $data['date_end'], 60 * 15);

    // because we have to be sure about listing type
    $listing_meta = get_post_meta($data['listing_id'], '', true);

    $listing_owner = get_post_field('post_author', $data['listing_id']);

    $billing_address_1 = (isset($_POST['billing_address_1'])) ? $_POST['billing_address_1'] : false;
    $billing_postcode = (isset($_POST['billing_postcode'])) ? $_POST['billing_postcode'] : false;
    $billing_city = (isset($_POST['billing_city'])) ? $_POST['billing_city'] : false;
    $billing_country = (isset($_POST['billing_country'])) ? $_POST['billing_country'] : false;

    switch ($listing_meta['_listing_type'][0]) {
        case 'service':

            $status = apply_filters('listeo_service_default_status', 'waiting');
            if ($instant_booking == 'check_on' || $instant_booking == 'on') {$status = 'confirmed';}
            // time picker booking
            if (!isset($data['slot'])) {
                $count_per_guest = get_post_meta($data['listing_id'], "_count_per_guest", true);
                //check count_per_guest

                if ($count_per_guest) {

                    $multiply = 1;
                    if (isset($data['adults'])) {
                        $multiply = $data['adults'];
                    }

                    $price = Listeo_Core_Bookings_Calendar::calculate_price($data['listing_id'], $data['date_start'], $data['date_end'], $multiply, $services);
                } else {
                    $price = Listeo_Core_Bookings_Calendar::calculate_price($data['listing_id'], $data['date_start'], $data['date_end'], 1, $services);
                }

                $hour_end = (isset($data['_hour_end']) && !empty($data['_hour_end'])) ? $data['_hour_end'] : $data['_hour'];

                $booking_id = Listeo_Core_Bookings_Calendar::insert_booking(array(
                    'owner_id' => $listing_owner,
                    'listing_id' => $data['listing_id'],
                    'date_start' => $data['date_start'] . ' ' . $data['_hour'] . ':00',
                    'date_end' => $data['date_end'] . ' ' . $hour_end . ':00',
                    'comment' => json_encode(array('first_name' => $_POST['firstname'],
                        'last_name' => $_POST['lastname'],
                        'email' => $_POST['email'],
                        'phone' => $_POST['phone'],
                        'adults' => $data['adults'],
                        'message' => $_POST['message'],
                        'service' => $comment_services,
                        'billing_address_1' => $billing_address_1,
                        'billing_postcode' => $billing_postcode,
                        'billing_city' => $billing_city,
                        'billing_country' => $billing_country,

                    )),
                    'type' => 'reservation',
                    'price' => $price,
                ));

                $changed_status = Listeo_Core_Bookings_Calendar::set_booking_status($booking_id, $status);

            } else {

                // here when we have enabled slots

                $free_places = Listeo_Core_Bookings_Calendar::count_free_places($data['listing_id'], $data['date_start'], $data['date_end'], $data['slot']);

                if ($free_places > 0) {

                    $slot = json_decode(wp_unslash($data['slot']));

                    // converent hours to mysql format
                    $hours = explode(' - ', $slot[0]);
                    $hour_start = date("H:i:s", strtotime($hours[0]));
                    $hour_end = date("H:i:s", strtotime($hours[1]));

                    $count_per_guest = get_post_meta($data['listing_id'], "_count_per_guest", true);
                    //check count_per_guest
                    $services = (isset($data['services'])) ? $data['services'] : false;
                    if ($count_per_guest) {

                        $multiply = 1;
                        if (isset($data['adults'])) {
                            $multiply = $data['adults'];
                        }

                        $price = Listeo_Core_Bookings_Calendar::calculate_price($data['listing_id'], $data['date_start'], $data['date_end'], $multiply, $services);
                    } else {
                        $price = Listeo_Core_Bookings_Calendar::calculate_price($data['listing_id'], $data['date_start'], $data['date_end'], 1, $services);
                    }

                    $booking_id = Listeo_Core_Bookings_Calendar::insert_booking(array(
                        'owner_id' => $listing_owner,
                        'listing_id' => $data['listing_id'],
                        'date_start' => $data['date_start'] . ' ' . $hour_start,
                        'date_end' => $data['date_end'] . ' ' . $hour_end,
                        'comment' => json_encode(array('first_name' => $_POST['firstname'],
                            'last_name' => $_POST['lastname'],
                            'email' => $_POST['email'],
                            'phone' => $_POST['phone'],
                            //'childrens' => $data['childrens'],
                            'adults' => $data['adults'],
                            'message' => $_POST['message'],
                            'service' => $comment_services,
                            'billing_address_1' => $billing_address_1,
                            'billing_postcode' => $billing_postcode,
                            'billing_city' => $billing_city,
                            'billing_country' => $billing_country,

                        )),
                        'type' => 'reservation',
                        'price' => $price,
                    ));

                    $status = apply_filters('listeo_service_slots_default_status', 'waiting');
                    if ($instant_booking == 'check_on' || $instant_booking == 'on') {$status = 'confirmed';}

                    $changed_status = Listeo_Core_Bookings_Calendar::set_booking_status($booking_id, $status);

                } else {

                    $error = true;
                    $message = __('Those dates are not available.', 'listeo_core');

                }

            }

            break;
    }

    // when we have database problem with statuses
    if (!isset($changed_status)) {
        $message = __('We have some technical problem, please try again later or contact administrator.', 'listeo_core');
        $error = true;
    }

    switch ($status) {

        case 'waiting':

            $message = esc_html__('Your booking is waiting for confirmation.', 'listeo_core');

            break;

        case 'confirmed':

            $message = esc_html__('We are waiting for your payment.', 'listeo_core');

            break;

        case 'cancelled':

            $message = esc_html__('Your booking was cancelled', 'listeo_core');

            break;
    }

    if (isset($booking_id)) {
        $booking_data = Listeo_Core_Bookings_Calendar::get_booking($booking_id);
        $order_id = $booking_data['order_id'];
        $order_id = (isset($booking_data['order_id'])) ? $booking_data['order_id'] : false;
    }

}

function get_the_term_list_ids_string_format($post_id, $taxonomy, $before = '', $sep = '', $after = '')
{
    $terms = get_the_terms($post_id, $taxonomy);

    if (is_wp_error($terms)) {
        return $terms;
    }

    if (empty($terms)) {
        return false;
    }

    $termsIds = "";
    foreach ($terms as $term) {
        $termsIds .= $term->term_id . ",";
    }

    return $termsIds;
}

add_action('wp_head', 'features_bug');
function features_bug()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            if(jQuery('.dashboard-content').is('#post-73')){
                let features_ids = [];
                let features = "<?php echo get_the_term_list_ids_string_format($_GET['listing_id'], 'listing_feature') ?>";
                features_ids = features.split(",");
                window.onload = function() {
                    setTimeout(function(){
                        if (jQuery('.listeo_core-term-checklist-listing_feature input:checked').length != (features_ids.length - 1)) {
                            for (let i = 0; i < features_ids.length - 1; i++) {
                                if(!jQuery(`.listeo_core-term-checklist-listing_feature input[value='${features_ids[i]}']`).is(':checked')) {
                                    jQuery(`.listeo_core-term-checklist-listing_feature input[value='${features_ids[i]}']`).prop('checked', 'checked');
                                }
                            }
                        }
                    }, 3000);
                }
            }
        });
    </script>
    <?php
}

add_action('wp_head', 'capacity_filter');
function capacity_filter()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            let value;
            let value1;
            let firstVal;
            let secondVal;
            let firstVal1;
            let secondVal1;
            jQuery("#_standing").change(function(){
                value = jQuery(this).val();
                value = value.split(",");
                firstVal = value[0];
                secondVal = value[1];
                jQuery('#capacitySpan').text('345 - 345')
            });
            jQuery("#_coronares").change(function(){
                value1 = jQuery(this).val();
                value1 = value1.split(",");
                firstVal1 = value1[0];
                secondVal1 = value1[1];
            });
            jQuery('.brukFilterKnapp.button:eq(4)').on('click',function(){
                let text;
                if(firstVal !== undefined && firstVal1 !== undefined){
                    text = `${firstVal}`+' - '+`${secondVal}`+' '+`${firstVal1}`+' - '+`${secondVal1}`;
                }else if(firstVal !== undefined){
                    text = `${firstVal}`+' - '+`${secondVal}`;
                }else if (firstVal1 !== undefined){
                    text = `${firstVal1}`+' - '+`${secondVal1}`;
                }
                if(text !== undefined){
                    jQuery('#capacitySpan').text(text);
                }
            });
        });
    </script>
    <?php
}

//embed redirect button
add_action('wp_head', 'embed_redirect_button');
function embed_redirect_button()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            var url = window.location.hostname;

            if(url == 'www.staging44.gibbs.no'){
                jQuery('.back-button-embed').show();
                jQuery('.back-button-embed-results').show();
                jQuery('.main-nav').hide();
                jQuery('#menu-new-main-menu-1').parent().hide()
                jQuery('.book-now').hide();
                jQuery('.book-now-notloggedin').hide();
                var ur = window.location.pathname;
                if(ur == '/listings/'){
                    localStorage.setItem('url',`${ur}`);
                }
                
                jQuery('#logo a').removeAttr('href');
                jQuery('#logo').on('click',function(){
                    window.open(`${localStorage.url}`,'_self');
                });
                jQuery('#booking-widget-anchor').append(`<a onclick="window.open('https://gibbs.no${window.location.pathname}')" class="button fullwidth margin-top-5"><span>Book nå</span></a>`);
            }    
        });

    </script>
    <?php
}

add_action('wp_ajax_check_reservation_availability', 'check_reservation_availability');
function check_reservation_availability()
{

    global $wpdb;
    $listing_id = $_POST['listingId'];
    $date = $_POST['date'];
    $hour = explode(':',$_POST['hour']);
    $hourInteger = intval($hour[0]);
    $datesArray = [];

    $results = $wpdb->get_results("SELECT `ID`, `date_start`, `date_end`, `bookings_author` FROM `" . $wpdb->prefix . "bookings_calendar` WHERE `listing_id` =  '$listing_id' AND DATE_FORMAT(`date_start`,'%m/%d/%Y') <= '$date' AND DATE_FORMAT(`date_end`,'%m/%d/%Y') >= '$date'");

    foreach ($results as $result){

        $start = explode(" ",$result->date_start);
        $end = explode(" ",$result->date_end);
        $firstHour = explode(":",$start[1]);
        $secondHour = explode(":",$end[1]);
        $authorName = get_userdata($result->bookings_author);
        $result->bookings_author = $authorName->display_name;
        if($start == $end){
            if($firstHour[0] <= $hourInteger && $secondHour[0] > $hourInteger){

                array_push($datesArray,$result);
            }
        }else if($firstHour[0] <= $hourInteger){
            array_push($datesArray,$result);
        }
    }

    wp_send_json(['reservations' => $datesArray]);
}

add_action('wp_head', 'change_check_availability_listing');
function change_check_availability_listing(){
    ?>
    <script>
        jQuery(document).ready(function(){
            jQuery('select#selectPost').on('change',function(){
                let url = jQuery(this).children("option:selected").attr('data-address');
                window.open(url,"_self");
            });
        });
    </script>
    <?php
}

add_action('wp_ajax_get_html_single_reservation', 'get_html_single_reservation');
function get_html_single_reservation()
{
    $template_loader = new Listeo_Core_Template_Loader;
    $booking_id = $_POST['bookingId'];
    $data = Listeo_Core_Bookings_Calendar::get_booking($booking_id);
    $html = "";
    ob_start();
    $template_loader->set_template_data( $data )->get_template_part( 'single-reservation' );
    $html = ob_get_clean();
    wp_send_json(['data' => $html]);
}

//add aditional field in user profile
add_action( 'show_user_profile', 'extra_user_profile_fields' );
add_action( 'edit_user_profile', 'extra_user_profile_fields' );

function extra_user_profile_fields( $user ) { ?>
    <h3><?php _e("Personal/Company number", "blank"); ?></h3>

    <table class="form-table">
    <tr>
        <th><label for="personal_number"><?php _e("Personal number"); ?></label></th>
        <td>
            <input type="text" name="personal_number" id="personal_number" value="<?php echo esc_attr( get_the_author_meta( 'personal_number', $user->ID ) ); ?>" class="regular-text" /><br />
            <span class="description"><?php _e("Please enter your personal number."); ?></span>
        </td>
    </tr>
    <tr>    
        <th><label for="company_number"><?php _e("Company number"); ?></label></th>
        <td>
            <input type="text" name="company_number" id="company_number" value="<?php echo esc_attr( get_the_author_meta( 'company_number', $user->ID ) ); ?>" class="regular-text" /><br />
            <span class="description"><?php _e("Please enter your company number."); ?></span>
        </td>
    </tr>
    <tr>
        <td style="pointer-events:none;">
            <input style="display: none;" type="text" name="cptype" id="cptype" value="<?php echo esc_attr( get_the_author_meta( 'cptype', $user->ID ) ); ?>" class="regular-text" /><br />
        </td>
        <td style="pointer-events:none;">
            <input style="display: none;" type="text" name="discount" id="discount" value="<?php echo esc_attr( get_the_author_meta( 'discount', $user->ID ) ); ?>" class="regular-text" /><br />
        </td>
    </tr>
    </table>
<?php }

//save aditional field in DB
add_action( 'personal_options_update', 'save_extra_user_profile_fields' );
add_action( 'edit_user_profile_update', 'save_extra_user_profile_fields' );
function save_extra_user_profile_fields( $user_id ) {
    if ( !current_user_can( 'edit_user', $user_id ) ) { 
        return false; 
    }
    update_user_meta( $user_id, 'personal_number', $_POST['personal_number'] );
    update_user_meta( $user_id, 'company_number', $_POST['company_number'] );
    update_user_meta( $user_id, 'cptype', $_POST['cptype'] );
    update_user_meta( $user_id, 'discount', $_POST['discount'] );

    


}

//download invoice
add_action('wp_head', 'download_invoice_ajax');
function download_invoice_ajax(){
    ?>
    <script>
        jQuery(document).ready(function(e){
            //download in motatte
            
            jQuery('.download-invoice').on('click', function(){
                var id = jQuery(this).attr('data-id');
                var url = jQuery(`.download-shortcode${id} p a`).attr('href');
                window.open(url);
            });
            jQuery(document).on('click','.downloadInvoice', function(){
                var both =	jQuery('.drp-selected').text();
                var from = both.split('-')[0];
                var to = both.split('-')[1];
                from = from.slice(0, -1);
                to = to.substring(1);
                var urlFromFile = '<?php $file_path = get_stylesheet_directory_uri().'/invoices.xml';
                                        echo $file_path;
                                    ?>';
                toArr = to.split('/');
                _to = `${toArr[2]}-${toArr[1]}-${toArr[0]}`;
                fromArr = from.split('/');
                _from = `${fromArr[2]}-${fromArr[1]}-${fromArr[0]}`;
                var ajax_data = {
                    'action': 'download_invoice',
                    'from': _from,
                    'to': _to
                };
                jQuery.ajax({
                    type: "POST",
                    url: listeo.ajaxurl,
                    data: ajax_data,
                    success: function () {
                        setTimeout(() => {
                            window.open(`${urlFromFile}`,'_blank');
                        }, 2000);
                    }
                }); 
            });
        });
    </script>
    <?php
}

add_action('wp_ajax_check_availability_new_offer', 'check_availability_new_offer');
function check_availability_new_offer()
{
    Bookings_Admin_List::update_booking([
        'ID' => $_POST['data_id'],
        'date_start' =>$_POST['start_date'],
        'date_end' =>$_POST['end_date'],
        'comment' => json_encode($_POST['comment']),
        'price' => $_POST['price']
    ]);
    wp_die();
}

add_action('wp_ajax_send_unavailability', 'send_unavailability');
function send_unavailability()
{
    $listingId = $_POST['listingId'];
    $dateStart = $_POST['dateStart'];
    $newDate = date_create($dateStart);
    $dateStart = date_format($newDate,'m/d/Y');
    $dateEnd = $_POST['dateEnd'];
    $newDate = date_create($dateEnd);
    $dateEnd = date_format($newDate,'m/d/Y');
    $startHour = $_POST['hourStart'];
    $endHour = $_POST['hourEnd'];
    db_insert(null,"unavailable",$dateStart,$dateEnd,$startHour,$endHour,$listingId);
}

add_action('wp_ajax_check_reservation_unavailability', 'check_reservation_unavailability');
function check_reservation_unavailability()
{

    global $wpdb;
    $listing_id = $_POST['listingId'];
    $date = date_create($_POST['date']);
    $hour = explode(':',$_POST['hour']);
    $hourInteger = intval($hour[0]);
    $booking_id = null;

    $results = $wpdb->get_results("SELECT `id`, `date_start`, `date_end`,`hour_start`,`hour_end` FROM `" . $wpdb->prefix . "r` WHERE `listing_id` =  '$listing_id' AND `status`='unavailable'");

    foreach ($results as $result){

        $start = date_create($result->date_start);
        $end = date_create($result->date_end);
        $firstHour = intval($result->hour_start);
        $secondHour = intval($result->hour_end);
        if($start <= $date && $end >= $date){
            if($start == $end){
                if($firstHour <= $hourInteger && $secondHour > $hourInteger){
                    $booking_id = $result->id;
                }
            }else if($firstHour[0] <= $hourInteger){
                $booking_id = $result->id;
            }
        }
    }

    if (isset($booking_id)){
        return $wpdb -> delete( $wpdb->prefix . 'r', array( 'id' => $booking_id ));
    }
}


// criipto verify *hide menu items
add_action('wp_head', 'criipto_hide_item');
function criipto_hide_item()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            var str = window.location.href;
            var n = str.includes("my-bookings");
            if(n){jQuery('.pay-invoice').hide();};


        });


    </script>
    <?php
}


add_action('wp_ajax_get_user_for_discount', 'get_user_for_discount');
function get_user_for_discount()
{
    $user = $_POST['user'];
    $id = $_POST['id'];
    $discount = $_POST['discount'];

    if ( ! add_post_meta( intval($id),  $user,  $discount, true ) ) { 
        update_post_meta ( intval($id),  $user,  $discount);
    }

  
    // var_dump(get_post_meta(intval($id),  $user));
    wp_die();
}

// call check for availability for discount


// remove discount from edit listing
add_action('wp_ajax_remove_discount_edit_listing', 'remove_discount_edit_listing');
function remove_discount_edit_listing()
{
    $user = $_POST['user'];
    $id = $_POST['id'];

    if ( ! add_post_meta( intval($id),  $user,  $discount, true ) ) { 
        update_post_meta ( intval($id),  $user,  "");
    }

  
    // var_dump(get_post_meta(intval($id),  $user));
    wp_die();
}

// discount in edit listing 
add_action('wp_head', 'discount_in_edit_listing');
function discount_in_edit_listing()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            jQuery('.form-field-_discount-container').removeClass('col-md-4');
            jQuery('.form-field-_discount-container').addClass('col-md-12');
            jQuery('.form-field-_discount-container .switch_box').hide();
            jQuery('.form-field-_discount-container .label-_discount').hide();
            if(jQuery('#_discount').attr('checked')){
                jQuery('.discounts .add-listing-headline').append('<div style="position: absolute; right: 40px; top: 30px; z-index: 100;" class="switch_box box_1 new-discount-switch"> <input type="checkbox" class="input-checkbox switch_1" name="_discount" id="_discount1" placeholder="discount" value="on" checked="checked" maxlength=""></div>');
                jQuery('.discounts .form-field-_discount-container').removeClass('discount-opacity');

            }else{
                jQuery('.discounts .add-listing-headline').append('<div style="position: absolute; right: 40px; top: 30px; z-index: 100;" class="switch_box box_1 new-discount-switch"> <input type="checkbox" class="input-checkbox switch_1" name="_discount" id="_discount1" placeholder="discount" value="on" maxlength=""></div>');
                jQuery('.discounts .form-field-_discount-container').addClass('discount-opacity');
            }


            jQuery('#_discount1').on('click',function(){
                jQuery('#_discount').click();
                if(jQuery('.discounts .form-field-_discount-container').hasClass('discount-opacity')){
                    jQuery('.discounts .form-field-_discount-container').removeClass('discount-opacity');

                }else{
                    jQuery('.discounts .form-field-_discount-container').addClass('discount-opacity');

                }
            });
        });


    </script>
    <?php
}


// discount in single listing -  extend discount radio btn :????

add_action('wp_head', 'extend_radio_btn');
function extend_radio_btn()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            jQuery('.discount-dropdown label').on('click', function(){
                var a = jQuery(this).attr('for');
                jQuery(`.discount-dropdown input[data-id=${a}]`).click();
            });
        });
    </script>
    <?php
}

function pre_get_posts_custom_filter($query) {
    if( isset($_GET['authorid']) ) {
        $query->set('author', $_GET['authorid']);
    }
}
add_action('pre_get_posts', 'pre_get_posts_custom_filter');

add_action('wp_head', 'equipment_default_val');
function equipment_default_val()
{
    ?>
    <script>
        jQuery(document).ready(function(){
            if(jQuery(".form-field-_max_guests-container input").val() == ""){
                jQuery(".form-field-_max_guests-container input").val(1);
            }
        });
    </script>
    <?php
}

add_action('wp_head','pdf_error');
function pdf_error(){
    ?>
    <script>
        jQuery('.new_pdf_upload_for_stuff .col-md-4 input').on('change', function(){
            file = jQuery(this);
            fileSize = jQuery(this)[0].files[0].size;
            fileSize = (fileSize / 1024) /1024;
            if(fileSize > 10){
                alert('File need to be less then 10MB');
                jQuery(this).replaceWith(file.val('').clone(true));
            }else if(fileSize > 1){
                alert('Filen du har valgt er litt stor, og den trenger litt ekstra tid så den rekker å laste seg opp.');
            }
        });

        jQuery('.pdf_documents .col-md-4 input').on('change', function(){
            file = jQuery(this);
            fileSize = jQuery(this)[0].files[0].size;
            fileSize = (fileSize / 1024) /1024;
            if(fileSize > 10){
                alert('File need to be less then 10MB');
                jQuery(this).replaceWith(file.val('').clone(true));
            }else if(fileSize > 1){
                alert('Filen du har valgt er litt stor, og den trenger litt ekstra tid så den rekker å laste seg opp.');
            }
        });
    </script>
<?php
}

add_action('wp_ajax_nets_user_form', 'nets_user_form');
function nets_user_form()
{
    $user_id = wp_get_current_user();
    $user_id = $user_id->id;

    $order_id = $_POST['order_id'];
    $name = $_POST['name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $postcode = $_POST['postcode'];
    $city = $_POST['city'];
    $country = $_POST['country'];

//    update_user_meta( intval($user_id), 'billing_first_name', $name );
//    update_user_meta( intval($user_id), 'billing_last_name', $last_name );
//    update_user_meta( intval($user_id), 'billing_email', $email );
//    update_user_meta( intval($user_id), 'billing_phone', $phone );
//    update_user_meta( intval($user_id), 'billing_address_1', $address );
//    update_user_meta( intval($user_id), 'billing_postcode', $postcode );
//    update_user_meta( intval($user_id), 'billing_city', $city );
//    update_user_meta( intval($user_id), 'billing_country', $country );
//
//    update_user_meta( intval($user_id), 'shipping_first_name', $name );
//    update_user_meta( intval($user_id), 'shipping_last_name', $last_name );
//    update_user_meta( intval($user_id), 'shipping_email', $email );
//    update_user_meta( intval($user_id), 'shipping_phone', $phone );
//    update_user_meta( intval($user_id), 'shipping_address_1', $address );
//    update_user_meta( intval($user_id), 'shipping_postcode', $postcode );
//    update_user_meta( intval($user_id), 'shipping_city', $city );
//    update_user_meta( intval($user_id), 'shipping_country', $country );

    update_post_meta( $order_id, '_billing_first_name', $name );
    update_post_meta( $order_id, '_billing_last_name', $last_name );
    update_post_meta( $order_id, '_billing_email', $email );
    update_post_meta( $order_id, '_billing_phone', $phone );
    update_post_meta( $order_id, '_billing_address_1', $address );
    update_post_meta( $order_id, '_billing_postcode', $postcode );
    update_post_meta( $order_id, '_billing_city', $city );
    update_post_meta( $order_id, '_billing_country', $country );

    update_post_meta( $order_id, '_shipping_first_name', $name );
    update_post_meta( $order_id, '_shipping_last_name', $last_name );
    update_post_meta( $order_id, '_shipping_email', $email );
    update_post_meta( $order_id, '_shipping_phone', $phone );
    update_post_meta( $order_id, '_shipping_address_1', $address );
    update_post_meta( $order_id, '_shipping_postcode', $postcode );
    update_post_meta( $order_id, '_shipping_city', $city );
    update_post_meta( $order_id, '_shipping_country', $country );

    wp_die();
}