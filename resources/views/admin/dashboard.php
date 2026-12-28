<div class="admin-page-heading"><div><span class="eyebrow">DASHBOARD</span><h1>پیشخوان محتوای Biophilo</h1><p>آمار زیر مستقیماً از رکوردهای پایگاه داده محاسبه می‌شود.</p></div><a class="button button-primary" href="<?= e(url('admin/articles/new')) ?>"><?= icon('plus') ?>افزودن مقاله</a></div>
<div class="stats-grid"><?php foreach ($stats as $table => $stat): ?><a class="stat-card" href="<?= e(url('admin/' . ($table === 'learning_paths' ? 'learning-paths' : ($table === 'experts' ? 'community' : $table)))) ?>"><div><span><?= e($stat['label']) ?></span><strong><?= e($stat['total']) ?></strong></div><div class="stat-breakdown"><span><i class="status-dot"></i><?= e($stat['published']) ?> منتشر</span><span><?= e($stat['draft']) ?> پیش‌نویس</span></div></a><?php endforeach; ?></div>
<div class="dashboard-grid"><section class="admin-panel"><div class="panel-heading"><div><h2>آخرین فعالیت محتوا</h2><p>بر اساس <code>updated_at</code> رکوردها</p></div><?= icon('clock') ?></div><div class="activity-list"><?php foreach ($recent as $item): ?><?php $resource = $item['table'] === 'learning_paths' ? 'learning-paths' : ($item['table'] === 'experts' ? 'community' : $item['table']); ?><a href="<?= e(url('admin/' . $resource . '/' . $item['id'] . '/edit')) ?>"><span class="activity-icon"><?= icon('edit') ?></span><span><strong><?= e($item['title']) ?></strong><small><?= e(content_type_label($item['content_type'])) ?> · <?= e($item['status'] === 'published' ? 'منتشر شده' : 'پیش‌نویس') ?></small></span><time><?= e(format_date($item['updated_at'])) ?></time><?= icon('arrow') ?></a><?php endforeach; ?></div></section><aside class="admin-panel quick-actions"><div class="panel-heading"><div><h2>اقدام سریع</h2><p>کارهای رایج مدیریت</p></div></div><a href="<?= e(url('admin/courses/new')) ?>"><?= icon('plus') ?>ایجاد دوره</a><a href="<?= e(url('admin/resources/new')) ?>"><?= icon('plus') ?>افزودن منبع</a><a href="<?= e(url('admin/media')) ?>"><?= icon('upload') ?>بارگذاری تصویر</a><a href="<?= e(url('admin/messages')) ?>"><?= icon('mail') ?>مدیریت پیام‌های تماس</a><a href="<?= e(url('admin/settings')) ?>"><?= icon('settings') ?>ویرایش تنظیمات سایت</a><a href="<?= e(url()) ?>" target="_blank"><?= icon('external') ?>مشاهده نسخه عمومی</a></aside></div>
<section class="admin-panel dashboard-messages" aria-labelledby="recent-messages-title">
    <div class="panel-heading">
        <div>
            <h2 id="recent-messages-title">آخرین پیام‌های فرم تماس</h2>
            <p><?= e($messageCount) ?> پیام در جدول <code>contact_messages</code></p>
        </div>
        <a class="button button-ghost" href="<?= e(url('admin/messages')) ?>">مشاهده همه پیام‌ها</a>
    </div>
    <?php if ($recentMessages): ?>
        <div class="activity-list">
            <?php foreach ($recentMessages as $message): ?>
                <a href="<?= e(url('admin/messages/' . $message['id'] . '/view')) ?>">
                    <span class="activity-icon"><?= icon('mail') ?></span>
                    <span>
                        <strong><?= e($message['name']) ?></strong>
                        <small><?= e(truncate_text($message['message'], 100)) ?></small>
                    </span>
                    <time datetime="<?= e($message['created_at']) ?>"><?= e(format_date($message['created_at'])) ?></time>
                    <?= icon('arrow') ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state admin-empty">
            <?= icon('mail') ?>
            <h2>هنوز پیام تماسی ثبت نشده است</h2>
            <p>پیام‌های ارسالی از فرم تماس عمومی در این قسمت نمایش داده می‌شوند.</p>
        </div>
    <?php endif; ?>
</section>
