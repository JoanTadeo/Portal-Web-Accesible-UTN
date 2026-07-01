<?php  
ob_start() ;
?>

<!-- Our Certifications __________________-->
<div class="our-certification">
    <div class="container">
        <h3><?php echo wp_kses_post($title);?></h3>

        <div class="row">
            <div class="theme-slider">
                <?php $slider_array = (array)json_decode(urldecode($slider));
					if( $slider_array && is_array($slider_array) ): 
					foreach( (array)$slider_array as $value ):
				?>
                <div class="item hvr-float-shadow">
                    <img src="<?php echo esc_url(wp_get_attachment_url(edutech_set( $value, 'img' ))); ?>" alt="<?php esc_attr_e('image', 'edutech')?>">
                </div>
                <?php endforeach; endif;?>
            </div> <!-- /.theme-slider -->
        </div> <!-- /.row -->
    </div> <!-- /.containr -->
</div>

<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   