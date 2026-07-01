<?php $options = _WSH()->option();
	get_header(); 
	$settings  = edutech_set(edutech_set(get_post_meta(get_the_ID(), 'bunch_page_meta', true) , 'bunch_page_options') , 0);
	$meta = _WSH()->get_meta('_bunch_layout_settings');
	$meta1 = _WSH()->get_meta('_bunch_header_settings');
	$meta2 = _WSH()->get_meta();
	_WSH()->page_settings = $meta;
	if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
	$layout = edutech_set( $meta, 'layout', 'full' );
	if( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) $sidebar = ''; else
	$sidebar = edutech_set( $meta, 'sidebar', 'blog-sidebar' );
	
	$layout = ($layout) ? $layout : 'full';
	$sidebar = ($sidebar) ? $sidebar : 'blog-sidebar';
	
	$classes = ( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) ? ' col-lg-12 col-md-12 col-sm-12 col-xs-12 ' : ' col-lg-8 col-md-8 col-sm-12 col-xs-12 ' ;
	/** Update the post views counter */
	_WSH()->post_views( true );
	$bg = edutech_set($meta1, 'header_img');
	$title = edutech_set($meta1, 'header_title');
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

<!--Sidebar Page-->
<div class="blog-details-page bg-white">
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
            <div class="<?php echo esc_attr($classes);?> blog-details-page-content add-class">
                <div class="thm-unit-tst">
					<?php while( have_posts() ): the_post(); 
                        $post_meta = _WSH()->get_meta();
                    ?>
                    
                        <div class="main-wrapper clear-fix">
                        <?php if(has_post_thumbnail()):?>
                        <div class="img-holder">
                            <div class="date wow fadeInUp p-color-bg"><?php echo wp_kses_post(get_the_date('d'));?> <span><?php echo wp_kses_post(get_the_date('M'));?></span></div>
                            
								<?php the_post_thumbnail('full');?>
                            
                        </div>
                        <?php endif;?>
                        
                        <ul class="post-info">
                            <li><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo get_the_date('M d, Y');?></li>
                            <li><i class="fa fa-tags" aria-hidden="true"></i> <?php the_category('', ', ', '');?></li>
                            <li><i class="fa fa-user" aria-hidden="true"></i> <?php the_author();?></li>
                            <li><i class="fa fa-comments" aria-hidden="true"></i> <?php comments_number( '0', '1', '%' ); ?></li>
                        </ul>
                        <div class="main-post-content">
                            <br><br>
                            <?php the_content();?>
                            <div class="clearfix"></div>
                            <div class="wp-tag"><?php the_tags('Tags: ', ', ');?></div>
                            <?php wp_link_pages(array('before'=>'<div class="paginate-links">'.esc_html__('Pages: ', 'edutech'), 'after' => '</div>', 'link_before'=>'<span>', 'link_after'=>'</span>')); ?>
                            <div class="share-option clear-fix">
                                <ul class="float-right share-icon">
                                    <li><a href="http://www.facebook.com/sharer.php?u=<?php echo esc_url(get_permalink(get_the_id()));?>" class="tran3s round-border icon"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                    <li><a href="https://twitter.com/share?url=<?php echo esc_url(get_permalink(get_the_id()));?>&text=<?php echo esc_attr($post_slug=$post->post_name); ?>" class="tran3s round-border icon"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                    <li><a href="https://plus.google.com/share?url=<?php echo esc_url(get_permalink(get_the_id()));?>" class="tran3s round-border icon"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                                </ul>
                            </div> <!-- /.share-option -->
                            <?php if(get_the_author_meta( 'description', get_the_author_meta('ID') )): ?>
                            <div class="admin-text theme-bg-color">
                                <div class="img-content">
                                    <?php echo get_avatar('', 'edutech_110x110' ); ?>
                                    <h6><?php the_author();?></h6>
                                </div>
                                <ul class="share-icon">
                                    <?php if($value = get_the_author_meta('facebook') ): ?>
                                    <li><a href="<?php echo esc_url($value); ?>" class="tran3s round-border icon"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                    <?php endif; ?>
                                    <?php if($value = get_the_author_meta('twitter') ): ?>
                                    <li><a href="<?php echo esc_url($value); ?>" class="tran3s round-border icon"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                    <?php endif; ?>
                                    <?php if($value = get_the_author_meta('google-plus') ): ?>
                                    <li><a href="<?php echo esc_url($value); ?>" class="tran3s round-border icon"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                                    <?php endif; ?>
                                </ul>
                                <p><?php the_author_meta( 'description', get_the_author_meta('ID') ); ?></p>
                            </div> <!-- /.admin-text -->
                            <?php endif;?>
                    		<div class="clearfix"></div>	
                            <?php comments_template(); ?><!-- end comments --> 
                        </div> <!-- /.main-post-content -->
                    </div>
                    
                    <?php endwhile;?>
                </div>
            </div>
            <!--Content Side-->
            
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
        </div>
    </div>
</div>

<?php get_footer(); ?>