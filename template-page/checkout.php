<?php
/**
 * Custom WooCommerce checkout page wrapper.
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

get_header();

$checkout = WC()->checkout();
?>
<main id="main-content" class="checkout-page">
	<div class="shell">
		<nav class="checkout-page__breadcrumb" aria-label="<?php esc_attr_e( 'مسیر راهنما', 'kohan-hejab' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'kohan-hejab' ); ?></a><span>/</span><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'سبد خرید', 'kohan-hejab' ); ?></a><span>/</span><strong><?php esc_html_e( 'تسویه‌حساب', 'kohan-hejab' ); ?></strong>
		</nav>

		<header class="checkout-page__header">
			<span><?php esc_html_e( 'تکمیل خرید', 'kohan-hejab' ); ?></span>
			<h1><?php esc_html_e( 'تسویه‌حساب', 'kohan-hejab' ); ?></h1>
			<p><?php esc_html_e( 'اطلاعات خود را وارد کنید و سفارش را با خیال آسوده ثبت نمایید.', 'kohan-hejab' ); ?></p>
		</header>

		<?php wc_print_notices(); ?>
		<?php wc_get_template( 'checkout/form-checkout.php', array( 'checkout' => $checkout ) ); ?>
	</div>
</main>
<?php get_footer();
