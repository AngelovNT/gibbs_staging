<?php
$lcrc_options = get_option('lcrc_options');

/* Options Actions + Filters
/***********************************************************************/
if(!empty($lcrc_options['disable_emojis']) && $lcrc_options['disable_emojis'] == "1") {
	add_action('init', 'lcrc_disable_emojis');
}
if(!empty($lcrc_options['disable_embeds']) && $lcrc_options['disable_embeds'] == "1") {
	add_action('init', 'lcrc_disable_embeds', 9999);
}
if(!empty($lcrc_options['remove_query_strings']) && $lcrc_options['remove_query_strings'] == "1") {
	add_action('init', 'lcrc_remove_query_strings');
}

/* Disable XML-RPC
/***********************************************************************/
if(!empty($lcrc_options['disable_xmlrpc']) && $lcrc_options['disable_xmlrpc'] == "1") {
	add_filter('xmlrpc_enabled', '__return_false');
	add_filter('wp_headers', 'lcrc_remove_x_pingback');
	add_filter('pings_open', '__return_false', 9999);
}

function lcrc_remove_x_pingback($headers) {
    unset($headers['X-Pingback'], $headers['x-pingback']);
    return $headers;
}

if(!empty($lcrc_options['remove_jquery_migrate']) && $lcrc_options['remove_jquery_migrate'] == "1") {
	add_filter('wp_default_scripts', 'lcrc_remove_jquery_migrate');
}
if(!empty($lcrc_options['hide_wp_version']) && $lcrc_options['hide_wp_version'] == "1") {
	remove_action('wp_head', 'wp_generator');
	add_filter('the_generator', 'lcrc_hide_wp_version');
}
if(!empty($lcrc_options['remove_wlwmanifest_link']) && $lcrc_options['remove_wlwmanifest_link'] == "1") {
	remove_action('wp_head', 'wlwmanifest_link');
}
if(!empty($lcrc_options['remove_rsd_link']) && $lcrc_options['remove_rsd_link'] == "1") {
	remove_action('wp_head', 'rsd_link');
}

/* Remove Shortlink
/***********************************************************************/
if(!empty($lcrc_options['remove_shortlink']) && $lcrc_options['remove_shortlink'] == "1") {
	remove_action('wp_head', 'wp_shortlink_wp_head');
	remove_action ('template_redirect', 'wp_shortlink_header', 11, 0);
}

/* Disable RSS Feeds
/***********************************************************************/
if(!empty($lcrc_options['disable_rss_feeds']) && $lcrc_options['disable_rss_feeds'] == "1") {
	add_action('template_redirect', 'lcrc_disable_rss_feeds', 1);
}

function lcrc_disable_rss_feeds() {
	if(!is_feed() || is_404()) {
		return;
	}
	
	global $wp_rewrite;
	global $wp_query;

	//check for GET feed query variable firet and redirect
	if(isset($_GET['feed'])) {
		wp_redirect(esc_url_raw(remove_query_arg('feed')), 301);
		exit;
	}

	//unset wp_query feed variable
	if(get_query_var('feed') !== 'old') {
		set_query_var('feed', '');
	}
		
	//let Wordpress redirect to the proper URL
	redirect_canonical();

	//redirect failed, display error message
	wp_die(sprintf(__("No feed available, please visit the <a href='%s'>homepage</a>!"), esc_url(home_url('/'))));
}

/* Remove RSS Feed Links
/***********************************************************************/
if(!empty($lcrc_options['remove_feed_links']) && $lcrc_options['remove_feed_links'] == "1") {
	remove_action('wp_head', 'feed_links', 2);
	remove_action('wp_head', 'feed_links_extra', 3);
}

/* Disable Self Pingbacks
/***********************************************************************/
if(!empty($lcrc_options['disable_self_pingbacks']) && $lcrc_options['disable_self_pingbacks'] == "1") {
	add_action('pre_ping', 'lcrc_disable_self_pingbacks');
}

