<?php
/**
 * Template part: Engine types grid.
 *
 * 8 engine-type cards. When WooCommerce product categories exist they are used
 * and linked; otherwise the static engine-market fallback set is shown.
 *
 * @package MotorDZ
 */

// Icons paired by display order with the static fallback set.
$md_type_icons = array( 'fuel', 'flame', 'leaf', 'wind', 'car', 'truck', 'hard-hat', 'tractor' );

$md_terms = motordz_get_engine_types( 8 );
?>

<section class="md-section" id="engine-types">
	<div class="md-container">
		<div class="section-head scroll-animate">
			<span class="section-label"><?php esc_html_e( 'Engine Types', 'motordz' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Browse By', 'motordz' ); ?> <span class="text-gradient-brand"><?php esc_html_e( 'Category', 'motordz' ); ?></span></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Select your engine category — petrol or diesel, passenger car or commercial vehicle — and explore all complete in-stock options.', 'motordz' ); ?></p>
		</div>

		<div class="engine-types-grid">
			<?php if ( ! empty( $md_terms ) ) : ?>
				<?php
				$i = 0;
				foreach ( $md_terms as $md_term ) :
					$md_link = get_term_link( $md_term );
					$md_link = is_wp_error( $md_link ) ? '#' : $md_link;
					$md_icon = $md_type_icons[ $i % count( $md_type_icons ) ];
					$i++;
					?>
					<a href="<?php echo esc_url( $md_link ); ?>" class="engine-type-card scroll-animate" data-delay="<?php echo esc_attr( ( $i % 4 ) * 80 ); ?>">
						<div class="engine-type-icon"><?php echo motordz_icon( $md_icon ); // phpcs:ignore ?></div>
						<div class="engine-type-name"><?php echo esc_html( $md_term->name ); ?></div>
						<div class="engine-type-count"><?php echo esc_html( sprintf( _n( '+%s Engine', '+%s Engines', $md_term->count, 'motordz' ), number_format_i18n( $md_term->count ) ) ); ?></div>
					</a>
				<?php endforeach; ?>
			<?php else : ?>
				<?php
				$md_static = motordz_static_engine_types();
				$i         = 0;
				foreach ( $md_static as $md_type ) :
					$i++;
					?>
					<a href="#" class="engine-type-card scroll-animate" data-delay="<?php echo esc_attr( ( $i % 4 ) * 80 ); ?>">
						<div class="engine-type-icon"><?php echo motordz_icon( $md_type['icon'] ); // phpcs:ignore ?></div>
						<div class="engine-type-name"><?php echo esc_html( $md_type['name'] ); ?></div>
						<div class="engine-type-count"><?php echo esc_html( $md_type['count'] ); ?></div>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
