<?php
/**
 * Single article template.
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$post_id        = get_the_ID();
	$categories     = get_the_category( $post_id );
	$posts_page_id  = (int) get_option( 'page_for_posts' );
	$articles_url   = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/?post_type=post' );
	$article_words  = preg_split( '/\s+/u', trim( wp_strip_all_tags( get_the_content() ) ) );
	$reading_time   = max( 1, (int) ceil( count( array_filter( (array) $article_words ) ) / 180 ) );
	$shop_categories = taxonomy_exists( 'product_cat' ) ? get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'parent'     => 0,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	) : array();
	$shop_categories = is_wp_error( $shop_categories ) ? array() : $shop_categories;

	$sidebar_posts = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'post__not_in'        => array( $post_id ),
			'ignore_sticky_posts' => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		)
	);
	?>
	<main id="main-content" class="article-page">
		<div class="shell">
			<nav class="article-page__breadcrumb" aria-label="<?php esc_attr_e( 'مسیر راهنما', 'kohan-hejab' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'kohan-hejab' ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( $articles_url ); ?>"><?php esc_html_e( 'مقالات', 'kohan-hejab' ); ?></a>
				<span aria-hidden="true">/</span>
				<strong><?php the_title(); ?></strong>
			</nav>

			<div class="article-page__layout">
				<article <?php post_class( 'article-entry' ); ?>>
					<header class="article-entry__header">
						<?php if ( $categories ) : ?>
							<div class="article-entry__categories"><?php echo wp_kses_post( get_the_category_list( '، ' ) ); ?></div>
						<?php endif; ?>
						<h1><?php the_title(); ?></h1>
						<div class="article-entry__meta">
							<span><?php printf( esc_html__( 'نویسنده: %s', 'kohan-hejab' ), esc_html( get_the_author() ) ); ?></span>
							<span><?php echo esc_html( get_the_date() ); ?></span>
							<span><?php printf( esc_html__( '%s دقیقه مطالعه', 'kohan-hejab' ), esc_html( $reading_time ) ); ?></span>
						</div>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="article-entry__featured-image">
							<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
						</figure>
					<?php endif; ?>

					<div class="article-entry__content">
						<?php the_content(); ?>
					</div>

					<?php $tags = get_the_tags(); ?>
					<?php if ( $tags ) : ?>
						<footer class="article-entry__tags">
							<strong><?php esc_html_e( 'برچسب‌ها:', 'kohan-hejab' ); ?></strong>
							<?php foreach ( $tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
							<?php endforeach; ?>
						</footer>
					<?php endif; ?>

					<?php if ( comments_open() || get_comments_number() ) : ?>
						<section class="article-entry__comments">
							<?php comments_template(); ?>
						</section>
					<?php endif; ?>
				</article>

				<aside class="article-sidebar" aria-label="<?php esc_attr_e( 'سایدبار مقالات', 'kohan-hejab' ); ?>">
					<section class="article-sidebar__card article-sidebar__card--categories">
						<h2><?php esc_html_e( 'دسته‌بندی‌های فروشگاه', 'kohan-hejab' ); ?></h2>
						<?php if ( $shop_categories ) : ?>
							<ul>
								<?php foreach ( $shop_categories as $shop_category ) : ?>
									<?php $shop_category_url = get_term_link( $shop_category ); ?>
									<?php if ( is_wp_error( $shop_category_url ) ) { continue; } ?>
									<li><a href="<?php echo esc_url( $shop_category_url ); ?>"><?php echo esc_html( $shop_category->name ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<p class="article-sidebar__empty"><?php esc_html_e( 'دسته‌بندی فروشگاهی برای نمایش وجود ندارد.', 'kohan-hejab' ); ?></p>
						<?php endif; ?>
					</section>

					<section class="article-sidebar__card article-sidebar__card--posts">
						<div class="article-sidebar__heading"><h2><?php esc_html_e( 'آخرین مقالات', 'kohan-hejab' ); ?></h2><a href="<?php echo esc_url( $articles_url ); ?>"><?php esc_html_e( 'همه', 'kohan-hejab' ); ?></a></div>
						<?php if ( $sidebar_posts->have_posts() ) : ?>
							<ul class="article-sidebar__posts">
								<?php while ( $sidebar_posts->have_posts() ) : $sidebar_posts->the_post(); ?>
									<li>
										<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
											<span class="article-sidebar__thumbnail">
												<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); } else { ?><span aria-hidden="true">✦</span><?php } ?>
											</span>
											<span><strong><?php the_title(); ?></strong><small><?php echo esc_html( get_the_date() ); ?></small></span>
										</a>
									</li>
								<?php endwhile; ?>
							</ul>
						<?php else : ?>
							<p class="article-sidebar__empty"><?php esc_html_e( 'هنوز مقالهٔ دیگری منتشر نشده است.', 'kohan-hejab' ); ?></p>
						<?php endif; ?>
					</section>

					<section class="article-sidebar__card article-sidebar__card--shop">
						<span aria-hidden="true">✦</span>
						<h2><?php esc_html_e( 'ملزومات حجاب کهن', 'kohan-hejab' ); ?></h2>
						<p><?php esc_html_e( 'محصولات کاربردی را مستقیم از فروشگاه ببینید.', 'kohan-hejab' ); ?></p>
						<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'مشاهده فروشگاه', 'kohan-hejab' ); ?></a>
					</section>
				</aside>
			</div>
		</div>
	</main>
	<?php
	wp_reset_postdata();
endwhile;

get_footer();