function lcrc_disable_self_pingbacks(&$links) {
	$home = get_option('home');
	foreach($links as $l => $link) {
		if(strpos($link, $home) === 0) {
			unset($links[$l]);
		}
	}
}

/* Disable REST API
/***********************************************************************/
if(!empty($lcrc_options['disable_rest_api'])) {
	add_filter('rest_authentication_errors', 'lcrc_rest_authentication_errors', 20);
}

function lcrc_rest_authentication_errors($result) {
	if(!empty($result)) {
		return $result;
	}
	else{
		global $lcrc_options;
		$disabled = false;

		if($lcrc_options['disable_rest_api'] == 'disable_non_admins' && !current_user_can('manage_options')) {
			$disabled = true;
		}
		elseif($lcrc_options['disable_rest_api'] == 'disable_logged_out' && !is_user_logged_in()) {
			$disabled = true;
		}
	}
	if($disabled) {
		return new WP_Error('rest_authentication_error', __('Sorry, you do not have permission to make REST API requests.', 'labinator-cleaner-reset-center'), array('status' => 401));
	}
	return $result;
}

/* Remove REST API Links
/***********************************************************************/
if(!empty($lcrc_options['remove_rest_api_links']) && $lcrc_options['remove_rest_api_links'] == "1") {
	remove_action('xmlrpc_rsd_apis', 'rest_output_rsd');
	remove_action('wp_head', 'rest_output_link_wp_head');
	remove_action('template_redirect', 'rest_output_link_header', 11, 0);
}

/* Disable Google Maps
/***********************************************************************/
if(!empty($lcrc_options['disable_google_maps']) && $lcrc_options['disable_google_maps'] == "1") {
	add_action('wp_loaded', 'lcrc_disable_google_maps');
}

function lcrc_disable_google_maps() {
	ob_start('lcrc_disable_google_maps_regex');
}

function lcrc_disable_google_maps_regex($html) {
	$html = preg_replace('/<script[^<>]*\/\/maps.(googleapis|google|gstatic).com\/[^<>]*><\/script>/i', '', $html);
	return $html;
}

/* Disable Google Fonts
/***********************************************************************/
if(!empty($lcrc_options['disable_google_fonts']) && $lcrc_options['disable_google_fonts'] == "1") {
	add_action('wp_loaded', 'lcrc_disable_google_fonts');
}

function lcrc_disable_google_fonts() {
	ob_start('lcrc_disable_google_fonts_regex');
}

function lcrc_disable_google_fonts_regex($html) {
	$html = preg_replace('/<link[^<>]*\/\/fonts\.(googleapis|google|gstatic)\.com[^<>]*>/i', '', $html);
	return $html;
}

/* Disable Password Strength Meter
/***********************************************************************/
if(!empty($lcrc_options['disable_password_strength_meter']) && $lcrc_options['disable_password_strength_meter'] == "1") {
	add_action('wp_print_scripts', 'lcrc_disable_password_strength_meter', 100);
}

function lcrc_disable_password_strength_meter() {
	global $wp;

	$wp_check = isset($wp->query_vars['lost-password']) || (isset($_GET['action']) && $_GET['action'] === 'lostpassword') || is_page('lost_password');

	$wc_check = (class_exists('WooCommerce') && (is_account_page() || is_checkout()));

	if(!$wp_check && !$wc_check) {
		if(wp_script_is('zxcvbn-async', 'enqueued')) {
			wp_dequeue_script('zxcvbn-async');
		}

		if(wp_script_is('password-strength-meter', 'enqueued')) {
			wp_dequeue_script('password-strength-meter');
		}

		if(wp_script_is('wc-password-strength-meter', 'enqueued')) {
			wp_dequeue_script('wc-password-strength-meter');
		}
	}
}

