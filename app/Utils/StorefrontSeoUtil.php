<?php

namespace App\Utils;

use App\Http\Controllers\Frontend\StorefrontController;
use App\StorefrontSeoPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class StorefrontSeoUtil
{
    /**
     * Resolve SEO data for the current frontend request (static pages).
     *
     * @return array{meta_title: ?string, meta_description: ?string, meta_keywords: ?string, og_image: ?string, robots: ?string, canonical: ?string, page_key: ?string}
     */
    public function forCurrentRequest(?Request $request = null): array
    {
        $request = $request ?: request();
        $empty = $this->emptySeo();

        $routeName = optional($request->route())->getName();
        if (! is_string($routeName) || $routeName === '') {
            return $empty;
        }

        // Account / reset-password: private pages — noindex.
        if (Str::startsWith($routeName, 'store.account.') || $routeName === 'store.auth.password.reset.form') {
            return array_merge($empty, [
                'robots' => 'noindex, nofollow',
                'canonical' => $this->cleanCanonical($request->url()),
            ]);
        }

        if (in_array($routeName, ['store.auth.login.form', 'store.auth.register.form', 'store.checkout.form'], true)) {
            return array_merge($empty, [
                'robots' => 'noindex, nofollow',
                'canonical' => $this->cleanCanonical($request->url()),
            ]);
        }

        if (in_array($routeName, ['store.products.show', 'store.tab3een.products.show', 'store.pages.show'], true)) {
            return array_merge($empty, [
                'canonical' => $this->cleanCanonical($request->url()),
            ]);
        }

        // Noisy facet/search URLs: noindex; keep single category/brand landings indexable.
        if ($routeName === 'store.products.index' && $this->hasNoisyFacetQuery($request)) {
            $pageKey = StorefrontSeoPage::routePageMap()[$routeName] ?? null;
            $seo = $pageKey
                ? $this->forPageKey(StorefrontController::resolveBusinessId($request), $pageKey)
                : $empty;
            $seo['page_key'] = $pageKey;
            $seo['robots'] = 'noindex, follow';
            $seo['canonical'] = $this->catalogCanonical($request);

            return $seo;
        }

        $pageKey = StorefrontSeoPage::routePageMap()[$routeName] ?? null;
        if ($pageKey === null) {
            return array_merge($empty, [
                'canonical' => $this->cleanCanonical($request->url()),
            ]);
        }

        $seo = $this->forPageKey(
            StorefrontController::resolveBusinessId($request),
            $pageKey
        );
        $seo['page_key'] = $pageKey;
        $seo['canonical'] = $this->cleanCanonical($request->url());

        return $seo;
    }

    /**
     * @return array{meta_title: ?string, meta_description: ?string, meta_keywords: ?string, og_image: ?string, robots: ?string, canonical: ?string, page_key: ?string}
     */
    public function forPageKey(int $businessId, string $pageKey): array
    {
        $seo = $this->emptySeo();
        $seo['page_key'] = $pageKey;

        if (! Schema::hasTable('storefront_seo_pages')) {
            return $seo;
        }

        $row = StorefrontSeoPage::query()
            ->where('business_id', $businessId)
            ->where('page_key', $pageKey)
            ->first();

        if (! $row) {
            return $seo;
        }

        return array_merge($seo, $row->toSeoArray());
    }

    /**
     * Build SEO payload from a local product (or generic name/description array).
     *
     * @param  object|array<string, mixed>  $product
     * @param  array{price?: float|int|null, brand?: string|null, category?: string|null}  $context
     * @return array{meta_title: ?string, meta_description: ?string, meta_keywords: ?string, og_image: ?string, robots: ?string, canonical: ?string, page_key: ?string}
     */
    public function forProduct($product, ?string $canonical = null, array $context = []): array
    {
        $name = $this->scalar($this->attr($product, 'name'));
        $metaTitle = $this->scalar($this->attr($product, 'meta_title'));
        $metaDescription = $this->scalar($this->attr($product, 'meta_description'));
        $metaKeywords = $this->scalar($this->attr($product, 'meta_keywords'));
        $description = $this->scalar($this->attr($product, 'product_description'))
            ?: $this->scalar($this->attr($product, 'description'));
        $image = $this->scalar($this->attr($product, 'image_url'))
            ?: $this->scalar($this->attr($product, 'image'));
        $image = StorefrontImageUtil::preferWebpUrl($image) ?: $image;

        $brand = $this->scalar($context['brand'] ?? null)
            ?: $this->scalar($this->attr($product, 'brand'));
        $price = $context['price'] ?? null;
        if ($price === null) {
            $price = $this->attr($product, 'price') ?? $this->attr($product, 'sell_price_inc_tax');
        }

        if ($metaTitle === '' && $name !== '') {
            $metaTitle = $this->buildArabicProductTitle($name, $brand);
        }

        if ($metaDescription === '') {
            $metaDescription = $this->buildArabicProductDescription($name, $brand, $price, $description);
        }

        return [
            'meta_title' => $metaTitle !== '' ? $metaTitle : null,
            'meta_description' => $metaDescription !== '' ? $metaDescription : null,
            'meta_keywords' => $metaKeywords !== '' ? $metaKeywords : null,
            'og_image' => $image !== '' ? $image : null,
            'robots' => null,
            'canonical' => $canonical ? $this->cleanCanonical($canonical) : null,
            'page_key' => 'product',
        ];
    }

    /**
     * Category / brand listing SEO (H1 + meta) when filters are active.
     *
     * @return array{title: string, h1: string, intro: string, meta_description: string, canonical: string}
     */
    public function forCatalogLanding(?string $categoryName, ?string $brandName, ?string $subCategoryName = null): array
    {
        $label = trim((string) ($subCategoryName ?: $categoryName ?: $brandName ?: 'المنتجات'));
        $h1 = $label;
        if ($brandName && $categoryName && ! $subCategoryName) {
            $h1 = trim($brandName.' — '.$categoryName);
        } elseif ($brandName && $subCategoryName) {
            $h1 = trim($brandName.' — '.$subCategoryName);
        }

        $title = $h1.' | سعر في مصر | التابعين';
        $intro = "تسوق {$h1} من التابعين بأفضل الأسعار في مصر، مع ضمان رسمي، توصيل سريع، وخيارات تقسيط مريحة. اكتشف أحدث الموديلات وتابع العروض الحصرية.";
        $meta = Str::limit("{$h1} للبيع في مصر من التابعين — أسعار محدثة، ضمان، تقسيط، وتوصيل لجميع المحافظات. تسوق الآن واختر ما يناسبك.", 160, '');

        return [
            'title' => $title,
            'h1' => $h1,
            'intro' => $intro,
            'meta_description' => $meta,
            'canonical' => $this->catalogCanonical(request()),
        ];
    }

    public function cleanCanonical(string $url): string
    {
        $parts = parse_url($url);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return $url;
        }

        $path = $parts['path'] ?? '/';
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        return $parts['scheme'].'://'.$parts['host'].$port.$path;
    }

    public function catalogCanonical(?Request $request = null): string
    {
        $request = $request ?: request();
        $keep = [];
        foreach (['category_id', 'sub_category_id', 'brand_id'] as $key) {
            if ($request->filled($key)) {
                $keep[$key] = $request->input($key);
            }
        }

        // Prefer a single primary facet for the canonical when multiple are set.
        if (isset($keep['sub_category_id'])) {
            $keep = array_intersect_key($keep, array_flip(['category_id', 'sub_category_id']));
        } elseif (isset($keep['category_id'])) {
            $keep = ['category_id' => $keep['category_id']];
        } elseif (isset($keep['brand_id'])) {
            $keep = ['brand_id' => $keep['brand_id']];
        }

        return $keep === []
            ? route('store.products.index')
            : route('store.products.index', $keep);
    }

    private function hasNoisyFacetQuery(Request $request): bool
    {
        foreach (['price_min', 'price_max', 'sort', 'q', 'source', 'page'] as $key) {
            if ($request->filled($key)) {
                return true;
            }
        }

        return false;
    }

    private function buildArabicProductTitle(string $name, string $brand): string
    {
        $core = $name;
        if ($brand !== '' && ! Str::contains(Str::lower($name), Str::lower($brand))) {
            $core = $brand.' '.$name;
        }

        return 'سعر '.$core.' في مصر | ضمان وتقسيط | التابعين';
    }

    private function buildArabicProductDescription(string $name, string $brand, mixed $price, string $rawDescription): string
    {
        $priceBit = '';
        if (is_numeric($price) && (float) $price > 0) {
            $priceBit = ' بسعر '.number_format((float) $price, 0).' ج.م';
        }

        $label = trim(($brand !== '' ? $brand.' ' : '').$name);
        $sales = "اشترِ {$label}{$priceBit} من التابعين — ضمان رسمي، توصيل سريع لجميع المحافظات، وتقسيط مريح. منتجات أصلية وخدمة ما بعد البيع.";

        // Avoid dumping raw English spec sheets as the meta description.
        $stripped = trim(strip_tags($rawDescription));
        $looksLikeSpecs = $stripped !== '' && (
            Str::contains(Str::lower($stripped), 'brand:') ||
            Str::contains(Str::lower($stripped), 'network:') ||
            preg_match('/^\s*[A-Za-z][^.]{0,40}:/u', $stripped)
        );

        if ($stripped !== '' && ! $looksLikeSpecs && mb_strlen($stripped) >= 40) {
            return Str::limit($stripped, 160, '');
        }

        return Str::limit($sales, 160, '');
    }

    /**
     * @return array{meta_title: ?string, meta_description: ?string, meta_keywords: ?string, og_image: ?string, robots: ?string, canonical: ?string, page_key: ?string}
     */
    private function emptySeo(): array
    {
        return [
            'meta_title' => null,
            'meta_description' => null,
            'meta_keywords' => null,
            'og_image' => null,
            'robots' => null,
            'canonical' => null,
            'page_key' => null,
        ];
    }

    /**
     * @param  object|array<string, mixed>  $source
     */
    private function attr($source, string $key): mixed
    {
        if (is_array($source)) {
            return $source[$key] ?? null;
        }

        return $source->{$key} ?? null;
    }

    private function scalar(mixed $value): string
    {
        return is_scalar($value) ? trim((string) $value) : '';
    }
}
