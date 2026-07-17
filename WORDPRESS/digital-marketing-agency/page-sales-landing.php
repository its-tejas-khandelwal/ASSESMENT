<?php
/**
 * Template Name: Sales Landing Page
 *
 * A selectable Page Template (WordPress Template Hierarchy custom page
 * template). Create a Page in WP Admin, set its Template to
 * "Sales Landing Page", and this file renders it.
 *
 * Editable via Appearance -> Customize -> Homepage Content -> Sales Landing Page.
 * Deliberately has no main site navigation distractions - single focused CTA.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$heading    = get_theme_mod( 'dma_landing_heading', 'Limited-Time Offer: Double Your Leads in 90 Days' );
$subheading = get_theme_mod( 'dma_landing_subheading', 'Join 200+ businesses using our proven growth system. Book a free strategy call today.' );
$cta_text   = get_theme_mod( 'dma_landing_cta_text', 'Claim My Free Strategy Call' );
$benefits_raw = get_theme_mod( 'dma_landing_benefits', '' );
$benefits   = array_filter( array_map( 'trim', explode( "\n", $benefits_raw ) ) );
?>

<main id="primary" class="site-main landing-page">

	<section class="landing-hero">
		<div class="container landing-hero-content">
			<span class="landing-badge"><?php esc_html_e( 'Free Strategy Call - Limited Spots', 'dma' ); ?></span>
			<h1><?php echo esc_html( $heading ); ?></h1>
			<p class="landing-subheading"><?php echo esc_html( $subheading ); ?></p>
			<a href="#contact" class="btn btn-primary btn-lg"><?php echo esc_html( $cta_text ); ?></a>
		</div>
	</section>

	<?php if ( ! empty( $benefits ) ) : ?>
	<section class="landing-benefits">
		<div class="container">
			<h2><?php esc_html_e( 'Why Businesses Choose Us', 'dma' ); ?></h2>
			<ul class="benefits-list">
				<?php foreach ( $benefits as $benefit ) : ?>
					<li><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html( $benefit ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/services-section' ); ?>

	<?php get_template_part( 'template-parts/testimonials-section' ); ?>

	<section class="landing-final-cta">
		<div class="container">
			<h2><?php esc_html_e( 'Ready to Grow?', 'dma' ); ?></h2>
			<a href="#contact" class="btn btn-primary btn-lg"><?php echo esc_html( $cta_text ); ?></a>
		</div>
	</section>

	<?php get_template_part( 'template-parts/contact-form' ); ?>

</main>

<?php
get_footer();
