<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= clean($pageDescription ?? '2 Nerds - Portal de cultura pop: filmes, games, animes e HQs') ?>">
    <title><?= clean($pageTitle ?? '2 Nerds - Portal Pop Culture') ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= url('favicon.png') ?>">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?= url('portal/public/css/style.css') ?>">
    <link rel="stylesheet" href="<?= url('portal/public/css/portal-layout.css') ?>">
    <link rel="stylesheet" href="<?= url('portal/public/css/sidebar-layout.css') ?>">
    <?php if (($currentPage ?? '') === 'about'): ?>
    <link rel="stylesheet" href="<?= url('portal/public/css/about.css') ?>">
    <?php endif; ?>
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= clean($pageTitle ?? '2 Nerds') ?>">
    <meta property="og:description" content="<?= clean($pageDescription ?? 'Portal de cultura pop') ?>">
    <meta property="og:image" content="<?= clean($pageImage ?? url('logo.png')) ?>">
    <meta property="og:type" content="<?= $pageType ?? 'website' ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= clean($pageTitle ?? '2 Nerds') ?>">
    <meta name="twitter:description" content="<?= clean($pageDescription ?? 'Portal de cultura pop') ?>">
    <meta name="twitter:image" content="<?= clean($pageImage ?? url('logo.png')) ?>">
</head>
<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <main class="page-content">
