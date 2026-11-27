<?php

namespace App\Console\Commands;

use App\Brands;
use App\Category;
use App\Http\Controllers\Frontend\StorefrontController;
use App\Product;
use App\StorePage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Generate public/sitemap.xml for products, categories, brands and CMS pages.
 *
 *   php artisan storefront:sitemap
 *   php artisan storefront:sitemap --business_id=273
 */
class GenerateStorefrontSitemap extends Command
{
    protected $signature = 'storefront:sitemap
                            {--business_id= : Business ID (defaults to storefront business)}
                            {--output=sitemap.xml : Filename under public/}';

    protected $description = 'Generate sitemap.xml covering products, categories, brands and store pages';

    public function handle(): int
    {
        $businessId = (int) ($this->option('business_id') ?: StorefrontController::resolveBusinessId(request()));
        $outputName = ltrim((string) $this->option('output'), '/');
        $outputPath = public_path($outputName);

        $urls = [];
        $now = now()->toAtomString();

        $urls[] = $this->url(url('/'), '1.0', 'daily', $now);
        $urls[] = $this->url(route('store.products.index'), '0.9', 'daily', $now);
        $urls[] = $this->url(route('store.flash_deals.index'), '0.7', 'hourly', $now);

        if (Schema::hasTable('categories')) {
            Category::query()
                ->where('business_id', $businessId)
                ->where('category_type', 'product')
                ->activeInApp()
                ->select('id', 'parent_id', 'updated_at')
                ->orderBy('id')
                ->chunkById(200, function ($rows) use (&$urls) {
                    foreach ($rows as $cat) {
                        $params = ((int) $cat->parent_id) > 0
                            ? ['sub_category_id' => $cat->id]
                            : ['category_id' => $cat->id];
                        $urls[] = $this->url(
                            route('store.products.index', $params),
                            '0.8',
                            'weekly',
                            optional($cat->updated_at)->toAtomString()
                        );
                    }
                });
        }

        if (Schema::hasTable('brands')) {
            Brands::query()
                ->where('business_id', $businessId)
                ->select('id', 'updated_at')
                ->orderBy('id')
                ->chunkById(200, function ($rows) use (&$urls) {
                    foreach ($rows as $brand) {
                        $urls[] = $this->url(
                            route('store.products.index', ['brand_id' => $brand->id]),
                            '0.7',
                            'weekly',
                            optional($brand->updated_at)->toAtomString()
                        );
                    }
                });
        }

        if (Schema::hasTable('products')) {
            Product::query()
                ->where('business_id', $businessId)
                ->active()
                ->productForSales()
                ->activeInApp()
                ->select('id', 'updated_at')
                ->orderBy('id')
                ->chunkById(500, function ($rows) use (&$urls) {
                    foreach ($rows as $product) {
                        $urls[] = $this->url(
                            route('store.products.show', $product->id),
                            '0.8',
                            'daily',
                            optional($product->updated_at)->toAtomString()
                        );
                    }
                });
        }

        if (Schema::hasTable('store_pages')) {
            StorePage::forBusiness($businessId)->active()->ordered()->get()
                ->each(function ($page) use (&$urls) {
                    $urls[] = $this->url(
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
        $this->info('Wrote '.count($urls).' URLs to '.$outputPath);

        return self::SUCCESS;
    }

    private function url(string $loc, string $priority, string $changefreq, ?string $lastmod = null): string
    {
        $loc = htmlspecialchars($loc, ENT_XML1);
        $last = $lastmod ? "\n    <lastmod>{$lastmod}</lastmod>" : '';

        return "  <url>\n    <loc>{$loc}</loc>{$last}\n    <changefreq>{$changefreq}</changefreq>\n    <priority>{$priority}</priority>\n  </url>";
    }
}
