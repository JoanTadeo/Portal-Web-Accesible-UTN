<?php
add_action('after_setup_theme', 'edutech_bunch_theme_setup');
function edutech_bunch_theme_setup()
{
	global $wp_version;
	if(!defined('EDUTECH_VERSION')) define('EDUTECH_VERSION', '1.0');
	if( !defined( 'EDUTECH_ROOT' ) ) define('EDUTECH_ROOT', get_template_directory().'/');
	if( !defined( 'EDUTECH_URL' ) ) define('EDUTECH_URL', get_template_directory_uri().'/');	
	include_once get_template_directory() . '/includes/loader.php';
	
	
	load_theme_textdomain('edutech', get_template_directory() . '/languages');
	
	//ADD THUMBNAIL SUPPORT
	add_theme_support('post-thumbnails');
	add_theme_support('automatic-feed-links'); //Enables post and comment RSS feed links to head.
	add_theme_support('widgets'); //Add widgets and sidebar support
	add_theme_support( "title-tag" );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array(
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
	) );
	/** Register wp_nav_menus */
	if(function_exists('register_nav_menu'))
	{
		register_nav_menus(
			array(
				/** Register Main Menu location header */
				'main_menu' => esc_html__('Main Menu', 'edutech'),
			)
		);
	}
	if ( ! isset( $content_width ) ) $content_width = 960;
	add_image_size( 'edutech_370x250', 370, 250, true ); // '370x250 Popular Courses'
	add_image_size( 'edutech_230x230', 230, 230, true ); // '230x230 Our Teacher'
	add_image_size( 'edutech_550x250', 550, 250, true ); // '550x250 Course List '
	add_image_size( 'edutech_1170x440', 1170, 440, true ); // '1170x440 Blog Single'
	add_image_size( 'edutech_110x110', 110, 110, true ); // '110x110 Author Image '
}

function edutech_gutenberg_editor_palette_styles() {
    add_theme_support( 'editor-color-palette', array(
        array(
            'name' => esc_html__( 'strong yellow', 'edutech' ),
            'slug' => 'strong-yellow',
            'color' => '#f7bd00',
        ),
        array(
            'name' => esc_html__( 'strong white', 'edutech' ),
            'slug' => 'strong-white',
            'color' => '#fff',
        ),
		array(
            'name' => esc_html__( 'light black', 'edutech' ),
            'slug' => 'light-black',
            'color' => '#242424',
        ),
        array(
            'name' => esc_html__( 'very light gray', 'edutech' ),
            'slug' => 'very-light-gray',
            'color' => '#797979',
        ),
        array(
            'name' => esc_html__( 'very dark black', 'edutech' ),
            'slug' => 'very-dark-black',
            'color' => '#000000',
        ),
    ) );
	
	add_theme_support( 'editor-font-sizes', array(
		array(
			'name' => esc_html__( 'Small', 'edutech' ),
			'size' => 10,
			'slug' => 'small'
		),
		array(
			'name' => esc_html__( 'Normal', 'edutech' ),
			'size' => 15,
			'slug' => 'normal'
		),
		array(
			'name' => esc_html__( 'Large', 'edutech' ),
			'size' => 24,
			'slug' => 'large'
		),
		array(
			'name' => esc_html__( 'Huge', 'edutech' ),
			'size' => 36,
			'slug' => 'huge'
		)
	) );
	
}
add_action( 'after_setup_theme', 'edutech_gutenberg_editor_palette_styles' );

