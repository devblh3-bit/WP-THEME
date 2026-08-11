<?php
/**
 * The template for displaying engine product content within loops.
 *
 * Renders a MotorDZ engine card with condition badge, warranty badge, brand,
 * title, spec pills (displacement / HP / fuel), compatibility line, price and an
 * AJAX add-to-cart button. Overrides woocommerce/content-product.php.
 *
 * @package MotorDZ
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
        return;
}

$pid = $product->get_id();

// Pull engine meta (helpers live in inc/engine-meta-box.php).
$displacement = function_exists( 'motordz_engine_meta' ) ? motordz_engine_meta( $pid, 'engine_displacement' ) : '';
$hp           = function_exists( 'motordz_engine_meta' ) ? motordz_engine_meta( $pid, 'engine_hp' ) : '';
$fuel         = function_exists( 'motordz_engine_meta' ) ? motordz_engine_meta( $pid, 'engine_fuel_type' ) : '';
$code         = function_exists( 'motordz_engine_meta' ) ? motordz_engine_meta( $pid, 'engine_code' ) : '';
$condition    = function_exists( 'motordz_engine_meta' ) ? motordz_engine_meta( $pid, 'engine_condition' ) : '';
$warranty     = function_exists( 'motordz_engine_meta' ) ? motordz_engine_meta( $pid, 'engine_warranty' ) : '';
$compat       = function_exists( 'motordz_get_compatibility' ) ? motordz_get_compatibility( $pid ) : array();

// Brand: first product_brand term if present, else the engine code, else nothing.
$brand = '';
$brand_terms = get_the_terms( $pid, 'product_brand' );
if ( $brand_terms && ! is_wp_error( $brand_terms ) ) {
        $brand = $brand_terms[0]->name;
} elseif ( $code ) {
        $brand = $code;
}

/*
 * Discount percentage, shown as a chip beside the condition badge. Computed from
 * the regular/sale pair rather than is_on_sale() alone so a "sale" price that is
 * equal to or above the regular price (a data slip) produces no chip. Numeric so
 * it needs no translation; wrapped in <bdi> so the sign stays on the correct side
 * of the digits in the RTL layout.
 */
$discount = 0;
if ( $product->is_on_sale() ) {
        $regular = (float) $product->get_regular_price();
        $sale    = (float) $product->get_price();
        if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
                $discount = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
        }
}
?>

