<article class="path-card">
    <div class="path-card-number"><?= str_pad((string) ($path['id']), 2, '0', STR_PAD_LEFT) ?></div>
    <div class="path-card-body"><div class="card-meta"><span class="text-label">مسیر یادگیری</span><span><?= e(level_label($path['difficulty'])) ?></span></div><h3><a href="<?= e(url('learning-paths/' . $path['slug'])) ?>"><?= e($path['title']) ?></a></h3><p><?= e(truncate_text($path['description'], 140)) ?></p><a class="text-link" href="<?= e(url('learning-paths/' . $path['slug'])) ?>">مشاهده نقشه راه <?= icon('arrow') ?></a></div>
</article>
