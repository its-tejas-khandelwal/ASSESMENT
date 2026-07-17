<?php
/**
 * Custom meta boxes for the theme's custom post types.
 * Every save routine:
 *   1. Verifies a nonce
 *   2. Checks the user's capability
 *   3. Skips autosave
 *   4. Sanitizes every field before saving (security requirement)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
 * 1) SERVICE -> Icon (dashicon class, e.g. "dashicons-chart-line")
 * ===================================================== */
function dma_add_service_meta_box() {
	add_meta_box( 'dma_service_icon', __( 'Service Icon', 'dma' ), 'dma_service_icon_cb', 'service', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'dma_add_service_meta_box' );

function dma_service_icon_cb( $post ) {
	wp_nonce_field( 'dma_save_service_meta', 'dma_service_meta_nonce' );
	$icon = get_post_meta( $post->ID, '_dma_service_icon', true );
	?>
	<p>
		<label for="dma_service_icon"><?php esc_html_e( 'Dashicon class name', 'dma' ); ?></label><br>
		<input type="text" id="dma_service_icon" name="dma_service_icon"
			value="<?php echo esc_attr( $icon ); ?>"
			placeholder="dashicons-chart-line" style="width:100%;">
	</p>
	<p class="description">
		<?php esc_html_e( 'Browse icon names at developer.wordpress.org/resource/dashicons. Example: dashicons-megaphone', 'dma' ); ?>
	</p>
	<?php if ( $icon ) : ?>
		<span class="dashicons <?php echo esc_attr( $icon ); ?>" style="font-size:32px;width:32px;height:32px;"></span>
	<?php endif; ?>
	<?php
}

function dma_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['dma_service_meta_nonce'] ) || ! wp_verify_nonce( $_POST['dma_service_meta_nonce'], 'dma_save_service_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	if ( isset( $_POST['dma_service_icon'] ) ) {
		update_post_meta( $post_id, '_dma_service_icon', sanitize_text_field( wp_unslash( $_POST['dma_service_icon'] ) ) );
	}
}
add_action( 'save_post_service', 'dma_save_service_meta' );


/* =====================================================
 * 2) TEAM MEMBER -> Designation + Social links
 * ===================================================== */
