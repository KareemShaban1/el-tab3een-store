<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Storefront business
    |--------------------------------------------------------------------------
    |
    | Only this business sees storefront admin UI (active_in_app on products,
    | locations fees, Tab3een/Servo orders, hero banners, store pages).
    |
    */
    'business_id' => (int) env('STOREFRONT_BUSINESS_ID', 0),

    /*
    |--------------------------------------------------------------------------
    | Storefront timezone
    |--------------------------------------------------------------------------
    |
    | Website visit logs are stored in APP_TIMEZONE; this timezone is used when
    | showing them in the admin so times match Egypt local time.
    |
    */
    'timezone' => env('STOREFRONT_TIMEZONE', 'Africa/Cairo'),

    /*
    |--------------------------------------------------------------------------
    | Tab3een catalog API
    |--------------------------------------------------------------------------
    |
    | External ERP/catalog endpoint used to load category-grouped products on
    | the storefront welcome page.
    |
    */
    'tab3een_catalog_api_url' => env('TAB3EEN_CATALOG_API_URL', 'http://127.0.0.1:8000/api/tab3een'),

    /*
    |--------------------------------------------------------------------------
    | Tab3een orders API
    |--------------------------------------------------------------------------
    |
    | Servo endpoint for creating store orders. Defaults to {catalog_url}/orders.
    |
    */
    'tab3een_orders_api_url' => env('TAB3EEN_ORDERS_API_URL'),

    'support_phone' => env('STOREFRONT_SUPPORT_PHONE', '19900'),
    'support_email' => env('STOREFRONT_SUPPORT_EMAIL', 'info@eltab3een.com'),

    /*
    |--------------------------------------------------------------------------
    | Anonymous HTML page cache (guest GET responses)
    |--------------------------------------------------------------------------
    */
    'page_cache_enabled' => filter_var(env('STOREFRONT_PAGE_CACHE', true), FILTER_VALIDATE_BOOLEAN),
    'page_cache_ttl' => (int) env('STOREFRONT_PAGE_CACHE_TTL', 120),

    /*
    |--------------------------------------------------------------------------
    | Force HTTPS + host from APP_URL (301)
    |--------------------------------------------------------------------------
    */
    'force_canonical_host' => filter_var(
        env('STOREFRONT_FORCE_CANONICAL_HOST', env('APP_ENV') === 'local' ? false : true),
        FILTER_VALIDATE_BOOLEAN
    ),

];
