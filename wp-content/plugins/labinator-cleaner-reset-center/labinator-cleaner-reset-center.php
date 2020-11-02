<?php
/**
 * Plugin Name: Labinator Cleaner & Reset Center
 * Plugin URI: https://labinator.com/wordpress-marketplace/plugins/cleaner-reset-center/
 * Description: Allows you to clean, optimize, and reset your WordPress website.
 * Version: 2.0.1
 * Requires at least: 5.5.1
 * Requires PHP: 7.2
 * Author: Labinator
 * Author URI: https://labinator.com/
 * Text Domain: labinator-cleaner-reset-center
 * Domain Path: /languages/
 * License: GNU General Public License v3.0
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Basic plugin definitions
 *
 * @package Labinator Cleaner & Reset Center
 * @since   1.0.0
 */
if ( ! defined( 'LAB_ARC_PLUGIN_VERSION' ) ) {
	define( 'LAB_ARC_PLUGIN_VERSION', '2.0.1' ); // Plugin version number

}
if ( ! defined( 'LAB_ARC_DIR' ) ) {
	define( 'LAB_ARC_DIR', dirname( __FILE__ ) ); // Plugin dir

}
if ( ! defined( 'LAB_ARC_PARTIALS_DIR' ) ) {
	define( 'LAB_ARC_PARTIALS_DIR', LAB_ARC_DIR . '/partials' ); // Plugin dir

}
if ( ! defined( 'LAB_ARC_URL' ) ) {
	define( 'LAB_ARC_URL', plugin_dir_url( __FILE__ ) ); // Plugin url

}
if ( ! defined( 'LAB_ARC_ADMIN' ) ) {
	define( 'LAB_ARC_ADMIN', LAB_ARC_DIR . '/admin' ); // Plugin admin dir

}
if ( ! defined( 'LAB_ARC_ADMIN_URL' ) ) {
	define( 'LAB_ARC_ADMIN_URL', LAB_ARC_URL . 'admin' ); // Plugin admin dir

}
if ( ! defined( 'LAB_ARC_ADMIN_PARTIALS_DIR' ) ) {
	define( 'LAB_ARC_ADMIN_PARTIALS_DIR', LAB_ARC_ADMIN . '/partials' ); // Plugin admin dir

}
if ( ! defined( 'LAB_ARC_ADMIN_IMG_URL' ) ) {
	define( 'LAB_ARC_ADMIN_IMG_URL', LAB_ARC_URL . 'admin/images' ); // Plugin image url

}
if ( ! defined( 'LAB_ARC_PLUGIN_BASENAME' ) ) {
	define( 'LAB_ARC_PLUGIN_BASENAME', basename( LAB_ARC_DIR ) ); // Plugin base name

}

/**
 * What to do when the plugin is being deactivated
 *
 * @since 1.0.0
 *
 * @package Labinator Cleaner & Reset Center
 * @param boolean $network_wide
 * @return void
 */
function plugin_activation( $network_wide ) {
	global $lab_arc_model;
	if ( is_multisite() && $network_wide ) {
		$ms_sites = $lab_arc_model->lab_arc_get_sites();

		if ( 0 < sizeof( $ms_sites ) ) {
			foreach ( $ms_sites as $ms_site ) {
				switch_to_blog( $lab_arc_model->lab_arc_get_site_blog_id( $ms_site ) );
				lab_arc_install();
				restore_current_blog();
			}
		}
	} else {
		lab_arc_install();
	}
}

/**
 * Activation Hook
 *
 * Register plugin activation hook.
 *
 * @package Labinator Cleaner & Reset Center
 * @since   1.0.0
 */
register_activation_hook( __FILE__, 'lab_arc_install' );

/**
 * Plugin Setup (On Activation)
 *
 * Does the initial setup,
 * tests the default values for the plugin options.
 *
 * @package Labinator Cleaner & Reset Center
 * @since   1.0.0
 */
function lab_arc_install() {

}

/**
 * What to do when the plugin is being activated
 *
 * @since 1.0.0
 *
 * @package Labinator Cleaner & Reset Center
 * @param boolean $network_wide
 * @return void
 */
function plugin_deactivation( $network_wide ) {
	global $lab_arc_model;
	if ( is_multisite() && $network_wide ) {
		$ms_sites = $lab_arc_model->lab_arc_get_sites();

		if ( 0 < sizeof( $ms_sites ) ) {
			foreach ( $ms_sites as $ms_site ) {
				switch_to_blog( $lab_arc_model->lab_arc_get_site_blog_id( $ms_site ) );
				lab_arc_uninstall();
				restore_current_blog();
			}
		}
	} else {
		lab_arc_uninstall();
	}
}

/**
 * Perform plugin deactivation tasks
 *
 * @since 1.0.0
 *
 * @package Labinator Cleaner & Reset Center
 * @return void
 */
register_deactivation_hook( __FILE__, 'lab_arc_uninstall' );
function lab_arc_uninstall() {
}

/**
 * Load Text Domain
 *
 * This gets the plugin ready for translation.
 *
 * @package Labinator Cleaner & Reset Center
 * @since   1.0.0
 */
function lab_arc_load_text_domain() {

	// Set filter for plugin's languages directory
	$lab_arc_lang_dir = dirname( plugin_basename( __FILE__ ) ) . '/languages/';
	$lab_arc_lang_dir = apply_filters( 'lab_crc_languages_directory', $lab_arc_lang_dir );

	// Traditional WordPress plugin locale filter
	$locale = apply_filters( 'plugin_locale', get_locale(), 'labinator-cleaner-reset-center' );
	$mofile = sprintf( '%1$s-%2$s.mo', 'labinator-cleaner-reset-center', $locale );

	// Setup paths to current locale file
	$mofile_local  = $lab_arc_lang_dir . $mofile;
	$mofile_global = WP_LANG_DIR . '/' . LAB_ARC_PLUGIN_BASENAME . '/' . $mofile;
	if ( file_exists( $mofile_global ) ) {
		load_textdomain( 'labinator-cleaner-reset-center', $mofile_global );
	} elseif ( file_exists( $mofile_local ) ) {
		load_textdomain( 'labinator-cleaner-reset-center', $mofile_local );
	} else {
		load_plugin_textdomain( 'labinator-cleaner-reset-center', false, $lab_arc_lang_dir );
	}
}

// Add action to load plugin
add_action( 'plugins_loaded', 'lab_arc_plugin_loaded' );

/**
 * Load Plugin
 *
 * @package Labinator Cleaner & Reset Center
 * @since   1.0.0
 */
function lab_arc_plugin_loaded() {

	lab_arc_load_text_domain();
}

// Define global variables
global $lab_arc_admin, $lab_arc_model, $lab_arc_scripts;

// Model class handles most of functions of the plugin
require_once( LAB_ARC_PARTIALS_DIR . '/class-lab-arc-model.php' );
$lab_arc_model = new Lab_Arc_Model();

// Script Class to manage all scripts and styles
require_once( LAB_ARC_PARTIALS_DIR . '/class-lab-arc-scripts.php' );
$lab_arc_scripts = new Lab_Arc_Scripts();
$lab_arc_scripts->add_hooks();

// Admin Pages Class for admin side
require_once( LAB_ARC_ADMIN . '/class-lab-arc-admin.php' );
require_once( LAB_ARC_ADMIN . '/settings.php' );
require_once( LAB_ARC_ADMIN . '/functions.php' );
$lab_arc_admin = new Lab_Arc_Admin();
$lab_arc_admin->add_hooks();

