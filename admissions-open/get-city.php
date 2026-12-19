<?php
require_once __DIR__ . '/config.php';

// New endpoint with branch_id in path
$apiUrl = "https://dps.allenhouseschools.com/api/cities/8";

$ch = curl_init($apiUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_HTTPHEADER     => api_auth_headers(),
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $httpCode !== 200) {
    return [];
}

$citiesData = json_decode($response, true);

if (!is_array($citiesData) || !isset($citiesData['status']) || $citiesData['status'] !== 'success') {
    return [];
}

// Extract the actual array of cities (new API puts them directly in 'data')
$cities = $citiesData['data'] ?? [];

return is_array($cities) ? $cities : [];
