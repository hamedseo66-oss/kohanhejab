<?php
/**
 * Custom WooCommerce cart page.
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

get_header();

$cart = WC()->cart;
?>
<main id="main-content" class="cart-page">
	<div class="shell">
		<nav class="cart-page__breadcrumb" aria-label="<?php esc_attr_e( 'مسیر راهنما', 'kohan-hejab' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'kohan-hejab' ); ?></a><span>/</span><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'فروشگاه', 'kohan-hejab' ); ?></a><span>/</span><strong><?php esc_html_e( 'سبد خرید', 'kohan-hejab' ); ?></strong>
		</nav>

		<?php wc_print_notices(); ?>

		<header class="cart-page__header">
			<div><span class="cart-page__eyebrow"><?php esc_html_e( 'خرید شما', 'kohan-hejab' ); ?></span><h1><?php esc_html_e( 'سبد خرید', 'kohan-hejab' ); ?></h1></div>
			<p><?php printf( esc_html__( '%s محصول در سبد خرید شماست', 'kohan-hejab' ), esc_html( number_format_i18n( $cart ? $cart->get_cart_contents_count() : 0 ) ) ); ?></p>
		</header>

		<?php if ( ! $cart || $cart->is_empty() ) : ?>
			<section class="cart-page__empty">
				<span aria-hidden="true">🛍</span>
				<h2><?php esc_html_e( 'سبد خرید شما خالی است', 'kohan-hejab' ); ?></h2>
				<p><?php esc_html_e( 'محصولات موردنظر خود را از فروشگاه انتخاب کنید.', 'kohan-hejab' ); ?></p>
				<a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'مشاهده محصولات', 'kohan-hejab' ); ?></a>
			</section>
		<?php else : ?>
			<form class="woocommerce-cart-form cart-page__form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
				<div class="cart-page__layout">
					<section class="cart-page__items" aria-label="<?php esc_attr_e( 'محصولات سبد خرید', 'kohan-hejab' ); ?>">
						<h2><?php esc_html_e( 'محصولات انتخاب‌شده', 'kohan-hejab' ); ?></h2>
						<?php foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) : ?>
							<?php
							$_product = $cart_item['data'];
							if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) {
								continue;
							}
							$product_link = $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '';
							$min_quantity = $_product->get_min_purchase_quantity();
							$max_quantity = $_product->get_max_purchase_quantity();
							?>
							<article class="cart-page__item">
								<div class="cart-page__image">
									<?php if ( $product_link ) : ?><a href="<?php echo esc_url( $product_link ); ?>"><?php endif; ?>
									<?php echo $_product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
									<?php if ( $product_link ) : ?></a><?php endif; ?>
								</div>
								<div class="cart-page__item-content">
									<h3><?php if ( $product_link ) : ?><a href="<?php echo esc_url( $product_link ); ?>"><?php endif; ?><?php echo esc_html( $_product->get_name() ); ?><?php if ( $product_link ) : ?></a><?php endif; ?></h3>
									<div class="cart-page__meta"><?php echo wp_kses_post( wc_get_formatted_cart_item_data( $cart_item ) ); ?></div>
									<?php if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) : ?><p class="cart-page__backorder"><?php esc_html_e( 'این محصول به‌صورت پیش‌خرید عرضه می‌شود.', 'kohan-hejab' ); ?></p><?php endif; ?>
									<div class="cart-page__quantity" data-quantity-control>
										<button type="button" data-quantity-minus aria-label="<?php esc_attr_e( 'کم کردن تعداد', 'kohan-hejab' ); ?>">−</button>
										<input type="number" class="input-text qty text" name="cart[<?php echo esc_attr( $cart_item_key ); ?>][qty]" value="<?php echo esc_attr( $cart_item['quantity'] ); ?>" min="<?php echo esc_attr( $min_quantity ); ?>" max="<?php echo esc_attr( $max_quantity > 0 ? $max_quantity : '' ); ?>" step="1" inputmode="numeric" aria-label="<?php esc_attr_e( 'تعداد محصول', 'kohan-hejab' ); ?>">
										<button type="button" data-quantity-plus aria-label="<?php esc_attr_e( 'زیاد کردن تعداد', 'kohan-hejab' ); ?>">+</button>
									</div>
								</div>
								<div class="cart-page__item-total">
									<strong><?php echo wp_kses_post( $cart->get_product_subtotal( $_product, $cart_item['quantity'] ) ); ?></strong>
									<a class="cart-page__remove" href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" aria-label="<?php esc_attr_e( 'حذف محصول از سبد خرید', 'kohan-hejab' ); ?>"><?php esc_html_e( 'حذف', 'kohan-hejab' ); ?></a>
								</div>
							</article>
						<?php endforeach; ?>

						<div class="cart-page__actions">
							<?php if ( wc_coupons_enabled() ) : ?>
								<div class="cart-page__coupon"><label class="screen-reader-text" for="coupon_code"><?php esc_html_e( 'کد تخفیف', 'kohan-hejab' ); ?></label><input type="text" name="coupon_code" id="coupon_code" placeholder="<?php esc_attr_e( 'کد تخفیف', 'kohan-hejab' ); ?>"><button type="submit" name="apply_coupon" value="<?php esc_attr_e( 'اعمال کد', 'kohan-hejab' ); ?>"><?php esc_html_e( 'اعمال کد', 'kohan-hejab' ); ?></button></div>
							<?php endif; ?>
							<button type="submit" class="button cart-page__update" name="update_cart" value="<?php esc_attr_e( 'به‌روزرسانی سبد', 'kohan-hejab' ); ?>"><?php esc_html_e( 'به‌روزرسانی سبد', 'kohan-hejab' ); ?></button>
							<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
							<?php do_action( 'woocommerce_cart_actions' ); ?>
						</div>
					</section>

					<aside class="cart-page__summary">
						<?php wc_get_template( 'cart/cart-totals.php' ); ?>
					</aside>
				</div>
			</form>
		<?php endif; ?>
	</div>
</main>
<?php get_footer();
