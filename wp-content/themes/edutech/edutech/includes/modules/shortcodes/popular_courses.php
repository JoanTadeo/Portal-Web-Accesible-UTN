<?php  
   $count = 1;
   $query_args = array('post_type' => 'bunch_services' , 'showposts' => $num , 'order_by' => $sort , 'order' => $order);
   
   if( $cat ) $query_args['services_category'] = $cat;
   $query = new WP_Query($query_args) ; 
   
   ob_start() ;?>
   
<?php if($query->have_posts()):  ?>   

<!-- Popular Course _________________________ -->
<div class="popular-course wow fadeInUp theme-bg-color <?php if($style_two == true) echo 'mFix';?>">
    <div class="container">
        <h2><?php echo wp_kses_post($title);?></h2>

        <div class="row">
            <div class="theme-slider course-item-wrapper">
                
                <?php while($query->have_posts()): $query->the_post();
					global $post ; 
					$services_meta = _WSH()->get_meta();
				?>
                
                <div class="item hvr-float-shadow">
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
                <?php endwhile;?>
                
            </div> <!-- /.course-slider -->
        </div>
    </div> <!-- /.container -->
</div>

<?php endif; ?>
<?php 
	wp_reset_postdata();
   $output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>