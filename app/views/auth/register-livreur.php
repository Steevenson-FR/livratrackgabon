<section class="login-card wide">
    <p class="eyebrow">Nouveau compte</p>
    <h1>Compte livreur</h1>
    <p class="muted">Creez un compte livreur pour recevoir des affectations.</p>
    <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
    <form method="post" action="<?= url('/register/livreur') ?>" class="form-grid">
        <label>Nom complet <input name="nom" required></label>
        <label>Telephone <input name="telephone" required></label>
        <label>Zone principale <input name="zone" required placeholder="Libreville Centre"></label>
        <label>Nom utilisateur <input name="username" required></label>
        <label>Mot de passe <input name="password" type="password" required></label>
        <button class="btn primary" type="submit">Creer le compte</button>
        <a class="link" href="<?= url('/') ?>">Retour a l'accueil</a>
    </form>
</section>
