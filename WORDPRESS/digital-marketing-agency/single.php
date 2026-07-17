<?php
/**
 * single.php - Template Hierarchy: used for single blog posts.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<main id="primary" class="site-main">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="entry-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php the_author(); ?></div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="page-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<div class="page-content"><?php the_content(); ?></div>
			</article>
			<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
