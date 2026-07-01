<?php  
   $count = 1;
   $query_args = array('post_type' => 'bunch_team' , 'showposts' => $num , 'order_by' => $sort , 'order' => $order);
   
   if( $cat ) $query_args['team_category'] = $cat;
   $query = new WP_Query($query_args) ; 
   
   ob_start() ;?>
   
<?php if($query->have_posts()):  ?>   

<div class="our-teacher wow fadeInUp <?php if($style_two == true) echo 'mar-bt'?>">
    <div class="container">
        <?php if($style_two):?>
        	<h4><?php echo wp_kses_post($title);?></h4>
            <p><?php echo wp_kses_post($text);?></p>
        <?php else:?>
        <div class="theme-title">
            <h2><?php echo wp_kses_post($title);?></h2>
            <p><?php echo wp_kses_post($text);?></p>
        </div>
		<?php endif;?>
        <div class="row">
            <div class="theme-slider">
                <?php while($query->have_posts()): $query->the_post();
					global $post ; 
					$teams_meta = _WSH()->get_meta();
				?>
                <div class="item">
                    <div class="item-wrapper theme-bg-color tran3s hvr-float-shadow">
                        <div class="img-holder round-border">
                            <?php the_post_thumbnail('edutech_230x230');?>
                            <div class="overlay round-border tran4s">
                                <?php if($socials = edutech_set($teams_meta, 'bunch_team_social')):?>
                                <ul>
                                    <?php foreach($socials as $key => $value):?>
                                        <li><a href="<?php echo esc_url(edutech_set($value, 'social_link'));?>" class="tran3s round-border icon"><i class="fa <?php echo esc_attr(edutech_set($value, 'social_icon'));?>" aria-hidden="true"></i></a></li>
                                    <?php endforeach;?>
                                </ul>
                                <?php endif;?>
                            </div>
                        </div> <!-- /.img-holder -->
                        <a href="<?php echo esc_url(edutech_set($teams_meta, 'ext_url'));?>"><h6><?php the_title();?></h6></a>
                        <p><?php echo wp_kses_post(edutech_set($teams_meta, 'designation'));?></p>
                    </div>
                </div>
                <?php endwhile;?>
                
            </div>
        </div> <!-- /.row -->
    </div> <!-- /.container -->
</div>

<?php endif; ?>
<?php 
	wp_reset_postdata();
   $output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>