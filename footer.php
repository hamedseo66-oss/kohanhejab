<?php
/** @package KohanHejab */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$phone     = get_theme_mod( 'kohan_phone', '02155810903' );
$tagline   = get_theme_mod( 'kohan_footer_tagline', 'با ما حجاب خود را بی‌نقص کنید!' );
$telegram  = get_theme_mod( 'kohan_telegram_url', 'https://t.me/kohangp' );
$eitaa     = get_theme_mod( 'kohan_eitaa_url', 'https://eitaa.com/kohanhejab' );
$whatsapp  = get_theme_mod( 'kohan_whatsapp_url', 'https://api.whatsapp.com/send?phone=989127253025&text=' );
$instagram = get_theme_mod( 'kohan_instagram_url', 'https://instagram.com/Kohan_hejab' );
$office    = get_theme_mod( 'kohan_head_office', 'بازار بزرگ تهران، خیابان پامنار، کوچه حق‌پرست ۱، کوچه نقیب‌السادات، کوچه نقابت، پلاک ۱۳ (پشت حوزه علمیه مروی)' );
$shop      = get_theme_mod( 'kohan_shop_address', 'بازار بزرگ تهران، بازار سلطانی، جامع دوم، پلاک ۳۱' );
$mobile    = get_theme_mod( 'kohan_mobile', '09127253025' );
$hours     = get_theme_mod( 'kohan_hours', '۸ الی ۱۸' );
?>
<footer class="site-footer">
	<section class="footer-callout"><div class="shell footer-callout__inner"><p><?php echo esc_html( $tagline ); ?></p><div class="footer-callout__logo"><?php echo wp_kses_post( kohan_hejab_get_logo() ); ?></div><a href="tel:<?php echo esc_attr( preg_replace( '/\D+/', '', $phone ) ); ?>" dir="ltr"><?php echo esc_html( $phone ); ?></a></div></section>
	<section class="footer-main"><div class="shell footer-main__grid">
		<nav class="footer-links" aria-label="<?php esc_attr_e( 'لینک‌های مهم فوتر', 'kohan-hejab' ); ?>"><h2><?php esc_html_e( 'لینک‌های مهم', 'kohan-hejab' ); ?></h2><?php kohan_hejab_menu( 'footer-services', 'footer-menu' ); ?></nav>
		<div class="footer-brand"><div class="footer-brand__pattern" aria-hidden="true"></div><h2><?php bloginfo( 'name' ); ?></h2><span>Kohan Hejab</span><div class="footer-brand__trust"><a referrerpolicy="origin" target="_blank" rel="noopener" href="https://trustseal.enamad.ir/?id=624566&amp;Code=qep7UBDN6YamXgT4mr6v0MbNrvfecol4"><img referrerpolicy="origin" src="https://trustseal.enamad.ir/logo.aspx?id=624566&amp;Code=qep7UBDN6YamXgT4mr6v0MbNrvfecol4" alt="<?php esc_attr_e( 'نماد اعتماد الکترونیکی', 'kohan-hejab' ); ?>" code="qep7UBDN6YamXgT4mr6v0MbNrvfecol4"></a><div class="footer-zarinpal"><div id="zarinpal"><script src="https://www.zarinpal.com/webservice/TrustCode" type="text/javascript"></script></div><a class="footer-zarinpal__fallback" href="https://www.zarinpal.com/" rel="noopener" aria-label="<?php esc_attr_e( 'درگاه پرداخت زرین‌پال', 'kohan-hejab' ); ?>"><span></span><b>زرین‌پال</b></a></div></div></div>
		<div class="footer-social"><h2><?php esc_html_e( 'شبکه‌های اجتماعی', 'kohan-hejab' ); ?></h2><div><a href="<?php echo esc_url( $instagram ); ?>" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.4" cy="6.7" r=".85" class="footer-social__dot"></circle></svg></a><a href="<?php echo esc_url( $telegram ); ?>" rel="noopener" aria-label="Telegram"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m21 4.6-3 14.1c-.2 1-1 1.2-1.8.7l-4.5-3.3-2.2 2.1c-.2.2-.4.4-.8.4l.3-4.6 8.4-7.6c.4-.3-.1-.5-.6-.2L6.5 12.7 2 11.3c-1-.3-1-1 .2-1.5L19.8 3c.8-.3 1.5.2 1.2 1.6Z"></path></svg></a><a href="<?php echo esc_url( $whatsapp ); ?>" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.3 11.7a8.2 8.2 0 0 1-12.1 7.2L4 20l1.1-4a8.2 8.2 0 1 1 15.2-4.3Z"></path><path d="M9.1 7.6c.2-.4.4-.4.7-.4h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4 0 .6l-.6.8c-.1.2 0 .4.1.5.5.9 1.2 1.6 2.1 2.1.2.1.4.2.6.1l.8-.6c.2-.1.4-.1.6 0l1.7.7c.3.1.4.3.4.5v.5c0 .3-.1.5-.4.7-.5.3-1.1.4-1.7.2-1.1-.3-2.6-1.1-4.2-2.7-1.6-1.6-2.4-3.1-2.7-4.2-.2-.6-.1-1.2.2-1.7Z"></path></svg></a><a href="<?php echo esc_url( $eitaa ); ?>" rel="noopener" aria-label="Eitaa"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.5a7.6 7.6 0 0 1-8 7.5 8.8 8.8 0 0 1-3.4-.7L4 20l1.3-3.6A7.3 7.3 0 0 1 4 12a8 8 0 0 1 16 0Z"></path><path d="M9 9.2h5.8M9 12h4.4M9 14.8h5.8"></path></svg></a></div></div>
	</div>
	<div class="shell footer-info-card"><div class="footer-info-card__locations"><p><span class="footer-icon footer-icon--location" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s7-5.1 7-12A7 7 0 0 0 5 9c0 6.9 7 12 7 12Z"/><circle cx="12" cy="9" r="2.3"/></svg></span><?php echo esc_html( $office ); ?></p><p><span class="footer-icon footer-icon--location" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s7-5.1 7-12A7 7 0 0 0 5 9c0 6.9 7 12 7 12Z"/><circle cx="12" cy="9" r="2.3"/></svg></span><?php echo esc_html( $shop ); ?></p></div><div class="footer-info-card__contacts"><a href="tel:<?php echo esc_attr( preg_replace( '/\D+/', '', $phone ) ); ?>"><span class="footer-icon footer-icon--phone" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5.2 4.6 8.1 4l1.6 4.1-2 1.5a15.3 15.3 0 0 0 6.7 6.7l1.5-2 4.1 1.6-.6 2.9c-.2 1-1.1 1.7-2.1 1.6C9.5 19.5 4.5 14.5 3.6 6.7c-.1-1 .6-1.9 1.6-2.1Z"/></svg></span><?php echo esc_html( $phone ); ?></a><a href="tel:<?php echo esc_attr( preg_replace( '/\D+/', '', $mobile ) ); ?>"><span class="footer-icon footer-icon--phone" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5.2 4.6 8.1 4l1.6 4.1-2 1.5a15.3 15.3 0 0 0 6.7 6.7l1.5-2 4.1 1.6-.6 2.9c-.2 1-1.1 1.7-2.1 1.6C9.5 19.5 4.5 14.5 3.6 6.7c-.1-1 .6-1.9 1.6-2.1Z"/></svg></span><?php echo esc_html( $mobile ); ?></a></div><div class="footer-info-card__hours"><span class="footer-icon footer-icon--clock" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.4 2.1"/></svg></span><p><?php echo esc_html( sprintf( 'ساعت کاری حضوری: %s', $hours ) ); ?></p></div></div></section>
	<div class="footer-copyright"><div class="shell"><?php esc_html_e( 'کلیه حقوق سایت متعلق به فروشگاه کهن حجاب می‌باشد.', 'kohan-hejab' ); ?></div></div>
