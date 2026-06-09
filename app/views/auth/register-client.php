<section class="login-card wide">
    <p class="eyebrow">Nouveau compte</p>
    <h1>Compte client</h1>
    <p class="muted">Creez un compte pour suivre vos colis.</p>
    <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
    <form method="post" action="<?= url('/register/client') ?>" class="form-grid">
        <label>Nom complet <input name="nom" required></label>
        <label>Telephone <input name="telephone" required></label>
        <label>Adresse <textarea name="adresse" required></textarea></label>
        <label>Nom utilisateur <input name="username" required></label>
        <label>Mot de passe <input name="password" type="password" required></label>
        <button class="btn primary" type="submit">Creer le compte</button>
        <a class="link" href="<?= url('/') ?>">Retour a l'accueil</a>
    </form>
</section>
