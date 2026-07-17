<?php
/**
 * Demo Content Installer
 * Adds a "Demo Content" admin page (Tools -> Demo Content) with a single
 * button that seeds the site with sample Services, Team Members,
 * Testimonials, and creates an actual published "Sales Landing Page"
 * (a real WP Page using page-sales-landing.php). Safe to click more than
 * once - it checks titles before inserting so it won't create duplicates.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function dma_demo_admin_menu() {
	add_management_page(
		__( 'DMA Demo Content', 'dma' ),
		__( 'Demo Content', 'dma' ),
		'manage_options',
		'dma-demo-content',
		'dma_demo_content_page'
	);
}
add_action( 'admin_menu', 'dma_demo_admin_menu' );

function dma_demo_content_page() {
	if ( ! current_user_can( 'manage_options' ) ) return;

	$result = null;

	if ( isset( $_POST['dma_install_demo'] ) && check_admin_referer( 'dma_install_demo_action', 'dma_install_demo_nonce' ) ) {
		$result = dma_run_demo_install();
	}

	if ( isset( $_POST['dma_remove_demo'] ) && check_admin_referer( 'dma_remove_demo_action', 'dma_remove_demo_nonce' ) ) {
		$result = dma_run_demo_removal();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Digital Marketing Agency - Demo Content', 'dma' ); ?></h1>
		<p><?php esc_html_e( 'Use this once after activating the theme to populate Services, Team Members, Testimonials and a sample Sales Landing Page automatically - no manual typing needed.', 'dma' ); ?></p>

		<?php if ( $result ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( $result ); ?></p></div>
		<?php endif; ?>

		<form method="post" style="margin-bottom:16px;">
			<?php wp_nonce_field( 'dma_install_demo_action', 'dma_install_demo_nonce' ); ?>
			<?php submit_button( __( 'Install Demo Content', 'dma' ), 'primary', 'dma_install_demo' ); ?>
		</form>

		<form method="post" onsubmit="return confirm('<?php echo esc_js( __( 'This will delete all demo Services, Team Members, Testimonials and the demo Sales Landing Page created by this tool. Continue?', 'dma' ) ); ?>');">
			<?php wp_nonce_field( 'dma_remove_demo_action', 'dma_remove_demo_nonce' ); ?>
			<?php submit_button( __( 'Remove Demo Content', 'dma' ), 'delete', 'dma_remove_demo' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Insert sample Services / Team Members / Testimonials + a real
 * published "Sales Landing Page" (Page using page-sales-landing.php).
 * Each inserted post gets meta '_dma_demo' = 1 so it can be identified
 * and safely removed later, and titles are checked first to stay idempotent.
 */
