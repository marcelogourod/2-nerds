<?php
/**
 * Página Sobre - Quem Somos
 */

$pageTitle = 'Sobre o 2 Nerds - Portal Pop Culture';
$pageDescription = 'Conheça o 2 Nerds, seu portal de cultura pop com notícias verificadas de filmes, games, animes e HQs.';
$currentPage = 'about';

include __DIR__ . '/header.php';
?>

<!-- Página Sobre -->
<section class="about-hero">
    <div class="container">
        <div class="about-content">
            <div class="about-mascots">
                <img src="<?= asset('images/mascotes.png') ?>" alt="Os 2 Nerds" class="mascots-large">
            </div>
            
            <div class="about-text">
                <h1>Bem-vindo aos <span class="highlight-yellow">2 Nerds</span>!</h1>
                <p class="about-lead">
                    Somos dois apaixonados por cultura pop que decidiram criar um portal de notícias 
                    diferente: sem clickbait, sem rumores infundados, apenas informação verificada 
                    e de qualidade.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="about-mission">
    <div class="container">
        <div class="mission-grid">
            <div class="mission-item">
                <div class="mission-icon">✓</div>
                <h3>Informação Verificada</h3>
                <p>Todas as notícias passam por checagem rigorosa. Nada de fake news ou rumores sem fonte.</p>
            </div>
            
            <div class="mission-item">
                <div class="mission-icon">⚡</div>
                <h3>Sempre Atualizado</h3>
                <p>Atualizações diárias com as últimas novidades do mundo da cultura pop.</p>
            </div>
            
            <div class="mission-item">
                <div class="mission-icon">❤️</div>
                <h3>Feito por Nerds</h3>
                <p>Criado por quem realmente entende e ama filmes, games, animes e HQs.</p>
            </div>
        </div>
    </div>
</section>

<section class="about-coverage">
    <div class="container">
        <h2 class="section-title">O que cobrimos</h2>
        
        <div class="coverage-grid">
            <div class="coverage-item">
                <div class="coverage-icon">🎬</div>
                <h3>Filmes</h3>
                <p>Blockbusters, indies, animações e tudo sobre cinema.</p>
            </div>
            
            <div class="coverage-item">
                <div class="coverage-icon">🎮</div>
                <h3>Games</h3>
                <p>Lançamentos, reviews, e-sports e indústria de jogos.</p>
            </div>
            
            <div class="coverage-item">
                <div class="coverage-icon">⚡</div>
                <h3>Animes</h3>
                <p>Novos episódios, temporadas e tudo sobre animês.</p>
            </div>
            
            <div class="coverage-item">
                <div class="coverage-icon">💥</div>
                <h3>HQs</h3>
                <p>Quadrinhos, graphic novels, Marvel, DC e muito mais.</p>
            </div>
        </div>
    </div>
</section>

<section class="about-stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-number"><?= count_posts() ?>+</div>
                <div class="stat-label">Notícias Publicadas</div>
            </div>
            
            <div class="stat-box">
                <div class="stat-number">95%</div>
                <div class="stat-label">Verificadas</div>
            </div>
            
            <div class="stat-box">
                <div class="stat-number">10K+</div>
                <div class="stat-label">Leitores Mensais</div>
            </div>
            
            <div class="stat-box">
                <div class="stat-number">4</div>
                <div class="stat-label">Categorias</div>
            </div>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container">
        <div class="cta-box">
            <h2>Fique por dentro das últimas notícias</h2>
            <p>Visite nossa home para conferir as novidades mais recentes da cultura pop.</p>
            <a href="<?= url() ?>" class="btn-primary">Ver Notícias</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
