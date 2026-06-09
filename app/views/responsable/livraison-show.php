<!-- Bannière retard -->
<?php if (is_late($livraison)): ?>
<div class="alert error" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
    <span>⚠ Cette livraison est en <strong>retard</strong> — date prévue dépassée.</span>
    <form method="post" action="<?= url('/responsable/livraisons/' . $livraison['id'] . '/retard-alert') ?>" style="margin:0;">
        <button class="btn" type="submit" style="white-space:nowrap;">Alerter le client</button>
    </form>
</div>
<?php endif; ?>

<section class="details-grid">
    <!-- Colonne gauche : infos + actions -->
    <div style="display:flex;flex-direction:column;gap:16px;">
        <article class="panel">
            <div class="panel-head">
                <div>
                    <h2><?= e($livraison['numero_suivi']) ?></h2>
                    <p class="muted" style="margin:4px 0 0;"><?= e($livraison['colis_desc']) ?></p>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a class="btn" href="<?= url('/responsable/livraisons/' . $livraison['id'] . '/edit') ?>">Modifier</a>
                    <button class="btn" onclick="window.print()" type="button">Imprimer</button>
                    <button class="btn danger" type="button"
                        onclick="if(confirm('Supprimer définitivement cette livraison ?')) document.getElementById('form-delete').submit()">
                        Supprimer
                    </button>
                </div>
            </div>
            <form id="form-delete" method="post" action="<?= url('/responsable/livraisons/' . $livraison['id'] . '/delete') ?>" style="display:none;"></form>

            <p style="margin:12px 0 8px;">
                <span class="badge <?= e($livraison['statut']) ?>"><?= e(status_label($livraison['statut'])) ?></span>
                <?php if (is_late($livraison)): ?><span class="badge late">Retard</span><?php endif; ?>
            </p>
            <div class="progress" style="margin-bottom:16px;"><span style="width: <?= progress_percent($livraison['statut']) ?>%"></span></div>

            <dl class="info-list">
                <div><dt>Client</dt><dd><?= e($livraison['client_nom']) ?></dd></div>
                <div><dt>Téléphone client</dt><dd><?= e($livraison['client_telephone']) ?></dd></div>
                <div><dt>Adresse livraison</dt><dd><?= e($livraison['client_adresse']) ?></dd></div>
                <div><dt>Livreur</dt><dd><?= e($livraison['livreur_nom']) ?></dd></div>
                <div><dt>Téléphone livreur</dt><dd><?= e($livraison['livreur_telephone']) ?></dd></div>
                <div><dt>Zone</dt><dd><?= e($livraison['livreur_zone']) ?></dd></div>
                <div><dt>Date envoi</dt><dd><?= e($livraison['date_envoi']) ?></dd></div>
                <div><dt>Date prévue</dt><dd>
                    <?php if ($livraison['date_livraison']): ?>
                        <?= e($livraison['date_livraison']) ?>
                        <?php if (is_late($livraison)): ?> <span class="badge late" style="font-size:11px;">En retard</span><?php endif; ?>
                    <?php else: ?>Non définie<?php endif; ?>
                </dd></div>
            </dl>
        </article>

        <!-- Formulaire mise à jour rapide du statut -->
        <?php if (!in_array($livraison['statut'], ['livree', 'annulee'])): ?>
        <article class="panel">
            <h2>Mise à jour rapide</h2>
            <form class="form-grid" method="post" action="<?= url('/responsable/livraisons/' . $livraison['id'] . '/etapes') ?>">
                <label>Nouveau statut
                    <select name="statut" required>
                        <?php foreach ($statuses as $s): ?>
                            <option value="<?= e($s) ?>" <?= $livraison['statut'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Localisation <input type="text" name="localisation" placeholder="Ex: Libreville centre" required></label>
                <label>Commentaire (optionnel) <input type="text" name="commentaire" placeholder="Remarque..."></label>
                <button class="btn primary" type="submit">Enregistrer l'étape</button>
            </form>
        </article>
        <?php endif; ?>
    </div>

    <!-- Colonne droite : historique -->
    <article class="panel">
        <h2>Historique des étapes</h2>
        <?php if (empty($etapes)): ?>
            <p class="muted">Aucune étape enregistrée.</p>
        <?php else: ?>
            <?php require __DIR__ . '/../partials/timeline.php'; ?>
        <?php endif; ?>
    </article>
</section>
