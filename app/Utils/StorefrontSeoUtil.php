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
    public function forCatalogLanding(
        ?string $categoryName,
        ?string $brandName,
        ?string $subCategoryName = null,
        ?string $customIntro = null,
        ?string $canonical = null
    ): array {
        $label = trim((string) ($subCategoryName ?: $categoryName ?: $brandName ?: 'المنتجات'));
        $h1 = $label;
        if ($brandName && $categoryName && ! $subCategoryName) {
            $h1 = trim($brandName.' — '.$categoryName);
        } elseif ($brandName && $subCategoryName) {
            $h1 = trim($brandName.' — '.$subCategoryName);
        }

        $title = $h1.' | سعر في مصر | التابعين';
        $customIntro = is_string($customIntro) ? trim(strip_tags($customIntro)) : '';
        if (mb_strlen($customIntro) >= 150) {
            $intro = $customIntro;
        } else {
            $intro = $this->defaultArabicCategoryIntro($h1);
            if ($customIntro !== '') {
                $intro = $customIntro."\n\n".$intro;
            }
        }
        $meta = Str::limit("{$h1} للبيع في مصر من التابعين — أسعار محدثة، ضمان، تقسيط، وتوصيل لجميع المحافظات. تسوق الآن واختر ما يناسبك.", 160, '');

        return [
            'title' => $title,
            'h1' => $h1,
            'intro' => $intro,
            'meta_description' => $meta,
            'canonical' => $canonical ?: $this->catalogCanonical(request()),
        ];
    }

    private function defaultArabicCategoryIntro(string $h1): string
    {
        return "تسوق {$h1} من التابعين بأفضل الأسعار في مصر، مع ضمان رسمي أصلي وخيارات تقسيط مريحة تناسب ميزانيتك. نوفّر تشكيلة واسعة من أحدث الموديلات والماركات العالمية، مع تحديث مستمر للأسعار والعروض اليومية لتجد دائماً صفقة مناسبة. جميع المنتجات المعروضة متاحة للشحن السريع إلى القاهرة والجيزة وباقي المحافظات، مع متابعة واضحة لحالة الطلب ودعم ما بعد البيع. إذا كنت تبحث عن أفضل سعر لـ {$h1} مع ضمان وجودة موثوقة، تصفّح القائمة التالية وقارن المواصفات بسهولة قبل الشراء. فريق خدمة العملاء جاهز لمساعدتك في اختيار الجهاز المناسب لاحتياجك — سواء للاستخدام اليومي أو للعمل أو للدراسة — حتى تتم عملية الشراء بثقة وراحة.";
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
        $businessId = \App\Http\Controllers\Frontend\StorefrontController::resolveBusinessId($request);

        if ($request->filled('brand_id') && ! $request->filled('category_id') && ! $request->filled('sub_category_id')) {
            $brand = \App\Brands::query()->where('business_id', $businessId)->find($request->integer('brand_id'));
            if ($brand) {
                return \App\Utils\StorefrontUrlUtil::brandUrl($brand);
            }
        }

        if ($request->filled('sub_category_id') || $request->filled('category_id')) {
            $sub = $request->filled('sub_category_id')
                ? \App\Category::query()->where('business_id', $businessId)->find($request->integer('sub_category_id'))
                : null;
            $cat = null;
            if ($sub && (int) $sub->parent_id > 0) {
                $cat = \App\Category::query()->where('business_id', $businessId)->find((int) $sub->parent_id);
            } elseif ($request->filled('category_id')) {
                $cat = \App\Category::query()->where('business_id', $businessId)->find($request->integer('category_id'));
            }
            if ($sub && $cat) {
                return \App\Utils\StorefrontUrlUtil::categoryUrl($sub, $cat);
            }
            if ($cat) {
                return \App\Utils\StorefrontUrlUtil::categoryUrl($cat);
            }
            if ($sub) {
                return \App\Utils\StorefrontUrlUtil::categoryUrl($sub);
            }
        }

        return route('store.products.index');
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
