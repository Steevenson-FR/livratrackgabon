<section class="details-grid" data-poll-status="<?= url('/api/livraisons/' . $livraison['id'] . '/status') ?>">
    <article class="panel">
        <h2><?= e($livraison['numero_suivi']) ?></h2>
        <p><span id="current-status" class="badge <?= e($livraison['statut']) ?>"><?= e(status_label($livraison['statut'])) ?></span></p>
        <p><strong>Livreur:</strong> <?= e($livraison['livreur_nom']) ?></p>
        <p><strong>Zone:</strong> <?= e($livraison['livreur_zone']) ?></p>
        <p><strong>Colis:</strong> <?= e($livraison['colis_desc']) ?></p>
        <p class="muted">Cette page se met a jour automatiquement.</p>
    </article>
    <article class="panel">
        <h2>Historique en temps reel</h2>
        <?php require __DIR__ . '/../partials/timeline.php'; ?>
    </article>
</section>
