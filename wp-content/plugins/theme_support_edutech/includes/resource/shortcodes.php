<?php
$bunch_sc = array();
//Book Library Shortcode
$bunch_sc['bunch_book_library']	=	array(
					"name" => __("Book Library", BUNCH_NAME),
					"base" => "bunch_book_library",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Book Library.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "dropdown",
						   "heading" => __("Icon", BUNCH_NAME),
						   "param_name" => "icon",
						   "value" => (array)vp_get_fontawesome_icons(),
						   "description" => __("Choose Icon for Course", BUNCH_NAME),
						   "group" => esc_html__('Learn Course', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learn Course', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learn Course', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Button Link', BUNCH_NAME ),
						   "param_name" => "btn_link",
						   "description" => __('Enter The Button Link to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learn Course', BUNCH_NAME )
						),
						array(
						   "type" => "attach_image",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Image', BUNCH_NAME ),
						   "param_name" => "img",
						   "description" => __('Enter The Section Image to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "heading" => __("Icon", BUNCH_NAME),
						   "param_name" => "icon1",
						   "value" => (array)vp_get_fontawesome_icons(),
						   "description" => __("Choose Icon for Course", BUNCH_NAME),
						   "group" => esc_html__('Book Library', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title1",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Book Library', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text1",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Book Library', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Button Link', BUNCH_NAME ),
						   "param_name" => "btn_link1",
						   "description" => __('Enter The Button Link to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Book Library', BUNCH_NAME )
						),
					)
				);

//Course Search Shortcode				
$bunch_sc['bunch_course_search']	=	array(
					"name" => __("Search Course", BUNCH_NAME),
					"base" => "bunch_course_search",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Search Course.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title for own help.', BUNCH_NAME ),
						),
						array(
						   "type" => "checkbox",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Style Version 2', BUNCH_NAME ),
						   "param_name" => "style_two",
						   'value' => array(__('Style Version 2', BUNCH_NAME )=>true),
						   "description" => __('Choose whether you want to Show the Style Version 2 of section.', BUNCH_NAME )
						),
					)
				);
				
//Wellcome Courses Shortcode				
$bunch_sc['bunch_wellcome_edu']	=	array(
					"name" => __("Wellcome Courses", BUNCH_NAME),
					"base" => "bunch_wellcome_edu",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Wellcome Courses.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Sub Title', BUNCH_NAME ),
						   "param_name" => "sub_title",
						   "description" => __('Enter The Sub Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Limit Of Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'services_category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "checkbox",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Style Version 2', BUNCH_NAME ),
						   "param_name" => "style_two",
						   'value' => array(__('Style Version 2', BUNCH_NAME )=>true),
						   "description" => __('Choose whether you want to Show the Style Version 2 of section.', BUNCH_NAME )
						),
					)
				);
				
//Popular Courses Shortcode				
$bunch_sc['bunch_popular_courses']	=	array(
					"name" => __("Popular Courses", BUNCH_NAME),
					"base" => "bunch_popular_courses",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Popular Courses.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Limit Of Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'services_category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "checkbox",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Style Version 2', BUNCH_NAME ),
						   "param_name" => "style_two",
						   'value' => array(__('Style Version 2', BUNCH_NAME )=>true),
						   "description" => __('Choose whether you want to remove the Margin of section.', BUNCH_NAME )
						),
					)
				);	
//Fun Counter Shortcode				
$bunch_sc['bunch_parallex_fun_counter']	=	array(
					"name" => __("Fun Counter", BUNCH_NAME),
					"base" => "bunch_parallex_fun_counter",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Fun Counter.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "attach_image",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Bg Image', BUNCH_NAME ),
						   "param_name" => "bg_img",
						   "description" => __('Enter The Background Image to show.', BUNCH_NAME ),
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "content",
						   "description" => __('Enter The Title to show.', BUNCH_NAME ),
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Title to show.', BUNCH_NAME ),
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Sub Title', BUNCH_NAME ),
						   "param_name" => "sub_title",
						   "description" => __('Enter The Sub Title for own help.', BUNCH_NAME ),
						),
						array(
						   "type" => "checkbox",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Margin Adjustment', BUNCH_NAME ),
						   "param_name" => "style_two",
						   'value' => array(__('Margin Adjustment', BUNCH_NAME )=>true),
						   "description" => __('Choose whether you want to Add the Margin Top of section.', BUNCH_NAME )
						),
						// params group
			            array(
			                'type' => 'param_group',
			                'value' => '',
			                'param_name' => 'fun_counter',
							'group' => esc_html__('Fun Counter', BUNCH_NAME),
			                // Note params is mapped inside param-group:
			                'params' => array(
			                    array(
								   "type" => "dropdown",
								   "heading" => __("Icon", BUNCH_NAME),
								   "param_name" => "icon",
								   "value" => (array)vp_get_fontawesome_icons(),
								   "description" => __("Choose Icon for Course", BUNCH_NAME)
								),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Title', BUNCH_NAME ),
			                        'param_name' => 'title',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Data Start', BUNCH_NAME ),
			                        'param_name' => 'data_start',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Data Stop', BUNCH_NAME ),
			                        'param_name' => 'data_stop',
			                    ),
			                    array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Symbol', BUNCH_NAME ),
			                        'param_name' => 'symble',
			                    ),
			                )
			            ),
					)
				);
