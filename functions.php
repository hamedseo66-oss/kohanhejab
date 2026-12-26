<?php
/**
 * Theme bootstrap for Kohan Hejab.
 *
 * @package KohanHejab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The campaign logic lives in its own file. The readability guard prevents a
 * fatal error if this file reaches the server a moment before its dependency.
 */
$kohan_automatic_discount_file = get_theme_file_path( 'includes/automatic-discount.php' );
if ( is_readable( $kohan_automatic_discount_file ) ) {
	require_once $kohan_automatic_discount_file;
}

define( 'KOHAN_HEJAB_VERSION', '0.2.1' );

/**
 * Bust browser caches whenever a theme asset is replaced.
 *
 * @param string $path Theme-relative asset path.
 * @return string
 */
function kohan_hejab_asset_version( $path ) {
	$file = get_theme_file_path( ltrim( $path, '/' ) );
	return file_exists( $file ) ? (string) filemtime( $file ) : KOHAN_HEJAB_VERSION;
}

function kohan_hejab_setup() {
	load_theme_textdomain( 'kohan-hejab', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 220, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary'        => __( 'منوی اصلی', 'kohan-hejab' ),
			'mobile'         => __( 'منوی موبایل', 'kohan-hejab' ),
			'footer-services' => __( 'فوتر: خدمات', 'kohan-hejab' ),
			'footer-guide'    => __( 'فوتر: راهنما', 'kohan-hejab' ),
		)
	);
}
add_action( 'after_setup_theme', 'kohan_hejab_setup' );

