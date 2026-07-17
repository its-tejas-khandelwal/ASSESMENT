<?php
/**
 * front-page.php
 * WordPress Template Hierarchy: this file is used automatically for the
 * site homepage when Settings -> Reading -> "A static page" is selected,
 * taking priority over home.php and index.php.
 *
 * The homepage is simply an assembly of reusable components
 * (template-parts) - Hero, Services, Team, Testimonials, Contact.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	get_template_part( 'template-parts/hero-banner' );
	get_template_part( 'template-parts/promo-banner' );
	get_template_part( 'template-parts/services-section' );
	get_template_part( 'template-parts/team-section' );
	get_template_part( 'template-parts/testimonials-section' );
	get_template_part( 'template-parts/contact-form' );
	?>
</main>

<?php
get_footer();
