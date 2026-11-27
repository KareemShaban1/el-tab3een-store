<?php

namespace App\Utils;

use App\StorefrontSetting;
use Illuminate\Support\Arr;

class StorefrontStructuredData
{
    /**
     * Homepage Organization + WebSite (+ LocalBusiness when address exists).
     *
     * @param  array<string, mixed>  $appearance
     * @return list<array<string, mixed>>
     */
    public static function forHomepage(array $appearance = [], ?string $searchUrlTemplate = null): array
    {
        $brand = trim((string) Arr::get($appearance, 'brand_name', 'التابعين'));
        $brandEn = trim((string) Arr::get($appearance, 'brand_name_en', 'El Tab3een'));
        $phone = trim((string) Arr::get($appearance, 'support_phone', ''));
        $email = trim((string) Arr::get($appearance, 'support_email', ''));
        $address = trim((string) Arr::get($appearance, 'support_address', ''));
        $desc = trim((string) Arr::get($appearance, 'footer_desc', ''));
        $logo = asset('img/logo.png');
        $home = url('/');

        $org = [
            '@type' => 'Organization',
            '@id' => $home.'#organization',
            'name' => $brand !== '' ? $brand : $brandEn,
            'url' => $home,
            'logo' => $logo,
            'image' => $logo,
        ];

        if ($desc !== '') {
            $org['description'] = $desc;
        }
        if ($phone !== '') {
            $org['telephone'] = $phone;
        }
        if ($email !== '') {
            $org['email'] = $email;
        }

        $social = array_filter([
            Arr::get($appearance, 'social.facebook'),
            Arr::get($appearance, 'social.linkedin'),
            Arr::get($appearance, 'social.x'),
            Arr::get($appearance, 'social.youtube'),
            Arr::get($appearance, 'social.whatsapp'),
        ]);
        if ($social !== []) {
            $org['sameAs'] = array_values($social);
        }

        $website = [
            '@type' => 'WebSite',
            '@id' => $home.'#website',
            'url' => $home,
            'name' => $brand !== '' ? $brand : $brandEn,
            'publisher' => ['@id' => $home.'#organization'],
            'inLanguage' => 'ar-EG',
        ];

        if ($searchUrlTemplate) {
            $website['potentialAction'] = [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => $searchUrlTemplate,
                ],
                'query-input' => 'required name=search_term_string',
            ];
        }

        $graph = [$org, $website];