function kohan_hejab_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'kohan-hejab', get_stylesheet_uri(), array(), kohan_hejab_asset_version( 'style.css' ) );
	wp_enqueue_style( 'kohan-global', $uri . '/assets/css/global.css', array( 'kohan-hejab' ), kohan_hejab_asset_version( 'assets/css/global.css' ) );
	wp_enqueue_style( 'kohan-product-status', $uri . '/assets/css/product-status.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/product-status.css' ) );

	if ( is_404() ) {
		wp_enqueue_style( 'kohan-not-found', $uri . '/assets/css/404.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/404.css' ) );
	}
	if ( is_front_page() ) {
		wp_enqueue_style( 'kohan-home', $uri . '/assets/css/home.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/home.css' ) );
	}
	if ( is_page_template( 'template-page/about.php' ) || is_page_template( 'about-kohan-hejab.php' ) || is_page( 'درباره-ما' ) ) {
		wp_enqueue_style( 'kohan-about', $uri . '/assets/css/about.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/about.css' ) );
	}
	if ( is_page_template( 'template-page/contact.php' ) || is_page( 'تماس-با-ما' ) ) {
		wp_enqueue_style( 'kohan-contact', $uri . '/assets/css/contact.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/contact.css' ) );
	}
	if ( is_singular( 'post' ) ) {
		wp_enqueue_style( 'kohan-article', $uri . '/assets/css/article.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/article.css' ) );
	}
	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		wp_enqueue_style( 'kohan-product-category', $uri . '/assets/css/product-category.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/product-category.css' ) );
		wp_enqueue_style( 'kohan-product-category-pagination', $uri . '/assets/css/product-category-pagination.css', array( 'kohan-product-category' ), kohan_hejab_asset_version( 'assets/css/product-category-pagination.css' ) );
		wp_enqueue_script( 'kohan-product-category-infinite-scroll', $uri . '/assets/js/product-category-infinite-scroll.js', array(), kohan_hejab_asset_version( 'assets/js/product-category-infinite-scroll.js' ), true );
		wp_localize_script(
			'kohan-product-category-infinite-scroll',
			'kohanCategoryInfiniteScroll',
			array(
				'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
				'loadingText' => __( 'در حال بارگذاری محصولات…', 'kohan-hejab' ),
				'errorText'   => __( 'بارگذاری انجام نشد؛ دوباره تلاش کنید.', 'kohan-hejab' ),
				'endText'     => __( 'همهٔ محصولات این دسته‌بندی نمایش داده شد.', 'kohan-hejab' ),
			)
		);
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		wp_enqueue_style( 'kohan-shop', $uri . '/assets/css/shop.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/shop.css' ) );
		wp_enqueue_script( 'kohan-shop-infinite-scroll', $uri . '/assets/js/shop-infinite-scroll.js', array(), kohan_hejab_asset_version( 'assets/js/shop-infinite-scroll.js' ), true );
		wp_localize_script(
			'kohan-shop-infinite-scroll',
			'kohanShopInfiniteScroll',
			array(
				'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
				'loadingText' => __( 'در حال بارگذاری محصولات…', 'kohan-hejab' ),
				'errorText'   => __( 'بارگذاری انجام نشد؛ دوباره تلاش کنید.', 'kohan-hejab' ),
				'endText'     => __( 'همهٔ محصولات فروشگاه نمایش داده شد.', 'kohan-hejab' ),
			)
		);
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		wp_enqueue_style( 'kohan-cart', $uri . '/assets/css/cart.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/cart.css' ) );
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() && ! is_wc_endpoint_url( 'order-pay' ) ) {
		wp_enqueue_style( 'kohan-checkout', $uri . '/assets/css/checkout.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/checkout.css' ) );
	}
	if ( is_page_template( 'template-page/wholesale.php' ) || is_page( array( 'hijab-magnet-pin', 'wholesale-purchase' ) ) ) {
		wp_enqueue_style( 'kohan-wholesale', $uri . '/assets/css/wholesale.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/wholesale.css' ) );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'kohan-product', $uri . '/assets/css/product.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/product.css' ) );
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		wp_enqueue_style( 'kohan-account', $uri . '/assets/css/my-account.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/my-account.css' ) );
		if ( ! is_user_logged_in() ) {
			wp_enqueue_style( 'kohan-account-login', $uri . '/assets/css/account-login.css', array( 'kohan-account' ), kohan_hejab_asset_version( 'assets/css/account-login.css' ) );
			wp_enqueue_style( 'kohan-account-sms-login', $uri . '/assets/css/account-sms-login.css', array( 'kohan-account-login' ), kohan_hejab_asset_version( 'assets/css/account-sms-login.css' ) );
		}
	}
	wp_enqueue_style( 'kohan-offer-modal', $uri . '/assets/css/offer-modal.css', array( 'kohan-global' ), kohan_hejab_asset_version( 'assets/css/offer-modal.css' ) );

	wp_enqueue_script( 'kohan-theme', $uri . '/assets/js/theme.js', array(), kohan_hejab_asset_version( 'assets/js/theme.js' ), true );
	wp_localize_script(
		'kohan-theme',
		'kohanTheme',
		array(
			'ajaxAddToCartUrl' => esc_url_raw( add_query_arg( 'wc-ajax', 'add_to_cart', home_url( '/' ) ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'kohan_hejab_assets' );

function kohan_hejab_page_templates( $template ) {
	if ( function_exists( 'is_account_page' ) && is_account_page() && ! is_user_logged_in() ) {
		return get_theme_file_path( 'template-page/my-account-login.php' );
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return get_theme_file_path( 'template-page/shop.php' );
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return get_theme_file_path( 'template-page/cart.php' );
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() && ! is_wc_endpoint_url( 'order-pay' ) ) {
		return get_theme_file_path( 'template-page/checkout.php' );
	}
	if ( is_page_template( 'template-page/wholesale.php' ) || is_page( array( 'hijab-magnet-pin', 'wholesale-purchase' ) ) ) {
		return get_theme_file_path( 'template-page/wholesale.php' );
	}
	if ( is_page_template( 'template-page/about.php' ) || is_page_template( 'about-kohan-hejab.php' ) || is_page( 'درباره-ما' ) ) {
		return get_theme_file_path( 'template-page/about.php' );
	}
	if ( is_page_template( 'template-page/contact.php' ) || is_page( 'تماس-با-ما' ) ) {
		return get_theme_file_path( 'template-page/contact.php' );
	}

	return $template;
}
// Run after WooCommerce's template loader so the shop landing remains in control.
add_filter( 'template_include', 'kohan_hejab_page_templates', 100 );

function kohan_hejab_body_classes( $classes ) {
	$classes[] = 'kohan-theme';
	return $classes;
}
add_filter( 'body_class', 'kohan_hejab_body_classes' );

/**
 * Normalize Iranian mobile numbers before WooCommerce and payment-gateway validation.
 * Accepts Persian/Arabic digits plus 09..., 9..., 98..., +98... and stores 09XXXXXXXXX.
 */
function kohan_hejab_normalize_iran_phone( $phone ) {
	$phone = strtr(
		(string) $phone,
		array(
			'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
			'۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
			'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
			'٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
		)
	);
	$phone = preg_replace( '/\D+/', '', $phone );

	if ( str_starts_with( $phone, '0098' ) ) {
		$phone = '0' . substr( $phone, 4 );
	} elseif ( str_starts_with( $phone, '98' ) && 12 === strlen( $phone ) ) {
		$phone = '0' . substr( $phone, 2 );
	} elseif ( 10 === strlen( $phone ) && str_starts_with( $phone, '9' ) ) {
		$phone = '0' . $phone;
	}

	return $phone;
}

/**
 * Find a valid mobile saved by SMS-login plugins when billing_phone is empty.
 */
function kohan_hejab_get_customer_mobile( $user_id = 0 ) {
	$user_id = $user_id ? absint( $user_id ) : get_current_user_id();
	if ( ! $user_id ) {
		return '';
	}

	$user       = get_userdata( $user_id );
	$candidates = array();
	$known_keys = array(
		'billing_phone', 'mobile', 'phone', 'mobile_number', 'phone_number',
		'user_mobile', 'user_phone', 'smsir_mobile', 'smsir_phone',
		'wp_sms_mobile', 'digits_phone', 'digits_phone_no',
	);

	foreach ( $known_keys as $key ) {
		$candidates[] = get_user_meta( $user_id, $key, true );
	}
	if ( $user ) {
		$candidates[] = $user->user_login;
	}

	foreach ( get_user_meta( $user_id ) as $key => $values ) {
		if ( preg_match( '/(?:mobile|phone|telephone|sms)/i', (string) $key ) ) {
			foreach ( (array) $values as $value ) {
				$candidates[] = maybe_unserialize( $value );
			}
		}
	}

	foreach ( $candidates as $candidate ) {
		if ( ! is_scalar( $candidate ) ) {
			continue;
		}
		$mobile = kohan_hejab_normalize_iran_phone( $candidate );
		if ( preg_match( '/^09\d{9}$/', $mobile ) ) {
			return $mobile;
		}
	}

	return '';
}

function kohan_hejab_normalize_checkout_phone( $posted_data ) {
	$phone = isset( $posted_data['billing_phone'] ) ? kohan_hejab_normalize_iran_phone( $posted_data['billing_phone'] ) : '';
	$posted_data['billing_phone'] = $phone ?: kohan_hejab_get_customer_mobile();

	return $posted_data;
}
add_filter( 'woocommerce_checkout_posted_data', 'kohan_hejab_normalize_checkout_phone', 1 );

/**
 * Some Iranian checkout plugins validate the raw AJAX request instead of
 * WooCommerce's normalized posted data. Normalize that raw value first too.
 */
function kohan_hejab_normalize_checkout_phone_request() {
	if ( isset( $_POST['billing_phone'] ) && is_scalar( $_POST['billing_phone'] ) ) {
		$phone = kohan_hejab_normalize_iran_phone( wp_unslash( $_POST['billing_phone'] ) );
		$_POST['billing_phone'] = $phone ?: kohan_hejab_get_customer_mobile();
	}
}
add_action( 'wp_loaded', 'kohan_hejab_normalize_checkout_phone_request', 1 );

function kohan_hejab_normalize_checkout_phone_prefill( $value, $input ) {
	if ( 'billing_phone' !== $input ) {
		return $value;
	}

	$phone = kohan_hejab_normalize_iran_phone( $value );
	return $phone ?: kohan_hejab_get_customer_mobile();
}
add_filter( 'woocommerce_checkout_get_value', 'kohan_hejab_normalize_checkout_phone_prefill', 20, 2 );

function kohan_hejab_checkout_phone_field( $fields ) {
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['placeholder'] = '۰۹۱۲۳۴۵۶۷۸۹';
		$fields['billing']['billing_phone']['custom_attributes']['inputmode'] = 'numeric';
		$fields['billing']['billing_phone']['custom_attributes']['autocomplete'] = 'tel';
	}

	/* Email and postal code are collected when available, but must not block checkout. */
	foreach ( array( 'billing_email', 'billing_postcode' ) as $field_key ) {
		if ( isset( $fields['billing'][ $field_key ] ) ) {
			$fields['billing'][ $field_key ]['required'] = false;
		}
	}

	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['label'] = __( 'آدرس ایمیل', 'kohan-hejab' );
	}
	if ( isset( $fields['billing']['billing_postcode'] ) ) {
		$fields['billing']['billing_postcode']['label'] = __( 'کدپستی (بدون فاصله و با اعداد انگلیسی)', 'kohan-hejab' );
	}

	if ( isset( $fields['shipping']['shipping_postcode'] ) ) {
		$fields['shipping']['shipping_postcode']['required'] = false;
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'kohan_hejab_checkout_phone_field', 9999 );

/**
 * Keep optional checkout fields optional in the final form markup.
 *
 * WooCommerce applies its country locale in JavaScript after the checkout
 * fields filter. This final form-field filter removes the asterisk in the
 * HTML, while the locale filter below prevents JavaScript from adding it back.
 */
function kohan_hejab_optional_checkout_field_args( $args, $key, $value ) {
	if ( ! in_array( $key, array( 'billing_email', 'billing_postcode', 'shipping_postcode' ), true ) ) {
		return $args;
	}

	$args['required'] = false;
	$args['custom_attributes']['aria-required'] = 'false';

	return $args;
}
add_filter( 'woocommerce_form_field_args', 'kohan_hejab_optional_checkout_field_args', PHP_INT_MAX, 3 );

/**
 * Prevent WooCommerce address-i18n from restoring the postcode requirement
 * when the customer country is set to Iran.
 */
function kohan_hejab_optional_checkout_country_locale( $locale ) {
	foreach ( array( 'default', 'IR' ) as $country ) {
		if ( isset( $locale[ $country ]['postcode'] ) ) {
			$locale[ $country ]['postcode']['required'] = false;
		}
	}

	return $locale;
}
add_filter( 'woocommerce_get_country_locale', 'kohan_hejab_optional_checkout_country_locale', PHP_INT_MAX );

/**
 * WooCommerce adds its default address fields after the country-locale filter.
 * This is the filter used to build the address-i18n data that checkout.js
 * applies whenever the country field is initialized or changed.
 */
function kohan_hejab_optional_checkout_country_locale_base( $fields ) {
	if ( isset( $fields['postcode'] ) ) {
		$fields['postcode']['required'] = false;
	}

	return $fields;
}
add_filter( 'woocommerce_get_country_locale_base', 'kohan_hejab_optional_checkout_country_locale_base', PHP_INT_MAX );

/**
 * A final safeguard for caches or third-party checkout validation hooks.
 */
function kohan_hejab_remove_optional_checkout_errors( $data, $errors ) {
	foreach ( array( 'billing_email', 'billing_postcode', 'shipping_postcode' ) as $field_key ) {
		if ( empty( $data[ $field_key ] ) ) {
			$errors->remove( $field_key . '_required' );
		}
	}
}
add_action( 'woocommerce_after_checkout_validation', 'kohan_hejab_remove_optional_checkout_errors', PHP_INT_MAX, 2 );

function kohan_hejab_cart_count() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}

	return WC()->cart->get_cart_contents_count();
}

