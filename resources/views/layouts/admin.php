<?php
$flashSuccess = flash('success');
$flashError = flash('error');
$adminUser = $adminUser ?? null;
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'مدیریت | ' . Brand::name()) ?></title>
    <meta name="description" content="<?= e($description ?? 'پنل مدیریت ' . Brand::name()) ?>">
    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="<?= e(Brand::primaryColor()) ?>">
    <link rel="icon" href="<?= e(Brand::logoUrl()) ?>" type="<?= e(Brand::logoMimeType()) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/brand.css')) ?>">
    <?= View::render('components/brand_styles') ?>
</head>
<body class="admin-body">
<a class="skip-link" href="#admin-content">پرش به محتوای مدیریت</a>
<div class="admin-shell">
    <aside class="admin-sidebar" data-admin-sidebar>
        <div class="admin-brand"><a class="brand" href="<?= e(url('admin')) ?>"><?= View::render('components/brand_mark') ?><span class="brand-copy"><strong><?= e(Brand::name()) ?></strong><small>پنل مدیریت</small></span></a><button class="icon-button admin-sidebar-close" type="button" data-admin-menu-close aria-label="بستن منوی مدیریت"><?= icon('close') ?></button></div>
        <nav class="admin-nav" aria-label="ناوبری مدیریت">
            <a class="<?= nav_active('/admin') === 'active' && parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === rtrim(url('admin'), '/') ? 'active' : '' ?>" href="<?= e(url('admin')) ?>"><?= icon('dashboard') ?>پیشخوان</a>
            <span class="admin-nav-label">محتوا</span>
            <a href="<?= e(url('admin/articles')) ?>"><?= icon('book') ?>مقالات</a>
            <a href="<?= e(url('admin/courses')) ?>"><?= icon('course') ?>دوره‌ها</a>
            <a href="<?= e(url('admin/learning-paths')) ?>"><?= icon('folder') ?>مسیرهای یادگیری</a>
            <a href="<?= e(url('admin/resources')) ?>"><?= icon('resource') ?>منابع</a>
            <a href="<?= e(url('admin/community')) ?>"><?= icon('users') ?>جامعه علمی</a>
            <span class="admin-nav-label">سازمان‌دهی</span>
            <a href="<?= e(url('admin/categories')) ?>"><?= icon('tag') ?>دسته‌بندی‌ها</a>
            <a href="<?= e(url('admin/tags')) ?>"><?= icon('tag') ?>برچسب‌ها</a>
            <a href="<?= e(url('admin/media')) ?>"><?= icon('upload') ?>کتابخانه رسانه</a>
            <a class="<?= nav_active('/admin/messages') ?>" href="<?= e(url('admin/messages')) ?>"><?= icon('mail') ?>پیام‌های فرم تماس</a>
            <a href="<?= e(url('admin/settings')) ?>"><?= icon('settings') ?>تنظیمات سایت و برند</a>
        </nav>
        <div class="admin-sidebar-bottom"><a href="<?= e(url()) ?>" target="_blank"><?= icon('external') ?>مشاهده سایت</a><form action="<?= e(url('admin/logout')) ?>" method="post"><?= csrf_field() ?><button type="submit"><?= icon('logout') ?>خروج از حساب</button></form></div>
    </aside>
    <div class="admin-main-wrap">
        <header class="admin-topbar"><button class="icon-button admin-menu-toggle" type="button" data-admin-menu-toggle aria-label="باز کردن منوی مدیریت"><?= icon('menu') ?></button><div><span class="admin-breadcrumb"><?= e(Brand::name()) ?> <b>/</b> مدیریت محتوا</span><strong><?= e($title ?? 'پیشخوان') ?></strong></div><div class="admin-user"><span class="avatar"><?= e(function_exists('mb_substr') ? mb_substr($adminUser['display_name'] ?? 'مدیر', 0, 1) : substr($adminUser['display_name'] ?? 'مدیر', 0, 1)) ?></span><span><strong><?= e($adminUser['display_name'] ?? 'مدیر') ?></strong><small>Administrator</small></span></div></header>
        <div class="admin-notices"><?php if ($flashSuccess): ?><div class="flash flash-success" role="status"><?= icon('check') ?><?= e($flashSuccess) ?></div><?php endif; ?><?php if ($flashError): ?><div class="flash flash-error" role="alert"><?= e($flashError) ?></div><?php endif; ?></div>
        <main id="admin-content" class="admin-content"><?= $content ?></main>
    </div>
</div>
<div class="admin-drawer-backdrop" data-admin-menu-close hidden></div>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