</footer>
<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
<nav class="mobile-toolbar" aria-label="<?php esc_attr_e( 'دسترسی سریع موبایل', 'kohan-hejab' ); ?>">
	<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><span>⌂</span><?php esc_html_e( 'فروشگاه', 'kohan-hejab' ); ?></a>
	<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><span class="toolbar-badge"><?php echo esc_html( kohan_hejab_cart_count() ); ?></span><span>🛍</span><?php esc_html_e( 'سبد خرید', 'kohan-hejab' ); ?></a>
	<a href="<?php echo esc_url( home_url( '/علاقه-مندی-ها/' ) ); ?>"><span>♡</span><?php esc_html_e( 'علاقه‌مندی', 'kohan-hejab' ); ?></a>
	<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><span>♙</span><?php esc_html_e( 'حساب کاربری', 'kohan-hejab' ); ?></a>
</nav>
<?php endif; ?>
<div class="kohan-offer-modal" data-offer-modal data-offer-enabled="true" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="kohan-offer-title">
	<div class="kohan-offer-modal__backdrop" data-offer-close></div>
	<div class="kohan-offer-modal__dialog">
		<button type="button" class="kohan-offer-modal__close" data-offer-close aria-label="بستن">×</button>
		<div class="kohan-offer-modal__badge" aria-hidden="true">تخفیف</div>
		<div class="kohan-offer-modal__content"><small>بهترین فرصت برای خرید</small><h2 id="kohan-offer-title">تخفیف ویژه خرید بالای ۱۰ میلیون تومان!</h2><p>تخفیف استثنایی برای مدارس، نذرهای فرهنگی، مساجد و مراکز فرهنگی و مذهبی</p><p class="kohan-offer-modal__coupon">کد تخفیف: <strong dir="ltr" data-copy-code="kohan" role="button" tabindex="0" aria-label="کپی کد تخفیف kohan">kohan</strong></p><div class="kohan-offer-modal__contact"><strong>برای ارتباط با مدیریت و مشاوره با شماره‌های زیر تماس بگیرید:</strong><hr><a href="tel:02155810903" dir="ltr">۰۲۱۵۵۸۱۰۹۰۳</a><span>|</span><a href="tel:09127253025" dir="ltr">09127253025</a></div></div>
		<div class="kohan-offer-modal__badge" aria-hidden="true">تخفیف</div>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
