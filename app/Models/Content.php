<?php

declare(strict_types=1);

final class Content
{
    private Database $db;

    private const TYPE_TABLES = [
        'article' => 'articles',
        'course' => 'courses',
        'learning_path' => 'learning_paths',
        'resource' => 'resources',
        'expert' => 'experts',
    ];

    private const TABLE_TYPES = [
        'articles' => 'article',
        'courses' => 'course',
        'learning_paths' => 'learning_path',
        'resources' => 'resource',
        'experts' => 'expert',
    ];

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function tableForType(string $type): ?string
    {
        return self::TYPE_TABLES[$type] ?? null;
    }

    public function typeForTable(string $table): ?string
    {
        return self::TABLE_TYPES[$table] ?? null;
    }

    public function publicBySlug(string $table, string $slug): ?array
    {
        $this->assertContentTable($table);
        return $this->db->fetch(
            "SELECT * FROM `{$table}` WHERE slug = ? AND status = 'published' LIMIT 1",
            [$slug]
        );
    }

    public function adminById(string $table, int $id): ?array
    {
        $this->assertContentTable($table);
        return $this->db->fetch("SELECT * FROM `{$table}` WHERE id = ?", [$id]);
    }

    public function publicById(string $table, int $id): ?array
    {
        $this->assertContentTable($table);
        return $this->db->fetch("SELECT * FROM `{$table}` WHERE id = ? AND status = 'published' LIMIT 1", [$id]);
    }

    public function latest(int $limit = 8): array
    {
        $items = [];
        foreach (self::TABLE_TYPES as $table => $type) {
            foreach ($this->publicList($table, [], 4) as $row) {
                $title = $row['title'] ?? $row['name'] ?? $row['full_name'] ?? '';
                $items[] = [
                    'content_type' => $type,
                    'id' => (int) $row['id'],
                    'title' => $title,
                    'slug' => $row['slug'],
                    'summary' => $row['excerpt'] ?? $row['description'] ?? $row['biography'] ?? '',
                    'published_at' => $row['published_at'] ?? $row['created_at'] ?? '',
                    'url' => $this->publicUrl($type, $row['slug']),
                ];
            }
        }
        usort($items, static fn (array $a, array $b): int => strcmp((string) $b['published_at'], (string) $a['published_at']));
        return array_slice($items, 0, $limit);
    }

    public function publicList(string $table, array $filters = [], ?int $limit = null, int $offset = 0): array
    {
        [$where, $params, $order] = $this->listParts($table, $filters);
        $sql = "SELECT * FROM `{$table}` WHERE " . implode(' AND ', $where) . ' ORDER BY ' . $order;
        if ($limit !== null) {
            $sql .= ' LIMIT ? OFFSET ?';
            $params[] = $limit;
            $params[] = $offset;
        }
        return $this->db->fetchAll($sql, $params);
    }

    public function publicCount(string $table, array $filters = []): int
    {
        [$where, $params] = $this->listParts($table, $filters);
        $sql = "SELECT COUNT(*) FROM `{$table}` WHERE " . implode(' AND ', $where);
        return (int) $this->db->value($sql, $params);
    }

    public function categories(string $contentType, int $contentId): array
    {
        return $this->db->fetchAll(
            'SELECT c.* FROM categories c INNER JOIN content_categories cc ON cc.category_id = c.id WHERE cc.content_type = ? AND cc.content_id = ? ORDER BY c.display_order, c.name',
            [$contentType, $contentId]
        );
    }

    public function tags(string $contentType, int $contentId): array
    {
        return $this->db->fetchAll(
            'SELECT t.* FROM tags t INNER JOIN content_tags ct ON ct.tag_id = t.id WHERE ct.content_type = ? AND ct.content_id = ? ORDER BY t.name',
            [$contentType, $contentId]
        );
    }

    public function categoryIds(string $contentType, int $contentId): array
    {
        $rows = $this->db->fetchAll('SELECT category_id FROM content_categories WHERE content_type = ? AND content_id = ?', [$contentType, $contentId]);
        return array_map('intval', array_column($rows, 'category_id'));
    }

    public function tagIds(string $contentType, int $contentId): array
    {
        $rows = $this->db->fetchAll('SELECT tag_id FROM content_tags WHERE content_type = ? AND content_id = ?', [$contentType, $contentId]);
        return array_map('intval', array_column($rows, 'tag_id'));
    }