//Call To Action Shortcode
$bunch_sc['bunch_call_to_action']	=	array(
					"name" => __("Call To Action", BUNCH_NAME),
					"base" => "bunch_call_to_action",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Call To Action.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Content', BUNCH_NAME ),
						   "param_name" => "content",
						   "description" => __('Enter The Section Content to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Button Link', BUNCH_NAME ),
						   "param_name" => "btn_link",
						   "description" => __('Enter The Button Link to Show.', BUNCH_NAME )
						),
					)
				);	
				
//Latest News Shortcode				
$bunch_sc['bunch_latest_news']	=	array(
					"name" => __("Latest News", BUNCH_NAME),
					"base" => "bunch_latest_news",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Latest News.', BUNCH_NAME),
					"params" => array(
					   	array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Limit Of Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "checkbox",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Style Version 2', BUNCH_NAME ),
						   "param_name" => "style_two",
						   'value' => array(__('Style Version 2', BUNCH_NAME )=>true),
						   "description" => __('Choose whether you want to Show the Style Version 2 of section.', BUNCH_NAME )
						),
					)
				);
				
//Testimonial Shortcode				
$bunch_sc['bunch_testimonial_faqs']	=	array(
					"name" => __("Testimonial & faqs", BUNCH_NAME),
					"base" => "bunch_testimonial_faqs",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Testimonial & faq s.', BUNCH_NAME),
					"params" => array(
					   	array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Limit Of Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'testimonials_category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Faqs Title', BUNCH_NAME ),
						   "param_name" => "faq_title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "checkbox",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Style Version 2', BUNCH_NAME ),
						   "param_name" => "style_two",
						   'value' => array(__('Style Version 2', BUNCH_NAME )=>true),
						   "description" => __('Choose whether you want to Show the Style Two of section.', BUNCH_NAME )
						),
						// params group
			            array(
			                'type' => 'param_group',
			                'value' => '',
			                'param_name' => 'faq_acc',
							'group' => esc_html__('Faqs Accordian', BUNCH_NAME),
			                // Note params is mapped inside param-group:
			                'params' => array(
			                    array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Title', BUNCH_NAME ),
			                        'param_name' => 'title1',
			                    ),
								array(
			                        'type' => 'textarea',
			                        'value' => '',
			                        'heading' => esc_html__('Text', BUNCH_NAME ),
			                        'param_name' => 'text',
			                    ),
			                    
			                )
			            ),
					)
				);				
																										
//Book Library Slider Shortcode
$bunch_sc['bunch_book_library_slider']	=	array(
					"name" => __("Book Library With Slider", BUNCH_NAME),
					"base" => "bunch_book_library_slider",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Book Library With Slider.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "dropdown",
						   "heading" => __("Icon", BUNCH_NAME),
						   "param_name" => "icon",
						   "value" => (array)vp_get_fontawesome_icons(),
						   "description" => __("Choose Icon for Course", BUNCH_NAME),
						   "group" => esc_html__('Learn Course', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learn Course', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learn Course', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Button Link', BUNCH_NAME ),
						   "param_name" => "btn_link",
						   "description" => __('Enter The Button Link to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learn Course', BUNCH_NAME )
						),
						array(
						   "type" => "attach_image",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Image', BUNCH_NAME ),
						   "param_name" => "img",
						   "description" => __('Enter The Section Image to Show.', BUNCH_NAME )
						),
						// params group
			            array(
			                'type' => 'param_group',
			                'value' => '',
			                'param_name' => 'slider',
							'group' => esc_html__('Slider', BUNCH_NAME),
			                // Note params is mapped inside param-group:
			                'params' => array(
			                    array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Title', BUNCH_NAME ),
			                        'param_name' => 'title_slider',
			                    ),
								array(
			                        'type' => 'textarea',
			                        'value' => '',
			                        'heading' => esc_html__('Text', BUNCH_NAME ),
			                        'param_name' => 'text_slider',
			                    ),
			                    
			                )
			            ),
						array(
						   "type" => "dropdown",
						   "heading" => __("Icon", BUNCH_NAME),
						   "param_name" => "icon1",
						   "value" => (array)vp_get_fontawesome_icons(),
						   "description" => __("Choose Icon for Course", BUNCH_NAME),
						   "group" => esc_html__('Book Library', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title1",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Book Library', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text1",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Book Library', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Button Link', BUNCH_NAME ),
						   "param_name" => "btn_link1",
						   "description" => __('Enter The Button Link to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Book Library', BUNCH_NAME )
						),
					)
				);

