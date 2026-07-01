<?php  
ob_start() ;
?>
<?php if($style_two):?>
<!-- Course Finder  ______________________________ -->
<div class="course-page-single course-v1">
    <div class="course-search-option wow fadeInUp">
        <div class="container">
            <?php get_template_part('searchform4')?>
        </div>
    </div>
</div>
<?php else:?>
<!-- Course Finder  ______________________________ -->
<div class="course-search-option wow fadeInUp">
    <div class="container">
        <?php get_template_part('searchform5')?>
    </div>
</div>
<?php endif;?>
<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   