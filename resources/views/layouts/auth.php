<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'ورود | Biophilo') ?></title>
    <meta name="description" content="<?= e($description ?? 'پنل مدیریت Biophilo') ?>">
    <meta name="theme-color" content="#090A12">
    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-visual">
            <a class="brand" href="<?= e(url()) ?>"><span class="brand-mark"><svg viewBox="0 0 40 40" fill="none"><path d="M13 5c14 7 0 23 14 30M27 5C13 12 27 28 13 35M15 11h10M13 19h14M15 27h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span><span class="brand-copy"><strong>BIOPHILO</strong><small>پل علوم زیستی</small></span></a>
            <div class="auth-visual-copy"><span class="eyebrow">SCIENCE, CONNECTED</span><h1>دانش را به<br><em>عمل</em> نزدیک‌تر کنیم.</h1><p>مدیریت محتوا، منابع و جامعه علمی در یک فضای متمرکز.</p></div>
            <div class="auth-orbit" aria-hidden="true"><span></span><span></span><span></span><i></i></div>
            <a class="auth-back" href="<?= e(url()) ?>"><?= icon('arrow') ?> بازگشت به سایت</a>
        </section>
        <section class="auth-form-side"><div class="auth-form-wrap"><?= $content ?></div><p class="auth-footer">Biophilo · فضای امن مدیریت محتوا</p></section>
    </main>
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
