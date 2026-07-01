<?php  
ob_start() ;
?>

<!-- Contact Us Form _____________________ -->
<div class="contact-us-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12 wow fadeInLeft">
                <div class="contact-us-form">
                    <h3><?php echo wp_kses_post($title);?></h3>
                    <?php echo do_shortcode(bunch_base_decode($contact_form));?>
                </div> <!-- /.contact-us-form -->
            </div> <!-- /.col- -->

            <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12 wow fadeInRight">
                <div class="contactUs-address">
                    <h3><?php echo wp_kses_post($title1);?></h3>
                    <p><?php echo wp_kses_post($text);?></p>

                    <ul>
                        <li>
                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                            <a href="mailto:<?php echo sanitize_email($email);?>" class="tran3s"><?php echo sanitize_email($email);?></a>
                        </li>
                        <li>
                            <i class="fa fa-phone" aria-hidden="true"></i>
                            <a href="tel:<?php echo nl2br(wp_kses_post($phone));?>" class="tran3s"><?php echo nl2br(wp_kses_post($phone));?></a>
                        </li>
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i><?php echo nl2br(wp_kses_post($address));?></li>
                    </ul>

                </div> <!-- /.our-address -->
            </div>
        </div> <!-- /.row -->
    </div> <!-- /.container -->
</div>

<?php
	$output = ob_get_contents(); 
   ob_end_clean(); 
   return $output ; ?>
   