<?php  
   $count = 0;
   $query_args = array('post_type' => 'bunch_testimonials' , 'showposts' => $num , 'order_by' => $sort , 'order' => $order);
   
   if( $cat ) $query_args['testimonials_category'] = $cat;
   $query = new WP_Query($query_args) ; 
   
   ob_start() ;?>
   
<?php if($query->have_posts()):  ?>   

<!-- Testimonial And FAQ Section _________________________ -->
<div class="test-faq">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 testimonial wow fadeInLeft <?php if($style_two == true) echo 'float-right';?>">
                <div class="wrapper">
                    <h3><?php echo wp_kses_post($title);?></h3>
                    <div id="testimonial-carousel" class="carousel slide" data-ride="carousel">
                          <!-- Indicators -->
                          <ol class="carousel-indicators">
                            <li data-target="#testimonial-carousel" data-slide-to="0" class="active"></li>
                            <li data-target="#testimonial-carousel" data-slide-to="1"></li>
                            <li data-target="#testimonial-carousel" data-slide-to="2"></li>
                          </ol>

                          <!-- Wrapper for slides -->
                          <div class="carousel-inner" role="listbox">
                            
                            
                            <div class="item active">
                              <?php while($query->have_posts()): $query->the_post();
								global $post ; 
								$testimonial_meta = _WSH()->get_meta();
							  ?>
                              <?php if(($count%2) == 0 && $count != 0):?>
                                </div><div class="item">
                              <?php endif; ?>
                              <div class="single-box theme-bg-color">
                                    <div class="img round-border"><?php the_post_thumbnail();?></div>
                                    <h6><?php the_title();?> <span><?php echo wp_kses_post(edutech_set($testimonial_meta, 'designation'));?></span></h6>
                                    <p><?php echo wp_kses_post(edutech_trim(get_the_content(), $text_limit));?></p>
                              </div> <!-- /.single-box -->
							  <?php $count++; endwhile;?>
                            </div>

                        
                        </div>
                    </div> <!-- /#testimonial-carousel -->
                </div> <!-- /.wrapper -->
            </div> <!-- /.testimonial -->

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 faq wow fadeInRight <?php if($style_two == true) echo 'float-left';?>">
                <div class="wrapper">
                    <h3><?php echo wp_kses_post($faq_title);?></h3>
                    <!-- ________________ Panel _______________ -->
                    <div class="faq_panel">
                        <div class="panel-group theme-accordion" id="accordion">
                          <?php $faq_array = (array)json_decode(urldecode($faq_acc));
								if( $faq_array && is_array($faq_array) ): 
								foreach( (array)$faq_array as $key => $value ):
						  ?>
                          <div class="panel">
                            <div class="panel-heading <?php if($key == 0) echo 'active-panel';?>">
                              <h6 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse1<?php echo esc_attr($key);?>">
                                <?php echo wp_kses_post(edutech_set($value, 'title1'));?></a>
                              </h6>
                            </div>
                            <div id="collapse1<?php echo esc_attr($key);?>" class="panel-collapse collapse <?php if($key == 0) echo 'in';?>">
                              <div class="panel-body">
                                <p><?php echo wp_kses_post(edutech_set($value, 'text'));?></p>
                              </div>
                            </div>
                          </div> 
						  <?php endforeach; endif;?>
                        </div> <!-- end #accordion -->
                    </div> <!-- End of .faq_panel -->
                </div> <!-- /.wrapper -->
            </div> <!-- /.faq -->
        </div> <!-- /.row -->
    </div> <!-- /.container -->
</div>

<?php endif; ?>
<?php 
	wp_reset_postdata();
   $output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>