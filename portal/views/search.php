<?php
/**
 * Search Page
 */

$pageTitle = 'Busca - 2 Nerds';
$pageDescription = 'Buscar notícias no portal 2 Nerds';

$query = $_GET['q'] ?? '';
$results = [];

if ($query) {
    // Busca simples com FULLTEXT (se disponível) ou LIKE
    $searchTerm = '%' . $query . '%';
    
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug, c.color as category_color,
                   a.name as author_name, a.avatar as author_avatar
            FROM posts p
            INNER JOIN categories c ON p.category_id = c.id
            LEFT JOIN authors a ON p.author_id = a.id
            WHERE p.status = 'published' 
            AND (p.title LIKE :term OR p.tldr LIKE :term OR p.what_happened LIKE :term)
            ORDER BY p.published_at DESC
            LIMIT 50";
    
    $results = db()->fetchAll($sql, ['term' => $searchTerm]);
}

include __DIR__ . '/header.php';
?>

<style>
.search-header {
    background: var(--bg-secondary);
    padding: var(--spacing-xl) 0;
    margin-bottom: var(--spacing-xl);
}

.search-form {
    max-width: 800px;
    margin: 0 auto;
}

.search-input-group {
    display: flex;
    gap: var(--spacing-sm);
}

.search-input {
    flex: 1;
    padding: 1rem 1.5rem;
    background: var(--bg-card);
    border: 2px solid var(--color-gray-800);
    border-radius: var(--radius-lg);
    color: var(--text-primary);
    font-size: 1.125rem;
    transition: all var(--transition-fast);
}

.search-input:focus {
    outline: none;
    border-color: var(--color-yellow);
    box-shadow: 0 0 0 3px rgba(241, 196, 15, 0.1);
}

.search-button {
    padding: 1rem 2rem;
    background: var(--color-red);
    color: white;
    border: none;
    border-radius: var(--radius-lg);
    font-size: 1.125rem;
    font-weight: 700;
    cursor: pointer;
    transition: all var(--transition-fast);
}

.search-button:hover {
    background: var(--color-red-dark);
    transform: translateY(-2px);
}

.search-results-count {
    color: var(--text-secondary);
    font-size: 1rem;
    margin-bottom: var(--spacing-lg);
}

.no-results {
    text-align: center;
    padding: var(--spacing-xxl) 0;
}

.no-results-icon {
    font-size: 5rem;
    margin-bottom: var(--spacing-md);
}

.no-results-text {
    color: var(--text-secondary);
    font-size: 1.25rem;
}
</style>

<!-- Search Header -->
<header class="search-header">
    <div class="container">
        <h1 style="text-align: center; margin-bottom: var(--spacing-lg);">
            🔍 Buscar no 2 Nerds
        </h1>
        
        <form method="GET" action="<?= url('busca') ?>" class="search-form">
            <div class="search-input-group">
                <input 
                    type="text" 
                    name="q" 
                    class="search-input" 
                    placeholder="Digite o que você procura..."
                    value="<?= clean($query) ?>"
                    autofocus
                    required>
                <button type="submit" class="search-button">Buscar</button>
            </div>
        </form>
    </div>
</header>

<!-- Search Results -->
<section class="section">
    <div class="container">
        <?php if ($query): ?>
            
            <?php if (!empty($results)): ?>
                <p class="search-results-count">
                    Encontrados <?= count($results) ?> resultado(s) para "<?= clean($query) ?>"
                </p>
                
                <div class="cards-grid">
                    <?php foreach ($results as $post): ?>
                    <article class="card">
                        <a href="<?= post_url($post['slug']) ?>" class="card-image">
                            <img src="<?= asset('images/' . ($post['thumbnail'] ?: 'default-thumb.jpg')) ?>" 
                                 alt="<?= clean($post['title']) ?>"
                                 loading="lazy">
                            <span class="card-category" style="background: <?= $post['category_color'] ?>">
                                <?= clean($post['category_name']) ?>
                            </span>
                            <div class="card-badge">
                                <?= confidence_badge($post['confidence_level']) ?>
                            </div>
                        </a>
                        
                        <div class="card-content">
                            <h3 class="card-title">
                                <a href="<?= post_url($post['slug']) ?>">
                                    <?= clean($post['title']) ?>
                                </a>
                            </h3>
                            
                            <p class="card-excerpt">
                                <?= clean($post['tldr']) ?>
                            </p>
                            
                            <div class="card-meta">
                                <?php 
                                $authorAvatar = $post['author_avatar'] ?? ['leandro.png', 'marcelo.png'][rand(0, 1)];
                                $authorName = $post['author_name'] ?? 'Equipe';
                                ?>
                                <div class="card-author">
                                    <img src="<?= asset('images/' . $authorAvatar) ?>" 
                                         alt="<?= clean($authorName) ?>" 
                                         class="card-author-avatar"
                                         title="<?= clean($authorName) ?>">
                                    <span><?= clean($authorName) ?></span>
                                </div>
                                <div class="card-stats">
                                    <span>⏰ <?= time_ago($post['published_at']) ?></span>
                                    <span>👁️ <?= number_format($post['views_count']) ?></span>
                                </div>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                
            <?php else: ?>
                <div class="no-results">
                    <div class="no-results-icon">🤷</div>
                    <p class="no-results-text">
                        Nenhum resultado encontrado para "<?= clean($query) ?>"
                    </p>
                    <p style="color: var(--text-muted); margin-top: var(--spacing-sm);">
                        Tente usar outras palavras-chave ou termos mais genéricos
                    </p>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="no-results">
                <div class="no-results-icon">🔍</div>
                <p class="no-results-text">
                    Digite algo para buscar
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
