<?php
/**
 * Reusable Component: Services Section
 * Pulls from the "service" Custom Post Type. Admin manages entries under
 * WP Admin -> Services (add / edit / delete just like normal posts).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$services_query = new WP_Query( array(
	'post_type'      => 'service',
	'posts_per_page' => 6,
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
) );
?>
<section id="services" class="services-section">
	<div class="container">
		<div class="section-header">
			<h2><?php esc_html_e( 'Our Services', 'dma' ); ?></h2>
			<p><?php esc_html_e( 'Everything your brand needs to grow online, under one roof.', 'dma' ); ?></p>
		</div>

		<?php if ( $services_query->have_posts() ) : ?>
			<div class="services-grid">
				<?php while ( $services_query->have_posts() ) : $services_query->the_post();
					$icon = get_post_meta( get_the_ID(), '_dma_service_icon', true );
					if ( empty( $icon ) ) $icon = 'dashicons-chart-line';
					?>
					<article class="service-card">
						<div class="service-icon">
							<span class="dashicons <?php echo esc_attr( $icon ); ?>"></span>
						</div>
						<h3 class="service-title"><?php the_title(); ?></h3>
						<div class="service-description"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No services added yet. Add some from WP Admin -> Services.', 'dma' ); ?></p>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
