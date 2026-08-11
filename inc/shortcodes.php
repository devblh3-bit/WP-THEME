<?php
/**
 * MotorDZ shortcodes.
 *
 * Provides:
 *  - [motordz_featured_engines count="3"]  Featured engine cards.
 *  - [motordz_engine_types count="8"]      Engine type/category grid.
 *  - [motordz_contact]                     Contact details block.
 *  - [motordz_engine_finder]               Quick engine-finder inquiry form.
 *
 * @package MotorDZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * [motordz_featured_engines]
 */
function motordz_sc_featured_engines( $atts ) {
	$atts  = shortcode_atts( array( 'count' => 3 ), $atts, 'motordz_featured_engines' );
	$count = absint( $atts['count'] );

	ob_start();

	if ( ! class_exists( 'WooCommerce' ) ) {
		echo '<p class="section-subtitle">' . esc_html__( 'Displaying engines requires WooCommerce.', 'motordz' ) . '</p>';
		return ob_get_clean();
	}

	$query = motordz_get_featured_engines( $count );

	if ( $query && $query->have_posts() ) {
		echo '<div class="engines-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			global $product;
			if ( $product ) {
				wc_get_template_part( 'content', 'product' );
			}
		}
		echo '</div>';
		wp_reset_postdata();
	} else {
		echo '<p class="section-subtitle">' . esc_html__( 'No engines available to display at this time.', 'motordz' ) . '</p>';
	}

	return ob_get_clean();
}
add_shortcode( 'motordz_featured_engines', 'motordz_sc_featured_engines' );

/**
 * [motordz_engine_types]
 */
function motordz_sc_engine_types( $atts ) {
	$atts  = shortcode_atts( array( 'count' => 8 ), $atts, 'motordz_engine_types' );
	$count = absint( $atts['count'] );

	ob_start();

	$terms = motordz_get_engine_types( $count );

	if ( ! empty( $terms ) ) {
		echo '<div class="engine-types-grid">';
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			$link = is_wp_error( $link ) ? '#' : $link;
			echo '<a href="' . esc_url( $link ) . '" class="engine-type-card">';
			echo '<div class="engine-type-icon">' . motordz_icon( 'cog' ) . '</div>';
			echo '<div class="engine-type-name">' . esc_html( $term->name ) . '</div>';
			echo '<div class="engine-type-count">' . esc_html( sprintf( _n( '%s engine', '%s engines', $term->count, 'motordz' ), number_format_i18n( $term->count ) ) ) . '</div>';
			echo '</a>';
		}
		echo '</div>';
	} else {
		// Static fallback mirrors the homepage engine-types section.
		$fallback = motordz_static_engine_types();
		echo '<div class="engine-types-grid">';
		foreach ( array_slice( $fallback, 0, $count ) as $type ) {
			echo '<a href="#" class="engine-type-card">';
			echo '<div class="engine-type-icon">' . motordz_icon( $type['icon'] ) . '</div>';
			echo '<div class="engine-type-name">' . esc_html( $type['name'] ) . '</div>';
			echo '<div class="engine-type-count">' . esc_html( $type['count'] ) . '</div>';
			echo '</a>';
		}
		echo '</div>';
	}

	return ob_get_clean();
}
add_shortcode( 'motordz_engine_types', 'motordz_sc_engine_types' );

/**
 * Static engine-type definitions used as a fallback when no product categories
 * exist yet. Shared by the shortcode and the engine-types template part.
 *
 * @return array
 */
function motordz_static_engine_types() {
	return array(
		array(
			'name'  => __( 'Petrol Engines', 'motordz' ),
			'icon'  => 'fuel',
			'count' => __( '+180 Engines', 'motordz' ),
		),
		array(
			'name'  => __( 'Diesel Engines', 'motordz' ),
			'icon'  => 'flame',
			'count' => __( '+220 Engines', 'motordz' ),
		),
		array(
			'name'  => __( 'Hybrid Engines', 'motordz' ),
			'icon'  => 'leaf',
			'count' => __( '+45 Engines', 'motordz' ),
		),
		array(
			'name'  => __( 'Turbo Engines', 'motordz' ),
			'icon'  => 'wind',
			'count' => __( '+90 Engines', 'motordz' ),
		),
		array(
			'name'  => __( 'Passenger Car Engines', 'motordz' ),
			'icon'  => 'car',
			'count' => __( '+300 Engines', 'motordz' ),
		),
		array(
			'name'  => __( 'Truck Engines', 'motordz' ),
			'icon'  => 'truck',
			'count' => __( '+80 Engines', 'motordz' ),
		),
		array(
			'name'  => __( 'Heavy Machinery Engines', 'motordz' ),
			'icon'  => 'hard-hat',
			'count' => __( '+35 Engines', 'motordz' ),
		),
		array(
			'name'  => __( 'Agricultural Engines', 'motordz' ),
			'icon'  => 'tractor',
			'count' => __( '+20 Engines', 'motordz' ),
		),
	);
}

/**
 * [motordz_contact]
 */
