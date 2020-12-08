<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package listeo
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
<link rel="profile" href="http://gmpg.org/xfn/11">


<?php wp_head(); ?>
<script async src="https://imgbb.com/upload.js" data-sibling="#send-message-from-widget .button" data-auto-insert="viewer-links" data-sibling-pos="before"></script>
<script src="https://kit.fontawesome.com/09ca8f934a.js" crossorigin="anonymous"></script>

</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<!-- Wrapper -->
<div id="wrapper">

<?php

 do_action('listeo_after_wrapper'); ?>
<?php
$header_layout = get_option('listeo_header_layout') ;

$sticky = get_option('listeo_sticky_header') ;

if(is_singular()){

	$header_layout_single = get_post_meta($post->ID, 'listeo_header_layout', TRUE);

	switch ($header_layout_single) {
		case 'on':
		case 'enable':
			$header_layout = 'fullwidth';
			break;

		case 'disable':
			$header_layout = false;
			break;

		case 'use_global':
			$header_layout = get_option('listeo_header_layout');
			break;

		default:
			$header_layout = get_option('listeo_header_layout');
			break;
	}


	$sticky_single = get_post_meta($post->ID, 'listeo_sticky_header', TRUE);
	switch ($sticky_single) {
		case 'on':
		case 'enable':
			$sticky = true;
			break;

		case 'disable':
			$sticky = false;
			break;

		case 'use_global':
			$sticky = get_option('listeo_sticky_header');
			break;

		default:
			$sticky = get_option('listeo_sticky_header');
			break;
	}
	if(is_singular('listing')){
		$sticky = false;
	}

}


$header_layout = apply_filters('listeo_header_layout_filter',$header_layout);
$sticky = apply_filters('listeo_sticky_header_filter',$sticky);

