<?php
/**
 * Homepage content. Kept here so landing-page PHP stays inside template-page.
 *
 * @package KohanHejab
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$category_cards = array(
	'laleh-scarf-pin'          => array( 'label' => 'گیره روسری لاله', 'path' => 'scarf-pin/laleh-scarf-pin' ),
	'hanging-scarf-pin'        => array( 'label' => 'گیره روسری آویز دار', 'path' => 'scarf-pin/hanging-scarf-pin' ),
	'hanging-clips'            => array( 'label' => 'کلیپس روسری آویزدار', 'path' => 'clips/hanging-clips' ),
	'set'                      => array( 'label' => 'ست', 'path' => 'set' ),
	'steel-scarf-pin'          => array( 'label' => 'گیره روسری استیل', 'path' => 'scarf-pin/steel-scarf-pin' ),
	'electroplated-scarf-pin' => array( 'label' => 'گیره روسری آبکاری', 'path' => 'scarf-pin/electroplated-scarf-pin' ),
	'magnetic-scarf-pin'       => array( 'label' => 'گیره روسری مگنتی', 'path' => 'scarf-pin/magnetic-scarf-pin' ),
	'scarf-ring'               => array( 'label' => 'حلقه روسری', 'path' => 'scarf-ring' ),
	'scottish-scarf-pin'       => array( 'label' => 'گیره روسری اسکاتلندی', 'path' => 'scarf-pin/scottish-scarf-pin' ),
	'clips'                    => array( 'label' => 'کلیپس روسری', 'path' => 'clips' ),
	'scarf-needle'             => array( 'label' => 'سوزن لبنانی', 'path' => 'scarf-needle' ),
	'simple-scarf-pin'         => array( 'label' => 'گیره روسری ساده', 'path' => 'scarf-pin/simple-scarf-pin' ),
	'saadat-scarf-pin'         => array( 'label' => 'گیره روسری سعادت', 'path' => 'scarf-pin/saadat-scarf-pin' ),
	'decorative-scarf-pin'     => array( 'label' => 'گیره روسری مدل دار', 'path' => 'scarf-pin/decorative-scarf-pin' ),
);
$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'slug' => array_keys( $category_cards ) ) );
$terms_by_slug = array();
if ( ! is_wp_error( $terms ) ) { foreach ( $terms as $term ) { $terms_by_slug[ $term->slug ] = $term; } }
?>
<main id="main-content">
	<section class="home-hero shell" aria-label="<?php esc_attr_e( 'معرفی فروشگاه', 'kohan-hejab' ); ?>">
		<a class="home-hero__link" href="<?php echo esc_url( home_url( '/product-category/scarf-pin/laleh-scarf-pin/' ) ); ?>"><img src="<?php echo esc_url( 'https://kohanhejab.ir/wp-content/uploads/2026/12/gire-baner-1.webp' ); ?>" width="1200" height="460" alt="<?php esc_attr_e( 'فروشگاه ملزومات حجاب کهن حجاب', 'kohan-hejab' ); ?>" loading="eager" fetchpriority="high" decoding="async"></a>
	</section>

	<section class="home-special-offers shell" aria-label="<?php esc_attr_e( 'فروش ویژه', 'kohan-hejab' ); ?>">
		<a class="home-special-offers__link" href="<?php echo esc_url( home_url( '/product-category/special-offers/' ) ); ?>" aria-label="<?php esc_attr_e( 'مشاهدهٔ فروش ویژه گیره روسری', 'kohan-hejab' ); ?>">
			<img class="home-special-offers__image" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/special-offers-baner.webp' ) ); ?>" width="1280" height="490" alt="" loading="lazy" decoding="async">
			<span class="home-special-offers__caption" aria-hidden="true"><span class="home-special-offers__caption-text"><?php esc_html_e( 'گیره روسری', 'kohan-hejab' ); ?></span></span>
		</a>
	</section>

	<section class="category-strip shell" aria-label="<?php esc_attr_e( 'دسته‌بندی‌های محصول', 'kohan-hejab' ); ?>">
		<?php foreach ( $category_cards as $slug => $category ) : $term = $terms_by_slug[ $slug ] ?? null; $thumbnail_id = $term ? (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) : 0; ?>
			<a class="category-card" href="<?php echo esc_url( home_url( '/product-category/' . $category['path'] . '/' ) ); ?>">
				<?php echo $thumbnail_id ? wp_get_attachment_image( $thumbnail_id, 'thumbnail', false, array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ) ) : wc_placeholder_img( 'thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( $category['label'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</section>

	<?php $latest_products = function_exists( 'wc_get_products' ) ? wc_get_products( array( 'status' => 'publish', 'limit' => 6, 'orderby' => 'date', 'order' => 'DESC' ) ) : array(); ?>
	<section class="products-section shell"><div class="section-heading"><div><span><?php esc_html_e( 'تازه رسیده', 'kohan-hejab' ); ?></span><h2><?php esc_html_e( 'محصولات جدید', 'kohan-hejab' ); ?></h2></div><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'مشاهده همه', 'kohan-hejab' ); ?></a></div><div class="product-grid">
		<?php if ( $latest_products ) : foreach ( $latest_products as $product ) { kohan_hejab_product_card( $product ); } else : foreach ( array( array( 'title' => 'حلقه روسری', 'image' => 'category-scarf-ring.png' ), array( 'title' => 'گیره روسری', 'image' => 'category-clip.png' ), array( 'title' => 'مگنت', 'image' => 'category-brooch.png' ), array( 'title' => 'گیره آویزدار', 'image' => 'category-lebanese-needle.png' ) ) as $fallback ) : ?><article class="product-card product-card--fallback"><a class="product-card__image" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $fallback['image'] ) ); ?>" width="300" height="300" loading="lazy" alt=""></a><div class="product-card__body"><h3><?php echo esc_html( $fallback['title'] ); ?></h3><div class="product-card__price"><?php esc_html_e( 'مشاهده محصولات', 'kohan-hejab' ); ?></div></div></article><?php endforeach; endif; ?>
	</div></section>

	<?php
	$featured_categories = array(
		array( 'slug' => 'magnetic-scarf-pin', 'title' => 'مگنت', 'english' => 'Magnet', 'image' => 'category-brooch.png', 'url' => home_url( '/product-category/scarf-pin/magnetic-scarf-pin/' ) ),
		array( 'slug' => 'scarf-needle', 'title' => 'سوزن لبنانی', 'english' => 'Lebanese Needle', 'image' => 'category-lebanese-needle.png', 'url' => home_url( '/product-category/scarf-needle/' ) ),
		array( 'slug' => 'clips', 'title' => 'کلیپس', 'english' => 'Clips', 'image' => 'category-clip.png', 'url' => home_url( '/product-category/clips/' ) ),
		array( 'slug' => 'scarf-ring', 'title' => 'حلقه روسری', 'english' => 'Scarf Ring', 'image' => 'category-scarf-ring.png', 'url' => home_url( '/product-category/scarf-ring/' ) ),
	);
	$featured_terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'slug' => wp_list_pluck( $featured_categories, 'slug' ) ) );
	$featured_terms_by_slug = is_wp_error( $featured_terms ) ? array() : wp_list_pluck( $featured_terms, null, 'slug' );
	?>
	<section class="category-showcase" aria-label="<?php esc_attr_e( 'دسته‌بندی‌های منتخب', 'kohan-hejab' ); ?>">
		<div class="shell category-showcase__grid">
			<?php foreach ( $featured_categories as $category ) : $term = $featured_terms_by_slug[ $category['slug'] ] ?? null; $url = $category['url'] ?? ( $term ? get_term_link( $term ) : wc_get_page_permalink( 'shop' ) ); ?>
				<article class="showcase-card">
					<div class="showcase-card__panel"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $category['image'] ) ); ?>" width="150" height="150" alt="" loading="lazy" decoding="async"></div>
					<h2><?php echo esc_html( $category['title'] ); ?></h2>
					<span class="showcase-card__english" lang="en"><?php echo esc_html( $category['english'] ); ?></span>
					<a class="showcase-card__button" href="<?php echo esc_url( is_wp_error( $url ) ? wc_get_page_permalink( 'shop' ) : $url ); ?>"><?php esc_html_e( 'مشاهده محصولات', 'kohan-hejab' ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<?php if ( function_exists( 'wc_get_products' ) ) :
		$latest_product_groups = array(
			'scarf-pin'  => array( 'label' => 'گیره', 'products' => wc_get_products( array( 'status' => 'publish', 'limit' => 5, 'category' => array( 'scarf-pin' ), 'orderby' => 'date', 'order' => 'DESC' ) ) ),
			'scarf-ring' => array( 'label' => 'حلقه', 'products' => wc_get_products( array( 'status' => 'publish', 'limit' => 5, 'category' => array( 'scarf-ring' ), 'orderby' => 'date', 'order' => 'DESC' ) ) ),
			'scarf-needle' => array( 'label' => 'سوزن', 'products' => wc_get_products( array( 'status' => 'publish', 'limit' => 5, 'category' => array( 'scarf-needle' ), 'orderby' => 'date', 'order' => 'DESC' ) ) ),
		);
	?>
	<section class="latest-products" aria-labelledby="latest-products-title" data-latest-products>
		<div class="shell">
			<div class="latest-products__head">
				<div class="latest-products__title"><span class="latest-products__title-icon" aria-hidden="true">▧</span><h2 id="latest-products-title"><?php esc_html_e( 'آخرین محصولات', 'kohan-hejab' ); ?></h2></div>
				<div class="latest-products__tabs" role="tablist" aria-label="<?php esc_attr_e( 'فیلتر آخرین محصولات', 'kohan-hejab' ); ?>">
					<?php foreach ( $latest_product_groups as $key => $group ) : ?><button type="button" role="tab" data-product-tab="<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo esc_attr( 'scarf-pin' === $key ? 'true' : 'false' ); ?>"><?php echo esc_html( $group['label'] ); ?></button><?php endforeach; ?>
				</div>
				<div class="latest-products__arrows"><button type="button" data-products-scroll="next" aria-label="<?php esc_attr_e( 'محصولات بعدی', 'kohan-hejab' ); ?>">‹</button><button type="button" data-products-scroll="previous" aria-label="<?php esc_attr_e( 'محصولات قبلی', 'kohan-hejab' ); ?>">›</button></div>
			</div>
			<?php foreach ( $latest_product_groups as $key => $group ) : ?>
				<div class="latest-products__panel" data-product-panel="<?php echo esc_attr( $key ); ?>"<?php echo 'scarf-pin' === $key ? '' : ' hidden'; ?> role="tabpanel">
					<div class="latest-products__scroller">
						<?php foreach ( $group['products'] as $product ) : ?>
							<article class="latest-product-card">
								<a class="latest-product-card__image" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php if ( $product->is_on_sale() ) : ?><span class="latest-product-card__badge"><?php esc_html_e( 'جدید', 'kohan-hejab' ); ?></span><?php endif; ?><?php echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></a>
								<div class="latest-product-card__content"><h3><a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3><?php if ( wc_review_ratings_enabled() ) : ?><div class="latest-product-card__rating"><?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ) ); ?></div><?php endif; ?><div class="latest-product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div><?php kohan_hejab_loop_cart_button( $product, 'latest-product-card__add' ); ?></div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<section class="community-section shell" aria-label="<?php esc_attr_e( 'کانال‌های ارتباطی کهن حجاب', 'kohan-hejab' ); ?>">
		<article class="community-banner community-banner--telegram"><div><h2><?php esc_html_e( 'عضویت در گروه تلگرام', 'kohan-hejab' ); ?></h2><p><?php esc_html_e( 'با عضویت در گروه تلگرام ما از آخرین کالاهای موجود و قیمت‌ها باخبر شوید!', 'kohan-hejab' ); ?></p></div><a href="<?php echo esc_url( get_theme_mod( 'kohan_telegram_url', 'https://t.me/kohangp' ) ); ?>" rel="noopener"><span aria-hidden="true">➤</span><?php esc_html_e( 'عضویت در گروه تلگرام کهن حجاب', 'kohan-hejab' ); ?></a></article>
		<article class="community-banner community-banner--eitaa"><div><h2><?php esc_html_e( 'عضویت در گروه ایتا', 'kohan-hejab' ); ?></h2><p><?php esc_html_e( 'با عضویت در گروه ایتا ما از آخرین کالاهای موجود و قیمت‌ها باخبر شوید!', 'kohan-hejab' ); ?></p></div><a href="<?php echo esc_url( get_theme_mod( 'kohan_eitaa_url', 'https://eitaa.com/kohanhejab' ) ); ?>" rel="noopener"><span aria-hidden="true">➤</span><?php esc_html_e( 'عضویت در گروه ایتا کهن حجاب', 'kohan-hejab' ); ?></a></article>
	</section>

	<?php $best_sellers = function_exists( 'wc_get_products' ) ? wc_get_products( array( 'status' => 'publish', 'limit' => 5, 'orderby' => 'popularity', 'order' => 'DESC' ) ) : array(); ?>
	<section class="best-seller-section" aria-labelledby="best-seller-title" data-product-row>
		<div class="shell best-seller-section__layout">
			<aside class="best-seller-intro"><div class="best-seller-intro__art"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/category-laleh.png' ) ); ?>" width="150" height="150" alt="" loading="lazy" decoding="async"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/category-scarf-ring.png' ) ); ?>" width="150" height="150" alt="" loading="lazy" decoding="async"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/category-brooch.png' ) ); ?>" width="150" height="150" alt="" loading="lazy" decoding="async"></div><h2 id="best-seller-title"><?php esc_html_e( 'پرفروش‌ها', 'kohan-hejab' ); ?></h2><span lang="en">Best Seller</span></aside>
			<div class="best-seller-products"><div class="best-seller-products__head"><h2><?php esc_html_e( 'پرفروش‌ترین‌ها', 'kohan-hejab' ); ?></h2><div><button type="button" data-row-scroll="next" aria-label="<?php esc_attr_e( 'محصولات بعدی', 'kohan-hejab' ); ?>">‹</button><button type="button" data-row-scroll="previous" aria-label="<?php esc_attr_e( 'محصولات قبلی', 'kohan-hejab' ); ?>">›</button></div></div><div class="best-seller-products__scroller" data-row-scroller><?php if ( $best_sellers ) : foreach ( $best_sellers as $product ) : ?><article class="best-seller-card"><a class="best-seller-card__image" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></a><div class="best-seller-card__content"><h3><a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3><?php if ( wc_review_ratings_enabled() ) : ?><div class="best-seller-card__rating"><?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ) ); ?></div><?php endif; ?><div class="best-seller-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div><?php kohan_hejab_loop_cart_button( $product, 'best-seller-card__add' ); ?></div></article><?php endforeach; else : foreach ( array( array( 'title' => 'گیره روسری نگین‌دار', 'image' => 'category-lebanese-needle.png' ), array( 'title' => 'گیره روسری آویزدار', 'image' => 'category-scarf-ring.png' ), array( 'title' => 'گیره روسری لاله', 'image' => 'category-laleh.png' ) ) as $fallback ) : ?><article class="best-seller-card best-seller-card--fallback"><a class="best-seller-card__image" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $fallback['image'] ) ); ?>" width="300" height="240" loading="lazy" alt=""></a><div class="best-seller-card__content"><h3><?php echo esc_html( $fallback['title'] ); ?></h3><div class="best-seller-card__price"><?php esc_html_e( 'مشاهده محصولات', 'kohan-hejab' ); ?></div></div></article><?php endforeach; endif; ?></div></div>
		</div>
	</section>
	

	<section class="about-manufacturing" aria-labelledby="about-manufacturing-title">
		<div class="shell about-manufacturing__layout">
			<div class="about-manufacturing__panel">
				<div class="about-manufacturing__copy"><span class="eyebrow"><?php esc_html_e( 'Kohan Hejab', 'kohan-hejab' ); ?></span><h2 id="about-manufacturing-title"><?php esc_html_e( 'درباره تولیدی کهن', 'kohan-hejab' ); ?></h2><p><?php esc_html_e( 'فروشگاه کهن از سال ۷۲ فعالیت خود را آغاز نموده و از سال ۸۹ با توجه به نیاز جامعه در زمینه حجاب و عفاف، به‌صورت تخصصی تهیه و توزیع ملزومات حجاب را در دستور کار خود قرار داد. از سال ۹۶ تمامی اجناس در کارگاه کهن تولید شد و امروز با بیش از ۳۲ سال تجربه، باکیفیت‌ترین ملزومات حجاب را با تنوع بالا تولید و عرضه می‌کنیم.', 'kohan-hejab' ); ?></p><a class="about-manufacturing__contact" href="<?php echo esc_url( home_url( '/تماس-با-ما/' ) ); ?>"><span aria-hidden="true">♧</span><?php esc_html_e( 'تماس با ما', 'kohan-hejab' ); ?></a></div>
				<div class="about-manufacturing__stats"><div><strong>۳۲+</strong><span><?php esc_html_e( 'سال سابقه', 'kohan-hejab' ); ?></span></div><div><strong>۹۷٪</strong><span><?php esc_html_e( 'رضایت مشتریان', 'kohan-hejab' ); ?></span></div><div><strong><?php esc_html_e( 'با افتخار، تولید ملی', 'kohan-hejab' ); ?></strong><span><?php esc_html_e( 'تولیدکننده برتر کشور', 'kohan-hejab' ); ?></span></div></div>
			</div>
			<figure class="about-manufacturing__visual"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/about-manufacturing.png' ) ); ?>" width="1024" height="1536" alt="<?php esc_attr_e( 'پارچه و سنجاق‌های زینتی کهن حجاب', 'kohan-hejab' ); ?>" loading="lazy" decoding="async"></figure>
		</div>
	</section>

	<section class="trust-section" aria-label="<?php esc_attr_e( 'مزیت‌های خرید از کهن حجاب', 'kohan-hejab' ); ?>">
		<div class="trust-card">
			<img class="trust-card__icon" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/delivery-icon.png' ) ); ?>" width="256" height="256" alt="" loading="lazy" decoding="async">
			<h2><?php esc_html_e( 'ارسال به سراسر ایران', 'kohan-hejab' ); ?></h2>
			<p><?php esc_html_e( 'کهن حجاب با ارسال روزانه به سراسر ایران و کشورهای مسلمان', 'kohan-hejab' ); ?><span class="trust-card__rule" aria-hidden="true"></span><?php esc_html_e( 'دسترسی ۲۴ ساعته و پشتیبانی فعال', 'kohan-hejab' ); ?></p>
		</div>
		<div class="trust-card trust-card--ornament">
			<img class="trust-card__icon" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/price-tag-icon.png' ) ); ?>" width="256" height="256" alt="" loading="lazy" decoding="async">
			<h2><?php esc_html_e( 'تضمین کمترین قیمت محصولات', 'kohan-hejab' ); ?></h2>
			<p><?php esc_html_e( 'تولید و پخش بدون واسطه در سطح بازار؛ تضمین کمترین قیمت با بالاترین کیفیت', 'kohan-hejab' ); ?></p>
		</div>
		<div class="trust-card">
			<img class="trust-card__icon" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/guarantee-icon.png' ) ); ?>" width="256" height="256" alt="" loading="lazy" decoding="async">
			<h2><?php esc_html_e( 'محصولات انحصاری برند کهن', 'kohan-hejab' ); ?></h2>
			<p><?php esc_html_e( 'اولین تولیدکننده در ایران که به‌صورت انحصاری بیش از ۳ مدل محصول حجاب را تولید و پخش می‌کند', 'kohan-hejab' ); ?></p>
		</div>
	</section>
</main>
