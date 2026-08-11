<?php
/**
 * MotorDZ Engine Filter Widgets.
 *
 * Five custom WP_Widget classes for the shop sidebar:
 *   1. MotorDZ_Brand_Filter      — product_brand taxonomy checkboxes
 *   2. MotorDZ_Fuel_Filter       — _engine_fuel_type meta checkboxes (Petrol/Diesel/Hybrid)
 *   3. MotorDZ_Price_Filter      — min/max price inputs in DZD
 *   4. MotorDZ_Condition_Filter  — _engine_condition meta checkboxes (Brand New/Rebuilt/Tested Used)
 *   5. MotorDZ_Warranty_Filter   — _engine_warranty meta checkboxes (6/12/18/24)
 *
 * All widgets filter the WooCommerce product loop via URL query parameters
 * and a pre_get_posts hook (see motordz_apply_engine_filters() below).
 *
 * @package MotorDZ
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Does a product category correspond to a given fuel type?
 *
 * Used only to pre-check the sidebar box on a fuel-named category archive; it
 * never narrows the query. Matching is loose on purpose — the categories in this
 * install are "Petrol Engines"/"petrol-engines", but a shop owner may rename or
 * re-slug them at any time, and an exact-slug table silently stops matching when
 * they do. Checking whether the fuel word appears in the slug or the name
 * survives "petrol", "petrol-engines" and "used-petrol-engines" alike.
 *
 * The name is checked too so translated category names still match: Polylang
 * serves the Arabic or French term on those archives, and its slug may carry no
 * Latin text at all.
 *
 * @param WP_Term $term Queried product category.
 * @param string  $fuel Fuel option, e.g. 'Petrol'.
 * @return bool
 */
function motordz_term_matches_fuel( $term, $fuel ) {
        $needle = strtolower( $fuel );

        if ( false !== strpos( strtolower( $term->slug ), $needle ) ) {
                return true;
        }

        if ( isset( $term->name ) && false !== stripos( $term->name, $needle ) ) {
                return true;
        }

        /*
         * Fall back to the localized label, so an Arabic or French category name
         * matches the English option value the checkbox submits.
         */
        if ( function_exists( 'motordz_translate_meta' ) && isset( $term->name ) ) {
                $localized = motordz_translate_meta( $fuel );
                if ( $localized !== $fuel && false !== stripos( $term->name, $localized ) ) {
                        return true;
                }
        }

        return false;
}

/**
 * The engine filter query parameters, in the order they appear in the sidebar.
 *
 * @return array
 */
function motordz_filter_param_keys() {
        return array( 'md_brand', 'md_fuel', 'md_price_min', 'md_price_max', 'md_condition', 'md_warranty' );
}

/**
 * Is any engine filter currently applied?
 *
 * @return bool
 */
function motordz_has_active_filters() {
        foreach ( motordz_filter_param_keys() as $key ) {
                if ( ! empty( $_GET[ $key ] ) ) { // phpcs:ignore
                        return true;
                }
        }

        return false;
}

/**
 * URL for the current archive with every filter parameter stripped.
 *
 * Deliberately keeps the visitor where they are instead of sending them to the
 * shop root: clearing filters on a category archive should leave them on that
 * category, and on a search results page it should keep the search term. Only
 * the filter parameters are dropped, so ordering and pagination context that
 * WooCommerce owns survives.
 *
 * @return string
 */
function motordz_clear_filters_url() {
        if ( function_exists( 'is_product_category' ) && is_product_category() ) {
                $base = get_term_link( get_queried_object() );
        } elseif ( function_exists( 'wc_get_page_id' ) ) {
                $base = get_permalink( wc_get_page_id( 'shop' ) );
        } else {
                $base = home_url( '/' );
        }

        if ( is_wp_error( $base ) || ! $base ) {
                $base = home_url( '/' );
        }

        // Carry over the search term so clearing filters does not also drop the query.
        if ( ! empty( $_GET['s'] ) ) { // phpcs:ignore
                $base = add_query_arg( 's', sanitize_text_field( wp_unslash( $_GET['s'] ) ), $base ); // phpcs:ignore
                if ( ! empty( $_GET['post_type'] ) ) { // phpcs:ignore
                        $base = add_query_arg( 'post_type', sanitize_key( wp_unslash( $_GET['post_type'] ) ), $base ); // phpcs:ignore
                }
        }

        return $base;
}

