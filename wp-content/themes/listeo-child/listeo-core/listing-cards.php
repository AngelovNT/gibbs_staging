<?php
$template_loader = new Listeo_Core_Template_Loader;
$author_id=$post->post_author;
$args = array(
    'author'        =>  $author_id,
    'post_type'     =>  'listing',
    'post_status'   =>  'publish',
    'exclude'      =>   $post->ID,
    'orderby'       =>  'post_date',
    'order'         =>  'ASC',
    'posts_per_page'=>  3
);

$posts = get_posts( $args );
$gallery = (array) get_post_meta( $post->ID, '_gallery', true );
foreach($posts as $post){
    $is_featured = listeo_core_is_featured($post->ID);
    $gallery = (array) get_post_meta( $post->ID, '_gallery', true );
    $ids = array_keys($gallery);
?>
<div class="col-md-4 col-sm-4">
    <div style="margin-bottom: 0" class="listing-item-container listing-geo-data  list-layout <?php echo esc_attr('listing-type-'.$listing_type) ?>" <?php echo listeo_get_geo_data($post); ?> >
        <div class="listing-item <?php if($is_featured){ ?>featured-listing<?php } ?>" style="cursor:default;">
            <!-- Image -->
            <div class="listing-item-image">

                <a href="<?php the_permalink(); ?>" style="z-index:2;position:absolute;height:100%;width:100%;"><?php
                    $image = wp_get_attachment_image_src( $ids[0], 'listeo-gallery' ); ?>
                    <img class="fade" style="z-index:1;" src="<?php echo esc_attr($image[0]); ?>">
                </a>

                <?php

                $terms = get_the_terms( get_the_ID(), 'listing_category' );

                if ( $terms && ! is_wp_error( $terms ) ) :

                    $main_term = array_pop($terms); ?>

                    <span class="tag"><?php echo $main_term->name; ?></span>

                <?php endif; ?>

            </div>
        </div>
    </div>
    <div class="card-body" style="text-align:center;">
        <h3>
            <?php the_title(); ?>
            <?php if( get_post_meta($post->ID,'_verified',true ) == 'on') : ?><i class="verified-icon"></i><?php endif; ?>
        </h3>
        <span><?php the_listing_location_link($post->ID, false); ?></span>

        <?php if($listing_type  == 'event' || get_the_listing_price_range() ) : ?>

        <div class="listing-list-small-badges-container">
            <?php  endif; ?>
            <?php if(get_the_listing_price_range()): ?>
                <div class="listing-small-badge pricing-badge"><i class="fa fa-<?php echo esc_attr(get_option('listeo_price_filter_icon','tag')); ?>"></i><?php echo get_the_listing_price_range(); ?></div>
            <?php endif; ?>
            <?php if(isset(get_post_custom_values($key = '_coronares')[0]) || isset(get_post_custom_values($key = '_standing')[0])){ ?>
                <div class="row" style="margin: 5px 0 5px 0px">
                    <?php if(isset(get_post_custom_values($key = '_standing')[0]) and !empty(get_post_custom_values($key = '_standing')[0])){?>
                        <div class="listing-small-badge pricing-badge">
                            <i style="font-style: normal;color: white;background: #008474" class="fa fa-users"></i>
                            <span style="font-size: 12px;"><?php echo get_post_custom_values($key = '_standing')[0] ?> - maks kapasitet</span>
                        </div>
                    <?php } ?>
                </div>
                <div class="row" style="margin: 5px 0 5px 0px">
                    <?php if(isset(get_post_custom_values($key = '_coronares')[0]) and !empty(get_post_custom_values($key = '_coronares')[0])){ ?>
                        <div class="listing-small-badge pricing-badge" style="padding: 0">
                            <img style="width: 20px;height: 20px;margin: 2px 0 6px 3px;" src="https://www.gibbs.no/wp-content/uploads/2020/10/coronares2.png" alt="coronares">
                            <span style="font-size: 12px;padding-left: 5px;"><?php echo get_post_custom_values($key = '_coronares')[0] ?> - korona kapasitet</span>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
            <?php

            if( $listing_type  == 'event') {

                $date_format = listeo_date_time_wp_format_php();

                $_event_datetime = get_post_meta($post->ID,'_event_date', true);
                if($_event_datetime) {
                    $_event_date = list($_event_datetime) = explode(' ', $_event_datetime);

                    if($_event_date) :

                        //Dates in the m/d/y or d-m-y formats are disambiguated by looking at the separator between the various components: if the separator is a slash (/), then the American m/d/y is assumed; whereas if the separator is a dash (-) or a dot (.), then the European d-m-y format is assumed.

                        if(substr($date_format, 0, 1) === 'd'){

                            $_event_date[0] = str_replace('/', '-', $_event_date[0]);

                        }

                        ?>

                        <div class="listing-small-badge"><i class="fa fa-calendar-check-o"></i><?php echo esc_html(date($date_format, strtotime($_event_date[0]))); ?></div> <br>

                    <?php endif;

                }

            }  ?>

            <?php if($listing_type  == 'event' || get_the_listing_price_range() ) : ?>
        </div>
    <?php  endif; ?>
    </div>
</div>
<?php }