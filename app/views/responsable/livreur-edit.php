<section class="panel narrow">
    <form class="form-grid" method="post" action="<?= url('/responsable/livreurs/' . $livreur['id'] . '/edit') ?>">
        <h2>Informations livreur</h2>
        <label>Nom complet <input name="nom" value="<?= e($livreur['nom']) ?>" required></label>
        <label>Telephone <input name="telephone" value="<?= e($livreur['telephone']) ?>" required></label>
        <label>Zone <input name="zone" value="<?= e($livreur['zone']) ?>" required></label>
        <div class="actions">
            <button class="btn primary" type="submit">Enregistrer</button>
            <a class="btn" href="<?= url('/responsable/livreurs') ?>">Annuler</a>
        </div>
    </form>
</section>
