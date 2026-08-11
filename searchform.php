<?php
/**
 * Custom search form with an engine-specific placeholder.
 *
 * @package MotorDZ
 */

$md_unique = wp_unique_id( 'motordz-search-' );
?>
<form role="search" method="get" class="motordz-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $md_unique ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search for engine', 'motordz' ); ?></label>
	<div class="search-form-field">
		<span class="search-form-icon"><?php echo motordz_icon( 'search' ); // phpcs:ignore ?></span>
		<input
			type="search"
			id="<?php echo esc_attr( $md_unique ); ?>"
			class="search-field search-form-input"
			placeholder="<?php esc_attr_e( 'Search engine: code, brand, or car model…', 'motordz' ); ?>"
			value="<?php echo get_search_query(); ?>"
			name="s"
		/>
		<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<input type="hidden" name="post_type" value="product" />
		<?php endif; ?>
		<button type="submit" class="btn-primary search-form-submit">
			<span><?php esc_html_e( 'Search', 'motordz' ); ?></span>
		</button>
	</div>
</form>
