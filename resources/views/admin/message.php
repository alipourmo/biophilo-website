<div class="admin-page-heading">
    <div>
        <span class="eyebrow">CONTACT MESSAGE</span>
        <h1>پیام شماره <?= e($message['id']) ?></h1>
        <p>متن کامل پیام و اطلاعات ارسالی از فرم تماس.</p>
    </div>
    <a class="button button-ghost" href="<?= e(url('admin/messages')) ?>">بازگشت به صندوق پیام‌ها</a>
</div>

<div class="editor-grid">
    <section class="admin-panel editor-panel">
        <div class="panel-heading">
            <div>
                <h2>متن پیام</h2>
                <p>ثبت‌شده در <time datetime="<?= e($message['created_at']) ?>"><?= e($message['created_at']) ?></time></p>
            </div>
            <?= icon('mail') ?>
        </div>
        <div class="form-grid">
            <div class="form-field full-width">
                <span>پیام ارسالی</span>
                <div class="long-text"><?= nl2br(e($message['message'])) ?></div>
            </div>
        </div>
    </section>

    <aside class="editor-sidebar">
        <section class="admin-panel editor-panel">
            <div class="panel-heading">
                <div>
                    <h2>اطلاعات فرستنده</h2>
                    <p>داده‌های ذخیره‌شده در <code>contact_messages</code></p>
                </div>
            </div>
            <div class="form-grid">
                <div class="form-field full-width">
                    <span>نام</span>
                    <strong><?= e($message['name']) ?></strong>
                </div>
                <div class="form-field full-width">
                    <span>نشانی ایمیل</span>
                    <div dir="ltr">
                        <?php if ($replyEmail !== ''): ?>
                            <a href="<?= e('mailto:' . $replyEmail) ?>"><?= e($message['email']) ?></a>
                        <?php else: ?>
                            <?= e($message['email']) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <div class="editor-actions">
            <?php if ($replyEmail !== ''): ?>
                <a class="button button-primary button-full" href="<?= e('mailto:' . $replyEmail . '?subject=' . rawurlencode('پاسخ به پیام شما در Biophilo')) ?>">
                    <?= icon('mail') ?>پاسخ با ایمیل
                </a>
            <?php endif; ?>
            <form action="<?= e(url('admin/messages/' . $message['id'] . '/delete')) ?>" method="post" data-confirm="این پیام برای همیشه حذف شود؟">
                <?= csrf_field() ?>
                <button class="button button-ghost button-full" type="submit">
                    <?= icon('trash') ?>حذف پیام
                </button>
            </form>
        </div>
    </aside>
</div>