function edutech_bunch_widget_init()
{
	global $wp_registered_sidebars;
	$theme_options = _WSH()->option();
	
	register_sidebar(array(
	  'name' => esc_html__( 'Default Sidebar', 'edutech' ),
	  'id' => 'default-sidebar',
	  'description' => esc_html__( 'Widgets in this area will be shown on the right-hand side.', 'edutech' ),
	  'before_widget'=>'<div id="%1$s" class="widget sidebar-box %2$s">',
	  'after_widget'=>'</div>',
	  'before_title' => '<h4>',
	  'after_title' => '</h4>'
	));
	register_sidebar(array(
	  'name' => esc_html__( 'Footer Sidebar', 'edutech' ),
	  'id' => 'footer-sidebar',
	  'description' => esc_html__( 'Widgets in this area will be shown in Footer Area.', 'edutech' ),
	  'before_widget'=>'<div id="%1$s"  class="col-lg-3 col-md-6 col-sm-6 col-xs-12 footer-widget %2$s">',
	  'after_widget'=>'</div>',
	  'before_title' => '<h4>',
	  'after_title' => '</h4>'
	));
	
	register_sidebar(array(
	  'name' => esc_html__( 'Blog Listing', 'edutech' ),
	  'id' => 'blog-sidebar',
	  'description' => esc_html__( 'Widgets in this area will be shown on the right-hand side.', 'edutech' ),
	  'before_widget'=>'<div id="%1$s" class="widget sidebar-box %2$s">',
	  'after_widget'=>'</div>',
	  'before_title' => '<h4>',
	  'after_title' => '</h4>'
	));
	if( !is_object( _WSH() )  )  return;
	$sidebars = edutech_set(edutech_set( $theme_options, 'dynamic_sidebar' ) , 'dynamic_sidebar' ); 
	foreach( array_filter((array)$sidebars) as $sidebar)
	{
		if(edutech_set($sidebar , 'topcopy')) continue ;
		
		$name = edutech_set( $sidebar, 'sidebar_name' );
		
		if( ! $name ) continue;
		$slug = edutech_bunch_slug( $name ) ;
		
		register_sidebar( array(
			'name' => $name,
			'id' =>  $slug ,
			'before_widget' => '<div id="%1$s" class="side-bar widget sidebar_widget %2$s">',
			'after_widget' => "</div>",
			'before_title' => '<h6 class="title-style-one">',
			'after_title' => '</h6>',
		) );		
	}
	
	update_option('wp_registered_sidebars' , $wp_registered_sidebars) ;
}
add_action( 'widgets_init', 'edutech_bunch_widget_init' );
// Update items in cart via AJAX
function edutech_load_head_scripts() {
    $options = _WSH()->option();
	if ( !is_admin() ) {
		$protocol = is_ssl() ? 'https://' : 'http://';
		if(edutech_set($options, 'map_api_key')){
		$map_path = '?key='.edutech_set($options, 'map_api_key');
		wp_enqueue_script( 'map_api', ''.$protocol.'maps.google.com/maps/api/js'.$map_path, array(), false, false );
		wp_enqueue_script( 'jquery-googlemap', get_template_directory_uri().'/vendor/gmap.js', array(), false, false );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'edutech_load_head_scripts' );
//global variables
function edutech_bunch_global_variable() {
    global $wp_query;
}

function edutech_enqueue_scripts() {
	$options = _WSH()->option();
    //styles
	wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/vendor/bootstrap/bootstrap.css' );
	wp_enqueue_style( 'bootstrap-select', get_template_directory_uri() . '/vendor/bootstrap-select/dist/css/bootstrap-select.css' );
	wp_enqueue_style( 'timepicker', get_template_directory_uri() . '/vendor/time-picker/jquery.timepicker.css' );
	wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/fonts/font-awesome/css/font-awesome.min.css' );
	wp_enqueue_style( 'flaticon', get_template_directory_uri() . '/css/flaticon.css' );
	wp_enqueue_style( 'owl-carousel', get_template_directory_uri() . '/vendor/owl-carousel/owl.carousel.css' );
	wp_enqueue_style( 'owl-theme', get_template_directory_uri() . '/vendor/owl-carousel/owl.theme.css' );
	wp_enqueue_style( 'animate', get_template_directory_uri() . '/vendor/WOW-master/css/libs/animate.css' );
	wp_enqueue_style( 'edutech_main-style', get_stylesheet_uri() );
	wp_enqueue_style( 'spinseo-gutenberg-style', get_template_directory_uri() . '/css/gutenberg.css' );
	wp_enqueue_style( 'edutech_custom-style', get_template_directory_uri() . '/css/custom.css' );
	wp_enqueue_style( 'edutech_responsive', get_template_directory_uri() . '/css/responsive.css' );
	
	
    //scripts
	wp_enqueue_script( 'jquery-ui-core' );
	wp_enqueue_script( 'bootstrap', get_template_directory_uri().'/vendor/bootstrap/bootstrap.min.js', array(), false, true );
	wp_enqueue_script( 'boots-select', get_template_directory_uri().'/vendor/bootstrap-select/dist/js/bootstrap-select.js', array(), false, true );
	wp_enqueue_script( 'owl-carousel', get_template_directory_uri().'/vendor/owl-carousel/owl.carousel.min.js', array(), false, true );
	wp_enqueue_script( 'timepicker', get_template_directory_uri().'/vendor/time-picker/jquery.timepicker.min.js', array(), false, true );
	wp_enqueue_script( 'wow', get_template_directory_uri().'/vendor/WOW-master/dist/wow.min.js', array(), false, true );
	wp_enqueue_script( 'appear', get_template_directory_uri().'/vendor/jquery.appear.js', array(), false, true );
	wp_enqueue_script( 'countTo-progress', get_template_directory_uri().'/vendor/jquery.countTo.js', array(), false, true );
	if(edutech_set($options, 'map_api_key')){
	wp_enqueue_script( 'gmap', get_template_directory_uri().'/js/map-script.js', array(), false, true );
	}
	wp_enqueue_script( 'edutech_main_script', get_template_directory_uri().'/js/theme.js', array(), false, true );
	if( is_singular() ) wp_enqueue_script('comment-reply');
	
}
add_action( 'wp_enqueue_scripts', 'edutech_enqueue_scripts' );

/*-------------------------------------------------------------*/
function edutech_theme_slug_fonts_url() {
    $fonts_url = '';
 
    /* Translators: If there are characters in your language that are not
    * supported by Lora, translate this to 'off'. Do not translate
    * into your own language.
    */
    $lato = _x( 'on', 'Lato font: on or off', 'edutech' );
	
    /* Translators: If there are characters in your language that are not
    * supported by Open Sans, translate this to 'off'. Do not translate
    * into your own language.
    */
    $open_sans = _x( 'on', 'Open Sans font: on or off', 'edutech' );
 
    if ( 'off' !== $lato || 'off' !== $open_sans ) {
        $font_families = array();
 
        if ( 'off' !== $lato ) {
            $font_families[] = 'Lato:700';
        }
		
		if ( 'off' !== $open_sans ) {
            $font_families[] = 'Open Sans:400,600,700';
        }
 
        $query_args = array(
            'family' => urlencode( implode( '|', $font_families ) ),
            'subset' => urlencode( 'latin,latin-ext' ),
        );
 
        $fonts_url = add_query_arg( $query_args, 'https://fonts.googleapis.com/css' );
    }
 
    return esc_url_raw( $fonts_url );
}
function edutech_theme_slug_scripts_styles() {
    wp_enqueue_style( 'edutech-theme-slug-fonts', edutech_theme_slug_fonts_url(), array(), null );
}
add_action( 'wp_enqueue_scripts', 'edutech_theme_slug_scripts_styles' );
/*---------------------------------------------------------------------*/
function edutech_add_editor_styles() {
    add_editor_style( 'editor-style.css' );
}
add_action( 'admin_init', 'edutech_add_editor_styles' );
/**
 * The Events Calendar - Remove Customizer CSS output
 * 
 * From https://gist.github.com/cliffordp/d70d30c6278ffab2ad1db579dd421421
 *
 * Related to this alternative: https://gist.github.com/cliffordp/13c7a2e3f91158d5c9d0fca075b121fb
 **/
function edutech_remove_tec_customizer_style_output() {
 if ( class_exists( 'Tribe__Customizer' ) ) {
  remove_action( 'wp_print_footer_scripts', array( Tribe__Customizer::instance(), 'print_css_template' ), 15 );
 }
}
add_action( 'init', 'edutech_remove_tec_customizer_style_output' );
