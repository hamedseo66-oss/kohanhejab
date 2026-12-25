<?php
/**
 * Custom WooCommerce shop landing page.
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

get_header();

$shop_query       = $GLOBALS['wp_query'];
$current_page     = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'product-page' ) );
$max_pages        = isset( $shop_query->max_num_pages ) ? max( 1, (int) $shop_query->max_num_pages ) : 1;
$products_per_page = absint( $shop_query->get( 'posts_per_page' ) );
$products_per_page = $products_per_page ? $products_per_page : absint( apply_filters( 'loop_shop_per_page', wc_get_default_products_per_row() * wc_get_default_product_rows_per_page() ) );
$current_orderby  = isset( $_GET['orderby'] ) && is_scalar( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
$shop_id          = wc_get_page_id( 'shop' );
$categories       = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'parent'     => 0,
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
	)
);
$shop_content = $shop_id > 0 ? get_post_field( 'post_content', $shop_id ) : '';
?>
<main id="main-content" class="shop-page">
	<div class="shell">
		<nav class="shop-page__breadcrumb" aria-label="<?php esc_attr_e( 'مسیر راهنما', 'kohan-hejab' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'kohan-hejab' ); ?></a><span>/</span><strong><?php esc_html_e( 'فروشگاه', 'kohan-hejab' ); ?></strong>
		</nav>

		<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
			<section class="shop-category-nav" aria-label="<?php esc_attr_e( 'دسته‌بندی‌های فروشگاه', 'kohan-hejab' ); ?>">
				<div class="shop-category-nav__scroller">
					<?php foreach ( $categories as $category ) : ?>
						<?php if ( 'تمامی کالا ها' === trim( $category->name ) ) { continue; } ?>
						<?php $thumbnail_id = absint( get_term_meta( $category->term_id, 'thumbnail_id', true ) ); ?>
						<a class="shop-category-nav__item" href="<?php echo esc_url( get_term_link( $category ) ); ?>">
							<span class="shop-category-nav__image">
								<?php echo $thumbnail_id ? wp_get_attachment_image( $thumbnail_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ) : '<span aria-hidden="true">✦</span>'; ?>
							</span>
							<strong><?php echo esc_html( $category->name ); ?></strong>
							<small><?php printf( esc_html__( '%s محصول', 'kohan-hejab' ), esc_html( number_format_i18n( $category->count ) ) ); ?></small>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<div class="shop-page__toolbar">
			<h1><?php echo esc_html( $shop_id > 0 ? get_the_title( $shop_id ) : __( 'فروشگاه', 'kohan-hejab' ) ); ?></h1>
			<div class="shop-page__toolbar-actions">
				<?php woocommerce_result_count(); ?>
				<?php woocommerce_catalog_ordering(); ?>
			</div>
		</div>

		<div class="shop-page__layout">
			<aside class="shop-filter" aria-label="<?php esc_attr_e( 'فیلترهای فروشگاه', 'kohan-hejab' ); ?>">
				<h2><?php esc_html_e( 'فیلترهای فروشگاه', 'kohan-hejab' ); ?></h2>
				<?php if ( is_active_sidebar( 'woocommerce-sidebar' ) ) : ?>
					<?php dynamic_sidebar( 'woocommerce-sidebar' ); ?>
				<?php else : ?>
					<div class="shop-filter__block">
						<h3><?php esc_html_e( 'دسته‌بندی‌ها', 'kohan-hejab' ); ?></h3>
						<ul><?php wp_list_categories( array( 'taxonomy' => 'product_cat', 'title_li' => '', 'hide_empty' => false ) ); ?></ul>
					</div>
				<?php endif; ?>
			</aside>

			<section class="shop-products" aria-label="<?php esc_attr_e( 'محصولات فروشگاه', 'kohan-hejab' ); ?>">
				<?php if ( woocommerce_product_loop() ) : ?>
					<?php woocommerce_product_loop_start(); ?>
						<?php while ( have_posts() ) : ?>
							<?php the_post(); ?>
							<?php $product = wc_get_product( get_the_ID() ); ?>
							<?php if ( $product ) : ?>
								<?php kohan_hejab_shop_product_card( $product ); ?>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php woocommerce_product_loop_end(); ?>
					<div class="shop-pagination-fallback">
						<?php woocommerce_pagination(); ?>
					</div>
					<?php if ( $max_pages > $current_page ) : ?>
						<div class="shop-infinite-scroll" data-shop-infinite-scroll data-next-page="<?php echo esc_attr( $current_page + 1 ); ?>" data-max-pages="<?php echo esc_attr( $max_pages ); ?>" data-per-page="<?php echo esc_attr( $products_per_page ); ?>" data-orderby="<?php echo esc_attr( $current_orderby ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'kohan_shop_infinite_scroll' ) ); ?>">
							<p class="shop-infinite-scroll__status" data-infinite-scroll-status><?php esc_html_e( 'برای دیدن محصولات بیشتر، پایین بروید.', 'kohan-hejab' ); ?></p>
							<button class="button shop-infinite-scroll__button" type="button" data-infinite-scroll-button><?php esc_html_e( 'نمایش محصولات بیشتر', 'kohan-hejab' ); ?></button>
							<span class="shop-infinite-scroll__sentinel" data-infinite-scroll-sentinel aria-hidden="true"></span>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<p class="shop-page__empty"><?php esc_html_e( 'محصولی در فروشگاه پیدا نشد.', 'kohan-hejab' ); ?></p>
				<?php endif; ?>
			</section>
		</div>

		<?php if ( trim( wp_strip_all_tags( $shop_content ) ) ) : ?>
			<section class="shop-description">
				<h2><?php esc_html_e( 'درباره محصولات فروشگاه', 'kohan-hejab' ); ?></h2>
				<div class="shop-description__content"><?php echo apply_filters( 'the_content', $shop_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</section>
		<?php endif; ?>
	</div>
</main>
<?php get_footer();