function kohan_hejab_get_logo() {
	if ( has_custom_logo() ) {
		return get_custom_logo();
	}

	return sprintf(
		'<a class="site-logo" href="%1$s" rel="home"><img src="%2$s" width="159" height="59" alt="%3$s"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( get_theme_file_uri( 'assets/images/logo.png' ) ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

function kohan_hejab_menu( $location, $class = '' ) {
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => trim( 'menu ' . $class ),
			'fallback_cb'    => 'wp_page_menu',
			'depth'          => 3,
		)
	);
}

function kohan_hejab_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'kohan_contact', array( 'title' => __( 'اطلاعات تماس کهن حجاب', 'kohan-hejab' ), 'priority' => 35 ) );

	$settings = array(
		'kohan_phone'          => array( 'label' => __( 'شماره تماس', 'kohan-hejab' ), 'default' => '02155810903' ),
		'kohan_footer_tagline' => array( 'label' => __( 'شعار فوتر', 'kohan-hejab' ), 'default' => 'با ما حجاب خود را بی‌نقص کنید!' ),
		'kohan_telegram_url'   => array( 'label' => __( 'لینک تلگرام', 'kohan-hejab' ), 'default' => 'https://t.me/kohangp' ),
		'kohan_eitaa_url'      => array( 'label' => __( 'لینک ایتا', 'kohan-hejab' ), 'default' => 'https://eitaa.com/kohanhejab' ),
		'kohan_whatsapp_url'   => array( 'label' => __( 'لینک واتساپ', 'kohan-hejab' ), 'default' => 'https://api.whatsapp.com/send?phone=989127253025&text=' ),
		'kohan_instagram_url'  => array( 'label' => __( 'لینک اینستاگرام', 'kohan-hejab' ), 'default' => 'https://instagram.com/Kohan_hejab' ),
		'kohan_head_office'    => array( 'label' => __( 'آدرس دفتر مرکزی', 'kohan-hejab' ), 'default' => 'بازار بزرگ تهران، خیابان پامنار، کوچه حق‌پرست ۱، کوچه نقیب‌السادات، کوچه نقابت، پلاک ۱۳ (پشت حوزه علمیه مروی)' ),
		'kohan_shop_address'   => array( 'label' => __( 'آدرس فروشگاه', 'kohan-hejab' ), 'default' => 'بازار بزرگ تهران، بازار سلطانی، جامع دوم، پلاک ۳۱' ),
		'kohan_mobile'         => array( 'label' => __( 'شماره همراه', 'kohan-hejab' ), 'default' => '09127253025' ),
		'kohan_hours'          => array( 'label' => __( 'ساعت کاری حضوری', 'kohan-hejab' ), 'default' => '۸ الی ۱۸' ),
	);

	foreach ( $settings as $id => $setting ) {
		$wp_customize->add_setting( $id, array( 'default' => $setting['default'], 'sanitize_callback' => 'sanitize_text_field' ) );
		if ( str_ends_with( $id, '_url' ) ) {
			$wp_customize->get_setting( $id )->sanitize_callback = 'esc_url_raw';
		}
		$wp_customize->add_control( $id, array( 'section' => 'kohan_contact', 'label' => $setting['label'], 'type' => str_ends_with( $id, '_url' ) ? 'url' : 'text' ) );
	}
}
add_action( 'customize_register', 'kohan_hejab_customize_register' );

