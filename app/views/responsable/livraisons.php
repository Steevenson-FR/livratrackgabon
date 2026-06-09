<section class="panel">
    <form class="filters" method="get" action="<?= url('/responsable/livraisons') ?>">
        <input name="q" placeholder="Numéro, client ou livreur" value="<?= e($filters['q']) ?>">
        <select name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($statuses as $status): ?>
                <option value="<?= e($status) ?>" <?= $filters['statut'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="zone">
            <option value="">Toutes les zones</option>
            <?php foreach ($zones as $zone): ?>
                <option value="<?= e($zone['zone']) ?>" <?= $filters['zone'] === $zone['zone'] ? 'selected' : '' ?>><?= e($zone['zone']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="livreur_id">
            <option value="">Tous les livreurs</option>
            <?php foreach ($livreurs as $livreur): ?>
                <option value="<?= (int) $livreur['id'] ?>" <?= $filters['livreur_id'] == $livreur['id'] ? 'selected' : '' ?>><?= e($livreur['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date_from" value="<?= e($filters['date_from']) ?>" title="Date début">
        <input type="date" name="date_to" value="<?= e($filters['date_to']) ?>" title="Date fin">
        <button class="btn" type="submit">Rechercher</button>
        <?php if (array_filter($filters)): ?>
            <a class="btn" href="<?= url('/responsable/livraisons') ?>">Réinitialiser</a>
        <?php endif; ?>
    </form>
    <div class="export-bar">
        <?php
            $qs = http_build_query(array_filter([
                'q'          => $filters['q'],
                'statut'     => $filters['statut'],
                'zone'       => $filters['zone'],
                'livreur_id' => $filters['livreur_id'],
                'date_from'  => $filters['date_from'],
                'date_to'    => $filters['date_to'],
            ]));
        ?>
        <a class="btn" href="<?= url('/responsable/livraisons/export/csv?' . $qs) ?>">Exporter CSV</a>
        <a class="btn" href="<?= url('/responsable/livraisons/export/pdf?' . $qs) ?>" target="_blank">Exporter PDF</a>
    </div>
</section>

<section class="split">
    <form class="panel form-grid" method="post" action="<?= url('/responsable/livraisons') ?>">
        <h2>Nouvelle livraison</h2>
        <label>Client
            <select name="client_id" required>
                <option value="">Choisir</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= (int) $client['id'] ?>"><?= e($client['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Livreur
            <select name="livreur_id" required>
                <option value="">Choisir</option>
                <?php foreach ($livreurs as $livreur): ?>
                    <option value="<?= (int) $livreur['id'] ?>"><?= e($livreur['nom']) ?> — <?= e($livreur['zone']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Date envoi <input type="date" name="date_envoi" required></label>
        <label>Date livraison prévue <input type="date" name="date_livraison"></label>
        <label>Description colis <textarea name="colis_desc" required></textarea></label>
        <button class="btn primary" type="submit">Enregistrer</button>
    </form>

    <section class="panel">
        <h2>
            Liste des livraisons
            <?php if (!empty($paginator)): ?>
                <small class="muted" style="font-weight:400;font-size:13px;">(<?= $paginator['total'] ?> au total)</small>
            <?php endif; ?>
        </h2>
        <?php require __DIR__ . '/../partials/livraisons-table.php'; ?>
        <?php if (!empty($paginator)): ?>
            <?php
            $baseUrl = '/responsable/livraisons';
            require __DIR__ . '/../partials/paginator.php';
            ?>
        <?php endif; ?>
    </section>
</section>
