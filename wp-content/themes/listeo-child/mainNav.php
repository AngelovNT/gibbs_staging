<?php

if(is_user_logged_in()){

     global $post;
     $logoutOrlogIn = '<ul id="%1$s" class="%2$s">%3$s<li class="profile-icon';
     $ancestors = get_post_ancestors($post->ID);
     if(in_array(get_page_by_title('Min Gibbs')->ID, $ancestors) || get_page_by_title('Min Gibbs')->ID == $post->ID){
        $logoutOrlogIn .= " current-page-ancestor";
     }
     $logoutOrlogIn .= '"><a href="' . get_permalink(get_page_by_title('Min Gibbs')) . '">Min gibbs</a></li></ul>';

     wp_nav_menu( array(
     	'theme_location' => 'main-nav',
     	'container_class' => $navWrapper,
          'items_wrap' => $logoutOrlogIn));

} else {

     $isTopMenu = ($navWrapper == 'main-nav');

     ?>

	<div class="<?php echo $navWrapper; ?>" <?php if($isTopMenu) { echo 'style="width:250px"'; } ?> >
		<ul id="menu-new-main-menu" class="menu">
			<?php
		         global $post;
                   $ancestors = get_post_ancestors($post->ID);
                   $homeShouldBeActive = (is_home() || is_front_page());
                   $profileShouldBeActive = (in_array(get_page_by_title('Min Gibbs')->ID, $ancestors) || get_page_by_title('Min Gibbs')->ID == $post->ID);
			?>
			<li <?php if($isTopMenu) { echo 'style="text-align:left;"'; } ?> class="home-icon <?php if($homeShouldBeActive) {echo ' current-page-ancestor';} ?>"><a <?php if($isTopMenu) {echo 'style="padding-left:25px;" '; } ?> href="<?php echo get_home_url(); ?>">Utforsk</a></li>
			<li <?php if($isTopMenu) { echo 'style="text-align:left;"'; } ?> class="profile-icon  <?php if($profileShouldBeActive) {echo ' current-page-ancestor';} ?>"><a <?php if($isTopMenu) {echo 'style="padding-left:25px;" '; } ?> href="<?php echo wp_login_url(); ?>">Logg inn</a></li>
		</ul>
	</div>

<?php }