function kohan_hejab_product_card( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	set_query_var( 'kohan_product', $product );
	get_template_part( 'template-parts/product-card' );
}

/**
 * Render a product card used by the custom shop archive.
 *
 * Keeping this in one function guarantees that AJAX-loaded products use
 * precisely the same markup and WooCommerce cart controls as the first page.
 *
 * @param WC_Product $product Product object.
 */
function kohan_hejab_shop_product_card( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}
	?>
	<li <?php wc_product_class( '', $product ); ?>>
		<a class="shop-card__link" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
			<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<h2 class="woocommerce-loop-product__title"><?php echo esc_html( $product->get_name() ); ?></h2>
		</a>
		<?php if ( wc_review_ratings_enabled() ) : ?>
			<div class="star-rating"><?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ) ); ?></div>
		<?php endif; ?>
		<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		<?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?>
			<form class="cart shop-card__cart" action="<?php echo esc_url( $product->add_to_cart_url() ); ?>" method="post" enctype="multipart/form-data" data-kohan-ajax-cart>
				<div class="quantity" data-quantity-control>
					<button type="button" class="quantity__button" data-quantity-minus aria-label="<?php esc_attr_e( 'کم کردن تعداد', 'kohan-hejab' ); ?>">−</button>
					<input type="number" class="input-text qty text" name="quantity" value="<?php echo esc_attr( $product->get_min_purchase_quantity() ); ?>" min="<?php echo esc_attr( $product->get_min_purchase_quantity() ); ?>" max="<?php echo esc_attr( $product->get_max_purchase_quantity() > 0 ? $product->get_max_purchase_quantity() : '' ); ?>" step="1" inputmode="numeric" aria-label="<?php esc_attr_e( 'تعداد محصول', 'kohan-hejab' ); ?>">
					<button type="button" class="quantity__button" data-quantity-plus aria-label="<?php esc_attr_e( 'زیاد کردن تعداد', 'kohan-hejab' ); ?>">+</button>
				</div>
				<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="button shop-card__submit"><?php esc_html_e( 'افزودن به سبد خرید', 'kohan-hejab' ); ?></button>
			</form>
		<?php elseif ( ! $product->is_in_stock() ) : ?>
			<span class="button shop-card__submit product-stock-status product-stock-status--out" role="status"><?php esc_html_e( 'ناموجود', 'kohan-hejab' ); ?></span>
		<?php else : ?>
			<a class="button shop-card__submit" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php esc_html_e( 'مشاهده محصول', 'kohan-hejab' ); ?></a>
		<?php endif; ?>
	</li>
	<?php
}

