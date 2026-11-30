<?php
// Central config for API base URL and JWT auth
define('API_BASE_URL', 'https://allenp.superhouseerp.com');
define('DPS_UNNAO_BRANCH_ID', 8);
define('API_JWT_TOKEN', 'hgutuyg758374tg5f3738y87gusdfjhgjh$@.hgjgjhikj');

if (!function_exists('api_auth_headers')) {
    /**
     * @param string[] $extra e.g. ['Content-Type: application/json']
     * @return string[]
     */
    function api_auth_headers(array $extra = []): array
    {
        $headers = ['Authorization: Bearer ' . API_JWT_TOKEN];
        foreach ($extra as $header) {
            $headers[] = $header;
        }
        return $headers;
    }
}

// ---------------------------------------------------------------------------
// Cache tuning — controls how quickly CMS updates appear on the website.
// Worst-case staleness = TTL (a request arriving after expiry fetches fresh
// data synchronously), so page content reflects CMS changes within ~1 min.
// ---------------------------------------------------------------------------
define('DPS_PAGE_CACHE_TTL', 60);   // includes/apis.php — all page content
define('DPS_AUX_CACHE_TTL', 120);   // sessions / grades / cities lookups
define('DPS_CACHE_FLUSH_KEY', 'dps_unnao_2026'); // secret for cache-flush.php & ?flush_api_cache

if (!function_exists('dps_flush_caches')) {
    /**
     * Deletes every cached API response under includes/cache/.
     * @return string[] names of the cache files that were removed
     */
    function dps_flush_caches(): array
    {
        $deleted = [];
        foreach (glob(dirname(__DIR__) . '/includes/cache/*.json') ?: [] as $file) {
            if (is_file($file) && unlink($file)) {
                $deleted[] = basename($file);
            }
        }
        return $deleted;
    }
}
