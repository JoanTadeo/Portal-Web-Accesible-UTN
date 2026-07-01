<?php edutech_bunch_global_variable(); 
	$options = _WSH()->option();
	get_header(); 
	$settings  = _WSH()->option();
	if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
	$layout = edutech_set( $settings, 'archive_page_layout', 'right' );
	if( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) $sidebar = ''; else
	$sidebar = edutech_set( $settings, 'archive_page_sidebar', 'blog-sidebar' );
	_WSH()->page_settings = array('layout'=>$layout, 'sidebar'=>$sidebar);
	
	$layout = ($layout) ? $layout : 'right';
    $sidebar = ($sidebar) ? $sidebar : 'blog-sidebar';
	
	$classes = ( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) ? ' col-lg-12 col-md-12 col-sm-12 col-xs-12 ' : ' col-lg-8 col-md-8 col-sm-12 col-xs-12 ' ;
	$bg = edutech_set($settings, 'archive_page_header_img');
	$title = edutech_set($settings, 'archive_page_header_title');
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
                    <div class="thm-unit-tst">
                    <!--Blog Post-->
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