/**
 * Render a no-redirect add-to-cart button for product grids.
 *
 * @param WC_Product $product Product object.
 * @param string     $class   Optional additional button class.
 */
function kohan_hejab_loop_cart_button( $product, $class = '' ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	$button_class = trim( 'kohan-loop-add ' . $class );
	if ( ! $product->is_in_stock() ) {
		printf(
			'<span class="%1$s kohan-loop-stock kohan-loop-stock--out" role="status">%2$s</span>',
			esc_attr( $button_class ),
			esc_html__( 'ناموجود', 'kohan-hejab' )
		);
		return;
	}
	if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		?>
		<form class="kohan-loop-cart" action="<?php echo esc_url( $product->add_to_cart_url() ); ?>" method="post" data-kohan-ajax-cart>
			<input type="hidden" name="product_id" value="<?php echo esc_attr( $product->get_id() ); ?>">
			<input type="hidden" name="quantity" value="1">
			<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="<?php echo esc_attr( $button_class ); ?>"><?php esc_html_e( 'افزودن به سبد خرید', 'kohan-hejab' ); ?></button>
		</form>
		<?php
		return;
	}

	printf(
		'<a class="%1$s" href="%2$s">%3$s</a>',
		esc_attr( $button_class ),
		esc_url( get_permalink( $product->get_id() ) ),
		esc_html__( 'مشاهده محصول', 'kohan-hejab' )
	);
}