/* Disable Comments
/***********************************************************************/
if(!empty($lcrc_options['disable_comments']) && $lcrc_options['disable_comments'] == "1") {

	//Disable Built-in Recent Comments Widget
	add_action('widgets_init', 'lcrc_disable_recent_comments_widget');

	//Check for XML-RPC
	if(empty($lcrc_options['disable_xmlrpc'])) {
		add_filter('wp_headers', 'lcrc_remove_x_pingback');
	}

	//Check for Feed Links
	if(empty($lcrc_options['remove_feed_links'])) {
		remove_action('wp_head', 'feed_links_extra', 3);
	}
	
	//Disable Comment Feed Requests
	add_action('template_redirect', 'lcrc_disable_comment_feed_requests', 9);

	//Remove Comment Links from the Admin Bar
	add_action('template_redirect', 'lcrc_remove_admin_bar_comment_links'); //front end
	add_action('admin_init', 'lcrc_remove_admin_bar_comment_links'); //admin

	//Finish Disabling Comments
	add_action('wp_loaded', 'lcrc_wp_loaded_disable_comments');
}

//Disable Recent Comments Widget
function lcrc_disable_recent_comments_widget() {
	unregister_widget('WP_Widget_Recent_Comments');
	add_filter('show_recent_comments_widget_style', '__return_false');
}

//Disable Comment Feed Requests
function lcrc_disable_comment_feed_requests() {
	if(is_comment_feed()) {
		wp_die(__('Comments are disabled.', 'labinator-cleaner-reset-center'), '', array('response' => 403));
	}
}

//Remove Comment Links from the Admin Bar
function lcrc_remove_admin_bar_comment_links() {
	if(is_admin_bar_showing()) {
		remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
		if(is_multisite()) {
			add_action('admin_bar_menu', 'lcrc_remove_network_admin_bar_comment_links', 500);
		}
	}
}

//Remove Comment Links from the Network Admin Bar
function lcrc_remove_network_admin_bar_comment_links($wp_admin_bar) {
	if(!function_exists('is_plugin_active_for_network')) {
	    require_once(ABSPATH . '/wp-admin/includes/plugin.php');
	}
	if(is_user_logged_in()) {

		//Remove for All Sites
		foreach($wp_admin_bar->user->blogs as $blog) {
			$wp_admin_bar->remove_menu('blog-' . $blog->userblog_id . '-c');
		}
	}
	else {
		
		//Remove for Current Site
		$wp_admin_bar->remove_menu('blog-' . get_current_blog_id() . '-c');
	}
}

//Finish Disabling Comments
function lcrc_wp_loaded_disable_comments() {

	//Remove Comment Support from All Post Types
	$post_types = get_post_types(array('public' => true), 'names');
	if(!empty($post_types)) {
		foreach($post_types as $post_type) {
			if(post_type_supports($post_type, 'comments')) {
				remove_post_type_support($post_type, 'comments');
				remove_post_type_support($post_type, 'trackbacks');
			}
		}
	}

	//Close Comment Filters
	add_filter('comments_array', function() { return array(); }, 20, 2);
	add_filter('comments_open', function() { return false; }, 20, 2);
	add_filter('pings_open', function() { return false; }, 20, 2);

	if(is_admin()) {

		//Remove Menu Links + Disable Admin Pages 
		add_action('admin_menu', 'lcrc_admin_menu_remove_comments', 9999);
		
		//Hide Comments from Dashboard
		add_action('admin_print_styles-index.php', 'lcrc_hide_dashboard_comments_css');

		//Hide Comments from Profile
		add_action('admin_print_styles-profile.php', 'lcrc_hide_profile_comments_css');
		
		//Remove Recent Comments Meta
		add_action('wp_dashboard_setup', 'lcrc_remove_recent_comments_meta');
		
		//Disable Pingback Flag
		add_filter('pre_option_default_pingback_flag', '__return_zero');
	}
	else {

		//Replace Comments Template with a Blank One
		add_filter('comments_template', 'lcrc_blank_comments_template', 20);
		
		//Remove Comment Reply Script
		wp_deregister_script('comment-reply');
		
		//Disable the Comments Feed Link
		add_filter('feed_links_show_comments_feed', '__return_false');
	}
}

