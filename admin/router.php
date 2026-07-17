<?php
/**
 * Local development router script.
 * Run: php -S 0.0.0.0:8081 -t /path/to/admin router.php
 *
 * This allows base_url('public/...') calls to work correctly in views
 * because the document root is the admin/ folder, not public/.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve real static files directly (css, js, images, fonts, etc.)
$file = __DIR__ . $uri;
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false; // Let PHP built-in server handle it
}

// Route everything else through CodeIgniter's front controller
// IMPORTANT: SCRIPT_NAME must be '/index.php' (not '/public/index.php') so that
// base_url() returns 'http://localhost:8081/' and base_url('public/...') works correctly.
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/public/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';

require __DIR__ . '/public/index.php';
