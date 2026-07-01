<?php  
ob_start() ;
?>

<!-- Teacher Profile Page  ___________________ -->
<div class="teacher-profile">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 float-right">
                <div class="text-warpper">
                    <h4><?php echo wp_kses_post($title);?></h4>
                    <p class="mmfix"><?php echo wp_kses_post($text);?></p>
                    <div class="row mar35">
                        <div class="col-lg-6 col-md-12 col-sm-6 col-xs-12">
                            <h4><?php echo wp_kses_post($title1);?></h4>
                            <p><?php echo wp_kses_post($detail);?></p>
                            <ul>
                            	<?php $fearures = explode("\n",$feature_str);?>
									<?php foreach($fearures as $feature):?>
                                    <li><i class="fa fa-pencil" aria-hidden="true"></i><?php echo wp_kses_post($feature);?></li>
                                    <?php endforeach;?>
                            </ul>
                        </div> <!-- /.col- -->

                        <div class="col-lg-6 col-md-12 col-sm-6 col-xs-12">
                            <h4><?php esc_html_e('Extra Cariculam', 'edutech');?></h4>
                            <div class="teachers-bio-panel">
                                <div class="panel-group theme-accordion" id="accordion">
                                  <?php $accr_array = (array)json_decode(urldecode($accordian_panel));
									  if( $accr_array && is_array($accr_array) ): 
									  foreach( (array)$accr_array as $key => $value ):
								  ?>
                                  <div class="panel">
                                    <div class="panel-heading <?php if($key == 0) echo 'active-panel'?>">
                                      <h6 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse1<?php echo esc_attr($key);?>">
                                        <?php echo wp_kses_post(edutech_set( $value, 'acc_title' )); ?></a>
                                      </h6>
                                    </div>
                                    <div id="collapse1<?php echo esc_attr($key);?>" class="panel-collapse collapse <?php if($key == 0) echo 'in'?>">
                                      <div class="panel-body">
                                        <p><?php echo wp_kses_post(edutech_set( $value, 'acc_text' )); ?></p>
                                      </div>
                                    </div>
                                  </div> <!-- /panel 1 -->
                                  <?php endforeach; endif;?>
                                </div> <!-- end #accordion -->
                            </div> <!-- End of .teachers-bio-panel -->
                        </div>
                    </div>
                </div> <!-- /.text-wrapper -->
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 teacher-sidebar float-left wow fadeInUp">
                <div class="img-holder theme-bg-color"><img src="<?php echo esc_url(wp_get_attachment_url($img));?>" alt="<?php esc_attr_e('Teacher', 'edutech');?>"></div>
                <div class="teachers-bio p-color-bg">
                    <h6><?php echo wp_kses_post($author);?></h6>
                    <p><i class="fa fa-pencil-square-o" aria-hidden="true"></i> <?php echo wp_kses_post($cat);?></p>
                    <p><i class="fa fa-graduation-cap" aria-hidden="true"></i><?php echo wp_kses_post($des);?></p>
                    <p><i class="fa fa-envelope-o" aria-hidden="true"></i> <a href="mailto:<?php echo sanitize_email($email);?>"><?php echo sanitize_email($email);?></a></p>
                    <p><i class="fa fa-phone" aria-hidden="true"></i> <a href="Tel:<?php echo nl2br(wp_kses_post($phone));?>"><?php echo nl2br(wp_kses_post($phone));?></a></p>
                    <p><i class="fa fa-location-arrow" aria-hidden="true"></i> <a href="<?php echo esc_url($web);?>"><?php echo esc_url($web);?></a></p>

                    <ul>
                        <li><a href="<?php echo esc_url($fb);?>" class="tran3s round-border icon"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="<?php echo esc_url($tweet);?>" class="tran3s round-border icon"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                        <li><a href="<?php echo esc_url($gp);?>" class="tran3s round-border icon"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                        <li><a href="<?php echo esc_url($pin);?>" class="tran3s round-border icon"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
                    </ul>
                </div> <!-- /.teachers-bio -->
            </div> <!-- /.teacher-sidebar -->
        </div> <!-- /.row -->
    </div> <!-- /.container -->
</div>

<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   