<?php
/**
 * Template Name: Dashboard Page
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package WPVoyager
 */

if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
    $url = "https://";
else
    $url = "http://";
// Append the host(domain name, ip) to the URL.
$url .= $_SERVER['HTTP_HOST'];

if ( !is_user_logged_in() ) {

    $errors = array();

    if ( isset( $_REQUEST['login'] ) ) {
        $error_codes = explode( ',', $_REQUEST['login'] );

        foreach ( $error_codes as $code ) {
            switch ( $code ) {
                case 'empty_username':
                    $errors[] = esc_html__( 'You do have an email address, right?', 'listeo' );
                    break;
                case 'empty_password':
                    $errors[] =  esc_html__( 'You need to enter a password to login.', 'listeo' );
                    break;
                case 'invalid_username':
                    $errors[] =  esc_html__(
                        "We don't have any users with that email address. Maybe you used a different one when signing up?",
                        'listeo'
                    );
                    break;
                case 'incorrect_password':
                    $err = __(
                        "The password you entered wasn't quite right. <a href='%s'>Did you forget your password</a>?",
                        'listeo'
                    );
                    $errors[] =  sprintf( $err, wp_lostpassword_url() );
                    break;
                default:
                    break;
            }
        }
    }
    // Retrieve possible errors from request parameters
    if ( isset( $_REQUEST['register-errors'] ) ) {
        $error_codes = explode( ',', $_REQUEST['register-errors'] );

        foreach ( $error_codes as $error_code ) {

            switch ( $error_code ) {
                case 'email':
                    $errors[] = esc_html__( 'The email address you entered is not valid.', 'listeo' );
                    break;
                case 'email_exists':
                    $errors[] = esc_html__( 'An account exists with this email address.', 'listeo' );
                    break;
                case 'closed':
                    $errors[] = esc_html__( 'Registering new users is currently not allowed.', 'listeo' );
                    break;
                case 'captcha-no':
                    $errors[] = esc_html__( 'Please check reCAPTCHA checbox to register.', 'listeo' );
                    break;
                case 'captcha-fail':
                    $errors[] = esc_html__( "You're a bot, aren't you?.", 'listeo' );
                    break;
                case 'policy-fail':
                    $errors[] = esc_html__( "Please accept the Privacy Policy to register account.", 'listeo' );
                    break;
                case 'first_name':
                    $errors[] = esc_html__( "Please provide your first name", 'listeo' );
                    break;
                case 'last_name':
                    $errors[] = esc_html__( "Please provide your last name", 'listeo' );
                    break;
                case 'empty_user_login':
                    $errors[] = esc_html__( "Please provide your user login", 'listeo' );
                    break;
                case 'password-no':
                    $errors[] = esc_html__( "You have forgot about password.", 'listeo_core', 'listeo' );
                    break;
                case 'incorrect_password':
                    $err = __(
                        "The password you entered wasn't quite right. <a href='%s'>Did you forget your password</a>?",
                        'listeo'
                    );
                    $errors[] =  sprintf( $err, wp_lostpassword_url() );
                    break;
                default:
                    break;
            }
        }
    }
    get_header();

    $page_top = get_post_meta($post->ID, 'listeo_page_top', TRUE);

    switch ($page_top) {
        case 'titlebar':
            get_template_part( 'template-parts/header','titlebar');
            break;

        case 'parallax':
            get_template_part( 'template-parts/header','parallax');
            break;

        case 'off':

            break;

        default:
            get_template_part( 'template-parts/header','titlebar');
            break;
    }

    $layout = get_post_meta($post->ID, 'listeo_page_layout', true); if(empty($layout)) { $layout = 'right-sidebar'; }
    $class  = ($layout !="full-width") ? "col-lg-9 col-md-8 padding-right-30" : "col-md-12"; ?>
    <div class="container <?php echo esc_attr($layout); ?>">

        <div class="row">

            <article id="post-<?php the_ID(); ?>" <?php post_class($class); ?>>
                <div class="col-lg-5 col-md-4 col-md-offset-3 sign-in-form style-1 margin-bottom-45">
                    <?php if ( count( $errors ) > 0 ) : ?>
                        <?php foreach ( $errors  as $error ) : ?>
                            <div class="notification error closeable">
                                <p><?php echo ($error); ?></p>
                                <a class="close"></a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php if ( isset( $_REQUEST['registered'] ) ) : ?>
                        <div class="notification success closeable">
                            <p>
                                <?php
                                $password_field = get_option('listeo_display_password_field');
                                if($password_field) {
                                    printf(
                                        esc_html__( 'You have successfully registered to %s.', 'listeo' ),
                                        '<strong>'.get_bloginfo( 'name' ).'</strong>'
                                    );
                                } else {
                                    printf(
                                        esc_html__( 'You have successfully registered to <strong>%s</strong>. We have emailed your password to the email address you entered.', 'listeo' ),
                                        '<strong>'.get_bloginfo( 'name' ).'</strong>'
                                    );
                                }

                                ?>
                            </p></div>
                    <?php endif; ?>
                    <div id="sign-in-dialog">
                        <?php do_action('listeo_login_form'); ?>
                        <script>
                            jQuery(document).ready(function(){
                                jQuery('form.register label[for=privacy_policy]').append(' og <a href="<?php echo esc_url(get_permalink(364)); ?>">Vilkår og betingelser</a>.');
                            });
                        </script>
                    </div>
                </div>
            </article>

            <?php if($layout !="full-width") { ?>
                <div class="col-lg-3 col-md-4">
                    <div class="sidebar right">
                        <?php get_sidebar(); ?>
                    </div>
                </div>
            <?php } ?>

        </div>

    </div>
    <div class="clearfix"></div>
    <?php
    get_footer();

} else { //is logged

    get_header();
    $current_user = wp_get_current_user();
    $user_id = get_current_user_id();
    $roles = $current_user->roles;
    $role = array_shift( $roles );

    ?>

    <!-- Content
    	================================================== -->
    <?php
    $current_user = wp_get_current_user();

    $roles = $current_user->roles;
    $role = array_shift( $roles );
    if(!empty($current_user->user_firstname)){
        $name = $current_user->user_firstname;
    } else {
        $name =  $current_user->display_name;
    }
    ?>

    <!-- Titlebar -->
    <div id="titlebar" style="margin-bottom:0px;">
        <div class="row container" style="margin:auto;">
            <div class="col-md-12" style="display:flex;">

                <?php
                // Adds backbutton to parent page if parent page exists
                if ( $post->post_parent ) { ?>
                    <a href="<?php echo get_permalink( $post->post_parent ); ?>" style="font-size:2.5rem;line-height:40px;" class="margin-right-15" >
                        <i class="fa fa-arrow-left" style="font-family:'Font Awesome Pro'"></i>
                    </a>
                <?php } ?>

                <?php
                $is_dashboard_page = get_option('listeo_dashboard_page');
                $is_booking_page = get_option('listeo_bookings_page');
                global $post;
                if( $is_dashboard_page == $post->ID ) { ?>
                    <h2><?php esc_html_e('Howdy,','listeo'); ?> <?php echo esc_html($name); ?> !</h2>
                <?php } else if( $is_booking_page == $post->ID ) {
                    $status = '';
                    if(isset($_GET['status'])){
                        $status = $_GET['status'];
                        switch ($status) {
                            case 'approved': ?>
                                <h1><?php esc_html_e('Approved Bookings','listeo'); ?></h1>
                                <?php
                                break;
                            case 'waiting': ?>
                                <h1><?php esc_html_e('Pending Bookings','listeo'); ?></h1>
                                <?php
                                break;
                            case 'cancelled': ?>
                                <h1><?php esc_html_e('Cancelled Bookings','listeo'); ?></h1>
                                <?php
                                break;

                            default:
                                ?>
                                <h1><?php esc_html_e('Bookings','listeo'); ?></h1>
                                <?php
                                break;
                        }
                    } else  { ?>
                        <h1><?php the_title(); ?></h1>
                    <?php }
                } else { ?>
                    <h1><?php the_title(); ?></h1>
                <?php } ?>
            </div>
        </div>
        <!-- Breadcrumbs -->
        <nav id="breadcrumbs">
            <ul>
                <li><a href="<?php echo get_home_url(); ?>"><?php esc_html_e('Home','listeo'); ?></a></li>
                <?php if ( $post->post_parent ) { ?>
                    <li><a href="<?php echo get_permalink( $post->post_parent ); ?>"><?php echo get_the_title($post->post_parent); ?></a></li>
                <?php } ?>
                <li><?php the_title(); ?></li>
            </ul>
        </nav>
    </div>

    <div class="dashboard-content" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

        <div id="dashboard-page-content">
            <?php
            while ( have_posts() ) : the_post();
                the_content();
            endwhile; // End of the loop.
            ?>

            <?php
            if ($pagename == 'min-gibbs'){

                if (  !get_user_meta( intval($user_id), $verified,  true )) { ?>
                    <p style="font-size: 2rem;"><a href="<?php echo $url ?>/bankid-verification/"><i class="im im-icon-Checked-User margin-right-15"></i>BankID verifisering -Page</a></p>
                <?php }else{ ?>
                    <p style="font-size: 2rem;"><a href="#" style="pointer-events: none;"><i class="im im-icon-Security-Check margin-right-15"></i>User is already verified</a></p>
                <?php }

                echo "<p style=\"font-size:2rem;\"><a href=\"" . wp_logout_url(get_home_url()) . "\"><i class=\"im im-icon-Power-2 margin-right-15\"></i>Logg ut</a></p>";
            } else if ($pagename == 'dashboard' && in_array($role, array(
                    'administrator',
                    'admin',
                    'owner',
                ))) :

                $bookings_page = get_option('listeo_bookings_page'); ?>

                <p style="font-size:2rem;">
                    <a href="<?php echo esc_url(get_permalink(51)); ?>?status=waiting">
                        <i class="im im-icon-Paper-Plane margin-right-15"></i>Sendte Forespørsler
                    </a>
                    <a href="<?php echo esc_url(get_permalink(51)); ?>">
                        <!--                        --><?php
                        //                    		global $wpdb;
                        //                    		$result  = $wpdb -> get_results( "SELECT expiring FROM `" . $wpdb->prefix . "bookings_calendar` WHERE (`bookings_author` = '$user_id') AND (`type` = 'reservation') and status in('confirmed')", "ARRAY_A" );
                        //
                        //                            $bookingsNeedPayment = 0;
                        //
                        //                            foreach($result as $key => $val) {
                        //                                if($val["expiring"] !== null && !empty($val["expiring"])){
                        //                                    if (new DateTime() < new DateTime($val["expiring"]))
                        //                                        $bookingsNeedPayment++;
                        //                                }
                        //                            }
                        //                            if (isset($bookingsNeedPayment) && $bookingsNeedPayment > 0): ?><!--<span class="nav-tag" style="background: #008474">--><?php //echo esc_html($bookingsNeedPayment); ?><!--</span>-->
                        <!--                        --><?php //endif; ?>
                        <?php
                        $count_pending = listeo_count_my_bookings_with_status($user_id, 'waiting');
                        $count_pending1 = listeo_count_my_bookings_with_status($user_id,'attention');
                        $sendte_sum_counter = $count_pending + $count_pending1;
                        if (isset($sendte_sum_counter) && $sendte_sum_counter > 0): ?><span class="nav-tag" style="background: #008474;"><?php echo esc_html($sendte_sum_counter); ?></span>
                        <?php endif; ?>
                    </a>

                    <!--                        Hide the grey label in sendte elementer-->
                    <!--                        <a href="--><?php //echo esc_url(get_permalink(51)); ?><!--">-->
                    <!--                            --><?php
                    //                            $count_pending = listeo_count_bookings($user_id, 'waiting');
                    //                                if (isset($count_pending)): ?><!--<span class="nav-tag active">--><?php //echo esc_html($count_pending); ?><!--</span>-->
                    <!--                            --><?php //endif; ?>
                    <!--                        </a>-->
                </p>

                <?php
                global $wpdb;
                $current_user = wp_get_current_user();
                $numPosts = count(get_posts(['author' => $current_user->ID, 'post_type' => 'listing']));
                if($numPosts > 0):
                    ?>

                    <p style="font-size:2rem;">
                        <a href="<?php echo esc_url(get_permalink(69)); ?>?status=waiting">
                            <i class="im im-icon-Mail-Read margin-right-15"></i>Mottatte Forespørsler
                        </a>

                        <a href="<?php echo esc_url(get_permalink($bookings_page)); ?>?status=waiting">
                            <?php
                            $count_pending = listeo_count_bookings($user_id, 'waiting');
                            $count_pending1 = listeo_count_bookings($user_id,'attention');
                            $mottatte_sum_counter = $count_pending + $count_pending1;
                            if (isset($mottatte_sum_counter) && $mottatte_sum_counter > 0): ?><span class="nav-tag" style="background: #008474"><?php echo esc_html($mottatte_sum_counter); ?></span>
                            <?php endif; ?>
                            <!--                        --><?php
                            //                            $count_confirmed = listeo_count_bookings($user_id, 'confirmed');
                            //                            if (isset($count_confirmed) && $count_confirmed > 0): ?><!--<span class="nav-tag" style="background: #008474">--><?php //echo esc_html($count_confirmed); ?><!--</span>-->
                            <!--                        --><?php //endif; ?>
                        </a>
                    </p>
                <?php endif; ?>
            <?php endif; ?>
        </div>

    </div>
    </div>
    <!-- Dashboard / End -->
    <?php
    get_footer();
} ?>
