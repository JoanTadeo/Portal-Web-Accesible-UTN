<?php

$theme_option = get_option(BUNCH_NAME.'_theme_options');  //printr($options);

$service_slug = bunch_set($theme_option , 'service_permalink' , 'services') ;

$gallery_slug = bunch_set($theme_option , 'gallery_permalink' , 'gallery') ;

$team_slug = bunch_set($theme_option , 'team_permalink' , 'teams') ;

$testimonial_slug = bunch_set($theme_option , 'testimonial_permalink' , 'testimonials') ;

$faqs_slug = bunch_set($theme_option , 'faqs_permalink' , 'faqs') ;

$options = array();

$options['bunch_services'] = array(

								'labels' => array(__('Course', BUNCH_NAME), __('Course', BUNCH_NAME)),

								'slug' => $service_slug ,

								'label_args' => array('menu_name' => __('Courses', BUNCH_NAME)),

								'supports' => array( 'title' , 'editor' , 'thumbnail' ),

								'label' => __('Course', BUNCH_NAME),

								'args'=>array(

										'menu_icon'=>'dashicons-products' , 

										'taxonomies'=>array('services_category')

								)

							);

$options['bunch_team'] = array(

								'labels' => array(__('Teacher', BUNCH_NAME), __('Teacher', BUNCH_NAME)),

								'slug' => $team_slug ,

								'label_args' => array('menu_name' => __('Teachers', BUNCH_NAME)),

								'supports' => array( 'title', 'editor' , 'thumbnail'),

								'label' => __('Teacher', BUNCH_NAME),

								'args'=>array(

											'menu_icon'=>'dashicons-groups' , 

											'taxonomies'=>array('team_category')

								)

							);

$options['bunch_testimonials'] = array(

								'labels' => array(__('Testimonial', BUNCH_NAME), __('Testimonial', BUNCH_NAME)),

								'slug' => $testimonial_slug ,

								'label_args' => array('menu_name' => __('Testimonials', BUNCH_NAME)),

								'supports' => array( 'title' , 'editor' , 'thumbnail' ),

								'label' => __('Testimonial', BUNCH_NAME),

								'args'=>array(

										'menu_icon'=>'dashicons-testimonial' , 

										'taxonomies'=>array('testimonials_category')

								)

							);

$options['bunch_faqs'] = array(

								'labels' => array(__('FAQ', BUNCH_NAME), __('FAQ', BUNCH_NAME)),

								'slug' => $faqs_slug ,

								'label_args' => array('menu_name' => __('FAQs', BUNCH_NAME)),

								'supports' => array( 'title' , 'editor' , 'thumbnail' ),

								'label' => __('FAQ', BUNCH_NAME),

								'args'=>array(

										'menu_icon'=>'dashicons-testimonial' , 

										'taxonomies'=>array('faqs_category')

								)

							);

