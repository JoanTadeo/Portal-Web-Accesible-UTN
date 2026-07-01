<?php edutech_bunch_global_variable();
	$options = _WSH()->option();
	get_header(); 
	$settings  = _WSH()->option(); 
	if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
	$layout = edutech_set( $settings, 'search_page_layout', 'right' );
	$sidebar = edutech_set( $settings, 'search_page_sidebar', 'blog-sidebar' );
	_WSH()->page_settings = array('layout'=>$layout, 'sidebar'=>$sidebar);
	
	$layout = ($layout) ? $layout : 'right';
	$sidebar = ($sidebar) ? $sidebar : 'blog-sidebar';
	
	$classes = ( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) ? ' col-lg-12 col-md-12 col-sm-12 col-xs-12 ' : ' col-lg-8 col-md-8 col-sm-7 col-xs-12 ' ;
	$bg = edutech_set($settings, 'search_page_header_img');
	$title = edutech_set($settings, 'search_page_header_title');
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
<div class="page-breadcrum">
    <div class="container">
        <?php echo wp_kses_post(edutech_get_the_breadcrumb()); ?>
    </div> <!-- /.container -->
</div>

<!--Sidebar Page-->
<div class="blog-v2">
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
            <?php if(have_posts()):?>
            <div class="<?php echo esc_attr($classes);?>">
                
                <!--Blog Post-->
                <div class="row latest-news blog-v1 add-class">
					<?php while( have_posts() ): the_post();
                        global $post;
						$services_meta = _WSH()->get_meta();
                    ?>
                        <!-- Post -->
                        
                        <div id="post-<?php the_ID(); ?>" <?php post_class();?>>
                            <?php 
                            if ( is_search() && ( $post->post_type=='bunch_services' ) ): ?>
                                
                               <?php get_template_part( 'course' ); ?>
                                    
                           <?php else: ?>
                           <div class="thm-unit-tst"> 
                           <?php get_template_part( 'blog' );?>
                           </div>
                           <?php endif;?>
                        <!-- blog post item -->
                        </div><!-- End Post -->
                    <?php endwhile;?>
                </div>
                <div class="page-pagination clear-fix">
                    <?php edutech_the_pagination(); ?>
                </div>
            </div>
            
            <?php else : ?>
                <div class="<?php echo esc_attr($classes);?> blog_post_area eco-search add-class">
                    <p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'edutech' ); ?></p>
                    <aside class="sidebarOne">
                    	<div class="sidebar-box">
						<?php get_search_form(); ?>
                        </div>
                    </aside>
                    <a href="<?php echo esc_url(home_url('/'));?>" class="error-btn"><?php esc_html_e('Back to home', 'edutech');?></a>
                </div>
			<?php endif; ?>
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