<?php
$pageTitle = '404 - Página não encontrada - 2 Nerds';
$pageDescription = 'A página que você procura não foi encontrada.';
include __DIR__ . '/header.php';
?>

<style>
.error-page {
    min-height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: var(--spacing-xxl) var(--container-padding);
}

.error-content {
    max-width: 600px;
}

.error-code {
    font-size: 8rem;
    font-weight: 900;
    color: var(--color-red);
    line-height: 1;
    margin-bottom: var(--spacing-md);
    text-shadow: 4px 4px 0 var(--color-yellow);
}

.error-title {
    font-size: 2rem;
    margin-bottom: var(--spacing-md);
}

.error-message {
    color: var(--text-secondary);
    font-size: 1.125rem;
    margin-bottom: var(--spacing-xl);
}

.error-actions {
    display: flex;
    gap: var(--spacing-md);
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .error-code {
        font-size: 5rem;
    }
    .error-title {
        font-size: 1.5rem;
    }
}
</style>

<div class="error-page">
    <div class="error-content">
        <div class="error-code">404</div>
        <h1 class="error-title">Página não encontrada</h1>
        <p class="error-message">
            Ops! Parece que você se perdeu no multiverso. 
            A página que você procura não existe ou foi movida.
        </p>
        <div class="error-actions">
            <a href="<?= url() ?>" class="btn btn-primary">
                🏠 Voltar para Home
            </a>
            <a href="<?= url('busca') ?>" class="btn btn-outline">
                🔍 Fazer uma busca
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
