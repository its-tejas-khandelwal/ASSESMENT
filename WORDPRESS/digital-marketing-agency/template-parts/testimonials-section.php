<?php
/**
 * Reusable Component: Testimonials Slider
 * Pulls from the "testimonial" Custom Post Type.
 * The slider itself is plain vanilla JS (assets/js/main.js) - no jQuery
 * plugin / page-builder dependency, keeping the theme lightweight and fast.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$testimonials_query = new WP_Query( array(
	'post_type'      => 'testimonial',
	'posts_per_page' => 10,
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
?>
<section id="testimonials" class="testimonials-section">
	<div class="container">
		<div class="section-header">
			<h2><?php esc_html_e( 'What Our Clients Say', 'dma' ); ?></h2>
		</div>

		<?php if ( $testimonials_query->have_posts() ) : ?>
			<div class="dma-slider" data-dma-slider>
				<div class="dma-slider-track">
					<?php while ( $testimonials_query->have_posts() ) : $testimonials_query->the_post();
						$company = get_post_meta( get_the_ID(), '_dma_client_company', true );
						$rating  = get_post_meta( get_the_ID(), '_dma_rating', true );
						?>
						<div class="dma-slide">
							<div class="testimonial-card">
								<?php dma_render_stars( $rating ); ?>
								<div class="testimonial-quote"><?php the_content(); ?></div>
								<div class="testimonial-author">
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="testimonial-avatar"><?php the_post_thumbnail( 'thumbnail' ); ?></div>
									<?php endif; ?>
									<div>
										<strong class="testimonial-name"><?php the_title(); ?></strong>
										<?php if ( $company ) : ?>
											<span class="testimonial-company"><?php echo esc_html( $company ); ?></span>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
				</div>

				<div class="dma-slider-controls">
					<button type="button" class="dma-slider-prev" aria-label="<?php esc_attr_e( 'Previous testimonial', 'dma' ); ?>">&#10094;</button>
					<div class="dma-slider-dots" data-dma-dots></div>
					<button type="button" class="dma-slider-next" aria-label="<?php esc_attr_e( 'Next testimonial', 'dma' ); ?>">&#10095;</button>
				</div>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No testimonials added yet. Add some from WP Admin -> Testimonials.', 'dma' ); ?></p>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
