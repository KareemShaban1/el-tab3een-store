<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Convert storefront product / hero / media images to WebP (~600px wide for cards).
 *
 * Server requirements: PHP GD with WebP support (imagewebp).
 *
 * Example:
 *   php artisan storefront:images-webp
 *   php artisan storefront:images-webp --width=600 --quality=78 --dirs=uploads/img,uploads/hero_banners,uploads/media
 */
class ConvertStorefrontImagesToWebp extends Command
{
    protected $signature = 'storefront:images-webp
                            {--width=600 : Max width in pixels (height scales)}
                            {--quality=78 : WebP quality 1-100}
                            {--dirs=uploads/img,uploads/hero_banners,uploads/media : Comma-separated paths under public/}
                            {--force : Re-convert even when .webp already exists}
                            {--dry-run : List files only}';

    protected $description = 'Convert storefront images (PNG/JPEG/JFIF) to resized WebP under public/';

    public function handle(): int
    {
        if (! function_exists('imagewebp') || ! function_exists('imagecreatefromstring')) {
            $this->error('PHP GD with WebP support is required (imagewebp / imagecreatefromstring).');

            return self::FAILURE;
        }

        $width = max(100, (int) $this->option('width'));
        $quality = max(1, min(100, (int) $this->option('quality')));
        $force = (bool) $this->option('force');
        $dryRun = (bool) $this->option('dry-run');
        $dirs = array_filter(array_map('trim', explode(',', (string) $this->option('dirs'))));

        $converted = 0;
        $skipped = 0;
        $failed = 0;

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

                if ($this->convert($sourcePath, $targetPath, $width, $quality)) {
                    $this->line('  ✓ '.$this->relative($targetPath));
                    $converted++;
                } else {
                    $this->error('  ✗ '.$this->relative($sourcePath));
                    $failed++;
                }
            }
        }

        $this->newLine();
        $this->info("Done. converted={$converted} skipped={$skipped} failed={$failed}");
        $this->comment('Tip: keep originals as fallback; Product image_url prefers .webp when present.');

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

    private function convert(string $sourcePath, string $targetPath, int $maxWidth, int $quality): bool
    {
        $binary = @file_get_contents($sourcePath);
        if ($binary === false || $binary === '') {
            return false;
        }

        $src = @imagecreatefromstring($binary);
        if ($src === false) {
            return false;
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);
        if ($srcW < 1 || $srcH < 1) {
            imagedestroy($src);

            return false;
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

            return false;
        }

        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefilledrectangle($dst, 0, 0, $dstW, $dstH, $transparent);

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        $ok = imagewebp($dst, $targetPath, $quality);

        imagedestroy($src);
        imagedestroy($dst);

        return (bool) $ok;
    }

    private function relative(string $absolute): string
    {
        $public = public_path();
        if (str_starts_with($absolute, $public)) {
            return ltrim(str_replace('\\', '/', substr($absolute, strlen($public))), '/');
        }

        return $absolute;
    }
}