function dma_add_team_meta_box() {
	add_meta_box( 'dma_team_details', __( 'Team Member Details', 'dma' ), 'dma_team_details_cb', 'team_member', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'dma_add_team_meta_box' );

function dma_team_details_cb( $post ) {
	wp_nonce_field( 'dma_save_team_meta', 'dma_team_meta_nonce' );

	$designation = get_post_meta( $post->ID, '_dma_designation', true );
	$facebook    = get_post_meta( $post->ID, '_dma_social_facebook', true );
	$twitter     = get_post_meta( $post->ID, '_dma_social_twitter', true );
	$linkedin    = get_post_meta( $post->ID, '_dma_social_linkedin', true );
	$instagram   = get_post_meta( $post->ID, '_dma_social_instagram', true );
	?>
	<p>
		<label><strong><?php esc_html_e( 'Designation', 'dma' ); ?></strong></label><br>
		<input type="text" name="dma_designation" value="<?php echo esc_attr( $designation ); ?>" style="width:100%;" placeholder="e.g. SEO Strategist">
	</p>
	<p><label><strong><?php esc_html_e( 'Facebook URL', 'dma' ); ?></strong></label><br>
		<input type="url" name="dma_social_facebook" value="<?php echo esc_attr( $facebook ); ?>" style="width:100%;" placeholder="https://facebook.com/..."></p>
	<p><label><strong><?php esc_html_e( 'Twitter / X URL', 'dma' ); ?></strong></label><br>
		<input type="url" name="dma_social_twitter" value="<?php echo esc_attr( $twitter ); ?>" style="width:100%;" placeholder="https://x.com/..."></p>
	<p><label><strong><?php esc_html_e( 'LinkedIn URL', 'dma' ); ?></strong></label><br>
		<input type="url" name="dma_social_linkedin" value="<?php echo esc_attr( $linkedin ); ?>" style="width:100%;" placeholder="https://linkedin.com/in/..."></p>
	<p><label><strong><?php esc_html_e( 'Instagram URL', 'dma' ); ?></strong></label><br>
		<input type="url" name="dma_social_instagram" value="<?php echo esc_attr( $instagram ); ?>" style="width:100%;" placeholder="https://instagram.com/..."></p>
	<p class="description"><?php esc_html_e( 'Tip: set the featured image as this member\'s photo.', 'dma' ); ?></p>
	<?php
}

function dma_save_team_meta( $post_id ) {
	if ( ! isset( $_POST['dma_team_meta_nonce'] ) || ! wp_verify_nonce( $_POST['dma_team_meta_nonce'], 'dma_save_team_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	$fields = array(
		'dma_designation'       => '_dma_designation',
		'dma_social_facebook'   => '_dma_social_facebook',
		'dma_social_twitter'    => '_dma_social_twitter',
		'dma_social_linkedin'   => '_dma_social_linkedin',
		'dma_social_instagram'  => '_dma_social_instagram',
	);

	foreach ( $fields as $field => $meta_key ) {
		if ( ! isset( $_POST[ $field ] ) ) continue;
		$raw = wp_unslash( $_POST[ $field ] );
		$value = ( 'dma_designation' === $field )
			? sanitize_text_field( $raw )
			: esc_url_raw( $raw );
		update_post_meta( $post_id, $meta_key, $value );
	}
}
add_action( 'save_post_team_member', 'dma_save_team_meta' );


/* =====================================================
 * 3) TESTIMONIAL -> Client designation/company + star rating
 * ===================================================== */
function dma_add_testimonial_meta_box() {
	add_meta_box( 'dma_testimonial_details', __( 'Testimonial Details', 'dma' ), 'dma_testimonial_details_cb', 'testimonial', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'dma_add_testimonial_meta_box' );

function dma_testimonial_details_cb( $post ) {
	wp_nonce_field( 'dma_save_testimonial_meta', 'dma_testimonial_meta_nonce' );
	$company = get_post_meta( $post->ID, '_dma_client_company', true );
	$rating  = get_post_meta( $post->ID, '_dma_rating', true );
	if ( '' === $rating ) $rating = 5;
	?>
	<p><label><strong><?php esc_html_e( 'Client Designation / Company', 'dma' ); ?></strong></label><br>
		<input type="text" name="dma_client_company" value="<?php echo esc_attr( $company ); ?>" style="width:100%;" placeholder="e.g. CEO, Acme Co."></p>
	<p><label><strong><?php esc_html_e( 'Rating (1-5)', 'dma' ); ?></strong></label><br>
		<select name="dma_rating">
			<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
				<option value="<?php echo esc_attr( $i ); ?>" <?php selected( (int) $rating, $i ); ?>><?php echo esc_html( $i ); ?></option>
			<?php endfor; ?>
		</select>
	</p>
	<p class="description"><?php esc_html_e( 'Use the main content editor above for the testimonial quote, and the featured image as the client photo.', 'dma' ); ?></p>
	<?php
}

function dma_save_testimonial_meta( $post_id ) {
	if ( ! isset( $_POST['dma_testimonial_meta_nonce'] ) || ! wp_verify_nonce( $_POST['dma_testimonial_meta_nonce'], 'dma_save_testimonial_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	if ( isset( $_POST['dma_client_company'] ) ) {
		update_post_meta( $post_id, '_dma_client_company', sanitize_text_field( wp_unslash( $_POST['dma_client_company'] ) ) );
	}
	if ( isset( $_POST['dma_rating'] ) ) {
		update_post_meta( $post_id, '_dma_rating', absint( $_POST['dma_rating'] ) );
	}
}
add_action( 'save_post_testimonial', 'dma_save_testimonial_meta' );
