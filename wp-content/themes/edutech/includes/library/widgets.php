<?php
///----Blog widgets---

/// Recent Posts 
class Bunch_Recent_Post extends WP_Widget
{
	/** constructor */
	function __construct()
	{
		parent::__construct( /* Base ID */'Bunch_Recent_Post', /* Name */esc_html__('EduTech Recent Posts','edutech'), array( 'description' => esc_html__('Show the recent posts', 'edutech' )) );
	}
 

	/** @see WP_Widget::widget */
	function widget($args, $instance)
	{
		extract( $args );
		$title = apply_filters( 'widget_title', $instance['title'] );
		
		echo wp_kses_post($before_widget); ?>
		
        <div class="feature-event feature-course-sidebar">
            <div class="box-wrapper">
                <?php echo wp_kses_post($before_title.$title.$after_title); ?>
                
                <?php $query_string = 'posts_per_page='.$instance['number'];
					if( $instance['cat'] ) $query_string .= '&cat='.$instance['cat'];
					
					$this->posts($query_string);
					
				?>
                
            </div> <!-- /.box-wrapper -->
        </div>
        
		<?php echo wp_kses_post($after_widget);
	}
 
 
	/** @see WP_Widget::update */
	function update($new_instance, $old_instance)
	{
		$instance = $old_instance;
		
		$instance['title'] = strip_tags($new_instance['title']);
		$instance['number'] = $new_instance['number'];
		$instance['cat'] = $new_instance['cat'];
		
		return $instance;
	}

	/** @see WP_Widget::form */
	function form($instance)
	{
		$title = ( $instance ) ? esc_attr($instance['title']) : esc_html__('LATEST POST', 'edutech');
		$number = ( $instance ) ? esc_attr($instance['number']) : 4;
		$cat = ( $instance ) ? esc_attr($instance['cat']) : '';?>
			
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title: ', 'edutech'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php esc_html_e('No. of Posts:', 'edutech'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="text" value="<?php echo esc_attr( $number ); ?>" />
        </p>
       
    	<p>
            <label for="<?php echo esc_attr($this->get_field_id('cat')); ?>"><?php esc_html_e('Category', 'edutech'); ?></label>
            <?php wp_dropdown_categories( array('show_option_all'=>esc_html__('All Categories', 'edutech'), 'selected'=>$cat, 'class'=>'widefat', 'name'=>$this->get_field_name('cat')) ); ?>
        </p>
            
		<?php 
	}
	
	function posts($query_string)
	{	
		$query = new WP_Query($query_string) ; 
		
		if( $query->have_posts() ):?>
        
           	<!-- Title -->
				<?php while( $query->have_posts() ): $query->the_post(); 
					global $post;
				?>
                
                <div class="single-event clear-fix">
                    <div class="date float-left p-color-bg">
                        <?php echo wp_kses_post(get_the_date('d'));?> <span><?php echo wp_kses_post(get_the_date('M'));?></span>
                    </div> <!-- /.date -->
                    <div class="post float-left">
                        <a href="<?php echo esc_url(get_permalink(get_the_id()));?>" class="tran3s"><?php the_title();?></a>
                        <ul>
                            <li><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo get_the_time('', $post->ID); ?></li>
                            <li><i class="fa fa-user" aria-hidden="true"></i><?php the_author();?></li>
                        </ul>
                    </div> <!-- /.post -->
                </div>
                <?php endwhile; ?>
            
        <?php endif;
		wp_reset_postdata();
    }
}

/// Talented Teachers 
class Bunch_Talented_Teachers extends WP_Widget
{
	/** constructor */
	function __construct()
	{
		parent::__construct( /* Base ID */'Bunch_Talented_Teachers', /* Name */esc_html__('EduTech Talented Teachers','edutech'), array( 'description' => esc_html__('Show the Talented Teachers', 'edutech' )) );
	}
 

