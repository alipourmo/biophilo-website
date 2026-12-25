<?php $categories = $categories ?? []; $primaryCategory = $categories[0]['name'] ?? article_type_label($article['article_type']); ?>
<article class="content-card article-card">
    <a class="card-image" href="<?= e(url('journal/' . $article['slug'])) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(media_url($article['featured_image'])) ?>" alt="" loading="lazy" width="640" height="400"></a>
    <div class="card-body">
        <div class="card-meta"><span class="text-label"><?= e($primaryCategory) ?></span><time datetime="<?= e($article['published_at']) ?>"><?= e(format_date($article['published_at'])) ?></time></div>
        <h3><a href="<?= e(url('journal/' . $article['slug'])) ?>"><?= e($article['title']) ?></a></h3>
        <p><?= e(truncate_text($article['excerpt'], 125)) ?></p>
        <div class="card-footer"><span class="author-name"><?= icon('user') ?><?= e($article['author_name']) ?></span><span class="reading-time"><?= icon('clock') ?><?= e($article['reading_time']) ?> دقیقه</span><button class="bookmark-button" type="button" data-bookmark data-type="article" data-id="<?= e($article['id']) ?>" data-title="<?= e($article['title']) ?>" data-url="<?= e(url('journal/' . $article['slug'])) ?>" data-image="<?= e(media_url($article['featured_image'])) ?>" aria-label="ذخیره مقاله"><?= icon('bookmark') ?></button></div>
    </div>
</article>