//Our Teacher Shortcode				
$bunch_sc['bunch_our_teacher']	=	array(
					"name" => __("Our Teachers", BUNCH_NAME),
					"base" => "bunch_our_teacher",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Our Teachers.', BUNCH_NAME),
					"params" => array(
					   	array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'team_category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "checkbox",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Style Version 2', BUNCH_NAME ),
						   "param_name" => "style_two",
						   'value' => array(__('Style Version 2', BUNCH_NAME )=>true),
						   "description" => __('Choose whether you want to Show the Style Version 2 of section.', BUNCH_NAME )
						),
					)
				);
				
$bunch_sc['bunch_latest_event_slider']	=	array(
					"name" => __("Latest Event", BUNCH_NAME),
					"base" => "bunch_latest_event_slider",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Latest Event.', BUNCH_NAME),
					"params" => array(
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Text Limit to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of members to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'tribe_events_cat', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						
					)
				);				
				
//Our Certification Shortcode
$bunch_sc['bunch_our_certification']	=	array(
					"name" => __("Our Certification", BUNCH_NAME),
					"base" => "bunch_our_certification",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Our Certification.', BUNCH_NAME),
					"params" => array(
					   	
						// params group
			            array(
			                'type' => 'param_group',
			                'value' => '',
			                'param_name' => 'slider',
							'group' => esc_html__('Slider', BUNCH_NAME),
			                // Note params is mapped inside param-group:
			                'params' => array(
			                    array(
			                        'type' => 'attach_image',
			                        'value' => '',
			                        'heading' => esc_html__('Image', BUNCH_NAME ),
			                        'param_name' => 'img',
			                    ),
			                    
			                )
			            ),
					)
				);
//Popular Courses Shortcode				
$bunch_sc['bunch_courses_grid']	=	array(
					"name" => __("Courses Grid View", BUNCH_NAME),
					"base" => "bunch_courses_grid",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Courses Grid View.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Limit Of Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'services_category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
					)
				);	
				
$bunch_sc['bunch_free_events']	=	array(
					"name" => __("Free Events", BUNCH_NAME),
					"base" => "bunch_free_events",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Free Events.', BUNCH_NAME),
					"params" => array(
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Text Limit to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of members to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'tribe_events_cat', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						
					)
				);				
				
//Popular Courses Shortcode				
$bunch_sc['bunch_courses_list']	=	array(
					"name" => __("Courses List View", BUNCH_NAME),
					"base" => "bunch_courses_list",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Courses List View.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Limit Of Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'services_category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
					)
				);
				
