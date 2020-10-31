<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin Class
 *
 * Handles generic Admin functionality and AJAX requests.
 *
 * @package Labinator Cleaner & Reset Center
 * @since   1.0.0
 */
class Lab_Arc_Admin {

	public function __construct() {

		// Declare global variables
		global $lab_arc_model;
		$this->model = $lab_arc_model; // Declare variable

	}

	/**
	 * Handles to add menu on admin side
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_crc_admin_menu() {

		// Add Menu page
		add_menu_page( __( 'Labinator Cleaner Center', 'labinator-cleaner-reset-center' ), __( 'Labinator Cleaner Center', 'labinator-cleaner-reset-center' ), 'manage_options', 'lab_arc', '', LAB_ARC_ADMIN_IMG_URL . '/icon.svg' );

		// Add submenu pages
		add_submenu_page( 'lab_arc', __( 'Labinator Advanced Database Cleaner', 'labinator-cleaner-reset-center' ), __( 'Database Cleaner', 'labinator-cleaner-reset-center' ), 'manage_options', 'lab_arc', array(
			$this,
			'lab_arc_db_cleaner',
		) ); // Add submenu for db cleaner

        add_submenu_page( 'lab_arc', __( 'Labinator Speed Optimizer', 'labinator-cleaner-reset-center' ), __( 'Speed Optimizer', 'labinator-cleaner-reset-center' ), 'manage_options', 'lab_arc_add_speed_optimizer', array(
            $this,
            'lab_arc_add_speed_optimizer',
        ) ); // Add submenu for creating speed optimizer

        add_submenu_page( 'lab_arc', __( 'Labinator Quick Configurations', 'labinator-cleaner-reset-center' ), __( 'Quick Configurations', 'labinator-cleaner-reset-center' ), 'manage_options', 'lab_arc_quick_config', array(
			$this,
			'lab_arc_quick_config',
		) ); // Add submenu for quick configuration

        add_submenu_page( 'lab_arc', __( 'Labinator Blank Content Creator', 'labinator-cleaner-reset-center' ), __( 'Adding Blank Content', 'labinator-cleaner-reset-center' ), 'manage_options', 'lab_arc_add_blnk_content', array(
			$this,
			'lab_arc_add_blnk_content',
		) ); // Add submenu for creating blank content

        add_submenu_page( 'lab_arc', __( 'Labinator Bulk Delete Operations', 'labinator-cleaner-reset-center' ), __( 'Delete Operations', 'labinator-cleaner-reset-center' ), 'manage_options', 'lab_arc_bulk_del_op', array(
			$this,
			'lab_arc_bulk_del_op',
		) ); // Add submenu for bulk delete operations

		add_submenu_page( 'lab_arc', __( 'Labinator Advanced Database Reset', 'labinator-cleaner-reset-center' ), __( 'Database Reset', 'labinator-cleaner-reset-center' ), 'manage_options', 'lab_arc_adv_db_reset', array(
			$this,
			'lab_arc_adv_db_reset',
		) ); // Add submenu for advanced database reset
	}

	/**
	 * Init this plugin
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 * @return void
	 */
	public function lab_arc_init() {
		// include class for WP CLI command
		if ( defined( 'WP_CLI' ) ) {
			require_once( LAB_ARC_PARTIALS_DIR . '/class-lab-arc-command.php' );
			WP_CLI::add_command( 'clean', 'Lab_Arc_Command' );
		}
	}

