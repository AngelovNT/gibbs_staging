<?php
$template_loader = new Listeo_Core_Template_Loader;
$useragent=$_SERVER['HTTP_USER_AGENT'];
$tablet_browser = 0;
$mobile_browser = 0;

if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
    $tablet_browser++;
}

if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
    $mobile_browser++;
}

if ((strpos(strtolower($_SERVER['HTTP_ACCEPT']),'application/vnd.wap.xhtml+xml') > 0) or ((isset($_SERVER['HTTP_X_WAP_PROFILE']) or isset($_SERVER['HTTP_PROFILE'])))) {
    $mobile_browser++;
}

$mobile_ua = strtolower(substr($_SERVER['HTTP_USER_AGENT'], 0, 4));
$mobile_agents = array(
    'w3c ','acs-','alav','alca','amoi','audi','avan','benq','bird','blac',
    'blaz','brew','cell','cldc','cmd-','dang','doco','eric','hipt','inno',
    'ipaq','java','jigs','kddi','keji','leno','lg-c','lg-d','lg-g','lge-',
    'maui','maxo','midp','mits','mmef','mobi','mot-','moto','mwbp','nec-',
    'newt','noki','palm','pana','pant','phil','play','port','prox',
    'qwap','sage','sams','sany','sch-','sec-','send','seri','sgh-','shar',
    'sie-','siem','smal','smar','sony','sph-','symb','t-mo','teli','tim-',
    'tosh','tsm-','upg1','upsi','vk-v','voda','wap-','wapa','wapi','wapp',
    'wapr','webc','winw','winw','xda ','xda-');

if (in_array($mobile_ua,$mobile_agents)) {
    $mobile_browser++;
}

if (strpos(strtolower($_SERVER['HTTP_USER_AGENT']),'opera mini') > 0) {
    $mobile_browser++;
    //Check for tablets on opera mini alternative headers
    $stock_ua = strtolower(isset($_SERVER['HTTP_X_OPERAMINI_PHONE_UA'])?$_SERVER['HTTP_X_OPERAMINI_PHONE_UA']:(isset($_SERVER['HTTP_DEVICE_STOCK_UA'])?$_SERVER['HTTP_DEVICE_STOCK_UA']:''));
    if (preg_match('/(tablet|ipad|playbook)|(android(?!.*mobile))/i', $stock_ua)) {
      $tablet_browser++;
    }
}


