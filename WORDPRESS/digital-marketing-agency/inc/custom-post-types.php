<?php
/**
 * Custom Post Types
 * - service       => "Services" section (icon, title, description)
 * - team_member   => "Team Members" section (name, designation, photo, socials)
 * - testimonial   => editable testimonials slider
 *
 * All three are registered with public UI so the admin can add / edit / delete
 * entries from the WP Admin exactly like Posts, no page builder involved.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function dma_register_post_types() {

	/* ---------------- Services ---------------- */
	register_post_type( 'service', array(
		'labels' => array(
			'name'               => __( 'Services', 'dma' ),
			'singular_name'      => __( 'Service', 'dma' ),
			'add_new_item'       => __( 'Add New Service', 'dma' ),
			'edit_item'          => __( 'Edit Service', 'dma' ),
			'all_items'          => __( 'All Services', 'dma' ),
			'menu_name'          => __( 'Services', 'dma' ),
		),
		'public'        => true,
		'show_in_menu'  => true,
		'menu_icon'     => 'dashicons-hammer',
		'supports'      => array( 'title', 'editor', 'thumbnail' ), // Title = name, Editor = description
		'has_archive'   => true,
		'rewrite'       => array( 'slug' => 'services' ),
		'show_in_rest'  => true, // enables Gutenberg editor + REST for the description field
		'menu_position' => 5,
	) );

	/* ---------------- Team Members ---------------- */
	register_post_type( 'team_member', array(
		'labels' => array(
			'name'          => __( 'Team Members', 'dma' ),
			'singular_name' => __( 'Team Member', 'dma' ),
			'add_new_item'  => __( 'Add New Team Member', 'dma' ),
			'edit_item'     => __( 'Edit Team Member', 'dma' ),
			'all_items'     => __( 'All Team Members', 'dma' ),
			'menu_name'     => __( 'Team Members', 'dma' ),
		),
		'public'        => true,
		'show_in_menu'  => true,
		'menu_icon'     => 'dashicons-groups',
		'supports'      => array( 'title', 'thumbnail' ), // Photo = featured image
		'has_archive'   => true,
		'rewrite'       => array( 'slug' => 'team' ),
		'show_in_rest'  => true,
		'menu_position' => 6,
	) );

	/* ---------------- Testimonials ---------------- */
	register_post_type( 'testimonial', array(
		'labels' => array(
			'name'          => __( 'Testimonials', 'dma' ),
			'singular_name' => __( 'Testimonial', 'dma' ),
			'add_new_item'  => __( 'Add New Testimonial', 'dma' ),
			'edit_item'     => __( 'Edit Testimonial', 'dma' ),
			'all_items'     => __( 'All Testimonials', 'dma' ),
			'menu_name'     => __( 'Testimonials', 'dma' ),
		),
		'public'        => true,
		'show_in_menu'  => true,
		'menu_icon'     => 'dashicons-format-quote',
		'supports'      => array( 'title', 'editor', 'thumbnail' ), // Title = client name, Editor = quote
		'has_archive'   => false,
		'show_in_rest'  => true,
		'menu_position' => 7,
	) );
}
add_action( 'init', 'dma_register_post_types' );

/**
 * Flush rewrite rules once on theme activation so /services/ and /team/
 * archive URLs work immediately without a manual permalink resave.
 */
function dma_flush_rewrites() {
	dma_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'dma_flush_rewrites' );
