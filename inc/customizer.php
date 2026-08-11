<?php
/**
 * MotorDZ Customizer.
 *
 * Registers all Customizer sections, settings and controls used across the
 * theme: hero copy & stats, contact details & social links, shipping info,
 * warranty text/tiers and legal page assignments.
 *
 * @package MotorDZ
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function motordz_customize_register( $wp_customize ) {

        $wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
        $wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

        /**
         * Small helper to add a setting + control pair.
         */
        $add = function ( $id, $args ) use ( $wp_customize ) {
                $defaults = array(
                        'default'   => '',
                        'sanitize'  => 'sanitize_text_field',
                        'transport' => 'refresh',
                        'label'     => '',
                        'section'   => '',
                        'type'      => 'text',
                        'desc'      => '',
                        'choices'   => array(),
                );
                $args = wp_parse_args( $args, $defaults );

                $wp_customize->add_setting(
                        $id,
                        array(
                                'default'           => $args['default'],
                                'sanitize_callback' => $args['sanitize'],
                                'transport'         => $args['transport'],
                        )
                );

                $control_args = array(
                        'label'       => $args['label'],
                        'section'     => $args['section'],
                        'type'        => $args['type'],
                        'description' => $args['desc'],
                );
                if ( ! empty( $args['choices'] ) ) {
                        $control_args['choices'] = $args['choices'];
                }

                if ( 'image' === $args['type'] ) {
                        $wp_customize->add_control(
                                new WP_Customize_Image_Control(
                                        $wp_customize,
                                        $id,
                                        array(
                                                'label'   => $args['label'],
                                                'section' => $args['section'],
                                        )
                                )
                        );
                } else {
                        $wp_customize->add_control( $id, $control_args );
                }
        };

        /* ----------------------------------------------------------
         * SECTION: THEME APPEARANCE
         * -------------------------------------------------------- */
        $wp_customize->add_section(
                'motordz_appearance',
                array(
                        'title'    => __( 'MotorDZ — Appearance', 'motordz' ),
                        'priority' => 25,
                )
        );

        $add(
                'motordz_default_theme',
                array(
                        'label'   => __( 'Default Theme', 'motordz' ),
                        'section' => 'motordz_appearance',
                        'type'    => 'radio',
                        'default' => 'dark',
                        'choices' => array(
                                'dark'  => __( 'Dark (Default)', 'motordz' ),
                                'light' => __( 'Light', 'motordz' ),
                        ),
                        'desc'    => __( 'Shown to new visitors before they make a selection. Can always be toggled using the sun/moon icon in top bar.', 'motordz' ),
                )
        );

        /* ----------------------------------------------------------
         * SECTION: HERO
         * -------------------------------------------------------- */
        $wp_customize->add_section(
                'motordz_hero',
                array(
                        'title'    => __( 'MotorDZ — Hero Banner', 'motordz' ),
                        'priority' => 30,
                )
        );

        $add(
                'hero_badge',
                array(
                        'label'   => __( 'Hero Badge', 'motordz' ),
                        'section' => 'motordz_hero',
                        'default' => 'Over 500 engines available for immediate delivery',
                )
        );
        $add(
                'hero_title',
                array(
                        'label'    => __( 'Hero Title', 'motordz' ),
                        'section'  => 'motordz_hero',
                        'type'     => 'textarea',
                        'sanitize' => 'motordz_sanitize_html',
                        'default'  => sprintf( '%1$s<br><span class="text-gradient-brand">%2$s</span>', __( 'Complete Engines', 'motordz' ), __( 'Ready to Mount', 'motordz' ) ),
                )
        );
        $add(
                'hero_subtitle',
                array(
                        'label'    => __( 'Hero Subtitle', 'motordz' ),
                        'section'  => 'motordz_hero',
                        'type'     => 'textarea',
                        'sanitize' => 'sanitize_textarea_field',
                        'default'  => 'Factory-grade complete engines — tested, compression-checked & guaranteed. From Renault to Peugeot, Hyundai to Volkswagen, covering over 200 car models.',
                )
        );
        $add(
                'stat_engines',
                array(
                        'label'   => __( 'Stat: Engines Available', 'motordz' ),
                        'section' => 'motordz_hero',
                        'default' => '+500',
                )
        );
        $add(
                'stat_models',
                array(
                        'label'   => __( 'Stat: Car Models', 'motordz' ),
                        'section' => 'motordz_hero',
                        'default' => '+200',
                )
        );
        $add(
                'stat_brands',
                array(
                        'label'   => __( 'Stat: Engine Brands', 'motordz' ),
                        'section' => 'motordz_hero',
                        'default' => '+35',
                )
        );
        $add(
                'stat_warranty',
                array(
                        'label'   => __( 'Stat: Warranty', 'motordz' ),
                        'section' => 'motordz_hero',
                        'default' => '24 Months',
                )
        );

        /* ----------------------------------------------------------
         * SECTION: CONTACT
         * -------------------------------------------------------- */
        $wp_customize->add_section(
                'motordz_contact',
                array(
                        'title'    => __( 'MotorDZ — Contact Details', 'motordz' ),
                        'priority' => 31,
                )
        );

        $add(
                'phone',
                array(
                        'label'   => __( 'Phone', 'motordz' ),
                        'section' => 'motordz_contact',
                        'default' => '+213 555 123 456',
                )
        );
        $add(
                'email',
                array(
                        'label'    => __( 'Email Address', 'motordz' ),
                        'section'  => 'motordz_contact',
                        'sanitize' => 'sanitize_email',
                        'default'  => 'contact@motordz.com',
                )
        );
        $add(
                'address',
                array(
                        'label'   => __( 'Address', 'motordz' ),
                        'section' => 'motordz_contact',
                        'default' => 'Didouche Mourad St, Algiers, Algeria',
                )
        );
        $add(
                'hours',
                array(
                        'label'   => __( 'Working Hours', 'motordz' ),
                        'section' => 'motordz_contact',
                        'default' => 'Everyday: 8:00 - 20:00',
                )
        );
        $add(
                'whatsapp',
                array(
                        'label'    => __( 'WhatsApp (URL)', 'motordz' ),
                        'section'  => 'motordz_contact',
                        'type'     => 'url',
                        'sanitize' => 'esc_url_raw',
                        'default'  => 'https://wa.me/213555123456',
                )
        );
        $add(
                'facebook',
                array(
                        'label'    => __( 'Facebook (URL)', 'motordz' ),
                        'section'  => 'motordz_contact',
                        'type'     => 'url',
                        'sanitize' => 'esc_url_raw',
                )
        );
        $add(
                'instagram',
                array(
                        'label'    => __( 'Instagram (URL)', 'motordz' ),
                        'section'  => 'motordz_contact',
                        'type'     => 'url',
                        'sanitize' => 'esc_url_raw',
                )
        );
        $add(
                'tiktok',
                array(
                        'label'    => __( 'TikTok (URL)', 'motordz' ),
                        'section'  => 'motordz_contact',
                        'type'     => 'url',
                        'sanitize' => 'esc_url_raw',
                )
        );
        $add(
                'youtube',
                array(
                        'label'    => __( 'YouTube (URL)', 'motordz' ),
                        'section'  => 'motordz_contact',
                        'type'     => 'url',
                        'sanitize' => 'esc_url_raw',
                )
        );
        $add(
                'contact_form_shortcode',
                array(
                        'label'   => __( 'CF7 Form Shortcode (leave empty for built-in form)', 'motordz' ),
                        'section' => 'motordz_contact',
                        'desc'    => __( 'Example: [contact-form-7 id="123" title="Engine Inquiry"]', 'motordz' ),
                )
        );

        /* ----------------------------------------------------------
         * SECTION: SHIPPING
         * -------------------------------------------------------- */
        $wp_customize->add_section(
                'motordz_shipping',
                array(
                        'title'    => __( 'MotorDZ — Shipping', 'motordz' ),
                        'priority' => 32,
                )
        );

        $add(
                'free_shipping_threshold',
                array(
                        'label'   => __( 'Free Shipping Threshold (DZD)', 'motordz' ),
                        'section' => 'motordz_shipping',
                        'default' => '200,000',
                )
        );
        $add(
                'shipping_note',
                array(
                        'label'    => __( 'Shipping Note', 'motordz' ),
                        'section'  => 'motordz_shipping',
                        'type'     => 'textarea',
                        'sanitize' => 'sanitize_textarea_field',
                        'default'  => 'Palletized shipping to all wilayas — delivery within 3 to 7 days',
                )
        );
        $add(
                'monthly_engines',
                array(
                        'label'   => __( 'Engines Shipped Monthly', 'motordz' ),
                        'section' => 'motordz_shipping',
                        'default' => '+120 Engines',
                )
        );
        $add(
                'shipping_image',
                array(
                        'label'    => __( 'Shipping Section Image', 'motordz' ),
                        'section'  => 'motordz_shipping',
                        'type'     => 'image',
                        'sanitize' => 'esc_url_raw',
                )
        );

        /* ----------------------------------------------------------
         * SECTION: WARRANTY
         * -------------------------------------------------------- */
        $wp_customize->add_section(
                'motordz_warranty',
                array(
                        'title'    => __( 'MotorDZ — Warranty', 'motordz' ),
                        'priority' => 33,
                )
        );

        $add(
                'warranty_text',
                array(
                        'label'    => __( 'Warranty Text', 'motordz' ),
                        'section'  => 'motordz_warranty',
                        'type'     => 'textarea',
                        'sanitize' => 'sanitize_textarea_field',
                        'default'  => 'All engines come with a written warranty covering manufacturing defects. Warranty does not cover damage caused by misuse or failure to perform oil changes on schedule.',
                )
        );
        $add(
                'warranty_tiers',
                array(
                        'label'    => __( 'Warranty Tiers', 'motordz' ),
                        'section'  => 'motordz_warranty',
                        'type'     => 'textarea',
                        'sanitize' => 'sanitize_textarea_field',
                        'desc'     => __( 'One tier per line formatted as: Months | Name | Description', 'motordz' ),
                        'default'  => "6 | Basic | Tested used engines with operational defect warranty\n12 | Standard | Rebuilt engines with OEM parts & full inspection\n18 | Excellent | Professionally remanufactured engines with extended coverage\n24 | Premium | Factory-fresh complete engines with maximum coverage",
                )
        );

        /* ----------------------------------------------------------
         * SECTION: PAGES
         * -------------------------------------------------------- */
        $wp_customize->add_section(
                'motordz_pages',
                array(
                        'title'    => __( 'MotorDZ — Legal Pages', 'motordz' ),
                        'priority' => 34,
                )
        );

        foreach ( array(
                'page_privacy'  => __( 'Privacy Policy Page', 'motordz' ),
                'page_terms'    => __( 'Terms & Conditions Page', 'motordz' ),
                'page_returns'  => __( 'Return Policy Page', 'motordz' ),
                'page_warranty' => __( 'Warranty Page', 'motordz' ),
        ) as $id => $label ) {
                $wp_customize->add_setting(
                        $id,
                        array(
                                'default'           => 0,
                                'sanitize_callback' => 'absint',
                        )
                );
                $wp_customize->add_control(
                        $id,
                        array(
                                'label'   => $label,
                                'section' => 'motordz_pages',
                                'type'    => 'dropdown-pages',
                        )
                );
        }
}
add_action( 'customize_register', 'motordz_customize_register' );

