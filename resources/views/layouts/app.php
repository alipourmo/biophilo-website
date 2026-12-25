<?php
$flashSuccess = flash('success');
$flashError = flash('error');
$headerCategories = $headerCategories ?? [];
$footerCategories = $footerCategories ?? $headerCategories;
$ogImage = $ogImage ?? absolute_url('assets/img/placeholder.svg');
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? site_name()) ?></title>
    <meta name="description" content="<?= e($description ?? setting('site_description', 'Biophilo')) ?>">
    <link rel="canonical" href="<?= e($canonical ?? absolute_url()) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:site_name" content="Biophilo">
    <meta property="og:title" content="<?= e($title ?? site_name()) ?>">
    <meta property="og:description" content="<?= e($description ?? setting('site_description', 'Biophilo')) ?>">
    <meta property="og:url" content="<?= e($canonical ?? absolute_url()) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#090A12">
    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'Biophilo', 'url' => absolute_url()], json_flags()) ?></script>
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<a class="skip-link" href="#main-content">پرش به محتوای اصلی</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url()) ?>" aria-label="Biophilo خانه">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 40 40" fill="none"><path d="M13 5c14 7 0 23 14 30M27 5C13 12 27 28 13 35M15 11h10M13 19h14M15 27h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="13" cy="5" r="2" fill="currentColor"/><circle cx="27" cy="35" r="2" fill="currentColor"/></svg>
            </span>
            <span class="brand-copy"><strong>BIOPHILO</strong><small>پل علوم زیستی</small></span>
        </a>
        <nav class="desktop-nav" aria-label="ناوبری اصلی">
            <a class="nav-link <?= nav_active('/') ?>" href="<?= e(url()) ?>">خانه</a>
            <div class="nav-item has-mega">
                <a class="nav-link <?= nav_active('/fields') ?>" href="<?= e(url('fields/genetics')) ?>">علوم زیستی <?= icon('chevron') ?></a>
                <div class="mega-menu fields-mega">
                    <div class="mega-heading"><span>حوزه‌های علمی</span><small>از ژن تا داده</small></div>
                    <div class="mega-grid">
                        <?php foreach (array_slice($headerCategories, 0, 8) as $category): ?>
                            <a href="<?= e(url('fields/' . $category['slug'])) ?>"><span class="mega-dot"></span><?= e($category['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                    <a class="mega-footer-link" href="<?= e(url('fields/genetics')) ?>">کاوش همه حوزه‌ها <?= icon('arrow') ?></a>
                </div>
            </div>
            <div class="nav-item has-mega">
                <a class="nav-link <?= nav_active('/journal') ?>" href="<?= e(url('journal')) ?>">رسانه علمی <?= icon('chevron') ?></a>
                <div class="mega-menu compact-mega">
                    <div class="mega-heading"><span>رسانه علمی</span><small>خواندن هدفمند</small></div>
                    <a href="<?= e(url('journal?type=educational')) ?>">مقالات آموزشی</a>
                    <a href="<?= e(url('journal?type=specialist')) ?>">مقالات تخصصی</a>
                    <a href="<?= e(url('journal?type=research-analysis')) ?>">تحلیل پژوهش‌ها</a>
                    <a href="<?= e(url('journal?type=tutorial')) ?>">راهنمای ابزارها</a>
                    <a href="<?= e(url('journal?type=review')) ?>">مرورهای علمی</a>
                    <a href="<?= e(url('journal?type=news')) ?>">اخبار علمی</a>
                </div>
            </div>
            <div class="nav-item has-mega">
                <a class="nav-link <?= nav_active('/academy') ?>" href="<?= e(url('academy')) ?>">آکادمی <?= icon('chevron') ?></a>
                <div class="mega-menu compact-mega">
                    <div class="mega-heading"><span>آکادمی</span><small>یادگیری گام‌به‌گام</small></div>
                    <a href="<?= e(url('academy')) ?>">تمام دوره‌ها</a>
                    <a href="<?= e(url('academy#workshops')) ?>">کارگاه‌ها</a>
                    <a href="<?= e(url('academy#webinars')) ?>">وبینارها</a>
                    <a href="<?= e(url('learning-paths')) ?>">مسیرهای یادگیری</a>
                </div>
            </div>
            <div class="nav-item has-mega">
                <a class="nav-link <?= nav_active('/resources') ?>" href="<?= e(url('resources')) ?>">منابع <?= icon('chevron') ?></a>
                <div class="mega-menu compact-mega">
                    <div class="mega-heading"><span>مرکز منابع</span><small>ابزار مناسب، در لحظه مناسب</small></div>
                    <a href="<?= e(url('resources?resource_type=database')) ?>">پایگاه‌های داده</a>
                    <a href="<?= e(url('resources?resource_type=tool')) ?>">ابزارها و نرم‌افزارها</a>
                    <a href="<?= e(url('resources?resource_type=educational')) ?>">منابع آموزشی</a>
                    <a href="<?= e(url('resources')) ?>">همه منابع علمی</a>
                </div>
            </div>
            <div class="nav-item has-mega">
                <a class="nav-link <?= nav_active('/community') ?>" href="<?= e(url('community')) ?>">جامعه علمی <?= icon('chevron') ?></a>
                <div class="mega-menu compact-mega">
                    <div class="mega-heading"><span>جامعه علمی</span><small>دایرکتوری منتخب</small></div>
                    <a href="<?= e(url('community')) ?>">متخصصان و پژوهشگران</a>
                    <a href="<?= e(url('community')) ?>">نویسندگان علمی</a>
                    <a href="<?= e(url('community')) ?>">مشارکت‌کنندگان</a>
                </div>
            </div>
            <div class="nav-item has-mega">
                <a class="nav-link <?= nav_active('/about') ?>" href="<?= e(url('about')) ?>">درباره ما <?= icon('chevron') ?></a>
                <div class="mega-menu compact-mega">
                    <a href="<?= e(url('about')) ?>">معرفی Biophilo</a>
                    <a href="<?= e(url('contact')) ?>">همکاری با ما</a>
                    <a href="<?= e(url('contact')) ?>">تماس با ما</a>
                </div>
            </div>
        </nav>
        <div class="header-actions">
            <form class="header-search" action="<?= e(url('search')) ?>" method="get" role="search">
                <?= icon('search') ?><input type="search" name="q" placeholder="جست‌وجو در علم…" aria-label="جست‌وجوی محتوای علمی">
            </form>
            <a class="icon-button favorites-link" href="<?= e(url('favorites')) ?>" aria-label="نشان‌شده‌ها" title="نشان‌شده‌های من"><?= icon('bookmark') ?><span class="favorites-count" data-favorites-count hidden>0</span></a>
            <button class="icon-button menu-toggle" type="button" data-menu-toggle aria-label="باز کردن منو" aria-expanded="false"><?= icon('menu') ?></button>
        </div>
    </div>
</header>
<div class="mobile-drawer" data-mobile-drawer hidden>
    <div class="drawer-backdrop" data-menu-close></div>
    <div class="drawer-panel" role="dialog" aria-modal="true" aria-label="منوی موبایل">
        <div class="drawer-top"><a class="brand" href="<?= e(url()) ?>"><span class="brand-copy"><strong>BIOPHILO</strong><small>پل علوم زیستی</small></span></a><button class="icon-button" type="button" data-menu-close aria-label="بستن منو"><?= icon('close') ?></button></div>
        <form class="drawer-search" action="<?= e(url('search')) ?>" method="get"><?= icon('search') ?><input type="search" name="q" placeholder="جست‌وجوی علمی…" aria-label="جست‌وجو"></form>
        <nav class="drawer-nav" aria-label="ناوبری موبایل">
            <a href="<?= e(url()) ?>">خانه</a>
            <details><summary>علوم زیستی <?= icon('chevron') ?></summary><div><?php foreach ($headerCategories as $category): ?><a href="<?= e(url('fields/' . $category['slug'])) ?>"><?= e($category['name']) ?></a><?php endforeach; ?></div></details>
            <details><summary>رسانه علمی <?= icon('chevron') ?></summary><div><a href="<?= e(url('journal')) ?>">همه مقالات</a><a href="<?= e(url('journal?type=educational')) ?>">مقالات آموزشی</a><a href="<?= e(url('journal?type=specialist')) ?>">مقالات تخصصی</a><a href="<?= e(url('journal?type=tutorial')) ?>">راهنمای ابزارها</a></div></details>
            <details><summary>آکادمی <?= icon('chevron') ?></summary><div><a href="<?= e(url('academy')) ?>">تمام دوره‌ها</a><a href="<?= e(url('learning-paths')) ?>">مسیرهای یادگیری</a></div></details>
            <details><summary>منابع <?= icon('chevron') ?></summary><div><a href="<?= e(url('resources')) ?>">همه منابع</a><a href="<?= e(url('resources?resource_type=database')) ?>">پایگاه‌های داده</a><a href="<?= e(url('resources?resource_type=tool')) ?>">ابزارها</a></div></details>
            <a href="<?= e(url('community')) ?>">جامعه علمی</a>
            <a href="<?= e(url('about')) ?>">درباره ما</a>
            <a href="<?= e(url('favorites')) ?>">نشان‌شده‌های من</a>
        </nav>
        <div class="drawer-note"><span class="status-dot"></span>نسخه نمایشی · داده‌ها در همین مرورگر می‌مانند</div>
    </div>
</div>
<?php if (!empty($preview)): ?><div class="preview-banner">شما در حال مشاهده پیش‌نمایش پیش‌نویس هستید. <?= icon('eye') ?></div><?php endif; ?>
<?php if ($flashSuccess): ?><div class="container flash flash-success" role="status"><?= icon('check') ?><?= e($flashSuccess) ?></div><?php endif; ?>
<?php if ($flashError): ?><div class="container flash flash-error" role="alert"><?= e($flashError) ?></div><?php endif; ?>
<main id="main-content"><?= $content ?></main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-about">
            <a class="brand" href="<?= e(url()) ?>"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 40 40" fill="none"><path d="M13 5c14 7 0 23 14 30M27 5C13 12 27 28 13 35M15 11h10M13 19h14M15 27h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span><span class="brand-copy"><strong>BIOPHILO</strong><small>پل علوم زیستی</small></span></a>
            <p><?= e(setting('footer_about', 'دانش، مهارت‌ها و منابع علوم زیستی در یک پلتفرم یکپارچه.')) ?></p>
            <a class="footer-mail" href="mailto:<?= e(setting('contact_email', 'hello@example.com')) ?>"><?= icon('mail') ?><?= e(setting('contact_email', 'hello@example.com')) ?></a>
        </div>
        <div class="footer-column"><h3>بخش‌های اصلی</h3><a href="<?= e(url('journal')) ?>">رسانه علمی</a><a href="<?= e(url('academy')) ?>">آکادمی</a><a href="<?= e(url('resources')) ?>">منابع</a><a href="<?= e(url('community')) ?>">جامعه علمی</a><a href="<?= e(url('favorites')) ?>">نشان‌شده‌ها</a></div>
        <div class="footer-column"><h3>حوزه‌های علمی</h3><?php foreach (array_slice($footerCategories, 0, 5) as $category): ?><a href="<?= e(url('fields/' . $category['slug'])) ?>"><?= e($category['name']) ?></a><?php endforeach; ?></div>
        <div class="footer-column"><h3>Biophilo</h3><a href="<?= e(url('about')) ?>">درباره ما</a><a href="<?= e(url('contact')) ?>">همکاری با ما</a><a href="<?= e(url('privacy')) ?>">حریم خصوصی</a><a href="<?= e(url('terms')) ?>">شرایط استفاده</a><?php if (setting('social_instagram')): ?><a href="<?= e(setting('social_instagram')) ?>" target="_blank" rel="noopener noreferrer">اینستاگرام <?= icon('external') ?></a><?php endif; ?><?php if (setting('social_linkedin')): ?><a href="<?= e(setting('social_linkedin')) ?>" target="_blank" rel="noopener noreferrer">لینکدین <?= icon('external') ?></a><?php endif; ?></div>
    </div>
    <div class="container footer-bottom"><span>© <?= date('Y') ?> Biophilo. تمامی حقوق محفوظ است.</span><span class="footer-tag"><span class="status-dot"></span>ساخته‌شده برای کنجکاوی علمی</span></div>
</footer>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
