<?php if ($pages > 1): ?>
<nav class="pagination" aria-label="صفحه‌بندی">
    <?php if ($page > 1): ?><a href="<?= e(url($basePath . '?' . http_build_query(array_merge($filters, ['page' => $page - 1])))) ?>" rel="prev"><?= icon('arrow') ?> قبلی</a><?php endif; ?>
    <span>صفحه <?= e($page) ?> از <?= e($pages) ?></span>
    <?php if ($page < $pages): ?><a href="<?= e(url($basePath . '?' . http_build_query(array_merge($filters, ['page' => $page + 1])))) ?>" rel="next">بعدی <?= icon('arrow') ?></a><?php endif; ?>
</nav>
<?php endif; ?>
