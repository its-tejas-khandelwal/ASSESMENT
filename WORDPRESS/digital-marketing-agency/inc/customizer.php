<?php
/**
 * Theme Customizer: makes the Hero Banner fully editable from
 * Appearance -> Customize -> Hero Banner Section (no page builder needed).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function dma_customize_register( $wp_customize ) {

	$wp_customize->add_panel( 'dma_homepage_panel', array(
		'title'    => __( 'Homepage Content', 'dma' ),
		'priority' => 30,
	) );

	/* ---------------- Hero Banner Section ---------------- */
	$wp_customize->add_section( 'dma_hero_section', array(
		'title' => __( 'Hero Banner', 'dma' ),
		'panel' => 'dma_homepage_panel',
	) );

	// Heading
	$wp_customize->add_setting( 'dma_hero_heading', array(
		'default'           => 'Grow Your Business With Data-Driven Digital Marketing',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'dma_hero_heading', array(
		'label'   => __( 'Hero Heading', 'dma' ),
		'section' => 'dma_hero_section',
		'type'    => 'text',
	) );

	// Subheading
	$wp_customize->add_setting( 'dma_hero_subheading', array(
		'default'           => 'We help brands grow through SEO, paid ads, content and social media strategies that deliver measurable ROI.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'dma_hero_subheading', array(
		'label'   => __( 'Hero Subheading', 'dma' ),
		'section' => 'dma_hero_section',
		'type'    => 'textarea',
	) );

	// Primary button text
	$wp_customize->add_setting( 'dma_hero_btn_text', array(
		'default'           => 'Get a Free Consultation',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'dma_hero_btn_text', array(
		'label'   => __( 'Button Text', 'dma' ),
		'section' => 'dma_hero_section',
		'type'    => 'text',
	) );

	// Primary button URL
	$wp_customize->add_setting( 'dma_hero_btn_url', array(
		'default'           => '#contact',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'dma_hero_btn_url', array(
		'label'   => __( 'Button Link', 'dma' ),
		'section' => 'dma_hero_section',
		'type'    => 'text',
	) );

	// Background image
	$wp_customize->add_setting( 'dma_hero_bg_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'dma_hero_bg_image', array(
		'label'   => __( 'Background Image', 'dma' ),
		'section' => 'dma_hero_section',
	) ) );

	/* ---------------- Sales Landing Page Section ---------------- */
	$wp_customize->add_section( 'dma_landing_section', array(
		'title' => __( 'Sales Landing Page', 'dma' ),
		'panel' => 'dma_homepage_panel',
	) );

	$wp_customize->add_setting( 'dma_landing_heading', array(
		'default'           => 'Limited-Time Offer: Double Your Leads in 90 Days',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'dma_landing_heading', array(
		'label'   => __( 'Landing Page Headline', 'dma' ),
		'section' => 'dma_landing_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'dma_landing_subheading', array(
		'default'           => 'Join 200+ businesses using our proven growth system. Book a free strategy call today.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'dma_landing_subheading', array(
		'label'   => __( 'Landing Page Subheading', 'dma' ),
		'section' => 'dma_landing_section',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'dma_landing_cta_text', array(
		'default'           => 'Claim My Free Strategy Call',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'dma_landing_cta_text', array(
		'label'   => __( 'CTA Button Text', 'dma' ),
		'section' => 'dma_landing_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'dma_landing_benefits', array(
		'default'           => "More qualified leads within 30 days\nDedicated senior strategist\nWeekly performance reporting\nNo long-term contracts",
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'dma_landing_benefits', array(
		'label'       => __( 'Benefits List (one per line)', 'dma' ),
		'section'     => 'dma_landing_section',
		'type'        => 'textarea',
	) );
}
add_action( 'customize_register', 'dma_customize_register' );
