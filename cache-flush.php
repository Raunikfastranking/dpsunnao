<?php
// Instantly clears all cached API data.
// Usage: https://<site>/cache-flush.php?key=dps_unnao_2026
// Can be called manually after a CMS update, or wired as a CMS webhook
// so content changes appear on the site immediately.
require_once __DIR__ . '/proxy/config.php';

if (!hash_equals(DPS_CACHE_FLUSH_KEY, (string) ($_GET['key'] ?? ''))) {
    http_response_code(403);
    exit('Forbidden');
}

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'flushed' => dps_flush_caches(),
]);
