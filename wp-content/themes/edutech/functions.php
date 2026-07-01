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

	add_theme_support('post-thumbnails');
	add_theme_support('automatic-feed-links');
	add_theme_support('widgets');
	add_theme_support("title-tag");
	add_theme_support('wp-block-styles');
	add_theme_support('align-wide');
	add_theme_support('editor-styles');

	add_theme_support('html5', array(
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
	));

	/* =========================
	   MENÚ PRINCIPAL
	========================= */
	register_nav_menus(array(
		'main_menu' => esc_html__('Main Menu', 'edutech'),
	));

	/* =========================
	   MENÚS FOOTER – UTN
	========================= */
	register_nav_menus(array(
		'footer_institucional' => esc_html__('Footer - Institucional', 'edutech'),
		'footer_accesos'       => esc_html__('Footer - Accesos Directos', 'edutech'),
	));

	if ( ! isset( $content_width ) ) $content_width = 960;

	add_image_size('edutech_370x250', 370, 250, true);
	add_image_size('edutech_230x230', 230, 230, true);
	add_image_size('edutech_550x250', 550, 250, true);
	add_image_size('edutech_1170x440', 1170, 440, true);
	add_image_size('edutech_110x110', 110, 110, true);
}

/* =========================
   GUTENBERG PALETA
========================= */
function edutech_gutenberg_editor_palette_styles() {
	add_theme_support('editor-color-palette', array(
		array('name'=>'Strong Yellow','slug'=>'strong-yellow','color'=>'#f7bd00'),
		array('name'=>'Strong White','slug'=>'strong-white','color'=>'#ffffff'),
		array('name'=>'Light Black','slug'=>'light-black','color'=>'#242424'),
		array('name'=>'Very Light Gray','slug'=>'very-light-gray','color'=>'#797979'),
		array('name'=>'Very Dark Black','slug'=>'very-dark-black','color'=>'#000000'),
	));

	add_theme_support('editor-font-sizes', array(
		array('name'=>'Small','size'=>10,'slug'=>'small'),
		array('name'=>'Normal','size'=>15,'slug'=>'normal'),
		array('name'=>'Large','size'=>24,'slug'=>'large'),
		array('name'=>'Huge','size'=>36,'slug'=>'huge'),
	));
}
add_action('after_setup_theme', 'edutech_gutenberg_editor_palette_styles');

/* =========================
   SIDEBARS
========================= */
function edutech_bunch_widget_init()
{
	register_sidebar(array(
		'name' => esc_html__('Default Sidebar','edutech'),
		'id' => 'default-sidebar',
		'before_widget'=>'<div class="widget sidebar-box">',
		'after_widget'=>'</div>',
		'before_title'=>'<h4>',
		'after_title'=>'</h4>'
	));

	register_sidebar(array(
		'name' => esc_html__('Footer Sidebar','edutech'),
		'id' => 'footer-sidebar',
		'before_widget'=>'<div class="col-lg-3 col-md-6 footer-widget">',
		'after_widget'=>'</div>',
		'before_title'=>'<h4>',
		'after_title'=>'</h4>'
	));
}
add_action('widgets_init','edutech_bunch_widget_init');

/* =========================
   SCRIPTS Y STYLES
========================= */
function edutech_enqueue_scripts() {
	wp_enqueue_style('bootstrap', get_template_directory_uri().'/vendor/bootstrap/bootstrap.css');
	wp_enqueue_style('font-awesome', get_template_directory_uri().'/fonts/font-awesome/css/font-awesome.min.css');
	wp_enqueue_style('edutech-style', get_stylesheet_uri());
	wp_enqueue_style('edutech-custom', get_template_directory_uri().'/css/custom.css');

	wp_enqueue_script('jquery');
	wp_enqueue_script('bootstrap', get_template_directory_uri().'/vendor/bootstrap/bootstrap.min.js', array(), false, true);
	wp_enqueue_script('edutech-main', get_template_directory_uri().'/js/theme.js', array(), false, true);
}
add_action('wp_enqueue_scripts','edutech_enqueue_scripts');

/* =========================
   FUENTES
========================= */
function edutech_theme_slug_fonts_url() {
	$fonts_url = '';
	$font_families = array('Lato:700','Open Sans:400,600,700');
	$query_args = array(
		'family' => urlencode(implode('|',$font_families)),
		'subset' => urlencode('latin,latin-ext'),
	);
	$fonts_url = add_query_arg($query_args,'https://fonts.googleapis.com/css');
	return esc_url_raw($fonts_url);
}

function edutech_theme_slug_scripts_styles() {
	wp_enqueue_style('edutech-fonts', edutech_theme_slug_fonts_url(), array(), null);
}
add_action('wp_enqueue_scripts','edutech_theme_slug_scripts_styles');

/* =========================
   EDITOR
========================= */
function edutech_add_editor_styles() {
	add_editor_style('editor-style.css');
}
add_action('admin_init','edutech_add_editor_styles');

/* =========================
   JS PERSONALIZADO
========================= */
function nc_js(){
	wp_enqueue_script('utn-app', get_template_directory_uri().'/js/app.js', array(),'1.0', true);
}
add_action('wp_enqueue_scripts','nc_js');
/* ==================================================
   FUNCIÓN REQUERIDA POR header.php (NO BORRAR)
================================================== */
function edutech_bunch_global_variable() {
	global $wp_query;
}

/* =========================================
   ACCESIBILIDAD: ENLACES VACÍOS
========================================= */
add_filter('the_content', function ($content) {
	if (is_admin()) return $content;

	return preg_replace(
		'/<a([^>]+class="[^"]*no-scroll[^"]*"[^>]*)>/',
		'<a$1 aria-label="Saltar al contenido principal">',
		$content
	);
});

/* =========================================
   ACCESIBILIDAD: ARIA LABELS SLIDER
========================================= */
add_action('wp_footer', function () {
	?>
	<script>
	document.addEventListener("DOMContentLoaded", function () {
		document.querySelectorAll(".n2-bullet").forEach((bullet, index) => {
			bullet.setAttribute(
				"aria-label",
				"Ir al slide " + (index + 1)
			);
		});
	});
	</script>
	<?php
});

