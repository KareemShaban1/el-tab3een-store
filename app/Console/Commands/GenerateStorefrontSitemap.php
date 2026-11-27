<?php

namespace App\Console\Commands;

use App\Brands;
use App\Category;
use App\Http\Controllers\Frontend\StorefrontController;
use App\Product;
use App\Services\Tab3eenCatalogService;
use App\StorePage;
use App\Utils\StorefrontUrlUtil;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Generate public/sitemap.xml for in-stock products, categories, brands and store pages.
 *
 *   php artisan storefront:sitemap
 *   php artisan storefront:sitemap --business_id=273
 */
class GenerateStorefrontSitemap extends Command
{
    protected $signature = 'storefront:sitemap
                            {--business_id= : Business ID (defaults to storefront business)}
                            {--output=sitemap.xml : Filename under public/}';

    protected $description = 'Generate sitemap.xml (in-stock local + Tab3een products, slug category/brand URLs)';

    public function handle(): int
    {
        $businessId = (int) ($this->option('business_id') ?: StorefrontController::resolveBusinessId(request()));
        $outputName = ltrim((string) $this->option('output'), '/');
        $outputPath = public_path($outputName);

        $urls = [];
        $now = now()->toAtomString();
        $seen = [];

        $add = function (string $loc, string $priority, string $changefreq, ?string $lastmod = null) use (&$urls, &$seen) {
            $loc = rtrim($loc, '/');
            if ($loc === '' || isset($seen[$loc])) {
                return;
            }
            $seen[$loc] = true;
            $urls[] = $this->urlNode($loc, $priority, $changefreq, $lastmod);
        };

        $add(url('/'), '1.0', 'daily', $now);
        $add(route('store.products.index'), '0.9', 'daily', $now);
        $add(route('store.flash_deals.index'), '0.7', 'hourly', $now);

        $categoriesById = collect();
        if (Schema::hasTable('categories')) {
            $categoriesById = Category::query()
                ->where('business_id', $businessId)
                ->where('category_type', 'product')
                ->activeInApp()
                ->select('id', 'name', 'slug', 'parent_id', 'updated_at')
                ->orderBy('id')
                ->get()
                ->keyBy('id');

            foreach ($categoriesById as $cat) {
                $parent = ((int) $cat->parent_id > 0)
                    ? $categoriesById->get((int) $cat->parent_id)
                    : null;
                $add(
                    StorefrontUrlUtil::categoryUrl($cat, $parent),
                    '0.8',
                    'weekly',
                    optional($cat->updated_at)->toAtomString()
                );
            }
            $this->info('Categories: '.$categoriesById->count());
        }

        if (Schema::hasTable('brands')) {
            $brandCount = 0;
            Brands::query()
                ->where('business_id', $businessId)
                ->select('id', 'name', 'updated_at')
                ->orderBy('id')
                ->chunkById(200, function ($rows) use ($add, &$brandCount) {
                    foreach ($rows as $brand) {
                        $add(
                            StorefrontUrlUtil::brandUrl($brand),
                            '0.7',
                            'weekly',
                            optional($brand->updated_at)->toAtomString()
                        );
                        $brandCount++;
                    }
                });
            $this->info("Brands: {$brandCount}");
        }

        $localCount = 0;
        if (Schema::hasTable('products')) {
            Product::query()
                ->where('business_id', $businessId)
                ->active()
                ->productForSales()
                ->activeInApp()
                ->inStockByBusiness($businessId)
                ->select('id', 'name', 'updated_at')
                ->orderBy('id')
                ->chunkById(500, function ($rows) use ($add, &$localCount) {
                    foreach ($rows as $product) {
                        $add(
                            StorefrontUrlUtil::localProductUrl((string) $product->name, (int) $product->id),
                            '0.8',
                            'daily',
                            optional($product->updated_at)->toAtomString()
                        );
                        $localCount++;
                    }
                });
            $this->info("Local in-stock products: {$localCount}");
        }

        $servoCount = 0;
        try {
            $catalog = app(Tab3eenCatalogService::class)->getCatalog();
            foreach ($catalog as $category) {
                foreach ($category['products'] ?? [] as $product) {
                    $id = (int) ($product['id'] ?? 0);
                    $name = trim((string) ($product['name'] ?? ''));
                    if ($id <= 0 || $name === '') {
                        continue;
                    }
                    // Catalog already filters to in-stock priced variations.
                    $add(
                        StorefrontUrlUtil::servoProductUrl($name, $id),
                        '0.8',
                        'daily',
                        $now
                    );
                    $servoCount++;
                }
            }
            $this->info("Tab3een/Servo in-stock products: {$servoCount}");
        } catch (\Throwable $e) {
            $this->warn('Tab3een catalog skipped: '.$e->getMessage());
        }

        if (Schema::hasTable('store_pages')) {
            StorePage::forBusiness($businessId)->active()->ordered()->get()
                ->each(function ($page) use ($add) {
                    $add(
                        route('store.pages.show', $page->slug),
                        '0.5',
                        'monthly',
                        optional($page->updated_at)->toAtomString()
                    );
                });
        }

        $body = implode("\n", $urls);
        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
{$body}
</urlset>

XML;

        File::put($outputPath, $xml);

        // Keep robots.txt Sitemap line absolute when APP_URL is set.
        $this->syncRobotsSitemapLine();

        $this->info('Wrote '.count($urls).' URLs to '.$outputPath);

        return self::SUCCESS;
    }

    private function urlNode(string $loc, string $priority, string $changefreq, ?string $lastmod = null): string
    {
        $loc = htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $last = $lastmod ? "\n    <lastmod>".htmlspecialchars($lastmod, ENT_XML1).'</lastmod>' : '';

        return "  <url>\n    <loc>{$loc}</loc>{$last}\n    <changefreq>{$changefreq}</changefreq>\n    <priority>{$priority}</priority>\n  </url>";
    }

    private function syncRobotsSitemapLine(): void
    {
        $robotsPath = public_path('robots.txt');
        if (! is_file($robotsPath)) {
            return;
        }

        $sitemapUrl = rtrim((string) config('app.url'), '/').'/sitemap.xml';
        $contents = (string) file_get_contents($robotsPath);
        if (preg_match('/^Sitemap:\s*.+$/mi', $contents)) {
            $contents = preg_replace('/^Sitemap:\s*.+$/mi', 'Sitemap: '.$sitemapUrl, $contents, 1) ?? $contents;
        } else {
            $contents = rtrim($contents)."\n\nSitemap: {$sitemapUrl}\n";
        }
        File::put($robotsPath, $contents);
    }
}
