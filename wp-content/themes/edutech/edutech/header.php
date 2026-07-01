<?php $options = _WSH()->option();
	edutech_bunch_global_variable();
	$icon_href = (edutech_set( $options, 'site_favicon' )) ? edutech_set( $options, 'site_favicon' ) : get_template_directory_uri().'/images/favicon.png';
 ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
	<head>
		 <!-- Basic -->
	    <meta charset="<?php bloginfo( 'charset' ); ?>">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<!-- Favcon -->
		<?php if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ):?>
			<link rel="shortcut icon" type="image/png" href="<?php echo esc_url($icon_href);?>">
		<?php endif;?>
		<?php wp_head(); ?>
	</head>
	<body <?php body_class(); ?>>
    <?php
	if ( ! function_exists( 'wp_body_open' ) ) {
			function wp_body_open() {
				do_action( 'wp_body_open' );
			}
	}?>
    
    <div class="main-page-wrapper">


        <!-- Header _________________________________ -->
        <header class="inner-header">

			<?php if(edutech_set($options, 'address') || edutech_set($options, 'email') || edutech_set($options, 'phone') || edutech_set($options, 'lang_switcher') || edutech_set($options, 'show_shocial_icons')):?>
            <div class="top-header">
                <div class="container">
                    <div class="left-side float-left">
                        <ul>
                        	<?php if(edutech_set($options, 'address')):?>
                            <li><span class="icon round-border"><i class="ficon flaticon-signs"></i></span> <a href="" class="tran3s"><?php echo nl2br(wp_kses_post(edutech_set($options, 'address')));?></a></li>
                            <?php endif;?>
							<?php if(edutech_set($options, 'email')):?>
                            <li><span class="icon round-border"><i class="ficon flaticon-multimedia"></i></span> <a href="mailto:<?php echo sanitize_email(edutech_set($options, 'email'))?>" class="tran3s"><?php echo sanitize_email(edutech_set($options, 'email'))?></a></li>
                            <?php endif;?>
                            <?php if(edutech_set($options, 'phone')):?>
                            <li><span class="icon round-border"><i class="ficon flaticon-technology"></i></span> <a href="Tel:<?php echo nl2br(wp_kses_post(edutech_set($options, 'phone')));?>" class="tran3s"><?php echo nl2br(wp_kses_post(edutech_set($options, 'phone')));?></a></li>
                            <?php endif;?>
                            <?php if(edutech_set($options, 'lang_switcher')): ?>
                            <li><span class="icon round-border"><i class="ficon flaticon-translation"></i></span>
                                <div id="polyglotLanguageSwitcher" class="selectpicker">
                                    <?php do_action('wpml_add_language_selector'); ?>
                                </div>
                            </li>
                            <?php endif;?>
                        </ul>
                    </div> <!-- /.left-side -->
                    <?php if(edutech_set($options, 'show_shocial_icons')):?>
                    <div class="right-side float-right">
                        <?php if($socials = edutech_set(edutech_set($options, 'social_media'), 'social_media')):?>
                        <ul>
                        	<?php foreach($socials as $key => $value):
								if(edutech_set($value, 'tocopy')) continue;
							?>
                            <li><a href="<?php echo esc_url(edutech_set($value, 'social_link'));?>" class="tran3s round-border icon"><i class="fa <?php echo wp_kses_post(edutech_set($value, 'social_icon'));?>"></i></a></li>
                            <?php endforeach;?>
                        </ul>
                        <?php endif;?>
                    </div> <!-- /.right-side -->
                    <?php endif;?>
                </div>
            </div> <!-- /.top-header -->
			<?php endif;?>
            <!-- _______________________ Theme Menu _____________________ -->

            <div class="main-menu-wrapper clear-fix fixed">
                <div class="main-menu-wrapper clear-fix">
                    <div class="main-menu-wrapper clear-fix fixed">
                        <div class="logo float-left">
                        	<?php if(edutech_set($options, 'logo_image')):?>
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url(edutech_set($options, 'logo_image'));?>" alt="<?php esc_attr_e('image', 'edutech')?>" title="<?php esc_attr_e('Logo', 'edutech');?>"></a>
                            <?php else:?>
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url(get_template_directory_uri().'/images/logo/logo.png');?>" alt="<?php esc_attr_e('Logo', 'edutech');?>"></a>
                            <?php endif;?>
                        </div>
						<?php if( edutech_set( $options, 'search_form' ) ):?>
                        	<?php get_template_part('searchform3')?>
                        <?php endif;?>

                        <!-- Menu -->
                        <nav class="navbar float-right">
                           <!-- Brand and toggle get grouped for better mobile display -->
                           <div class="navbar-header">
                             <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse-1" aria-expanded="false">
                               <span class="sr-only"><?php esc_html_e('Toggle navigation', 'edutech');?></span>
                               <span class="icon-bar"></span>
                               <span class="icon-bar"></span>
                               <span class="icon-bar"></span>
                             </button>
                           </div>
                           <!-- Collect the nav links, forms, and other content for toggling -->
                           <div class="collapse navbar-collapse" id="navbar-collapse-1">
                             <ul class="nav navbar-nav">
                             	<?php wp_nav_menu( array( 'theme_location' => 'main_menu', 'container_id' => 'navbar-collapse-1',
									'container_class'=>'navbar-collapse collapse navbar-right',
									'menu_class'=>'nav navbar-nav',
									'fallback_cb'=>false, 
									'items_wrap' => '%3$s', 
									'container'=>false,
									'walker'=> new Bunch_Bootstrap_walker()  
								) ); ?>
                             </ul>
                           </div><!-- /.navbar-collapse -->
                        </nav>
                    </div>
                </div> <!-- /.main-menu-wrapper -->
            </div>
        </header>