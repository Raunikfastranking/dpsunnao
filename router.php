<?php
// Dev router for `php -S` — emulates the .htaccess rewrite rules.

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';
$docRoot = $_SERVER['DOCUMENT_ROOT'];

// 1) Real files and directories → let the built-in server serve them.
if ($uri !== '/' && file_exists($docRoot . $uri) && !is_dir($docRoot . $uri)) {
    return false;
}
if (is_dir($docRoot . $uri)) {
    return false;
}

// 2) Friendly aliases
if (preg_match('#^/home$#i', $uri) || preg_match('#^/index/?$#i', $uri)) {
    require $docRoot . '/index.php';
    return true;
}

// 3) /blog/{slug} and /view/{slug}
if (preg_match('#^/blog/([A-Za-z0-9-]+)$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    require $docRoot . '/detail.php';
    return true;
}
if (preg_match('#^/view/([A-Za-z0-9-]+)$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    require $docRoot . '/detail-view.php';
    return true;
}

// 4) Extensionless URL → {uri}.php when it exists
if (!preg_match('#\.php$#i', $uri) && is_file($docRoot . $uri . '.php')) {
    require $docRoot . $uri . '.php';
    return true;
}

// 5) Static asset extensions → 404 if missing (don't fall through to page-template)
if (preg_match('#\.(jpg|jpeg|png|gif|css|js|pdf|svg|ico|webp|apk|zip|rar|txt|xml|json|mp4|webm|ogg|map|woff|woff2|ttf|eot)$#i', $uri)) {
    http_response_code(404);
    echo 'Not Found';
    return true;
}

// 6) Dynamic CMS page fallback
$_GET['page'] = ltrim($uri, '/');
require $docRoot . '/page-template.php';
return true;
