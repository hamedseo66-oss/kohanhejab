<?php
/**
 * Page not found.
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$mobile   = get_theme_mod( 'kohan_mobile', '09127253025' );
$phone    = preg_replace( '/\D+/', '', $mobile );
?>
<main id="main-content" class="not-found-page">
	<div class="shell">
		<nav class="not-found-page__breadcrumb" aria-label="<?php esc_attr_e( 'مسیر راهنما', 'kohan-hejab' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'kohan-hejab' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php esc_html_e( 'صفحه پیدا نشد', 'kohan-hejab' ); ?></span>
		</nav>

		<section class="not-found-page__panel" aria-labelledby="not-found-title">
			<div class="not-found-page__content">
				<span class="not-found-page__eyebrow"><?php esc_html_e( 'خطای ۴۰۴', 'kohan-hejab' ); ?></span>
				<h1 id="not-found-title"><?php esc_html_e( 'این صفحه پیدا نشد', 'kohan-hejab' ); ?></h1>
				<p class="not-found-page__description"><?php esc_html_e( 'ممکن است نشانی صفحه تغییر کرده یا لینک آن قدیمی باشد. از اینجا مسیر خریدتان را ادامه دهید.', 'kohan-hejab' ); ?></p>

				<div class="not-found-page__actions">
					<a class="not-found-page__button not-found-page__button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 10 9-7 9 7M5 9v12h14V9M9 21v-8h6v8" /></svg>
						<?php esc_html_e( 'بازگشت به صفحهٔ اصلی', 'kohan-hejab' ); ?>
					</a>
					<a class="not-found-page__button not-found-page__button--secondary" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'مشاهدهٔ فروشگاه', 'kohan-hejab' ); ?></a>
				</div>

				<form class="not-found-page__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label for="not-found-search"><?php esc_html_e( 'دنبال چه محصولی می‌گردید؟', 'kohan-hejab' ); ?></label>
					<div class="not-found-page__search-field">
						<input id="not-found-search" type="search" name="s" placeholder="<?php esc_attr_e( 'نام محصول را بنویسید…', 'kohan-hejab' ); ?>" required>
						<?php if ( function_exists( 'WC' ) ) : ?>
							<input type="hidden" name="post_type" value="product">
						<?php endif; ?>
						<button type="submit">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5" /><path d="m16 16 5 5" /></svg>
							<span><?php esc_html_e( 'جستجو', 'kohan-hejab' ); ?></span>
						</button>
					</div>
				</form>
			</div>

			<div class="not-found-page__art" aria-hidden="true">
				<div class="not-found-page__orbit"></div>
				<span class="not-found-page__spark not-found-page__spark--one">✦</span>
				<span class="not-found-page__spark not-found-page__spark--two">✦</span>
				<span class="not-found-page__number" dir="ltr">۴۰۴</span>
				<span class="not-found-page__art-caption"><?php esc_html_e( 'یک مسیر تازه برای یک انتخاب زیبا', 'kohan-hejab' ); ?></span>
			</div>
		</section>

		<?php if ( $phone ) : ?>
			<p class="not-found-page__help">
				<?php esc_html_e( 'برای پیدا کردن محصول موردنظرتان راهنمایی می‌خواهید؟', 'kohan-hejab' ); ?>
				<a href="tel:<?php echo esc_attr( $phone ); ?>"><?php esc_html_e( 'تماس با پشتیبانی', 'kohan-hejab' ); ?><span dir="ltr"><?php echo esc_html( $mobile ); ?></span></a>
			</p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer();
