<?php
/**
 * Wholesale scarf-pin landing page.
 *
 * Template Name: خرید عمده گیره روسری
 * Template Post Type: page
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wholesale_phone = '09127253025';
$wholesale_tel   = '+989127253025';
$categories      = function_exists( 'get_terms' ) ? get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
	)
) : array();
$products        = function_exists( 'wc_get_products' ) ? wc_get_products(
	array(
		'limit'    => 4,
		'status'   => 'publish',
		'category' => array( 'scarf-pin' ),
		'orderby'  => 'date',
		'order'    => 'DESC',
	)
) : array();

if ( ! $products && function_exists( 'wc_get_products' ) ) {
	$products = wc_get_products( array( 'limit' => 4, 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC' ) );
}
?>
<main id="main-content" class="wholesale-page">
	<div class="shell">
		<nav class="wholesale-page__breadcrumb" aria-label="<?php esc_attr_e( 'مسیر راهنما', 'kohan-hejab' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'kohan-hejab' ); ?></a><span>/</span><strong><?php esc_html_e( 'خرید عمده گیره روسری', 'kohan-hejab' ); ?></strong>
		</nav>

		<section class="wholesale-hero">
			<div class="wholesale-hero__content">
				<span class="wholesale-hero__eyebrow">تولید و پخش مستقیم کهن حجاب</span>
				<h1>خرید عمده گیره روسری<br><em>مستقیم از تولیدی</em></h1>
				<p>برای فروشگاه‌ها، مزون‌ها، مدارس، مراکز فرهنگی و خریداران عمده؛ مدل‌های متنوع گیره روسری را با قیمت تولیدی و ارسال سریع تهیه کنید.</p>
				<div class="wholesale-hero__actions"><a class="wholesale-button wholesale-button--primary" href="tel:<?php echo esc_attr( $wholesale_tel ); ?>">تماس برای سفارش عمده</a><a class="wholesale-button wholesale-button--ghost" href="https://wa.me/989127253025" target="_blank" rel="noopener">گفت‌وگو در واتساپ</a></div>
				<div class="wholesale-hero__phone"><span>کارشناس فروش عمده</span><a dir="ltr" href="tel:<?php echo esc_attr( $wholesale_tel ); ?>"><?php echo esc_html( $wholesale_phone ); ?></a></div>
			</div>
			<div class="wholesale-hero__visual" aria-hidden="true"><div class="wholesale-hero__halo"></div><div class="wholesale-hero__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/category-pin.png' ) ); ?>" width="260" height="260" alt=""></div><span class="wholesale-hero__tag wholesale-hero__tag--one">تنوع بیش از ۱۰۰۰ مدل</span><span class="wholesale-hero__tag wholesale-hero__tag--two">قیمت مستقیم تولیدی</span></div>
		</section>

		<section class="wholesale-benefits" aria-label="<?php esc_attr_e( 'مزیت‌های خرید عمده', 'kohan-hejab' ); ?>">
			<article><span>۱۰۰۰+</span><h2>تنوع مدل</h2><p>مدل‌های آویزدار، مگنت، لاله، کلیپس و سوزن روسری.</p></article>
			<article><span>٪</span><h2>قیمت کارخانه</h2><p>خرید مستقیم، بدون واسطه و مناسب سفارش‌های عمده.</p></article>
			<article><span>۲۴</span><h2>پاسخ‌گویی سریع</h2><p>مشاورهٔ انتخاب مدل و پیگیری سفارش در تمام مراحل.</p></article>
			<article><span>↗</span><h2>ارسال سراسر ایران</h2><p>ارسال روزانه از تهران به تمام شهرهای کشور.</p></article>
		</section>

		<section class="wholesale-section wholesale-categories">
			<div class="wholesale-section__heading"><span>انتخاب آسان‌تر</span><h2>دسته‌بندی محصولات عمده</h2><p>نوع محصول موردنیازتان را انتخاب کنید تا مدل‌ها را ببینید.</p></div>
			<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
				<div class="wholesale-categories__grid">
					<?php foreach ( array_slice( $categories, 0, 8 ) as $category ) : ?>
						<?php $thumbnail_id = absint( get_term_meta( $category->term_id, 'thumbnail_id', true ) ); ?>
						<a class="wholesale-category" href="<?php echo esc_url( get_term_link( $category ) ); ?>"><span class="wholesale-category__image"><?php echo $thumbnail_id ? wp_get_attachment_image( $thumbnail_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ) : '<img src="' . esc_url( get_theme_file_uri( 'assets/images/category-pin.png' ) ) . '" width="110" height="110" loading="lazy" alt="">'; ?></span><strong><?php echo esc_html( $category->name ); ?></strong><small><?php printf( esc_html__( '%s مدل', 'kohan-hejab' ), esc_html( number_format_i18n( $category->count ) ) ); ?></small></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>

		<section class="wholesale-section wholesale-featured">
			<div class="wholesale-section__heading wholesale-section__heading--row"><div><span>پرفروش‌های عمده</span><h2>مدل‌های محبوب گیره روسری</h2></div><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">مشاهده همه محصولات ←</a></div>
			<div class="wholesale-products">
				<?php foreach ( $products as $product ) : ?>
					<article class="wholesale-product">
						<a class="wholesale-product__image" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></a>
						<div class="wholesale-product__body">
							<h3><a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
							<div class="wholesale-product__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
							<?php if ( ! $product->is_in_stock() ) : ?><span class="product-stock-status product-stock-status--out" role="status"><?php esc_html_e( 'ناموجود', 'kohan-hejab' ); ?></span><?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="wholesale-ordering">
			<div class="wholesale-ordering__intro"><span>سفارش عمده در سه گام</span><h2>ساده، سریع و مطمئن</h2><p>برای استعلام قیمت و موجودی، کافی است با تیم فروش عمده تماس بگیرید.</p></div>
			<ol><li><b>۱</b><div><h3>تماس و مشاوره</h3><p>مدل، رنگ و تعداد موردنیازتان را اعلام کنید.</p></div></li><li><b>۲</b><div><h3>تأیید سفارش</h3><p>موجودی، قیمت نهایی و زمان ارسال را دریافت کنید.</p></div></li><li><b>۳</b><div><h3>ارسال سفارش</h3><p>بسته‌بندی و ارسال سریع به سراسر ایران.</p></div></li></ol>
		</section>

		<section class="wholesale-faq">
			<div class="wholesale-section__heading"><span>پرسش‌های متداول</span><h2>پیش از ثبت سفارش بدانید</h2></div>
			<details open><summary>حداقل تعداد برای خرید عمده چقدر است؟</summary><p>حداقل تعداد بر اساس مدل انتخابی تعیین می‌شود. برای دریافت شرایط دقیق، با کارشناس فروش عمده تماس بگیرید.</p></details>
			<details><summary>آیا امکان انتخاب مدل‌های متنوع در یک سفارش وجود دارد؟</summary><p>بله؛ مدل‌ها و رنگ‌های موردنیازتان را اعلام کنید تا بهترین ترکیب سفارش را پیشنهاد دهیم.</p></details>
			<details><summary>ارسال سفارش عمده چگونه انجام می‌شود؟</summary><p>پس از تأیید سفارش، کالا با بسته‌بندی مناسب از تهران به سراسر ایران ارسال می‌شود.</p></details>
		</section>

		<section class="wholesale-cta"><div><span>همین امروز شروع کنید</span><h2>برای دریافت قیمت عمده با ما تماس بگیرید.</h2></div><div><a class="wholesale-button wholesale-button--light" dir="ltr" href="tel:<?php echo esc_attr( $wholesale_tel ); ?>"><?php echo esc_html( $wholesale_phone ); ?></a><a class="wholesale-button wholesale-button--outline" href="<?php echo esc_url( home_url( '/تماس-با-ما/' ) ); ?>">راه‌های ارتباطی</a></div></section>
	</div>
</main>
<?php get_footer();