$bunch_sc['bunch_courses_detail']	=	array(
					"name" => __("Courses Detail", BUNCH_NAME),
					"base" => "bunch_courses_detail",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Courses Detail.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "attach_image",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Feature Image', BUNCH_NAME ),
						   "param_name" => "img",
						   "description" => __('Enter The Image to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Price', BUNCH_NAME ),
						   "param_name" => "price",
						   "description" => __('Enter The Price to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Location', BUNCH_NAME ),
						   "param_name" => "location",
						   "description" => __('Enter The location to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Course Title', BUNCH_NAME ),
						   "param_name" => "course_title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Course Details', BUNCH_NAME ),
						   "param_name" => "content",
						   "description" => __('Enter The Content to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title1",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learning Help', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The text to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learning Help', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Features', BUNCH_NAME ),
						   "param_name" => "feature_str",
						   "description" => __('Enter The Features to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Learning Help', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title2",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Requirements', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Features', BUNCH_NAME ),
						   "param_name" => "feature_strs",
						   "description" => __('Enter The Features to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Requirements', BUNCH_NAME )
						),
						
						// params group
			            array(
			                'type' => 'param_group',
			                'value' => '',
			                'param_name' => 'testimonial',
							'group' => esc_html__('Instructor', BUNCH_NAME),
			                // Note params is mapped inside param-group:
			                
							'params' => array(
			                    array(
			                        'type' => 'attach_image',
			                        'value' => '',
			                        'heading' => esc_html__('Thumb Image', BUNCH_NAME ),
			                        'param_name' => 'thumb',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Title', BUNCH_NAME ),
			                        'param_name' => 'title_ins',
			                    ),
								array(
								   "type" => "dropdown",
								   "heading" => esc_html__( 'Stars Rating', BUNCH_NAME ),
								   "param_name" => "course_rating",
								   'value' => array_flip( array('select'=>__('Select Rating', BUNCH_NAME),'1'=>__('1', BUNCH_NAME),'2'=>__('2', BUNCH_NAME) ,'3'=>__('3', BUNCH_NAME) ,'4'=>__('4', BUNCH_NAME),'5' =>__('5', BUNCH_NAME) ) ),			
								   "description" => esc_html__( 'Choose Stars Rating.', BUNCH_NAME )
								),
								array(
			                        'type' => 'textarea',
			                        'value' => '',
			                        'heading' => esc_html__('Text', BUNCH_NAME ),
			                        'param_name' => 'ins_text',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Phone', BUNCH_NAME ),
			                        'param_name' => 'phone',
			                    ),
			                    array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Email', BUNCH_NAME ),
			                        'param_name' => 'email',
			                    ),
			                )
			            ),
						
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Lectures', BUNCH_NAME ),
						   "param_name" => "lec",
						   "description" => __('Enter The Lectures to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Skills Information', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Duration', BUNCH_NAME ),
						   "param_name" => "duration",
						   "description" => __('Enter The Duration to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Skills Information', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Skill level', BUNCH_NAME ),
						   "param_name" => "skill",
						   "description" => __('Enter The Skill level to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Skills Information', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Language', BUNCH_NAME ),
						   "param_name" => "lang",
						   "description" => __('Enter The Language to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Skills Information', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Students', BUNCH_NAME ),
						   "param_name" => "student",
						   "description" => __('Enter The Students to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Skills Information', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Certificate', BUNCH_NAME ),
						   "param_name" => "cert",
						   "description" => __('Enter The Certificate to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Skills Information', BUNCH_NAME )
						),
						
						// params group
			            array(
			                'type' => 'param_group',
			                'value' => '',
			                'param_name' => 'accordian_panel',
							'group' => esc_html__('Accordian', BUNCH_NAME),
			                // Note params is mapped inside param-group:
			                
							'params' => array(
			                    array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Title', BUNCH_NAME ),
			                        'param_name' => 'acc_title',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Tag', BUNCH_NAME ),
			                        'param_name' => 'acc_tag',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Type', BUNCH_NAME ),
			                        'param_name' => 'acc_type',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Duration', BUNCH_NAME ),
			                        'param_name' => 'acc_duration',
			                    ),
			                    array(
			                        'type' => 'attach_image',
			                        'value' => '',
			                        'heading' => esc_html__('Video', BUNCH_NAME ),
			                        'param_name' => 'video',
			                    ),
								array(
			                        'type' => 'textarea',
			                        'value' => '',
			                        'heading' => esc_html__('Text', BUNCH_NAME ),
			                        'param_name' => 'acc_text',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('PDF Link', BUNCH_NAME ),
			                        'param_name' => 'pdf_link',
			                    ),
								array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('PDF Link', BUNCH_NAME ),
			                        'param_name' => 'pdf_link2',
			                    ),
			                )
			            ),
						
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Facebook Link', BUNCH_NAME ),
						   "param_name" => "fb",
						   "description" => __('Enter The Facebook Link to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Twitter Link', BUNCH_NAME ),
						   "param_name" => "tweet",
						   "description" => __('Enter The Twitter Link to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Google+ Link', BUNCH_NAME ),
						   "param_name" => "gplus",
						   "description" => __('Enter The Google+ Link to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Button Link', BUNCH_NAME ),
						   "param_name" => "btn_link",
						   "description" => __('Enter The Button Link to Show.', BUNCH_NAME )
						),
					)
				);				
				
