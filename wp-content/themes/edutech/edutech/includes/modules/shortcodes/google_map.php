<?php  
ob_start() ;
$image = wp_get_attachment_url($marker_img);
?>
<!-- Google Map -->
<section id="google-map" class="map-section">
    <!--Map Container-->
    <div class="map-container">
        <!--Map Canvas-->
        <div class="map-canvas"
        	data-icon-path="<?php echo esc_js($image);?>"
            data-zoom="<?php echo esc_js($zoom);?>"
            data-lat="<?php echo esc_js($lat);?>"
            data-lng="<?php echo esc_js($long);?>"			  
            data-type="roadmap"
            data-hue="#ffc400"
            data-title="<?php echo esc_js($mark_title);?>"
            data-content="<?php echo esc_js($mark_address);?><br><a href='mailto:<?php echo sanitize_email($email);?>'><?php echo wp_kses_post($email);?></a>"							
            style="height: <?php echo esc_js($height);?>;
            width:100%;
            margin-top:100px;">
        </div>
        
    </div>
</section>

<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   