# Woo Auto Coupons

Apply WooCommerce coupons automatically, so customers don't have to type a code. Useful for "spend 5,000, get 10% off" or "buy any shoe, get free socks" offers.

## How it works

1. Create a normal coupon in **Marketing → Coupons**
2. Set the usual **Usage restrictions**: minimum spend, products, categories, allowed emails and so on
3. Tick **Apply automatically** in the General tab and optionally write a custom message

When a cart meets the coupon's restrictions, the coupon is added. WooCommerce's own validation decides eligibility, so every built-in restriction is respected, and WooCommerce removes the coupon again if the cart stops qualifying.

## Details

- If a customer removes an auto coupon, it stays removed for their session
- An "individual use only" auto coupon won't replace a code the customer entered
- Works with the classic cart and the Cart/Checkout blocks
- Compatible with High-Performance Order Storage (HPOS)

## Install

1. Copy to `wp-content/plugins/woo-auto-coupons`
2. Activate it (WooCommerce must be active)

## Requirements

- Requires: WordPress 6.0+, WooCommerce 7.0+, PHP 7.4+
- Tested up to: WordPress 6.4

## License

GPL-2.0-or-later
