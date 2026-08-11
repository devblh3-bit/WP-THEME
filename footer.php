<?php
/**
 * The footer for MotorDZ.
 *
 * 4-column footer (about + 3 link/contact columns), payment methods row,
 * legal links, social icons and the toast notification element.
 *
 * @package MotorDZ
 */

$md_phone    = motordz_get( 'phone', '+213 555 123 456' );
$md_email    = motordz_get( 'email', 'contact@motordz.com' );
$md_address  = motordz_get( 'address', 'Didouche Mourad St, Algiers, Algeria' );
$md_whatsapp = motordz_get( 'whatsapp', 'https://wa.me/213555123456' );

$md_socials = array(
	'facebook'  => array( motordz_get( 'facebook' ), 'facebook' ),
	'instagram' => array( motordz_get( 'instagram' ), 'instagram' ),
	'tiktok'    => array( motordz_get( 'tiktok' ), 'music' ),
	'youtube'   => array( motordz_get( 'youtube' ), 'youtube' ),
);

$md_legal = array(
	'page_privacy'  => __( 'Privacy Policy', 'motordz' ),
	'page_terms'    => __( 'Terms & Conditions', 'motordz' ),
	'page_returns'  => __( 'Return Policy', 'motordz' ),
	'page_warranty' => __( 'Warranty', 'motordz' ),
);
?>

</div><!-- #main-content -->

<footer class="site-footer">
	<div class="md-container">
		<div class="footer-grid">

			<div class="footer-about">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
					<img src="<?php echo esc_url( MOTORDZ_URI . '/assets/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="site-logo-img" width="260" height="84" />
				</a>
				<p><?php esc_html_e( 'Algeria\'s #1 store for complete plug-and-play automotive engines. Tested & guaranteed engines for over 200 car models with dedicated pallet shipping across 58 wilayas.', 'motordz' ); ?></p>

				<?php
				$has_socials = false;
				foreach ( $md_socials as $s ) {
					if ( ! empty( $s[0] ) ) {
						$has_socials = true;
						break;
					}
				}
				if ( $has_socials || ! empty( $md_whatsapp ) ) :
					?>
					<div class="contact-social">
						<?php foreach ( $md_socials as $net => $data ) : ?>
							<?php if ( ! empty( $data[0] ) ) : ?>
								<a href="<?php echo esc_url( $data[0] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $net ) ); ?>">
									<?php echo motordz_icon( $data[1] ); // phpcs:ignore ?>
								</a>
							<?php endif; ?>
						<?php endforeach; ?>
						<?php if ( ! empty( $md_whatsapp ) ) : ?>
							<a href="<?php echo esc_url( $md_whatsapp ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr__( 'WhatsApp', 'motordz' ); ?>">
								<?php echo motordz_icon( 'message-circle' ); // phpcs:ignore ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="footer-col">
				<h4 class="footer-col-title"><?php esc_html_e( 'Quick Links', 'motordz' ); ?></h4>
				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<nav class="footer-links" aria-label="<?php esc_attr_e( 'Footer Menu', 'motordz' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'items_wrap'     => '%3$s',
								'walker'         => new MotorDZ_Footer_Walker(),
								'depth'          => 1,
							)
						);
						?>
					</nav>
				<?php else : ?>
					<div class="footer-links">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'motordz' ); ?></a>
						<?php if ( class_exists( 'WooCommerce' ) ) : ?>
							<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php esc_html_e( 'All Engines', 'motordz' ); ?></a>
						<?php endif; ?>
						<a href="<?php echo esc_url( home_url( '/#engine-types' ) ); ?>"><?php esc_html_e( 'Engine Types', 'motordz' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>"><?php esc_html_e( 'How It Works', 'motordz' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'motordz' ); ?></a>
					</div>
				<?php endif; ?>
			</div>

			<div class="footer-col">
				<h4 class="footer-col-title"><?php esc_html_e( 'Help & Support', 'motordz' ); ?></h4>
				<div class="footer-links">
					<?php foreach ( $md_legal as $mod => $label ) : ?>
						<?php
						$pid = absint( motordz_get( $mod, 0 ) );
						if ( $pid ) :
							?>
							<a href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><?php echo esc_html( $label ); ?></a>
						<?php else : ?>
							<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php echo esc_html( $label ); ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="footer-col">
				<h4 class="footer-col-title"><?php esc_html_e( 'Contact Us', 'motordz' ); ?></h4>
				<div class="footer-contact">
					<a class="footer-contact-item" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $md_phone ) ); ?>">
						<?php echo motordz_icon( 'phone' ); // phpcs:ignore ?>
						<span><?php echo esc_html( $md_phone ); ?></span>
					</a>
					<a class="footer-contact-item" href="mailto:<?php echo esc_attr( $md_email ); ?>">
						<?php echo motordz_icon( 'mail' ); // phpcs:ignore ?>
						<span><?php echo esc_html( $md_email ); ?></span>
					</a>
					<div class="footer-contact-item">
						<?php echo motordz_icon( 'map-pin' ); // phpcs:ignore ?>
						<span><?php echo esc_html( $md_address ); ?></span>
					</div>
				</div>
			</div>

		</div>

		<div class="footer-bottom">
			<div class="footer-copy">
				<?php
				/* translators: %s: current year. */
				printf( esc_html__( '© %s MotorDZ — All rights reserved. Complete engines only.', 'motordz' ), esc_html( date_i18n( 'Y' ) ) );
				?>
			</div>

			<div class="footer-payments">
				<span class="footer-payment"><?php echo motordz_icon( 'banknote' ); // phpcs:ignore ?> <?php esc_html_e( 'Cash on Delivery', 'motordz' ); ?></span>
				<span class="footer-payment"><?php echo motordz_icon( 'credit-card' ); // phpcs:ignore ?> <?php esc_html_e( 'CIB / Edahabia', 'motordz' ); ?></span>
				<span class="footer-payment"><?php echo motordz_icon( 'building-2' ); // phpcs:ignore ?> <?php esc_html_e( 'Bank Transfer', 'motordz' ); ?></span>
			</div>

			<div class="footer-legal">
				<?php foreach ( $md_legal as $mod => $label ) : ?>
					<?php
					$pid = absint( motordz_get( $mod, 0 ) );
					if ( $pid ) :
						?>
						<a href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><?php echo esc_html( $label ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</footer>

<!-- Toast Notification -->
<div class="md-toast" id="md-toast" role="status" aria-live="polite">
	<span class="md-toast-icon md-toast-icon-success"><?php echo motordz_icon( 'check-circle' ); // phpcs:ignore ?></span>
	<span class="md-toast-icon md-toast-icon-error is-hidden"><?php echo motordz_icon( 'alert-circle' ); // phpcs:ignore ?></span>
	<span class="md-toast-icon md-toast-icon-info is-hidden"><?php echo motordz_icon( 'info' ); // phpcs:ignore ?></span>
	<span class="md-toast-body">
		<span class="md-toast-message"></span>
		<a href="<?php echo class_exists('WooCommerce') ? esc_url( wc_get_cart_url() ) : '#'; ?>" class="md-toast-action is-hidden" id="md-toast-action"><?php esc_html_e( 'View Cart', 'motordz' ); ?></a>
	</span>
	<button type="button" class="md-toast-close" id="md-toast-close" aria-label="<?php esc_attr_e( 'Close', 'motordz' ); ?>">✕</button>
	<div class="md-toast-progress" id="md-toast-progress"></div>
</div>

<?php wp_footer(); ?>
</body>
</html>
