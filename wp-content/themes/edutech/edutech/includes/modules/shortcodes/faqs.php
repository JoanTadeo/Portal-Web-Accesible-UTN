<?php  
   $count = 0;
   $query_args = array('post_type' => 'bunch_faqs' , 'showposts' => $num , 'order_by' => $sort , 'order' => $order);
   
   if( $cat ) $query_args['faqs_category'] = $cat;
   $query = new WP_Query($query_args) ; 
   
   ob_start() ;?>
   
<?php if($query->have_posts()):  ?>   

<!-- Faq Page ____________________________ -->
<div class="faq-page faq">
    <div class="container">
        <div class="row">
        	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 wow fadeInleft"><h4><?php echo wp_kses_post($title);?></h4></div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 wow fadeInleft">
                
                <!-- ________________ Panel _______________ -->
                    <div class="faq_panel">
                        <div class="panel-group theme-accordion" id="accordion<?php echo get_the_id();?>">
                          <?php while($query->have_posts()): $query->the_post();
							global $post ; 
							$teams_meta = _WSH()->get_meta();
						  ?>
                          
                          <?php if(($count%6) == 0 && $count != 0):?>
                              </div></div></div><div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 wow fadeInRight"><div class="faq_panel"><div class="panel-group theme-accordion" id="accordion<?php echo get_the_id();?>">
                          <?php endif; ?>
                          
                          <div class="panel">
                            <div class="panel-heading <?php if($count == 0) echo 'active-panel'?>">
                              <h6 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse1<?php echo get_the_id();?>">
                                <?php the_title();?></a>
                              </h6>
                            </div>
                            <div id="collapse1<?php echo get_the_id();?>" class="panel-collapse collapse <?php if($count == 0) echo 'in'?>">
                              <div class="panel-body">
                                <p><?php echo wp_kses_post(edutech_trim(get_the_content(), $text_limit));?></p>
                              </div>
                            </div>
                          </div> 
						  <?php $count++; endwhile;?>
                        </div> <!-- end #accordion -->
                    </div> <!-- End of .faq_panel -->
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