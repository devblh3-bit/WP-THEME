<?php
/**
 * Template part: Warranty section — tiered cards + coverage note.
 *
 * Tiers come from the Customizer (motordz_get_warranty_tiers()).
 *
 * @package MotorDZ
 */

$md_tiers = motordz_get_warranty_tiers();
$md_text  = motordz_get( 'warranty_text', __( 'All engines come with a written warranty covering manufacturing defects. Warranty does not cover damage caused by misuse or failure to perform oil changes on schedule.', 'motordz' ) );

// Highlight the 12-month tier by default (most common purchase).
$md_featured = 1;
?>

<section class="md-section md-section-tinted" id="warranty">
	<div class="md-container">
		<div class="section-head scroll-animate">
			<span class="section-label"><?php esc_html_e( 'Warranty', 'motordz' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Coverage Built For', 'motordz' ); ?> <span class="text-gradient-brand"><?php esc_html_e( 'Every Engine', 'motordz' ); ?></span></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Warranty duration depends on engine condition — the newer the engine, the longer the coverage.', 'motordz' ); ?></p>
		</div>

		<div class="warranty-grid">
			<?php
			$i = 0;
			foreach ( $md_tiers as $md_tier ) :
				$is_feat = ( $i === $md_featured ) ? ' featured' : '';
				?>
				<div class="warranty-tier scroll-animate<?php echo esc_attr( $is_feat ); ?>" data-delay="<?php echo esc_attr( $i * 100 ); ?>">
					<div class="warranty-tier-months"><?php echo esc_html( $md_tier['months'] ); ?></div>
					<div class="warranty-tier-label"><?php esc_html_e( 'Months', 'motordz' ); ?></div>
					<div class="warranty-tier-name"><?php echo esc_html( $md_tier['name'] ); ?></div>
					<p class="warranty-tier-desc"><?php echo esc_html( $md_tier['desc'] ); ?></p>
				</div>
				<?php
				$i++;
			endforeach;
			?>
		</div>

		<p class="warranty-note">
			<?php echo motordz_icon( 'info' ); // phpcs:ignore ?>
			<?php echo esc_html( $md_text ); ?>
		</p>
	</div>
</section>
