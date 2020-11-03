<?php /* Template Name: halfmap */ 
get_header('split');?>
<?php 
$template_loader = new Listeo_Core_Template_Loader; 
echo 'here';
$template_loader->get_template_part( 'archive-listing-split' );
  ?>
