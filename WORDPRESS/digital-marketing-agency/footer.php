<?php
/**
 * The footer for the theme (Template Hierarchy: loaded via get_footer()).
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
	<footer id="colophon" class="site-footer">
		<div class="container footer-inner">
			<div class="footer-widgets">
				<?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
					<?php dynamic_sidebar( 'footer-widgets' ); ?>
				<?php else : ?>
					<div class="footer-widget">
						<h3 class="footer-widget-title"><?php bloginfo( 'name' ); ?></h3>
						<p><?php esc_html_e( 'A results-driven digital marketing agency helping brands grow online.', 'dma' ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer Menu', 'dma' ); ?>">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'menu_id'        => 'footer-menu',
						'container'      => false,
						'fallback_cb'    => false,
					) );
					?>
				</nav>
			<?php endif; ?>

			<div class="footer-bottom">
				<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'dma' ); ?></p>
			</div>
		</div>
	</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
