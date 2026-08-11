<?php
/**
 * Template part: How it works — 4-step ordering process.
 *
 * @package MotorDZ
 */

$md_steps = array(
	array(
		'icon'  => 'search',
		'title' => __( 'Select Your Engine', 'motordz' ),
		'text'  => __( 'Tell us your car model or engine code and we will match the exact complete engine.', 'motordz' ),
	),
	array(
		'icon'  => 'check-circle',
		'title' => __( 'Confirm Order', 'motordz' ),
		'text'  => __( 'Review specs and price, then confirm your order — Cash on delivery available.', 'motordz' ),
	),
	array(
		'icon'  => 'activity',
		'title' => __( 'Inspect & Package', 'motordz' ),
		'text'  => __( 'We perform a full compression and rotation test, then secure the engine on a wooden pallet.', 'motordz' ),
	),
	array(
		'icon'  => 'truck',
		'title' => __( 'Doorstep Delivery', 'motordz' ),
		'text'  => __( 'Safe pallet shipping directly to your wilaya within 3 to 7 days, plug-and-play ready.', 'motordz' ),
	),
);
?>

<section class="md-section md-section-tinted" id="how-it-works">
	<div class="md-container">
		<div class="section-head scroll-animate">
			<span class="section-label"><?php esc_html_e( 'How To Order', 'motordz' ); ?></span>
			<h2 class="section-title"><span class="text-gradient-brand"><?php esc_html_e( 'Simple 4-Step Process', 'motordz' ); ?></span></h2>
			<p class="section-subtitle"><?php esc_html_e( 'From selecting your engine to doorstep delivery — 4 clear steps.', 'motordz' ); ?></p>
		</div>

		<div class="steps-grid">
			<?php
			$num = 0;
			foreach ( $md_steps as $md_step ) :
				$num++;
				?>
				<div class="step-card scroll-animate" data-delay="<?php echo esc_attr( $num * 120 ); ?>">
					<div class="step-circle">
						<?php echo motordz_icon( $md_step['icon'] ); // phpcs:ignore ?>
						<span class="step-number"><?php echo esc_html( $num ); ?></span>
					</div>
					<h3 class="step-title"><?php echo esc_html( $md_step['title'] ); ?></h3>
					<p class="step-text"><?php echo esc_html( $md_step['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