/* ============================================================
 * Base helper: render a checkbox filter list
 * ============================================================ */
function motordz_filter_checkbox( $name, $value, $label, $checked_vals ) {
        $checked = in_array( (string) $value, (array) $checked_vals, true ) ? ' checked' : '';
        echo '<label class="motordz-filter-label">';
        echo '<input type="checkbox" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $value ) . '"' . $checked . ' class="motordz-filter-checkbox" />';
        echo '<span>' . esc_html( $label ) . '</span>';
        echo '</label>';
}

/* ============================================================
 * Widget 1: Brand filter
 * ============================================================ */
class MotorDZ_Brand_Filter extends WP_Widget {

        public function __construct() {
                parent::__construct(
                        'motordz_brand_filter',
                        __( 'MotorDZ: Brand Filter', 'motordz' ),
                        array( 'description' => __( 'Filter engines by brand', 'motordz' ) )
                );
        }

        public function widget( $args, $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Brand', 'motordz' );
                $selected = isset( $_GET['md_brand'] ) ? array_map( 'sanitize_text_field', (array) $_GET['md_brand'] ) : array(); // phpcs:ignore

                $brands = get_terms( array(
                        'taxonomy'   => 'product_brand',
                        'hide_empty' => true,
                ) );

                if ( is_wp_error( $brands ) || empty( $brands ) ) {
                        return;
                }

                echo $args['before_widget']; // phpcs:ignore
                echo '<h4 class="widget-title">' . esc_html( $title ) . '</h4>';
                echo '<div class="motordz-filter-list">';
                foreach ( $brands as $brand ) {
                        motordz_filter_checkbox( 'md_brand', $brand->slug, $brand->name . ' (' . $brand->count . ')', $selected );
                }
                echo '</div>';
                echo $args['after_widget']; // phpcs:ignore
        }

        public function form( $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Brand', 'motordz' );
                echo '<p><label>' . esc_html__( 'Title:', 'motordz' ) . ' <input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" type="text" value="' . esc_attr( $title ) . '" /></label></p>';
        }

        public function update( $new, $old ) {
                return array( 'title' => sanitize_text_field( $new['title'] ) );
        }
}

/* ============================================================
 * Widget 2: Fuel type filter
 * ============================================================ */
class MotorDZ_Fuel_Filter extends WP_Widget {

        public function __construct() {
                parent::__construct(
                        'motordz_fuel_filter',
                        __( 'MotorDZ: Fuel Type Filter', 'motordz' ),
                        array( 'description' => __( 'Filter engines by fuel type', 'motordz' ) )
                );
        }

        public function widget( $args, $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Fuel Type', 'motordz' );
                $selected = isset( $_GET['md_fuel'] ) ? array_map( 'sanitize_text_field', (array) $_GET['md_fuel'] ) : array(); // phpcs:ignore

                $options = array( 'Petrol', 'Diesel', 'Hybrid' );

                /*
                 * On a fuel-named category archive, pre-check the matching box so the
                 * sidebar reflects the products actually being listed.
                 *
                 * This used to look for a term slugged plainly "petrol"/"diesel"/
                 * "hybrid". The real categories are "petrol-engines" and friends, so it
                 * never fired. Slugs are author-editable, so any fixed table would rot
                 * the same way — see motordz_term_matches_fuel().
                 */
                if ( function_exists( 'is_product_category' ) && is_product_category() ) {
                        $term = get_queried_object();
                        if ( $term && isset( $term->slug ) ) {
                                foreach ( $options as $opt ) {
                                        if ( motordz_term_matches_fuel( $term, $opt ) && ! in_array( $opt, $selected, true ) ) {
                                                $selected[] = $opt;
                                        }
                                }
                        }
                }

                echo $args['before_widget']; // phpcs:ignore
                echo '<h4 class="widget-title">' . esc_html( $title ) . '</h4>';
                echo '<div class="motordz-filter-list">';
                foreach ( $options as $opt ) {
                        // Value stays English (matched against the raw meta value); label is localized.
                        motordz_filter_checkbox( 'md_fuel', $opt, motordz_translate_meta( $opt ), $selected );
                }
                echo '</div>';
                echo $args['after_widget']; // phpcs:ignore
        }

