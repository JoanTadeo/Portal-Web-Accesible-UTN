<?php
/*
Plugin Name: Theme Support
Plugin URI: http://themeforest.net/user/themazine
Description: This plugin is compatible with EduTech wordpress themes. 
Author: TheMazine
Author URI: http://themebunch.com
Version: 1.0
Text Domain: BUNCH_NAME
*/
if( !defined( 'BUNCH_TH_ROOT' ) ) define('BUNCH_TH_ROOT', plugin_dir_path( __FILE__ ));
if( !defined( 'BUNCH_TH_URL' ) ) define( 'BUNCH_TH_URL', plugins_url( '', __FILE__ ) );
if( !defined( 'BUNCH_NAME' ) ) define( 'BUNCH_NAME', 'edutech' );
include_once( 'includes/loader.php' );


function edutech_bunch_widget_init2()
{
	global $wp_registered_sidebars;
	$theme_options = _WSH()->option();
	if( class_exists( 'Bunch_About_Us' ) )register_widget( 'Bunch_About_Us' );
	if( class_exists( 'Bunch_Contact_Info' ) )register_widget( 'Bunch_Contact_Info' );
	if( class_exists( 'Bunch_Footer_Latest_Post' ) )register_widget( 'Bunch_Footer_Latest_Post' );
	if( class_exists( 'Bunch_Recent_Post' ) )register_widget( 'Bunch_Recent_Post' );
	if( class_exists( 'Bunch_Talented_Teachers' ) )register_widget( 'Bunch_Talented_Teachers' );
	
}
add_action( 'widgets_init', 'edutech_bunch_widget_init2' );