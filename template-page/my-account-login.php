<?php
/**
 * Logged-out My Account page: SMS login only.
 *
 * @package KohanHejab
 */

defined( 'ABSPATH' ) || exit;

get_header();
$farazsms_login_form = shortcode_exists( 'farazsms_login_form' ) ? do_shortcode( '[farazsms_login_form]' ) : '';
?>
<main id="main-content" class="account-login-page">
	<div class="shell">
		<nav class="account-login-page__breadcrumb" aria-label="<?php esc_attr_e( 'مسیر راهنما', 'kohan-hejab' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'kohan-hejab' ); ?></a><span>/</span><strong><?php esc_html_e( 'ورود با پیامک', 'kohan-hejab' ); ?></strong>
		</nav>

		<section class="account-login-card account-login-card--sms-only">
			<header><span aria-hidden="true">♙</span><div><h1><?php esc_html_e( 'ورود با پیامک', 'kohan-hejab' ); ?></h1><p><?php esc_html_e( 'شماره موبایل خود را وارد کنید تا کد ورود برایتان ارسال شود.', 'kohan-hejab' ); ?></p></div></header>

			<?php wc_print_notices(); ?>

			<?php if ( trim( $farazsms_login_form ) ) : ?>
				<div class="account-sms-form">
					<?php echo $farazsms_login_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php else : ?>
				<div class="woocommerce-error"><?php esc_html_e( 'شورتکد farazsms_login_form پیدا نشد. ابتدا افزونهٔ فراز اس‌ام‌اس را فعال کنید.', 'kohan-hejab' ); ?></div>
			<?php endif; ?>
		</section>
	</div>
</main>
<?php get_footer(); ?>
