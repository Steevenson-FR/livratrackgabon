<section class="panel narrow">
    <form class="form-grid" method="post" action="<?= url('/responsable/clients/' . $client['id'] . '/edit') ?>">
        <h2>Informations client</h2>
        <label>Nom complet <input name="nom" value="<?= e($client['nom']) ?>" required></label>
        <label>Telephone <input name="telephone" value="<?= e($client['telephone']) ?>" required></label>
        <label>Adresse <textarea name="adresse" required><?= e($client['adresse']) ?></textarea></label>
        <div class="actions">
            <button class="btn primary" type="submit">Enregistrer</button>
            <a class="btn" href="<?= url('/responsable/clients') ?>">Annuler</a>
        </div>
    </form>
</section>
