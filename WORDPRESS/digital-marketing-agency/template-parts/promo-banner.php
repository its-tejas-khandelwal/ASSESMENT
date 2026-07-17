<?php
/**
 * Reusable Component: Promo Banner
 * Automatically finds the first published Page using the
 * "Sales Landing Page" template (page-sales-landing.php) and displays
 * a CTA banner linking to it. Renders nothing if no such page exists,
 * so the homepage never shows a broken/empty banner.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$landing_page = get_posts( array(
	'post_type'      => 'page',
	'post_status'    => 'publish',
	'posts_per_page' => 1,
	'meta_key'       => '_wp_page_template',
	'meta_value'     => 'page-sales-landing.php',
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

if ( empty( $landing_page ) ) return;

$landing_url   = get_permalink( $landing_page[0]->ID );
$landing_title = get_the_title( $landing_page[0]->ID );
$cta_text      = get_theme_mod( 'dma_landing_cta_text', 'View the Offer' );
?>
<section class="promo-banner">
	<div class="container promo-banner-inner">
		<div>
			<span class="promo-badge"><?php esc_html_e( 'Limited-Time Offer', 'dma' ); ?></span>
			<p class="promo-text"><?php echo esc_html( $landing_title ); ?></p>
		</div>
		<a href="<?php echo esc_url( $landing_url ); ?>" class="btn btn-primary"><?php echo esc_html( $cta_text ); ?></a>
	</div>
</section>
