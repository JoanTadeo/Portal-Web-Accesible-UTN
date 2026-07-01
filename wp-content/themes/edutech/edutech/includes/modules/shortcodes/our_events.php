<?php  
   $count = 1;
   ob_start() ;
   $events = tribe_get_events(array(
	 'posts_per_page' => $num,
	 'tax_query'=> array(
					array(
						'taxonomy' => 'tribe_events_cat',
						'field' => 'slug',
						'terms' => $cat
					)
				)
 ));
   $date_format = get_option('date_format');
   $time_format = get_option('time_format');
   $location = get_option('location');
?>

<!-- Event Section _______________________ -->
<div class="event-section <?php if(!$style_two == true) echo 'event-add-class';?> wow fadeInUp">
    <div class="container">
        
        <?php if($style_two):?>
            <div class="theme-title">
                <h2><?php echo wp_kses_post($title);?></h2>
                <p><?php echo wp_kses_post($text);?></p>
            </div>
        <?php endif;?>
        
        <div class="row">
            <?php
				if ( empty( $events ) ) :
					echo 'Sorry, nothing found.';
				else: 
				foreach( $events as $event ) : //print_r($event);
				$start_datetime = tribe_get_start_date( $event->ID );
				$end_datetime = tribe_get_end_date( $event->ID );
				
				$start_date = tribe_get_start_date($event->ID, null, false, 'd' );
				$end_date = tribe_get_end_date($event->ID, null, false, 'd M, Y' );
				
				$start_time = tribe_get_start_time ( $event->ID, 'h:i A' );
				$end_time = tribe_get_end_time ( $event->ID, 'h:i A' );
			?>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 wow fadeInUp hvr-float-shadow">
                <div class="single-event theme-bg-color">
                    <div class="date p-color"><?php echo wp_kses($start_date, true); ?> <span><?php echo wp_kses($end_date, true); ?></span></div>
                    <a href="<?php echo esc_url(get_permalink($event->ID));?>"><h6><?php echo get_the_title( $event->ID );?></h6></a>
                    <p><?php echo wp_kses_post(edutech_trim($event->post_content, $text_limit));?></p>
                    <ul>
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo tribe_get_full_address($event->ID); ?></li>
                        <li><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo wp_kses($start_time, true); ?> - <?php echo wp_kses($end_time, true); ?></li>
                    </ul>
                </div> <!-- /.single-event -->
            </div>
			<?php
				$count++;
				endforeach; 
				endif;  
			?>
        </div> <!-- /.row -->
    </div> <!-- /.container -->
</div> 

<?php 
   $output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   