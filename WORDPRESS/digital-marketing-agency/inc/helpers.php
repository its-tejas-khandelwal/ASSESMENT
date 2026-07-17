<?php
/**
 * Small reusable helpers used across template-parts to keep templates DRY.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Render a star rating (used by testimonials).
 */
function dma_render_stars( $rating ) {
	$rating = max( 1, min( 5, absint( $rating ) ) );
	$out = '<span class="dma-stars" aria-label="' . esc_attr( sprintf( '%d out of 5 stars', $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= $i <= $rating
			? '<span class="dashicons dashicons-star-filled"></span>'
			: '<span class="dashicons dashicons-star-empty"></span>';
	}
	$out .= '</span>';
	echo $out; // phpcs:ignore -- built entirely from escaped/known-safe pieces above.
}

/**
 * Output a team member's social links, only echoing links that exist.
 */
function dma_render_social_links( $post_id ) {
	$links = array(
		'facebook'  => array( get_post_meta( $post_id, '_dma_social_facebook', true ), 'dashicons-facebook' ),
		'twitter'   => array( get_post_meta( $post_id, '_dma_social_twitter', true ), 'dashicons-twitter' ),
		'linkedin'  => array( get_post_meta( $post_id, '_dma_social_linkedin', true ), 'dashicons-linkedin' ),
		'instagram' => array( get_post_meta( $post_id, '_dma_social_instagram', true ), 'dashicons-instagram' ),
	);
	?>
	<div class="dma-social-links">
		<?php foreach ( $links as $key => $data ) :
			list( $url, $icon ) = $data;
			if ( empty( $url ) ) continue;
			?>
			<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $key ) ); ?>">
				<span class="dashicons <?php echo esc_attr( $icon ); ?>"></span>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}