if(isset($_GET['check_availability']) && $_GET['check_availability'] == 1){
    $template_loader->get_template_part( 'check-availability','check-availability' );
}else if(isset($_GET['discounts']) && $_GET['discounts'] == 1){
    $template_loader->get_template_part( 'discounts','discounts' );

}else{



if($tablet_browser > 0 || preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4))){
    $template_loader->get_template_part( 'single-listing','mobile' );
}else{



if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header(get_option('header_bar_style','standard') );

$gallery_style = get_post_meta( $post->ID, '_gallery_style', true );

if(empty($gallery_style)) { $gallery_style = get_option('listeo_gallery_type','top'); }

$count_gallery = listeo_count_gallery_items($post->ID);

if($count_gallery < 4 ){
    $gallery_style = 'content';
}
if( get_post_meta( $post->ID, '_gallery_style', true ) == 'top' && $count_gallery == 1 ) {
    $gallery_style = 'none';
}

if ( have_posts() ) :
if( $gallery_style == 'top' ) :
    $template_loader->get_template_part( 'single-partials/single-listing','gallery' );
else: ?>
    <!-- Gradient-->
    <div class="single-listing-page-titlebar"></div>
<?php endif; ?>
<?php
$taxPrice = get_post_meta($post->ID,'_tax')[0]/100;
?>
<!-- Content
================================================== -->
<div class="container">
    <div class="row sticky-wrapper">
        <!-- Sidebar
    ================================================== -->
        <div class="col-lg-4 col-md-4 col-lg-push-8  margin-top-75 sticky">

            <?php if( get_post_meta($post->ID,'_verified',true ) == 'on') : ?>
                <!-- Verified Badge -->
                <div class="verified-badge with-tip" data-tip-content="<?php esc_html_e('Listing has been verified and belongs to the business owner or manager.','listeo_core'); ?>">
                    <i class="sl sl-icon-check"></i> <?php esc_html_e('Verified Listing','listeo_core') ?>
                </div>
            <?php else:
                if(get_option('listeo_claim_page_button')){
                    $claim_page = get_option('listeo_claim_page');?>
                    <div class="claim-badge with-tip" data-tip-content="<?php esc_html_e('Click to claim this listing.','listeo_core'); ?>">
                        <?php
                        $link =  add_query_arg ('subject', get_permalink(), get_permalink($claim_page)) ; ?>

                        <a href="<?php echo $link; ?>"><i class="sl sl-icon-question"></i> <?php esc_html_e('Not verified. Claim this listing!','listeo_core') ?></a>
                    </div>
                <?php }

            endif; ?>
            <?php get_sidebar('listing'); ?>
        </div>
        <!-- Sidebar / End -->
        <?php while ( have_posts() ) : the_post();  ?>
        <div class="col-lg-8 col-md-8 col-lg-pull-4 padding-right-30">

            <!-- Titlebar -->
            <div id="titlebar" class="listing-titlebar">
                <div class="listing-titlebar-title">
                    <h2><a class="back-button-embed" onclick="window.history.back();" style="display:none; font-size: auto;line-height:40px;">
                            <i class="fa fa-arrow-left" style="font-family:'Font Awesome Pro';font-size: 25px;" aria-hidden="true"></i>
                        </a><?php the_title(); ?>
                        <?php
                        $terms = get_the_terms( get_the_ID(), 'listing_category' );
                        if ( $terms && ! is_wp_error( $terms ) ) :
                            $categories = array();
                            foreach ( $terms as $term ) {

                                $categories[] = sprintf( '<a href="%1$s">%2$s</a>',
                                    esc_url( get_term_link( $term->slug, 'listing_category' ) ),
                                    esc_html( $term->name )
                                );
                            }

                            $categories_list = join( ", ", $categories );
                            ?>
                            <span class="listing-tag">
					        <?php  echo ( $categories_list ) ?>
					    </span>
                        <?php endif; ?>
                        <?php $listing_type = get_post_meta( get_the_ID(), '_listing_type', true);
                        switch ($listing_type) {
                            case 'service':
                                $type_terms = get_the_terms( get_the_ID(), 'service_category' );
                                $taxonomy_name = 'service_category';
                                break;
                            case 'rental':
                                $type_terms = get_the_terms( get_the_ID(), 'rental_category' );
                                $taxonomy_name = 'rental_category';
                                break;
                            case 'event':
                                $type_terms = get_the_terms( get_the_ID(), 'event_category' );
                                $taxonomy_name = 'event_category';
                                break;
                            default:
                                # code...
                                break;
                        }
                        if( isset($type_terms) ) {
                            if ( $type_terms && ! is_wp_error( $type_terms ) ) :
                                $categories = array();
                                foreach ( $type_terms as $term ) {
                                    $categories[] = sprintf( '<a href="%1$s">%2$s</a>',
                                        esc_url( get_term_link( $term->slug, $taxonomy_name ) ),
                                        esc_html( $term->name )
                                    );
                                }

                                $categories_list = join( ", ", $categories );
                                ?>
                                <span class="listing-tag">
					        <?php  echo ( $categories_list ) ?>
					    </span>
                            <?php endif;
                        }
                        ?>
                    </h2>
                    <?php if(get_the_listing_address()): ?>
                        <span>
							<a href="#listing-location" class="listing-address">
								<i class="fa fa-map-marker"></i>
								<?php the_listing_address(); ?>
							</a>
						</span>
                    <?php endif; ?>
                    <?php
                    if(!get_option('listeo_disable_reviews')){
                    $rating = get_post_meta($post->ID, 'listeo-avg-rating', true);
                    if(isset($rating) && $rating > 0 ) :
                    $rating_type = get_option('listeo_rating_type','star');
                    if($rating_type == 'numerical') { ?>
                    <div class="numerical-rating" data-rating="<?php $rating_value = esc_attr(round($rating,1)); printf("%0.1f",$rating_value); ?>">
                        <?php } else { ?>
                        <div class="star-rating" data-rating="<?php echo $rating; ?>">
                            <?php } ?>
                            <?php $number = listeo_get_reviews_number($post->ID);  ?>
                            <div class="rating-counter"><a href="#listing-reviews">(<?php printf( _n( '%s review', '%s reviews', $number,'listeo_core' ), number_format_i18n( $number ) );  ?>)</a></div>
                        </div>
                        <?php endif;
                        }?>
                    </div>

                </div>
                <!-- Content
                ================================================== -->
                <?php
                if($gallery_style == 'none' ) :
                    $gallery = get_post_meta( $post->ID, '_gallery', true );
                    if(!empty($gallery)) :

                        foreach ( (array) $gallery as $attachment_id => $attachment_url ) {
                            $image = wp_get_attachment_image_src( $attachment_id, 'listeo-gallery' );
                            echo '<img src="'.esc_url($image[0]).'" class="single-gallery margin-bottom-40" style="margin-top:-30px;"></a>';
                        }

                    endif;
                endif;

                if ($count_gallery > 1 && $count_gallery < 4){
                    $template_loader->get_template_part( 'single-partials/single-listing','gallery-custom' );
                } ?>


                <!-- Listing Nav -->
                <div id="listing-nav" class="listing-nav-container">
                    <ul class="listing-nav">
                        <li><a href="#listing-overview" class="active"><?php esc_html_e('Overview','listeo_core'); ?></a></li>
<!--                        --><?php //if($count_gallery > 0 && $gallery_style == 'content') : ?><!--<li><a href="#listing-gallery">--><?php //esc_html_e('Gallery','listeo_core'); ?><!--</a></li>-->
<!--                        --><?php //endif;
                        $_menu = get_post_meta( get_the_ID(), '_menu_status', 1 );

                        if(!empty($_menu)) {
                            $_bookable_show_menu =  get_post_meta(get_the_ID(), '_hide_pricing_if_bookable',true);
                            if(!$_bookable_show_menu){ ?>
                                <li><a href="#listing-pricing-list"><?php esc_html_e('Pricing','listeo_core'); ?></a></li>
                            <?php } ?>

                        <?php }

                        $video = get_post_meta( $post->ID, '_video', true );
                        if(!empty($video)) :  ?>
                            <li><a href="#listing-video"><?php esc_html_e('Video','listeo_core'); ?></a></li>
                        <?php endif;
                        $latitude = get_post_meta( $post->ID, '_geolocation_lat', true );
                        if(!empty($latitude)) :  ?>
                            <li><a href="#listing-location"><?php esc_html_e('Location','listeo_core'); ?></a></li>
                        <?php
                        endif;
                        if(!get_option('listeo_disable_reviews')){
                            $reviews = get_comments(array(
                                'post_id' => $post->ID,
                                'status' => 'approve' //Change this to the type of comments to be displayed
                            ));
                            if ( $reviews ) : ?>
                                <li><a href="#listing-reviews"><?php esc_html_e('Reviews','listeo_core'); ?></a></li>
                            <?php endif; ?>
                            <li><a href="#add-review"><?php esc_html_e('Add Review','listeo_core'); ?></a></li>
                        <?php } ?>
                    </ul>
                </div>

                <!-- Overview -->
                <div id="listing-overview" class="listing-section">
                    <?php $template_loader->get_template_part( 'single-partials/single-listing','main-details' );  ?>

                    <!-- Description -->

                    <?php the_content(); ?>
                    <?php $template_loader->get_template_part( 'single-partials/single-listing','socials' );  ?>

                    <?php
                    if(get_post_meta( $post->ID , '_booking_status',true) == 'on'):
                        if(get_post_custom_values($key = '_category')[0] == "utstr"):
                            include("single-partials/equipment-calendar.php");
                        endif;
                    endif; ?>

                    <?php if(!empty(get_post_custom_values($key = '_standing')[0])
                || !empty(get_post_custom_values($key = '_classroom')[0])
                || !empty(get_post_custom_values($key = '_banquet')[0])
                || !empty(get_post_custom_values($key = '_coronares')[0])
                || !empty(get_post_custom_values($key = '_captest')[0])
                || !empty(get_post_custom_values($key = '_theatre')[0])
                || !empty(get_post_custom_values($key = '_horseshoe')[0])
                || !empty(get_post_custom_values($key = '_squarefeet')[0])
                ){ ?>
                    

                <div id="listing-capacity-list" class="listing-section capacity">
                    <h3 class="listing-desc-headline margin-top-70 margin-bottom-30">Kapasitet</h3>
                    <div class="row" style="padding: 10px 0px 10px 0px;">
                        <?php if(isset(get_post_custom_values($key = '_standing')[0])){ ?>
                        <div class="col-md-3 standing" style="text-align:center;">
                            <img style="width: 15px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/standing.svg" alt="standing">
                            <h5>Maks kapasitet</h5>
                            <h5><?php echo get_post_custom_values($key = '_standing')[0]; ?></h5>
                        </div>

                        <?php } ?>

                        <?php if(isset(get_post_custom_values($key = '_classroom')[0])){ ?>
                        <div class="col-md-3 classroom" style="text-align:center;">
                            <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/classroom.svg" alt="classroom">
                            <h5>Klasserom</h5>
                            <h5><?php echo get_post_custom_values($key = '_classroom')[0]; ?></h5>
                        </div>

                        <?php } ?>

                        <?php if(isset(get_post_custom_values($key = '_banquet')[0])){ ?>
                        <div class="col-md-3 banquet" style="text-align:center;">
                            <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/banquet.svg" alt="banquet">
                            <h5>Banquet</h5>
                            <h5><?php echo get_post_custom_values($key = '_banquet')[0]; ?></h5>
                        </div>

                        <?php } ?>

                        <?php if(isset(get_post_custom_values($key = '_coronares')[0])){ ?>
                        <div class="col-md-3 coronares" style="text-align:center;">
                            <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/coronares5.svg" alt="coronares5">
                            <h5>Korona plass</h5>
                            <h5><?php echo get_post_custom_values($key = '_coronares')[0]; ?></h5>
                            <i style="left: 80%; position: absolute;" class="tip" data-tip-content="Dette er kapasiteten til lokalet med dagens korona restriksjoner"><div class="tip-content">Dette er kapasiteten til lokalet med dagens korona restriksjoner</div></i>
                        </div>
                        

                        <?php } ?>


                    </div>
                    <div class="row" style="padding: 10px 0px 10px 0px;">
                        <?php if(isset(get_post_custom_values($key = '_captest')[0])){ ?>
                        <div class="col-md-3 sitting" style="text-align:center;">
                            <img style="width: 20px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/sitting.svg" alt="sitting">
                            <h5>Sittende</h5>
                            <h5><?php echo get_post_custom_values($key = '_captest')[0]; ?></h5>
                        </div>

                        <?php } ?>

                        <?php if(isset(get_post_custom_values($key = '_theatre')[0])){ ?>
                        <div class="col-md-3 theatre" style="text-align:center;">
                            <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/theatre.svg" alt="theatre">
                            <h5>Teater</h5>
                            <h5><?php echo get_post_custom_values($key = '_theatre')[0]; ?></h5>
                        </div>

                        <?php } ?>

                        <?php if(isset(get_post_custom_values($key = '_horseshoe')[0])){ ?>
                        <div class="col-md-3 horseshoe" style="text-align:center;">
                            <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/horseshoe.svg" alt="horseshoe">
                            <h5>Banquet</h5>
                            <h5><?php echo get_post_custom_values($key = '_horseshoe')[0]; ?></h5>
                        </div>

                        <?php } ?>

                        <?php if(isset(get_post_custom_values($key = '_squarefeet')[0])){ ?>
                        <div class="col-md-3 squarefeet" style="text-align:center;">
                            <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/kvm.svg" alt="squarefeet">
                            <h5>Areal</h5>
                            <h5><?php echo get_post_custom_values($key = '_squarefeet')[0]; ?></h5>
                        </div>

                        <?php } ?>


                    </div>
                </div>

                <?php } ?>
                    <?php $template_loader->get_template_part( 'single-partials/single-listing','features' );  ?>
                </div>

<!--                --><?php //if( $count_gallery > 0 && $gallery_style == 'content') : $template_loader->get_template_part( 'single-partials/single-listing','gallery-content' ); endif; ?>
                <div id="listing-pricing-list" class="listing-section time-price">
                    <h3 class="listing-desc-headline margin-top-70 margin-bottom-30">Priser</h3>
                    <div class="pricing-list-container">
                        <ul class="pricing-menu-no-title">
                            <?php if( (get_post_custom_values($key = '_hour_price')[0] !== '') && (get_post_custom_values($key = '_hour_price')[0] !== '0')):?>
                            <li>
                                <h5>Timepris</h5>
                                <span class="js-hour-price" data-price="<?php
                                $timePriceWithTax = ($taxPrice * get_post_custom_values($key = '_hour_price')[0])+get_post_custom_values($key = '_hour_price')[0];
                                echo get_post_custom_values($key = '_hour_price')[0]; ?>"><?php echo $timePriceWithTax; ?> kr ink. mva</span>
                            </li>
                            <?php endif;
                            if( (get_post_custom_values($key = '_normal_price')[0] !== '') && (get_post_custom_values($key = '_normal_price')[0] !== '0')):?>
                            <li>
                                <h5>Dagspris Man-Fre</h5>
                                    <span class="js-daily-price" data-price="<?php
                                    $dailyPriceWithTax = ($taxPrice * get_post_custom_values($key = '_normal_price')[0])+get_post_custom_values($key = '_normal_price')[0];
                                    echo get_post_custom_values($key = '_normal_price')[0]; ?>"><?php echo $dailyPriceWithTax; ?> kr ink. mva</span>
                            </li>
                            <?php endif;
                            if( (get_post_custom_values($key = '_weekday_price')[0] !== '') && (get_post_custom_values($key = '_weekday_price')[0] !== '0')):?>
                            <li>
                                <h5>Dagspris Lør-Søn</h5>
                                    <span class="js-weekly-price" data-price="<?php
                                    $weeklyPriceWithTax = ($taxPrice * get_post_custom_values($key = '_weekday_price')[0])+get_post_custom_values($key = '_weekday_price')[0];
                                    echo get_post_custom_values($key = '_weekday_price')[0]; ?>"><?php echo $weeklyPriceWithTax; ?> kr ink. mva</span>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php $template_loader->get_template_part( 'single-partials/single-listing','pricing' );  ?>
                </div>

                <div class="minHours" style="display:none;">
                    <span data-min="<?php echo get_post_custom_values($key = '_min_hours')[0]; ?>"></span>
                </div>
                <div class="minDays" style="display:none;">
                    <span data-min="<?php echo get_post_custom_values($key = '_min_days')[0]; ?>"></span>
                </div>

                <?php $template_loader->get_template_part( 'single-partials/single-listing','opening' );  ?>
                <?php $template_loader->get_template_part( 'single-partials/single-listing','video' );  ?>
                <?php $template_loader->get_template_part( 'single-partials/single-listing','location' );  ?>
                <div class="stuffPdf" style="margin-bottom: 70px;">
                    <?php ?>
                    <h3 style="margin-bottom: 30px;">Tilleggsinformasjon</h3>
                    <hr/>
                    <div id="stuffPdfLinks">
                        <?php for ($i = 0; $i < 5; $i++) {
                            $link = get_post_custom_values($key = '_stuff_pdf_dokument'.$i)[0];
                            $path = explode("/", $link);
                            $linkName = end($path);
                            if($link != null){ ?>
                                <i class='fa fa-file-download'></i><span style='margin-left:5px;'><a style='color:#0C7868;' target='_blank' href='<?php echo $link?>'><?php echo $linkName ?></a></span><br>
                            <?php }
                        }?>
                    </div>
                </div>

                <div class="pdfDoc" style="margin-bottom: 70px;">
                    <h3 style="margin-bottom: 30px;">Utleier krever at du har lest og godkjent betingelser før forespørsel kan sendes</h3>
                    <hr/>
                    <div id="pdfLinks">
                        <?php for ($i = 0; $i < 10; $i++) {
                            $link = get_post_custom_values($key = '_pdf_document'.$i)[0];
                            $path = explode("/", $link);
                            $linkName = end($path);
                            if($link != null){ ?>
                                <i class='fa fa-file-download'></i><span style='margin-left:5px;'><a style='color:#0C7868;' target='_blank' href='<?php echo $link?>'><?php echo $linkName ?></a></span><br>
                            <?php }
                        }?>
                    </div>
                </div>

                <?php if(!get_option('listeo_disable_reviews')){
                    $template_loader->get_template_part( 'single-partials/single-listing','reviews' ); } ?>

                <div class="categoryName" style="display:none;">
                    <span data-cat="<?php echo get_post_custom_values($key = '_category')[0]; ?>"></span>
                </div>
            </div>
            <?php endwhile; // End of the loop. ?>


        </div>
    </div>


    <div class="container" style="margin-bottom: 10%;">
        <div class="row text-center margin-bottom-30">
            <h3>Andre annonser av samme bruker</h3>
        </div>
        <?php
            $template_loader->set_template_data( $post )->get_template_part( 'listing-cards','listing-cards' );
        ?>
    </div>



        <?php else : ?>

        <?php get_template_part( 'content', 'none' ); ?>

    <?php endif; ?>


    <?php get_footer(); ?>
    <script>
        jQuery(document).ready(function(){

            if(jQuery('#pdfLinks').children().length == 0){
                jQuery('.pdfDoc').hide();
            }

            if(jQuery('#stuffPdfLinks').children().length == 0){
                jQuery('.stuffPdf').hide();
            }
        });
    </script>
    <?php   }
}   ?>