$bunch_sc['bunch_our_events']	=	array(
					"name" => __("Our Events", BUNCH_NAME),
					"base" => "bunch_our_events",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Our Events.', BUNCH_NAME),
					"params" => array(
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Text Limit to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of members to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'tribe_events_cat', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "checkbox",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Style Version 2', BUNCH_NAME ),
						   "param_name" => "style_two",
						   'value' => array(__('Style Version 2', BUNCH_NAME )=>true),
						   "description" => __('Choose whether you want to Show the Title and Text of section.', BUNCH_NAME )
						),
						
					)
				);

$bunch_sc['bunch_important_events']	=	array(
					"name" => __("Important Events", BUNCH_NAME),
					"base" => "bunch_important_events",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Important Events.', BUNCH_NAME),
					"params" => array(
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Text Limit to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of members to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'tribe_events_cat', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						
					)
				);
								
//Our Teacher Shortcode				
$bunch_sc['bunch_our_teacher_v2']	=	array(
					"name" => __("Our Teachers V2", BUNCH_NAME),
					"base" => "bunch_our_teacher_v2",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Our Teachers V2.', BUNCH_NAME),
					"params" => array(
					   	array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'team_category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
					)
				);
				
//Teacher Detail Shortcode
$bunch_sc['bunch_teacher_detail']	=	array(
					"name" => __("Teacher Profile", BUNCH_NAME),
					"base" => "bunch_teacher_detail",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Teacher Profile.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Biography', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Biography', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title1",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Experience', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Detail', BUNCH_NAME ),
						   "param_name" => "detail",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Experience', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Features', BUNCH_NAME ),
						   "param_name" => "feature_str",
						   "description" => __('Enter The Feature one per line each.', BUNCH_NAME ),
						   "group" => esc_html__('Experience', BUNCH_NAME )
						),
						
						// params group
			            array(
			                'type' => 'param_group',
			                'value' => '',
			                'param_name' => 'accordian_panel',
							'group' => esc_html__('Accordian Panel', BUNCH_NAME),
			                // Note params is mapped inside param-group:
			                
							'params' => array(
			                    array(
			                        'type' => 'textfield',
			                        'value' => '',
			                        'heading' => esc_html__('Title', BUNCH_NAME ),
			                        'param_name' => 'acc_title',
			                    ),
								array(
			                        'type' => 'textarea',
			                        'value' => '',
			                        'heading' => esc_html__('Text', BUNCH_NAME ),
			                        'param_name' => 'acc_text',
			                    ),
			                    
			                )
			            ),
						array(
						   "type" => "attach_image",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Image', BUNCH_NAME ),
						   "param_name" => "img",
						   "description" => __('Enter The Section Image to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "author",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Speciality', BUNCH_NAME ),
						   "param_name" => "cat",
						   "description" => __('Enter The Speciality to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Designation', BUNCH_NAME ),
						   "param_name" => "des",
						   "description" => __('Enter The Designation to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Email', BUNCH_NAME ),
						   "param_name" => "email",
						   "description" => __('Enter The Email to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Phone', BUNCH_NAME ),
						   "param_name" => "phone",
						   "description" => __('Enter The Phone to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Website', BUNCH_NAME ),
						   "param_name" => "web",
						   "description" => __('Enter The Website to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Facebook Link', BUNCH_NAME ),
						   "param_name" => "fb",
						   "description" => __('Enter The Facebook Link to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Twitter Link', BUNCH_NAME ),
						   "param_name" => "tweet",
						   "description" => __('Enter The Twitter Link to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Google+ Link', BUNCH_NAME ),
						   "param_name" => "gp",
						   "description" => __('Enter The Google+ Link to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Pinterest Link', BUNCH_NAME ),
						   "param_name" => "pin",
						   "description" => __('Enter The Pinterest Link to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Agent Info', BUNCH_NAME )
						),
					)
				);
//Our Teacher Shortcode				
$bunch_sc['bunch_faqs']	=	array(
					"name" => __("FAQ's", BUNCH_NAME),
					"base" => "bunch_faqs",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show The FAQ s.', BUNCH_NAME),
					"params" => array(
					   	array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Text Limit to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'faqs_category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
					)
				);	
				
