<!-- Content
================================================== -->
<?php $gallery = get_post_meta( $post->ID, '_gallery', true );
$count_gallery = listeo_count_gallery_items($post->ID);



if(!empty($gallery)) : ?>
    <!-- Slider -->
    <div id="listing-gallery" class="listing-section">
        <div class="row margin-bottom-20">
            <?php
            foreach ( (array) $gallery as $attachment_id => $attachment_url ) {
                $image = wp_get_attachment_image_src( $attachment_id, 'listeo-gallery' );?>
                <div class="mySlides" style="display: none">
                    <img src="<?php echo esc_url($image[0])?>" style="width:100%">
                </div>
            <?php } ?>
        </div>

        <div class="row margin-bottom-20">
            <?php if($count_gallery == 3) {
                $counter = 1 ?>
                <?php foreach ( (array) $gallery as $attachment_id => $attachment_url ) {
                    $image = wp_get_attachment_image_src( $attachment_id, 'listeo-gallery' );?>
                    <div class="col-md-4 col-xs-4" style="padding: 0">
                        <img class="demo cursor" style="width:100%" src="<?php echo esc_url($image[0])?>" onclick="currentSlide(<?php echo $counter?>)">
                    </div>
                    <?php $counter++; } ?>
            <?php }else{
                $counter = 1 ?>
                <?php foreach ( (array) $gallery as $attachment_id => $attachment_url ) {
                    $image = wp_get_attachment_image_src( $attachment_id, 'listeo-gallery' );?>
                    <div class="col-md-4 col-xs-4" style="padding: 0">
                        <img class="demo cursor" style="width:100%" src="<?php echo esc_url($image[0])?>" onclick="currentSlide(<?php echo $counter?>)">
                    </div>
                    <?php $counter++; } ?>
            <?php } ?>
        </div>
    </div>

<?php endif; ?>

<script>
    let slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) {
        showSlides(slideIndex += n);
    }

    function currentSlide(n) {
        showSlides(slideIndex = n);
    }

    function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("demo");
        let captionText = document.getElementById("caption");
        if (n > slides.length) {slideIndex = 1}
        if (n < 1) {slideIndex = slides.length}
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex-1].style.display = "block";
        dots[slideIndex-1].className += " active";
        captionText.innerHTML = dots[slideIndex-1].alt;
    }
</script>