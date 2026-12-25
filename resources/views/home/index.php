<?php $featured = $featuredArticle ?? ($articles[0] ?? null); ?>
<section class="hero">
    <div class="hero-glow hero-glow-one"></div><div class="hero-glow hero-glow-two"></div>
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow"><span class="status-dot"></span> LIFE SCIENCES, CONNECTED</span>
            <h1>دنیای حیات را<br><em>عمیق‌تر</em> بشناس.</h1>
            <p class="hero-description">دانش، مهارت‌ها و منابع علوم زیستی را در یک پلتفرم یکپارچه کشف کن.</p>
            <form class="hero-search" action="<?= e(url('search')) ?>" method="get" role="search">
                <?= icon('search') ?><input type="search" name="q" placeholder="چه چیزی می‌خواهی کشف کنی؟" aria-label="جست‌وجوی محتوای علمی"><button class="button button-primary" type="submit">جست‌وجوی محتوای علمی <?= icon('arrow') ?></button>
            </form>
            <div class="hero-actions"><a class="button button-ghost" href="#scientific-fields">مشاهده حوزه‌های علمی <?= icon('chevron') ?></a><a class="hero-text-link" href="<?= e(url('journal')) ?>">آخرین مقالات <?= icon('arrow') ?></a></div>
            <div class="hero-quick"><span>دسترسی سریع:</span><?php foreach (array_slice($categories, 0, 4) as $category): ?><a href="<?= e(url('fields/' . $category['slug'])) ?>"><?= e($category['name']) ?></a><?php endforeach; ?></div>
        </div>
        <div class="hero-visual" aria-label="تصویر انتزاعی کشف علمی">
            <div class="hero-orbit orbit-one"></div><div class="hero-orbit orbit-two"></div>
            <svg class="dna-illustration" viewBox="0 0 520 520" fill="none" role="img" aria-label="ساختار انتزاعی DNA و شبکه داده">
                <defs><linearGradient id="dnaGradient" x1="100" y1="50" x2="420" y2="470" gradientUnits="userSpaceOnUse"><stop stop-color="#B6F36B"/><stop offset=".48" stop-color="#8B5CF6"/><stop offset="1" stop-color="#3B82F6"/></linearGradient><radialGradient id="nodeGradient"><stop stop-color="#F4F5FA"/><stop offset="1" stop-color="#8B5CF6"/></radialGradient></defs>
                <circle cx="260" cy="260" r="198" stroke="#292D40" stroke-dasharray="3 12"/><circle cx="260" cy="260" r="145" stroke="#20243A"/>
                <path d="M173 60C330 145 190 375 347 460" stroke="url(#dnaGradient)" stroke-width="5" stroke-linecap="round"/>
                <path d="M347 60C190 145 330 375 173 460" stroke="url(#dnaGradient)" stroke-width="5" stroke-linecap="round"/>
                <path d="M195 120h130M178 170h164M174 225h172M174 285h172M178 340h164M195 395h130" stroke="#8B5CF6" stroke-opacity=".65" stroke-width="3" stroke-linecap="round"/>
                <g fill="url(#nodeGradient)"><circle cx="173" cy="60" r="7"/><circle cx="347" cy="60" r="7"/><circle cx="173" cy="460" r="7"/><circle cx="347" cy="460" r="7"/><circle cx="260" cy="260" r="5"/></g>
                <g fill="#B6F36B"><circle cx="95" cy="180" r="4"/><circle cx="425" cy="335" r="4"/></g>
                <path d="m95 180 75-50M425 335l-78 50" stroke="#B6F36B" stroke-opacity=".5" stroke-dasharray="4 7"/>
            </svg>
            <div class="floating-chip chip-genomics"><span class="chip-icon"><?= icon('database') ?></span><span><small>GENOMICS</small><strong>داده‌های ژنومی</strong></span></div>
            <div class="floating-chip chip-discovery"><span class="status-dot"></span><span><small>DISCOVERY</small><strong>از پرسش تا پاسخ</strong></span></div>
            <div class="visual-caption"><span class="status-dot"></span> Science discovery, made human</div>
        </div>
    </div>
</section>

