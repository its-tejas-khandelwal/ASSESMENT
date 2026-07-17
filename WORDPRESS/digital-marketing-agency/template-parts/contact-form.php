<?php
/**
 * Reusable Component: Contact Form
 * Submits via AJAX (assets/js/main.js) to inc/contact-form.php.
 * Client-side validation is a UX nicety only - the real validation and
 * sanitization happens server-side in inc/contact-form.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<section id="contact" class="contact-section">
	<div class="container">
		<div class="section-header">
			<h2><?php esc_html_e( 'Get In Touch', 'dma' ); ?></h2>
			<p><?php esc_html_e( 'Tell us about your goals and we\'ll get back to you within one business day.', 'dma' ); ?></p>
		</div>

		<form id="dma-contact-form" class="dma-contact-form" novalidate>
			<?php wp_nonce_field( 'dma_contact_form_nonce', 'dma_nonce' ); ?>

			<!-- Honeypot field - hidden from real users via CSS, catches bots -->
			<div class="dma-hp-wrap" aria-hidden="true">
				<label for="dma_hp"><?php esc_html_e( 'Leave this field empty', 'dma' ); ?></label>
				<input type="text" id="dma_hp" name="dma_hp" tabindex="-1" autocomplete="off">
			</div>

			<div class="form-row">
				<label for="dma-name"><?php esc_html_e( 'Name', 'dma' ); ?> <span class="req">*</span></label>
				<input type="text" id="dma-name" name="name" required>
				<span class="field-error" data-error-for="name"></span>
			</div>

			<div class="form-row">
				<label for="dma-email"><?php esc_html_e( 'Email', 'dma' ); ?> <span class="req">*</span></label>
				<input type="email" id="dma-email" name="email" required>
				<span class="field-error" data-error-for="email"></span>
			</div>

			<div class="form-row">
				<label for="dma-phone"><?php esc_html_e( 'Phone', 'dma' ); ?></label>
				<input type="tel" id="dma-phone" name="phone">
				<span class="field-error" data-error-for="phone"></span>
			</div>

			<div class="form-row">
				<label for="dma-message"><?php esc_html_e( 'Message', 'dma' ); ?> <span class="req">*</span></label>
				<textarea id="dma-message" name="message" rows="5" required></textarea>
				<span class="field-error" data-error-for="message"></span>
			</div>

			<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Send Message', 'dma' ); ?></button>

			<div class="dma-form-response" role="status" aria-live="polite"></div>
		</form>
	</div>
</section>
