<?php

declare(strict_types=1);

final class AdminController
{
    private Database $db;
    private Content $content;
    private Auth $auth;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->content = new Content($db);
        $this->auth = new Auth($db);
    }

    public function login(): void
    {
        if ($this->auth->check()) {
            redirect('admin');
        }
        $error = null;
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Security::requireCsrf();
            $username = trim((string) old('username'));
            $password = (string) old('password');
            if ($username === '' || $password === '') {
                $error = 'نام کاربری و رمز عبور را وارد کنید.';
            } elseif ($this->auth->login($username, $password)) {
                redirect('admin');
            } else {
                $error = 'نام کاربری یا رمز عبور نادرست است، یا تلاش‌های ورود بیش از حد بوده است.';
            }
        }
        View::page('admin.login', [
            'title' => 'ورود مدیر | Biophilo',
            'description' => 'ورود به پنل مدیریت Biophilo',
            'error' => $error,
            'canonical' => absolute_url('admin/login'),
        ], 'layouts.auth');
    }

    public function logout(): void
    {
        $this->auth->require();
        Security::requireCsrf();
        $this->auth->logout();
        header('Location: ' . url('admin/login?logged_out=1'));
        exit;
    }

    public function dashboard(): void
    {
        $this->auth->require();
        $tables = ['articles' => 'مقالات', 'courses' => 'دوره‌ها', 'learning_paths' => 'مسیرهای یادگیری', 'resources' => 'منابع', 'experts' => 'پروفایل‌ها'];
        $stats = [];
        $recent = [];
        foreach ($tables as $table => $label) {
            $stats[$table] = [
                'label' => $label,
                'total' => (int) $this->db->value("SELECT COUNT(*) FROM `{$table}`"),
                'published' => (int) $this->db->value("SELECT COUNT(*) FROM `{$table}` WHERE status = 'published'"),
                'draft' => (int) $this->db->value("SELECT COUNT(*) FROM `{$table}` WHERE status = 'draft'"),
            ];
            $titleField = $table === 'resources' ? 'name' : ($table === 'experts' ? 'full_name' : 'title');
            $rows = $this->db->fetchAll("SELECT id, `{$titleField}` AS title, status, updated_at FROM `{$table}` ORDER BY updated_at DESC LIMIT 3");
            foreach ($rows as $row) {
                $row['content_type'] = $this->content->typeForTable($table);
                $row['table'] = $table;
                $recent[] = $row;
            }
        }
        usort($recent, static fn (array $a, array $b): int => strcmp((string) $b['updated_at'], (string) $a['updated_at']));
        $messageCount = (int) $this->db->value('SELECT COUNT(*) FROM contact_messages');
        $recentMessages = $this->db->fetchAll('SELECT id, name, email, message, created_at FROM contact_messages ORDER BY created_at DESC LIMIT 5');
        View::page('admin.dashboard', [
            'title' => 'پیشخوان | Biophilo',
            'description' => 'آمار و فعالیت‌های پنل مدیریت',
            'stats' => $stats,
            'recent' => array_slice($recent, 0, 8),
            'messageCount' => $messageCount,
            'recentMessages' => $recentMessages,
            'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    public function resource(string $resource): void
    {
        $this->auth->require();
        if ($resource === 'messages') {
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                throw new HttpException(405);
            }
            $this->messagesList();
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::requireCsrf();
            if ($resource === 'settings') {
                $this->saveSettings();
                return;
            }
            if ($resource === 'categories') {
                $this->saveCategory();
                return;
            }
            if ($resource === 'tags') {
                $this->saveTag();
                return;
            }
            $config = $this->config($resource);
            $this->saveContent($config);
            return;
        }
        if ($resource === 'categories') {
            $this->categoriesList();
            return;
        }
        if ($resource === 'tags') {
            $this->tagsList();
            return;
        }
        if ($resource === 'media') {
            $this->mediaList();
            return;
        }
        if ($resource === 'settings') {
            $this->settingsForm();
            return;
        }
        $this->contentList($this->config($resource));
    }

    public function resourceNew(string $resource): void
    {
        $this->auth->require();
        if ($resource === 'messages') {
            throw new HttpException($_SERVER['REQUEST_METHOD'] === 'POST' ? 405 : 404);
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->resource($resource);
            return;
        }
        if ($resource === 'categories') {
            $this->categoryForm();
            return;
        }
        if ($resource === 'tags') {
            $this->tagForm();
            return;
        }
        $this->contentForm($this->config($resource));
    }

    public function resourceAction(string $resource, string $action): void
    {
        $this->auth->require();
        if ($resource === 'media' && $action === 'upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::requireCsrf();
            $this->uploadMedia();
            return;
        }
        throw new HttpException(404);
    }

    public function resourceItem(string $resource, string $id, string $action): void
    {
        $this->auth->require();
        $id = (int) $id;
        if ($resource === 'messages') {
            if ($action === 'view') {
                if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                    throw new HttpException(405);
                }
                $this->messageView($id);
                return;
            }
            if ($action === 'delete') {
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    throw new HttpException(405);
                }
                Security::requireCsrf();
                $this->deleteMessage($id);
                return;
            }
            throw new HttpException(404);
        }
        if ($resource === 'media') {
            if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
                Security::requireCsrf();
                $this->deleteMedia($id);
                return;
            }
            if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
                Security::requireCsrf();
                $this->updateMedia($id);
                return;
            }
            if ($action === 'edit') {
                $this->mediaForm($id);
                return;
            }
        }
        if ($resource === 'categories' || $resource === 'tags') {
            if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
                Security::requireCsrf();
                $this->deleteTaxonomy($resource, $id);
                return;
            }
            if ($action === 'edit') {
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    Security::requireCsrf();
                    $resource === 'categories' ? $this->saveCategory($id) : $this->saveTag($id);
                } else {
                    $resource === 'categories' ? $this->categoryForm($id) : $this->tagForm($id);
                }
                return;
            }
        }
        $config = $this->config($resource);
        if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::requireCsrf();
            $this->content->deleteContent($config['table'], $id);
            flash('success', 'رکورد حذف شد.');
            redirect('admin/' . $resource);
        }
        if ($action === 'toggle' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::requireCsrf();
            $record = $this->content->adminById($config['table'], $id);
            if (!$record) {
                throw new HttpException(404);
            }
            $status = $record['status'] === 'published' ? 'draft' : 'published';
            $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
            if ($status === 'published' && empty($record['published_at'])) {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
            $this->db->update($config['table'], $data, ['id' => $id]);
            flash('success', $status === 'published' ? 'رکورد منتشر شد.' : 'رکورد به پیش‌نویس تغییر کرد.');
            redirect('admin/' . $resource);
        }
        if ($action === 'preview') {
            $record = $this->content->adminById($config['table'], $id);
            if (!$record) {
                throw new HttpException(404);
            }
            $this->preview($config, $record);
            return;
        }
        if ($action === 'edit') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                Security::requireCsrf();
                $this->saveContent($config, $id);
            } else {
                $this->contentForm($config, $id);
            }
            return;
        }
        throw new HttpException(404);
    }

    private function contentList(array $config): void
    {
        $table = $config['table'];
        $where = [];
        $params = [];
        $query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
        $status = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
        if ($query !== '') {
            $titleField = $config['titleField'];
            $where[] = "`{$titleField}` LIKE ?";
            $params[] = '%' . $query . '%';
        }
        if (in_array($status, ['draft', 'published'], true)) {
            $where[] = 'status = ?';
            $params[] = $status;
        }
        $rows = $this->db->fetchAll("SELECT * FROM `{$table}`" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY updated_at DESC', $params);
        View::page('admin.list', [
            'title' => $config['label'] . ' | مدیریت Biophilo',
            'description' => 'مدیریت ' . $config['label'],
            'config' => $config,
            'rows' => $rows,
            'query' => $query,
            'status' => $status,
            'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function contentForm(array $config, ?int $id = null): void
    {
        $record = $id ? $this->content->adminById($config['table'], $id) : null;
        if ($id && !$record) {
            throw new HttpException(404);
        }
        $record = $record ?: $this->defaults($config);
        View::page('admin.form', [
            'title' => ($id ? 'ویرایش ' : 'افزودن ') . $config['singular'] . ' | Biophilo',
            'description' => 'فرم مدیریت محتوا',
            'config' => $config,
            'record' => $record,
            'categories' => $this->content->categoriesAll(),
            'tags' => $this->content->tagsAll(),
            'selectedCategories' => $id ? $this->content->categoryIds($config['type'], $id) : [],
            'selectedTags' => $id ? $this->content->tagIds($config['type'], $id) : [],
            'stages' => $config['table'] === 'learning_paths' && $id ? $this->db->fetchAll('SELECT * FROM learning_path_items WHERE learning_path_id = ? ORDER BY stage_order, id', [$id]) : [],
            'mediaItems' => $this->db->fetchAll('SELECT * FROM media ORDER BY uploaded_at DESC'),
            'contentOptions' => $config['table'] === 'learning_paths' ? $this->learningContentOptions() : [],
            'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function saveContent(array $config, ?int $id = null): void
    {
        $isNew = $id === null;
        $table = $config['table'];
        $existing = $id ? $this->content->adminById($table, $id) : null;
        if ($id && !$existing) {
            throw new HttpException(404);
        }
        $data = [];
        foreach ($config['fields'] as $field) {
            $name = $field['name'];
            if (($field['type'] ?? '') === 'checkbox') {
                $data[$name] = isset($_POST[$name]) && is_scalar($_POST[$name]) && !empty($_POST[$name]) ? 1 : 0;
                continue;
            }
            $value = array_key_exists($name, $_POST) && is_scalar($_POST[$name])
                ? trim((string) $_POST[$name])
                : (string) ($existing[$name] ?? '');
            if (($field['type'] ?? '') === 'textarea' && $name === 'body') {
                $value = Security::sanitizeHtml($value);
            }
            if (($field['type'] ?? '') === 'number') {
                $value = $value === '' ? 0 : (int) $value;
            }
            if (($field['type'] ?? '') === 'price') {
                $value = $value === '' ? 0 : (float) $value;
            }
            $data[$name] = $value;
        }
        foreach ($config['fields'] as $field) {
            if (!empty($field['required']) && trim((string) ($data[$field['name']] ?? '')) === '') {
                flash('error', $field['label'] . ' الزامی است.');
                redirect('admin/' . $config['resource'] . ($id ? '/' . $id . '/edit' : '/new'));
            }
        }
        $title = $data[$config['titleField']] ?? '';
        if ($title === '') {
            flash('error', 'عنوان یا نام الزامی است.');
            redirect('admin/' . $config['resource'] . ($id ? '/' . $id . '/edit' : '/new'));
        }
        if (!in_array($data['status'] ?? 'draft', ['draft', 'published'], true)) {
            $data['status'] = 'draft';
        }
        $slugInput = trim((string) ($data['slug'] ?? ''));
        $data['slug'] = Security::slugify($slugInput !== '' ? $slugInput : $title);
        $data['slug'] = $this->uniqueSlug($table, $data['slug'], $id);
        $data['published_at'] = $existing['published_at'] ?? null;
        if (($data['status'] ?? 'draft') === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        foreach (['website', 'external_url'] as $urlField) {
            if (array_key_exists($urlField, $data) && $data[$urlField] !== '' && !preg_match('#^https?://#i', $data[$urlField])) {
                flash('error', 'نشانی وب‌سایت باید با http یا https شروع شود.');
                redirect('admin/' . $config['resource'] . ($id ? '/' . $id . '/edit' : '/new'));
            }
        }
        foreach (['featured_image', 'cover_image', 'image', 'profile_image'] as $imageField) {
            if (array_key_exists($imageField, $data)) {
                $data[$imageField] = $this->cleanImagePath($data[$imageField]);
            }
        }
        $this->db->beginTransaction();
        try {
            if ($id) {
                $this->db->update($table, $data, ['id' => $id]);
            } else {
                $id = (int) $this->db->insert($table, $data);
            }
            $this->content->syncRelations($config['type'], $id, $_POST['category_ids'] ?? [], $_POST['tag_ids'] ?? []);
            if ($table === 'learning_paths') {
                $stageError = $this->saveStages($id);
                if ($stageError !== null) {
                    $this->db->rollBack();
                    flash('error', $stageError);
                    redirect('admin/' . $config['resource'] . ($id ? '/' . $id . '/edit' : '/new'));
                }
            }
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
        flash('success', $isNew ? 'رکورد ایجاد شد.' : 'تغییرات ذخیره شد.');
        redirect('admin/' . $config['resource']);
    }

    private function saveStages(int $pathId): ?string
    {
        $titles = $_POST['stage_title'] ?? [];
        $descriptions = $_POST['stage_description'] ?? [];
        $links = $_POST['stage_content'] ?? [];
        if (!is_array($titles)) {
            return null;
        }
        $descriptions = is_array($descriptions) ? $descriptions : [];
        $links = is_array($links) ? $links : [];
        $stages = [];
        foreach ($titles as $index => $title) {
            if (!is_scalar($title)) {
                continue;
            }
            $title = trim((string) $title);
            if ($title === '') {
                continue;
            }
            $contentType = null;
            $contentId = null;
            $link = isset($links[$index]) && is_scalar($links[$index]) ? (string) $links[$index] : '';
            if ($link !== '') {
                $validLink = false;
                if (str_contains($link, ':')) {
                    [$possibleType, $possibleId] = explode(':', $link, 2);
                    $table = $this->content->tableForType($possibleType);
                    if ($table && ctype_digit($possibleId) && (int) $possibleId > 0 && $this->content->adminById($table, (int) $possibleId)) {
                        $contentType = $possibleType;
                        $contentId = (int) $possibleId;
                        $validLink = true;
                    }
                }
                if (!$validLink) {
                    return 'پیوند مرحله باید یکی از محتواهای موجود باشد؛ مرحله ذخیره نشد.';
                }
            }
            $description = isset($descriptions[$index]) && is_scalar($descriptions[$index]) ? (string) $descriptions[$index] : '';
            $stages[] = [
                'learning_path_id' => $pathId,
                'content_type' => $contentType,
                'content_id' => $contentId,
                'stage_order' => count($stages) + 1,
                'stage_title' => $title,
                'stage_description' => trim($description),
            ];
        }
        $this->db->delete('learning_path_items', ['learning_path_id' => $pathId]);
        foreach ($stages as $stage) {
            $this->db->insert('learning_path_items', $stage);
        }
        return null;
    }

    private function preview(array $config, array $record): void
    {
        $table = $config['table'];
        $type = $config['type'];
        $record['status'] = 'published';
        $data = [
            'title' => $record[$config['titleField']] . ' | پیش‌نمایش',
            'description' => 'پیش‌نمایش پیش از انتشار',
            'canonical' => absolute_url('admin'),
            'preview' => true,
        ];
        if ($table === 'articles') {
            $body = Security::addHeadingIds(Security::sanitizeHtml($record['body']));
            $data += ['article' => $record, 'body' => $body, 'toc' => Security::headingList($body), 'categories' => $this->content->categories($type, $record['id']), 'tags' => $this->content->tags($type, $record['id']), 'related' => [], 'references' => []];
            View::page('journal.show', $data);
        } elseif ($table === 'courses') {
            $data += ['course' => $record, 'categories' => $this->content->categories($type, $record['id']), 'tags' => $this->content->tags($type, $record['id']), 'related' => []];
            View::page('academy.show', $data);
        } elseif ($table === 'learning_paths') {
            $data += ['path' => $record, 'items' => $this->db->fetchAll('SELECT * FROM learning_path_items WHERE learning_path_id = ? ORDER BY stage_order', [$record['id']]), 'categories' => [], 'related' => []];
            View::page('learning_paths.show', $data);
        } elseif ($table === 'resources') {
            $data += ['resource' => $record, 'categories' => [], 'tags' => [], 'related' => [], 'relatedArticles' => []];
            View::page('resources.show', $data);
        } else {
            $data += ['expert' => $record, 'categories' => [], 'related' => []];
            View::page('community.show', $data);
        }
    }

    private function categoriesList(): void
    {
        View::page('admin.categories', [
            'title' => 'دسته‌بندی‌ها | Biophilo', 'description' => 'مدیریت دسته‌بندی‌ها',
            'rows' => $this->db->fetchAll('SELECT * FROM categories ORDER BY scope, display_order, name'),
            'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function categoryForm(?int $id = null): void
    {
        $record = $id ? $this->db->fetch('SELECT * FROM categories WHERE id = ?', [$id]) : ['name' => '', 'slug' => '', 'description' => '', 'scope' => 'science', 'parent_id' => '', 'display_order' => 0, 'is_active' => 1];
        if ($id && !$record) {
            throw new HttpException(404);
        }
        View::page('admin.taxonomy_form', [
            'title' => 'فرم دسته‌بندی | Biophilo', 'description' => 'دسته‌بندی', 'kind' => 'categories', 'record' => $record, 'id' => $id,
            'parents' => $this->db->fetchAll("SELECT id, name FROM categories WHERE scope = 'science' AND id != ? ORDER BY name", [$id ?? 0]),
            'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function saveCategory(?int $id = null): void
    {
        $name = trim((string) old('name'));
        if ($name === '') {
            flash('error', 'نام دسته‌بندی الزامی است.');
            redirect('admin/categories' . ($id ? '/' . $id . '/edit' : '/new'));
        }
        $data = [
            'name' => $name,
            'slug' => $this->uniqueSlug('categories', Security::slugify((string) old('slug', $name)), $id),
            'description' => trim((string) old('description')),
            'scope' => in_array(old('scope', 'science'), ['science', 'article_type'], true) ? old('scope', 'science') : 'science',
            'parent_id' => old('parent_id') !== '' && is_numeric(old('parent_id')) ? (int) old('parent_id') : null,
            'display_order' => is_numeric(old('display_order', 0)) ? (int) old('display_order', 0) : 0,
            'is_active' => isset($_POST['is_active']) && is_scalar($_POST['is_active']) && !empty($_POST['is_active']) ? 1 : 0,
        ];
        if ($id) {
            $this->db->update('categories', $data, ['id' => $id]);
        } else {
            $this->db->insert('categories', $data);
        }
        flash('success', 'دسته‌بندی ذخیره شد.');
        redirect('admin/categories');
    }

    private function deleteTaxonomy(string $resource, int $id): void
    {
        $table = $resource === 'categories' ? 'categories' : 'tags';
        $this->db->delete($table, ['id' => $id]);
        flash('success', 'رکورد حذف شد.');
        redirect('admin/' . $resource);
    }

    private function tagsList(): void
    {
        View::page('admin.tags', [
            'title' => 'برچسب‌ها | Biophilo', 'description' => 'مدیریت برچسب‌ها',
            'rows' => $this->content->tagsAll(), 'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function tagForm(?int $id = null): void
    {
        $record = $id ? $this->db->fetch('SELECT * FROM tags WHERE id = ?', [$id]) : ['name' => '', 'slug' => ''];
        if ($id && !$record) {
            throw new HttpException(404);
        }
        View::page('admin.taxonomy_form', [
            'title' => 'فرم برچسب | Biophilo', 'description' => 'برچسب', 'kind' => 'tags', 'record' => $record, 'id' => $id,
            'parents' => [], 'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function saveTag(?int $id = null): void
    {
        $name = trim((string) old('name'));
        if ($name === '') {
            flash('error', 'نام برچسب الزامی است.');
            redirect('admin/tags' . ($id ? '/' . $id . '/edit' : '/new'));
        }
        $data = ['name' => $name, 'slug' => $this->uniqueSlug('tags', Security::slugify((string) old('slug', $name)), $id)];
        if ($id) {
            $this->db->update('tags', $data, ['id' => $id]);
        } else {
            $this->db->insert('tags', $data);
        }
        flash('success', 'برچسب ذخیره شد.');
        redirect('admin/tags');
    }

    private function mediaList(): void
    {
        View::page('admin.media', [
            'title' => 'کتابخانه رسانه | Biophilo', 'description' => 'مدیریت فایل‌های تصویری',
            'rows' => $this->db->fetchAll('SELECT * FROM media ORDER BY uploaded_at DESC'), 'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function mediaForm(int $id): void
    {
        $record = $this->db->fetch('SELECT * FROM media WHERE id = ?', [$id]);
        if (!$record) {
            throw new HttpException(404);
        }
        View::page('admin.media_form', [
            'title' => 'ویرایش رسانه | Biophilo', 'description' => 'توضیح تصویر', 'record' => $record, 'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function uploadMedia(): void
    {
        $file = $_FILES['image'] ?? null;
        if (!is_array($file) || !isset($file['error']) || !is_scalar($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'فایل تصویری انتخاب کنید.');
            redirect('admin/media');
        }
        $tmpName = $file['tmp_name'] ?? null;
        $originalName = $file['name'] ?? null;
        $size = $file['size'] ?? null;
        if (!is_string($tmpName) || $tmpName === '' || !is_string($originalName) || !is_scalar($size)) {
            flash('error', 'فایل تصویری انتخاب کنید.');
            redirect('admin/media');
        }
        $max = $GLOBALS['biophilo_app']['max_upload_size'];
        if ((int) $size > $max) {
            flash('error', 'حجم تصویر بیش از ۵ مگابایت است.');
            redirect('admin/media');
        }
        $mime = '';
        if (function_exists('finfo_open')) {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName) ?: '';
        } elseif (function_exists('mime_content_type')) {
            $mime = mime_content_type($tmpName) ?: '';
        }
        if ($mime === '' && function_exists('getimagesize')) {
            $imageInfo = @getimagesize($tmpName);
            $mime = is_array($imageInfo) ? ($imageInfo['mime'] ?? '') : '';
        }
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $originalExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!isset($extensions[$mime]) || !in_array($originalExtension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            flash('error', 'فقط تصاویر JPG، PNG، WebP و GIF مجاز هستند.');
            redirect('admin/media');
        }
        if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true) && function_exists('getimagesize') && !@getimagesize($tmpName)) {
            flash('error', 'فایل تصویر معتبر نیست.');
            redirect('admin/media');
        }
        $filename = bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
        $destination = $GLOBALS['biophilo_app']['base_path'] . '/public/uploads/' . $filename;
        if (!move_uploaded_file($tmpName, $destination)) {
            flash('error', 'ذخیره فایل ممکن نشد.');
            redirect('admin/media');
        }
        try {
            $this->db->insert('media', [
                'filename' => $filename, 'original_name' => Security::cleanFilename($originalName), 'mime_type' => $mime,
                'alt_text' => trim((string) old('alt_text')), 'caption' => trim((string) old('caption')),
            ]);
            flash('success', 'تصویر بارگذاری شد.');
        } catch (Throwable $error) {
            @unlink($destination);
            throw $error;
        }
        redirect('admin/media');
    }

    private function updateMedia(int $id): void
    {
        $this->db->update('media', [
            'alt_text' => trim((string) old('alt_text')),
            'caption' => trim((string) old('caption')),
        ], ['id' => $id]);
        flash('success', 'توضیح تصویر ذخیره شد.');
        redirect('admin/media');
    }

    private function deleteMedia(int $id): void
    {
        $media = $this->db->fetch('SELECT * FROM media WHERE id = ?', [$id]);
        if (!$media) {
            throw new HttpException(404);
        }
        $filename = $media['filename'];
        $used = false;
        foreach (['articles' => 'featured_image', 'courses' => 'cover_image', 'resources' => 'image', 'experts' => 'profile_image'] as $table => $column) {
            if ($this->db->value("SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = ?", ['uploads/' . $filename]) > 0) {
                $used = true;
                break;
            }
        }
        if ($used) {
            flash('error', 'این تصویر در محتوایی استفاده شده و قابل حذف نیست.');
            redirect('admin/media');
        }
        $this->db->delete('media', ['id' => $id]);
        $path = $GLOBALS['biophilo_app']['base_path'] . '/public/uploads/' . basename($filename);
        if (is_file($path)) {
            unlink($path);
        }
        flash('success', 'تصویر حذف شد.');
        redirect('admin/media');
    }

    private function messagesList(): void
    {
        $query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
        $params = [];
        $where = '';
        if ($query !== '') {
            $where = ' WHERE name LIKE ? OR email LIKE ? OR message LIKE ?';
            $params = array_fill(0, 3, '%' . $query . '%');
        }
        $rows = $this->db->fetchAll('SELECT * FROM contact_messages' . $where . ' ORDER BY created_at DESC', $params);
        $total = (int) $this->db->value('SELECT COUNT(*) FROM contact_messages');
        View::page('admin.messages', [
            'title' => 'پیام‌ها و فرم‌ها | مدیریت Biophilo',
            'description' => 'مشاهده و مدیریت پیام‌های فرم تماس',
            'rows' => $rows,
            'query' => $query,
            'total' => $total,
            'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function messageView(int $id): void
    {
        $message = $this->db->fetch('SELECT * FROM contact_messages WHERE id = ?', [$id]);
        if (!$message) {
            throw new HttpException(404);
        }
        View::page('admin.message', [
            'title' => 'پیام از ' . $message['name'] . ' | مدیریت Biophilo',
            'description' => 'مشاهده پیام فرم تماس',
            'message' => $message,
            'replyEmail' => filter_var($message['email'], FILTER_VALIDATE_EMAIL) ? $message['email'] : '',
            'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function deleteMessage(int $id): void
    {
        $message = $this->db->fetch('SELECT id FROM contact_messages WHERE id = ?', [$id]);
        if (!$message) {
            throw new HttpException(404);
        }
        $this->db->delete('contact_messages', ['id' => $id]);
        flash('success', 'پیام حذف شد.');
        redirect('admin/messages');
    }

    private function settingsForm(): void
    {
        $settings = [];
        foreach ($this->settingKeys() as $key) {
            $settings[$key] = setting($key, $this->settingDefault($key));
        }
        View::page('admin.settings', [
            'title' => 'تنظیمات سایت و برند | ' . Brand::name(),
            'description' => 'تنظیمات عمومی، هویت برند، رنگ‌ها و فونت',
            'settings' => $settings,
            'adminUser' => $this->auth->user(),
        ], 'layouts.admin');
    }

    private function saveSettings(): void
    {
        $values = [];
        foreach ($this->settingKeys() as $key) {
            if ($key === 'brand_logo') {
                continue;
            }
            $value = trim((string) old($key));
            if (in_array($key, ['brand_name', 'brand_tagline'], true)) {
                $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
                $maximum = $key === 'brand_name' ? 80 : 160;
                if ($length > $maximum) {
                    flash('error', 'نام یا توضیح برند بیش از حد مجاز است.');
                    redirect('admin/settings');
                }
            }
            if ($key === 'brand_name' && $value === '') {
                flash('error', 'نام برند نمی‌تواند خالی باشد.');
                redirect('admin/settings');
            }
            if (in_array($key, ['social_instagram', 'social_linkedin'], true) && $value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) {
                flash('error', 'نشانی شبکه‌های اجتماعی معتبر نیست.');
                redirect('admin/settings');
            }
            if ($key === 'contact_email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                flash('error', 'ایمیل تماس معتبر نیست.');
                redirect('admin/settings');
            }
            if (in_array($key, ['brand_primary_color', 'brand_secondary_color', 'brand_accent_color', 'brand_background_color', 'brand_text_color'], true) && !Brand::isValidColor($value)) {
                flash('error', 'رنگ‌های برند باید در قالب hexadecimal شش‌رقمی مانند #8B5CF6 باشند.');
                redirect('admin/settings');
            }
            if ($key === 'brand_font' && !Brand::isValidFont($value)) {
                flash('error', 'فونت انتخاب‌شده معتبر نیست.');
                redirect('admin/settings');
            }
            $values[$key] = $value;
        }

        // Validate and store a new logo before changing any settings.
        $upload = $this->storeBrandLogo();
        if ($upload !== null) {
            $values['brand_logo'] = $upload['path'];
        } elseif (!empty(old('brand_logo_reset'))) {
            $values['brand_logo'] = Brand::DEFAULT_LOGO;
        } else {
            $values['brand_logo'] = Brand::logoPath();
        }
        $newLogoDestination = $upload['destination'] ?? null;

        try {
            $this->db->beginTransaction();
            foreach ($values as $key => $value) {
                $this->saveSetting($key, $value);
            }
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            if (is_string($newLogoDestination) && $newLogoDestination !== '' && is_file($newLogoDestination)) {
                @unlink($newLogoDestination);
            }
            throw $error;
        }
        unset($GLOBALS['settings']);
        flash('success', 'تنظیمات سایت و برند ذخیره شد.');
        redirect('admin/settings');
    }

    private function settingKeys(): array
    {
        return array_merge(
            ['site_title', 'site_description', 'contact_email', 'footer_about', 'social_instagram', 'social_linkedin', 'seo_defaults'],
            array_keys(Brand::defaults())
        );
    }

    private function settingDefault(string $key): string
    {
        $defaults = Brand::defaults();
        return isset($defaults[$key]) && is_scalar($defaults[$key]) ? (string) $defaults[$key] : '';
    }

    private function saveSetting(string $key, string $value): void
    {
        $now = date('Y-m-d H:i:s');
        $existing = $this->db->fetch('SELECT id FROM site_settings WHERE setting_key = ?', [$key]);
        if ($existing) {
            $this->db->update('site_settings', ['setting_value' => $value, 'updated_at' => $now], ['id' => $existing['id']]);
            return;
        }
        $this->db->insert('site_settings', ['setting_key' => $key, 'setting_value' => $value, 'updated_at' => $now]);
    }

    private function storeBrandLogo(): ?array
    {
        $file = $_FILES['brand_logo'] ?? null;
        if ($file === null) {
            return null;
        }
        if (!is_array($file) || !isset($file['error']) || !is_scalar($file['error'])) {
            flash('error', 'فایل لوگوی برند معتبر نیست.');
            redirect('admin/settings');
        }
        $error = (int) $file['error'];
        if ($error === UPLOAD_ERR_NO_FILES) {
            return null;
        }
        if ($error !== UPLOAD_ERR_OK) {
            flash('error', 'بارگذاری لوگو انجام نشد. دوباره تلاش کنید.');
            redirect('admin/settings');
        }

        $tmpName = $file['tmp_name'] ?? null;
        $originalName = $file['name'] ?? null;
        $size = $file['size'] ?? null;
        if (!is_string($tmpName) || $tmpName === '' || !is_string($originalName) || !is_scalar($size)) {
            flash('error', 'فایل لوگوی برند معتبر نیست.');
            redirect('admin/settings');
        }
        $max = $GLOBALS['biophilo_app']['max_upload_size'];
        if ((int) $size > $max) {
            flash('error', 'حجم لوگو بیش از ۵ مگابایت است.');
            redirect('admin/settings');
        }

        $mime = '';
        if (function_exists('finfo_open')) {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName) ?: '';
        } elseif (function_exists('mime_content_type')) {
            $mime = mime_content_type($tmpName) ?: '';
        }
        if ($mime === '' && function_exists('getimagesize')) {
            $imageInfo = @getimagesize($tmpName);
            $mime = is_array($imageInfo) ? ($imageInfo['mime'] ?? '') : '';
        }
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $originalExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!isset($extensions[$mime]) || !in_array($originalExtension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            flash('error', 'فقط تصاویر JPG، PNG، WebP و GIF برای لوگو مجاز هستند.');
            redirect('admin/settings');
        }
        if (function_exists('getimagesize') && !@getimagesize($tmpName)) {
            flash('error', 'فایل لوگوی تصویر معتبری نیست.');
            redirect('admin/settings');
        }

        $filename = bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
        $directory = $GLOBALS['biophilo_app']['base_path'] . '/public/uploads';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            flash('error', 'ساختن پوشه بارگذاری ممکن نشد.');
            redirect('admin/settings');
        }
        $destination = $directory . '/' . $filename;
        if (!move_uploaded_file($tmpName, $destination)) {
            flash('error', 'ذخیره فایل لوگو ممکن نشد.');
            redirect('admin/settings');
        }
        return ['path' => 'uploads/' . $filename, 'destination' => $destination];
    }

    private function config(string $resource): array
    {
        $configs = [
            'articles' => [
                'resource' => 'articles', 'table' => 'articles', 'type' => 'article', 'label' => 'مقالات', 'singular' => 'مقاله', 'titleField' => 'title',
                'fields' => [
                    ['name' => 'title', 'label' => 'عنوان', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'نشانی لاتین (slug)', 'type' => 'text'],
                    ['name' => 'author_name', 'label' => 'نویسنده', 'type' => 'text', 'required' => true],
                    ['name' => 'excerpt', 'label' => 'خلاصه', 'type' => 'textarea'],
                    ['name' => 'body', 'label' => 'متن مقاله (HTML امن)', 'type' => 'textarea'],
                    ['name' => 'featured_image', 'label' => 'تصویر شاخص', 'type' => 'image'],
                    ['name' => 'article_type', 'label' => 'نوع مقاله', 'type' => 'select', 'options' => ['educational' => 'آموزشی', 'specialist' => 'تخصصی', 'research-analysis' => 'تحلیل پژوهش', 'tutorial' => 'راهنمای ابزار', 'review' => 'مرور علمی', 'news' => 'خبر علمی']],
                    ['name' => 'difficulty', 'label' => 'سطح', 'type' => 'select', 'options' => ['beginner' => 'مقدماتی', 'intermediate' => 'میان‌سطح', 'advanced' => 'پیشرفته']],
                    ['name' => 'reading_time', 'label' => 'زمان مطالعه (دقیقه)', 'type' => 'number'],
                    ['name' => 'status', 'label' => 'وضعیت', 'type' => 'select', 'options' => ['draft' => 'پیش‌نویس', 'published' => 'منتشر شده']],
                    ['name' => 'is_featured', 'label' => 'نمایش در بخش ویژه', 'type' => 'checkbox'],
                ],
            ],
            'courses' => [
                'resource' => 'courses', 'table' => 'courses', 'type' => 'course', 'label' => 'دوره‌ها', 'singular' => 'دوره', 'titleField' => 'title',
                'fields' => [
                    ['name' => 'title', 'label' => 'عنوان', 'type' => 'text', 'required' => true], ['name' => 'slug', 'label' => 'نشانی لاتین', 'type' => 'text'],
                    ['name' => 'instructor_name', 'label' => 'مدرس', 'type' => 'text', 'required' => true], ['name' => 'excerpt', 'label' => 'خلاصه', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'توضیحات', 'type' => 'textarea'], ['name' => 'cover_image', 'label' => 'تصویر جلد', 'type' => 'image'],
                    ['name' => 'level', 'label' => 'سطح', 'type' => 'select', 'options' => ['beginner' => 'مقدماتی', 'intermediate' => 'میان‌سطح', 'advanced' => 'پیشرفته']],
                    ['name' => 'duration', 'label' => 'مدت زمان', 'type' => 'text'],
                    ['name' => 'format', 'label' => 'قالب برگزاری', 'type' => 'select', 'options' => ['course' => 'دوره', 'workshop' => 'کارگاه', 'webinar' => 'وبینار']],
                    ['name' => 'price', 'label' => 'قیمت', 'type' => 'price'],
                    ['name' => 'is_free', 'label' => 'رایگان', 'type' => 'checkbox'], ['name' => 'curriculum', 'label' => 'سرفصل‌ها', 'type' => 'textarea'],
                    ['name' => 'learning_objectives', 'label' => 'اهداف یادگیری', 'type' => 'textarea'], ['name' => 'prerequisites', 'label' => 'پیش‌نیازها', 'type' => 'textarea'],
                    ['name' => 'target_audience', 'label' => 'مخاطب هدف', 'type' => 'textarea'],
                    ['name' => 'status', 'label' => 'وضعیت', 'type' => 'select', 'options' => ['draft' => 'پیش‌نویس', 'published' => 'منتشر شده']],
                    ['name' => 'is_featured', 'label' => 'دوره ویژه', 'type' => 'checkbox'],
                ],
            ],
            'learning-paths' => [
                'resource' => 'learning-paths', 'table' => 'learning_paths', 'type' => 'learning_path', 'label' => 'مسیرهای یادگیری', 'singular' => 'مسیر یادگیری', 'titleField' => 'title',
                'fields' => [
                    ['name' => 'title', 'label' => 'عنوان', 'type' => 'text', 'required' => true], ['name' => 'slug', 'label' => 'نشانی لاتین', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'معرفی', 'type' => 'textarea'], ['name' => 'target_audience', 'label' => 'مخاطب هدف', 'type' => 'textarea'],
                    ['name' => 'difficulty', 'label' => 'سطح', 'type' => 'select', 'options' => ['beginner' => 'مقدماتی', 'intermediate' => 'میان‌سطح', 'advanced' => 'پیشرفته']],
                    ['name' => 'status', 'label' => 'وضعیت', 'type' => 'select', 'options' => ['draft' => 'پیش‌نویس', 'published' => 'منتشر شده']],
                    ['name' => 'is_featured', 'label' => 'مسیر ویژه', 'type' => 'checkbox'],
                ],
            ],
            'resources' => [
                'resource' => 'resources', 'table' => 'resources', 'type' => 'resource', 'label' => 'منابع', 'singular' => 'منبع', 'titleField' => 'name',
                'fields' => [
                    ['name' => 'name', 'label' => 'نام', 'type' => 'text', 'required' => true], ['name' => 'slug', 'label' => 'نشانی لاتین', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'توضیح کوتاه', 'type' => 'textarea'], ['name' => 'purpose', 'label' => 'هدف و کاربرد', 'type' => 'textarea'],
                    ['name' => 'applications', 'label' => 'کاربردها', 'type' => 'textarea'], ['name' => 'resource_type', 'label' => 'نوع منبع', 'type' => 'select', 'options' => ['database' => 'پایگاه داده', 'tool' => 'ابزار آنلاین', 'software' => 'نرم‌افزار', 'educational' => 'منبع آموزشی', 'book' => 'کتاب و مرجع', 'opportunity' => 'فرصت پژوهشی', 'job' => 'فرصت شغلی', 'event' => 'رویداد علمی']],
                    ['name' => 'access_type', 'label' => 'دسترسی', 'type' => 'select', 'options' => ['free' => 'رایگان', 'paid' => 'پولی', 'freemium' => 'رایگان با امکانات پولی']],
                    ['name' => 'external_url', 'label' => 'نشانی رسمی', 'type' => 'url'], ['name' => 'image', 'label' => 'تصویر یا آیکون', 'type' => 'image'],
                    ['name' => 'status', 'label' => 'وضعیت', 'type' => 'select', 'options' => ['draft' => 'پیش‌نویس', 'published' => 'منتشر شده']],
                    ['name' => 'is_featured', 'label' => 'منبع ویژه', 'type' => 'checkbox'],
                ],
            ],
            'community' => [
                'resource' => 'community', 'table' => 'experts', 'type' => 'expert', 'label' => 'جامعه علمی', 'singular' => 'پروفایل', 'titleField' => 'full_name',
                'fields' => [
                    ['name' => 'full_name', 'label' => 'نام کامل', 'type' => 'text', 'required' => true], ['name' => 'slug', 'label' => 'نشانی لاتین', 'type' => 'text'],
                    ['name' => 'title', 'label' => 'عنوان حرفه‌ای', 'type' => 'text'], ['name' => 'biography', 'label' => 'زندگی‌نامه', 'type' => 'textarea'],
                    ['name' => 'institution', 'label' => 'سازمان یا سازمان وابسته', 'type' => 'text'], ['name' => 'profile_image', 'label' => 'تصویر پروفایل', 'type' => 'image'],
                    ['name' => 'website', 'label' => 'وب‌سایت حرفه‌ای', 'type' => 'url'], ['name' => 'research_interests', 'label' => 'علایق پژوهشی', 'type' => 'textarea'],
                    ['name' => 'expertise', 'label' => 'حوزه‌های تخصص', 'type' => 'textarea'], ['name' => 'publications', 'label' => 'انتشارات یا مشارکت‌ها', 'type' => 'textarea'],
                    ['name' => 'status', 'label' => 'وضعیت', 'type' => 'select', 'options' => ['draft' => 'پیش‌نویس', 'published' => 'منتشر شده']],
                    ['name' => 'is_featured', 'label' => 'پروفایل ویژه', 'type' => 'checkbox'],
                ],
            ],
        ];
        if (!isset($configs[$resource])) {
            throw new HttpException(404);
        }
        return $configs[$resource];
    }

    private function learningContentOptions(): array
    {
        $options = [];
        $tables = [
            'article' => ['articles', 'title'],
            'course' => ['courses', 'title'],
            'resource' => ['resources', 'name'],
            'expert' => ['experts', 'full_name'],
        ];
        foreach ($tables as $type => [$table, $titleField]) {
            $rows = $this->db->fetchAll("SELECT id, `{$titleField}` AS title FROM `{$table}` ORDER BY `{$titleField}`");
            foreach ($rows as $row) {
                $options[] = [
                    'value' => $type . ':' . $row['id'],
                    'label' => content_type_label($type) . ' · ' . $row['title'],
                ];
            }
        }
        return $options;
    }

    private function defaults(array $config): array
    {
        $record = ['id' => null, 'status' => 'draft', 'is_featured' => 0, 'is_free' => 1, 'reading_time' => 5, 'price' => 0, 'article_type' => 'educational', 'difficulty' => 'beginner', 'level' => 'beginner', 'resource_type' => 'database', 'access_type' => 'free', 'format' => 'course'];
        foreach ($config['fields'] as $field) {
            if (!array_key_exists($field['name'], $record)) {
                $record[$field['name']] = ($field['type'] ?? '') === 'checkbox' ? 0 : '';
            }
        }
        return $record;
    }

    private function uniqueSlug(string $table, string $slug, ?int $id = null): string
    {
        $base = $slug;
        $counter = 2;
        while (true) {
            $sql = "SELECT id FROM `{$table}` WHERE slug = ?";
            $params = [$slug];
            if ($id) {
                $sql .= ' AND id != ?';
                $params[] = $id;
            }
            if (!$this->db->fetch($sql . ' LIMIT 1', $params)) {
                return $slug;
            }
            $slug = $base . '-' . $counter++;
        }
    }

    private function cleanImagePath(string $path): string
    {
        $path = trim($path);
        if ($path === '') {
            return '';
        }
        if (str_contains($path, '..')) {
            return '';
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        if (!preg_match('#^(assets|uploads)/[A-Za-z0-9_./-]+$#', $path)) {
            return '';
        }
        return $path;
    }
}
