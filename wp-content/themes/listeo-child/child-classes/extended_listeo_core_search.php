<?php 

class ExtendedSearch extends Listeo_Core_Search {

    public function __construct() {

        add_shortcode( 'listeo_search_form', array($this, 'output_search_form'), 8);

        add_action( 'wp_ajax_nopriv_listeo_get_features_from_category', array( $this, 'ajax_get_features_from_category' ), 9 );
        add_action( 'wp_ajax_listeo_get_features_from_category', array( $this, 'ajax_get_features_from_category' ), 9 );

    }

    public function output_search_form( $atts = array() ){

        extract( $atts = shortcode_atts( apply_filters( 'listeo_core_output_defaults', array(
            'source'            => 'sidebar', // home/sidebar/split
            'wrap_with_form'    => 'yes',
            'custom_class'      => '',
            'action'            => '',
            'more_trigger'      => 'yes',
            'more_text_open'    => __('Additional Features','listeo_core'),
            'more_text_close'   => __('Additional Features','listeo_core'),
            'more_custom_class' => ' margin-bottom-10 margin-top-30',
            'more_trigger_style' => 'relative',
            'ajax_browsing'     => get_option('listeo_ajax_browsing'),
            'dynamic_filters'   => (get_option('listeo_dynamic_features')=="on") ? "on" : "off",

        ) ), $atts ));

        switch ($source) {

            case 'home':
                $search_fields = $this->get_search_fields_home();
                //fix for panel slider for search
                if(isset($search_fields['_price'])){
                    $search_fields['_price']['place'] = 'panel';
                }
                
                if(isset($search_fields['search_radius'])){
                    $search_fields['search_radius']['place'] = 'panel';
                }
                break;

            case 'sidebar':
                $search_fields = $this->get_search_fields();

                break;

            case 'half':
                $search_fields = $this->get_search_fields_half();
                
                break;

            case 'homebox':
                $search_fields = $this->get_search_fields_home_box();

                break;

            default:
                $search_fields = $this->get_search_fields_home();
                break;

        }


        if(isset($search_fields['tax-listing_feature'])){
            $search_fields['tax-listing_feature']['dynamic'] = (get_option('listeo_dynamic_features')=="on") ? "yes" : "no";
        }
        if(isset($search_fields['features'])){
            $search_fields['features']['dynamic'] = (get_option('listeo_dynamic_features')=="on") ? "yes" : "no";
        }
        $ajax = ($ajax_browsing == 'on') ? 'ajax-search' : get_option('listeo_ajax_browsing') ;
        if($ajax_browsing == 'on'){
            if(isset($search_fields['submit'])){
                unset($search_fields['submit']);
            }
        }

        if(!get_option('listeo_maps_api_server')){
                unset($search_fields['radius']);
                unset($search_fields['search_radius']);
        }
        if($source == 'home'){
            foreach ($search_fields as $key => $value) {
                if( in_array( $value['type'], array('multi-checkbox','multi-checkbox-row') ) ) {
                    $search_fields[$key]['place'] = 'panel';
                }
            }
        }
        $template_loader = new Listeo_Core_Template_Loader;

        if(is_author()) {
            $author = get_queried_object();
            $author_id = $author->ID;
            $action = get_author_posts_url($author_id);
        }

        ob_start();
        if($wrap_with_form == 'yes') { ?>
        <form action="<?php echo $action; ?>" id="listeo_core-search-form" class="<?php if($dynamic_filters == 'on') { echo esc_attr('dynamic'); }  ?> <?php echo esc_attr($custom_class) ?> <?php echo esc_attr($ajax) ?>" method="GET">
        <?php }
        if( in_array($source, array('home')) ) { ?>
            <div class="main-search-input">
        <?php }

            $more_trigger = false;
            $panel_trigger = false;
            foreach ($search_fields as $key => $value) {
                if( (isset($value['place']) && $value['place'] == 'adv'))  {
                    $more_trigger = 'yes';
                }
                if( (isset($value['place']) && $value['place'] == 'panel'))  {
                    $panel_trigger = 'yes';
                }
            }
            //count main fields
            $count = 0;
            foreach ($search_fields as $key => $value) {
                if(isset($value['place']) && $value['place'] == 'main') {
                    $count++;
                }
            }
            $temp_count = 0;
            foreach ($search_fields as $key => $value) {
                if( in_array($source, array('home','homebox')) && $value['type']!='hidden') { ?>
                    <div class="main-search-input-item <?php echo ($value['type']=='slider') ? 'slider_type' : esc_attr($value['type']); ?>">
                <?php }

                if(isset($value['place']) && $value['place'] == 'main') {

                    //displays search form

                    if($source == 'half') {
                        $temp_count++;
                        $template_loader->set_template_data( $value )->get_template_part( 'search-form/'.$value['type']);
                        
                        
                    } else {
                        if($source == 'sidebar') { echo '<div class="row with-forms">'; }
                            $template_loader->set_template_data( $value )->get_template_part( 'search-form/'.$value['type']);
                        if($source == 'sidebar') { echo '</div>'; }
                    }
                    if($value['type'] == 'radius') { ?>
                            <div class="col-md-12">
                                <span class="panel-disable" data-disable="<?php echo esc_attr_e( 'Disable Radius', 'listeo_core' ); ?>" data-enable="<?php echo esc_attr_e( 'Enable Radius', 'listeo_core' ); ?>"><?php esc_html_e('Disable Radius', 'listeo_core'); ?></span>
                            </div>
                    <?php }
                }

                if( in_array($source, array('home','homebox'))  ) {
                    //fix for price on home search
                    if(isset($value['place']) && $value['place'] == 'panel') {
                        ?>
                        <?php if( isset($value['type']) && $value['type'] != 'submit' ) { ?>
                            <!-- Panel Dropdown -->
                            <div class="panel-dropdown <?php if( $value['type'] == 'multi-checkbox-row') { echo "wide"; } if($value['type'] == 'radius') { echo 'radius-dropdown'; } ?> " id="<?php echo esc_attr( $value['name']); ?>-panel">
                                <a href="#"><?php echo esc_html($value['placeholder']); ?><i class="fa fa-times" onclick="clearFiltersFor('#<?php echo esc_attr( $value['name']); ?>-panel')"></i></a>
                                <div class="panel-dropdown-content <?php if( $value['type'] == 'multi-checkbox-row') { echo "checkboxes"; } ?> <?php if(isset($value['dynamic']) && $value['dynamic']=='yes'){ echo esc_attr('dynamic'); }?>">
                                    <div style="display:flex;flex-direction:row;width:100%;margin-bottom:20px;height:30px;">
                                        <a href="#" style="all:unset;position:absolute;right:0;padding:20px;top:0px;cursor:pointer;border-radius:0px!important;"><i class="fa fa-times"></i></a>
                                        <p><?php echo $value['placeholder']; ?></p>
                                    </div>
                            <?php }

                            $template_loader->set_template_data( $value )->get_template_part( 'search-form/'.$value['type']);

                            if( isset($value['type']) && $value['type'] != 'submit' ) { ?>
                            <!-- Panel Dropdown -->
                                    <div class="panel-buttons">
                                        <?php if($value['type'] == 'radius') { ?>
                                            <span class="panel-disable" data-disable="<?php echo esc_attr_e( 'Disable', 'listeo_core' ); ?>" data-enable="<?php echo esc_attr_e( 'Enable', 'listeo_core' ); ?>"><?php esc_html_e('Disable','listeo_core'); ?></span>
                                        <?php } else { ?>
                                            <span class="panel-cancel"><?php esc_html_e('Close', 'listeo_core'); ?></span>
                                        <?php } ?>

                                        <button class="panel-apply"><?php esc_html_e('Apply', 'listeo_core'); ?></button>
                                    </div>
                                    <div class="brukFilterKnappWrapper active"><a class="brukFilterKnapp button" onclick="brukFilter(this)">Bruk</a></div>
                                </div>
                            </div>
                        <?php }

                    }
                }
                if( in_array($source, array('home','homebox'))  && $value['type']!='hidden') { ?>
                    </div>
                <?php }
            }
            ?>
            <?php if(isset($_GET['authorid'])): ?>
            <input type="hidden" value="<?php echo $_GET['authorid'] ?>" name="authorid">
            <?php endif ?>
            <?php if($more_trigger == 'yes') : ?>
                <!-- More Search Options -->
                <a href="#" class="more-search-options-trigger <?php echo esc_attr($more_custom_class) ?>" data-open-title="<?php echo esc_attr($more_text_open) ?>" data-close-title="<?php echo esc_attr($more_text_close) ?>"></a>
                <?php if($more_trigger_style == "over") : ?>
                <div class="more-search-options ">
                    <div class="more-search-options-container">
                <?php else: ?>
                    <div class="more-search-options relative">
                <?php endif; ?>

                        <?php foreach ($search_fields as $key => $value) {
                        if($value['place'] == 'adv') {

                            $template_loader->set_template_data( $value )->get_template_part( 'search-form/'.$value['type']);
                        }
                        } ?>
                    <?php if($more_trigger_style == "over") : ?>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if( $source!='home' && $panel_trigger == 'yes' ) { ?>
                <?php echo ($source=='half') ? '' : '<div class="col-md-12  panel-wrapper">' ; {  ?>
                    <?php
                    foreach ($search_fields as $key => $value) {
                        if($source != 'home' && isset($value['place']) && $value['place'] == 'panel') {
                        ?>

                            <?php if( isset($value['type']) && !in_array($value['type'], array('submit','sortby')) ) { ?>
                            <!-- Panel Dropdown -->
                            <div class="panel-dropdown <?php if( $value['type'] == 'multi-checkbox-row') { echo "wide"; } if($value['type'] == 'radius') { echo 'radius-dropdown'; } ?> " id="<?php echo esc_attr( $value['name']); ?>-panel">
                                <a href="#"><?php
                                if($value['name'] === '_standing'){
                                    ?><i style="font-style: normal;color: #008474;"class="fas fa-users"></i> <?php echo 'Kapasitet:';
                                }else{
                                    echo esc_html($value['placeholder']); 
                                }
                                
                             
                                if($value['name'] !== '_standing'){
                                    ?><i class="fa fa-times" onclick="clearFiltersFor('#<?php echo esc_attr( $value['name']); ?>-panel')" ></i></a><?php
                                }else{
                                    ?><span class="greenThenWhite" id="capacitySpan" style="color:#008474"></span>
                                    <i style='visibility:hidden;padding: 6px;font-weight: bold;float: right;' class="fa fa-times capacityDisable" ></i></a><?php
                                }
                               ?>
                               
                               
                                <div class="panel-dropdown-content <?php if( $value['type'] == 'multi-checkbox-row') { echo "checkboxes"; } ?> <?php if(isset($value['dynamic']) && $value['dynamic']=='yes'){ echo esc_attr('dynamic'); }?>">
                                    <div style="display:flex;flex-direction:row;width:100%;margin-bottom:20px;height:30px;">
                                        <a href="#" style="all:unset;position:absolute;right:0;padding:20px;top:0px;cursor:pointer;border-radius:0px!important;"><i class="fa fa-times"></i></a>
                                        <p><?php 
                                        if($value['name'] === '_standing'){
                                            echo 'Kapasitet';
                                        }else{
                                            echo $value['placeholder']; 
                                        }
                                        ?></p>
                                    </div>
                            <?php }
                            if($value['name'] === '_standing'){
                                $value['type'] = 'mygibb-captest';
                            }
                            
                            $template_loader->set_template_data( $value )->get_template_part( 'search-form/'.$value['type']);
                            


                            if( isset($value['type']) && !in_array($value['type'], array('submit','sortby')) ) { ?>
                            <!-- Panel Dropdown -->
                                    <div class="panel-buttons">
                                        <?php if($value['type'] == 'radius') { ?>
                                            <span class="panel-disable" data-disable="<?php echo esc_attr_e( 'Disable', 'listeo_core' ); ?>" data-enable="<?php echo esc_attr_e( 'Enable', 'listeo_core' ); ?>"><?php esc_html_e('Disable', 'listeo_core'); ?></span>
                                        <?php } else { ?>
                                            <span class="panel-cancel"><?php esc_html_e('Close', 'listeo_core'); ?></span>
                                        <?php } ?>

                                        <button class="panel-apply"><?php esc_html_e('Apply', 'listeo_core'); ?></button>
                                    </div>
                                    <div class="brukFilterKnappWrapper active"><a class="brukFilterKnapp button" onclick="brukFilter(this)">Bruk</a></div>
                                </div>
                            </div>
                        <?php }
                        }
                    } ?>

                <?php echo ($source=='half') ? '' : '</div>' ?>
            <?php }
            } ?>
            <input type="hidden" name="action" value="listeo_get_listings" />
            <!-- More Search Options / End -->
            <?php if($source == 'sidebar' && $ajax_browsing != 'on') {  ?>
                <button class="button fullwidth margin-top-30"><?php esc_html_e('Search','listeo_core') ?></button>
            <?php } ?>

            <?php if(in_array($source, array('home','homebox')) ) { ?>
                <button class="button"><?php esc_html_e('Search', 'listeo_core') ?></button>
            </div>
            <?php } ?>
        <?php if($wrap_with_form == 'yes') { ?>
        </form>
        <?php }
        //if ajax

        $output = ob_get_clean();
        echo $output;

    }

