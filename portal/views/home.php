<?php
/**
 * Home Page - Layout de Portal Profissional
 */

$pageTitle = '2 Nerds - Portal Pop Culture';
$pageDescription = 'As últimas notícias de filmes, games, animes e HQs. Informação verificada e confiável.';
$currentPage = 'home';

// Get all posts
$allPosts = getPosts(50); // Get more posts for different sections

// Featured posts (first 5)
$featuredMain = $allPosts[0] ?? null;
$featuredSecondary = array_slice($allPosts, 1, 3);

// Grid posts (next 6)
$gridPosts = array_slice($allPosts, 4, 6);

// Trending posts (by views)
$trendingPosts = array_slice($allPosts, 0, 5);

// Get categories for sidebar
$categoriesWithStats = get_categories_with_stats();

// Category blocks (3 posts each)
$categoryBlocks = [];
foreach ($categoriesWithStats as $cat) {
    $posts = getPostsByCategory($cat['id'], 3, 0);
    if (!empty($posts)) {
        $categoryBlocks[$cat['slug']] = [
            'category' => $cat,
            'posts' => $posts
        ];
    }
}

include __DIR__ . '/header.php';
?>

<!-- Hero Compacto -->
<section class="hero-compact">
    <div class="container">
        <div class="hero-content-simple">
            <h1>As últimas notícias de <span class="hero-highlight">cultura pop</span></h1>
            <p>Cobertura completa de filmes, games, animes e HQs. Informação verificada por quem entende do assunto.</p>
        </div>
    </div>
</section>

