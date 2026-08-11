<?php
/**
 * The template for the single engine product detail layout — Two-Card (Proposal D).
 *
 * Two separate cards stacked vertically:
 * 1. Gallery card: badge cluster + large main image + thumbnail row
 * 2. Info card: title, compatibility, price+savings, trust strip, add-to-cart+WhatsApp,
 *    payment methods, quick specs 2x2, tabs (specs/compat/desc/reviews), related products
 *
 * @package MotorDZ
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) ) {
        return;
}

$pid       = $product->get_id();
$condition = function_exists( 'motordz_engine_meta' ) ? motordz_engine_meta( $pid, 'engine_condition' ) : '';
$warranty  = function_exists( 'motordz_engine_meta' ) ? motordz_engine_meta( $pid, 'engine_warranty' ) : '';
$specs     = function_exists( 'motordz_get_engine_specs' ) ? motordz_get_engine_specs( $pid ) : array();
$compat    = function_exists( 'motordz_get_compatibility' ) ? motordz_get_compatibility( $pid ) : array();

unset( $specs['engine_compatibility'] );

// Warranty tier label.
$md_warranty_tier = '';
if ( $warranty ) {
        if ( $warranty >= 24 ) { $md_warranty_tier = _x( 'Premium', 'Warranty Tier', 'motordz' ); }
        elseif ( $warranty >= 18 ) { $md_warranty_tier = _x( 'Excellent', 'Warranty Tier', 'motordz' ); }
        elseif ( $warranty >= 12 ) { $md_warranty_tier = _x( 'Standard', 'Warranty Tier', 'motordz' ); }
        else { $md_warranty_tier = _x( 'Basic', 'Warranty Tier', 'motordz' ); }
}

$md_review_count   = $product->get_review_count();
$md_reviews_enabled = ( comments_open() || $md_review_count > 0 );

// WhatsApp URL with pre-filled message.
$md_whatsapp_url  = motordz_get( 'whatsapp', 'https://wa.me/213555123456' );
$md_whatsapp_link = '';
if ( ! empty( $md_whatsapp_url ) ) {
        $md_wa_msg = sprintf(
                __( 'Hello, I am interested in %1$s priced at %2$s', 'motordz' ),
                get_the_title(),
                wp_strip_all_tags( $product->get_price_html() )
        );
        $md_whatsapp_link = esc_url( add_query_arg( 'text', rawurlencode( $md_wa_msg ), $md_whatsapp_url ) );
}

// Savings amount.
$md_savings_html = '';
if ( $product->is_on_sale() && $product->get_regular_price() && $product->get_sale_price() ) {
        $md_savings = (float) $product->get_regular_price() - (float) $product->get_sale_price();
        if ( $md_savings > 0 ) {
                $md_savings_html = wc_price( $md_savings );
        }
}

// Shipping estimate.
$md_shipping_note     = motordz_get( 'shipping_note', __( 'Palletized shipping to all wilayas — delivery within 3 to 7 days', 'motordz' ) );
$md_shipping_estimate = __( 'Delivery 3-7 days', 'motordz' );

// Compatibility short list.
$md_compat_short = '';
if ( ! empty( $compat ) ) {
        $md_compat_short = implode( ' · ', array_slice( $compat, 0, 6 ) );
}

// Remove WC default hooks we handle manually.
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'engine-single', $product ); ?>>

        <?php /* Breadcrumb (above both cards) */ ?>
        <nav class="engine-breadcrumb">
                <?php woocommerce_breadcrumb(); ?>
        </nav>

        <?php /* ===== CARD 1: Gallery ===== */ ?>
        <div class="engine-gallery-card">
                <?php /* Badge cluster overlaid on top of the gallery */ ?>
                <div class="engine-badge-cluster">
                        <?php if ( $product->is_on_sale() ) : ?>
                                <span class="badge-cluster-item badge-sale"><?php esc_html_e( 'Sale', 'motordz' ); ?></span>
                        <?php endif; ?>
                        <?php if ( $condition ) : ?>
                                <span class="badge-cluster-item <?php echo esc_attr( motordz_condition_class( $condition ) ); ?>"><?php echo esc_html( function_exists( 'motordz_translate_meta' ) ? motordz_translate_meta( $condition ) : $condition ); ?></span>
                        <?php endif; ?>
                        <?php if ( $product->is_in_stock() ) : ?>
                                <span class="badge-cluster-item badge-in-stock"><?php echo motordz_icon( 'check' ); // phpcs:ignore ?> <?php esc_html_e( 'Instant Shipping', 'motordz' ); ?></span>
                        <?php else : ?>
                                <span class="badge-cluster-item badge-out-stock"><?php esc_html_e( 'Out of Stock', 'motordz' ); ?></span>
                        <?php endif; ?>
                </div>

                		<?php
		$main_image_id  = $product->get_image_id();
		$attachment_ids = $product->get_gallery_image_ids();

		$gallery_images = array();
		if ( $main_image_id ) {
			$gallery_images[] = array(
				'full'  => wp_get_attachment_image_url( $main_image_id, 'full' ),
				'card'  => wp_get_attachment_image_url( $main_image_id, 'large' ),
				'thumb' => wp_get_attachment_image_url( $main_image_id, 'thumbnail' ),
				'alt'   => get_post_meta( $main_image_id, '_wp_attachment_image_alt', true ) ?: get_the_title(),
			);
		}

		if ( ! empty( $attachment_ids ) ) {
			foreach ( $attachment_ids as $attachment_id ) {
				$full_src  = wp_get_attachment_image_url( $attachment_id, 'full' );
				$card_src  = wp_get_attachment_image_url( $attachment_id, 'large' );
				$thumb_src = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
				if ( $card_src ) {
					$gallery_images[] = array(
						'full'  => $full_src,
						'card'  => $card_src,
						'thumb' => $thumb_src,
						'alt'   => get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ?: get_the_title(),
					);
				}
			}
		}

		if ( empty( $gallery_images ) ) {
			$placeholder = wc_placeholder_img_src( 'large' );
			$gallery_images[] = array(
				'full'  => $placeholder,
				'card'  => $placeholder,
				'thumb' => $placeholder,
				'alt'   => get_the_title(),
			);
		}
		?>

		<div class="motordz-custom-gallery" id="motordz-custom-gallery" data-images="<?php echo esc_attr( wp_json_encode( $gallery_images ) ); ?>">
			<div class="motordz-gallery-viewport">
				<img id="motordz-main-gallery-img" src="<?php echo esc_url( $gallery_images[0]['card'] ); ?>" alt="<?php echo esc_attr( $gallery_images[0]['alt'] ); ?>" data-full="<?php echo esc_url( $gallery_images[0]['full'] ); ?>" />
				
				<?php if ( count( $gallery_images ) > 1 ) : ?>
					<button type="button" class="gallery-side-hotspot nav-prev" id="motordz-gallery-prev" aria-label="<?php esc_attr_e( 'Previous Image', 'motordz' ); ?>">
						<span class="hotspot-icon"><?php echo motordz_icon( 'chevron-left' ); // phpcs:ignore ?></span>
					</button>
					<button type="button" class="gallery-side-hotspot nav-next" id="motordz-gallery-next" aria-label="<?php esc_attr_e( 'Next Image', 'motordz' ); ?>">
						<span class="hotspot-icon"><?php echo motordz_icon( 'chevron-right' ); // phpcs:ignore ?></span>
					</button>
				<?php endif; ?>

				<button type="button" class="gallery-zoom-btn" id="motordz-gallery-zoom" aria-label="<?php esc_attr_e( 'Zoom Image', 'motordz' ); ?>">
					<?php echo motordz_icon( 'maximize-2' ); // phpcs:ignore ?>
				</button>
			</div>

			<?php if ( count( $gallery_images ) > 1 ) : ?>
				<div class="motordz-gallery-thumbs">
					<?php foreach ( $gallery_images as $idx => $img ) : ?>
						<button type="button" class="gallery-thumb-item<?php echo 0 === $idx ? ' active' : ''; ?>" data-index="<?php echo esc_attr( $idx ); ?>">
							<img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>" loading="lazy" />
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
        </div>

        <?php /* ===== CARD 2: Info ===== */ ?>
        <div class="engine-info-card">

                <?php /* Title */ ?>
                <h1 class="engine-single-title"><?php the_title(); ?></h1>

                <?php /* Compatibility subtitle */ ?>
                <?php if ( $md_compat_short ) : ?>
                        <div class="engine-single-compat"><?php echo esc_html( $md_compat_short ); ?></div>
                <?php endif; ?>

                <?php /* Price + savings */ ?>
                <div class="engine-single-price-row">
                        <span class="engine-single-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
                </div>
                <?php if ( ! empty( $md_savings_html ) ) : ?>
                        <div class="engine-savings-line">
                                <?php echo motordz_icon( 'tag' ); // phpcs:ignore ?>
                                <?php echo sprintf( esc_html__( 'Saved %s', 'motordz' ), wp_kses_post( $md_savings_html ) ); ?>
                        </div>
                <?php endif; ?>

                <?php /* Trust strip */ ?>
                <div class="engine-trust-strip">
                        <?php if ( $warranty ) : ?>
                                <span class="trust-strip-item">
                                        <?php echo motordz_icon( 'shield-check' ); // phpcs:ignore ?>
                                        <?php echo esc_html( sprintf( __( 'Warranty %s Months', 'motordz' ), $warranty ) ); ?>
                                </span>
                        <?php endif; ?>
                        <span class="trust-strip-item">
                                <?php echo motordz_icon( 'truck' ); // phpcs:ignore ?>
                                <?php echo esc_html( $md_shipping_estimate ); ?>
                        </span>
                        <span class="trust-strip-item">
                                <?php echo motordz_icon( 'banknote' ); // phpcs:ignore ?>
                                <?php esc_html_e( 'Cash on Delivery', 'motordz' ); ?>
                        </span>
                </div>

                <?php /* Add to Cart + WhatsApp */ ?>
                <div class="engine-buy-row">
                        <?php woocommerce_template_single_add_to_cart(); ?>
                        <?php if ( ! empty( $md_whatsapp_link ) ) : ?>
                                <a href="<?php echo esc_url( $md_whatsapp_link ); ?>"
                                        class="engine-whatsapp-btn"
                                        target="_blank"
                                        rel="noopener"
                                        aria-label="<?php esc_attr_e( 'Contact via WhatsApp', 'motordz' ); ?>"
                                        title="<?php esc_attr_e( 'Contact via WhatsApp', 'motordz' ); ?>">
                                        <?php echo motordz_icon( 'message-circle' ); // phpcs:ignore ?>
                                </a>
                        <?php endif; ?>
                </div>

                <?php /* Payment methods */ ?>
                <div class="engine-payment-methods">
                        <span class="engine-payment-label"><?php esc_html_e( 'Payment Methods:', 'motordz' ); ?></span>
                        <span class="engine-payment-chip"><?php echo motordz_icon( 'banknote' ); // phpcs:ignore ?> <?php esc_html_e( 'Cash on Delivery', 'motordz' ); ?></span>
                        <span class="engine-payment-chip"><?php echo motordz_icon( 'credit-card' ); // phpcs:ignore ?> <?php esc_html_e( 'CIB / Edahabia', 'motordz' ); ?></span>
                        <span class="engine-payment-chip"><?php echo motordz_icon( 'building-2' ); // phpcs:ignore ?> <?php esc_html_e( 'Bank Transfer', 'motordz' ); ?></span>
                </div>

                <?php /* Quick specs 2x2 */ ?>
                <?php
                if ( ! empty( $specs ) ) :
                        $quick_keys = array( 'engine_displacement', 'engine_hp', 'engine_fuel_type', 'engine_condition' );
                        $quick_specs = array();
                        foreach ( $quick_keys as $qk ) {
                                if ( isset( $specs[ $qk ] ) ) {
                                        $quick_specs[] = $specs[ $qk ];
                                }
                        }
                        if ( ! empty( $quick_specs ) ) :
                                ?>
                                <div class="engine-quick-specs">
                                        <?php foreach ( $quick_specs as $spec ) : ?>
                                                <div class="quick-spec-item">
                                                        <span class="quick-spec-icon"><?php echo motordz_icon( $spec['icon'] ); // phpcs:ignore ?></span>
                                                        <span>
                                                                <span class="quick-spec-label"><?php echo esc_html( $spec['label'] ); ?></span>
                                                                <span class="quick-spec-value"><?php echo esc_html( $spec['value'] ); ?></span>
                                                        </span>
                                                </div>
                                        <?php endforeach; ?>
                                </div>
                        <?php endif; ?>
                <?php endif; ?>

                <?php /* ===== Tabs ===== */ ?>
                <div class="engine-detail">
                        <div class="engine-tabs" role="tablist">
                                <button class="engine-tab active" data-tab="specs" role="tab" aria-selected="true"><?php echo motordz_icon( 'list' ); // phpcs:ignore ?> <?php esc_html_e( 'Full Specifications', 'motordz' ); ?></button>
                                <button class="engine-tab" data-tab="compat" role="tab" aria-selected="false"><?php echo motordz_icon( 'car' ); // phpcs:ignore ?> <?php esc_html_e( 'Compatibility', 'motordz' ); ?></button>
                                <button class="engine-tab" data-tab="desc" role="tab" aria-selected="false"><?php echo motordz_icon( 'file-text' ); // phpcs:ignore ?> <?php esc_html_e( 'Description & Shipping', 'motordz' ); ?></button>
                                <?php if ( $md_reviews_enabled ) : ?>
                                        <button class="engine-tab" data-tab="reviews" role="tab" aria-selected="false"><?php echo motordz_icon( 'message-square' ); // phpcs:ignore ?> <?php esc_html_e( 'Reviews', 'motordz' ); ?> (<?php echo esc_html( $md_review_count ); ?>)</button>
                                <?php endif; ?>
                        </div>

                        <div class="engine-tab-panel active" data-panel="specs">
                                <?php if ( ! empty( $specs ) ) : ?>
                                        <table class="engine-spec-table">
                                                <tbody>
                                                        <?php foreach ( $specs as $spec ) : ?>
                                                                <tr>
                                                                        <th><?php echo esc_html( $spec['label'] ); ?></th>
                                                                        <td><span class="hl"><?php echo esc_html( $spec['value'] ); ?></span></td>
                                                                </tr>
                                                        <?php endforeach; ?>
                                                </tbody>
                                        </table>
                                <?php else : ?>
                                        <p class="section-subtitle"><?php esc_html_e( 'Detailed specifications have not been added for this engine yet. Contact us to receive the complete spec sheet.', 'motordz' ); ?></p>
                                <?php endif; ?>
                        </div>

                        <div class="engine-tab-panel" data-panel="compat">
                                <?php if ( ! empty( $compat ) ) : ?>
                                        <p class="compat-intro"><?php esc_html_e( 'This complete engine fits the following car models:', 'motordz' ); ?></p>
                                        <div class="compat-list">
                                                <?php foreach ( $compat as $model ) : ?>
                                                        <span class="compat-chip"><?php echo motordz_icon( 'car' ); // phpcs:ignore ?> <?php echo esc_html( $model ); ?></span>
                                                <?php endforeach; ?>
                                        </div>
                                        <p class="compat-vin-hint"><?php echo motordz_icon( 'info' ); // phpcs:ignore ?> <?php esc_html_e( 'Not sure about compatibility? Send us your VIN (chassis number) and we will verify before you buy.', 'motordz' ); ?></p>
                                <?php else : ?>
                                        <p class="section-subtitle"><?php esc_html_e( 'Contact us with your car model to confirm compatibility for this engine.', 'motordz' ); ?></p>
                                <?php endif; ?>
                        </div>

                        <div class="engine-tab-panel" data-panel="desc">
                                <div class="entry-content">
                                        <?php the_content(); ?>
                                </div>
                                <div class="glass-panel engine-shipping-note">
                                        <h4 class="font-display"><?php echo motordz_icon( 'truck' ); // phpcs:ignore ?> <?php esc_html_e( 'Shipping & Packaging', 'motordz' ); ?></h4>
                                        <p><?php echo esc_html( $md_shipping_note ); ?></p>
                                </div>
                        </div>

                        <?php if ( $md_reviews_enabled ) : ?>
                                <div class="engine-tab-panel" data-panel="reviews">
                                        <?php
                                        if ( comments_open() || $md_review_count > 0 ) {
                                                comments_template();
                                        }
                                        ?>
                                </div>
                        <?php endif; ?>
                </div>

        </div>

        <?php
        /* Related products */
        do_action( 'woocommerce_after_single_product_summary' );
        ?>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
