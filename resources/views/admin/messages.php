<div class="admin-page-heading">
    <div>
        <span class="eyebrow">FORM SUBMISSIONS</span>
        <h1>پیام‌های فرم تماس</h1>
        <p>پیام‌ها در جدول <code>contact_messages</code> پایگاه داده ذخیره می‌شوند.</p>
    </div>
    <a class="button button-ghost" href="<?= e(url('admin')) ?>">بازگشت به پیشخوان</a>
</div>

<div class="admin-toolbar">
    <form action="<?= e(url('admin/messages')) ?>" method="get" class="admin-filter-form" role="search">
        <label>
            <?= icon('search') ?>
            <input type="search" name="q" value="<?= e($query) ?>" placeholder="جست‌وجو در نام، ایمیل یا متن پیام…" aria-label="جست‌وجو در پیام‌ها">
        </label>
        <button class="button button-ghost" type="submit">جست‌وجو</button>
        <?php if ($query !== ''): ?>
            <a href="<?= e(url('admin/messages')) ?>">پاک کردن</a>
        <?php endif; ?>
    </form>
    <span><?= count($rows) ?> از <?= e($total) ?> پیام</span>
</div>

<?php if ($rows): ?>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>فرستنده</th>
                    <th>پیام</th>
                    <th>تاریخ ثبت</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td>
                            <div class="table-title">
                                <strong><?= e($row['name']) ?></strong>
                                <small dir="ltr"><?= e($row['email']) ?></small>
                            </div>
                        </td>
                        <td><?= e(truncate_text($row['message'], 120)) ?></td>
                        <td><?= e(format_date($row['created_at'])) ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="icon-button" href="<?= e(url('admin/messages/' . $row['id'] . '/view')) ?>" title="مشاهده پیام" aria-label="مشاهده پیام از <?= e($row['name']) ?>">
                                    <?= icon('eye') ?>
                                </a>
                                <form action="<?= e(url('admin/messages/' . $row['id'] . '/delete')) ?>" method="post" data-confirm="این پیام برای همیشه حذف شود؟">
                                    <?= csrf_field() ?>
                                    <button class="icon-button danger" type="submit" title="حذف پیام" aria-label="حذف پیام از <?= e($row['name']) ?>">
                                        <?= icon('trash') ?>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="empty-state admin-empty">
        <?= icon('mail') ?>
        <h2><?= e($query !== '' ? 'پیامی با این عبارت یافت نشد' : 'هنوز پیام تماسی ثبت نشده است') ?></h2>
        <p><?= e($query !== '' ? 'عبارت جست‌وجو را تغییر بده یا فیلتر را پاک کن.' : 'پیام‌های ارسالی از فرم تماس در این قسمت نمایش داده می‌شوند.') ?></p>
        <?php if ($query !== ''): ?>
            <a class="button button-ghost" href="<?= e(url('admin/messages')) ?>">پاک کردن جست‌وجو</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