        public function form( $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Fuel Type', 'motordz' );
                echo '<p><label>' . esc_html__( 'Title:', 'motordz' ) . ' <input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" type="text" value="' . esc_attr( $title ) . '" /></label></p>';
        }

        public function update( $new, $old ) {
                return array( 'title' => sanitize_text_field( $new['title'] ) );
        }
}

/* ============================================================
 * Widget 3: Price range filter
 * ============================================================ */
class MotorDZ_Price_Filter extends WP_Widget {

        public function __construct() {
                parent::__construct(
                        'motordz_price_filter',
                        __( 'MotorDZ: Price Filter', 'motordz' ),
                        array( 'description' => __( 'Filter engines by price range', 'motordz' ) )
                );
        }

        public function widget( $args, $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Price Range', 'motordz' );
                $min = isset( $_GET['md_price_min'] ) ? sanitize_text_field( $_GET['md_price_min'] ) : ''; // phpcs:ignore
                $max = isset( $_GET['md_price_max'] ) ? sanitize_text_field( $_GET['md_price_max'] ) : ''; // phpcs:ignore

                echo $args['before_widget']; // phpcs:ignore
                echo '<h4 class="widget-title">' . esc_html( $title ) . '</h4>';
                echo '<div class="motordz-price-filter">';
                echo '<input type="number" name="md_price_min" placeholder="' . esc_attr__( 'From', 'motordz' ) . '" value="' . esc_attr( $min ) . '" class="motordz-price-input" min="0" />';
                echo '<span class="motordz-price-sep">—</span>';
                echo '<input type="number" name="md_price_max" placeholder="' . esc_attr__( 'To', 'motordz' ) . '" value="' . esc_attr( $max ) . '" class="motordz-price-input" min="0" />';
                echo '<span class="motordz-price-unit">' . esc_html__( 'DZD', 'motordz' ) . '</span>';
                echo '</div>';
                echo $args['after_widget']; // phpcs:ignore
        }

        public function form( $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Price Range', 'motordz' );
                echo '<p><label>' . esc_html__( 'Title:', 'motordz' ) . ' <input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" type="text" value="' . esc_attr( $title ) . '" /></label></p>';
        }

        public function update( $new, $old ) {
                return array( 'title' => sanitize_text_field( $new['title'] ) );
        }
}

/* ============================================================
 * Widget 4: Engine condition filter
 * ============================================================ */
class MotorDZ_Condition_Filter extends WP_Widget {

        public function __construct() {
                parent::__construct(
                        'motordz_condition_filter',
                        __( 'MotorDZ: Engine Condition Filter', 'motordz' ),
                        array( 'description' => __( 'Filter engines by condition', 'motordz' ) )
                );
        }

        public function widget( $args, $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Engine Condition', 'motordz' );
                $selected = isset( $_GET['md_condition'] ) ? array_map( 'sanitize_text_field', (array) $_GET['md_condition'] ) : array(); // phpcs:ignore

                $options = array( 'Brand New', 'Rebuilt', 'Tested Used' );

                echo $args['before_widget']; // phpcs:ignore
                echo '<h4 class="widget-title">' . esc_html( $title ) . '</h4>';
                echo '<div class="motordz-filter-list">';
                foreach ( $options as $opt ) {
                        // Value stays English (matched against the raw meta value); label is localized.
                        motordz_filter_checkbox( 'md_condition', $opt, motordz_translate_meta( $opt ), $selected );
                }
                echo '</div>';
                echo $args['after_widget']; // phpcs:ignore
        }

