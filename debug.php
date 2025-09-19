<?php
/**
 * Debug endpoint for troubleshooting video playback issues
 */

header('Content-Type: application/json');

$debug_info = [
    'timestamp' => date('Y-m-d H:i:s'),
    'environment' => [
        'is_railway' => isset($_ENV['RAILWAY_ENVIRONMENT']) || isset($_ENV['RAILWAY_PROJECT_ID']),
        'php_version' => PHP_VERSION,
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'https' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'host' => $_SERVER['HTTP_HOST'] ?? 'Unknown',
        'port' => $_SERVER['SERVER_PORT'] ?? 'Unknown'
    ],
    'urls' => [
        'protocol' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://',
        'host' => $_SERVER['HTTP_HOST'] ?? 'Unknown',
        'base_url' => (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'Unknown'),
        'request_uri' => $_SERVER['REQUEST_URI'] ?? 'Unknown',
        'script_name' => $_SERVER['SCRIPT_NAME'] ?? 'Unknown'
    ],
    'directories' => [
        'data_dir_exists' => is_dir('app/assets/data'),
        'data_dir_writable' => is_writable('app/assets/data'),
        'current_dir' => getcwd(),
        'script_dir' => dirname(__FILE__)
    ],
    'files' => [
        'functions_exists' => file_exists('app/functions.php'),
        'live_exists' => file_exists('app/live.php'),
        'stream_exists' => file_exists('app/stream.php'),
        'auth_exists' => file_exists('app/auth.php'),
        'router_exists' => file_exists('router.php')
    ]
];

// Test URL generation
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
$host_jio = $_SERVER['HTTP_HOST'] ?? 'Unknown';
$isRailway = isset($_ENV['RAILWAY_ENVIRONMENT']) || isset($_ENV['RAILWAY_PROJECT_ID']);

if ($isRailway) {
    $jio_path = $protocol . $host_jio . '/app';
} else {
    $local_ip = getHostByName(php_uname('n'));
    $host_jio = ($_SERVER['SERVER_ADDR'] !== '127.0.0.1' && $_SERVER['SERVER_ADDR'] !== 'localhost') ? $_SERVER['HTTP_HOST'] : $local_ip;
    if (strpos($host_jio, $_SERVER['SERVER_PORT']) === false) {
        $host_jio .= ':' . $_SERVER['SERVER_PORT'];
    }
    $jio_path = $protocol . $host_jio . str_replace(' ', '%20', str_replace(basename($_SERVER['PHP_SELF']), '', $_SERVER['PHP_SELF']));
}

$debug_info['generated_urls'] = [
    'jio_path' => $jio_path,
    'live_url' => $jio_path . '/live.php?id=TEST123&e=.m3u8',
    'stream_url' => $jio_path . '/stream.php?cid=TEST&id=TEST123',
    'auth_url' => $jio_path . '/auth.php?ck=TEST&pkey=TEST123'
];

echo json_encode($debug_info, JSON_PRETTY_PRINT);
