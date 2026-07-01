<?php  
   $count = 1;
   $paged = get_query_var('paged');
   $query_args = array('post_type' => 'bunch_services' , 'showposts' => $num , 'order_by' => $sort , 'order' => $order, 'paged'=>$paged);
   
   if( $cat ) $query_args['services_category'] = $cat;
   $query = new WP_Query($query_args) ; 
   
   ob_start() ;?>
   
<?php if($query->have_posts()):  ?>   

<div class="course-page-single course-v1 add-class">
    <!-- Course Finder  ______________________________ -->
    <div class="course-search-option wow fadeInUp">
        <div class="container">
            <?php get_template_part('searchform6')?>
        </div>
    </div>

	<!-- Popular Course _________________________ -->
    <div class="popular-course wow fadeInUp theme-bg-color">
        <div class="container">
            <div class="row">
                <div class="course-item-wrapper">
                    <?php while($query->have_posts()): $query->the_post();
                        global $post ; 
                        $services_meta = _WSH()->get_meta();
                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 mr-bt">
                        <div class="hvr-float-shadow single-course-item">
                            <div class="img-holder"><?php the_post_thumbnail('edutech_370x250');?></div>
                            <div class="text">
                                <h4><a href="<?php echo esc_url(edutech_set($services_meta, 'ext_url'));?>"><?php the_title();?></a></h4>
                                <div class="img round-border"><img src="<?php echo esc_url(edutech_set($services_meta, 'thumb_img'));?>" alt="<?php esc_attr_e('Image', 'edutech');?>"></div>
                                <h6><?php echo wp_kses_post(edutech_set($services_meta, 'designation'));?></h6>
                                <ul>
                                    <?php
                            
                                        $ratting = edutech_set($services_meta, 'course_rating');
                                        
                                        for ($x = 1; $x <= 5; $x++) {
                                            if($x <= $ratting) echo '<li><i class="fa fa-star" aria-hidden="true"></i></li>'; else echo '<li><i class="fa fa-star-o" aria-hidden="true"></i></li>'; 
                                        }
                                    ?>
                                </ul>
                                <p><?php echo wp_kses_post(edutech_trim(get_the_content(), $text_limit));?></p>
                                <div class="clear-fix">
                                    <ul class="float-left">
                                        <?php $like = get_post_meta( get_the_id(), '_jolly_like_it', true ); ?>
                                        <li><a href="javascript:void(0);" class="user-icon jolly_like_it"  data-id="<?php the_ID(); ?>"><i class="fa fa-users" aria-hidden="true"></i> <?php echo (int)$like;?></a></li>
                                        <li><i class="fa fa-user" aria-hidden="true"></i> <?php the_author();?></li>
                                        <li><i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo wp_kses_post(edutech_set($services_meta, 'location'));?></li>
                                    </ul>
        
                                    <a href="<?php echo esc_url(edutech_set($services_meta, 'ext_url'));?>" class="tran3s p-color-bg themehover"><?php echo wp_kses_post(edutech_set($services_meta, 'price'));?></a>
                                </div>
                            </div> <!-- /.text -->
                        </div>
                    </div>
                    <?php endwhile;?>
                </div> <!-- /.course-slider -->
            </div> <!-- /.row -->
    
            <!-- __________________________ Page Indicator __________________ -->
            <div class="page-indicator">
                <?php edutech_the_pagination(array('total'=>$query->max_num_pages, 'next_text' => '<i class="fa fa-angle-double-right"></i>', 'prev_text' => '<i class="fa fa-angle-double-left"></i>')); ?>
            </div>
        </div> <!-- /.container -->
    </div>
</div>
<?php endif; ?>
<?php 
	wp_reset_postdata();
   $output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>