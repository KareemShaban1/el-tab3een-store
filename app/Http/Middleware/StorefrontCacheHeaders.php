<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Short anonymous HTML page cache + CDN-friendly Cache-Control for public storefront pages.
 */
class StorefrontCacheHeaders
{
    private const CACHEABLE_ROUTES = [
        'welcome',
        'store.home',
        'store.products.index',
        'store.products.show',
        'store.tab3een.products.show',
        'store.categories.show',
        'store.brands.show',
        'store.pages.show',
        'store.flash_deals.index',
        'store.sitemap',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') || auth('customer')->check()) {
            return $next($request);
        }

        // JSON/XHR consumers share some storefront URLs (e.g. flash deals); never serve cached HTML to them.
        if ($request->expectsJson() || $request->query('format') === 'json') {
            return $next($request);
        }

        $routeName = optional($request->route())->getName();
        if (! is_string($routeName) || ! in_array($routeName, self::CACHEABLE_ROUTES, true)) {
            return $next($request);
        }

        $ttl = (int) config('storefront.page_cache_ttl', 120);
        $useHtmlCache = filter_var(config('storefront.page_cache_enabled', true), FILTER_VALIDATE_BOOLEAN)
            && $ttl > 0;

        $cacheKey = 'storefront_html:'.sha1($request->fullUrl());

        if ($useHtmlCache) {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && isset($cached['body'])) {
                $hitHeaders = [
                    'Content-Type' => $cached['content_type'] ?? 'text/html; charset=UTF-8',
                    'Cache-Control' => 'public, max-age=60, s-maxage=300, stale-while-revalidate=60',
                    'X-Storefront-Cache' => 'HIT',
                ];
                // Dual HTML/JSON routes must vary by Accept so browsers do not reuse HTML for AJAX.
                if ($routeName === 'store.flash_deals.index') {
                    $hitHeaders['Vary'] = 'Accept';
                }

                return response($cached['body'], 200, $hitHeaders);
            }
        }

        /** @var Response $response */
        $response = $next($request);

        if ($response->getStatusCode() !== 200) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        $isHtml = str_contains($contentType, 'text/html') || $contentType === '';
        $isXml = str_contains($contentType, 'xml');

        if ($isHtml || $isXml) {
            $response->headers->set(
                'Cache-Control',
                'public, max-age=60, s-maxage=300, stale-while-revalidate=60'
            );
            $response->headers->remove('Pragma');
            $response->headers->remove('Expires');
            if ($routeName === 'store.flash_deals.index') {
                $response->headers->set('Vary', 'Accept');
            }
        }

        if ($useHtmlCache && $isHtml) {
            $body = $response->getContent();
            if (is_string($body) && $body !== '') {
                Cache::put($cacheKey, [
                    'body' => $body,
                    'content_type' => $contentType !== '' ? $contentType : 'text/html; charset=UTF-8',
                ], $ttl);
                $response->headers->set('X-Storefront-Cache', 'MISS');
            }
        }

        return $response;
    }
}
