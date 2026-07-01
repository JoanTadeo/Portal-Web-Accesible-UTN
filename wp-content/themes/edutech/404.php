<?php
$options = _WSH()->option();
    get_header(); 
?>

<!-- Inner Page Main Banner __________________ -->
<div class="inner-page-banner" style="background-image:url('<?php echo esc_url(get_template_directory_uri(). '/images/inner-page/1.jpg')?>');">
    <div class="opacity">
        <div class="container">
            <h2><?php esc_html_e('404', 'edutech');?></h2>
        </div> <!-- /.container -->
    </div> <!-- /.opacity -->
</div> <!-- /.inner-page-banner -->
<!-- Page Breadcrum __________________________ -->
<div class="page-breadcrum">
    <div class="container">
        <?php echo wp_kses_post(edutech_get_the_breadcrumb()); ?>
    </div> <!-- /.container -->
</div>

<!-- Error Page ___________________________ -->
<div class="container">
	<div class=" error_page">
    <h2 class="p_color"><?php esc_html_e('4', 'edutech');?><img src="<?php echo esc_url(get_template_directory_uri(). '/images/404.png');?>" alt="<?php esc_attr_e('404 icon', 'edutech');?>"><?php esc_html_e('4', 'edutech');?></h2>
    <h3><?php esc_html_e('ERROR!', 'edutech');?></h3>
    <p><?php esc_html_e('Sorry, we could not find the content you were looking for', 'edutech');?></p>
    <div>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="tran3s p_color_bg"><i class="fa fa-long-arrow-left" aria-hidden="true"></i><?php esc_html_e('Go Back Home', 'edutech');?></a>
    </div>
    </div>
</div>
 		

<!--  Your Blog Content End Here -->  		
<?php get_footer(); ?>