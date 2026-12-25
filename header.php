<?php
/** @package KohanHejab */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-5SG84MKB"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'پرش به محتوای اصلی', 'kohan-hejab' ); ?></a>
<header class="site-header" data-header>
	<div class="site-announcement" role="status">
		<div class="shell site-announcement__inner"><span><?php esc_html_e( 'تخفیف ویژه خرید بالای ۱۰ میلیون تومان', 'kohan-hejab' ); ?></span><strong><?php esc_html_e( 'کد تخفیف:', 'kohan-hejab' ); ?> <button type="button" class="site-announcement__copy" data-copy-code="kohan" dir="ltr" aria-label="کپی کد تخفیف kohan">kohan</button></strong></div>
	</div>
	<?php $kohan_header_user = wp_get_current_user(); ?>
	<div class="shell header-shell">
		<div class="header-tools header-tools--desktop">
			<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>" class="header-tool">
				<span aria-hidden="true">♙</span><span><?php echo esc_html( is_user_logged_in() && $kohan_header_user->exists() ? $kohan_header_user->user_login : __( 'ورود / ثبت‌نام', 'kohan-hejab' ) ); ?></span>
			</a>
			<a href="#site-search" class="header-tool" data-search-trigger aria-controls="site-search" aria-expanded="false"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/search.svg' ) ); ?>" width="22" height="22" alt=""><span><?php esc_html_e( 'جستجو', 'kohan-hejab' ); ?></span></a>
			<a href="<?php echo esc_url( home_url( '/علاقه-مندی-ها/' ) ); ?>" class="header-tool"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/heart.svg' ) ); ?>" width="22" height="22" alt=""><span><?php esc_html_e( 'علاقه‌مندی', 'kohan-hejab' ); ?></span></a>
			<a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" class="cart-link header-tool"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cart.svg' ) ); ?>" width="22" height="22" alt=""><span class="cart-count"><?php echo esc_html( kohan_hejab_cart_count() ); ?></span><span><?php echo wp_kses_post( function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_total() : __( 'سبد خرید', 'kohan-hejab' ) ); ?></span></a>
		</div>

		<button class="menu-toggle" type="button" data-menu-toggle aria-controls="mobile-menu" aria-expanded="false"><span class="screen-reader-text"><?php esc_html_e( 'باز کردن منو', 'kohan-hejab' ); ?></span><i></i><i></i><i></i></button>
		<div class="header-brand"><?php echo wp_kses_post( kohan_hejab_get_logo() ); ?></div>
		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'kohan-hejab' ); ?>"><?php kohan_hejab_menu( 'primary', 'primary-menu' ); ?></nav>
	</div>
	<form id="site-search" class="site-search shell" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" hidden>
		<label class="screen-reader-text" for="site-search-input"><?php esc_html_e( 'جستجو برای:', 'kohan-hejab' ); ?></label>
		<input id="site-search-input" type="search" name="s" placeholder="<?php esc_attr_e( 'نام محصول یا مطلب را بنویسید…', 'kohan-hejab' ); ?>">
		<input type="hidden" name="post_type" value="product"><button type="submit"><?php esc_html_e( 'جستجو', 'kohan-hejab' ); ?></button>
	</form>
</header>

<?php if ( function_exists( 'is_account_page' ) && is_account_page() && is_user_logged_in() ) : ?>
	<div class="shell account-site-entry">
		<a class="account-site-entry__button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( 'ورود به سایت کهن حجاب', 'kohan-hejab' ); ?>
			<span aria-hidden="true">←</span>
		</a>
	</div>
<?php endif; ?>

<aside id="mobile-menu" class="mobile-menu" aria-label="<?php esc_attr_e( 'منوی موبایل', 'kohan-hejab' ); ?>" hidden>
	<div class="mobile-menu__top"><span><?php esc_html_e( 'منو', 'kohan-hejab' ); ?></span><button type="button" data-menu-close aria-label="<?php esc_attr_e( 'بستن منو', 'kohan-hejab' ); ?>">×</button></div>
	<form class="mobile-menu__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="mobile-menu-search"><?php esc_html_e( 'جستجوی محصول', 'kohan-hejab' ); ?></label>
		<input id="mobile-menu-search" type="search" name="s" placeholder="<?php esc_attr_e( 'جستجوی محصول…', 'kohan-hejab' ); ?>" autocomplete="off">
		<input type="hidden" name="post_type" value="product">
		<button type="submit" aria-label="<?php esc_attr_e( 'جستجو', 'kohan-hejab' ); ?>">⌕</button>
	</form>
	<nav><?php kohan_hejab_menu( has_nav_menu( 'mobile' ) ? 'mobile' : 'primary', 'mobile-nav-menu' ); ?></nav>
</aside>
<div class="menu-backdrop" data-menu-close hidden></div>
