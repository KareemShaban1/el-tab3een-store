<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use Throwable;

/**
 * Convert storefront product / hero / media images to WebP (~600px wide for cards).
 *
 * Server requirements: PHP GD with WebP support (imagewebp).
 * Imagick is used as a fallback for CMYK / progressive / odd JPEGs GD cannot decode.
 *
 * Example:
 *   php artisan storefront:images-webp
 *   php artisan storefront:images-webp --width=600 --quality=78 --dirs=uploads/media --failures-log=storage/logs/webp-failures.log
 */
class ConvertStorefrontImagesToWebp extends Command
{
    protected $signature = 'storefront:images-webp
                            {--width=600 : Max width in pixels (height scales)}
                            {--quality=78 : WebP quality 1-100}
                            {--dirs=uploads/img,uploads/hero_banners,uploads/media : Comma-separated paths under public/}
                            {--force : Re-convert even when .webp already exists}
                            {--dry-run : List files only}
                            {--failures-log= : Write failure reasons to this path}';

    protected $description = 'Convert storefront images (PNG/JPEG/JFIF) to resized WebP under public/';

    public function handle(): int
    {
        if (! function_exists('imagewebp') || ! function_exists('imagecreatefromstring')) {
            $this->error('PHP GD with WebP support is required (imagewebp / imagecreatefromstring).');

            return self::FAILURE;
        }

        @ini_set('memory_limit', '512M');

        $width = max(100, (int) $this->option('width'));
        $quality = max(1, min(100, (int) $this->option('quality')));
        $force = (bool) $this->option('force');
        $dryRun = (bool) $this->option('dry-run');
        $dirs = array_filter(array_map('trim', explode(',', (string) $this->option('dirs'))));
        $failuresLog = trim((string) ($this->option('failures-log') ?: ''));
        $failureLines = [];

        $converted = 0;
        $skipped = 0;
        $failed = 0;
        $reasonCounts = [];

        $this->comment('Decoder: GD'.(extension_loaded('imagick') ? ' + Imagick fallback' : ' only (install Imagick for CMYK/odd JPEGs)'));

        foreach ($dirs as $rel) {
            $root = public_path(trim($rel, '/\\'));
            if (! is_dir($root)) {
                $this->warn("Skip missing directory: {$rel}");
                continue;
            }

            $this->info("Scanning {$rel} …");

            /** @var SplFileInfo $file */
            foreach ($this->files($root) as $file) {
                $ext = strtolower($file->getExtension());
                if (! in_array($ext, ['jpg', 'jpeg', 'png', 'jfif', 'gif', 'webp'], true)) {
                    continue;
                }
                if ($ext === 'webp' && ! $force) {
                    $skipped++;
                    continue;
                }

                $sourcePath = $file->getPathname();
                $targetPath = preg_replace('/\.[^.]+$/', '.webp', $sourcePath);
                if (! is_string($targetPath)) {
                    $failed++;
                    continue;
                }

                if (! $force && is_file($targetPath) && $ext !== 'webp') {
                    $skipped++;
                    continue;
                }

                if ($dryRun) {
                    $this->line('  would convert: '.$this->relative($sourcePath));
                    $converted++;
                    continue;
                }

                $result = $this->convert($sourcePath, $targetPath, $width, $quality);
                if ($result['ok']) {
                    $via = $result['via'] ? " ({$result['via']})" : '';
                    $this->line('  ✓ '.$this->relative($targetPath).$via);
                    $converted++;
                } else {
                    $reason = $result['reason'] ?: 'unknown';
                    $reasonCounts[$reason] = ($reasonCounts[$reason] ?? 0) + 1;
                    $line = $this->relative($sourcePath).' — '.$reason;
                    $this->error('  ✗ '.$line);
                    $failureLines[] = $line;
                    $failed++;
                }
            }
        }

        $this->newLine();
        $this->info("Done. converted={$converted} skipped={$skipped} failed={$failed}");
        if ($reasonCounts !== []) {
            $this->warn('Failure reasons:');
            foreach ($reasonCounts as $reason => $count) {
                $this->line("  - {$reason}: {$count}");
            }
        }
        $this->comment('Tip: keep originals as fallback; Product image_url prefers .webp when present.');

        if ($failuresLog !== '' && $failureLines !== []) {
            $path = $this->resolveLogPath($failuresLog);
            @file_put_contents($path, implode(PHP_EOL, $failureLines).PHP_EOL);
            $this->comment('Failure log: '.$path);
        }

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return \Generator<int, SplFileInfo>
     */
    private function files(string $root): \Generator
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file instanceof SplFileInfo && $file->isFile()) {
                yield $file;
            }
        }
    }

    /**
     * @return array{ok: bool, reason: ?string, via: ?string}
     */
    private function convert(string $sourcePath, string $targetPath, int $maxWidth, int $quality): array
    {
        if (! is_readable($sourcePath)) {
            return $this->fail('unreadable_file');
        }

        $size = @filesize($sourcePath);
        if ($size === false || $size < 24) {
            return $this->fail('empty_or_too_small');
        }

        $binary = @file_get_contents($sourcePath);
        if ($binary === false || $binary === '') {
            return $this->fail('read_failed');
        }

        $sniff = $this->sniffFormat($binary);
        if ($sniff === 'unknown') {
            return $this->fail('not_a_supported_image (magic_bytes_mismatch; maybe corrupted or wrong extension)');
        }

        // Prefer Imagick for JPEG/CMYK/progressive quirks; GD for everything else.
        if (extension_loaded('imagick') && class_exists(\Imagick::class)) {
            $imagickResult = $this->convertWithImagick($sourcePath, $targetPath, $maxWidth, $quality);
            if ($imagickResult['ok']) {
                return $imagickResult;
            }
            // Fall through to GD with Imagick reason kept if GD also fails.
            $imagickReason = $imagickResult['reason'];
        } else {
            $imagickReason = null;
        }

        $gdResult = $this->convertWithGd($binary, $sourcePath, $targetPath, $maxWidth, $quality, $sniff);
        if ($gdResult['ok']) {
            return $gdResult;
        }

        $reason = $gdResult['reason'] ?: 'decode_failed';
        if ($imagickReason) {
            $reason .= '; imagick: '.$imagickReason;
        } elseif (! extension_loaded('imagick')) {
            $reason .= '; tip: install php-imagick for CMYK/odd JPEGs';
        }

        return $this->fail($reason);
    }

    /**
     * @return array{ok: bool, reason: ?string, via: ?string}
     */
    private function convertWithImagick(string $sourcePath, string $targetPath, int $maxWidth, int $quality): array
    {
        try {
            $image = new \Imagick();
            $image->readImage($sourcePath);

            if (method_exists($image, 'autoOrient')) {
                $image->autoOrient();
            } elseif (method_exists($image, 'autoOrientImage')) {
                @$image->autoOrientImage();
            }

            // Flatten CMYK / weird profiles into sRGB so browsers get a normal WebP.
            if (strtoupper((string) $image->getImageColorspace()) === 'CMYK'
                || $image->getImageColorspace() === \Imagick::COLORSPACE_CMYK) {
                $image->transformImageColorspace(\Imagick::COLORSPACE_SRGB);
            }

            if ($image->getImageWidth() > $maxWidth) {
                $image->resizeImage($maxWidth, 0, \Imagick::FILTER_LANCZOS, 1);
            }

            $image->setImageFormat('webp');
            $image->setImageCompressionQuality($quality);
            $image->stripImage();

            $ok = $image->writeImage($targetPath);
            $image->clear();
            $image->destroy();

            if (! $ok || ! is_file($targetPath)) {
                return $this->fail('imagick_write_failed');
            }

            return ['ok' => true, 'reason' => null, 'via' => 'imagick'];
        } catch (Throwable $e) {
            return $this->fail('imagick_'.$this->shortException($e));
        }
    }

    /**
     * @return array{ok: bool, reason: ?string, via: ?string}
     */
    private function convertWithGd(
        string $binary,
        string $sourcePath,
        string $targetPath,
        int $maxWidth,
        int $quality,
        string $sniff
    ): array {
        $src = @imagecreatefromstring($binary);

        // Some JPEGs fail imagecreatefromstring but work with the typed loader.
        if ($src === false && in_array($sniff, ['jpeg', 'jfif'], true) && function_exists('imagecreatefromjpeg')) {
            $src = @imagecreatefromjpeg($sourcePath);
        }
        if ($src === false && $sniff === 'png' && function_exists('imagecreatefrompng')) {
            $src = @imagecreatefrompng($sourcePath);
        }
        if ($src === false && $sniff === 'gif' && function_exists('imagecreatefromgif')) {
            $src = @imagecreatefromgif($sourcePath);
        }
        if ($src === false && $sniff === 'webp' && function_exists('imagecreatefromwebp')) {
            $src = @imagecreatefromwebp($sourcePath);
        }

        if ($src === false) {
            $hint = $this->gdDecodeHint($binary, $sniff);

            return $this->fail('gd_decode_failed'.$hint);
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);
        if ($srcW < 1 || $srcH < 1) {
            imagedestroy($src);

            return $this->fail('invalid_dimensions');
        }

        $dstW = $srcW;
        $dstH = $srcH;
        if ($srcW > $maxWidth) {
            $dstW = $maxWidth;
            $dstH = (int) max(1, round($srcH * ($maxWidth / $srcW)));
        }

        $dst = imagecreatetruecolor($dstW, $dstH);
        if ($dst === false) {
            imagedestroy($src);

            return $this->fail('gd_canvas_failed (often memory_limit)');
        }

        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefilledrectangle($dst, 0, 0, $dstW, $dstH, $transparent);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        $dir = dirname($targetPath);
        if (! is_dir($dir) || ! is_writable($dir)) {
            imagedestroy($src);
            imagedestroy($dst);

            return $this->fail('target_dir_not_writable');
        }

        $ok = @imagewebp($dst, $targetPath, $quality);
        imagedestroy($src);
        imagedestroy($dst);

        if (! $ok || ! is_file($targetPath)) {
            return $this->fail('gd_webp_write_failed');
        }

        return ['ok' => true, 'reason' => null, 'via' => 'gd'];
    }

    private function sniffFormat(string $binary): string
    {
        $head = substr($binary, 0, 16);
        if (str_starts_with($head, "\xFF\xD8\xFF")) {
            return 'jpeg';
        }
        if (str_starts_with($head, "\x89PNG\r\n\x1A\n")) {
            return 'png';
        }
        if (str_starts_with($head, 'GIF87a') || str_starts_with($head, 'GIF89a')) {
            return 'gif';
        }
        if (str_starts_with($head, 'RIFF') && str_contains(substr($binary, 0, 16), 'WEBP')) {
            return 'webp';
        }

        return 'unknown';
    }

    private function gdDecodeHint(string $binary, string $sniff): string
    {
        $hints = [];
        if ($sniff === 'jpeg') {
            // Adobe APP14 marker often means CMYK / YCCK — GD cannot open those.
            if (str_contains($binary, 'Adobe')) {
                $hints[] = 'likely_cmyk_or_adobeycck';
            }
            if (! str_contains(substr($binary, -2), "\xFF\xD9") && substr($binary, -2) !== "\xFF\xD9") {
                $hints[] = 'missing_jpeg_eof_marker_truncated?';
            }
        }

        return $hints === [] ? '' : ' ('.implode(', ', $hints).')';
    }

    /**
     * @return array{ok: bool, reason: ?string, via: ?string}
     */
    private function fail(string $reason): array
    {
        return ['ok' => false, 'reason' => $reason, 'via' => null];
    }

    private function shortException(Throwable $e): string
    {
        return str_replace(["\n", "\r"], ' ', substr($e->getMessage(), 0, 120));
    }

    private function relative(string $absolute): string
    {
        $public = public_path();
        if (str_starts_with($absolute, $public)) {
            return ltrim(str_replace('\\', '/', substr($absolute, strlen($public))), '/');
        }

        return $absolute;
    }

    private function resolveLogPath(string $path): string
    {
        if (str_starts_with($path, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:[\\\\\\/]/', $path)) {
            return $path;
        }

        return base_path($path);
    }
}
