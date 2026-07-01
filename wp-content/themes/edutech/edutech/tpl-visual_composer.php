<?php /* Template Name: VC Page */
	get_header() ;
	$meta = _WSH()->get_meta('_bunch_header_settings');
	$bg = edutech_set($meta, 'header_img');
	$title = edutech_set($meta, 'header_title');
?>
<?php if(edutech_set($meta, 'breadcrumb')):?>
<!-- Inner Page Main Banner __________________ -->
<div class="inner-page-banner" <?php if($bg):?>style="background-image:url('<?php echo esc_attr($bg)?>');"<?php endif;?>>
    <div class="opacity">
        <div class="container">
            <h2><?php if($title) echo wp_kses_post($title); else wp_title('');?></h2>
        </div> <!-- /.container -->
    </div> <!-- /.opacity -->
</div> <!-- /.inner-page-banner -->

<!-- Page Breadcrum __________________________ -->
<div class="page-breadcrum">
    <div class="container">
        <?php echo wp_kses_post(edutech_get_the_breadcrumb()); ?>
    </div> <!-- /.container -->
</div>
    
<?php endif;?>
<?php while( have_posts() ): the_post(); ?>
    <?php the_content(); ?>
<?php endwhile;  ?>
<?php get_footer() ; ?>