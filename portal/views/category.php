<?php
/**
 * Category Page
 */

$categorySlug = $_GET['category'] ?? '';

// Get category info
$category = db()->fetchOne(
    "SELECT * FROM categories WHERE slug = :slug AND enabled = 1",
    ['slug' => $categorySlug]
);

if (!$category) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

// Pagination
$page = max(1, $_GET['page'] ?? 1);

// Get posts
$posts = get_posts_by_category($categorySlug, $page);

// Get total for pagination
$total = db()->fetchOne(
    "SELECT COUNT(*) as count FROM posts WHERE category_id = :id AND status = 'published'",
    ['id' => $category['id']]
)['count'];

$pagination = paginate($total, POSTS_PER_PAGE, $page);

// Meta
$pageTitle = clean($category['name']) . ' - 2 Nerds';
$pageDescription = clean($category['description']) ?: 'Últimas notícias de ' . clean($category['name']);
$currentCategory = $categorySlug;

include __DIR__ . '/header.php';
?>

<style>
.category-header {
    background: var(--bg-secondary);
    padding: var(--spacing-xl) 0;
    margin-bottom: var(--spacing-xl);
    border-bottom: 3px solid <?= $category['color'] ?>;
}

.category-title {
    font-size: 2.5rem;
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    margin-bottom: var(--spacing-sm);
}

.category-description {
    color: var(--text-secondary);
    font-size: 1.125rem;
}

.category-stats {
    display: flex;
    gap: var(--spacing-lg);
    margin-top: var(--spacing-md);
    color: var(--text-muted);
    font-size: 0.875rem;
}

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: var(--spacing-sm);
    margin-top: var(--spacing-xl);
    padding: var(--spacing-lg) 0;
}

.pagination a,
.pagination span {
    padding: 0.5rem 1rem;
    background: var(--bg-card);
    border-radius: var(--radius-md);
    color: var(--text-primary);
    font-weight: 600;
}

.pagination a:hover {
    background: var(--bg-card-hover);
    color: var(--color-yellow);
}

.pagination .current {
    background: var(--color-red);
    color: white;
}

.pagination .disabled {
    opacity: 0.5;
    pointer-events: none;
}

@media (max-width: 768px) {
    .category-title {
        font-size: 1.75rem;
    }
}
</style>

<!-- Category Header -->
<header class="category-header">
    <div class="container">
        <h1 class="category-title">
            <?= $category['icon'] ?> <?= clean($category['name']) ?>
        </h1>
        
        <?php if ($category['description']): ?>
        <p class="category-description">
            <?= clean($category['description']) ?>
        </p>
        <?php endif; ?>
        
        <div class="category-stats">
            <span>📰 <?= number_format($total) ?> posts</span>
            <span>📄 Página <?= $pagination['current_page'] ?> de <?= $pagination['total_pages'] ?></span>
        </div>
    </div>
</header>

<!-- Posts Grid -->
<section class="section">
    <div class="container">
        <?php if (empty($posts)): ?>
            <div class="text-center" style="padding: var(--spacing-xxl) 0;">
                <h3 style="color: var(--text-secondary);">
                    Nenhum post encontrado nesta categoria.
                </h3>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($posts as $post): ?>
                <article class="card">
                    <a href="<?= post_url($post['slug']) ?>" class="card-image">
                        <img src="<?= asset('images/' . ($post['thumbnail'] ?: 'default-thumb.jpg')) ?>" 
                             alt="<?= clean($post['title']) ?>"
                             loading="lazy">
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
            
            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
            <nav class="pagination">
                <?php if ($page > 1): ?>
                    <a href="<?= category_url($categorySlug) ?>?page=<?= $page - 1 ?>">
                        ← Anterior
                    </a>
                <?php else: ?>
                    <span class="disabled">← Anterior</span>
                <?php endif; ?>
                
                <span class="current">
                    Página <?= $page ?> de <?= $pagination['total_pages'] ?>
                </span>
                
                <?php if ($page < $pagination['total_pages']): ?>
                    <a href="<?= category_url($categorySlug) ?>?page=<?= $page + 1 ?>">
                        Próxima →
                    </a>
                <?php else: ?>
                    <span class="disabled">Próxima →</span>
                <?php endif; ?>
            </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