	/** @see WP_Widget::widget */
	function widget($args, $instance)
	{
		extract( $args );
		$title = apply_filters( 'widget_title', $instance['title'] );
		
		echo wp_kses_post($before_widget); ?>
		
        <div class="talent-teacher">
            <div class="box-wrapper">
                <?php echo wp_kses_post($before_title.$title.$after_title); ?>
                
                <div id="talent-teacher-carousel" class="carousel slide" data-ride="carousel">
                      <!-- Indicators -->
                      <ol class="carousel-indicators">
                        <li data-target="#talent-teacher-carousel" data-slide-to="0" class="active"></li>
                        <li data-target="#talent-teacher-carousel" data-slide-to="1"></li>
                        <li data-target="#talent-teacher-carousel" data-slide-to="2"></li>
                      </ol>
        
                      <!-- Wrapper for slides -->
                      <div class="carousel-inner" role="listbox">
                         <?php 
                            $args = array('post_type' => 'bunch_team', 'showposts'=>$instance['number']);
                            if( $instance['cat'] ) $args['tax_query'] = array(array('taxonomy' => 'team_category','field' => 'id','terms' => (array)$instance['cat']));
                             
                                
                            $this->posts($args);
                                
                        ?>
                         
                      </div>
                </div> <!-- /#talent-teacher-carousel -->
            </div> <!-- /.box-wrapper -->
        </div>
        
		<?php echo wp_kses_post($after_widget);
	}
 
 
	/** @see WP_Widget::update */
	function update($new_instance, $old_instance)
	{
		$instance = $old_instance;
		
		$instance['title'] = strip_tags($new_instance['title']);
		$instance['number'] = $new_instance['number'];
		$instance['cat'] = $new_instance['cat'];
		
		return $instance;
	}

	/** @see WP_Widget::form */
	function form($instance)
	{
		$title = ( $instance ) ? esc_attr($instance['title']) : esc_html__('Talent teacher', 'edutech');
		$number = ( $instance ) ? esc_attr($instance['number']) : 3;
		$cat = ( $instance ) ? esc_attr($instance['cat']) : '';?>
			
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title: ', 'edutech'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php esc_html_e('No. of Posts:', 'edutech'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="text" value="<?php echo esc_attr( $number ); ?>" />
        </p>
       
    	<p>
            <label for="<?php echo esc_attr($this->get_field_id('cat')); ?>"><?php esc_html_e('Category', 'edutech'); ?></label>
            <?php wp_dropdown_categories( array('show_option_all'=>esc_html__('All Categories', 'edutech'), 'selected'=>$cat, 'taxonomy' => 'team_category', 'class'=>'widefat', 'name'=>$this->get_field_name('cat')) ); ?>
        </p>
            
		<?php 
	}
	
	function posts($args)
	{
		$query = new WP_Query($args) ; 
		if( $query->have_posts() ):
		$count = 0;
		?>
        	<?php while( $query->have_posts() ): $query->the_post(); 
				$teachers_meta = _WSH()->get_meta();
			?>
           	<div class="item <?php if($count == 0) echo 'active'?>">
              <?php the_post_thumbnail('edutech_121x115');?>
              <h6><?php the_title();?></h6>

              <ul class="organize-list">
                    <li><i class="fa fa-envelope-o" aria-hidden="true"></i> <?php echo sanitize_email(edutech_set($teachers_meta, 'email'));?></li>
                    <li><i class="fa fa-phone" aria-hidden="true"></i> <?php echo nl2br(wp_kses_post(edutech_set($teachers_meta, 'phone')));?></li>
                    <li><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo wp_kses_post(edutech_set($teachers_meta, 'designation'));?></li>
                    <li><i class="fa fa-pencil-square-o" aria-hidden="true"></i> <?php echo wp_kses_post(edutech_set($teachers_meta, 'speciality'));?></li>
                </ul>

                <?php if($socials = edutech_set($teachers_meta, 'bunch_team_social')):?>
                <ul class="share-icon">
                    <?php foreach($socials as $key => $value):?>
                        <li><a href="<?php echo esc_url(edutech_set($value, 'social_link'));?>" class="tran3s round-border icon"><i class="fa <?php echo esc_attr(edutech_set($value, 'social_icon'));?>" aria-hidden="true"></i></a></li>
                    <?php endforeach;?>
                </ul>
                <?php endif;?>

                <a href="<?php echo esc_url(edutech_set($teachers_meta, 'team_link'));?>" class="theme-bg-color view-profile tran3s"><?php esc_html_e('View Profile', 'edutech');?></a>
            </div>
            <?php $count++; endwhile; ?>
            
        <?php endif;
		wp_reset_postdata();
    }
}

