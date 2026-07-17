<?php
/**
 * Enqueue theme assets the right way (no inline <style>/<script> in templates,
 * versioned with filemtime so browsers cache correctly = fast load times).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function dma_enqueue_assets() {
	$css_path = DMA_THEME_DIR . '/assets/css/main.css';
	$js_path  = DMA_THEME_DIR . '/assets/js/main.js';

	// Google Fonts - preconnect for performance
	wp_enqueue_style( 'dma-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap', array(), null );

	wp_enqueue_style(
		'dma-main-style',
		DMA_THEME_URI . '/assets/css/main.css',
		array(),
		file_exists( $css_path ) ? filemtime( $css_path ) : DMA_THEME_VERSION
	);

	// Load required WP stylesheet rules (dashicons for icon picker on front-end if used)
	wp_enqueue_style( 'dashicons' );

	wp_enqueue_script(
		'dma-main-script',
		DMA_THEME_URI . '/assets/js/main.js',
		array(),
		file_exists( $js_path ) ? filemtime( $js_path ) : DMA_THEME_VERSION,
		true // load in footer = faster perceived load
	);

	// Data for AJAX contact form + nonce (security: sanitize/verify on submit)
	wp_localize_script( 'dma-main-script', 'dmaData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'dma_contact_form_nonce' ),
	) );

	if ( is_singular() && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'dma_enqueue_assets' );

/**
 * Admin-side assets: only load the meta-box CSS/JS on relevant screens.
 */
function dma_admin_enqueue_assets( $hook ) {
	global $post_type;
	if ( in_array( $post_type, array( 'service', 'team_member', 'testimonial' ), true ) ) {
		wp_enqueue_media(); // for image uploads in meta boxes
		wp_enqueue_style( 'dma-admin-style', DMA_THEME_URI . '/assets/css/admin.css', array(), DMA_THEME_VERSION );
		wp_enqueue_script( 'dma-admin-script', DMA_THEME_URI . '/assets/js/admin.js', array( 'jquery' ), DMA_THEME_VERSION, true );
	}
}
add_action( 'admin_enqueue_scripts', 'dma_admin_enqueue_assets' );

/**
 * Performance: remove render-blocking emoji script, and defer where safe.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