//Remove Menu Links + Disable Admin Pages 
function lcrc_admin_menu_remove_comments() {

	global $pagenow;

	//Remove Comment + Discussion Menu Links
	remove_menu_page('edit-comments.php');
	remove_submenu_page('options-general.php', 'options-discussion.php');

	//Disable Comments Pages
	if($pagenow == 'comment.php' || $pagenow == 'edit-comments.php') {
		wp_die(__('Comments are disabled.', 'labinator-cleaner-reset-center'), '', array('response' => 403));
	}

	//Disable Discussion Page
	if($pagenow == 'options-discussion.php') {
		wp_die(__('Comments are disabled.', 'labinator-cleaner-reset-center'), '', array('response' => 403));
	}
}

//Hide Comments from Dashboard
function lcrc_hide_dashboard_comments_css(){
	echo "<style>
		#dashboard_right_now .comment-count, #dashboard_right_now .comment-mod-count, #latest-comments, #welcome-panel .welcome-comments {
			display: none !important;
		}
	</style>";
}

//Hide Comments from Profile
function lcrc_hide_profile_comments_css(){
	echo "<style>
		.user-comment-shortcuts-wrap {
			display: none !important;
		}
	</style>";
}

//Remove Recent Comments Meta Box
function lcrc_remove_recent_comments_meta(){
	remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
}

//Return Blank Comments Template
function lcrc_blank_comments_template() {
	return dirname(__FILE__) . '/comments-template.php';
}

/* Remove Comment URLs
/***********************************************************************/
if(!empty($lcrc_options['remove_comment_urls']) && $lcrc_options['remove_comment_urls'] == "1") {
	add_filter('get_comment_author_link', 'lcrc_remove_comment_author_link', 10, 3);
	add_filter('get_comment_author_url', 'lcrc_remove_comment_author_url');
	add_filter('comment_form_default_fields', 'lcrc_remove_website_field', 9999);
}

function lcrc_remove_comment_author_link($return, $author, $comment_ID) {
    return $author;
}

function lcrc_remove_comment_author_url() {
    return false;
}

function lcrc_remove_website_field($fields) {
   unset($fields['url']);
   return $fields;
}

/* Disable Dashicons
/***********************************************************************/
if(!empty($lcrc_options['disable_dashicons']) && $lcrc_options['disable_dashicons'] == "1") {
	add_action('wp_enqueue_scripts', 'lcrc_disable_dashicons');
}

function lcrc_disable_dashicons() {
	if(!is_user_logged_in()) {
		wp_dequeue_style('dashicons');
	    wp_deregister_style('dashicons');
	}
}

/* Disable WooCommerce Scripts
/***********************************************************************/
if(!empty($lcrc_options['disable_woocommerce_scripts']) && $lcrc_options['disable_woocommerce_scripts'] == "1") {
	add_action('wp_enqueue_scripts', 'lcrc_disable_woocommerce_scripts', 99);
}

function lcrc_disable_woocommerce_scripts() {
	if(function_exists('is_woocommerce')) {
		if(!is_woocommerce() && !is_cart() && !is_checkout() && !is_account_page() && !is_product() && !is_product_category() && !is_shop()) {
			global $lcrc_options;
			
			//Dequeue WooCommerce Styles
			wp_dequeue_style('woocommerce-general');
			wp_dequeue_style('woocommerce-layout');
			wp_dequeue_style('woocommerce-smallscreen');
			wp_dequeue_style('woocommerce_frontend_styles');
			wp_dequeue_style('woocommerce_fancybox_styles');
			wp_dequeue_style('woocommerce_chosen_styles');
			wp_dequeue_style('woocommerce_prettyPhoto_css');
			//Dequeue WooCommerce Scripts
			wp_dequeue_script('wc_price_slider');
			wp_dequeue_script('wc-single-product');
			wp_dequeue_script('wc-add-to-cart');
			wp_dequeue_script('wc-checkout');
			wp_dequeue_script('wc-add-to-cart-variation');
			wp_dequeue_script('wc-single-product');
			wp_dequeue_script('wc-cart');
			wp_dequeue_script('wc-chosen');
			wp_dequeue_script('woocommerce');
			wp_dequeue_script('prettyPhoto');
			wp_dequeue_script('prettyPhoto-init');
			wp_dequeue_script('jquery-blockui');
			wp_dequeue_script('jquery-placeholder');
			wp_dequeue_script('fancybox');
			wp_dequeue_script('jqueryui');

			if(empty($lcrc_options['disable_woocommerce_cart_fragmentation']) || $lcrc_options['disable_woocommerce_cart_fragmentation'] == "0") {
				wp_dequeue_script('wc-cart-fragments');
			}
		}
	}
}

