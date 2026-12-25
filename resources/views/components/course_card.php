<?php $categories = $categories ?? []; $primaryCategory = $categories[0]['name'] ?? 'آکادمی'; ?>
<article class="content-card course-card">
    <a class="card-image" href="<?= e(url('academy/course/' . $course['slug'])) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(media_url($course['cover_image'])) ?>" alt="" loading="lazy" width="640" height="400"></a>
    <div class="card-body">
        <div class="card-meta"><span class="text-label"><?= e($primaryCategory) ?></span><span class="level-pill"><?= e(course_format_label($course['format'] ?? 'course')) ?></span><span class="level-pill subtle-pill"><?= e(level_label($course['level'])) ?></span></div>
        <h3><a href="<?= e(url('academy/course/' . $course['slug'])) ?>"><?= e($course['title']) ?></a></h3>
        <p><?= e(truncate_text($course['excerpt'], 120)) ?></p>
        <div class="course-facts"><span><?= icon('user') ?><?= e($course['instructor_name']) ?></span><span><?= icon('clock') ?><?= e($course['duration']) ?></span></div>
        <div class="card-footer"><strong class="price <?= !empty($course['is_free']) ? 'free' : '' ?>"><?= !empty($course['is_free']) ? 'رایگان' : e(number_format((float) $course['price'])) . ' تومان' ?></strong><a class="text-link" href="<?= e(url('academy/course/' . $course['slug'])) ?>">مشاهده دوره <?= icon('arrow') ?></a><button class="bookmark-button" type="button" data-bookmark data-type="course" data-id="<?= e($course['id']) ?>" data-title="<?= e($course['title']) ?>" data-url="<?= e(url('academy/course/' . $course['slug'])) ?>" data-image="<?= e(media_url($course['cover_image'])) ?>" aria-label="ذخیره دوره"><?= icon('bookmark') ?></button></div>
    </div>
</article>