	/**
	 * Handles to generate HTML form for Database Cleaner page
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_db_cleaner() {

		// Include file for showing our HTML
		include_once( LAB_ARC_ADMIN_PARTIALS_DIR . '/lab-arc-db-cleaner.php' );
	}

	/**
	 * Handles to generate HTML form for Bulk Delete Tasks page
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_bulk_del_op() {

		// Include file for showing our HTML
		include_once( LAB_ARC_ADMIN_PARTIALS_DIR . '/lab-arc-bulk-del-op.php' );
	}

	/**
	 * Handles to generate HTML form for Advanced Database Task page
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_adv_db_reset() {

		// Include file for showing our HTML
		include_once( LAB_ARC_ADMIN_PARTIALS_DIR . '/lab-arc-adv-db-reset.php' );
	}

	/**
	 * Handles to generate HTML form for Common Configurations page
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_quick_config() {

		// Include file for showing our HTML
		include_once( LAB_ARC_ADMIN_PARTIALS_DIR . '/lab-arc-quick-config.php' );
	}

	/**
	 * Handles to generate HTML form for Adding Blank Content page
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_add_blnk_content() {

		// Include file for showing our HTML
		include_once( LAB_ARC_ADMIN_PARTIALS_DIR . '/lab-arc-add-blnk-cntnt.php' );
	}

    /**
     * Handles to generate HTML form for Adding Speed Optimizer
     *
     * @package Labinator Cleaner & Reset Center
     * @since   1.0.0
     */
	public function lab_arc_add_speed_optimizer(){
        include_once( LAB_ARC_ADMIN_PARTIALS_DIR . '/lab_arc_add_speed_optimizer.php' );
    }