//Latest News Shortcode				
$bunch_sc['bunch_blog']	=	array(
					"name" => __("Our Blog", BUNCH_NAME),
					"base" => "bunch_blog",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Our Blog.', BUNCH_NAME),
					"params" => array(
					   	array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text Limit', BUNCH_NAME ),
						   "param_name" => "text_limit",
						   "description" => __('Enter The Limit Of Text to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Number', BUNCH_NAME ),
						   "param_name" => "num",
						   "description" => __('Enter Number of Item to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __( 'Category', BUNCH_NAME ),
						   "param_name" => "cat",
						   "value" => array_flip( (array)bunch_get_categories( array( 'taxonomy' => 'category', 'hide_empty' => FALSE ), true ) ),
						   "description" => __( 'Choose Category.', BUNCH_NAME )
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order By", BUNCH_NAME),
						   "param_name" => "sort",
						   'value' => array_flip( array('select'=>__('Select Options', BUNCH_NAME),'date'=>__('Date', BUNCH_NAME),'title'=>__('Title', BUNCH_NAME) ,'name'=>__('Name', BUNCH_NAME) ,'author'=>__('Author', BUNCH_NAME),'comment_count' =>__('Comment Count', BUNCH_NAME),'random' =>__('Random', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
						array(
						   "type" => "dropdown",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __("Order", BUNCH_NAME),
						   "param_name" => "order",
						   'value' => array_flip(array('select'=>__('Select Options', BUNCH_NAME),'ASC'=>__('Ascending', BUNCH_NAME),'DESC'=>__('Descending', BUNCH_NAME) ) ),			
						   "description" => __("Enter the sorting order.", BUNCH_NAME)
						),
					)
				);
				
$bunch_sc['bunch_contact_form']	=	array(
					"name" => __("Contact Form", BUNCH_NAME),
					"base" => "bunch_contact_form",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Contact Form.', BUNCH_NAME),
					"params" => array(
					   	
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Form', BUNCH_NAME )
						),
						array(
						   "type" => "textarea_raw_html",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Contact Form Seven', BUNCH_NAME ),
						   "param_name" => "contact_form",
						   "description" => __('Enter The Genrated Code from Contact Form Seven to Show the form.', BUNCH_NAME ),
						   "group" => esc_html__('Form', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Title', BUNCH_NAME ),
						   "param_name" => "title1",
						   "description" => __('Enter The Title to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Contact Detail', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Text', BUNCH_NAME ),
						   "param_name" => "text",
						   "description" => __('Enter The Text to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Contact Detail', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Email', BUNCH_NAME ),
						   "param_name" => "email",
						   "description" => __('Enter The Email to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Contact Detail', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Phone', BUNCH_NAME ),
						   "param_name" => "phone",
						   "description" => __('Enter The Phone to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Contact Detail', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Address', BUNCH_NAME ),
						   "param_name" => "address",
						   "description" => __('Enter The Address to Show.', BUNCH_NAME ),
						   "group" => esc_html__('Contact Detail', BUNCH_NAME )
						),
					)
				);
$bunch_sc['bunch_google_map']	=	array(
					"name" => __("Google Map", BUNCH_NAME),
					"base" => "bunch_google_map",
					"class" => "",
					"category" => __('EduTech', BUNCH_NAME),
					"icon" => 'fa-briefcase' ,
					'description' => __('Show Google Map.', BUNCH_NAME),
					"params" => array(
					   	array(
						   "type" => "attach_image",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Marker Image', BUNCH_NAME ),
						   "param_name" => "marker_img",
						   "description" => __('Enter The Marker Image to Show.', BUNCH_NAME ),
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Data Zoom', BUNCH_NAME ),
						   "param_name" => "zoom",
						   "description" => __('Enter The Data Zoom to Show.', BUNCH_NAME ),
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Latitude', BUNCH_NAME ),
						   "param_name" => "lat",
						   "description" => __('Enter The Latitude of Map to Show the form.', BUNCH_NAME ),
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Longitude', BUNCH_NAME ),
						   "param_name" => "long",
						   "description" => __('Enter The Longitude to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Mark Title', BUNCH_NAME ),
						   "param_name" => "mark_title",
						   "description" => __('Enter The Mark Title to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Mark Address', BUNCH_NAME ),
						   "param_name" => "mark_address",
						   "description" => __('Enter The Mark Address to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textfield",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Email', BUNCH_NAME ),
						   "param_name" => "email",
						   "description" => __('Enter The Email to Show.', BUNCH_NAME )
						),
						array(
						   "type" => "textarea",
						   "holder" => "div",
						   "class" => "",
						   "heading" => __('Height', BUNCH_NAME ),
						   "param_name" => "height",
						   "description" => __('Enter The Height in px to Show.', BUNCH_NAME )
						),
					)
				);																														  											  			
/*----------------------------------------------------------------------------*/
$bunch_sc = apply_filters( '_bunch_shortcodes_array', $bunch_sc );
	
return $bunch_sc;