<?php edutech_bunch_global_variable(); 
	$options = _WSH()->option();
	get_header(); 
	if( $wp_query->is_posts_page ) {
		$meta = _WSH()->get_meta('_bunch_layout_settings', get_queried_object()->ID);
		$meta1 = _WSH()->get_meta('_bunch_header_settings', get_queried_object()->ID);
		if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
		$layout = edutech_set( $meta, 'layout', 'right' );
		$sidebar = edutech_set( $meta, 'sidebar', 'default-sidebar' );
		
		$bg = edutech_set($meta1, 'header_img');
		$title = edutech_set($meta1, 'header_title');
	} else {
		$settings  = _WSH()->option(); 
		if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
		$layout = edutech_set( $settings, 'archive_page_layout', 'right' );
		$sidebar = edutech_set( $settings, 'archive_page_sidebar', 'default-sidebar' );
		
		$bg = edutech_set($settings, 'archive_page_header_img');
		$title = edutech_set($settings, 'archive_page_header_title');
	}
	$layout = edutech_set( $_GET, 'layout' ) ? edutech_set( $_GET, 'layout' ) : $layout;
	$sidebar = ( $sidebar ) ? $sidebar : 'default-sidebar';
	_WSH()->page_settings = array('layout'=>'right', 'sidebar'=>$sidebar);
	
	$layout = ($layout) ? $layout : 'right';
	$sidebar = ($sidebar) ? $sidebar : 'blog-sidebar';
	
	$classes = ( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) ? ' col-lg-12 col-md-12 col-sm-12 col-xs-12 ' : ' col-lg-8 col-md-8 col-sm-7 col-xs-12 ' ;
	
	?>
	
    <!-- Inner Page Main Banner __________________ -->
    <div class="inner-page-banner" <?php if($bg):?>style="background-image:url('<?php echo esc_url($bg)?>');"<?php endif;?>>
        <div class="opacity">
            <div class="container">
                <h2><?php if($title) echo wp_kses_post($title); else esc_html_e('EduTech', 'edutech');?></h2>
            </div> <!-- /.container -->
        </div> <!-- /.opacity -->
    </div> <!-- /.inner-page-banner -->

    <!-- Page Breadcrum __________________________ -->
    <div class="page-breadcrum">
        <div class="container">
            <?php echo wp_kses_post(edutech_get_the_breadcrumb()); ?>
        </div> <!-- /.container -->
    </div>
    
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
                <div class="<?php echo esc_attr($classes);?>">
                    <div class="row latest-news blog-v1 add-class">
                        <!--Blog Post-->
                        <div class="thm-unit-tst">
						<?php while( have_posts() ): the_post();?>
                            <!-- blog post item -->
                            <!-- Post -->
                            <div id="post-<?php the_ID(); ?>" <?php post_class();?>>
                                <?php get_template_part( 'blog' ); ?>
                            <!-- blog post item -->
                            </div><!-- End Post -->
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