	/**
	 * Handles to return details for database cleaning
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_db_clean_details_func() {

		// If $_POST['type'] is set to clean_details and clean_name and clean_type is set
		if ( ! empty( $_POST['type'] ) && $_POST['type'] == 'clean_details' && ! empty( $_POST['clean_name'] ) && ! empty( $_POST['clean_type'] ) ) {

			$response['data']    = $this->model->lab_arc_db_clean_details( $_POST['clean_name'] ); // Get response
			$response['success'] = true; // Append success data
			echo json_encode( $response );
			exit;
		}
	}

	/**
	 * Handles to clean database
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_db_clean_database_func() {

		// If $_POST['type'] is set to clean and clean_name and clean_type is set
		if ( ! empty( $_POST['type'] ) && $_POST['type'] == 'clean' && ! empty( $_POST['clean_name'] ) && ! empty( $_POST['clean_type'] ) ) {

			$clean_status = $this->model->lab_arc_db_clean_by_type( $_POST['clean_name'] ); // Get clean status
			$clean_count  = $this->model->lab_arc_get_cleaning_count( $_POST['clean_name'] ); // Get cleaning count
			$total_count  = $this->model->lab_arc_get_total_count( $_POST['clean_type'] ); // Get total count
			$total_stats  = array();

			// Switch case on cleaning type
			switch ( $_POST['clean_type'] ) {
				case 'posts':
				case 'postmeta':
					$total_stats = array(
						'posts'    => $this->model->lab_arc_get_total_count( 'posts' ),
						'postmeta' => $this->model->lab_arc_get_total_count( 'postmeta' ),
					);
					break;
				case 'comments':
				case 'commentmeta':
					$total_stats = array(
						'comments'    => $this->model->lab_arc_get_total_count( 'comments' ),
						'commentmeta' => $this->model->lab_arc_get_total_count( 'commentmeta' ),
					);
					break;
				case 'users':
				case 'usermeta':
					$total_stats = array(
						'users'    => $this->model->lab_arc_get_total_count( 'users' ),
						'usermeta' => $this->model->lab_arc_get_total_count( 'usermeta' ),
					);
					break;
				case 'term_relationships':
				case 'term_taxonomy':
				case 'terms':
				case 'termmeta':
					$total_stats = array(
						'term_relationships' => $this->model->lab_arc_get_total_count( 'term_relationships' ),
						'term_taxonomy'      => $this->model->lab_arc_get_total_count( 'term_taxonomy' ),
						'terms'              => $this->model->lab_arc_get_total_count( 'terms' ),
						'termmeta'           => $this->model->lab_arc_get_total_count( 'termmeta' ),
					);
					break;
				case 'options':
					$total_stats = array(
						'options' => $this->model->lab_arc_get_total_count( 'options' ),
					);
					break;
				case 'tables':
					$total_stats = array(
						'tables' => $this->model->lab_arc_get_total_count( 'tables' ),
					);
					break;
			}

			// Get response
			$response['clean_status'] = $clean_status;
			$response['count']        = $clean_count;
			$response['total']        = $total_count;
			$response['percentage']   = $this->model->lab_arc_format_percentage( $clean_count, $total_count );
			$response['stats']        = $total_stats;
			$response['success']      = true;

			// Echo output
			echo json_encode( $response );
			exit;
		}
	}

	/**
	 * Handles to delete records from database
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_del_data() {

		// If delete button is clicked
		if ( ! empty( $_POST['lab_arc_del_btn'] ) && ! empty( $_POST['lab_arc_del'] ) ) {

			if ( ! empty( $_POST['lab_arc_del']['post_type'] ) ) { // If post_type option is not empty
				$post_types = array_keys( $_POST['lab_arc_del']['post_type'] ); // Get post_types in array
				foreach ( $post_types as $post_type ) { // Loop on post types
					$args      = array(
						'post_type'   => $post_type,
						'post_status' => 'any',
						'numberposts' => '-1',
					); // Create arguments to delete post
					$all_posts = get_posts( $args ); // Get posts
					foreach ( $all_posts as $post ) {
						wp_delete_post( $post->ID, true ); // Delete posts

					}
				}
				$this->model->lab_arc_db_clean_by_type( 'auto_drafts' ); // Delete auto draft posts

			}

			if ( ! empty( $_POST['lab_arc_del']['comment'] ) ) { // If post_type option is not empty
				$comments = get_comments();
				foreach ( $comments as $comment ) {
					$comment_id = $comment->comment_ID;
					wp_delete_comment( $comment_id, true );
				}
			}

			if ( ! empty( $_POST['lab_arc_del']['taxonomy'] ) ) { // If taxonomy option is not empty
				$taxonomies = array_keys( $_POST['lab_arc_del']['taxonomy'] ); // Get taxonomy types in array
				foreach ( $taxonomies as $taxonomy ) { // Loop on taxonomies
					$terms = get_terms( $taxonomy, array(
						'fields'     => 'ids',
						'hide_empty' => false,
					) ); // Get terms for particular taxonomy
					foreach ( $terms as $value ) { // Loop on terms
						wp_delete_term( $value, $taxonomy ); // Delete them

					}
				}
			}

			if ( ! empty( $_POST['lab_arc_del']['widget'] ) ) { // If widget is set
				$sidebar_widgets = get_option( 'sidebars_widgets' ); // Get widget option
				foreach ( $sidebar_widgets as $sidebar_widget_key => $sidebar_widget_val ) { // Loop on widgets
					$res_sidebar_widget[ $sidebar_widget_key ] = array(); // Declare empty variable

				}
				update_option( 'sidebars_widgets', $res_sidebar_widget ); // Update option to blank

			}

			if ( ! empty( $_POST['lab_arc_del']['menu'] ) ) { // If menu is set
				$menu_items = wp_get_nav_menus(); // Get all navigation menus
				foreach ( $menu_items as $menu_item ) { // Loop on menu item
					wp_delete_nav_menu( $menu_item->term_id ); // Delete navigation menu

				}
			}

			if ( ! empty( $_POST['lab_arc_del']['theme'] ) ) { // Get all theme
				$themes         = wp_get_themes(); // Get all themes
				$active_theme   = wp_get_theme(); // Get active theme
				$theme_dir_path = get_theme_root(); // Get theme directory path
				foreach ( $themes as $theme_key => $theme_val ) { // Loop on themes
					if ( ( strip_tags( $theme_val->author ) != 'the WordPress team' ) && ( $theme_val->name != $active_theme->name ) ) { // Check if theme is not default Wordpreess theme and not active theme
						if ( is_dir( $theme_dir_path . '/' . $theme_key ) ) { // Check is path a directory
							$this->model->delete_directory( $theme_dir_path . '/' . $theme_key ); // Delete directory while deleting files in it

						} else {

							unlink( $theme_dir_path . '/' . $theme_key ); // Unlink file

						}
					}
				}
			}

			if ( ! empty( $_POST['lab_arc_del']['plugin'] ) ) { // If plugin is set
				$active_plugin = "labinator-cleaner-reset-center/labinator-cleaner-reset-center.php";
				update_option( 'active_plugins', array(
					$active_plugin,
				) ); // Update the option such that only the Labinator Cleaner & Reset Center is active.

			}

			$current_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . '&lab_arc_res_success=1';
			wp_redirect( $current_url ); // Redirect so as data gets modified
			exit;
		}
	}

	/**
	 * Handles to reset database
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_res_data() {

		// Get global variables
		global $current_user, $wpdb;

		// If reset button is submitted
		if ( ! empty( $_POST['lab_arc_db_res_all_btn'] ) ) {

			// Require upgrader file
			require_once( ABSPATH . '/wp-admin/includes/upgrade.php' );

			$blogname    = get_option( 'blogname' ); // Get blog name
			$blog_public = get_option( 'blog_public' ); // Get public blog details
			// If current user is not admin
			if ( $current_user->user_login != 'admin' ) {

				$user = get_user_by( 'login', 'admin' ); // Get admin details

			}

			// If user_level is less than 10
			if ( empty( $user->user_level ) || $user->user_level < 10 ) {

				$user = $current_user;
			}

			$prefix = str_replace( '_', '\_', $wpdb->prefix ); // Get prefix
			$tables = $wpdb->get_col( "SHOW TABLES LIKE '{$prefix}%'" ); // Get all tables
			foreach ( $tables as $table ) {

				$wpdb->query( "DROP TABLE $table" ); // Drop all tables

			}

			$result = wp_install( $blogname, $user->user_login, $user->user_email, $blog_public ); // Install WordPress
			extract( $result, EXTR_SKIP );

			$query = $wpdb->prepare( "UPDATE $wpdb->users SET user_pass = %s, user_activation_key = %s WHERE ID =  %s ", $user->user_pass, '', $user_id ); // Update user
			$wpdb->query( $query );

			$get_user_meta    = function_exists( 'get_user_meta' ) ? 'get_user_meta' : 'get_usermeta';
			$update_user_meta = function_exists( 'update_user_meta' ) ? 'update_user_meta' : 'update_usermeta';

			if ( $get_user_meta( $user_id, 'default_password_nag' ) ) {

				$update_user_meta( $user_id, 'default_password_nag', false );
			}

			if ( $get_user_meta( $user_id, $wpdb->prefix . 'default_password_nag' ) ) {

				$update_user_meta( $user_id, $wpdb->prefix . 'default_password_nag', false );
			}

			// Activate our plugin
			update_option( 'active_plugins', array(
				'labinator-cleaner-reset-center/labinator-cleaner-reset-center.php',
			) );

			wp_clear_auth_cookie();

			wp_redirect( admin_url() );
			exit();
		}
	}

	/**
	 * Handles for quick configuration of data
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_quick_config_data() {

		// If reset button is submitted and checkbox is selected
		if ( ! empty( $_POST['lab_arc_quick_config_btn'] ) && ! empty ( $_POST['lab_arc_quick_cnfg']['cnfg'] ) ) {

			if ( ! empty ( $_POST['lab_arc_quick_cnfg']['cnfg']['permalinks'] ) ) { // If permalinks is checked

				update_option( 'permalink_structure', '/%postname%/' ); // Set option to post-name
			}

			if ( ! empty ( $_POST['lab_arc_quick_cnfg']['cnfg']['default_comment_status'] ) ) { // If default comment status is checked

				update_option( 'default_comment_status', 'closed' ); // Set option to closed
			}

			if ( ! empty ( $_POST['lab_arc_quick_cnfg']['cnfg']['default_pingback_flag'] ) ) { // If default pingback is checked

				update_option( 'default_pingback_flag', '' ); // Set option to empty
			}

			if ( ! empty ( $_POST['lab_arc_quick_cnfg']['cnfg']['default_ping_status'] ) ) { // If default ping status is checked

				update_option( 'default_ping_status', 'closed' ); // Update option to closed
			}

			if ( ! empty ( $_POST['lab_arc_quick_cnfg']['cnfg']['avatar_default'] ) ) { // If avatar option is checked

				update_option( 'avatar_default', 'gravatar_default' ); // Update option to gravtar default
			}

			$current_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . '&lab_arc_cnfg_success=1';
			wp_redirect( $current_url ); // Redirect so as data gets modified
			exit;
		}
	}

	/**
	 * Handles for adding blank data
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function lab_arc_add_blnk_cntnt() {

		// If button for adding blank content is set
		if ( ! empty ( $_POST['lab_arc_blnk_cntnt_btn'] ) ) {

			// If category option is checked
			if ( ! empty ( $_POST['lab_arc_create_cat'] ) && ! empty ( $_POST['lab_arc_create_cat_data'] ) ) {

				$category_names = explode( ',', $_POST['lab_arc_create_cat_data'] ); // Get Category names in array
				foreach ( $category_names as $category_name ) { // Loop on category names

					$category_name = trim( $category_name ); // Trim name to remove any white space
					// Create arguments for inserting Category
					$args = array(
						'cat_name'             => $category_name,
						'category_description' => $category_name,
						'category_nicename'    => preg_replace( '/\s+/', '-', $category_name ),
					);

					// Insert category
					wp_insert_category( $args );
				}
			}

			// If pages option is checked
			if ( ! empty ( $_POST['lab_arc_create_page'] ) && ! empty ( $_POST['lab_arc_create_page_data'] ) ) {

				$page_names = explode( ',', $_POST['lab_arc_create_page_data'] ); // Get page names in an array
				foreach ( $page_names as $page_name ) { // Loop on page names

					$page_name = trim( $page_name ); // Remove any space
					// Create arguments for inserting page
					$args = array(
						'post_title'   => $page_name,
						'post_type'    => 'page',
						'post_content' => $page_name,
						'post_status'  => 'publish',
					);

					// Insert page
					wp_insert_post( $args );
				}
			}

			// If post option is checked
			if ( ! empty ( $_POST['lab_arc_create_post'] ) && ! empty ( $_POST['lab_arc_create_post_data'] ) ) {

				$post_names = explode( ',', $_POST['lab_arc_create_post_data'] ); // Get post name in an array
				foreach ( $post_names as $post_name ) { // Loop on post names

					$post_name = trim( $post_name ); // Remove any space
					// Create arguments for inserting post
					$args = array(
						'post_title'   => $post_name,
						'post_type'    => 'post',
						'post_content' => $post_name,
						'post_status'  => 'publish',
					);

					// Insert post
					wp_insert_post( $args );
				}
			}

			// If anyof three is set
			if ( ! empty ( $_POST['lab_arc_create_post'] ) || ! empty ( $_POST['lab_arc_create_cat'] ) || ! empty ( $_POST['lab_arc_create_page'] ) ) {

				wp_redirect( "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . '&lab_arc_blnk_data_success=1' ); // Append to url to show success message
			}
		}
	}

	/**
	 * Adding Hooks on admin side
	 *
	 * @package Labinator Cleaner & Reset Center
	 * @since   1.0.0
	 */
	public function add_hooks() {

		// Add action to include class for WP CLI command
		add_action( 'init', array(
			$this,
			'lab_arc_init',
		) );

		// Add action to add menu and submenu
		add_action( 'admin_menu', array(
			$this,
			'lab_crc_admin_menu',
		) );

		// Add action to get database cleaning details
		add_action( 'wp_ajax_lab_arc_db_clean_details', array(
			$this,
			'lab_arc_db_clean_details_func',
		) );
		add_action( 'wp_ajax_nopriv_lab_arc_db_clean_details', array(
			$this,
			'lab_arc_db_clean_details_func',
		) );

		// Add action to clean database
		add_action( 'wp_ajax_lab_arc_db_clean_database', array(
			$this,
			'lab_arc_db_clean_database_func',
		) );
		add_action( 'wp_ajax_nopriv_lab_arc_db_clean_database', array(
			$this,
			'lab_arc_db_clean_database_func',
		) );
		// Add action to delete data
		add_action( 'admin_init', array(
			$this,
			'lab_arc_del_data',
		) );
		// Add action to reset data
		add_action( 'admin_init', array(
			$this,
			'lab_arc_res_data',
		) );
		// Add action for quick configuration data
		add_action( 'admin_init', array(
			$this,
			'lab_arc_quick_config_data',
		) );
		// Add action for quick configuration data
		add_action( 'admin_init', array(
			$this,
			'lab_arc_add_blnk_cntnt',
		) );
	}
}

