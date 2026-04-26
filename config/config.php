<?php
/**
 * 2 Nerds Portal - Configurações
 * MVP 2026
 */

// Ambiente
define('ENV', getenv('APP_ENV') ?: 'development');
define('DEBUG', ENV === 'development');

// Database
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'nerds_portal');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/portal/public');
define('VIEWS_PATH', ROOT_PATH . '/portal/views');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('UPLOADS_PATH', ASSETS_PATH . '/images');
define('VIDEOS_PATH', ASSETS_PATH . '/videos');

// URLs
define('BASE_URL', getenv('BASE_URL') ?: 'http://localhost:8000');
define('ASSETS_URL', BASE_URL . '/assets');

// Security
define('SECRET_KEY', getenv('SECRET_KEY') ?: 'change-this-in-production-2nerds-secret');
define('AGENT_API_KEY', getenv('AGENT_API_KEY') ?: 'agent-secret-key-change-me');

// Cache
define('CACHE_ENABLED', ENV === 'production');
define('CACHE_TTL', 3600); // 1 hora
define('CACHE_PATH', ROOT_PATH . '/cache');

// Pagination
define('POSTS_PER_PAGE', 12);
define('TRENDING_HOURS', 12);
define('TRENDING_LIMIT', 6);

// Social Media APIs (configurar quando disponíveis)
define('INSTAGRAM_ACCESS_TOKEN', getenv('IG_ACCESS_TOKEN') ?: '');
define('INSTAGRAM_ACCOUNT_ID', getenv('IG_ACCOUNT_ID') ?: '');
define('YOUTUBE_API_KEY', getenv('YT_API_KEY') ?: '');
define('YOUTUBE_CHANNEL_ID', getenv('YT_CHANNEL_ID') ?: '');

// Image processing
define('IMAGE_QUALITY', 85);
define('THUMBNAIL_WIDTH', 600);
define('THUMBNAIL_HEIGHT', 400);

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Error reporting
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
