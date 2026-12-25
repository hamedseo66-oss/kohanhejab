<?php
/** @package KohanHejab */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$product = get_query_var( 'kohan_product' );
if ( ! $product || ! is_a( $product, 'WC_Product' ) ) { return; }
?>
<article class="product-card<?php echo $product->is_in_stock() ? '' : ' product-card--out-of-stock'; ?>">
	<a class="product-card__image" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></a>
	<div class="product-card__body"><h3><a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3><?php if ( wc_review_ratings_enabled() ) : ?><div class="product-card__rating"><?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ) ); ?></div><?php endif; ?><div class="product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div><?php kohan_hejab_loop_cart_button( $product, 'product-card__add' ); ?></div>
</article>
