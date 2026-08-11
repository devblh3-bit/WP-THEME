<?php
/**
 * Template part: Engine manufacturers marquee.
 *
 * @package MotorDZ
 */

$md_brands = array(
	'RENAULT',
	'PEUGEOT',
	'VOLKSWAGEN',
	'HYUNDAI',
	'KIA',
	'TOYOTA',
	'FIAT',
	'FORD',
	'MERCEDES',
	'IVECO',
	'CUMMINS',
	'MITSUBISHI',
);
?>

<section class="brands-marquee" aria-label="<?php esc_attr_e( 'Engine Brands', 'motordz' ); ?>">
	<div class="brands-track">
		<?php
		// Render twice for a seamless -50% loop.
		for ( $i = 0; $i < 2; $i++ ) :
			foreach ( $md_brands as $md_brand ) :
				?>
				<span class="brand-item" aria-hidden="<?php echo 1 === $i ? 'true' : 'false'; ?>"><?php echo esc_html( $md_brand ); ?></span>
			<?php endforeach; ?>
		<?php endfor; ?>
	</div>
</section>
