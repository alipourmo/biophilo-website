<article class="expert-card">
    <a href="<?= e(url('community/' . $expert['slug'])) ?>" class="expert-photo"><img src="<?= e(media_url($expert['profile_image'])) ?>" alt="تصویر <?= e($expert['full_name']) ?>" loading="lazy" width="160" height="160"></a>
    <div class="expert-info"><span class="demo-label">پروفایل نمونه</span><h3><a href="<?= e(url('community/' . $expert['slug'])) ?>"><?= e($expert['full_name']) ?></a></h3><p><?= e($expert['title']) ?></p><span class="institution"><?= e($expert['institution']) ?></span><div class="expert-tags"><?php foreach (array_slice(explode('،', $expert['research_interests'] ?? ''), 0, 2) as $interest): ?><span><?= e(trim($interest)) ?></span><?php endforeach; ?></div></div>
</article>