    public function syncRelations(string $contentType, int $contentId, $categoryIds, $tagIds): void
    {
        $categoryIds = $this->existingIds('categories', $this->normalizeIds($categoryIds));
        $tagIds = $this->existingIds('tags', $this->normalizeIds($tagIds));
        $ownsTransaction = !$this->db->pdo()->inTransaction();
        if ($ownsTransaction) {
            $this->db->beginTransaction();
        }
        try {
            $this->db->delete('content_categories', ['content_type' => $contentType, 'content_id' => $contentId]);
            $this->db->delete('content_tags', ['content_type' => $contentType, 'content_id' => $contentId]);
            foreach ($categoryIds as $categoryId) {
                $this->db->insert('content_categories', [
                    'content_type' => $contentType,
                    'content_id' => $contentId,
                    'category_id' => $categoryId,
                ]);
            }
            foreach ($tagIds as $tagId) {
                $this->db->insert('content_tags', [
                    'content_type' => $contentType,
                    'content_id' => $contentId,
                    'tag_id' => $tagId,
                ]);
            }
            if ($ownsTransaction) {
                $this->db->commit();
            }
        } catch (Throwable $error) {
            if ($ownsTransaction) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    private function normalizeIds($ids): array
    {
        if (!is_array($ids)) {
            $ids = [$ids];
        }
        $normalized = [];
        foreach ($ids as $id) {
            if ((is_int($id) || (is_string($id) && ctype_digit($id))) && (int) $id > 0) {
                $normalized[] = (int) $id;
            }
        }
        return array_values(array_unique($normalized));
    }

    private function existingIds(string $table, array $ids): array
    {
        if (!$ids) {
            return [];
        }
        if (!in_array($table, ['categories', 'tags'], true)) {
            throw new InvalidArgumentException('Invalid relation table.');
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->db->fetchAll("SELECT id FROM `{$table}` WHERE id IN ({$placeholders})", $ids);
        return array_map('intval', array_column($rows, 'id'));
    }

    public function deleteContent(string $table, int $id): void
    {
        $this->assertContentTable($table);
        $type = $this->typeForTable($table);
        $this->db->beginTransaction();
        try {
            $this->db->delete('content_categories', ['content_type' => $type, 'content_id' => $id]);
            $this->db->delete('content_tags', ['content_type' => $type, 'content_id' => $id]);
            if ($table === 'learning_paths') {
                $this->db->delete('learning_path_items', ['learning_path_id' => $id]);
            }
            // Polymorphic path links cannot use a foreign key; unlink them explicitly.
            $this->db->update('learning_path_items', ['content_type' => null, 'content_id' => null], [
                'content_type' => $type,
                'content_id' => $id,
            ]);
            $this->db->delete($table, ['id' => $id]);
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function categoriesAll(?string $scope = null): array
    {
        $sql = "SELECT * FROM categories WHERE is_active = 1";
        $params = [];
        if ($scope !== null) {
            $sql .= ' AND scope = ?';
            $params[] = $scope;
        }
        $sql .= ' ORDER BY display_order, name';
        return $this->db->fetchAll($sql, $params);
    }

    public function tagsAll(): array
    {
        return $this->db->fetchAll('SELECT * FROM tags ORDER BY name');
    }

    public function related(string $table, int $id, int $limit = 3): array
    {
        $this->assertContentTable($table);
        return $this->db->fetchAll(
            "SELECT * FROM `{$table}` WHERE id != ? AND status = 'published' ORDER BY published_at DESC, id DESC LIMIT ?",
            [$id, $limit]
        );
    }

    public function search(string $query, array $types = [], string $category = '', string $difficulty = '', int $page = 1, int $perPage = 10, string $resourceType = '', string $sort = 'newest'): array
    {
        $query = trim($query);
        if ($query === '') {
            return ['results' => [], 'total' => 0];
        }
        $like = '%' . $query . '%';
        $definitions = [
            'article' => ['articles', 'title', 'excerpt', 'body', 'published_at', 'difficulty'],
            'course' => ['courses', 'title', 'excerpt', 'description', 'published_at', 'level'],
            'learning_path' => ['learning_paths', 'title', 'description', 'target_audience', 'published_at', 'difficulty'],
            'resource' => ['resources', 'name', 'description', 'purpose', 'published_at', 'resource_type'],
            'expert' => ['experts', 'full_name', 'biography', 'institution', 'published_at', 'title'],
        ];
        $results = [];
        foreach ($definitions as $type => [$table, $title, $summary, $body, $date, $level]) {
            if ($types && !in_array($type, $types, true)) {
                continue;
            }
            if ($resourceType !== '' && $type !== 'resource') {
                continue;
            }
            $params = [$like, $like, $like];
            $categorySql = '';
            if ($category !== '') {
                $categorySql = ' AND id IN (SELECT cc.content_id FROM content_categories cc INNER JOIN categories c ON c.id = cc.category_id WHERE cc.content_type = ? AND c.slug = ?)';
                $params[] = $type;
                $params[] = $category;
            }
            $resourceSql = '';
            if ($resourceType !== '' && $type === 'resource') {
                $resourceSql = ' AND resource_type = ?';
                $params[] = $resourceType;
            }
            $sql = "SELECT '" . $type . "' AS content_type, id, `{$title}` AS title, slug, `{$summary}` AS summary, `{$date}` AS published_at, `{$level}` AS level FROM `{$table}` WHERE status = 'published' AND (`{$title}` LIKE ? OR `{$summary}` LIKE ? OR `{$body}` LIKE ?)" . $categorySql . $resourceSql;
            foreach ($this->db->fetchAll($sql, $params) as $row) {
                if ($difficulty !== '' && $type !== 'resource' && $type !== 'expert' && (string) $row['level'] !== $difficulty) {
                    continue;
                }
                $row['summary'] = truncate_text((string) $row['summary'], 180);
                $row['url'] = $this->publicUrl($type, $row['slug']);
                $results[] = $row;
            }
        }
        usort($results, static function (array $a, array $b) use ($sort): int {
            if ($sort === 'oldest') {
                return strcmp((string) ($a['published_at'] ?? ''), (string) ($b['published_at'] ?? ''));
            }
            if ($sort === 'title') {
                return strcasecmp((string) ($a['title'] ?? ''), (string) ($b['title'] ?? ''));
            }
            return strcmp((string) ($b['published_at'] ?? ''), (string) ($a['published_at'] ?? ''));
        });
        $total = count($results);
        $perPage = max(1, $perPage);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $results = array_slice($results, ($page - 1) * $perPage, $perPage);
        return ['results' => $results, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public function publicUrl(string $type, string $slug): string
    {
        $paths = [
            'article' => 'journal/',
            'course' => 'academy/course/',
            'learning_path' => 'learning-paths/',
            'resource' => 'resources/',
            'expert' => 'community/',
        ];
        return url(($paths[$type] ?? '') . rawurlencode($slug));
    }

    private function listParts(string $table, array $filters): array
    {
        $this->assertContentTable($table);
        $type = $this->typeForTable($table);
        $where = ["status = 'published'"];
        $params = [];
        if (!empty($filters['q'])) {
            $like = '%' . trim((string) $filters['q']) . '%';
            $fieldsByTable = [
                'articles' => ['title', 'excerpt', 'body'],
                'courses' => ['title', 'excerpt', 'description'],
                'learning_paths' => ['title', 'description', 'target_audience'],
                'resources' => ['name', 'description', 'purpose'],
                'experts' => ['full_name', 'title', 'biography', 'institution'],
            ];
            $fields = $fieldsByTable[$table];
            $conditions = [];
            foreach ($fields as $field) {
                if (!in_array($field, ['title', 'full_name', 'name', 'excerpt', 'body', 'description', 'purpose', 'biography', 'target_audience', 'institution'], true)) {
                    continue;
                }
                $conditions[] = "`{$field}` LIKE ?";
                $params[] = $like;
            }
            if ($conditions) {
                $where[] = '(' . implode(' OR ', $conditions) . ')';
            }
        }
        if (!empty($filters['category'])) {
            $where[] = 'id IN (SELECT cc.content_id FROM content_categories cc INNER JOIN categories c ON c.id = cc.category_id WHERE cc.content_type = ? AND c.slug = ?)';
            $params[] = $type;
            $params[] = $filters['category'];
        }
        $fieldMap = [
            'type' => 'article_type',
            'difficulty' => 'difficulty',
            'level' => 'level',
            'resource_type' => 'resource_type',
            'access_type' => 'access_type',
            'format' => 'format',
        ];
        foreach ($fieldMap as $key => $field) {
            if (!empty($filters[$key]) && $this->hasColumn($table, $field)) {
                $where[] = "`{$field}` = ?";
                $params[] = $filters[$key];
            }
        }
        if (!empty($filters['featured'])) {
            $where[] = 'is_featured = 1';
        }
        $sort = $filters['sort'] ?? 'newest';
        $dateColumn = $this->hasColumn($table, 'published_at') ? 'published_at' : 'created_at';
        $titleColumn = $table === 'resources' ? 'name' : ($table === 'experts' ? 'full_name' : 'title');
        $orders = [
            'newest' => "`{$dateColumn}` DESC, id DESC",
            'oldest' => "`{$dateColumn}` ASC, id ASC",
            'title' => "`{$titleColumn}` ASC",
        ];
        $order = $orders[$sort] ?? $orders['newest'];
        if ($table === 'experts' && $sort === 'newest') {
            $order = 'full_name ASC';
        }
        return [$where, $params, $order];
    }

    private function hasColumn(string $table, string $column): bool
    {
        // All content tables use these columns in the supplied schema. Keeping this
        // check makes filters safe when an older installation has not migrated yet.
        $columns = [
            'articles' => ['article_type', 'difficulty', 'published_at', 'is_featured'],
            'courses' => ['level', 'format', 'published_at', 'is_featured'],
            'learning_paths' => ['difficulty', 'published_at', 'is_featured'],
            'resources' => ['resource_type', 'access_type', 'published_at', 'is_featured'],
            'experts' => ['published_at', 'is_featured'],
        ];
        return in_array($column, $columns[$table] ?? [], true);
    }

    private function assertContentTable(string $table): void
    {
        if (!isset(self::TABLE_TYPES[$table])) {
            throw new InvalidArgumentException('Invalid content table.');
        }
    }
}