<!-- Layout Principal: Grid + Sidebar -->
<section class="portal-main-layout">
    <div class="container">
        <div class="portal-grid">
            
            <!-- ÁREA DE CONTEÚDO PRINCIPAL -->
            <div class="main-content-area">
                
                <!-- Destaque Principal -->
                <?php if ($featuredMain): ?>
                <div class="featured-section">
                    <!-- Featured Main -->
                    <article class="featured-main">
                        <img src="<?= asset('images/' . ($featuredMain['thumbnail'] ?: 'default-thumb.jpg')) ?>" 
                             alt="<?= clean($featuredMain['title']) ?>" 
                             class="featured-main-image"
                             loading="eager">
                        <div class="featured-main-content">
                            <span class="featured-main-category" style="background: <?= $featuredMain['category_color'] ?? '#f1c40f' ?>">
                                <?= clean($featuredMain['category_name']) ?>
                            </span>
                            <h2 class="featured-main-title">
                                <a href="<?= post_url($featuredMain['slug']) ?>">
                                    <?= clean($featuredMain['title']) ?>
                                </a>
                            </h2>
                            <p class="featured-main-summary">
                                <?= clean($featuredMain['summary'] ?? $featuredMain['tldr'] ?? '') ?>
                            </p>
                            <div class="featured-main-meta">
                                <?php 
                                $authorAvatar = $featuredMain['author_avatar'] ?? 'leandro.png';
                                $authorName = $featuredMain['author_name'] ?? 'Equipe';
                                ?>
                                <img src="<?= asset('images/' . $authorAvatar) ?>" 
                                     alt="<?= clean($authorName) ?>" 
                                     style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid #f1c40f;">
                                <span><?= clean($authorName) ?></span>
                                <span>•</span>
                                <span><?= time_ago($featuredMain['published_at']) ?></span>
                                <span>•</span>
                                <span>👁️ <?= number_format($featuredMain['views_count']) ?></span>
                            </div>
                        </div>
                    </article>
                    
                    <!-- Featured Secondary -->
                    <div class="featured-secondary">
                        <?php foreach ($featuredSecondary as $post): ?>
                        <article class="featured-secondary-item">
                            <a href="<?= post_url($post['slug']) ?>">
                                <img src="<?= asset('images/' . ($post['thumbnail'] ?: 'default-thumb.jpg')) ?>" 
                                     alt="<?= clean($post['title']) ?>" 
                                     class="featured-secondary-image"
                                     loading="lazy">
                                <div class="featured-secondary-content">
                                    <div class="featured-secondary-category">
                                        <?= clean($post['category_name']) ?>
                                    </div>
                                    <h3 class="featured-secondary-title">
                                        <?= clean($post['title']) ?>
                                    </h3>
                                    <div class="featured-secondary-meta">
                                        <?= time_ago($post['published_at']) ?> • <?= number_format($post['views_count']) ?> views
                                    </div>
                                </div>
                            </a>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Grid de Notícias (3 colunas) -->
                <?php if (!empty($gridPosts)): ?>
                <div class="news-grid-3col">
                    <?php foreach ($gridPosts as $post): ?>
                    <article class="news-card-compact">
                        <img src="<?= asset('images/' . ($post['thumbnail'] ?: 'default-thumb.jpg')) ?>" 
                             alt="<?= clean($post['title']) ?>" 
                             class="news-card-compact-image"
                             loading="lazy">
                        <div class="news-card-compact-content">
                            <div class="news-card-compact-category" style="color: <?= $post['category_color'] ?? '#f1c40f' ?>">
                                <?= clean($post['category_name']) ?>
                            </div>
                            <h3 class="news-card-compact-title">
                                <a href="<?= post_url($post['slug']) ?>">
                                    <?= clean($post['title']) ?>
                                </a>
                            </h3>
                            <div class="news-card-compact-meta">
                                <?php 
                                $authorAvatar = $post['author_avatar'] ?? 'leandro.png';
                                $authorName = $post['author_name'] ?? 'Equipe';
                                ?>
                                <img src="<?= asset('images/' . $authorAvatar) ?>" 
                                     alt="<?= clean($authorName) ?>" 
                                     class="author-avatar">
                                <span><?= clean($authorName) ?></span>
                                <span>•</span>
                                <span><?= time_ago($post['published_at']) ?></span>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <!-- Blocos por Categoria -->
                <?php foreach ($categoryBlocks as $slug => $block): ?>
                <div class="category-block">
                    <div class="category-block-header">
                        <h2 class="category-block-title" style="color: <?= $block['category']['color'] ?>">
                            <?= get_category_emoji($slug) ?> <?= clean($block['category']['name']) ?>
                        </h2>
                        <a href="<?= category_url($slug) ?>" class="category-block-link">
                            Ver todas →
                        </a>
                    </div>
                    <div class="news-grid-3col">
                        <?php foreach ($block['posts'] as $post): ?>
                        <article class="news-card-compact">
                            <img src="<?= asset('images/' . ($post['thumbnail'] ?: 'default-thumb.jpg')) ?>" 
                                 alt="<?= clean($post['title']) ?>" 
                                 class="news-card-compact-image"
                                 loading="lazy">
                            <div class="news-card-compact-content">
                                <h3 class="news-card-compact-title">
                                    <a href="<?= post_url($post['slug']) ?>">
                                        <?= clean($post['title']) ?>
                                    </a>
                                </h3>
                                <div class="news-card-compact-meta">
                                    <?php 
                                    $authorAvatar = $post['author_avatar'] ?? 'leandro.png';
                                    $authorName = $post['author_name'] ?? 'Equipe';
                                    ?>
                                    <img src="<?= asset('images/' . $authorAvatar) ?>" 
                                         alt="<?= clean($authorName) ?>" 
                                         class="author-avatar">
                                    <span><?= clean($authorName) ?></span>
                                    <span>•</span>
                                    <span><?= time_ago($post['published_at']) ?></span>
                                </div>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
            </div>
            
            <!-- SIDEBAR -->
            <aside class="sidebar">
                
                <!-- Trending Widget -->
                <div class="sidebar-widget">
                    <h3 class="sidebar-widget-title">🔥 Em Alta</h3>
                    <div class="trending-list">
                        <?php foreach (array_slice($trendingPosts, 0, 5) as $index => $post): ?>
                        <a href="<?= post_url($post['slug']) ?>" class="trending-item">
                            <div class="trending-number"><?= $index + 1 ?></div>
                            <div class="trending-content">
                                <div class="trending-content-title">
                                    <?= clean($post['title']) ?>
                                </div>
                                <div class="trending-content-meta">
                                    <?= clean($post['category_name']) ?> • <?= time_ago($post['published_at']) ?>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Categories Widget -->
                <div class="sidebar-widget">
                    <h3 class="sidebar-widget-title">📂 Categorias</h3>
                    <div class="categories-widget-list">
                        <?php foreach ($categoriesWithStats as $cat): ?>
                        <a href="<?= category_url($cat['slug']) ?>" 
                           class="category-widget-item" 
                           style="border-left-color: <?= $cat['color'] ?>">
                            <div class="category-widget-name">
                                <span><?= get_category_emoji($cat['slug']) ?></span>
                                <span><?= clean($cat['name']) ?></span>
                            </div>
                            <div class="category-widget-count">
                                <?= $cat['post_count'] ?>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
            </aside>
            
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
