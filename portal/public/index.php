<?php
/**
 * 2 Nerds Portal - Entry Point
 * MVP 2026
 */

// Load configuration
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Simple routing
$request = $_SERVER['REQUEST_URI'];
$basePath = parse_url(BASE_URL, PHP_URL_PATH) ?: '';
$path = str_replace($basePath, '', parse_url($request, PHP_URL_PATH));
$path = trim($path, '/');

// Route handlers
switch (true) {
    case $path === '' || $path === 'index.php':
        require __DIR__ . '/../views/home.php';
        break;
        
    case preg_match('#^categoria/([a-z0-9-]+)$#', $path, $matches):
        $_GET['category'] = $matches[1];
        require __DIR__ . '/../views/category.php';
        break;
        
    case preg_match('#^post/([a-z0-9-]+)$#', $path, $matches):
        $_GET['slug'] = $matches[1];
        require __DIR__ . '/../views/post.php';
        break;
        
    case $path === 'busca':
        require __DIR__ . '/../views/search.php';
        break;
        
    case $path === 'sobre':
        require __DIR__ . '/../views/about.php';
        break;
        
    case $path === 'admin':
        require __DIR__ . '/../admin/index.php';
        break;
        
    case $path === 'admin/login':
        require __DIR__ . '/../admin/login.php';
        break;
        
    case $path === 'api/agent/posts' && $_SERVER['REQUEST_METHOD'] === 'POST':
        require __DIR__ . '/../admin/api-agent.php';
        break;
        
    default:
        http_response_code(404);
        require __DIR__ . '/../views/404.php';
        break;
}
