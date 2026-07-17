<?php
/**
 * single-service.php
 * Template Hierarchy: WordPress automatically uses this file for single
 * "service" CPT posts (pattern: single-{post_type}.php).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<main id="primary" class="site-main single-service-page">
	<div class="container">
		<?php while ( have_posts() ) : the_post();
			$icon = get_post_meta( get_the_ID(), '_dma_service_icon', true );
			?>
			<article <?php post_class( 'service-single' ); ?>>
				<?php if ( $icon ) : ?>
					<div class="service-icon service-icon-lg"><span class="dashicons <?php echo esc_attr( $icon ); ?>"></span></div>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="service-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<div class="service-content"><?php the_content(); ?></div>
				<a href="#contact" class="btn btn-primary"><?php esc_html_e( 'Enquire About This Service', 'dma' ); ?></a>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