/**
 * Render a product card used by the product-category archive and its AJAX pages.
 *
 * @param WC_Product $product Product object.
 */
function kohan_hejab_product_category_card( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}
	?>
	<li <?php wc_product_class( '', $product ); ?>>
		<a class="product-category-card__link" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
			<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<h2 class="woocommerce-loop-product__title"><?php echo esc_html( $product->get_name() ); ?></h2>
		</a>
		<?php if ( wc_review_ratings_enabled() ) : ?>
			<div class="star-rating"><?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ) ); ?></div>
		<?php endif; ?>
		<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		<?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?>
			<form class="cart product-category-card__cart" action="<?php echo esc_url( $product->add_to_cart_url() ); ?>" method="post" enctype="multipart/form-data" data-kohan-ajax-cart>
				<div class="quantity" data-quantity-control>
					<button type="button" class="quantity__button" data-quantity-minus aria-label="<?php esc_attr_e( 'کم کردن تعداد', 'kohan-hejab' ); ?>">−</button>
					<input type="number" class="input-text qty text" name="quantity" value="<?php echo esc_attr( $product->get_min_purchase_quantity() ); ?>" min="<?php echo esc_attr( $product->get_min_purchase_quantity() ); ?>" max="<?php echo esc_attr( $product->get_max_purchase_quantity() > 0 ? $product->get_max_purchase_quantity() : '' ); ?>" step="1" inputmode="numeric" aria-label="<?php esc_attr_e( 'تعداد محصول', 'kohan-hejab' ); ?>">
					<button type="button" class="quantity__button" data-quantity-plus aria-label="<?php esc_attr_e( 'زیاد کردن تعداد', 'kohan-hejab' ); ?>">+</button>
				</div>
				<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="button product-category-card__submit"><?php esc_html_e( 'افزودن به سبد خرید', 'kohan-hejab' ); ?></button>
			</form>
		<?php elseif ( ! $product->is_in_stock() ) : ?>
			<span class="button product-category-card__submit product-stock-status product-stock-status--out" role="status"><?php esc_html_e( 'ناموجود', 'kohan-hejab' ); ?></span>
		<?php else : ?>
			<a class="button product-category-card__submit" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php esc_html_e( 'مشاهده محصول', 'kohan-hejab' ); ?></a>
		<?php endif; ?>
	</li>
	<?php
}

/** Featured products use WooCommerce's visibility taxonomy, not a category. */
function kohan_hejab_featured_product_clause() {
	return array(
		'taxonomy'         => 'product_visibility',
		'field'            => 'slug',
		'terms'            => array( 'featured' ),
		'operator'         => 'IN',
		'include_children' => false,
	);
}