    public function ajax_get_features_from_category(){

        $categories  = (isset($_REQUEST['cat_ids'])) ? $_REQUEST['cat_ids'] : '' ;

        $panel  =  (isset($_REQUEST['panel'])) ? $_REQUEST['panel'] : '' ;
        $success = true;
        ob_start();
        
        if($categories){
            $features = array();
            
            foreach ($categories as $category) {
                if(is_numeric($category)) {
                    $cat_object = get_term_by('id', $category, 'listing_category');
                } else {
                    $cat_object = get_term_by('slug', $category, 'listing_category');
                }
                if($cat_object){
                    $features_temp = get_term_meta($cat_object->term_id,'listeo_taxonomy_multicheck',true);
                    if($features_temp) {
                        $features = array_merge($features,$features_temp);
                    }
                    $features = array_unique($features);

                }
            }


            if($features){
                if($panel != 'false'){ ?>
                    <div class="panel-checkboxes-container">
                    <?php
                        $groups = array_chunk($features, 4, true);

                        foreach ($groups as $group) { ?>

                            <?php foreach ($group as $feature) {
                                $feature_obj = get_term_by('slug', $feature, 'listing_feature');
                                if( !$feature_obj ){
                                    continue;
                                }
                                ?>
                                <div class="panel-checkbox-wrap">
                                    <input form="listeo_core-search-form" id="<?php echo esc_html($feature) ?>" value="<?php echo esc_html($feature) ?>" type="checkbox" name="tax-listing_feature[<?php echo esc_html($feature); ?>]">
                                    <label for="<?php echo esc_html($feature) ?>"><?php echo $feature_obj->name; ?></label>
                                </div>
                            <?php } ?>


                        <?php } ?>

                    </div>
                <?php } else {

                    foreach ($features as $feature) {
                        $feature_obj = get_term_by('slug', $feature, 'listing_feature');
                        if( !$feature_obj ){
                            continue;
                        }?>
                        <input form="listeo_core-search-form" id="<?php echo esc_html($feature) ?>" value="<?php echo esc_html($feature) ?>" type="checkbox" name="tax-listing_feature[<?php echo esc_html($feature); ?>]">
                        <label for="<?php echo esc_html($feature) ?>"><?php echo $feature_obj->name; ?></label>
                    <?php }
                }
            } else {
                if( $cat_object && isset($cat_object->name)) {
                    $success = false; ?>
                <div class="notification notice <?php if($panel){ echo "col-md-12"; } ?>">
                    <p>
                    <?php printf( __( 'Category "%s" doesn\'t have any additional filters', 'listeo_core' ), $cat_object->name )  ?>

                    </p>
                </div>
                <?php } else {
                    $success = false; ?>
                <div class="notification warning"><p><?php esc_html_e('Please choose category to display filters','listeo_core') ?></p> </div>
            <?php }
                }
            } else {
            $success = false; ?>
            <div class="notification warning"><p><?php esc_html_e('Please choose category to display filters','listeo_core') ?></p> </div>
        <?php }

        $result['output'] = ob_get_clean();
        $result['success'] = $success;
        wp_send_json($result);
    }

}
new ExtendedSearch();

?>