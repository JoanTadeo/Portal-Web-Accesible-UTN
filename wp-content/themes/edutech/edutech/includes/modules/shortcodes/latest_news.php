<?php  
   global $post ;
   $count = 0;
   $query_args = array('post_type' => 'post' , 'showposts' => $num , 'order_by' => $sort , 'order' => $order);
   if( $cat ) $query_args['category_name'] = $cat;
   $query = new WP_Query($query_args) ; 
   
   ob_start() ;?>
   
<?php if($query->have_posts()):  ?>   

<!-- Latest News ___________________________ -->
<div class="latest-news wow fadeInUp theme-bg-color <?php if($style_two == true) echo 'blog-v1 add-class';?>">
    <div class="container">
        <?php if(!$style_two):?>
        <div class="theme-title">
            <h2><?php echo wp_kses_post($title);?></h2>
            <p><?php echo wp_kses_post($text);?></p>
        </div>
		<?php endif;?>
        <div class="post-wrapper row">
            <?php while($query->have_posts()): $query->the_post();
				global $post ; 
				$post_meta = _WSH()->get_meta();
			?>
            <div class="single-post wow fadeInUp col-lg-4 col-md-4 col-sm-6 col-xs-6">
                <div class="img-holder">
                    <div class="date wow fadeInUp p-color-bg"><?php echo wp_kses_post(get_the_date('d'));?> <span><?php echo wp_kses_post(get_the_date('M'));?></span></div>
                    <?php the_post_thumbnail('edutech_370x250');?>
                    <a href="<?php echo esc_url(get_permalink(get_the_id()));?>" class="tran4s"></a>
                </div>
                <div class="text-wrapper">
                    <div class="text tran4s">
                        <a href="<?php echo esc_url(get_permalink(get_the_id()));?>"><?php the_title();?> </a>
                        <p><?php echo wp_kses_post(edutech_trim(get_the_content(), $text_limit));?></p>
                    </div> <!-- /.text -->
                </div> <!-- /.text-wrapper -->
            </div> <!-- /.single-post -->
			<?php endwhile;?>
        </div> <!-- /.post-wrapper -->
    </div> <!-- /.container -->
</div>

<?php endif; ?>
<?php 
	wp_reset_postdata();
   $output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>