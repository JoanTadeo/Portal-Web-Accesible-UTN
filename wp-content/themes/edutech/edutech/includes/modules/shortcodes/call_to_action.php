<?php  
ob_start() ;
?>

<!-- Information Banner _______________________ -->
<div class="information-banner wow fadeInUp">
    <div class="container">
        <h3><?php echo wp_kses_post($contents);?></h3>
        <h6><?php echo wp_kses_post($title);?></h6>
        <a href="<?php echo esc_url($btn_link);?>" class="p-color-bg tran3s wow fadeInUp"><?php esc_html_e('Contact us', 'edutech');?></a>
    </div> <!-- /.container -->
</div>

<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   