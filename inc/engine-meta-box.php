<?php
/**
 * Engine specification meta box.
 *
 * Adds an "Engine Technical Specifications" meta box to the WooCommerce product editor so each
 * engine product carries a full spec sheet (displacement, HP, torque, fuel,
 * engine code, compatibility, warranty, weight, condition, block type,
 * cylinders, valves, injection). All labels are in English.
 *
 * @package MotorDZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions for the engine spec meta box.
 *
 * @return array
 */
function motordz_engine_fields() {
	return array(
		'engine_displacement' => array(
			'label' => __( 'Engine Displacement', 'motordz' ),
			'type'  => 'text',
			'desc'  => __( 'e.g., 1.5L', 'motordz' ),
		),
		'engine_hp'           => array(
			'label' => __( 'Horsepower', 'motordz' ),
			'type'  => 'number',
			'desc'  => __( 'HP', 'motordz' ),
		),
		'engine_torque'       => array(
			'label' => __( 'Torque', 'motordz' ),
			'type'  => 'text',
			'desc'  => __( 'e.g., 240 Nm', 'motordz' ),
		),
		'engine_fuel_type'    => array(
			'label'   => __( 'Fuel Type', 'motordz' ),
			'type'    => 'select',
			'options' => array( 'Petrol', 'Diesel', 'Hybrid' ),
		),
		'engine_code'         => array(
			'label' => __( 'Engine Code', 'motordz' ),
			'type'  => 'text',
			'desc'  => __( 'e.g., K9K', 'motordz' ),
		),
		'engine_compatibility' => array(
			'label' => __( 'Compatibility (Car Models)', 'motordz' ),
			'type'  => 'textarea',
			'desc'  => __( 'One car model per line or separated by commas.', 'motordz' ),
		),
		'engine_warranty'     => array(
			'label'   => __( 'Warranty Duration (Months)', 'motordz' ),
			'type'    => 'select',
			'options' => array( '6', '12', '18', '24' ),
		),
		'engine_weight'       => array(
			'label' => __( 'Weight (kg)', 'motordz' ),
			'type'  => 'number',
			'desc'  => __( 'Engine weight in kilograms (for shipping).', 'motordz' ),
		),
		'engine_condition'    => array(
			'label'   => __( 'Engine Condition', 'motordz' ),
			'type'    => 'select',
			'options' => array( 'Brand New', 'Rebuilt', 'Tested Used' ),
		),
		'engine_block_type'   => array(
			'label'   => __( 'Block Type', 'motordz' ),
			'type'    => 'select',
			'options' => array( 'Cast Iron', 'Aluminum' ),
		),
		'engine_cylinders'    => array(
			'label' => __( 'Cylinders', 'motordz' ),
			'type'  => 'number',
			'desc'  => __( 'e.g., 4', 'motordz' ),
		),
		'engine_valves'       => array(
			'label' => __( 'Valves', 'motordz' ),
			'type'  => 'number',
			'desc'  => __( 'e.g., 16', 'motordz' ),
		),
		'engine_injection'    => array(
			'label'   => __( 'Injection System', 'motordz' ),
			'type'    => 'select',
			'options' => array( 'Direct Injection', 'Indirect Injection', 'Carburetor' ),
		),
	);
}

/**
 * Register the meta box on the product post type.
 */
function motordz_add_engine_meta_box() {
	add_meta_box(
		'motordz_engine_specs',
		__( 'Engine Technical Specifications', 'motordz' ),
		'motordz_render_engine_meta_box',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'motordz_add_engine_meta_box' );

/**
 * Render the meta box fields.
 *
 * @param WP_Post $post Current product.
 */
function motordz_render_engine_meta_box( $post ) {
	wp_nonce_field( 'motordz_save_engine_specs', 'motordz_engine_nonce' );
	$fields = motordz_engine_fields();
	echo '<style>.motordz-spec-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:10px}.motordz-spec-field label{display:block;font-weight:600;margin-bottom:4px}.motordz-spec-field input,.motordz-spec-field select,.motordz-spec-field textarea{width:100%}.motordz-spec-field .desc{color:#777;font-size:12px;margin-top:3px}.motordz-spec-field.full{grid-column:1 / -1}</style>';
	echo '<div class="motordz-spec-grid">';

	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, '_' . $key, true );
		$full  = ( 'textarea' === $field['type'] ) ? ' full' : '';
		echo '<div class="motordz-spec-field' . esc_attr( $full ) . '">';
		echo '<label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label>';

		switch ( $field['type'] ) {
			case 'textarea':
				echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="4">' . esc_textarea( $value ) . '</textarea>';
				break;

			case 'select':
				echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
				echo '<option value="">' . esc_html__( '— Select —', 'motordz' ) . '</option>';
				foreach ( $field['options'] as $opt ) {
					echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $value, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
				}
				echo '</select>';
				break;

			case 'number':
				echo '<input type="number" step="any" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
				break;

			default:
				echo '<input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
				break;
		}

		if ( ! empty( $field['desc'] ) ) {
			echo '<span class="desc">' . esc_html( $field['desc'] ) . '</span>';
		}
		echo '</div>';
	}

	echo '</div>';
}

