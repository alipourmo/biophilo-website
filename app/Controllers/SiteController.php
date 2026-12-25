<?php

declare(strict_types=1);

final class SiteController
{
    private Database $db;
    private Content $content;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->content = new Content($db);
    }

    public function home(): void
    {
        $featuredArticles = $this->content->publicList('articles', ['featured' => 1], 1);
        $articles = $this->content->publicList('articles', [], 5);
        if (!$featuredArticles && $articles) {
            $featuredArticles = [$articles[0]];
        }
        $courses = $this->fillList(
            $this->content->publicList('courses', ['featured' => 1], 3),
            $this->content->publicList('courses', [], 5),
            3
        );
        $resources = $this->fillList(
            $this->content->publicList('resources', ['featured' => 1], 4),
            $this->content->publicList('resources', [], 7),
            4
        );
        $paths = $this->fillList(
            $this->content->publicList('learning_paths', ['featured' => 1], 3),
            $this->content->publicList('learning_paths', [], 5),
            3
        );
        $experts = $this->fillList(
            $this->content->publicList('experts', ['featured' => 1], 3),
            $this->content->publicList('experts', [], 5),
            3
        );
        $this->page('home.index', [
            'featuredArticle' => $featuredArticles[0] ?? null,
            'articles' => $articles,
            'courses' => array_slice($courses, 0, 3),
            'resources' => $resources,
            'paths' => $paths,
            'experts' => $experts,
            'categories' => array_slice($this->content->categoriesAll('science'), 0, 6),
            'latest' => $this->content->latest(8),
        ], 'Biophilo | پل علوم زیستی', setting('site_description', 'دانش، مهارت‌ها و منابع علوم زیستی را در یک پلتفرم یکپارچه کشف کن.'));
    }

    public function journal(): void
    {
        $filters = $this->filters();
        $perPage = 9;
        $total = $this->content->publicCount('articles', $filters);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($this->pageNumber(), $pages);
        $articles = $this->content->publicList('articles', $filters, $perPage, ($page - 1) * $perPage);
        $this->page('journal.index', [
            'articles' => $articles,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'filters' => $filters,
            'categories' => $this->content->categoriesAll('science'),
            'articleTypes' => $this->content->categoriesAll('article_type'),
        ], 'رسانه علمی | Biophilo', 'مقالات آموزشی، تخصصی و راهنماهای علوم زیستی.');
    }

    public function article(string $slug): void
    {
        $article = $this->content->publicBySlug('articles', $slug);
        if (!$article) {
            throw new HttpException(404, 'این مقاله منتشر نشده یا یافت نشد.');
        }
        $body = Security::addHeadingIds(Security::sanitizeHtml($article['body']));
        $this->page('journal.show', [
            'article' => $article,
            'body' => $body,
            'toc' => Security::headingList($body),
            'categories' => $this->content->categories('article', (int) $article['id']),
            'tags' => $this->content->tags('article', (int) $article['id']),
            'related' => $this->content->related('articles', (int) $article['id'], 3),
            'references' => $this->content->publicList('resources', [], 3),
            'ogImage' => preg_match('#^https?://#i', (string) $article['featured_image']) ? $article['featured_image'] : absolute_url((string) $article['featured_image']),
        ], $article['title'], truncate_text($article['excerpt'], 155));
    }

    public function academy(): void
    {
        $filters = $this->filters();
        $perPage = 6;
        $total = $this->content->publicCount('courses', $filters);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($this->pageNumber(), $pages);
        $this->page('academy.index', [
            'courses' => $this->content->publicList('courses', $filters, $perPage, ($page - 1) * $perPage),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'filters' => $filters,
            'categories' => $this->content->categoriesAll('science'),
            'paths' => $this->content->publicList('learning_paths', [], 3),
            'workshops' => $this->content->publicList('courses', ['format' => 'workshop'], 3),
            'webinars' => $this->content->publicList('courses', ['format' => 'webinar'], 3),
        ], 'آکادمی | Biophilo', 'دوره‌ها و مسیرهای یادگیری علوم زیستی.');
    }

    public function course(string $slug): void
    {
        $course = $this->content->publicBySlug('courses', $slug);
        if (!$course) {
            throw new HttpException(404, 'این دوره منتشر نشده یا یافت نشد.');
        }
        $this->page('academy.show', [
            'course' => $course,
            'categories' => $this->content->categories('course', (int) $course['id']),
            'tags' => $this->content->tags('course', (int) $course['id']),
            'related' => $this->content->related('courses', (int) $course['id'], 3),
        ], $course['title'], truncate_text($course['excerpt'], 155));
    }

    public function learningPaths(): void
    {
        $paths = $this->content->publicList('learning_paths', $this->filters());
        $this->page('learning_paths.index', [
            'paths' => $paths,
            'categories' => $this->content->categoriesAll('science'),
            'filters' => $this->filters(),
        ], 'مسیرهای یادگیری | Biophilo', 'نقشه راه ساختاریافته برای یادگیری علوم زیستی.');
    }

    public function learningPath(string $slug): void
    {
        $path = $this->content->publicBySlug('learning_paths', $slug);
        if (!$path) {
            throw new HttpException(404, 'این مسیر یادگیری یافت نشد.');
        }
        $items = $this->db->fetchAll('SELECT * FROM learning_path_items WHERE learning_path_id = ? ORDER BY stage_order, id', [$path['id']]);
        foreach ($items as &$item) {
            $item['content'] = null;
            $item['url'] = null;
            if (!empty($item['content_type']) && !empty($item['content_id'])) {
                $table = $this->content->tableForType($item['content_type']);
                if ($table) {
                    $item['content'] = $this->content->publicById($table, (int) $item['content_id']);
                    if ($item['content']) {
                        $item['url'] = $this->content->publicUrl($item['content_type'], $item['content']['slug']);
                    }
                }
            }
        }
        unset($item);
        $this->page('learning_paths.show', [
            'path' => $path,
            'items' => $items,
            'categories' => $this->content->categories('learning_path', (int) $path['id']),
            'related' => $this->content->related('learning_paths', (int) $path['id'], 2),
        ], $path['title'], truncate_text($path['description'], 155));
    }

    public function resources(): void
    {
        $filters = $this->filters();
        $perPage = 9;
        $total = $this->content->publicCount('resources', $filters);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($this->pageNumber(), $pages);
        $this->page('resources.index', [
            'resources' => $this->content->publicList('resources', $filters, $perPage, ($page - 1) * $perPage),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'filters' => $filters,
            'categories' => $this->content->categoriesAll('science'),
        ], 'مرکز منابع | Biophilo', 'پایگاه‌های داده، ابزارها و منابع علمی معتبر.');
    }

    public function resource(string $slug): void
    {
        $resource = $this->content->publicBySlug('resources', $slug);
        if (!$resource) {
            throw new HttpException(404, 'این منبع یافت نشد.');
        }
        $resourceCategories = $this->content->categories('resource', (int) $resource['id']);
        $relatedArticles = $resourceCategories
            ? $this->content->publicList('articles', ['category' => $resourceCategories[0]['slug']], 3)
            : $this->content->publicList('articles', [], 3);
        $this->page('resources.show', [
            'resource' => $resource,
            'categories' => $resourceCategories,
            'tags' => $this->content->tags('resource', (int) $resource['id']),
            'related' => $this->content->related('resources', (int) $resource['id'], 3),
            'relatedArticles' => $relatedArticles,
        ], $resource['name'], truncate_text($resource['description'], 155));
    }

    public function community(): void
    {
        $experts = $this->content->publicList('experts', $this->filters());
        $this->page('community.index', [
            'experts' => $experts,
            'categories' => $this->content->categoriesAll('science'),
            'filters' => $this->filters(),
        ], 'جامعه علمی | Biophilo', 'دایرکتوری نمونه پژوهشگران، متخصصان و مشارکت‌کنندگان.');
    }

    public function expert(string $slug): void
    {
        $expert = $this->content->publicBySlug('experts', $slug);
        if (!$expert) {
            throw new HttpException(404, 'این پروفایل یافت نشد.');
        }
        $this->page('community.show', [
            'expert' => $expert,
            'categories' => $this->content->categories('expert', (int) $expert['id']),
            'related' => $this->content->related('experts', (int) $expert['id'], 3),
        ], $expert['full_name'], truncate_text($expert['biography'], 155));
    }

    public function field(string $slug): void
    {
        $category = $this->db->fetch("SELECT * FROM categories WHERE slug = ? AND scope = 'science' AND is_active = 1", [$slug]);
        if (!$category) {
            throw new HttpException(404, 'این حوزه علمی یافت نشد.');
        }
        $filters = ['category' => $slug];
        $this->page('fields.show', [
            'category' => $category,
            'articles' => $this->content->publicList('articles', $filters, 6),
            'courses' => $this->content->publicList('courses', $filters, 4),
            'resources' => $this->content->publicList('resources', $filters, 4),
            'paths' => $this->content->publicList('learning_paths', $filters, 3),
            'experts' => $this->content->publicList('experts', $filters, 3),
            'categories' => $this->content->categoriesAll('science'),
        ], $category['name'] . ' | Biophilo', $category['description']);
    }

    public function search(): void
    {
        $query = $this->queryString('q');
        $types = $_GET['type'] ?? [];
        if (is_string($types)) {
            $types = $types !== '' ? [$types] : [];
        }
        $allowedTypes = ['article', 'course', 'learning_path', 'resource', 'expert'];
        $types = is_array($types) ? array_values(array_intersect($allowedTypes, array_filter($types, 'is_string'))) : [];
        $category = $this->queryString('category');
        $difficulty = $this->queryString('difficulty');
        $resourceType = $this->queryString('resource_type');
        $requestedSort = $this->queryString('sort');
        $sort = in_array($requestedSort, ['newest', 'oldest', 'title'], true) ? $requestedSort : 'newest';
        $page = $this->pageNumber();
        $result = $this->content->search($query, $types, $category, $difficulty, $page, 10, $resourceType, $sort);
        $pages = max(1, (int) ceil($result['total'] / 10));
        $page = min($page, $pages);
        $this->page('search.index', [
            'query' => $query,
            'results' => $result['results'],
            'total' => $result['total'],
            'page' => $page,
            'pages' => $pages,
            'types' => $types,
            'category' => $category,
            'difficulty' => $difficulty,
            'resourceType' => $resourceType,
            'sort' => $sort,
            'categories' => $this->content->categoriesAll('science'),
        ], 'جست‌وجو | Biophilo', 'جست‌وجو در مقالات، دوره‌ها، منابع و جامعه علمی.');
    }

    public function about(): void
    {
        $this->page('pages.about', [], 'درباره Biophilo', 'معرفی مأموریت و ساختار پلتفرم Biophilo.');
    }

    public function contact(): void
    {
        $errors = [];
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Security::requireCsrf();
            $name = trim((string) old('name'));
            $email = trim((string) old('email'));
            $message = trim((string) old('message'));
            if ($name === '' || $this->length($name) > 190) {
                $errors['name'] = 'نام را وارد کنید.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'ایمیل معتبر وارد کنید.';
            }
            if ($this->length($message) < 10) {
                $errors['message'] = 'پیام باید حداقل ۱۰ نویسه باشد.';
            }
            if (!$errors) {
                $this->db->insert('contact_messages', ['name' => $name, 'email' => $email, 'message' => $message]);
                flash('success', 'پیام شما در نسخه نمایشی ثبت شد. برای پاسخ واقعی، ایمیل سایت را بررسی کنید.');
                redirect('contact?sent=1');
            }
        }
        $this->page('pages.contact', ['errors' => $errors], 'تماس با ما | Biophilo', 'تماس و همکاری با Biophilo.');
    }

    public function favorites(): void
    {
        $this->page('pages.favorites', [], 'نشان‌شده‌های من | Biophilo', 'آیتم‌های ذخیره‌شده در همین مرورگر.');
    }

    public function privacy(): void
    {
        $this->page('pages.legal', ['legalType' => 'privacy'], 'حریم خصوصی | Biophilo', 'سیاست حریم خصوصی نسخه نمایشی Biophilo.');
    }

    public function terms(): void
    {
        $this->page('pages.legal', ['legalType' => 'terms'], 'شرایط استفاده | Biophilo', 'شرایط استفاده از نسخه نمایشی Biophilo.');
    }

    public function sitemap(): void
    {
        $urls = ['/', '/journal', '/academy', '/learning-paths', '/resources', '/community', '/about', '/contact', '/favorites'];
        $categoryRows = $this->db->fetchAll("SELECT slug FROM categories WHERE scope = 'science' AND is_active = 1");
        foreach ($categoryRows as $categoryRow) {
            $urls[] = '/fields/' . rawurlencode($categoryRow['slug']);
        }
        foreach (['articles' => 'journal/', 'courses' => 'academy/course/', 'learning_paths' => 'learning-paths/', 'resources' => 'resources/', 'experts' => 'community/'] as $table => $prefix) {
            $rows = $this->db->fetchAll("SELECT slug, updated_at FROM `{$table}` WHERE status = 'published'");
            foreach ($rows as $row) {
                $urls[] = '/' . $prefix . rawurlencode($row['slug']);
            }
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (array_unique($urls) as $path) {
            $xml .= '  <url><loc>' . htmlspecialchars(absolute_url($path), ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>' . "\n";
        }
        $xml .= '</urlset>';
        header('Content-Type: application/xml; charset=UTF-8');
        echo $xml;
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        echo "User-agent: *\nAllow: /\nDisallow: /admin/\nSitemap: " . absolute_url('sitemap.xml') . "\n";
    }

    private function page(string $template, array $data = [], ?string $title = null, ?string $description = null): void
    {
        $data['title'] = $title ?? site_name();
        $data['description'] = $description ?? setting('site_description', 'Biophilo');
        $data['canonical'] = absolute_url(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $data['bodyClass'] = $data['bodyClass'] ?? '';
        $data['footerCategories'] = $this->content->categoriesAll('science');
        $data['headerCategories'] = $data['footerCategories'];
        View::page($template, $data);
    }

    private function fillList(array $primary, array $fallback, int $limit): array
    {
        $items = [];
        $ids = [];
        foreach (array_merge($primary, $fallback) as $item) {
            $id = (int) $item['id'];
            if (isset($ids[$id])) {
                continue;
            }
            $ids[$id] = true;
            $items[] = $item;
            if (count($items) >= $limit) {
                break;
            }
        }
        return $items;
    }

    private function filters(): array
    {
        $filters = [];
        foreach (['q', 'category', 'type', 'difficulty', 'level', 'format', 'resource_type', 'access_type', 'sort'] as $key) {
            if (isset($_GET[$key]) && is_string($_GET[$key]) && trim($_GET[$key]) !== '') {
                $filters[$key] = trim($_GET[$key]);
            }
        }
        return $filters;
    }

    private function pageNumber(): int
    {
        $value = $this->queryString('page', '1');
        if (!preg_match('/^[0-9]+$/', $value)) {
            return 1;
        }
        $page = (int) $value;
        return $page > 0 ? $page : 1;
    }

    private function queryString(string $key, string $default = ''): string
    {
        $value = $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $default;
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }
}
