<?php
/**
 * API Endpoint para Agente
 * POST /api/agent/posts
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Verificar método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed'], 405);
}

// Verificar API key
verify_agent_api_key();

// Get JSON payload
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    json_response(['error' => 'Invalid JSON'], 400);
}

// Validar campos obrigatórios
$required = ['category', 'title', 'tldr', 'confidence_level'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        json_response(['error' => "Missing required field: {$field}"], 400);
    }
}

try {
    // Buscar categoria
    $category = db()->fetchOne(
        "SELECT id FROM categories WHERE slug = :slug",
        ['slug' => $data['category']]
    );
    
    if (!$category) {
        json_response(['error' => 'Invalid category'], 400);
    }
    
    // Gerar slug único
    $baseSlug = slugify($data['title']);
    $slug = $baseSlug;
    $counter = 1;
    
    while (db()->fetchOne("SELECT id FROM posts WHERE slug = :slug", ['slug' => $slug])) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }
    
    // Status: auto-publicar ou rascunho
    $status = ($data['auto_publish'] ?? false) ? 'published' : 'draft';
    
    // Inserir post
    $postData = [
        'category_id' => $category['id'],
        'event_id' => $data['event_id'] ?? null,
        'slug' => $slug,
        'title' => $data['title'],
        'tldr' => $data['tldr'],
        'status' => $status,
        'confidence_level' => $data['confidence_level'], // confirmed, rumor, unverified
        'why_matters' => $data['why_matters'] ?? null,
        'what_happened' => $data['what_happened'] ?? null,
        'confirmed_details' => $data['confirmed_details'] ?? null,
        'context_info' => $data['context_info'] ?? null,
        'what_next' => $data['what_next'] ?? null,
        'sources_json' => json_encode($data['sources'] ?? []),
        'thumbnail' => $data['thumbnail'] ?? null,
        'youtube_short_id' => $data['youtube_short_id'] ?? null,
        'instagram_post_id' => $data['instagram_post_id'] ?? null,
        'published_at' => ($status === 'published') ? date('Y-m-d H:i:s') : null
    ];
    
    $postId = db()->insert('posts', $postData);
    
    // Adicionar tags se fornecidas
    if (!empty($data['tags']) && is_array($data['tags'])) {
        foreach ($data['tags'] as $tagSlug) {
            $tag = db()->fetchOne(
                "SELECT id FROM tags WHERE slug = :slug",
                ['slug' => $tagSlug]
            );
            
            if ($tag) {
                db()->query(
                    "INSERT IGNORE INTO post_tags (post_id, tag_id) VALUES (:post_id, :tag_id)",
                    ['post_id' => $postId, 'tag_id' => $tag['id']]
                );
            }
        }
    }
    
    // Limpar cache
    cache_clear();
    
    // Response
    json_response([
        'success' => true,
        'post_id' => $postId,
        'slug' => $slug,
        'url' => post_url($slug),
        'status' => $status
    ], 201);
    
} catch (Exception $e) {
    if (DEBUG) {
        json_response(['error' => $e->getMessage()], 500);
    } else {
        json_response(['error' => 'Internal server error'], 500);
    }
}
