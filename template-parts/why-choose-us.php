<?php
/**
 * Template part: Why choose us — 4 feature cards.
 *
 * @package MotorDZ
 */

$md_features = array(
	array(
		'icon'  => 'activity',
		'title' => __( 'Tested Before Shipping', 'motordz' ),
		'text'  => __( 'Every engine undergoes compression, leak, and rotation testing before leaving our warehouse — no surprises after installation.', 'motordz' ),
	),
	array(
		'icon'  => 'shield-check',
		'title' => __( 'Real Warranty', 'motordz' ),
		'text'  => __( '6 to 24 months warranty depending on engine condition, covering manufacturing defects with after-sales technical support.', 'motordz' ),
	),
	array(
		'icon'  => 'truck',
		'title' => __( 'Specialized Pallet Freight', 'motordz' ),
		'text'  => __( 'Engines weighing 80 to 300 kg are secured on wooden pallets and safely shipped nationwide.', 'motordz' ),
	),
	array(
		'icon'  => 'headphones',
		'title' => __( 'Expert Technical Support', 'motordz' ),
		'text'  => __( 'Our technical team helps you identify the exact matching engine for your car — before ordering and after delivery.', 'motordz' ),
	),
);
?>

<section class="md-section" id="why-us">
	<div class="md-container">
		<div class="section-head scroll-animate">
			<span class="section-label"><?php esc_html_e( 'Why MotorDZ', 'motordz' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Complete Engines,', 'motordz' ); ?> <span class="text-gradient-brand"><?php esc_html_e( 'Total Confidence', 'motordz' ); ?></span></h2>
			<p class="section-subtitle"><?php esc_html_e( 'We don\'t sell individual spare parts — we sell complete plug-and-play engines, each inspected, documented, and guaranteed.', 'motordz' ); ?></p>
		</div>

		<div class="features-grid">
			<?php
			$i = 0;
			foreach ( $md_features as $md_f ) :
				$i++;
				?>
				<div class="feature-card scroll-animate" data-delay="<?php echo esc_attr( $i * 100 ); ?>">
					<div class="feature-icon"><?php echo motordz_icon( $md_f['icon'] ); // phpcs:ignore ?></div>
					<h3 class="feature-title"><?php echo esc_html( $md_f['title'] ); ?></h3>
					<p class="feature-text"><?php echo esc_html( $md_f['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