//About Us
class Bunch_About_Us extends WP_Widget
{
	
	/** constructor */
	function __construct()
	{
		parent::__construct( /* Base ID */'Bunch_About_Us', /* Name */esc_html__('EduTech About Us','edutech'), array( 'description' => esc_html__('Show the information about company', 'edutech' )) );
	}

	/** @see WP_Widget::widget */
	function widget($args, $instance)
	{
		extract( $args );
		$title = apply_filters( 'widget_title', $instance['title'] );
		
		echo wp_kses_post($before_widget);?>
      		
			<div class="footer-about">
                <?php echo wp_kses_post($before_title.$title.$after_title); ?>
                <p><?php echo wp_kses_post($instance['content']); ?></p>
                <a href="<?php echo esc_url($instance['page_link']); ?>" class="tran3s"><i class="fa fa-caret-right" aria-hidden="true"></i> <?php esc_html_e('About us', 'edutech');?></a>
                <a href="<?php echo esc_url($instance['page_link1']); ?>" class="tran3s"><i class="fa fa-caret-right" aria-hidden="true"></i> <?php esc_html_e('Team Member', 'edutech');?></a>
                
				<?php if( $instance['show'] ): ?>
                <ul>
                	<?php echo wp_kses_post(edutech_get_social_icons()); ?>
                </ul>
                <?php endif; ?>
            </div>
            
		<?php
		
		echo wp_kses_post($after_widget);
	}
	
	
	/** @see WP_Widget::update */
	function update($new_instance, $old_instance)
	{
		$instance = $old_instance;

		$instance['title'] = strip_tags($new_instance['title']);
		$instance['content'] = $new_instance['content'];
		$instance['page_link'] = $new_instance['page_link'];
		$instance['page_link1'] = $new_instance['page_link1'];
		$instance['show'] = $new_instance['show'];

		return $instance;
	}

	/** @see WP_Widget::form */
	function form($instance)
	{
		$title = ($instance) ? esc_attr($instance['title']) : 'About edutech';
		$content = ($instance) ? esc_attr($instance['content']) : '';
		$page_link = ($instance) ? esc_attr($instance['page_link']) : '';
		$page_link1 = ($instance) ? esc_attr($instance['page_link1']) : '';
		$show = ( $instance ) ? esc_attr($instance['show']) : '';
		?>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'edutech'); ?></label>
            <input placeholder="<?php esc_attr_e('About Us', 'edutech');?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('content')); ?>"><?php esc_html_e('Content:', 'edutech'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('content')); ?>" name="<?php echo esc_attr($this->get_field_name('content')); ?>" ><?php echo wp_kses_post($content); ?></textarea>
        </p> 
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('page_link')); ?>"><?php esc_html_e('About Page Link:', 'edutech'); ?></label>
            <input placeholder="<?php esc_attr_e('Page Link here', 'edutech');?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('page_link')); ?>" name="<?php echo esc_attr($this->get_field_name('page_link')); ?>" type="text" value="<?php echo esc_attr($page_link); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('page_link1')); ?>"><?php esc_html_e('Team Page Link:', 'edutech'); ?></label>
            <input placeholder="<?php esc_attr_e('Page Link here', 'edutech');?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('page_link1')); ?>" name="<?php echo esc_attr($this->get_field_name('page_link1')); ?>" type="text" value="<?php echo esc_attr($page_link1); ?>" />
        </p>   
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('show')); ?>"><?php esc_html_e('Show Social Icons:', 'edutech'); ?></label>
			<?php $selected = ( $show ) ? ' checked="checked"' : ''; ?>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('show')); ?>"<?php echo esc_attr($selected); ?> name="<?php echo esc_attr($this->get_field_name('show')); ?>" type="checkbox" value="true" />
        </p>  
                
		<?php 
	}
	
}

