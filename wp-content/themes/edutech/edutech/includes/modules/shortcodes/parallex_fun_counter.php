<?php  
ob_start() ;
?>

<!-- course Progress  __________________________ -->
<div class="course-progress <?php if($style_two == true) echo 'mFix';?>" style="background-image:url('<?php echo esc_url(wp_get_attachment_url($bg_img));?>')">
    <div class="opacity">
        <div class="container">
            <h2><?php echo wp_kses_post($contents);?></h2>
            <p><?php echo wp_kses_post($text);?></p>
            <h6><?php echo wp_kses_post($sub_title);?></h6>

            <div class="row">
                
				<?php $counter_array = (array)json_decode(urldecode($fun_counter));
					if( $counter_array && is_array($counter_array) ): 
					foreach( (array)$counter_array as $value ):
				?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                    <div class="icon"> <i class="ficon <?php echo esc_attr(str_replace("icon ","",edutech_set( $value, 'icon' ))); ?>"></i> </div>
                    <p><?php echo wp_kses_post(edutech_set( $value, 'title' )); ?></p>
                    <div class="number"><span class="timer" data-from="<?php echo esc_attr(edutech_set( $value, 'data_start' )); ?>" data-to="<?php echo esc_attr(edutech_set( $value, 'data_stop' )); ?>" data-speed="1500" data-refresh-interval="5"><?php echo wp_kses_post(edutech_set( $value, 'data_stop' )); ?></span><?php if(edutech_set( $value, 'symble' )):?><?php echo wp_kses_post(edutech_set( $value, 'symble' )); ?><?php endif;?></div>
                </div>
                <?php endforeach; endif;?>
                
            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </div> <!-- /.opacity -->
</div>

<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   