        public function form( $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Engine Condition', 'motordz' );
                echo '<p><label>' . esc_html__( 'Title:', 'motordz' ) . ' <input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" type="text" value="' . esc_attr( $title ) . '" /></label></p>';
        }

        public function update( $new, $old ) {
                return array( 'title' => sanitize_text_field( $new['title'] ) );
        }
}

/* ============================================================
 * Widget 5: Warranty tier filter
 * ============================================================ */
class MotorDZ_Warranty_Filter extends WP_Widget {

        public function __construct() {
                parent::__construct(
                        'motordz_warranty_filter',
                        __( 'MotorDZ: Warranty Filter', 'motordz' ),
                        array( 'description' => __( 'Filter engines by warranty duration', 'motordz' ) )
                );
        }

        public function widget( $args, $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Warranty Period', 'motordz' );
                $selected = isset( $_GET['md_warranty'] ) ? array_map( 'sanitize_text_field', (array) $_GET['md_warranty'] ) : array(); // phpcs:ignore

                $tiers = array(
                        array( '6',  __( 'Basic — 6 Months', 'motordz' ) ),
                        array( '12', __( 'Standard — 12 Months', 'motordz' ) ),
                        array( '18', __( 'Excellent — 18 Months', 'motordz' ) ),
                        array( '24', __( 'Premium — 24 Months', 'motordz' ) ),
                );

                echo $args['before_widget']; // phpcs:ignore
                echo '<h4 class="widget-title">' . esc_html( $title ) . '</h4>';
                echo '<div class="motordz-filter-list">';
                foreach ( $tiers as $tier ) {
                        motordz_filter_checkbox( 'md_warranty', $tier[0], $tier[1], $selected );
                }
                echo '</div>';
                echo $args['after_widget']; // phpcs:ignore
        }

        public function form( $instance ) {
                $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Warranty Period', 'motordz' );
                echo '<p><label>' . esc_html__( 'Title:', 'motordz' ) . ' <input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" type="text" value="' . esc_attr( $title ) . '" /></label></p>';
        }

        public function update( $new, $old ) {
                return array( 'title' => sanitize_text_field( $new['title'] ) );
        }
}

/* ============================================================
 * Register widgets
 * ============================================================ */
function motordz_register_filter_widgets() {
        register_widget( 'MotorDZ_Brand_Filter' );
        register_widget( 'MotorDZ_Fuel_Filter' );
        register_widget( 'MotorDZ_Price_Filter' );
        register_widget( 'MotorDZ_Condition_Filter' );
        register_widget( 'MotorDZ_Warranty_Filter' );
}
add_action( 'widgets_init', 'motordz_register_filter_widgets' );

/* ============================================================
 * Apply filters to WooCommerce product query
 * Reads URL params and modifies the main WC loop via pre_get_posts.
 * ============================================================ */
