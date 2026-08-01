<?php
/**
 * Bootstrap for public-facing pages (lives in /public initially).
 * Loaded via .htaccess rewrites or directly at top of each page.
 */
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/config/app.php';
require_once ROOT_PATH . '/includes/layout.php';
