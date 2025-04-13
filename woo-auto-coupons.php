<?php
/**
 * Plugin Name:          Woo Auto Coupons
 * Description:          Apply WooCommerce coupons automatically when the cart meets the coupon's own rules.
 * Version:              1.1.0
 * Requires at least:    6.0
 * Requires PHP:         7.4
 * WC requires at least: 7.0
 * Author:               Kazim Ali
 * License:              GPL-2.0-or-later
 * Text Domain:          woo-auto-coupons
 */

defined( 'ABSPATH' ) || exit;

define( 'WAC_VERSION', '1.1.0' );
define( 'WAC_META', '_wac_auto_apply' );

add_action( 'plugins_loaded', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	require_once __DIR__ . '/includes/coupon-fields.php';
	require_once __DIR__ . '/includes/class-auto-apply.php';
	WAC_Auto_Apply::init();
} );

add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );

/**
 * Codes of all published coupons marked for auto-apply (cached).
 */
function wac_auto_codes() {
	$codes = get_transient( 'wac_codes' );
	if ( false === $codes ) {
		$ids   = get_posts( array(
			'post_type'      => 'shop_coupon',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'meta_key'       => WAC_META, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 'yes',    // phpcs:ignore WordPress.DB.SlowDBQuery
		) );
		$codes = array_map( 'wc_get_coupon_code_by_id', $ids );
		set_transient( 'wac_codes', $codes, HOUR_IN_SECONDS );
	}
	return array_filter( (array) $codes );
}

add_action( 'save_post_shop_coupon', function () {
	delete_transient( 'wac_codes' );
} );
