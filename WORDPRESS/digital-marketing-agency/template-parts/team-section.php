<?php
/**
 * Reusable Component: Team Section
 * Pulls from the "team_member" Custom Post Type.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$team_query = new WP_Query( array(
	'post_type'      => 'team_member',
	'posts_per_page' => 8,
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
) );
?>
<section id="team" class="team-section">
	<div class="container">
		<div class="section-header">
			<h2><?php esc_html_e( 'Meet Our Team', 'dma' ); ?></h2>
			<p><?php esc_html_e( 'The strategists, creatives and analysts behind your growth.', 'dma' ); ?></p>
		</div>

		<?php if ( $team_query->have_posts() ) : ?>
			<div class="team-grid">
				<?php while ( $team_query->have_posts() ) : $team_query->the_post();
					$designation = get_post_meta( get_the_ID(), '_dma_designation', true );
					?>
					<article class="team-card">
						<div class="team-photo">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium' ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( DMA_THEME_URI . '/assets/images/placeholder-avatar.svg' ); ?>" alt="<?php the_title_attribute(); ?>">
							<?php endif; ?>
						</div>
						<h3 class="team-name"><?php the_title(); ?></h3>
						<?php if ( $designation ) : ?>
							<p class="team-designation"><?php echo esc_html( $designation ); ?></p>
						<?php endif; ?>
						<?php dma_render_social_links( get_the_ID() ); ?>
					</article>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No team members added yet. Add some from WP Admin -> Team Members.', 'dma' ); ?></p>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
