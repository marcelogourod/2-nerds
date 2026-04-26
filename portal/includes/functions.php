<?php
/**
 * Helper Functions
 */

// Sanitização e validação
function clean($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function sanitize_url($url) {
    return filter_var($url, FILTER_SANITIZE_URL);
}

// Formatação de data
function format_date($date, $format = 'd/m/Y H:i') {
    return date($format, strtotime($date));
}

function time_ago($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) return 'agora mesmo';
    if ($diff < 3600) return floor($diff / 60) . ' min atrás';
    if ($diff < 86400) return floor($diff / 3600) . 'h atrás';
    if ($diff < 604800) return floor($diff / 86400) . 'd atrás';
    
    return format_date($datetime, 'd/m/Y');
}

// URL helpers
function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset($path) {
    return ASSETS_URL . '/' . ltrim($path, '/');
}

function post_url($slug) {
    return url('post/' . $slug);
}

function category_url($slug) {
    return url('categoria/' . $slug);
}

// Slug generation
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    
    return empty($text) ? 'n-a' : $text;
}

// Cache helpers
function cache_get($key) {
    if (!CACHE_ENABLED) return null;
    
    $file = CACHE_PATH . '/' . md5($key) . '.cache';
    
    if (!file_exists($file)) return null;
    
    $data = unserialize(file_get_contents($file));
    
    if ($data['expires'] < time()) {
        unlink($file);
        return null;
    }
    
    return $data['value'];
}

function cache_set($key, $value, $ttl = CACHE_TTL) {
    if (!CACHE_ENABLED) return;
    
    if (!is_dir(CACHE_PATH)) {
        mkdir(CACHE_PATH, 0755, true);
    }
    
    $file = CACHE_PATH . '/' . md5($key) . '.cache';
    $data = [
        'expires' => time() + $ttl,
        'value' => $value
    ];
    
    file_put_contents($file, serialize($data));
}

function cache_clear($key = null) {
    if ($key === null) {
        // Limpar todo cache
        if (is_dir(CACHE_PATH)) {
            $files = glob(CACHE_PATH . '/*.cache');
            foreach ($files as $file) {
                unlink($file);
            }
        }
    } else {
        $file = CACHE_PATH . '/' . md5($key) . '.cache';
        if (file_exists($file)) {
            unlink($file);
        }
    }
}

// Paginação
function paginate($total, $perPage, $currentPage = 1) {
    $totalPages = ceil($total / $perPage);
    $currentPage = max(1, min($totalPages, $currentPage));
    
    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'from' => ($currentPage - 1) * $perPage,
        'to' => min($total, $currentPage * $perPage)
    ];
}

// Confidence badge
function confidence_badge($level) {
    $badges = [
        'confirmed' => '<span class="badge badge-confirmed">✓ CONFIRMADO</span>',
        'rumor' => '<span class="badge badge-rumor">⚠ RUMOR</span>',
        'unverified' => '<span class="badge badge-unverified">? NÃO VERIFICADO</span>'
    ];
    
    return $badges[$level] ?? $badges['unverified'];
}

// Excerpt
function excerpt($text, $length = 150) {
    if (strlen($text) <= $length) return $text;
    
    $text = substr($text, 0, $length);
    $lastSpace = strrpos($text, ' ');
    
    if ($lastSpace !== false) {
        $text = substr($text, 0, $lastSpace);
    }
    
    return $text . '...';
}

// JSON response (para API)
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Verificar API key
function verify_agent_api_key() {
    $headers = getallheaders();
    $apiKey = $headers['X-Agent-API-Key'] ?? '';
    
    if ($apiKey !== AGENT_API_KEY) {
        json_response(['error' => 'Unauthorized'], 401);
    }
}

// Trending posts
function get_trending_posts($limit = TRENDING_LIMIT) {
    $cacheKey = 'trending_posts_' . $limit;
    $cached = cache_get($cacheKey);
    
    if ($cached !== null) return $cached;
    
    $hoursAgo = date('Y-m-d H:i:s', time() - (TRENDING_HOURS * 3600));
    
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug, c.color as category_color,
                   a.name as author_name, a.avatar as author_avatar
            FROM posts p
            INNER JOIN categories c ON p.category_id = c.id
            LEFT JOIN authors a ON p.author_id = a.id
            WHERE p.status = 'published' 
            AND p.published_at >= :hours_ago
            ORDER BY p.views_count DESC, p.published_at DESC
            LIMIT :limit";
    
    $posts = db()->getConnection()->prepare($sql);
    $posts->execute([
        'hours_ago' => $hoursAgo,
        'limit' => $limit
    ]);
    
    $result = $posts->fetchAll();
    cache_set($cacheKey, $result, 1800); // 30 min
    
    return $result;
}

