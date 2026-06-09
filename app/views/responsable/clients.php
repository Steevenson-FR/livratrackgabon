<section class="split">
    <form class="panel form-grid" method="post" action="<?= url('/responsable/clients') ?>">
        <h2>Nouveau client</h2>
        <label>Nom complet <input name="nom" required></label>
        <label>Telephone <input name="telephone" required></label>
        <label>Adresse <textarea name="adresse" required></textarea></label>
        <label>Nom utilisateur <input name="username" required></label>
        <label>Mot de passe <input name="password" type="password" required></label>
        <button class="btn primary" type="submit">Ajouter</button>
    </form>
    <section class="panel">
        <h2>Clients enregistres</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nom</th><th>Telephone</th><th>Adresse</th><th>Compte</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= e($client['nom']) ?></td>
                        <td><?= e($client['telephone']) ?></td>
                        <td><?= e($client['adresse']) ?></td>
                        <td><?= e($client['username']) ?></td>
                        <td>
                            <a class="link" href="<?= url('/responsable/clients/' . $client['id'] . '/edit') ?>">Modifier</a>
                            <form method="post" action="<?= url('/responsable/clients/' . $client['id'] . '/delete') ?>" onsubmit="return confirm('Supprimer ce client ?')">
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
