<!-- Sidebar Navigation -->
<aside class="main-sidebar" id="mainSidebar">
    <div class="sidebar-header">
        <a href="<?= url() ?>" class="sidebar-logo">
            <img src="<?= url('logo.png') ?>" alt="2 Nerds Logo">
        </a>
    </div>
    
    <nav class="sidebar-nav">
        <a href="<?= url() ?>" class="sidebar-nav-link <?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>">
            <span class="nav-icon">▪</span>
            <span>Home</span>
        </a>
        
        <?php
        $categoriesWithStats = get_categories_with_stats();
        foreach ($categoriesWithStats as $cat):
        ?>
        <a href="<?= category_url($cat['slug']) ?>" 
           class="sidebar-nav-link <?= ($currentCategory ?? '') === $cat['slug'] ? 'active' : '' ?>">
            <span class="nav-icon">▪</span>
            <span class="nav-label"><?= clean($cat['name']) ?></span>
            <span class="nav-count"><?= $cat['post_count'] ?></span>
        </a>
        <?php endforeach; ?>
        
        <div class="sidebar-divider"></div>
        
        <a href="<?= url('busca') ?>" class="sidebar-nav-link">
            <span class="nav-icon">▪</span>
            <span class="nav-label">Buscar</span>
        </a>
        
        <a href="<?= url('sobre') ?>" class="sidebar-nav-link <?= ($currentPage ?? '') === 'about' ? 'active' : '' ?>">
            <span class="nav-icon">▪</span>
            <span class="nav-label">Sobre</span>
        </a>
    </nav>
    
    <div class="sidebar-divider"></div>

    <div class="sidebar-social">
        <h4 class="sidebar-widget-title">REDES SOCIAIS</h4>
        <div class="social-links">
            <a href="https://instagram.com/2nerds" target="_blank" rel="noopener" class="social-link">📷</a>
            <a href="https://youtube.com/@2nerds" target="_blank" rel="noopener" class="social-link">▶️</a>
            <a href="https://twitter.com/2nerds" target="_blank" rel="noopener" class="social-link">🐦</a>
            <a href="https://discord.gg/2nerds" target="_blank" rel="noopener" class="social-link">💬</a>
        </div>
    </div>

    <div class="sidebar-footer">
        <p>&copy; <?= date('Y') ?> 2 Nerds</p>
        <p>Cultura Pop</p>
    </div>
</aside>

<!-- Mobile Toggle -->
<button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
    ☰
</button>

<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
// Toggle sidebar no mobile
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    const sidebar = document.getElementById('mainSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar?.classList.toggle('active');
    overlay?.classList.toggle('active');
});

document.getElementById('sidebarOverlay')?.addEventListener('click', function() {
    const sidebar = document.getElementById('mainSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar?.classList.remove('active');
    overlay?.classList.remove('active');
});
</script>
