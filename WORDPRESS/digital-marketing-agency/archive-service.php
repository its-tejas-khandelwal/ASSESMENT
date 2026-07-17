<?php
/**
 * archive-service.php
 * Template Hierarchy: used for the Services archive (/services/).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<main id="primary" class="site-main">
	<div class="container">
		<div class="section-header">
			<h1><?php esc_html_e( 'Our Services', 'dma' ); ?></h1>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="services-grid">
				<?php while ( have_posts() ) : the_post();
					$icon = get_post_meta( get_the_ID(), '_dma_service_icon', true );
					if ( empty( $icon ) ) $icon = 'dashicons-chart-line';
					?>
					<article class="service-card">
						<div class="service-icon"><span class="dashicons <?php echo esc_attr( $icon ); ?>"></span></div>
						<h2 class="service-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="service-description"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No services found.', 'dma' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
