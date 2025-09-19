<?php
/**
 * Router for Railway PHP built-in server
 * Handles URL rewriting for Apache-style URLs
 */

$requestUri = $_SERVER['REQUEST_URI'];
$pathInfo = parse_url($requestUri, PHP_URL_PATH);
$queryString = parse_url($requestUri, PHP_URL_QUERY);

// Remove query string from path for matching
$path = $pathInfo;

// Route details requests
if (preg_match('/^\/app\/details_([a-f0-9]+)$/', $path, $matches)) {
    $_GET['data'] = $matches[1];
    include __DIR__ . '/app/details.php';
    return true;
}

// Route play requests
if (preg_match('/^\/app\/play_([a-f0-9]+)$/', $path, $matches)) {
    $_GET['data'] = $matches[1];
    include __DIR__ . '/app/play.php';
    return true;
}

// Route catchup requests
if (preg_match('/^\/app\/catchup\/cp_([a-f0-9]+)$/', $path, $matches)) {
    $_GET['data'] = $matches[1];
    include __DIR__ . '/app/catchup/cp.php';
    return true;
}

if (preg_match('/^\/app\/catchup\/cplay_([a-f0-9]+)$/', $path, $matches)) {
    $_GET['data'] = $matches[1];
    include __DIR__ . '/app/catchup/cplay.php';
    return true;
}

// Route live stream requests
if (preg_match('/^\/app\/ts_live_([^\/]+)\.m3u8$/', $path, $matches)) {
    $_GET['id'] = $matches[1];
    $_GET['e'] = '.m3u8';
    include __DIR__ . '/app/live.php';
    return true;
}

// Route auth requests
if (preg_match('/^\/app\/auth\.php$/', $path)) {
    include __DIR__ . '/app/auth.php';
    return true;
}

// Route stream requests
if (preg_match('/^\/app\/stream\.php$/', $path)) {
    include __DIR__ . '/app/stream.php';
    return true;
}

// Route s_live requests
if (preg_match('/^\/app\/s_live\.php$/', $path)) {
    include __DIR__ . '/app/s_live.php';
    return true;
}

// Route catchup stream requests
if (preg_match('/^\/app\/catchup\/ts_catchup_([^\/]+)_([^\/]+)_([^\/]+)_([^\/]+)\.m3u8$/', $path, $matches)) {
    $_GET['id'] = $matches[1];
    $_GET['srno'] = $matches[2];
    $_GET['begin'] = $matches[3];
    $_GET['end'] = $matches[4];
    $_GET['e'] = '.m3u8';
    include __DIR__ . '/app/catchup/cpapi.php';
    return true;
}

// If no route matches, let the server handle it normally
return false;
