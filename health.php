<?php
/**
 * Health check endpoint for Railway
 */

header('Content-Type: application/json');

$status = [
    'status' => 'healthy',
    'timestamp' => date('Y-m-d H:i:s'),
    'environment' => isset($_ENV['RAILWAY_ENVIRONMENT']) ? 'railway' : 'local',
    'php_version' => PHP_VERSION,
    'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'
];

// Check if required directories exist
$required_dirs = ['app/assets/data'];
foreach ($required_dirs as $dir) {
    if (!is_dir($dir)) {
        if (!mkdir($dir, 0755, true)) {
            $status['status'] = 'unhealthy';
            $status['error'] = "Cannot create directory: $dir";
            http_response_code(500);
            break;
        }
    }
}

// Check if directories are writable
$writable_dirs = ['app/assets/data'];
foreach ($writable_dirs as $dir) {
    if (!is_writable($dir)) {
        $status['status'] = 'unhealthy';
        $status['error'] = "Directory not writable: $dir";
        http_response_code(500);
        break;
    }
}

echo json_encode($status, JSON_PRETTY_PRINT);
