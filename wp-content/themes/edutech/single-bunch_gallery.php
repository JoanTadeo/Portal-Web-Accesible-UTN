<?php $options = _WSH()->option();
	get_header(); 
	$settings  = edutech_set(edutech_set(get_post_meta(get_the_ID(), 'bunch_page_meta', true) , 'bunch_page_options') , 0);
	$meta = _WSH()->get_meta('_bunch_layout_settings');
	$meta1 = _WSH()->get_meta('_bunch_header_settings');
	$meta2 = _WSH()->get_meta();
	_WSH()->page_settings = $meta;
	if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
	$layout = edutech_set( $meta, 'layout', 'right' );
	if( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) $sidebar = ''; else
	$sidebar = edutech_set( $meta, 'sidebar', 'blog-sidebar' );
	
	$layout = ($layout) ? $layout : 'right';
	$sidebar = ($sidebar) ? $sidebar : 'blog-sidebar';
	
	$classes = ( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) ? ' col-lg-12 col-md-12 col-sm-12 col-xs-12 ' : ' col-lg-8 col-md-8 col-sm-7 col-xs-12 ' ;
	/** Update the post views counter */
	_WSH()->post_views( true );
	$bg = edutech_set($meta1, 'header_img');
	$title = edutech_set($meta1, 'header_title');
?>
<!-- Inner Page Banner ______________________ -->
<div class="inner-banner" <?php if($bg):?>style="background-image:url('<?php echo esc_attr($bg)?>');"<?php endif;?>>
    <div class="opacity">
        <div class="container">
            <div class="page-title clear-fix">
                <h2 class="float-left"><?php if($title) echo wp_kses_post($title); else wp_title('');?></h2>
                <div class="float-right">
                    <?php echo wp_kses_post(edutech_get_the_breadcrumb()); ?>
                </div>
            </div> <!-- .page-title -->
        </div> <!-- /.container -->
    </div> <!-- /.opacity -->
</div>

<?php while( have_posts() ): the_post(); 
	$post_meta = _WSH()->get_meta();
?>

<!-- Project Details Page ________________________ -->
<div class="project-details">
    <div class="container">
        <div class="wrapper">
            <?php the_post_thumbnail('edutech_1170x570');?>
            <div class="section-middle row">
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 wow fadeInLeft">
                    <div class="text">
                        <h6><?php the_title();?></h6>
                    	<?php echo wp_kses_post(edutech_set($post_meta, 'contents'));?>
                    </div> <!-- /.text -->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 wow fadeInRight">
                    <img src="<?php echo esc_url(edutech_set($post_meta, 'f_img'));?>" alt="<?php esc_attr_e('images', 'edutech');?>">
                </div>
            </div> <!-- /.section-middle -->

            <div class="section-bottom wow fadeInUp">
                <ul>
                    <li>
                        <h6><?php esc_html_e('About Work', 'edutech');?></h6>
                        <p><?php echo wp_kses_post(edutech_set($post_meta, 'detail'));?></p>
                    </li>
                    <li>
                        <h6><?php esc_html_e('Date', 'edutech');?></h6>
                        <p><?php echo wp_kses_post(edutech_set($post_meta, 'date'));?></p>
                    </li>
                    <li>
                        <h6><?php esc_html_e('Client', 'edutech');?></h6>
                        <p><?php echo wp_kses_post(edutech_set($post_meta, 'client'));?></p>
                    </li>
                    <li>
                        <h6><?php esc_html_e('Categories', 'edutech');?></h6>
                        <p><?php echo wp_kses_post(edutech_set($post_meta, 'cat'));?></p>
                    </li>
                </ul>
            </div>
        </div> <!-- /.wrapper -->
    </div> <!-- /.container -->
</div>

<!-- Related Work ________________________ -->
<div class="latest-work wow fadeInUp">
    <div class="our-project">
        <div class="container">
            <h6><?php esc_html_e('RELATED WORK', 'edutech');?></h6>
            <div class="project-wrapper">
                <!-- Project Tab -->
                <div class="project-tab">			  
                    <div class="tab-content">
                        <div>
                            <div class="row">
                                <div class="project-slider theme-silder">
                                    <?php if($slider = edutech_set($post_meta, 'slider_carousel')):?>
                                    <!--Slide Item-->
                                    <?php foreach($slider as $key => $value):?>
                                    <div class="item">
                                        <div class="img-holder">
                                            <img src="<?php echo esc_url(edutech_set($value, 'slide_img'));?>" alt="<?php esc_attr_e('images', 'edutech');?>">
                                            <div class="opacity tran3s">
                                                <div><a href="<?php echo esc_url(get_permalink(get_the_id()));?>"><p><?php echo wp_kses_post(edutech_set($value, 'title'));?></p></a></div>
                                                <a href="<?php echo esc_url(get_permalink(get_the_id()));?>"><i class="fa fa-link" aria-hidden="true"></i></a>
                                            </div> <!-- /.opacity -->
                                        </div> <!-- /.img-holder -->
                                    </div>
                                    <?php endforeach;?>
            						<?php endif;?>
                                </div> <!-- /.project-slider -->
                            </div> <!-- /.row --> 
                        </div> <!-- End of #project1 -->
                    </div> <!-- End of .tab-content -->
                </div> <!-- End of .project-tab -->
            </div> <!-- /.project-wrapper -->
        </div> <!-- /.container -->
    </div> <!-- /.our-project -->
</div>

<?php endwhile;?>

<?php get_footer(); ?>