// Últimos posts por categoria
function get_posts_by_category($categorySlug, $page = 1, $limit = POSTS_PER_PAGE) {
    $offset = ($page - 1) * $limit;
    
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug, c.color as category_color,
                   a.name as author_name, a.avatar as author_avatar
            FROM posts p
            INNER JOIN categories c ON p.category_id = c.id
            LEFT JOIN authors a ON p.author_id = a.id
            WHERE p.status = 'published' 
            AND c.slug = :category
            ORDER BY p.published_at DESC
            LIMIT :limit OFFSET :offset";
    
    $stmt = db()->getConnection()->prepare($sql);
    $stmt->execute([
        'category' => $categorySlug,
        'limit' => $limit,
        'offset' => $offset
    ]);
    
    return $stmt->fetchAll();
}

// Post único
function get_post($slug) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug, c.color as category_color,
                   a.name as author_name, a.avatar as author_avatar, a.bio as author_bio,
                   a.twitter as author_twitter, a.instagram as author_instagram
            FROM posts p
            INNER JOIN categories c ON p.category_id = c.id
            LEFT JOIN authors a ON p.author_id = a.id
            WHERE p.slug = :slug AND p.status = 'published'
            LIMIT 1";
    
    return db()->fetchOne($sql, ['slug' => $slug]);
}

// Incrementar views
function increment_views($postId) {
    db()->query("UPDATE posts SET views_count = views_count + 1 WHERE id = :id", ['id' => $postId]);
}

// Get categories
function get_categories() {
    $cacheKey = 'categories_all';
    $cached = cache_get($cacheKey);
    
    if ($cached !== null) return $cached;
    
    $categories = db()->fetchAll(
        "SELECT * FROM categories WHERE enabled = 1 ORDER BY sort_order, name"
    );
    
    cache_set($cacheKey, $categories, 3600);
    return $categories;
}

// Get tags para um post
function get_post_tags($postId) {
    $sql = "SELECT t.* FROM tags t
            INNER JOIN post_tags pt ON t.id = pt.tag_id
            WHERE pt.post_id = :post_id
            ORDER BY t.name";
    
    return db()->fetchAll($sql, ['post_id' => $postId]);
}

// Get autor de um post
function get_post_author($authorId) {
    if (!$authorId) {
        // Retornar autor aleatório se não houver
        return get_random_author();
    }
    
    $sql = "SELECT * FROM authors WHERE id = :id LIMIT 1";
    $author = db()->fetchOne($sql, ['id' => $authorId]);
    
    return $author ?: get_random_author();
}

// Get autor aleatório
function get_random_author() {
    $authors = db()->fetchAll("SELECT * FROM authors ORDER BY RAND() LIMIT 1");
    return $authors[0] ?? [
        'id' => 1,
        'name' => 'Equipe 2 Nerds',
        'avatar' => 'leandro.png',
        'bio' => 'Redação 2 Nerds'
    ];
}

// Get todos os autores
function get_all_authors() {
    return db()->fetchAll("SELECT * FROM authors ORDER BY name");
}

// Author avatar URL
function author_avatar($avatar) {
    if (empty($avatar)) {
        // Retornar avatar aleatório entre leandro e marcelo
        $avatars = ['leandro.png', 'marcelo.png'];
        $avatar = $avatars[array_rand($avatars)];
    }
    return asset('images/' . $avatar);
}

// Count functions para stats
function count_posts() {
    $conn = getDbConnection();
    $stmt = $conn->query("SELECT COUNT(*) as total FROM posts WHERE status = 'published'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ?? 0;
}

function count_today_posts() {
    $conn = getDbConnection();
    $stmt = $conn->query("SELECT COUNT(*) as total FROM posts WHERE status = 'published' AND DATE(published_at) = CURDATE()");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ?? 0;
}

function count_posts_by_category($categoryId) {
    $conn = getDbConnection();
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM posts WHERE status = 'published' AND category_id = ?");
    $stmt->execute([$categoryId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ?? 0;
}

// Adicionar emoji e cor às categorias
function get_categories() {
    $conn = getDbConnection();
    $stmt = $conn->query("SELECT *, 
        CASE 
            WHEN slug = 'filmes' THEN '🎬'
            WHEN slug = 'games' THEN '🎮'
            WHEN slug = 'animes' THEN '⚡'
            WHEN slug = 'hqs' THEN '💥'
            ELSE '📰'
        END as emoji,
        CASE 
            WHEN slug = 'filmes' THEN '#e74c3c'
            WHEN slug = 'games' THEN '#3498db'
            WHEN slug = 'animes' THEN '#f39c12'
            WHEN slug = 'hqs' THEN '#9b59b6'
            ELSE '#95a5a6'
        END as color
        FROM categories WHERE status = 'active' ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
