<?php $options = _WSH()->option();
	get_header();
	$settings  = edutech_set(edutech_set(get_post_meta(get_the_ID(), 'bunch_page_meta', true) , 'bunch_page_options') , 0);
	$meta = _WSH()->get_meta('_bunch_layout_settings');
	$meta1 = _WSH()->get_meta('_bunch_header_settings');
	if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
	$layout = edutech_set( $meta, 'layout', 'full' );
	$sidebar = edutech_set( $meta, 'sidebar', 'blog-sidebar' );
	$classes = ( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) ? ' col-lg-12 col-md-12 col-sm-12 col-xs-12 ' : ' col-lg-8 col-md-8 col-sm-12 col-xs-12 ' ;
	$bg = edutech_set($meta, 'header_img');
	$title = edutech_set($meta, 'header_title');
?>
<!-- Inner Page Main Banner __________________ -->
<div class="inner-page-banner" <?php if($bg):?>style="background-image:url('<?php echo esc_url($bg)?>');"<?php endif;?>>
    <div class="opacity">
        <div class="container">
            <h2><?php if($title) echo wp_kses_post($title); else wp_title('');?></h2>
        </div> <!-- /.container -->
    </div> <!-- /.opacity -->
</div> <!-- /.inner-page-banner -->

<!-- Page Breadcrum __________________________ -->
<div class="page-breadcrum bg-white">
    <div class="container">
        <?php echo wp_kses_post(edutech_get_the_breadcrumb()); ?>
    </div> <!-- /.container -->
</div>

<div class="blog-v2 blog-details-page bg-white">
    <div class="container">
        <div class="row">
            
            <!-- sidebar area -->
			<?php if( $layout == 'left' ): ?>
			<?php if ( is_active_sidebar( $sidebar ) ) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 sidebarOne">        
				<div class="wrapper-left">
					<?php dynamic_sidebar( $sidebar ); ?>
				</div>
            </div>
			<?php } ?>
			<?php endif; ?>
            
            <!--Content Side-->	
            <div class="<?php echo esc_attr($classes);?>">
                <div class="row latest-news blog-v1 add-class blog-details-page-content">
                    <div class="thm-unit-tst main-post-content">
                    <!--Blog Post-->
                    <?php while( have_posts() ): the_post();?>
                        <!-- blog post item -->
                        <?php the_content(); ?>
                        <div class="clearfix"></div>
                        <?php comments_template(); ?><!-- end comments -->
                        <?php wp_link_pages(array('before'=>'<div class="paginate-links">'.esc_html__('Pages: ', 'edutech'), 'after' => '</div>', 'link_before'=>'<span>', 'link_after'=>'</span>')); ?>
                    <?php endwhile;?>
                    </div>
                    <div class="page-pagination clear-fix">
                        <?php edutech_the_pagination(); ?>
                    </div>
                
                </div>
            </div>
            <!--Content Side-->
            
            <!--Sidebar-->	
            <!-- sidebar area -->
			<?php if( $layout == 'right' ): ?>
			<?php if ( is_active_sidebar( $sidebar ) ) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 sidebarOne">        
				<div class="wrapper-left">
					<?php dynamic_sidebar( $sidebar ); ?>
				</div>
            </div>
			<?php } ?>
			<?php endif; ?>
            <!--Sidebar-->
        </div>
    </div>
</div>

<?php get_footer(); ?>