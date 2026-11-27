<?php

namespace App\Utils;

use App\Brands;
use App\Category;
use App\Product;
use Illuminate\Support\Str;

class StorefrontUrlUtil
{
    /**
     * Build a public product path segment: {slug}-{id}
     */
    public static function productParam(string $name, int $id): string
    {
        $slug = self::slugify($name);

        return ($slug !== '' ? $slug : 'product').'-'.$id;
    }

    /**
     * Extract trailing numeric id from "slug-123" or plain "123".
     */
    public static function parseId(string $param): ?int
    {
        $param = trim($param);
        if ($param === '') {
            return null;
        }
        if (ctype_digit($param)) {
            return (int) $param;
        }
        if (preg_match('/-(\d+)$/', $param, $m)) {
            return (int) $m[1];
        }

        return null;
    }

    public static function localProductUrl(string $name, int $id): string
    {
        return route('store.products.show', ['product' => self::productParam($name, $id)]);
    }

    public static function servoProductUrl(string $name, int $id): string
    {
        return route('store.tab3een.products.show', ['product' => self::productParam($name, $id)]);
    }

    public static function categorySlug(Category $category): string
    {
        $stored = trim((string) ($category->slug ?? ''));
        if ($stored !== '') {
            return $stored;
        }

        $slug = self::slugify((string) $category->name);

        return $slug !== '' ? $slug : 'category-'.$category->id;
    }

    public static function brandSlug(Brands|string $brand): string
    {
        $name = $brand instanceof Brands ? (string) $brand->name : (string) $brand;
        $slug = self::slugify($name);

        return $slug !== '' ? $slug : 'brand';
    }

    public static function categoryUrl(Category $category, ?Category $parent = null): string
    {
        if ((int) $category->parent_id > 0) {
            $parent = $parent ?: Category::query()->find((int) $category->parent_id);
            if ($parent) {
                return route('store.categories.show', [
                    'slug' => self::categorySlug($parent),
                    'sub' => self::categorySlug($category),
                ]);
            }

            return route('store.categories.show', ['slug' => self::categorySlug($category)]);
        }

        return route('store.categories.show', ['slug' => self::categorySlug($category)]);
    }

    public static function brandUrl(Brands $brand): string
    {
        return route('store.brands.show', ['slug' => self::brandSlug($brand).'-'.$brand->id]);
    }

    /**
     * Resolve category by stored or generated slug within a business.
     */
    public static function findCategoryBySlug(int $businessId, string $slug, ?int $parentId = null): ?Category
    {
        $slug = trim($slug);
        if ($slug === '') {
            return null;
        }

        $query = Category::query()
            ->where('business_id', $businessId)
            ->where('category_type', 'product')
            ->activeInApp();

        if ($parentId === null) {
            $query->where(function ($q) {
                $q->where('parent_id', 0)->orWhereNull('parent_id');
            });
        } else {
            $query->where('parent_id', $parentId);
        }

        $byStored = (clone $query)->where('slug', $slug)->first();
        if ($byStored) {
            return $byStored;
        }

        // Fallback: match generated slug from name (and optional category-{id}).
        if (preg_match('/^category-(\d+)$/', $slug, $m)) {
            return (clone $query)->where('id', (int) $m[1])->first();
        }

        return $query->get()->first(function (Category $cat) use ($slug) {
            return self::categorySlug($cat) === $slug;
        });
    }

    public static function findBrandBySlug(int $businessId, string $slug): ?Brands
    {
        $slug = trim($slug);
        if ($slug === '') {
            return null;
        }

        $id = self::parseId($slug);
        if ($id) {
            return Brands::query()->where('business_id', $businessId)->where('id', $id)->first();
        }

        return Brands::query()
            ->where('business_id', $businessId)
            ->get()
            ->first(function (Brands $brand) use ($slug) {
                return self::brandSlug($brand) === $slug;
            });
    }

    public static function slugify(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }

        // Prefer ASCII slug; if empty (pure Arabic), use a safe unicode slug.
        $ascii = Str::slug($value);
        if ($ascii !== '') {
            return $ascii;
        }

        $unicode = preg_replace('/\s+/u', '-', $value) ?? '';
        $unicode = preg_replace('/[^\p{L}\p{N}\-_]+/u', '', $unicode) ?? '';
        $unicode = trim($unicode, '-_');

        return mb_strtolower($unicode);
    }

    /**
     * JS-friendly helpers payload for theme layout.
     *
     * @return array{local_base: string, servo_base: string}
     */
    public static function jsBases(): array
    {
        return [
            'local_base' => rtrim(url('/store/products'), '/'),
            'servo_base' => rtrim(url('/store/tab3een/products'), '/'),
        ];
    }
}
