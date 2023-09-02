<?php
/**
 * Adds eligible coupons to the cart.
 */

defined( 'ABSPATH' ) || exit;

class WAC_Auto_Apply {

	public static function init() {
		add_action( 'woocommerce_after_calculate_totals', array( __CLASS__, 'maybe_apply' ), 20 );
		add_action( 'woocommerce_removed_coupon', array( __CLASS__, 'remember_removed' ) );
		add_action( 'woocommerce_cart_emptied', array( __CLASS__, 'forget_removed' ) );
	}

	/**
	 * Try each auto coupon; WooCommerce's own validation decides eligibility,
	 * so every restriction set on the coupon is respected.
	 */
	public static function maybe_apply( $cart ) {
		static $running = false;
		if ( $running || ! $cart instanceof WC_Cart || $cart->is_empty() ) {
			return;
		}
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}

		$running = true;
		$skipped = self::removed_by_customer();
		$applied = array_map( 'wc_format_coupon_code', $cart->get_applied_coupons() );

		foreach ( wac_auto_codes() as $code ) {
			$code = wc_format_coupon_code( $code );
			if ( in_array( $code, $applied, true ) || in_array( $code, $skipped, true ) ) {
				continue;
			}
			$coupon = new WC_Coupon( $code );
			if ( ! $coupon->get_id() ) {
				continue;
			}
			if ( $coupon->get_individual_use() && $applied ) {
				continue; // don't kick out a code the customer typed
			}
			$valid = ( new WC_Discounts( $cart ) )->is_coupon_valid( $coupon );
			if ( true === $valid && $cart->apply_coupon( $code ) ) {
				$applied[] = $code;
				wc_clear_notices();
				$msg = get_post_meta( $coupon->get_id(), '_wac_message', true );
				wc_add_notice( $msg ? $msg : sprintf(
					/* translators: %s: coupon code */
					__( 'Coupon "%s" was applied automatically.', 'woo-auto-coupons' ),
					$code
				) );
			}
		}
		$running = false;
	}

	/**
	 * If a customer removes an auto coupon, respect that for the session.
	 */
	public static function remember_removed( $code ) {
		if ( ! WC()->session ) {
			return;
		}
		$code = wc_format_coupon_code( $code );
		if ( in_array( $code, array_map( 'wc_format_coupon_code', wac_auto_codes() ), true ) ) {
			$removed   = self::removed_by_customer();
			$removed[] = $code;
			WC()->session->set( 'wac_removed', array_unique( $removed ) );
		}
	}

	public static function forget_removed() {
		if ( WC()->session ) {
			WC()->session->set( 'wac_removed', array() );
		}
	}

	private static function removed_by_customer() {
		return WC()->session ? (array) WC()->session->get( 'wac_removed', array() ) : array();
	}
}
