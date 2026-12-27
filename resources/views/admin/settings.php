<div class="admin-page-heading">
    <div><span class="eyebrow">SITE & BRAND SETTINGS</span><h1>تنظیمات سایت و برند</h1><p>هویت برند، لوگو، رنگ‌ها و فونت را یک‌جا مدیریت کنید.</p></div>
</div>
<form class="admin-edit-form" action="<?= e(url('admin/settings')) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="settings-grid">
        <section class="admin-panel editor-panel brand-preferences">
            <div class="panel-heading"><div><h2>ترجیحات برند</h2><p>لوگوی فعلی را ببینید و هویت بصری سایت را ویرایش کنید.</p></div></div>
            <div class="brand-settings-layout">
                <div class="brand-current-logo">
                    <img class="brand-settings-preview" src="<?= e(Brand::logoUrl()) ?>" data-current-logo="<?= e(Brand::logoUrl()) ?>" data-default-logo="<?= e(url(Brand::DEFAULT_LOGO)) ?>" alt="پیش‌نمایش لوگوی <?= e(Brand::name()) ?>" width="96" height="96">
                    <span>لوگوی فعلی</span>
                </div>
                <div class="form-grid">
                    <label class="form-field full-width"><span>نام برند</span><input type="text" name="brand_name" value="<?= e($settings['brand_name']) ?>" maxlength="80" required></label>
                    <label class="form-field full-width"><span>شعار یا توضیح برند</span><input type="text" name="brand_tagline" value="<?= e($settings['brand_tagline']) ?>" maxlength="160"></label>
                    <label class="form-field full-width"><span>بارگذاری لوگوی جدید</span><input type="file" name="brand_logo" accept="image/jpeg,image/png,image/webp,image/gif"><?= icon('upload') ?></label>
                    <p class="brand-upload-note full-width">JPG، PNG، WebP یا GIF؛ حداکثر ۵ مگابایت. لوگوی آپلودشده همچنین در Favicon مرورگر استفاده می‌شود.</p>
                    <label class="form-field full-width brand-reset-field"><input type="checkbox" name="brand_logo_reset" value="1">بازگشت به لوگوی پیش‌فرض Biophilo</label>
                    <label class="form-field full-width"><span>فونت فارسی</span><select name="brand_font">
                        <?php $fontOptions = ['kamand' => 'کمند (پیش‌فرض برند)', 'vazirmatn' => 'وزیرمتن', 'system' => 'فونت سیستم کاربر']; ?>
                        <?php foreach ($fontOptions as $fontValue => $fontLabel): ?><option value="<?= e($fontValue) ?>" <?= $settings['brand_font'] === $fontValue ? 'selected' : '' ?>><?= e($fontLabel) ?></option><?php endforeach; ?>
                    </select></label>
                </div>
            </div>
            <div class="brand-color-grid">
                <?php
                $colorFields = [
                    'brand_primary_color' => 'رنگ اصلی',
                    'brand_secondary_color' => 'رنگ ثانویه',
                    'brand_accent_color' => 'رنگ تأکیدی',
                    'brand_background_color' => 'رنگ پس‌زمینه',
                    'brand_text_color' => 'رنگ متن',
                ];
                ?>
                <?php foreach ($colorFields as $colorKey => $colorLabel): ?>
                    <label class="form-field brand-color-field"><input type="color" name="<?= e($colorKey) ?>" value="<?= e($settings[$colorKey]) ?>" aria-label="<?= e($colorLabel) ?>"><span><?= e($colorLabel) ?><small dir="ltr"><?= e($settings[$colorKey]) ?></small></span></label>
                <?php endforeach; ?>
            </div>
            <div class="settings-note"><?= icon('check') ?><p>پس از ذخیره، این تنظیمات در سایت عمومی، پنل مدیریت و صفحات ورود اعمال می‌شود. جهت و ساختار RTL فارسی حفظ می‌شود.</p></div>
        </section>
        <section class="admin-panel editor-panel">
            <div class="panel-heading"><div><h2>هویت و توضیحات</h2><p>اطلاعات عمومی و SEO پیش‌فرض</p></div></div>
            <div class="form-grid">
                <label class="form-field full-width"><span>عنوان سایت</span><input type="text" name="site_title" value="<?= e($settings['site_title']) ?>"></label>
                <label class="form-field full-width"><span>توضیح سایت</span><textarea name="site_description" rows="3"><?= e($settings['site_description']) ?></textarea></label>
                <label class="form-field full-width"><span>تنظیمات پیش‌فرض سئو</span><textarea name="seo_defaults" rows="3"><?= e($settings['seo_defaults']) ?></textarea></label>
                <label class="form-field full-width"><span>ایمیل تماس</span><input type="email" name="contact_email" value="<?= e($settings['contact_email']) ?>" dir="ltr"></label>
                <label class="form-field full-width"><span>متن درباره در فوتر</span><textarea name="footer_about" rows="4"><?= e($settings['footer_about']) ?></textarea></label>
            </div>
        </section>
        <section class="admin-panel editor-panel">
            <div class="panel-heading"><div><h2>شبکه‌های اجتماعی</h2><p>فیلد خالی یعنی لینک در فوتر نمایش داده نمی‌شود.</p></div></div>
            <div class="form-grid">
                <label class="form-field full-width"><span>اینستاگرام</span><input type="url" name="social_instagram" value="<?= e($settings['social_instagram']) ?>" dir="ltr" placeholder="https://"></label>
                <label class="form-field full-width"><span>لینکدین</span><input type="url" name="social_linkedin" value="<?= e($settings['social_linkedin']) ?>" dir="ltr" placeholder="https://"></label>
            </div>
            <div class="settings-note"><?= icon('check') ?><p>تغییرات بعد از ذخیره در تمام صفحات عمومی اعمال می‌شود.</p></div>
        </section>
    </div>
    <div class="editor-actions"><button class="button button-primary" type="submit"><?= icon('check') ?>ذخیره تنظیمات و برند</button></div>
</form>
<script src="<?= e(asset('js/brand.js')) ?>" defer></script>