function motordz_apply_engine_filters( $query ) {
        // Only modify the main query on shop/archive pages, not admin.
        if ( is_admin() || ! $query->is_main_query() ) {
                return;
        }
        if ( ! ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) ) {
                return;
        }

        $meta_query = $query->get( 'meta_query' );
        if ( ! is_array( $meta_query ) ) {
                $meta_query = array();
        }
        $tax_query = $query->get( 'tax_query' );
        if ( ! is_array( $tax_query ) ) {
                $tax_query = array();
        }

        // Brand filter (taxonomy).
        if ( ! empty( $_GET['md_brand'] ) ) { // phpcs:ignore
                $brands = array_filter( array_map( 'sanitize_title', (array) $_GET['md_brand'] ) ); // phpcs:ignore
                if ( ! empty( $brands ) ) {
                        $tax_query[] = array(
                                'taxonomy' => 'product_brand',
                                'field'    => 'slug',
                                'terms'    => $brands,
                                'operator' => 'IN',
                        );
                }
        }

        // Fuel type filter (post meta).
        if ( ! empty( $_GET['md_fuel'] ) ) { // phpcs:ignore
                $fuels = array_filter( array_map( 'sanitize_text_field', (array) $_GET['md_fuel'] ) ); // phpcs:ignore
                if ( ! empty( $fuels ) ) {
                        /*
                         * Meta only. This used to also AND a product_cat clause for slugs
                         * "petrol"/"diesel"/"hybrid", which no term in this install uses —
                         * the categories are "petrol-engines" etc. An IN clause with terms
                         * that resolve to nothing matches no posts, so selecting any fuel
                         * type emptied the shop even though the meta clause was correct.
                         *
                         * The category was redundant anyway: _engine_fuel_type is the field
                         * the meta box writes and the card reads, so it is the single source
                         * of truth. ANDing a category would additionally hide any product
                         * that has the right fuel meta but was filed under a different
                         * category, which is not what a "Fuel Type" checkbox promises.
                         */
                        $meta_query[] = array(
                                'key'     => '_engine_fuel_type',
                                'value'   => $fuels,
                                'compare' => 'IN',
                        );
                }
        }

        // Price range filter (WC _price meta).
        $has_min = isset( $_GET['md_price_min'] ) && '' !== $_GET['md_price_min'];
        $has_max = isset( $_GET['md_price_max'] ) && '' !== $_GET['md_price_max'];
        if ( $has_min || $has_max ) { // phpcs:ignore
                $min = $has_min ? absint( $_GET['md_price_min'] ) : 0; // phpcs:ignore
                $max = $has_max ? absint( $_GET['md_price_max'] ) : 999999999; // phpcs:ignore
                $meta_query[] = array(
                        'key'     => '_price',
                        'value'   => array( $min, $max ),
                        'type'    => 'NUMERIC',
                        'compare' => 'BETWEEN',
                );
        }

        // Condition filter (post meta).
        if ( ! empty( $_GET['md_condition'] ) ) { // phpcs:ignore
                $conditions = array_filter( array_map( 'sanitize_text_field', (array) $_GET['md_condition'] ) ); // phpcs:ignore
                if ( ! empty( $conditions ) ) {
                        $meta_query[] = array(
                                'key'     => '_engine_condition',
                                'value'   => $conditions,
                                'compare' => 'IN',
                        );
                }
        }

        // Warranty filter (post meta).
        if ( ! empty( $_GET['md_warranty'] ) ) { // phpcs:ignore
                $warranties = array_filter( array_map( 'absint', (array) $_GET['md_warranty'] ) ); // phpcs:ignore
                if ( ! empty( $warranties ) ) {
                        $meta_query[] = array(
                                'key'     => '_engine_warranty',
                                'value'   => $warranties,
                                'compare' => 'IN',
                        );
                }
        }

        if ( count( $meta_query ) > 0 ) {
                $meta_query['relation'] = 'AND';
                $query->set( 'meta_query', $meta_query );
        }
        if ( count( $tax_query ) > 0 ) {
                $tax_query['relation'] = 'AND';
                $query->set( 'tax_query', $tax_query );
        }
}
add_action( 'pre_get_posts', 'motordz_apply_engine_filters' );

/* ============================================================
 * Filter form wrapper + submit button
 * Renders the opening <form> before the first widget and closing
 * </form> + apply button after the last widget.
 * ============================================================ */
function motordz_filter_form_open( $index ) {
        if ( 'shop-sidebar' === $index && function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) {
                $form_action = ( function_exists( 'is_product_category' ) && is_product_category() ) ? get_term_link( get_queried_object() ) : get_permalink( wc_get_page_id( 'shop' ) );
                echo '<form class="motordz-filter-form" method="get" action="' . esc_url( $form_action ) . '">';
                if ( ! empty( $_GET['s'] ) ) {
                        echo '<input type="hidden" name="s" value="' . esc_attr( wp_unslash( $_GET['s'] ) ) . '">';
                }
                if ( ! empty( $_GET['post_type'] ) ) {
                        echo '<input type="hidden" name="post_type" value="' . esc_attr( wp_unslash( $_GET['post_type'] ) ) . '">';
                }
                if ( ! empty( $_GET['orderby'] ) ) {
                        echo '<input type="hidden" name="orderby" value="' . esc_attr( wp_unslash( $_GET['orderby'] ) ) . '">';
                }
        }
}
add_action( 'dynamic_sidebar_before', 'motordz_filter_form_open', 10, 1 );

