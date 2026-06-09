<section class="details-grid">
    <article class="panel">
        <h2><?= e($livraison['numero_suivi']) ?></h2>
        <p><span class="badge <?= e($livraison['statut']) ?>"><?= e(status_label($livraison['statut'])) ?></span></p>
        <p><strong>Client:</strong> <?= e($livraison['client_nom']) ?>, <?= e($livraison['client_adresse']) ?></p>
        <p><strong>Telephone:</strong> <?= e($livraison['client_telephone']) ?></p>
        <p><strong>Colis:</strong> <?= e($livraison['colis_desc']) ?></p>
        <form class="form-grid" method="post" action="<?= url('/livreur/livraisons/' . $livraison['id'] . '/etapes') ?>">
            <h2>Ajouter une etape</h2>
            <label>Statut
                <select name="statut" required>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= e($status) ?>" <?= $livraison['statut'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Localisation <input name="localisation" required placeholder="Libreville, Owendo, Akanda..."></label>
            <label>Commentaire <textarea name="commentaire"></textarea></label>
            <button class="btn primary" type="submit">Mettre a jour</button>
        </form>
    </article>
    <article class="panel">
        <h2>Historique</h2>
        <?php require __DIR__ . '/../partials/timeline.php'; ?>
    </article>
</section>