/** Replace only the special-offers archive clause, keeping other filters intact. */
function kohan_hejab_special_offers_tax_clauses( $clauses, $term ) {
	foreach ( $clauses as $key => $clause ) {
		if ( ! is_array( $clause ) ) {
			continue;
		}
		if ( ! isset( $clause['taxonomy'] ) ) {
			$clauses[ $key ] = kohan_hejab_special_offers_tax_clauses( $clause, $term );
			continue;
		}
		if ( 'product_cat' !== $clause['taxonomy'] || ! in_array( strtoupper( $clause['operator'] ?? 'IN' ), array( 'IN', 'AND' ), true ) ) {
			continue;
		}
		$field    = $clause['field'] ?? 'term_id';
		$expected = array( 'slug' => $term->slug, 'term_id' => $term->term_id, 'term_taxonomy_id' => $term->term_taxonomy_id, 'name' => $term->name );
		$terms    = (array) ( $clause['terms'] ?? array() );
		if ( isset( $expected[ $field ] ) && 1 === count( $terms ) && (string) reset( $terms ) === (string) $expected[ $field ] ) {
			$clauses[ $key ] = kohan_hejab_featured_product_clause();
		}
	}
	return $clauses;
}

/**
 * Make special-offers a live featured-products archive.
 * Change the parsed SQL clauses without changing the category's URL, title or
 * queried term. This also keeps result counts and normal pagination accurate.
 */
function kohan_hejab_special_offers_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_tax( 'product_cat', 'special-offers' ) ) {
		return;
	}
	$term = $query->get_queried_object();
	if ( ! $term instanceof WP_Term || ! $query->tax_query instanceof WP_Tax_Query ) {
		return;
	}
	$query->tax_query->queries = kohan_hejab_special_offers_tax_clauses( $query->tax_query->queries, $term );
	do_action( 'litespeed_tag_add', 'kohan_special_offers' );
}
add_action( 'parse_tax_query', 'kohan_hejab_special_offers_archive_query', 20 );

/** Refresh every cached offers page when WooCommerce saves a featured flag. */
function kohan_hejab_purge_special_offers_cache() {
	do_action( 'litespeed_purge', 'kohan_special_offers' );
}
add_action( 'woocommerce_product_set_visibility', 'kohan_hejab_purge_special_offers_cache' );

/** Match product categories directly instead of expanding their descendants. */
function kohan_hejab_direct_category_tax_clauses( $clauses ) {
	foreach ( $clauses as $key => $clause ) {
		if ( ! is_array( $clause ) ) {
			continue;
		}
		if ( ! isset( $clause['taxonomy'] ) ) {
			$clauses[ $key ] = kohan_hejab_direct_category_tax_clauses( $clause );
		} elseif ( 'product_cat' === $clause['taxonomy'] ) {
			$clauses[ $key ]['include_children'] = false;
		}
	}
	return $clauses;
}

/** Apply direct category membership before WordPress builds the archive SQL. */
function kohan_hejab_direct_category_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_tax( 'product_cat' ) || ! $query->tax_query instanceof WP_Tax_Query ) {
		return;
	}
	$query->tax_query->queries = kohan_hejab_direct_category_tax_clauses( $query->tax_query->queries );
}
add_action( 'parse_tax_query', 'kohan_hejab_direct_category_archive_query', 30 );

/**
 * Load an additional product-category page for the infinite-scroll controller.
 */
