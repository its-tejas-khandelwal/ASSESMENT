<?php
/**
 * Digital Marketing Agency Theme
 * functions.php - bootstraps the theme.
 *
 * Everything is split into /inc/*.php files so the codebase stays
 * organised and easy to maintain (Clean Folder Structure requirement).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'DMA_THEME_VERSION', '1.0.0' );
define( 'DMA_THEME_DIR', get_template_directory() );
define( 'DMA_THEME_URI', get_template_directory_uri() );

/**
 * Basic theme support / setup
 */
function dma_theme_setup() {
	load_theme_textdomain( 'dma', DMA_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'dma' ),
		'footer'  => __( 'Footer Menu', 'dma' ),
	) );
}
add_action( 'after_setup_theme', 'dma_theme_setup' );

/**
 * Load the rest of the theme in logical, single-purpose files.
 */
require_once DMA_THEME_DIR . '/inc/enqueue.php';           // CSS / JS loading
require_once DMA_THEME_DIR . '/inc/custom-post-types.php'; // Services, Team, Testimonials
require_once DMA_THEME_DIR . '/inc/meta-boxes.php';        // Custom fields for the CPTs
require_once DMA_THEME_DIR . '/inc/customizer.php';        // Hero Banner - editable via Customizer
require_once DMA_THEME_DIR . '/inc/contact-form.php';      // AJAX contact form handler
require_once DMA_THEME_DIR . '/inc/helpers.php';           // Small reusable template helpers
require_once DMA_THEME_DIR . '/inc/demo-content.php';      // One-click demo content installer (Tools -> Demo Content)

/**
 * Register widget area (footer)
 */
function dma_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer Widget Area', 'dma' ),
		'id'            => 'footer-widgets',
		'before_widget' => '<div class="footer-widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="footer-widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'dma_widgets_init' );
