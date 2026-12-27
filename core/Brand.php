<?php

declare(strict_types=1);

final class Brand
{
    public const DEFAULT_LOGO = 'assets/img/biophilo-logo.png';
    public const DEFAULT_PRIMARY = '#8B5CF6';
    public const DEFAULT_SECONDARY = '#3B82F6';
    public const DEFAULT_ACCENT = '#B6F36B';
    public const DEFAULT_BACKGROUND = '#090A12';
    public const DEFAULT_TEXT = '#F4F5FA';

    public static function defaults(): array
    {
        return [
            'brand_name' => 'Biophilo',
            'brand_tagline' => 'پل علوم زیستی',
            'brand_logo' => self::DEFAULT_LOGO,
            'brand_primary_color' => self::DEFAULT_PRIMARY,
            'brand_secondary_color' => self::DEFAULT_SECONDARY,
            'brand_accent_color' => self::DEFAULT_ACCENT,
            'brand_background_color' => self::DEFAULT_BACKGROUND,
            'brand_text_color' => self::DEFAULT_TEXT,
            'brand_font' => 'kamand',
        ];
    }

    public static function name(): string
    {
        $value = setting('brand_name', 'Biophilo');
        if (!is_scalar($value)) {
            return 'Biophilo';
        }
        $value = trim((string) $value);
        return $value !== '' ? $value : 'Biophilo';
    }

    public static function tagline(): string
    {
        $value = setting('brand_tagline', 'پل علوم زیستی');
        return is_scalar($value) ? trim((string) $value) : 'پل علوم زیستی';
    }

    public static function logoPath(): string
    {
        $value = setting('brand_logo', self::DEFAULT_LOGO);
        if (!is_scalar($value)) {
            return self::DEFAULT_LOGO;
        }
        $path = trim((string) $value);
        if ($path === self::DEFAULT_LOGO) {
            return $path;
        }
        // Only the bundled logo or a safe basename in public/uploads is allowed.
        if (preg_match('#^uploads/[A-Za-z0-9][A-Za-z0-9_-]*\.(?:png|jpe?g|webp|gif)$#i', $path)) {
            return $path;
        }
        return self::DEFAULT_LOGO;
    }

    public static function logoUrl(): string
    {
        return url(self::logoPath());
    }

    public static function logoMimeType(): string
    {
        return match (strtolower(pathinfo(self::logoPath(), PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'image/png',
        };
    }

    public static function primaryColor(): string
    {
        return self::color('brand_primary_color', self::DEFAULT_PRIMARY);
    }

    public static function secondaryColor(): string
    {
        return self::color('brand_secondary_color', self::DEFAULT_SECONDARY);
    }

    public static function accentColor(): string
    {
        return self::color('brand_accent_color', self::DEFAULT_ACCENT);
    }

    public static function backgroundColor(): string
    {
        return self::color('brand_background_color', self::DEFAULT_BACKGROUND);
    }

    public static function textColor(): string
    {
        return self::color('brand_text_color', self::DEFAULT_TEXT);
    }

    public static function primaryRgb(): string
    {
        return self::rgb(self::primaryColor());
    }

    public static function secondaryRgb(): string
    {
        return self::rgb(self::secondaryColor());
    }

    public static function accentRgb(): string
    {
        return self::rgb(self::accentColor());
    }

    public static function backgroundRgb(): string
    {
        return self::rgb(self::backgroundColor());
    }

    public static function font(): string
    {
        $value = setting('brand_font', 'kamand');
        return is_scalar($value) && self::isValidFont((string) $value) ? (string) $value : 'kamand';
    }

    public static function fontStack(): string
    {
        return match (self::font()) {
            'vazirmatn' => 'Vazirmatn, Tahoma, Arial, sans-serif',
            'system' => 'system-ui, -apple-system, BlinkMacSystemFont, Tahoma, Arial, sans-serif',
            default => 'Kamand, Vazirmatn, Tahoma, Arial, sans-serif',
        };
    }

    public static function isValidColor(string $value): bool
    {
        return preg_match('/^#[0-9A-Fa-f]{6}$/', trim($value)) === 1;
    }

    public static function isValidFont(string $value): bool
    {
        return in_array($value, ['kamand', 'vazirmatn', 'system'], true);
    }

    private static function color(string $key, string $default): string
    {
        $value = setting($key, $default);
        if (!is_scalar($value)) {
            return $default;
        }
        $value = strtoupper(trim((string) $value));
        return self::isValidColor($value) ? $value : $default;
    }

    private static function rgb(string $color): string
    {
        $hex = ltrim($color, '#');
        return implode(',', [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ]);
    }
}