function dma_run_demo_install() {

	/* ---------------- Services ---------------- */
	$services = array(
		array( 'title' => 'Search Engine Optimization', 'icon' => 'dashicons-chart-line',   'desc' => 'Rank higher on Google with technical SEO, content strategy and link building that drives long-term organic traffic.' ),
		array( 'title' => 'Pay-Per-Click Advertising',   'icon' => 'dashicons-megaphone',    'desc' => 'Google Ads and paid social campaigns engineered for a measurable return on every rupee spent.' ),
		array( 'title' => 'Social Media Marketing',      'icon' => 'dashicons-groups',       'desc' => 'Grow an engaged audience with a content calendar, community management and paid social amplification.' ),
		array( 'title' => 'Content Marketing',           'icon' => 'dashicons-edit-page',    'desc' => 'Blogs, videos and guides that build authority, capture search intent and nurture leads.' ),
		array( 'title' => 'Email Marketing Automation',  'icon' => 'dashicons-email-alt',    'desc' => 'Automated nurture sequences and campaigns that turn subscribers into repeat customers.' ),
		array( 'title' => 'Web Design & Development',    'icon' => 'dashicons-desktop',      'desc' => 'Fast, conversion-focused websites and landing pages built for performance and mobile users.' ),
	);
	foreach ( $services as $s ) {
		if ( dma_post_exists_by_title( $s['title'], 'service' ) ) continue;
		$id = wp_insert_post( array(
			'post_type'    => 'service',
			'post_title'   => $s['title'],
			'post_content' => $s['desc'],
			'post_status'  => 'publish',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_dma_service_icon', $s['icon'] );
			update_post_meta( $id, '_dma_demo', 1 );
		}
	}

	/* ---------------- Team Members ---------------- */
	$team = array(
		array( 'name' => 'Aarav Sharma',  'role' => 'Founder & CEO',        'fb' => 'https://facebook.com', 'tw' => 'https://x.com', 'li' => 'https://linkedin.com', 'ig' => 'https://instagram.com' ),
		array( 'name' => 'Priya Verma',   'role' => 'SEO Strategist',       'fb' => '', 'tw' => 'https://x.com', 'li' => 'https://linkedin.com', 'ig' => '' ),
		array( 'name' => 'Rohan Mehta',   'role' => 'Paid Ads Manager',     'fb' => 'https://facebook.com', 'tw' => '', 'li' => 'https://linkedin.com', 'ig' => '' ),
		array( 'name' => 'Sneha Kapoor',  'role' => 'Content Lead',         'fb' => '', 'tw' => '', 'li' => 'https://linkedin.com', 'ig' => 'https://instagram.com' ),
		array( 'name' => 'Vikram Singh',  'role' => 'Social Media Manager', 'fb' => 'https://facebook.com', 'tw' => 'https://x.com', 'li' => '', 'ig' => 'https://instagram.com' ),
		array( 'name' => 'Anjali Nair',   'role' => 'Web Developer',        'fb' => '', 'tw' => 'https://x.com', 'li' => 'https://linkedin.com', 'ig' => '' ),
	);
	foreach ( $team as $t ) {
		if ( dma_post_exists_by_title( $t['name'], 'team_member' ) ) continue;
		$id = wp_insert_post( array(
			'post_type'   => 'team_member',
			'post_title'  => $t['name'],
			'post_status' => 'publish',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_dma_designation', $t['role'] );
			if ( $t['fb'] ) update_post_meta( $id, '_dma_social_facebook', $t['fb'] );
			if ( $t['tw'] ) update_post_meta( $id, '_dma_social_twitter', $t['tw'] );
			if ( $t['li'] ) update_post_meta( $id, '_dma_social_linkedin', $t['li'] );
			if ( $t['ig'] ) update_post_meta( $id, '_dma_social_instagram', $t['ig'] );
			update_post_meta( $id, '_dma_demo', 1 );
		}
	}

	/* ---------------- Testimonials ---------------- */
	$testimonials = array(
		array( 'name' => 'Meera Joshi',   'company' => 'CEO, Bloom Retail',        'quote' => 'Our organic traffic doubled within four months and leads have never been more consistent.', 'rating' => 5 ),
		array( 'name' => 'Karan Malhotra','company' => 'Founder, UrbanFit',        'quote' => 'The paid ads team cut our cost-per-lead in half while scaling spend. Genuinely impressive results.', 'rating' => 5 ),
		array( 'name' => 'Divya Rao',     'company' => 'Marketing Head, NovaTech', 'quote' => 'Clear reporting, proactive strategy calls, and a team that actually understands our industry.', 'rating' => 4 ),
		array( 'name' => 'Sanjay Gupta',  'company' => 'Owner, GreenLeaf Foods',   'quote' => 'From zero social presence to a genuinely engaged community in under six months.', 'rating' => 5 ),
	);
	foreach ( $testimonials as $t ) {
		if ( dma_post_exists_by_title( $t['name'], 'testimonial' ) ) continue;
		$id = wp_insert_post( array(
			'post_type'    => 'testimonial',
			'post_title'   => $t['name'],
			'post_content' => $t['quote'],
			'post_status'  => 'publish',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_dma_client_company', $t['company'] );
			update_post_meta( $id, '_dma_rating', $t['rating'] );
			update_post_meta( $id, '_dma_demo', 1 );
		}
	}

	/* ---------------- Sales Landing Page (real WP Page) ---------------- */
	$landing_title = 'Sales Offer - Free Strategy Call';
	if ( ! dma_post_exists_by_title( $landing_title, 'page' ) ) {
		$page_id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_title'   => $landing_title,
			'post_status'  => 'publish',
			'post_content' => '',
		) );
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-sales-landing.php' );
			update_post_meta( $page_id, '_dma_demo', 1 );
		}
	}

	return __( 'Demo content installed: 6 Services, 6 Team Members, 4 Testimonials, and a published "Sales Offer" Landing Page.', 'dma' );
}

/**
 * Remove everything the installer created (identified by the '_dma_demo' meta flag).
 */
function dma_run_demo_removal() {
	$query = new WP_Query( array(
		'post_type'      => array( 'service', 'team_member', 'testimonial', 'page' ),
		'meta_key'       => '_dma_demo',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'fields'         => 'ids',
	) );

	$count = 0;
	foreach ( $query->posts as $post_id ) {
		wp_delete_post( $post_id, true );
		$count++;
	}
	return sprintf( /* translators: %d: number of deleted items */ __( 'Removed %d demo items.', 'dma' ), $count );
}

/**
 * Helper: avoid inserting duplicate demo posts if the button is clicked twice.
 * Uses WP_Query (get_page_by_title() is deprecated as of WP 6.2).
 */
function dma_post_exists_by_title( $title, $post_type ) {
	$query = new WP_Query( array(
		'post_type'              => $post_type,
		'title'                  => $title,
		'post_status'            => 'any',
		'posts_per_page'         => 1,
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	) );
	return $query->have_posts();
}
