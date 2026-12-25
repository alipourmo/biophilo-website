<?php

declare(strict_types=1);

final class Security
{
    public static function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        return is_string($token) && is_string($sessionToken) && $token !== '' && $sessionToken !== ''
            && hash_equals($sessionToken, $token);
    }

    public static function requireCsrf(): void
    {
        if (!self::verifyCsrf()) {
            throw new HttpException(403, 'نشانه امنیتی فرم نامعتبر یا منقضی شده است.');
        }
    }

    public static function clientIp(): string
    {
        // Do not trust forwarding headers unless the hosting proxy is explicitly configured.
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        return is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }

    public static function sanitizeHtml(?string $html): string
    {
        $html = (string) $html;
        if ($html === '') {
            return '';
        }
        if (class_exists('DOMDocument')) {
            return self::sanitizeWithDom($html);
        }

        // Shared hosts sometimes omit ext-dom. Never fall back to retaining
        // attributes: render safe plain text with line breaks instead.
        $html = preg_replace('#<(script|style|iframe|object|embed|form)\b[^>]*>.*?</\1>#is', '', $html) ?? '';
        $text = trim(strip_tags($html));
        return $text === '' ? '' : nl2br(htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }

    private static function sanitizeWithDom(string $html): string
    {
        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="biophilo-root">' . $html . '</div>', LIBXML_NOERROR | LIBXML_NOWARNING);
        $allowed = ['p', 'br', 'h2', 'h3', 'h4', 'strong', 'em', 'ul', 'ol', 'li', 'blockquote', 'pre', 'code', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'img', 'a', 'span', 'div', 'hr'];
        foreach (array_merge(['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select'], []) as $tag) {
            $nodes = $dom->getElementsByTagName($tag);
            while ($nodes->length) {
                $nodes->item(0)->parentNode->removeChild($nodes->item(0));
            }
        }
        $xpath = new DOMXPath($dom);
        foreach ($xpath->query('//*') as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }
            if (!in_array(strtolower($node->tagName), $allowed, true)) {
                while ($node->firstChild) {
                    $node->parentNode->insertBefore($node->firstChild, $node);
                }
                $node->parentNode->removeChild($node);
                continue;
            }
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                $attributes[] = $attribute->name;
            }
            $allowedAttributes = ['dir', 'lang', 'title', 'alt', 'colspan', 'rowspan'];
            if (strtolower($node->tagName) === 'a') {
                $allowedAttributes = array_merge($allowedAttributes, ['href', 'target', 'rel']);
            }
            if (strtolower($node->tagName) === 'img') {
                $allowedAttributes = array_merge($allowedAttributes, ['src', 'width', 'height', 'loading']);
            }
            foreach ($attributes as $name) {
                if (!in_array(strtolower($name), $allowedAttributes, true)) {
                    $node->removeAttribute($name);
                }
            }
            foreach (['href', 'src'] as $attribute) {
                if (!$node->hasAttribute($attribute)) {
                    continue;
                }
                if (!self::safeUrl($node->getAttribute($attribute), $attribute === 'href')) {
                    $node->removeAttribute($attribute);
                } elseif ($attribute === 'href' && $node->getAttribute('target') === '_blank') {
                    $node->setAttribute('rel', 'noopener noreferrer');
                }
            }
        }
        $root = $dom->getElementsByTagName('div')->item(0);
        $output = '';
        if ($root) {
            foreach ($root->childNodes as $child) {
                $output .= $dom->saveHTML($child);
            }
        }
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return $output;
    }

    private static function safeUrl(string $value, bool $allowMailto = false): bool
    {
        $value = trim($value);
        if ($value === '') {
            return false;
        }
        // Remove control characters before checking the scheme; browsers ignore
        // several of them while parsing URLs.
        $normalized = preg_replace('/[\x00-\x20\x7f]+/', '', $value) ?? $value;
        if (preg_match('/^([a-z][a-z0-9+.-]*):/i', $normalized, $match)) {
            $scheme = strtolower($match[1]);
            return in_array($scheme, $allowMailto ? ['http', 'https', 'mailto'] : ['http', 'https'], true);
        }
        // Protocol-relative and relative URLs are safe; data:/javascript: were
        // caught by the scheme check above.
        return !str_starts_with($normalized, '//');
    }

    public static function addHeadingIds(string $html): string
    {
        $counter = 0;
        return preg_replace_callback('/<h([2-4])([^>]*)>(.*?)<\/h\1>/is', static function (array $match) use (&$counter): string {
            $counter++;
            $attributes = $match[2];
            if (!preg_match('/\sid=/i', $attributes)) {
                $attributes .= ' id="section-' . $counter . '"';
            }
            return '<h' . $match[1] . $attributes . '>' . $match[3] . '</h' . $match[1] . '>';
        }, $html) ?? $html;
    }

    public static function headingList(string $html): array
    {
        preg_match_all('/<h([2-4])[^>]*\sid="([^"]+)"[^>]*>(.*?)<\/h\1>/is', $html, $matches, PREG_SET_ORDER);
        $headings = [];
        foreach ($matches as $match) {
            $headings[] = [
                'level' => (int) $match[1],
                'id' => $match[2],
                'text' => trim(html_entity_decode(strip_tags($match[3]), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
            ];
        }
        return $headings;
    }

    public static function cleanFilename(string $filename): string
    {
        $filename = basename($filename);
        $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', $filename) ?? 'upload';
        $filename = ltrim($filename, '.');
        return $filename !== '' ? $filename : 'upload';
    }

    public static function slugify(string $value): string
    {
        $original = trim($value);
        $value = str_replace([' ', '_'], '-', $original);
        $value = preg_replace('/[^A-Za-z0-9\-_]/u', '', $value) ?? '';
        $value = preg_replace('/-+/', '-', $value) ?? '';
        return trim($value, '-') ?: 'content-' . substr(hash('sha256', $original), 0, 12);
    }
}
