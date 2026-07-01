<?php $options = get_option('edutech'.'_theme_options');?>
	
    <?php if(edutech_set($options, 'show_subcribe')):?>
    <div class="subscribe-banner p-color-bg wow fadeInUp">
        <div class="container">
            <h3><?php echo wp_kses_post(edutech_set($options, 'title'));?></h3>
            <p><?php echo wp_kses_post(edutech_set($options, 'text'));?></p>
            <form method="post" action="http://feedburner.google.com/fb/a/mailverify" accept-charset="utf-8" class="clear-fix">
                <input type="email" class="float-left wow fadeInLeft" placeholder="<?php esc_attr_e('Email address', 'edutech');?>">
                <input type="hidden" id="uri2" name="uri" value="<?php echo wp_kses_post(edutech_set($options, 'id')); ?>">
			  	<input type="hidden" value="en_US" name="loc">
                <button class="float-left tran3s wow fadeInRight"><?php esc_html_e('Subcribe', 'edutech');?></button>
            </form>
        </div>
    </div>
    <?php endif;?>
    <!-- Footer ______________________________ -->
    <footer>
        <?php if(!edutech_set($options, 'hide_upper_footer')):?>
        <?php if ( is_active_sidebar( 'footer-sidebar' ) ) { ?>
        <div class="top-footer">
            
                <div class="container">
                    <div class="row clearfix">
                        <?php dynamic_sidebar( 'footer-sidebar' ); ?>
                    </div>
                </div>
            
        </div> <!-- /.top-footer -->
        <?php } ?>
        <?php endif;?>
		
		<?php if(!(edutech_set($options, 'hide_bottom_footer'))):?>
        <div class="bottom-footer">
            <p><?php echo wp_kses_post(edutech_set($options, 'copyright'));?></p>
        </div> <!-- /.bottom-footer -->
        <?php endif;?>
    </footer>

    <!-- Scroll Top Button -->
    <button class="scroll-top tran3s p-color-bg">
        <i class="fa fa-angle-up" aria-hidden="true"></i>
    </button>
    
    <!-- pre loader  -->
    <?php if(edutech_set($options, 'preloader')):?>
    <div id="loader-wrapper">
        <div id="loader"></div>
    </div>
    <?php endif;?>
</div>    
<?php wp_footer(); ?>
</body>
</html>