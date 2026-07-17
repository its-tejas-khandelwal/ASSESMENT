<?php
/**
 * Reusable Component: Hero Banner
 * All content editable at Appearance -> Customize -> Homepage Content -> Hero Banner.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$heading    = get_theme_mod( 'dma_hero_heading', 'Grow Your Business With Data-Driven Digital Marketing' );
$subheading = get_theme_mod( 'dma_hero_subheading', 'We help brands grow through SEO, paid ads, content and social media strategies that deliver measurable ROI.' );
$btn_text   = get_theme_mod( 'dma_hero_btn_text', 'Get a Free Consultation' );
$btn_url    = get_theme_mod( 'dma_hero_btn_url', '#contact' );
$bg_image   = get_theme_mod( 'dma_hero_bg_image', '' );
?>
<section id="hero" class="hero-banner" <?php echo $bg_image ? 'style="background-image:url(' . esc_url( $bg_image ) . ');"' : ''; ?>>
	<div class="hero-overlay"></div>
	<div class="container hero-content">
		<h1 class="hero-heading"><?php echo esc_html( $heading ); ?></h1>
		<p class="hero-subheading"><?php echo esc_html( $subheading ); ?></p>
		<a href="<?php echo esc_url( $btn_url ); ?>" class="btn btn-primary btn-lg"><?php echo esc_html( $btn_text ); ?></a>
	</div>
</section>
