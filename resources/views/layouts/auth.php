<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'ورود | ' . Brand::name()) ?></title>
    <meta name="description" content="<?= e($description ?? 'پنل مدیریت ' . Brand::name()) ?>">
    <meta name="theme-color" content="<?= e(Brand::primaryColor()) ?>">
    <link rel="icon" href="<?= e(Brand::logoUrl()) ?>" type="<?= e(Brand::logoMimeType()) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/brand.css')) ?>">
    <?= View::render('components/brand_styles') ?>
</head>
<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-visual">
            <a class="brand" href="<?= e(url()) ?>"><?= View::render('components/brand_mark') ?><span class="brand-copy"><strong><?= e(Brand::name()) ?></strong><small><?= e(Brand::tagline()) ?></small></span></a>
            <div class="auth-visual-copy"><span class="eyebrow">SCIENCE, CONNECTED</span><h1>دانش را به<br><em>عمل</em> نزدیک‌تر کنیم.</h1><p>مدیریت محتوا، منابع و جامعه علمی در یک فضای متمرکز.</p></div>
            <div class="auth-orbit" aria-hidden="true"><span></span><span></span><span></span><i></i></div>
            <a class="auth-back" href="<?= e(url()) ?>"><?= icon('arrow') ?> بازگشت به سایت</a>
        </section>
        <section class="auth-form-side"><div class="auth-form-wrap"><?= $content ?></div><p class="auth-footer"><?= e(Brand::name()) ?> · فضای امن مدیریت محتوا</p></section>
    </main>
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
