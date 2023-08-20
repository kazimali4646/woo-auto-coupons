<?php
/**
 * "Apply automatically" checkbox and message on the coupon edit screen.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'woocommerce_coupon_options', function ( $coupon_id ) {
	woocommerce_wp_checkbox( array(
		'id'          => WAC_META,
		'label'       => __( 'Apply automatically', 'woo-auto-coupons' ),
		'description' => __( 'Add this coupon to the cart as soon as its usage restrictions are met (minimum spend, products, categories, email…).', 'woo-auto-coupons' ),
		'value'       => get_post_meta( $coupon_id, WAC_META, true ),
	) );
	woocommerce_wp_text_input( array(
		'id'          => '_wac_message',
		'label'       => __( 'Auto-apply message', 'woo-auto-coupons' ),
		'placeholder' => __( 'You unlocked a discount!', 'woo-auto-coupons' ),
		'description' => __( 'Shown to the customer when the coupon is added. Leave empty for the default.', 'woo-auto-coupons' ),
		'desc_tip'    => true,
		'value'       => get_post_meta( $coupon_id, '_wac_message', true ),
	) );
}, 10, 1 );

add_action( 'woocommerce_coupon_options_save', function ( $coupon_id ) {
	// phpcs:disable WordPress.Security.NonceVerification -- WooCommerce verifies the coupon form nonce.
	update_post_meta( $coupon_id, WAC_META, isset( $_POST[ WAC_META ] ) ? 'yes' : 'no' );
	update_post_meta( $coupon_id, '_wac_message', isset( $_POST['_wac_message'] ) ? sanitize_text_field( wp_unslash( $_POST['_wac_message'] ) ) : '' );
	// phpcs:enable
	delete_transient( 'wac_codes' );
} );
