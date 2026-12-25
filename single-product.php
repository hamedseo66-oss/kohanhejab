<?php
/**
 * Single product template.
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;
get_header();
global $product;

if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
	get_footer();
	return;
}

$gallery_ids = $product->get_gallery_image_ids();
$main_id     = $product->get_image_id();
if ( $main_id ) {
	array_unshift( $gallery_ids, $main_id );
}
$gallery_ids = array_values( array_unique( array_filter( $gallery_ids ) ) );
$main_full   = $main_id ? wp_get_attachment_image_url( $main_id, 'full' ) : wc_placeholder_img_src( 'full' );
?>
<main id="main-content" class="single-product-page">
	<div class="shell">
		<nav class="single-product-page__breadcrumb" aria-label="مسیر راهنما">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a><span>/</span><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">فروشگاه</a><span>/</span><?php echo wp_kses_post( wc_get_product_category_list( $product->get_id(), ' / ' ) ); ?><span>/</span><strong><?php echo esc_html( $product->get_name() ); ?></strong>
		</nav>

		<section class="single-product-page__main">
			<div class="single-product-page__gallery">
				<div class="single-product-page__main-image">
					<button type="button" class="single-product-page__image-trigger" data-product-lightbox="<?php echo esc_url( $main_full ); ?>" aria-label="<?php esc_attr_e( 'نمایش تصویر محصول در اندازه بزرگ', 'kohan-hejab' ); ?>">
						<?php echo $main_id ? wp_get_attachment_image( $main_id, 'large', false, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async' ) ) : $product->get_image( 'large' ); ?>
						<span class="single-product-page__zoom" aria-hidden="true">⌕</span>
					</button>
				</div>
				<?php if ( count( $gallery_ids ) > 1 ) : ?><div class="single-product-page__thumbs"><?php foreach ( $gallery_ids as $image_id ) : ?><button type="button" data-product-thumb="<?php echo esc_attr( wp_get_attachment_image_url( $image_id, 'large' ) ); ?>" data-product-full="<?php echo esc_attr( wp_get_attachment_image_url( $image_id, 'full' ) ); ?>" aria-label="<?php esc_attr_e( 'نمایش این تصویر', 'kohan-hejab' ); ?>"><?php echo wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'loading' => 'lazy' ) ); ?></button><?php endforeach; ?></div><?php endif; ?>
			</div>

			<div class="single-product-page__summary">
				<h1><?php echo esc_html( $product->get_name() ); ?></h1>
				<?php if ( $product->get_short_description() ) : ?><div class="single-product-page__short-description"><?php echo wp_kses_post( $product->get_short_description() ); ?></div><?php endif; ?>
				<div class="single-product-page__actions"><button type="button" class="single-product-page__wish">♡ افزودن به علاقه‌مندی</button><button type="button" class="single-product-page__compare">مقایسه</button></div>
				<div class="single-product-page__meta"><span>شناسه محصول: <?php echo esc_html( $product->get_sku() ? $product->get_sku() : $product->get_id() ); ?></span><?php echo wp_kses_post( wc_get_product_category_list( $product->get_id(), '، ' ) ); ?></div>
			</div>

			<?php
			$items_per_pack = $product->get_attribute( 'pa_items-per-pack' );
			if ( ! $items_per_pack ) {
				$items_per_pack = $product->get_attribute( 'items-per-pack' );
			}
			?>
			<aside class="single-product-page__buybox">
				<div class="single-product-page__price-label">قیمت محصول</div><div class="single-product-page__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
				<?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?><form class="cart single-product-page__cart" action="<?php echo esc_url( $product->add_to_cart_url() ); ?>" method="post"><div class="quantity" data-quantity-control><button type="button" class="quantity__button" data-quantity-minus aria-label="کم کردن تعداد">−</button><input type="number" name="quantity" value="<?php echo esc_attr( $product->get_min_purchase_quantity() ); ?>" min="<?php echo esc_attr( $product->get_min_purchase_quantity() ); ?>" max="<?php echo esc_attr( $product->get_max_purchase_quantity() > 0 ? $product->get_max_purchase_quantity() : '' ); ?>" step="1" inputmode="numeric"><button type="button" class="quantity__button" data-quantity-plus aria-label="زیاد کردن تعداد">+</button></div><button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="button single-product-page__add">افزودن به سبد خرید</button></form><?php else : ?><a class="button single-product-page__add" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">انتخاب گزینه‌ها</a><?php endif; ?>
				<?php if ( $items_per_pack ) : ?><div class="single-product-page__pack"><span>تعداد در بسته</span><strong><?php echo esc_html( $items_per_pack ); ?></strong><small>عدد</small></div><?php endif; ?>
				<p class="single-product-page__consultation">استعلام قیمت و مشاوره خرید <a href="tel:+989127253025" dir="ltr">09127253025</a></p>
				<div class="single-product-page__stock"><?php echo wp_kses_post( wc_get_stock_html( $product ) ); ?></div>
			</aside>
		</section>

		<section class="single-product-page__benefits"><div><strong>تضمین کیفیت و اصالت</strong><span>تولید و عرضه مستقیم</span></div><div><strong>امکان مرجوعی سفارش</strong><span>طبق شرایط فروشگاه</span></div><div><strong>تضمین بهترین قیمت</strong><span>بدون واسطه</span></div><div><strong>ارسال سریع سفارشات</strong><span>به سراسر کشور</span></div></section>

		<section class="single-product-page__tabs">
			<article><h2>توضیحات محصول</h2><div class="single-product-page__description"><?php echo wp_kses_post( apply_filters( 'the_content', $product->get_description() ? $product->get_description() : 'توضیحات این محصول به‌زودی تکمیل می‌شود.' ) ); ?></div></article>
			<article>
				<h2>اطلاعات محصول</h2>
				<table>
					<?php foreach ( $product->get_attributes() as $attribute ) : ?>
						<?php
						$attribute_values = $attribute->is_taxonomy()
							? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) )
							: $attribute->get_options();
						?>
						<tr>
							<th><?php echo esc_html( wc_attribute_label( $attribute->get_name() ) ); ?></th>
							<td><?php echo esc_html( $attribute_values ? implode( '، ', $attribute_values ) : '—' ); ?></td>
						</tr>
					<?php endforeach; ?>
				</table>
			</article>
		</section>

		<section class="single-product-page__reviews"><h2>دیدگاه کاربران</h2><?php comments_template(); ?></section>
		<?php woocommerce_output_related_products(); ?>
	</div>
	<div class="product-image-lightbox" data-product-lightbox-modal hidden aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'تصویر بزرگ محصول', 'kohan-hejab' ); ?>">
		<button type="button" class="product-image-lightbox__backdrop" data-product-lightbox-close aria-label="<?php esc_attr_e( 'بستن تصویر', 'kohan-hejab' ); ?>"></button>
		<div class="product-image-lightbox__dialog">
			<button type="button" class="product-image-lightbox__close" data-product-lightbox-close aria-label="<?php esc_attr_e( 'بستن', 'kohan-hejab' ); ?>">×</button>
			<img src="" alt="<?php echo esc_attr( $product->get_name() ); ?>" data-product-lightbox-image>
		</div>
	</div>
</main>
<?php get_footer();