///----footer widgets---
//About Us
class Bunch_Contact_Info extends WP_Widget
{
	
	/** constructor */
	function __construct()
	{
		parent::__construct( /* Base ID */'Bunch_Contact_Info', /* Name */esc_html__('EduTech Contact Information','edutech'), array( 'description' => esc_html__('Show the information about Agents', 'edutech' )) );
	}

	/** @see WP_Widget::widget */
	function widget($args, $instance)
	{
		extract( $args );
		$title = apply_filters( 'widget_title', $instance['title'] );
		
		echo wp_kses_post($before_widget);?>
      		
            <div class="footer-contact">
                <?php echo wp_kses_post($before_title.$title.$after_title); ?>
                <ul>
                    <li>
                        <i class="fa fa-envelope-o" aria-hidden="true"></i>
                        <a href="mailto:<?php echo sanitize_email($instance['email']); ?>" class="tran3s"><?php echo sanitize_email($instance['email']); ?></a>
                    </li>
                    <li>
                        <i class="fa fa-phone" aria-hidden="true"></i>
                        <a href="tel:<?php echo esc_url($instance['phone']); ?>" class="tran3s"><?php echo nl2br(wp_kses_post($instance['phone'])); ?></a>
                    </li>
                    <li><i class="fa fa-map-marker" aria-hidden="true"></i><?php echo nl2br(wp_kses_post($instance['address'])); ?></li>
                </ul>
            </div>
            
		<?php
		
		echo wp_kses_post($after_widget);
	}
	
	
	/** @see WP_Widget::update */
	function update($new_instance, $old_instance)
	{
		$instance = $old_instance;

		$instance['title'] = strip_tags($new_instance['title']);
		$instance['email'] = $new_instance['email'];
		$instance['phone'] = $new_instance['phone'];
		$instance['address'] = $new_instance['address'];

		return $instance;
	}

	/** @see WP_Widget::form */
	function form($instance)
	{
		$title = ($instance) ? esc_attr($instance['title']) : 'CONTACT US';
		$address = ( $instance ) ? esc_attr($instance['address']) : 'Edine rode,1234 Plot/RS ,CA';
		$email = ($instance) ? esc_attr($instance['email']) : 'helpneed@edutech.com';
		$phone = ( $instance ) ? esc_attr($instance['phone']) : '+8801712570051';
		?>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'edutech'); ?></label>
            <input placeholder="<?php esc_attr_e('About Us', 'edutech');?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p> 
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('email')); ?>"><?php esc_html_e('Email:', 'edutech'); ?></label>
            <input placeholder="<?php esc_attr_e('Email', 'edutech');?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('email')); ?>" name="<?php echo esc_attr($this->get_field_name('email')); ?>" type="text" value="<?php echo sanitize_email($email); ?>" />
        </p> 
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('phone')); ?>"><?php esc_html_e('Phone:', 'edutech'); ?></label>
            <input placeholder="<?php esc_attr_e('Phone', 'edutech');?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('phone')); ?>" name="<?php echo esc_attr($this->get_field_name('phone')); ?>" type="text" value="<?php echo esc_attr($phone); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('address')); ?>"><?php esc_html_e('Address:', 'edutech'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('address')); ?>" name="<?php echo esc_attr($this->get_field_name('address')); ?>" ><?php echo nl2br(wp_kses_post($address)); ?></textarea>
        </p>       
                
		<?php 
	}
	
}


