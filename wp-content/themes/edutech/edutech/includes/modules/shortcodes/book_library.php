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
   