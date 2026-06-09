<?php
$title = $title ?? APP_NAME;
$user = App\Core\Auth::user();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
</head>
<body>
    <aside class="sidebar">
        <a class="brand" href="<?= url('/dashboard') ?>">
            <span class="brand-mark">LT</span>
            <span><?= APP_NAME ?></span>
        </a>
        <nav class="nav">
            <?php if ($user && $user['role'] === 'responsable'): ?>
                <a href="<?= url('/dashboard') ?>">Tableau de bord</a>
                <a href="<?= url('/responsable/livraisons') ?>">Livraisons</a>
                <a href="<?= url('/responsable/clients') ?>">Clients</a>
                <a href="<?= url('/responsable/livreurs') ?>">Livreurs</a>
            <?php elseif ($user && $user['role'] === 'livreur'): ?>
                <a href="<?= url('/livreur/livraisons') ?>">Mes livraisons</a>
            <?php elseif ($user && $user['role'] === 'client'): ?>
                <a href="<?= url('/client/livraisons') ?>">Mes colis</a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-user">
            <strong><?= e($user['username'] ?? '') ?></strong>
            <span><?= e($user['role'] ?? '') ?></span>
            <a href="<?= url('/logout') ?>">Deconnexion</a>
        </div>
    </aside>
    <main class="page">
        <header class="page-header">
            <div>
                <p class="eyebrow">Suivi logistique</p>
                <h1><?= e($title) ?></h1>
            </div>
        </header>
        <?php if ($message = flash('success')): ?>
            <div class="alert success"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
            <div class="alert error"><?= e($message) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="<?= url('/assets/js/app.js') ?>"></script>
</body>
</html>
