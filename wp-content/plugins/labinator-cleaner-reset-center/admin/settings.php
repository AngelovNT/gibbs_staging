<?php
//register settings + options
function lcrc_settings() {
	if(get_option('lcrc_options') == false) {
		add_option('lcrc_options', apply_filters('lcrc_default_options', lcrc_default_options()));
	}

    //Options Primary Section
    add_settings_section('lcrc_options', __('Speed Optimizer Options', 'labinator-cleaner-reset-center'), 'lcrc_options_callback', 'lcrc_options');

    //Disable Emojis
    add_settings_field(
    	'disable_emojis',
    	lcrc_title(__('Disable Emojis', 'labinator-cleaner-reset-center'), 'disable_emojis') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
            'id' => 'disable_emojis',
            'tooltip' => __('Removes WordPress Emojis JavaScript file (wp-emoji-release.min.js).', 'labinator-cleaner-reset-center')
        )
    );

    //Disable Embeds
    add_settings_field(
    	'disable_embeds',
    	lcrc_title(__('Disable Embeds', 'labinator-cleaner-reset-center'), 'disable_embeds') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'disable_embeds',
    		'tooltip' => __('Removes WordPress Embed JavaScript file (wp-embed.min.js).', 'labinator-cleaner-reset-center')
    	)
    );

    //Remove Query Strings
    add_settings_field(
    	'remove_query_strings',
    	lcrc_title(__('Remove Query Strings', 'labinator-cleaner-reset-center'), 'remove_query_strings') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'remove_query_strings',
    		'tooltip' => __('Remove query strings from static resources (CSS, JS).', 'labinator-cleaner-reset-center')
    	)
    );

	//Disable XML-RPC
    add_settings_field(
    	'disable_xmlrpc',
    	lcrc_title(__('Disable XML-RPC', 'labinator-cleaner-reset-center'), 'disable_xmlrpc') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'disable_xmlrpc',
    		'tooltip' => __('Disables WordPress XML-RPC functionality.', 'labinator-cleaner-reset-center')
    	)
    );

	//Remove jQuery Migrate
    add_settings_field(
    	'remove_jquery_migrate',
    	lcrc_title(__('Remove jQuery Migrate', 'labinator-cleaner-reset-center'), 'remove_jquery_migrate') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'remove_jquery_migrate',
    		'tooltip' => __('Removes jQuery Migrate JavaScript file (jquery-migrate.min.js).', 'labinator-cleaner-reset-center')
    	)
    );

    //Hide WP Version
    add_settings_field(
    	'hide_wp_version',
    	lcrc_title(__('Hide WP Version', 'labinator-cleaner-reset-center'), 'hide_wp_version') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'hide_wp_version',
    		'tooltip' => __('Removes WordPress version meta tag.', 'labinator-cleaner-reset-center')
    	)
    );

    //Remove wlmanifest Link
    add_settings_field(
    	'remove_wlwmanifest_link',
    	lcrc_title(__('Remove wlwmanifest Link', 'labinator-cleaner-reset-center'), 'remove_wlwmanifest_link') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
        array(
        	'id' => 'remove_wlwmanifest_link',
        	'tooltip' => __('Remove wlwmanifest (Windows Live Writer) link tag.', 'labinator-cleaner-reset-center')
        )
    );

    //Remove RSD Link
    add_settings_field(
    	'remove_rsd_link',
    	lcrc_title(__('Remove RSD Link', 'labinator-cleaner-reset-center'), 'remove_rsd_link') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'remove_rsd_link',
    		'tooltip' => __('Remove RSD (Real Simple Discovery) link tag.', 'labinator-cleaner-reset-center')
    	)
    );

    //Remove Shortlink
    add_settings_field(
    	'remove_shortlink',
    	lcrc_title(__('Remove Shortlink', 'labinator-cleaner-reset-center'), 'remove_shortlink') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'remove_shortlink',
    		'tooltip' => __('Remove Shortlink link tag.', 'labinator-cleaner-reset-center')
    	)
    );

    //Disable RSS Feeds
    add_settings_field(
    	'disable_rss_feeds',
    	lcrc_title(__('Disable RSS Feeds', 'labinator-cleaner-reset-center'), 'disable_rss_feeds') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'disable_rss_feeds',
    		'tooltip' => __('Disable WordPress generated RSS feeds and 301 redirect URL to parent.', 'labinator-cleaner-reset-center')
    	)
    );

    //Remove Feed Links
    add_settings_field(
    	'remove_feed_links',
    	lcrc_title(__('Remove RSS Feed Links', 'labinator-cleaner-reset-center'), 'remove_feed_links') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'remove_feed_links',
    		'tooltip' => __('Disable WordPress generated RSS feed link tags.', 'labinator-cleaner-reset-center')
    	)
    );


    //Disable REST API
    add_settings_field(
    	'disable_rest_api',
    	lcrc_title(__('Disable REST API', 'labinator-cleaner-reset-center'), 'disable_rest_api') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'disable_rest_api',
    		'input' => 'select',
    		'options' => array(
    			''                   => __('Default (Enabled)', 'labinator-cleaner-reset-center'),
    			'disable_non_admins' => __('Disable for Non-Admins', 'labinator-cleaner-reset-center'),
    			'disable_logged_out' => __('Disable When Logged Out', 'labinator-cleaner-reset-center')
    		),
    		'tooltip' => __('Disables REST API requests and displays an error message if the requester doesn\'t have permission.', 'labinator-cleaner-reset-center')
    	)
    );

    //Remove REST API Links
    add_settings_field(
    	'remove_rest_api_links',
    	lcrc_title(__('Remove REST API Links', 'labinator-cleaner-reset-center'), 'remove_rest_api_links') . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'remove_rest_api_links',
    		'tooltip' => __('Removes REST API link tag from the front end and the REST API header link from page requests.', 'labinator-cleaner-reset-center')
    	)
    );

    //Disable Dashicons
    add_settings_field(
        'disable_dashicons',
        lcrc_title(__('Disable Dashicons', 'labinator-cleaner-reset-center'), 'disable_dashicons') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_options',
        array(
            'id' => 'disable_dashicons',
            'tooltip' => __('Disables dashicons on the front end when not logged in.', 'labinator-cleaner-reset-center')
        )
    );

    //Disable Google Maps
    add_settings_field(
        'disable_google_maps',
        lcrc_title(__('Disable Google Maps', 'labinator-cleaner-reset-center'), 'disable_google_maps') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_options',
        array(
            'id' => 'disable_google_maps',
            'tooltip' => __('Removes any instances of Google Maps being loaded across your entire site.', 'labinator-cleaner-reset-center')
        )
    );

    //Disable Google Fonts
    add_settings_field(
        'disable_google_fonts',
        lcrc_title(__('Disable Google Fonts', 'labinator-cleaner-reset-center'), 'disable_google_fonts') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_options',
        array(
            'id' => 'disable_google_fonts',
            'tooltip' => __('Removes any instances of Google Fonts being loaded across your entire site.', 'labinator-cleaner-reset-center')
        )
    );

    //Disable Password Strength Meter
    add_settings_field(
        'disable_password_strength_meter',
        lcrc_title(__('Disable Password Strength Meter', 'labinator-cleaner-reset-center'), 'disable_password_strength_meter') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_options',
        array(
            'id' => 'disable_password_strength_meter',
            'tooltip' => __('Removes WordPress and WooCommerce Password Strength Meter scripts from non essential pages.', 'labinator-cleaner-reset-center')
        )
    );

    //Disable Comments
    add_settings_field(
        'disable_comments',
        lcrc_title(__('Disable Comments', 'labinator-cleaner-reset-center'), 'disable_comments') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_options',
        array(
            'id' => 'disable_comments',
            'tooltip' => __('Disables WordPress comments across your entire site.', 'labinator-cleaner-reset-center')
        )
    );

    //Remove Comment URLs
    add_settings_field(
        'remove_comment_urls',
        lcrc_title(__('Remove Comment URLs', 'labinator-cleaner-reset-center'), 'remove_comment_urls') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_options',
        array(
            'id' => 'remove_comment_urls',
            'tooltip' => __('Removes the WordPress comment author link and website field from blog posts.', 'labinator-cleaner-reset-center')
        )
    );

    //Disable Heartbeat
    add_settings_field(
    	'disable_heartbeat',
    	'<label for=\'disable_heartbeat\'>' . __('Disable Heartbeat', 'labinator-cleaner-reset-center') . '</label>' . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'disable_heartbeat',
    		'input' => 'select',
    		'options' => array(
    			''                   => __('Default', 'labinator-cleaner-reset-center'),
    			'disable_everywhere' => __('Disable Everywhere', 'labinator-cleaner-reset-center'),
    			'allow_posts'        => __('Only Allow When Editing Posts/Pages', 'labinator-cleaner-reset-center')
    		),
    		'tooltip' => __('Disable WordPress Heartbeat everywhere or in certain areas (used for auto saving and revision tracking).', 'labinator-cleaner-reset-center')
    	)
    );

    //Heartbeat Frequency
    add_settings_field(
    	'heartbeat_frequency',
    	'<label for=\'heartbeat_frequency\'>' . __('Control Heartbeat Frequency', 'labinator-cleaner-reset-center') . '</label>' . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'heartbeat_frequency',
    		'input' => 'select',
    		'options' => array(
    			''   => sprintf(__('%s Seconds', 'labinator-cleaner-reset-center'), '15') . ' (' . __('Default', 'labinator-cleaner-reset-center') . ')',
                '30' => sprintf(__('%s Seconds', 'labinator-cleaner-reset-center'), '30'),
                '45' => sprintf(__('%s Seconds', 'labinator-cleaner-reset-center'), '45'),
                '60' => sprintf(__('%s Seconds', 'labinator-cleaner-reset-center'), '60')
    		),
    		'tooltip' => __('Controls how often the WordPress Heartbeat API is allowed to run.', 'labinator-cleaner-reset-center')
    	)
    );

    //Limit Post Revisions
    add_settings_field(
    	'limit_post_revisions',
    	'<label for=\'limit_post_revisions\'>' . __('Limit Post Revisions', 'labinator-cleaner-reset-center') . '</label>' . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'limit_post_revisions',
    		'input' => 'select',
    		'options' => array(
    			''      => __('Default', 'labinator-cleaner-reset-center'),
    			'false' => __('Disable Post Revisions', 'labinator-cleaner-reset-center'),
    			'1'     => '1',
    			'2'     => '2',
    			'3'     => '3',
    			'4'     => '4',
    			'5'     => '5',
    			'10'    => '10',
    			'15'    => '15',
    			'20'    => '20',
    			'25'    => '25',
    			'30'    => '30'
    		),
    		'tooltip' => __('Limits the maximum amount of revisions that are allowed for posts and pages.', 'labinator-cleaner-reset-center')
    	)
    );

    //Autosave Interval
    add_settings_field(
    	'autosave_interval',
    	'<label for=\'autosave_interval\'>' . __('Autosave Interval', 'labinator-cleaner-reset-center') . '</label>' . lcrc_tooltip(''),
    	'lcrc_print_input',
    	'lcrc_options',
    	'lcrc_options',
    	array(
    		'id' => 'autosave_interval',
    		'input' => 'select',
    		'options' => array(
    			''    => __('1 Minute', 'labinator-cleaner-reset-center') . ' (' . __('Default', 'labinator-cleaner-reset-center') . ')',
                '120' => sprintf(__('%s Minutes', 'labinator-cleaner-reset-center'), '2'),
                '180' => sprintf(__('%s Minutes', 'labinator-cleaner-reset-center'), '3'),
                '240' => sprintf(__('%s Minutes', 'labinator-cleaner-reset-center'), '4'),
                '300' => sprintf(__('%s Minutes', 'labinator-cleaner-reset-center'), '5')
    		),
    		'tooltip' => __('Controls how often WordPress will auto save posts and pages while editing.', 'labinator-cleaner-reset-center')
    	)
    );

    //Change Login URL
    add_settings_field(
        'login_url',
        lcrc_title(__('Change Login URL', 'labinator-cleaner-reset-center'), 'login_url') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_options',
        array(
            'id' => 'login_url',
            'input' => 'text',
            'placeholder' => 'hideme',
            'tooltip' => __('When set, this will change your WordPress login URL (slug) to the provided string and will block wp-admin and wp-login endpoints from being directly accessed.', 'labinator-cleaner-reset-center')
        )
    );

    //WooCommerce Options Section
    add_settings_section('lcrc_woocommerce', 'WooCommerce', 'lcrc_woocommerce_callback', 'lcrc_options');

    //Disable WooCommerce Scripts
    add_settings_field(
        'disable_woocommerce_scripts',
        lcrc_title(__('Disable Scripts', 'labinator-cleaner-reset-center'), 'disable_woocommerce_scripts') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_woocommerce',
        array(
            'id' => 'disable_woocommerce_scripts',
            'tooltip' => __('Disables WooCommerce scripts and styles except on product, cart, and checkout pages.', 'labinator-cleaner-reset-center')
        )
    );

    //Disable WooCommerce Cart Fragmentation
    add_settings_field(
        'disable_woocommerce_cart_fragmentation',
        lcrc_title(__('Disable Cart Fragmentation', 'labinator-cleaner-reset-center'), 'disable_woocommerce_cart_fragmentation') . lcrc_tooltip(''),
            'lcrc_print_input',
        'lcrc_options',
        'lcrc_woocommerce',
        array(
            'id' => 'disable_woocommerce_cart_fragmentation',
            'tooltip' => __('Completely disables WooCommerce cart fragmentation script.', 'labinator-cleaner-reset-center')
        )
    );

    //Disable WooCommerce Status Meta Box
    add_settings_field(
        'disable_woocommerce_status',
        lcrc_title(__('Disable Status Meta Box', 'labinator-cleaner-reset-center'), 'disable_woocommerce_status') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_woocommerce',
        array(
            'id' => 'disable_woocommerce_status',
            'tooltip' => __('Disables WooCommerce status meta box from the WP Admin Dashboard.', 'labinator-cleaner-reset-center')
        )
    );

    //Disable WooCommerce Widgets
    add_settings_field(
        'disable_woocommerce_widgets',
        lcrc_title(__('Disable Widgets', 'labinator-cleaner-reset-center'), 'disable_woocommerce_widgets') . lcrc_tooltip(''),
        'lcrc_print_input',
        'lcrc_options',
        'lcrc_woocommerce',
        array(
            'id' => 'disable_woocommerce_widgets',
            'tooltip' => __('Disables all WooCommerce widgets.', 'labinator-cleaner-reset-center')
        )
    );

    register_setting('lcrc_options', 'lcrc_options');

}
add_action('admin_init', 'lcrc_settings');

