<?php
/**
 * single-team_member.php
 * Template Hierarchy: used automatically for single "team_member" CPT posts.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<main id="primary" class="site-main single-team-page">
	<div class="container">
		<?php while ( have_posts() ) : the_post();
			$designation = get_post_meta( get_the_ID(), '_dma_designation', true );
			?>
			<article <?php post_class( 'team-single' ); ?>>
				<div class="team-single-photo">
					<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large' ); else : ?>
						<img src="<?php echo esc_url( DMA_THEME_URI . '/assets/images/placeholder-avatar.svg' ); ?>" alt="<?php the_title_attribute(); ?>">
					<?php endif; ?>
				</div>
				<div class="team-single-info">
					<h1><?php the_title(); ?></h1>
					<?php if ( $designation ) : ?><p class="team-designation"><?php echo esc_html( $designation ); ?></p><?php endif; ?>
					<?php dma_render_social_links( get_the_ID() ); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
