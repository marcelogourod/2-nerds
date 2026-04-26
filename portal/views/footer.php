        </main>
        
        <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- Sobre -->
                <div class="footer-section">
                    <h4>Sobre o 2 Nerds</h4>
                    <p style="color: var(--text-secondary); font-size: 0.875rem;">
                        Portal de cultura pop com as últimas notícias de filmes, games, animes e HQs. 
                        Informação verificada, sem rumores ou clickbait.
                    </p>
                </div>
                
                <!-- Categorias -->
                <div class="footer-section">
                    <h4>Categorias</h4>
                    <ul class="footer-links">
                        <?php
                        $categories = get_categories();
                        foreach ($categories as $cat):
                        ?>
                        <li>
                            <a href="<?= category_url($cat['slug']) ?>">
                                <?= clean($cat['name']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Links -->
                <div class="footer-section">
                    <h4>Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?= url() ?>">Home</a></li>
                        <li><a href="<?= url('busca') ?>">Busca</a></li>
                        <li><a href="<?= url('admin') ?>">Admin</a></li>
                    </ul>
                </div>
                
                <!-- Social -->
                <div class="footer-section">
                    <h4>Redes Sociais</h4>
                    <ul class="footer-links">
                        <li><a href="https://instagram.com/2nerds" target="_blank" rel="noopener">📷 Instagram</a></li>
                        <li><a href="https://youtube.com/@2nerds" target="_blank" rel="noopener">▶️ YouTube</a></li>
                        <li><a href="https://twitter.com/2nerds" target="_blank" rel="noopener">🐦 Twitter</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> 2 Nerds. Todos os direitos reservados.</p>
                <p style="margin-top: 0.5rem; font-size: 0.75rem;">
                    Powered by MVP 2026 - Portal Pop Culture + Agente Multicanal
                </p>
            </div>
        </div>
    </footer>
    
    </div><!-- /.page-wrapper -->
    
    <!-- Scripts -->
    <script src="<?= url('portal/public/js/main.js') ?>"></script>
</body>
</html>
