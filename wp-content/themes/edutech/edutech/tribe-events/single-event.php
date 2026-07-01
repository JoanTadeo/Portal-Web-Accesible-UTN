<?php
/**
 * Single Event Template
 * A single event. This displays the event title, description, meta, and
 * optionally, the Google map for the event.
 *
 * Override this template in your own theme by creating a file at [your-theme]/tribe-events/single-event.php
 *
 * @package TribeEventsCalendar
 * @version 4.2.4
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	die( '-1' );
}
$time_format = get_option( 'time_format', Tribe__Events__Date_Utils::TIMEFORMAT );

$time_range_separator = tribe_get_option( 'timeRangeSeparator', ' - ' );



$start_datetime = tribe_get_start_date();

$start_date = tribe_get_start_date( null, false );

$start_time = tribe_get_start_date( null, false, $time_format );

$start_ts = tribe_get_start_date( null, false, Tribe__Events__Date_Utils::DBDATEFORMAT );



$end_datetime = tribe_get_end_date();

$end_date = tribe_get_end_date( null, false );

$end_time = tribe_get_end_date( null, false, $time_format );

$end_ts = tribe_get_end_date( null, false, Tribe__Events__Date_Utils::DBDATEFORMAT );



$cost = tribe_get_formatted_cost();

$website = tribe_get_event_website_link();

$phone   = tribe_get_phone();

//exit('sdfsdf');

$events_label_singular = tribe_get_event_label_singular();
$events_label_plural = tribe_get_event_label_plural();

$event_id = get_the_ID();

?>

<?php edutech_bunch_global_variable();
	$options = _WSH()->option();
	get_header(); 
	$meta = _WSH()->get_term_meta( '_bunch_category_settings' );
	_WSH()->page_settings = $meta; 
	if(edutech_set($_GET, 'layout_style')) $layout = edutech_set($_GET, 'layout_style'); else
	$layout = edutech_set( $meta, 'layout', 'left' );
	$sidebar = edutech_set( $meta, 'sidebar', 'blog-sidebar' );
	
	$layout = ($layout) ? $layout : 'left';
    $sidebar = ($sidebar) ? $sidebar : 'blog-sidebar';
	
	$classes = ( !$layout || $layout == 'full' || edutech_set($_GET, 'layout_style')=='full' ) ? ' col-lg-12 col-md-12 col-sm-12 col-xs-12 ' : ' col-lg-8 col-md-8 col-sm-12 col-xs-12 ' ;
	$bg = edutech_set($meta, 'header_img');
	$title = edutech_set($meta, 'header_title');
?>

<div id="tribe-events-content" class="tribe-events-single">
	<div class="clearfix"></div>
	<!--Events Single-->
    <div class="event-details-page">
        <div class="container">
            <div class="row clearfix">
            
            	<!-- sidebar area -->
				<?php if( $layout == 'left' ): ?>
                <?php if ( is_active_sidebar( $sidebar ) ) { ?>
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 sidebarOne">        
                    <div class="wrapper">
                        <?php dynamic_sidebar( $sidebar ); ?>
                    </div>
                </div>
                <?php } ?>
                <?php endif; ?>
            
                <!--Content Side-->	
                <div class="<?php echo esc_attr($classes);?>">
                    <?php while ( have_posts() ) :  the_post(); ?>
                    	<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <div class="event-details-content clear-fix">
                                <?php echo tribe_event_featured_image( $event_id, 'full', false ); ?>
                                <?php the_title( '<h3 class="tribe-events-single-event-title fs-28">', '</h3>' ); ?>
                            	
                                <?php do_action( 'tribe_events_single_event_before_the_content' ) ?>
                                	<?php the_content();?>
                                <?php do_action( 'tribe_events_single_event_after_the_content' ) ?>
                                
								<?php do_action( 'tribe_events_single_event_before_the_meta' ) ?>
									<?php tribe_get_template_part( 'modules/meta' ); ?>
                                <?php do_action( 'tribe_events_single_event_after_the_meta' ) ?>
                                <div class="sub-text clear-fix">
                                    <h6 class="float-left"><?php esc_html_e('Share', 'edutech');?></h6>
                                    <ul class="float-right share-icon">
                                        <li><a href="http://www.facebook.com/sharer.php?u=<?php echo esc_url(get_permalink(get_the_id()));?>" class="tran3s round-border icon"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                        <li><a href="https://twitter.com/share?url=<?php echo esc_url(get_permalink(get_the_id()));?>&text=<?php echo esc_attr($post_slug=$post->post_name); ?>" class="tran3s round-border icon"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                        <li><a href="https://plus.google.com/share?url=<?php echo esc_url(get_permalink(get_the_id()));?>" class="tran3s round-border icon"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                                    </ul>
                                </div> <!-- /.sub-text -->
                            </div>
                            <?php if ( get_post_type() == Tribe__Events__Main::POSTTYPE && tribe_get_option( 'showComments', false ) ) comments_template() ?>
                    	</div>
                    <?php endwhile; ?>
                    
                    <!-- Event footer -->
                    <div id="tribe-events-footer">
                        <!-- Navigation -->
                        <h3 class="tribe-events-visuallyhidden"><?php printf( esc_html__( '%s Navigation', 'edutech' ), $events_label_singular ); ?></h3>
                        <div class="tribe-events-sub-nav posts-nav clearfix">
                            <!--Prev Control-->
                            <div class="post-control prev-control pull-left">
                            <?php tribe_the_prev_event_link( '<span class="icon fa fa-angle-left"></span>' ) ?>
                            </div>
                            <!--Next Control-->
                            <div class="post-control next-control pull-right">
                            <?php tribe_the_next_event_link( '<span class="icon fa fa-angle-right"></span>' ) ?>
                            </div>
                        </div>
                        <!-- .tribe-events-sub-nav -->
                    </div>
                    
                </div>
                
                
            
			
				<!-- sidebar area -->
				<?php if( $layout == 'right' ): ?>
                <?php if ( is_active_sidebar( $sidebar ) ) { ?>
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 sidebarOne">        
                    <div class="wrapper">
                        <?php dynamic_sidebar( $sidebar ); ?>
                    </div>
                </div>
                <?php } ?>
                <?php endif; ?>
                <!--Sidebar-->
                
    		</div>
		</div>
	</div>
</div><!-- #tribe-events-content -->