/* Disable WooCommerce Cart Fragmentation
/***********************************************************************/
if(!empty($lcrc_options['disable_woocommerce_cart_fragmentation']) && $lcrc_options['disable_woocommerce_cart_fragmentation'] == "1") {
	add_action('wp_enqueue_scripts', 'lcrc_disable_woocommerce_cart_fragmentation', 99);
}

function lcrc_disable_woocommerce_cart_fragmentation() {
	if(function_exists('is_woocommerce')) {
		wp_dequeue_script('wc-cart-fragments');
	}
}

/* Disable WooCommerce Status Meta Box
/***********************************************************************/
if(!empty($lcrc_options['disable_woocommerce_status']) && $lcrc_options['disable_woocommerce_status'] == "1") {
	add_action('wp_dashboard_setup', 'lcrc_disable_woocommerce_status');
}

function lcrc_disable_woocommerce_status() {
	remove_meta_box('woocommerce_dashboard_status', 'dashboard', 'normal');
}

/* Disable WooCommerce Widgets
/***********************************************************************/
if(!empty($lcrc_options['disable_woocommerce_widgets']) && $lcrc_options['disable_woocommerce_widgets'] == "1") {
	add_action('widgets_init', 'lcrc_disable_woocommerce_widgets', 99);
}
function lcrc_disable_woocommerce_widgets() {
	global $lcrc_options;

	unregister_widget('WC_Widget_Products');
	unregister_widget('WC_Widget_Product_Categories');
	unregister_widget('WC_Widget_Product_Tag_Cloud');
	unregister_widget('WC_Widget_Cart');
	unregister_widget('WC_Widget_Layered_Nav');
	unregister_widget('WC_Widget_Layered_Nav_Filters');
	unregister_widget('WC_Widget_Price_Filter');
	unregister_widget('WC_Widget_Product_Search');
	unregister_widget('WC_Widget_Recently_Viewed');

	if(empty($lcrc_options['disable_woocommerce_reviews']) || $lcrc_options['disable_woocommerce_reviews'] == "0") {
		unregister_widget('WC_Widget_Recent_Reviews');
		unregister_widget('WC_Widget_Top_Rated_Products');
		unregister_widget('WC_Widget_Rating_Filter');
	}
}

if(!empty($lcrc_options['disable_heartbeat'])) {
	add_action('init', 'lcrc_disable_heartbeat', 1);
}
if(!empty($lcrc_options['heartbeat_frequency'])) {
	add_filter('heartbeat_settings', 'lcrc_heartbeat_frequency');
}

/* Limit Post Revisions
/***********************************************************************/
if(!empty($lcrc_options['limit_post_revisions'])) {
	if(defined('WP_POST_REVISIONS')) {
		add_action('admin_notices', 'lcrc_admin_notice_post_revisions');
	}
	define('WP_POST_REVISIONS', $lcrc_options['limit_post_revisions']);
}

