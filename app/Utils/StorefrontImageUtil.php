<?php

namespace App\Utils;

class StorefrontImageUtil
{
    /**
     * Prefer a sibling .webp file when it exists on disk (same basename).
     */
    public static function preferWebpUrl(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return $url;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path) || $path === '') {
            return $url;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'webp' || $ext === '') {
            return $url;
        }

        $webpPath = preg_replace('/\.[^.]+$/', '.webp', $path);
        if (! is_string($webpPath) || $webpPath === $path) {
            return $url;
        }

        $publicFile = public_path(ltrim(rawurldecode($webpPath), '/'));
        if (! is_file($publicFile)) {
            return $url;
        }

        return preg_replace('/\.[^.]+(\?.*)?$/', '.webp$1', $url) ?: $url;
    }

    /**
     * Absolute public filesystem path for a /uploads/... URL, or null.
     */
    public static function publicPathFromUrl(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path) || $path === '') {
            return null;
        }

        $full = public_path(ltrim(rawurldecode($path), '/'));

        return is_file($full) ? $full : null;
    }

    /**
     * Detect likely placeholder / low-trust product images by filename or URL.
     *
     * @return list<string> reason codes
     */
    public static function qualityFlags(?string $url, ?string $filename = null): array
    {
        $haystack = strtolower(trim(($filename ?? '').' '.($url ?? '')));
        if ($haystack === '') {
            return ['missing'];
        }

        $flags = [];

        if (str_contains($haystack, 'placehold.co') || str_contains($haystack, 'placeholder')) {
            $flags[] = 'placeholder';
        }

        if (preg_match('/whatsapp|wa[_-]?(img|image)|img[-_]?\d{8}|received_|\.jfif\b/i', $haystack)) {
            $flags[] = 'whatsapp_or_jfif';
        }

        if (preg_match('/gemini|chatgpt|dall[-_]?e|midjourney|ai[-_]?gen|generated/i', $haystack)) {
            $flags[] = 'ai_generated_name';
        }

        if (preg_match('/\.(png|jfif)(\?|$)/i', $haystack) && ! str_contains($haystack, '.webp')) {
            $flags[] = 'heavy_format';
        }

        return $flags;
    }
}
