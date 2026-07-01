<?php  
ob_start() ;

$meta = _WSH()->get_meta('_bunch_layout_settings');
   if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
   $layout = edutech_set( $meta, 'layout', 'right' );
   $sidebar = edutech_set( $meta, 'sidebar', 'blog-sidebar' );
   $classes = ( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) ? ' col-lg-12 col-md-12 col-sm-12 col-xs-12 ' : ' col-lg-8 col-md-8 col-sm-12 col-xs-12 ' ;

?>

<div class="course-details-page add-class">
    <div class="container">
        <div class="row">
        
        	<?php if( $layout == 'left' ): ?>
			<?php if ( is_active_sidebar( $sidebar ) ) { ?>
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 sidebarOne">
                <div class="wrapper-left">
                    <?php dynamic_sidebar( $sidebar ); ?>
                </div> <!-- /.wrapper -->
            </div>
            <?php } ?>
            <?php endif; ?>
        
            <div class="<?php echo esc_attr($classes);?>">
                <div class="course-details-content clear-fix">
                    <div class="img">
                        <img src="<?php echo esc_url(wp_get_attachment_url($img));?>" alt="<?php esc_attr_e('Image', 'edutech');?>">
                        <span class="p-color-bg"><?php echo wp_kses_post($price);?></span>
                    </div>
                    <h3><?php echo wp_kses_post($title);?></h3>
					
                    <ul class="post-info">
						<?php $like = get_post_meta( get_the_id(), '_jolly_like_it', true ); ?>
                        <li><a href="javascript:void(0);" class="user-icon jolly_like_it"  data-id="<?php the_ID(); ?>"><i class="fa fa-users" aria-hidden="true"></i> <?php echo (int)$like;?></a></li>
                        <li><i class="fa fa-user" aria-hidden="true"></i> <?php the_author();?></li>
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo wp_kses_post($location);?></li>
                    </ul>
                    
                  <div class="sub-text">
                        <h4><?php echo wp_kses_post($course_title);?></h4>
                        <p><?php echo wp_kses_post($contents);?></p>
                    </div> 
                    <!-- /.sub-text -->
                    <div class="sub-text">
                        <h4><?php echo wp_kses_post($title1);?></h4>
                        <p><?php echo wp_kses_post($text);?></p>
                        <ul class="event-output-list">
                            <?php $fearures = explode("\n",$feature_str);?>
								<?php foreach($fearures as $feature):?>
                                <li><i class="fa fa-graduation-cap" aria-hidden="true"></i><?php echo wp_kses_post($feature);?></li>
                                <?php endforeach;?>
                        </ul>
                    </div> <!-- /.sub-text -->
                    <div class="sub-text">
                        <h4><?php echo wp_kses_post($title2);?></h4>
                        <ul class="st-requirements-list clear-fix">
                            <?php $fearuress = explode("\n",$feature_strs);?>
								<?php foreach($fearuress as $features):?>
                                <li><i class="fa fa-check-square" aria-hidden="true"></i><?php echo wp_kses_post($features);?></li>
                                <?php endforeach;?>
                        </ul>
                    </div> <!-- /.sub-text -->
                    <div class="sub-text course-instructor">
                        <h4><?php esc_html_e('INSTRUCTOR', 'edutech');?></h4>

                        <div class="single-box-content clear-fix">
                            <?php $thumb_array = (array)json_decode(urldecode($testimonial));
								if( $thumb_array && is_array($thumb_array) ): 
								foreach( (array)$thumb_array as $value ):
							?>
                            <div class="item float-left">
                                <div class="theme-bg-color">
                                    <div class="img-holder round-border"><img src="<?php echo esc_url(wp_get_attachment_url(edutech_set($value, 'thumb')));?>" alt="<?php esc_attr_e('Image', 'edutech');?>"></div>
                                    <span><?php echo wp_kses_post(edutech_set( $value, 'title_ins' )); ?></span>
                                    
                                    <ul class="rating">
                                    	<?php
                            
											$ratting = edutech_set($value, 'course_rating');
											
											for ($x = 1; $x <= 5; $x++) {
												if($x <= $ratting) echo '<li><i class="fa fa-star" aria-hidden="true"></i></li>'; else echo '<li><i class="fa fa-star-o" aria-hidden="true"></i></li>'; 
											}
										?>
                                    </ul>
                                    <p><?php echo wp_kses_post(edutech_set( $value, 'ins_text' )); ?></p>

                                    <ul class="contact-list">
                                        <li><i class="fa fa-phone" aria-hidden="true"></i> <?php echo nl2br(wp_kses_post(edutech_set( $value, 'phone' ))); ?></li>
                                        <li><i class="fa fa-envelope-o" aria-hidden="true"></i> <?php echo sanitize_email(edutech_set( $value, 'email' )); ?></li>
                                    </ul>
                                </div>
                            </div>
                            <?php endforeach; endif;?>
                            
                            <div class="item float-left">
                                <div class="table-wrapper">
                                    <table>
                                        <tr>
                                            <td><i class="fa fa-buysellads" aria-hidden="true"></i></td>
                                            <td><?php esc_html_e('Lectures', 'edutech');?></td>
                                            <td><?php echo wp_kses_post($lec);?></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fa fa-calendar" aria-hidden="true"></i></td>
                                            <td><?php esc_html_e('Duration', 'edutech');?></td>
                                            <td><?php echo wp_kses_post($duration);?></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fa fa-times" aria-hidden="true"></i></td>
                                            <td><?php esc_html_e('Skill level', 'edutech');?></td>
                                            <td><?php echo wp_kses_post($skill);?></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fa fa-check-square" aria-hidden="true"></i></td>
                                            <td><?php esc_html_e('Language', 'edutech');?></td>
                                            <td><?php echo wp_kses_post($lang);?></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fa fa-times" aria-hidden="true"></i></td>
                                            <td><?php esc_html_e('Students', 'edutech');?></td>
                                            <td><?php echo wp_kses_post($student);?></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fa fa-thumbs-up" aria-hidden="true"></i></td>
                                            <td><?php esc_html_e('Certificate', 'edutech');?></td>
                                            <td><?php echo wp_kses_post($cert);?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div> <!-- /.single-box-content -->
                        
                    </div> <!-- /.sub-text -->

                    <div class="sub-text course-curriculum wow fadeInUp">
                        <h4><?php esc_html_e('CURRICULUM', 'edutech');?></h4>

                        <div class="single-panel-area">
                            <h6><?php esc_html_e('SECTION 1: INTRODUCTION TO HANDSTANDS', 'edutech');?></h6>
                            <div class="course-curriculum-panel">
                                <div class="panel-group theme-accordion" id="accordion">
                                  
                                  <?php $acc_array = (array)json_decode(urldecode($accordian_panel));
									if( $acc_array && is_array($acc_array) ): 
									foreach( (array)$acc_array as $key => $value ):
								  ?>
                                  
                                  <div class="panel">
                                    <div class="panel-heading <?php if($key == 0) echo 'active-panel';?>">
                                      <div class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse1<?php echo esc_attr($key);?>">
                                            <table>
                                                <tr>
                                                    <td><?php echo wp_kses_post(edutech_set($value, 'acc_title'));?> <span><?php echo wp_kses_post(edutech_set($value, 'acc_tag'));?></span> </td>
                                                    <td><div class="p-color-bg"><?php echo wp_kses_post(edutech_set($value, 'acc_type'));?></div></td>
                                                    <td><?php echo wp_kses_post(edutech_set($value, 'acc_duration'));?></td>
                                                </tr>
                                            </table>
                                        </a>
                                      </div>
                                    </div>
                                    <div id="collapse1<?php echo esc_attr($key);?>" class="panel-collapse collapse <?php if($key == 0) echo 'in';?>">
                                      <div class="panel-body">
                                        <?php if(edutech_set($value, 'video')):?>
                                        <video controls>
                                              <source src="<?php echo esc_url(wp_get_attachment_url(edutech_set($value, 'video')));?>" type="video/mp4">
                                              <?php esc_html_e('Your browser does not support HTML5 video.', 'edutech');?>
                                        </video>
                                        <?php endif;?>
                                        
                                        <?php if(edutech_set($value, 'acc_text')):?>
                                        <p><?php echo wp_kses_post(edutech_set($value, 'acc_text'));?></p>
                                        <?php endif;?>
                                        
                                        <?php if(edutech_set($value, 'acc_text')):?>
                                        <a href="<?php echo esc_url(edutech_set($value, 'pdf_link'));?>" class="tran3s"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> <?php esc_html_e('Download pdf', 'edutech');?></a>
                                        <a href="<?php echo esc_url(edutech_set($value, 'pdf_link2'));?>" class="tran3s"><i class="fa fa-file-word-o" aria-hidden="true"></i> <?php esc_html_e('Download doc', 'edutech');?></a>
                                        <?php endif;?>
                                        
                                      </div>
                                    </div>
                                  </div> <!-- /panel 1 -->
                                  
								  <?php endforeach; endif;?>

                                </div> <!-- end #accordion -->
                            </div> <!-- End of .course-curriculum-panel -->
                        </div> <!-- /.single-panel-area -->

                    </div> <!-- /.sub-text.course-curriculum -->

                    <div class="sub-text clear-fix wow">
                        <h6 class="float-left"><?php esc_html_e('Share', 'edutech');?></h6>
                        <ul class="float-right share-icon">
                            <li><a href="<?php echo esc_url($fb)?>" class="tran3s round-border icon"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                            <li><a href="<?php echo esc_url($tweet)?>" class="tran3s round-border icon"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                            <li><a href="<?php echo esc_url($gplus)?>" class="tran3s round-border icon"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                        </ul>
                    </div> <!-- /.sub-text -->
                    <a href="<?php echo esc_url($btn_link);?>" class="take-course-button tran3s"><?php esc_html_e('Take this course NOW', 'edutech');?></a>
                </div> <!-- /.course-details-content -->
            </div> <!-- /.col- -->
    <!-- _________________ SideBar _________________ -->
            
            <?php if( $layout == 'right' ): ?>
			<?php if ( is_active_sidebar( $sidebar ) ) { ?>
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 sidebarOne">
                <div class="wrapper-left">
                    <?php dynamic_sidebar( $sidebar ); ?>
                </div> <!-- /.wrapper -->
            </div>
            <?php } ?>
            <?php endif; ?>
            
        </div>
    </div>
</div>

<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   