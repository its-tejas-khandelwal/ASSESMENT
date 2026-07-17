<?php
/**
 * index.php
 * The Template Hierarchy fallback: WordPress requires this file to exist,
 * and falls back to it whenever a more specific template
 * (front-page.php, single-{cpt}.php, archive-{cpt}.php, page.php ...) isn't found.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<main id="primary" class="site-main">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="blog-list">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'blog-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="blog-thumb"><?php the_post_thumbnail( 'medium_large' ); ?></a>
						<?php endif; ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="entry-meta"><?php echo esc_html( get_the_date() ); ?></div>
						<div class="entry-summary"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'dma' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