function lcrc_admin_notice_post_revisions() {
	echo "<div class='notice notice-error'>";
		echo "<p>";
			echo "<strong>" . __('Labinator Warning', 'labinator-cleaner-reset-center') . ":</strong> ";
			echo __('WP_POST_REVISIONS is already enabled somewhere else on your site. We suggest only enabling this feature in one place.', 'labinator-cleaner-reset-center');
		echo "</p>";
	echo "</div>";
}

/* Autosave Interval
/***********************************************************************/
if(!empty($lcrc_options['autosave_interval'])) {
	if(defined('AUTOSAVE_INTERVAL')) {
		add_action('admin_notices', 'lcrc_admin_notice_autosave_interval');
	}
	define('AUTOSAVE_INTERVAL', $lcrc_options['autosave_interval']);
}

function lcrc_admin_notice_autosave_interval() {
	echo "<div class='notice notice-error'>";
		echo "<p>";
			echo "<strong>" . __('Labinator Warning', 'labinator-cleaner-reset-center') . ":</strong> ";
			echo __('AUTOSAVE_INTERVAL is already enabled somewhere else on your site. We suggest only enabling this feature in one place.', 'labinator-cleaner-reset-center');
		echo "</p>";
	echo "</div>";
}



/* Disable Emojis
/***********************************************************************/
function lcrc_disable_emojis() {
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_styles', 'print_emoji_styles');	
	remove_filter('the_content_feed', 'wp_staticize_emoji');
	remove_filter('comment_text_rss', 'wp_staticize_emoji');	
	remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
	add_filter('tiny_mce_plugins', 'lcrc_disable_emojis_tinymce');
	add_filter('wp_resource_hints', 'lcrc_disable_emojis_dns_prefetch', 10, 2);
	add_filter('emoji_svg_url', '__return_false');
}

function lcrc_disable_emojis_tinymce($plugins) {
	if(is_array($plugins)) {
		return array_diff($plugins, array('wpemoji'));
	} else {
		return array();
	}
}

function lcrc_disable_emojis_dns_prefetch( $urls, $relation_type ) {
	if('dns-prefetch' == $relation_type) {
		$emoji_svg_url = apply_filters('emoji_svg_url', 'https://s.w.org/images/core/emoji/2.2.1/svg/');
		$urls = array_diff($urls, array($emoji_svg_url));
	}
	return $urls;
}

/* Disable Embeds
/***********************************************************************/
function lcrc_disable_embeds() {
	global $wp;
	$wp->public_query_vars = array_diff($wp->public_query_vars, array('embed',));
	remove_action( 'rest_api_init', 'wp_oembed_register_route' );
	add_filter( 'embed_oembed_discover', '__return_false' );
	remove_filter( 'oembed_dataparse', 'wp_filter_oembed_result', 10 );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	add_filter( 'tiny_mce_plugins', 'lcrc_disable_embeds_tiny_mce_plugin' );
	add_filter( 'rewrite_rules_array', 'lcrc_disable_embeds_rewrites' );
	remove_filter( 'pre_oembed_result', 'wp_filter_pre_oembed_result', 10 );
}

function lcrc_disable_embeds_tiny_mce_plugin($plugins) {
	return array_diff($plugins, array('wpembed'));
}

function lcrc_disable_embeds_rewrites($rules) {
	foreach($rules as $rule => $rewrite) {
		if(false !== strpos($rewrite, 'embed=true')) {
			unset($rules[$rule]);
		}
	}
	return $rules;
}

/* Remove Query Strings
/***********************************************************************/
function lcrc_remove_query_strings() {
	if(!is_admin()) {
		add_filter('script_loader_src', 'lcrc_remove_query_strings_split', 15);
		add_filter('style_loader_src', 'lcrc_remove_query_strings_split', 15);
	}
}

function lcrc_remove_query_strings_split($src){
	$output = preg_split("/(&ver|\?ver)/", $src);
	return $output[0];
}

/* Remove jQuery Migrate
/***********************************************************************/
function lcrc_remove_jquery_migrate(&$scripts) {
    if(!is_admin()) {
        $scripts->remove('jquery');
        $scripts->add('jquery', false, array( 'jquery-core' ), '1.12.4');
    }
}