<section class="section fields-section" id="scientific-fields">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">EXPLORE THE SCIENCE</span><h2>از کجا شروع می‌کنی؟</h2></div><p>حوزه‌های علمی را کاوش کن و مسیرت را به محتوا، ابزار و یادگیری وصل کن.</p></div>
        <div class="fields-grid">
            <?php foreach ($categories as $index => $category): ?>
                <a class="field-card" href="<?= e(url('fields/' . $category['slug'])) ?>"><span class="field-number">0<?= $index + 1 ?></span><span class="field-icon"><?= icon(['flask', 'database', 'course', 'resource', 'users', 'book'][$index] ?? 'flask') ?></span><h3><?= e($category['name']) ?></h3><p><?= e(truncate_text($category['description'], 105)) ?></p><span class="field-link">کاوش حوزه <?= icon('arrow') ?></span></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section journal-section">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">BIOPHILO JOURNAL</span><h2>خواندنی برای کنجکاوان علم</h2></div><a class="section-link" href="<?= e(url('journal')) ?>">همه مقالات <?= icon('arrow') ?></a></div>
        <?php if ($featured): ?>
            <div class="featured-article-grid">
                <a class="featured-image" href="<?= e(url('journal/' . $featured['slug'])) ?>"><img src="<?= e(media_url($featured['featured_image'])) ?>" alt="تصویر مقاله <?= e($featured['title']) ?>" width="900" height="560"><span class="image-label">مقاله ویژه</span></a>
                <div class="featured-copy"><div class="card-meta"><span class="text-label"><?= e(article_type_label($featured['article_type'])) ?></span><time><?= e(format_date($featured['published_at'])) ?></time></div><h3><a href="<?= e(url('journal/' . $featured['slug'])) ?>"><?= e($featured['title']) ?></a></h3><p><?= e($featured['excerpt']) ?></p><div class="featured-byline"><span><?= icon('user') ?><?= e($featured['author_name']) ?></span><span><?= icon('clock') ?><?= e($featured['reading_time']) ?> دقیقه مطالعه</span></div><div class="featured-actions"><a class="button button-primary" href="<?= e(url('journal/' . $featured['slug'])) ?>">ادامه خواندن <?= icon('arrow') ?></a><button class="bookmark-button labeled" type="button" data-bookmark data-type="article" data-id="<?= e($featured['id']) ?>" data-title="<?= e($featured['title']) ?>" data-url="<?= e(url('journal/' . $featured['slug'])) ?>" data-image="<?= e(media_url($featured['featured_image'])) ?>"><?= icon('bookmark') ?> ذخیره</button></div></div>
            </div>
        <?php endif; ?>
        <div class="card-grid article-grid"><?php foreach (array_slice($articles, 1, 3) as $article): ?><?= View::render('components.article_card', ['article' => $article]) ?><?php endforeach; ?></div>
    </div>
</section>

<section class="section academy-section">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">BIOPHILO ACADEMY</span><h2>مهارتت را به مرحله بعد ببر</h2><p>دوره‌های کاربردی و مسیرهای یادگیری برای تبدیل کنجکاوی به توانمندی.</p></div><a class="section-link" href="<?= e(url('academy')) ?>">ورود به آکادمی <?= icon('arrow') ?></a></div>
        <div class="card-grid course-grid"><?php foreach ($courses as $course): ?><?= View::render('components.course_card', ['course' => $course]) ?><?php endforeach; ?></div>
        <div class="path-strip"><div><span class="eyebrow">LEARNING PATHS</span><h3>یک نقشه راه، نه یک فهرست پراکنده</h3></div><div class="path-strip-links"><?php foreach ($paths as $path): ?><a href="<?= e(url('learning-paths/' . $path['slug'])) ?>"><?= e($path['title']) ?> <?= icon('arrow') ?></a><?php endforeach; ?></div></div>
    </div>
</section>

<section class="section resources-section" id="resources">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">RESOURCE CENTER</span><h2>ابزارهای علم، در دسترس</h2></div><a class="section-link" href="<?= e(url('resources')) ?>">مرکز منابع <?= icon('arrow') ?></a></div>
        <div class="resource-grid"><?php foreach ($resources as $resource): ?><?= View::render('components.resource_card', ['resource' => $resource]) ?><?php endforeach; ?></div>
    </div>
</section>

<section class="section paths-section">
    <div class="container"><div class="section-heading"><div><span class="eyebrow">STRUCTURED LEARNING</span><h2>مسیر یادگیری خودت را بساز</h2></div><a class="section-link" href="<?= e(url('learning-paths')) ?>">همه مسیرها <?= icon('arrow') ?></a></div><div class="path-grid"><?php foreach ($paths as $path): ?><?= View::render('components.path_card', ['path' => $path]) ?><?php endforeach; ?></div></div>
</section>

<section class="section community-section">
    <div class="container"><div class="section-heading"><div><span class="eyebrow">SCIENTIFIC COMMUNITY</span><h2>آدم‌های پشت علم</h2><p>نمونه‌هایی از پروفایل‌های قابل ویرایش دایرکتوری جامعه علمی.</p></div><a class="section-link" href="<?= e(url('community')) ?>">جامعه علمی <?= icon('arrow') ?></a></div><div class="expert-grid"><?php foreach ($experts as $expert): ?><?= View::render('components.expert_card', ['expert' => $expert]) ?><?php endforeach; ?></div></div>
</section>

<section class="section latest-section">
    <div class="container latest-grid"><div class="latest-intro"><span class="eyebrow">FRESH FROM BIOPHILO</span><h2>تازه‌های پلتفرم</h2><p>مقالات، دوره‌ها و منابع جدید را در یک جریان ببین.</p><a class="text-link" href="<?= e(url('search')) ?>">جست‌وجوی همه محتوا <?= icon('arrow') ?></a></div><div class="latest-list"><?php foreach ($latest as $item): ?><a class="latest-item" href="<?= e($item['url']) ?>"><span class="latest-type"><?= e(content_type_label($item['content_type'])) ?></span><span class="latest-title"><?= e($item['title']) ?></span><time><?= e(format_date($item['published_at'])) ?></time><?= icon('arrow') ?></a><?php endforeach; ?></div></div>
</section>