//options default values
function lcrc_default_options() {
	$defaults = array(
		'disable_emojis' => "0",
		'disable_embeds' => "0",
		'remove_query_strings' => "0",
		'disable_xmlrpc' => "0",
		'remove_jquery_migrate' => "0",
		'hide_wp_version' => "0",
		'remove_wlwmanifest_link' => "0",
		'remove_rsd_link' => "0",
		'remove_shortlink' => "0",
		'disable_rss_feeds' => "0",
		'remove_feed_links' => "0",
		'disable_self_pingbacks' => "0",
		'disable_rest_api' => "",
		'remove_rest_api_links' => "0",
        'disable_dashicons' => "0",
        'disable_google_maps' => "0",
        'disable_password_strength_meter' => "0",
        'disable_comments' => "0",
        'remove_comment_urls' => "0",
        'lazy_loading' => "",
		'disable_heartbeat' => "",
		'heartbeat_frequency' => "",
		'limit_post_revisions' => "",
		'autosave_interval' => "",
        'login_url' => "",
        'disable_woocommerce_scripts' => "0",
        'disable_woocommerce_cart_fragmentation' => "0",
        'disable_woocommerce_status' => "0",
        'disable_woocommerce_widgets' => "0"
	);

	return apply_filters('lcrc_default_options', $defaults);
}