function motordz_filter_form_close( $index ) {
        if ( 'shop-sidebar' === $index && function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) {
                echo '<div class="motordz-filter-actions">';
                echo '<button type="submit" class="btn-primary motordz-filter-apply">' . esc_html__( 'Apply Filters', 'motordz' ) . '</button>';
                echo '<a href="' . esc_url( motordz_clear_filters_url() ) . '" class="motordz-filter-reset">' . esc_html__( 'Reset Filters', 'motordz' ) . '</a>';
                echo '</div>';
                echo '</form>';
        }
}
add_action( 'dynamic_sidebar_after', 'motordz_filter_form_close', 10, 1 );

/**
 * Render the complete functional MotorDZ engine filter sidebar fallback.
 */
function motordz_render_shop_filters() {
        if ( ! function_exists( 'is_shop' ) || ! function_exists( 'wc_get_page_id' ) ) {
                return;
        }

        $shop_url    = get_permalink( wc_get_page_id( 'shop' ) );
        $form_action = ( function_exists( 'is_product_category' ) && is_product_category() ) ? get_term_link( get_queried_object() ) : $shop_url;

        echo '<form class="motordz-filter-form" method="get" action="' . esc_url( $form_action ) . '">';
        if ( ! empty( $_GET['s'] ) ) {
                echo '<input type="hidden" name="s" value="' . esc_attr( wp_unslash( $_GET['s'] ) ) . '">';
        }
        if ( ! empty( $_GET['post_type'] ) ) {
                echo '<input type="hidden" name="post_type" value="' . esc_attr( wp_unslash( $_GET['post_type'] ) ) . '">';
        }
        if ( ! empty( $_GET['orderby'] ) ) {
                echo '<input type="hidden" name="orderby" value="' . esc_attr( wp_unslash( $_GET['orderby'] ) ) . '">';
        }

        $widget_args = array(
                'before_widget' => '<div class="widget glass-panel">',
                'after_widget'  => '</div>',
                'before_title'  => '<h4 class="widget-title">',
                'after_title'   => '</h4>',
        );

        the_widget( 'MotorDZ_Brand_Filter', array( 'title' => __( 'Brand', 'motordz' ) ), $widget_args );
        the_widget( 'MotorDZ_Fuel_Filter', array( 'title' => __( 'Fuel Type', 'motordz' ) ), $widget_args );
        the_widget( 'MotorDZ_Price_Filter', array( 'title' => __( 'Price Range', 'motordz' ) ), $widget_args );
        the_widget( 'MotorDZ_Condition_Filter', array( 'title' => __( 'Engine Condition', 'motordz' ) ), $widget_args );
        the_widget( 'MotorDZ_Warranty_Filter', array( 'title' => __( 'Warranty Period', 'motordz' ) ), $widget_args );

        $has_active_filters = motordz_has_active_filters();

        echo '<div class="motordz-filter-actions">';
        echo '<button type="submit" class="btn-primary motordz-filter-apply">' . esc_html__( 'Apply Filters', 'motordz' ) . '</button>';
        /*
         * On a category archive the reset link points back at that category, so it
         * clears the filters without also throwing away the category the visitor
         * chose. It is therefore only worth showing when a filter is actually set.
         */
        if ( $has_active_filters ) {
                echo '<a href="' . esc_url( motordz_clear_filters_url() ) . '" class="motordz-filter-reset">' . esc_html__( 'Reset Filters', 'motordz' ) . '</a>';
        }
        echo '</div>';

        echo '</form>';
}
