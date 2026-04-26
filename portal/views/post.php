<?php
/**
 * Single Post Page
 */

$slug = $_GET['slug'] ?? '';
$post = get_post($slug);

if (!$post) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

// Increment views
increment_views($post['id']);

// Get tags
$tags = get_post_tags($post['id']);

// Parse JSON fields
$sources = json_decode($post['sources_json'] ?? '[]', true) ?: [];

// Meta tags
$pageTitle = clean($post['title']) . ' - 2 Nerds';
$pageDescription = clean($post['tldr']);
$pageImage = asset('images/' . ($post['thumbnail'] ?: 'default-thumb.jpg'));
$pageType = 'article';
$currentCategory = $post['category_slug'];

include __DIR__ . '/header.php';
?>

<style>
.post-container {
    max-width: 800px;
    margin: 0 auto;
    padding: var(--spacing-xl) var(--container-padding);
}

.post-header {
    margin-bottom: var(--spacing-xl);
}

.post-category {
    display: inline-block;
    padding: 0.5rem 1rem;
    background: <?= $post['category_color'] ?>;
    color: white;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.875rem;
    border-radius: var(--radius-md);
    margin-bottom: var(--spacing-md);
}

.post-title {
    font-size: 2.5rem;
    line-height: 1.2;
    margin-bottom: var(--spacing-md);
}

.post-meta {
    display: flex;
    gap: var(--spacing-lg);
    flex-wrap: wrap;
    align-items: center;
    padding-bottom: var(--spacing-md);
    margin-bottom: var(--spacing-md);
    border-bottom: 2px solid var(--color-gray-800);
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.post-author {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
}

.post-author-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid var(--color-yellow);
    object-fit: cover;
}

.post-author-name {
    color: var(--text-primary);
    font-weight: 600;
}

.post-highlight {
    background: var(--bg-card);
    border-left: 4px solid var(--color-yellow);
    padding: var(--spacing-md);
    border-radius: var(--radius-md);
    margin-bottom: var(--spacing-xl);
}

.post-highlight h3 {
    color: var(--color-yellow);
    font-size: 1.125rem;
    margin-bottom: var(--spacing-sm);
}

.post-highlight p {
    font-size: 1rem;
    line-height: 1.6;
}

.post-image {
    width: 100%;
    height: auto;
    border-radius: var(--radius-lg);
    margin-bottom: var(--spacing-xl);
}

.post-content {
    font-size: 1.125rem;
    line-height: 1.8;
    color: var(--text-primary);
}

.post-content h3 {
    margin-top: var(--spacing-xl);
    margin-bottom: var(--spacing-md);
    color: var(--color-yellow);
}

.post-content ul {
    margin-left: var(--spacing-lg);
    margin-bottom: var(--spacing-md);
}

.post-content li {
    margin-bottom: var(--spacing-xs);
}

.post-sources {
    background: var(--bg-card);
    padding: var(--spacing-md);
    border-radius: var(--radius-md);
    margin-top: var(--spacing-xl);
}

.post-sources h3 {
    color: var(--color-yellow);
    font-size: 1.125rem;
    margin-bottom: var(--spacing-sm);
}

.post-sources ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.post-sources li {
    margin-bottom: var(--spacing-xs);
}

.post-sources a {
    color: var(--text-secondary);
    word-break: break-word;
}

.post-sources a:hover {
    color: var(--color-yellow);
}

.post-tags {
    display: flex;
    gap: var(--spacing-xs);
    flex-wrap: wrap;
    margin-top: var(--spacing-xl);
}

.tag {
    padding: 0.25rem 0.75rem;
    background: var(--color-gray-800);
    color: var(--text-secondary);
    font-size: 0.875rem;
    border-radius: var(--radius-sm);
}

.post-media {
    margin-top: var(--spacing-xl);
    display: flex;
    gap: var(--spacing-md);
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .post-title {
        font-size: 1.75rem;
    }
    .post-content {
        font-size: 1rem;
    }
}
</style>

