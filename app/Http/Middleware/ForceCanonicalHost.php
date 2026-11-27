<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 301-redirect http → https and www → apex (or apex → www when APP_URL uses www).
 */
class ForceCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! filter_var(config('storefront.force_canonical_host', true), FILTER_VALIDATE_BOOLEAN)) {
            return $next($request);
        }

        $appUrl = (string) config('app.url', '');
        $parts = parse_url($appUrl);
        $canonicalHost = is_array($parts) ? ($parts['host'] ?? null) : null;
        $canonicalScheme = is_array($parts) && ! empty($parts['scheme'])
            ? strtolower((string) $parts['scheme'])
            : 'https';

        if (! $canonicalHost) {
            return $next($request);
        }

        $requestHost = strtolower((string) $request->getHost());
        $requestScheme = strtolower((string) $request->getScheme());
        $canonicalHostLower = strtolower($canonicalHost);

        $needsRedirect = false;

        if ($requestHost !== $canonicalHostLower) {
            $needsRedirect = true;
        }

        if ($canonicalScheme === 'https' && $requestScheme !== 'https') {
            $needsRedirect = true;
        }

        if (! $needsRedirect) {
            return $next($request);
        }

        $target = $canonicalScheme.'://'.$canonicalHost.$request->getRequestUri();

        return redirect()->to($target, 301);
    }
}