/* Hide WordPress Version
/***********************************************************************/
function lcrc_hide_wp_version() {
	return '';
}

/* Disable Heartbeat
/***********************************************************************/
function lcrc_disable_heartbeat() {
	global $lcrc_options;
	if(!empty($lcrc_options['disable_heartbeat'])) {
		if($lcrc_options['disable_heartbeat'] == 'disable_everywhere') {
			wp_deregister_script('heartbeat');
		}
		elseif($lcrc_options['disable_heartbeat'] == 'allow_posts') {
			global $pagenow;
			if($pagenow != 'post.php' && $pagenow != 'post-new.php') {
				wp_deregister_script('heartbeat');
			}
		}
	}
}

/* Heartbeat Frequency
/***********************************************************************/
function lcrc_heartbeat_frequency($settings) {
	global $lcrc_options;
	if(!empty($lcrc_options['heartbeat_frequency'])) {
		$settings['interval'] = $lcrc_options['heartbeat_frequency'];
	}
	return $settings;
}

/* Change Login URL
/***********************************************************************/
$lcrc_wp_login = false;

if(!empty($lcrc_options['login_url']) && !defined('WP_CLI')) {
	add_action('plugins_loaded', 'lcrc_plugins_loaded', 2);
	add_action('wp_loaded', 'lcrc_wp_loaded');
	add_action('setup_theme', 'lcrc_disable_customize_php', 1);
	add_filter('site_url', 'lcrc_site_url', 10, 4);
	add_filter('network_site_url', 'lcrc_network_site_url', 10, 3);
	add_filter('wp_redirect', 'lcrc_wp_redirect', 10, 2);
	add_filter('site_option_welcome_email', 'lcrc_welcome_email');
	add_filter('admin_url', 'lcrc_admin_url');
	remove_action('template_redirect', 'wp_redirect_admin_locations', 1000);
}

function lcrc_site_url($url, $path, $scheme, $blog_id) {
	return lcrc_filter_wp_login($url, $scheme);
}

function lcrc_network_site_url($url, $path, $scheme) {
	return lcrc_filter_wp_login($url, $scheme);
}

function lcrc_wp_redirect($location, $status) {
	return lcrc_filter_wp_login($location);
}

function lcrc_filter_wp_login($url, $scheme = null) {

	//wp-login.php Being Requested
	if(strpos($url, 'wp-login.php') !== false) {

		//Set HTTPS Scheme if SSL
		if(is_ssl()) {
			$scheme = 'https';
		}

		//Check for Query String and Craft New Login URL
		$query_string = explode('?', $url);
		if(isset($query_string[1])) {
			parse_str($query_string[1], $query_string);
			$url = add_query_arg($query_string, lcrc_login_url($scheme));
		} 
		else {
			$url = lcrc_login_url($scheme);
		}
	}

	//Return Finished Login URL
	return $url;
}

function lcrc_login_url($scheme = null) {

	//Return Full New Login URL Based on Permalink Structure
	if(get_option('permalink_structure')) {
		return lcrc_trailingslashit(home_url('/', $scheme) . lcrc_login_slug());
	} 
	else {
		return home_url('/', $scheme) . '?' . lcrc_login_slug();
	}
}

function lcrc_trailingslashit($string) {

	//Check for Permalink Trailing Slash and Add to String
	if((substr(get_option('permalink_structure'), -1, 1)) === '/') {
		return trailingslashit($string);
	}
	else {
		return untrailingslashit($string);
	}
}

function lcrc_login_slug() {

	//Declare Global Variable
	global $lcrc_options;

	//Return Login URL Slug if Available
	if(!empty($lcrc_options['login_url'])) {
		return $lcrc_options['login_url'];
	} 
}