?>
<!-- Header Container
================================================== -->
<header id="header-container" class="<?php echo esc_attr(($sticky == true || $sticky == 1) ? "sticky-header" : ''); ?> <?php echo esc_attr($header_layout); ?>">
<h3 id="userAgentMessage" style="display:none;text-align:center; padding-bottom:10px;">For å få best mulig opplevelse av nettsiden, anbefaler vi å bruke Google Chrome, Safari eller Firefox.<i id="headerCloseButton" class="fa fa-times-circle" style="color:#008474;margin-left: 20px" aria-hidden="true"></i></h3>
<div class="popup" style="display:none; box-shadow: grey 71px 31px 10000px 600px; position:fixed; z-index:1000; width:auto; height:auto; background:white; top: 30%; left: 35%">
            <div class="row" style="background: #F7F7F7;">
                <div class="col-xs-6 col-md-11" style=" font-size: 20px;padding: 20px; color: black;">
                    <span>Send melding</span>
                    </div>
                <div class="col-xs-6 col-md-1" style=" font-size: 20px;padding: 20px 20px 20px 0;">
                    <i class="fa fa-times closepopup" aria-hidden="true" style="background: #bfbfbf; padding: 6px; border-radius: 20px;"></i>
                    </div>
                </div>
            <div class="row" style="padding: 15px 15px 5px 15px;background: white;">
                <div class="col-xs-12 col-md-12">
                    <div style=" padding: 0; ">
                        <textarea class="_message" style="height: 25px;margin: 1px;" placeholder="Din melding"></textarea>
                        </div>
                    </div>
                </div>
            <div class="row" style="background: white;">
                <div class="col-xs-6 col-md-6" style="padding:20px; text-align: center;">
                    <div class="col-xs-5 col-md-5" style="padding: 0; text-align: center;">
                        <span style="font-size: 13px;">Ny pris<span>
                </div>
                    <div class="col-xs-7 col-md-7" style=" padding: 0; ">
                        <input class="_price" type="number" style="height: 25px;margin: 1px;"/>
                        </div>
                    </div>
                <div class="col-xs-6 col-md-6" style = "padding: 20px; text-align: center;">
                    <a  class="button gray sendoffer"><i class="fa fa-paper-plane"></i> Gi nytt tilbud</a>
                    </div>
                </div>
            </div>
	<!-- Header -->

	<div id="header" style="padding-bottom:18px;">
	
		<div class="container">

			<?php
				$logo = get_option( 'pp_logo_upload', '' );
				$logo_transparent = get_option( 'pp_dashboard_logo_upload', '' );
			 ?>
			<!-- Left Side Content -->
			<div class="left-side" >

				<div id="logo" data-logo-transparent="<?php echo esc_attr($logo_transparent); ?>" data-logo="<?php echo esc_attr($logo); ?>" >
					<?php
		                $logo = get_option( 'pp_logo_upload', '' );
		                if(( is_page_template('template-home-search.php') || is_page_template('template-home-search-splash.php') )  && (get_option('listeo_home_transparent_header') == 'enable')){
		                	$logo = get_option( 'pp_dashboard_logo_upload', '' );
		                }
		                $logo_retina = get_option( 'pp_retina_logo_upload', '' );
		             	if($logo) {
		                    if(is_front_page()){ ?>
		                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" rel="home"><img src="<?php echo esc_url($logo); ?>" data-rjs="<?php echo esc_url($logo_retina); ?>" alt="<?php esc_attr(bloginfo('name')); ?>"/></a>
		                    <?php } else { ?>
		                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home"><img src="<?php echo esc_url($logo); ?>" data-rjs="<?php echo esc_url($logo_retina); ?>" alt="<?php esc_attr(bloginfo('name')); ?>"/></a>
		                    <?php }
		                } else {
		                    if(is_front_page()) { ?>
		                    <h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
		                    <?php } else { ?>
		                    <h2><a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h2>
		                    <?php }
		                }
	                ?>
                </div>

				<?php
					if ( has_nav_menu( 'main-nav' ) ) { ?>

                        <div class="right-side-searchbar">
                            <form action="<?php get_home_url(); ?>/listings/" id="listeo_core-search-form" class="dynamic main-search-form ajax-search margin-left-25 margin-right-25" method="GET">
                               <div class="main-search-input margin-top-0" style="padding:0px;">
                                  <div class="main-search-input-item text margin-top-0 margin-bottom-0">
                                        <input style="height:45px;font-size:16px;" autocomplete="off" name="keyword_search" id="keyword_search" class="keyword_search" type="text" placeholder="Søk etter lokale, artister, utstyr..." value="">
                                  </div>
                                  <input type="hidden" name="action" value="listeo_get_listings">
                                  <!-- More Search Options / End -->
                                  <button class="button" style="background-color:white;"><i class="fa fa-search" style="color:#7d7d7d;display:inline-block;"></i></button>
                               </div>
                            </form>
                            <i class="fa fa-search" style="width:100%;" onclick="toggleSearchBar()"></i>
                            <i class="fa fa-times" onclick="toggleSearchBar()"></i>
                        </div>

                    <?php

                    	$navWrapper = 'main-nav';
                    	include('mainNav.php');
					}
				 ?>

				<div class="clearfix"></div>
				<!-- Main Navigation / End -->

			</div>

			<!-- Left Side Content / End -->
			<?php

			$my_account_display = get_option('listeo_my_account_display', true );
			$submit_display = get_option('listeo_submit_display', true );

           ?>
		</div>
	</div>
	<!-- Header / End -->

</header>

<?php
if( true == $my_account_display && !is_page_template( 'template-dashboard.php' ) ) : ?>
	<!-- Sign In Popup -->
	<div id="sign-in-dialog" class="zoom-anim-dialog mfp-hide">

		<div class="small-dialog-header">
			<h3><?php esc_html_e('Sign In','listeo'); ?></h3>
		</div>
		<!--Tabs -->
		<div class="sign-in-form style-1">
			<?php do_action('listeo_login_form'); ?>
		</div>
	</div>
	<!-- Sign In Popup / End -->
<?php endif; ?>
<div class="clearfix"></div>
<!-- Header Container / End -->

<script>
	function toggleSearchBar() {
		var topNavSearchBar = document.querySelector(".right-side-searchbar");
		console.log('HERE MOBVILE');
		// Search bar from not visible to visible
		if (topNavSearchBar.classList.contains("expandedNavbar")) {
			topNavSearchBar.classList.remove("expandedNavbar");
		} else {
			topNavSearchBar.classList.add("expandedNavbar");
			topNavSearchBar.querySelector("input").focus();
		}
	}

    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-K621E60SQH');
</script>