<?php  
ob_start() ;
?>

<!-- Manage Section _________________________ -->
<div class="theme-manage-area">
    <div class="container">
        <div class="item-part float-left item1 p-color-bg">
            <h3><i class="fa <?php echo esc_attr(str_replace("icon ","", $icon));?>" aria-hidden="true"></i> <?php echo wp_kses_post($title);?></h3>
            <p><?php echo wp_kses_post($text);?></p>
            <a href="<?php echo esc_url($btn_link);?>" class="tran3s"><?php esc_html_e('Rede more', 'edutech');?> <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
        </div>
        
        <div class="item-part float-left item2">
            <img src="<?php echo esc_url(wp_get_attachment_url($img));?>" alt="<?php esc_attr_e('Image', 'edutech');?>">
            <div class="opacity">
                <div id="theme-manage-carousel" class="carousel slide" data-ride="carousel">
                    <!-- Indicators -->
                    <ol class="carousel-indicators">
                        <?php $slider_array = (array)json_decode(urldecode($slider));
                            if( $slider_array && is_array($slider_array) ): 
                            foreach( (array)$slider_array as $key => $value ):
                        ?>
                        <li data-target="#theme-manage-carousel" data-slide-to="<?php echo esc_attr($key);?>" class="<?php if($key == 1) echo 'active';?>"></li>
                        <?php endforeach; endif;?>
                    </ol>
                    <!-- Wrapper for slides -->
                    <div class="carousel-inner" role="listbox">
						<?php $slider_array = (array)json_decode(urldecode($slider));
                            if( $slider_array && is_array($slider_array) ): 
                            foreach( (array)$slider_array as $key => $value ):
                        ?>
                        <div class="item <?php if($key == 1) echo 'active';?>">
                            <h3><?php echo wp_kses_post(edutech_set( $value, 'title_slider' )); ?></h3>
                            <p><?php echo wp_kses_post(edutech_set( $value, 'text_slider' )); ?></p>
                        </div> <!-- /.item -->
                        <?php endforeach; endif;?>
                    
                    </div>
                </div> <!-- /#theme-manage-carousel -->
            </div>
        </div>
        
        <div class="item-part float-left item1 p-color-bg">
        	<h3><i class="fa <?php echo esc_attr(str_replace("icon ","", $icon1));?>" aria-hidden="true"></i> <?php echo wp_kses_post($title1);?></h3>
            <p><?php echo wp_kses_post($text1);?></p>
            <a href="<?php echo esc_url($btn_link1);?>" class="tran3s"><?php esc_html_e('Rede more', 'edutech');?> <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div> <!-- /.container -->
</div>

<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   