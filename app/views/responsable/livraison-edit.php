<section class="panel narrow">
    <form class="form-grid" method="post" action="<?= url('/responsable/livraisons/' . $livraison['id'] . '/edit') ?>">
        <h2><?= e($livraison['numero_suivi']) ?></h2>
        <label>Client
            <select name="client_id" required>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= (int) $client['id'] ?>" <?= (int) $livraison['client_id'] === (int) $client['id'] ? 'selected' : '' ?>><?= e($client['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Livreur
            <select name="livreur_id" required>
                <?php foreach ($livreurs as $livreur): ?>
                    <option value="<?= (int) $livreur['id'] ?>" <?= (int) $livraison['livreur_id'] === (int) $livreur['id'] ? 'selected' : '' ?>><?= e($livreur['nom']) ?> - <?= e($livreur['zone']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Statut
            <select name="statut" required>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= e($status) ?>" <?= $livraison['statut'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Date envoi <input type="date" name="date_envoi" value="<?= e($livraison['date_envoi']) ?>" required></label>
        <label>Date livraison prevue <input type="date" name="date_livraison" value="<?= e($livraison['date_livraison']) ?>"></label>
        <label>Description colis <textarea name="colis_desc" required><?= e($livraison['colis_desc']) ?></textarea></label>
        <div class="actions">
            <button class="btn primary" type="submit">Enregistrer</button>
            <a class="btn" href="<?= url('/responsable/livraisons/' . $livraison['id']) ?>">Annuler</a>
        </div>
    </form>
</section>