        if ($address !== '') {
            $graph[] = [
                '@type' => 'LocalBusiness',
                '@id' => $home.'#localbusiness',
                'name' => $brand !== '' ? $brand : $brandEn,
                'url' => $home,
                'image' => $logo,
                'telephone' => $phone !== '' ? $phone : null,
                'email' => $email !== '' ? $email : null,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $address,
                    'addressCountry' => 'EG',
                ],
                'priceRange' => '$$',
                'parentOrganization' => ['@id' => $home.'#organization'],
            ];
        }

        return [[
            '@context' => 'https://schema.org',
            '@graph' => array_map(static function (array $node) {
                return array_filter($node, static fn ($v) => $v !== null && $v !== '');
            }, $graph),
        ]];
    }

    /**
     * Product + Offer + BreadcrumbList + AggregateRating (when reviews exist).
     *
     * @param  array<string, mixed>  $product
     * @param  array{average?: float|int, count?: int}|null  $reviewSummary
     * @return list<array<string, mixed>>
     */
    public static function forProduct(
        array $product,
        string $canonicalUrl,
        ?array $reviewSummary = null,
        string $currency = 'EGP'
    ): array {
        $name = trim((string) ($product['name'] ?? ''));
        $description = trim(strip_tags((string) ($product['description'] ?? '')));
        $image = StorefrontImageUtil::preferWebpUrl((string) ($product['image_url'] ?? '')) ?: null;
        $images = collect($product['images'] ?? [])
            ->map(fn ($u) => StorefrontImageUtil::preferWebpUrl((string) $u))
            ->filter()
            ->unique()
            ->values()
            ->all();
        if ($image && $images === []) {
            $images = [$image];
        }

        $variations = collect($product['variations'] ?? []);
        $first = $variations->first();
        $price = null;
        $availability = 'https://schema.org/OutOfStock';
        if (is_array($first)) {
            if (isset($first['price_inc_tax']) && $first['price_inc_tax'] !== null) {
                $price = round((float) $first['price_inc_tax'], 2);
            }
            $qty = (float) ($first['qty_available'] ?? 0);
            if ($qty > 0) {
                $availability = 'https://schema.org/InStock';
            }
        }

        $brandName = trim((string) ($product['brand'] ?? ''));
        $categoryName = trim((string) ($product['category'] ?? ''));
        $subCategoryName = trim((string) ($product['sub_category'] ?? ''));

        $productNode = [
            '@type' => 'Product',
            '@id' => $canonicalUrl.'#product',
            'name' => $name !== '' ? $name : 'Product',
            'url' => $canonicalUrl,
            'image' => $images !== [] ? $images : null,
            'description' => $description !== '' ? $description : null,
            'sku' => isset($first['sku']) ? (string) $first['sku'] : (string) ($product['id'] ?? ''),
            'brand' => $brandName !== '' ? [
                '@type' => 'Brand',
                'name' => $brandName,
            ] : null,
            'category' => $subCategoryName !== '' ? $subCategoryName : ($categoryName !== '' ? $categoryName : null),
        ];

        if ($price !== null) {
            $productNode['offers'] = [
                '@type' => 'Offer',
                'url' => $canonicalUrl,
                'priceCurrency' => $currency,
                'price' => number_format($price, 2, '.', ''),
                'availability' => $availability,
                'itemCondition' => 'https://schema.org/NewCondition',
                'seller' => [
                    '@type' => 'Organization',
                    'name' => 'التابعين',
                ],
            ];
        }

        $count = (int) ($reviewSummary['count'] ?? 0);
        $average = (float) ($reviewSummary['average'] ?? 0);
        if ($count > 0 && $average > 0) {
            $productNode['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => $average,
                'reviewCount' => $count,
                'bestRating' => 5,
                'worstRating' => 1,
            ];
        }

        $crumbs = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'الرئيسية',
                'item' => url('/'),
            ],
        ];
        $pos = 2;
        $categoryId = (int) ($product['category_id'] ?? 0);
        $subCategoryId = (int) ($product['sub_category_id'] ?? 0);
        if ($categoryName !== '' && $categoryId > 0) {
            $cat = \App\Category::query()->find($categoryId);
            $crumbs[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $categoryName,
                'item' => $cat ? StorefrontUrlUtil::categoryUrl($cat) : route('store.products.index'),
            ];
        } elseif ($categoryName !== '') {
            $crumbs[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $categoryName,
            ];
        }
        if ($subCategoryName !== '' && $subCategoryId > 0) {
            $sub = \App\Category::query()->find($subCategoryId);
            $parent = $categoryId > 0 ? \App\Category::query()->find($categoryId) : null;
            $crumbs[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $subCategoryName,
                'item' => $sub ? StorefrontUrlUtil::categoryUrl($sub, $parent) : null,
            ];
        } elseif ($subCategoryName !== '') {
            $crumbs[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $subCategoryName,
            ];
        }
        $crumbs[] = [
            '@type' => 'ListItem',
            'position' => $pos,
            'name' => $name !== '' ? $name : 'Product',
            'item' => $canonicalUrl,
        ];

        // Drop breadcrumb items with empty item URLs from null category_id.
        $crumbs = array_values(array_map(static function (array $c) {
            if (! array_key_exists('item', $c) || $c['item'] === null || $c['item'] === '') {
                unset($c['item']);
            }

            return $c;
        }, $crumbs));

        return [[
            '@context' => 'https://schema.org',
            '@graph' => [
                array_filter($productNode, static fn ($v) => $v !== null && $v !== ''),
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => $crumbs,
                ],
            ],
        ]];
    }

    /**
     * Category/brand listing: BreadcrumbList + ItemList.
     *
     * @param  list<array<string, mixed>>  $products
     * @param  list<array{name: string, url?: string}>  $breadcrumbs
     * @return list<array<string, mixed>>
     */
    public static function forCatalogListing(
        string $listName,
        string $canonicalUrl,
        array $products,
        array $breadcrumbs = []
    ): array {
        $crumbItems = [];
        foreach (array_values($breadcrumbs) as $i => $crumb) {
            $item = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => (string) ($crumb['name'] ?? ''),
            ];
            if (! empty($crumb['url'])) {
                $item['item'] = (string) $crumb['url'];
            }
            $crumbItems[] = $item;
        }

        $listElements = [];
        $position = 1;
        foreach ($products as $product) {
            if (! is_array($product)) {
                continue;
            }
            $id = (int) ($product['id'] ?? 0);
            $name = trim((string) ($product['name'] ?? ''));
            if ($id <= 0 || $name === '') {
                continue;
            }
            $isServo = ($product['source'] ?? null) === 'servo';
            $url = $isServo
                ? StorefrontUrlUtil::servoProductUrl($name, $id)
                : StorefrontUrlUtil::localProductUrl($name, $id);
            $listElements[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'url' => $url,
                'name' => $name,
                'image' => StorefrontImageUtil::preferWebpUrl((string) ($product['image_url'] ?? '')) ?: null,
            ];
        }

        $graph = [];
        if ($crumbItems !== []) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => $crumbItems,
            ];
        }
        $graph[] = [
            '@type' => 'ItemList',
            'name' => $listName,
            'url' => $canonicalUrl,
            'numberOfItems' => count($listElements),
            'itemListElement' => array_map(static function (array $el) {
                return array_filter($el, static fn ($v) => $v !== null && $v !== '');
            }, $listElements),
        ];

        return [[
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ]];
    }

    /**
     * @param  list<array<string, mixed>>  $schemas
     */
    public static function scriptTags(array $schemas): string
    {
        $html = '';
        foreach ($schemas as $schema) {
            $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
            if ($json === false) {
                continue;
            }
            $html .= '<script type="application/ld+json">'.$json.'</script>'."\n";
        }

        return $html;
    }

    /**
     * @return array<string, mixed>
     */
    public static function appearanceForBusiness(int $businessId): array
    {
        try {
            return StorefrontSetting::forBusiness($businessId)->content();
        } catch (\Throwable $e) {
            return StorefrontSetting::defaultContent();
        }
    }
}