//main options group callback
function lcrc_options_callback() {
	echo '<p class="lcrc-subheading">' . __('Select which performance options you would like to enable.', 'labinator-cleaner-reset-center') . '</p>';
}

//woocommerce options group callback
function lcrc_woocommerce_callback() {
    echo '<p class="lcrc-subheading">' . __('Disable specific elements of WooCommerce.', 'labinator-cleaner-reset-center') . '</p>';
}

//print form inputs
function lcrc_print_input($args) {
    if(!empty($args['option'])) {
        $option = $args['option'];
        if($args['option'] == 'lcrc_network') {
            $options = get_site_option($args['option']);
        }
        else {
            $options = get_option($args['option']);
        }
    }
    else {
        $option = 'lcrc_options';
        $options = get_option('lcrc_options');
    }
    if(!empty($args['option']) && $args['option'] == 'lcrc_extras') {
        $extras = $options;
    }
    else {
        $extras = get_option('lcrc_extras');
    }

    echo "<div style='display: table; width: 100%;'>";
        echo "<div class='lcrc-input-wrapper'>";

            //Text
            if(!empty($args['input']) && ($args['input'] == 'text' || $args['input'] == 'color')) {
                echo "<input type='text' id='" . $args['id'] . "' name='" . $option . "[" . $args['id'] . "]' value='" . (!empty($options[$args['id']]) ? $options[$args['id']] : '') . "' placeholder='" . (!empty($args['placeholder']) ? $args['placeholder'] : '') . "' />";
            }

            //Select
            elseif(!empty($args['input']) && $args['input'] == 'select') {
                echo "<select id='" . $args['id'] . "' name='" . $option . "[" . $args['id'] . "]'>";
                    foreach($args['options'] as $value => $title) {
                        echo "<option value='" . $value . "' ";
                        if(!empty($options[$args['id']]) && $options[$args['id']] == $value) {
                            echo "selected";
                        }
                        echo ">" . $title . "</option>";
                    }
                echo "</select>";
            }

            //Text Area
            elseif(!empty($args['input']) && $args['input'] == 'textarea') {
                echo "<textarea id='" . $args['id'] . "' name='" . $option . "[" . $args['id'] . "]'>";
                    echo (!empty($options[$args['id']]) ? $options[$args['id']] : '');
                echo "</textarea>";
            }

            //Checkbox + Toggle
            else {
                if((empty($extras['accessibility_mode']) || $extras['accessibility_mode'] != "1") && (empty($args['input']) || $args['input'] != 'checkbox')) {
                    echo "<label for='" . $args['id'] . "' class='switch'>";
                }
                    echo "<input type='checkbox' id='" . $args['id'] . "' name='" . $option . "[" . $args['id'] . "]' value='1' style='display: block; margin: 0px;' ";
                    if(!empty($options[$args['id']]) && $options[$args['id']] == "1") {
                        echo "checked";
                    }
                    echo ">";
                if((empty($extras['accessibility_mode']) || $extras['accessibility_mode'] != "1") && (empty($args['input']) || $args['input'] != 'checkbox')) {
                       echo "<div class='slider'></div>";
                   echo "</label>";
                }
            }

        echo "</div>";

        if(!empty($args['tooltip'])) {
            if((empty($extras['accessibility_mode']) || $extras['accessibility_mode'] != "1") && $args['id'] != 'accessibility_mode') {
                echo "<div class='lcrc-tooltip-text-wrapper'>";
                    echo "<div class='lcrc-tooltip-text-container'>";
                        echo "<div style='display: table; height: 100%; width: 100%;'>";
                            echo "<div style='display: table-cell; vertical-align: top;'>";
                                echo "<span class='lcrc-tooltip-text'>" . $args['tooltip'] . "</span>";
                            echo "</div>";
                        echo "</div>";
                    echo "</div>";
                echo "</div>";
            }
            else {
                echo "<p style='font-size: 12px; font-style: italic;'>" . $args['tooltip'] . "</p>";
            }
        }
    echo "</div>";
}


//print tooltip
function lcrc_tooltip($link) {
	$var = "<a ";
        if(!empty($link)) {
            $var.= "href='" . $link . "' title='" . __('View Documentation', 'labinator-cleaner-reset-center') . "' ";
        }
        $var.= "class='lcrc-tooltip' target='_blank'>?";
    $var.= "</a>";
    return $var;
}

//print title
function lcrc_title($title, $id, $checkbox = false) {
    if(!empty($title)) {
        $var = $title;
        if(!empty($id)) {
            $extras = get_option('lcrc_extras');
            if((!empty($extras['accessibility_mode']) && $extras['accessibility_mode'] == "1") || $checkbox == true) {
                $var = "<label for='" . $id . "'>" . $var . "</label>";
            }
        }
        return $var;
    }
}