/**
 * Sanitize limited HTML (used for hero title which allows <br> and <span>).
 *
 * @param string $input Raw input.
 * @return string
 */
function motordz_sanitize_html( $input ) {
        return wp_kses(
                $input,
                array(
                        'br'   => array(),
                        'span' => array( 'class' => array() ),
                        'em'   => array(),
                        'strong' => array(),
                )
        );
}

/**
 * Convenience accessor for theme mods with sensible defaults.
 *
 * @param string $key     Setting id.
 * @param string $default Default value.
 * @return mixed
 */
function motordz_get( $key, $default = '' ) {
        $val = get_theme_mod( $key, $default );
        if ( function_exists( 'pll__' ) && is_string( $val ) && '' !== $val ) {
                $translated = pll__( $val );
                if ( ! empty( $translated ) ) {
                        return $translated;
                }
                if ( ! empty( $default ) && is_string( $default ) ) {
                        $def_translated = pll__( $default );
                        if ( ! empty( $def_translated ) ) {
                                return $def_translated;
                        }
                }
        }
        return $val;
}

/**
 * Parse the warranty tiers textarea into structured rows.
 *
 * @return array Array of [ 'months', 'name', 'desc' ].
 */
function motordz_get_warranty_tiers() {
        /*
         * The fallback is assembled from individually translatable pieces so the
         * default tiers render in the active language when the shop owner has not
         * overridden them in the Customizer. Translating the whole pipe-delimited
         * block as one string would let a translator break the "months | name |
         * desc" structure the parser below depends on.
         */
        $defaults = array(
                array( '6', __( 'Basic', 'motordz' ), __( 'Tested used engines with operational defect warranty', 'motordz' ) ),
                array( '12', __( 'Standard', 'motordz' ), __( 'Rebuilt engines with OEM parts & full inspection', 'motordz' ) ),
                array( '18', __( 'Excellent', 'motordz' ), __( 'Professionally remanufactured engines with extended coverage', 'motordz' ) ),
                array( '24', __( 'Premium', 'motordz' ), __( 'Factory-fresh complete engines with maximum coverage', 'motordz' ) ),
        );

        $default_lines = array();
        foreach ( $defaults as $row ) {
                $default_lines[] = implode( ' | ', $row );
        }

        $raw = motordz_get( 'warranty_tiers', implode( "\n", $default_lines ) );

        $tiers = array();
        foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
                $line = trim( $line );
                if ( '' === $line ) {
                        continue;
                }
                $parts = array_map( 'trim', explode( '|', $line ) );
                $tiers[] = array(
                        'months' => isset( $parts[0] ) ? $parts[0] : '',
                        'name'   => isset( $parts[1] ) ? $parts[1] : '',
                        'desc'   => isset( $parts[2] ) ? $parts[2] : '',
                );
        }
        return $tiers;
}

/**
 * Live-preview JS for the Customizer.
 */
function motordz_customize_preview_js() {
        wp_enqueue_script(
                'motordz-customizer-preview',
                MOTORDZ_URI . '/js/customizer.js',
                array( 'customize-preview', 'jquery' ),
                MOTORDZ_VERSION,
                true
        );
}
add_action( 'customize_preview_init', 'motordz_customize_preview_js' );