/// Recent Posts 
class Bunch_Footer_Latest_Post extends WP_Widget
{
	/** constructor */
	function __construct()
	{
		parent::__construct( /* Base ID */'Bunch_Footer_Latest_Post', /* Name */esc_html__('EduTech Footer Recent Posts','edutech'), array( 'description' => esc_html__('Show the recent posts', 'edutech' )) );
	}
 

	/** @see WP_Widget::widget */
	function widget($args, $instance)
	{
		extract( $args );
		$title = apply_filters( 'widget_title', $instance['title'] );
		
		echo wp_kses_post($before_widget); ?>
		
        <div class="footer-event">
            <?php echo wp_kses_post($before_title.$title.$after_title); ?>
        
            <div id="footer-event-carousel" class="carousel slide" data-ride="carousel">
                  <!-- Indicators -->
                  <ol class="carousel-indicators">
                    <li data-target="#footer-event-carousel" data-slide-to="0" class="active"></li>
                    <li data-target="#footer-event-carousel" data-slide-to="1"></li>
                    <li data-target="#footer-event-carousel" data-slide-to="2"></li>
                  </ol>
        
                  <!-- Wrapper for slides -->
                  <div class="carousel-inner" role="listbox">
                    <?php $query_string = 'posts_per_page='.$instance['number'];
						if( $instance['cat'] ) $query_string .= '&cat='.$instance['cat'];
						 
						
						$this->posts($query_string);
						
						
					?>
                  </div>
            </div> <!-- /#footer-event-carousel -->
        </div>
        
		<?php echo wp_kses_post($after_widget);
	}
 
 
	/** @see WP_Widget::update */
	function update($new_instance, $old_instance)
	{
		$instance = $old_instance;
		
		$instance['title'] = strip_tags($new_instance['title']);
		$instance['number'] = $new_instance['number'];
		$instance['cat'] = $new_instance['cat'];
		
		return $instance;
	}

	/** @see WP_Widget::form */
	function form($instance)
	{
		$title = ( $instance ) ? esc_attr($instance['title']) : esc_html__('LATEST POST', 'edutech');
		$number = ( $instance ) ? esc_attr($instance['number']) : 4;
		$cat = ( $instance ) ? esc_attr($instance['cat']) : '';?>
			
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title: ', 'edutech'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php esc_html_e('No. of Posts:', 'edutech'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="text" value="<?php echo esc_attr( $number ); ?>" />
        </p>
       
    	<p>
            <label for="<?php echo esc_attr($this->get_field_id('cat')); ?>"><?php esc_html_e('Category', 'edutech'); ?></label>
            <?php wp_dropdown_categories( array('show_option_all'=>esc_html__('All Categories', 'edutech'), 'selected'=>$cat, 'class'=>'widefat', 'name'=>$this->get_field_name('cat')) ); ?>
        </p>
            
		<?php 
	}
	
	function posts($query_string)
	{
		$query = new WP_Query($query_string) ;
		if( $query->have_posts() ):
		$count = 0;
		?>
        
           	<!-- Title -->
			<div class="item active">
              <ul>
                <?php while( $query->have_posts() ): $query->the_post();
					global $post;
				?>
                <?php if(($count%3) == 0 && $count != 0):?>
                    </ul></div><div class="item"><ul>
                <?php endif; ?>
                <li>
                	
                    <div class="date p-color-bg"><?php echo wp_kses_post(get_the_date('d'));?> <span><?php echo wp_kses_post(get_the_date('M'));?></span></div>
                    <a href="<?php echo(esc_url(get_permalink(get_the_id())));?>"><h6><?php echo wp_kses_post(edutech_trim(get_the_title(), '3'));?></h6></a>
                    <ul>
                        <li><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo get_the_time('', $post->ID); ?></li>
                        <li><i class="fa fa-tags" aria-hidden="true"></i> <?php the_category('', ', ', '');?></li>
                    </ul>
                </li>
                <?php $count++; endwhile; ?>
              </ul>
            </div>
        
		<?php endif;
		wp_reset_postdata();
    }
}
