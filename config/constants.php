<?php
// ============================================
// Constants
// ============================================

// Tentukan base URL otomatis (support subfolder)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];

// constants.php ada di {root}/config/constants.php
// __DIR__ = path absolut folder includes/
// Dibandingkan dengan DOCUMENT_ROOT untuk dapet subfolder
$doc_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$const_dir = str_replace('\\', '/', dirname(__DIR__)); // root project

if (strpos($const_dir, $doc_root) === 0) {
    // Ada di dalam doc root (XAMPP / production)
    $subfolder = substr($const_dir, strlen($doc_root));
} else {
    // Fallback: pake SCRIPT_NAME
    $subfolder = dirname($_SERVER['SCRIPT_NAME']);
    // Naik ke level root project
    $subfolder = dirname(dirname($subfolder)); // config/constants.php -> 2 level
}

$base_url = $protocol . '://' . $host . $subfolder;

define('BASE_URL', rtrim($base_url, '/'));
define('ROOT_PATH', dirname(__DIR__) . '/');
