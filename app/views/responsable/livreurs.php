<section class="split">
    <form class="panel form-grid" method="post" action="<?= url('/responsable/livreurs') ?>">
        <h2>Nouveau livreur</h2>
        <label>Nom complet <input name="nom" required></label>
        <label>Telephone <input name="telephone" required></label>
        <label>Zone <input name="zone" required></label>
        <label>Nom utilisateur <input name="username" required></label>
        <label>Mot de passe <input name="password" type="password" required></label>
        <button class="btn primary" type="submit">Ajouter</button>
    </form>
    <section class="panel">
        <h2>Livreurs actifs</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nom</th><th>Telephone</th><th>Zone</th><th>Compte</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($livreurs as $livreur): ?>
                    <tr>
                        <td><?= e($livreur['nom']) ?></td>
                        <td><?= e($livreur['telephone']) ?></td>
                        <td><?= e($livreur['zone']) ?></td>
                        <td><?= e($livreur['username']) ?></td>
                        <td>
                            <a class="link" href="<?= url('/responsable/livreurs/' . $livreur['id'] . '/edit') ?>">Modifier</a>
                            <form method="post" action="<?= url('/responsable/livreurs/' . $livreur['id'] . '/delete') ?>" onsubmit="return confirm('Supprimer ce livreur ?')">
                                <button class="btn danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>