function motordz_sc_contact( $atts ) {
	ob_start();
	$phone   = motordz_get( 'phone', '+213 555 123 456' );
	$email   = motordz_get( 'email', 'contact@motordz.com' );
	$address = motordz_get( 'address', 'Didouche Mourad St, Algiers, Algeria' );
	$hours   = motordz_get( 'hours', 'Everyday: 8:00 - 20:00' );
	?>
	<div class="contact-info-list">
		<div class="contact-info-item">
			<div class="contact-info-icon"><?php echo motordz_icon( 'phone' ); // phpcs:ignore ?></div>
			<div>
				<div class="contact-info-label"><?php esc_html_e( 'Phone', 'motordz' ); ?></div>
				<a class="contact-info-value" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
			</div>
		</div>
		<div class="contact-info-item">
			<div class="contact-info-icon"><?php echo motordz_icon( 'mail' ); // phpcs:ignore ?></div>
			<div>
				<div class="contact-info-label"><?php esc_html_e( 'Email Address', 'motordz' ); ?></div>
				<a class="contact-info-value" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
			</div>
		</div>
		<div class="contact-info-item">
			<div class="contact-info-icon"><?php echo motordz_icon( 'map-pin' ); // phpcs:ignore ?></div>
			<div>
				<div class="contact-info-label"><?php esc_html_e( 'Address', 'motordz' ); ?></div>
				<div class="contact-info-value"><?php echo esc_html( $address ); ?></div>
			</div>
		</div>
		<div class="contact-info-item">
			<div class="contact-info-icon"><?php echo motordz_icon( 'clock' ); // phpcs:ignore ?></div>
			<div>
				<div class="contact-info-label"><?php esc_html_e( 'Working Hours', 'motordz' ); ?></div>
				<div class="contact-info-value"><?php echo esc_html( $hours ); ?></div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'motordz_contact', 'motordz_sc_contact' );

/**
 * [motordz_engine_finder] — a compact engine-finder inquiry form.
 */
function motordz_sc_engine_finder( $atts ) {
	ob_start();
	?>
	<form class="contact-form motordz-inquiry-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="motordz_inquiry">
		<?php wp_nonce_field( 'motordz_inquiry', 'motordz_inquiry_nonce' ); ?>
		<input type="text" name="motordz_hp" class="screen-reader-text" tabindex="-1" autocomplete="off" aria-hidden="true">

		<h3 class="font-display form-heading"><?php esc_html_e( 'Find Your Engine', 'motordz' ); ?></h3>

		<div class="form-row cols-2">
			<div class="form-field">
				<label class="form-label" for="ef_name"><?php esc_html_e( 'Name', 'motordz' ); ?> <span class="req">*</span></label>
				<input type="text" id="ef_name" name="inquiry_name" required>
			</div>
			<div class="form-field">
				<label class="form-label" for="ef_phone"><?php esc_html_e( 'Phone', 'motordz' ); ?> <span class="req">*</span></label>
				<input type="tel" id="ef_phone" name="inquiry_phone" required>
			</div>
		</div>
		<div class="form-row cols-2">
			<div class="form-field">
				<label class="form-label" for="ef_car"><?php esc_html_e( 'Car Model', 'motordz' ); ?> <span class="req">*</span></label>
				<input type="text" id="ef_car" name="inquiry_car_model" placeholder="<?php esc_attr_e( 'e.g., Renault Symbol 2015', 'motordz' ); ?>" required>
			</div>
			<div class="form-field">
				<label class="form-label" for="ef_code"><?php esc_html_e( 'Engine Code (Optional)', 'motordz' ); ?></label>
				<input type="text" id="ef_code" name="inquiry_engine_code" placeholder="<?php esc_attr_e( 'e.g., K9K', 'motordz' ); ?>">
			</div>
		</div>
		<div class="form-field form-field-mb">
			<label class="form-label" for="ef_budget"><?php esc_html_e( 'Approximate Budget', 'motordz' ); ?></label>
			<select id="ef_budget" name="inquiry_budget">
				<option value=""><?php esc_html_e( '— Select —', 'motordz' ); ?></option>
				<option value="under_150k"><?php esc_html_e( 'Under 150,000 DZD', 'motordz' ); ?></option>
				<option value="150k_250k"><?php esc_html_e( '150,000 - 250,000 DZD', 'motordz' ); ?></option>
				<option value="250k_400k"><?php esc_html_e( '250,000 - 400,000 DZD', 'motordz' ); ?></option>
				<option value="over_400k"><?php esc_html_e( 'Over 400,000 DZD', 'motordz' ); ?></option>
			</select>
		</div>
		<div class="form-field form-field-mb-lg">
			<label class="form-label" for="ef_msg"><?php esc_html_e( 'Additional Details', 'motordz' ); ?></label>
			<textarea id="ef_msg" name="inquiry_message" rows="3"></textarea>
		</div>
		<button type="submit" class="btn-primary btn-block">
			<?php echo motordz_icon( 'search' ); // phpcs:ignore ?>
			<span><?php esc_html_e( 'Send Inquiry', 'motordz' ); ?></span>
		</button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'motordz_engine_finder', 'motordz_sc_engine_finder' );
