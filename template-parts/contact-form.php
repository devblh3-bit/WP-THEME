<?php
/**
 * Template part: Contact / engine inquiry form.
 *
 * Left column: contact details + social. Right column: the engine inquiry form
 * (car model, engine code, budget). Honors a CF7 shortcode from the Customizer
 * if one is set; otherwise renders the built-in handler-backed form.
 *
 * @package MotorDZ
 */

$md_cf7      = trim( (string) motordz_get( 'contact_form_shortcode', '' ) );
$md_whatsapp = motordz_get( 'whatsapp', 'https://wa.me/213555123456' );

$md_socials = array(
	'facebook'  => array( motordz_get( 'facebook' ), 'facebook' ),
	'instagram' => array( motordz_get( 'instagram' ), 'instagram' ),
	'tiktok'    => array( motordz_get( 'tiktok' ), 'music' ),
	'youtube'   => array( motordz_get( 'youtube' ), 'youtube' ),
);

// Inquiry status flag from the redirect handler.
$md_status = isset( $_GET['inquiry'] ) ? sanitize_key( wp_unslash( $_GET['inquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<section class="md-section" id="contact">
	<div class="md-container">
		<div class="contact-wrap">

			<div class="scroll-animate">
				<span class="section-label"><?php esc_html_e( 'Contact Us', 'motordz' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Can\'t Find Your Engine?', 'motordz' ); ?> <span class="text-gradient-brand"><?php esc_html_e( 'We Will Find It', 'motordz' ); ?></span></h2>
				<p class="section-subtitle section-subtitle-flush"><?php esc_html_e( 'Send us your car model and engine code, and our technical team will contact you with the best available complete engine match and pricing.', 'motordz' ); ?></p>

				<?php echo do_shortcode( '[motordz_contact]' ); ?>

				<div class="contact-social">
					<?php foreach ( $md_socials as $net => $data ) : ?>
						<?php if ( ! empty( $data[0] ) ) : ?>
							<a href="<?php echo esc_url( $data[0] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $net ) ); ?>"><?php echo motordz_icon( $data[1] ); // phpcs:ignore ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
					<?php if ( ! empty( $md_whatsapp ) ) : ?>
						<a href="<?php echo esc_url( $md_whatsapp ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr__( 'WhatsApp', 'motordz' ); ?>"><?php echo motordz_icon( 'message-circle' ); // phpcs:ignore ?></a>
					<?php endif; ?>
				</div>
			</div>

			<div class="scroll-animate" data-delay="150">

				<?php if ( 'success' === $md_status ) : ?>
					<div class="woocommerce-message woocommerce-notice-tight"><?php esc_html_e( 'Your engine inquiry has been sent successfully! Our team will contact you shortly.', 'motordz' ); ?></div>
				<?php elseif ( 'invalid' === $md_status ) : ?>
					<div class="woocommerce-error woocommerce-notice-tight"><?php esc_html_e( 'Please fill in all required fields (Name, Phone, Car Model).', 'motordz' ); ?></div>
				<?php elseif ( 'error' === $md_status ) : ?>
					<div class="woocommerce-error woocommerce-notice-tight"><?php esc_html_e( 'Could not send inquiry. Please try again or contact us directly.', 'motordz' ); ?></div>
				<?php endif; ?>

				<?php if ( '' !== $md_cf7 ) : ?>
					<div class="contact-form"><?php echo do_shortcode( $md_cf7 ); ?></div>
				<?php else : ?>
					<form class="contact-form motordz-inquiry-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<input type="hidden" name="action" value="motordz_inquiry">
						<?php wp_nonce_field( 'motordz_inquiry', 'motordz_inquiry_nonce' ); ?>
						<input type="text" name="motordz_hp" class="screen-reader-text" tabindex="-1" autocomplete="off" aria-hidden="true">

						<div class="form-row cols-2">
							<div class="form-field">
								<label class="form-label" for="c_name"><?php esc_html_e( 'Full Name', 'motordz' ); ?> <span class="req">*</span></label>
								<input type="text" id="c_name" name="inquiry_name" required>
							</div>
							<div class="form-field">
								<label class="form-label" for="c_phone"><?php esc_html_e( 'Phone Number', 'motordz' ); ?> <span class="req">*</span></label>
								<input type="tel" id="c_phone" name="inquiry_phone" required>
							</div>
						</div>

						<div class="form-row cols-2">
							<div class="form-field">
								<label class="form-label" for="c_email"><?php esc_html_e( 'Email Address', 'motordz' ); ?></label>
								<input type="email" id="c_email" name="inquiry_email">
							</div>
							<div class="form-field">
								<label class="form-label" for="c_car"><?php esc_html_e( 'Car Model', 'motordz' ); ?> <span class="req">*</span></label>
								<input type="text" id="c_car" name="inquiry_car_model" placeholder="<?php esc_attr_e( 'e.g., Renault Symbol 2015', 'motordz' ); ?>" required>
							</div>
						</div>

						<div class="form-row cols-2">
							<div class="form-field">
								<label class="form-label" for="c_code"><?php esc_html_e( 'Engine Code (Optional)', 'motordz' ); ?></label>
								<input type="text" id="c_code" name="inquiry_engine_code" placeholder="<?php esc_attr_e( 'e.g., K9K', 'motordz' ); ?>">
							</div>
							<div class="form-field">
								<label class="form-label" for="c_budget"><?php esc_html_e( 'Approximate Budget', 'motordz' ); ?></label>
								<select id="c_budget" name="inquiry_budget">
									<option value=""><?php esc_html_e( '— Select —', 'motordz' ); ?></option>
									<option value="under_150k"><?php esc_html_e( 'Under 150,000 DZD', 'motordz' ); ?></option>
									<option value="150k_250k"><?php esc_html_e( '150,000 - 250,000 DZD', 'motordz' ); ?></option>
									<option value="250k_400k"><?php esc_html_e( '250,000 - 400,000 DZD', 'motordz' ); ?></option>
									<option value="over_400k"><?php esc_html_e( 'Over 400,000 DZD', 'motordz' ); ?></option>
								</select>
							</div>
						</div>

						<div class="form-field form-field-mb-lg">
							<label class="form-label" for="c_msg"><?php esc_html_e( 'Additional Details', 'motordz' ); ?></label>
							<textarea id="c_msg" name="inquiry_message" rows="4" placeholder="<?php esc_attr_e( 'Describe your current engine issue or any notes to help us find the perfect match...', 'motordz' ); ?>"></textarea>
						</div>

						<button type="submit" class="btn-primary btn-block">
							<?php echo motordz_icon( 'send' ); // phpcs:ignore ?>
							<span class="btn-label"><?php esc_html_e( 'Send Engine Inquiry', 'motordz' ); ?></span>
						</button>
					</form>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
