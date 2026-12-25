<?php
/**
 * Automatic cart discount configuration.
 *
 * Change only KOHAN_AUTOMATIC_DISCOUNT_THRESHOLD when the campaign threshold
 * changes. Amounts use the store currency unit (currently تومان).
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

/*
 * Campaign settings — change these values only when the offer changes.
 * 10,000,000 means ده میلیون تومان with the current store currency.
 */
defined( 'KOHAN_AUTOMATIC_DISCOUNT_THRESHOLD' ) || define( 'KOHAN_AUTOMATIC_DISCOUNT_THRESHOLD', 10000000 );
defined( 'KOHAN_AUTOMATIC_DISCOUNT_PERCENT' ) || define( 'KOHAN_AUTOMATIC_DISCOUNT_PERCENT', 55 );

/**
 * Add a 55% automatic discount to qualifying carts.
 *
 * The negative fee is calculated by WooCommerce on both cart and checkout,
 * so no coupon code or customer-side form is required.
 *
 * @param WC_Cart $cart WooCommerce cart instance.
 * @return void
 */
function kohan_apply_automatic_threshold_discount( $cart ) {
	if ( ! $cart instanceof WC_Cart ) {
		return;
	}

	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}

	/* Do not combine this campaign with an entered coupon. */
	if ( ! empty( $cart->get_applied_coupons() ) ) {
		return;
	}

	$subtotal = (float) $cart->get_subtotal();
	if ( $subtotal < (float) KOHAN_AUTOMATIC_DISCOUNT_THRESHOLD ) {
		return;
	}

	$discount = round(
		$subtotal * ( KOHAN_AUTOMATIC_DISCOUNT_PERCENT / 100 ),
		wc_get_price_decimals()
	);

	if ( $discount <= 0 ) {
		return;
	}

	$threshold_label = number_format_i18n( KOHAN_AUTOMATIC_DISCOUNT_THRESHOLD );
	$label           = sprintf(
		/* translators: %s is the cart threshold in store currency. */
		esc_html__( 'تخفیف خودکار خرید بالای %s تومان', 'kohan-hejab' ),
		$threshold_label
	);

	$cart->add_fee( $label, -$discount, false );
}
add_action( 'woocommerce_cart_calculate_fees', 'kohan_apply_automatic_threshold_discount', 20 );