<article class="post-container">
    <!-- Header -->
    <header class="post-header">
        <a href="<?= category_url($post['category_slug']) ?>" class="post-category">
            <?= clean($post['category_name']) ?>
        </a>
        
        <h1 class="post-title">
            <?= clean($post['title']) ?>
        </h1>
        
        <div class="post-meta">
            <?php 
            // Exibir autor (ou aleatório se não houver)
            $authorAvatar = $post['author_avatar'] ?? ['leandro.png', 'marcelo.png'][rand(0, 1)];
            $authorName = $post['author_name'] ?? 'Equipe 2 Nerds';
            ?>
            <div class="post-author">
                <img src="<?= asset('images/' . $authorAvatar) ?>" 
                     alt="<?= clean($authorName) ?>" 
                     class="post-author-avatar">
                <span class="post-author-name">Por <?= clean($authorName) ?></span>
            </div>
            <span>⏰ <?= format_date($post['published_at'], 'd/m/Y H:i') ?></span>
            <span>👁️ <?= number_format($post['views_count']) ?> visualizações</span>
            <?= confidence_badge($post['confidence_level']) ?>
        </div>
    </header>
    
    <!-- TL;DR -->
    <div class="post-highlight">
        <h3>📌 TL;DR (resumo rápido)</h3>
        <p><?= clean($post['tldr']) ?></p>
    </div>
    
    <!-- Por que isso importa -->
    <?php if ($post['why_matters']): ?>
    <div class="post-highlight">
        <h3>💡 Por que isso importa</h3>
        <p><?= nl2br(clean($post['why_matters'])) ?></p>
    </div>
    <?php endif; ?>
    
    <!-- Imagem principal -->
    <img src="<?= $post['thumbnail'] ? asset('images/' . $post['thumbnail']) : asset('images/banner.jpg') ?>" 
         alt="<?= clean($post['title']) ?>" 
         class="post-image"
         loading="eager">
    
    <!-- Conteúdo -->
    <div class="post-content">
        <?php if ($post['what_happened']): ?>
        <h3>📰 O que aconteceu</h3>
        <?= nl2br(clean($post['what_happened'])) ?>
        <?php endif; ?>
        
        <?php if ($post['confirmed_details']): ?>
        <h3>✅ Detalhes confirmados</h3>
        <?= nl2br(clean($post['confirmed_details'])) ?>
        <?php endif; ?>
        
        <?php if ($post['context_info']): ?>
        <h3>📚 Contexto</h3>
        <?= nl2br(clean($post['context_info'])) ?>
        <?php endif; ?>
        
        <?php if ($post['what_next']): ?>
        <h3>🔮 O que esperar agora</h3>
        <?= nl2br(clean($post['what_next'])) ?>
        <?php endif; ?>
    </div>
    
    <!-- Mídia Social -->
    <?php if ($post['youtube_short_id'] || $post['instagram_post_id']): ?>
    <div class="post-media">
        <?php if ($post['youtube_short_id']): ?>
        <a href="https://youtube.com/shorts/<?= clean($post['youtube_short_id']) ?>" 
           target="_blank" 
           rel="noopener"
           class="btn btn-primary">
            ▶️ Ver Short no YouTube
        </a>
        <?php endif; ?>
        
        <?php if ($post['instagram_post_id']): ?>
        <a href="https://instagram.com/p/<?= clean($post['instagram_post_id']) ?>" 
           target="_blank" 
           rel="noopener"
           class="btn btn-secondary">
            📷 Ver no Instagram
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <!-- Fontes -->
    <?php if (!empty($sources)): ?>
    <div class="post-sources">
        <h3>📎 Fontes</h3>
        <ul>
            <?php foreach ($sources as $source): ?>
            <li>
                <a href="<?= sanitize_url($source['url'] ?? '#') ?>" 
                   target="_blank" 
                   rel="noopener nofollow">
                    <?= clean($source['name'] ?? $source['url']) ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <!-- Tags -->
    <?php if (!empty($tags)): ?>
    <div class="post-tags">
        <?php foreach ($tags as $tag): ?>
        <span class="tag">#<?= clean($tag['name']) ?></span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</article>

<?php include __DIR__ . '/footer.php'; ?>
