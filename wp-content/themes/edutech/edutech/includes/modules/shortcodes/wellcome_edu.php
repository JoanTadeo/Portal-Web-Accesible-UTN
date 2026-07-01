<?php  
   $count = 1;
   $query_args = array('post_type' => 'bunch_services' , 'showposts' => $num , 'order_by' => $sort , 'order' => $order);
   
   if( $cat ) $query_args['services_category'] = $cat;
   $query = new WP_Query($query_args) ; 
   
   ob_start() ;?>
   
<?php if($query->have_posts()):  ?>   

<!-- Welcome Section ___________________________ -->
<div class="<?php if(!$style_two == true) echo 'welcome-section';?> <?php if($style_two == true) echo 'welcome-section-two';?>">
    <div class="container">
        <div class="section-title wow fadeInUp">
            <h2 class="p-color"><?php echo wp_kses_post($title);?></h2>
            <h5><?php echo wp_kses_post($sub_title);?></h5>
            <p><?php echo wp_kses_post($text);?></p>
        </div> <!-- /.section-title -->

        <div class="row">
        	<?php while($query->have_posts()): $query->the_post();
					global $post ; 
					$services_meta = _WSH()->get_meta();
			?>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 wow fadeInUp">
                <?php if($style_two):?>
                <i class="fa <?php echo esc_attr(str_replace("icon ", "", edutech_set($services_meta, 'fontawesome')));?>" aria-hidden="true"></i>
                <h3><?php the_title();?></h3>
                
                <?php else:?>
                <h3>
					<i class="fa <?php echo esc_attr(str_replace("icon ", "", edutech_set($services_meta, 'fontawesome')));?>" aria-hidden="true"></i>
					<?php the_title();?>
                </h3>
                <?php endif;?>
                
                <p><?php echo wp_kses_post(edutech_trim(get_the_content(), $text_limit));?></p>
            </div>
            <?php endwhile;?>
        </div>
    </div> <!-- /.container -->
</div>

<?php endif; ?>
<?php 
	wp_reset_postdata();
   $output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>