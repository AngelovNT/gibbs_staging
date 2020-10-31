<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Scripts Class
 *
 * Handles adding scripts functionality to the admin pages
 * as well as the front pages.
 *
 * @package Labinator Cleaner & Reset Center
 * @since   1.0.0
 */
class Lab_Arc_Scripts {

	/**
	 * Constructor
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function __construct() {

	}

	/**
	 * Adding styles for admin side
	 *
	 * @package Labinator Cleaner & Reset Center
	 *
	 * @param $hook_suffix
	 *
	 * @since   1.0.0
	 */
	public function lab_arc_admin_styles( $hook_suffix ) {

		$hook_suffix_arr = array(
			'toplevel_page_lab_arc',
			'labinator-cleaner-center_page_lab_arc_bulk_del_op',
			'labinator-cleaner-center_page_lab_arc_adv_db_reset',
			'labinator-cleaner-center_page_lab_arc_quick_config',
			'labinator-cleaner-center_page_lab_arc_add_blnk_content',
            'labinator-cleaner-center_page_lab_arc_add_speed_optimizer',
		);

		if ( in_array( $hook_suffix, $hook_suffix_arr ) ) {

			// Add css for Database cleaner page
			wp_register_style( 'lab-arc-admin-semantic-style', LAB_ARC_ADMIN_URL . '/css/semantic.min.css', array(), LAB_ARC_PLUGIN_VERSION );
			wp_enqueue_style( 'lab-arc-admin-semantic-style' );

			// Add css for Database cleaner page
			wp_register_style( 'lab-arc-admin-style', LAB_ARC_ADMIN_URL . '/css/lab-arc-admin-style.min.css', array(), LAB_ARC_PLUGIN_VERSION );
			wp_enqueue_style( 'lab-arc-admin-style' );

            wp_register_style( 'custom-style', LAB_ARC_ADMIN_URL . '/css/custom.css', array(), LAB_ARC_PLUGIN_VERSION );
            wp_enqueue_style( 'custom-style' );
		}
	}

	/**
	 * Adding scripts for admin side
	 *
	 * @package Labinator Cleaner & Reset Center
	 *
	 * @param $hook_suffix
	 *
	 * @since   1.0.0
	 */
	public function lab_arc_admin_scripts( $hook_suffix ) {

		$is_res_success    = isset( $_GET['lab_arc_res_success'] ) ? remove_query_arg( 'lab_arc_res_success' ) : '';
		$is_cnfg_success   = isset( $_GET['lab_arc_cnfg_success'] ) ? remove_query_arg( 'lab_arc_cnfg_success' ) : '';
		$blnk_data_success = isset( $_GET['lab_arc_blnk_data_success'] ) ? remove_query_arg( 'lab_arc_blnk_data_success' ) : '';

		$hook_suffix_arr = array(
			'toplevel_page_lab_arc',
			'labinator-cleaner-center_page_lab_arc_bulk_del_op',
			'labinator-cleaner-center_page_lab_arc_adv_db_reset',
			'labinator-cleaner-center_page_lab_arc_quick_config',
			'labinator-cleaner-center_page_lab_arc_add_blnk_content',
		);

		if ( in_array( $hook_suffix, $hook_suffix_arr ) ) {

			// Add js for Database cleaner page
			wp_register_script( 'lab-arc-admin-semantic-script', LAB_ARC_ADMIN_URL . '/js/semantic.min.js', array(
				'jquery',
			), LAB_ARC_PLUGIN_VERSION );
			wp_enqueue_script( 'lab-arc-admin-semantic-script' );

			// Add js for Database cleaner page
			wp_register_script( 'lab-arc-admin-script', LAB_ARC_ADMIN_URL . '/js/lab-arc-admin-script.min.js', array(
				'jquery',
			), LAB_ARC_PLUGIN_VERSION );
			wp_enqueue_script( 'lab-arc-admin-script' );
			// Localize script
			wp_localize_script( 'lab-arc-admin-script', 'LabARC', array(
				'ajaxurl'           => admin_url( 'admin-ajax.php', ( is_ssl() ? 'https' : 'http' ) ),
				'cleaning'          => __( 'Cleaning...', 'labinator-cleaner-reset-center' ),
				'deleting'          => __( 'Deleting...', 'labinator-cleaner-reset-center' ),
				'clean'             => __( 'Clean', 'labinator-cleaner-reset-center' ),
				'clean_all'         => __( 'Clean All', 'labinator-cleaner-reset-center' ),
				'not_apply'         => __( 'N/A', 'labinator-cleaner-reset-center' ),
				'page_load_warning' => __( 'Cleaning is in progress. Do you want to cancel the process?', 'labinator-cleaner-reset-center' ),
				'is_res_success'    => $is_res_success,
				'is_cnfg_success'   => $is_cnfg_success,
				'blnk_data_success' => $blnk_data_success,
			) );

		}
	}

	/**
	 * Adding Hooks for adding script and styles
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function add_hooks() {

		// Add styles for menu page
		add_action( 'admin_enqueue_scripts', array(
			$this,
			'lab_arc_admin_styles',
		) );

		// Add scripts for menu page
		add_action( 'admin_enqueue_scripts', array(
			$this,
			'lab_arc_admin_scripts',
		) );
	}
}