function lcrc_plugins_loaded() {

	//Declare Global Variables
	global $pagenow;
	global $lcrc_wp_login;

	//Parse Requested URI
	$URI = parse_url($_SERVER['REQUEST_URI']);
	$path = untrailingslashit($URI['path']);
	$slug = lcrc_login_slug();

	//Non Admin wp-login.php URL
	if(!is_admin() && (strpos(rawurldecode($_SERVER['REQUEST_URI']), 'wp-login.php') !== false || $path === site_url('wp-login', 'relative'))) {

		//Set Flag
		$lcrc_wp_login = true;

		//Prevent Redirect to Hidden Login
		$_SERVER['REQUEST_URI'] = lcrc_trailingslashit('/' . str_repeat('-/', 10));
		$pagenow = 'index.php';
	} 
	//Hidden Login URL
	elseif($path === home_url($slug, 'relative') || (!get_option('permalink_structure') && isset($_GET[$slug]) && empty($_GET[$slug]))) {
		
		//Override Current Page w/ wp-login.php
		$pagenow = 'wp-login.php';
	}
}

function lcrc_wp_loaded() {

	//Declare Global Variables
	global $pagenow;
	global $lcrc_wp_login;

	//Parse Requested URI
	$URI = parse_url($_SERVER['REQUEST_URI']);

	//Disable Normal WP-Admin
	if(is_admin() && !is_user_logged_in() && !defined('DOING_AJAX') && $pagenow !== 'admin-post.php' && (isset($_GET) && empty($_GET['adminhash']) && empty($_GET['newuseremail']))) {
        wp_die(__('This has been disabled.', 'labinator-cleaner-reset-center'), 403);
	}

	//Requesting Hidden Login Form - Path Mismatch
	if($pagenow === 'wp-login.php' && $URI['path'] !== lcrc_trailingslashit($URI['path']) && get_option('permalink_structure')) {

		//Local Redirect to Hidden Login URL
		$URL = lcrc_trailingslashit(lcrc_login_url()) . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
		wp_safe_redirect($URL);
		die();
	}
	//Requesting wp-login.php Directly, Disabled
	elseif($lcrc_wp_login) {
		wp_die(__('This has been disabled.', 'labinator-cleaner-reset-center'), 403);
	} 
	//Requesting Hidden Login Form
	elseif($pagenow === 'wp-login.php') {

		//Declare Global Variables
		global $error, $interim_login, $action, $user_login;
		
		//User Already Logged In
		if(is_user_logged_in() && !isset($_REQUEST['action'])) {
			wp_safe_redirect(admin_url());
			die();
		}

		//Include Login Form
		@require_once ABSPATH . 'wp-login.php';
		die();
	}
}

function lcrc_disable_customize_php() {

	//Declare Global Variable
	global $pagenow;

	//Disable customize.php from Redirecting to Login URL
	if(!is_user_logged_in() && $pagenow === 'customize.php') {
		wp_die(__('This has been disabled.', 'labinator-cleaner-reset-center'), 403);
	}
}

function lcrc_welcome_email($value) {

	//Declare Global Variable
	global $lcrc_options;

	//Check for Custom Login URL and Replace
	if(!empty($lcrc_options['login_url'])) {
		$value = str_replace(array('wp-login.php', 'wp-admin'), trailingslashit($lcrc_options['login_url']), $value);
	}

	return $value;
}

function lcrc_admin_url($url) {

	//Check for Multisite Admin
	if(is_multisite() && ms_is_switched() && is_admin()) {

		global $current_blog;

		//Get Current Switched Blog
		$switched_blog_id = get_current_blog_id();

		if($switched_blog_id != $current_blog->blog_id) {

			$lcrc_blog_options = get_blog_option($switched_blog_id, 'lcrc_options');

			//Swap Custom Login URL Only with Base /wp-admin/ Links
			if(!empty($lcrc_blog_options['login_url'])) {
				$url = preg_replace('/\/wp-admin\/$/', '/' . $lcrc_blog_options['login_url'] . '/', $url);
			} 
		}
	}

	return $url;
}

