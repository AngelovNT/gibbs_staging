<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$template_loader = new Listeo_Core_Template_Loader;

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
if( $gallery_style == 'top' ) : ?>

    					<div id="topKategoriDisplayer" style="flex-direction:row;height:45px;border-bottom:1px solid rgba(0,0,0,.09);">
						<a style="z-index:500;float:left;padding:5px 20px 0px 20px;pointer-events:auto;line-height:40px;" onclick="window.history.back();"><i class="fa fa-chevron-left"></i></a>
						<p  onclick="showChooseCategories()" style="height:100%;text-align:center;width:100%;margin-left:-50px;line-height:45px">
                            <?php the_title(); ?>
						</p>
					</div>

<?php     $template_loader->get_template_part( 'single-partials/single-listing','gallery' );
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

        <?php while ( have_posts() ) : the_post();  ?>
        <div class="col-lg-8 col-md-8 col-lg-pull-4 padding-right-30">

            <!-- Titlebar -->
            <div id="titlebar" class="listing-titlebar">
                <div class="listing-titlebar-title">
                    <h2 class="col-md-12">
                        <?php the_title(); ?>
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
                            <span class="listing-tag col-md-12" style="margin: 0">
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
                <!-- Overview -->
                <div id="listing-overview" class="listing-section">
                    <?php $template_loader->get_template_part( 'single-partials/single-listing','main-details' );  ?>
                    <!-- Description -->

                    <?php the_content(); ?>
                    <?php $template_loader->get_template_part( 'single-partials/single-listing','socials' );  ?>

                    <?php if(get_post_custom_values($key = '_category')[0] == "utstr"):
                        include("single-partials/equipment-calendar.php");
                    endif;?>

                    <?php if(!empty(get_post_custom_values($key = '_standing')[0])
                        || !empty(get_post_custom_values($key = '_classroom')[0])
                        || !empty(get_post_custom_values($key = '_banquet')[0])
                        || !empty(get_post_custom_values($key = '_coronares')[0])
                        || !empty(get_post_custom_values($key = '_captest')[0])
                        || !empty(get_post_custom_values($key = '_theatre')[0])
                        || !empty(get_post_custom_values($key = '_horseshoe')[0])
                        || !empty(get_post_custom_values($key = '_squarefeet')[0])
                    ){ ?>


                        <div id="listing-capacity-list" class="listing-section capacity" style="width: 97%;">
                            <h3 class="listing-desc-headline margin-top-70 margin-bottom-30">Kapasitet</h3>
                            <div class="row" style="padding: 10px 0px 10px 0px;">
                                <?php if(isset(get_post_custom_values($key = '_standing')[0])){ ?>
                                    <div class="col-md-3 col-xs-3 standing" style="text-align:center;">
                                        <img style="width: 15px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/standing.svg" alt="standing">
                                        <h5>Maks kapasitet</h5>
                                        <h5><?php echo get_post_custom_values($key = '_standing')[0]; ?></h5>
                                    </div>

                                <?php } ?>

                                <?php if(isset(get_post_custom_values($key = '_classroom')[0])){ ?>
                                    <div class="col-md-3 col-xs-3 classroom" style="text-align:center;">
                                        <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/classroom.svg" alt="classroom">
                                        <h5>Klasserom</h5>
                                        <h5><?php echo get_post_custom_values($key = '_classroom')[0]; ?></h5>
                                    </div>

                                <?php } ?>

                                <?php if(isset(get_post_custom_values($key = '_banquet')[0])){ ?>
                                    <div class="col-md-3 col-xs-3 banquet" style="text-align:center;">
                                        <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/banquet.svg" alt="banquet">
                                        <h5>Banquet</h5>
                                        <h5><?php echo get_post_custom_values($key = '_banquet')[0]; ?></h5>
                                    </div>

                                <?php } ?>

                                <?php if(isset(get_post_custom_values($key = '_coronares')[0])){ ?>
                                    <div class="col-md-3 col-xs-3 coronares" style="text-align:center;">
                                        <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/coronares5.svg" alt="coronares5">
                                        <h5>Korona plass</h5>
                                        <h5><?php echo get_post_custom_values($key = '_coronares')[0]; ?></h5>
                                        <i style="left: 10%; position: absolute;" class="tip" data-tip-content="Dette er kapasiteten til lokalet med dagens korona restriksjoner"></i>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="row" style="padding: 10px 0px 10px 0px;">
                                <?php if(isset(get_post_custom_values($key = '_captest')[0])){ ?>
                                    <div class="col-md-3 col-xs-3 sitting" style="text-align:center;">
                                        <img style="width: 20px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/sitting.svg" alt="sitting">
                                        <h5>Sittende</h5>
                                        <h5><?php echo get_post_custom_values($key = '_captest')[0]; ?></h5>
                                    </div>

                                <?php } ?>

                                <?php if(isset(get_post_custom_values($key = '_theatre')[0])){ ?>
                                    <div class="col-md-3 col-xs-3 theatre" style="text-align:center;">
                                        <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/theatre.svg" alt="theatre">
                                        <h5>Teater</h5>
                                        <h5><?php echo get_post_custom_values($key = '_theatre')[0]; ?></h5>
                                    </div>

                                <?php } ?>

                                <?php if(isset(get_post_custom_values($key = '_horseshoe')[0])){ ?>
                                    <div class="col-md-3 col-xs-3 horseshoe" style="text-align:center;">
                                        <img style="width: 30px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/horseshoe.svg" alt="horseshoe">
                                        <h5>Banquet</h5>
                                        <h5><?php echo get_post_custom_values($key = '_horseshoe')[0]; ?></h5>
                                    </div>

                                <?php } ?>

                                <?php if(isset(get_post_custom_values($key = '_squarefeet')[0])){ ?>
                                    <div class="col-md-3 col-xs-3 squarefeet" style="text-align:center;">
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
                <?php $template_loader->get_template_part( 'single-partials/single-listing','video' );  ?>

                <div id="listing-pricing-list" class="listing-section time-price" style="margin-top: 30px">
                    <h3 class="listing-desc-headline margin-bottom-30">Standard priser</h3>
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
                <?php $template_loader->get_template_part( 'single-partials/single-listing','location' );  ?>
                <div class="stuffPdf" style="margin-bottom: 30px;margin-top: 25px;">
                    <h4 style="margin-bottom: 30px;">Tilleggsinformasjon</h4>
                    <hr/>
                    <div id="stuffPdfLinks">
                        <?php for ($i = 0; $i < 5; $i++) {
                            $link = get_post_custom_values($key = '_stuff_pdf_dokument'.$i)[0];
                            $path = explode("/", $link);
                            $linkName = end($path);
                            if($link != null){ ?>
                                <i class='fa fa-file-pdf-o'></i><span style='margin-left:5px;'><a style='color:#4982B9;' target='_blank' href='<?php echo $link?>'><?php echo $linkName ?></a></span><br>
                            <?php }
                        }?>
                    </div>
                </div>

                <div class="pdfDoc" style="margin-bottom: 30px;">
                    <h4 style="margin-bottom: 30px;font-weight: bolder">Utleier krever at du har lest og godkjent betingelser før forespørsel kan sendes</h4>
                    <hr/>
                    <div id="pdfLinks">
                        <?php for ($i = 0; $i < 10; $i++) {
                            $link = get_post_custom_values($key = '_pdf_document'.$i)[0];
                            $path = explode("/", $link);
                            $linkName = end($path);
                            if($link != null){ ?>
                                <i class='fa fa-file-pdf-o'></i><span style='margin-left:5px;'><a style='color:#4982B9;' target='_blank' href='<?php echo $link?>'><?php echo $linkName ?></a></span><br>
                            <?php }
                        }?>
                    </div>
                </div>

                <div class="categoryName" style="display:none;">
                    <span data-cat="<?php echo get_post_custom_values($key = '_category')[0]; ?>"></span>
                </div>
            </div>
            <?php endwhile; // End of the loop. ?>

            <!-- Sidebar
================================================== -->
            <div class="col-lg-4 col-md-4 col-lg-push-8  margin-top-20 sticky">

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

            <div class="col-lg-8 col-md-8 col-lg-pull-4 padding-right-30">
            <?php if(!get_option('listeo_disable_reviews')){
                $template_loader->get_template_part( 'single-partials/single-listing','reviews' ); } ?>
            </div>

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


    <?php get_footer('listing'); ?>
    <script>
        jQuery('#add-review').css('margin-top','0px');
        jQuery('#listing-video h3').css('margin-top','20px');
        jQuery('#listing-video h3').css('margin-top','20px');
        jQuery('#listing-gallery h3').css('margin-top','20px');
        jQuery('#listing-location h3').css('margin-top','20px');

        <?php for ($i = 0; $i < 10; $i++) {
        $link = get_post_custom_values($key = '_pdf_document'.$i)[0];
        if($link != null){ ?>
        localStorage.setItem('_pdf_document'+<?php echo $i ?>, '<?php echo $link?>',);
        <?php }else{?>
        localStorage.setItem('_pdf_document'+<?php echo $i ?>, '');
        <?php }
        }?>

        if(jQuery('#pdfLinks').children().length == 0){
            jQuery('.pdfDoc').hide();
        }

        if(jQuery('#stuffPdfLinks').children().length == 0){
            jQuery('.stuffPdf').hide();
        }

    </script>