function kohan_hejab_load_category_products() {
	check_ajax_referer( 'kohan_category_infinite_scroll', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->query ) {
		wp_send_json_error( array( 'message' => __( 'ووکامرس در دسترس نیست.', 'kohan-hejab' ) ), 500 );
	}

	$term_id = isset( $_POST['termId'] ) && is_scalar( $_POST['termId'] ) ? absint( $_POST['termId'] ) : 0;
	$page    = isset( $_POST['page'] ) && is_scalar( $_POST['page'] ) ? max( 1, absint( $_POST['page'] ) ) : 1;
	$per_page = isset( $_POST['perPage'] ) && is_scalar( $_POST['perPage'] ) ? absint( wp_unslash( $_POST['perPage'] ) ) : 0;
	$orderby = isset( $_POST['orderby'] ) && is_scalar( $_POST['orderby'] ) ? sanitize_key( wp_unslash( $_POST['orderby'] ) ) : 'menu_order';
	$term    = $term_id ? get_term( $term_id, 'product_cat' ) : false;

	if ( ! $term || is_wp_error( $term ) ) {
		wp_send_json_error( array( 'message' => __( 'دسته‌بندی محصول معتبر نیست.', 'kohan-hejab' ) ), 400 );
	}

	// Use the archive's page size; the blog's posts_per_page setting can differ.
	if ( ! $per_page ) {
		$per_page = max( 1, (int) apply_filters( 'loop_shop_per_page', wc_get_default_products_per_row() * wc_get_default_product_rows_per_page() ) );
	}
	if ( $per_page > 100 ) {
		wp_send_json_error( array( 'message' => __( 'تعداد محصولات هر صفحه معتبر نیست.', 'kohan-hejab' ) ), 400 );
	}

	$base_tax_query = array(
		array(
			'taxonomy'         => 'product_cat',
			'field'            => 'term_id',
			'terms'            => array( $term->term_id ),
			'include_children' => false,
		),
	);
	if ( 'special-offers' === $term->slug ) {
		$base_tax_query = array( kohan_hejab_featured_product_clause() );
	}
	$ordering_args  = WC()->query->get_catalog_ordering_args( $orderby );
	$query_args     = array_merge(
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'posts_per_page'      => $per_page,
			'paged'               => $page,
			'tax_query'           => WC()->query->get_tax_query( $base_tax_query ),
			'meta_query'          => WC()->query->get_meta_query(),
		),
		$ordering_args
	);
	$query          = new WP_Query( $query_args );

	ob_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		$product = wc_get_product( get_the_ID() );
		if ( $product ) {
			kohan_hejab_product_category_card( $product );
		}
	}
	$html = ob_get_clean();
	wp_reset_postdata();

	wp_send_json_success(
		array(
			'html'      => $html,
			'page'      => $page,
			'maxPages'  => (int) $query->max_num_pages,
			'hasMore'   => $page < (int) $query->max_num_pages,
		)
	);
}
add_action( 'wp_ajax_kohan_load_category_products', 'kohan_hejab_load_category_products' );
add_action( 'wp_ajax_nopriv_kohan_load_category_products', 'kohan_hejab_load_category_products' );

/**
 * Load an additional shop page for the infinite-scroll controller.
 */
function kohan_hejab_load_shop_products() {
	check_ajax_referer( 'kohan_shop_infinite_scroll', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->query ) {
		wp_send_json_error( array( 'message' => __( 'فروشگاه در دسترس نیست.', 'kohan-hejab' ) ), 400 );
	}

	$page     = isset( $_POST['page'] ) && is_scalar( $_POST['page'] ) ? max( 1, absint( wp_unslash( $_POST['page'] ) ) ) : 1;
	$per_page = isset( $_POST['perPage'] ) && is_scalar( $_POST['perPage'] ) ? absint( wp_unslash( $_POST['perPage'] ) ) : 0;
	$orderby  = isset( $_POST['orderby'] ) && is_scalar( $_POST['orderby'] ) ? sanitize_key( wp_unslash( $_POST['orderby'] ) ) : '';

	if ( ! $per_page ) {
		$per_page = absint( apply_filters( 'loop_shop_per_page', wc_get_default_products_per_row() * wc_get_default_product_rows_per_page() ) );
	}
	$per_page = min( max( 1, $per_page ), 48 );

	$ordering_args = WC()->query->get_catalog_ordering_args( $orderby );
	$query_args    = array_merge(
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'posts_per_page'      => $per_page,
			'paged'               => $page,
			'tax_query'           => WC()->query->get_tax_query(),
			'meta_query'          => WC()->query->get_meta_query(),
		),
		$ordering_args
	);
	$query = new WP_Query( $query_args );

	ob_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		$product = wc_get_product( get_the_ID() );
		if ( $product ) {
			kohan_hejab_shop_product_card( $product );
		}
	}
	$html = ob_get_clean();
	wp_reset_postdata();

	wp_send_json_success(
		array(
			'html'     => $html,
			'page'     => $page,
			'maxPages' => max( 1, (int) $query->max_num_pages ),
			'hasMore'  => $page < (int) $query->max_num_pages,
		)
	);
}
add_action( 'wp_ajax_kohan_load_shop_products', 'kohan_hejab_load_shop_products' );
add_action( 'wp_ajax_nopriv_kohan_load_shop_products', 'kohan_hejab_load_shop_products' );
