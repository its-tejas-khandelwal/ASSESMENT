<?php
/**
 * 404.php - Template Hierarchy: used when no content matches the request.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<main id="primary" class="site-main">
	<div class="container" style="text-align:center;padding:80px 20px;">
		<h1><?php esc_html_e( '404 - Page Not Found', 'dma' ); ?></h1>
		<p><?php esc_html_e( 'Sorry, the page you are looking for does not exist.', 'dma' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Back to Homepage', 'dma' ); ?></a>
	</div>
</main>
<?php
get_footer();
