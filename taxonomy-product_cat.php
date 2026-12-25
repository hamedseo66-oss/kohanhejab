<?php
/**
 * Product category archive.
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_query         = $GLOBALS['wp_query'];
$current_category = get_queried_object();
$current_page     = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'product-page' ) );
$max_pages        = isset( $wp_query->max_num_pages ) ? max( 1, (int) $wp_query->max_num_pages ) : 1;
$products_per_page = absint( $wp_query->get( 'posts_per_page' ) );
$products_per_page = $products_per_page ? $products_per_page : absint( apply_filters( 'loop_shop_per_page', wc_get_default_products_per_row() * wc_get_default_product_rows_per_page() ) );
$categories       = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'parent'     => 0,
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
	)
);

if ( ! empty( $current_category->term_id ) ) {
	$children = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'parent'     => $current_category->term_id,
			'orderby'    => 'menu_order',
			'order'      => 'ASC',
		)
	);

	if ( ! is_wp_error( $children ) && $children ) {
		$categories = $children;
	}
}
?>
<main id="main-content" class="product-category-page">
	<div class="shell">
		<nav class="product-category-page__breadcrumb" aria-label="<?php esc_attr_e( 'مسیر راهنما', 'kohan-hejab' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'kohan-hejab' ); ?></a><span>/</span><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'فروشگاه', 'kohan-hejab' ); ?></a><span>/</span><strong><?php single_term_title(); ?></strong>
		</nav>

		<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
			<section class="product-category-nav" aria-label="<?php esc_attr_e( 'دسته‌بندی‌های فروشگاه', 'kohan-hejab' ); ?>">
				<div class="product-category-nav__scroller">
					<?php foreach ( $categories as $category ) : ?>
						<?php $thumbnail_id = absint( get_term_meta( $category->term_id, 'thumbnail_id', true ) ); ?>
						<a class="product-category-nav__item<?php echo (int) $category->term_id === (int) $current_category->term_id ? ' is-current' : ''; ?>" href="<?php echo esc_url( get_term_link( $category ) ); ?>">
							<span class="product-category-nav__image"><?php echo $thumbnail_id ? wp_get_attachment_image( $thumbnail_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ) : '<span aria-hidden="true">✦</span>'; ?></span>
							<strong><?php echo esc_html( $category->name ); ?></strong>
							<small><?php printf( esc_html__( '%s محصول', 'kohan-hejab' ), esc_html( number_format_i18n( $category->count ) ) ); ?></small>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<div class="product-category-page__toolbar">
			<h1><?php single_term_title(); ?></h1>
			<div class="product-category-page__toolbar-actions">
				<?php woocommerce_result_count(); ?>
				<?php woocommerce_catalog_ordering(); ?>
			</div>
		</div>

		<div class="product-category-page__layout">
			<aside class="product-category-filter" aria-label="<?php esc_attr_e( 'فیلترهای فروشگاه', 'kohan-hejab' ); ?>">
				<h2><?php esc_html_e( 'فیلترهای فروشگاه', 'kohan-hejab' ); ?></h2>
				<?php if ( is_active_sidebar( 'woocommerce-sidebar' ) ) : ?>
					<?php dynamic_sidebar( 'woocommerce-sidebar' ); ?>
				<?php else : ?>
					<div class="product-category-filter__block"><h3><?php esc_html_e( 'دسته‌بندی‌ها', 'kohan-hejab' ); ?></h3><ul><?php wp_list_categories( array( 'taxonomy' => 'product_cat', 'title_li' => '', 'hide_empty' => false ) ); ?></ul></div>
				<?php endif; ?>
			</aside>

			<div class="product-category-page__products">
				<?php if ( woocommerce_product_loop() ) : ?>
					<?php woocommerce_product_loop_start(); ?>
						<?php while ( have_posts() ) : ?>
							<?php the_post(); ?>
							<?php $product = wc_get_product( get_the_ID() ); ?>
							<?php if ( $product ) : ?>
								<?php kohan_hejab_product_category_card( $product ); ?>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php woocommerce_product_loop_end(); ?>
					<div class="product-category-pagination-fallback">
						<?php woocommerce_pagination(); ?>
					</div>
					<?php if ( $max_pages > $current_page ) : ?>
						<div class="product-category-infinite-scroll" data-product-category-infinite-scroll data-term-id="<?php echo esc_attr( $current_category->term_id ); ?>" data-next-page="<?php echo esc_attr( $current_page + 1 ); ?>" data-max-pages="<?php echo esc_attr( $max_pages ); ?>" data-per-page="<?php echo esc_attr( $products_per_page ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'kohan_category_infinite_scroll' ) ); ?>">
							<p class="product-category-infinite-scroll__status" data-infinite-scroll-status aria-live="polite"><?php esc_html_e( 'برای دیدن محصولات بیشتر، پایین بروید.', 'kohan-hejab' ); ?></p>
							<button class="button product-category-infinite-scroll__button" type="button" data-infinite-scroll-button><?php esc_html_e( 'نمایش محصولات بیشتر', 'kohan-hejab' ); ?></button>
							<span class="product-category-infinite-scroll__sentinel" data-infinite-scroll-sentinel aria-hidden="true"></span>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<p class="product-category-page__empty"><?php esc_html_e( 'محصولی در این دسته‌بندی پیدا نشد.', 'kohan-hejab' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<?php $description = term_description( $current_category->term_id, 'product_cat' ); ?>
		<?php if ( $description ) : ?>
			<section class="product-category-description">
				<h2><?php echo esc_html( $current_category->name ); ?></h2>
				<div class="product-category-description__content"><?php echo wp_kses_post( $description ); ?></div>
			</section>
		<?php endif; ?>
	</div>
</main>
<?php get_footer();
