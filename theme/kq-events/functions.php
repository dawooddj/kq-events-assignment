<?php
/**
 * Theme setup, styles and scripts.
 *
 * @package KQ_Events
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Turn on the WordPress features this theme uses.
 */
function kq_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script' ) );

	// Adds a menu location under Appearance > Menus.
	register_nav_menus(
		array(
			'primary' => __( 'Main menu', 'kq-events' ),
		)
	);
}
add_action( 'after_setup_theme', 'kq_theme_setup' );

/**
 * Load the stylesheet and the mobile menu script.
 */
function kq_theme_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'kq-theme', get_stylesheet_uri(), array(), $version );
	wp_enqueue_script( 'kq-theme-menu', get_template_directory_uri() . '/assets/js/menu.js', array(), $version, true );
}
add_action( 'wp_enqueue_scripts', 'kq_theme_enqueue_assets' );