<li <?php wc_product_class( 'engine-card card-shine', $product ); ?>>

        <div class="engine-card-media">
                <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
                        <?php
                        if ( has_post_thumbnail() ) {
                                echo wp_kses_post( $product->get_image( 'engine-card' ) );
                        } else {
                                echo '<img src="' . esc_url( MOTORDZ_URI . '/assets/placeholder-engine.svg' ) . '" alt="' . esc_attr__( 'Engine Image', 'motordz' ) . '" loading="lazy" />';
                        }
                        ?>
                </a>

                <div class="engine-card-flags">
                        <?php if ( $condition ) : ?>
                                <span class="engine-card-condition <?php echo esc_attr( motordz_condition_class( $condition ) ); ?>"><?php echo esc_html( function_exists( 'motordz_translate_meta' ) ? motordz_translate_meta( $condition ) : $condition ); ?></span>
                        <?php elseif ( $product->is_on_sale() ) : ?>
                                <span class="engine-card-condition engine-condition-new"><?php esc_html_e( 'Sale', 'motordz' ); ?></span>
                        <?php endif; ?>

                        <?php if ( $discount > 0 ) : ?>
                                <span class="engine-card-discount"><bdi>-<?php echo esc_html( $discount ); ?>%</bdi></span>
                        <?php endif; ?>

                        <?php if ( ! $product->is_in_stock() ) : ?>
                                <span class="engine-card-stock engine-stock-out"><?php esc_html_e( 'Out of Stock', 'motordz' ); ?></span>
                        <?php elseif ( $product->is_on_backorder() ) : ?>
                                <span class="engine-card-stock engine-stock-backorder"><?php esc_html_e( 'On Backorder', 'motordz' ); ?></span>
                        <?php endif; ?>
                </div>

                <?php if ( $warranty ) : ?>
                        <?php
                        // Feature #8: Warranty tier label.
                        $md_warranty_tier = '';
                        if ( $warranty >= 24 ) { $md_warranty_tier = _x( 'Premium', 'Warranty Tier', 'motordz' ); }
                        elseif ( $warranty >= 18 ) { $md_warranty_tier = _x( 'Excellent', 'Warranty Tier', 'motordz' ); }
                        elseif ( $warranty >= 12 ) { $md_warranty_tier = _x( 'Standard', 'Warranty Tier', 'motordz' ); }
                        else { $md_warranty_tier = _x( 'Basic', 'Warranty Tier', 'motordz' ); }
                        ?>
                        <span class="engine-card-warranty warranty-badge"><?php echo motordz_icon( 'shield-check' ); // phpcs:ignore ?> <?php echo esc_html( sprintf( __( '%s Months Warranty — %s', 'motordz' ), $warranty, $md_warranty_tier ) ); ?></span>
                <?php endif; ?>

                <button type="button" class="engine-card-fav" aria-label="<?php esc_attr_e( 'Add to Favorites', 'motordz' ); ?>"><?php echo motordz_icon( 'heart' ); // phpcs:ignore ?></button>
        </div>

        <div class="engine-card-body">
                <?php if ( $brand ) : ?>
                        <div class="engine-card-brand"><?php echo esc_html( $brand ); ?></div>
                <?php endif; ?>

                <h3 class="engine-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

                <?php if ( $displacement || $hp || $fuel ) : ?>
                        <div class="engine-spec-pills">
                                <?php if ( $displacement ) : ?>
                                        <span class="spec-pill"><?php echo motordz_icon( 'gauge' ); // phpcs:ignore ?> <?php echo esc_html( $displacement ); ?></span>
                                <?php endif; ?>
                                <?php if ( $hp ) : ?>
                                        <span class="spec-pill"><?php echo motordz_icon( 'zap' ); // phpcs:ignore ?> <?php echo esc_html( sprintf( __( '%s HP', 'motordz' ), $hp ) ); ?></span>
                                <?php endif; ?>
                                <?php if ( $fuel ) : ?>
                                        <span class="spec-pill"><?php echo motordz_icon( 'fuel' ); // phpcs:ignore ?> <?php echo esc_html( function_exists( 'motordz_translate_meta' ) ? motordz_translate_meta( $fuel ) : $fuel ); ?></span>
                                <?php endif; ?>
                        </div>
                <?php endif; ?>

                <?php if ( ! empty( $compat ) ) : ?>
                        <?php $compat_slice = array_slice( $compat, 0, 3 ); $has_more = count( $compat ) > 3; ?>
                        <div class="engine-card-compat"><strong><?php esc_html_e( 'Fits:', 'motordz' ); ?></strong> <?php echo esc_html( implode( ', ', $compat_slice ) . ( $has_more ? '...' : '' ) ); ?></div>
                <?php else : ?>
                        <div class="engine-card-compat engine-card-compat-empty"><strong><?php esc_html_e( 'Fits:', 'motordz' ); ?></strong> <?php esc_html_e( 'Contact us to confirm compatibility', 'motordz' ); ?></div>
                <?php endif; ?>

                <div class="engine-card-footer">
                        <div class="engine-card-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

                        <?php if ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) : ?>
                                <a href="<?php echo esc_url( '?add-to-cart=' . $pid ); ?>"
                                        class="engine-add-btn motordz-add-to-cart"
                                        data-product-id="<?php echo esc_attr( $pid ); ?>"
                                        rel="nofollow">
                                        <?php echo motordz_icon( 'shopping-cart' ); // phpcs:ignore ?>
                                        <span><?php esc_html_e( 'Add to Cart', 'motordz' ); ?></span>
                                </a>
                        <?php else : ?>
                                <a href="<?php the_permalink(); ?>" class="engine-add-btn">
                                        <?php echo motordz_icon( 'eye' ); // phpcs:ignore ?>
                                        <span><?php esc_html_e( 'View Details', 'motordz' ); ?></span>
                                </a>
                        <?php endif; ?>
                </div>
        </div>
</li>
