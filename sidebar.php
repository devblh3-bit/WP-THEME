<?php
/**
 * The sidebar containing the shop widget area.
 *
 * Renders engine filter widgets on shop/catalog pages.
 *
 * @package MotorDZ
 */

$sidebars_widgets = wp_get_sidebars_widgets();
$has_custom_filters = false;

if ( isset( $sidebars_widgets['shop-sidebar'] ) && is_array( $sidebars_widgets['shop-sidebar'] ) ) {
	foreach ( $sidebars_widgets['shop-sidebar'] as $widget_id ) {
		if ( strpos( $widget_id, 'motordz_' ) !== false || strpos( $widget_id, 'woocommerce_' ) !== false ) {
			$has_custom_filters = true;
			break;
		}
	}
}
?>

<aside class="md-sidebar" aria-label="<?php esc_attr_e( 'Engine Filters', 'motordz' ); ?>">
	<div class="md-sidebar-header">
		<span class="md-sidebar-title"><?php esc_html_e( 'Engine Filters', 'motordz' ); ?></span>
		<button type="button" id="motordz-close-filters" class="md-sidebar-close" aria-label="<?php esc_attr_e( 'Close', 'motordz' ); ?>">✕</button>
	</div>
	<?php
	if ( $has_custom_filters && is_active_sidebar( 'shop-sidebar' ) ) {
		dynamic_sidebar( 'shop-sidebar' );
	} elseif ( function_exists( 'motordz_render_shop_filters' ) ) {
		motordz_render_shop_filters();
	}
	?>
</aside>
<div id="md-filter-overlay" class="md-filter-overlay"></div>
