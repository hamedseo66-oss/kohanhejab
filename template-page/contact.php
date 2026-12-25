<?php
/**
 * Contact page template.
 *
 * Template Name: تماس با ما
 * Template Post Type: page
 *
 * @package KohanHejab
 */
get_header();
$phone = get_theme_mod( 'kohan_phone', '02155810903' );
?>
<main id="main-content" class="contact-page">
	<section class="contact-page__hero"><div class="shell"><div class="contact-page__hero-panel"><span class="page-eyebrow">پشتیبانی ۲۴ ساعته</span><h1>تماس با مجموعه تولیدی کهن حجاب</h1><p>مجموعه کهن حجاب، به‌عنوان نخستین تولیدکننده انحصاری ملزومات حجاب در ایران، مفتخر است که در تمامی مراحل خرید، از مشاوره انتخاب محصول تا پیگیری سفارشات، همراه و پاسخگوی شما باشد. تیم پشتیبانی ما متعهد است تا تجربه‌ای امن و سریع را برای مشتریان گرامی در سراسر کشور رقم بزند.</p></div></div></section>
	<section class="contact-page__methods"><div class="shell"><div class="contact-page__section-title"><h2>راه‌های ارتباطی</h2><p>برای برقراری ارتباط با کارشناسان فروش و دریافت راهنمایی‌های لازم، می‌توانید از روش‌های زیر اقدام فرمایید:</p></div><div class="contact-page__method-grid"><article><h3>۱. تماس مستقیم با واحد فروش و پشتیبانی</h3><p>کارشناسان ما آماده پاسخگویی به سوالات شما در خصوص موجودی محصولات، استعلام قیمت‌های عمده و خرده، و پیگیری وضعیت سفارشات هستند.</p><a href="tel:09127253025" dir="ltr">تلفن تماس: 09127253025</a><small>ساعات پاسخگویی: پشتیبانی کهن حجاب به صورت ۲۴ ساعته فعال است.</small></article><article><h3>۲. شبکه‌های اجتماعی</h3><p>همچنین برای ارتباط با کارشناسان مجموعه کهن حجاب می‌توانید از طریق اطلاعات زیر با ما در تماس باشید:</p><a href="tel:09127253025" dir="ltr">شماره همراه: 09127253025</a><a href="tel:<?php echo esc_attr( preg_replace( '/\D+/', '', $phone ) ); ?>" dir="ltr">شماره تماس: <?php echo esc_html( $phone ); ?></a></article></div><article class="contact-page__branches"><h3>۳. مراجعه حضوری (بازار تهران)</h3><p>مجموعه کهن حجاب دارای ۲ شعبه فعال در بازار تهران است. مشتریان گرامی جهت خریدهای حضوری می‌توانند به آدرس‌های زیر مراجعه نمایند:</p><div><section><h4>شعبه یک دفتر مرکزی</h4><p>بازار بزرگ تهران، خیابان پامنار، کوچه حق‌پرست ۱، کوچه نقیب‌السادات، کوچه نقابت، پلاک ۱۳ <strong> (پشت حوزه علمیه مروی)</strong></p></section><section><h4>شعبه دو فروشگاه حضوری</h4><p>بازار بزرگ تهران، بازار سلطانی، جامع دوم، پلاک ۳۱</p></section></div></article></div></section>
	<section class="contact-page__follow"><div class="shell contact-page__follow-grid"><div class="contact-page__follow-copy about-page__card"><div class="contact-page__section-title"><h2>پیگیری سفارشات</h2></div><p>اگر سفارشی ثبت کرده‌اید و نیاز به پیگیری کد مرسوله یا وضعیت ارسال دارید، لطفاً شماره سفارش و نام خود را به پشتیبانی ما در پیام‌رسان‌های فعال مجموعه ارسال نمایید. کارشناسان ما در کوتاه‌ترین زمان ممکن وضعیت مرسوله شما را بررسی و اعلام خواهند کرد.</p></div><div class="contact-page__follow-number"><strong>۲۴/۷</strong><span>همراه شما در پاسخگویی و پیگیری سفارشات</span></div></div></section>
	<section class="contact-page__cooperate"><div class="shell"><div class="contact-page__section-title"><h2>همکاری و پیشنهادات</h2></div><div class="about-page__card"><p>ما در کهن حجاب همواره از نظرات، پیشنهادات و انتقادات سازنده شما استقبال می‌کنیم. اگر علاقه‌مند به همکاری با مجموعه ما هستید یا پیشنهادی برای بهبود کیفیت محصولات و خدمات دارید، از طریق شماره تماس دفتر مرکزی با مدیریت مجموعه در میان بگذارید.</p><a class="page-button" href="tel:<?php echo esc_attr( preg_replace( '/\D+/', '', $phone ) ); ?>">تماس با دفتر مرکزی</a></div></div></section>
</main>
<?php get_footer();