/**
 * Save the meta box values.
 *
 * @param int $post_id Product ID.
 */
function motordz_save_engine_meta_box( $post_id ) {
	if ( ! isset( $_POST['motordz_engine_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['motordz_engine_nonce'] ) ), 'motordz_save_engine_specs' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = motordz_engine_fields();

	foreach ( $fields as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] );

		if ( 'number' === $field['type'] ) {
			// Allow decimals for displacement-style numbers but keep weight/HP clean. Preserve empty values.
			$value = ( '' === $raw || null === $raw ) ? '' : ( is_numeric( $raw ) ? $raw + 0 : absint( $raw ) );
		} elseif ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}

		update_post_meta( $post_id, '_' . $key, $value );
	}
}
add_action( 'save_post_product', 'motordz_save_engine_meta_box' );

/**
 * Return a formatted spec array for use in templates.
 *
 * Each entry: array( 'key', 'label', 'value', 'icon' ). Empty values are skipped.
 *
 * @param int $product_id Product ID.
 * @return array
 */
function motordz_get_engine_specs( $product_id, $include_compat = false ) {
	$fields = motordz_engine_fields();
	$icons  = array(
		'engine_displacement'  => 'gauge',
		'engine_hp'            => 'zap',
		'engine_torque'        => 'git-commit-horizontal',
		'engine_fuel_type'     => 'fuel',
		'engine_code'          => 'hash',
		'engine_compatibility' => 'car',
		'engine_warranty'      => 'shield-check',
		'engine_weight'        => 'weight',
		'engine_condition'     => 'badge-check',
		'engine_block_type'    => 'box',
		'engine_cylinders'     => 'cylinder',
		'engine_valves'        => 'settings-2',
		'engine_injection'     => 'droplets',
	);

	$specs = array();

	foreach ( $fields as $key => $field ) {
		if ( 'engine_compatibility' === $key && ! $include_compat ) {
			continue;
		}
		$value = get_post_meta( $product_id, '_' . $key, true );
		if ( '' === $value || null === $value ) {
			continue;
		}

		/*
		 * Friendly formatting for select/number values.
		 *
		 * The three numeric fields are wrapped in an already-translated format
		 * string, so they must not be sent through motordz_translate_meta()
		 * afterwards. Every other select stores a fixed English keyword
		 * ('Petrol', 'Brand New', 'Cast Iron', ...) that has to stay English in
		 * the database — queries and the condition CSS class map depend on it —
		 * so it is localized here, once, for display. Free-text fields
		 * (displacement, torque, engine code) are shop-owner input and are left
		 * untouched.
		 */
		if ( 'engine_warranty' === $key ) {
			$value = sprintf( __( '%s Months', 'motordz' ), $value );
		} elseif ( 'engine_hp' === $key ) {
			$value = sprintf( __( '%s HP', 'motordz' ), $value );
		} elseif ( 'engine_weight' === $key ) {
			$value = sprintf( __( '%s kg', 'motordz' ), $value );
		} elseif ( 'select' === $field['type'] && function_exists( 'motordz_translate_meta' ) ) {
			$value = motordz_translate_meta( $value );
		}

		$specs[ $key ] = array(
			'key'   => $key,
			'label' => $field['label'],
			'value' => $value,
			'icon'  => isset( $icons[ $key ] ) ? $icons[ $key ] : 'circle',
		);
	}

	return $specs;
}

/**
 * Get a single raw engine meta value.
 *
 * @param int    $product_id Product ID.
 * @param string $key        Field key (without leading underscore).
 * @return string
 */
function motordz_engine_meta( $product_id, $key ) {
	return get_post_meta( $product_id, '_' . $key, true );
}

/**
 * Return the compatibility list as an array of trimmed model names.
 *
 * @param int $product_id Product ID.
 * @return array
 */
function motordz_get_compatibility( $product_id ) {
	$raw = motordz_engine_meta( $product_id, 'engine_compatibility' );
	if ( empty( $raw ) ) {
		return array();
	}
	$parts = preg_split( '/[\n,]+/', $raw );
	$parts = array_filter( array_map( 'trim', $parts ) );
	return array_values( $parts );
}

/*
 * NOTE: motordz_condition_class() and motordz_translate_meta() previously lived
 * here. They moved to functions.php because this file is only loaded when
 * WooCommerce is active, while the shop filter widgets (which call
 * motordz_translate_meta) register unconditionally.
 */


