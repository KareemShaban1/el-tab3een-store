<?php

namespace App\Console\Commands;

use App\Http\Controllers\Frontend\StorefrontController;
use App\Product;
use App\Utils\StorefrontImageUtil;
use Illuminate\Console\Command;

/**
 * List products whose images look like placeholders, WhatsApp shots, JFIF, or AI-named files.
 *
 *   php artisan storefront:audit-images
 *   php artisan storefront:audit-images --csv=storage/logs/bad-product-images.csv
 */
class AuditStorefrontImages extends Command
{
    protected $signature = 'storefront:audit-images
                            {--business_id= : Business ID}
                            {--csv= : Optional CSV output path}';

    protected $description = 'List products with placeholder / WhatsApp / JFIF / AI-looking images';

    public function handle(): int
    {
        $businessId = (int) ($this->option('business_id') ?: StorefrontController::resolveBusinessId(request()));
        $rows = [];

        Product::query()
            ->where('business_id', $businessId)
            ->active()
            ->productForSales()
            ->select('id', 'name', 'image', 'sku')
            ->orderBy('id')
            ->chunkById(300, function ($products) use (&$rows) {
                foreach ($products as $product) {
                    $url = $product->image_url;
                    $flags = StorefrontImageUtil::qualityFlags($url, (string) $product->image);
                    if ($flags === []) {
                        continue;
                    }
                    $rows[] = [
                        'id' => $product->id,
                        'sku' => $product->sku,
                        'name' => $product->name,
                        'image' => $product->image,
                        'url' => $url,
                        'flags' => implode('|', $flags),
                        'admin_url' => url('/products/'.$product->id.'/edit'),
                    ];
                }
            });

        if ($rows === []) {
            $this->info('No flagged product images found.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'SKU', 'Name', 'Flags', 'Image'],
            collect($rows)->map(fn ($r) => [
                $r['id'],
                $r['sku'],
                mb_substr((string) $r['name'], 0, 40),
                $r['flags'],
                mb_substr((string) $r['image'], 0, 40),
            ])->all()
        );

        $this->warn(count($rows).' products flagged. Replace these before Google Merchant Center.');

        $csv = $this->option('csv');
        if (is_string($csv) && $csv !== '') {
            $path = str_starts_with($csv, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:\\\\/', $csv)
                ? $csv
                : base_path($csv);
            $fh = fopen($path, 'w');
            if ($fh === false) {
                $this->error('Could not write CSV: '.$path);

                return self::FAILURE;
            }
            fputcsv($fh, ['id', 'sku', 'name', 'image', 'url', 'flags', 'admin_url']);
            foreach ($rows as $row) {
                fputcsv($fh, $row);
            }
            fclose($fh);
            $this->info('CSV written to '.$path);
        }

        return self::SUCCESS;
    }
}
